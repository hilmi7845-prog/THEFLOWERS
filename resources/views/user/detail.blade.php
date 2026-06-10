@extends('layouts.app')
@section('title', $bunga->nama_bunga . ' - Flowers')
@push('styles')
<style>
.product-img { border-radius:16px; overflow:hidden; }
.product-img img { width:100%; height:400px; object-fit:cover; }
.product-img-placeholder { height:400px; background:linear-gradient(135deg,#fce4ec,#f8bbd0); display:flex; align-items:center; justify-content:center; font-size:8rem; border-radius:16px; }
.harga { color:#c2185b; font-weight:700; font-size:1.8rem; }
.form-control:focus { border-color:#c2185b; box-shadow:0 0 0 .2rem rgba(194,24,91,.15); }
.related-card { border:none; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.06); transition:transform .2s; overflow:hidden; }
.related-card:hover { transform:translateY(-3px); }
.related-card img { height:150px; object-fit:cover; width:100%; }
.related-placeholder { height:150px; background:linear-gradient(135deg,#fce4ec,#f8bbd0); display:flex; align-items:center; justify-content:center; font-size:3rem; }
</style>
@endpush
@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('user.home') }}" class="text-decoration-none" style="color:#c2185b;">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.home', ['kategori' => $bunga->categori_id]) }}" class="text-decoration-none" style="color:#c2185b;">{{ $bunga->kategori->nama_kategori }}</a></li>
            <li class="breadcrumb-item active">{{ $bunga->nama_bunga }}</li>
        </ol>
    </nav>
    <div class="row g-5">
        <div class="col-md-5">
            @if($bunga->gambar)
                <div class="product-img"><img src="{{ asset('storage/' . $bunga->gambar) }}" alt="{{ $bunga->nama_bunga }}"></div>
            @else
                <div class="product-img-placeholder">🌸</div>
            @endif
        </div>
        <div class="col-md-7">
            <span class="badge" style="background:#f3e5f5;color:#880e4f;font-size:.8rem;padding:.35rem .7rem;border-radius:50px;">{{ $bunga->kategori->nama_kategori }}</span>
            <h1 class="mt-2 mb-1">{{ $bunga->nama_bunga }}</h1>
            <div class="harga mb-3">Rp {{ number_format($bunga->harga, 0, ',', '.') }}</div>
            <p class="text-muted mb-4">{{ $bunga->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            <div class="mb-3">
                @if($bunga->stok > 0)
                    <span class="badge bg-success">✓ Stok: {{ $bunga->stok }}</span>
                @else
                    <span class="badge bg-danger">✗ Stok Habis</span>
                @endif
            </div>
            @if($bunga->stok > 0)
                @auth
                    <form action="{{ route('user.orders.create') }}" method="GET">
                        <input type="hidden" name="bunga_id" value="{{ $bunga->id }}">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <label class="fw-semibold">Jumlah:</label>
                            <div class="d-flex align-items-center border rounded-pill overflow-hidden">
                                <button type="button" class="btn btn-light border-0 px-3" onclick="changeQty(-1)">−</button>
                                <input type="number" id="jumlah" name="jumlah" value="1" min="1" max="{{ $bunga->stok }}" class="form-control border-0 text-center fw-bold" style="width:60px;">
                                <button type="button" class="btn btn-light border-0 px-3" onclick="changeQty(1)">+</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg px-5"><i class="bi bi-bag-plus me-2"></i>Pesan Sekarang</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk untuk Memesan</a>
                @endauth
            @endif
        </div>
    </div>
    @if($related->count() > 0)
        <div class="mt-5 pt-3 border-top">
            <h4 class="mb-4">Produk Serupa</h4>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach($related as $r)
                    <div class="col">
                        <div class="card related-card h-100">
                            <a href="{{ route('user.bunga.detail', $r) }}">
                                @if($r->gambar)<img src="{{ asset('storage/' . $r->gambar) }}" alt="{{ $r->nama_bunga }}">
                                @else<div class="related-placeholder">🌺</div>@endif
                            </a>
                            <div class="card-body p-2">
                                <h6 class="mb-1 small">{{ $r->nama_bunga }}</h6>
                                <span style="color:#c2185b;font-weight:700;font-size:.9rem;">Rp {{ number_format($r->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
function changeQty(delta) {
    const input = document.getElementById('jumlah');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > parseInt(input.max)) val = parseInt(input.max);
    input.value = val;
}
</script>
@endpush
