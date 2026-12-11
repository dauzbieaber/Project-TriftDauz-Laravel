<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'user_id',
        'produk_id',
        'nama_produk',
        'jumlah',
        'total_harga',
    ];

    // Satu penjualan dilakukan oleh satu pengguna (pembeli)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}