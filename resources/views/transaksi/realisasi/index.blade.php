@extends('layouts.app')

@section('title', 'Transaksi Realisasi Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Transaksi Realisasi Anggaran</h4>
            <p class="text-muted small mb-0">Pencatatan realisasi belanja daerah / SP2D / SPM / BKU</p>
        </div>
        <a href="{{ route('transaksi.realisasi.create') }}" class="btn btn-custom-primary">
            <i class="fa-solid fa-plus me-1"></i> Input Realisasi Baru
        </a>
    </div>

    <!-- Data Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="15%">Nomor & Tgl Realisasi</th>
                            <th width="18%">Pos PAGU / Rekening</th>
                            <th width="16%">Kontrak & Rekanan</th>
                            <th width="18%">Pekerjaan / Keterangan</th>
                            <th width="12%">Status Bayar</th>
                            <th width="13%" class="text-end">Nominal & Fisik</th>
                            <th width="8%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark font-monospace">{{ $item->nomor_realisasi }}</div>
                                    <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> {{ $item->tanggal_realisasi->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark">{{ $item->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                    <small class="text-muted font-monospace">{{ $item->paguAnggaran->rekeningBelanja->kode_rekening ?? '-' }} (TA {{ $item->paguAnggaran->tahun_anggaran ?? '-' }})</small>
                                </td>
                                <td>
                                    @if($item->kontrak)
                                        <div class="small fw-semibold text-primary">
                                            <i class="fa-solid fa-file-contract me-1"></i> {{ $item->kontrak->nomor_kontrak }}
                                        </div>
                                    @endif
                                    @if($item->rekanan)
                                        <div class="small text-muted">
                                            <i class="fa-solid fa-building me-1"></i> {{ $item->rekanan->nama_perusahaan }}
                                        </div>
                                    @else
                                        <span class="text-muted small">Non-Kontrak / Langsung</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->kontrak && $item->kontrak->nama_pekerjaan)
                                        <div class="fw-semibold text-dark mb-1">
                                            <i class="fa-solid fa-briefcase text-primary me-1"></i> {{ $item->kontrak->nama_pekerjaan }}
                                        </div>
                                    @endif
                                    @if($item->keterangan)
                                        <div class="small text-muted text-truncate" style="max-width: 220px;" title="{{ $item->keterangan }}">
                                            {{ $item->keterangan }}
                                        </div>
                                    @elseif(!$item->kontrak || !$item->kontrak->nama_pekerjaan)
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->jenis_pembayaran == 'Belum Membayar')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold">
                                            <i class="fa-solid fa-clock me-1"></i> Belum Membayar
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold">
                                            <i class="fa-solid fa-circle-check me-1"></i> {{ $item->jenis_pembayaran ?: 'Sudah Membayar' }}
                                        </span>
                                    @endif
                                    @if($item->permasalahan)
                                        <div class="mt-1">
                                            <span class="badge bg-warning-subtle text-warning-emphasis border" title="{{ $item->uraian_permasalahan ? 'Kendala: ' . $item->uraian_permasalahan : '' }}">
                                                <i class="fa-solid fa-triangle-exclamation me-1 text-danger"></i> {{ $item->permasalahan }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="fw-bold text-success">
                                        Rp {{ number_format($item->jumlah_realisasi, 0, ',', '.') }}
                                    </div>
                                    @if($item->realisasi_fisik_persen > 0 || $item->realisasi_fisik_uraian)
                                        <div class="small mt-1">
                                            <span class="badge bg-primary-subtle text-primary border" title="{{ $item->realisasi_fisik_uraian }}">
                                                <i class="fa-solid fa-chart-pie me-1"></i> Fisik: {{ number_format($item->realisasi_fisik_persen, 0, ',', '.') }}%
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('transaksi.realisasi.show', $item->id) }}" class="btn btn-outline-info rounded-2 me-1" title="Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transaksi.realisasi.edit', $item->id) }}" class="btn btn-outline-warning rounded-2 me-1" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('transaksi.realisasi.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="Realisasi {{ $item->nomor_realisasi }}" title="Hapus">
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
@endsection
