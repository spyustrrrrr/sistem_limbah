{{-- resources/views/berita-acara/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Berita Acara')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Daftar Berita Acara</h1>
        <div class="mb-4 flex justify-between items-center">
            <form method="GET" class="flex gap-2 w-full max-w-md">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor/keterangan..." class="border rounded px-2 py-1 w-full">
                <button class="bg-blue-500 text-white px-4 py-1 rounded">Cari</button>
            </form>
            @can('create-berita-acara')
            <a href="{{ route('berita-acara.create') }}" class="ml-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Berita Acara</a>
            @endcan
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-2 py-1 border">Nomor BA</th>
                        <th class="px-2 py-1 border">Jenis</th>
                        <th class="px-2 py-1 border">Tanggal</th>
                        <th class="px-2 py-1 border">Status</th>
                        <th class="px-2 py-1 border">Jumlah Limbah</th>
                        <th class="px-2 py-1 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beritaAcara as $ba)
                    <tr>
                        <td class="px-2 py-1 border">{{ $ba->nomor_ba }}</td>
                        <td class="px-2 py-1 border">
                            <span class="px-2 py-1 text-xs rounded-full {{ $ba->jenis === 'masuk' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ ucfirst($ba->jenis) }}</span>
                        </td>
                        <td class="px-2 py-1 border">{{ $ba->tanggal->format('d/m/Y') }}</td>
                        <td class="px-2 py-1 border">
                            @include('layouts.partials.status-badge', ['status' => $ba->status])
                        </td>
                        <td class="px-2 py-1 border">{{ $ba->limbah->count() }}</td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('berita-acara.show', $ba) }}" class="text-blue-600 hover:underline">Detail</a>
                            @if($ba->canBeEdited())
                                <a href="{{ route('berita-acara.edit', $ba) }}" class="ml-2 text-yellow-600 hover:underline">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4">Tidak ada berita acara</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $beritaAcara->links() }}</div>
    </div>
</div>
@endsection
