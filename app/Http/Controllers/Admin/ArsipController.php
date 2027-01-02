<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('arsip')
            ->join('kategori_arsip', 'arsip.kategori_id', '=', 'kategori_arsip.id')
            ->join('mata_kuliah', 'arsip.mata_kuliah_id', '=', 'mata_kuliah.id')
            ->join('users', 'arsip.pengunggah_id', '=', 'users.id')
            ->select(
                'arsip.*',
                'kategori_arsip.nama as nama_kategori',
                'mata_kuliah.nama as nama_mata_kuliah',
                'users.nama as nama_pengunggah'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('arsip.judul', 'like', "%{$search}%")
                    ->orWhere('mata_kuliah.nama', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('arsip.kategori_id', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('arsip.status_publikasi', $request->status);
        }

        $arsip = $query
            ->orderByDesc('arsip.created_at')
            ->paginate(10)
            ->withQueryString();

        $kategori = DB::table('kategori_arsip')
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();

        $totalArsip = DB::table('arsip')->count();

        $arsipDitampilkan = DB::table('arsip')
            ->where('status_publikasi', 'dipublikasikan')
            ->count();

        $arsipDisembunyikan = DB::table('arsip')
            ->where('status_publikasi', 'disembunyikan')
            ->count();

        return view('admin.arsip', compact(
            'arsip',
            'kategori',
            'totalArsip',
            'arsipDitampilkan',
            'arsipDisembunyikan'
        ));
    }

    public function toggleStatus($id)
    {
        $arsip = DB::table('arsip')->where('id', $id)->first();

        if (!$arsip) {
            return redirect()
                ->route('admin.arsip')
                ->with('error', 'Arsip tidak ditemukan.');
        }

        $statusBaru = $arsip->status_publikasi === 'dipublikasikan'
            ? 'disembunyikan'
            : 'dipublikasikan';

        DB::transaction(function () use ($id, $statusBaru, $arsip) {
            DB::table('arsip')
                ->where('id', $id)
                ->update([
                    'status_publikasi' => $statusBaru,
                    'updated_at' => now(),
                ]);

            DB::table('log_aktivitas')->insert([
                'user_id' => auth()->id(),
                'aksi' => 'ubah_status',
                'arsip_id' => $id,
                'keterangan' => $statusBaru === 'disembunyikan'
                    ? 'Admin menyembunyikan arsip: ' . $arsip->judul
                    : 'Admin menampilkan kembali arsip: ' . $arsip->judul,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.arsip')
            ->with(
                'success',
                $statusBaru === 'disembunyikan'
                    ? 'Arsip berhasil disembunyikan.'
                    : 'Arsip berhasil ditampilkan kembali.'
            );
    }

    public function destroy($id)
    {
        $arsip = DB::table('arsip')->where('id', $id)->first();

        if (!$arsip) {
            return redirect()
                ->route('admin.arsip')
                ->with('error', 'Arsip tidak ditemukan.');
        }

        DB::transaction(function () use ($id, $arsip) {
            DB::table('log_aktivitas')->insert([
                'user_id' => auth()->id(),
                'aksi' => 'hapus',
                'arsip_id' => $id,
                'keterangan' => 'Admin menghapus arsip: ' . $arsip->judul,
                'created_at' => now(),
            ]);

            DB::table('arsip')
                ->where('id', $id)
                ->delete();
        });

        return redirect()
            ->route('admin.arsip')
            ->with('success', 'Arsip berhasil dihapus secara permanen.');
    }
}
