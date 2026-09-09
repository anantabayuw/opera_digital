@extends('layouts.app')

@section('title', 'Detail Pergeseran PAGU - ' . $pergeseranPagu->nomor_pergeseran)

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Detail Pergeseran PAGU Anggaran</h4>
            <p class="text-muted small mb-0">{{ $pergeseranPagu->nomor_pergeseran }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transaksi.pergeseran-pagu.cetak', $pergeseranPagu->id) }}" target="_blank" class="btn btn-outline-primary rounded-3">
                <i class="fa-solid fa-print me-1"></i> Cetak Berita Acara
            </a>
            <a href="{{ route('transaksi.pergeseran-pagu.edit', $pergeseranPagu->id) }}" class="btn btn-warning text-dark fw-bold rounded-3">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
            </a>
            <a href="{{ route('transaksi.pergeseran-pagu.index') }}" class="btn btn-outline-secondary rounded-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Stat Card Nominal -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="stat-card bg-grad-blue">
                <div class="stat-icon"><i class="fa-solid fa-money-bill-transfer"></i></div>
                <div class="stat-title">Nominal Pergeseran</div>
                <div class="stat-value">Rp {{ number_format($pergeseranPagu->nominal_pergeseran, 0, ',', '.') }}</div>
                <div class="stat-desc">Tanggal: <strong>{{ $pergeseranPagu->tanggal_pergeseran->format('d/m/Y') }}</strong></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card bg-grad-amber">
                <div class="stat-icon"><i class="fa-solid fa-arrow-up-from-bracket"></i></div>
                <div class="stat-title">PAGU Sumber (Asal)</div>
                <div class="stat-value fs-6 text-truncate" title="{{ $pergeseranPagu->paguAsal->rekeningBelanja->nama_rekening ?? '-' }}">
                    {{ $pergeseranPagu->paguAsal->rekeningBelanja->nama_rekening ?? '-' }}
                </div>
                <div class="stat-desc">TA {{ $pergeseranPagu->paguAsal->tahun_anggaran ?? '-' }} (Dana Berkurang)</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card bg-grad-green">
                <div class="stat-icon"><i class="fa-solid fa-arrow-down-to-bracket"></i></div>
                <div class="stat-title">PAGU Penerima (Tujuan)</div>
                <div class="stat-value fs-6 text-truncate" title="{{ $pergeseranPagu->paguTujuan->rekeningBelanja->nama_rekening ?? '-' }}">
                    {{ $pergeseranPagu->paguTujuan->rekeningBelanja->nama_rekening ?? '-' }}
                </div>
                <div class="stat-desc">TA {{ $pergeseranPagu->paguTujuan->tahun_anggaran ?? '-' }} (Dana Bertambah)</div>
            </div>
        </div>
    </div>

    <!-- Detail Table -->
    <div class="card-custom">
        <div class="card-custom-header">
            <h5 class="card-custom-title">
                <i class="fa-solid fa-circle-info text-primary"></i> Rincian Dokumen Pergeseran
            </h5>
        </div>
        <div class="card-custom-body">
            <table class="table table-borderless align-middle mb-0">
                <tr>
                    <td class="text-muted" width="25%">Nomor Dokumen / SK</td>
                    <td class="fw-bold font-monospace text-dark">{{ $pergeseranPagu->nomor_pergeseran }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Tanggal Penetapan</td>
                    <td class="fw-semibold">{{ $pergeseranPagu->tanggal_pergeseran->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Dasar Hukum / Perubahan</td>
                    <td class="fw-semibold text-dark">{{ $pergeseranPagu->dasar_pergeseran ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Pos PAGU Asal (Sumber)</td>
                    <td>
                        <div class="fw-bold text-danger">
                            <i class="fa-solid fa-arrow-up-from-bracket me-1"></i>
                            [{{ $pergeseranPagu->paguAsal->rekeningBelanja->kode_rekening ?? '-' }}] {{ $pergeseranPagu->paguAsal->rekeningBelanja->nama_rekening ?? '-' }}
                        </div>
                        <small class="text-muted">Tahun Anggaran {{ $pergeseranPagu->paguAsal->tahun_anggaran ?? '-' }} | Alokasi PAGU Saat Ini: Rp {{ number_format($pergeseranPagu->paguAsal->jumlah_pagu, 0, ',', '.') }}</small>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Pos PAGU Tujuan (Penerima)</td>
                    <td>
                        <div class="fw-bold text-success">
                            <i class="fa-solid fa-arrow-down-to-bracket me-1"></i>
                            [{{ $pergeseranPagu->paguTujuan->rekeningBelanja->kode_rekening ?? '-' }}] {{ $pergeseranPagu->paguTujuan->rekeningBelanja->nama_rekening ?? '-' }}
                        </div>
                        <small class="text-muted">Tahun Anggaran {{ $pergeseranPagu->paguTujuan->tahun_anggaran ?? '-' }} | Alokasi PAGU Saat Ini: Rp {{ number_format($pergeseranPagu->paguTujuan->jumlah_pagu, 0, ',', '.') }}</small>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Nominal Pergeseran</td>
                    <td class="fw-bold text-primary fs-5">Rp {{ number_format($pergeseranPagu->nominal_pergeseran, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Keterangan / Uraian</td>
                    <td>{{ $pergeseranPagu->keterangan ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Dokumen Lampiran</td>
                    <td>
                        @if($pergeseranPagu->bukti_dokumen)
                            <a href="{{ asset('storage/' . $pergeseranPagu->bukti_dokumen) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="fa-solid fa-file-arrow-down me-1"></i> Buka / Unduh Dokumen Pendukung
                            </a>
                        @else
                            <span class="text-muted fst-italic">Tidak ada file yang diunggah</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
