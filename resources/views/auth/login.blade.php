@extends('layouts.app')
@section('title', 'Masuk — Taman Ceria')
@section('content')
<section class="soft-card mx-auto max-w-lg p-8 sm:p-10">
    <div class="text-center"><span class="text-4xl">👋</span><h1 class="mt-3 text-3xl font-black">Selamat datang kembali!</h1><p class="mt-2 text-slate-500">Masuk untuk melanjutkan perjalanan PPDB.</p></div>
    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf
        <div><label class="form-label" for="email">Email</label><input class="form-field" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
        <div><label class="form-label" for="password">Kata sandi</label><input class="form-field" id="password" name="password" type="password" required></div>
        <label class="flex items-center gap-2 text-sm font-semibold text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-sky-500"> Ingat saya</label>
        <x-ui.button class="w-full">Masuk ke akun</x-ui.button>
    </form>
    <p class="mt-5 text-center text-sm text-slate-500">Belum punya akun? <a class="font-extrabold text-sky-600 hover:underline" href="{{ route('register') }}">Daftar sekarang</a></p>
</section>
@endsection
