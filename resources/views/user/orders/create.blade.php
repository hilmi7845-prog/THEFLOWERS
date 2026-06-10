@extends('layouts.app')
@section('title', 'Buat Pesanan - Flowers')
@push('styles')
<style>
.form-control:focus,.form-select:focus { border-color:#c2185b; box-shadow:0 0 0 .2rem rgba(194,24,91,.15); }
.card { border:none; border-radius:16px; box-shadow:0 2px 20px rgba(0,0,0,.07); }
.pay-opt { cursor:pointer; border:2px solid #e0e0e0; border-radius:10px; padding:1rem; transition:all .2s; }
.pay-opt:hover,.pay-opt.selected { border-color:#c2185b; background:#fce4ec; }
</style>
@endpush
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h4 class="mb-4">🛍️ Detail Pemesanan</h4>
            <div class="card">
                <div class="card-body p-4">
                    <div class="p-3 mb-4 rounded-3" style="background:#fce4ec;">
                        <div class="d-flex align-items-center gap-3">
                            @if($bunga->gambar)
                                <img src="{{ asset('storage/' . $bunga->gambar) }}" style="width:70px;height:70px;object-fit:cover;border-radius:10px;" alt="{{ $bunga->nama_bunga }}">
                            @else
                                <div style="width:70px;height:70px;background:#f8bbd0;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:2rem;">🌸</div>
                            @endif
                            <div>
                                <h6 class="mb-0">{{ $bunga->nama_bunga }}</h6>
                                <small class="text-muted">{{ $bunga->kategori->nama_kategori }}</small>
                                <div style="color:#c2185b;font-weight:700;">Rp {{ number_format($bunga->harga, 0, ',', '.') }} / tangkai</div>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('user.orders.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="bunga_id" value="{{ $bunga->id }}">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center border rounded-pill overflow-hidden">
                                    <button type="button" class="btn btn-light border-0 px-3" onclick="changeQty(-1)">−</button>
                                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $jumlah ?? 1) }}" min="1" max="{{ $bunga->stok }}" class="form-control border-0 text-center fw-bold" style="width:70px;" oninput="updateTotal()">
                                    <button type="button" class="btn btn-light border-0 px-3" onclick="changeQty(1)">+</button>
                                </div>
                                <small class="text-muted">Stok: {{ $bunga->stok }}</small>
                            </div>
                            @error('jumlah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3 p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total Pembayaran</span>
                            <span style="color:#c2185b;font-size:1.4rem;font-weight:700;" id="totalHarga">Rp {{ number_format($bunga->harga * ($jumlah ?? 1), 0, ',', '.') }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Pengiriman <span class="text-danger">*</span></label>
                            <textarea name="alamat_pengiriman" rows="3" class="form-control @error('alamat_pengiriman') is-invalid @enderror" placeholder="Alamat lengkap pengiriman...">{{ old('alamat_pengiriman', auth()->user()->address) }}</textarea>
                            @error('alamat_pengiriman')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                       <!-- Metode Pembayaran -->
<div class="mb-4">
    <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
    <div>
        <label class="pay-opt w-100 selected" id="opt-cod">
            <input type="radio" name="metode_pembayaran" value="cod" class="d-none" checked>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-cash-coin fs-4" style="color:#c2185b;"></i>
                <div>
                    <div class="fw-semibold">Bayar di Tempat</div>
                    <small class="text-muted">Cash on Delivery</small>
                </div>
            </div>
        </label>
    </div>
    @error('metode_pembayaran')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>
                        <div class="d-flex gap-3">
                            <a href="{{ route('user.bunga.detail', $bunga) }}" class="btn btn-outline-secondary flex-fill"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary flex-fill fw-semibold"><i class="bi bi-check-circle me-1"></i> Konfirmasi Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const harga = {{ $bunga->harga }};
const maxStok = {{ $bunga->stok }};
function changeQty(d) {
    const i = document.getElementById('jumlah');
    let v = parseInt(i.value) + d;
    if (v < 1) v = 1;
    if (v > maxStok) v = maxStok;
    i.value = v; updateTotal();
}
function updateTotal() {
    const qty = parseInt(document.getElementById('jumlah').value) || 1;
    document.getElementById('totalHarga').textContent = 'Rp ' + (qty * harga).toLocaleString('id-ID');
}
document.querySelectorAll('.pay-opt').forEach(l => {
    l.addEventListener('click', function() {
        document.querySelectorAll('.pay-opt').forEach(x => x.classList.remove('selected'));
        this.classList.add('selected');
        this.querySelector('input').checked = true;
    });
});
</script>
@endpush
