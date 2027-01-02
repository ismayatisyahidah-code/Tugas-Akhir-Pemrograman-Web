<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('log_aktivitas')
            ->leftJoin('users', 'log_aktivitas.user_id', '=', 'users.id')
            ->leftJoin('arsip', 'log_aktivitas.arsip_id', '=', 'arsip.id')
            ->select(
                'log_aktivitas.*',
                'users.nama as nama_pengguna',
                'arsip.judul as judul_arsip'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.nama', 'like', "%{$search}%")
                    ->orWhere('log_aktivitas.keterangan', 'like', "%{$search}%")
                    ->orWhere('arsip.judul', 'like', "%{$search}%");
            });
        }

        if ($request->filled('aksi')) {
            $query->where('log_aktivitas.aksi', $request->aksi);
        }

        $aktivitas = $query
            ->orderByDesc('log_aktivitas.created_at')
            ->paginate(10)
            ->withQueryString();

        $totalAktivitas = DB::table('log_aktivitas')->count();

        $aktivitasHariIni = DB::table('log_aktivitas')
            ->whereDate('created_at', today())
            ->count();

        $jenisAktivitas = DB::table('log_aktivitas')
            ->distinct()
            ->count('aksi');

        return view('admin.log-aktivitas', compact(
            'aktivitas',
            'totalAktivitas',
            'aktivitasHariIni',
            'jenisAktivitas'
        ));
    }
}
