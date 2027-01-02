<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Program Studi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Program Studi
                        </h3>
                        <p class="text-sm text-gray-500">
                            Kelola data program studi SIAR.
                        </p>
                    </div>

                    <a href="{{ route('admin.program-studi.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-center">
                        + Tambah Program Studi
                    </a>
                </div>

                {{-- PENCARIAN DAN FILTER --}}
                <form method="GET"
                      action="{{ route('admin.program-studi.index') }}"
                      class="flex flex-col md:flex-row gap-3 mb-6">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari kode atau nama program studi..."
                           class="border-gray-300 rounded-lg w-full">

                    <select name="status"
                            class="border-gray-300 rounded-lg">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>
                            Aktif
                        </option>
                        <option value="nonaktif" @selected(request('status') === 'nonaktif')>
                            Nonaktif
                        </option>
                    </select>

                    <button type="submit"
                            class="px-4 py-2 bg-gray-800 text-white rounded-lg">
                        Cari
                    </button>

                    <a href="{{ route('admin.program-studi.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-center">
                        Reset
                    </a>
                </form>

                {{-- TABEL PROGRAM STUDI --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    No
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Kode
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Nama Program Studi
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($programStudis as $index => $programStudi)
                                <tr>
                                    <td class="px-4 py-3 text-sm">
                                        {{ $programStudis->firstItem() + $index }}
                                    </td>

                                    <td class="px-4 py-3 text-sm font-medium">
                                        {{ $programStudi->kode }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        {{ $programStudi->nama }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @if ($programStudi->is_active)
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex justify-center gap-2">

                                            <a href="{{ route('admin.program-studi.edit', $programStudi) }}"
                                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            @if ($programStudi->is_active)
                                                <form action="{{ route('admin.program-studi.destroy', $programStudi) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menonaktifkan program studi ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.program-studi.activate', $programStudi) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="px-4 py-8 text-center text-gray-500">
                                        Belum ada data program studi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-6">
                    {{ $programStudis->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>