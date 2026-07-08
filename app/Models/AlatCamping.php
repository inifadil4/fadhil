<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AlatCamping;

class AlatCamping extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama_alat',
        'harga_sewa',
        'stok',
        'gambar',
        'deskripsi',
        'status'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailPenyewaan()
    {
    return $this->hasMany(DetailPenyewaan::class,'alat_camping_id');
    }
}