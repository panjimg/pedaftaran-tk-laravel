@props(['variant' => 'primary', 'type' => 'submit'])
@php
    $variants = [
        'primary' => 'bg-sky-500 text-white shadow-lg shadow-sky-200 hover:bg-sky-600',
        'yellow' => 'bg-sunshine text-slate-900 shadow-lg shadow-yellow-100 hover:bg-yellow-300',
        'outline' => 'border border-slate-200 bg-white text-slate-700 hover:border-sky-300 hover:text-sky-600',
        'danger' => 'bg-rose-500 text-white hover:bg-rose-600',
    ];
@endphp
<button type="{{ $type }}" {{ $attributes->class(['inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 text-sm font-extrabold transition duration-200 hover:scale-[1.02] active:scale-95 disabled:cursor-not-allowed disabled:opacity-50', $variants[$variant] ?? $variants['primary']]) }}>
    {{ $slot }}
</button>
