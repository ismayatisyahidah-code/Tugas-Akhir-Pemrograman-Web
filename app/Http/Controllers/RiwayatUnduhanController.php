<?php

namespace App\Http\Controllers;

use App\Models\RiwayatUnduhan;
use Illuminate\Http\Request;

class RiwayatUnduhanController extends Controller
{
    // Menampilkan riwayat unduhan milik user
    public function index(Request $request)
    {
        $riwayat = RiwayatUnduhan::with([
                'arsip.mataKuliah',
                'arsip.user'
            ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Riwayat unduhan berhasil ditampilkan.',
            'data' => $riwayat,
        ]);
    }

    // Menghapus satu riwayat unduhan
    public function destroy(Request $request, $id)
    {
        $riwayat = RiwayatUnduhan::where(
                'user_id',
                $request->user()->id
            )
            ->findOrFail($id);

        $riwayat->delete();

        return response()->json([
            'message' => 'Riwayat unduhan berhasil dihapus.',
        ]);
    }

    // Menghapus seluruh riwayat unduhan
    public function destroyAll(Request $request)
    {
        RiwayatUnduhan::where('user_id', $request->user()->id)
            ->delete();

        return response()->json([
            'message' => 'Seluruh riwayat unduhan berhasil dihapus.',
        ]);
    }
}
