<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kelola Pengguna
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola akun mahasiswa dan dosen SIAR.
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                + Tambah Pengguna
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi gagal --}}
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Pencarian dan filter --}}
                <form method="GET" action="{{ route('admin.users.index') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">
                            Cari pengguna
                        </label>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama atau email..."
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                            Role
                        </label>

                        <select
                            id="role"
                            name="role"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Semua Role</option>
                            <option value="mahasiswa" @selected(request('role') === 'mahasiswa')>
                                Mahasiswa
                            </option>
                            <option value="dosen" @selected(request('role') === 'dosen')>
                                Dosen
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="status_akun" class="block text-sm font-medium text-gray-700 mb-1">
                            Status Akun
                        </label>

                        <select
                            id="status_akun"
                            name="status_akun"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected(request('status_akun') === 'aktif')>
                                Aktif
                            </option>
                            <option value="nonaktif" @selected(request('status_akun') === 'nonaktif')>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                            Cari / Filter
                        </button>

                        <a href="{{ route('admin.users.index') }}"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">
                            Reset
                        </a>
                    </div>
                </form>

                {{-- Tabel pengguna --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    No.
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Nama
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Email
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Role
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Status
                                </th>

                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $users->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-800">
                                        {{ $user->nama }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        {{ ucfirst($user->role) }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @if ($user->status_akun === 'aktif')
                                            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex flex-wrap justify-center gap-2">

                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded hover:bg-yellow-200">
                                                Edit
                                            </a>

                                            @if ($user->status_akun === 'aktif')
                                                <form
                                                    action="{{ route('admin.users.destroy', $user->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menonaktifkan akun ini?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200">
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @else
                                                <form
                                                    action="{{ route('admin.users.activate', $user->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Aktifkan kembali akun ini?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="px-3 py-1 bg-green-100 text-green-700 rounded hover:bg-green-200">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada data pengguna yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $users->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>