@extends('layout.admin')

@section('title', 'Data Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Data Produk</h1>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    {{-- Form pencarian (method GET) --}}
    <form action="{{ route('admin.produk.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $cari }}" class="form-control"
                   placeholder="Cari nama atau kategori produk...">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-dark">Cari</button>
            @if ($cari)
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Ukuran</th>
                        <th>Kondisi</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarProduk as $item)
                        <tr>
                            {{-- Nomor urut lanjut antar halaman --}}
                            <td>{{ $daftarProduk->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}"
                                         width="100" height="100" style="object-fit: cover;">
                                @else
                                    Tidak ada foto
                                @endif
                            </td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->ukuran }}</td>
                            <td>{{ $item->kondisi }}</td>
                            <td>{{ $item->stok }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('admin.produk.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $daftarProduk->links() }}
        </div>
    </div>
@endsection