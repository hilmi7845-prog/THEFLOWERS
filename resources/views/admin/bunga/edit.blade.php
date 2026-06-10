@extends('layouts.admin')
@section('title', 'Edit Bunga')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.bunga.index') }}" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Edit Jenis Bunga</h4>
</div>
<div class="card" style="max-width:600px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.bunga.update', $bunga) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="categori_id" class="form-select @error('categori_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ old('categori_id', $bunga->categori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('categori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Bunga <span class="text-danger">*</span></label>
                <input type="text" name="nama_bunga" class="form-control @error('nama_bunga') is-invalid @enderror" value="{{ old('nama_bunga', $bunga->nama_bunga) }}" required>
                @error('nama_bunga')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $bunga->deskripsi) }}</textarea>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $bunga->harga) }}" min="0" required>
                    @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $bunga->stok) }}" min="0" required>
                    @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Gambar (kosongkan jika tidak ganti)</label>
                @if($bunga->gambar)
                    <div class="mb-2"><img src="{{ asset('storage/' . $bunga->gambar) }}" style="max-height:120px;border-radius:8px;" alt="Gambar saat ini"></div>
                @endif
                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*" onchange="previewImg(this)">
                @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <img id="preview" src="#" alt="Preview" class="mt-2 d-none" style="max-height:120px;border-radius:8px;">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update</button>
                <a href="{{ route('admin.bunga.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function previewImg(i) {
    const p = document.getElementById('preview');
    if (i.files && i.files[0]) {
        const r = new FileReader();
        r.onload = e => { p.src = e.target.result; p.classList.remove('d-none'); };
        r.readAsDataURL(i.files[0]);
    }
}
</script>
@endpush
