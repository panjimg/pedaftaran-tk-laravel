@extends('layouts.public')
@section('title', 'Fasilitas & Galeri — '.config('school.name'))
@section('description', 'Kenali ruang belajar dan fasilitas bermain yang mendukung anak tumbuh dengan aman dan gembira.')
@section('content')
<section class="bg-rose-50">
    <div class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
        <span class="section-eyebrow">Fasilitas & galeri</span>
        <h1 class="mt-3 max-w-3xl text-4xl font-black leading-tight text-slate-900 sm:text-5xl">Ruang aman untuk mencoba, bergerak, dan berkarya.</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Lingkungan belajar dirancang agar anak merasa nyaman, punya ruang bereksplorasi, dan bisa menikmati kebersamaan setiap hari.</p>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['🧸', 'Ruang kelas ramah anak', 'Ruang belajar tertata untuk kegiatan kelompok, bermain peran, dan karya kreatif.', 'bg-sky-50'],
            ['🛝', 'Area bermain indoor & outdoor', 'Kesempatan bergerak dan bermain dengan pengawasan pendidik.', 'bg-yellow-50'],
            ['📚', 'Sudut baca anak', 'Buku cerita dan waktu membaca bersama untuk memupuk kecintaan pada cerita.', 'bg-rose-50'],
            ['🔬', 'Sudut sains & kreasi', 'Aktivitas sederhana untuk mengamati, bertanya, mencoba, dan membuat sesuatu.', 'bg-emerald-50'],
        ] as $facility)
            <article class="soft-card p-6"><span class="icon-tile {{ $facility[3] }}">{{ $facility[0] }}</span><h2 class="mt-5 text-lg font-black">{{ $facility[1] }}</h2><p class="mt-2 text-sm leading-6 text-slate-600">{{ $facility[2] }}</p></article>
        @endforeach
    </div>
</section>
<section class="bg-white py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-5">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><span class="section-eyebrow">Sekilas keseharian</span><h2 class="section-title mt-3">Momen kecil yang bermakna.</h2></div><p class="max-w-lg text-sm leading-7 text-slate-600">Foto berikut adalah ilustrasi suasana belajar. Lengkapi galeri dengan dokumentasi resmi sekolah sebelum situs dipublikasikan.</p></div>
        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3">
            <figure class="gallery-card"><img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=80" alt="Suasana belajar di ruang kelas" loading="lazy"><figcaption>Belajar bersama di kelas</figcaption></figure>
            <figure class="gallery-card"><img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=900&q=80" alt="Anak-anak tersenyum saat bermain" loading="lazy"><figcaption>Bermain dan berteman</figcaption></figure>
            <figure class="gallery-card"><img src="https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=900&q=80" alt="Anak beraktivitas di luar ruangan" loading="lazy"><figcaption>Jelajah alam sekitar</figcaption></figure>
            <figure class="gallery-card"><img src="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?auto=format&fit=crop&w=900&q=80" alt="Kegiatan eksplorasi bersama" loading="lazy"><figcaption>Serunya bereksplorasi</figcaption></figure>
            <figure class="gallery-card"><img src="https://images.unsplash.com/photo-1544776193-352d25ca82cd?auto=format&fit=crop&w=900&q=80" alt="Kegiatan menggambar dan berkreasi" loading="lazy"><figcaption>Waktunya berkreasi</figcaption></figure>
            <figure class="gallery-card"><img src="https://images.unsplash.com/photo-1503919005314-30d93d07d823?auto=format&fit=crop&w=900&q=80" alt="Anak-anak bermain di sekolah" loading="lazy"><figcaption>Hari penuh keceriaan</figcaption></figure>
        </div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 pt-14"><div class="rounded-[2rem] bg-sky-500 px-7 py-10 text-center text-white sm:px-12"><h2 class="text-2xl font-black sm:text-3xl">Ingin melihat sekolah secara langsung?</h2><p class="mt-3 text-sky-100">Hubungi kami untuk bertanya tentang kunjungan dan kegiatan sekolah.</p><a href="{{ route('public.contact') }}" class="mt-6 inline-flex rounded-full bg-white px-6 py-3 font-black text-sky-700 transition hover:scale-105">Atur kunjungan <span class="ml-2">→</span></a></div></section>
@endsection
