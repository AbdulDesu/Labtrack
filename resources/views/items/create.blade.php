@extends('layouts.app')

@section('title', 'Tambah Aset')
@section('page-title', 'Tambah Aset Lab')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="mb-3">
            <a href="{{ route('items.index') }}" class="text-decoration-none small text-muted">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Aset
            </a>
        </div>

        <div class="card-clean p-4">
            <div class="border-bottom pb-3 mb-4">
                <h2 class="h5 fw-bold text-dark mb-1">Tambah Data Aset Baru</h2>
                <p class="text-muted small mb-0">Isi detail inventaris barang laboratorium dengan lengkap.</p>
            </div>

            <form action="{{ route('items.store') }}" method="POST" novalidate>
                @csrf

                @include('items._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('items.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Aset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
