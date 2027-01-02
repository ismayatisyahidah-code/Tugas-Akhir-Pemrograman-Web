<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenugasanDosenController extends Controller
{
    /**
     * Menampilkan daftar penugasan dosen.
     */
    public function index(): View
    {
        $mataKuliahs = MataKuliah::with([
            'programStudi',
            'dosen',
        ])->orderBy('nama')->get();

        $dosens = User::where('role', 'dosen')
            ->where('status_akun', 'aktif')
            ->orderBy('nama')
            ->get();

        $mataKuliahAktif = MataKuliah::where('is_active', true)
            ->whereHas('programStudi', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('nama')
            ->get();

        return view('admin.penugasan-dosen.index', compact(
            'mataKuliahs',
            'dosens',
            'mataKuliahAktif'
        ));
    }

    /**
     * Menyimpan penugasan dosen ke mata kuliah.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dosen_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'dosen')
                        ->where('status_akun', 'aktif');
                }),
            ],
            'mata_kuliah_id' => [
                'required',
                Rule::exists('mata_kuliah', 'id')->where('is_active', true),
            ],
        ], [
            'dosen_id.required' => 'Dosen wajib dipilih.',
            'dosen_id.exists' => 'Dosen tidak ditemukan atau akunnya tidak aktif.',
            'mata_kuliah_id.required' => 'Mata kuliah wajib dipilih.',
            'mata_kuliah_id.exists' => 'Mata kuliah tidak ditemukan atau tidak aktif.',
        ]);

        $dosen = User::findOrFail($validated['dosen_id']);

        $mataKuliahId = $validated['mata_kuliah_id'];

        // Memeriksa apakah penugasan sudah pernah dibuat.
        if ($dosen->mataKuliahs()->whereKey($mataKuliahId)->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Dosen sudah ditugaskan pada mata kuliah tersebut.');
        }

        // Menyimpan penugasan melalui tabel pivot.
        $dosen->mataKuliahs()->attach($mataKuliahId);

        return redirect()
            ->route('admin.penugasan-dosen.index')
            ->with('success', 'Penugasan dosen berhasil ditambahkan.');
    }

    /**
     * Menghapus penugasan dosen dari mata kuliah.
     */
    public function destroy(
        User $dosen,
        MataKuliah $mataKuliah
    ): RedirectResponse {
        abort_unless($dosen->role === 'dosen', 404);

        $dosen->mataKuliahs()->detach($mataKuliah->id);

        return redirect()
            ->route('admin.penugasan-dosen.index')
            ->with('success', 'Penugasan dosen berhasil dihapus.');
    }
}
