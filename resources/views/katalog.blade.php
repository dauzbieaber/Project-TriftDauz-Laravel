@extends('layout.user')

@section('title', 'Katalog - TriftDauz')

@section('content')
    <h1 class="h3 mb-3">Katalog Produk</h1>

    <div class="row g-3">
        @forelse ($daftarProduk as $item)
            <div class="col-md-4">
                <div class="card h-100">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}"
                             class="card-img-top" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="bg-secondary-subtle text-center py-5" style="height: 220px;">
                            Tidak ada foto
                        </div>
                    @endif

                    <div class="card-body">
                        <span class="badge text-bg-secondary">{{ $item->kategori }}</span>
                        <h5 class="card-title mt-2">{{ $item->nama_produk }}</h5>
                        <p class="card-text small text-muted">{{ $item->deskripsi }}</p>
                        <p class="mb-1">Ukuran: {{ $item->ukuran }} | Kondisi: {{ $item->kondisi }}</p>
                        <p class="mb-1">Stok: {{ $item->stok }}</p>
                        <p class="fw-bold fs-5 mb-0">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                    </div>

                    <div class="card-footer bg-white">
                        @if ($item->stok < 1)
                            <button class="btn btn-secondary w-100" disabled>Stok habis</button>
                        @else
                            @auth
                                <form action="{{ route('keranjang.tambah', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark w-100">+ Keranjang</button>
                                </form>
                            @endauth

                            @guest
                                <a href="{{ route('login') }}" class="btn btn-outline-dark w-100">Login untuk membeli</a>
                            @endguest
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Belum ada produk.</p>
            </div>
        @endforelse
    </div>
@endsection