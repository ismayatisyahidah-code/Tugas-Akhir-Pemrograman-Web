<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\DashboardController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard berdasarkan role pengguna
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'dosen') {
        return view('dosen.dashboard');
    }

    return view('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Mahasiswa
    Route::view('/katalog', 'katalog')->name('katalog');
    Route::view('/arsip/detail', 'detail')->name('detail');
    Route::view('/pengajuan', 'pengajuan')->name('pengajuan');
    Route::view('/favorit', 'favorit')->name('favorit');
    Route::view('/riwayat', 'riwayat')->name('riwayat');

    // Dosen
    Route::view('/dosen/mata-kuliah', 'dosen.mata-kuliah')
        ->name('dosen.matkul');

    Route::view('/dosen/materi', 'dosen.kelola-materi')
        ->name('dosen.materi');
});

// Route khusus Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna');

        Route::get('/arsip', [ArsipController::class, 'index'])
            ->name('arsip');

        Route::patch('/arsip/{id}/status', [ArsipController::class, 'toggleStatus'])
            ->name('arsip.toggle-status');

        Route::delete('/arsip/{id}', [ArsipController::class, 'destroy'])
            ->name('arsip.destroy');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan');

        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas');
    });

// Route autentikasi Laravel Breeze
require __DIR__.'/auth.php';
