@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="card-clean p-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
            <i class="bi bi-hand-thumbs-up-fill fs-4"></i>
        </div>
        <div>
            <h2 class="h5 fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h2>
            <p class="text-muted mb-0 small">
                Kamu berhasil login sebagai
                <span class="badge {{ auth()->user()->isAdmin() ? 'text-bg-primary' : 'text-bg-secondary' }}">
                        {{ auth()->user()->isAdmin() ? 'Admin Lab' : 'Mahasiswa / User' }}
                    </span>.
            </p>
        </div>
    </div>
</div>
@endsection
