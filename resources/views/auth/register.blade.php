@extends('layouts.guest')

@section('title', 'Daftar Akun')
@section('subtitle', 'Buat akun mahasiswa untuk meminjam aset lab')

@section('content')
<form action="{{ route('register.store') }}" method="POST" novalidate>
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
        <div class="input-group">
                <span class="input-group-text bg-light text-muted">
                    <i class="bi bi-person"></i>
                </span>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Contoh: Andi Wijaya"
                   required
                   autofocus>
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
        <div class="input-group">
                <span class="input-group-text bg-light text-muted">
                    <i class="bi bi-envelope"></i>
                </span>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@kampus.ac.id"
                   required>
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
        <div class="input-group">
                <span class="input-group-text bg-light text-muted">
                    <i class="bi bi-lock"></i>
                </span>
            <input type="password"
                   id="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimal 8 karakter"
                   required>
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
        <div class="input-group">
                <span class="input-group-text bg-light text-muted">
                    <i class="bi bi-lock-fill"></i>
                </span>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi kata sandi"
                   required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
        <i class="bi bi-person-plus me-1"></i> Daftar Akun
    </button>
</form>

<div class="text-center mt-4 small text-muted">
    Sudah memiliki akun?
    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a>
</div>
@endsection
