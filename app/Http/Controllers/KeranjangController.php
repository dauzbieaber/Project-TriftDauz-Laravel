<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    // Menampilkan isi keranjang milik user yang login + total belanja
    public function index()
    {
        $daftarKeranjang = Keranjang::with('produk')->where('user_id', Auth::id())->get();

        $totalBelanja = 0;
        foreach ($daftarKeranjang as $item) {
            $totalBelanja += $item->produk->harga * $item->jumlah;
        }

        return view('keranjang', compact('daftarKeranjang', 'totalBelanja'));
    }

    // Menambah produk ke keranjang (jumlah tidak boleh melebihi stok)
    public function tambah(Produk $produk)
    {
        $isi = Keranjang::where('user_id', Auth::id())->where('produk_id', $produk->id)->first();
        $jumlahSekarang = $isi ? $isi->jumlah : 0;

        if ($jumlahSekarang + 1 > $produk->stok) {
            return back()->with('error', 'Stok ' . $produk->nama_produk . ' tidak cukup.');
        }

        if ($isi) {
            $isi->jumlah = $isi->jumlah + 1;
            $isi->save();
        } else {
            Keranjang::create([
                'user_id'   => Auth::id(),
                'produk_id' => $produk->id,
                'jumlah'    => 1,
            ]);
        }

        return back()->with('success', $produk->nama_produk . ' ditambahkan ke keranjang.');
    }

    // Menghapus satu isi keranjang (hanya milik user yang login)
    public function hapus($id)
    {
        Keranjang::where('user_id', Auth::id())->where('id', $id)->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    // Checkout: catat penjualan, kurangi stok, kosongkan keranjang
    public function checkout()
    {
        $daftarKeranjang = Keranjang::with('produk')->where('user_id', Auth::id())->get();

        if ($daftarKeranjang->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        // Langkah 1: pastikan stok semua produk cukup
        foreach ($daftarKeranjang as $item) {
            if ($item->produk->stok < $item->jumlah) {
                return back()->with('error', 'Stok ' . $item->produk->nama_produk . ' tidak cukup.');
            }
        }

        // Langkah 2: proses setiap isi keranjang
        foreach ($daftarKeranjang as $item) {
            Penjualan::create([
                'user_id'     => Auth::id(),
                'produk_id'   => $item->produk->id,
                'nama_produk' => $item->produk->nama_produk,
                'jumlah'      => $item->jumlah,
                'total_harga' => $item->produk->harga * $item->jumlah,
            ]);

            $item->produk->decrement('stok', $item->jumlah);
            $item->delete();
        }

        return redirect()->route('katalog')->with('success', 'Checkout berhasil. Terima kasih sudah berbelanja!');
    }
}