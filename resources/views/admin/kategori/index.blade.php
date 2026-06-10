@extends('layouts.admin')
@section('title', 'Kategori Bunga')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Kategori Bunga</h4>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Tambah Kategori</a>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Bunga</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($kategoris as $i => $kat)
                        <tr>
                            <td>{{ $kategoris->firstItem() + $i }}</td>
                            <td><strong>{{ $kat->nama_kategori }}</strong></td>
                            <td>{{ $kat->deskripsi ?? '-' }}</td>
                            <td><span class="badge bg-primary">{{ $kat->jenis_bunga_count }}</span></td>
                            <td>
                                <a href="{{ route('admin.kategori.edit', $kat) }}" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.kategori.destroy', $kat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada kategori</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $kategoris->links() }}
    </div>
</div>
@endsection
