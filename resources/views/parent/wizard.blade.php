@extends('layouts.app')
@section('title', 'Formulir pendaftaran — Taman Ceria')
@section('content')
@php
    $steps = ['Data anak', 'Data orang tua', 'Dokumen', 'Periksa kembali'];
    $student = $registration->studentProfile;
    $parent = $registration->parentProfile;
@endphp
<div class="mx-auto max-w-4xl">
    <x-ui.button href="{{ route('parent.dashboard') }}" class="text-sm font-extrabold text-sky-600 ">← Kembali ke dashboard</x-ui.button>
    <div class="mt-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div><span class="text-sm font-extrabold uppercase tracking-widest text-sky-600">Formulir PPDB</span><h1 class="mt-2 text-3xl font-black">Kenali si kecil lebih dekat 🌱</h1><p class="mt-2 text-slate-500">Simpan tiap langkah; Anda bisa kembali dan melanjutkan nanti.</p></div>
        <span class="rounded-2xl bg-white px-4 py-2 text-sm font-extrabold text-slate-600">{{ $registration->registration_number }}</span>
    </div>
    <div class="mt-7 rounded-3xl bg-white p-5 shadow-card sm:p-7" x-data="{ step: {{ $step }} }">
        <div class="grid grid-cols-4 gap-2">
            @foreach($steps as $index => $label)
                <div>
                    <div class="h-2 rounded-full {{ $step >= $index + 1 ? 'bg-sky-400' : 'bg-slate-100' }}"></div>
                    <p class="mt-2 hidden text-xs font-extrabold {{ $step === $index + 1 ? 'text-sky-700' : 'text-slate-400' }} sm:block">{{ $index + 1 }}. {{ $label }}</p>
                </div>
            @endforeach
        </div>
        <form method="POST" action="{{ $step === 4 ? route('parent.registration.submit') : route('parent.registration.save', ['step' => $step]) }}" enctype="multipart/form-data" class="mt-8">
            @csrf
            @if($step === 1)
                <h2 class="text-xl font-black">Tentang anak</h2><p class="mt-1 text-sm text-slate-500">Data ini membantu kami menyiapkan kelompok belajar yang sesuai.</p>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2"><label class="form-label" for="full_name">Nama lengkap sesuai akta</label><input class="form-field" id="full_name" name="full_name" value="{{ old('full_name', $student?->full_name) }}" required></div>
                    <div><label class="form-label" for="nickname">Nama panggilan</label><input class="form-field" id="nickname" name="nickname" value="{{ old('nickname', $student?->nickname) }}"></div>
                    <div><label class="form-label" for="target_class">Pilihan kelompok</label><select class="form-field" id="target_class" name="target_class" required>@foreach(['TK-A','TK-B'] as $group)<option value="{{ $group }}" @selected(old('target_class', $registration->target_class) === $group)>{{ $group }}</option>@endforeach</select><p class="mt-1 text-xs text-slate-500">Usia dihitung pada 1 Juli tahun ajaran: TK-A 4–5 tahun, TK-B 5–6 tahun.</p></div>
                    <div><label class="form-label" for="gender">Jenis kelamin</label><select class="form-field" id="gender" name="gender" required><option value="">Pilih jenis kelamin</option>@foreach(['Laki-laki','Perempuan'] as $gender)<option value="{{ $gender }}" @selected(old('gender', $student?->gender) === $gender)>{{ $gender }}</option>@endforeach</select></div>
                    <div><label class="form-label" for="birth_place">Tempat lahir</label><input class="form-field" id="birth_place" name="birth_place" value="{{ old('birth_place', $student?->birth_place) }}"></div>
                    <div><label class="form-label" for="birth_date">Tanggal lahir</label><input class="form-field" id="birth_date" name="birth_date" type="date" max="{{ today()->format('Y-m-d') }}" value="{{ old('birth_date', $student?->birth_date?->format('Y-m-d')) }}" required></div>
                    <div><label class="form-label" for="child_number">Anak ke-</label><input class="form-field" id="child_number" name="child_number" type="number" min="1" max="20" value="{{ old('child_number', $student?->child_number) }}"></div>
                    <div><label class="form-label" for="religion">Agama</label><select class="form-field" id="religion" name="religion"><option value="">Pilih agama</option>@foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $religion)<option value="{{ $religion }}" @selected(old('religion', $student?->religion) === $religion)>{{ $religion }}</option>@endforeach</select></div>
                </div>
            @elseif($step === 2)
                <h2 class="text-xl font-black">Kontak orang tua / wali</h2><p class="mt-1 text-sm text-slate-500">Isi nomor yang aktif agar kabar pendaftaran sampai dengan baik.</p>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div><label class="form-label" for="father_name">Nama ayah</label><input class="form-field" id="father_name" name="father_name" value="{{ old('father_name', $parent?->father_name) }}" required></div>
                    <div><label class="form-label" for="father_phone">Nomor WhatsApp ayah</label><input class="form-field" id="father_phone" name="father_phone" value="{{ old('father_phone', $parent?->father_phone) }}"></div>
                    <div><label class="form-label" for="father_occupation">Pekerjaan ayah</label><input class="form-field" id="father_occupation" name="father_occupation" value="{{ old('father_occupation', $parent?->father_occupation) }}"></div>
                    <div><label class="form-label" for="mother_name">Nama ibu</label><input class="form-field" id="mother_name" name="mother_name" value="{{ old('mother_name', $parent?->mother_name) }}" required></div>
                    <div><label class="form-label" for="mother_phone">Nomor WhatsApp ibu</label><input class="form-field" id="mother_phone" name="mother_phone" value="{{ old('mother_phone', $parent?->mother_phone) }}"></div>
                    <div><label class="form-label" for="mother_occupation">Pekerjaan ibu</label><input class="form-field" id="mother_occupation" name="mother_occupation" value="{{ old('mother_occupation', $parent?->mother_occupation) }}"></div>
                    <div class="sm:col-span-2"><label class="form-label" for="address">Alamat lengkap</label><textarea class="form-field" id="address" name="address" rows="3" required>{{ old('address', $parent?->address) }}</textarea></div>
                    <p class="text-xs text-slate-500 sm:col-span-2">Minimal satu nomor WhatsApp ayah atau ibu wajib diisi.</p>
                </div>
            @elseif($step === 3)
                <h2 class="text-xl font-black">Unggah dokumen</h2><p class="mt-1 text-sm text-slate-500">Gunakan foto yang jelas. JPG, PNG, atau PDF hingga 5 MB; pasfoto berupa JPG/PNG.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    @foreach(['birth_certificate' => 'Akta kelahiran', 'family_card' => 'Kartu Keluarga', 'photo' => 'Pasfoto anak'] as $key => $label)
                        @php($document = $registration->documents->firstWhere('file_type', $key))
                        <label for="{{ $key }}" class="cursor-pointer rounded-2xl border-2 border-dashed border-sky-200 bg-sky-50/60 p-5 transition hover:border-sky-400">
                            <span class="text-2xl">{{ $key === 'photo' ? '📸' : '📄' }}</span>
                            <span class="mt-3 block font-extrabold text-slate-800">{{ $label }}</span>
                            <span class="mt-1 block text-xs text-slate-500">{{ $document ? '✅ Berkas sudah diunggah · unggah ulang untuk mengganti' : 'Ketuk untuk memilih berkas' }}</span>
                            <input class="mt-4 block w-full text-xs text-slate-500 file:mr-2 file:rounded-full file:border-0 file:bg-white file:px-3 file:py-2 file:font-bold file:text-sky-700" id="{{ $key }}" name="{{ $key }}" type="file" accept="{{ $key === 'photo' ? 'image/png,image/jpeg' : 'image/png,image/jpeg,application/pdf' }}">
                        </label>
                    @endforeach
                </div>
            @else
                <h2 class="text-xl font-black">Periksa kembali data</h2><p class="mt-1 text-sm text-slate-500">Pastikan nama dan dokumen sudah benar sebelum mengirim formulir.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-sky-50 p-5"><p class="text-xs font-bold uppercase tracking-wide text-sky-700">Data anak</p><p class="mt-2 font-black">{{ $student?->full_name }}</p><p class="mt-1 text-sm text-slate-600">{{ $registration->target_class }} · {{ $student?->birth_date?->format('d M Y') }}</p></div>
                    <div class="rounded-2xl bg-yellow-50 p-5"><p class="text-xs font-bold uppercase tracking-wide text-yellow-800">Orang tua</p><p class="mt-2 font-black">{{ $parent?->father_name }} & {{ $parent?->mother_name }}</p><p class="mt-1 text-sm text-slate-600">{{ $parent?->address }}</p></div>
                    <div class="rounded-2xl bg-emerald-50 p-5 sm:col-span-2"><p class="text-xs font-bold uppercase tracking-wide text-emerald-800">Berkas wajib</p><div class="mt-3 flex flex-wrap gap-2">@foreach(['birth_certificate' => 'Akta kelahiran','family_card' => 'Kartu Keluarga','photo' => 'Pasfoto'] as $type => $label)<span class="rounded-full bg-white px-3 py-2 text-xs font-extrabold">{{ $registration->documents->firstWhere('file_type', $type) ? '✓' : '○' }} {{ $label }}</span>@endforeach</div></div>
                </div>
                <div class="mt-5 rounded-2xl bg-yellow-50 p-4 text-sm font-semibold leading-6 text-yellow-900">Dengan menekan tombol kirim, data akan diteruskan kepada panitia untuk diverifikasi.</div>
            @endif
            <div class="mt-8 flex flex-wrap justify-between gap-3 border-t border-slate-100 pt-6">
                @if($step > 1)<a href="{{ route('parent.registration.wizard', ['step' => $step - 1]) }}" class="rounded-full border border-slate-200 px-6 py-3 text-sm font-extrabold text-slate-600 hover:bg-slate-50">← Sebelumnya</a>@else<span></span>@endif
                <x-ui.button>{{ $step === 4 ? 'Kirim formulir ke panitia ' : 'Simpan & lanjut →' }}</x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
