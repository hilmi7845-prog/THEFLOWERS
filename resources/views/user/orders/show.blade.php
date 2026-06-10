@extends('layouts.app')
@section('title', 'Detail Pesanan - Flowers')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Detail Pesanan</h3>
                <a href="{{ route('user.orders.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            </div>
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-4">
                    <div class="row mb-3">
                        <div class="col-6"><strong>Kode Order:</strong><br>{{ $order->kode_order }}</div>
                        <div class="col-6 text-end"><strong>Tanggal:</strong><br>{{ $order->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <strong>Status:</strong><br>
                            <span class="badge" style="background:{{ $order->status == 'selesai' ? '#e8f5e9' : ($order->status == 'dibatalkan' ? '#ffebee' : '#fff3e0') }};color:{{ $order->status == 'selesai' ? '#1b5e20' : ($order->status == 'dibatalkan' ? '#b71c1c' : '#e65100') }};padding:.35rem .7rem;border-radius:50px;">{{ ucfirst($order->status) }}</span>
                        </div>
                        <div class="col-6 text-end">
                            <strong>Pembayaran:</strong><br>
                            <span class="badge {{ $order->status_pembayaran == 'sudah_bayar' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $order->status_pembayaran == 'sudah_bayar' ? 'Lunas' : 'Belum Bayar' }}</span>
                        </div>
                    </div>
                    <div class="mb-3"><strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran == 'cod' ? 'COD (Bayar di Tempat)' : 'Transfer Bank' }}</div>
                    <div class="mb-4"><strong>Alamat Pengiriman:</strong><br><span class="text-muted">{{ $order->alamat_pengiriman }}</span></div>
                    <h6 class="mb-3">Detail Produk</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered rounded">
                            <thead class="table-light">
                                <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
                            </thead>
                            <tbody>
                                @foreach($order->detailOrders as $detail)
                                    <tr>
                                        <td>{{ $detail->jenisBunga->nama_bunga }}</td>
                                        <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td>{{ $detail->jumlah }}</td>
                                        <td>Rp {{ number_format($detail->total_belanja, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end">Total Bayar</td>
                                    <td style="color:#c2185b;">Rp {{ number_format($order->detailOrders->sum('total_bayar'), 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @if(in_array($order->status, ['pending', 'diproses']))
                        <form action="{{ route('user.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-x-circle me-1"></i>Batalkan Pesanan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
