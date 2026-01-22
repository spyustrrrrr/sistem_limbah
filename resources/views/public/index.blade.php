{{-- resources/views/public/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Transparansi Limbah')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Sistem Transparansi Pengelolaan Limbah
        </h1>
        <p class="text-gray-600">
            Data limbah yang dapat diakses oleh publik secara transparan
        </p>
    </div>

    {{-- Stats Card --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-lg shadow">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-green-600 mb-1">Total Limbah Masuk</p>
                    <p class="text-3xl font-bold text-green-700">{{ number_format($totalLimbahMasuk, 2) }}</p>
                    <p class="text-xs text-green-600 mt-1">Ton/Kg</p>
                </div>
                <div class="text-green-500 text-4xl">📥</div>
            </div>
        </div>

        <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg shadow">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-red-600 mb-1">Total Limbah Keluar</p>
                    <p class="text-3xl font-bold text-red-700">{{ number_format($totalLimbahKeluar, 2) }}</p>
                    <p class="text-xs text-red-600 mt-1">Ton/Kg</p>
                </div>
                <div class="text-red-500 text-4xl">📤</div>
            </div>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg shadow">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-blue-600 mb-1">Sisa Limbah</p>
                    <p class="text-3xl font-bold text-blue-700">
                        {{ number_format($totalLimbahMasuk - $totalLimbahKeluar, 2) }}
                    </p>
                    <p class="text-xs text-blue-600 mt-1">Ton/Kg</p>
                </div>
                <div class="text-blue-500 text-4xl">📊</div>
            </div>
        </div>
    </div>

    {{-- Quick Access --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <a href="{{ route('public.limbah-masuk') }}" 
           class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition block">
            <h3 class="text-xl font-bold text-gray-800 mb-2">📥 Data Limbah Masuk</h3>
            <p class="text-gray-600">Lihat seluruh data limbah yang masuk ke fasilitas</p>
        </a>

        <a href="{{ route('public.limbah-keluar') }}" 
           class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition block">
            <h3 class="text-xl font-bold text-gray-800 mb-2">📤 Data Limbah Keluar</h3>
            <p class="text-gray-600">Lihat seluruh data limbah yang keluar dari fasilitas</p>
        </a>
    </div>

    {{-- Recent Berita Acara --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Berita Acara Terbaru</h2>
        
        @if($recentBeritaAcara->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Nomor BA
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Jenis
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Tanggal
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Jumlah Item
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Status
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($recentBeritaAcara as $ba)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                {{ $ba->nomor_ba }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $ba->jenis === 'masuk' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($ba->jenis) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">
                                {{ $ba->tanggal->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">
                                {{ $ba->limbah->count() }} item
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    Terverifikasi
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <a href="{{ route('public.berita-acara', $ba) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-8">Belum ada berita acara yang diverifikasi</p>
        @endif
    </div>
</div>
@endsection