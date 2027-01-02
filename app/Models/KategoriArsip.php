<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriArsip extends Model
{
    protected $table = 'kategori_arsip';

    protected $fillable = [
        'nama',
        'jenis',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke banyak arsip.
     */
    public function arsips(): HasMany
    {
        return $this->hasMany(Arsip::class, 'kategori_id');
    }
}
