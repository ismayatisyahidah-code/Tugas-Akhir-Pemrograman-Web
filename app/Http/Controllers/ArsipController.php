<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\KategoriArsip;
use App\Models\PengajuanArsip;
use App\Models\RiwayatUnduhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    // Menampilkan daftar arsip yang dipublikasikan
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'kategori_id' => 'nullable|integer|exists:kategori_arsip,id',
            'tahun' => 'nullable|integer',
            'semester' => 'nullable|in:ganjil,genap',
            'mata_kuliah_id' => 'nullable|integer|exists:mata_kuliah,id',
        ]);

        $query = Arsip::with(['user', 'mataKuliah', 'kategori'])
            ->where('status_publikasi', 'dipublikasikan');

        $query->when($validated['search'] ?? null, function ($q, $search) {
            $q->where('judul', 'like', '%' . $search . '%');
        });

        foreach (['kategori_id', 'tahun', 'semester', 'mata_kuliah_id'] as $kolom) {
            $query->when($validated[$kolom] ?? null, function ($q, $nilai) use ($kolom) {
                $q->where($kolom, $nilai);
            });
        }

        return response()->json([
            'message' => 'Daftar arsip berhasil ditampilkan.',
            'data' => $query->latest()->paginate(10)->withQueryString(),
        ]);
    }

    // Menampilkan detail arsip
    public function show($id)
    {
        $arsip = Arsip::with(['user', 'mataKuliah', 'kategori'])
            ->where('status_publikasi', 'dipublikasikan')
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail arsip berhasil ditampilkan.',
            'data' => $arsip,
        ]);
    }

    // Dosen: langsung terbit. Mahasiswa: masuk pengajuan (hanya soal).
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'kategori_id' => 'required|exists:kategori_arsip,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'semester' => 'required|in:ganjil,genap',
            'tahun' => 'required|integer|min:2000|max:2100',
            'file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $user = $request->user();

        if ($user->role === 'dosen') {
            $diampu = DB::table('penugasan_dosen')
                ->where('dosen_id', $user->id)
                ->where('mata_kuliah_id', $validated['mata_kuliah_id'])
                ->exists();

            abort_unless($diampu, 403, 'Anda tidak mengampu mata kuliah ini.');
        } else {
            $jenis = KategoriArsip::findOrFail($validated['kategori_id'])->jenis;

            abort_unless($jenis === 'soal', 422, 'Mahasiswa hanya dapat mengajukan soal.');
        }

        $file = $request->file('file');

        $data = [
            'mata_kuliah_id' => $validated['mata_kuliah_id'],
            'kategori_id' => $validated['kategori_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'semester' => $validated['semester'],
            'tahun' => $validated['tahun'],
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $file->store('arsip', 'local'),
            'tipe_file' => 'pdf',
        ];

        if ($user->role === 'dosen') {
            return response()->json([
                'message' => 'Arsip berhasil diterbitkan.',
                'data' => Arsip::create($data + ['pengunggah_id' => $user->id]),
            ], 201);
        }

        return response()->json([
            'message' => 'Soal berhasil diajukan dan menunggu persetujuan Admin.',
            'data' => PengajuanArsip::create($data + ['pengaju_id' => $user->id]),
        ], 201);
    }

    // Memperbarui data arsip (Admin)
    public function update(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'sometimes|required|string|max:200',
            'deskripsi' => 'sometimes|nullable|string',
            'kategori_id' => 'sometimes|required|exists:kategori_arsip,id',
            'semester' => 'sometimes|required|in:ganjil,genap',
            'tahun' => 'sometimes|required|integer|min:2000|max:2100',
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

        Storage::disk('local')->delete($arsip->path_file);

        $arsip->delete();

        return response()->json([
            'message' => 'Arsip berhasil dihapus.',
        ]);
    }

    // Menampilkan pengajuan yang menunggu persetujuan
    public function pending()
    {
        $pengajuan = PengajuanArsip::with(['pengaju', 'mataKuliah', 'kategori'])
            ->where('status', 'menunggu')
            ->latest('tanggal_pengajuan')
            ->get();

        return response()->json([
            'message' => 'Daftar arsip menunggu persetujuan.',
            'data' => $pengajuan,
        ]);
    }

    // Menyetujui pengajuan (Admin), $id adalah ID pengajuan
    public function approve(Request $request, $id)
    {
        $arsip = DB::transaction(function () use ($request, $id) {
            $pengajuan = PengajuanArsip::where('status', 'menunggu')
                ->lockForUpdate()
                ->findOrFail($id);

            $arsip = Arsip::create($pengajuan->only([
                'judul', 'deskripsi', 'nama_file', 'path_file', 'tipe_file',
                'kategori_id', 'mata_kuliah_id', 'semester', 'tahun',
            ]) + ['pengunggah_id' => $pengajuan->pengaju_id]);

            $pengajuan->update([
                'status' => 'disetujui',
                'arsip_id' => $arsip->id,
                'verifikator_id' => $request->user()->id,
                'tanggal_verifikasi' => now(),
            ]);

            return $arsip;
        });

        return response()->json([
            'message' => 'Arsip berhasil disetujui dan diterbitkan.',
            'data' => $arsip,
        ]);
    }

    // Menyembunyikan arsip (Admin)
    public function hide($id)
    {
        Arsip::findOrFail($id)->update([
            'status_publikasi' => 'disembunyikan',
        ]);

        return response()->json([
            'message' => 'Arsip berhasil disembunyikan.',
        ]);
    }

    // Preview PDF
    public function preview($id)
    {
        $arsip = $this->cariPdf($id);

        return Storage::disk('local')->response(
            $arsip->path_file,
            null,
            ['Content-Type' => 'application/pdf'],
            'inline'
        );
    }

    // Download PDF sekaligus mencatat riwayat unduhan
    public function download(Request $request, $id)
    {
        $arsip = $this->cariPdf($id);

        RiwayatUnduhan::create([
            'user_id' => $request->user()->id,
            'arsip_id' => $arsip->id,
        ]);

        return Storage::disk('local')->download(
            $arsip->path_file,
            'arsip-' . $arsip->id . '.pdf'
        );
    }

    private function cariPdf($id): Arsip
    {
        $arsip = Arsip::where('status_publikasi', 'dipublikasikan')
            ->findOrFail($id);

        abort_unless(
            $arsip->tipe_file === 'pdf' && Storage::disk('local')->exists($arsip->path_file),
            404,
            'File PDF tidak ditemukan.'
        );

        return $arsip;
    }
}
