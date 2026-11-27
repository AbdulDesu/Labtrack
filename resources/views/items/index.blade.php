@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Data Aset Lab' : 'Katalog Aset')
@section('page-title', auth()->user()->isAdmin() ? 'Data Aset Lab' : 'Katalog Aset Lab')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold text-dark mb-1">
            {{ auth()->user()->isAdmin() ? 'Manajemen Aset Laboratorium' : 'Katalog Aset Laboratorium' }}
        </h2>
        <p class="text-muted small mb-0">
            {{ auth()->user()->isAdmin()
            ? 'Kelola daftar inventaris barang, lokasi penyimpanan, dan ketersediaan stok lab.'
            : 'Telusuri daftar alat dan perangkat laboratorium yang tersedia untuk dipinjam.' }}
        </p>
    </div>

    @can('create', \App\Models\Item::class)
    <a href="{{ route('items.create') }}" class="btn btn-primary fw-semibold px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i> Tambah Aset
    </a>
    @endcan
</div>

<div class="card-clean p-3 p-lg-4 mb-4">
    <form action="{{ route('items.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-12 col-md-5">
            <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Nama atau Kode Aset</label>
            <div class="input-group">
                    <span class="input-group-text bg-light text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                <input type="text"
                       id="search"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Contoh: Arduino, ESP32, IOT-001...">
            </div>
        </div>

        <div class="col-12 col-md-4">
            <label for="category_id" class="form-label small fw-semibold text-muted mb-1">Filter Kategori</label>
            <select id="category_id" name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1 fw-medium">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            @if ($search || $categoryId)
            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
            @endif
        </div>
    </form>
</div>

<div class="card-clean overflow-hidden">
    <div class="d-flex flex-wrap align-items-center justify-content-between px-4 py-3 border-bottom gap-2">
        <div class="small text-muted">
            Menampilkan <strong>{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}</strong>
            dari <strong>{{ $items->total() }}</strong> aset
            @if ($search || $categoryId)
            <span class="badge text-bg-light border ms-1">Terfilter</span>
            @endif
        </div>
    </div>

    @if ($items->isEmpty())
    <div class="p-5 text-center text-muted">
        <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
        <div class="fw-semibold text-dark mb-1">
            {{ ($search || $categoryId) ? 'Aset tidak ditemukan' : 'Belum ada data aset' }}
        </div>
        <p class="small mb-3">
            {{ ($search || $categoryId)
            ? 'Coba ubah kata kunci pencarian atau pilih kategori lain.'
            : 'Tambahkan data aset laboratorium pertama untuk mulai mencatat inventaris.' }}
        </p>
        @if ($search || $categoryId)
        <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-primary">
            Reset Pencarian
        </a>
        @elseif (auth()->user()->isAdmin())
        <a href="{{ route('items.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Aset
        </a>
        @endif
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr class="small text-uppercase text-muted" style="font-size: 0.74rem;">
                <th class="ps-4">Kode</th>
                <th>Nama Aset</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th class="text-center">Stok</th>
                <th class="pe-4 text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($items as $item)
            <tr>
                <td class="ps-4">
                    <code class="fw-semibold text-primary">{{ $item->code }}</code>
                </td>
                <td>
                    <a href="{{ route('items.show', $item) }}" class="fw-semibold text-dark text-decoration-none">
                        {{ $item->name }}
                    </a>
                    @if ($item->description)
                    <div class="text-muted text-truncate" style="max-width: 300px; font-size: 0.78rem;">
                        {{ $item->description }}
                    </div>
                    @endif
                </td>
                <td>
                                    <span class="badge text-bg-light border fw-normal px-2 py-1">
                                        {{ $item->category->name }}
                                    </span>
                </td>
                <td class="small text-muted">
                    @if ($item->location)
                    <i class="bi bi-geo-alt me-1"></i>{{ $item->location }}
                    @else
                    <span>—</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="d-inline-flex align-items-center gap-2">
                        <span class="fw-bold text-dark">{{ $item->stock }}</span>
                        <span class="badge {{ $item->stockBadgeClass() }} rounded-pill">
                                            {{ $item->stockStatusLabel() }}
                                        </span>
                    </div>
                </td>
                <td class="pe-4 text-end">
                    <div class="d-inline-flex align-items-center gap-1">
                        <a href="{{ route('items.show', $item) }}"
                           class="btn btn-sm btn-outline-secondary"
                           title="Lihat Detail">
                            <i class="bi bi-eye"></i>
                        </a>

                        @if (! auth()->user()->isAdmin() && $item->stock > 0 && Route::has('borrowings.create'))
                        <a href="{{ route('borrowings.create', ['item_id' => $item->id]) }}"
                           class="btn btn-sm btn-primary fw-medium">
                            <i class="bi bi-hand-index-thumb me-1"></i> Pinjam
                        </a>
                        @endif

                        @can('update', $item)
                        <a href="{{ route('items.edit', $item) }}"
                           class="btn btn-sm btn-outline-primary"
                           title="Edit Aset">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        @endcan

                        @can('delete', $item)
                        <form action="{{ route('items.destroy', $item) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus aset {{ addslashes($item->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    title="Hapus Aset">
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

    @if ($items->hasPages())
    <div class="px-4 py-3 border-top bg-light bg-opacity-50">
        {{ $items->links() }}
    </div>
    @endif
    @endif
</div>
@endsection
