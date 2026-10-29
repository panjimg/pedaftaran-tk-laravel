<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PPDB TK Ceria')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header class="border-b border-sky-100 bg-white/90">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->check() ? route('parent.dashboard') : route('home')) }}" class="flex items-center gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="" class="h-11 w-11 rounded-2xl object-contain">
                <span>
                    <span class="block text-lg font-black leading-tight text-slate-900">Taman Ceria</span>
                    <span class="text-xs font-bold tracking-wide text-slate-500">PENERIMAAN SISWA BARU</span>
                </span>
            </a>
            @auth
                <div class="flex items-center gap-3">
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden text-sm font-bold text-slate-600 hover:text-sky-600 sm:inline">Dashboard panitia</a>
                    @else
                        <a href="{{ route('parent.dashboard') }}" class="hidden text-sm font-bold text-slate-600 hover:text-sky-600 sm:inline">Dashboard pendaftar</a>
                    @endif
                    <span class="hidden text-sm font-bold text-slate-700 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="rounded-full border border-slate-200 px-4 py-2 text-sm font-extrabold text-slate-600 transition hover:border-coral hover:text-coral">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-extrabold text-slate-600 transition hover:border-sky-400 hover:text-sky-600">Masuk</a>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8 sm:py-12">
        @foreach (['success' => 'bg-emerald-50 text-emerald-800', 'info' => 'bg-sky-50 text-sky-800'] as $key => $styles)
            @if(session($key))
                <div class="mb-6 rounded-2xl px-5 py-4 text-sm font-bold {{ $styles }}">{{ session($key) }}</div>
            @endif
        @endforeach
        @if($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-100 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                <p class="font-extrabold">Yuk, periksa kembali:</p>
                <ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="mt-12 border-t border-sky-100 bg-white/70 py-7 text-center text-sm font-semibold text-slate-500">
        Dibuat dengan 💛 untuk perjalanan belajar yang menyenangkan.
    </footer>
    @if(session('snap_token') && config('services.midtrans.client_key'))
        <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            window.addEventListener('load', () => window.snap.pay(@json(session('snap_token')), {
                onSuccess: () => window.location.assign(@json(route('parent.payment.finish', ['wait' => 1]))),
                onPending: () => window.location.assign(@json(route('parent.dashboard'))),
                onError: () => window.location.assign(@json(route('parent.dashboard'))),
            }));
        </script>
    @endif
</body>
</html>
