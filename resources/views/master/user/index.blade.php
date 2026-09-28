@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Manajemen Pengguna</h4>
            <p class="text-muted small mb-0">Kelola akun pengguna sistem dan hak akses (Administrator & Operator)</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('master.mapping-rekening.index', ['tab' => 'operator']) }}" class="btn btn-outline-info text-dark fw-semibold">
                <i class="fa-solid fa-network-wired me-1"></i> Mapping Operator
            </a>
            <button type="button" class="btn btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fa-solid fa-user-plus me-1"></i> Tambah Pengguna
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary-subtle text-primary" style="width: 52px; height: 52px; font-size: 22px;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Pengguna</div>
                        <h4 class="fw-bold text-dark mb-0">{{ $totalUsers }} <span class="fs-6 fw-normal text-muted">Akun</span></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-danger-subtle text-danger" style="width: 52px; height: 52px; font-size: 22px;">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Administrator</div>
                        <h4 class="fw-bold text-danger mb-0">{{ $totalAdmin }} <span class="fs-6 fw-normal text-muted">Akun</span></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-info-subtle text-info" style="width: 52px; height: 52px; font-size: 22px;">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Operator</div>
                        <h4 class="fw-bold text-info mb-0">{{ $totalOperator }} <span class="fs-6 fw-normal text-muted">Akun</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="30%">Pengguna</th>
                            <th width="15%">Role Akses</th>
                            <th width="20%" class="text-center">Rekening Belanja</th>
                            <th width="18%">Terdaftar Pada</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm {{ $item->role === 'admin' ? 'bg-danger text-white' : 'bg-primary text-white' }}" style="width: 40px; height: 40px; font-size: 15px;">
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                                {{ $item->name }}
                                                @if(Auth::id() === $item->id)
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">Anda</span>
                                                @endif
                                            </div>
                                            <div class="text-muted small">
                                                <i class="fa-regular fa-envelope me-1"></i> {{ $item->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($item->role === 'admin')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill fw-semibold">
                                            <i class="fa-solid fa-shield-halved me-1"></i> Administrator
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill fw-semibold">
                                            <i class="fa-solid fa-user-gear me-1"></i> Operator
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->role === 'operator')
                                        <a href="{{ route('master.mapping-rekening.index', ['tab' => 'operator']) }}" class="text-decoration-none">
                                            @if(($item->rekening_belanjas_count ?? 0) > 0)
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 rounded-pill fw-semibold">
                                                    <i class="fa-solid fa-receipt me-1"></i> {{ $item->rekening_belanjas_count }} Rekening
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-muted border px-2 py-1 rounded-pill">
                                                    Belum Diatur
                                                </span>
                                            @endif
                                        </a>
                                    @else
                                        <span class="badge bg-light text-muted border px-2 py-1 rounded-pill small">
                                            Akses Semua
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark small fw-medium">
                                        <i class="fa-regular fa-calendar-check text-muted me-1"></i>
                                        {{ $item->created_at ? $item->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') : '-' }} WIB
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        @if($item->role === 'operator')
                                            <a href="{{ route('master.mapping-rekening.index', ['tab' => 'operator']) }}" class="btn btn-outline-info rounded-2 me-1" title="Atur Mapping Rekening">
                                                <i class="fa-solid fa-list-check"></i>
                                            </a>
                                        @endif
                                        <button type="button" class="btn btn-outline-warning rounded-2 me-1 btn-edit" 
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->name }}"
                                            data-email="{{ $item->email }}"
                                            data-role="{{ $item->role }}"
                                            title="Edit Pengguna">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        @if(Auth::id() !== $item->id)
                                            <form action="{{ route('master.user.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="Pengguna {{ $item->name }}" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-outline-secondary rounded-2 disabled opacity-50" title="Tidak dapat menghapus akun sendiri" disabled>
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark" id="modalTambahLabel">
                    <i class="fa-solid fa-user-plus text-primary me-2"></i> Tambah Pengguna Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.user.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-dark">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: budi@opera.digital" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold text-dark">Role / Hak Akses <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="" disabled selected>-- Pilih Role Pengguna --</option>
                            <option value="admin">Administrator (Akses Penuh)</option>
                            <option value="operator">Operator (Transaksi & Operasional)</option>
                        </select>
                        <div class="form-text small">Admin dapat mengelola seluruh data termasuk manajemen user. Operator untuk operasional data.</div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold text-dark">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold text-dark">Konfirmasi Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="6" placeholder="Ulangi password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_confirmation">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark" id="modalEditLabel">
                    <i class="fa-solid fa-user-pen text-warning me-2"></i> Edit Pengguna
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_email" class="form-label fw-semibold text-dark">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_role" class="form-label fw-semibold text-dark">Role / Hak Akses <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="admin">Administrator (Akses Penuh)</option>
                            <option value="operator">Operator (Transaksi & Operasional)</option>
                        </select>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-2">
                        <div class="fw-semibold text-dark small mb-2">
                            <i class="fa-solid fa-key text-primary me-1"></i> Ubah Password (Opsional)
                        </div>
                        <div class="text-muted small mb-3">Kosongkan kolom di bawah jika tidak ingin mengubah password akun ini.</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="edit_password" class="form-label small fw-semibold text-dark">Password Baru</label>
                                <div class="input-group input-group-sm">
                                    <input type="password" class="form-control" id="edit_password" name="password" minlength="6" placeholder="Min. 6 karakter">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#edit_password">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_password_confirmation" class="form-label small fw-semibold text-dark">Konfirmasi Password Baru</label>
                                <div class="input-group input-group-sm">
                                    <input type="password" class="form-control" id="edit_password_confirmation" name="password_confirmation" minlength="6" placeholder="Ulangi password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#edit_password_confirmation">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Edit User Modal Click (Event delegation for DataTables pagination)
        $(document).on('click', '.btn-edit', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let email = $(this).data('email');
            let role = $(this).data('role');

            let actionUrl = "{{ url('master/user') }}/" + id;
            $('#formEdit').attr('action', actionUrl);

            $('#edit_name').val(name);
            $('#edit_email').val(email);
            $('#edit_role').val(role);
            $('#edit_password').val('');
            $('#edit_password_confirmation').val('');

            $('#modalEdit').modal('show');
        });

        // Toggle Password Visibility
        $(document).on('click', '.toggle-password', function() {
            let targetSelector = $(this).data('target');
            let targetInput = $(targetSelector);
            let icon = $(this).find('i');

            if (targetInput.attr('type') === 'password') {
                targetInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                targetInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    });
</script>
@endpush
