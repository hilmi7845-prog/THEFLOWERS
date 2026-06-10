@extends('layouts.admin')
@section('title', 'Kelola Order')
@section('content')
<h4 class="mb-4">Kelola Order</h4>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Kode Order</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $i => $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $i }}</td>
                            <td><strong>{{ $order->kode_order }}</strong><br><small class="text-muted">{{ $order->created_at->format('d M Y') }}</small></td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rp {{ number_format($order->detailOrders->sum('total_bayar'), 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $order->status_pembayaran == 'sudah_bayar' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $order->status_pembayaran == 'sudah_bayar' ? 'Lunas' : 'Belum Bayar' }}
                                </span>
                            </td>
                            <td><span class="badge bg-{{ $order->status == 'selesai' ? 'success' : ($order->status == 'dibatalkan' ? 'danger' : ($order->status == 'pending' ? 'warning text-dark' : 'info')) }}">{{ ucfirst($order->status) }}</span></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada order</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
