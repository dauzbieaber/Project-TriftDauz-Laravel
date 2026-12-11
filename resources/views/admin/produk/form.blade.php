{{-- Isi form dipakai bersama oleh halaman tambah dan ubah. $produk bernilai null saat tambah. --}}

<div class="mb-3">
    <label class="form-label">Nama Produk</label>
    <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror"
           value="{{ old('nama_produk', $produk?->nama_produk) }}">
    @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($daftarKategori as $pilihan)
            <option value="{{ $pilihan }}" {{ old('kategori', $produk?->kategori) == $pilihan ? 'selected' : '' }}>
                {{ $pilihan }}
            </option>
        @endforeach
    </select>
    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
               value="{{ old('harga', $produk?->harga) }}">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $produk?->stok) }}">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Ukuran</label>
        <input type="text" name="ukuran" class="form-control @error('ukuran') is-invalid @enderror"
               placeholder="Contoh: M, L, 42" value="{{ old('ukuran', $produk?->ukuran) }}">
        @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Kondisi</label>
        <input type="text" name="kondisi" class="form-control @error('kondisi') is-invalid @enderror"
               placeholder="Contoh: Bekas Baik" value="{{ old('kondisi', $produk?->kondisi) }}">
        @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk?->deskripsi) }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@if ($produk)
    <div class="mb-3">
        <label class="form-label d-block">Foto Saat Ini</label>
        @if ($produk->gambar)
            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                 width="100" height="100" style="object-fit: cover;">
        @else
            Tidak ada foto
        @endif
    </div>
@endif

<div class="mb-3">
    <label class="form-label">
        {{ $produk ? 'Ganti Foto (kosongkan jika tidak diganti)' : 'Foto Produk' }}
        - jpg, jpeg, png, maks. 2 MB
    </label>
    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>