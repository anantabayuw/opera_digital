@extends('layouts.app')

@section('title', 'Detail Kontrak')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Detail Kontrak Pengadaan</h4>
            <p class="text-muted small mb-0">{{ $kontrak->nomor_kontrak }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transaksi.kontrak.cetak', $kontrak->id) }}" target="_blank" class="btn btn-outline-primary rounded-3">
                <i class="fa-solid fa-print me-1"></i> Cetak Dokumen Kontrak
            </a>
            <a href="{{ route('transaksi.kontrak.edit', $kontrak->id) }}" class="btn btn-warning text-dark fw-bold rounded-3">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Kontrak
            </a>
            <a href="{{ route('transaksi.kontrak.index') }}" class="btn btn-outline-secondary rounded-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    @php
        $totalReal = $kontrak->total_realisasi;
        $sisaBayar = $kontrak->sisa_pembayaran;
        $persenReal = $kontrak->persentase_realisasi;
    @endphp

    <div class="row g-4 mb-4">
        <!-- Ringkasan Finansial Kontrak -->
        <div class="col-12 col-md-4">
            <div class="stat-card bg-grad-blue">
                <div class="stat-icon"><i class="fa-solid fa-file-invoice"></i></div>
                <div class="stat-title">Nilai Kontrak</div>
                <div class="stat-value">Rp {{ number_format($kontrak->nilai_kontrak, 0, ',', '.') }}</div>
                <div class="stat-desc">Status: <strong>{{ strtoupper($kontrak->status) }}</strong></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card bg-grad-green">
                <div class="stat-icon"><i class="fa-solid fa-check-double"></i></div>
                <div class="stat-title">Realisasi Terbayar</div>
                <div class="stat-value">Rp {{ number_format($totalReal, 0, ',', '.') }}</div>
                <div class="stat-desc">Persentase: <strong>{{ $persenReal }}%</strong></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card bg-grad-amber">
                <div class="stat-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                <div class="stat-title">Sisa Pembayaran</div>
                <div class="stat-value">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</div>
                <div class="stat-desc">Sisa kewajiban pembayaran</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informasi Detail -->
        <div class="col-12 col-lg-5">
            <div class="card-custom h-100 mb-0">
                <div class="card-custom-header">
                    <h5 class="card-custom-title"><i class="fa-solid fa-circle-info text-primary"></i> Data Kontrak</h5>
                </div>
                <div class="card-custom-body">
                    <table class="table table-borderless small mb-0">
                        <tr>
                            <td class="text-muted" width="40%">Nomor Kontrak</td>
                            <td class="fw-bold font-monospace text-dark">{{ $kontrak->nomor_kontrak }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Kontrak</td>
                            <td class="fw-semibold">{{ $kontrak->tanggal_kontrak->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Pekerjaan</td>
                            <td class="fw-bold text-dark">{{ $kontrak->nama_pekerjaan }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Pihak Rekanan</td>
                            <td class="fw-semibold">
                                <div class="d-flex align-items-center gap-1">
                                    <span>{{ $kontrak->nama_rekanan }}</span>
                                    @if($kontrak->is_rekanan_manual)
                                        <span class="badge bg-secondary-subtle text-secondary border" style="font-size: 0.7rem;">Teks Bebas</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border" style="font-size: 0.7rem;">Master</span>
                                    @endif
                                </div>
                                @if($kontrak->nama_pimpinan_rekanan)
                                    <small class="text-muted d-block">Pimpinan: {{ $kontrak->nama_pimpinan_rekanan }}</small>
                                @endif
                                @if($kontrak->alamat_rekanan)
                                    <small class="text-muted d-block">Alamat: {{ $kontrak->alamat_rekanan }}</small>
                                @endif
                                @if($kontrak->bank_rekanan || $kontrak->nomor_rekening_rekanan)
                                    <small class="text-muted d-block">Bank: {{ $kontrak->bank_rekanan ?? '-' }} (No. Rek: {{ $kontrak->nomor_rekening_rekanan ?? '-' }})</small>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Rekening Belanja</td>
                            <td>
                                <div>[{{ $kontrak->paguAnggaran->rekeningBelanja->kode_rekening ?? '-' }}]</div>
                                <div class="fw-semibold">{{ $kontrak->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                <small class="text-muted">TA {{ $kontrak->paguAnggaran->tahun_anggaran ?? '-' }}</small>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jangka Waktu</td>
                            <td>
                                {{ $kontrak->jangka_waktu_mulai ? $kontrak->jangka_waktu_mulai->format('d/m/Y') : '-' }} s/d
                                {{ $kontrak->jangka_waktu_selesai ? $kontrak->jangka_waktu_selesai->format('d/m/Y') : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Keterangan</td>
                            <td>{{ $kontrak->keterangan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Riwayat Realisasi / Pembayaran -->
        <div class="col-12 col-lg-7">
            <div class="card-custom h-100 mb-0">
                <div class="card-custom-header">
                    <h5 class="card-custom-title"><i class="fa-solid fa-receipt text-success"></i> Riwayat Realisasi Pembayaran</h5>
                    <a href="{{ route('transaksi.realisasi.create') }}" class="btn btn-sm btn-custom-primary">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Realisasi
                    </a>
                </div>
                <div class="card-custom-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Nomor / Tgl Realisasi</th>
                                    <th>Status Pembayaran</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kontrak->realisasiAnggarans as $real)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $real->nomor_realisasi }}</div>
                                            <small class="text-muted">{{ $real->tanggal_realisasi->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            @if($real->jenis_pembayaran == 'Belum Membayar')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                                    <i class="fa-solid fa-clock me-1"></i> Belum Membayar
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="fa-solid fa-circle-check me-1"></i> {{ $real->jenis_pembayaran ?: 'Sudah Membayar' }}
                                                </span>
                                            @endif
                                            @if($real->realisasi_fisik_persen > 0 || $real->realisasi_fisik_uraian)
                                                <div class="small mt-1">
                                                    <span class="badge bg-primary-subtle text-primary border" title="{{ $real->realisasi_fisik_uraian }}">
                                                        Fisik: {{ number_format($real->realisasi_fisik_persen, 0, ',', '.') }}%
                                                    </span>
                                                </div>
                                            @endif
                                            @if($real->keterangan)
                                                <div class="small text-muted text-truncate" style="max-width: 180px;">{{ $real->keterangan }}</div>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            Rp {{ number_format($real->jumlah_realisasi, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('transaksi.realisasi.show', $real->id) }}" class="btn btn-sm btn-outline-info rounded-2" title="Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada realisasi pembayaran untuk kontrak ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
