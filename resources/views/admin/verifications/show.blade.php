@extends('layouts.app')
@section('title', 'Periksa pendaftar — Taman Ceria')
@section('content')
<div class="mx-auto max-w-5xl">
    <a href="{{ route('admin.verifications.index') }}" class="text-sm font-extrabold text-sky-600 hover:underline">← Kembali ke daftar</a>
    <div class="mt-4 flex flex-wrap items-start justify-between gap-4"><div><h1 class="text-3xl font-black">{{ $registration->studentProfile?->full_name ?? 'Data anak belum lengkap' }}</h1><p class="mt-2 text-slate-500">{{ $registration->registration_number }} · {{ $registration->batch->academicYear->year_name }}</p></div><x-ui.badge :status="$registration->status" /></div>
    <div class="mt-7 grid gap-6 lg:grid-cols-2">
        <section class="soft-card p-6">
            <h2 class="text-lg font-black">Data anak & pemeriksaan umur</h2>
            <dl class="mt-5 space-y-4 text-sm">
                <div><dt class="text-slate-400">Tanggal lahir</dt><dd class="mt-1 font-extrabold">{{ $registration->studentProfile?->birth_date?->format('d F Y') ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Usia per awal tahun ajaran</dt><dd class="mt-1 font-extrabold">{{ $ageOnAcademicYearStart !== null ? $ageOnAcademicYearStart.' tahun' : 'Tanggal lahir belum tersedia' }}</dd></div>
                <div><dt class="text-slate-400">Pilihan kelompok</dt><dd class="mt-1 font-extrabold">{{ $registration->target_class }} · kriteria usia {{ $registration->target_class === 'TK-A' ? '4–5' : '5–6' }} tahun</dd></div>
                <div><dt class="text-slate-400">Anak ke / agama</dt><dd class="mt-1 font-extrabold">{{ $registration->studentProfile?->child_number ?? '—' }} · {{ $registration->studentProfile?->religion ?? '—' }}</dd></div>
            </dl>
        </section>
        <section class="soft-card p-6">
            <h2 class="text-lg font-black">Data orang tua / wali</h2>
            <dl class="mt-5 space-y-4 text-sm">
                <div><dt class="text-slate-400">Ayah</dt><dd class="mt-1 font-extrabold">{{ $registration->parentProfile?->father_name }} · {{ $registration->parentProfile?->father_phone }}</dd></div>
                <div><dt class="text-slate-400">Ibu</dt><dd class="mt-1 font-extrabold">{{ $registration->parentProfile?->mother_name }} · {{ $registration->parentProfile?->mother_phone }}</dd></div>
                <div><dt class="text-slate-400">Alamat</dt><dd class="mt-1 leading-6">{{ $registration->parentProfile?->address }}</dd></div>
                <div><dt class="text-slate-400">Email wali</dt><dd class="mt-1 font-extrabold">{{ $registration->user->email }}</dd></div>
            </dl>
        </section>
        <section class="soft-card p-6 lg:col-span-2">
            <h2 class="text-lg font-black">Dokumen pendaftaran</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                @foreach($registration->documents as $document)
                    <a target="_blank" href="{{ route('admin.verifications.document', [$registration, $document]) }}" class="flex items-center justify-between gap-3 rounded-2xl bg-sky-50 p-4 text-sm font-extrabold text-sky-800 hover:bg-sky-100"><span>{{ ['birth_certificate' => 'Akta kelahiran', 'family_card' => 'Kartu Keluarga', 'photo' => 'Pasfoto'][$document->file_type] }}</span><span>↗</span></a>
                @endforeach
            </div>
            <div class="mt-4 flex flex-wrap gap-2">@foreach($registration->documents as $document)<span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold">{{ str_replace('_',' ',$document->file_type) }}: {{ $document->status }}</span>@endforeach</div>
        </section>
        @if($registration->status !== 'OFFICIAL_STUDENT')
            <section class="soft-card p-6 lg:col-span-2">
                <h2 class="text-lg font-black">Keputusan panitia</h2>
                <p class="mt-1 text-sm text-slate-500">Penerimaan hanya tersedia setelah verifikasi dan pengecekan kriteria umur serta kuota kelas.</p>
                <form method="POST" action="{{ route('admin.verifications.update', $registration) }}" class="mt-5 grid gap-4 sm:grid-cols-[1fr_1.5fr_auto]">@csrf @method('PUT')
                    <div><label class="form-label" for="status">Tindakan</label><select class="form-field" id="status" name="status" required>@foreach(['VERIFIED' => 'Terverifikasi', 'REVISION_REQUIRED' => 'Perlu perbaikan', 'ACCEPTED' => 'Diterima', 'REJECTED' => 'Belum diterima'] as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></div>
                    <div><label class="form-label" for="admin_notes">Catatan untuk orang tua</label><textarea class="form-field" id="admin_notes" name="admin_notes" rows="1" placeholder="Wajib diisi jika meminta perbaikan">{{ old('admin_notes', $registration->admin_notes) }}</textarea></div>
                    <div class="self-end"><x-ui.button>Simpan keputusan</x-ui.button></div>
                </form>
            </section>
        @endif
        @if($registration->status === 'OFFICIAL_STUDENT')
            <section class="soft-card p-6 lg:col-span-2">
                <h2 class="text-lg font-black">Pengumuman tanggal masuk</h2>
                <p class="mt-1 text-sm text-slate-500">Informasi ini akan tampil di dashboard wali dan dikirim melalui email serta WhatsApp.</p>
                <form method="POST" action="{{ route('admin.verifications.announce-entry-date', $registration) }}" class="mt-5 grid gap-4 sm:grid-cols-[1fr_2fr_auto]">@csrf @method('PUT')
                    <div><label class="form-label" for="entry_date">Tanggal mulai masuk</label><input class="form-field" id="entry_date" name="entry_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('entry_date', $registration->entry_date?->format('Y-m-d')) }}" required></div>
                    <div><label class="form-label" for="entry_announcement">Keterangan tambahan</label><textarea class="form-field" id="entry_announcement" name="entry_announcement" rows="2" maxlength="2000" placeholder="Contoh: siswa hadir pukul 07.30 dengan seragam">{{ old('entry_announcement', $registration->entry_announcement) }}</textarea></div>
                    <div class="self-end"><x-ui.button variant="yellow">Kirim pengumuman</x-ui.button></div>
                </form>
            </section>
        @endif
    </div>
</div>
@endsection
