@extends('layouts.public')
@section('title', config('school.name').' — Tempat kecil bertumbuh')
@section('content')
<section class="overflow-hidden bg-sky-50">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 sm:py-20 lg:grid-cols-[1.05fr_.95fr] lg:py-24">
        <div class="relative z-10">
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-extrabold text-sky-700 shadow-sm"><span aria-hidden="true">✨</span> Sekolah ramah anak, hati orang tua tenang</span>
            <h1 class="mt-6 max-w-2xl text-5xl font-black leading-[1.08] tracking-tight text-slate-900 sm:text-6xl">Tempat kecil bertumbuh, <span class="text-sky-500">mimpi besar</span> bermula.</h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">Hari-hari penuh bermain, mencoba hal baru, dan menemukan teman. Yuk, temani langkah pertama si kecil bersama {{ config('school.name') }}.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="button-primary">Daftar Sekarang <span aria-hidden="true">→</span></a>
                <a href="{{ route('public.program') }}" class="button-secondary">Jelajahi Program <span aria-hidden="true">↗</span></a>
            </div>
            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm font-bold text-slate-600">
                <span><span class="mr-1 text-emerald-500" aria-hidden="true">✓</span> Pendampingan penuh kasih</span>
                <span><span class="mr-1 text-emerald-500" aria-hidden="true">✓</span> Aman untuk bereksplorasi</span>
            </div>
        </div>
        <div class="relative mx-auto w-full max-w-xl">
            <div class="absolute -right-2 top-3 h-24 w-24 rounded-full bg-sunshine/80 blur-sm"></div>
            <div class="absolute -bottom-4 -left-5 h-28 w-28 rounded-full bg-coral/30"></div>
            <div class="relative rounded-[2.5rem] bg-gradient-to-br from-sky-200 via-teal-100 to-yellow-100 p-5 shadow-card sm:p-8">
                <div class="overflow-hidden rounded-[2rem] border-8 border-white bg-white shadow-xl">
                    <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1000&q=85" alt="Anak-anak bermain dan belajar bersama" class="h-[330px] w-full object-cover sm:h-[410px]" fetchpriority="high">
                </div>
                <div class="absolute -left-4 top-12 rounded-2xl bg-white px-4 py-3 shadow-card sm:-left-8"><span class="text-2xl" aria-hidden="true">🧩</span><span class="ml-2 text-sm font-black">Belajar sambil bermain</span></div>
                <div class="absolute -bottom-4 right-2 rounded-2xl bg-white px-4 py-3 shadow-card sm:right-4"><span class="text-2xl" aria-hidden="true">💛</span><span class="ml-2 text-sm font-black">Setiap anak istimewa</span></div>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-16 sm:py-20">
    <div class="grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:items-end">
        <div>
            <span class="section-eyebrow">Halo, Ayah Bunda!</span>
            <h2 class="section-title mt-3">Tahun-tahun pertama yang penuh arti.</h2>
        </div>
        <p class="max-w-2xl text-base leading-8 text-slate-600">Masa kanak-kanak adalah waktu terbaik untuk mengenal dunia. Di sini, anak belajar mandiri, berani bertanya, bekerja sama, dan mengenali emosinya melalui pengalaman yang menyenangkan.</p>
    </div>
    <div class="mt-10 grid gap-5 md:grid-cols-3">
        <article class="soft-card p-7"><span class="icon-tile bg-yellow-100">🎨</span><h3 class="mt-5 text-xl font-black">Belajar lewat bermain</h3><p class="mt-3 text-sm leading-7 text-slate-600">Kegiatan tematik, eksplorasi, dan kreasi membantu anak memahami hal baru dengan cara yang alami.</p></article>
        <article class="soft-card p-7"><span class="icon-tile bg-sky-100">👩‍🏫</span><h3 class="mt-5 text-xl font-black">Guru yang mendampingi</h3><p class="mt-3 text-sm leading-7 text-slate-600">Pendidik hangat dan berpengalaman memperhatikan perkembangan unik setiap anak.</p></article>
        <article class="soft-card p-7"><span class="icon-tile bg-rose-100">🛡️</span><h3 class="mt-5 text-xl font-black">Ruang tumbuh yang aman</h3><p class="mt-3 text-sm leading-7 text-slate-600">Lingkungan terawat dan rutinitas positif membuat anak nyaman saat belajar dan berinteraksi.</p></article>
    </div>
</section>

