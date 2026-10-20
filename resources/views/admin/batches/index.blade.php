@extends('layouts.app')
@section('title', 'Kelola gelombang — Taman Ceria')
@section('content')
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><a href="{{ route('admin.dashboard') }}" class="text-sm font-extrabold text-sky-600 hover:underline">← Dashboard panitia</a><h1 class="mt-3 text-3xl font-black">Gelombang & kuota</h1><p class="mt-2 text-slate-500">Atur jadwal pendaftaran, biaya, dan kuota kelas.</p></div></div>
<section class="soft-card mt-7 p-6 sm:p-8">
    <h2 class="text-xl font-black">Buat gelombang</h2>
    <form method="POST" action="{{ route('admin.batches.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">@csrf
        <div><label class="form-label" for="academic_year_id">Tahun ajaran</label><select class="form-field" id="academic_year_id" name="academic_year_id" required>@foreach($academicYears as $year)<option value="{{ $year->id }}">{{ $year->year_name }}</option>@endforeach</select></div>
        <div><label class="form-label" for="batch_name">Nama gelombang</label><input class="form-field" id="batch_name" name="batch_name" required placeholder="Gelombang 1"></div>
        <div><label class="form-label" for="quota_tka">Kuota TK-A</label><input class="form-field" id="quota_tka" name="quota_tka" type="number" min="0" value="30" required></div>
        <div><label class="form-label" for="quota_tkb">Kuota TK-B</label><input class="form-field" id="quota_tkb" name="quota_tkb" type="number" min="0" value="30" required></div>
        <div><label class="form-label" for="form_fee">Biaya formulir (Rp)</label><input class="form-field" id="form_fee" name="form_fee" type="number" min="0" required></div>
        <div><label class="form-label" for="entrance_fee">Uang pangkal (Rp)</label><input class="form-field" id="entrance_fee" name="entrance_fee" type="number" min="0" value="1000000" required></div>
        <div><label class="form-label" for="uniform_fee">Seragam (Rp)</label><input class="form-field" id="uniform_fee" name="uniform_fee" type="number" min="0" value="250000" required></div>
        <div><label class="form-label" for="book_fee">Buku & perlengkapan (Rp)</label><input class="form-field" id="book_fee" name="book_fee" type="number" min="0" value="0" required></div>
        <div><label class="form-label" for="first_month_spp_fee">SPP bulan pertama (Rp)</label><input class="form-field" id="first_month_spp_fee" name="first_month_spp_fee" type="number" min="0" value="250000" required></div>
        <div><label class="form-label" for="start_date">Mulai</label><input class="form-field" id="start_date" name="start_date" type="date" required></div>
        <div><label class="form-label" for="end_date">Selesai</label><input class="form-field" id="end_date" name="end_date" type="date" required></div>
        <label class="flex items-center gap-2 text-sm font-bold text-slate-600"><input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-sky-500"> Aktif</label>
        <div class="sm:col-span-2 lg:col-span-3"><x-ui.button>Buat gelombang</x-ui.button></div>
    </form>
</section>
<div class="mt-7 space-y-4">
    @forelse($batches as $batch)
        <details class="soft-card p-5" @if($loop->first) open @endif>
            <summary class="cursor-pointer list-none"><div class="flex flex-wrap items-center justify-between gap-3"><div><p class="font-black">{{ $batch->batch_name }} · {{ $batch->academicYear->year_name }}</p><p class="mt-1 text-sm text-slate-500">{{ $batch->start_date->locale('id')->translatedFormat('d M Y') }}–{{ $batch->end_date->locale('id')->translatedFormat('d M Y') }} · TK-A {{ $batch->quota_tka }} / TK-B {{ $batch->quota_tkb }}</p></div><span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $batch->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">{{ $batch->is_active ? 'Aktif' : 'Nonaktif' }}</span></div></summary>
            <form method="POST" action="{{ route('admin.batches.update', $batch) }}" class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2 lg:grid-cols-4">@csrf @method('PUT')
                <div><label class="form-label">Tahun ajaran</label><select class="form-field" name="academic_year_id">@foreach($academicYears as $year)<option value="{{ $year->id }}" @selected($batch->academic_year_id === $year->id)>{{ $year->year_name }}</option>@endforeach</select></div>
                <div><label class="form-label">Nama gelombang</label><input class="form-field" name="batch_name" value="{{ $batch->batch_name }}" required></div>
                <div><label class="form-label">Kuota TK-A</label><input class="form-field" name="quota_tka" type="number" min="0" value="{{ $batch->quota_tka }}" required></div>
                <div><label class="form-label">Kuota TK-B</label><input class="form-field" name="quota_tkb" type="number" min="0" value="{{ $batch->quota_tkb }}" required></div>
                <div><label class="form-label">Biaya formulir (Rp)</label><input class="form-field" name="form_fee" type="number" min="0" value="{{ $batch->form_fee }}" required></div>
                <div><label class="form-label">Uang pangkal (Rp)</label><input class="form-field" name="entrance_fee" type="number" min="0" value="{{ $batch->entrance_fee }}" required></div>
                <div><label class="form-label">Seragam (Rp)</label><input class="form-field" name="uniform_fee" type="number" min="0" value="{{ $batch->uniform_fee }}" required></div>
                <div><label class="form-label">Buku & perlengkapan (Rp)</label><input class="form-field" name="book_fee" type="number" min="0" value="{{ $batch->book_fee }}" required></div>
                <div><label class="form-label">SPP bulan pertama (Rp)</label><input class="form-field" name="first_month_spp_fee" type="number" min="0" value="{{ $batch->first_month_spp_fee }}" required></div>
                <div><label class="form-label">Mulai</label><input class="form-field" name="start_date" type="date" value="{{ $batch->start_date->format('Y-m-d') }}" required></div>
                <div><label class="form-label">Selesai</label><input class="form-field" name="end_date" type="date" value="{{ $batch->end_date->format('Y-m-d') }}" required></div>
                <label class="flex items-center gap-2 text-sm font-bold text-slate-600"><input type="checkbox" name="is_active" value="1" @checked($batch->is_active) class="rounded border-slate-300 text-sky-500"> Aktif</label>
                <div class="flex gap-2 sm:col-span-2 lg:col-span-3"><x-ui.button>Simpan perubahan</x-ui.button></div>
            </form>
            <form method="POST" action="{{ route('admin.batches.destroy', $batch) }}" class="mt-3" onsubmit="return confirm('Hapus gelombang ini?')">@csrf @method('DELETE')<x-ui.button variant="danger" class="px-4 py-2 text-xs">Hapus gelombang</x-ui.button></form>
        </details>
    @empty
        <div class="soft-card p-8 text-center text-slate-500">Belum ada gelombang. Tahun ajaran bisa ditambahkan melalui seeder atau administrasi database.</div>
    @endforelse
    {{ $batches->links() }}
</div>
@endsection
