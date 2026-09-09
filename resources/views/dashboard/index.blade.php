@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Dashboard Realisasi Anggaran</h4>
            <p class="text-muted small mb-0">Ringkasan indikator kinerja anggaran dan serapan dana Opera Digital</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transaksi.realisasi.create') }}" class="btn btn-custom-primary">
                <i class="fa-solid fa-plus me-1"></i> Input Realisasi
            </a>
        </div>
    </div>

    <!-- CoolAdmin Stat Cards Overview -->
    <div class="row g-4 mb-4">
        <!-- Total PAGU -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card bg-grad-blue">
                <div class="stat-icon"><i class="fa-solid fa-coins"></i></div>
                <div class="stat-title">Total PAGU Anggaran</div>
                <div class="stat-value">Rp {{ number_format($totalPagu, 0, ',', '.') }}</div>
                <div class="stat-desc"><i class="fa-solid fa-layer-group me-1"></i> Dari {{ $totalRekening }} Rekening Belanja</div>
            </div>
        </div>

        <!-- Total Realisasi -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card bg-grad-green">
                <div class="stat-icon"><i class="fa-solid fa-money-bill-trend-up"></i></div>
                <div class="stat-title">Total Realisasi</div>
                <div class="stat-value">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</div>
                <div class="stat-desc"><i class="fa-solid fa-chart-line me-1"></i> Serapan: <strong>{{ $persenRealisasi }}%</strong></div>
            </div>
        </div>

        <!-- Sisa Anggaran -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card bg-grad-amber">
                <div class="stat-icon"><i class="fa-solid fa-vault"></i></div>
                <div class="stat-title">Sisa Anggaran</div>
                <div class="stat-value">Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}</div>
                <div class="stat-desc"><i class="fa-solid fa-circle-info me-1"></i> Sisa Saldo Tersedia</div>
            </div>
        </div>

        <!-- Total Kontrak -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card bg-grad-purple">
                <div class="stat-icon"><i class="fa-solid fa-file-signature"></i></div>
                <div class="stat-title">Total Kontrak Pengadaan</div>
                <div class="stat-value">{{ $totalKontrak }} Kontrak</div>
                <div class="stat-desc"><i class="fa-solid fa-building me-1"></i> {{ $totalRekanan }} Rekanan | Nilai: Rp {{ number_format($totalKontrakNilai, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Kontrak Selesai -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card bg-grad-green">
                <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-title">Kontrak Selesai</div>
                <div class="stat-value">{{ $kontrakSelesai }} Kontrak</div>
                <div class="stat-desc"><i class="fa-solid fa-check-double me-1"></i> Pembayaran Lunas (100% Terealisasi)</div>
            </div>
        </div>

        <!-- Kontrak Belum Selesai -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card bg-grad-amber">
                <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="stat-title">Kontrak Belum Selesai</div>
                <div class="stat-value">{{ $kontrakBelumSelesai }} Kontrak</div>
                <div class="stat-desc"><i class="fa-solid fa-clock me-1"></i> Masih Dalam Proses / Berjalan</div>
            </div>
        </div>
    </div>

    <!-- Progress Bar Realisasi -->
    <div class="card-custom mb-4">
        <div class="card-custom-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-dark">Persentase Capaian Realisasi Anggaran</span>
                <span class="badge bg-primary fs-6">{{ $persenRealisasi }}%</span>
            </div>
            <div class="progress" style="height: 12px; border-radius: 6px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: {{ min($persenRealisasi, 100) }}%;" aria-valuenow="{{ $persenRealisasi }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>

    <!-- Recent Tables / Summary Grid -->
    <div class="row g-4">
        <!-- Transaksi Realisasi Terakhir -->
        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 mb-0">
                <div class="card-custom-header">
                    <h5 class="card-custom-title">
                        <i class="fa-solid fa-clock-rotate-left text-success"></i>
                        Realisasi Anggaran Terakhir
                    </h5>
                    <a href="{{ route('transaksi.realisasi.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-custom-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Nomor & Tanggal</th>
                                    <th>PAGU / Kegiatan</th>
                                    <th class="text-end">Jumlah Realisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentRealisasi as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $item->nomor_realisasi }}</div>
                                            <small class="text-muted">{{ $item->tanggal_realisasi->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold text-truncate" style="max-width: 200px;">
                                                {{ $item->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}
                                            </div>
                                            @if($item->jenis_pembayaran == 'Belum Membayar')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Belum Membayar</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $item->jenis_pembayaran ?: 'Sudah Membayar' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            Rp {{ number_format($item->jumlah_realisasi, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Belum ada data realisasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontrak Terakhir -->
        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 mb-0">
                <div class="card-custom-header">
                    <h5 class="card-custom-title">
                        <i class="fa-solid fa-file-contract text-primary"></i>
                        Daftar Kontrak Terbaru
                    </h5>
                    <a href="{{ route('transaksi.kontrak.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-custom-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Nomor Kontrak</th>
                                    <th>Rekanan</th>
                                    <th class="text-end">Nilai Kontrak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentKontrak as $k)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $k->nomor_kontrak }}</div>
                                            <small class="text-muted text-truncate d-inline-block" style="max-width: 180px;">{{ $k->nama_pekerjaan }}</small>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold">{{ $k->rekanan->nama_perusahaan ?? '-' }}</div>
                                            @if($k->status == 'berjalan')
                                                <span class="badge bg-primary">Berjalan</span>
                                            @elseif($k->status == 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-danger">Batal</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            Rp {{ number_format($k->nilai_kontrak, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Belum ada kontrak tercatat.</td>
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
