@extends('layouts.admin')
@section('title', 'Detail User')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Detail User</h4>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center p-4">
                <div class="fs-1 mb-3">👤</div>
                <h5>{{ $user->name }}</h5>
                <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-primary' }}">{{ ucfirst($user->role) }}</span>
                <hr>
                <p class="mb-1 text-muted small"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</p>
                <p class="mb-1 text-muted small"><i class="bi bi-telephone me-1"></i>{{ $user->phone ?? '-' }}</p>
                <p class="mb-0 text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $user->address ?? '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Riwayat Pesanan</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light"><tr><th>Kode Order</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
                        <tbody>
                            @forelse($user->orders as $order)
                                <tr>
                                    <td>{{ $order->kode_order }}</td>
                                    <td>Rp {{ number_format($order->detailOrders->sum('total_bayar'), 0, ',', '.') }}</td>
                                    <td><span class="badge bg-{{ $order->status == 'selesai' ? 'success' : ($order->status == 'dibatalkan' ? 'danger' : 'warning text-dark') }}">{{ ucfirst($order->status) }}</span></td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Belum ada pesanan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
