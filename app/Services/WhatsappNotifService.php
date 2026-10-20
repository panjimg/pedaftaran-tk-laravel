<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WhatsappNotifService
{
    public function send(string $phone, string $message): bool
    {
        $token = config('services.fonnte.token');
        if (! $token) {
            Log::warning('Notifikasi WhatsApp dilewati karena FONNTE_TOKEN belum dikonfigurasi.');

            return false;
        }

        $response = Http::withHeaders(['Authorization' => $token])
            ->asForm()
            ->timeout(15)
            ->post(config('services.fonnte.endpoint'), [
                'target' => $phone,
                'message' => $message,
            ]);

        if (! $response->successful()) {
            Log::error('Gateway WhatsApp gagal mengirim notifikasi.', [
                'status' => $response->status(),
            ]);
            throw new RuntimeException('Gateway WhatsApp gagal mengirim pesan.');
        }

        return true;
    }
}
