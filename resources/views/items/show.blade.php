@extends('layouts.app')

@section('title', $item->name)
@section('page-title', 'Detail Aset')

@section('content')
<div class="mb-3">
    <a href="{{ route('items.index') }}" class="text-decoration-none small text-muted">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Aset
    </a>
</div>

<div class="row g-4">
    <div class="col-12 {{ auth()->user()->isAdmin() ? 'col-lg-7' : 'col-lg-8' }}">
        <div class="card-clean p-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 pb-3 mb-3 border-bottom">
                <div>
                        <span class="badge text-bg-light border text-primary fw-semibold mb-2">
                            {{ $item->code }}
                        </span>
                    <h2 class="h4 fw-bold text-dark mb-1">{{ $item->name }}</h2>
                    <span class="badge text-bg-secondary bg-opacity-10 text-secondary border">
                            <i class="bi bi-tag me-1"></i> {{ $item->category->name }}
                        </span>
                </div>

                <div class="text-end">
                    <div class="small text-muted mb-1">Ketersediaan Stok</div>
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <span class="h4 fw-bold mb-0 text-dark">{{ $item->stock }}</span>
                        <span class="badge {{ $item->stockBadgeClass() }} rounded-pill px-3 py-2">
                                {{ $item->stockStatusLabel() }}
                            </span>
                    </div>
                </div>
            </div>

            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted fw-medium mb-2">Lokasi Penyimpanan</dt>
                <dd class="col-sm-8 text-dark mb-2">
                    {{ $item->location ?: 'Belum ditentukan' }}
                </dd>

                <dt class="col-sm-4 text-muted fw-medium mb-2">Deskripsi / Kelengkapan</dt>
                <dd class="col-sm-8 text-dark mb-2">
                    {{ $item->description ?: 'Tidak ada deskripsi tambahan.' }}
                </dd>

                <dt class="col-sm-4 text-muted fw-medium mb-2">Terakhir Diperbarui</dt>
                <dd class="col-sm-8 text-muted mb-0">
                    {{ $item->updated_at->format('d M Y, H:i') }}
                </dd>
            </dl>

            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                @if (! auth()->user()->isAdmin() && Route::has('borrowings.create'))
                @if ($item->stock > 0)
                <a href="{{ route('borrowings.create', ['item_id' => $item->id]) }}" class="btn btn-primary fw-semibold">
                    <i class="bi bi-clipboard2-plus me-1"></i> Ajukan Peminjaman Aset Ini
                </a>
                @else
                <button type="button" class="btn btn-secondary" disabled>
                    <i class="bi bi-x-circle me-1"></i> Stok Sedang Habis
                </button>
                @endif
                @endif

                @can('update', $item)
                <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary fw-medium">
                    <i class="bi bi-pencil-square me-1"></i> Edit Aset
                </a>
                @endcan

                @can('delete', $item)
                <form action="{{ route('items.destroy', $item) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus aset {{ addslashes($item->name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger fw-medium">
                        <i class="bi bi-trash me-1"></i> Hapus Aset
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>
    
    @if (auth()->user()->isAdmin())
    <div class="col-12 col-lg-5">
        <div class="card-clean overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom">
                <h3 class="h6 fw-bold text-dark mb-0">Riwayat Peminjaman Aset Ini</h3>
                <small class="text-muted">5 transaksi terakhir</small>
            </div>

            @if ($recentBorrowings->isEmpty())
            <div class="p-4 text-center text-muted small">
                <i class="bi bi-clock-history fs-2 d-block mb-2 opacity-50"></i>
                Belum pernah dipinjam.
            </div>
            @else
            <div class="list-group list-group-flush">
                @foreach ($recentBorrowings as $borrowing)
                <div class="list-group-item px-4 py-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-semibold small text-dark">{{ $borrowing->user->name }}</span>
                        <span class="badge {{ $borrowing->status->badgeClass() }} rounded-pill">
                                            {{ $borrowing->status->label() }}
                                        </span>
                    </div>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        {{ $borrowing->quantity }} unit &middot;
                        {{ $borrowing->borrow_date->format('d M Y') }} s/d {{ $borrowing->return_date->format('d M Y') }}
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
