<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Kategori extends Model
{
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function alatCampings()
    {
    return $this->hasMany(AlatCamping::class);
    }
}

