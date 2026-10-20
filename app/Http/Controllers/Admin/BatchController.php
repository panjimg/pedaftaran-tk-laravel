<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\RegistrationBatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(): View
    {
        return view('admin.batches.index', [
            'batches' => RegistrationBatch::with('academicYear')->latest()->paginate(15),
            'academicYears' => AcademicYear::orderByDesc('year_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        RegistrationBatch::create($this->validated($request));

        return back()->with('success', 'Gelombang pendaftaran berhasil dibuat.');
    }

    public function update(Request $request, RegistrationBatch $batch): RedirectResponse
    {
        $batch->update($this->validated($request, $batch));

        return back()->with('success', 'Gelombang pendaftaran berhasil diperbarui.');
    }

    public function destroy(RegistrationBatch $batch): RedirectResponse
    {
        abort_if($batch->registrations()->exists(), 409, 'Gelombang dengan pendaftar tidak dapat dihapus.');
        $batch->delete();

        return back()->with('success', 'Gelombang berhasil dihapus.');
    }

    private function validated(Request $request, ?RegistrationBatch $batch = null): array
    {
        $data = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'batch_name' => [
                'required', 'string', 'max:100',
                Rule::unique('registration_batches')->where('academic_year_id', $request->input('academic_year_id'))
                    ->ignore($batch?->id),
            ],
            'quota_tka' => ['required', 'integer', 'min:0'],
            'quota_tkb' => ['required', 'integer', 'min:0'],
            'form_fee' => ['required', 'integer', 'min:1'],
            'entrance_fee' => ['required', 'integer', 'min:0'],
            'uniform_fee' => ['required', 'integer', 'min:0'],
            'book_fee' => ['required', 'integer', 'min:0'],
            'first_month_spp_fee' => ['required', 'integer', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['re_registration_fee'] = $data['entrance_fee'] + $data['uniform_fee']
            + $data['book_fee'] + $data['first_month_spp_fee'];
        abort_if($data['re_registration_fee'] < 1, 422, 'Total biaya daftar ulang harus lebih dari nol.');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
