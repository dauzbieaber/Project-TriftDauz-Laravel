@extends('layout.user')

@section('title', 'Keranjang - TriftDauz')

@section('content')
    <h1 class="h3 mb-3">Keranjang Belanja</h1>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarKeranjang as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->produk->nama_produk }}</td>
                            <td>Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp {{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('keranjang.hapus', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Keranjang masih kosong.</td>
                        </tr>
                    @endforelse
                </tbody>

                @if ($daftarKeranjang->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total Belanja</th>
                            <th colspan="2">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                @endif
            </table>

            <a href="{{ route('katalog') }}" class="btn btn-outline-dark">Lanjut Belanja</a>

            @if ($daftarKeranjang->isNotEmpty())
                <form action="{{ route('checkout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">Checkout</button>
                </form>
            @endif
        </div>
    </div>
@endsection