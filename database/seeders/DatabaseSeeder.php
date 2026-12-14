<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin SIAR',
            'nim_nidn' => 'ADM001',
            'email' => 'admin@siar.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Dosen
        $dosen = User::create([
            'name' => 'Dr. Budi Santoso, M.Kom.',
            'nim_nidn' => '0412088501',
            'email' => 'dosen@siar.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
        ]);

        // 3. Akun Mahasiswa
        User::create([
            'name' => 'Ismayati Syahidah',
            'nim_nidn' => '230101001',
            'email' => 'mahasiswa@siar.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);

        // 4. Data Mata Kuliah Contoh
        MataKuliah::create([
            'kode_mk' => 'IF201',
            'nama_mk' => 'Pemrograman Web Lanjut',
            'prodi' => 'Teknik Informatika',
            'semester' => 4,
            'dosen_id' => $dosen->id,
        ]);

        MataKuliah::create([
            'kode_mk' => 'IF202',
            'nama_mk' => 'Basis Data',
            'prodi' => 'Teknik Informatika',
            'semester' => 3,
            'dosen_id' => $dosen->id,
        ]);
    }
}