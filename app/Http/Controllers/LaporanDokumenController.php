<?php

namespace App\Http\Controllers;

use App\Models\LaporanDokumen;
use App\Models\Arsip;
use Illuminate\Http\Request;

class LaporanDokumenController extends Controller
{
    // Menampilkan laporan milik mahasiswa yang sedang login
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
        $arsip = Arsip::where('status', 'published')
            ->findOrFail($arsipId);

        $validated = $request->validate([
            'alasan' => [
                'required',
                'in:File Rusak,Tidak Sesuai Deskripsi,Tidak Relevan,Lainnya',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $laporan = LaporanDokumen::create([
            'user_id' => $request->user()->id,
            'arsip_id' => $arsip->id,
            'alasan' => $validated['alasan'],
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dikirim dan menunggu penanganan Admin.',
            'data' => $laporan,
        ], 201);
    }

    // Menghapus laporan milik sendiri yang masih pending
    public function destroy(Request $request, $id)
    {
        $laporan = LaporanDokumen::where('user_id', $request->user()->id)
            ->where('status', 'pending')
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

    // Menyelesaikan laporan (Admin)
    public function resolve($id)
    {
        $laporan = LaporanDokumen::findOrFail($id);

        $laporan->update([
            'status' => 'resolved',
        ]);

        return response()->json([
            'message' => 'Laporan berhasil diselesaikan.',
            'data' => $laporan,
        ]);
    }
}
