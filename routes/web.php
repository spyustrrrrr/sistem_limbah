<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaAcaraController;
use App\Http\Controllers\TandaTanganController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===================================
// PUBLIC ROUTES - Semua orang bisa akses
// ===================================
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/limbah-masuk', [PublicController::class, 'limbahMasuk'])->name('public.limbah-masuk');
Route::get('/limbah-keluar', [PublicController::class, 'limbahKeluar'])->name('public.limbah-keluar');
Route::get('/berita-acara/{beritaAcara}', [PublicController::class, 'beritaAcara'])->name('public.berita-acara');
Route::get('/statistik', [PublicController::class, 'statistik'])->name('public.statistik');

// ===================================
// AUTHENTICATION ROUTES
// ===================================
Auth::routes();

// ===================================
// PROTECTED ROUTES - Butuh Login
// ===================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ===================================
    // BERITA ACARA ROUTES
    // ===================================
    Route::prefix('berita-acara')->name('berita-acara.')->group(function () {
        
        // List & View
        Route::get('/', [BeritaAcaraController::class, 'index'])
            ->name('index')
            ->middleware('permission:create-berita-acara');
        
        Route::get('/{beritaAcara}', [BeritaAcaraController::class, 'show'])
            ->name('show');
        
        // Create
        Route::get('/create/new', [BeritaAcaraController::class, 'create'])
            ->name('create')
            ->middleware('permission:create-berita-acara');
        
        Route::post('/', [BeritaAcaraController::class, 'store'])
            ->name('store')
            ->middleware('permission:create-berita-acara');
        
        // Edit
        Route::get('/{beritaAcara}/edit', [BeritaAcaraController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:edit-berita-acara');
        
        Route::put('/{beritaAcara}', [BeritaAcaraController::class, 'update'])
            ->name('update')
            ->middleware('permission:edit-berita-acara');
        
        // Delete
        Route::delete('/{beritaAcara}', [BeritaAcaraController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:delete-berita-acara');
        
        // Submit untuk tanda tangan
        Route::post('/{beritaAcara}/submit', [BeritaAcaraController::class, 'submitForSignature'])
            ->name('submit')
            ->middleware('permission:edit-berita-acara');
        
        // Verifikasi (Admin only)
        Route::post('/{beritaAcara}/verify', [BeritaAcaraController::class, 'verify'])
            ->name('verify')
            ->middleware('permission:verify-berita-acara');

        Route::post('/{beritaAcara}/verifikasi', [BeritaAcaraController::class, 'verifikasi'])
            ->name('verifikasi')
            ->middleware('permission:verify-berita-acara');
    });

    // ===================================
    // TANDA TANGAN ROUTES
    // ===================================
    Route::prefix('tanda-tangan')->name('tanda-tangan.')->group(function () {
        
        // Form signature
        Route::get('/{beritaAcara}/sign', [TandaTanganController::class, 'showSignatureForm'])
            ->name('form')
            ->middleware('permission:sign-berita-acara');
        
        // Submit signature
        Route::post('/{beritaAcara}/sign', [TandaTanganController::class, 'sign'])
            ->name('sign')
            ->middleware('permission:sign-berita-acara');
        
        // Remove signature (jika belum diverifikasi)
        Route::delete('/{beritaAcara}/remove', [TandaTanganController::class, 'removeSignature'])
            ->name('remove')
            ->middleware('permission:sign-berita-acara');
    });

    // ===================================
    // ADMIN ROUTES (opsional - untuk future features)
    // ===================================
    Route::prefix('admin')->name('admin.')->middleware('role:Admin')->group(function () {
        // Dashboard admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        // User management (future)
        // Route::resource('users', UserController::class);
    });
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
