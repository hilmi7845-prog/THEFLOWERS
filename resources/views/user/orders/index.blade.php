@extends('layouts.app')
@section('title', 'Pesanan Saya - Flowers')
@push('styles')
<style>
.order-card { border:none; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); margin-bottom:1rem; }
.s-badge { font-size:.78rem; padding:.35rem .7rem; border-radius:50px; font-weight:600; }
.s-pending { background:#fff3e0; color:#e65100; }
.s-diproses { background:#e3f2fd; color:#0d47a1; }
.s-dikirim { background:#e8f5e9; color:#1b5e20; }
.s-selesai { background:#e8f5e9; color:#1b5e20; }
.s-dibatalkan { background:#ffebee; color:#b71c1c; }
</style>
@endpush
@section('content')
<div class="container py-5">
    <h3 class="mb-4">🛍️ Pesanan Saya</h3>
    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div class="card order-card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <div class="fw-bold">{{ $order->kode_order }}</div>
                            <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                        </div>
                        <div class="col-md-3">
                            <span class="s-badge s-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                            <span class="ms-1 badge {{ $order->status_pembayaran == 'sudah_bayar' ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size:.72rem;">
                                {{ $order->status_pembayaran == 'sudah_bayar' ? 'Lunas' : 'Belum Bayar' }}
                            </span>
                        </div>
                        <div class="col-md-3">
                            <div class="fw-bold" style="color:#c2185b;">Rp {{ number_format($order->detailOrders->sum('total_bayar'), 0, ',', '.') }}</div>
                            <small class="text-muted">{{ $order->metode_pembayaran == 'cod' ? 'COD' : 'Transfer' }}</small>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="{{ route('user.orders.show', $order) }}" class="btn btn-outline-primary btn-sm me-1"><i class="bi bi-eye"></i></a>
                            @if(in_array($order->status, ['pending', 'diproses']))
                                <form action="{{ route('user.orders.cancel', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-circle"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="mt-3">{{ $orders->links() }}</div>
    @else
        <div class="text-center py-5">
            <div class="fs-1 mb-3">📦</div>
            <h5>Belum ada pesanan</h5>
            <a href="{{ route('user.home') }}" class="btn btn-primary">Belanja Sekarang</a>
        </div>
    @endif
</div>
@endsection
