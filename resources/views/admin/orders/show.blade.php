@extends('layouts.admin')
@section('title', 'Detail Order')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Detail Order: {{ $order->kode_order }}</h4>
</div>
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">Detail Produk</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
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
                            <tr class="fw-bold"><td colspan="3" class="text-end">Total Bayar</td><td style="color:#c2185b;">Rp {{ number_format($order->detailOrders->sum('total_bayar'), 0, ',', '.') }}</td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-3">Info Pelanggan</h6>
                <p class="mb-1"><strong>{{ $order->user->name }}</strong></p>
                <p class="mb-1 text-muted small">{{ $order->user->email }}</p>
                <p class="mb-0 text-muted small">{{ $order->user->phone }}</p>
                <hr>
                <p class="mb-0"><strong>Alamat:</strong><br><span class="text-muted small">{{ $order->alamat_pengiriman }}</span></p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-3">Update Status Order</h6>
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-2">
                        @foreach(['pending','diproses','dikirim','selesai','dibatalkan'] as $s)
                            <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Update Status</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Update Pembayaran</h6>
                <form action="{{ route('admin.orders.updatePembayaran', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status_pembayaran" class="form-select mb-2">
                        <option value="belum_bayar" {{ $order->status_pembayaran == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="sudah_bayar" {{ $order->status_pembayaran == 'sudah_bayar' ? 'selected' : '' }}>Sudah Bayar</option>
                    </select>
                    <button type="submit" class="btn btn-success btn-sm w-100">Update Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
