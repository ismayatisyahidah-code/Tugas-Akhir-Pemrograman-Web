<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriArsip extends Model
{
    protected $table = 'kategori_arsip';

    protected $guarded = ['id'];

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}
