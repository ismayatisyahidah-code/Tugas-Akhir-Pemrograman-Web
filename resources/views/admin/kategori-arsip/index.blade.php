<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Kategori Arsip
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Kategori Arsip
                    </h3>

                    <a href="{{ route('admin.kategori-arsip.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        + Tambah Kategori
                    </a>
                </div>

                {{-- PENCARIAN DAN FILTER --}}
                <form method="GET"
                      action="{{ route('admin.kategori-arsip.index') }}"
                      class="flex flex-wrap gap-3 mb-6">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama kategori..."
                           class="border-gray-300 rounded-md">

                    <select name="jenis" class="border-gray-300 rounded-md">
                        <option value="">Semua Jenis</option>
                        <option value="materi" @selected(request('jenis') === 'materi')>
                            Materi
                        </option>
                        <option value="soal" @selected(request('jenis') === 'soal')>
                            Soal
                        </option>
                    </select>

                    <select name="status" class="border-gray-300 rounded-md">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>
                            Aktif
                        </option>
                        <option value="nonaktif" @selected(request('status') === 'nonaktif')>
                            Nonaktif
                        </option>
                    </select>

                    <button type="submit"
                            class="px-4 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-800">
                        Filter
                    </button>

                    <a href="{{ route('admin.kategori-arsip.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">
                        Reset
                    </a>
                </form>

                {{-- TABEL KATEGORI --}}
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="p-3 border">No.</th>
                                <th class="p-3 border">Nama Kategori</th>
                                <th class="p-3 border">Jenis</th>
                                <th class="p-3 border">Status</th>
                                <th class="p-3 border text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($kategoriArsips as $kategori)
                                <tr>
                                    <td class="p-3 border">
                                        {{ $kategoriArsips->firstItem() + $loop->index }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $kategori->nama }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ ucfirst($kategori->jenis) }}
                                    </td>

                                    <td class="p-3 border">
                                        @if ($kategori->is_active)
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-3 border">
                                        <div class="flex justify-center gap-2">

                                            <a href="{{ route('admin.kategori-arsip.edit', $kategori->id) }}"
                                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            @if ($kategori->is_active)
                                                <form method="POST"
                                                      action="{{ route('admin.kategori-arsip.destroy', $kategori->id) }}"
                                                      onsubmit="return confirm('Yakin ingin menonaktifkan kategori ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('admin.kategori-arsip.activate', $kategori->id) }}"
                                                      onsubmit="return confirm('Aktifkan kembali kategori ini?')">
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
                                    <td colspan="5" class="p-4 text-center text-gray-500">
                                        Belum ada kategori arsip.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $kategoriArsips->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
