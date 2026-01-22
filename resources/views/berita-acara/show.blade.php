{{-- resources/views/berita-acara/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Berita Acara')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-5xl mx-auto">
        {{-- Header --}}
        <div class="mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $beritaAcara->nomor_ba }}</h1>
                <p class="text-gray-600 mt-2">Detail Berita Acara Limbah</p>
            </div>
            <div>
                @if($beritaAcara->status === 'draft')
                    <span class="px-4 py-2 bg-gray-100 text-gray-800 rounded-lg">Draft</span>
                @elseif($beritaAcara->status === 'menunggu_ttd')
                    <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg">Menunggu TTD</span>
                @elseif($beritaAcara->status === 'ditandatangani')
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg">Ditandatangani</span>
                @elseif($beritaAcara->status === 'diverifikasi')
                    <span class="px-4 py-2 bg-green-100 text-green-800 rounded-lg">✓ Terverifikasi</span>
                @endif
            </div>
        </div>

        {{-- Info BA --}}
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Berita Acara</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Jenis</p>
                    <p class="font-semibold">{{ ucfirst($beritaAcara->jenis) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tanggal</p>
                    <p class="font-semibold">{{ $beritaAcara->tanggal->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Dibuat Oleh</p>
                    <p class="font-semibold">{{ $beritaAcara->creator->name }}</p>
                </div>
                @if($beritaAcara->verified_by)
                <div>
                    <p class="text-sm text-gray-600">Diverifikasi Oleh</p>
                    <p class="font-semibold">{{ $beritaAcara->verifier->name }}</p>
                </div>
                @endif
            </div>
            @if($beritaAcara->keterangan)
            <div class="mt-4">
                <p class="text-sm text-gray-600">Keterangan</p>
                <p class="mt-1">{{ $beritaAcara->keterangan }}</p>
            </div>
            @endif
        </div>

        {{-- Daftar Limbah --}}
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Daftar Limbah</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sumber/Tujuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($beritaAcara->limbah as $index => $limbah)
                        <tr>
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $limbah->nama_limbah }}</td>
                            <td class="px-4 py-3">{{ $limbah->jenis_limbah }}</td>
                            <td class="px-4 py-3">{{ number_format($limbah->jumlah, 2) }} {{ $limbah->satuan }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $beritaAcara->jenis === 'masuk' ? $limbah->sumber_limbah : $limbah->tujuan_limbah }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tanda Tangan --}}
        @if($beritaAcara->tandaTangan->count() > 0)
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Tanda Tangan Digital</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($beritaAcara->tandaTangan as $ttd)
                <div class="border border-gray-200 rounded-lg p-4">
                    <p class="font-semibold">{{ $ttd->nama_penandatangan }}</p>
                    <p class="text-sm text-gray-600">{{ $ttd->jabatan }}</p>
                    <p class="text-xs text-gray-500 mt-2">
                        Ditandatangani: {{ $ttd->signed_at->format('d/m/Y H:i') }}
                    </p>
                    <div class="mt-2 h-20 bg-gray-50 rounded border border-gray-200 flex items-center justify-center">
                        <span class="text-gray-400 text-xs">Tanda Tangan Digital</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Actions --}}
        <div class="flex justify-end space-x-4">
            @can('sign-berita-acara')
                @if($beritaAcara->status === 'menunggu_ttd' && !$beritaAcara->tandaTangan->where('user_id', auth()->id())->count())
                <button onclick="openSignatureModal()" 
                        class="px-6 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg">
                    Tandatangani BA
                </button>
                @endif
            @endcan

            @can('verify-berita-acara')
                @if($beritaAcara->status === 'ditandatangani' && !$beritaAcara->isVerified())
                <form action="{{ route('berita-acara.verify', $beritaAcara) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Verifikasi berita acara ini? Data akan dipublikasikan dan tidak dapat diubah.')"
                            class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">
                        Verifikasi & Publikasikan
                    </button>
                </form>
                @endif
            @endcan
        </div>
    </div>
</div>

{{-- Signature Modal (simplified) --}}
<div id="signatureModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full">
        <h3 class="text-xl font-bold mb-4">Tanda Tangan Digital</h3>
        <form action="{{ route('berita-acara.sign', $beritaAcara) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penandatangan</label>
                <input type="text" name="nama_penandatangan" required
                       class="w-full border-gray-300 rounded-lg">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan</label>
                <input type="text" name="jabatan" required
                       class="w-full border-gray-300 rounded-lg">
            </div>
            <input type="hidden" name="signature" value="signature_data_here">
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeSignatureModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg">Batal</button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openSignatureModal() {
    document.getElementById('signatureModal').classList.remove('hidden');
}
function closeSignatureModal() {
    document.getElementById('signatureModal').classList.add('hidden');
}
</script>
@endsection