@extends('layouts.app')

@section('title', 'Laporan Monitoring Status Kontrak')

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
            <h4 class="fw-bold text-dark mb-1">Laporan Status Kontrak Pekerjaan</h4>
            <p class="text-muted small mb-0">Monitoring status penyelesaian kontrak, SPK pengadaan, realisasi pencairan, dan sisa kewajiban</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('laporan.kontrak.cetak', request()->query()) }}" target="_blank" class="btn btn-custom-primary">
                <i class="fa-solid fa-print me-1"></i> Cetak / Print Preview
            </a>
            <a href="{{ route('laporan.kontrak.cetak', array_merge(request()->query(), ['download' => 'pdf'])) }}" target="_blank" class="btn btn-outline-danger">
                <i class="fa-solid fa-file-pdf me-1"></i> Download PDF
            </a>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-purple">
                <div class="stat-icon"><i class="fa-solid fa-file-contract"></i></div>
                <div class="stat-title">Total Kontrak</div>
                <div class="stat-value">{{ $countTotal }} Kontrak</div>
                <div class="stat-desc">Nilai: Rp {{ number_format($totalNilaiKontrak, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-green">
                <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-title">Kontrak Selesai</div>
                <div class="stat-value">{{ $countSelesai }} Selesai</div>
                <div class="stat-desc">
                    {{ $countTotal > 0 ? round(($countSelesai / $countTotal) * 100, 1) : 0 }}% Dari Seluruh Kontrak
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-blue">
                <div class="stat-icon"><i class="fa-solid fa-spinner"></i></div>
                <div class="stat-title">Belum Selesai (Berjalan)</div>
                <div class="stat-value">{{ $countBerjalan }} Pekerjaan</div>
                <div class="stat-desc">Dalam Proses Pengerjaan / Tagihan</div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card bg-grad-amber">
                <div class="stat-icon"><i class="fa-solid fa-money-check-dollar"></i></div>
                <div class="stat-title">Sisa Pembayaran</div>
                <div class="stat-value">Rp {{ number_format($totalSisa, 0, ',', '.') }}</div>
                <div class="stat-desc">Telah Dibayar: Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card-custom mb-4">
        <div class="card-custom-body">
            <form method="GET" action="{{ route('laporan.kontrak') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Status Kontrak</label>
                    <select name="status" class="form-select">
                        <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>-- Semua Status --</option>
                        <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="berjalan" {{ $status === 'berjalan' ? 'selected' : '' }}>Belum Selesai (Berjalan)</option>
                        <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="semua">-- Semua --</option>
                        @foreach($daftarTahun as $thn)
                            <option value="{{ $thn }}" {{ request('tahun') == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tgl Kontrak Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tgl Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fa-solid fa-filter me-1"></i> Filter
                        </button>
                        @if(request()->hasAny(['status', 'tahun', 'tanggal_mulai', 'tanggal_selesai', 'q']))
                            <a href="{{ route('laporan.kontrak') }}" class="btn btn-outline-secondary" title="Reset Filter">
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
                <i class="fa-solid fa-table-list text-primary"></i> Data Status Kontrak Kerja
                <span class="badge bg-primary-subtle text-primary border ms-2">{{ $data->count() }} Kontrak</span>
            </h5>
        </div>
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">No. Kontrak & Tgl</th>
                            <th width="22%">Pekerjaan & Rekanan</th>
                            <th width="14%">Pos PAGU</th>
                            <th width="13%" class="text-end">Nilai Kontrak</th>
                            <th width="13%" class="text-end">Realisasi / Sisa</th>
                            <th width="10%">Jangka Waktu</th>
                            <th width="8%" class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            @php
                                $real = $item->total_realisasi;
                                $sisa = $item->sisa_pembayaran;
                                $persen = $item->persentase_realisasi;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-primary font-monospace">{{ $item->nomor_kontrak }}</div>
                                    <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> {{ $item->tanggal_kontrak->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-1">{{ $item->nama_pekerjaan }}</div>
                                    <span class="badge bg-light text-dark border">
                                        <i class="fa-solid fa-building text-primary me-1"></i> {{ $item->nama_rekanan }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark">{{ $item->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                    <div class="text-muted small">
                                        <span>TA {{ $item->paguAnggaran->tahun_anggaran ?? '-' }}</span>
                                        @if($item->nama_pptk && $item->nama_pptk !== '-')
                                            &bull; <span class="text-primary fw-medium"><i class="fa-solid fa-user-tie me-1"></i>{{ $item->nama_pptk }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    <div class="fw-semibold text-success">Rp {{ number_format($real, 0, ',', '.') }}</div>
                                    <small class="text-danger">Sisa: Rp {{ number_format($sisa, 0, ',', '.') }}</small>
                                    <div class="progress mt-1" style="height: 4px;">
                                        <div class="progress-bar bg-success" style="width: {{ min($persen, 100) }}%;"></div>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted d-block">Mulai: {{ $item->jangka_waktu_mulai ? $item->jangka_waktu_mulai->format('d/m/Y') : '-' }}</small>
                                    <small class="text-muted d-block">Selesai: {{ $item->jangka_waktu_selesai ? $item->jangka_waktu_selesai->format('d/m/Y') : '-' }}</small>
                                </td>
                                <td class="text-center">
                                    @if($item->status == 'selesai')
                                        <span class="badge bg-success-subtle text-success border px-2 py-1">
                                            <i class="fa-solid fa-check me-1"></i> Selesai
                                        </span>
                                    @elseif($item->status == 'berjalan')
                                        <span class="badge bg-primary-subtle text-primary border px-2 py-1">
                                            <i class="fa-solid fa-spinner me-1"></i> Berjalan
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border px-2 py-1">
                                            <i class="fa-solid fa-xmark me-1"></i> Batal
                                        </span>
                                    @endif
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
                                <th class="text-end">TOTAL KESELURUHAN:</th>
                                <th class="text-end text-primary">Rp {{ number_format($totalNilaiKontrak, 0, ',', '.') }}</th>
                                <th class="text-end text-success">
                                    Rp {{ number_format($totalRealisasi, 0, ',', '.') }}<br>
                                    <small class="text-danger">Sisa: Rp {{ number_format($totalSisa, 0, ',', '.') }}</small>
                                </th>
                                <th></th>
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
