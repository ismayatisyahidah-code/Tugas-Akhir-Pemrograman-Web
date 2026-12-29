<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanDokumen extends Model
{
    protected $fillable = [
        'user_id',
        'arsip_id',
        'alasan',
        'keterangan',
        'status',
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
