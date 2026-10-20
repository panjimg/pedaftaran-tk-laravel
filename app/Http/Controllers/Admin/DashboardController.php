<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $batches = RegistrationBatch::with('academicYear')->latest()->get();

        return view('admin.dashboard', [
            'registrationCount' => Registration::count(),
            'waitingCount' => Registration::whereIn('status', ['SUBMITTED', 'REVISION_REQUIRED'])->count(),
            'acceptedCount' => Registration::whereIn('status', ['ACCEPTED', 'OFFICIAL_STUDENT'])->count(),
            'paymentTotal' => Payment::where('payment_status', 'PAID')->sum('amount'),
            'batches' => $batches,
            'recentRegistrations' => Registration::with(['user', 'studentProfile', 'batch'])
                ->latest()->limit(8)->get(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $payments = $request->query('type') === 'payments';

        return response()->streamDownload(function () use ($payments) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            if ($payments) {
                fputcsv($output, ['Order ID', 'Nomor Pendaftaran', 'Nama Wali', 'Tipe Transaksi', 'Jumlah (Rp)', 'Status', 'Metode', 'Dibayar pada']);
                DB::table('payments')
                    ->join('registrations', 'payments.registration_id', '=', 'registrations.id')
                    ->join('users', 'registrations.user_id', '=', 'users.id')
                    ->select([
                        'payments.order_id', 'registrations.registration_number', 'users.name',
                        'payments.transaction_type', 'payments.amount', 'payments.payment_status',
                        'payments.payment_method', 'payments.paid_at',
                    ])
                    ->orderBy('payments.id')
                    ->chunk(500, function ($rows) use ($output) {
                        foreach ($rows as $row) {
                            self::writeCsvRow($output, (array) $row);
                        }
                    });
            } else {
                fputcsv($output, ['Nomor Pendaftaran', 'Nama Anak', 'Kelompok', 'Nama Wali', 'Email', 'No. WA', 'Status', 'Gelombang']);
                Registration::with(['user', 'studentProfile', 'batch'])->orderBy('id')->chunk(500, function ($registrations) use ($output) {
                    foreach ($registrations as $registration) {
                        self::writeCsvRow($output, [
                            $registration->registration_number,
                            $registration->studentProfile?->full_name ?? '',
                            $registration->target_class,
                            $registration->user->name,
                            $registration->user->email,
                            $registration->user->phone,
                            $registration->status,
                            $registration->batch->batch_name,
                        ]);
                    }
                });
            }
            fclose($output);
        }, 'laporan-ppdb-'.($payments ? 'pembayaran' : 'pendaftar').'-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private static function writeCsvRow($stream, array $values): void
    {
        // Prevent spreadsheet programs from treating user-provided values as formulas.
        $values = array_map(function ($value) {
            if (is_string($value) && preg_match('/^[\x00-\x20]*[=+\-@]/', $value)) {
                return "'".$value;
            }

            return $value;
        }, $values);

        fputcsv($stream, $values);
    }

    public function printable(Request $request): View
    {
        $payments = $request->query('type') === 'payments';

        return view('admin.reports.print', [
            'payments' => $payments,
            'rows' => $payments
                ? \App\Models\Payment::with(['registration.user'])->latest()->get()
                : Registration::with(['user', 'studentProfile', 'batch'])->latest()->get(),
        ]);
    }
}
