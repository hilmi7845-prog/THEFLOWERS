@extends('layouts.app')
@section('title', 'Toko Bunga Online - Flowers')
@push('styles')
<style>
.hero { background:linear-gradient(135deg,#fce4ec 0%,#f8bbd0 50%,#fce4ec 100%); padding:5rem 0 4rem; }
.hero h1 { font-size:2.8rem; color:#880e4f; }
.category-pill { border-radius:50px; padding:.4rem 1.1rem; font-size:.85rem; font-weight:500; border:2px solid #e0e0e0; background:#fff; color:#555; transition:all .2s; text-decoration:none; display:inline-block; }
.category-pill:hover,.category-pill.active { background:#c2185b; border-color:#c2185b; color:#fff; }
.flower-card { border:none; border-radius:16px; box-shadow:0 2px 14px rgba(0,0,0,.06); transition:transform .2s,box-shadow .2s; overflow:hidden; }
.flower-card:hover { transform:translateY(-4px); box-shadow:0 8px 30px rgba(194,24,91,.15); }
.flower-card img { height:200px; object-fit:cover; width:100%; }
.flower-img-placeholder { height:200px; background:linear-gradient(135deg,#fce4ec,#f8bbd0); display:flex; align-items:center; justify-content:center; font-size:4rem; }
.badge-kat { background:#f3e5f5; color:#880e4f; font-size:.72rem; font-weight:600; padding:.25rem .6rem; border-radius:50px; }
.harga { color:#c2185b; font-weight:700; }
.form-control:focus { border-color:#c2185b; box-shadow:0 0 0 .2rem rgba(194,24,91,.15); }
</style>
@endpush
@section('content')
<section class="hero">
    <div class="container">
        <div class="col-lg-6">
            <h1 class="fw-bold mb-3">Temukan Bunga Terbaik Untuk Anda 🌹</h1>
            <p class="mb-4 text-muted">Koleksi bunga segar dan rangkaian cantik untuk setiap momen spesial.</p>
            <a href="#produk" class="btn btn-primary px-4 py-2"><i class="bi bi-flower1 me-1"></i> Belanja Sekarang</a>
        </div>
    </div>
</section>
<section id="produk" class="py-5">
    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <form action="{{ route('user.home') }}" method="GET" class="d-flex gap-2">
                    @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
                    <input type="text" name="search" class="form-control" placeholder="🔍 Cari nama bunga..." value="{{ request('search') }}">
                    <button class="btn btn-primary px-3" type="submit">Cari</button>
                </form>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                    <a href="{{ route('user.home') }}" class="category-pill {{ !request('kategori') && !request('search') ? 'active' : '' }}">Semua</a>
                    @foreach($kategoris as $kat)
                        <a href="{{ route('user.home', ['kategori' => $kat->id]) }}" class="category-pill {{ request('kategori') == $kat->id ? 'active' : '' }}">{{ $kat->nama_kategori }}</a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Semua Produk Bunga</h5>
            <span class="text-muted small">{{ $bungas->total() }} produk ditemukan</span>
        </div>
        @if($bungas->count() > 0)
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                @foreach($bungas as $bunga)
                    <div class="col">
                        <div class="card flower-card h-100">
                            <a href="{{ route('user.bunga.detail', $bunga) }}">
                                @if($bunga->gambar)
                                    <img src="{{ asset('storage/' . $bunga->gambar) }}" alt="{{ $bunga->nama_bunga }}">
                                @else
                                    <div class="flower-img-placeholder">🌸</div>
                                @endif
                            </a>
                            <div class="card-body d-flex flex-column">
                                <span class="badge-kat mb-1">{{ $bunga->kategori->nama_kategori }}</span>
                                <h6 class="mb-1"><a href="{{ route('user.bunga.detail', $bunga) }}" class="text-decoration-none text-dark">{{ $bunga->nama_bunga }}</a></h6>
                                <p class="text-muted small mb-2 flex-grow-1">{{ Str::limit($bunga->deskripsi, 50) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="harga">Rp {{ number_format($bunga->harga, 0, ',', '.') }}</span>
                                    @if($bunga->stok > 0)
                                        <a href="{{ route('user.bunga.detail', $bunga) }}" class="btn btn-primary btn-sm"><i class="bi bi-bag-plus"></i></a>
                                    @else
                                        <span class="badge bg-secondary">Habis</span>
                                    @endif
                                </div>
                                <small class="text-muted mt-1">Stok: {{ $bunga->stok }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 d-flex justify-content-center">{{ $bungas->links() }}</div>
        @else
            <div class="text-center py-5">
                <div class="fs-1 mb-3">🥀</div>
                <h5>Produk tidak ditemukan</h5>
                <a href="{{ route('user.home') }}" class="btn btn-outline-primary">Lihat Semua Produk</a>
            </div>
        @endif
    </div>
</section>
@endsection
