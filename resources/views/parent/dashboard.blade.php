@extends('layouts.app')
@section('title', 'Dashboard pendaftar — Taman Ceria')
@section('content')
<div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
    <div>
        <span class="text-sm font-extrabold uppercase tracking-widest text-sky-600">Portal Orang Tua</span>
        <h1 class="mt-2 text-3xl font-black text-slate-900 sm:text-4xl">Halo, {{ auth()->user()->name }}! </h1>
        <p class="mt-2 text-slate-500">Yuk, pantau perjalanan pendaftaran si kecil di sini.</p>
    </div>
    <div class="rounded-2xl bg-white px-5 py-3 shadow-sm">
        <span class="block text-xs font-bold uppercase tracking-wide text-slate-400">Nomor pendaftaran</span>
        <span class="font-black text-slate-800">{{ $registration->registration_number }}</span>
    </div>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-[1.4fr_.8fr]">
    <section class="soft-card p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div><p class="text-sm font-bold text-slate-500">Status pendaftaran</p><div class="mt-2"><x-ui.badge :status="$registration->status" /></div></div>
            <div class="rounded-2xl bg-sky-50 px-4 py-3 text-sm font-bold text-sky-800">{{ $registration->batch->batch_name }} · {{ $registration->batch->academicYear->year_name }}</div>
        </div>
        <div class="mt-7 rounded-2xl bg-gradient-to-r from-sky-50 to-yellow-50 p-5">
            @if($registration->status === 'PENDING_PAYMENT')
                <h2 class="text-lg font-black">Mulai dengan biaya formulir</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Setelah pembayaran terkonfirmasi, formulir data anak akan terbuka.</p>
                <p class="mt-4 text-2xl font-black text-sky-700">Rp{{ number_format($registration->batch->form_fee, 0, ',', '.') }}</p>
                <form method="POST" action="{{ route('parent.payment.form') }}" class="mt-4">@csrf<x-ui.button>Bayar formulir <span>→</span></x-ui.button></form>
                @if($registration->payments->contains(fn ($payment) => $payment->transaction_type === 'FORM_FEE' && $payment->payment_status === 'PENDING'))
                    <a href="{{ route('parent.payment.finish', ['wait' => 1]) }}" class="mt-3 inline-flex text-sm font-extrabold text-sky-700 underline">Sudah membayar? Periksa status pembayaran</a>
                @endif
            @elseif(in_array($registration->status, ['PAID_FORM', 'REVISION_REQUIRED']))
                <h2 class="text-lg font-black">{{ $registration->status === 'REVISION_REQUIRED' ? 'Ada data yang perlu diperbaiki' : 'Formulir anak siap dilengkapi!' }}</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $registration->admin_notes ?: 'Isi data secara bertahap. Dokumen dapat berupa foto yang jelas atau PDF.' }}</p>
                <a href="{{ route('parent.registration.wizard', ['step' => 1]) }}" class="mt-4 inline-flex rounded-full bg-sky-500 px-6 py-3 text-sm font-extrabold text-white shadow-lg shadow-sky-200 transition hover:scale-[1.02] hover:bg-sky-600">Lanjutkan formulir →</a>
            @elseif(in_array($registration->status, ['SUBMITTED', 'VERIFIED']))
                <h2 class="text-lg font-black">Terima kasih, formulir sudah kami terima! 🌼</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Panitia sedang memeriksa data dan dokumen. Informasi berikutnya juga dikirim ke email dan WhatsApp Anda.</p>
            @elseif($registration->status === 'ACCEPTED')
                <h2 class="text-lg font-black">Selamat, si kecil diterima! </h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Pilih ukuran seragam, lalu selesaikan daftar ulang untuk mengamankan kursi.</p>
                <form method="POST" action="{{ route('parent.uniform.update') }}" class="mt-4 flex flex-wrap items-end gap-3">@csrf
                    <div><label class="form-label" for="uniform_size">Ukuran seragam</label><select class="form-field min-w-36" id="uniform_size" name="uniform_size" required><option value="">Pilih ukuran</option>@foreach(['S','M','L','XL','XXL'] as $size)<option value="{{ $size }}" @selected($registration->uniform_size === $size)>{{ $size }}</option>@endforeach</select></div>
                    <x-ui.button variant="outline">Simpan ukuran</x-ui.button>
                </form>
                <div class="mt-5 border-t border-white pt-5">
                    <div class="space-y-1 text-sm text-slate-600">
                        <p>Uang pangkal <span class="float-right font-bold">Rp{{ number_format($registration->batch->entrance_fee, 0, ',', '.') }}</span></p>
                        <p>Seragam <span class="float-right font-bold">Rp{{ number_format($registration->batch->uniform_fee, 0, ',', '.') }}</span></p>
                        <p>SPP bulan pertama <span class="float-right font-bold">Rp{{ number_format($registration->batch->first_month_spp_fee, 0, ',', '.') }}</span></p>
                    </div>
                    <p class="mt-3 border-t border-white pt-3 font-black text-slate-800">Total daftar ulang · Rp{{ number_format($registration->batch->re_registration_fee, 0, ',', '.') }}</p>
                    <form method="POST" action="{{ route('parent.payment.reregistration') }}" class="mt-3">@csrf<x-ui.button variant="yellow">Bayar daftar ulang <span>→</span></x-ui.button></form>
                </div>
            @elseif($registration->status === 'OFFICIAL_STUDENT')
                <h2 class="text-lg font-black">Selamat bergabung, siswa Taman Ceria! </h2>
                <p class="mt-1 text-sm text-slate-600">Nomor Induk Siswa (NIS): <strong>{{ $registration->nis }}</strong></p>
                @if($registration->entry_date)
                    <div class="mt-5 rounded-2xl border border-sky-100 bg-white/80 p-4">
                        <h3 class="font-black text-sky-900">Pengumuman tanggal masuk</h3>
                        <p class="mt-2 text-sm text-slate-600">Tanggal mulai masuk: <strong class="text-slate-900">{{ $registration->entry_date->format('d/m/Y') }}</strong></p>
                        @if($registration->entry_announcement)
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $registration->entry_announcement }}</p>
                        @endif
                    </div>
                @else
                    <p class="mt-3 text-sm text-slate-600">Informasi tanggal masuk akan diumumkan oleh panitia.</p>
                @endif
            @else
                <h2 class="text-lg font-black">Terima kasih sudah mendaftar.</h2>
                <p class="mt-1 text-sm text-slate-600">Silakan hubungi panitia apabila Anda membutuhkan bantuan.</p>
            @endif
        </div>
        <div class="mt-7">
            <h3 class="font-black text-slate-800">Perjalanan pendaftaran</h3>
            <div class="mt-4 grid gap-3 sm:grid-cols-4">
                @foreach([
                    ['1', 'Buat akun', true],
                    ['2', 'Bayar formulir', $registration->status !== 'PENDING_PAYMENT'],
                    ['3', 'Isi data anak', in_array($registration->status, ['SUBMITTED','VERIFIED','ACCEPTED','REJECTED','OFFICIAL_STUDENT'])],
                    ['4', 'Pengumuman', in_array($registration->status, ['ACCEPTED','REJECTED','OFFICIAL_STUDENT'])],
                ] as [$number, $label, $done])
                    <div class="rounded-2xl {{ $done ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-50 text-slate-500' }} p-4">
                        <span class="grid h-8 w-8 place-items-center rounded-full {{ $done ? 'bg-emerald-200' : 'bg-white' }} text-sm font-black">{{ $done ? '✓' : $number }}</span>
                        <p class="mt-3 text-sm font-extrabold">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <aside class="space-y-5">
        <div class="soft-card overflow-hidden">
            <div class="bg-sky-500 p-6 text-white"><span class="text-3xl">🧸</span><h2 class="mt-3 text-xl font-black">Informasi si kecil</h2></div>
            <div class="space-y-4 p-6">
                <div><p class="text-xs font-bold uppercase tracking-wide text-slate-400">Nama anak</p><p class="mt-1 font-extrabold">{{ $registration->studentProfile?->full_name ?? 'Belum diisi' }}</p></div>
                <div><p class="text-xs font-bold uppercase tracking-wide text-slate-400">Pilihan kelompok</p><p class="mt-1 font-extrabold">{{ $registration->target_class }}</p></div>
                <div><p class="text-xs font-bold uppercase tracking-wide text-slate-400">Gelombang</p><p class="mt-1 font-extrabold">{{ $registration->batch->batch_name }}</p></div>
            </div>
        </div>
        <div class="rounded-3xl bg-yellow-100 p-6">
            <h2 class="font-black text-yellow-900">Butuh bantuan? 💛</h2>
            <p class="mt-2 text-sm leading-6 text-yellow-900/80">Pastikan nomor WhatsApp dan email selalu aktif agar tidak ketinggalan kabar dari panitia.</p>
        </div>
    </aside>
