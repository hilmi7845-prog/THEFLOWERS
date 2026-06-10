@extends('layouts.app')
@section('title', 'Daftar - Flowers')
@push('styles')
<style>
.auth-wrapper { min-height:85vh; display:flex; align-items:center; background:linear-gradient(135deg,#fce4ec 0%,#fff 60%); padding:2rem 0; }
.auth-card { border:none; border-radius:20px; box-shadow:0 8px 40px rgba(194,24,91,.12); }
.auth-card .card-header { background:transparent; border-bottom:1px solid #f3e5f5; text-align:center; padding:2rem 2rem 1rem; }
.auth-card .card-body { padding:1.5rem 2rem 2rem; }
.form-control:focus { border-color:#c2185b; box-shadow:0 0 0 .2rem rgba(194,24,91,.15); }
</style>
@endpush
@section('content')
<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card auth-card">
                    <div class="card-header">
                        <div class="fs-1 mb-2">🌷</div>
                        <h4 class="mb-0">Buat Akun Baru</h4>
                        <p class="text-muted small mt-1">Bergabung dengan Flowers hari ini</p>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@contoh.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 karakter" required>
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
</div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">No. Telepon</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap Anda">{{ old('address') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-semibold"><i class="bi bi-person-plus me-1"></i> Buat Akun</button>
                        </form>
                        <hr>
                        <p class="text-center small mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color:#c2185b;">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
