<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\RiwayatUnduhanController;
use App\Http\Controllers\LaporanDokumenController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // =========================
    // PROFILE
    // =========================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // =========================
    // ARSIP
    // =========================
    Route::get('/arsip', [ArsipController::class, 'index'])
        ->name('arsip.index');

    // KHUSUS ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::get('/arsip/pending', [ArsipController::class, 'pending'])
            ->name('arsip.pending');

        Route::patch('/arsip/{id}/approve', [ArsipController::class, 'approve'])
            ->name('arsip.approve');

        Route::patch('/arsip/{id}/hide', [ArsipController::class, 'hide'])
            ->name('arsip.hide');

        Route::put('/arsip/{id}', [ArsipController::class, 'update'])
            ->name('arsip.update');

        Route::delete('/arsip/{id}', [ArsipController::class, 'destroy'])
            ->name('arsip.destroy');

        // Melihat semua laporan dokumen (Admin)
        Route::get('/laporan-dokumen/admin', [LaporanDokumenController::class, 'adminIndex'])
            ->name('laporan.admin.index');

        // Menyelesaikan laporan (Admin)
        Route::patch('/laporan-dokumen/{id}/resolve', [LaporanDokumenController::class, 'resolve'])
            ->name('laporan.resolve');
    });

    // Detail arsip
    Route::get('/arsip/{id}', [ArsipController::class, 'show'])
        ->name('arsip.show');

    // Upload arsip
    Route::post('/arsip', [ArsipController::class, 'store'])
        ->middleware('role:mahasiswa,dosen')
        ->name('arsip.store');

    // Preview dan download
    Route::get('/arsip/{id}/preview', [ArsipController::class, 'preview'])
        ->name('arsip.preview');

    Route::get('/arsip/{id}/download', [ArsipController::class, 'download'])
        ->name('arsip.download');


    // =========================
    // BOOKMARK
    // =========================
    Route::get('/bookmark', [BookmarkController::class, 'index'])
        ->name('bookmark.index');

    Route::post('/bookmark/{arsipId}', [BookmarkController::class, 'store'])
        ->name('bookmark.store');

    Route::delete('/bookmark/{arsipId}', [BookmarkController::class, 'destroy'])
        ->name('bookmark.destroy');


    // =========================
    // RIWAYAT UNDUHAN
    // =========================
    Route::get('/riwayat-unduhan', [RiwayatUnduhanController::class, 'index'])
        ->name('riwayat.index');

    Route::delete('/riwayat-unduhan/{id}', [RiwayatUnduhanController::class, 'destroy'])
        ->name('riwayat.destroy');

    Route::delete('/riwayat-unduhan', [RiwayatUnduhanController::class, 'destroyAll'])
        ->name('riwayat.destroyAll');


    // =========================
    // LAPORAN DOKUMEN
    // =========================

    // Melihat laporan milik sendiri
    Route::get('/laporan-dokumen', [LaporanDokumenController::class, 'index'])
        ->name('laporan.index');

    // Mengirim laporan terhadap arsip
    Route::post('/laporan-dokumen/{arsipId}', [LaporanDokumenController::class, 'store'])
        ->name('laporan.store');

    // Menghapus laporan milik sendiri
    Route::delete('/laporan-dokumen/{id}', [LaporanDokumenController::class, 'destroy'])
        ->name('laporan.destroy');

});

// AUTHENTICATION
require __DIR__.'/auth.php';
