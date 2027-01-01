<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Arsip;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    // Menampilkan daftar bookmark milik user yang sedang login
    public function index(Request $request)
    {
        $bookmarks = Bookmark::with(['arsip.mataKuliah', 'arsip.user'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Daftar bookmark berhasil ditampilkan.',
            'data' => $bookmarks,
        ]);
    }

    // Menambahkan arsip ke bookmark
    public function store(Request $request, $arsipId)
    {
        $arsip = Arsip::where('status_publikasi', 'dipublikasikan')
            ->findOrFail($arsipId);

        $bookmark = Bookmark::firstOrCreate([
            'user_id' => $request->user()->id,
            'arsip_id' => $arsip->id,
        ]);

        return response()->json([
            'message' => $bookmark->wasRecentlyCreated
                ? 'Arsip berhasil ditambahkan ke bookmark.'
                : 'Arsip sudah ada di bookmark.',
            'data' => $bookmark,
        ], $bookmark->wasRecentlyCreated ? 201 : 200);
    }

    // Menghapus arsip dari bookmark
    public function destroy(Request $request, $arsipId)
    {
        $bookmark = Bookmark::where('user_id', $request->user()->id)
            ->where('arsip_id', $arsipId)
            ->firstOrFail();

        $bookmark->delete();

        return response()->json([
            'message' => 'Bookmark berhasil dihapus.',
        ]);
    }
}
