@extends('layouts.public')
@section('title', 'Program & Kurikulum — '.config('school.name'))
@section('description', 'Kenali program TK-A dan TK-B, rutinitas belajar, serta kegiatan pengembangan diri di '.config('school.name').'.')
@section('content')
<section class="bg-sky-50">
    <div class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
        <span class="section-eyebrow">Program & kurikulum</span>
        <h1 class="mt-3 max-w-3xl text-4xl font-black leading-tight text-slate-900 sm:text-5xl">Bertumbuh dengan cara yang sesuai usia.</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Setiap kegiatan dirancang untuk menumbuhkan rasa ingin tahu, kemandirian, dan keterampilan sosial tanpa menghilangkan kegembiraan masa kanak-kanak.</p>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
    <div class="grid gap-6 lg:grid-cols-2">
        <article class="soft-card relative overflow-hidden p-7 sm:p-10">
            <span class="absolute right-5 top-2 text-7xl opacity-10" aria-hidden="true">🌱</span>
            <span class="rounded-full bg-sky-100 px-4 py-2 text-sm font-black text-sky-700">Kelompok usia 4–5 tahun</span>
            <h2 class="mt-5 text-3xl font-black">TK-A <span class="text-sky-500">· Kenali dunia</span></h2>
            <p class="mt-4 leading-7 text-slate-600">Mengenal lingkungan, membangun rutinitas positif, dan belajar mengungkapkan kebutuhan melalui kegiatan konkret yang sederhana.</p>
            <ul class="mt-6 space-y-3 text-sm font-bold text-slate-700">
                <li><span class="mr-2 text-emerald-500">✓</span>Motorik kasar dan halus melalui permainan</li>
                <li><span class="mr-2 text-emerald-500">✓</span>Bahasa, cerita, musik, dan ekspresi seni</li>
                <li><span class="mr-2 text-emerald-500">✓</span>Belajar antre, berbagi, dan merapikan alat</li>
            </ul>
        </article>
        <article class="soft-card relative overflow-hidden p-7 sm:p-10">
            <span class="absolute right-5 top-2 text-7xl opacity-10" aria-hidden="true">🚀</span>
            <span class="rounded-full bg-yellow-100 px-4 py-2 text-sm font-black text-yellow-800">Kelompok usia 5–6 tahun</span>
            <h2 class="mt-5 text-3xl font-black">TK-B <span class="text-amber-500">· Siap melangkah</span></h2>
            <p class="mt-4 leading-7 text-slate-600">Mengembangkan rasa percaya diri, pemecahan masalah, komunikasi, dan kesiapan belajar untuk transisi ke jenjang berikutnya.</p>
            <ul class="mt-6 space-y-3 text-sm font-bold text-slate-700">
                <li><span class="mr-2 text-emerald-500">✓</span>Proyek kelompok dan eksplorasi sederhana</li>
                <li><span class="mr-2 text-emerald-500">✓</span>Literasi dan numerasi awal yang menyenangkan</li>
                <li><span class="mr-2 text-emerald-500">✓</span>Kemandirian, tanggung jawab, dan empati</li>
            </ul>
        </article>
    </div>
    <p class="mt-5 text-xs leading-6 text-slate-500">Rentang usia merupakan panduan umum. Penempatan kelas mempertimbangkan usia anak pada awal tahun ajaran, kesiapan, dan konsultasi dengan sekolah.</p>
</section>
<section class="bg-white py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-5">
        <div class="max-w-2xl"><span class="section-eyebrow">Rutinitas harian</span><h2 class="section-title mt-3">Hari yang teratur, tetap penuh kejutan.</h2><p class="mt-4 leading-7 text-slate-600">Jadwal dapat menyesuaikan kelompok dan kalender sekolah. Setiap sesi memberi ruang untuk bergerak, bereksplorasi, dan beristirahat.</p></div>
        <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['08.00', 'Sambut & bermain bebas', 'Menyapa teman dan memilih kegiatan pembuka.', '👋'],
                ['08.30', 'Lingkaran pagi', 'Berbagi cerita, lagu, dan mengenal tema hari ini.', '🎵'],
                ['09.00', 'Eksplorasi tematik', 'Mencoba, mengamati, membuat karya, dan bertanya.', '🔍'],
                ['10.00', 'Gerak & istirahat', 'Bermain aktif, makan bekal, dan bersiap pulang.', '🍎'],
            ] as $activity)
                <article class="rounded-3xl bg-cream p-6"><span class="text-3xl">{{ $activity[3] }}</span><p class="mt-4 text-xs font-black uppercase tracking-widest text-sky-600">{{ $activity[0] }}</p><h3 class="mt-1 text-lg font-black">{{ $activity[1] }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ $activity[2] }}</p></article>
            @endforeach
        </div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
    <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
        <div><span class="section-eyebrow">Kegiatan pengembangan diri</span><h2 class="section-title mt-3">Banyak cara untuk menemukan minat.</h2><p class="mt-4 leading-7 text-slate-600">Pilihan kegiatan disesuaikan dengan program semester dan ketersediaan sekolah.</p></div>
        <div class="grid grid-cols-2 gap-3">
            @foreach([['🎨', 'Seni & kreasi', 'bg-rose-50'], ['⚽', 'Gerak & olahraga', 'bg-sky-50'], ['🌿', 'Eksplorasi alam', 'bg-emerald-50'], ['🎭', 'Musik & ekspresi', 'bg-yellow-50']] as $activity)
                <div class="rounded-2xl {{ $activity[2] }} p-5"><span class="text-3xl">{{ $activity[0] }}</span><p class="mt-3 font-black">{{ $activity[1] }}</p></div>
            @endforeach
        </div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 pb-4"><div class="rounded-[2rem] bg-slate-900 px-7 py-10 text-center text-white sm:px-12"><h2 class="text-2xl font-black sm:text-3xl">Cari tahu program yang cocok untuk si kecil?</h2><p class="mt-3 text-slate-300">Tim kami siap membantu Ayah Bunda mengenal sekolah lebih dekat.</p><a href="{{ route('public.contact') }}" class="mt-6 inline-flex rounded-full bg-sunshine px-6 py-3 font-black text-slate-900 transition hover:scale-105">Tanya sekolah <span class="ml-2">→</span></a></div></section>
@endsection
