<div class="px-3 py-3">
    <div class="text-uppercase text-secondary fw-semibold small px-3 mb-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">
        Menu Utama
    </div>

    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="nav-link sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill me-2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            @if (Route::has('items.index'))
            <a href="{{ route('items.index') }}"
               class="nav-link sidebar-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill me-2"></i>
                <span>{{ auth()->user()->isAdmin() ? 'Data Aset Lab' : 'Katalog Aset' }}</span>
            </a>
            @else
            <span class="nav-link sidebar-link disabled opacity-50">
                    <i class="bi bi-box-seam-fill me-2"></i>
                    <span>{{ auth()->user()->isAdmin() ? 'Data Aset Lab' : 'Katalog Aset' }}</span>
                </span>
            @endif
        </li>

        <li class="nav-item">
            @if (Route::has('borrowings.index'))
            <a href="{{ route('borrowings.index') }}"
               class="nav-link sidebar-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-check-fill me-2"></i>
                <span>{{ auth()->user()->isAdmin() ? 'Kelola Peminjaman' : 'Peminjaman Saya' }}</span>
            </a>
            @else
            <span class="nav-link sidebar-link disabled opacity-50">
                    <i class="bi bi-clipboard2-check-fill me-2"></i>
                    <span>{{ auth()->user()->isAdmin() ? 'Kelola Peminjaman' : 'Peminjaman Saya' }}</span>
                </span>
            @endif
        </li>
    </ul>

    @if (auth()->user()->isAdmin())
    <div class="text-uppercase text-secondary fw-semibold small px-3 mt-4 mb-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">
        Master Data
    </div>

    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            @if (Route::has('categories.index'))
            <a href="{{ route('categories.index') }}"
               class="nav-link sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill me-2"></i>
                <span>Kategori Aset</span>
            </a>
            @else
            <span class="nav-link sidebar-link disabled opacity-50">
                        <i class="bi bi-tags-fill me-2"></i>
                        <span>Kategori Aset</span>
                    </span>
            @endif
        </li>
    </ul>
    @endif
</div>
