@extends('layouts.app')

@section('title', 'Master PPTK')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Data PPTK</h4>
            <p class="text-muted small mb-0">Kelola direktori Pejabat Pelaksana Teknis Kegiatan (PPTK)</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('master.mapping-rekening.index', ['tab' => 'pptk']) }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-network-wired me-1"></i> Mapping Rekening
            </a>
            <button type="button" class="btn btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fa-solid fa-plus me-1"></i> Tambah PPTK
            </button>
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
                            <th width="30%">Nama PPTK</th>
                            <th width="20%">NIP</th>
                            <th width="15%" class="text-center">Rekening Belanja</th>
                            <th width="20%">Keterangan</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $item->nama }}
                                    </div>
                                </td>
                                <td>
                                    @if($item->nip)
                                        <span class="badge bg-secondary-subtle text-dark border font-monospace px-2 py-1">
                                            {{ $item->nip }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('master.mapping-rekening.index', ['tab' => 'pptk']) }}" class="text-decoration-none">
                                        @if(($item->rekening_belanjas_count ?? 0) > 0)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill fw-semibold">
                                                <i class="fa-solid fa-receipt me-1"></i> {{ $item->rekening_belanjas_count }} Rekening
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-muted border px-2 py-1 rounded-pill">
                                                Belum Diatur
                                            </span>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $item->keterangan ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('master.mapping-rekening.index', ['tab' => 'pptk']) }}" class="btn btn-outline-primary rounded-2 me-1" title="Atur Mapping Rekening">
                                            <i class="fa-solid fa-list-check"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-warning rounded-2 me-1 btn-edit" 
                                            data-id="{{ $item->id }}"
                                            data-nama="{{ $item->nama }}"
                                            data-nip="{{ $item->nip }}"
                                            data-keterangan="{{ $item->keterangan }}"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('master.pptk.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="PPTK {{ $item->nama }}" title="Hapus">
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
                    <i class="fa-solid fa-user-tie text-primary me-2"></i> Tambah Master PPTK
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.pptk.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="nama">Nama PPTK <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Budi Santoso, S.T., M.M." required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="nip">NIP (Nomor Induk Pegawai)</label>
                            <input type="text" class="form-control font-monospace" id="nip" name="nip" placeholder="Contoh: 19800101 200501 1 001">
                            <div class="form-text small">NIP Pejabat Pelaksana Teknis Kegiatan (opsional)</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="keterangan">Keterangan / Catatan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Informasi tambahan / unit kerja PPTK..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan PPTK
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
                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Master PPTK
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="edit_nama">Nama PPTK <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="edit_nip">NIP (Nomor Induk Pegawai)</label>
                            <input type="text" class="form-control font-monospace" id="edit_nip" name="nip">
                            <div class="form-text small">NIP Pejabat Pelaksana Teknis Kegiatan (opsional)</div>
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
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui PPTK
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
            let nama = $(this).data('nama');
            let nip = $(this).data('nip');
            let keterangan = $(this).data('keterangan');

            let actionUrl = "{{ url('master/pptk') }}/" + id;
            $('#formEdit').attr('action', actionUrl);

            $('#edit_nama').val(nama);
            $('#edit_nip').val(nip);
            $('#edit_keterangan').val(keterangan);

            $('#modalEdit').modal('show');
        });
    });
</script>
@endpush