<section class="bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-5">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div><span class="section-eyebrow">Pendaftaran PPDB</span><h2 class="section-title mt-3">Mulai petualangan barunya!</h2></div>
            <a href="{{ route('public.fees') }}" class="font-extrabold text-sky-600 hover:underline">Lihat biaya & jadwal <span aria-hidden="true">→</span></a>
        </div>
        @if($batches->isNotEmpty())
            <div class="mt-8 grid gap-5 md:grid-cols-2">
                @foreach($batches as $batch)
                    @php
                        $remainingTka = max(0, $batch->quota_tka - $batch->occupied_tka);
                        $remainingTkb = max(0, $batch->quota_tkb - $batch->occupied_tkb);
                        $isOpen = $batch->start_date->lte(today()) && $batch->end_date->gte(today());
                    @endphp
                    <article class="soft-card overflow-hidden">
                        <div class="flex flex-wrap items-start justify-between gap-3 bg-gradient-to-r from-sky-50 to-yellow-50 p-6">
                            <div><p class="text-xs font-extrabold uppercase tracking-widest text-sky-600">{{ $batch->academicYear->year_name }}</p><h3 class="mt-1 text-2xl font-black">{{ $batch->batch_name }}</h3></div>
                            <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $isOpen ? 'bg-emerald-100 text-emerald-800' : 'bg-yellow-100 text-yellow-800' }}">{{ $isOpen ? 'Pendaftaran dibuka' : 'Segera dibuka' }}</span>
                        </div>
                        <div class="p-6">
                            <p class="text-sm font-bold text-slate-500">Jadwal {{ $batch->start_date->locale('id')->translatedFormat('d M Y') }} – {{ $batch->end_date->locale('id')->translatedFormat('d M Y') }}</p>
                            @if($isOpen)
                                <div class="mt-5 grid grid-cols-2 gap-3" x-data="ppdbCountdown('{{ $batch->end_date->endOfDay()->toIso8601String() }}')" x-init="start()">
                                    <div class="rounded-2xl bg-sky-50 p-4"><p class="text-xs font-extrabold text-slate-500">Sisa kuota TK-A</p><p class="mt-1 text-2xl font-black text-sky-700">{{ $remainingTka }} <span class="text-sm font-bold text-slate-500">anak</span></p></div>
                                    <div class="rounded-2xl bg-rose-50 p-4"><p class="text-xs font-extrabold text-slate-500">Sisa kuota TK-B</p><p class="mt-1 text-2xl font-black text-rose-600">{{ $remainingTkb }} <span class="text-sm font-bold text-slate-500">anak</span></p></div>
                                    <p class="col-span-2 text-xs font-bold text-slate-500" x-text="label"></p>
                                </div>
                            @else
                                <div class="mt-5 grid grid-cols-2 gap-3">
                                    <div class="rounded-2xl bg-sky-50 p-4"><p class="text-xs font-extrabold text-slate-500">Kuota TK-A</p><p class="mt-1 text-xl font-black text-sky-700">{{ $remainingTka }} / {{ $batch->quota_tka }}</p></div>
                                    <div class="rounded-2xl bg-rose-50 p-4"><p class="text-xs font-extrabold text-slate-500">Kuota TK-B</p><p class="mt-1 text-xl font-black text-rose-600">{{ $remainingTkb }} / {{ $batch->quota_tkb }}</p></div>
                                </div>
                            @endif
                            @if($isOpen)<a href="{{ route('register') }}" class="button-primary mt-5 w-full">Daftar gelombang ini <span aria-hidden="true">→</span></a>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-8 rounded-3xl bg-sky-50 p-8 text-center"><span class="text-4xl" aria-hidden="true">🌱</span><h3 class="mt-3 text-xl font-black">Informasi gelombang segera hadir</h3><p class="mt-2 text-sm text-slate-600">Hubungi sekretariat untuk mendapatkan kabar pembukaan pendaftaran berikutnya.</p><a href="{{ route('public.contact') }}" class="mt-4 inline-flex font-extrabold text-sky-700 hover:underline">Tanya sekretariat <span class="ml-2" aria-hidden="true">→</span></a></div>
        @endif
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-16 sm:py-20">
    <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end"><div><span class="section-eyebrow">Hari-hari penuh cerita</span><h2 class="section-title mt-3">Belajar, bermain, berteman.</h2></div><a href="{{ route('public.facilities') }}" class="font-extrabold text-sky-600 hover:underline">Lihat fasilitas <span aria-hidden="true">→</span></a></div>
    <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
        <img class="gallery-photo col-span-2 h-64 md:row-span-2 md:h-full" src="https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=900&q=80" alt="Anak-anak beraktivitas di alam" loading="lazy">
        <img class="gallery-photo h-40 md:h-52" src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80" alt="Kegiatan belajar bersama di kelas" loading="lazy">
        <img class="gallery-photo h-40 md:h-52" src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80" alt="Anak bermain dengan gembira" loading="lazy">
        <img class="gallery-photo col-span-2 h-44 md:col-span-2 md:h-56" src="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?auto=format&fit=crop&w=900&q=80" alt="Anak-anak mengeksplorasi lingkungan" loading="lazy">
    </div>
