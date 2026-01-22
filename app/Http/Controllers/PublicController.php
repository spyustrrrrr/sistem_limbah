<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use App\Models\Limbah;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Dashboard publik - transparansi data limbah
     */
    public function index()
    {
        // Total limbah masuk yang sudah diverifikasi
        $totalLimbahMasuk = Limbah::whereHas('beritaAcara', function($q) {
            $q->where('jenis', 'masuk')
              ->where('is_locked', true)
              ->where('status', 'diverifikasi');
        })->sum('jumlah');

        // Total limbah keluar yang sudah diverifikasi
        $totalLimbahKeluar = Limbah::whereHas('beritaAcara', function($q) {
            $q->where('jenis', 'keluar')
              ->where('is_locked', true)
              ->where('status', 'diverifikasi');
        })->sum('jumlah');

        // Berita acara terbaru yang sudah diverifikasi
        $recentBeritaAcara = BeritaAcara::where('is_locked', true)
            ->where('status', 'diverifikasi')
            ->with(['limbah'])
            ->latest('tanggal')
            ->take(10)
            ->get();

        return view('public.index', compact(
            'totalLimbahMasuk',
            'totalLimbahKeluar',
            'recentBeritaAcara'
        ));
    }

    /**
     * Halaman data limbah masuk
     */
    public function limbahMasuk(Request $request)
    {
        $query = Limbah::whereHas('beritaAcara', function($q) {
            $q->where('jenis', 'masuk')
              ->where('is_locked', true)
              ->where('status', 'diverifikasi');
        })->with('beritaAcara');

        // Filter berdasarkan jenis limbah
        if ($request->filled('jenis_limbah')) {
            $query->where('jenis_limbah', $request->jenis_limbah);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereHas('beritaAcara', function($q) use ($request) {
                $q->where('tanggal', '>=', $request->tanggal_dari);
            });
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereHas('beritaAcara', function($q) use ($request) {
                $q->where('tanggal', '<=', $request->tanggal_sampai);
            });
        }

        $limbah = $query->latest('created_at')->paginate(20);

        // Get distinct jenis limbah untuk filter
        $jenisLimbah = Limbah::verified()
            ->byJenisBA('masuk')
            ->distinct()
            ->pluck('jenis_limbah');

        return view('public.limbah-masuk', compact('limbah', 'jenisLimbah'));
    }

    /**
     * Halaman data limbah keluar
     */
    public function limbahKeluar(Request $request)
    {
        $query = Limbah::whereHas('beritaAcara', function($q) {
            $q->where('jenis', 'keluar')
              ->where('is_locked', true)
              ->where('status', 'diverifikasi');
        })->with('beritaAcara');

        // Filter berdasarkan jenis limbah
        if ($request->filled('jenis_limbah')) {
            $query->where('jenis_limbah', $request->jenis_limbah);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereHas('beritaAcara', function($q) use ($request) {
                $q->where('tanggal', '>=', $request->tanggal_dari);
            });
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereHas('beritaAcara', function($q) use ($request) {
                $q->where('tanggal', '<=', $request->tanggal_sampai);
            });
        }

        $limbah = $query->latest('created_at')->paginate(20);

        // Get distinct jenis limbah untuk filter
        $jenisLimbah = Limbah::verified()
            ->byJenisBA('keluar')
            ->distinct()
            ->pluck('jenis_limbah');

        return view('public.limbah-keluar', compact('limbah', 'jenisLimbah'));
    }

    /**
     * Detail berita acara (hanya yang sudah diverifikasi)
     */
    public function beritaAcara(BeritaAcara $beritaAcara)
    {
        // Hanya tampilkan BA yang sudah diverifikasi
        if (!$beritaAcara->is_locked || $beritaAcara->status !== 'diverifikasi') {
            abort(404, 'Berita acara tidak ditemukan atau belum dipublikasikan');
        }

        $beritaAcara->load(['limbah', 'tandaTangan.user', 'creator', 'verifier']);
        
        return view('public.berita-acara', compact('beritaAcara'));
    }

    /**
     * Statistik limbah
     */
    public function statistik()
    {
        // Statistik per jenis limbah
        $statistikJenis = Limbah::verified()
            ->selectRaw('jenis_limbah, SUM(jumlah) as total')
            ->groupBy('jenis_limbah')
            ->get();

        // Statistik per bulan (tahun ini)
        $year = date('Y');
        $statistikBulanan = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $masuk = Limbah::verified()
                ->byJenisBA('masuk')
                ->whereHas('beritaAcara', function($q) use ($year, $month) {
                    $q->whereYear('tanggal', $year)
                      ->whereMonth('tanggal', $month);
                })
                ->sum('jumlah');

            $keluar = Limbah::verified()
                ->byJenisBA('keluar')
                ->whereHas('beritaAcara', function($q) use ($year, $month) {
                    $q->whereYear('tanggal', $year)
                      ->whereMonth('tanggal', $month);
                })
                ->sum('jumlah');

            $statistikBulanan[] = [
                'bulan' => date('F', mktime(0, 0, 0, $month, 1)),
                'masuk' => $masuk,
                'keluar' => $keluar,
            ];
        }

        return view('public.statistik', compact('statistikJenis', 'statistikBulanan'));
    }
}