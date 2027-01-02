<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Pengguna
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi akun mahasiswa atau dosen.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST"
                    action="{{ route('admin.users.update', $user->id) }}">

                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div class="mb-4">
                        <label for="nama"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap
                        </label>

                        <input type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $user->nama) }}"
                            required
                            maxlength="100"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('nama')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>

                        <input type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            maxlength="150"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('email')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <label for="role"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Role Pengguna
                        </label>

                        <select id="role"
                            name="role"
                            required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="mahasiswa"
                                @selected(old('role', $user->role) === 'mahasiswa')>
                                Mahasiswa
                            </option>

                            <option value="dosen"
                                @selected(old('role', $user->role) === 'dosen')>
                                Dosen
                            </option>
                        </select>

                        @error('role')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status Akun -->
                    <div class="mb-4">
                        <label for="status_akun"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Status Akun
                        </label>

                        <select id="status_akun"
                            name="status_akun"
                            required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="aktif"
                                @selected(old('status_akun', $user->status_akun) === 'aktif')>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                @selected(old('status_akun', $user->status_akun) === 'nonaktif')>
                                Nonaktif
                            </option>
                        </select>

                        @error('status_akun')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <hr class="my-6">

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Password Baru (Opsional)
                        </label>

                        <input type="password"
                            id="password"
                            name="password"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Kosongkan jika tidak ingin mengubah password"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-6">
                        <label for="password_confirmation"
                            class="block text-sm font-medium text-gray-700 mb-1">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <!-- Tombol -->
                    <div class="flex items-center justify-end gap-3">

                        <a href="{{ route('admin.users.index') }}"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">
                            Batal
                        </a>

                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
