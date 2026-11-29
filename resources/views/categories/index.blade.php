@extends('layouts.app')

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold text-dark mb-1">Manajemen Kategori Aset</h2>
        <p class="text-muted small mb-0">
            Kelola kategori untuk mengelompokkan aset laboratorium.
        </p>
    </div>

    @can('create', \App\Models\Category::class)
    <a href="{{ route('categories.create') }}" class="btn btn-primary fw-semibold px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
    @endcan
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card-clean overflow-hidden">
    <div class="px-4 py-3 border-bottom">
        <span class="small text-muted">
            Total <strong>{{ $categories->count() }}</strong> kategori
        </span>
    </div>

    @if ($categories->isEmpty())
    <div class="p-5 text-center text-muted">
        <i class="bi bi-tags fs-1 d-block mb-2 opacity-50"></i>
        <div class="fw-semibold text-dark mb-1">Belum ada kategori</div>
        <p class="small mb-0">Tambahkan kategori untuk mengelompokkan aset.</p>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr class="small text-uppercase text-muted" style="font-size: 0.74rem;">
                <th class="ps-4">No.</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th class="text-center">Jumlah Aset</th>
                <th class="pe-4 text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($categories as $category)
            <tr>
                <td class="ps-4">{{ $loop->iteration }}</td>
                <td>
                    <a href="{{ route('categories.show', $category) }}"
                       class="fw-semibold text-dark text-decoration-none">
                        {{ $category->name }}
                    </a>
                </td>
                <td class="small text-muted">
                    {{ $category->description ?: '—' }}
                </td>
                <td class="text-center">
                    <span class="badge text-bg-light border">
                        {{ $category->items_count ?? $category->items()->count() }} aset
                    </span>
                </td>
                <td class="pe-4 text-end">
                    <div class="d-inline-flex gap-1">
                        <a href="{{ route('categories.show', $category) }}"
                           class="btn btn-sm btn-outline-secondary" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>

                        @can('update', $category)
                        <a href="{{ route('categories.edit', $category) }}"
                           class="btn btn-sm btn-outline-primary" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        @endcan

                        @can('delete', $category)
                        <form action="{{ route('categories.destroy', $category) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection