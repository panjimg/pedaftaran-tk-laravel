@extends('layouts.app')
@section('title', 'Verifikasi email — Taman Ceria')
@section('content')
<section class="soft-card mx-auto max-w-xl p-8 text-center sm:p-10">
    <span class="text-5xl">💌</span>
    <h1 class="mt-4 text-3xl font-black">Satu langkah lagi!</h1>
    <p class="mt-3 leading-7 text-slate-600">Masukkan kode OTP yang kami kirim ke <strong>{{ auth()->user()->email }}</strong> untuk mengaktifkan akun. Kode berlaku selama 10 menit.</p>
    <form method="POST" action="{{ route('verification.verify') }}" class="mt-6 space-y-4">
        @csrf
        <div class="text-left">
            <label class="form-label" for="code">Kode OTP</label>
            <input class="form-field text-center text-2xl font-black tracking-[0.5em]" id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus>
            @error('code')<p class="mt-2 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <x-ui.button variant="yellow" class="w-full">Aktifkan akun</x-ui.button>
    </form>
    <form method="POST" action="{{ route('verification.send') }}" class="mt-4">@csrf<x-ui.button variant="yellow">Kirim ulang kode OTP</x-ui.button></form>
</section>
@endsection
