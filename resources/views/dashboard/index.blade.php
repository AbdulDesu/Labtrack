@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold text-dark mb-1">Selamat datang, {{ auth()->user()->name }}!</h2>
        <p class="text-muted small mb-0">
            @if ($isAdmin)
            Pantau ketersediaan aset laboratorium dan kelola pengajuan peminjaman mahasiswa.
            @else
            Cek ketersediaan alat laboratorium dan pantau status pengajuan peminjaman Anda.
            @endif
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if ($isAdmin)
        @if (Route::has('items.create'))
        <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Aset
        </a>
        @endif
        @if (Route::has('borrowings.index'))
        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-semibold bg-white">
            <i class="bi bi-clipboard2-check me-1"></i> Kelola Peminjaman
        </a>
        @endif
        @else
        @if (Route::has('borrowings.create'))
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Peminjaman
        </a>
        @endif
        @if (Route::has('items.index'))
        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-semibold bg-white">
            <i class="bi bi-box-seam me-1"></i> Lihat Katalog
        </a>
        @endif
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-clean p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted small fw-medium mb-1">Total Aset</div>
                    <div class="h3 fw-bold text-dark mb-1">{{ number_format($totalAssets) }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Jenis barang terdaftar</div>
                </div>
                <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-box-seam-fill fs-4"></i>
                    </span>
            </div>
        </div>
    </div>


    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-clean p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted small fw-medium mb-1">Stok Tersedia</div>
                    <div class="h3 fw-bold text-dark mb-1">{{ number_format($totalAvailableStock) }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Total unit siap pinjam</div>
                </div>
                <span class="rounded-3 bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-check2-square fs-4"></i>
                    </span>
            </div>
        </div>
    </div>


    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-clean p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted small fw-medium mb-1">Sedang Dipinjam</div>
                    <div class="h3 fw-bold text-dark mb-1">{{ number_format($activeBorrowingsCount) }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        {{ $isAdmin ? 'Transaksi aktif saat ini' : 'Pinjaman aktif Anda' }}
                    </div>
                </div>
                <span class="rounded-3 bg-info bg-opacity-10 text-info d-inline-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-arrow-left-right fs-4"></i>
                    </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-clean p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-muted small fw-medium mb-1">Menunggu Persetujuan</div>
                    <div class="h3 fw-bold text-dark mb-1">{{ number_format($pendingBorrowingsCount) }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        {{ $isAdmin ? 'Perlu tinjauan admin' : 'Menunggu konfirmasi admin' }}
                    </div>
                </div>
                <span class="rounded-3 bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="{{ $isAdmin ? 'col-12 col-xl-8' : 'col-12' }}">
        <div class="card-clean overflow-hidden h-100">
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                <div>
                    <h3 class="h6 fw-bold text-dark mb-0">
                        {{ $isAdmin ? '5 Transaksi Peminjaman Terbaru' : '5 Riwayat Peminjaman Terbaru Anda' }}
                    </h3>
                    <small class="text-muted">Ringkasan aktivitas peminjaman terkini</small>
                </div>
                @if (Route::has('borrowings.index'))
                <a href="{{ route('borrowings.index') }}" class="btn btn-sm btn-light border text-primary fw-medium">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
                @endif
            </div>

            @if ($recentBorrowings->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                <div class="fw-medium">Belum ada data peminjaman</div>
                <small>Transaksi peminjaman terbaru akan muncul di sini.</small>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr class="small text-uppercase text-muted" style="font-size: 0.74rem;">
                        @if ($isAdmin)
                        <th class="ps-4">Peminjam</th>
                        @endif
                        <th class="{{ $isAdmin ? '' : 'ps-4' }}">Aset</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tgl Pinjam / Kembali</th>
                        <th class="pe-4 text-end">Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($recentBorrowings as $borrowing)
                    <tr>
                        @if ($isAdmin)
                        <td class="ps-4">
                            <div class="fw-semibold small text-dark">{{ $borrowing->user->name }}</div>
                            <div class="text-muted" style="font-size: 0.76rem;">{{ $borrowing->user->email }}</div>
                        </td>
                        @endif
                        <td class="{{ $isAdmin ? '' : 'ps-4' }}">
                            <div class="fw-semibold small text-dark">{{ $borrowing->item->name }}</div>
                            <div class="text-muted" style="font-size: 0.76rem;">
                                <code>{{ $borrowing->item->code }}</code> &middot; {{ $borrowing->item->category->name }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge text-bg-light border">{{ $borrowing->quantity }} unit</span>
                        </td>
                        <td class="small text-muted">
                            <div>{{ $borrowing->borrow_date->format('d M Y') }}</div>
                            <div style="font-size: 0.76rem;">s/d {{ $borrowing->return_date->format('d M Y') }}</div>
                        </td>
                        <td class="pe-4 text-end">
                                            <span class="badge {{ $borrowing->status->badgeClass() }} rounded-pill px-3 py-2">
                                                {{ $borrowing->status->label() }}
                                            </span>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    @if ($isAdmin)
    <div class="col-12 col-xl-4">
        <div class="card-clean overflow-hidden h-100">
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                <div>
                    <h3 class="h6 fw-bold text-dark mb-0">Perhatian Stok Aset</h3>
                    <small class="text-muted">Barang dengan stok &le; {{ \App\Models\Item::LOW_STOCK_THRESHOLD }} unit</small>
                </div>
                <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
            </div>

            @if ($lowStockItems->isEmpty())
            <div class="p-4 text-center text-muted">
                <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
                <div class="small fw-medium">Semua stok aset dalam kondisi aman.</div>
            </div>
            @else
            <div class="list-group list-group-flush">
                @foreach ($lowStockItems as $item)
                <div class="list-group-item px-4 py-3 d-flex align-items-center justify-content-between gap-2">
                    <div class="text-truncate">
                        <div class="fw-semibold small text-dark text-truncate">{{ $item->name }}</div>
                        <div class="text-muted" style="font-size: 0.76rem;">
                            <code>{{ $item->code }}</code> &middot; {{ $item->category->name }}
                        </div>
                    </div>
                    <span class="badge {{ $item->stockBadgeClass() }} rounded-pill flex-shrink-0">
                                        {{ $item->stock }} unit ({{ $item->stockStatusLabel() }})
                                    </span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
