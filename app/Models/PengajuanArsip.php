<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanArsip extends Model
{
    protected $table = 'pengajuan_arsip';

    public $timestamps = false;

    protected $guarded = ['id'];

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'pengaju_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriArsip::class, 'kategori_id');
    }

    public function arsip()
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }
}