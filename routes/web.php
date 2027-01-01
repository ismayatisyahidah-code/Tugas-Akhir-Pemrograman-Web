<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\RiwayatUnduhanController;
use App\Http\Controllers\LaporanDokumenController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\Admin\UserController;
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

        // KELOLA PENGGUNA
        Route::prefix('admin/users')
            ->name('admin.users.')
            ->controller(UserController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/create', 'create')->name('create');

                Route::post('/', 'store')->name('store');

                Route::get('/{user}/edit', 'edit')->name('edit');

                Route::put('/{user}', 'update')->name('update');

                Route::patch('/{user}/deactivate', 'destroy')->name('destroy');

                Route::patch('/{user}/activate', 'activate')->name('activate');
            });

        // PENGAJUAN ARSIP
        Route::get('/arsip/pending', [ArsipController::class, 'pending'])
            ->name('arsip.pending');

        Route::patch('/arsip/{id}/approve', [ArsipController::class, 'approve'])
            ->name('arsip.approve');

        Route::patch('/arsip/{id}/reject', [ArsipController::class, 'reject'])
            ->name('arsip.reject');

        // KELOLA ARSIP
        Route::patch('/arsip/{id}/hide', [ArsipController::class, 'hide'])
            ->name('arsip.hide');

        Route::put('/arsip/{id}', [ArsipController::class, 'update'])
            ->name('arsip.update');

        Route::delete('/arsip/{id}', [ArsipController::class, 'destroy'])
            ->name('arsip.destroy');

        // LAPORAN DOKUMEN ADMIN
        Route::get('/laporan-dokumen/admin', [LaporanDokumenController::class, 'adminIndex'])
            ->name('laporan.admin.index');

        // LOG AKTIVITAS ADMIN
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas.index');

        Route::get('/log-aktivitas/{id}', [LogAktivitasController::class, 'show'])
            ->name('log-aktivitas.show');
    });

    // DETAIL DAN FILE ARSIP
    Route::get('/arsip/{id}', [ArsipController::class, 'show'])
        ->name('arsip.show');

    Route::post('/arsip', [ArsipController::class, 'store'])
        ->middleware('role:mahasiswa,dosen')
        ->name('arsip.store');

    Route::get('/arsip/{id}/preview', [ArsipController::class, 'preview'])
        ->name('arsip.preview');

    Route::get('/arsip/{id}/download', [ArsipController::class, 'download'])
        ->name('arsip.download');

    // BOOKMARK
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

    // RATING ARSIP
    Route::get('/arsip/{arsipId}/rating', [RatingController::class, 'index'])
        ->name('rating.index');

    Route::post('/arsip/{arsipId}/rating', [RatingController::class, 'store'])
        ->middleware('role:mahasiswa,dosen')
        ->name('rating.store');
});

require __DIR__.'/auth.php';