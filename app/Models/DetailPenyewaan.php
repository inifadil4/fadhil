<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenyewaan extends Model
{
    protected $fillable = [
        'penyewaan_id',
        'alat_camping_id',
        'jumlah',
        'harga',
        'subtotal'
    ];

    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class);
    }

    public function alat()
    {
        return $this->belongsTo(AlatCamping::class,'alat_camping_id');
    }
}