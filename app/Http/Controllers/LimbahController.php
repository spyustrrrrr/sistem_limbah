<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Limbah;
use App\Models\BeritaAcara;
use Illuminate\Support\Facades\Auth;

class LimbahController extends Controller
{
    /**
     * Tampilkan detail limbah (internal)
     */
    public function show(Limbah $limbah)
    {
        $this->authorize('view-limbah');
        return view('limbah.show', compact('limbah'));
    }

    /**
     * Form edit limbah (hanya jika berita acara belum diverifikasi)
     */
    public function edit(Limbah $limbah)
    {
        $this->authorize('edit-limbah');
        if ($limbah->beritaAcara->is_locked || $limbah->beritaAcara->isVerified()) {
            return back()->with('error', 'Data limbah tidak dapat diubah karena berita acara sudah diverifikasi.');
        }
        return view('limbah.edit', compact('limbah'));
    }

    /**
     * Update limbah
     */
    public function update(Request $request, Limbah $limbah)
    {
        $this->authorize('edit-limbah');
        if ($limbah->beritaAcara->is_locked || $limbah->beritaAcara->isVerified()) {
            return back()->with('error', 'Data limbah tidak dapat diubah karena berita acara sudah diverifikasi.');
        }
        $validated = $request->validate([
            'nama_limbah' => 'required|string|max:255',
            'jenis_limbah' => 'required|string|max:100',
            'kode_limbah' => 'nullable|string|max:50',
            'jumlah' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'sumber_limbah' => 'nullable|string|max:255',
            'tujuan_limbah' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
        ]);
        $limbah->update($validated);
        return redirect()->route('berita-acara.show', $limbah->beritaAcara)
            ->with('success', 'Data limbah berhasil diupdate!');
    }

    /**
     * Hapus limbah (hanya jika berita acara belum diverifikasi)
     */
    public function destroy(Limbah $limbah)
    {
        $this->authorize('delete-limbah');
        if ($limbah->beritaAcara->is_locked || $limbah->beritaAcara->isVerified()) {
            return back()->with('error', 'Data limbah tidak dapat dihapus karena berita acara sudah diverifikasi.');
        }
        $limbah->delete();
        return back()->with('success', 'Data limbah berhasil dihapus!');
    }
}
