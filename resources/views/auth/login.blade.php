@extends('layouts.guest')

@section('title', 'Masuk')
@section('subtitle', 'Masuk ke akun LabTrack Anda')

@section('content')
<form action="{{ route('login.attempt') }}" method="POST" novalidate>
    @csrf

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
                   placeholder="nama@labtrack.test"
                   required
                   autofocus>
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
                   placeholder="Masukkan kata sandi"
                   required>
            <button class="btn btn-outline-secondary" type="button" id="togglePassword" title="Tampilkan kata sandi">
                <i class="bi bi-eye" id="togglePasswordIcon"></i>
            </button>
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small text-muted" for="remember">
                Ingat saya
            </label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
    </button>
</form>

<div class="text-center mt-4 small text-muted">
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar sekarang</a>
</div>

<div class="mt-4 pt-3 border-top">
    <div class="bg-light rounded-3 p-3 small">
        <div class="fw-semibold text-dark mb-1">
            <i class="bi bi-info-circle text-primary me-1"></i> Akun Demo
        </div>
        <div class="text-muted">
            <div><strong>Admin:</strong> <code>admin@labtrack.test</code></div>
            <div><strong>User:</strong> <code>budi@labtrack.test</code></div>
            <div><strong>Password:</strong> <code>password</code></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);
    });
</script>
@endpush
