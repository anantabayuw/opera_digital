@extends('layouts.app')

@section('title', 'Edit Kontrak')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Kontrak Pengadaan</h4>
            <p class="text-muted small mb-0">Perbarui data kontrak: {{ $kontrak->nomor_kontrak }}</p>
        </div>
        <a href="{{ route('transaksi.kontrak.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <form action="{{ route('transaksi.kontrak.update', $kontrak->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nomor_kontrak">Nomor Kontrak / SPK <span class="text-danger">*</span></label>
                        <input type="text" class="form-control font-monospace" id="nomor_kontrak" name="nomor_kontrak" value="{{ old('nomor_kontrak', $kontrak->nomor_kontrak) }}" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="tanggal_kontrak">Tanggal Kontrak <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_kontrak" name="tanggal_kontrak" value="{{ old('tanggal_kontrak', $kontrak->tanggal_kontrak->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="pagu_anggaran_id">Sumber PAGU Anggaran <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="pagu_anggaran_id" name="pagu_anggaran_id" data-placeholder="-- Cari & Pilih PAGU Anggaran --" required>
                            <option value=""></option>
                            @foreach($pagus as $pagu)
                                <option value="{{ $pagu->id }}" {{ old('pagu_anggaran_id', $kontrak->pagu_anggaran_id) == $pagu->id ? 'selected' : '' }}>
                                    [{{ $pagu->tahun_anggaran }}] {{ $pagu->rekeningBelanja->nama_rekening ?? '-' }} (PAGU: Rp {{ number_format($pagu->jumlah_pagu, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="rekanan_id">Pihak Rekanan / Vendor <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="rekanan_id" name="rekanan_id" data-placeholder="-- Cari & Pilih Rekanan / Vendor --" required>
                            <option value=""></option>
                            @foreach($rekanans as $rek)
                                <option value="{{ $rek->id }}" {{ old('rekanan_id', $kontrak->rekanan_id) == $rek->id ? 'selected' : '' }}>
                                    {{ $rek->nama_perusahaan }} {{ $rek->nama_pimpinan ? '(' . $rek->nama_pimpinan . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="nama_pekerjaan">Nama Pekerjaan / Pengadaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_pekerjaan" name="nama_pekerjaan" value="{{ old('nama_pekerjaan', $kontrak->nama_pekerjaan) }}" required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="nilai_kontrak">Nilai Kontrak (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control fw-bold text-primary" id="nilai_kontrak" name="nilai_kontrak" value="{{ old('nilai_kontrak', $kontrak->nilai_kontrak) }}" required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="jangka_waktu_mulai">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="jangka_waktu_mulai" name="jangka_waktu_mulai" value="{{ old('jangka_waktu_mulai', $kontrak->jangka_waktu_mulai ? $kontrak->jangka_waktu_mulai->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="jangka_waktu_selesai">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="jangka_waktu_selesai" name="jangka_waktu_selesai" value="{{ old('jangka_waktu_selesai', $kontrak->jangka_waktu_selesai ? $kontrak->jangka_waktu_selesai->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="status">Status Kontrak <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="berjalan" {{ old('status', $kontrak->status) == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                            <option value="selesai" {{ old('status', $kontrak->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status', $kontrak->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-8">
                        <label class="form-label" for="keterangan">Keterangan / Ruang Lingkup</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" value="{{ old('keterangan', $kontrak->keterangan) }}">
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('transaksi.kontrak.index') }}" class="btn btn-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Kontrak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
