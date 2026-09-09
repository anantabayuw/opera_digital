@extends('layouts.app')

@section('title', 'Edit Realisasi Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Realisasi Anggaran</h4>
            <p class="text-muted small mb-0">Perbarui data realisasi: {{ $realisasi->nomor_realisasi }}</p>
        </div>
        <a href="{{ route('transaksi.realisasi.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <form action="{{ route('transaksi.realisasi.update', $realisasi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nomor_realisasi">Nomor Realisasi / SP2D / BKU <span class="text-danger">*</span></label>
                        <input type="text" class="form-control font-monospace" id="nomor_realisasi" name="nomor_realisasi" value="{{ old('nomor_realisasi', $realisasi->nomor_realisasi) }}" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="tanggal_realisasi">Tanggal Realisasi / Pencairan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_realisasi" name="tanggal_realisasi" value="{{ old('tanggal_realisasi', $realisasi->tanggal_realisasi->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="pagu_anggaran_id">Pos PAGU Anggaran <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="pagu_anggaran_id" name="pagu_anggaran_id" data-placeholder="-- Cari & Pilih Pos PAGU --" required>
                            <option value=""></option>
                            @foreach($pagus as $pagu)
                                <option value="{{ $pagu->id }}" {{ old('pagu_anggaran_id', $realisasi->pagu_anggaran_id) == $pagu->id ? 'selected' : '' }}>
                                    [{{ $pagu->tahun_anggaran }}] {{ $pagu->rekeningBelanja->nama_rekening ?? '-' }} (PAGU: Rp {{ number_format($pagu->jumlah_pagu, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="kontrak_id">Terkait Kontrak Kerja (Opsional)</label>
                        <select class="form-select select2" id="kontrak_id" name="kontrak_id" data-placeholder="-- Pilih Kontrak Kerja --">
                            <option value="">-- Tanpa Kontrak (Non-Kontrak / UP / GU) --</option>
                            @foreach($kontraks as $ktr)
                                <option value="{{ $ktr->id }}" data-pagu="{{ $ktr->pagu_anggaran_id }}" data-pagu-nama="{{ $ktr->paguAnggaran->rekeningBelanja->nama_rekening ?? ('PAGU #' . $ktr->pagu_anggaran_id) }}" data-rekanan="{{ $ktr->rekanan_id }}" {{ old('kontrak_id', $realisasi->kontrak_id) == $ktr->id ? 'selected' : '' }}>
                                    {{ $ktr->nomor_kontrak }} - {{ $ktr->nama_pekerjaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Alert Pergeseran Otomatis -->
                    <div class="col-12" id="alertPergeseranOtomatis" style="display: none;">
                        <div class="alert alert-warning border-start border-warning border-4 shadow-sm mb-0">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-shuffle fs-4 me-3 text-warning"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Terdeteksi Realisasi Menggunakan Rekening/PAGU Lain (Pergeseran PAGU)</h6>
                                    <p class="mb-0 small text-dark">
                                        Kontrak ini terdaftar pada <span class="badge bg-secondary fw-semibold" id="labelPaguKontrak">-</span>, namun Anda memilih pos anggaran realisasi <span class="badge bg-primary fw-semibold" id="labelPaguRealisasi">-</span>.
                                        Sistem akan <strong>secara otomatis mencatat & memperbarui Riwayat Pergeseran PAGU</strong> atas transaksi ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="rekanan_id">Pihak Rekanan / Penerima Pembayaran</label>
                        <select class="form-select select2" id="rekanan_id" name="rekanan_id" data-placeholder="-- Cari & Pilih Rekanan --">
                            <option value="">-- Pilih Rekanan (Jika Ada) --</option>
                            @foreach($rekanans as $rek)
                                <option value="{{ $rek->id }}" {{ old('rekanan_id', $realisasi->rekanan_id) == $rek->id ? 'selected' : '' }}>
                                    {{ $rek->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="jenis_pembayaran">Status Pembayaran <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_pembayaran" name="jenis_pembayaran">
                            <option value="Sudah Membayar" {{ old('jenis_pembayaran', $realisasi->jenis_pembayaran ?? 'Sudah Membayar') == 'Sudah Membayar' ? 'selected' : '' }}>Sudah Membayar</option>
                            <option value="Belum Membayar" {{ old('jenis_pembayaran', $realisasi->jenis_pembayaran) == 'Belum Membayar' ? 'selected' : '' }}>Belum Membayar</option>
                        </select>
                        <small class="text-muted">Pilih status apakah dana sudah dicairkan/dibayarkan atau belum.</small>
                    </div>

                    <!-- Jumlah Realisasi Nominal & Realisasi Fisik -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="jumlah_realisasi">Jumlah Realisasi Nominal (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                            <input type="number" step="0.01" min="0" class="form-control fw-bold text-success" id="jumlah_realisasi" name="jumlah_realisasi" value="{{ old('jumlah_realisasi', $realisasi->jumlah_realisasi) }}" required>
                        </div>
                        <small class="text-muted">Nominal anggaran belanja yang dicairkan/dibayarkan.</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="realisasi_fisik_persen">Realisasi Fisik (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" max="100" class="form-control fw-bold text-primary" id="realisasi_fisik_persen" name="realisasi_fisik_persen" value="{{ old('realisasi_fisik_persen', $realisasi->realisasi_fisik_persen) }}" placeholder="Contoh: 25.00">
                            <span class="input-group-text bg-light fw-bold text-dark">%</span>
                        </div>
                        <small class="text-muted">Persentase capaian kemajuan fisik atas pencairan ini (0 - 100%).</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="realisasi_fisik_uraian">Capaian Fisik yang Dibayarkan (Volume / Output Fisik)</label>
                        <input type="text" class="form-control" id="realisasi_fisik_uraian" name="realisasi_fisik_uraian" value="{{ old('realisasi_fisik_uraian', $realisasi->realisasi_fisik_uraian) }}" placeholder="Contoh: Pekerjaan Pondasi Selesai / 5 Unit Komputer / Termin 1 (30%)">
                        <small class="text-muted">Rincian barang/jasa atau tahapan fisik yang didapat dari nominal tersebut.</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="bukti_dokumen">Upload Bukti Dokumen Baru (Opsional)</label>
                        <input type="file" class="form-control" id="bukti_dokumen" name="bukti_dokumen" accept=".pdf,.jpg,.jpeg,.png">
                        @if($realisasi->bukti_dokumen)
                            <small class="text-muted d-block mt-1">
                                <i class="fa-solid fa-paperclip me-1"></i> File saat ini: <a href="{{ asset('storage/' . $realisasi->bukti_dokumen) }}" target="_blank">Lihat Dokumen</a>
                            </small>
                        @endif
                    </div>

                    <!-- Kategori Permasalahan (Autocomplete Dropdown dari Database) -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="kategori_permasalahan_id">
                            <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> Permasalahan / Kendala (Opsional)
                        </label>
                        <select class="form-select select2" id="kategori_permasalahan_id" name="kategori_permasalahan_id" data-placeholder="-- Pilih / Cari Permasalahan --">
                            <option value="">-- Tidak Ada Permasalahan (Lancar) --</option>
                            @foreach($permasalahans as $masalah)
                                <option value="{{ $masalah->id }}" {{ old('kategori_permasalahan_id', $realisasi->kategori_permasalahan_id) == $masalah->id ? 'selected' : '' }}>
                                    {{ $masalah->nama_permasalahan }} {{ $masalah->deskripsi ? ' (' . $masalah->deskripsi . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Pilihan database: Fisik, Dokumen, Lambat, Anggaran, Kontrak, Penyedia.</small>
                    </div>

                    <!-- Uraian Permasalahan / Kendala -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="uraian_permasalahan">Uraian / Rincian Kendala & Solusi</label>
                        <input type="text" class="form-control" id="uraian_permasalahan" name="uraian_permasalahan" value="{{ old('uraian_permasalahan', $realisasi->uraian_permasalahan) }}" placeholder="Contoh: Keterlambatan pasokan material / Menunggu verifikasi berkas LPJ...">
                        <small class="text-muted">Rincian detail kendala lapangan dan langkah tindak lanjut.</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="keterangan">Keterangan / Uraian Pembayaran</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $realisasi->keterangan) }}</textarea>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('transaksi.realisasi.index') }}" class="btn btn-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Realisasi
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
            let selectedKontrak = $('#kontrak_id').find(':selected');
            let kontrakPaguId = selectedKontrak.data('pagu');
            let kontrakPaguNama = selectedKontrak.data('pagu-nama');
            let realisasiPaguId = $('#pagu_anggaran_id').val();
            let realisasiPaguText = $('#pagu_anggaran_id').find(':selected').text().trim();

            if (kontrakPaguId && realisasiPaguId && String(kontrakPaguId) !== String(realisasiPaguId)) {
                $('#labelPaguKontrak').text(kontrakPaguNama || ('PAGU #' + kontrakPaguId));
                $('#labelPaguRealisasi').text(realisasiPaguText || ('PAGU #' + realisasiPaguId));
                $('#alertPergeseranOtomatis').slideDown();
            } else {
                $('#alertPergeseranOtomatis').slideUp();
            }
        }

        $('#kontrak_id').on('change', function() {
            let selected = $(this).find(':selected');
            let paguId = selected.data('pagu');
            let rekananId = selected.data('rekanan');

            if (rekananId) {
                $('#rekanan_id').val(rekananId).trigger('change');
            }
            checkPergeseranAlert();
        });

        $('#pagu_anggaran_id').on('change', function() {
            checkPergeseranAlert();
        });

        // Trigger on initial page load for edit
        setTimeout(checkPergeseranAlert, 300);
    });
</script>
@endpush
