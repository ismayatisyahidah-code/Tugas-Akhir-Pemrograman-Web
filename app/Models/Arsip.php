<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    protected $table = 'arsip';

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'pengunggah_id');
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriArsip::class, 'kategori_id');
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class, 'arsip_id');
    }

    public function laporanDokumens()
    {
        return $this->hasMany(LaporanDokumen::class, 'arsip_id');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'arsip_id');
    }
}