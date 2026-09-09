@extends('layouts.app')

@section('title', 'Transaksi Pergeseran PAGU Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Transaksi Pergeseran PAGU Anggaran</h4>
            <p class="text-muted small mb-0">Pencatatan mutasi pengalihan anggaran antar pos PAGU Belanja</p>
        </div>
        <a href="{{ route('transaksi.pergeseran-pagu.create') }}" class="btn btn-custom-primary">
            <i class="fa-solid fa-plus me-1"></i> Catat Pergeseran Baru
        </a>
    </div>

    @php
        $totalNominalPergeseran = $data->sum('nominal_pergeseran');
        $totalTransaksi = $data->count();
    @endphp

    <!-- Stat Ringkasan -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6">
            <div class="stat-card bg-grad-purple">
                <div class="stat-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                <div class="stat-title">Total Transaksi Pergeseran</div>
                <div class="stat-value">{{ $totalTransaksi }} Kali</div>
                <div class="stat-desc"><i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat mutasi antar pagu anggaran</div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="stat-card bg-grad-blue">
                <div class="stat-icon"><i class="fa-solid fa-money-bill-transfer"></i></div>
                <div class="stat-title">Total Nominal Dialihkan</div>
                <div class="stat-value">Rp {{ number_format($totalNominalPergeseran, 0, ',', '.') }}</div>
                <div class="stat-desc"><i class="fa-solid fa-vault me-1"></i> Total akumulasi dana yang digeser</div>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="16%">Nomor & Tgl Pergeseran</th>
                            <th width="22%">Pos PAGU Sumber (Asal)</th>
                            <th width="22%">Pos PAGU Penerima (Tujuan)</th>
                            <th width="14%" class="text-end">Nominal Digeser</th>
                            <th width="12%">Dasar Perubahan</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark font-monospace">{{ $item->nomor_pergeseran }}</div>
                                    <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> {{ $item->tanggal_pergeseran->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-danger">
                                        <i class="fa-solid fa-arrow-up-from-bracket me-1"></i>
                                        [{{ $item->paguAsal->tahun_anggaran ?? '-' }}] {{ $item->paguAsal->rekeningBelanja->nama_rekening ?? '-' }}
                                    </div>
                                    <small class="text-muted font-monospace">{{ $item->paguAsal->rekeningBelanja->kode_rekening ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-success">
                                        <i class="fa-solid fa-arrow-down-to-bracket me-1"></i>
                                        [{{ $item->paguTujuan->tahun_anggaran ?? '-' }}] {{ $item->paguTujuan->rekeningBelanja->nama_rekening ?? '-' }}
                                    </div>
                                    <small class="text-muted font-monospace">{{ $item->paguTujuan->rekeningBelanja->kode_rekening ?? '-' }}</small>
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    Rp {{ number_format($item->nominal_pergeseran, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($item->realisasi_anggaran_id)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">
                                            <i class="fa-solid fa-bolt me-1"></i> Realisasi Otomatis
                                        </span>
                                    @endif
                                    @if($item->dasar_pergeseran)
                                        <div class="small fw-semibold text-dark text-truncate" style="max-width: 170px;" title="{{ $item->dasar_pergeseran }}">
                                            @if($item->realisasi_anggaran_id)
                                                <a href="{{ route('transaksi.realisasi.show', $item->realisasi_anggaran_id) }}" class="text-decoration-none text-primary fw-bold" title="Lihat Transaksi Realisasi">
                                                    {{ $item->dasar_pergeseran }} <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                                                </a>
                                            @else
                                                {{ $item->dasar_pergeseran }}
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                    @if($item->bukti_dokumen)
                                        <div class="mt-1">
                                            <a href="{{ asset('storage/' . $item->bukti_dokumen) }}" target="_blank" class="badge bg-light text-primary border text-decoration-none">
                                                <i class="fa-solid fa-paperclip me-1"></i> Dokumen
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('transaksi.pergeseran-pagu.cetak', $item->id) }}" target="_blank" class="btn btn-outline-primary rounded-2 me-1" title="Cetak Berita Acara">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                        <a href="{{ route('transaksi.pergeseran-pagu.show', $item->id) }}" class="btn btn-outline-info rounded-2 me-1" title="Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transaksi.pergeseran-pagu.edit', $item->id) }}" class="btn btn-outline-warning rounded-2 me-1" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('transaksi.pergeseran-pagu.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-outline-danger rounded-2 btn-delete-confirm" data-title="Pergeseran {{ $item->nomor_pergeseran }}" title="Hapus">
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
