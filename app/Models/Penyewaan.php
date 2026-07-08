<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $fillable = [
        'user_id',
        'tanggal_sewa',
        'tanggal_kembali',
        'total_harga',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detail()
    {
    return $this->hasMany(DetailPenyewaan::class);
    }
}