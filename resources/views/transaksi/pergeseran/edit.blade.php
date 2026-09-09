@extends('layouts.app')

@section('title', 'Edit Pergeseran PAGU Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Pergeseran PAGU Anggaran</h4>
            <p class="text-muted small mb-0">Perbarui data pergeseran: {{ $pergeseranPagu->nomor_pergeseran }}</p>
        </div>
        <a href="{{ route('transaksi.pergeseran-pagu.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Form Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <form action="{{ route('transaksi.pergeseran-pagu.update', $pergeseranPagu->id) }}" method="POST" enctype="multipart/form-data" id="formPergeseranEdit">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Nomor & Tanggal Pergeseran -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nomor_pergeseran">Nomor Dokumen / SK Pergeseran <span class="text-danger">*</span></label>
                        <input type="text" class="form-control font-monospace" id="nomor_pergeseran" name="nomor_pergeseran" value="{{ old('nomor_pergeseran', $pergeseranPagu->nomor_pergeseran) }}" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="tanggal_pergeseran">Tanggal Pergeseran / Penetapan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_pergeseran" name="tanggal_pergeseran" value="{{ old('tanggal_pergeseran', $pergeseranPagu->tanggal_pergeseran->format('Y-m-d')) }}" required>
                    </div>

                    <!-- PAGU Sumber (Asal) -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="pagu_anggaran_asal_id">
                            <i class="fa-solid fa-arrow-up-from-bracket text-danger me-1"></i>
                            PAGU Sumber (Dana Berkurang) <span class="text-danger">*</span>
                        </label>
                        <select class="form-select select2" id="pagu_anggaran_asal_id" name="pagu_anggaran_asal_id" data-placeholder="-- Pilih Pos PAGU Asal (Sumber Dana) --" required>
                            <option value=""></option>
                            @foreach($pagus as $pagu)
                                @php
                                    $sisa = (float) $pagu->sisa_anggaran;
                                    $paguTotal = (float) $pagu->jumlah_pagu;
                                @endphp
                                <option value="{{ $pagu->id }}" 
                                    {{ old('pagu_anggaran_asal_id', $pergeseranPagu->pagu_anggaran_asal_id) == $pagu->id ? 'selected' : '' }}
                                    data-id="{{ $pagu->id }}"
                                    data-tahun="{{ $pagu->tahun_anggaran }}"
                                    data-kode="{{ $pagu->rekeningBelanja->kode_rekening ?? '-' }}"
                                    data-rekening="{{ $pagu->rekeningBelanja->nama_rekening ?? '-' }}"
                                    data-pagu="{{ $paguTotal }}"
                                    data-sisa="{{ $sisa }}">
                                    [{{ $pagu->tahun_anggaran }}] {{ $pagu->rekeningBelanja->kode_rekening ?? '-' }} - {{ $pagu->rekeningBelanja->nama_rekening ?? '-' }} (Sisa: Rp {{ number_format($sisa, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- PAGU Penerima (Tujuan) -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="pagu_anggaran_tujuan_id">
                            <i class="fa-solid fa-arrow-down-to-bracket text-success me-1"></i>
                            PAGU Penerima (Dana Bertambah) <span class="text-danger">*</span>
                        </label>
                        <select class="form-select select2" id="pagu_anggaran_tujuan_id" name="pagu_anggaran_tujuan_id" data-placeholder="-- Pilih Pos PAGU Tujuan (Penerima) --" required>
                            <option value=""></option>
                            @foreach($pagus as $pagu)
                                @php
                                    $sisa = (float) $pagu->sisa_anggaran;
                                    $paguTotal = (float) $pagu->jumlah_pagu;
                                @endphp
                                <option value="{{ $pagu->id }}" 
                                    {{ old('pagu_anggaran_tujuan_id', $pergeseranPagu->pagu_anggaran_tujuan_id) == $pagu->id ? 'selected' : '' }}
                                    data-id="{{ $pagu->id }}"
                                    data-tahun="{{ $pagu->tahun_anggaran }}"
                                    data-kode="{{ $pagu->rekeningBelanja->kode_rekening ?? '-' }}"
                                    data-rekening="{{ $pagu->rekeningBelanja->nama_rekening ?? '-' }}"
                                    data-pagu="{{ $paguTotal }}"
                                    data-sisa="{{ $sisa }}">
                                    [{{ $pagu->tahun_anggaran }}] {{ $pagu->rekeningBelanja->kode_rekening ?? '-' }} - {{ $pagu->rekeningBelanja->nama_rekening ?? '-' }} (PAGU Saat Ini: Rp {{ number_format($paguTotal, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nominal Pergeseran -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nominal_pergeseran">Nominal Pergeseran (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                            <input type="number" step="0.01" class="form-control fw-bold text-primary" id="nominal_pergeseran" name="nominal_pergeseran" value="{{ old('nominal_pergeseran', $pergeseranPagu->nominal_pergeseran) }}" required>
                        </div>
                    </div>

                    <!-- Dasar Pergeseran -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="dasar_pergeseran">Dasar Hukum / Surat Perintah Pergeseran</label>
                        <input type="text" class="form-control" id="dasar_pergeseran" name="dasar_pergeseran" value="{{ old('dasar_pergeseran', $pergeseranPagu->dasar_pergeseran) }}">
                    </div>

                    <!-- File Bukti -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="bukti_dokumen">Upload Dokumen Baru (Opsional)</label>
                        <input type="file" class="form-control" id="bukti_dokumen" name="bukti_dokumen" accept=".pdf,.jpg,.jpeg,.png">
                        @if($pergeseranPagu->bukti_dokumen)
                            <small class="text-muted d-block mt-1">
                                <i class="fa-solid fa-paperclip me-1"></i> File saat ini: <a href="{{ asset('storage/' . $pergeseranPagu->bukti_dokumen) }}" target="_blank">Lihat Dokumen</a>
                            </small>
                        @endif
                    </div>

                    <!-- Keterangan -->
                    <div class="col-12">
                        <label class="form-label" for="keterangan">Keterangan / Alasan Pergeseran Anggaran</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $pergeseranPagu->keterangan) }}</textarea>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('transaksi.pergeseran-pagu.index') }}" class="btn btn-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Pergeseran PAGU
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
