<x-siar-layout>
    <h1 class="font-serif font-bold text-3xl">Profil</h1>
    <p class="text-sm text-[#4F6F8F] mt-1 mb-6">Lihat informasi akun dan ganti kata sandi.</p>

    <div class="grid gap-6 lg:grid-cols-2 items-start">
        <form method="POST" action="{{ route('profile.update') }}" class="rounded-2xl bg-white border border-[#A9BBCB]/60 p-6 space-y-4 text-sm font-medium">
            @csrf
            @method('patch')
            <h2 class="font-serif font-bold text-xl">Informasi akun</h2>
            <label class="block">Nama
                <input name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </label>
            <label class="block">Email
                <input name="email" type="email" value="{{ $user->email }}" readonly class="mt-1 w-full rounded-xl border-[#A9BBCB] bg-[#E4EBF1] text-sm font-normal">
                <span class="block mt-1 text-xs font-normal text-[#4F6F8F]">Email hanya dapat diubah oleh Admin.</span>
            </label>
            <button type="submit" class="rounded-full bg-[#0F2740] text-[#F7F3EC] px-6 py-2">Simpan</button>
            @if (session('status') === 'profile-updated')
                <p role="status" class="text-green-700">Profil berhasil disimpan.</p>
            @endif
        </form>

        <form method="POST" action="{{ route('password.update') }}" class="rounded-2xl bg-white border border-[#A9BBCB]/60 p-6 space-y-4 text-sm font-medium">
            @csrf
            @method('put')
            <h2 class="font-serif font-bold text-xl">Ganti kata sandi</h2>
            @foreach ([
                ['current_password', 'Kata sandi saat ini', 'current-password'],
                ['password', 'Kata sandi baru', 'new-password'],
                ['password_confirmation', 'Ulangi kata sandi baru', 'new-password'],
            ] as [$nama, $label, $auto])
                <label class="block">{{ $label }}
                    <input name="{{ $nama }}" type="password" required autocomplete="{{ $auto }}" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                    <x-input-error :messages="$errors->updatePassword->get($nama)" class="mt-1" />
                </label>
            @endforeach
            <button type="submit" class="rounded-full bg-[#F2DFC9] text-[#0F2740] px-6 py-2">Ubah Kata Sandi</button>
            @if (session('status') === 'password-updated')
                <p role="status" class="text-green-700">Kata sandi berhasil diubah.</p>
            @endif
        </form>
    </div>
</x-siar-layout>