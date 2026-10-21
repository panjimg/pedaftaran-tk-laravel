<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MidtransService
{
    public function createSnapToken(Payment $payment): string
    {
        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey || ! config('services.midtrans.client_key')) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY wajib dikonfigurasi.');
        }

        $baseUrl = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $registration = $payment->registration()->with(['user', 'studentProfile'])->firstOrFail();
        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->post($baseUrl.'/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $payment->order_id,
                    'gross_amount' => $payment->amount,
                ],
                'item_details' => [[
                    'id' => $payment->transaction_type,
                    'price' => $payment->amount,
                    'quantity' => 1,
                    'name' => $payment->transaction_type === 'FORM_FEE' ? 'Biaya formulir PPDB' : 'Biaya daftar ulang PPDB',
                ]],
                'customer_details' => [
                    'first_name' => $registration->studentProfile?->full_name ?? $registration->user->name,
                    'email' => $registration->user->email,
                    'phone' => $registration->user->phone,
                ],
                'callbacks' => [
                    'finish' => route('parent.payment.finish', ['wait' => 1]),
                ],
            ]);

        if (! $response->successful() || ! $response->json('token')) {
            Log::error('Midtrans gagal membuat Snap token.', [
                'order_id' => $payment->order_id,
                'status' => $response->status(),
            ]);
            throw new RuntimeException('Payment gateway tidak dapat membuat transaksi saat ini.');
        }

        return $response->json('token');
    }

    public function getTransactionStatus(Payment $payment): array
    {
        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY wajib dikonfigurasi.');
        }

        $baseUrl = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(10)
            ->get($baseUrl.'/v2/'.rawurlencode($payment->order_id).'/status');

        if (! $response->successful() || ! is_array($response->json())) {
            Log::error('Midtrans gagal memeriksa status transaksi.', [
                'order_id' => $payment->order_id,
                'status' => $response->status(),
            ]);
            throw new RuntimeException('Status transaksi tidak dapat diperiksa saat ini.');
        }

        return $response->json();
    }

    public function hasValidSignature(array $payload): bool
    {
        $serverKey = config('services.midtrans.server_key');
        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $required) {
            if (! isset($payload[$required])) {
                return false;
            }
        }

        if (! $serverKey) {
            Log::error('Midtrans callback diterima tanpa MIDTRANS_SERVER_KEY.');
            return false;
        }

        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$serverKey);

        return hash_equals($expected, (string) $payload['signature_key']);
    }
}
