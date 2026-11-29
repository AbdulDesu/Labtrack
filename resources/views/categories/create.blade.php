@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')
<div class="card-clean p-4">
    <h2 class="h5 fw-bold mb-1">Tambah Kategori</h2>
    <p class="text-muted small mb-4">Masukkan informasi kategori aset laboratorium.</p>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        @include('categories._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-check-lg me-1"></i> Simpan
            </button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection