{{-- resources/views/berita-acara/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Buat Berita Acara')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Buat Berita Acara Baru</h1>
            <p class="text-gray-600 mt-2">Isi form berikut untuk membuat berita acara limbah</p>
        </div>

        <form action="{{ route('berita-acara.store') }}" method="POST" class="bg-white rounded-lg shadow p-6">
            @csrf

            {{-- Informasi BA --}}
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Berita Acara</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Limbah <span class="text-red-500">*</span>
                        </label>
                        <select name="jenis" required 
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Jenis</option>
                            <option value="masuk">Limbah Masuk</option>
                            <option value="keluar">Limbah Keluar</option>
                        </select>
                        @error('jenis')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('tanggal')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" 
                              class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Keterangan tambahan (opsional)"></textarea>
                </div>
            </div>

            {{-- Daftar Limbah --}}
            <div class="mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">Daftar Limbah</h2>
                    <button type="button" onclick="addLimbahRow()" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                        + Tambah Limbah
                    </button>
                </div>

                <div id="limbah-container" class="space-y-4">
                    {{-- Limbah row template akan ditambahkan di sini via JS --}}
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end space-x-4">
                <a href="{{ route('berita-acara.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg">
                    Simpan Berita Acara
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let limbahIndex = 0;

function addLimbahRow() {
    const container = document.getElementById('limbah-container');
    const row = document.createElement('div');
    row.className = 'border border-gray-200 rounded-lg p-4 bg-gray-50';
    row.innerHTML = `
        <div class="flex justify-between items-start mb-4">
            <h3 class="font-semibold text-gray-700">Limbah #${limbahIndex + 1}</h3>
            <button type="button" onclick="this.closest('.border').remove()" 
                    class="text-red-500 hover:text-red-700 text-sm">
                Hapus
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Limbah <span class="text-red-500">*</span>
                </label>
                <input type="text" name="limbah[${limbahIndex}][nama_limbah]" required
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Jenis Limbah <span class="text-red-500">*</span>
                </label>
                <select name="limbah[${limbahIndex}][jenis_limbah]" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Jenis</option>
                    <option value="B3">B3 (Bahan Berbahaya & Beracun)</option>
                    <option value="Non-B3">Non-B3</option>
                    <option value="Organik">Organik</option>
                    <option value="Anorganik">Anorganik</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kode Limbah
                </label>
                <input type="text" name="limbah[${limbahIndex}][kode_limbah]"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Jumlah <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-2">
                    <input type="number" step="0.01" name="limbah[${limbahIndex}][jumlah]" required
                           class="flex-1 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <select name="limbah[${limbahIndex}][satuan]" required
                            class="border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="kg">Kg</option>
                        <option value="ton">Ton</option>
                        <option value="liter">Liter</option>
                        <option value="m3">m³</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Sumber Limbah
                </label>
                <input type="text" name="limbah[${limbahIndex}][sumber_limbah]"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tujuan Limbah
                </label>
                <input type="text" name="limbah[${limbahIndex}][tujuan_limbah]"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="limbah[${limbahIndex}][deskripsi]" rows="2"
                          class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>
        </div>
    `;
    container.appendChild(row);
    limbahIndex++;
}

// Add first row on page load
document.addEventListener('DOMContentLoaded', function() {
    addLimbahRow();
});
</script>
@endsection
