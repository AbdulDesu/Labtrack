@extends('layouts.app')

@section('title', $isAdmin ? 'Kelola Peminjaman' : 'Peminjaman Saya')
@section('page-title', $isAdmin ? 'Kelola Peminjaman' : 'Peminjaman Saya')

@section('content')
<!-- Header Halaman -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold text-dark mb-1">
            {{ $isAdmin ? 'Manajemen Transaksi Peminjaman' : 'Riwayat Peminjaman Saya' }}
        </h2>
        <p class="text-muted small mb-0">
            {{ $isAdmin
            ? 'Tinjau pengajuan peminjaman mahasiswa, setujui/tolak pengajuan, dan catat pengembalian aset.'
            : 'Ajukan peminjaman aset laboratorium dan pantau status persetujuannya secara langsung.' }}
        </p>
    </div>

    @can('create', \App\Models\Borrowing::class)
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary fw-semibold px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i> Ajukan Peminjaman
    </a>
    @endcan
</div>

<!-- Validasi Error dari Modal Admin (misal: alasan reject kosong) -->
@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Gagal memproses aksi:</div>
    <ul class="mb-0 small">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@endif

<!-- Filter Status Pills -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('borrowings.index') }}"
       class="btn btn-sm rounded-pill px-3 fw-medium {{ $statusFilter === null ? 'btn-dark' : 'btn-white bg-white border text-muted' }}">
        Semua Status
    </a>
    @foreach ($statuses as $status)
    <a href="{{ route('borrowings.index', ['status' => $status->value]) }}"
       class="btn btn-sm rounded-pill px-3 fw-medium {{ $statusFilter === $status ? 'btn-primary' : 'btn-white bg-white border text-muted' }}">
        {{ $status->label() }}
    </a>
    @endforeach
</div>

