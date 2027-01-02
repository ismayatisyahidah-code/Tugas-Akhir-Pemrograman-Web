<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui informasi profil pengguna.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:100'],
        ];

        // Mahasiswa tidak diperbolehkan mengubah email.
        if ($user->role !== 'mahasiswa') {
            $rules['email'] = [
                'required',
                'string',
                'lowercase',
                'email',
                'max:150',
                'unique:users,email,' . $user->id,
            ];
        }

        $validated = $request->validate($rules);

        $user->nama = $validated['name'];

        // Email hanya diperbarui oleh Admin dan Dosen.
        if ($user->role !== 'mahasiswa') {
            if ($user->email !== $validated['email']) {
                $user->email = $validated['email'];
                $user->email_verified_at = null;
            }
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    /**
     * Menonaktifkan akun pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Mahasiswa tidak boleh menonaktifkan akun sendiri.
        abort_if(
            $user->role === 'mahasiswa',
            403,
            'Mahasiswa tidak diperbolehkan menonaktifkan akun sendiri.'
        );

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user->status_akun = 'nonaktif';
        $user->save();

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
