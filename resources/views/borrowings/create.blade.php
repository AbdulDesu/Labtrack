@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')
@section('page-title', 'Ajukan Peminjaman Aset')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="mb-3">
            <a href="{{ route('borrowings.index') }}" class="text-decoration-none small text-muted">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Peminjaman
            </a>
        </div>

        <div class="card-clean p-4">
            <div class="border-bottom pb-3 mb-4">
                <h2 class="h5 fw-bold text-dark mb-1">Formulir Pengajuan Peminjaman</h2>
                <p class="text-muted small mb-0">
                    Pilih aset yang tersedia, tentukan jumlah dan jadwal pengembalian. Pengajuan akan ditinjau oleh Admin Lab.
                </p>
            </div>

            @if ($items->isEmpty())
            <div class="text-center py-4 text-muted">
                <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
                <div class="fw-semibold text-dark mb-1">Tidak ada aset yang tersedia saat ini</div>
                <p class="small mb-3">Seluruh stok aset laboratorium sedang kosong.</p>
                <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Katalog Aset
                </a>
            </div>
            @else
            <form action="{{ route('borrowings.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label for="item_id" class="form-label small fw-semibold">
                            Pilih Aset Laboratorium <span class="text-danger">*</span>
                        </label>
                        <select id="item_id"
                                name="item_id"
                                class="form-select @error('item_id') is-invalid @enderror"
                                required>
                            <option value="" data-stock="0">-- Pilih Aset yang Tersedia --</option>
                            @foreach ($items as $item)
                            <option value="{{ $item->id }}"
                                    data-stock="{{ $item->stock }}"
                                    @selected((int) old('item_id', $selectedItemId ?? 0) === $item->id)>
                            [{{ $item->code }}] {{ $item->name }} — {{ $item->category->name }} (Stok: {{ $item->stock }} unit)
                            </option>
                            @endforeach
                        </select>
                        @error('item_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="stockHint" class="form-text small text-primary d-none">
                            <i class="bi bi-info-circle me-1"></i>
                            Stok tersedia saat ini: <strong id="stockHintValue">0</strong> unit.
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="quantity" class="form-label small fw-semibold">
                            Jumlah Pinjam <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               id="quantity"
                               name="quantity"
                               min="1"
                               value="{{ old('quantity', 1) }}"
                               class="form-control @error('quantity') is-invalid @enderror"
                               required>
                        @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="borrow_date" class="form-label small fw-semibold">
                            Tanggal Pinjam <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               id="borrow_date"
                               name="borrow_date"
                               min="{{ now()->toDateString() }}"
                               value="{{ old('borrow_date', now()->toDateString()) }}"
                               class="form-control @error('borrow_date') is-invalid @enderror"
                               required>
                        @error('borrow_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="return_date" class="form-label small fw-semibold">
                            Rencana Kembali <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               id="return_date"
                               name="return_date"
                               min="{{ now()->toDateString() }}"
                               value="{{ old('return_date', now()->addDays(3)->toDateString()) }}"
                               class="form-control @error('return_date') is-invalid @enderror"
                               required>
                        @error('return_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="purpose" class="form-label small fw-semibold">
                            Keperluan Peminjaman <span class="text-danger">*</span>
                        </label>
                        <textarea id="purpose"
                                  name="purpose"
                                  rows="4"
                                  class="form-control @error('purpose') is-invalid @enderror"
                                  placeholder="Jelaskan mata kuliah, praktikum, atau proyek penelitian yang membutuhkan aset ini..."
                                  required>{{ old('purpose') }}</textarea>
                        <div class="form-text small">Minimal 10 karakter agar Admin Lab dapat memverifikasi pengajuan.</div>
                        @error('purpose')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('borrowings.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="bi bi-send me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const itemSelect = document.getElementById('item_id');
    const qtyInput = document.getElementById('quantity');
    const stockHint = document.getElementById('stockHint');
    const stockHintValue = document.getElementById('stockHintValue');

    function updateStockInfo() {
        if (!itemSelect) return;
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        const stock = parseInt(selectedOption?.getAttribute('data-stock') || '0', 10);

        if (stock > 0) {
            qtyInput.max = stock;
            stockHintValue.textContent = stock;
            stockHint.classList.remove('d-none');
        } else {
            qtyInput.removeAttribute('max');
            stockHint.classList.add('d-none');
        }
    }

    itemSelect?.addEventListener('change', updateStockInfo);
    updateStockInfo();
</script>
@endpush
