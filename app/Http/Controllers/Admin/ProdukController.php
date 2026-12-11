<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // Pilihan kategori tetap
    private $daftarKategori = ['Sepatu', 'Baju', 'Jaket', 'Celana', 'Aksesori'];

    // Daftar produk + pencarian + pagination 5 data per halaman
    public function index(Request $request)
    {
        $cari = $request->q;

        $daftarProduk = Produk::when($cari, function ($query) use ($cari) {
                $query->where('nama_produk', 'like', '%' . $cari . '%')
                      ->orWhere('kategori', 'like', '%' . $cari . '%');
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('admin.produk.index', compact('daftarProduk', 'cari'));
    }

    // Form tambah produk
    public function create()
    {
        $daftarKategori = $this->daftarKategori;

        return view('admin.produk.create', compact('daftarKategori'));
    }

    // Simpan produk baru (termasuk upload foto)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|max:150',
            'kategori'    => 'required|in:Sepatu,Baju,Jaket,Celana,Aksesori',
            'harga'       => 'required|integer|min:1',
            'ukuran'      => 'required|max:20',
            'kondisi'     => 'required|max:50',
            'deskripsi'   => 'required',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
        ]);

        unset($data['gambar']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Form edit produk
    public function edit(Produk $produk)
    {
        $daftarKategori = $this->daftarKategori;

        return view('admin.produk.edit', compact('produk', 'daftarKategori'));
    }

    // Simpan perubahan produk (foto lama diganti hanya jika ada foto baru)
    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_produk' => 'required|max:150',
            'kategori'    => 'required|in:Sepatu,Baju,Jaket,Celana,Aksesori',
            'harga'       => 'required|integer|min:1',
            'ukuran'      => 'required|max:20',
            'kondisi'     => 'required|max:50',
            'deskripsi'   => 'required',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
        ]);

        unset($data['gambar']);
        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diubah.');
    }

    // Hapus produk beserta file fotonya
    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}