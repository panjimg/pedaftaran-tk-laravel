@extends('layouts.app')
@section('title', 'Verifikasi pendaftar — Taman Ceria')
@section('content')
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><a href="{{ route('admin.dashboard') }}" class="text-sm font-extrabold text-sky-600 hover:underline">← Dashboard panitia</a><h1 class="mt-3 text-3xl font-black">Verifikasi pendaftar</h1><p class="mt-2 text-slate-500">Tinjau data anak dan berkas dengan teliti.</p></div>
    <form method="GET" class="flex gap-2"><select class="form-field mt-0" name="status"><option value="">Semua status</option>@foreach(['SUBMITTED','VERIFIED','REVISION_REQUIRED','ACCEPTED','REJECTED','OFFICIAL_STUDENT'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_',' ',$status) }}</option>@endforeach</select><x-ui.button>Filter</x-ui.button></form>
</div>
<section class="soft-card mt-7 overflow-hidden">
    <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-6 py-4">Nomor / anak</th><th class="px-6 py-4">Kelompok</th><th class="px-6 py-4">Tahun ajaran</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Dikirim</th><th></th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($registrations as $registration)
                <tr><td class="px-6 py-4"><p class="font-extrabold">{{ $registration->studentProfile?->full_name ?? '—' }}</p><p class="mt-1 text-xs text-slate-400">{{ $registration->registration_number }} · {{ $registration->user->name }}</p></td><td class="px-6 py-4 font-bold">{{ $registration->target_class }}</td><td class="px-6 py-4">{{ $registration->batch->academicYear->year_name }}</td><td class="px-6 py-4"><x-ui.badge :status="$registration->status" /></td><td class="px-6 py-4 text-slate-500">{{ $registration->updated_at->format('d M Y') }}</td><td class="px-6 py-4"><a href="{{ route('admin.verifications.show', $registration) }}" class="font-extrabold text-sky-600 hover:underline">Buka →</a></td></tr>
            @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">Tidak ada pendaftar pada status ini.</td></tr>
            @endforelse
        </tbody>
    </table></div>
    <div class="p-5">{{ $registrations->links() }}</div>
</section>
@endsection