</section>

<section class="bg-yellow-50 py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-5">
        <div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Cerita dari Ayah Bunda</span><h2 class="section-title mt-3">Hati tenang, anak senang.</h2></div>
        <div class="mt-9 grid gap-5 md:grid-cols-3">
            @foreach([
                ['quote' => 'Setiap hari pulang sekolah selalu punya cerita baru. Anak saya jadi lebih berani mencoba hal-hal baru.', 'name' => 'Bunda Alya', 'class' => 'Orang tua TK-A'],
                ['quote' => 'Gurunya sabar dan komunikatif. Kami merasa dilibatkan dalam setiap perkembangan anak.', 'name' => 'Ayah Rafi', 'class' => 'Orang tua TK-B'],
                ['quote' => 'Lingkungan sekolahnya nyaman. Si kecil berangkat dengan semangat dan pulang dengan senyum.', 'name' => 'Bunda Nara', 'class' => 'Orang tua TK-A'],
            ] as $testimonial)
                <figure class="rounded-3xl bg-white p-7 shadow-sm"><div class="text-lg tracking-widest text-yellow-400" aria-label="5 dari 5 bintang">★★★★★</div><blockquote class="mt-4 text-sm leading-7 text-slate-600">“{{ $testimonial['quote'] }}”</blockquote><figcaption class="mt-6 flex items-center gap-3"><span class="grid h-11 w-11 place-items-center rounded-full bg-sky-100 text-xl">😊</span><span><span class="block font-black">{{ $testimonial['name'] }}</span><span class="text-xs font-bold text-slate-500">{{ $testimonial['class'] }}</span></span></figcaption></figure>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-3xl px-5 py-16 sm:py-20">
    <div class="text-center"><span class="section-eyebrow">FAQ</span><h2 class="section-title mt-3">Ada yang ingin ditanyakan?</h2></div>
    <div class="mt-8 space-y-3" x-data="{ active: 0 }">
        @foreach([
            ['Apa perbedaan TK-A dan TK-B?', 'TK-A umumnya untuk anak usia 4–5 tahun dan TK-B untuk usia 5–6 tahun. Penempatan akhir menyesuaikan usia, kesiapan, serta hasil konsultasi dengan sekolah.'],
            ['Dokumen apa yang perlu disiapkan?', 'Siapkan akta kelahiran, Kartu Keluarga, dan pasfoto anak. Dokumen diunggah melalui portal pendaftaran setelah pembayaran formulir.'],
            ['Bagaimana cara mengetahui kuota dan biaya terbaru?', 'Jadwal, kuota, dan rincian biaya ditampilkan di halaman Biaya PPDB dan diperbarui mengikuti informasi gelombang aktif.'],
            ['Bagaimana tahapan pendaftarannya?', 'Buat akun orang tua, verifikasi email, bayar formulir, lengkapi data dan dokumen anak, lalu pantau proses verifikasi dari dashboard.'],
        ] as $index => $faq)
            <article class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm"><button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-5 text-left font-black" @click="active = active === {{ $index + 1 }} ? 0 : {{ $index + 1 }}" :aria-expanded="active === {{ $index + 1 }}"><span>{{ $faq[0] }}</span><span class="text-xl text-sky-500" x-text="active === {{ $index + 1 }} ? '−' : '+'"></span></button><div x-cloak x-show="active === {{ $index + 1 }}" x-transition class="px-5 pb-5 text-sm leading-7 text-slate-600">{{ $faq[1] }}</div></article>
        @endforeach
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 pb-4">
    <div class="flex flex-col items-center justify-between gap-6 rounded-[2rem] bg-sky-500 px-7 py-10 text-white sm:flex-row sm:px-12">
        <div><p class="text-sm font-extrabold text-sky-100">Langkah pertama dimulai dari sini</p><h2 class="mt-2 text-3xl font-black">Yuk, tumbuh ceria bersama!</h2></div>
        <a href="{{ route('register') }}" class="rounded-full bg-white px-6 py-3 font-black text-sky-700 shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl">Mulai pendaftaran <span aria-hidden="true">→</span></a>
    </div>
</section>
@endsection
