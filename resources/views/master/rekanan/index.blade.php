@extends('layouts.app')

@section('title', 'Master Pihak Rekanan')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Master Pihak Rekanan</h4>
            <p class="text-muted small mb-0">Kelola direktori vendor, kontraktor, dan penyedia barang/jasa</p>
        </div>
        <button type="button" class="btn btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-plus me-1"></i> Tambah Rekanan
        </button>
    </div>

    <!-- Data Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Perusahaan / Pimpinan</th>
                            <th width="20%">NPWP & Rekening Bank</th>
                            <th width="20%">Kontak</th>
                            <th width="15%">Aktivitas</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->nama_perusahaan }}</div>
                                    @if($item->nama_pimpinan)
                                        <small class="text-muted"><i class="fa-regular fa-user me-1"></i> Pimpinan: {{ $item->nama_pimpinan }}</small>
                                    @endif
                                    @if($item->alamat)
                                        <div class="text-muted small text-truncate" style="max-width: 250px;">
                                            <i class="fa-solid fa-location-dot me-1"></i> {{ $item->alamat }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->npwp)
                                        <div class="small"><span class="text-muted">NPWP:</span> <span class="font-monospace fw-semibold">{{ $item->npwp }}</span></div>
                                    @endif
                                    @if($item->bank || $item->masterBank || $item->nomor_rekening)
                                        <div class="small">
                                            <i class="fa-solid fa-building-columns text-muted me-1"></i>
                                            <span class="text-muted">{{ $item->masterBank->nama_bank ?? $item->bank ?? 'Bank' }}:</span> 
                                            <span class="fw-semibold font-monospace">{{ $item->nomor_rekening ?? '-' }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->no_telepon)
                                        <div class="small text-dark"><i class="fa-solid fa-phone text-muted me-1"></i> {{ $item->no_telepon }}</div>
                                    @endif
                                    @if($item->email)
                                        <div class="small text-muted"><i class="fa-regular fa-envelope me-1"></i> {{ $item->email }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border me-1">
                                        {{ $item->kontraks_count }} Kontrak
                                    </span>
                                    <span class="badge bg-success-subtle text-success border">
                                        {{ $item->realisasi_anggarans_count }} Realisasi
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-warning rounded-2 me-1 btn-edit" 
                                            data-id="{{ $item->id }}"
                                            data-perusahaan="{{ $item->nama_perusahaan }}"
                                            data-pimpinan="{{ $item->nama_pimpinan }}"
                                            data-npwp="{{ $item->npwp }}"
                                            data-alamat="{{ $item->alamat }}"
                                            data-telepon="{{ $item->no_telepon }}"
                                            data-email="{{ $item->email }}"
                                            data-bank-id="{{ $item->bank_id }}"
                                            data-bank="{{ $item->masterBank->nama_bank ?? $item->bank }}"
                                            data-rekening="{{ $item->nomor_rekening }}"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('master.rekanan.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="Rekanan {{ $item->nama_perusahaan }}" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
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

<!-- Modal Tambah (Bootstrap 5 Modal) -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahLabel">
                    <i class="fa-solid fa-building-user text-primary me-2"></i> Tambah Pihak Rekanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.rekanan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="nama_perusahaan">Nama Perusahaan / Rekanan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" placeholder="Contoh: PT. Sinergi Digital Mandiri" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="nama_pimpinan">Nama Pimpinan / Direktur</label>
                            <input type="text" class="form-control" id="nama_pimpinan" name="nama_pimpinan" placeholder="Nama pimpinan rekanan">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="npwp">NPWP Perusahaan</label>
                            <input type="text" class="form-control font-monospace" id="npwp" name="npwp" placeholder="00.000.000.0-000.000">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="no_telepon">Nomor Telepon / HP</label>
                            <input type="text" class="form-control" id="no_telepon" name="no_telepon" placeholder="Contoh: 021-1234567 atau 0812...">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="email">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="contoh@rekanan.com">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="bank_id">
                                Bank Pembayaran 
                                <a href="{{ route('master.bank.index') }}" class="small text-decoration-none ms-1 text-primary" title="Kelola Master Bank" target="_blank">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Master Bank
                                </a>
                            </label>
                            <select class="form-select" id="bank_id" name="bank_id">
                                <option value="">-- Pilih Bank --</option>
                                @foreach($banks as $bankItem)
                                    <option value="{{ $bankItem->id }}">
                                        {{ $bankItem->nama_bank }} {{ $bankItem->kode_bank ? '(' . $bankItem->kode_bank . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="nomor_rekening">Nomor Rekening Bank</label>
                            <input type="text" class="form-control font-monospace" id="nomor_rekening" name="nomor_rekening" placeholder="Contoh: 123-456-7890">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="alamat">Alamat Lengkap</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Alamat kantor perusahaan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Rekanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit (Bootstrap 5 Modal) -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalEditLabel">
                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Pihak Rekanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_nama_perusahaan">Nama Perusahaan / Rekanan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama_perusahaan" name="nama_perusahaan" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_nama_pimpinan">Nama Pimpinan / Direktur</label>
                            <input type="text" class="form-control" id="edit_nama_pimpinan" name="nama_pimpinan">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_npwp">NPWP Perusahaan</label>
                            <input type="text" class="form-control font-monospace" id="edit_npwp" name="npwp">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_no_telepon">Nomor Telepon / HP</label>
                            <input type="text" class="form-control" id="edit_no_telepon" name="no_telepon">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_email">Alamat Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_bank_id">
                                Bank Pembayaran
                                <a href="{{ route('master.bank.index') }}" class="small text-decoration-none ms-1 text-primary" title="Kelola Master Bank" target="_blank">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Master Bank
                                </a>
                            </label>
                            <select class="form-select" id="edit_bank_id" name="bank_id">
                                <option value="">-- Pilih Bank --</option>
                                @foreach($banks as $bankItem)
                                    <option value="{{ $bankItem->id }}">
                                        {{ $bankItem->nama_bank }} {{ $bankItem->kode_bank ? '(' . $bankItem->kode_bank . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_nomor_rekening">Nomor Rekening Bank</label>
                            <input type="text" class="form-control font-monospace" id="edit_nomor_rekening" name="nomor_rekening">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="edit_alamat">Alamat Lengkap</label>
                            <textarea class="form-control" id="edit_alamat" name="alamat" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Rekanan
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
        $(document).on('click', '.btn-edit', function() {
            let id = $(this).data('id');
            let perusahaan = $(this).data('perusahaan');
            let pimpinan = $(this).data('pimpinan');
            let npwp = $(this).data('npwp');
            let alamat = $(this).data('alamat');
            let telepon = $(this).data('telepon');
            let email = $(this).data('email');
            let bankId = $(this).data('bank-id');
            let bankName = $(this).data('bank');
            let rekening = $(this).data('rekening');

            let actionUrl = "{{ url('master/rekanan') }}/" + id;
            $('#formEdit').attr('action', actionUrl);

            $('#edit_nama_perusahaan').val(perusahaan);
            $('#edit_nama_pimpinan').val(pimpinan);
            $('#edit_npwp').val(npwp);
            $('#edit_alamat').val(alamat);
            $('#edit_no_telepon').val(telepon);
            $('#edit_email').val(email);
            $('#edit_nomor_rekening').val(rekening);

            // Set bank dropdown value
            if (bankId) {
                $('#edit_bank_id').val(bankId);
            } else if (bankName) {
                let matched = false;
                $('#edit_bank_id option').each(function() {
                    let optText = $(this).text().trim().toLowerCase();
                    let searchName = bankName.trim().toLowerCase();
                    if (optText.startsWith(searchName) || optText.includes(searchName)) {
                        $('#edit_bank_id').val($(this).val());
                        matched = true;
                        return false;
                    }
                });
                if (!matched) $('#edit_bank_id').val('');
            } else {
                $('#edit_bank_id').val('');
            }

            $('#modalEdit').modal('show');
        });
    });
</script>
@endpush
