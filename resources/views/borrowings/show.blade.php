@extends('layouts.app')

@section('title', 'Detail Peminjaman #' . $borrowing->id)
@section('page-title', 'Detail Transaksi Peminjaman')

@section('content')
<div class="mb-3">
    <a href="{{ route('borrowings.index') }}" class="text-decoration-none small text-muted">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Peminjaman
    </a>
</div>

@if ($errors->any())
<div class="alert alert-danger border-0 shadow-sm mb-4">
    <ul class="mb-0 small">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card-clean p-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 pb-3 mb-4 border-bottom">
                <div>
                    <div class="text-muted small mb-1">ID Transaksi #{{ str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <h2 class="h4 fw-bold text-dark mb-1">{{ $borrowing->item->name }}</h2>
                    <div class="small text-muted">
                        <code>{{ $borrowing->item->code }}</code> &middot; {{ $borrowing->item->category->name }}
                        @if ($borrowing->item->location)
                        &middot; <i class="bi bi-geo-alt"></i> {{ $borrowing->item->location }}
                        @endif
                    </div>
                </div>

                <span class="badge {{ $borrowing->status->badgeClass() }} rounded-pill px-3 py-2 fs-6">
                        {{ $borrowing->status->label() }}
                    </span>
            </div>

            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted fw-medium mb-3">Nama Peminjam</dt>
                <dd class="col-sm-8 text-dark mb-3">
                    <div class="fw-semibold">{{ $borrowing->user->name }}</div>
                    <div class="text-muted">{{ $borrowing->user->email }}</div>
                </dd>

                <dt class="col-sm-4 text-muted fw-medium mb-3">Jumlah Dipinjam</dt>
                <dd class="col-sm-8 text-dark mb-3">
                    <span class="badge text-bg-light border fw-semibold">{{ $borrowing->quantity }} unit</span>
                    @if (auth()->user()->isAdmin())
                    <span class="text-muted ms-2">(Stok saat ini di lab: <strong>{{ $borrowing->item->stock }}</strong> unit)</span>
                    @endif
                </dd>

                <dt class="col-sm-4 text-muted fw-medium mb-3">Tanggal Pinjam</dt>
                <dd class="col-sm-8 text-dark mb-3">{{ $borrowing->borrow_date->format('d M Y') }}</dd>

                <dt class="col-sm-4 text-muted fw-medium mb-3">Rencana Kembali</dt>
                <dd class="col-sm-8 text-dark mb-3">{{ $borrowing->return_date->format('d M Y') }}</dd>

                <dt class="col-sm-4 text-muted fw-medium mb-3">Waktu Pengembalian Aktual</dt>
                <dd class="col-sm-8 mb-3">
                    @if ($borrowing->returned_at)
                    <span class="text-success fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                {{ $borrowing->returned_at->format('d M Y, H:i') }}
                            </span>
                    @else
                    <span class="text-muted">Belum dikembalikan</span>
                    @endif
                </dd>

                <dt class="col-sm-4 text-muted fw-medium mb-3">Keperluan</dt>
                <dd class="col-sm-8 text-dark mb-3">{{ $borrowing->purpose }}</dd>

                <dt class="col-sm-4 text-muted fw-medium mb-0">Catatan Admin Lab</dt>
                <dd class="col-sm-8 mb-0">
                    @if ($borrowing->admin_note)
                    <div class="bg-light border rounded-3 p-3 text-dark">
                        {{ $borrowing->admin_note }}
                    </div>
                    @else
                    <span class="text-muted">Belum ada catatan dari Admin.</span>
                    @endif
                </dd>
            </dl>

            @can('delete', $borrowing)
            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                <form action="{{ route('borrowings.destroy', $borrowing) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pengajuan peminjaman ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger fw-medium">
                        <i class="bi bi-trash me-1"></i> Batalkan Pengajuan
                    </button>
                </form>
            </div>
            @endcan
        </div>
    </div>

    @if (auth()->user()->isAdmin())
    <div class="col-12 col-lg-4">
        <div class="card-clean p-4">
            <h3 class="h6 fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="bi bi-shield-check text-primary me-1"></i> Tindak Lanjut Admin
            </h3>

            @if ($borrowing->isPending())
            <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" class="mb-4">
                @csrf
                @method('PATCH')

                <div class="mb-2">
                    <label for="approve_note" class="form-label small fw-semibold">Catatan Persetujuan (opsional)</label>
                    <textarea id="approve_note"
                              name="admin_note"
                              rows="2"
                              class="form-control form-control-sm"
                              placeholder="Misal: Harap jaga kelengkapan alat..."></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Approve (Potong Stok {{ $borrowing->quantity }})
                </button>
            </form>

            <hr class="my-3">

            <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-2">
                    <label for="reject_note" class="form-label small fw-semibold text-danger">
                        Alasan Penolakan <span class="text-danger">*</span>
                    </label>
                    <textarea id="reject_note"
                              name="admin_note"
                              rows="2"
                              class="form-control form-control-sm"
                              placeholder="Wajib diisi jika menolak pengajuan..."
                              required></textarea>
                </div>
                <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
                    <i class="bi bi-x-lg me-1"></i> Reject Pengajuan
                </button>
            </form>
            @elseif ($borrowing->isApproved())
            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="alert alert-info small py-2 px-3 mb-3">
                    Menandai selesai akan menambah stok <strong>{{ $borrowing->item->name }}</strong> sebanyak <strong>+{{ $borrowing->quantity }} unit</strong>.
                </div>

                <div class="mb-3">
                    <label for="return_note" class="form-label small fw-semibold">Catatan Kondisi Pengembalian</label>
                    <textarea id="return_note"
                              name="admin_note"
                              rows="2"
                              class="form-control form-control-sm"
                              placeholder="Contoh: Lengkap dan berfungsi baik..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-box-arrow-in-left me-1"></i> Mark as Returned (+{{ $borrowing->quantity }} Stok)
                </button>
            </form>
            @else
            <div class="text-muted small text-center py-3">
                <i class="bi bi-check2-all fs-2 d-block mb-2 text-success"></i>
                Transaksi ini sudah selesai diproses dengan status
                <strong>{{ $borrowing->status->label() }}</strong>.
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
