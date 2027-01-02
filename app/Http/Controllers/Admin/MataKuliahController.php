<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MataKuliahController extends Controller
{
    /**
     * Menampilkan daftar mata kuliah.
     */
    public function index(Request $request): View
    {
        $query = MataKuliah::with('programStudi');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        if ($request->filled('program_studi_id')) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $mataKuliahs = $query->latest()->paginate(10)->withQueryString();

        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view('admin.mata-kuliah.index', compact(
            'mataKuliahs',
            'programStudis'
        ));
    }

    /**
     * Menampilkan formulir tambah mata kuliah.
     */
    public function create(): View
    {
        $programStudis = ProgramStudi::where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view('admin.mata-kuliah.create', compact('programStudis'));
    }

    /**
     * Menyimpan mata kuliah baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_studi_id' => [
                'required',
                'exists:program_studi,id',
            ],
            'kode' => [
                'required',
                'string',
                'max:20',
                'unique:mata_kuliah,kode',
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'semester' => [
                'nullable',
                'integer',
                'between:1,8',
            ],
        ]);

        $validated['is_active'] = true;

        MataKuliah::create($validated);

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit mata kuliah.
     */
    public function edit(MataKuliah $mataKuliah): View
    {
        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view('admin.mata-kuliah.edit', compact(
            'mataKuliah',
            'programStudis'
        ));
    }

    /**
     * Memperbarui data mata kuliah.
     */
    public function update(
        Request $request,
        MataKuliah $mataKuliah
    ): RedirectResponse {
        $validated = $request->validate([
            'program_studi_id' => [
                'required',
                'exists:program_studi,id',
            ],
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_kuliah', 'kode')->ignore($mataKuliah->id),
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'semester' => [
                'nullable',
                'integer',
                'between:1,8',
            ],
        ]);

        $mataKuliah->update($validated);

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    /**
     * Menonaktifkan mata kuliah.
     */
    public function destroy(MataKuliah $mataKuliah): RedirectResponse
    {
        $mataKuliah->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil dinonaktifkan.');
    }

    /**
     * Mengaktifkan kembali mata kuliah.
     */
    public function activate(MataKuliah $mataKuliah): RedirectResponse
    {
        if (! $mataKuliah->programStudi->is_active) {
            return back()->with(
                'error',
                'Mata kuliah tidak dapat diaktifkan karena program studinya nonaktif.'
            );
        }

        $mataKuliah->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil diaktifkan kembali.');
    }
}
