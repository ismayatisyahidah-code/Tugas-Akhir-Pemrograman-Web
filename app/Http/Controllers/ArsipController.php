<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\RiwayatUnduhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    // Menampilkan daftar arsip yang sudah diterbitkan
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'kategori' => 'nullable|in:Materi,Catatan,Modul,Soal UTS,Soal UAS',
            'tahun_ajaran' => 'nullable|string|max:20',
            'mata_kuliah_id' => 'nullable|integer|exists:mata_kuliahs,id',
        ]);

        $query = Arsip::with(['user', 'mataKuliah'])
            ->where('status', 'published');

        $query->when($validated['search'] ?? null, function ($q, $search) {
            $q->where('judul', 'like', '%' . $search . '%');
        });

        $query->when($validated['kategori'] ?? null, function ($q, $kategori) {
            $q->where('kategori', $kategori);
        });

        $query->when($validated['tahun_ajaran'] ?? null, function ($q, $tahun) {
            $q->where('tahun_ajaran', $tahun);
        });

        $query->when($validated['mata_kuliah_id'] ?? null, function ($q, $id) {
            $q->where('mata_kuliah_id', $id);
        });

        $arsips = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'message' => 'Daftar arsip berhasil ditampilkan.',
            'data' => $arsips,
        ]);
    }

    // Menampilkan detail arsip
    public function show($id)
    {
        $arsip = Arsip::with(['user', 'mataKuliah'])
            ->where('status', 'published')
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail arsip berhasil ditampilkan.',
            'data' => $arsip,
        ]);
    }

    // Mengajukan arsip baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Materi,Catatan,Modul,Soal UTS,Soal UAS',
            'tahun_ajaran' => 'required|string|max:20',
            'tipe_sumber' => 'required|in:file_pdf,link_drive',
            'file' => 'required_if:tipe_sumber,file_pdf|nullable|file|mimes:pdf|max:10240',
            'link_url' => 'required_if:tipe_sumber,link_drive|nullable|url',
        ]);

        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('arsip', 'local');
        }

        $arsip = Arsip::create([
            'user_id' => $request->user()->id,
            'mata_kuliah_id' => $validated['mata_kuliah_id'],
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'tipe_sumber' => $validated['tipe_sumber'],
            'file_path' => $filePath,
            'link_url' => $validated['link_url'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Arsip berhasil diajukan dan menunggu persetujuan Admin.',
            'data' => $arsip,
        ], 201);
    }

    // Memperbarui data arsip (Admin)
    public function update(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|in:Materi,Catatan,Modul,Soal UTS,Soal UAS',
            'tahun_ajaran' => 'sometimes|required|string|max:20',
        ]);

        $arsip->update($validated);

        return response()->json([
            'message' => 'Arsip berhasil diperbarui.',
            'data' => $arsip,
        ]);
    }

    // Menghapus arsip (Admin)
    public function destroy($id)
    {
        $arsip = Arsip::findOrFail($id);

        if ($arsip->file_path) {
            Storage::disk('local')->delete($arsip->file_path);
        }

        $arsip->delete();

        return response()->json([
            'message' => 'Arsip berhasil dihapus.',
        ]);
    }

    // Menampilkan arsip yang menunggu persetujuan Admin
    public function pending()
    {
        $arsips = Arsip::with(['user', 'mataKuliah'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar arsip menunggu persetujuan.',
            'data' => $arsips,
        ]);
    }

    // Menyetujui arsip (Admin)
    public function approve($id)
    {
        $arsip = Arsip::where('status', 'pending')
            ->findOrFail($id);

        $arsip->update([
            'status' => 'published',
        ]);

        return response()->json([
            'message' => 'Arsip berhasil disetujui dan diterbitkan.',
            'data' => $arsip,
        ]);
    }

    // Menyembunyikan arsip (Admin)
    public function hide($id)
    {
        $arsip = Arsip::findOrFail($id);

        $arsip->update([
            'status' => 'hidden',
        ]);

        return response()->json([
            'message' => 'Arsip berhasil disembunyikan.',
        ]);
    }

    // Preview PDF
    public function preview($id)
    {
        $arsip = Arsip::where('status', 'published')
            ->findOrFail($id);

        if ($arsip->tipe_sumber !== 'file_pdf' || !$arsip->file_path) {
            abort(404, 'File PDF tidak tersedia.');
        }

        if (!Storage::disk('local')->exists($arsip->file_path)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        return Storage::disk('local')->response(
            $arsip->file_path,
            null,
            ['Content-Type' => 'application/pdf'],
            'inline'
        );
    }

    // Download PDF sekaligus mencatat riwayat unduhan
    public function download(Request $request, $id)
    {
        $arsip = Arsip::where('status', 'published')
            ->findOrFail($id);

        if ($arsip->tipe_sumber !== 'file_pdf' || !$arsip->file_path) {
            abort(404, 'File PDF tidak tersedia.');
        }

        if (!Storage::disk('local')->exists($arsip->file_path)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        // Menambah jumlah download arsip
        $arsip->increment('jumlah_download');

        // Menyimpan riwayat unduhan pengguna
        RiwayatUnduhan::create([
            'user_id' => $request->user()->id,
            'arsip_id' => $arsip->id,
        ]);

        // Mengunduh file PDF
        return Storage::disk('local')->download(
            $arsip->file_path,
            'arsip-' . $arsip->id . '.pdf'
        );
    }
}
