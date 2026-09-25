@extends('layouts.app')

@section('title', 'Laporan Realisasi & Sisa Anggaran')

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
            <h4 class="fw-bold text-dark mb-1">Laporan Realisasi Anggaran dan Sisanya</h4>
            <p class="text-muted small mb-0">Monitoring perbandingan PAGU anggaran, realisasi belanja, dan saldo sisa anggaran</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('laporan.realisasi-anggaran.cetak', request()->query()) }}" target="_blank" class="btn btn-custom-primary">
                <i class="fa-solid fa-print me-1"></i> Cetak / Print Preview
            </a>
            <a href="{{ route('laporan.realisasi-anggaran.cetak', array_merge(request()->query(), ['download' => 'pdf'])) }}" target="_blank" class="btn btn-outline-danger">
                <i class="fa-solid fa-file-pdf me-1"></i> Download PDF
            </a>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-blue">
                <div class="stat-icon"><i class="fa-solid fa-coins"></i></div>
                <div class="stat-title">Total Alokasi PAGU</div>
                <div class="stat-value">Rp {{ number_format($totalPagu, 0, ',', '.') }}</div>
                <div class="stat-desc">Berdasarkan {{ $data->count() }} Pos Anggaran</div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-green">
                <div class="stat-icon"><i class="fa-solid fa-money-bill-transfer"></i></div>
                <div class="stat-title">Total Realisasi</div>
                <div class="stat-value">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</div>
                <div class="stat-desc">Serapan Belanja: <strong>{{ $persenSerapan }}%</strong></div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-amber">
                <div class="stat-icon"><i class="fa-solid fa-piggy-bank"></i></div>
                <div class="stat-title">Sisa Saldo PAGU</div>
                <div class="stat-value">Rp {{ number_format($totalSisa, 0, ',', '.') }}</div>
                <div class="stat-desc">
                    {{ $totalPagu > 0 ? round(($totalSisa / $totalPagu) * 100, 2) : 0 }}% Saldo Tersedia
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-purple">
                <div class="stat-icon"><i class="fa-solid fa-chart-pie"></i></div>
                <div class="stat-title">Tingkat Efektivitas</div>
                <div class="stat-value">{{ $persenSerapan }}%</div>
                <div class="stat-desc">
                    @if($persenSerapan >= 80)
                        <span class="badge bg-success">Tinggi / Optimal</span>
                    @elseif($persenSerapan >= 50)
                        <span class="badge bg-primary">Sedang</span>
                    @else
                        <span class="badge bg-warning text-dark">Rendah / Perlu Dipacu</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card-custom mb-4">
        <div class="card-custom-body">
            <form method="GET" action="{{ route('laporan.realisasi-anggaran') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tahun Anggaran</label>
                    <select name="tahun" class="form-select">
                        <option value="semua" {{ $tahun === 'semua' ? 'selected' : '' }}>-- Semua Tahun --</option>
                        @foreach($daftarTahun as $thn)
                            <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Rekening</label>
                    <select name="kategori_id" class="form-select select2" data-placeholder="-- Semua Kategori --">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                [{{ $kat->kode_kategori }}] {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pencarian Pos Belanja</label>
                    <input type="text" name="q" class="form-control" placeholder="Nama / kode rekening..." value="{{ request('q') }}">
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fa-solid fa-filter me-1"></i> Filter
                        </button>
                        @if(request()->hasAny(['tahun', 'kategori_id', 'q']))
                            <a href="{{ route('laporan.realisasi-anggaran') }}" class="btn btn-outline-secondary" title="Reset Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card-custom">
        <div class="card-custom-header">
            <h5 class="card-custom-title">
                <i class="fa-solid fa-table-list text-primary"></i> Rekapitulasi Realisasi & Sisa Anggaran
                <span class="badge bg-primary-subtle text-primary border ms-2">{{ $data->count() }} Rekening</span>
            </h5>
        </div>
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="10%">Kode Rekening</th>
                            <th width="20%">Nama Rekening Belanja</th>
                            <th width="15%">PPTK</th>
                            <th width="6%" class="text-center">TA</th>
                            <th width="13%" class="text-end">Jumlah PAGU</th>
                            <th width="13%" class="text-end">Realisasi Belanja</th>
                            <th width="13%" class="text-end">Sisa Anggaran</th>
                            <th width="6%" class="text-center">% Serap</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            @php
                                $real = $item->total_realisasi;
                                $sisa = $item->sisa_anggaran;
                                $persen = $item->persentase_realisasi;
                                $namaPptk = $item->nama_pptk;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-monospace fw-bold text-primary">
                                    {{ $item->rekeningBelanja->kode_rekening ?? '-' }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                    <small class="text-muted">{{ $item->rekeningBelanja->kategoriRekening->nama_kategori ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($namaPptk && $namaPptk !== '-')
                                        <div class="fw-semibold text-dark small">
                                            <i class="fa-solid fa-user-tie text-primary me-1"></i> {{ $namaPptk }}
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $item->tahun_anggaran }}</span>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($item->jumlah_pagu, 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold text-success">
                                    Rp {{ number_format($real, 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold text-danger">
                                    Rp {{ number_format($sisa, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <div class="fw-bold text-dark small mb-1">{{ $persen }}%</div>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar {{ $persen >= 80 ? 'bg-success' : ($persen >= 50 ? 'bg-primary' : 'bg-warning') }}" style="width: {{ min($persen, 100) }}%;"></div>
                                    </div>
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
                                <th></th>
                                <th class="text-end">TOTAL:</th>
                                <th class="text-end text-primary">Rp {{ number_format($totalPagu, 0, ',', '.') }}</th>
                                <th class="text-end text-success">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</th>
                                <th class="text-end text-danger">Rp {{ number_format($totalSisa, 0, ',', '.') }}</th>
                                <th class="text-center text-dark">{{ $persenSerapan }}%</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
