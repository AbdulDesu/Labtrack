<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'LabTrack') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --sidebar-active: #2563eb;
            --body-bg: #f8fafc;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
        }

        .sidebar-desktop {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            height: 64px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.625rem 0.875rem;
            font-weight: 500;
            font-size: 0.925rem;
            display: flex;
            align-items: center;
            transition: all 0.15s ease;
        }

        .sidebar-link:hover {
            color: #ffffff;
            background-color: var(--sidebar-hover);
        }

        .sidebar-link.active {
            color: #ffffff;
            background-color: var(--sidebar-active);
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.35);
        }

        .main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 992px) {
            .main-wrapper {
                margin-left: var(--sidebar-width);
            }
        }

        .topbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #dbeafe;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .card-clean {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
    </style>

    @stack('styles')
</head>
<body>

<aside class="sidebar-desktop d-none d-lg-flex">
    <a href="{{ route('dashboard') }}" class="sidebar-brand d-flex align-items-center gap-2 px-4 text-decoration-none text-white">
            <span class="bg-primary rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                <i class="bi bi-cpu-fill fs-5"></i>
            </span>
        <div>
            <div class="fw-bold lh-1 fs-5">LabTrack</div>
            <small class="text-secondary" style="font-size: 0.7rem;">Inventaris & Peminjaman</small>
        </div>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
        @include('partials.sidebar-nav')
    </div>

    <div class="p-3 border-top border-secondary border-opacity-25">
        <div class="d-flex align-items-center justify-content-between px-2">
            <div class="text-truncate me-2">
                <div class="text-white small fw-semibold text-truncate">{{ auth()->user()->name }}</div>
                <div class="text-secondary" style="font-size: 0.72rem;">
                    {{ auth()->user()->isAdmin() ? 'Administrator Lab' : 'Mahasiswa / Peminjam' }}
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light border-0" title="Keluar">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<div class="offcanvas offcanvas-start text-bg-dark d-lg-none" tabindex="-1" id="mobileSidebar" style="width: 260px; background-color: var(--sidebar-bg) !important;">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                <span class="bg-primary rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-cpu-fill"></i>
                </span>
            <span class="fw-bold fs-5">LabTrack</span>
        </a>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body p-0">
        @include('partials.sidebar-nav')
    </div>
</div>

<div class="main-wrapper">
    <header class="topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka Menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h1 class="h5 fw-semibold mb-0 text-dark">@yield('page-title', 'Dashboard')</h1>
        </div>

        <div class="dropdown">
            <button class="btn btn-link text-decoration-none text-dark d-flex align-items-center gap-2 p-1 dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar-circle">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                <div class="d-none d-sm-block text-start lh-sm">
                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'text-bg-primary' : 'text-bg-secondary' }}" style="font-size: 0.65rem;">
                            {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                        </span>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                <li class="px-3 py-2 border-bottom">
                    <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">{{ auth()->user()->email }}</div>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <main class="flex-grow-1 p-3 p-lg-4">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="px-4 py-3 border-top bg-white text-muted small d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} <strong>LabTrack</strong> — Sistem Peminjaman Aset & Inventaris Lab.</span>
        <span>Laravel + PostgreSQL</span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
