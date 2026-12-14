<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatUnduhan extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function arsip()
    {
        return $this->belongsTo(Arsip::class);
    }
}