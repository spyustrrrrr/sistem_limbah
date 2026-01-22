{{-- resources/views/layouts/partials/status-badge.blade.php --}}
@props(['status'])
@php
    $map = [
        'draft' => 'bg-gray-100 text-gray-700',
        'menunggu_ttd' => 'bg-yellow-100 text-yellow-700',
        'ditandatangani' => 'bg-blue-100 text-blue-700',
        'diverifikasi' => 'bg-green-100 text-green-800',
        'dipublikasikan' => 'bg-purple-100 text-purple-800',
    ];
@endphp
<span class="px-2 py-1 rounded-full text-xs font-semibold {{ $map[$status] ?? 'bg-gray-100 text-gray-700' }}">
    {{ ucfirst($status) }}
</span>
