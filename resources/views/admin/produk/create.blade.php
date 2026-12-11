@extends('layout.admin')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="h3 mb-3">Tambah Produk</h1>

    <div class="card">
        <div class="card-body">
            {{-- enctype multipart/form-data wajib agar file foto bisa terkirim --}}
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.produk.form', ['produk' => null])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection