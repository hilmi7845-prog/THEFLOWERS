@extends('layouts.admin')
@section('title', 'Jenis Bunga')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Jenis Bunga</h4>
    <a href="{{ route('admin.bunga.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Tambah Bunga</a>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>#</th><th>Gambar</th><th>Nama Bunga</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($bungas as $i => $bunga)
                        <tr>
                            <td>{{ $bungas->firstItem() + $i }}</td>
                            <td>
                                @if($bunga->gambar)
                                    <img src="{{ asset('storage/' . $bunga->gambar) }}" style="width:50px;height:50px;object-fit:cover;border-radius:8px;" alt="{{ $bunga->nama_bunga }}">
                                @else
                                    <div style="width:50px;height:50px;background:#fce4ec;border-radius:8px;display:flex;align-items:center;justify-content:center;">🌸</div>
                                @endif
                            </td>
                            <td><strong>{{ $bunga->nama_bunga }}</strong></td>
                            <td><span class="badge" style="background:#f3e5f5;color:#880e4f;">{{ $bunga->kategori->nama_kategori }}</span></td>
                            <td>Rp {{ number_format($bunga->harga, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $bunga->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $bunga->stok }}</span></td>
                            <td>
                                <a href="{{ route('admin.bunga.edit', $bunga) }}" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.bunga.destroy', $bunga) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus bunga ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada bunga</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bungas->links() }}
    </div>
</div>
@endsection
