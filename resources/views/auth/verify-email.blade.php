@extends('layouts.app')
@section('title', 'Verifikasi email — Taman Ceria')
@section('content')
<section class="soft-card mx-auto max-w-xl p-8 text-center sm:p-10">
    <span class="text-5xl">💌</span>
    <h1 class="mt-4 text-3xl font-black">Satu langkah lagi!</h1>
    <p class="mt-3 leading-7 text-slate-600">Kami mengirim tautan verifikasi ke <strong>{{ auth()->user()->email }}</strong>. Buka email tersebut untuk mengaktifkan akun dan melanjutkan pendaftaran.</p>
    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">@csrf<x-ui.button variant="yellow">Kirim ulang email</x-ui.button></form>
</section>
@endsection
