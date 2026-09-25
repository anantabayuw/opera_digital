@extends('layouts.app')

@section('title', 'Transaksi Kontrak')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Transaksi Barang dan Jasa</h4>
            <p class="text-muted small mb-0">Daftar kontrak kerja, SPK, dan perjanjian pengadaan dengan pihak ketiga</p>
        </div>
        <a href="{{ route('transaksi.kontrak.create') }}" class="btn btn-custom-primary">
            <i class="fa-solid fa-plus me-1"></i> Tambah Belanja Baru
        </a>
    </div>

    <!-- Data Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="18%">Nomor & Tgl Kontrak</th>
                            <th width="22%">Pekerjaan & Rekanan</th>
                            <th width="15%">PAGU Terkait</th>
                            <th width="14%" class="text-end">Nilai Kontrak</th>
                            <th width="14%" class="text-end">Realisasi / Sisa</th>
                            <th width="7%" class="text-center">Status</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            @php
                                $totalReal = $item->total_realisasi;
                                $sisaBayar = $item->sisa_pembayaran;
                                $persenReal = $item->persentase_realisasi;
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
                                        <i class="fa-solid fa-building me-1 text-primary"></i> {{ $item->nama_rekanan }}
                                        @if($item->is_rekanan_manual)
                                            <span class="badge bg-secondary-subtle text-secondary border ms-1" style="font-size: 0.7rem;">Manual</span>
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark">{{ $item->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}</div>
                                    <small class="text-muted">TA {{ $item->paguAnggaran->tahun_anggaran ?? '-' }}</small>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    <div class="fw-semibold text-success">Rp {{ number_format($totalReal, 0, ',', '.') }}</div>
                                    <small class="text-muted">Sisa: Rp {{ number_format($sisaBayar, 0, ',', '.') }}</small>
                                    <div class="progress mt-1" style="height: 4px;">
                                        <div class="progress-bar bg-success" style="width: {{ min($persenReal, 100) }}%;"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($item->status == 'berjalan')
                                        <span class="badge bg-primary-subtle text-primary border px-2 py-1">Berjalan</span>
                                    @elseif($item->status == 'selesai')
                                        <span class="badge bg-success-subtle text-success border px-2 py-1">Selesai</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border px-2 py-1">Batal</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('transaksi.kontrak.cetak', $item->id) }}" target="_blank" class="btn btn-outline-primary rounded-2 me-1" title="Cetak Surat Perjanjian">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                        <a href="{{ route('transaksi.kontrak.show', $item->id) }}" class="btn btn-outline-info rounded-2 me-1" title="Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transaksi.kontrak.edit', $item->id) }}" class="btn btn-outline-warning rounded-2 me-1" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('transaksi.kontrak.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="Kontrak {{ $item->nomor_kontrak }}" title="Hapus">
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
