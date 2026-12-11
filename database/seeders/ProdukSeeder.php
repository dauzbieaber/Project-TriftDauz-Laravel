<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $daftarProduk = [
            ['Sepatu Converse Chuck Taylor Hitam', 'Sepatu', 250000, '42', 'Bekas Baik', 'Sepatu converse high top warna hitam, sol masih tebal, tidak ada robek.', 3],
            ['Kemeja Flanel Kotak Merah', 'Baju', 85000, 'L', 'Bekas Baik', 'Kemeja flanel lengan panjang motif kotak merah, bahan tebal dan nyaman.', 5],
            ['Jaket Denim Levis Vintage', 'Jaket', 320000, 'M', 'Bekas Sangat Baik', 'Jaket jeans vintage warna biru pudar, kancing lengkap, tidak ada noda.', 2],
            ['Celana Cargo Army Hijau', 'Celana', 120000, '32', 'Bekas Baik', 'Celana cargo hijau army dengan banyak kantong, jahitan masih kuat.', 4],
            ['Topi Baseball Nike Putih', 'Aksesori', 65000, 'All Size', 'Bekas Sangat Baik', 'Topi baseball putih logo Nike, ukuran bisa diatur di bagian belakang.', 6],
            ['Hoodie Champion Abu-abu', 'Jaket', 175000, 'XL', 'Bekas Baik', 'Hoodie champion warna abu-abu, bahan fleece tebal, sedikit pudar di lengan.', 3],
        ];

        foreach ($daftarProduk as $item) {
            Produk::create([
                'nama_produk' => $item[0],
                'kategori'    => $item[1],
                'harga'       => $item[2],
                'ukuran'      => $item[3],
                'kondisi'     => $item[4],
                'deskripsi'   => $item[5],
                'stok'        => $item[6],
                'gambar'      => null,   // foto belum ada
            ]);
        }
    }
}