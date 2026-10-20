@extends('layouts.app')
@section('title', 'Dashboard panitia — Taman Ceria')
@section('content')
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><span class="text-sm font-extrabold uppercase tracking-widest text-sky-600">Area Panitia</span><h1 class="mt-2 text-3xl font-black sm:text-4xl">Dashboard PPDB 📊</h1><p class="mt-2 text-slate-500">Ringkasan pendaftaran dan kegiatan panitia.</p></div>
    <div class="flex flex-wrap gap-2"><a href="{{ route('admin.verifications.index') }}" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-extrabold text-white">Verifikasi pendaftar</a><a href="{{ route('admin.batches.index') }}" class="rounded-full bg-white px-5 py-3 text-sm font-extrabold text-slate-700 shadow-sm">Kelola gelombang</a></div>
</div>
<div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Jumlah pendaftar', number_format($registrationCount), '🧒', 'bg-sky-50 text-sky-800'],
        ['Menunggu verifikasi', number_format($waitingCount), '🔎', 'bg-yellow-50 text-yellow-800'],
        ['Diterima / siswa resmi', number_format($acceptedCount), '🎉', 'bg-pink-50 text-pink-800'],
        ['Pembayaran masuk', 'Rp'.number_format($paymentTotal, 0, ',', '.'), '💰', 'bg-emerald-50 text-emerald-800'],
    ] as [$title, $value, $icon, $style])
        <div class="soft-card p-5"><div class="flex items-center justify-between"><p class="text-sm font-bold text-slate-500">{{ $title }}</p><span class="grid h-10 w-10 place-items-center rounded-2xl {{ $style }}">{{ $icon }}</span></div><p class="mt-4 text-2xl font-black text-slate-900">{{ $value }}</p></div>
    @endforeach
</div>
<div class="mt-8 grid gap-6 xl:grid-cols-[1.4fr_.8fr]">
    <section class="soft-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 p-6"><div><h2 class="text-lg font-black">Pendaftar terbaru</h2><p class="mt-1 text-sm text-slate-500">Pantau pengajuan yang baru masuk.</p></div><a href="{{ route('admin.verifications.index') }}" class="text-sm font-extrabold text-sky-600 hover:underline">Lihat semua →</a></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-6 py-4">Anak</th><th class="px-6 py-4">Kelompok</th><th class="px-6 py-4">Wali</th><th class="px-6 py-4">Status</th><th class="px-6 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentRegistrations as $registration)
                        <tr><td class="px-6 py-4"><p class="font-extrabold">{{ $registration->studentProfile?->full_name ?? 'Data belum diisi' }}</p><p class="mt-1 text-xs text-slate-400">{{ $registration->registration_number }}</p></td><td class="px-6 py-4 font-bold">{{ $registration->target_class }}</td><td class="px-6 py-4">{{ $registration->user->name }}</td><td class="px-6 py-4"><x-ui.badge :status="$registration->status" /></td><td class="px-6 py-4">@if(in_array($registration->status, ['SUBMITTED','VERIFIED','REVISION_REQUIRED']))<a class="font-extrabold text-sky-600" href="{{ route('admin.verifications.show', $registration) }}">Periksa</a>@endif</td></tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada data pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <aside class="soft-card p-6">
        <div class="flex items-start justify-between"><div><h2 class="text-lg font-black">Gelombang pendaftaran</h2><p class="mt-1 text-sm text-slate-500">Kuota setiap kelompok.</p></div><a href="{{ route('admin.batches.index') }}" class="text-xs font-extrabold text-sky-600">Kelola</a></div>
        <div class="mt-5 space-y-4">
            @forelse($batches as $batch)
                @php
                    $aCount = $batch->registrations()->where('target_class', 'TK-A')->whereIn('status', ['ACCEPTED','OFFICIAL_STUDENT'])->count();
                    $bCount = $batch->registrations()->where('target_class', 'TK-B')->whereIn('status', ['ACCEPTED','OFFICIAL_STUDENT'])->count();
                @endphp
                <div class="rounded-2xl bg-slate-50 p-4"><div class="flex justify-between gap-3"><p class="font-extrabold">{{ $batch->batch_name }}</p><span class="text-xs font-bold text-slate-500">{{ $batch->academicYear->year_name }}</span></div><p class="mt-2 text-xs text-slate-500">TK-A {{ $aCount }}/{{ $batch->quota_tka }} · TK-B {{ $bCount }}/{{ $batch->quota_tkb }}</p><p class="mt-1 text-xs font-semibold {{ $batch->is_active ? 'text-emerald-700' : 'text-slate-400' }}">{{ $batch->is_active ? 'Aktif' : 'Nonaktif' }}</p></div>
            @empty
                <p class="rounded-2xl bg-yellow-50 p-4 text-sm text-yellow-800">Belum ada gelombang. Buat gelombang agar pendaftaran dapat dibuka.</p>
            @endforelse
        </div>
    </aside>
</div>
<div class="mt-6 flex flex-wrap gap-3">
    <a href="{{ route('admin.reports.export') }}" class="inline-flex rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-extrabold text-slate-700 hover:border-sky-300">Ekspor pendaftar (CSV)</a>
    <a href="{{ route('admin.reports.export', ['type' => 'payments']) }}" class="inline-flex rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-extrabold text-slate-700 hover:border-sky-300">Ekspor keuangan (CSV)</a>
    <a href="{{ route('admin.reports.print') }}" class="inline-flex rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-extrabold text-slate-700 hover:border-sky-300">Cetak pendaftar / PDF</a>
    <a href="{{ route('admin.reports.print', ['type' => 'payments']) }}" class="inline-flex rounded-full bg-yellow-100 px-5 py-3 text-sm font-extrabold text-yellow-900 hover:bg-yellow-200">Cetak laporan keuangan / PDF</a>
</div>
<p class="mt-2 text-xs text-slate-500">CSV kompatibel dengan Excel; gunakan Cetak lalu “Save as PDF” di browser.</p>
@endsection
