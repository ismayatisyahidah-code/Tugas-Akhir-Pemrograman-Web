<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;

class LogAktivitasController extends Controller
{
    // Menampilkan seluruh log aktivitas (khusus Admin)
    public function index()
    {
        $logAktivitas = LogAktivitas::with([
            'user:id,nama,email',
            'arsip:id,judul',
        ])
            ->latest('created_at')
            ->paginate(20);

        return response()->json([
            'message' => 'Log aktivitas berhasil ditampilkan.',
            'data' => $logAktivitas,
        ]);
    }

    // Menampilkan detail satu log aktivitas
    public function show($id)
    {
        $log = LogAktivitas::with([
            'user:id,nama,email',
            'arsip:id,judul',
        ])->findOrFail($id);

        return response()->json([
            'message' => 'Detail log aktivitas berhasil ditampilkan.',
            'data' => $log,
        ]);
    }
}
