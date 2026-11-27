@props(['value'])

@php
    $normalized = strtolower((string) $value);
    $styles = match ($normalized) {
        'lunas', 'selesai' => 'bg-green-100 text-green-800',
        'proses', 'pending' => 'bg-yellow-100 text-yellow-800',
        'diambil' => 'bg-blue-100 text-blue-800',
        'belum lunas', 'batalkan' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-block text-xs font-bold px-3 py-1 rounded-full uppercase {$styles}"]) }}>
    {{ strtoupper($value) }}
</span>
