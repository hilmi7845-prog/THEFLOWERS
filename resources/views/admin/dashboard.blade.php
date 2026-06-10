@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center p-3">
            <div class="fs-1">👥</div>
            <h3 class="fw-bold">{{ $total_users }}</h3>
            <p class="text-muted mb-0">Total Pengguna</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center p-3">
            <div class="fs-1">🌸</div>
            <h3 class="fw-bold">{{ $total_bunga }}</h3>
            <p class="text-muted mb-0">Jenis Bunga</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center p-3">
            <div class="fs-1">🛍️</div>
            <h3 class="fw-bold">{{ $total_orders }}</h3>
            <p class="text-muted mb-0">Total Pesanan</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center p-3">
            <div class="fs-1">⏳</div>
            <h3 class="fw-bold text-warning">{{ $orders_pending }}</h3>
            <p class="text-muted mb-0">Pesanan Pending</p>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <h5 class="mb-4">Pesanan Terbaru</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Kode Order</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($recent_orders as $order)
                        <tr>
                            <td><strong>{{ $order->kode_order }}</strong></td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rp {{ number_format($order->detailOrders->sum('total_bayar'), 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $order->status == 'selesai' ? 'success' : ($order->status == 'dibatalkan' ? 'danger' : ($order->status == 'pending' ? 'warning text-dark' : 'info')) }}">{{ ucfirst($order->status) }}</span></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua Order →</a>
    </div>
</div>
@endsection
