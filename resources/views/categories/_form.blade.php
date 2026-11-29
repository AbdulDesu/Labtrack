<div class="row g-3">
    <div class="col-12">
        <label for="name" class="form-label small fw-semibold">
            Nama Kategori <span class="text-danger">*</span>
        </label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $category->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Contoh: Mikrokontroler"
               required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label small fw-semibold">
            Deskripsi
        </label>
        <textarea id="description"
                  name="description"
                  rows="3"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Jelaskan kategori aset...">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>