</div>
<section class="mt-8 rounded-3xl border border-rose-200 bg-white p-6 sm:p-8">
    <h2 class="text-lg font-black text-rose-800">Hapus akun</h2>
    <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600">Tindakan ini permanen. Akun, data pendaftaran anak, dokumen, dan riwayat pembayaran akan dihapus dan tidak dapat dipulihkan.</p>
    <form method="POST" action="{{ route('parent.account.destroy') }}" class="mt-5 max-w-xl space-y-4">
        @csrf
        @method('DELETE')
        <div>
            <label class="form-label" for="delete-account-password">Kata sandi saat ini</label>
            <input class="form-field w-full" id="delete-account-password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <label class="flex items-start gap-3 text-sm font-semibold text-slate-700">
            <input class="mt-1 rounded border-slate-300 text-rose-600 focus:ring-rose-500" type="checkbox" name="confirm_delete" value="1" required>
            <span>Saya memahami bahwa seluruh akun dan data pendaftaran saya akan dihapus secara permanen.</span>
        </label>
        <button class="rounded-full bg-rose-600 px-5 py-3 text-sm font-extrabold text-white transition hover:bg-rose-700" type="submit" onclick="return confirm('Hapus akun dan seluruh data pendaftaran secara permanen?')">Hapus akun saya</button>
    </form>
</section>
@endsection
