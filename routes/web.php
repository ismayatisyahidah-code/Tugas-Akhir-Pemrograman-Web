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

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ARSIP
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

        Route::get('/laporan-dokumen/admin', [LaporanDokumenController::class, 'adminIndex'])
            ->name('laporan.admin.index');
    });

    Route::get('/arsip/{id}', [ArsipController::class, 'show'])
        ->name('arsip.show');

    Route::post('/arsip', [ArsipController::class, 'store'])
        ->middleware('role:mahasiswa,dosen')
        ->name('arsip.store');

    Route::get('/arsip/{id}/preview', [ArsipController::class, 'preview'])
        ->name('arsip.preview');

    Route::get('/arsip/{id}/download', [ArsipController::class, 'download'])
        ->name('arsip.download');

    // BOOKMARK (tabel favorit)
    Route::get('/bookmark', [BookmarkController::class, 'index'])
        ->name('bookmark.index');

    Route::post('/bookmark/{arsipId}', [BookmarkController::class, 'store'])
        ->name('bookmark.store');

    Route::delete('/bookmark/{arsipId}', [BookmarkController::class, 'destroy'])
        ->name('bookmark.destroy');

    // RIWAYAT UNDUHAN
    Route::get('/riwayat-unduhan', [RiwayatUnduhanController::class, 'index'])
        ->name('riwayat.index');

    Route::delete('/riwayat-unduhan/{id}', [RiwayatUnduhanController::class, 'destroy'])
        ->name('riwayat.destroy');

    Route::delete('/riwayat-unduhan', [RiwayatUnduhanController::class, 'destroyAll'])
        ->name('riwayat.destroyAll');

    // LAPORAN DOKUMEN
    Route::get('/laporan-dokumen', [LaporanDokumenController::class, 'index'])
        ->name('laporan.index');

    Route::post('/laporan-dokumen/{arsipId}', [LaporanDokumenController::class, 'store'])
        ->name('laporan.store');

    Route::delete('/laporan-dokumen/{id}', [LaporanDokumenController::class, 'destroy'])
        ->name('laporan.destroy');

});

// AUTHENTICATION
require __DIR__.'/auth.php';
