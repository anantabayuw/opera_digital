@extends('layouts.app')

@section('title', 'Buat Kontrak Baru')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Buat Kontrak Pengadaan Baru</h4>
            <p class="text-muted small mb-0">Input data perjanjian kerja / SPK pengadaan barang & jasa</p>
        </div>
        <a href="{{ route('transaksi.kontrak.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Form Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <form action="{{ route('transaksi.kontrak.store') }}" method="POST" id="formKontrak">
                @csrf

                <div class="row g-4">
                    <!-- Info Utama Kontrak -->
                    <div class="col-12 col-md-6">
                        <label class="form-label d-flex align-items-center justify-content-between" for="nomor_kontrak">
                            <span>Nomor Kontrak / SPK <span class="text-danger">*</span></span>
                            <!-- <span class="badge bg-primary-subtle text-primary border"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Dibuat Otomatis</span> -->
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-primary"><i class="fa-solid fa-file-signature"></i></span>
                            <input type="text" class="form-control font-monospace bg-light fw-bold text-dark" id="nomor_kontrak" name="nomor_kontrak" value="{{ old('nomor_kontrak', $nomorOtomatis) }}" readonly required>
                            <button class="btn btn-outline-secondary" type="button" id="btnRefreshNomor" title="Perbarui Nomor Otomatis Sesuai Tanggal">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                        </div>
                        <div class="form-text small text-muted">
                            <i class="fa-solid fa-circle-check text-success me-1"></i> Nomor kontrak digenerate otomatis berdasarkan urutan, bulan Romawi, dan tahun.
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="tanggal_kontrak">Tanggal Kontrak <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_kontrak" name="tanggal_kontrak" value="{{ old('tanggal_kontrak', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="pagu_anggaran_id">Sumber PAGU Anggaran <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="pagu_anggaran_id" name="pagu_anggaran_id" data-placeholder="-- Cari & Pilih PAGU Anggaran --" required>
                            <option value=""></option>
                            @foreach($pagus as $pagu)
                                @php
                                    $paguAsli = (float) $pagu->jumlah_pagu;
                                    $realisasi = (float) $pagu->total_realisasi;
                                    $sisa = (float) $pagu->sisa_anggaran;
                                    $persen = (float) $pagu->persentase_realisasi;
                                @endphp
                                <option value="{{ $pagu->id }}" 
                                    {{ old('pagu_anggaran_id') == $pagu->id ? 'selected' : '' }}
                                    data-id="{{ $pagu->id }}"
                                    data-tahun="{{ $pagu->tahun_anggaran }}"
                                    data-kode="{{ $pagu->rekeningBelanja->kode_rekening ?? '-' }}"
                                    data-rekening="{{ $pagu->rekeningBelanja->nama_rekening ?? '-' }}"
                                    data-pagu-asli="{{ $paguAsli }}"
                                    data-realisasi="{{ $realisasi }}"
                                    data-sisa="{{ $sisa }}"
                                    data-persen="{{ $persen }}">
                                    [{{ $pagu->tahun_anggaran }}] [{{ $pagu->rekeningBelanja->kode_rekening ?? '-' }}] {{ $pagu->rekeningBelanja->nama_rekening ?? '-' }} (Pagu Asli: Rp {{ number_format($paguAsli, 0, ',', '.') }} | Sisa: Rp {{ number_format($sisa, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text small text-muted">
                            <i class="fa-solid fa-circle-info me-1"></i> Pilihan menampilkan alokasi Pagu Asli dan Sisa Pagu setelah dikurangi realisasi.
                        </div>
                    </div>

                    <!-- Pilihan Pihak Rekanan / Vendor (Master vs Manual) -->
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label mb-0 fw-semibold">Pihak Rekanan / Vendor <span class="text-danger">*</span></label>
                            <!-- Tab Switcher -->
                            <div class="btn-group btn-group-sm" role="group" aria-label="Mode Rekanan">
                                <input type="radio" class="btn-check" name="rekanan_tipe" id="tipe_master" value="master" {{ old('rekanan_tipe', 'master') == 'master' ? 'checked' : '' }} autocomplete="off">
                                <label class="btn btn-outline-primary py-1 px-2 small" for="tipe_master">
                                    <i class="fa-solid fa-database me-1"></i> Dari Database
                                </label>

                                <input type="radio" class="btn-check" name="rekanan_tipe" id="tipe_manual" value="manual" {{ old('rekanan_tipe') == 'manual' ? 'checked' : '' }} autocomplete="off">
                                <label class="btn btn-outline-primary py-1 px-2 small" for="tipe_manual">
                                    <i class="fa-solid fa-pen-nib me-1"></i> Teks Bebas
                                </label>
                            </div>
                        </div>

                        <!-- Container 1: Pilih dari Master Rekanan -->
                        <div id="containerRekananMaster" class="{{ old('rekanan_tipe', 'master') == 'master' ? '' : 'd-none' }}">
                            <select class="form-select select2" id="rekanan_id" name="rekanan_id" data-placeholder="-- Cari & Pilih Rekanan / Vendor --">
                                <option value=""></option>
                                @foreach($rekanans as $rek)
                                    <option value="{{ $rek->id }}" 
                                        {{ old('rekanan_id') == $rek->id ? 'selected' : '' }}
                                        data-pimpinan="{{ $rek->nama_pimpinan ?? '-' }}"
                                        data-npwp="{{ $rek->npwp ?? '-' }}"
                                        data-bank="{{ $rek->masterBank->nama_bank ?? $rek->bank ?? '-' }}"
                                        data-rekening="{{ $rek->nomor_rekening ?? '-' }}">
                                        {{ $rek->nama_perusahaan }} {{ $rek->nama_pimpinan ? '(' . $rek->nama_pimpinan . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text small text-muted d-flex justify-content-between align-items-center mt-1">
                                <span><i class="fa-solid fa-circle-info me-1"></i> Pilih dari daftar rekanan terdaftar di sistem.</span>
                                <a href="{{ route('master.rekanan.index') }}" target="_blank" class="text-primary text-decoration-none">
                                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Kelola Master
                                </a>
                            </div>
                        </div>

                        <!-- Container 2: Input Manual Teks Bebas -->
                        <div id="containerRekananManual" class="{{ old('rekanan_tipe') == 'manual' ? '' : 'd-none' }}">
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-building text-primary"></i></span>
                                <input type="text" class="form-control" id="rekanan_nama_manual" name="rekanan_nama_manual" value="{{ old('rekanan_nama_manual') }}" placeholder="Ketik nama perusahaan / vendor...">
                            </div>
                            <div class="form-text small text-muted mt-1">
                                <i class="fa-solid fa-pen me-1"></i> Masukkan nama pihak rekanan/penyedia secara bebas.
                            </div>

                            <!-- Tombol Collapse Detail Tambahan Manual -->
                            <div class="mt-2">
                                <a class="btn btn-sm btn-outline-secondary rounded-2 py-1 px-2 small" data-bs-toggle="collapse" href="#collapseDetailRekananManual" role="button" aria-expanded="false" aria-controls="collapseDetailRekananManual">
                                    <i class="fa-solid fa-sliders me-1"></i> Lengkapi Detail Vendor (Opsional untuk SPK) <i class="fa-solid fa-chevron-down ms-1 small"></i>
                                </a>
                            </div>

                            <!-- Detail Tambahan Manual -->
                            <div class="collapse mt-2 {{ old('rekanan_pimpinan_manual') || old('rekanan_npwp_manual') || old('rekanan_alamat_manual') || old('rekanan_bank_manual') || old('rekanan_rekening_manual') ? 'show' : '' }}" id="collapseDetailRekananManual">
                                <div class="card card-body bg-light border-0 p-3 rounded-3 shadow-none">
                                    <div class="row g-2">
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small text-muted mb-1">Nama Pimpinan / Direktur</label>
                                            <input type="text" class="form-control form-control-sm" name="rekanan_pimpinan_manual" value="{{ old('rekanan_pimpinan_manual') }}" placeholder="Nama Direktur / Penanggung Jawab">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small text-muted mb-1">NPWP Perusahaan</label>
                                            <input type="text" class="form-control form-control-sm" name="rekanan_npwp_manual" value="{{ old('rekanan_npwp_manual') }}" placeholder="Contoh: 01.234.567.8-901.000">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small text-muted mb-1">Alamat Perusahaan</label>
                                            <textarea class="form-control form-control-sm" name="rekanan_alamat_manual" rows="2" placeholder="Alamat lengkap vendor...">{{ old('rekanan_alamat_manual') }}</textarea>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small text-muted mb-1">Nomor Telepon</label>
                                            <input type="text" class="form-control form-control-sm" name="rekanan_telepon_manual" value="{{ old('rekanan_telepon_manual') }}" placeholder="No. Telepon / HP">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small text-muted mb-1">Email</label>
                                            <input type="email" class="form-control form-control-sm" name="rekanan_email_manual" value="{{ old('rekanan_email_manual') }}" placeholder="email@vendor.com">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small text-muted mb-1">Nama Bank Pembayaran</label>
                                            <input type="text" class="form-control form-control-sm" name="rekanan_bank_manual" value="{{ old('rekanan_bank_manual') }}" placeholder="Contoh: Bank Mandiri / BRI / BCA">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label small text-muted mb-1">Nomor Rekening</label>
                                            <input type="text" class="form-control form-control-sm" name="rekanan_rekening_manual" value="{{ old('rekanan_rekening_manual') }}" placeholder="Contoh: 1234567890">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Opsi Simpan ke Master -->
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="simpan_ke_master_rekanan" name="simpan_ke_master_rekanan" value="1" {{ old('simpan_ke_master_rekanan') ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold text-dark" for="simpan_ke_master_rekanan">
                                    Simpan juga ke Master Database Rekanan untuk transaksi berikutnya
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Live Info Box PAGU Terpilih -->
                    <div id="paguInfoCard" class="col-12" style="display: none;">
                        <div class="card border-0 bg-light rounded-3 p-3 border shadow-sm">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary-subtle text-primary border font-monospace" id="cardPaguKode">-</span>
                                    <strong class="text-dark" id="cardPaguNama">-</strong>
                                    <span class="badge bg-secondary-subtle text-secondary" id="cardPaguTahun">-</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3 fw-semibold" id="btnLihatHistoriPagu">
                                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Lihat Riwayat Realisasi Pagu
                                </button>
                            </div>
                            
                            <div class="row g-2 mt-1">
                                <div class="col-12 col-md-4">
                                    <div class="bg-white p-2 rounded-2 border">
                                        <small class="text-muted d-block fw-semibold"><i class="fa-solid fa-vault text-primary me-1"></i> Nilai PAGU Asli</small>
                                        <span class="fw-bold text-primary fs-6" id="cardPaguAsli">Rp 0</span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="bg-white p-2 rounded-2 border">
                                        <small class="text-muted d-block fw-semibold"><i class="fa-solid fa-money-bill-transfer text-warning me-1"></i> Realisasi Terpakai</small>
                                        <span class="fw-bold text-warning-emphasis fs-6" id="cardPaguRealisasi">Rp 0</span>
                                        <small class="text-muted" id="cardPaguPersen">(0%)</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="bg-white p-2 rounded-2 border" id="cardPaguSisaContainer">
                                        <small class="text-muted d-block fw-semibold"><i class="fa-solid fa-wallet text-success me-1"></i> Sisa PAGU Tersedia</small>
                                        <span class="fw-bold text-success fs-6" id="cardPaguSisa">Rp 0</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Alert Real-time jika nilai kontrak > sisa pagu -->
                            <div id="alertPaguMelebihi" class="alert alert-warning border-warning d-flex align-items-center gap-2 mt-3 mb-0 py-2 px-3 rounded-2" style="display: none;">
                                <i class="fa-solid fa-triangle-exclamation text-warning fa-lg"></i>
                                <div class="small fw-semibold text-warning-emphasis">
                                    <strong>Perhatian:</strong> Nilai kontrak yang Anda masukkan (<span id="alertNilaiKontrak">Rp 0</span>) melebihi sisa pagu anggaran yang tersedia (<span id="alertSisaPagu">Rp 0</span>)!
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="nama_pekerjaan">Nama Pekerjaan / Pengadaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_pekerjaan" name="nama_pekerjaan" value="{{ old('nama_pekerjaan') }}" placeholder="Contoh: Pengadaan Server dan Perangkat Jaringan Kantor" required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="nilai_kontrak">Nilai Kontrak (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control fw-bold text-primary" id="nilai_kontrak" name="nilai_kontrak" value="{{ old('nilai_kontrak') }}" placeholder="Contoh: 150000000" required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="jangka_waktu_mulai">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="jangka_waktu_mulai" name="jangka_waktu_mulai" value="{{ old('jangka_waktu_mulai') }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="jangka_waktu_selesai">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="jangka_waktu_selesai" name="jangka_waktu_selesai" value="{{ old('jangka_waktu_selesai') }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="status">Status Kontrak <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="berjalan" {{ old('status') == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-8">
                        <label class="form-label" for="keterangan">Keterangan / Ruang Lingkup</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" placeholder="Catatan tambahan spesifikasi atau milestone...">
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('transaksi.kontrak.index') }}" class="btn btn-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Kontrak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('master.pagu_anggaran.modal_histori')

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let currentPaguId = null;
        let currentSisaPagu = 0;

        function updatePaguCard() {
            let selectedOpt = $('#pagu_anggaran_id').find(':selected');
            let paguId = selectedOpt.val();

            if (!paguId) {
                $('#paguInfoCard').slideUp(150);
                currentPaguId = null;
                currentSisaPagu = 0;
                checkNilaiMelebihi();
                return;
            }

            currentPaguId = paguId;
            let tahun = selectedOpt.data('tahun');
            let kode = selectedOpt.data('kode');
            let rekening = selectedOpt.data('rekening');
            let paguAsli = Number(selectedOpt.data('pagu-asli') || 0);
            let realisasi = Number(selectedOpt.data('realisasi') || 0);
            let sisa = Number(selectedOpt.data('sisa') || 0);
            let persen = Number(selectedOpt.data('persen') || 0);
            currentSisaPagu = sisa;

            $('#cardPaguKode').text(kode);
            $('#cardPaguNama').text(rekening);
            $('#cardPaguTahun').text('TA ' + tahun);
            $('#cardPaguAsli').text(formatRp(paguAsli));
            $('#cardPaguRealisasi').text(formatRp(realisasi));
            $('#cardPaguPersen').text('(' + persen + '% serapan)');
            $('#cardPaguSisa').text(formatRp(sisa));

            if (sisa < 0) {
                $('#cardPaguSisa').removeClass('text-success').addClass('text-danger');
            } else {
                $('#cardPaguSisa').removeClass('text-danger').addClass('text-success');
            }

            $('#paguInfoCard').slideDown(200);
            checkNilaiMelebihi();
        }

        function checkNilaiMelebihi() {
            let nilaiKontrak = Number($('#nilai_kontrak').val() || 0);
            if (currentPaguId && nilaiKontrak > 0 && nilaiKontrak > currentSisaPagu) {
                $('#alertNilaiKontrak').text(formatRp(nilaiKontrak));
                $('#alertSisaPagu').text(formatRp(currentSisaPagu));
                $('#alertPaguMelebihi').show();
            } else {
                $('#alertPaguMelebihi').hide();
            }
        }

        $('#pagu_anggaran_id').on('change', function() {
            updatePaguCard();
        });

        $('#nilai_kontrak').on('input', function() {
            checkNilaiMelebihi();
        });

        $('#btnLihatHistoriPagu').on('click', function() {
            if (currentPaguId) {
                showModalHistoriPagu(currentPaguId);
            }
        });

        // Toggle Mode Rekanan (Master vs Manual)
        function toggleRekananMode() {
            let mode = $('input[name="rekanan_tipe"]:checked').val();
            if (mode === 'manual') {
                $('#containerRekananMaster').addClass('d-none');
                $('#containerRekananManual').removeClass('d-none');
                $('#rekanan_nama_manual').prop('required', true);
                $('#rekanan_id').prop('required', false);
            } else {
                $('#containerRekananManual').addClass('d-none');
                $('#containerRekananMaster').removeClass('d-none');
                $('#rekanan_id').prop('required', true);
                $('#rekanan_nama_manual').prop('required', false);
            }
        }

        $('input[name="rekanan_tipe"]').on('change', function() {
            toggleRekananMode();
        });

        toggleRekananMode();

        // Auto update nomor kontrak via AJAX when date changes or refresh button clicked
        function fetchAutoNomorKontrak() {
            let tanggal = $('#tanggal_kontrak').val();
            let $input = $('#nomor_kontrak');
            let $btn = $('#btnRefreshNomor');
            
            $btn.prop('disabled', true).find('i').addClass('fa-spin');

            $.ajax({
                url: "{{ route('transaksi.kontrak.generate-nomor') }}",
                type: "GET",
                data: { tanggal: tanggal },
                success: function(res) {
                    if (res && res.nomor_kontrak) {
                        $input.val(res.nomor_kontrak);
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).find('i').removeClass('fa-spin');
                }
            });
        }

        $('#tanggal_kontrak').on('change', function() {
            fetchAutoNomorKontrak();
        });

        $('#btnRefreshNomor').on('click', function() {
            fetchAutoNomorKontrak();
        });

        // Trigger on load if pagu is already selected (e.g. old input)
        if ($('#pagu_anggaran_id').val()) {
            updatePaguCard();
        }
    });
</script>
@endpush
