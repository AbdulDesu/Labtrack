@extends('layouts.app')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')

@section('content')
<div class="card-clean p-4">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">{{ $category->name }}</h2>
            <p class="text-muted small mb-0">Detail kategori aset laboratorium.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-semibold text-muted">Nama Kategori</label>
        <div>{{ $category->name }}</div>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-semibold text-muted">Deskripsi</label>
        <div>{{ $category->description ?: 'Tidak ada deskripsi.' }}</div>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-semibold text-muted">Jumlah Aset</label>
        <div>{{ $category->items()->count() }} aset</div>
    </div>

    @can('update', $category)
    <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary">
        <i class="bi bi-pencil-square me-1"></i> Edit Kategori
    </a>
    @endcan
</div>
@endsection