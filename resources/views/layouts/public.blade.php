<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f8fafc">
    <title>@yield('title', config('school.name').' — PPDB')</title>
    <meta name="description" content="@yield('description', 'Temani langkah pertama si kecil belajar dan bertumbuh bersama '.config('school.name').'.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream text-slate-800 antialiased">
    <div class="bg-sky-500 px-4 py-2 text-center text-xs font-extrabold text-white sm:text-sm">
        <span class="mr-1" aria-hidden="true">☀️</span> Penerimaan siswa baru — tumbuh, bermain, dan belajar bersama!
    </div>
    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 shadow-sm backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3" aria-label="Navigasi utama" x-data="{ menuOpen: false }">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('school.name') }} — Beranda">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-100 text-2xl" aria-hidden="true">🌈</span>
                <span><span class="block text-lg font-black leading-tight text-slate-900">{{ config('school.name') }}</span><span class="text-[10px] font-extrabold tracking-[.18em] text-slate-400">BELAJAR PENUH CERIA</span></span>
            </a>
            <button type="button" class="rounded-xl border border-slate-200 px-3 py-2 text-xl md:hidden" aria-label="Buka menu" :aria-expanded="menuOpen" @click="menuOpen = !menuOpen">☰</button>
            <div class="hidden items-center gap-7 md:flex">
                <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link" href="{{ route('public.program') }}">Program</a>
                <a class="nav-link" href="{{ route('public.fees') }}">Biaya PPDB</a>
                <a class="nav-link" href="{{ route('public.facilities') }}">Fasilitas</a>
                <a class="nav-link" href="{{ route('public.contact') }}">Kontak</a>
                @auth
                    <a class="button-primary !px-5 !py-2.5" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('parent.dashboard') }}">Dashboard <span aria-hidden="true">→</span></a>
                @else
                    <a class="button-primary !px-5 !py-2.5" href="{{ route('register') }}">Daftar Sekarang <span aria-hidden="true">→</span></a>
                @endauth
            </div>
            <div x-cloak x-show="menuOpen" x-transition class="absolute left-0 right-0 top-full space-y-1 border-t border-slate-100 bg-white p-4 shadow-lg md:hidden">
                <a class="mobile-nav-link" href="{{ route('home') }}">Beranda</a>
                <a class="mobile-nav-link" href="{{ route('public.program') }}">Program</a>
                <a class="mobile-nav-link" href="{{ route('public.fees') }}">Biaya PPDB</a>
                <a class="mobile-nav-link" href="{{ route('public.facilities') }}">Fasilitas</a>
                <a class="mobile-nav-link" href="{{ route('public.contact') }}">Kontak</a>
                @auth
                    <a class="button-primary mt-2 w-full" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('parent.dashboard') }}">Dashboard <span aria-hidden="true">→</span></a>
                @else
                    <a class="button-primary mt-2 w-full" href="{{ route('register') }}">Daftar Sekarang <span aria-hidden="true">→</span></a>
                @endauth
            </div>
        </nav>
    </header>
    <main>
        @foreach (['success' => 'bg-emerald-50 text-emerald-800', 'info' => 'bg-sky-50 text-sky-800'] as $key => $styles)
            @if(session($key))
                <div class="mx-auto mt-5 max-w-7xl rounded-2xl px-5 py-4 text-sm font-bold {{ $styles }}">{{ session($key) }}</div>
            @endif
        @endforeach
        @yield('content')
    </main>
    <footer class="mt-20 bg-slate-900 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3"><span class="grid h-12 w-12 place-items-center rounded-2xl bg-white/10 text-2xl">🌈</span><span class="text-xl font-black">{{ config('school.name') }}</span></a>
                <p class="mt-4 max-w-md text-sm leading-7 text-slate-300">{{ config('school.tagline') }} Kami percaya setiap anak punya cara istimewa untuk tumbuh.</p>
            </div>
            <div>
                <h2 class="font-black">Jelajahi</h2>
                <div class="mt-4 grid gap-3 text-sm font-bold text-slate-300">
                    <a class="hover:text-sunshine" href="{{ route('public.program') }}">Program & kurikulum</a>
                    <a class="hover:text-sunshine" href="{{ route('public.fees') }}">Biaya & gelombang</a>
                    <a class="hover:text-sunshine" href="{{ route('public.facilities') }}">Fasilitas sekolah</a>
                    <a class="hover:text-sunshine" href="{{ route('public.contact') }}">Hubungi kami</a>
                </div>
            </div>
            <div>
                <h2 class="font-black">Kunjungi kami</h2>
                <p class="mt-4 text-sm leading-7 text-slate-300">{{ config('school.address') }}</p>
                <p class="mt-2 text-sm text-slate-300">{{ config('school.office_hours') }}</p>
                <a class="mt-4 inline-flex font-extrabold text-sunshine hover:underline" href="https://wa.me/{{ preg_replace('/\D+/', '', config('school.phone')) }}">WhatsApp sekolah <span class="ml-2" aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="border-t border-white/10 px-5 py-5 text-center text-xs font-semibold text-slate-400">© {{ now()->year }} {{ config('school.name') }}. Belajar dengan hati, tumbuh dengan gembira.</div>
    </footer>
</body>
</html>
