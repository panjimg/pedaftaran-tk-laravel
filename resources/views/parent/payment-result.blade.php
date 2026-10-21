@extends('layouts.app')
@section('title', 'Status pembayaran — Taman Ceria')
@section('content')
<section class="soft-card mx-auto max-w-xl p-8 text-center">
    <span class="text-5xl">💳</span><h1 class="mt-4 text-3xl font-black">Status pembayaran</h1>
    <p class="mt-3 text-slate-600">Status transaksi: <strong>{{ $status }}</strong>. Kami akan memperbarui pendaftaran setelah menerima konfirmasi resmi dari payment gateway.</p>
    @if($waitForConfirmation)
        <p class="mt-3 text-sm text-slate-500">Pembayaran sedang dikonfirmasi. Halaman ini akan diperiksa kembali secara otomatis.</p>
        <script>
            window.setTimeout(() => {
                const url = new URL(@json(route('parent.payment.finish')), window.location.origin);
                url.searchParams.set('wait', '1');
                url.searchParams.set('attempt', @json($attempt + 1));
                window.location.replace(url);
            }, 2500);
        </script>
    @endif
    <a href="{{ route('parent.dashboard') }}" class="mt-6 inline-flex rounded-full bg-sky-500 px-6 py-3 font-extrabold text-white">Kembali ke dashboard</a>
</section>
@endsection
