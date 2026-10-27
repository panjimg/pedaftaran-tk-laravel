<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string', 'current_password'],
            'confirm_delete' => ['accepted'],
        ]);

        $user = $request->user();
        $registrations = $user->registrations()->with('documents')->get();
        $filePaths = $registrations->flatMap(
            fn ($registration) => $registration->documents->pluck('file_path')
        )->all();

        if ($filePaths && ! Storage::disk('local')->delete($filePaths)) {
            Log::error('Berkas pendaftaran gagal dihapus saat akun dihapus.', [
                'user_id' => $user->id,
            ]);

            return back()->withErrors([
                'account' => 'Akun belum dihapus karena berkas pendaftaran gagal dibersihkan. Silakan coba lagi.',
            ]);
        }

        DB::transaction(fn () => $user->delete());

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Akun dan data pendaftaran Anda berhasil dihapus.');
    }
}
