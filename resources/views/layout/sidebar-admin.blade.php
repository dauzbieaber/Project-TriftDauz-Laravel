<div class="list-group">
    <a href="{{ route('admin.produk.index') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
        Data Produk
    </a>
    <a href="{{ route('admin.penjualan') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('admin.penjualan') ? 'active' : '' }}">
        Penjualan
    </a>
    <a href="{{ route('profile.edit') }}"
       class="list-group-item list-group-item-action {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        Profil
    </a>
    <a href="{{ route('katalog') }}" class="list-group-item list-group-item-action">
        Lihat Website
    </a>
</div>

<form action="{{ route('logout') }}" method="POST" class="mt-3">
    @csrf
    <button type="submit" class="btn btn-danger w-100">Logout</button>
</form>