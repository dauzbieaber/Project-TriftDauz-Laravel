<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
    ];

    // Satu isi keranjang milik satu produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}