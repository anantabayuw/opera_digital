@extends('layouts.app')

@section('title', 'Riwayat PAGU - ' . ($paguAnggaran->rekeningBelanja->nama_rekening ?? ''))

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Riwayat Realisasi PAGU Anggaran</h4>
            <p class="text-muted small mb-0">Detail alokasi pagu asli dan histori realisasi anggaran</p>
        </div>
        <a href="{{ route('master.pagu-anggaran.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Master PAGU
        </a>
    </div>

    <!-- Ringkasan Stat Pagu Card -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-3">
            <div class="card border-0 bg-primary-subtle rounded-3 p-3 h-100">
                <div class="text-primary small fw-bold text-uppercase mb-1">
                    <i class="fa-solid fa-vault me-1"></i> Nilai PAGU Asli
                </div>
                <div class="fs-4 fw-bold text-primary">Rp {{ number_format($paguAnggaran->jumlah_pagu, 0, ',', '.') }}</div>
                <small class="text-muted">Tahun Anggaran {{ $paguAnggaran->tahun_anggaran }}</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card border-0 bg-warning-subtle rounded-3 p-3 h-100">
                <div class="text-warning-emphasis small fw-bold text-uppercase mb-1">
                    <i class="fa-solid fa-money-bill-transfer me-1"></i> Total Realisasi
                </div>
                <div class="fs-4 fw-bold text-warning-emphasis">Rp {{ number_format($paguAnggaran->total_realisasi, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $paguAnggaran->persentase_realisasi }}% dari pagu asli</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card border-0 {{ $paguAnggaran->sisa_anggaran < 0 ? 'bg-danger-subtle' : 'bg-success-subtle' }} rounded-3 p-3 h-100">
                <div class="{{ $paguAnggaran->sisa_anggaran < 0 ? 'text-danger' : 'text-success' }} small fw-bold text-uppercase mb-1">
                    <i class="fa-solid fa-wallet me-1"></i> Sisa PAGU Tersedia
                </div>
                <div class="fs-4 fw-bold {{ $paguAnggaran->sisa_anggaran < 0 ? 'text-danger' : 'text-success' }}">Rp {{ number_format($paguAnggaran->sisa_anggaran, 0, ',', '.') }}</div>
                <small class="text-muted">Sisa siap dialokasikan</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card border-0 bg-light rounded-3 p-3 h-100">
                <div class="text-secondary small fw-bold text-uppercase mb-1">
                    <i class="fa-solid fa-chart-pie me-1"></i> Progress Serapan
                </div>
                <div class="progress mt-2 mb-1" style="height: 10px;">
                    <div class="progress-bar {{ $paguAnggaran->persentase_realisasi >= 100 ? 'bg-danger' : ($paguAnggaran->persentase_realisasi >= 75 ? 'bg-warning' : 'bg-success') }}" style="width: {{ min($paguAnggaran->persentase_realisasi, 100) }}%"></div>
                </div>
                <small class="text-muted">{{ $paguAnggaran->persentase_realisasi }}% telah terealisasi</small>
            </div>
        </div>
    </div>

    <!-- Rekening Info Card -->
    <div class="card-custom mb-4">
        <div class="card-custom-body py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <span class="badge bg-secondary-subtle text-secondary border font-monospace me-2">{{ $paguAnggaran->rekeningBelanja->kode_rekening ?? '-' }}</span>
                    <strong class="text-dark fs-6">{{ $paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}</strong>
                </div>
                @if($paguAnggaran->keterangan)
                    <div class="text-muted small fst-italic">Keterangan: {{ $paguAnggaran->keterangan }}</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabs Navigasi -->
    <div class="card-custom">
        <div class="card-custom-body">
            <ul class="nav nav-pills mb-4" id="historiTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-3 px-4 py-2 fw-semibold" id="tab-realisasi-btn" data-bs-toggle="pill" data-bs-target="#tab-realisasi" type="button" role="tab">
                        <i class="fa-solid fa-receipt me-1"></i> Riwayat Realisasi / SP2D ({{ $realisasiWithBalance->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-3 px-4 py-2 fw-semibold" id="tab-kontrak-btn" data-bs-toggle="pill" data-bs-target="#tab-kontrak" type="button" role="tab">
                        <i class="fa-solid fa-file-contract me-1"></i> Kontrak Terikat ({{ $paguAnggaran->kontraks->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-3 px-4 py-2 fw-semibold" id="tab-pergeseran-btn" data-bs-toggle="pill" data-bs-target="#tab-pergeseran" type="button" role="tab">
                        <i class="fa-solid fa-arrow-right-arrow-left me-1"></i> Riwayat Pergeseran PAGU ({{ $pergeserans->count() }})
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="historiTabContent">
                <!-- Tab 1: Realisasi Anggaran -->
                <div class="tab-pane fade show active" id="tab-realisasi" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="4%">No</th>
                                    <th width="10%">Tanggal</th>
                                    <th width="15%">No. Bukti / SP2D</th>
                                    <th width="24%">Untuk Keperluan / Uraian</th>
                                    <th width="18%">Pihak / Rekanan</th>
                                    <th width="14%" class="text-end">Jumlah Realisasi</th>
                                    <th width="15%" class="text-end">Sisa Pagu Berjalan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($realisasiWithBalance as $idx => $item)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><small class="text-muted fw-semibold">{{ $item->tanggal_realisasi ? $item->tanggal_realisasi->format('d/m/Y') : '-' }}</small></td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace">{{ $item->nomor_realisasi }}</span>
                                            <div class="small text-muted">{{ $item->jenis_pembayaran }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $item->keterangan }}</div>
                                            @if($item->kontrak)
                                                <div class="small fw-semibold text-primary font-monospace">{{ $item->kontrak->nomor_kontrak }} - {{ $item->kontrak->nama_pekerjaan }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary border">
                                                {{ $item->rekanan->nama_perusahaan ?? ($item->kontrak->rekanan->nama_perusahaan ?? 'Non-Kontrak / UP') }}
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold text-danger">
                                            - Rp {{ number_format($item->jumlah_realisasi, 0, ',', '.') }}
                                        </td>
                                        <td class="text-end fw-bold {{ $item->sisa_setelah_realisasi < 0 ? 'text-danger' : 'text-success' }}">
                                            Rp {{ number_format($item->sisa_setelah_realisasi, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted fst-italic">
                                            <i class="fa-solid fa-inbox me-1"></i> Belum ada transaksi realisasi anggaran yang dicatat untuk PAGU ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 2: Kontrak Terkait -->
                <div class="tab-pane fade" id="tab-kontrak" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="4%">No</th>
                                    <th width="12%">Tanggal</th>
                                    <th width="18%">Nomor Kontrak</th>
                                    <th width="24%">Nama Pekerjaan</th>
                                    <th width="18%">Rekanan / Vendor</th>
                                    <th width="12%" class="text-end">Nilai Kontrak</th>
                                    <th width="12%" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paguAnggaran->kontraks as $idx => $item)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><small class="text-muted fw-semibold">{{ $item->tanggal_kontrak ? $item->tanggal_kontrak->format('d/m/Y') : '-' }}</small></td>
                                        <td><span class="badge bg-light text-dark border font-monospace">{{ $item->nomor_kontrak }}</span></td>
                                        <td><div class="fw-semibold text-dark">{{ $item->nama_pekerjaan }}</div></td>
                                        <td>{{ $item->rekanan->nama_perusahaan ?? '-' }}</td>
                                        <td class="text-end fw-bold text-primary">Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @if($item->status == 'berjalan')
                                                <span class="badge bg-primary">Berjalan</span>
                                            @elseif($item->status == 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-danger">Dibatalkan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted fst-italic">
                                            <i class="fa-solid fa-inbox me-1"></i> Belum ada kontrak pengadaan yang menggunakan PAGU ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 3: Pergeseran PAGU -->
                <div class="tab-pane fade" id="tab-pergeseran" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="4%">No</th>
                                    <th width="12%">Tanggal</th>
                                    <th width="18%">No. Dokumen / SK</th>
                                    <th width="12%" class="text-center">Mutasi</th>
                                    <th width="26%">Pos PAGU Terkait</th>
                                    <th width="14%" class="text-end">Nominal</th>
                                    <th width="14%">Dasar / Ket</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pergeserans as $idx => $pgs)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><small class="text-muted fw-semibold">{{ $pgs['tanggal_pergeseran'] }}</small></td>
                                        <td><span class="badge bg-light text-dark border font-monospace">{{ $pgs['nomor_pergeseran'] }}</span></td>
                                        <td class="text-center">
                                            @if($pgs['tipe'] == 'masuk')
                                                <span class="badge bg-success-subtle text-success border">
                                                    <i class="fa-solid fa-arrow-down-to-bracket me-1"></i> Masuk (+)
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border">
                                                    <i class="fa-solid fa-arrow-up-from-bracket me-1"></i> Keluar (-)
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small fw-semibold text-dark">{{ $pgs['pos_terkait'] }}</div>
                                        </td>
                                        <td class="text-end fw-bold {{ $pgs['tipe'] == 'masuk' ? 'text-success' : 'text-danger' }}">
                                            {{ $pgs['tipe'] == 'masuk' ? '+ ' : '- ' }}Rp {{ number_format($pgs['nominal'], 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <div class="small text-dark">{{ $pgs['dasar_pergeseran'] }}</div>
                                            <small class="text-muted text-truncate d-block" style="max-width: 150px;" title="{{ $pgs['keterangan'] }}">{{ $pgs['keterangan'] }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted fst-italic">
                                            <i class="fa-solid fa-inbox me-1"></i> Belum ada riwayat pergeseran anggaran untuk PAGU ini.
                                        </td>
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
