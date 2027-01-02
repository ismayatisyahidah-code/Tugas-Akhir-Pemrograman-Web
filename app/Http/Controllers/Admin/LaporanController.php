<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data laporan beserta nama pelapor dan dokumen.
        $query = DB::table('laporan_dokumen')
            ->join('users', 'laporan_dokumen.user_id', '=', 'users.id')
            ->join('arsip', 'laporan_dokumen.arsip_id', '=', 'arsip.id')
            ->select(
                'laporan_dokumen.*',
                'users.nama as nama_pelapor',
                'arsip.judul as judul_arsip'
            );

        // Pencarian laporan.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.nama', 'like', "%{$search}%")
                    ->orWhere('arsip.judul', 'like', "%{$search}%")
                    ->orWhere('laporan_dokumen.deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter jenis masalah.
        if ($request->filled('alasan')) {
            $query->where('laporan_dokumen.alasan', $request->alasan);
        }

        // Mengambil laporan dan pagination.
        $laporan = $query
            ->orderByDesc('laporan_dokumen.created_at')
            ->paginate(10)
            ->withQueryString();

        // Statistik laporan.
        $totalLaporan = DB::table('laporan_dokumen')->count();

        $laporanHariIni = DB::table('laporan_dokumen')
            ->whereDate('created_at', today())
            ->count();

        $jenisMasalah = DB::table('laporan_dokumen')
            ->distinct()
            ->count('alasan');

        return view('admin.laporan', compact(
            'laporan',
            'totalLaporan',
            'laporanHariIni',
            'jenisMasalah'
        ));
    }
}
