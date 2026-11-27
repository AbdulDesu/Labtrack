<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="code" class="form-label small fw-semibold">
            Kode Aset <span class="text-danger">*</span>
        </label>
        <input type="text"
               id="code"
               name="code"
               value="{{ old('code', $item->code ?? '') }}"
               class="form-control @error('code') is-invalid @enderror"
               placeholder="Contoh: IOT-003"
               required>
        @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-8">
        <label for="category_id" class="form-label small fw-semibold">
            Kategori <span class="text-danger">*</span>
        </label>
        <select id="category_id"
                name="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
                required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                    @selected((int) old('category_id', $item->category_id ?? 0) === $category->id)>
            {{ $category->name }}
            </option>
            @endforeach
        </select>
        @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="name" class="form-label small fw-semibold">
            Nama Aset <span class="text-danger">*</span>
        </label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $item->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Contoh: Raspberry Pi 5 8GB Starter Kit"
               required>
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="stock" class="form-label small fw-semibold">
            Jumlah Stok Tersedia <span class="text-danger">*</span>
        </label>
        <input type="number"
               id="stock"
               name="stock"
               min="0"
               value="{{ old('stock', $item->stock ?? 0) }}"
               class="form-control @error('stock') is-invalid @enderror"
               required>
        <div class="form-text small">
            Stok &le; {{ \App\Models\Item::LOW_STOCK_THRESHOLD }} otomatis ditandai <strong>Menipis</strong>, stok 0 ditandai <strong>Habis</strong>.
        </div>
        @error('stock')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="location" class="form-label small fw-semibold">
            Lokasi Penyimpanan
        </label>
        <input type="text"
               id="location"
               name="location"
               value="{{ old('location', $item->location ?? '') }}"
               class="form-control @error('location') is-invalid @enderror"
               placeholder="Contoh: Rak A-3 / Lemari Lab 2">
        @error('location')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label small fw-semibold">
            Deskripsi / Spesifikasi
        </label>
        <textarea id="description"
                  name="description"
                  rows="3"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Kelengkapan kabel, kondisi fisik, atau catatan penggunaan alat...">{{ old('description', $item->description ?? '') }}</textarea>
        @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
