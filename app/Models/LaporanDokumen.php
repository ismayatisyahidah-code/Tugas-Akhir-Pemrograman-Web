<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanDokumen extends Model
{
    protected $table = 'laporan_dokumen';

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'arsip_id',
        'alasan',
        'deskripsi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function arsip()
    {
        return $this->belongsTo(Arsip::class);
    }
}
