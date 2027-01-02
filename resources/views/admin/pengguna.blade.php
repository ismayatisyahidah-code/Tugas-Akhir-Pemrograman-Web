@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-heading', 'Manajemen Pengguna')

@section('content')

    <!-- Judul Halaman -->
    <div class="mb-8">
        <p class="mt-2 text-sm text-[#4F6F8F]">
            Kelola dan pantau seluruh akun pengguna yang terdaftar di SIAR.
        </p>
    </div>

    <!-- Ringkasan Pengguna -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Pengguna</p>
            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalPengguna }}
            </h2>
            <p class="mt-2 text-xs text-[#4F6F8F]">Seluruh akun SIAR</p>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Admin</p>
            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalAdmin }}
            </h2>
            <p class="mt-2 text-xs text-[#4F6F8F]">Administrator sistem</p>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Dosen</p>
            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalDosen }}
            </h2>
            <p class="mt-2 text-xs text-[#4F6F8F]">Akun dosen terdaftar</p>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Mahasiswa</p>
            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalMahasiswa }}
            </h2>
            <p class="mt-2 text-xs text-[#4F6F8F]">Akun mahasiswa terdaftar</p>
        </div>

    </div>

    <!-- Daftar Pengguna -->
    <div class="mt-8 rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">

        <div class="mb-5">
            <h2 class="font-serif text-xl font-bold text-[#0F2740]">
                Daftar Pengguna
            </h2>

            <p class="mt-1 text-sm text-[#4F6F8F]">
                Informasi seluruh akun yang terdaftar pada sistem SIAR.
            </p>
        </div>

        <!-- Pencarian dan Filter -->
        <form action="{{ route('admin.pengguna') }}" method="GET"
            class="mb-6 flex flex-col gap-3 md:flex-row">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="w-full rounded-xl border border-[#A9BBCB]/50 px-4 py-3 text-sm focus:border-[#0F2740] focus:outline-none focus:ring-1 focus:ring-[#0F2740]"
            >

            <select
                name="role"
                class="rounded-xl border border-[#A9BBCB]/50 px-4 py-3 pr-10 w-60 min-w-[240px] shrink-0 text-sm text-[#4F6F8F] focus:border-[#0F2740] focus:outline-none">

                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="dosen" {{ request('role') == 'dosen' ? 'selected' : '' }}>
                    Dosen
                </option>
                <option value="mahasiswa" {{ request('role') == 'mahasiswa' ? 'selected' : '' }}>
                    Mahasiswa
                </option>
            </select>

            <button
                type="submit"
                class="rounded-full bg-[#F2DFC9] px-6 py-3 text-sm font-semibold text-[#0F2740] transition hover:bg-[#F7F3EC]">
                Cari
            </button>

            <a
                href="{{ route('admin.pengguna') }}"
                class="rounded-full border border-[#A9BBCB]/50 px-6 py-3 text-center text-sm font-medium text-[#0F2740] transition hover:bg-[#F2DFC9]">
                Reset
            </a>

        </form>

        <!-- Tabel Pengguna -->
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead>
                    <tr class="border-b border-[#A9BBCB]/40 text-[#4F6F8F]">
                        <th class="px-4 py-3 font-medium">No.</th>
                        <th class="px-4 py-3 font-medium">Nama Pengguna</th>
                        <th class="px-4 py-3 font-medium">NIM/NIDN</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Role</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pengguna as $index => $user)

                        <tr class="border-b border-[#A9BBCB]/20 transition hover:bg-[#F7F9FB]">

                            <td class="px-4 py-4 text-[#4F6F8F]">
                                {{ $pengguna->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-4 font-medium text-[#0F2740]">
                                {{ $user->name }}
                            </td>

                            <td class="px-4 py-4 text-[#4F6F8F]">
                                {{ $user->nim_nidn ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-[#4F6F8F]">
                                {{ $user->email }}
                            </td>

                            <td class="px-4 py-4">

                                @if ($user->role === 'admin')
                                    <span class="rounded-full bg-[#E4EBF1] px-3 py-1 text-xs font-medium text-[#0F2740]">
                                        Admin
                                    </span>

                                @elseif ($user->role === 'dosen')
                                    <span class="rounded-full bg-[#F2DFC9] px-3 py-1 text-xs font-medium text-[#76552E]">
                                        Dosen
                                    </span>

                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Mahasiswa
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-[#4F6F8F]">
                                Tidak ada data pengguna yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $pengguna->links() }}
        </div>

    </div>

@endsection
