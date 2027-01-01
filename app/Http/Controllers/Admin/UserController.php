<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa dan dosen.
     */
    public function index(Request $request): View
    {
        $query = User::whereIn('role', ['mahasiswa', 'dosen']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status_akun')) {
            $query->where('status_akun', $request->status_akun);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan formulir tambah pengguna.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan akun mahasiswa atau dosen.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['mahasiswa', 'dosen'])],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit pengguna.
     */
    public function edit(User $user): View
    {
        $this->ensureManageableUser($user);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui informasi pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureManageableUser($user);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['mahasiswa', 'dosen'])],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($user->id === Auth::id()) {
            unset($validated['status_akun']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menonaktifkan akun pengguna.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->ensureManageableUser($user);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update([
            'status_akun' => 'nonaktif',
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dinonaktifkan.');
    }

    /**
     * Mengaktifkan kembali akun pengguna.
     */
    public function activate(User $user): RedirectResponse
    {
        $this->ensureManageableUser($user);

        $user->update([
            'status_akun' => 'aktif',
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil diaktifkan kembali.');
    }

    /**
     * Memastikan akun yang dikelola bukan akun admin.
     */
    private function ensureManageableUser(User $user): void
    {
        abort_unless(
            in_array($user->role, ['mahasiswa', 'dosen']),
            404
        );
    }
}