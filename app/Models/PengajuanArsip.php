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

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriArsip::class, 'kategori_id');
    }
}
