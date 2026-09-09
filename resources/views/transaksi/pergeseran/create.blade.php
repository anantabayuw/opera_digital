@extends('layouts.app')

@section('title', 'Input Pergeseran PAGU Anggaran')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Input Pergeseran PAGU Anggaran</h4>
            <p class="text-muted small mb-0">Pencatatan mutasi pengalihan anggaran belanja dari Pos Sumber ke Pos Tujuan</p>
        </div>
        <a href="{{ route('transaksi.pergeseran-pagu.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Form Card -->
    <div class="card-custom">
        <div class="card-custom-body">
            <form action="{{ route('transaksi.pergeseran-pagu.store') }}" method="POST" enctype="multipart/form-data" id="formPergeseran">
                @csrf

                <div class="row g-4">
                    <!-- Nomor & Tanggal Pergeseran -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nomor_pergeseran">Nomor Dokumen / SK Pergeseran <span class="text-danger">*</span></label>
                        <input type="text" class="form-control font-monospace" id="nomor_pergeseran" name="nomor_pergeseran" value="{{ old('nomor_pergeseran') }}" placeholder="Contoh: PGS/2026/001 atau SK-PERUB/04/2026" required>
                        <small class="text-muted">Nomor surat keputusan, penetapan, atau register pergeseran anggaran.</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="tanggal_pergeseran">Tanggal Pergeseran / Penetapan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_pergeseran" name="tanggal_pergeseran" value="{{ old('tanggal_pergeseran', date('Y-m-d')) }}" required>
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
                                    {{ old('pagu_anggaran_asal_id') == $pagu->id ? 'selected' : '' }}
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
                        <small class="text-muted">Pos anggaran yang akan dikurangi saldo pagunya.</small>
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
                                    {{ old('pagu_anggaran_tujuan_id') == $pagu->id ? 'selected' : '' }}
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
                        <small class="text-muted">Pos anggaran yang akan menerima penambahan dana pagu.</small>
                    </div>

                    <!-- Nominal Pergeseran -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nominal_pergeseran">Nominal Pergeseran (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                            <input type="number" step="0.01" class="form-control fw-bold text-primary" id="nominal_pergeseran" name="nominal_pergeseran" value="{{ old('nominal_pergeseran') }}" placeholder="Contoh: 25000000" required>
                        </div>
                        <small class="text-muted">Jumlah nominal dana yang dialihkan antar pos anggaran.</small>
                    </div>

                    <!-- Dasar Pergeseran / Legalitas -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="dasar_pergeseran">Dasar Hukum / Surat Perintah Pergeseran</label>
                        <input type="text" class="form-control" id="dasar_pergeseran" name="dasar_pergeseran" value="{{ old('dasar_pergeseran') }}" placeholder="Contoh: Nota Dinas No. 005/ND/2026 / Perbup No. 12 Tahun 2026">
                        <small class="text-muted">Dasar penetapan pergeseran atau instruksi pimpinan.</small>
                    </div>

                    <!-- Live Simulation Box -->
                    <div id="simulasiCard" class="col-12" style="display: none;">
                        <div class="card border-0 bg-light rounded-3 p-3 border shadow-sm">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="fa-solid fa-calculator text-primary me-1"></i> Simulasi Perubahan Saldo PAGU
                            </h6>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="bg-white p-3 rounded-2 border h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-danger-subtle text-danger border">PAGU Sumber (Asal)</span>
                                            <small class="text-muted" id="simTahunAsal">-</small>
                                        </div>
                                        <strong class="d-block text-dark small mb-2" id="simNamaAsal">-</strong>
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span>PAGU Sebelum:</span>
                                            <span class="fw-semibold text-dark" id="simPaguSebelumAsal">Rp 0</span>
                                        </div>
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span>Sisa Saat Ini:</span>
                                            <span class="fw-semibold text-dark" id="simSisaSebelumAsal">Rp 0</span>
                                        </div>
                                        <div class="d-flex justify-content-between small text-danger fw-bold border-top pt-2 mt-2">
                                            <span>Estimasi Sisa Setelah Digeser:</span>
                                            <span id="simSisaSetelahAsal">Rp 0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="bg-white p-3 rounded-2 border h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-success-subtle text-success border">PAGU Penerima (Tujuan)</span>
                                            <small class="text-muted" id="simTahunTujuan">-</small>
                                        </div>
                                        <strong class="d-block text-dark small mb-2" id="simNamaTujuan">-</strong>
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span>PAGU Sebelum:</span>
                                            <span class="fw-semibold text-dark" id="simPaguSebelumTujuan">Rp 0</span>
                                        </div>
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span>Penambahan:</span>
                                            <span class="fw-semibold text-success" id="simTambahTujuan">+ Rp 0</span>
                                        </div>
                                        <div class="d-flex justify-content-between small text-success fw-bold border-top pt-2 mt-2">
                                            <span>Estimasi PAGU Baru:</span>
                                            <span id="simPaguSetelahTujuan">Rp 0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Alert Melebihi Sisa -->
                            <div id="alertSaldoKurang" class="alert alert-danger border-danger d-flex align-items-center gap-2 mt-3 mb-0 py-2 px-3 rounded-2" style="display: none;">
                                <i class="fa-solid fa-triangle-exclamation text-danger fa-lg"></i>
                                <div class="small fw-semibold text-danger">
                                    <strong>Peringatan Saldo:</strong> Nominal pergeseran melebihi sisa dana yang tersedia pada PAGU Sumber!
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- File Bukti -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="bukti_dokumen">Upload Dokumen SK / Nota Dinas / Memo Intern dsb (PDF/JPG/PNG, Max 5MB) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('bukti_dokumen') is-invalid @enderror" id="bukti_dokumen" name="bukti_dokumen" accept=".pdf,.jpg,.jpeg,.png" required>
                        @error('bukti_dokumen')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @else
                            <small class="text-muted">Wajib lampirkan dokumen pendukung resmi pergeseran.</small>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="col-12">
                        <label class="form-label" for="keterangan">Keterangan / Alasan Pergeseran Anggaran</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Rincian peruntukan dan justifikasi pemindahan anggaran...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('transaksi.pergeseran-pagu.index') }}" class="btn btn-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-custom-primary" id="btnSimpan">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pergeseran PAGU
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
        function formatRupiah(val) {
            return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
        }

        function updateSimulasi() {
            let optAsal = $('#pagu_anggaran_asal_id').find(':selected');
            let optTujuan = $('#pagu_anggaran_tujuan_id').find(':selected');
            let nominal = Number($('#nominal_pergeseran').val() || 0);

            let idAsal = optAsal.val();
            let idTujuan = optTujuan.val();

            if (!idAsal && !idTujuan) {
                $('#simulasiCard').slideUp(150);
                return;
            }

            let paguAsal = Number(optAsal.data('pagu') || 0);
            let sisaAsal = Number(optAsal.data('sisa') || 0);
            let namaAsal = optAsal.data('rekening') || '-';
            let tahunAsal = optAsal.data('tahun') ? 'TA ' + optAsal.data('tahun') : '-';

            let paguTujuan = Number(optTujuan.data('pagu') || 0);
            let namaTujuan = optTujuan.data('rekening') || '-';
            let tahunTujuan = optTujuan.data('tahun') ? 'TA ' + optTujuan.data('tahun') : '-';

            $('#simNamaAsal').text(namaAsal);
            $('#simTahunAsal').text(tahunAsal);
            $('#simPaguSebelumAsal').text(formatRupiah(paguAsal));
            $('#simSisaSebelumAsal').text(formatRupiah(sisaAsal));

            let estimasiSisaAsal = sisaAsal - nominal;
            $('#simSisaSetelahAsal').text(formatRupiah(estimasiSisaAsal));

            $('#simNamaTujuan').text(namaTujuan);
            $('#simTahunTujuan').text(tahunTujuan);
            $('#simPaguSebelumTujuan').text(formatRupiah(paguTujuan));
            $('#simTambahTujuan').text('+ ' + formatRupiah(nominal));
            $('#simPaguSetelahTujuan').text(formatRupiah(paguTujuan + nominal));

            if (idAsal && nominal > 0 && estimasiSisaAsal < 0) {
                $('#alertSaldoKurang').show();
                $('#simSisaSetelahAsal').removeClass('text-success').addClass('text-danger');
            } else {
                $('#alertSaldoKurang').hide();
                $('#simSisaSetelahAsal').removeClass('text-danger').addClass('text-success');
            }

            $('#simulasiCard').slideDown(200);
        }

        $('#pagu_anggaran_asal_id, #pagu_anggaran_tujuan_id').on('change', function() {
            updateSimulasi();
        });

        $('#nominal_pergeseran').on('input', function() {
            updateSimulasi();
        });

        if ($('#pagu_anggaran_asal_id').val() || $('#pagu_anggaran_tujuan_id').val()) {
            updateSimulasi();
        }

        // Validasi Dokumen Wajib saat Submit Form
        $('#formPergeseran').on('submit', function(e) {
            let fileInput = $('#bukti_dokumen')[0];
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Dokumen Belum Diunggah!',
                    text: 'Dokumen SK / Nota Dinas / Memo Intern wajib dilampirkan untuk transaksi Pergeseran PAGU.',
                    confirmButtonColor: '#3b82f6',
                    confirmButtonText: 'Baik, Saya Upload Sekarang',
                    customClass: {
                        popup: 'rounded-4'
                    }
                });
                $('#bukti_dokumen').addClass('is-invalid').focus();
                return false;
            }
        });
    });
</script>
@endpush
