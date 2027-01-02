<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\KategoriArsip;
use App\Models\PengajuanArsip;
use App\Models\RiwayatUnduhan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard berdasarkan role pengguna.
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('admin.dashboard', [
                'statistik' => $this->statistikAdmin(),
            ]);
        }

        if ($user->role === 'dosen') {
            return view('dosen.dashboard', [
                'statistik' => $this->statistikDosen($user->id),
            ]);
        }

        if ($user->role === 'mahasiswa') {
            return view('dashboard', [
                'arsipTerbaru' => $this->arsipTerbaru(),
                'statistikKategori' => $this->statistikKategori(),
            ]);
        }

        abort(403, 'Role pengguna tidak dikenali.');
    }

    /**
     * Statistik dashboard Admin.
     */
    private function statistikAdmin(): array
    {
        return [
            'total_pengguna' => User::count(),

            'total_mahasiswa' => User::where(
                'role',
                'mahasiswa'
            )->count(),

            'total_dosen' => User::where(
                'role',
                'dosen'
            )->count(),

            'total_arsip' => Arsip::count(),

            'arsip_dipublikasikan' => Arsip::where(
                'status_publikasi',
                'dipublikasikan'
            )->count(),

            'arsip_disembunyikan' => Arsip::where(
                'status_publikasi',
                'disembunyikan'
            )->count(),

            'pengajuan_menunggu' => PengajuanArsip::where(
                'status',
                'menunggu'
            )->count(),

            'total_unduhan' => RiwayatUnduhan::count(),
        ];
    }

    /**
     * Statistik dashboard Dosen.
     */
    private function statistikDosen(int $dosenId): array
    {
        $dosen = User::findOrFail($dosenId);

        return [
            'mata_kuliah_diampu' => $dosen->mataKuliahs()->count(),

            'materi_terbit' => Arsip::where(
                'pengunggah_id',
                $dosenId
            )
                ->where('status_publikasi', 'dipublikasikan')
                ->whereHas('kategori', function ($query) {
                    $query->where('jenis', 'materi');
                })
                ->count(),

            'materi_disembunyikan' => Arsip::where(
                'pengunggah_id',
                $dosenId
            )
                ->where('status_publikasi', 'disembunyikan')
                ->whereHas('kategori', function ($query) {
                    $query->where('jenis', 'materi');
                })
                ->count(),
        ];
    }

    /**
     * Mengambil tiga arsip terbaru yang dipublikasikan.
     */
    private function arsipTerbaru()
    {
        return Arsip::with([
            'kategori',
            'mataKuliah',
            'user',
        ])
            ->where('status_publikasi', 'dipublikasikan')
            ->latest()
            ->take(3)
            ->get();
    }

    /**
     * Menghitung jumlah arsip berdasarkan kategori aktif.
     */
    private function statistikKategori()
    {
        return KategoriArsip::withCount([
            'arsips' => function ($query) {
                $query->where(
                    'status_publikasi',
                    'dipublikasikan'
                );
            },
        ])
            ->where('is_active', true)
            ->get();
    }
}
