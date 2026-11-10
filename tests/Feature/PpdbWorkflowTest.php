<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Document;
use App\Models\ParentProfile;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationBatch;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\EmailVerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PpdbWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_role_cannot_open_admin_dashboard(): void
    {
        $parent = $this->createUser();

        $this->actingAs($parent)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_parent_can_delete_account_and_registration_data_after_confirming_password(): void
    {
        Storage::fake('local');
        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-DELETE01',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PENDING_PAYMENT',
        ]);
        $payment = Payment::create([
            'registration_id' => $registration->id,
            'transaction_type' => 'FORM_FEE',
            'order_id' => 'ORDER-DELETE-ACCOUNT',
            'amount' => 100000,
            'payment_status' => 'PENDING',
        ]);
        $documentPath = 'ppdb/'.$registration->registration_number.'/family-card.pdf';
        Storage::disk('local')->put($documentPath, 'test document');
        Document::create([
            'registration_id' => $registration->id,
            'file_type' => 'family_card',
            'file_path' => $documentPath,
        ]);

        $this->actingAs($parent)
            ->delete(route('parent.account.destroy'), [
                'password' => 'password',
                'confirm_delete' => '1',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $parent->id]);
        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
        Storage::disk('local')->assertMissing($documentPath);
        $this->assertGuest();
    }

    public function test_parent_cannot_delete_account_without_correct_password_and_confirmation(): void
    {
        $parent = $this->createUser();

        $this->actingAs($parent)
            ->delete(route('parent.account.destroy'), [
                'password' => 'wrong-password',
                'confirm_delete' => '1',
            ])
            ->assertSessionHasErrors('password');

        $this->delete(route('parent.account.destroy'), [
            'password' => 'password',
        ])->assertSessionHasErrors('confirm_delete');

        $this->assertDatabaseHas('users', ['id' => $parent->id]);
    }

    public function test_admin_cannot_delete_account_through_parent_account_route(): void
    {
        $admin = $this->createUser(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete(route('parent.account.destroy'), [
                'password' => 'password',
                'confirm_delete' => '1',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_registration_sends_email_verification_notification(): void
    {
        Notification::fake();
        $this->createBatch();

        $this->post(route('register.store'), [
            'name' => 'Orang Tua Baru',
            'email' => 'new-parent@example.test',
            'phone' => '081234567892',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'new-parent@example.test')->firstOrFail();

        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, EmailVerificationCode::class, function ($notification) {
            return preg_match('/^\d{6}$/', $notification->code) === 1;
        });
        $this->assertDatabaseHas('registrations', ['user_id' => $user->id]);
    }

    public function test_email_verification_code_activates_account_and_cannot_be_reused(): void
    {
        Notification::fake();
        $this->createBatch();

        $this->post(route('register.store'), [
            'name' => 'Orang Tua Baru',
            'email' => 'otp-parent@example.test',
            'phone' => '081234567893',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'otp-parent@example.test')->firstOrFail();
        $notification = Notification::sent($user, EmailVerificationCode::class)->first();

        $this->actingAs($user)
            ->post(route('verification.verify'), ['code' => $notification->code])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success');

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNull($user->fresh()->email_verification_code);

        $this->post(route('verification.verify'), ['code' => $notification->code])
            ->assertSessionHasErrors('code');
    }

    public function test_email_verification_code_cannot_be_used_after_expiration(): void
    {
        Notification::fake();
        $this->createBatch();

        $this->post(route('register.store'), [
            'name' => 'Orang Tua Baru',
            'email' => 'expired-parent@example.test',
            'phone' => '081234567894',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'expired-parent@example.test')->firstOrFail();
        $notification = Notification::sent($user, EmailVerificationCode::class)->first();
        $user->forceFill(['email_verification_code_expires_at' => now()->subSecond()])->save();

        $this->actingAs($user)
            ->post(route('verification.verify'), ['code' => $notification->code])
            ->assertSessionHasErrors('code');

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_verified_parent_can_open_paid_registration_wizard(): void
    {
        $parent = $this->createUser();
        $batch = $this->createBatch();
        Registration::create([
            'registration_number' => 'TK-2026-WXYZ5678',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PAID_FORM',
        ]);

        $this->actingAs($parent)
            ->get(route('parent.registration.wizard', ['step' => 1]))
            ->assertOk()
            ->assertSee('Tentang anak');
    }

    public function test_parent_cannot_save_birth_date_outside_selected_class_age_range(): void
    {
        $parent = $this->createUser();
        $batch = $this->createBatch();
        Registration::create([
            'registration_number' => 'TK-2026-AGEFAIL1',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PAID_FORM',
        ]);

        $this->actingAs($parent)
            ->post(route('parent.registration.save', ['step' => 1]), [
                'full_name' => 'Anak Ceria',
                'gender' => 'Laki-laki',
                'birth_date' => '2020-07-01',
                'target_class' => 'TK-A',
            ])
            ->assertSessionHasErrors('birth_date');

        $this->assertDatabaseCount('student_profiles', 0);
    }

    public function test_parent_can_save_birth_date_within_selected_class_age_range(): void
    {
        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-AGEPASS1',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PAID_FORM',
        ]);

        $this->actingAs($parent)
            ->post(route('parent.registration.save', ['step' => 1]), [
                'full_name' => 'Anak Ceria',
                'gender' => 'Laki-laki',
                'birth_date' => '2020-07-01',
                'target_class' => 'TK-B',
            ])
            ->assertRedirect(route('parent.registration.wizard', ['step' => 2]));

        $this->assertDatabaseHas('student_profiles', [
            'registration_id' => $registration->id,
        ]);
        $this->assertSame('2020-07-01', StudentProfile::where('registration_id', $registration->id)->firstOrFail()->birth_date->toDateString());
        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'target_class' => 'TK-B',
        ]);
    }

    public function test_confirmed_form_payment_return_redirects_to_first_wizard_step(): void
    {
        $parent = $this->createUser();
        $batch = $this->createBatch();
        Registration::create([
            'registration_number' => 'TK-2026-PAYMENT01',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PAID_FORM',
        ]);

        $this->actingAs($parent)
            ->get(route('parent.payment.finish'))
            ->assertRedirect(route('parent.registration.wizard', ['step' => 1]));
    }

    public function test_payment_return_waits_for_gateway_confirmation(): void
    {
        config(['services.midtrans.server_key' => null]);
        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-PAYMENT02',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PENDING_PAYMENT',
        ]);
        Payment::create([
            'registration_id' => $registration->id,
            'transaction_type' => 'FORM_FEE',
            'order_id' => 'PPDB-ORDER-RETURN',
            'amount' => 100000,
            'payment_status' => 'PENDING',
        ]);

        $this->actingAs($parent)
            ->get(route('parent.payment.finish', ['wait' => 1]))
            ->assertOk()
            ->assertSee('Status transaksi:')
            ->assertSee('Halaman ini akan diperiksa kembali secara otomatis.');

        $this->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee(route('parent.payment.finish', ['wait' => 1]));
    }

    public function test_payment_return_inquires_midtrans_and_activates_paid_form(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        Http::fake([
            'api.sandbox.midtrans.com/v2/PPDB-ORDER-INQUIRY/status' => Http::response([
                'order_id' => 'PPDB-ORDER-INQUIRY',
                'gross_amount' => '100000.00',
                'transaction_status' => 'settlement',
                'payment_type' => 'bank_transfer',
            ]),
        ]);

        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-PAYMENT04',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PENDING_PAYMENT',
        ]);
        $payment = Payment::create([
            'registration_id' => $registration->id,
            'transaction_type' => 'FORM_FEE',
            'order_id' => 'PPDB-ORDER-INQUIRY',
            'amount' => 100000,
            'payment_status' => 'PENDING',
        ]);

        $this->actingAs($parent)
            ->get(route('parent.payment.finish', ['wait' => 1]))
            ->assertRedirect(route('parent.registration.wizard', ['step' => 1]));

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'payment_status' => 'PAID']);
        $this->assertDatabaseHas('registrations', ['id' => $registration->id, 'status' => 'PAID_FORM']);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/v2/PPDB-ORDER-INQUIRY/status'));
    }

    public function test_form_payment_sets_gateway_return_url_to_payment_finish_page(): void
    {
        config([
            'services.midtrans.server_key' => 'test-server-key',
            'services.midtrans.client_key' => 'test-client-key',
            'services.midtrans.is_production' => false,
        ]);
        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response(['token' => 'snap-test-token']),
        ]);

        $parent = $this->createUser();
        $batch = $this->createBatch();
        Registration::create([
            'registration_number' => 'TK-2026-PAYMENT03',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PENDING_PAYMENT',
        ]);

        $this->actingAs($parent)
            ->post(route('parent.payment.form'))
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('snap_token', 'snap-test-token');

        Http::assertSent(fn ($request) => $request['callbacks']['finish'] === route(
            'parent.payment.finish',
            ['wait' => 1],
        ));
    }

    public function test_valid_midtrans_settlement_activates_form_and_duplicate_is_safe(): void
    {
        Mail::fake();
        config([
            'services.midtrans.server_key' => 'test-server-key',
            'services.fonnte.token' => null,
        ]);

        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-ABCD1234',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'PENDING_PAYMENT',
        ]);
        $payment = Payment::create([
            'registration_id' => $registration->id,
            'transaction_type' => 'FORM_FEE',
            'order_id' => 'PPDB-ORDER-001',
            'amount' => 100000,
            'payment_status' => 'PENDING',
        ]);

        $payload = [
            'order_id' => $payment->order_id,
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'test-server-key',
        );

        $this->postJson('/api/webhooks/midtrans', $payload)->assertOk()->assertJson(['received' => true]);
        $this->postJson('/api/webhooks/midtrans', $payload)->assertOk()->assertJson(['received' => true]);

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'payment_status' => 'PAID']);
        $this->assertDatabaseHas('registrations', ['id' => $registration->id, 'status' => 'PAID_FORM']);
    }

    public function test_admin_can_verify_age_and_accept_registration_without_exceeding_quota(): void
    {
        Mail::fake();
        config(['services.fonnte.token' => null]);
        $admin = $this->createUser([
            'name' => 'Panitia',
            'email' => 'admin@example.test',
            'phone' => '081234567891',
            'role' => 'admin',
        ]);
        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-AGE12345',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'SUBMITTED',
        ]);
        StudentProfile::create([
            'registration_id' => $registration->id,
            'full_name' => 'Anak Ceria',
            'gender' => 'Laki-laki',
            'birth_date' => '2021-01-15',
        ]);
        ParentProfile::create([
            'registration_id' => $registration->id,
            'father_name' => 'Ayah',
            'mother_name' => 'Ibu',
            'address' => 'Alamat rumah',
        ]);
        foreach (Document::TYPES as $type) {
            Document::create([
                'registration_id' => $registration->id,
                'file_type' => $type,
                'file_path' => 'test/'.$type,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.verifications.show', $registration))
            ->assertOk()
            ->assertSee('Usia per awal tahun ajaran');

        $this->put(route('admin.verifications.update', $registration), ['status' => 'VERIFIED'])
            ->assertRedirect(route('admin.verifications.show', $registration));
        $this->put(route('admin.verifications.update', $registration), ['status' => 'ACCEPTED'])
            ->assertRedirect(route('admin.verifications.show', $registration));

        $this->assertDatabaseHas('registrations', ['id' => $registration->id, 'status' => 'ACCEPTED']);
    }

    public function test_admin_dashboard_batch_and_print_report_pages_render(): void
    {
        $admin = $this->createUser([
            'name' => 'Panitia',
            'email' => 'admin@example.test',
            'phone' => '081234567891',
            'role' => 'admin',
        ]);
        $this->createBatch();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard PPDB');
        $this->get(route('admin.batches.index'))->assertOk()->assertSee('Buat gelombang');
        $this->get(route('admin.reports.print'))->assertOk()->assertSee('Laporan Pendaftar PPDB TK');
        $this->get(route('admin.reports.print', ['type' => 'payments']))
            ->assertOk()
            ->assertSee('Laporan Keuangan PPDB TK');
    }

    public function test_admin_can_announce_entry_date_to_official_student_and_parent_can_view_it(): void
    {
        Notification::fake();
        $admin = $this->createUser([
            'name' => 'Panitia',
            'email' => 'admin@example.test',
            'phone' => '081234567891',
            'role' => 'admin',
        ]);
        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-OFFICIAL1',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'OFFICIAL_STUDENT',
            'nis' => '2026001',
        ]);
        $entryDate = today()->addDays(10)->toDateString();

        $this->actingAs($admin)
            ->put(route('admin.verifications.announce-entry-date', $registration), [
                'entry_date' => $entryDate,
                'entry_announcement' => 'Siswa hadir pukul 07.30.',
            ])
            ->assertRedirect(route('admin.verifications.show', $registration))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'entry_date' => $entryDate.' 00:00:00',
            'entry_announcement' => 'Siswa hadir pukul 07.30.',
        ]);
        Notification::assertSentTo($parent, \App\Notifications\RegistrationNotice::class);

        $this->actingAs($admin)
            ->get(route('admin.verifications.show', $registration))
            ->assertOk()
            ->assertSee('Pengumuman tanggal masuk')
            ->assertSee('Tanggal mulai masuk');

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Pengumuman tanggal masuk')
            ->assertSee(today()->addDays(10)->format('d/m/Y'))
            ->assertSee('Siswa hadir pukul 07.30.');
    }

    public function test_admin_cannot_announce_entry_date_before_registration_is_official(): void
    {
        $admin = $this->createUser([
            'name' => 'Panitia',
            'email' => 'admin@example.test',
            'phone' => '081234567891',
            'role' => 'admin',
        ]);
        $parent = $this->createUser();
        $batch = $this->createBatch();
        $registration = Registration::create([
            'registration_number' => 'TK-2026-NOTOFFICIAL',
            'user_id' => $parent->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'ACCEPTED',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.verifications.announce-entry-date', $registration), [
                'entry_date' => today()->addDays(10)->toDateString(),
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'entry_date' => null,
        ]);
    }

    private function createUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Orang Tua',
            'email' => 'parent@example.test',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'parent',
            'email_verified_at' => now(),
        ], $attributes));
    }

    private function createBatch(): RegistrationBatch
    {
        $year = AcademicYear::create([
            'year_name' => '2026/2027',
            'is_active' => true,
        ]);

        return RegistrationBatch::create([
            'academic_year_id' => $year->id,
            'batch_name' => 'Gelombang 1',
            'quota_tka' => 30,
            'quota_tkb' => 30,
            'form_fee' => 100000,
            're_registration_fee' => 1500000,
            'start_date' => today()->subDay(),
            'end_date' => today()->addMonth(),
            'is_active' => true,
        ]);
    }
}
