<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriArsip;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriArsipController extends Controller
{
    /**
     * Menampilkan daftar kategori arsip.
     */
    public function index(Request $request): View
    {
        $query = KategoriArsip::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama', 'like', "%{$search}%");
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $kategoriArsips = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.kategori-arsip.index',
            compact('kategoriArsips')
        );
    }

    /**
     * Menampilkan formulir tambah kategori.
     */
    public function create(): View
    {
        return view('admin.kategori-arsip.create');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:50',
                'unique:kategori_arsip,nama',
            ],
            'jenis' => [
                'required',
                Rule::in(['materi', 'soal']),
            ],
        ]);

        $validated['is_active'] = true;

        KategoriArsip::create($validated);

        return redirect()
            ->route('admin.kategori-arsip.index')
            ->with('success', 'Kategori arsip berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit kategori.
     */
    public function edit(KategoriArsip $kategoriArsip): View
    {
        return view(
            'admin.kategori-arsip.edit',
            compact('kategoriArsip')
        );
    }

    /**
     * Memperbarui kategori.
     */
    public function update(
        Request $request,
        KategoriArsip $kategoriArsip
    ): RedirectResponse {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori_arsip', 'nama')
                    ->ignore($kategoriArsip->id),
            ],
            'jenis' => [
                'required',
                Rule::in(['materi', 'soal']),
            ],
        ]);

        $kategoriArsip->update($validated);

        return redirect()
            ->route('admin.kategori-arsip.index')
            ->with('success', 'Kategori arsip berhasil diperbarui.');
    }

    /**
     * Menonaktifkan kategori.
     */
    public function destroy(
        KategoriArsip $kategoriArsip
    ): RedirectResponse {
        $kategoriArsip->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.kategori-arsip.index')
            ->with('success', 'Kategori arsip berhasil dinonaktifkan.');
    }

    /**
     * Mengaktifkan kembali kategori.
     */
    public function activate(
        KategoriArsip $kategoriArsip
    ): RedirectResponse {
        $kategoriArsip->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.kategori-arsip.index')
            ->with('success', 'Kategori arsip berhasil diaktifkan kembali.');
    }
}
