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
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 py-2" style="min-width: 220px;">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-bold text-dark">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="text-muted small">{{ Auth::user()->email ?? 'admin@opera.digital' }}</div>
                </li>
                <li>
                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 text-dark" data-bs-toggle="modal" data-bs-target="#modalUbahPassword">
                        <i class="fa-solid fa-key text-warning"></i>
                        <span>Ubah Password</span>
                    </button>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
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

<!-- Modal Ubah Password -->
<div class="modal fade" id="modalUbahPassword" tabindex="-1" aria-labelledby="modalUbahPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-light border-bottom px-4 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3 bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="modalUbahPasswordLabel">Ubah Password</h6>
                        <small class="text-muted">Perbarui kata sandi akun {{ Auth::user()->name ?? 'Anda' }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('password.update') }}" method="POST" id="formUbahPassword">
                @csrf
                @method('PUT')
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Password Saat Ini <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" name="current_password" id="current_password" class="form-control" placeholder="Masukkan password saat ini" required autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('current_password', this)" title="Lihat/Sembunyikan">
                                <i class="fa-regular fa-eye text-muted"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label small fw-semibold">Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-key text-muted"></i></span>
                            <input type="password" name="password" id="new_password" class="form-control" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('new_password', this)" title="Lihat/Sembunyikan">
                                <i class="fa-regular fa-eye text-muted"></i>
                            </button>
                        </div>
                        <div class="form-text small text-muted">Gunakan minimal 6 karakter yang tidak mudah ditebak.</div>
                    </div>

                    <div class="mb-2">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-shield-halved text-muted"></i></span>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi password baru" required autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password_confirmation', this)" title="Lihat/Sembunyikan">
                                <i class="fa-regular fa-eye text-muted"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top px-4 py-3" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-check me-1"></i> Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
