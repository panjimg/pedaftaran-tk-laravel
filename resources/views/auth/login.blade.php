@extends('layouts.app')
@section('title', 'Masuk — Taman Ceria')
@section('content')
<section class="soft-card mx-auto max-w-lg p-8 sm:p-10">
    <div class="text-center"><span class="text-4xl">👋</span><h1 class="mt-3 text-3xl font-black">Selamat datang kembali!</h1><p class="mt-2 text-slate-500">Masuk untuk melanjutkan perjalanan PPDB.</p></div>
    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf
        <div><label class="form-label" for="email">Email</label><input class="form-field" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
        <div x-data="{ showPassword: false }">
            <label class="form-label" for="password">Kata sandi</label>
            <div class="relative">
                <input class="form-field pr-12" id="password" name="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" required>
                <button type="button" class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 hover:text-sky-600" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'" :aria-pressed="showPassword" title="Lihat atau sembunyikan kata sandi">
                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.75 9.75-6.75S21.75 12 21.75 12 18.25 18.75 12 18.75 2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg x-cloak x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.09A10.7 10.7 0 0 1 12 4.88c6.25 0 9.75 7.12 9.75 7.12a16.7 16.7 0 0 1-3.1 3.86M6.61 6.61C3.85 8.53 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.15 0 2.2-.28 3.15-.74" />
                    </svg>
                </button>
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm font-semibold text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-sky-500"> Ingat saya</label>
        <x-ui.button class="w-full">Masuk ke akun</x-ui.button>
    </form>
    <p class="mt-5 text-center text-sm text-slate-500">Belum punya akun? <a class="font-extrabold text-sky-600 hover:underline" href="{{ route('register') }}">Daftar sekarang</a></p>
</section>
@endsection
