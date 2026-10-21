<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use App\Notifications\RegistrationNotice;
use App\Services\MidtransService;
use App\Services\WhatsappNotifService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    public function payForm(Request $request, MidtransService $midtrans): RedirectResponse
    {
        return $this->createPayment($request, $midtrans, 'FORM_FEE');
    }

    public function payReRegistration(Request $request, MidtransService $midtrans): RedirectResponse
    {
        return $this->createPayment($request, $midtrans, 'RE_REGISTRATION');
    }

    public function finish(
        Request $request,
        MidtransService $midtrans,
        WhatsappNotifService $whatsapp,
    ): View|RedirectResponse
    {
        $registration = $request->user()->registrations()->latest()->firstOrFail();
        $payment = $registration->payments()
            ->where('transaction_type', $registration->status === 'ACCEPTED' ? 'RE_REGISTRATION' : 'FORM_FEE')
            ->latest()
            ->first();

        if ($request->boolean('wait') && $payment && $payment->payment_status !== 'PAID') {
            try {
                $payload = $midtrans->getTransactionStatus($payment);
            } catch (ConnectionException|RuntimeException $exception) {
                Log::warning('Pengecekan status pembayaran dari halaman kembali gagal.', [
                    'payment_id' => $payment->id,
                    'exception' => $exception->getMessage(),
                ]);
                $payload = null;
            }

            if ($payload !== null) {
                abort_unless(
                    ($payload['order_id'] ?? null) === $payment->order_id,
                    422,
                    'Order ID mismatch.',
                );
                abort_unless(
                    (int) round((float) ($payload['gross_amount'] ?? 0)) === $payment->amount,
                    422,
                    'Amount mismatch.',
                );

                $notify = $this->applyGatewayUpdate($payment, $payload);
                if ($notify) {
                    $this->sendPaymentNotification($payment, $notify, $whatsapp);
                }
                $registration->refresh();
                $payment->refresh();
            }
        }

        if (in_array($registration->status, ['PAID_FORM', 'REVISION_REQUIRED'], true)) {
            return redirect()->route('parent.registration.wizard', ['step' => 1]);
        }

        if (in_array($registration->status, ['SUBMITTED', 'VERIFIED', 'ACCEPTED', 'REJECTED', 'OFFICIAL_STUDENT'], true)) {
            return redirect()->route('parent.dashboard');
        }

        $status = $payment?->payment_status ?? $request->query('transaction_status', 'PENDING');
        $attempt = min((int) $request->query('attempt', 0), 10);

        return view('parent.payment-result', [
            'status' => $status,
            'waitForConfirmation' => $request->boolean('wait')
                && $registration->status === 'PENDING_PAYMENT'
                && $attempt < 10,
            'attempt' => $attempt,
        ]);
    }

    public function webhook(
        Request $request,
        MidtransService $midtrans,
        WhatsappNotifService $whatsapp,
    ): JsonResponse {
        $payload = $request->all();
        abort_unless($midtrans->hasValidSignature($payload), 403, 'Invalid Midtrans signature.');

        $payment = Payment::where('order_id', $payload['order_id'])->firstOrFail();
        abort_unless((int) round((float) $payload['gross_amount']) === $payment->amount, 422, 'Amount mismatch.');

        $notify = $this->applyGatewayUpdate($payment, $payload);

        if ($notify) {
            $this->sendPaymentNotification($payment, $notify, $whatsapp);
        }

        return response()->json(['received' => true]);
    }

    private function createPayment(Request $request, MidtransService $midtrans, string $type): RedirectResponse
    {
        if ($type === 'RE_REGISTRATION'
            && ! $request->user()->registrations()->latest()->value('uniform_size')) {
            return back()->withErrors(['uniform_size' => 'Pilih dan simpan ukuran seragam sebelum membayar daftar ulang.']);
        }

        [$registration, $payment] = DB::transaction(function () use ($request, $type) {
            // Lock the registration to prevent simultaneous clicks from opening duplicate invoices.
            $registration = Registration::where('user_id', $request->user()->id)
                ->latest()
                ->lockForUpdate()
                ->with('batch')
                ->firstOrFail();
            $expectedStatus = $type === 'FORM_FEE' ? 'PENDING_PAYMENT' : 'ACCEPTED';
            abort_unless($registration->status === $expectedStatus, 403);
            if ($type === 'RE_REGISTRATION' && ! $registration->uniform_size) {
                abort(422, 'Pilih ukuran seragam terlebih dahulu.');
            }
            abort_if($registration->payments()->where('transaction_type', $type)->where('payment_status', 'PAID')->exists(), 409);

            $amount = $type === 'FORM_FEE'
                ? $registration->batch->form_fee
                : $registration->batch->re_registration_fee;
            $payment = $registration->payments()
                ->where('transaction_type', $type)
                ->where('payment_status', 'PENDING')
                ->latest()
                ->lockForUpdate()
                ->first();

            if ($payment && $payment->amount !== $amount) {
                $payment->update(['payment_status' => 'EXPIRED']);
                $payment = null;
            }
            if (! $payment) {
                $payment = $registration->payments()->create([
                    'transaction_type' => $type,
                    'order_id' => 'PPDB-'.Str::upper(Str::uuid()),
                    'amount' => $amount,
                    'payment_status' => 'PENDING',
                ]);
            }

            return [$registration, $payment];
        });

        try {
            $token = $payment->snap_token ?: $midtrans->createSnapToken($payment);
            $payment->update(['snap_token' => $token]);
        } catch (Throwable $exception) {
            Log::error('Inisiasi pembayaran PPDB gagal.', [
                'registration_id' => $registration->id,
                'payment_id' => $payment->id,
                'exception' => $exception->getMessage(),
            ]);

            return back()->withErrors(['payment' => 'Pembayaran belum dapat dimulai. Silakan coba kembali beberapa saat lagi.']);
        }

        return redirect()->route('parent.dashboard')->with('snap_token', $token);
    }

    private function mapGatewayStatus(array $payload): string
    {
        $transaction = $payload['transaction_status'] ?? '';
        if ($transaction === 'settlement'
            || ($transaction === 'capture' && ($payload['fraud_status'] ?? '') === 'accept')) {
            return 'PAID';
        }
        if ($transaction === 'pending') {
            return 'PENDING';
        }
        if (in_array($transaction, ['deny', 'cancel'], true)) {
            return 'FAILED';
        }
        if ($transaction === 'expire') {
            return 'EXPIRED';
        }

        return 'PENDING';
    }

    private function applyGatewayUpdate(Payment $payment, array $payload): ?Registration
    {
        return DB::transaction(function () use ($payment, $payload) {
            $registration = Registration::whereKey($payment->registration_id)->lockForUpdate()->firstOrFail();
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $status = $this->mapGatewayStatus($payload);
            $wasPaid = $payment->payment_status === 'PAID';

            if (! $wasPaid || $status === 'PAID') {
                $payment->update([
                    'payment_status' => $status,
                    'payment_method' => $payload['payment_type'] ?? $payment->payment_method,
                    'paid_at' => $status === 'PAID' ? ($payment->paid_at ?? now()) : $payment->paid_at,
                    'gateway_payload' => $payload,
                ]);
            }

            if ($status !== 'PAID' || $wasPaid) {
                return null;
            }

            if ($payment->transaction_type === 'FORM_FEE' && $registration->status === 'PENDING_PAYMENT') {
                $registration->update(['status' => 'PAID_FORM']);
            } elseif ($payment->transaction_type === 'RE_REGISTRATION' && $registration->status === 'ACCEPTED') {
                $registration->update([
                    'status' => 'OFFICIAL_STUDENT',
                    'nis' => 'TK'.now()->year.str_pad((string) $registration->id, 6, '0', STR_PAD_LEFT),
                ]);
            }

            return $registration->load('user');
        });
    }

    private function sendPaymentNotification(
        Payment $payment,
        Registration $registration,
        WhatsappNotifService $whatsapp,
    ): void {
        $message = $payment->transaction_type === 'FORM_FEE'
            ? 'Pembayaran formulir '.$registration->registration_number.' berhasil. Formulir PPDB kini dapat dilengkapi.'
            : 'Pembayaran daftar ulang berhasil. Selamat bergabung di sekolah kami!';
        $this->sendNotifications($registration->user, $message, $whatsapp, 'Bukti pembayaran PPDB');
    }

    private function sendNotifications(
        object $user,
        string $message,
        WhatsappNotifService $whatsapp,
        string $subject,
    ): void {
        try {
            $whatsapp->send($user->phone, $message);
        } catch (Throwable $exception) {
            Log::error('Notifikasi WhatsApp PPDB gagal.', ['user_id' => $user->id, 'exception' => $exception->getMessage()]);
        }

        try {
            Notification::send($user, new RegistrationNotice($subject, $message));
        } catch (Throwable $exception) {
            Log::error('Email PPDB gagal dikirim.', ['user_id' => $user->id, 'exception' => $exception->getMessage()]);
        }
    }
}
