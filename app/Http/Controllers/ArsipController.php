<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\KategoriArsip;
use App\Models\PengajuanArsip;
use App\Models\RiwayatUnduhan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    // =====================================================
    // 1. MENAMPILKAN DAFTAR ARSIP YANG DIPUBLIKASIKAN
    // =====================================================

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'kategori_id' => 'nullable|integer|exists:kategori_arsip,id',
            'tahun' => 'nullable|integer',
            'semester' => 'nullable|in:ganjil,genap',
            'mata_kuliah_id' => 'nullable|integer|exists:mata_kuliah,id',
        ]);

        $query = Arsip::with([
            'user',
            'mataKuliah',
            'kategori'
        ])->where('status_publikasi', 'dipublikasikan');

        $query->when($validated['search'] ?? null, function ($q, $search) {
            $q->where('judul', 'like', '%' . $search . '%');
        });

        foreach ([
            'kategori_id',
            'tahun',
            'semester',
            'mata_kuliah_id'
        ] as $kolom) {

            $query->when(
                $validated[$kolom] ?? null,
                function ($q, $nilai) use ($kolom) {
                    $q->where($kolom, $nilai);
                }
            );
        }

        return response()->json([
            'message' => 'Daftar arsip berhasil ditampilkan.',
            'data' => $query->latest()->paginate(10)->withQueryString(),
        ]);
    }


    // =====================================================
    // 2. MENAMPILKAN DETAIL ARSIP
    // =====================================================

    public function show($id)
    {
        $arsip = Arsip::with([
            'user',
            'mataKuliah',
            'kategori'
        ])
            ->where('status_publikasi', 'dipublikasikan')
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail arsip berhasil ditampilkan.',
            'data' => $arsip,
        ]);
    }


    // =====================================================
    // 3. MENAMPILKAN ARSIP MILIK DOSEN
    // =====================================================

    public function arsipSaya(Request $request)
    {
        $user = $request->user();

        $arsip = Arsip::with([
            'mataKuliah',
            'kategori'
        ])
            ->where('pengunggah_id', $user->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Daftar arsip milik dosen berhasil ditampilkan.',
            'data' => $arsip,
        ]);
    }


    // =====================================================
    // 4. MENGUNGGAH ARSIP
    // Dosen dan Admin: langsung menerbitkan arsip.
    // Mahasiswa: mengajukan soal untuk persetujuan Admin.
    // =====================================================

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

        $kategori = KategoriArsip::findOrFail(
            $validated['kategori_id']
        );

        // Validasi dosen.
        if ($user->role === 'dosen') {

            $diampu = DB::table('penugasan_dosen')
                ->where('dosen_id', $user->id)
                ->where('mata_kuliah_id', $validated['mata_kuliah_id'])
                ->exists();

            abort_unless(
                $diampu,
                403,
                'Anda tidak mengampu mata kuliah ini.'
            );

            abort_unless(
                $kategori->is_active,
                422,
                'Kategori arsip tidak aktif.'
            );

        // Validasi mahasiswa.
        } elseif ($user->role === 'mahasiswa') {

            abort_unless(
                $kategori->jenis === 'soal',
                422,
                'Mahasiswa hanya dapat mengajukan arsip soal.'
            );

            abort_unless(
                $kategori->is_active,
                422,
                'Kategori arsip tidak aktif.'
            );

        // Validasi Admin.
        } elseif ($user->role === 'admin') {

            abort_unless(
                $kategori->is_active,
                422,
                'Kategori arsip tidak aktif.'
            );

        } else {
            abort(
                403,
                'Anda tidak memiliki izin mengunggah arsip.'
            );
        }

        $file = $request->file('file');

        // Menyimpan file ke penyimpanan lokal.
        $path = $file->store('arsip', 'local');

        if (!$path) {
            abort(500, 'File gagal disimpan.');
        }

        try {

            $data = [
                'mata_kuliah_id' => $validated['mata_kuliah_id'],
                'kategori_id' => $validated['kategori_id'],
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'semester' => $validated['semester'],
                'tahun' => $validated['tahun'],
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'tipe_file' => 'pdf',
            ];

            // Dosen dan Admin langsung menerbitkan arsip.
            if (in_array($user->role, ['dosen', 'admin'])) {

                $arsip = Arsip::create(
                    $data + [
                        'pengunggah_id' => $user->id,
                        'status_publikasi' => 'dipublikasikan',
                    ]
                );

                $this->catatAktivitas(
                    $user->id,
                    'unggah',
                    $arsip->id,
                    ucfirst($user->role) .
                    ' mengunggah arsip: ' . $arsip->judul
                );

                return response()->json([
                    'message' => 'Arsip berhasil diterbitkan.',
                    'data' => $arsip,
                ], 201);
            }

            // Mahasiswa mengajukan arsip soal.
            $pengajuan = PengajuanArsip::create(
                $data + [
                    'pengaju_id' => $user->id,
                ]
            );

            $this->catatAktivitas(
                $user->id,
                'unggah',
                null,
                'Mahasiswa mengajukan arsip: ' . $pengajuan->judul
            );

            return response()->json([
                'message' => 'Soal berhasil diajukan dan menunggu persetujuan Admin.',
                'data' => $pengajuan,
            ], 201);

        } catch (\Throwable $e) {

            // Menghapus file jika proses database gagal.
            Storage::disk('local')->delete($path);

            throw $e;
        }
    }


    // =====================================================
    // 5. MENGEDIT ARSIP
    // Admin dan dosen pemilik arsip dapat mengedit.
    // =====================================================

    public function update(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);
        $user = $request->user();

        if ($user->role === 'dosen') {

            abort_unless(
                (int) $arsip->pengunggah_id === (int) $user->id,
                403,
                'Anda tidak berhak mengubah arsip milik dosen lain.'
            );

        } elseif ($user->role !== 'admin') {

            abort(
                403,
                'Anda tidak memiliki izin mengubah arsip.'
            );
        }

        $validated = $request->validate([
            'judul' => 'sometimes|required|string|max:200',
            'deskripsi' => 'sometimes|nullable|string',
            'kategori_id' => 'sometimes|required|exists:kategori_arsip,id',
            'semester' => 'sometimes|required|in:ganjil,genap',
            'tahun' => 'sometimes|required|integer|min:2000|max:2100',
        ]);

        // Memastikan kategori yang dipilih aktif.
        if (isset($validated['kategori_id'])) {

            $kategori = KategoriArsip::findOrFail(
                $validated['kategori_id']
            );

            abort_unless(
                $kategori->is_active,
                422,
                'Kategori arsip tidak aktif.'
            );
        }

        $arsip->update($validated);

        $this->catatAktivitas(
            $user->id,
            'ubah',
            $arsip->id,
            ucfirst($user->role) .
            ' memperbarui arsip: ' . $arsip->judul
        );

        return response()->json([
            'message' => 'Arsip berhasil diperbarui.',
            'data' => $arsip,
        ]);
    }


    // =====================================================
    // 6. MENGHAPUS ARSIP
    // Admin dan dosen pemilik arsip dapat menghapus.
    // =====================================================

    public function destroy(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);
        $user = $request->user();

        if ($user->role === 'dosen') {

            abort_unless(
                (int) $arsip->pengunggah_id === (int) $user->id,
                403,
                'Anda tidak berhak menghapus arsip milik dosen lain.'
            );

        } elseif ($user->role !== 'admin') {

            abort(
                403,
                'Anda tidak memiliki izin menghapus arsip.'
            );
        }

        $judul = $arsip->judul;
        $pathFile = $arsip->path_file;

        DB::transaction(function () use (
            $arsip,
            $user,
            $judul
        ) {

            $this->catatAktivitas(
                $user->id,
                'hapus',
                $arsip->id,
                ucfirst($user->role) .
                ' menghapus arsip: ' . $judul
            );

            $arsip->delete();
        });

        // File dihapus setelah data arsip berhasil dihapus.
        Storage::disk('local')->delete($pathFile);

        return response()->json([
            'message' => 'Arsip berhasil dihapus.',
        ]);
    }


    // =====================================================
    // 7. MENAMPILKAN PENGAJUAN YANG MENUNGGU PERSETUJUAN
    // =====================================================

    public function pending()
    {
        $pengajuan = PengajuanArsip::with([
            'pengaju',
            'mataKuliah',
            'kategori'
        ])
            ->where('status', 'menunggu')
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return response()->json([
            'message' => 'Daftar arsip menunggu persetujuan.',
            'data' => $pengajuan,
        ]);
    }

    // =====================================================
    // 8. MENYETUJUI PENGAJUAN ARSIP
    // =====================================================

    public function approve(Request $request, $id)
    {
        $arsip = DB::transaction(function () use ($request, $id) {

            $pengajuan = PengajuanArsip::where(
                'status',
                'menunggu'
            )
                ->lockForUpdate()
                ->findOrFail($id);

            // Membuat arsip dari data pengajuan.
            $arsip = Arsip::create(
                $pengajuan->only([
                    'judul',
                    'deskripsi',
                    'nama_file',
                    'path_file',
                    'tipe_file',
                    'kategori_id',
                    'mata_kuliah_id',
                    'semester',
                    'tahun',
                ]) + [
                    'pengunggah_id' => $pengajuan->pengaju_id,
                    'status_publikasi' => 'dipublikasikan',
                ]
            );

            // Memperbarui status pengajuan.
            $pengajuan->update([
                'status' => 'disetujui',
                'arsip_id' => $arsip->id,
                'verifikator_id' => $request->user()->id,
                'tanggal_verifikasi' => now(),
            ]);

            $this->catatAktivitas(
                $request->user()->id,
                'verifikasi',
                $arsip->id,
                'Admin menyetujui pengajuan arsip: ' . $arsip->judul
            );

            return $arsip;
        });

        return response()->json([
            'message' => 'Arsip berhasil disetujui dan diterbitkan.',
            'data' => $arsip,
        ]);
    }


    // =====================================================
    // 9. MENOLAK PENGAJUAN ARSIP
    // =====================================================

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan_verifikasi' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use (
            $request,
            $id,
            $validated
        ) {

            $pengajuan = PengajuanArsip::where(
                'status',
                'menunggu'
            )
                ->lockForUpdate()
                ->findOrFail($id);

            $pengajuan->update([
                'status' => 'ditolak',
                'catatan_verifikasi' => $validated['catatan_verifikasi'],
                'verifikator_id' => $request->user()->id,
                'tanggal_verifikasi' => now(),
            ]);

            $this->catatAktivitas(
                $request->user()->id,
                'verifikasi',
                null,
                'Admin menolak pengajuan arsip: ' . $pengajuan->judul
            );
        });

        return response()->json([
            'message' => 'Pengajuan arsip berhasil ditolak.',
        ]);
    }


    // =====================================================
    // 10. MENYEMBUNYIKAN ARSIP OLEH ADMIN
    // =====================================================

    public function hide(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);

        $arsip->update([
            'status_publikasi' => 'disembunyikan',
        ]);

        $this->catatAktivitas(
            $request->user()->id,
            'ubah_status',
            $arsip->id,
            'Admin menyembunyikan arsip: ' . $arsip->judul
        );

        return response()->json([
            'message' => 'Arsip berhasil disembunyikan.',
        ]);
    }

    public function preview($id)
    {
        $arsip = $this->cariPdf($id);

        return Storage::disk('local')->response(
            $arsip->path_file,
            null,
            [
                'Content-Type' => 'application/pdf',
            ],
            'inline'
        );
    }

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


    // =====================================================
    // 13. MENCATAT AKTIVITAS PENGGUNA
    // =====================================================

    private function catatAktivitas(
        int $userId,
        string $aksi,
        ?int $arsipId,
        string $keterangan
    ): void {

        LogAktivitas::create([
            'user_id' => $userId,
            'aksi' => $aksi,
            'arsip_id' => $arsipId,
            'keterangan' => $keterangan,
        ]);
    }

    private function cariPdf($id): Arsip
    {
        $arsip = Arsip::where(
            'status_publikasi',
            'dipublikasikan'
        )->findOrFail($id);

        abort_unless(
            $arsip->tipe_file === 'pdf' &&
            Storage::disk('local')->exists($arsip->path_file),
            404,
            'File PDF tidak ditemukan.'
        );

        return $arsip;
    }
}