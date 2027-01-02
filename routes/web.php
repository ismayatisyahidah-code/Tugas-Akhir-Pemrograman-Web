<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\RiwayatUnduhanController;
use App\Http\Controllers\LaporanDokumenController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\LogAktivitasController;

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\KategoriArsipController;
use App\Http\Controllers\Admin\PenugasanDosenController;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD SEMENTARA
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

    // ARSIP PUBLIK
    Route::get('/arsip', [ArsipController::class, 'index'])
        ->name('arsip.index');

    Route::get('/arsip/{id}', [ArsipController::class, 'show'])
        ->name('arsip.show');

    // PREVIEW DAN DOWNLOAD
    Route::get('/arsip/{id}/preview', [ArsipController::class, 'preview'])
        ->name('arsip.preview');

    Route::get('/arsip/{id}/download', [ArsipController::class, 'download'])
        ->name('arsip.download');

    // PENGELOLAAN ARSIP DOSEN
    Route::middleware('role:dosen')
        ->prefix('dosen/arsip')
        ->name('dosen.arsip.')
        ->group(function () {

            Route::get('/', [ArsipController::class, 'arsipSaya'])
                ->name('index');

            Route::post('/', [ArsipController::class, 'store'])
                ->name('store');

            Route::put('/{id}', [ArsipController::class, 'update'])
                ->name('update');

            Route::delete('/{id}', [ArsipController::class, 'destroy'])
                ->name('destroy');
        });

    // PENGAJUAN ARSIP MAHASISWA
    Route::middleware('role:mahasiswa')
        ->prefix('mahasiswa/pengajuan-arsip')
        ->name('mahasiswa.pengajuan-arsip.')
        ->group(function () {

            Route::post('/', [ArsipController::class, 'store'])
                ->name('store');
        });

    // KHUSUS ADMIN
    Route::middleware('role:admin')->group(function () {

        // CRUD PENGGUNA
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

        // CRUD PROGRAM STUDI
        Route::prefix('admin/program-studi')
            ->name('admin.program-studi.')
            ->controller(ProgramStudiController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{programStudi}/edit', 'edit')->name('edit');
                Route::put('/{programStudi}', 'update')->name('update');
                Route::patch('/{programStudi}/deactivate', 'destroy')->name('destroy');
                Route::patch('/{programStudi}/activate', 'activate')->name('activate');
            });

        // CRUD MATA KULIAH
        Route::prefix('admin/mata-kuliah')
            ->name('admin.mata-kuliah.')
            ->controller(MataKuliahController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{mataKuliah}/edit', 'edit')->name('edit');
                Route::put('/{mataKuliah}', 'update')->name('update');
                Route::patch('/{mataKuliah}/deactivate', 'destroy')->name('destroy');
                Route::patch('/{mataKuliah}/activate', 'activate')->name('activate');
            });

        // CRUD KATEGORI ARSIP
        Route::prefix('admin/kategori-arsip')
            ->name('admin.kategori-arsip.')
            ->controller(KategoriArsipController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{kategoriArsip}/edit', 'edit')->name('edit');
                Route::put('/{kategoriArsip}', 'update')->name('update');
                Route::patch('/{kategoriArsip}/deactivate', 'destroy')->name('destroy');
                Route::patch('/{kategoriArsip}/activate', 'activate')->name('activate');
            });

        // PENUGASAN DOSEN
        Route::prefix('admin/penugasan-dosen')
            ->name('admin.penugasan-dosen.')
            ->controller(PenugasanDosenController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');

                Route::delete('/{dosen}/{mataKuliah}', 'destroy')
                    ->name('destroy');
            });

        // UPLOAD DAN PENGELOLAAN ARSIP ADMIN
        Route::post('/admin/arsip', [ArsipController::class, 'store'])
            ->name('admin.arsip.store');

        Route::put('/admin/arsip/{id}', [ArsipController::class, 'update'])
            ->name('admin.arsip.update');

        Route::delete('/admin/arsip/{id}', [ArsipController::class, 'destroy'])
            ->name('admin.arsip.destroy');

        Route::patch('/admin/arsip/{id}/hide', [ArsipController::class, 'hide'])
            ->name('admin.arsip.hide');

        // VERIFIKASI PENGAJUAN ARSIP
        Route::get('/admin/pengajuan-arsip', [ArsipController::class, 'pending'])
            ->name('admin.pengajuan-arsip.index');

        Route::post('/admin/pengajuan-arsip/{id}/approve', [ArsipController::class, 'approve'])
            ->name('admin.pengajuan-arsip.approve');

        Route::post('/admin/pengajuan-arsip/{id}/reject', [ArsipController::class, 'reject'])
            ->name('admin.pengajuan-arsip.reject');

        // DAFTAR SELURUH LAPORAN DOKUMEN ADMIN
        Route::get('/admin/laporan-dokumen', [LaporanDokumenController::class, 'adminIndex'])
            ->name('admin.laporan-dokumen.index');
    });

    // BOOKMARK
    Route::get('/bookmark', [BookmarkController::class, 'index'])
        ->name('bookmark.index');

    Route::post('/bookmark/{arsipId}', [BookmarkController::class, 'store'])
        ->name('bookmark.store');

    Route::delete('/bookmark/{arsipId}', [BookmarkController::class, 'destroy'])
        ->name('bookmark.destroy');

    // RIWAYAT UNDUHAN
    Route::get('/riwayat-unduhan', [RiwayatUnduhanController::class, 'index'])
        ->name('riwayat-unduhan.index');

    // LAPORAN DOKUMEN PENGGUNA

    // Melihat daftar laporan milik sendiri
    Route::get('/laporan-dokumen', [LaporanDokumenController::class, 'index'])
        ->name('laporan-dokumen.index');

    // Mengirim laporan dokumen berdasarkan ID arsip
    Route::post('/laporan-dokumen/{arsipId}', [LaporanDokumenController::class, 'store'])
        ->name('laporan-dokumen.store');

    // Menghapus laporan milik sendiri
    Route::delete('/laporan-dokumen/{id}', [LaporanDokumenController::class, 'destroy'])
        ->name('laporan-dokumen.destroy');

    // RATING
    Route::post('/rating/{arsipId}', [RatingController::class, 'store'])
        ->name('rating.store');
        
    // LOG AKTIVITAS
    Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
        ->name('log-aktivitas.index');
});

require __DIR__.'/auth.php';
