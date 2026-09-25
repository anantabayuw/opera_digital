@extends('layouts.app')

@section('title', 'Input Realisasi Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Input Realisasi Anggaran</h4>
            <p class="text-muted small mb-0">Pencatatan SP2D, SPM, atau bukti pengeluaran kas belanja</p>
        </div>
        <a href="{{ route('transaksi.realisasi.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Form Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <form action="{{ route('transaksi.realisasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                        <div class="col-12 col-md-6">
                        <label class="form-label" for="kontrak_id">Terkait Kontrak Kerja (Opsional)</label>
                        <select class="form-select select2" id="kontrak_id" name="kontrak_id" data-placeholder="-- Pilih Kontrak Kerja --">
                            <option value="">-- Tanpa Kontrak (Non-Kontrak / UP / GU) --</option>
                            @foreach($kontraks as $ktr)
                                <option value="{{ $ktr->id }}" 
                                    data-pagu="{{ $ktr->pagu_anggaran_id }}" 
                                    data-pagu-nama="[{{ $ktr->paguAnggaran->tahun_anggaran ?? '-' }}] {{ $ktr->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}"
                                    data-rekanan="{{ $ktr->rekanan_id }}" 
                                    {{ old('kontrak_id') == $ktr->id ? 'selected' : '' }}>
                                    {{ $ktr->nomor_kontrak }} - {{ $ktr->nama_pekerjaan }} (Sisa: Rp {{ number_format($ktr->sisa_pembayaran, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Nomor & Tanggal Realisasi -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nomor_realisasi">Nomor Realisasi / SP2D / BKU <span class="text-danger">*</span></label>
                        <input type="text" class="form-control font-monospace" id="nomor_realisasi" name="nomor_realisasi" value="{{ old('nomor_realisasi') }}" placeholder="Contoh: SP2D/003/LS/VIII/2026" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="tanggal_realisasi">Tanggal Realisasi / Pencairan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_realisasi" name="tanggal_realisasi" value="{{ old('tanggal_realisasi', date('Y-m-d')) }}" required>
                    </div>

                    <!-- Hubungan ke PAGU & Kontrak -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="pagu_anggaran_id">Pos PAGU Anggaran <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="pagu_anggaran_id" name="pagu_anggaran_id" disabled data-placeholder="-- Cari & Pilih Pos PAGU --" required>
                            <option value=""></option>
                            @foreach($pagus as $pagu)
                                <option value="{{ $pagu->id }}" {{ old('pagu_anggaran_id') == $pagu->id ? 'selected' : '' }}>
                                    [{{ $pagu->tahun_anggaran }}] {{ $pagu->rekeningBelanja->nama_rekening ?? '-' }} (Sisa: Rp {{ number_format($pagu->sisa_anggaran, 0, ',', '.') }}) 
                                </option>
                            @endforeach
                        </select>
                    </div>

                

                    <!-- Alert Pergeseran Otomatis jika PAGU berbeda -->
                    <div id="alertPergeseranOtomatis" class="col-12" style="display: none;">
                        <div class="alert alert-info border-info d-flex align-items-center gap-3 py-2 px-3 rounded-3 mb-0">
                            <div class="rounded-circle bg-info bg-opacity-25 p-2 text-info">
                                <i class="fa-solid fa-arrow-right-arrow-left fa-lg"></i>
                            </div>
                            <div>
                                <strong class="text-dark d-block small">Pemberitahuan Pergeseran PAGU Otomatis:</strong>
                                <span class="small text-muted">
                                    Realisasi ini dicairkan dari pos PAGU berbeda dengan PAGU asli kontrak (<span class="fw-bold text-dark" id="infoPaguAsliKontrak">-</span>). Sistem akan mencatat transaksi <strong>Pergeseran PAGU secara otomatis</strong> pada menu Transaksi Pergeseran.
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Rekanan Penerima -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="rekanan_id">Vendor</label>
                        <select disabled class="form-select select2" id="rekanan_id" name="rekanan_id" data-placeholder="-- Cari & Pilih Rekanan --">
                            <option value="">-- Pilih Rekanan (Jika Ada) --</option>
                            @foreach($rekanans as $rek)
                                <option value="{{ $rek->id }}" {{ old('rekanan_id') == $rek->id ? 'selected' : '' }}>
                                    {{ $rek->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="jenis_pembayaran">Status Pembayaran <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_pembayaran" name="jenis_pembayaran">
                            <option value="Sudah Membayar" {{ old('jenis_pembayaran', 'Sudah Membayar') == 'Sudah Membayar' ? 'selected' : '' }}>Sudah Membayar</option>
                            <option value="Belum Membayar" {{ old('jenis_pembayaran') == 'Belum Membayar' ? 'selected' : '' }}>Belum Membayar</option>
                        </select>
                        <small class="text-muted">Pilih status apakah dana sudah dicairkan/dibayarkan atau belum.</small>
                    </div>

                    <!-- Jumlah Realisasi Nominal & Realisasi Fisik -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="jumlah_realisasi">Jumlah Realisasi Nominal (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                            <input type="number" step="0.01" min="0" class="form-control fw-bold text-success" id="jumlah_realisasi" name="jumlah_realisasi" value="{{ old('jumlah_realisasi') }}" placeholder="Contoh: 50000000" required>
                        </div>
                        <small class="text-muted">Nominal anggaran belanja yang dicairkan/dibayarkan.</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="realisasi_fisik_persen">Realisasi Fisik (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" max="100" class="form-control fw-bold text-primary" id="realisasi_fisik_persen" name="realisasi_fisik_persen" value="{{ old('realisasi_fisik_persen') }}" placeholder="Contoh: 25.00">
                            <span class="input-group-text bg-light fw-bold text-dark">%</span>
                        </div>
                        <small class="text-muted">Persentase capaian kemajuan fisik atas pencairan ini (0 - 100%).</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="realisasi_fisik_uraian">Capaian Fisik yang Dibayarkan (Volume / Output Fisik)</label>
                        <input type="text" class="form-control" id="realisasi_fisik_uraian" name="realisasi_fisik_uraian" value="{{ old('realisasi_fisik_uraian') }}" placeholder="Contoh: Pekerjaan Pondasi Selesai / 5 Unit Komputer / Termin 1 (30%)">
                        <small class="text-muted">Rincian barang/jasa atau tahapan fisik yang didapat dari nominal tersebut.</small>
                    </div>

                    <!-- File Bukti -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="bukti_dokumen">Upload Bukti Dokumen / SP2D / BAST (PDF/JPG/PNG, Max 5MB)</label>
                        <input type="file" class="form-control" id="bukti_dokumen" name="bukti_dokumen" accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    <!-- Kategori Permasalahan (Autocomplete Dropdown dari Database) -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="kategori_permasalahan_id">
                            <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> Permasalahan / Kendala (Opsional)
                        </label>
                        <select class="form-select select2" id="kategori_permasalahan_id" name="kategori_permasalahan_id" data-placeholder="-- Pilih / Cari Permasalahan --">
                            <option value="">-- Tidak Ada Permasalahan (Lancar) --</option>
                            @foreach($permasalahans as $masalah)
                                <option value="{{ $masalah->id }}" {{ old('kategori_permasalahan_id') == $masalah->id ? 'selected' : '' }}>
                                    {{ $masalah->nama_permasalahan }} 
                                    <!-- {{ $masalah->deskripsi ? ' (' . $masalah->deskripsi . ')' : '' }} -->
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Pilihan database: Fisik, Dokumen, Lambat, Anggaran, Kontrak, Penyedia.</small>
                    </div>

                    <!-- Uraian Permasalahan / Kendala -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="uraian_permasalahan">Uraian / Rincian Kendala & Solusi</label>
                        <input type="text" class="form-control" id="uraian_permasalahan" name="uraian_permasalahan" value="{{ old('uraian_permasalahan') }}" placeholder="Contoh: Keterlambatan pasokan material / Menunggu verifikasi berkas LPJ...">
                        <small class="text-muted">Rincian detail kendala lapangan dan langkah tindak lanjut.</small>
                    </div>

                    <!-- Keterangan -->
                    <div class="col-12">
                        <label class="form-label" for="keterangan">Keterangan / Uraian Pembayaran</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Uraian pembayaran belanja atau peruntukan pencairan dana...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('transaksi.realisasi.index') }}" class="btn btn-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Realisasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        function checkPergeseranAlert() {
            let ktrSelected = $('#kontrak_id').find(':selected');
            let ktrId = ktrSelected.val();
            let ktrPaguId = ktrSelected.data('pagu');
            let ktrPaguNama = ktrSelected.data('pagu-nama');
            let selectedPaguId = $('#pagu_anggaran_id').val();

            if (ktrId && ktrPaguId && selectedPaguId && String(selectedPaguId) !== String(ktrPaguId)) {
                $('#infoPaguAsliKontrak').text(ktrPaguNama || '-');
                $('#alertPergeseranOtomatis').slideDown(200);
            } else {
                $('#alertPergeseranOtomatis').slideUp(150);
            }
        }

        $('#kontrak_id').on('change', function() {
            let selected = $(this).find(':selected');
            let paguId = selected.data('pagu');
            let rekananId = selected.data('rekanan');

            if (paguId) {
                $('#pagu_anggaran_id').val(paguId).trigger('change');
            }
            if (rekananId) {
                $('#rekanan_id').val(rekananId).trigger('change');
            }
            checkPergeseranAlert();
        });

        $('#pagu_anggaran_id').on('change', function() {
            checkPergeseranAlert();
        });

        checkPergeseranAlert();
    });
</script>
@endpush
