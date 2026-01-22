<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BeritaAcaraController extends Controller
{
    /**
     * Display a listing of berita acara
     */
    public function index()
    {
        $this->authorize('create-berita-acara');
        
        $beritaAcara = BeritaAcara::with(['limbah', 'tandaTangan', 'creator'])
            ->latest()
            ->paginate(15);
            
        return view('berita-acara.index', compact('beritaAcara'));
    }

    /**
     * Show the form for creating a new berita acara
     */
    public function create()
    {
        $this->authorize('create-berita-acara');
        
        return view('berita-acara.create');
    }

    /**
     * Store a newly created berita acara
     */
    public function store(Request $request)
    {
        $this->authorize('create-berita-acara');
        
        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
            'limbah' => 'required|array|min:1',
            'limbah.*.nama_limbah' => 'required|string|max:255',
            'limbah.*.jenis_limbah' => 'required|string|max:100',
            'limbah.*.kode_limbah' => 'nullable|string|max:50',
            'limbah.*.jumlah' => 'required|numeric|min:0',
            'limbah.*.satuan' => 'required|string|max:20',
            'limbah.*.sumber_limbah' => 'nullable|string|max:255',
            'limbah.*.tujuan_limbah' => 'nullable|string|max:255',
            'limbah.*.deskripsi' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // Buat Berita Acara
            $beritaAcara = BeritaAcara::create([
                'nomor_ba' => BeritaAcara::generateNomorBA($validated['jenis']),
                'jenis' => $validated['jenis'],
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'],
                'status' => 'draft',
                'created_by' => Auth::id(),
            ]);

            // Buat data limbah
            foreach ($validated['limbah'] as $limbahData) {
                $beritaAcara->limbah()->create($limbahData);
            }

            DB::commit();
            
            return redirect()
                ->route('berita-acara.show', $beritaAcara)
                ->with('success', 'Berita acara berhasil dibuat!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat berita acara: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified berita acara
     */
    public function show(BeritaAcara $beritaAcara)
    {
        $beritaAcara->load(['limbah', 'tandaTangan.user', 'creator', 'verifier']);
        
        return view('berita-acara.show', compact('beritaAcara'));
    }

    /**
     * Show the form for editing berita acara
     */
    public function edit(BeritaAcara $beritaAcara)
    {
        $this->authorize('edit-berita-acara');
        
        // Tidak bisa edit jika sudah diverifikasi atau locked
        if ($beritaAcara->is_locked || $beritaAcara->isVerified()) {
            return back()->with('error', 'Berita acara sudah diverifikasi, tidak dapat diubah');
        }

        // Hanya creator yang bisa edit
        if (Auth::id() !== $beritaAcara->created_by && !(Auth::user()->role === 'Admin')) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengedit berita acara ini');
        }

        return view('berita-acara.edit', compact('beritaAcara'));
    }

    /**
     * Update the specified berita acara
     */
    public function update(Request $request, BeritaAcara $beritaAcara)
    {
        $this->authorize('edit-berita-acara');
        
        if ($beritaAcara->is_locked || $beritaAcara->isVerified()) {
            return back()->with('error', 'Berita acara sudah diverifikasi, tidak dapat diubah');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $beritaAcara->update($validated);

        return redirect()
            ->route('berita-acara.show', $beritaAcara)
            ->with('success', 'Berita acara berhasil diupdate!');
    }

    /**
     * Remove the specified berita acara
     */
    public function destroy(BeritaAcara $beritaAcara)
    {
        $this->authorize('delete-berita-acara');
        
        if ($beritaAcara->is_locked) {
            return back()->with('error', 'Berita acara sudah dikunci, tidak dapat dihapus');
        }

        $beritaAcara->delete();

        return redirect()
            ->route('berita-acara.index')
            ->with('success', 'Berita acara berhasil dihapus!');
    }

    /**
     * Submit berita acara untuk tanda tangan
     */
    public function submitForSignature(BeritaAcara $beritaAcara)
    {
        $this->authorize('edit-berita-acara');
        
        if ($beritaAcara->limbah->count() === 0) {
            return back()->with('error', 'Tambahkan minimal 1 limbah sebelum submit');
        }

        if ($beritaAcara->status !== 'draft') {
            return back()->with('error', 'Berita acara sudah disubmit');
        }

        $beritaAcara->update(['status' => 'menunggu_ttd']);
        
        return back()->with('success', 'Berita acara berhasil disubmit untuk tanda tangan');
    }

    /**
     * Verify berita acara (Admin only)
     */
    public function verify(BeritaAcara $beritaAcara)
    {
        $this->authorize('verify-berita-acara');
        
        if (!$beritaAcara->isFullySigned()) {
            return back()->with('error', 'Berita acara belum ditandatangani semua pihak');
        }

        if ($beritaAcara->isVerified()) {
            return back()->with('error', 'Berita acara sudah diverifikasi');
        }

        $beritaAcara->update([
            'status' => 'diverifikasi',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'is_locked' => true,
        ]);

        return back()->with('success', 'Berita acara berhasil diverifikasi dan dipublikasikan');
    }

    /**
     * Verifikasi berita acara (Admin)
     */
    public function verifikasi(BeritaAcara $beritaAcara)
    {
        $this->authorize('verify-berita-acara');
        if ($beritaAcara->is_locked || $beritaAcara->isVerified()) {
            return back()->with('error', 'Berita acara sudah diverifikasi.');
        }
        $beritaAcara->verifyAndPublish(Auth::id());
        return redirect()->route('berita-acara.show', $beritaAcara)
            ->with('success', 'Berita acara berhasil diverifikasi dan dipublikasikan!');
    }
}