<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use App\Models\TandaTanganDigital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TandaTanganController extends Controller
{
    /**
     * Sign berita acara dengan tanda tangan digital
     */
    public function sign(Request $request, BeritaAcara $beritaAcara)
    {
        $this->authorize('sign-berita-acara');
        
        // Validasi status berita acara
        if ($beritaAcara->is_locked) {
            return back()->with('error', 'Berita acara sudah dikunci, tidak dapat ditandatangani');
        }

        if ($beritaAcara->status !== 'menunggu_ttd' && $beritaAcara->status !== 'ditandatangani') {
            return back()->with('error', 'Berita acara belum siap untuk ditandatangani');
        }

        // Validasi input
        $validated = $request->validate([
            'nama_penandatangan' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'signature' => 'required|string', // Base64 encoded signature
        ]);

        // Check apakah user sudah tanda tangan sebelumnya
        $existingSignature = $beritaAcara->tandaTangan()
            ->where('user_id', Auth::id())
            ->first();

        if ($existingSignature) {
            return back()->with('error', 'Anda sudah menandatangani berita acara ini sebelumnya');
        }

        try {
            // Buat tanda tangan digital
            TandaTanganDigital::create([
                'berita_acara_id' => $beritaAcara->id,
                'user_id' => Auth::id(),
                'nama_penandatangan' => $validated['nama_penandatangan'],
                'jabatan' => $validated['jabatan'],
                'signature_data' => $validated['signature'],
                'ip_address' => $request->ip(),
                'signed_at' => now(),
            ]);

            // Update status berita acara menjadi ditandatangani
            $beritaAcara->update(['status' => 'ditandatangani']);

            return back()->with('success', 'Tanda tangan digital berhasil ditambahkan');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan tanda tangan: ' . $e->getMessage());
        }
    }

    /**
     * Show signature form
     */
    public function showSignatureForm(BeritaAcara $beritaAcara)
    {
        $this->authorize('sign-berita-acara');

        // Check apakah sudah pernah sign
        $alreadySigned = $beritaAcara->tandaTangan()
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadySigned) {
            return redirect()
                ->route('berita-acara.show', $beritaAcara)
                ->with('info', 'Anda sudah menandatangani berita acara ini');
        }

        return view('berita-acara.sign', compact('beritaAcara'));
    }

    /**
     * Remove signature (jika belum diverifikasi)
     */
    public function removeSignature(BeritaAcara $beritaAcara)
    {
        $this->authorize('sign-berita-acara');

        if ($beritaAcara->is_locked || $beritaAcara->isVerified()) {
            return back()->with('error', 'Tidak dapat menghapus tanda tangan, berita acara sudah diverifikasi');
        }

        $signature = $beritaAcara->tandaTangan()
            ->where('user_id', Auth::id())
            ->first();

        if (!$signature) {
            return back()->with('error', 'Tanda tangan tidak ditemukan');
        }

        $signature->delete();

        // Update status jika tidak ada tanda tangan lagi
        if ($beritaAcara->tandaTangan()->count() === 0) {
            $beritaAcara->update(['status' => 'menunggu_ttd']);
        }

        return back()->with('success', 'Tanda tangan berhasil dihapus');
    }
}