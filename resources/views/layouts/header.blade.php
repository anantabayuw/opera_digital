<header class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <button class="toggle-btn" id="sidebarToggle" type="button" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="d-none d-md-block">
            <h6 class="mb-0 text-dark fw-bold">Monitoring Realisasi Anggaran</h6>
            <small class="text-muted">Sistem Pengendalian & Evaluasi Anggaran Opera Digital</small>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <!-- Date Badge -->
        <div class="d-none d-lg-flex align-items-center gap-2 bg-light px-3 py-1 rounded-pill text-muted small border">
            <i class="fa-regular fa-calendar text-primary"></i>
            <span>{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
        </div>

        <!-- User Dropdown -->
        <div class="dropdown user-dropdown">
            <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="text-start d-none d-sm-block">
                    <div class="fw-bold text-dark small leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="text-muted" style="font-size: 11px;">{{ Auth::user()->role_label ?? ucfirst(Auth::user()->role ?? 'Admin') }}</div>
                </div>
                <i class="fa-solid fa-chevron-down text-muted small ms-1"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 py-2" style="min-width: 200px;">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-bold text-dark">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="text-muted small">{{ Auth::user()->email ?? 'admin@opera.digital' }}</div>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
