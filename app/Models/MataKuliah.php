<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $fillable = [
        'program_studi_id',
        'kode',
        'nama',
        'semester',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke program studi.
     */
    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    /**
     * Relasi ke banyak dosen.
     */
    public function dosen(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'penugasan_dosen',
            'mata_kuliah_id',
            'dosen_id'
        )->withPivot('created_at');
    }

    /**
     * Relasi ke banyak arsip.
     */
    public function arsips(): HasMany
    {
        return $this->hasMany(Arsip::class, 'mata_kuliah_id');
    }
}