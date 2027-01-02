<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kategori Arsip
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm">

                <form method="POST"
                      action="{{ route('admin.kategori-arsip.update', $kategoriArsip->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-2">
                            Nama Kategori
                        </label>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama', $kategoriArsip->nama) }}"
                               maxlength="50"
                               required
                               class="w-full border-gray-300 rounded-md">

                        @error('nama')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium text-sm text-gray-700 mb-2">
                            Jenis Kategori
                        </label>

                        <select name="jenis"
                                required
                                class="w-full border-gray-300 rounded-md">

                            <option value="materi"
                                @selected(old('jenis', $kategoriArsip->jenis) === 'materi')>
                                Materi
                            </option>

                            <option value="soal"
                                @selected(old('jenis', $kategoriArsip->jenis) === 'soal')>
                                Soal
                            </option>

                        </select>

                        @error('jenis')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.kategori-arsip.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
