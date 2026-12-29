<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatUnduhan extends Model
{
    protected $fillable = [
        'user_id',
        'arsip_id',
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
