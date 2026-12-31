<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Rating;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    // Menampilkan rating suatu arsip
    public function index($arsipId)
    {
        $arsip = Arsip::where('status_publikasi', 'dipublikasikan')
            ->findOrFail($arsipId);

        $ratings = Rating::with('user:id,nama')
            ->where('arsip_id', $arsip->id)
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Rating arsip berhasil ditampilkan.',
            'data' => [
                'rata_rata' => round($ratings->avg('bintang') ?? 0, 2),
                'jumlah_rating' => $ratings->count(),
                'ratings' => $ratings,
            ],
        ]);
    }

    // Memberikan atau memperbarui rating
    public function store(Request $request, $arsipId)
    {
        $validated = $request->validate([
            'bintang' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $arsip = Arsip::where('status_publikasi', 'dipublikasikan')
            ->findOrFail($arsipId);

        $rating = DB::transaction(function () use (
            $request,
            $arsip,
            $validated
        ) {
            $ratingLama = Rating::where('user_id', $request->user()->id)
                ->where('arsip_id', $arsip->id)
                ->exists();

            $rating = Rating::updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'arsip_id' => $arsip->id,
                ],
                [
                    'bintang' => $validated['bintang'],
                    'komentar' => $validated['komentar'] ?? null,
                ]
            );

            LogAktivitas::create([
                'user_id' => $request->user()->id,
                'aksi' => 'ubah',
                'arsip_id' => $arsip->id,
                'keterangan' => ($ratingLama
                    ? 'Memperbarui rating arsip: '
                    : 'Memberikan rating arsip: ')
                    . $arsip->judul
                    . ' (' . $validated['bintang'] . ' bintang)',
            ]);

            return $rating;
        });

        return response()->json([
            'message' => 'Rating berhasil disimpan.',
            'data' => $rating,
        ]);
    }
}
