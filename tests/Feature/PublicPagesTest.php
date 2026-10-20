<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\RegistrationBatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_information_pages_are_available_to_visitors(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Tempat kecil bertumbuh');
        $this->get(route('public.program'))->assertOk()->assertSee('TK-A')->assertSee('TK-B');
        $this->get(route('public.fees'))->assertOk()->assertSee('Biaya formulir');
        $this->get(route('public.facilities'))->assertOk()->assertSee('Sudut baca anak');
        $this->get(route('public.contact'))->assertOk()->assertSee('Kirim pertanyaan');
    }

    public function test_public_batch_information_shows_costs_and_remaining_class_quotas(): void
    {
        $batch = $this->createBatch();
        Registration::create([
            'registration_number' => 'TK-2026-ACCEPT01',
            'user_id' => \App\Models\User::factory()->create()->id,
            'batch_id' => $batch->id,
            'target_class' => 'TK-A',
            'status' => 'ACCEPTED',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('9 anak')
            ->assertSeeText('8 anak')
            ->assertSee('Pendaftaran dibuka');

        $this->get(route('public.fees'))
            ->assertOk()
            ->assertSee('9 / 10')
            ->assertSee('Rp 100.000')
            ->assertSee('Rp 1.550.000')
            ->assertSee('Buku & perlengkapan belajar', false);
    }

    public function test_admin_batch_total_includes_book_and_learning_material_costs(): void
    {
        $year = AcademicYear::create([
            'year_name' => '2027/2028',
            'is_active' => true,
        ]);
        $admin = \App\Models\User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.batches.store'), [
                'academic_year_id' => $year->id,
                'batch_name' => 'Gelombang Buku',
                'quota_tka' => 10,
                'quota_tkb' => 10,
                'form_fee' => 100000,
                'entrance_fee' => 100000,
                'uniform_fee' => 20000,
                'book_fee' => 10000,
                'first_month_spp_fee' => 30000,
                'start_date' => today()->toDateString(),
                'end_date' => today()->addMonth()->toDateString(),
                'is_active' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('registration_batches', [
            'academic_year_id' => $year->id,
            'batch_name' => 'Gelombang Buku',
            'book_fee' => 10000,
            're_registration_fee' => 160000,
        ]);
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
            'quota_tka' => 10,
            'quota_tkb' => 8,
            'form_fee' => 100000,
            're_registration_fee' => 1550000,
            'entrance_fee' => 1000000,
            'uniform_fee' => 250000,
            'book_fee' => 50000,
            'first_month_spp_fee' => 250000,
            'start_date' => today()->subDay(),
            'end_date' => today()->addMonth(),
            'is_active' => true,
        ]);
    }
}
