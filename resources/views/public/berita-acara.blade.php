{{-- resources/views/public/berita-acara.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Berita Acara')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Detail Berita Acara</h1>
        <div class="mb-4">
            <div class="flex flex-wrap gap-4 items-center">
                <span class="font-semibold">Nomor BA:</span> <span>{{ $beritaAcara->nomor_ba }}</span>
                <span class="font-semibold">Jenis:</span> <span class="px-2 py-1 rounded-full text-xs {{ $beritaAcara->jenis === 'masuk' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ ucfirst($beritaAcara->jenis) }}</span>
                <span class="font-semibold">Tanggal:</span> <span>{{ $beritaAcara->tanggal->format('d/m/Y') }}</span>
            </div>
        </div>
        <div class="mb-4">
            <span class="font-semibold">Status:</span>
            <span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">{{ ucfirst($beritaAcara->status) }}</span>
        </div>
        <div class="mb-4">
            <span class="font-semibold">Keterangan:</span>
            <span>{{ $beritaAcara->keterangan ?? '-' }}</span>
        </div>
        <div class="mb-6">
            <h2 class="font-bold mb-2">Daftar Limbah</h2>
            <table class="w-full text-sm border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-2 py-1 border">Nama Limbah</th>
                        <th class="px-2 py-1 border">Jenis</th>
                        <th class="px-2 py-1 border">Jumlah</th>
                        <th class="px-2 py-1 border">Satuan</th>
                        <th class="px-2 py-1 border">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($beritaAcara->limbah as $limbah)
                    <tr>
                        <td class="px-2 py-1 border">{{ $limbah->nama_limbah }}</td>
                        <td class="px-2 py-1 border">{{ $limbah->jenis_limbah }}</td>
                        <td class="px-2 py-1 border">{{ number_format($limbah->jumlah, 2) }}</td>
                        <td class="px-2 py-1 border">{{ $limbah->satuan }}</td>
                        <td class="px-2 py-1 border">{{ $limbah->deskripsi ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mb-4">
            <h2 class="font-bold mb-2">Tanda Tangan Digital</h2>
            @if($beritaAcara->tandaTangan->count())
                <ul class="list-disc ml-6">
                    @foreach($beritaAcara->tandaTangan as $ttd)
                        <li>
                            <span class="font-semibold">{{ $ttd->nama_penandatangan }}</span> ({{ $ttd->jabatan }})
                            <span class="text-xs text-gray-500">ditandatangani pada {{ $ttd->signed_at->format('d/m/Y H:i') }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <span class="text-gray-500">Belum ada tanda tangan digital</span>
            @endif
        </div>
    </div>
</div>
@endsection
