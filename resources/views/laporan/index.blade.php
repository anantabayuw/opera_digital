@extends('layouts.app')

@section('title', 'Laporan Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Laporan Realisasi Anggaran</h4>
            <p class="text-muted small mb-0">Modul pelaporan dan rekapitulasi realisasi belanja daerah</p>
        </div>
    </div>

    <!-- Clean Placeholder Card -->
    <div class="card-custom">
        <div class="card-custom-body text-center py-5">
            <div class="my-4">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #e0e7ff, #ede9fe); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-file-invoice-dollar text-primary" style="font-size: 36px;"></i>
                </div>
            </div>
            <h5 class="fw-bold text-dark mb-2">Halaman Laporan</h5>
            <p class="text-muted mx-auto" style="max-width: 480px;">
                Menu Laporan saat ini dikosongkan sesuai spesifikasi. Fitur cetak rekapitulasi PAGU, serapan anggaran, dan ekspor data akan diintegrasikan di halaman ini.
            </p>
            <div class="d-flex justify-content-center gap-2 mt-4">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-gauge-high me-1"></i> Kembali ke Dashboard
                </a>
                <a href="{{ route('transaksi.realisasi.index') }}" class="btn btn-custom-primary rounded-pill px-4">
                    <i class="fa-solid fa-money-bill-transfer me-1"></i> Lihat Data Realisasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
