<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\ParentProfile;
use App\Models\Registration;
use App\Models\StudentProfile;
use App\Services\StudentAgeEligibility;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function dashboard(Request $request): View
    {
        $registration = $this->registration($request)->load([
            'batch.academicYear', 'studentProfile', 'parentProfile', 'documents', 'payments',
        ]);

        return view('parent.dashboard', compact('registration'));
    }

    public function wizard(Request $request, int $step = 1): View|RedirectResponse
    {
        abort_unless($step >= 1 && $step <= 4, 404);
        $registration = $this->registration($request)->load(['studentProfile', 'parentProfile', 'documents']);

        if ($registration->status === 'PENDING_PAYMENT') {
            return redirect()->route('parent.dashboard')
                ->with('info', 'Selesaikan pembayaran formulir terlebih dahulu untuk melanjutkan.');
        }

        abort_unless(in_array($registration->status, ['PAID_FORM', 'SUBMITTED', 'REVISION_REQUIRED'], true), 403);

        return view('parent.wizard', compact('registration', 'step'));
    }

    public function saveStep(Request $request, int $step): RedirectResponse
    {
        abort_unless($step >= 1 && $step <= 3, 404);
        $registration = $this->registration($request);
        abort_unless(in_array($registration->status, ['PAID_FORM', 'REVISION_REQUIRED'], true), 403);

        if ($step === 1) {
            $data = $request->validate([
                'full_name' => ['required', 'string', 'max:150'],
                'nickname' => ['nullable', 'string', 'max:80'],
                'gender' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
                'birth_place' => ['nullable', 'string', 'max:100'],
                'birth_date' => ['required', 'date', 'before_or_equal:today'],
                'child_number' => ['nullable', 'integer', 'between:1,20'],
                'religion' => ['nullable', Rule::in(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'])],
                'target_class' => ['required', Rule::in(['TK-A', 'TK-B'])],
            ]);

            $age = StudentAgeEligibility::ageOnAcademicYearStart(
                Carbon::parse($data['birth_date']),
                $registration->batch->academicYear->year_name,
            );
            if (! StudentAgeEligibility::isEligible($age, $data['target_class'])) {
                $eligibleAges = $data['target_class'] === 'TK-A' ? '4–5 tahun' : '5–6 tahun';

                return back()->withInput()->withErrors([
                    'birth_date' => "Tanggal lahir tidak sesuai untuk kelompok {$data['target_class']}. Usia anak harus {$eligibleAges} pada 1 Juli tahun ajaran.",
                ]);
            }

            StudentProfile::updateOrCreate(
                ['registration_id' => $registration->id],
                collect($data)->except('target_class')->all(),
            );
            $registration->update(['target_class' => $data['target_class']]);
        }

        if ($step === 2) {
            $data = $request->validate([
                'father_name' => ['required', 'string', 'max:150'],
                'father_phone' => ['nullable', 'string', 'max:30', 'required_without:mother_phone'],
                'father_occupation' => ['nullable', 'string', 'max:100'],
                'mother_name' => ['required', 'string', 'max:150'],
                'mother_phone' => ['nullable', 'string', 'max:30', 'required_without:father_phone'],
                'mother_occupation' => ['nullable', 'string', 'max:100'],
                'address' => ['required', 'string', 'max:2000'],
            ]);

            ParentProfile::updateOrCreate(['registration_id' => $registration->id], $data);
        }

        if ($step === 3) {
            $data = $request->validate([
                'birth_certificate' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
                'family_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            ]);
            $labels = [
                'birth_certificate' => 'Akta kelahiran',
                'family_card' => 'Kartu Keluarga',
                'photo' => 'Pasfoto anak',
            ];

            foreach ($labels as $type => $label) {
                if (! $request->hasFile($type) && ! $registration->documents()->where('file_type', $type)->exists()) {
                    return back()->withInput()->withErrors([$type => $label.' wajib diunggah.']);
                }

                if ($request->hasFile($type)) {
                    $document = $registration->documents()->where('file_type', $type)->first();
                    $path = $request->file($type)->store(
                        'ppdb/'.$registration->registration_number,
                        'local',
                    );
                    if (! is_string($path)) {
                        Log::error('Berkas pendaftaran gagal disimpan.', [
                            'registration_id' => $registration->id,
                            'file_type' => $type,
                        ]);

                        return back()->withInput()->withErrors([$type => 'Berkas gagal disimpan. Silakan unggah kembali.']);
                    }
                    if ($document) {
                        Storage::disk('local')->delete($document->file_path);
                        $document->update(['file_path' => $path, 'status' => 'PENDING']);
                    } else {
                        $registration->documents()->create([
                            'file_type' => $type,
                            'file_path' => $path,
                            'status' => 'PENDING',
                        ]);
                    }
                }
            }
        }

        return redirect()->route('parent.registration.wizard', ['step' => $step + 1])
            ->with('success', 'Langkah tersimpan. Anda bisa melanjutkan kapan saja.');
    }

    public function submit(Request $request): RedirectResponse
    {
        $registration = $this->registration($request)->load(['studentProfile', 'parentProfile', 'documents']);
        abort_unless(in_array($registration->status, ['PAID_FORM', 'REVISION_REQUIRED'], true), 403);

        if (! $registration->studentProfile || ! $registration->parentProfile
            || $registration->documents->count() !== count(Document::TYPES)) {
            return redirect()->route('parent.registration.wizard', ['step' => 1])
                ->withErrors(['form' => 'Lengkapi semua data anak, orang tua, dan dokumen sebelum mengirim formulir.']);
        }

        $registration->update(['status' => 'SUBMITTED']);

        return redirect()->route('parent.dashboard')->with('success', 'Formulir berhasil dikirim untuk diverifikasi panitia.');
    }

    public function updateUniform(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'uniform_size' => ['required', Rule::in(['S', 'M', 'L', 'XL', 'XXL'])],
        ]);
        $registration = $this->registration($request);
        abort_unless($registration->status === 'ACCEPTED', 403);
        $registration->update($data);

        return back()->with('success', 'Ukuran seragam berhasil disimpan.');
    }

    private function registration(Request $request): Registration
    {
        return $request->user()->registrations()->latest()->firstOrFail();
    }
}
