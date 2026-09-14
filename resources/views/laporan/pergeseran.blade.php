@extends('layouts.app')

@section('title', 'Laporan Pergeseran PAGU')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('laporan.index') }}" class="text-muted text-decoration-none small">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Pusat Laporan
                </a>
            </div>
            <h4 class="fw-bold text-dark mb-1">Laporan Pergeseran PAGU Anggaran</h4>
            <p class="text-muted small mb-0">Rekapitulasi mutasi alokasi anggaran antar rekening belanja daerah</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('laporan.pergeseran-pagu.cetak', request()->query()) }}" target="_blank" class="btn btn-custom-primary">
                <i class="fa-solid fa-print me-1"></i> Cetak / Print Preview
            </a>
            <a href="{{ route('laporan.pergeseran-pagu.cetak', array_merge(request()->query(), ['download' => 'pdf'])) }}" target="_blank" class="btn btn-outline-danger">
                <i class="fa-solid fa-file-pdf me-1"></i> Download PDF
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card-custom mb-4">
        <div class="card-custom-body">
            <form method="GET" action="{{ route('laporan.pergeseran-pagu') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tahun Anggaran</label>
                    <select name="tahun" class="form-select">
                        <option value="">-- Semua Tahun --</option>
                        @foreach($daftarTahun as $thn)
                            <option value="{{ $thn }}" {{ request('tahun') == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fa-solid fa-filter me-1"></i> Filter Data
                        </button>
                        @if(request()->hasAny(['tahun', 'tanggal_mulai', 'tanggal_selesai', 'q']))
                            <a href="{{ route('laporan.pergeseran-pagu') }}" class="btn btn-outline-secondary" title="Reset Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Summary & Table -->
    <div class="card-custom">
        <div class="card-custom-header">
            <div class="d-flex align-items-center justify-content-between w-100 flex-wrap gap-2">
                <h5 class="card-custom-title">
                    <i class="fa-solid fa-table-list text-primary"></i> Data Pergeseran PAGU
                    <span class="badge bg-primary-subtle text-primary border ms-2">{{ $data->count() }} Data</span>
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Total Nominal Pergeseran:</span>
                    <span class="badge bg-success-subtle text-success fs-6 border px-3 py-1">
                        Rp {{ number_format($totalNominal, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">No. Pergeseran & Tgl</th>
                            <th width="26%">PAGU Sumber (Pengurangan)</th>
                            <th width="26%">PAGU Penerima (Penambahan)</th>
                            <th width="14%" class="text-end">Nominal</th>
                            <th width="14%">Dasar / Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-primary font-monospace">{{ $item->nomor_pergeseran }}</div>
                                    <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> {{ $item->tanggal_pergeseran->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-danger">
                                        <i class="fa-solid fa-arrow-down me-1"></i>
                                        [{{ $item->paguAsal->rekeningBelanja->kode_rekening ?? '-' }}]
                                    </div>
                                    <div class="text-dark small">{{ $item->paguAsal->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                    <small class="text-muted">TA {{ $item->paguAsal->tahun_anggaran ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-success">
                                        <i class="fa-solid fa-arrow-up me-1"></i>
                                        [{{ $item->paguTujuan->rekeningBelanja->kode_rekening ?? '-' }}]
                                    </div>
                                    <div class="text-dark small">{{ $item->paguTujuan->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                    <small class="text-muted">TA {{ $item->paguTujuan->tahun_anggaran ?? '-' }}</small>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($item->nominal_pergeseran, 0, ',', '.') }}
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark">{{ $item->dasar_pergeseran ?: 'Penyesuaian Anggaran' }}</div>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 180px;">{{ $item->keterangan ?: '-' }}</small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    @if($data->count() > 0)
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <th></th>
                                <th></th>
                                <th></th>
                                <th class="text-end">TOTAL PERGESERAN:</th>
                                <th class="text-end text-primary">Rp {{ number_format($totalNominal, 0, ',', '.') }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
