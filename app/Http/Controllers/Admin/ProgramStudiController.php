<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    /**
     * Menampilkan daftar program studi.
     */
    public function index(Request $request): View
    {
        $query = ProgramStudi::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $programStudis = $query->latest()->paginate(10)->withQueryString();

        return view('admin.program-studi.index', compact('programStudis'));
    }

    /**
     * Menampilkan formulir tambah program studi.
     */
    public function create(): View
    {
        return view('admin.program-studi.create');
    }

    /**
     * Menyimpan program studi baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:10', 'unique:program_studi,kode'],
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $validated['is_active'] = true;

        ProgramStudi::create($validated);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit program studi.
     */
    public function edit(ProgramStudi $programStudi): View
    {
        return view('admin.program-studi.edit', compact('programStudi'));
    }

    /**
     * Memperbarui program studi.
     */
    public function update(Request $request, ProgramStudi $programStudi): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('program_studi', 'kode')->ignore($programStudi->id),
            ],
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $programStudi->update($validated);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    /**
     * Menonaktifkan program studi.
     */
    public function destroy(ProgramStudi $programStudi): RedirectResponse
    {
        if ($programStudi->mataKuliahs()->where('is_active', true)->exists()) {
            return back()->with(
                'error',
                'Program studi tidak dapat dinonaktifkan karena masih memiliki mata kuliah aktif.'
            );
        }

        $programStudi->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil dinonaktifkan.');
    }

    /**
     * Mengaktifkan kembali program studi.
     */
    public function activate(ProgramStudi $programStudi): RedirectResponse
    {
        $programStudi->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil diaktifkan kembali.');
    }
}