<!-- Tabel Transaksi Peminjaman -->
<div class="card-clean overflow-hidden">
    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
        <div class="small text-muted">
            Menampilkan <strong>{{ $borrowings->firstItem() ?? 0 }}–{{ $borrowings->lastItem() ?? 0 }}</strong>
            dari <strong>{{ $borrowings->total() }}</strong> transaksi
        </div>
    </div>

    @if ($borrowings->isEmpty())
    <div class="p-5 text-center text-muted">
        <i class="bi bi-clipboard2-x fs-1 d-block mb-2 opacity-50"></i>
        <div class="fw-semibold text-dark mb-1">Belum ada data transaksi peminjaman</div>
        <p class="small mb-3">
            {{ $statusFilter
            ? 'Tidak ada transaksi dengan status "' . $statusFilter->label() . '".'
            : ($isAdmin ? 'Pengajuan peminjaman dari mahasiswa akan muncul di sini.' : 'Anda belum pernah mengajukan peminjaman aset lab.') }}
        </p>
        @if ($statusFilter)
        <a href="{{ route('borrowings.index') }}" class="btn btn-sm btn-outline-primary">
            Tampilkan Semua Status
        </a>
        @elseif (! $isAdmin)
        <a href="{{ route('borrowings.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Peminjaman Sekarang
        </a>
        @endif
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
                <th>Jadwal</th>
                <th class="text-center">Status</th>
                <th class="pe-4 text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($borrowings as $borrowing)
            <tr>
                @if ($isAdmin)
                <td class="ps-4">
                    <div class="fw-semibold small text-dark">{{ $borrowing->user->name }}</div>
                    <div class="text-muted" style="font-size: 0.76rem;">{{ $borrowing->user->email }}</div>
                </td>
                @endif

                <td class="{{ $isAdmin ? '' : 'ps-4' }}">
                    <a href="{{ route('borrowings.show', $borrowing) }}" class="fw-semibold small text-dark text-decoration-none">
                        {{ $borrowing->item->name }}
                    </a>
                    <div class="text-muted" style="font-size: 0.76rem;">
                        <code>{{ $borrowing->item->code }}</code>
                        @if ($isAdmin && $borrowing->isPending())
                        &middot;
                        <span class="{{ $borrowing->item->stock < $borrowing->quantity ? 'text-danger fw-semibold' : 'text-success' }}">
                                                Stok tersedia: {{ $borrowing->item->stock }}
                                            </span>
                        @endif
                    </div>
                </td>

                <td class="text-center">
                    <span class="badge text-bg-light border fw-semibold">{{ $borrowing->quantity }} unit</span>
                </td>

                <td class="small text-muted">
                    <div>{{ $borrowing->borrow_date->format('d M Y') }} &rarr; {{ $borrowing->return_date->format('d M Y') }}</div>
                    @if ($borrowing->returned_at)
                    <div class="text-success" style="font-size: 0.75rem;">
                        <i class="bi bi-check2-circle me-1"></i>Kembali: {{ $borrowing->returned_at->format('d M Y, H:i') }}
                    </div>
                    @endif
                </td>

                <td class="text-center">
                                    <span class="badge {{ $borrowing->status->badgeClass() }} rounded-pill px-3 py-2">
                                        {{ $borrowing->status->label() }}
                                    </span>
                </td>

                <td class="pe-4 text-end">
                    <div class="d-inline-flex flex-wrap justify-content-end align-items-center gap-1">
                        <a href="{{ route('borrowings.show', $borrowing) }}"
                           class="btn btn-sm btn-outline-secondary"
                           title="Lihat Detail">
                            <i class="bi bi-eye"></i>
                        </a>

                        @can('approve', $borrowing)
                        <button type="button"
                                class="btn btn-sm btn-success fw-medium"
                                data-bs-toggle="modal"
                                data-bs-target="#adminActionModal"
                                data-action-type="approve"
                                data-action-url="{{ route('borrowings.approve', $borrowing) }}"
                                data-item-name="{{ $borrowing->item->name }}"
                                data-borrower-name="{{ $borrowing->user->name }}"
                                data-quantity="{{ $borrowing->quantity }}">
                            <i class="bi bi-check-lg me-1"></i> Approve
                        </button>
                        @endcan

                        @can('reject', $borrowing)
                        <button type="button"
                                class="btn btn-sm btn-outline-danger fw-medium"
                                data-bs-toggle="modal"
                                data-bs-target="#adminActionModal"
                                data-action-type="reject"
                                data-action-url="{{ route('borrowings.reject', $borrowing) }}"
                                data-item-name="{{ $borrowing->item->name }}"
                                data-borrower-name="{{ $borrowing->user->name }}"
                                data-quantity="{{ $borrowing->quantity }}">
                            <i class="bi bi-x-lg me-1"></i> Reject
                        </button>
                        @endcan

                        @can('markReturned', $borrowing)
                        <button type="button"
                                class="btn btn-sm btn-primary fw-medium"
                                data-bs-toggle="modal"
                                data-bs-target="#adminActionModal"
                                data-action-type="return"
                                data-action-url="{{ route('borrowings.return', $borrowing) }}"
                                data-item-name="{{ $borrowing->item->name }}"
                                data-borrower-name="{{ $borrowing->user->name }}"
                                data-quantity="{{ $borrowing->quantity }}">
                            <i class="bi bi-box-arrow-in-left me-1"></i> Mark as Returned
                        </button>
                        @endcan

                        @can('delete', $borrowing)
                        <form action="{{ route('borrowings.destroy', $borrowing) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Batalkan pengajuan peminjaman {{ addslashes($borrowing->item->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger fw-medium">
                                <i class="bi bi-trash me-1"></i> Batalkan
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

    @if ($borrowings->hasPages())
    <div class="px-4 py-3 border-top bg-light bg-opacity-50">
        {{ $borrowings->links() }}
    </div>
    @endif
    @endif
</div>

