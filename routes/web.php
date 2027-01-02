<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PenggunaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $user = auth()->user();

    // Jika Admin, arahkan ke Dashboard Admin
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Jika Dosen, tampilkan Dashboard Dosen
    if ($user->role === 'dosen') {
        return view('dosen.dashboard');
    }

    // Jika Mahasiswa, tampilkan Dashboard Mahasiswa
    return view('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::view('/katalog', 'katalog')->middleware('auth')->name('katalog');
Route::view('/arsip/detail', 'detail')->middleware('auth')->name('detail');
Route::view('/pengajuan', 'pengajuan')->middleware('auth')->name('pengajuan');
Route::view('/favorit', 'favorit')->middleware('auth')->name('favorit');
Route::view('/riwayat', 'riwayat')->middleware('auth')->name('riwayat');
Route::view('/dosen/mata-kuliah', 'dosen.mata-kuliah')->middleware('auth')->name('dosen.matkul');
Route::view('/dosen/materi', 'dosen.kelola-materi')->middleware('auth')->name('dosen.materi');

// Route Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna');
        // Manajemen Arsip
        Route::get('/arsip', [ArsipController::class, 'index'])
            ->name('arsip');

        Route::patch('/arsip/{id}/status', [ArsipController::class, 'toggleStatus'])
            ->name('arsip.toggle-status');

        Route::delete('/arsip/{id}', [ArsipController::class, 'destroy'])
            ->name('arsip.destroy');

        // Laporan Dokumen
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan');

        // Log Aktivitas
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas');
});