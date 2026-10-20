@extends('layouts.app')
@section('title', 'Daftar akun — Taman Ceria')
@section('content')
<div class="mx-auto grid max-w-5xl items-center gap-10 lg:grid-cols-2">
    <section class="py-4">
        <span class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-extrabold text-yellow-800">🎈 Pendaftaran Tahun Ajaran Baru</span>
        <h1 class="mt-5 text-4xl font-black leading-tight text-slate-900 sm:text-5xl">Langkah kecil,<br><span class="text-sky-500">masa depan ceria.</span></h1>
        <p class="mt-5 max-w-lg text-lg leading-8 text-slate-600">Mulai perjalanan si kecil bersama lingkungan belajar yang hangat, aman, dan penuh eksplorasi.</p>
        <div class="mt-8 flex flex-wrap gap-3 text-sm font-bold text-slate-600">
            <span class="rounded-full bg-white px-4 py-2 shadow-sm">🧩 Formulir mudah</span>
            <span class="rounded-full bg-white px-4 py-2 shadow-sm">💌 Info transparan</span>
            <span class="rounded-full bg-white px-4 py-2 shadow-sm">🌱 Belajar menyenangkan</span>
        </div>
    </section>
    <section class="soft-card p-7 sm:p-9">
        <h2 class="text-2xl font-black text-slate-900">Buat akun orang tua</h2>
        <p class="mt-2 text-sm text-slate-500">Isi data berikut untuk mendapatkan nomor pendaftaran.</p>
        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf
            <div><label class="form-label" for="name">Nama lengkap orang tua</label><input class="form-field" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
            <div><label class="form-label" for="email">Email aktif</label><input class="form-field" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
            <div><label class="form-label" for="phone">Nomor WhatsApp</label><input class="form-field" id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="form-label" for="password">Kata sandi</label><input class="form-field" id="password" name="password" type="password" autocomplete="new-password" required></div>
                <div><label class="form-label" for="password_confirmation">Ulangi kata sandi</label><input class="form-field" id="password_confirmation" name="password_confirmation" type="password" required></div>
            </div>
            <div class="pt-2"><x-ui.button class="w-full">Buat akun & mulai daftar <span aria-hidden="true">→</span></x-ui.button></div>
        </form>
        <p class="mt-5 text-center text-sm text-slate-500">Sudah punya akun? <a class="font-extrabold text-sky-600 hover:underline" href="{{ route('login') }}">Masuk di sini</a></p>
    </section>
</div>
@endsection