<!-- Modal Reusable untuk Aksi Admin (Approve / Reject / Mark as Returned) -->
@if ($isAdmin)
<div class="modal fade" id="adminActionModal" tabindex="-1" aria-labelledby="adminActionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="adminActionForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            @method('PATCH')

            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="adminActionModalLabel">Konfirmasi Aksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <p id="adminActionSummary" class="small text-dark mb-2"></p>
                <div id="adminActionStockInfo" class="alert small py-2 px-3 mb-3"></div>

                <div>
                    <label for="modal_admin_note" id="adminNoteLabel" class="form-label small fw-semibold">
                        Catatan Admin
                    </label>
                    <textarea id="modal_admin_note"
                              name="admin_note"
                              rows="3"
                              class="form-control"
                              placeholder="Tambahkan catatan (opsional)..."></textarea>
                </div>
            </div>

            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" id="adminActionSubmitBtn" class="btn btn-primary fw-semibold">
                    Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if ($isAdmin)
<script>
    const adminModal = document.getElementById('adminActionModal');
    adminModal?.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const type = button.getAttribute('data-action-type');
        const url = button.getAttribute('data-action-url');
        const itemName = button.getAttribute('data-item-name');
        const borrowerName = button.getAttribute('data-borrower-name');
        const qty = button.getAttribute('data-quantity');

        const form = document.getElementById('adminActionForm');
        const title = document.getElementById('adminActionModalLabel');
        const summary = document.getElementById('adminActionSummary');
        const stockInfo = document.getElementById('adminActionStockInfo');
        const noteLabel = document.getElementById('adminNoteLabel');
        const noteInput = document.getElementById('modal_admin_note');
        const submitBtn = document.getElementById('adminActionSubmitBtn');

        form.action = url;
        noteInput.value = '';

        if (type === 'approve') {
            title.textContent = 'Setujui Peminjaman';
            summary.innerHTML = `Setujui peminjaman <strong>${itemName}</strong> (${qty} unit) oleh <strong>${borrowerName}</strong>?`;
            stockInfo.className = 'alert alert-info small py-2 px-3 mb-3';
            stockInfo.innerHTML = `<i class="bi bi-info-circle me-1"></i> Stok aset akan <strong>berkurang otomatis ${qty} unit</strong> di dalam transaksi database.`;
            noteLabel.innerHTML = 'Catatan Admin <span class="text-muted fw-normal">(opsional)</span>';
            noteInput.required = false;
            noteInput.placeholder = 'Contoh: Harap kembalikan bersama adaptor dan kabel USB.';
            submitBtn.className = 'btn btn-success fw-semibold';
            submitBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Setujui Sekarang';
        } else if (type === 'reject') {
            title.textContent = 'Tolak Pengajuan Peminjaman';
            summary.innerHTML = `Tolak pengajuan <strong>${itemName}</strong> (${qty} unit) oleh <strong>${borrowerName}</strong>?`;
            stockInfo.className = 'alert alert-warning small py-2 px-3 mb-3';
            stockInfo.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i> Stok aset <strong>tidak akan berubah</strong>.`;
            noteLabel.innerHTML = 'Alasan Penolakan <span class="text-danger">*</span>';
            noteInput.required = true;
            noteInput.placeholder = 'Tuliskan alasan penolakan (minimal 5 karakter)...';
            submitBtn.className = 'btn btn-danger fw-semibold';
            submitBtn.innerHTML = '<i class="bi bi-x-lg me-1"></i> Tolak Pengajuan';
        } else if (type === 'return') {
            title.textContent = 'Catat Pengembalian Aset';
            summary.innerHTML = `Tandai <strong>${itemName}</strong> (${qty} unit) dari <strong>${borrowerName}</strong> telah dikembalikan?`;
            stockInfo.className = 'alert alert-success small py-2 px-3 mb-3';
            stockInfo.innerHTML = `<i class="bi bi-arrow-counterclockwise me-1"></i> Stok aset akan <strong>bertambah kembali ${qty} unit</strong> dan waktu kembali dicatat otomatis.`;
            noteLabel.innerHTML = 'Catatan Kondisi Barang <span class="text-muted fw-normal">(opsional)</span>';
            noteInput.required = false;
            noteInput.placeholder = 'Contoh: Barang kembali lengkap dan berfungsi normal.';
            submitBtn.className = 'btn btn-primary fw-semibold';
            submitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Tandai Sudah Kembali';
        }
    });
</script>
@endif
@endpush
