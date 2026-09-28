@extends('layouts.app')

@section('title', 'Master Rekening Belanja')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Master Rekening Belanja</h4>
            <p class="text-muted small mb-0">Kelola daftar akun rekening belanja dan pos anggaran</p>
        </div>
        <button type="button" class="btn btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-plus me-1"></i> Tambah Rekening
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
                            <th width="20%">Kode Rekening</th>
                            <th width="30%">Nama Rekening</th>
                            <th width="20%">Kategori</th>
                            <th width="10%">Total PAGU</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-light text-primary border fw-bold px-2 py-1 font-monospace">
                                        {{ $item->kode_rekening }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->nama_rekening }}</div>
                                    @if($item->keterangan)
                                        <small class="text-muted">{{ $item->keterangan }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border">
                                        {{ $item->kategoriRekening->nama_kategori ?? $item->kategori ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info border">
                                        {{ $item->pagu_anggarans_count }} PAGU
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-warning rounded-2 me-1 btn-edit" 
                                            data-id="{{ $item->id }}"
                                            data-kode="{{ $item->kode_rekening }}"
                                            data-nama="{{ $item->nama_rekening }}"
                                            data-kategori_rekening_id="{{ $item->kategori_rekening_id }}"
                                            data-keterangan="{{ $item->keterangan }}"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('master.rekening-belanja.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="Rekening {{ $item->nama_rekening }}" title="Hapus">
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
                    <i class="fa-solid fa-folder-plus text-primary me-2"></i> Tambah Rekening Belanja
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.rekening-belanja.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="kode_rekening">Kode Rekening <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_rekening" name="kode_rekening" placeholder="Contoh: 5.1.02.01.01.0024" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nama_rekening">Nama Rekening Belanja <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_rekening" name="nama_rekening" placeholder="Contoh: Belanja Alat Tulis Kantor" required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label mb-0" for="kategori_rekening_id">Kategori Rekening</label>
                            <a href="{{ route('master.kategori-rekening.index') }}" class="small text-decoration-none" target="_blank">
                                <i class="fa-solid fa-plus-circle me-1"></i>Kelola Kategori
                            </a>
                        </div>
                        <select class="form-select" id="kategori_rekening_id" name="kategori_rekening_id">
                            <option value="">-- Pilih Kategori Rekening --</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id }}">
                                    {{ $kat->nama_kategori }} {{ $kat->kode_kategori ? '('.$kat->kode_kategori.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Deskripsi atau peruntukan rekening belanja..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data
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
                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Rekening Belanja
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="edit_kode_rekening">Kode Rekening <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_kode_rekening" name="kode_rekening" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="edit_nama_rekening">Nama Rekening Belanja <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_rekening" name="nama_rekening" required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label mb-0" for="edit_kategori_rekening_id">Kategori Rekening</label>
                            <a href="{{ route('master.kategori-rekening.index') }}" class="small text-decoration-none" target="_blank">
                                <i class="fa-solid fa-plus-circle me-1"></i>Kelola Kategori
                            </a>
                        </div>
                        <select class="form-select" id="edit_kategori_rekening_id" name="kategori_rekening_id">
                            <option value="">-- Pilih Kategori Rekening --</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id }}">
                                    {{ $kat->nama_kategori }} {{ $kat->kode_kategori ? '('.$kat->kode_kategori.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="edit_keterangan">Keterangan</label>
                        <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Data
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
            let kategoriId = $(this).data('kategori_rekening_id');
            let keterangan = $(this).data('keterangan');

            let actionUrl = "{{ url('master/rekening-belanja') }}/" + id;
            $('#formEdit').attr('action', actionUrl);

            $('#edit_kode_rekening').val(kode);
            $('#edit_nama_rekening').val(nama);
            $('#edit_kategori_rekening_id').val(kategoriId);
            $('#edit_keterangan').val(keterangan);

            $('#modalEdit').modal('show');
        });
    });
</script>
@endpush
