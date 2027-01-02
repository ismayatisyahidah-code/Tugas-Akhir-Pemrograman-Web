<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengelolaan Penugasan Dosen
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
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

            {{-- FORM TAMBAH PENUGASAN --}}
            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Tambah Penugasan Dosen
                </h3>

                <form method="POST"
                      action="{{ route('admin.penugasan-dosen.store') }}">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- PILIH DOSEN --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih Dosen
                            </label>

                            <select name="dosen_id"
                                    required
                                    class="w-full border-gray-300 rounded-md">

                                <option value="">-- Pilih Dosen --</option>

                                @foreach ($dosens as $dosen)
                                    <option value="{{ $dosen->id }}"
                                        @selected(old('dosen_id') == $dosen->id)>
                                        {{ $dosen->nama }} - {{ $dosen->email }}
                                    </option>
                                @endforeach

                            </select>

                            @error('dosen_id')
                                <p class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- PILIH MATA KULIAH --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih Mata Kuliah
                            </label>

                            <select name="mata_kuliah_id"
                                    required
                                    class="w-full border-gray-300 rounded-md">

                                <option value="">-- Pilih Mata Kuliah --</option>

                                @foreach ($mataKuliahAktif as $mataKuliah)
                                    <option value="{{ $mataKuliah->id }}"
                                        @selected(old('mata_kuliah_id') == $mataKuliah->id)>
                                        {{ $mataKuliah->kode }} - {{ $mataKuliah->nama }}
                                    </option>
                                @endforeach

                            </select>

                            @error('mata_kuliah_id')
                                <p class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    <div class="mt-5">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            + Tambahkan Penugasan
                        </button>
                    </div>

                </form>
            </div>

            {{-- DAFTAR PENUGASAN --}}
            <div class="bg-white p-6 rounded-lg shadow-sm">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Daftar Penugasan Dosen
                </h3>

                <div class="overflow-x-auto">

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="p-3 border">No.</th>
                                <th class="p-3 border">Kode Mata Kuliah</th>
                                <th class="p-3 border">Nama Mata Kuliah</th>
                                <th class="p-3 border">Program Studi</th>
                                <th class="p-3 border">Dosen Pengampu</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($mataKuliahs as $mataKuliah)

                                <tr>
                                    <td class="p-3 border">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $mataKuliah->kode }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $mataKuliah->nama }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $mataKuliah->programStudi->nama ?? '-' }}
                                    </td>

                                    <td class="p-3 border">

                                        @forelse ($mataKuliah->dosen as $dosen)

                                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">

                                                <span class="text-gray-700">
                                                    {{ $dosen->nama }}
                                                </span>

                                                <form method="POST"
                                                      action="{{ route('admin.penugasan-dosen.destroy', [
                                                          'dosen' => $dosen->id,
                                                          'mataKuliah' => $mataKuliah->id
                                                      ]) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus penugasan dosen ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        @empty

                                            <span class="text-gray-500 italic">
                                                Belum ada dosen yang ditugaskan.
                                            </span>

                                        @endforelse

                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="p-4 text-center text-gray-500">
                                        Belum ada data mata kuliah.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
