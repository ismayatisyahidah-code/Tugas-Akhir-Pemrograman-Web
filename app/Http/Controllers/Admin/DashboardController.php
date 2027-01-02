<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik pengguna
        $totalPengguna = DB::table('users')->count();

        $totalDosen = DB::table('users')
            ->where('role', 'dosen')
            ->count();

        // Statistik arsip
        $totalArsip = DB::table('arsip')->count();

        // Statistik laporan
        $totalLaporan = DB::table('laporan_dokumen')->count();

        // Lima aktivitas terbaru
        $aktivitasTerbaru = DB::table('log_aktivitas')
            ->leftJoin('users', 'log_aktivitas.user_id', '=', 'users.id')
            ->select(
                'log_aktivitas.aksi',
                'log_aktivitas.keterangan',
                'log_aktivitas.created_at',
                'users.nama as nama_pengguna'
            )
            ->orderByDesc('log_aktivitas.created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengguna',
            'totalDosen',
            'totalArsip',
            'totalLaporan',
            'aktivitasTerbaru'
        ));
    }
}
