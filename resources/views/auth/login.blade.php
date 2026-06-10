@extends('layouts.app')
@section('title', 'Masuk - Flowers')
@push('styles')
<style>
.auth-wrapper { min-height:80vh; display:flex; align-items:center; background:linear-gradient(135deg,#fce4ec 0%,#fff 60%); }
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
            <div class="col-md-5 col-lg-4">
                <div class="card auth-card">
                    <div class="card-header">
                        <div class="fs-1 mb-2">🌸</div>
                        <h4 class="mb-0">Selamat Datang</h4>
                        <p class="text-muted small mt-1">Masuk ke akun Flowers Anda</p>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@contoh.com" required autofocus>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">Ingat Saya</label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-semibold"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
                        </form>
                        <hr>
                        <p class="text-center small mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color:#c2185b;">Daftar Sekarang</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
