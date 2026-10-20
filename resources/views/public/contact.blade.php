@extends('layouts.public')
@section('title', 'Kontak & Lokasi — '.config('school.name'))
@section('description', 'Hubungi sekretariat '.config('school.name').' untuk informasi PPDB, kunjungan, dan program sekolah.')
@section('content')
@php($whatsappNumber = preg_replace('/\D+/', '', config('school.phone')))
<section class="bg-emerald-50">
    <div class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
        <span class="section-eyebrow">Kontak & lokasi</span>
        <h1 class="mt-3 max-w-3xl text-4xl font-black leading-tight text-slate-900 sm:text-5xl">Kami senang bisa membantu Ayah Bunda.</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Tanyakan pendaftaran, program, atau jadwalkan kunjungan. Tim sekretariat siap menyambut.</p>
    </div>
</section>
<section class="mx-auto grid max-w-7xl gap-8 px-5 py-14 sm:py-20 lg:grid-cols-[.8fr_1.2fr]">
    <div class="space-y-5">
        <article class="soft-card p-6"><span class="icon-tile bg-sky-100">📍</span><h2 class="mt-4 font-black">Alamat sekolah</h2><p class="mt-2 text-sm leading-6 text-slate-600">{{ config('school.address') }}</p><a class="mt-3 inline-flex text-sm font-extrabold text-sky-600 hover:underline" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&query={{ urlencode(config('school.maps_query')) }}">Buka petunjuk arah <span class="ml-2">↗</span></a></article>
        <article class="soft-card p-6"><span class="icon-tile bg-emerald-100">💬</span><h2 class="mt-4 font-black">WhatsApp sekretariat</h2><p class="mt-2 text-sm text-slate-600">Kirim pertanyaan langsung kepada tim kami.</p><a class="mt-3 inline-flex font-extrabold text-emerald-700 hover:underline" href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer">{{ config('school.phone') }} <span class="ml-2">↗</span></a></article>
        <article class="soft-card p-6"><span class="icon-tile bg-yellow-100">🕘</span><h2 class="mt-4 font-black">Jam operasional</h2><p class="mt-2 text-sm text-slate-600">{{ config('school.office_hours') }}</p><p class="mt-1 text-sm text-slate-500">Hari libur nasional mengikuti pengumuman sekolah.</p></article>
        <article class="soft-card p-6"><span class="icon-tile bg-rose-100">✉️</span><h2 class="mt-4 font-black">Email</h2><a href="mailto:{{ config('school.email') }}" class="mt-2 inline-flex text-sm font-extrabold text-sky-700 hover:underline">{{ config('school.email') }}</a></article>
    </div>
    <div class="space-y-6">
        <div class="overflow-hidden rounded-3xl border-4 border-white shadow-card"><iframe title="Peta lokasi {{ config('school.name') }}" src="https://www.google.com/maps?q={{ urlencode(config('school.maps_query')) }}&output=embed" class="h-72 w-full border-0 sm:h-80" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
        <form class="soft-card p-6 sm:p-8" x-data="{ name: '', phone: '', message: '' }" @submit.prevent="window.open('https://wa.me/{{ $whatsappNumber }}?text=' + encodeURIComponent('Halo {{ config('school.name') }}, saya ' + name + '. Nomor WhatsApp: ' + phone + '. Pertanyaan: ' + message), '_blank', 'noopener')">
            <h2 class="text-2xl font-black">Kirim pertanyaan</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Isi pesan, lalu kami siapkan percakapan WhatsApp untuk Anda. Pesan tidak disimpan di situs ini.</p>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><label for="contact-name" class="form-label">Nama Ayah/Bunda</label><input id="contact-name" x-model="name" class="form-field" autocomplete="name" required maxlength="120"></div>
                <div><label for="contact-phone" class="form-label">Nomor WhatsApp</label><input id="contact-phone" x-model="phone" class="form-field" autocomplete="tel" type="tel" required maxlength="30"></div>
                <div class="sm:col-span-2"><label for="contact-message" class="form-label">Pertanyaan</label><textarea id="contact-message" x-model="message" class="form-field" rows="4" required maxlength="1000" placeholder="Saya ingin bertanya tentang..."></textarea></div>
            </div>
            <button class="button-primary mt-5 w-full" type="submit">Lanjutkan ke WhatsApp <span aria-hidden="true">↗</span></button>
        </form>
    </div>
</section>
@endsection
