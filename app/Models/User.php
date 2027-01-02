<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'foto_profil',
        'role',
        'status_akun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Menghubungkan atribut name dengan kolom nama.
    public function getNameAttribute()
    {
        return $this->attributes['nama'] ?? null;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['nama'] = $value;
    }

    // Relasi dengan arsip yang diunggah pengguna.
    public function arsips()
    {
        return $this->hasMany(Arsip::class, 'pengunggah_id');
    }

    // Relasi dengan bookmark pengguna.
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class, 'user_id');
    }

    // Relasi dengan rating pengguna.
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'user_id');
    }

    // Relasi dengan laporan dokumen pengguna.
    public function laporanDokumens()
    {
        return $this->hasMany(LaporanDokumen::class, 'user_id');
    }

    // Relasi dengan riwayat unduhan pengguna.
    public function riwayatUnduhans()
    {
        return $this->hasMany(RiwayatUnduhan::class, 'user_id');
    }

    // Relasi dengan log aktivitas pengguna.
    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class, 'user_id');
    }

    // Relasi dengan pengajuan arsip mahasiswa.
    public function pengajuanArsips()
    {
        return $this->hasMany(PengajuanArsip::class, 'pengaju_id');
    }

    // Relasi dosen dengan mata kuliah yang diampu.
    public function mataKuliahs(): BelongsToMany
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'penugasan_dosen',
            'dosen_id',
            'mata_kuliah_id'
        )->withPivot('created_at');
    }
}
