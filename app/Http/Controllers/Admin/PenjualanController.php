<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    // Menampilkan semua penjualan (terbaru di atas)
    public function index()
    {
        $daftarPenjualan = Penjualan::with('user')->latest()->get();

        return view('admin.penjualan', compact('daftarPenjualan'));
    }
}