<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- NOTIFIKASI --}}
                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- JUDUL DAN TOMBOL TAMBAH --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Mata Kuliah
                    </h3>

                    <a href="{{ route('admin.mata-kuliah.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center">
                        + Tambah Mata Kuliah
                    </a>
                </div>

                {{-- PENCARIAN DAN FILTER --}}
                <form method="GET"
                      action="{{ route('admin.mata-kuliah.index') }}"
                      class="flex flex-col md:flex-row gap-3 mb-6">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau nama mata kuliah..."
                        class="border-gray-300 rounded-md shadow-sm w-full">

                    <select name="program_studi_id"
                            class="border-gray-300 rounded-md shadow-sm w-full">
                        <option value="">Semua Program Studi</option>

                        @foreach ($programStudis as $programStudi)
                            <option value="{{ $programStudi->id }}"
                                {{ request('program_studi_id') == $programStudi->id ? 'selected' : '' }}>
                                {{ $programStudi->nama }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status"
                            class="border-gray-300 rounded-md shadow-sm w-full">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    <button type="submit"
                            class="px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800">
                        Cari
                    </button>

                    <a href="{{ route('admin.mata-kuliah.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded text-center">
                        Reset
                    </a>
                </form>

                {{-- TABEL MATA KULIAH --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    No.
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Kode
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Nama Mata Kuliah
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Program Studi
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Semester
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
                            @forelse ($mataKuliahs as $index => $mataKuliah)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $mataKuliahs->firstItem() + $index }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $mataKuliah->kode }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $mataKuliah->nama }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $mataKuliah->programStudi->nama ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $mataKuliah->semester ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @if ($mataKuliah->is_active)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex flex-wrap justify-center gap-2">

                                            <a href="{{ route('admin.mata-kuliah.edit', $mataKuliah->id) }}"
                                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            @if ($mataKuliah->is_active)
                                                <form action="{{ route('admin.mata-kuliah.destroy', $mataKuliah->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menonaktifkan mata kuliah ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.mata-kuliah.activate', $mataKuliah->id) }}"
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
                                    <td colspan="7"
                                        class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data mata kuliah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-6">
                    {{ $mataKuliahs->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
