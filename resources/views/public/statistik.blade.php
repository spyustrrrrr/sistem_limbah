{{-- resources/views/public/statistik.blade.php --}}
@extends('layouts.app')

@section('title', 'Statistik Limbah')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Statistik & Rekapitulasi Limbah</h1>
        <div class="mb-6">
            <h2 class="font-semibold mb-2">Total Limbah Masuk</h2>
            <div class="text-3xl font-bold text-green-700 mb-2">{{ number_format($totalLimbahMasuk, 2) }} Ton/Kg</div>
        </div>
        <div class="mb-6">
            <h2 class="font-semibold mb-2">Total Limbah Keluar</h2>
            <div class="text-3xl font-bold text-red-700 mb-2">{{ number_format($totalLimbahKeluar, 2) }} Ton/Kg</div>
        </div>
        <div class="mb-6">
            <h2 class="font-semibold mb-2">Sisa Limbah</h2>
            <div class="text-3xl font-bold text-blue-700 mb-2">{{ number_format($totalLimbahMasuk - $totalLimbahKeluar, 2) }} Ton/Kg</div>
        </div>
        {{-- Tambahkan grafik/chart jika ingin (pakai chart.js atau library lain) --}}
    </div>
</div>
@endsection
