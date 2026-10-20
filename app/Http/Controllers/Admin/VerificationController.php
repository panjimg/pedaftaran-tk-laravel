<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Registration;
use App\Models\RegistrationBatch;
use App\Notifications\RegistrationNotice;
use App\Services\WhatsappNotifService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class VerificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Registration::with(['user', 'studentProfile', 'batch'])
            ->whereIn('status', ['SUBMITTED', 'VERIFIED', 'REVISION_REQUIRED', 'ACCEPTED', 'REJECTED']);

        if ($request->filled('status')) {
            $query->where('status', (string) $request->string('status'));
        }

        return view('admin.verifications.index', [
            'registrations' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function show(Registration $registration): View
    {
        return view('admin.verifications.show', [
            'registration' => $registration->load([
                'user', 'batch.academicYear', 'studentProfile', 'parentProfile', 'documents', 'payments',
            ]),
            'ageOnAcademicYearStart' => $this->ageOnAcademicYearStart($registration),
        ]);
    }

    public function update(
        Request $request,
        Registration $registration,
        WhatsappNotifService $whatsapp,
    ): RedirectResponse {
        $data = $request->validate([
            'status' => ['required', Rule::in(['VERIFIED', 'REVISION_REQUIRED', 'ACCEPTED', 'REJECTED'])],
            'admin_notes' => ['nullable', 'string', 'max:2000', 'required_if:status,REVISION_REQUIRED'],
        ]);

        $registration = DB::transaction(function () use ($registration, $data) {
            $registration = Registration::whereKey($registration->id)
                ->lockForUpdate()
                ->with(['batch.academicYear', 'studentProfile', 'user'])
                ->firstOrFail();

            if ($data['status'] === 'VERIFIED') {
                abort_unless($registration->status === 'SUBMITTED', 422, 'Hanya formulir terkirim yang dapat diverifikasi.');
                abort_unless($registration->documents()->count() === count(Document::TYPES), 422, 'Dokumen pendaftaran belum lengkap.');
                $registration->documents()->update(['status' => 'VERIFIED']);
            } elseif ($data['status'] === 'REVISION_REQUIRED') {
                abort_unless(in_array($registration->status, ['SUBMITTED', 'VERIFIED'], true), 422);
                $registration->documents()->update(['status' => 'REVISION_REQUIRED']);
            } elseif ($data['status'] === 'ACCEPTED') {
                abort_unless($registration->status === 'VERIFIED', 422, 'Pendaftar harus berstatus VERIFIED sebelum diterima.');
                abort_unless($this->ageIsEligible($registration), 422, 'Usia anak tidak sesuai kelompok kelas pada tahun ajaran ini.');

                // Lock the shared batch row so concurrent approvals cannot exceed the class quota.
                $batch = RegistrationBatch::whereKey($registration->batch_id)->lockForUpdate()->firstOrFail();
                $occupied = Registration::where('batch_id', $registration->batch_id)
                    ->where('target_class', $registration->target_class)
                    ->whereIn('status', ['ACCEPTED', 'OFFICIAL_STUDENT'])
                    ->count();
                $quota = $registration->target_class === 'TK-A' ? $batch->quota_tka : $batch->quota_tkb;
                abort_if($occupied >= $quota, 422, 'Kuota kelompok kelas sudah terpenuhi.');
            } else {
                abort_unless(in_array($registration->status, ['SUBMITTED', 'VERIFIED', 'REVISION_REQUIRED'], true), 422);
            }

            $registration->update([
                'status' => $data['status'],
                'admin_notes' => $data['admin_notes'] ?? null,
            ]);

            return $registration->fresh(['user', 'studentProfile']);
        });

        if ($data['status'] === 'ACCEPTED') {
            $message = 'Selamat, '.$registration->studentProfile->full_name.' diterima di '.$registration->target_class.'. Silakan masuk ke portal PPDB untuk melakukan daftar ulang.';
            $this->notifyParent($registration, $message, $whatsapp);
        } elseif ($data['status'] === 'REVISION_REQUIRED') {
            $this->notifyParent($registration, 'Mohon perbaiki formulir PPDB Anda: '.$data['admin_notes'], $whatsapp);
        }

        return redirect()->route('admin.verifications.show', $registration)
            ->with('success', 'Status verifikasi berhasil diperbarui.');
    }

    public function document(Registration $registration, Document $document)
    {
        abort_unless($document->registration_id === $registration->id, 404);

        return Storage::disk('local')->download($document->file_path);
    }

    private function ageOnAcademicYearStart(Registration $registration): ?int
    {
        $year = (int) substr($registration->batch->academicYear->year_name, 0, 4);
        if ($year < 1900) {
            return null;
        }

        return $registration->studentProfile?->birth_date?->diffInYears(now()->setDate($year, 7, 1));
    }

    private function ageIsEligible(Registration $registration): bool
    {
        $age = $this->ageOnAcademicYearStart($registration);

        return $age !== null && ($registration->target_class === 'TK-A'
            ? in_array($age, [4, 5], true)
            : in_array($age, [5, 6], true));
    }

    private function notifyParent(Registration $registration, string $message, WhatsappNotifService $whatsapp): void
    {
        try {
            $whatsapp->send($registration->user->phone, $message);
        } catch (Throwable $exception) {
            Log::error('Notifikasi WhatsApp status PPDB gagal.', [
                'registration_id' => $registration->id,
                'exception' => $exception->getMessage(),
            ]);
        }

        try {
            Notification::send($registration->user, new RegistrationNotice('Pembaruan pendaftaran PPDB', $message));
        } catch (Throwable $exception) {
            Log::error('Email status PPDB gagal dikirim.', [
                'registration_id' => $registration->id,
                'exception' => $exception->getMessage(),
            ]);
        }
    }
}
