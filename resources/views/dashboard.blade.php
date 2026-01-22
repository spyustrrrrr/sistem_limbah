{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>

        <!-- Role Info -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Akun</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama</p>
                    <p class="font-semibold">{{ Auth::user()->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold">{{ Auth::user()->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Role</p>
                    <p class="font-semibold">{{ Auth::user()->roles->pluck('name')->join(', ') }}</p>
                </div>
            </div>
        </div>

        <!-- Status & Aksi Cepat -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Status Sistem</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Status Verifikasi Data</p>
                    <span class="inline-block px-2 py-1 rounded text-xs font-semibold
                        @if(Auth::user()->hasRole('Admin')) bg-green-100 text-green-700
                        @elseif(Auth::user()->hasRole('Petugas')) bg-yellow-100 text-yellow-700
                        @elseif(Auth::user()->hasRole('Pihak Terkait')) bg-blue-100 text-blue-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ Auth::user()->roles->first()->name ?? 'Publik' }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Aksi Terakhir</p>
                    <span class="font-semibold text-gray-800">
                        {{ Auth::user()->updated_at ? Auth::user()->updated_at->diffForHumans() : '-' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @can('create-berita-acara')
            <a href="{{ route('berita-acara.create') }}" 
               class="bg-blue-50 hover:bg-blue-100 border-2 border-blue-500 rounded-lg p-6 transition">
                <div class="flex items-center space-x-4">
                    <div class="text-blue-500 text-4xl">📝</div>
                    <div>
                        <h3 class="font-bold text-gray-800">Buat Berita Acara</h3>
                        <p class="text-sm text-gray-600">Buat BA limbah baru</p>
                    </div>
                </div>
            </a>
            @endcan

            @can('create-berita-acara')
            <a href="{{ route('berita-acara.index') }}" 
               class="bg-green-50 hover:bg-green-100 border-2 border-green-500 rounded-lg p-6 transition">
                <div class="flex items-center space-x-4">
                    <div class="text-green-500 text-4xl">📋</div>
                    <div>
                        <h3 class="font-bold text-gray-800">Daftar Berita Acara</h3>
                        <p class="text-sm text-gray-600">Lihat semua BA</p>
                    </div>
                </div>
            </a>
            @endcan

            <a href="{{ route('public.index') }}" 
               class="bg-purple-50 hover:bg-purple-100 border-2 border-purple-500 rounded-lg p-6 transition">
                <div class="flex items-center space-x-4">
                    <div class="text-purple-500 text-4xl">👁️</div>
                    <div>
                        <h3 class="font-bold text-gray-800">Lihat Dashboard Publik</h3>
                        <p class="text-sm text-gray-600">Transparansi data</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Permissions Info -->
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Hak Akses Anda</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @forelse(Auth::user()->getAllPermissions() as $permission)
                    <div class="bg-gray-100 px-3 py-2 rounded text-sm">
                        ✓ {{ str_replace('-', ' ', ucfirst($permission->name)) }}
                    </div>
                @empty
                    <p class="text-gray-500 col-span-full">Tidak ada permission khusus</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection