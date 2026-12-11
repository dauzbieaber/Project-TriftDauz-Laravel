@extends('layout.admin')

@section('title', 'Edit Produk')

@section('content')
    <h1 class="h3 mb-3">Edit Produk</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.produk.form')

                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection