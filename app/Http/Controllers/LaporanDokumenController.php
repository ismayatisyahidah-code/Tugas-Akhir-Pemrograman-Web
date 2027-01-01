<?php

namespace App\Http\Controllers;

use App\Models\LaporanDokumen;
use App\Models\Arsip;
use Illuminate\Http\Request;

class LaporanDokumenController extends Controller
{
    // Menampilkan laporan milik user yang sedang login
    public function index(Request $request)
    {
        $laporan = LaporanDokumen::with(['arsip', 'user'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Daftar laporan berhasil ditampilkan.',
            'data' => $laporan,
        ]);
    }

    // Mengirim laporan dokumen
    public function store(Request $request, $arsipId)
    {
        $arsip = Arsip::where('status_publikasi', 'dipublikasikan')
            ->findOrFail($arsipId);

        $validated = $request->validate([
            'alasan' => ['required', 'in:salah,rusak,tidak_sesuai,lainnya'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        $laporan = LaporanDokumen::create([
            'user_id' => $request->user()->id,
            'arsip_id' => $arsip->id,
            'alasan' => $validated['alasan'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dikirim.',
            'data' => $laporan,
        ], 201);
    }

    // Menghapus laporan milik sendiri
    public function destroy(Request $request, $id)
    {
        $laporan = LaporanDokumen::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $laporan->delete();

        return response()->json([
            'message' => 'Laporan berhasil dihapus.',
        ]);
    }

    // Menampilkan semua laporan (Admin)
    public function adminIndex()
    {
        $laporan = LaporanDokumen::with(['user', 'arsip'])
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Daftar seluruh laporan berhasil ditampilkan.',
            'data' => $laporan,
        ]);
    }
}
