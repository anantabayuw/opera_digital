@extends('layouts.app')

@section('title', 'Master PAGU Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Master PAGU Anggaran</h4>
            <p class="text-muted small mb-0">Alokasi pagu anggaran per tahun anggaran dan rekening belanja</p>
        </div>
        <button type="button" class="btn btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-plus me-1"></i> Tambah PAGU Anggaran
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
                            <th width="8%">Tahun</th>
                            <th width="24%">Rekening Belanja</th>
                            <th width="16%" class="text-end">Jumlah PAGU Asli</th>
                            <th width="15%" class="text-end">Total Realisasi</th>
                            <th width="16%" class="text-center">Sisa PAGU / Serapan</th>
                            <th width="16%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            @php
                                $totalReal = $item->total_realisasi;
                                $sisa = $item->sisa_anggaran;
                                $persen = $item->persentase_realisasi;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border fw-bold px-2 py-1">
                                        {{ $item->tahun_anggaran }}
                                    </span>
                                </td>
                                <td>
                                    <div class="font-monospace small text-muted">{{ $item->rekeningBelanja->kode_rekening ?? '-' }}</div>
                                    <div class="fw-bold text-dark">{{ $item->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                    @if($item->keterangan)
                                        <small class="text-muted fst-italic">{{ $item->keterangan }}</small>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    Rp {{ number_format($item->jumlah_pagu, 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold text-warning-emphasis">
                                    Rp {{ number_format($totalReal, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <div class="small fw-bold {{ $sisa < 0 ? 'text-danger' : 'text-success' }}">
                                        Rp {{ number_format($sisa, 0, ',', '.') }}
                                    </div>
                                    <div class="progress mt-1" style="height: 6px;">
                                        <div class="progress-bar {{ $persen >= 100 ? 'bg-danger' : ($persen >= 75 ? 'bg-warning' : 'bg-success') }}" style="width: {{ min($persen, 100) }}%;"></div>
                                    </div>
                                    <small class="text-muted" style="font-size: 11px;">{{ $persen }}% terealisasi</small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-info rounded-2 me-1 btn-histori"
                                            data-id="{{ $item->id }}"
                                            title="Lihat Riwayat & Histori Pagu">
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-warning rounded-2 me-1 btn-edit" 
                                            data-id="{{ $item->id }}"
                                            data-tahun="{{ $item->tahun_anggaran }}"
                                            data-rekening="{{ $item->rekening_belanja_id }}"
                                            data-jumlah="{{ $item->jumlah_pagu }}"
                                            data-keterangan="{{ $item->keterangan }}"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('master.pagu-anggaran.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="PAGU {{ $item->rekeningBelanja->nama_rekening ?? '' }} ({{ $item->tahun_anggaran }})" title="Hapus">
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

@include('master.pagu_anggaran.modal_histori')

<!-- Modal Tambah (Bootstrap 5 Modal) -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahLabel">
                    <i class="fa-solid fa-coins text-primary me-2"></i> Tambah PAGU Anggaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.pagu-anggaran.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="tahun_anggaran">Tahun Anggaran <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="tahun_anggaran" name="tahun_anggaran" value="{{ date('Y') }}" min="2020" max="2050" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="rekening_belanja_id">Rekening Belanja <span class="text-danger">*</span></label>
                            <select class="form-select" id="rekening_belanja_id" name="rekening_belanja_id" required>
                                <option value="">-- Pilih Rekening Belanja --</option>
                                @foreach($rekenings as $rek)
                                    <option value="{{ $rek->id }}">[{{ $rek->kode_rekening }}] {{ $rek->nama_rekening }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="jumlah_pagu">Jumlah PAGU Asli (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="jumlah_pagu" name="jumlah_pagu" placeholder="Contoh: 100000000" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="keterangan">Keterangan Alokasi</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Contoh: PAGU DPA TA 2026 Penetapan Awal"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan PAGU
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
                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit PAGU Anggaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="edit_tahun_anggaran">Tahun Anggaran <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit_tahun_anggaran" name="tahun_anggaran" min="2020" max="2050" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="edit_rekening_belanja_id">Rekening Belanja <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_rekening_belanja_id" name="rekening_belanja_id" required>
                                <option value="">-- Pilih Rekening Belanja --</option>
                                @foreach($rekenings as $rek)
                                    <option value="{{ $rek->id }}">[{{ $rek->kode_rekening }}] {{ $rek->nama_rekening }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="edit_jumlah_pagu">Jumlah PAGU Asli (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="edit_jumlah_pagu" name="jumlah_pagu" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="edit_keterangan">Keterangan Alokasi</label>
                            <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui PAGU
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
        $(document).on('click', '.btn-histori', function() {
            let id = $(this).data('id');
            showModalHistoriPagu(id);
        });

        $(document).on('click', '.btn-edit', function() {
            let id = $(this).data('id');
            let tahun = $(this).data('tahun');
            let rekening = $(this).data('rekening');
            let jumlah = $(this).data('jumlah');
            let keterangan = $(this).data('keterangan');

            let actionUrl = "{{ url('master/pagu-anggaran') }}/" + id;
            $('#formEdit').attr('action', actionUrl);

            $('#edit_tahun_anggaran').val(tahun);
            $('#edit_rekening_belanja_id').val(rekening);
            $('#edit_jumlah_pagu').val(jumlah);
            $('#edit_keterangan').val(keterangan);

            $('#modalEdit').modal('show');
        });
    });
</script>
@endpush
