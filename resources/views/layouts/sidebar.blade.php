<aside class="sidebar-wrapper" id="sidebar">
    <!-- Brand -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-icon">
            <i class="fa-solid fa-chart-pie"></i>
        </div>
        <div class="brand-text">
            <h5>Opera Digital</h5>
            <span>Monitoring Anggaran</span>
        </div>
    </a>

    <!-- Menu Navigation -->
    <div class="sidebar-menu">
        <!-- Main Section -->
        <div class="sidebar-heading">Utama</div>
        <div class="nav-item-custom">
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Master Section -->
        <div class="sidebar-heading mt-3">Master Data</div>
        @if(Auth::user() && Auth::user()->isAdmin())
        <div class="nav-item-custom">
            <a href="{{ route('master.profil.index') }}" class="nav-link-custom {{ request()->routeIs('master.profil.*') ? 'active' : '' }}">
                <i class="fa-solid fa-landmark"></i>
                <span>Profil Instansi</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('master.kategori-rekening.index') }}" class="nav-link-custom {{ request()->routeIs('master.kategori-rekening.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i>
                <span>Kategori Rekening</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('master.rekening-belanja.index') }}" class="nav-link-custom {{ request()->routeIs('master.rekening-belanja.*') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt"></i>
                <span>Rekening Belanja</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('master.pagu-anggaran.index') }}" class="nav-link-custom {{ request()->routeIs('master.pagu-anggaran.*') ? 'active' : '' }}">
                <i class="fa-solid fa-coins"></i>
                <span>PAGU Anggaran</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('master.pptk.index') }}" class="nav-link-custom {{ request()->routeIs('master.pptk.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-tie"></i>
                <span>PPTK</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('master.mapping-rekening.index') }}" class="nav-link-custom {{ request()->routeIs('master.mapping-rekening.*') ? 'active' : '' }}">
                <i class="fa-solid fa-network-wired"></i>
                <span>Mapping Rekening</span>
            </a>
        </div>
        @endif
        <div class="nav-item-custom">
            <a href="{{ route('master.bank.index') }}" class="nav-link-custom {{ request()->routeIs('master.bank.*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-columns"></i>
                <span>Master Bank</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('master.rekanan.index') }}" class="nav-link-custom {{ request()->routeIs('master.rekanan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-user"></i>
                <span>Pihak Rekanan</span>
            </a>
        </div>
        @if(Auth::user() && Auth::user()->isAdmin())
        <div class="nav-item-custom">
            <a href="{{ route('master.user.index') }}" class="nav-link-custom {{ request()->routeIs('master.user.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-gear"></i>
                <span>Manajemen User</span>
            </a>
        </div>
        @endif

        <!-- Transaksi Section -->
        <div class="sidebar-heading mt-3">Transaksi</div>
        @if(Auth::user() && Auth::user()->isAdmin())
        <div class="nav-item-custom">
            <a href="{{ route('transaksi.pergeseran-pagu.index') }}" class="nav-link-custom {{ request()->routeIs('transaksi.pergeseran-pagu.*') ? 'active' : '' }}">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
                <span>Pergeseran PAGU</span>
            </a>
        </div>
        @endif

        <div class="nav-item-custom">
            <a href="{{ route('transaksi.kontrak.index') }}" class="nav-link-custom {{ request()->routeIs('transaksi.kontrak.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-contract"></i>
                <span>Belanja Barang/Jasa</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('transaksi.realisasi.index') }}" class="nav-link-custom {{ request()->routeIs('transaksi.realisasi.*') ? 'active' : '' }}">
                <i class="fa-solid fa-money-bill-transfer"></i>
                <span>Realisasi Anggaran</span>
            </a>
        </div>
        

        <!-- Laporan Section -->
        <div class="sidebar-heading mt-3">Laporan & Rekapitulasi</div>
        <div class="nav-item-custom">
            <a href="{{ route('laporan.index') }}" class="nav-link-custom {{ request()->routeIs('laporan.index') ? 'active' : '' }}">
                <i class="fa-solid fa-folder-tree"></i>
                <span>Pusat Laporan</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('laporan.pergeseran-pagu') }}" class="nav-link-custom {{ request()->routeIs('laporan.pergeseran-pagu*') ? 'active' : '' }}">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
                <span>Pergeseran PAGU</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('laporan.realisasi-anggaran') }}" class="nav-link-custom {{ request()->routeIs('laporan.realisasi-anggaran*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Realisasi & Sisa</span>
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('laporan.kontrak') }}" class="nav-link-custom {{ request()->routeIs('laporan.kontrak*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-signature"></i>
                <span>Status Kontrak</span>
            </a>
        </div>

    </div>
</aside>
