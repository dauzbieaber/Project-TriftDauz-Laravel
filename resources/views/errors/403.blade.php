@extends('layout.user')

@section('title', 'Akses Ditolak - TriftDauz')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-1 fw-bold text-danger">403</h1>
        <h3 class="mb-3">Akses Ditolak</h3>
        <p class="mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin.' }}</p>
        <a href="{{ route('katalog') }}" class="btn btn-dark">Kembali ke Katalog</a>
    </div>
@endsection