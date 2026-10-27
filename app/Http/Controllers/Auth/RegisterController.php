<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\RegistrationBatch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $batch = RegistrationBatch::open()->first();
        if (! $batch) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Pendaftaran belum dibuka. Silakan coba kembali nanti.']);
        }

        $user = DB::transaction(function () use ($data, $batch) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'role' => 'parent',
            ]);

            $registration = Registration::create([
                'registration_number' => 'TK-'.now()->year.'-'.Str::upper(Str::random(8)),
                'user_id' => $user->id,
                'batch_id' => $batch->id,
                'target_class' => 'TK-A',
                'status' => 'PENDING_PAYMENT',
            ]);

            $user->setRelation('registration', $registration);

            return $user;
        });

        Auth::login($user);
        $user->sendEmailVerificationCode();

        return redirect()->route('verification.notice');
    }

    public function verifyEmail(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        if (! $request->user()->verifyEmailCode($data['code'])) {
            return back()->withErrors([
                'code' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Minta kode baru lalu coba lagi.',
            ]);
        }

        return redirect()->route($request->user()->isAdmin() ? 'admin.dashboard' : 'parent.dashboard')
            ->with('success', 'Email berhasil diverifikasi. Akun Anda sudah aktif.');
    }

    public function resendVerificationCode(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route($request->user()->isAdmin() ? 'admin.dashboard' : 'parent.dashboard');
        }

        $request->user()->sendEmailVerificationCode();

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();

        $destination = $request->user()->isAdmin() ? route('admin.dashboard') : route('parent.dashboard');

        return redirect()->intended($destination);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
