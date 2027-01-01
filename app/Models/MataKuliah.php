<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $guarded = ['id'];

    public function dosen()
    {
        return $this->belongsToMany(
            User::class,
            'penugasan_dosen',
            'mata_kuliah_id',
            'dosen_id'
        )->withPivot('created_at');
    }

    public function arsips()
    {
        return $this->hasMany(Arsip::class, 'mata_kuliah_id');
    }
}