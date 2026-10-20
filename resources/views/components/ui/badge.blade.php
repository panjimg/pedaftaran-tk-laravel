@props(['status'])
@php
    $styles = [
        'PENDING_PAYMENT' => 'bg-amber-100 text-amber-800',
        'PAID_FORM' => 'bg-sky-100 text-sky-800',
        'SUBMITTED' => 'bg-violet-100 text-violet-800',
        'VERIFIED' => 'bg-emerald-100 text-emerald-800',
        'REVISION_REQUIRED' => 'bg-orange-100 text-orange-800',
        'ACCEPTED' => 'bg-pink-100 text-pink-800',
        'REJECTED' => 'bg-rose-100 text-rose-800',
        'OFFICIAL_STUDENT' => 'bg-teal-100 text-teal-800',
    ];
    $labels = [
        'PENDING_PAYMENT' => 'Menunggu pembayaran', 'PAID_FORM' => 'Formulir aktif',
        'SUBMITTED' => 'Menunggu verifikasi', 'VERIFIED' => 'Terverifikasi',
        'REVISION_REQUIRED' => 'Perlu perbaikan', 'ACCEPTED' => 'Diterima',
        'REJECTED' => 'Belum diterima', 'OFFICIAL_STUDENT' => 'Siswa resmi',
    ];
@endphp
<span {{ $attributes->class(['inline-flex rounded-full px-3 py-1 text-xs font-extrabold', $styles[$status] ?? 'bg-slate-100 text-slate-700']) }}>
    {{ $labels[$status] ?? str_replace('_', ' ', $status) }}
</span>
