@extends('layouts.app')

@section('title', 'Pusat Laporan & Rekapitulasi')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Pusat Laporan & Rekapitulasi Anggaran</h4>
            <p class="text-muted small mb-0">Cetak rekapitulasi, monitoring serapan, dan unduh laporan resmi berstandar instansi</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fs-7">
                <i class="fa-solid fa-calendar-check me-1"></i> Data Terkini {{ date('d F Y') }}
            </span>
        </div>
    </div>

    <!-- Ringkasan Statistik KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Serapan Anggaran -->
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card bg-grad-blue">
                <div class="stat-icon">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <div class="stat-title">Total PAGU Anggaran</div>
                <div class="stat-value">Rp {{ number_format($totalPagu, 0, ',', '.') }}</div>
                <div class="stat-desc">
                    <i class="fa-solid fa-layer-group me-1"></i> Seluruh Pos Rekening Belanja
                </div>
            </div>
        </div>

        <!-- Card 2: Total Realisasi -->
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card bg-grad-green">
                <div class="stat-icon">
                    <i class="fa-solid fa-money-bill-trend-up"></i>
                </div>
                <div class="stat-title">Total Realisasi Belanja</div>
                <div class="stat-value">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</div>
                <div class="stat-desc">
                    <i class="fa-solid fa-chart-pie me-1"></i> Serapan: <strong>{{ $persenSerapan }}%</strong>
                </div>
            </div>
        </div>

        <!-- Card 3: Sisa Anggaran -->
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card bg-grad-amber">
                <div class="stat-icon">
                    <i class="fa-solid fa-vault"></i>
                </div>
                <div class="stat-title">Sisa Saldo Anggaran</div>
                <div class="stat-value">Rp {{ number_format($totalSisa, 0, ',', '.') }}</div>
                <div class="stat-desc">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Sisa Saldo Tersedia
                </div>
            </div>
        </div>

        <!-- Card 4: Total Kontrak -->
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card bg-grad-purple">
                <div class="stat-icon">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div class="stat-title">Status Kontrak Kerja</div>
                <div class="stat-value">{{ $totalKontrak }} Kontrak</div>
                <div class="stat-desc">
                    <span class="badge bg-white text-dark me-1">{{ $kontrakSelesai }} Selesai</span>
                    <span class="badge bg-white bg-opacity-25 text-white">{{ $kontrakBerjalan }} Berjalan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3 Modul Utama Laporan -->
    <div class="row g-4 mb-4">
        <!-- 1. Laporan Pergeseran PAGU -->
        <div class="col-lg-4">
            <div class="card-custom h-100 d-flex flex-column border-top border-4 border-primary shadow-sm hover-shadow">
                <div class="card-custom-body d-flex flex-column p-4 flex-grow-1">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width: 52px; height: 52px; background: rgba(59, 130, 246, 0.12); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-arrow-right-arrow-left text-primary fs-4"></i>
                        </div>
                        <div>
                            <span class="badge bg-primary-subtle text-primary border mb-1">Laporan 1</span>
                            <h5 class="fw-bold text-dark mb-0">Pergeseran PAGU</h5>
                        </div>
                    </div>
                    
                    <p class="text-muted small mb-4 flex-grow-1">
                        Rekapitulasi mutasi dan pergeseran anggaran antar rekening belanja. Dilengkapi dengan rincian rekening sumber, penerima, nominal, dan dasar pergeseran.
                    </p>

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="text-muted">Total Mutasi Tercatat:</span>
                            <span class="fw-bold text-dark">{{ $totalPergeseran }} Transaksi</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small">
                            <span class="text-muted">Nominal Pergeseran:</span>
                            <span class="fw-bold text-primary">Rp {{ number_format($totalNominalPergeseran, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="{{ route('laporan.pergeseran-pagu') }}" class="btn btn-custom-primary w-100">
                            <i class="fa-solid fa-table-list me-1"></i> Buka Tabel & Filter
                        </a>
                        <a href="{{ route('laporan.pergeseran-pagu.cetak') }}" target="_blank" class="btn btn-outline-secondary w-100">
                            <i class="fa-solid fa-print me-1"></i> Print Preview / Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Laporan Realisasi Anggaran dan Sisanya -->
        <div class="col-lg-4">
            <div class="card-custom h-100 d-flex flex-column border-top border-4 border-success shadow-sm hover-shadow">
                <div class="card-custom-body d-flex flex-column p-4 flex-grow-1">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width: 52px; height: 52px; background: rgba(16, 185, 129, 0.12); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-chart-pie text-success fs-4"></i>
                        </div>
                        <div>
                            <span class="badge bg-success-subtle text-success border mb-1">Laporan 2</span>
                            <h5 class="fw-bold text-dark mb-0">Realisasi & Sisa Anggaran</h5>
                        </div>
                    </div>
                    
                    <p class="text-muted small mb-4 flex-grow-1">
                        Rekapitulasi komprehensif alokasi PAGU Anggaran, serapan realisasi belanja daerah, sisa saldo pagu, beserta persentase efektivitas serapan per pos belanja.
                    </p>

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="text-muted">Tingkat Serapan:</span>
                            <span class="fw-bold text-success">{{ $persenSerapan }}% Terealisasi</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: {{ min($persenSerapan, 100) }}%;"></div>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="{{ route('laporan.realisasi-anggaran') }}" class="btn btn-success text-white w-100" style="background: linear-gradient(135deg, #10b981, #059669); border: none;">
                            <i class="fa-solid fa-table-list me-1"></i> Buka Tabel & Filter
                        </a>
                        <a href="{{ route('laporan.realisasi-anggaran.cetak') }}" target="_blank" class="btn btn-outline-secondary w-100">
                            <i class="fa-solid fa-print me-1"></i> Print Preview / Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Laporan Kontrak Selesai dan Belum -->
        <div class="col-lg-4">
            <div class="card-custom h-100 d-flex flex-column border-top border-4 border-purple shadow-sm hover-shadow" style="border-top-color: #8b5cf6 !important;">
                <div class="card-custom-body d-flex flex-column p-4 flex-grow-1">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width: 52px; height: 52px; background: rgba(139, 92, 246, 0.12); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-file-contract text-purple fs-4" style="color: #8b5cf6;"></i>
                        </div>
                        <div>
                            <span class="badge bg-purple-subtle text-purple border mb-1" style="background-color: #ede9fe; color: #7c3aed;">Laporan 3</span>
                            <h5 class="fw-bold text-dark mb-0">Kontrak Selesai & Belum</h5>
                        </div>
                    </div>
                    
                    <p class="text-muted small mb-4 flex-grow-1">
                        Monitoring status seluruh perjanjian kontrak kerja/SPK pengadaan, realisasi pencairan dana, sisa kewajiban pembayaran pihak ketiga, dan tenggat waktu.
                    </p>

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="text-muted">Kontrak Selesai:</span>
                            <span class="fw-bold text-success">{{ $kontrakSelesai }} Pekerjaan</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small">
                            <span class="text-muted">Kontrak Belum Selesai (Berjalan):</span>
                            <span class="fw-bold text-primary">{{ $kontrakBerjalan }} Pekerjaan</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="{{ route('laporan.kontrak') }}" class="btn text-white w-100" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); border: none;">
                            <i class="fa-solid fa-table-list me-1"></i> Buka Tabel & Filter
                        </a>
                        <a href="{{ route('laporan.kontrak.cetak') }}" target="_blank" class="btn btn-outline-secondary w-100">
                            <i class="fa-solid fa-print me-1"></i> Print Preview / Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Print Filter Bar -->
    <div class="card-custom">
        <div class="card-custom-header">
            <h5 class="card-custom-title">
                <i class="fa-solid fa-sliders text-primary"></i> Cetak Cepat Berdasarkan Tahun Anggaran
            </h5>
        </div>
        <div class="card-custom-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Pilih Tahun Anggaran Pelaporan:</label>
                    <select id="quickTahunSelect" class="form-select">
                        <option value="semua">Semua Tahun Anggaran</option>
                        @foreach($daftarTahun as $thn)
                            <option value="{{ $thn }}" {{ $thn == date('Y') ? 'selected' : '' }}>Tahun Anggaran {{ $thn }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label small text-muted d-none d-md-block">&nbsp;</label>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" onclick="cetakCepat('pergeseran')" class="btn btn-outline-primary">
                            <i class="fa-solid fa-print me-1"></i> Cetak Pergeseran PAGU
                        </button>
                        <button type="button" onclick="cetakCepat('realisasi')" class="btn btn-outline-success">
                            <i class="fa-solid fa-print me-1"></i> Cetak Realisasi & Sisa
                        </button>
                        <button type="button" onclick="cetakCepat('kontrak')" class="btn btn-outline-purple" style="color: #7c3aed; border-color: #7c3aed;">
                            <i class="fa-solid fa-print me-1"></i> Cetak Status Kontrak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function cetakCepat(jenis) {
        const tahun = document.getElementById('quickTahunSelect').value;
        let url = '';
        if (jenis === 'pergeseran') {
            url = "{{ route('laporan.pergeseran-pagu.cetak') }}?tahun=" + encodeURIComponent(tahun);
        } else if (jenis === 'realisasi') {
            url = "{{ route('laporan.realisasi-anggaran.cetak') }}?tahun=" + encodeURIComponent(tahun);
        } else if (jenis === 'kontrak') {
            url = "{{ route('laporan.kontrak.cetak') }}?tahun=" + encodeURIComponent(tahun);
        }
        window.open(url, '_blank');
    }
</script>
@endpush
