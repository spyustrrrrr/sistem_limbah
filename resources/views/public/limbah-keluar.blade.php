{{-- resources/views/public/limbah-keluar.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Limbah Keluar')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-5xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Data Limbah Keluar</h1>
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama limbah..." class="border rounded px-2 py-1 w-full">
            <button class="bg-blue-500 text-white px-4 py-1 rounded">Cari</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-2 py-1 border">Nama Limbah</th>
                        <th class="px-2 py-1 border">Jenis</th>
                        <th class="px-2 py-1 border">Jumlah</th>
                        <th class="px-2 py-1 border">Satuan</th>
                        <th class="px-2 py-1 border">Tanggal Keluar</th>
                        <th class="px-2 py-1 border">Berita Acara</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($limbah as $item)
                    <tr>
                        <td class="px-2 py-1 border">{{ $item->nama_limbah }}</td>
                        <td class="px-2 py-1 border">{{ $item->jenis_limbah }}</td>
                        <td class="px-2 py-1 border">{{ number_format($item->jumlah, 2) }}</td>
                        <td class="px-2 py-1 border">{{ $item->satuan }}</td>
                        <td class="px-2 py-1 border">{{ $item->beritaAcara->tanggal->format('d/m/Y') }}</td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('public.berita-acara', $item->beritaAcara) }}" class="text-blue-600 hover:underline">Lihat BA</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4">Tidak ada data limbah keluar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $limbah->links() }}</div>
    </div>
</div>
@endsection
