<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    // Tabel favorit: primary key gabungan, tanpa kolom id dan updated_at
    protected $table = 'favorit';

    public $incrementing = false;

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'arsip_id',
    ];

    protected function setKeysForSaveQuery($query)
    {
        return $query->where('user_id', $this->user_id)
            ->where('arsip_id', $this->arsip_id);
    }

    public function delete()
    {
        return $this->setKeysForSaveQuery($this->newQuery())->delete();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function arsip()
    {
        return $this->belongsTo(Arsip::class);
    }
}
