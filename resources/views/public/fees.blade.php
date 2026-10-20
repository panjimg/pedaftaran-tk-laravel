@extends('layouts.public')
@section('title', 'Biaya & Gelombang PPDB — '.config('school.name'))
@section('description', 'Lihat rincian biaya pendaftaran dan jadwal gelombang PPDB TK yang transparan.')
@section('content')
<section class="bg-yellow-50">
    <div class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
        <span class="section-eyebrow">Biaya & gelombang PPDB</span>
        <h1 class="mt-3 max-w-3xl text-4xl font-black leading-tight text-slate-900 sm:text-5xl">Info jelas, persiapan lebih tenang.</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Biaya ditampilkan sesuai gelombang pendaftaran. Nilai final mengikuti ketentuan sekolah pada saat pendaftaran.</p>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-14 sm:py-20">
    <div class="grid gap-8 lg:grid-cols-[.72fr_1.28fr]">
        <div><span class="section-eyebrow">Rincian biaya</span><h2 class="section-title mt-3">Apa saja yang perlu disiapkan?</h2><p class="mt-4 text-sm leading-7 text-slate-600">Biaya daftar ulang ditagihkan setelah calon siswa dinyatakan diterima. SPP bulanan berikutnya mengikuti jadwal pembayaran sekolah.</p>
            <div class="mt-6 rounded-2xl bg-sky-50 p-5"><p class="font-black text-sky-800">Butuh penjelasan lebih lanjut?</p><a href="{{ route('public.contact') }}" class="mt-2 inline-flex text-sm font-extrabold text-sky-700 hover:underline">Hubungi sekretariat <span class="ml-2">→</span></a></div>
        </div>
        @if($batches->isNotEmpty())
            <div class="space-y-5">
                @foreach($batches as $batch)
                    @php $isOpen = $batch->start_date->lte(today()) && $batch->end_date->gte(today()); @endphp
                    <article class="soft-card overflow-hidden">
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-sky-50 px-6 py-5"><div><p class="text-xs font-black uppercase tracking-widest text-sky-600">{{ $batch->academicYear->year_name }}</p><h3 class="mt-1 text-xl font-black">{{ $batch->batch_name }}</h3></div><span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $isOpen ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $isOpen ? 'Sedang dibuka' : 'Jadwal tersedia' }}</span></div>
                        <div class="p-6">
                            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-100 pb-4 text-sm"><span class="font-bold text-slate-500">Jadwal pendaftaran</span><span class="font-extrabold">{{ $batch->start_date->locale('id')->translatedFormat('d M Y') }} – {{ $batch->end_date->locale('id')->translatedFormat('d M Y') }}</span></div>
                            <div class="mt-4 divide-y divide-slate-100">
                                <div class="fee-row"><span>Biaya formulir</span><strong>Rp {{ number_format($batch->form_fee, 0, ',', '.') }}</strong></div>
                                <div class="fee-row"><span>Uang pangkal / DSP</span><strong>Rp {{ number_format($batch->entrance_fee, 0, ',', '.') }}</strong></div>
                                <div class="fee-row"><span>SPP bulanan <span class="block text-xs font-semibold text-slate-400">Tagihan bulan pertama</span></span><strong>Rp {{ number_format($batch->first_month_spp_fee, 0, ',', '.') }}</strong></div>
                                <div class="fee-row"><span>Seragam</span><strong>Rp {{ number_format($batch->uniform_fee, 0, ',', '.') }}</strong></div>
                                <div class="fee-row"><span>Buku & perlengkapan belajar</span><strong>Rp {{ number_format($batch->book_fee, 0, ',', '.') }}</strong></div>
                            </div>
                            <div class="mt-4 flex justify-between rounded-xl bg-yellow-50 px-4 py-3"><span class="text-sm font-black">Total daftar ulang</span><strong class="text-sm font-black text-slate-900">Rp {{ number_format($batch->re_registration_fee, 0, ',', '.') }}</strong></div>
                            <div class="mt-5 grid grid-cols-2 gap-3 text-xs font-bold">
                                <div class="rounded-xl bg-sky-50 p-3 text-sky-800">TK-A <span class="float-right">{{ max(0, $batch->quota_tka - $batch->occupied_tka) }} / {{ $batch->quota_tka }} kuota</span></div>
                                <div class="rounded-xl bg-rose-50 p-3 text-rose-700">TK-B <span class="float-right">{{ max(0, $batch->quota_tkb - $batch->occupied_tkb) }} / {{ $batch->quota_tkb }} kuota</span></div>
                            </div>
                            @if($isOpen)<a href="{{ route('register') }}" class="button-primary mt-5 w-full">Daftar sekarang <span aria-hidden="true">→</span></a>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="soft-card p-8 text-center"><span class="text-4xl">📋</span><h3 class="mt-3 text-xl font-black">Rincian gelombang akan diumumkan</h3><p class="mt-2 text-sm leading-6 text-slate-600">Belum ada jadwal aktif yang dipublikasikan. Silakan hubungi sekretariat untuk informasi terkini.</p></div>
        @endif
    </div>
    <p class="mt-6 text-xs leading-6 text-slate-500">Kuota tersisa menghitung calon siswa yang sudah diterima dan terdaftar resmi. Biaya formulir dibayarkan saat pendaftaran; rincian daftar ulang ditagihkan setelah penerimaan.</p>
</section>
@endsection
