<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class KatalogController extends Controller
{
    // Menampilkan semua produk untuk pengunjung
    public function index()
    {
        $daftarProduk = Produk::latest()->get();

        return view('katalog', compact('daftarProduk'));
    }
}