@extends('layouts.app')

@section('title', 'Detail Realisasi Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Detail Realisasi Anggaran</h4>
            <p class="text-muted small mb-0">{{ $realisasi->nomor_realisasi }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transaksi.realisasi.edit', $realisasi->id) }}" class="btn btn-warning text-dark fw-bold rounded-3">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
            </a>
            <a href="{{ route('transaksi.realisasi.index') }}" class="btn btn-outline-secondary rounded-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Info Realisasi Card -->
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card-custom h-100 mb-0">
                <div class="card-custom-header">
                    <h5 class="card-custom-title"><i class="fa-solid fa-file-invoice text-success"></i> Informasi Realisasi Anggaran</h5>
                    <span class="badge bg-success-subtle text-success border px-3 py-2 fs-6">
                        Rp {{ number_format($realisasi->jumlah_realisasi, 0, ',', '.') }}
                    </span>
                </div>
                <div class="card-custom-body">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Nomor Realisasi / SP2D</label>
                            <div class="fw-bold font-monospace text-dark fs-6">{{ $realisasi->nomor_realisasi }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Tanggal Realisasi / Pencairan</label>
                            <div class="fw-semibold text-dark">{{ $realisasi->tanggal_realisasi->format('d F Y') }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Status Pembayaran</label>
                            <div>
                                @if($realisasi->jenis_pembayaran == 'Belum Membayar')
                                    <span class="badge bg-danger-subtle text-danger border border-danger fs-6 px-3 py-1">
                                        <i class="fa-solid fa-clock me-1"></i> Belum Membayar
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success fs-6 px-3 py-1">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ $realisasi->jenis_pembayaran ?: 'Sudah Membayar' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Jumlah Pencairan Dana (Nominal)</label>
                            <div class="fw-bold text-success fs-5">Rp {{ number_format($realisasi->jumlah_realisasi, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Capaian Realisasi Fisik</label>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="badge bg-primary fs-6 px-3 py-1">{{ number_format($realisasi->realisasi_fisik_persen ?? 0, 2, ',', '.') }}%</span>
                                @if($realisasi->realisasi_fisik_uraian)
                                    <span class="text-dark fw-semibold small">({{ $realisasi->realisasi_fisik_uraian }})</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Status Kendala / Permasalahan</label>
                            <div class="mt-1">
                                @if($realisasi->permasalahan)
                                    <span class="badge bg-warning-subtle text-warning-emphasis border fs-6 px-3 py-1">
                                        <i class="fa-solid fa-triangle-exclamation text-danger me-1"></i> {{ $realisasi->permasalahan }}
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border">
                                        <i class="fa-solid fa-circle-check me-1"></i> Lancar (Tanpa Kendala)
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($realisasi->uraian_permasalahan)
                            <div class="col-12">
                                <label class="text-muted small">Rincian Kendala & Solusi</label>
                                <div class="p-2 bg-warning-subtle rounded-3 text-warning-emphasis border border-warning small">
                                    <i class="fa-solid fa-circle-info me-1"></i> {{ $realisasi->uraian_permasalahan }}
                                </div>
                            </div>
                        @endif

                        <hr class="my-2">

                        <div class="col-12">
                            <label class="text-muted small">Pos Rekening Belanja & PAGU</label>
                            <div class="fw-bold text-dark">[{{ $realisasi->paguAnggaran->rekeningBelanja->kode_rekening ?? '-' }}] {{ $realisasi->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}</div>
                            <small class="text-muted">Tahun Anggaran {{ $realisasi->paguAnggaran->tahun_anggaran ?? '-' }} &bull; Total PAGU: Rp {{ number_format($realisasi->paguAnggaran->jumlah_pagu ?? 0, 0, ',', '.') }}</small>
                        </div>

                        <div class="col-12">
                            <label class="text-muted small">Kontrak Terkait</label>
                            @if($realisasi->kontrak)
                                <div class="fw-bold text-primary">
                                    <a href="{{ route('transaksi.kontrak.show', $realisasi->kontrak->id) }}" class="text-decoration-none">
                                        {{ $realisasi->kontrak->nomor_kontrak }} - {{ $realisasi->kontrak->nama_pekerjaan }}
                                    </a>
                                </div>
                                <small class="text-muted">Nilai Kontrak: Rp {{ number_format($realisasi->kontrak->nilai_kontrak, 0, ',', '.') }}</small>
                            @else
                                <div class="text-muted">Non-Kontrak (Pengeluaran Langsung / UP / GU)</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="text-muted small">Penerima Pembayaran / Rekanan</label>
                            <div class="fw-bold text-dark">{{ $realisasi->rekanan->nama_perusahaan ?? 'Non-Rekanan / Bendahara Pengeluaran' }}</div>
                            @if($realisasi->rekanan && $realisasi->rekanan->bank)
                                <small class="text-muted">{{ $realisasi->rekanan->bank }} - No Rek: {{ $realisasi->rekanan->nomor_rekening ?? '-' }}</small>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="text-muted small">Uraian / Keterangan</label>
                            <div class="p-3 bg-light rounded-3 text-dark">{{ $realisasi->keterangan ?? 'Tidak ada keterangan tambahan.' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card-custom h-100 mb-0">
                <div class="card-custom-header">
                    <h5 class="card-custom-title"><i class="fa-solid fa-paperclip text-primary"></i> Bukti Dokumen</h5>
                </div>
                <div class="card-custom-body text-center py-5">
                    @if($realisasi->bukti_dokumen)
                        <div class="mb-3">
                            <i class="fa-solid fa-file-pdf text-danger" style="font-size: 64px;"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Dokumen Terlampir</h6>
                        <a href="{{ asset('storage/' . $realisasi->bukti_dokumen) }}" target="_blank" class="btn btn-custom-primary rounded-pill px-4">
                            <i class="fa-solid fa-download me-1"></i> Buka / Unduh Dokumen
                        </a>
                    @else
                        <div class="mb-3">
                            <i class="fa-regular fa-file text-muted" style="font-size: 54px;"></i>
                        </div>
                        <p class="text-muted small mb-0">Belum ada file dokumen bukti SP2D / kwitansi yang diunggah.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
