@extends('layouts.app')

@section('title', 'Master Bank')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Master Bank</h4>
            <p class="text-muted small mb-0">Kelola direktori lembaga perbankan untuk pembayaran dan transaksi rekanan</p>
        </div>
        <button type="button" class="btn btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-plus me-1"></i> Tambah Bank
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
                            <th width="15%">Kode Bank</th>
                            <th width="35%">Nama Bank</th>
                            <th width="25%">Keterangan</th>
                            <th width="10%" class="text-center">Rekanan</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($item->kode_bank)
                                        <span class="badge bg-primary-subtle text-primary border font-monospace px-2 py-1">
                                            {{ $item->kode_bank }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        <i class="fa-solid fa-building-columns text-primary me-2"></i>
                                        {{ $item->nama_bank }}
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $item->keterangan ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success border">
                                        {{ $item->rekanans_count }} Rekanan
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-warning rounded-2 me-1 btn-edit" 
                                            data-id="{{ $item->id }}"
                                            data-kode="{{ $item->kode_bank }}"
                                            data-nama="{{ $item->nama_bank }}"
                                            data-keterangan="{{ $item->keterangan }}"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('master.bank.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="Bank {{ $item->nama_bank }}" title="Hapus">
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
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahLabel">
                    <i class="fa-solid fa-building-columns text-primary me-2"></i> Tambah Master Bank
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.bank.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label class="form-label" for="kode_bank">Kode Bank</label>
                            <input type="text" class="form-control font-monospace" id="kode_bank" name="kode_bank" placeholder="Contoh: 008">
                            <div class="form-text small">Kode transfer/kliring bank (opsional)</div>
                        </div>
                        <div class="col-12 col-md-7">
                            <label class="form-label" for="nama_bank">Nama Bank <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_bank" name="nama_bank" placeholder="Contoh: Bank Mandiri" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="keterangan">Keterangan / Catatan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Informasi tambahan bank (opsional)..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Bank
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit (Bootstrap 5 Modal) -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalEditLabel">
                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Master Bank
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label class="form-label" for="edit_kode_bank">Kode Bank</label>
                            <input type="text" class="form-control font-monospace" id="edit_kode_bank" name="kode_bank">
                            <div class="form-text small">Kode transfer/kliring bank (opsional)</div>
                        </div>
                        <div class="col-12 col-md-7">
                            <label class="form-label" for="edit_nama_bank">Nama Bank <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama_bank" name="nama_bank" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="edit_keterangan">Keterangan / Catatan</label>
                            <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Bank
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
            let kode = $(this).data('kode');
            let nama = $(this).data('nama');
            let keterangan = $(this).data('keterangan');

            let actionUrl = "{{ url('master/bank') }}/" + id;
            $('#formEdit').attr('action', actionUrl);

            $('#edit_kode_bank').val(kode);
            $('#edit_nama_bank').val(nama);
            $('#edit_keterangan').val(keterangan);

            $('#modalEdit').modal('show');
        });
    });
</script>
@endpush
