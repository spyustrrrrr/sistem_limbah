{{-- resources/views/berita-acara/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Berita Acara')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit Berita Acara</h1>
        <form method="POST" action="{{ route('berita-acara.update', $beritaAcara) }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $beritaAcara->tanggal->format('Y-m-d')) }}" class="border rounded px-2 py-1 w-full">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Keterangan</label>
                <textarea name="keterangan" class="border rounded px-2 py-1 w-full">{{ old('keterangan', $beritaAcara->keterangan) }}</textarea>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('berita-acara.show', $beritaAcara) }}" class="bg-gray-200 px-4 py-2 rounded">Batal</a>
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
