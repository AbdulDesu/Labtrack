@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="card-clean p-4">
    <h2 class="h5 fw-bold mb-1">Edit Kategori</h2>
    <p class="text-muted small mb-4">
        Perbarui informasi kategori: <strong>{{ $category->name }}</strong>
    </p>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        @include('categories._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection