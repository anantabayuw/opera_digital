@extends('layouts.app')

@section('title', 'Master Profil Perusahaan & Instansi')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Master Profil Instansi & Perusahaan</h4>
            <p class="text-muted small mb-0">Kelola identitas instansi, kop surat perjanjian kontrak (SPK), dan pejabat penandatangan (PPK)</p>
        </div>
        <div>
            <a href="{{ route('transaksi.kontrak.index') }}" class="btn btn-outline-secondary rounded-3">
                <i class="fa-solid fa-file-contract me-1"></i> Ke Daftar Kontrak
            </a>
        </div>
    </div>

    <form action="{{ route('master.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Form Input Kolom Kiri -->
            <div class="col-12 col-xl-7">
                <!-- Identitas & Kop Surat -->
                <div class="card-custom mb-4">
                    <div class="card-custom-header">
                        <h5 class="card-custom-title">
                            <i class="fa-solid fa-landmark text-primary"></i> Identitas Instansi & Header Kop Surat
                        </h5>
                    </div>
                    <div class="card-custom-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="nama_instansi_atas">Nama Instansi Atas (Baris 1 Kop) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_instansi_atas" name="nama_instansi_atas" value="{{ old('nama_instansi_atas', $profil->nama_instansi_atas) }}" placeholder="Contoh: PEMERINTAH REPUBLIK INDONESIA" required>
                                <small class="text-muted">Teks header kapital baris pertama pada kop surat resmi.</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="nama_perusahaan">Nama Instansi / Badan / Perusahaan (Baris 2 Kop) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}" placeholder="Contoh: SISTEM INFORMASI MONITORING REALISASI ANGGARAN (OPERA DIGITAL)" required>
                                <small class="text-muted">Nama dinas, kementerian, badan atau perusahaan pengelola.</small>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="nama_aplikasi">Nama Aplikasi / Singkatan</label>
                                <input type="text" class="form-control" id="nama_aplikasi" name="nama_aplikasi" value="{{ old('nama_aplikasi', $profil->nama_aplikasi) }}" placeholder="Contoh: OPERA DIGITAL">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="kota_surat">Kota Surat Perjanjian <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kota_surat" name="kota_surat" value="{{ old('kota_surat', $profil->kota_surat) }}" placeholder="Contoh: Jakarta" required>
                                <small class="text-muted">Kota tempat penandatanganan dokumen kontrak.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alamat & Kontak Resmi -->
                <div class="card-custom mb-4">
                    <div class="card-custom-header">
                        <h5 class="card-custom-title">
                            <i class="fa-solid fa-location-dot text-danger"></i> Alamat & Kontak Resmi
                        </h5>
                    </div>
                    <div class="card-custom-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="alamat">Alamat Kantor Lengkap</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Gedung Perkantoran Pemerintah, Jl. Protokol No. 12, Jakarta Pusat 10110">{{ old('alamat', $profil->alamat) }}</textarea>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="no_telepon">Nomor Telepon</label>
                                <input type="text" class="form-control" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $profil->no_telepon) }}" placeholder="(021) 555-0199">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="fax">Nomor Faksimile (Fax)</label>
                                <input type="text" class="form-control" id="fax" name="fax" value="{{ old('fax', $profil->fax) }}" placeholder="(021) 555-0198">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="email">Alamat Email Resmi</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profil->email) }}" placeholder="info@opera.digital">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="website">Website / Laman Resmi</label>
                                <input type="text" class="form-control" id="website" name="website" value="{{ old('website', $profil->website) }}" placeholder="www.opera.digital">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logo Instansi / Perusahaan -->
                <div class="card-custom mb-4">
                    <div class="card-custom-header">
                        <h5 class="card-custom-title">
                            <i class="fa-solid fa-image text-primary"></i> Logo Instansi / Perusahaan (Untuk Header Surat & Laporan)
                        </h5>
                    </div>
                    <div class="card-custom-body">
                        <div class="row align-items-center g-3">
                            <div class="col-12 col-sm-auto text-center">
                                <div class="p-2 border rounded-3 bg-light d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                    @if($profil->logo)
                                        <img src="{{ asset('storage/' . $profil->logo) }}" id="logo_thumbnail" class="img-fluid" style="max-height: 84px; object-fit: contain;" alt="Logo Instansi">
                                    @else
                                        <div id="logo_placeholder" class="text-muted text-center">
                                            <i class="fa-solid fa-shield-halved fa-2x text-primary mb-1"></i>
                                            <div style="font-size: 10px;">Belum Ada Logo</div>
                                        </div>
                                        <img src="" id="logo_thumbnail" class="img-fluid d-none" style="max-height: 84px; object-fit: contain;" alt="Logo Preview">
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-sm">
                                <label class="form-label" for="logo">Pilih File Logo Baru (PNG, JPG, JPEG, SVG, Max 2MB)</label>
                                <input type="file" class="form-control" id="logo" name="logo" accept=".png,.jpg,.jpeg,.svg,.webp">
                                <small class="text-muted d-block mt-1">Disarankan menggunakan gambar transparan (PNG/SVG) rasio persegi atau emblem resmi.</small>
                                
                                @if($profil->logo)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="hapus_logo" id="hapus_logo" value="1">
                                        <label class="form-check-label text-danger small fw-semibold" for="hapus_logo">
                                            <i class="fa-solid fa-trash me-1"></i> Hapus logo saat ini (gunakan teks/emblem default)
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pejabat Pembuat Komitmen (PPK) -->
                <div class="card-custom mb-4">
                    <div class="card-custom-header">
                        <h5 class="card-custom-title">
                            <i class="fa-solid fa-user-tie text-success"></i> Data Pejabat Penandatangan Kontrak (Pihak Kesatu)
                        </h5>
                    </div>
                    <div class="card-custom-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="nama_ppk">Nama Pejabat (PPK) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control fw-bold" id="nama_ppk" name="nama_ppk" value="{{ old('nama_ppk', $profil->nama_ppk) }}" placeholder="Contoh: Ir. H. AHMAD FAUZI, M.M." required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="nip_ppk">NIP Pejabat</label>
                                <input type="text" class="form-control font-monospace" id="nip_ppk" name="nip_ppk" value="{{ old('nip_ppk', $profil->nip_ppk) }}" placeholder="19850612 201001 1 008">
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="jabatan_ppk">Jabatan Penandatangan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="jabatan_ppk" name="jabatan_ppk" value="{{ old('jabatan_ppk', $profil->jabatan_ppk) }}" placeholder="Pejabat Pembuat Komitmen (PPK)" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mb-4">
                    <button type="submit" class="btn btn-custom-primary px-4 py-2">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </div>

            <!-- Preview Visual Kolom Kanan -->
            <div class="col-12 col-xl-5">
                <div class="card-custom sticky-top" style="top: 24px;">
                    <div class="card-custom-header bg-light">
                        <h5 class="card-custom-title text-dark">
                            <i class="fa-solid fa-eye text-primary"></i> Live Preview Kop & Tanda Tangan
                        </h5>
                        <span class="badge bg-primary">Otomatis Terupdate</span>
                    </div>
                    <div class="card-custom-body bg-white p-4" style="border: 1px solid #e2e8f0; border-radius: 0 0 16px 16px;">
                        <div class="p-3 bg-white" style="border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Times New Roman', serif;">
                            <!-- Preview Kop Surat -->
                            <div class="pb-2 mb-3" style="border-bottom: 2.5px double #000;">
                                <div class="d-flex align-items-center gap-3">
                                    <!-- Preview Logo -->
                                    <div class="flex-shrink-0 text-center" id="kop_logo_container">
                                        @if($profil->logo)
                                            <img src="{{ asset('storage/' . $profil->logo) }}" id="preview_kop_logo" style="width: 60px; height: 60px; object-fit: contain;" alt="Logo">
                                        @else
                                            <div id="preview_kop_logo_placeholder" class="p-2 border rounded bg-light text-primary d-inline-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                                                <i class="fa-solid fa-shield-halved fa-2x"></i>
                                            </div>
                                            <img src="" id="preview_kop_logo" class="d-none" style="width: 60px; height: 60px; object-fit: contain;" alt="Logo">
                                        @endif
                                    </div>
                                    <!-- Header Text -->
                                    <div class="text-center flex-grow-1">
                                        <h6 class="fw-bold mb-0 text-uppercase" id="preview_instansi_atas" style="font-size: 11pt;">
                                            {{ $profil->nama_instansi_atas }}
                                        </h6>
                                        <div class="fw-bold text-uppercase" id="preview_nama_perusahaan" style="font-size: 9.5pt;">
                                            {{ $profil->nama_perusahaan }}
                                        </div>
                                        <div class="text-muted" id="preview_alamat" style="font-size: 7.5pt; line-height: 1.2;">
                                            {{ $profil->alamat }}
                                        </div>
                                        <div class="text-muted" id="preview_kontak" style="font-size: 7pt;">
                                            Telp: {{ $profil->no_telepon ?? '-' }} | Fax: {{ $profil->fax ?? '-' }} | Email: {{ $profil->email ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Preview Judul Dokumen -->
                            <div class="text-center my-3">
                                <div class="fw-bold text-decoration-underline" style="font-size: 10pt;">SURAT PERJANJIAN KERJA (SPK)</div>
                                <small class="font-monospace text-muted" style="font-size: 8pt;">NOMOR: 027/SPK/OPERA/2026</small>
                            </div>

                            <!-- Preview Mock Snippet -->
                            <div style="font-size: 8.5pt; text-align: justify; line-height: 1.4; color: #475569;" class="mb-3">
                                <p class="mb-1">Pada hari ini bertempat di <strong><span id="preview_kota">{{ $profil->kota_surat }}</span></strong>, yang bertanda tangan di bawah ini:</p>
                                <p class="mb-1"><strong>I. <span id="preview_ppk_role">{{ $profil->jabatan_ppk }}</span>:</strong> Bertindak atas nama <strong><span id="preview_app_name">{{ $profil->nama_aplikasi }}</span></strong>, selanjutnya disebut sebagai <strong>PIHAK KESATU</strong>.</p>
                            </div>

                            <!-- Preview Signature Box -->
                            <div class="pt-2 mt-3" style="border-top: 1px dashed #cbd5e1;">
                                <div class="row text-center" style="font-size: 8pt;">
                                    <div class="col-6">
                                        <div class="text-muted">PIHAK KEDUA</div>
                                        <div class="fw-bold">PT. REKANAN CONTOH</div>
                                        <div class="my-3 py-2 px-1 text-muted border border-dashed rounded mx-auto" style="width: 70px; font-size: 6.5pt;">
                                            Materai 10.000
                                        </div>
                                        <div class="fw-bold text-decoration-underline">DIREKTUR UTAMA</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-muted">PIHAK KESATU</div>
                                        <div class="fw-bold" id="preview_ppk_jabatan">{{ $profil->jabatan_ppk }}</div>
                                        <div style="height: 55px;"></div>
                                        <div class="fw-bold text-decoration-underline" id="preview_ppk_nama">{{ $profil->nama_ppk }}</div>
                                        <div class="text-muted" style="font-size: 7.5pt;" id="preview_ppk_nip">NIP. {{ $profil->nip_ppk }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 p-3 bg-light rounded-3 text-muted small">
                            <i class="fa-solid fa-circle-info text-primary me-1"></i>
                            Logo yang diunggah akan otomatis terpasang pada header kop surat seluruh dokumen cetakan laporan dan SPK Kontrak.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Real-time Preview Binding
        $('#nama_instansi_atas').on('input', function() {
            $('#preview_instansi_atas').text($(this).val() || 'PEMERINTAH REPUBLIK INDONESIA');
        });

        $('#nama_perusahaan').on('input', function() {
            $('#preview_nama_perusahaan').text($(this).val() || 'NAMA INSTANSI / PERUSAHAAN');
        });

        $('#alamat').on('input', function() {
            $('#preview_alamat').text($(this).val() || 'Alamat Kantor...');
        });

        function updateKontak() {
            let telp = $('#no_telepon').val() || '-';
            let fax = $('#fax').val() || '-';
            let email = $('#email').val() || '-';
            $('#preview_kontak').text(`Telp: ${telp} | Fax: ${fax} | Email: ${email}`);
        }
        $('#no_telepon, #fax, #email').on('input', updateKontak);

        $('#kota_surat').on('input', function() {
            $('#preview_kota').text($(this).val() || 'Jakarta');
        });

        $('#nama_aplikasi').on('input', function() {
            $('#preview_app_name').text($(this).val() || 'OPERA DIGITAL');
        });

        $('#nama_ppk').on('input', function() {
            $('#preview_ppk_nama').text($(this).val() || 'Nama Pejabat PPK');
        });

        $('#nip_ppk').on('input', function() {
            $('#preview_ppk_nip').text('NIP. ' + ($(this).val() || '19850612 201001 1 008'));
        });

        $('#jabatan_ppk').on('input', function() {
            let jab = $(this).val() || 'Pejabat Pembuat Komitmen (PPK)';
            $('#preview_ppk_role').text(jab);
            $('#preview_ppk_jabatan').text(jab);
        });

        // Live Logo Image Preview
        $('#logo').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#logo_thumbnail').attr('src', event.target.result).removeClass('d-none');
                    $('#logo_placeholder').addClass('d-none');

                    $('#preview_kop_logo').attr('src', event.target.result).removeClass('d-none');
                    $('#preview_kop_logo_placeholder').addClass('d-none');
                };
                reader.readAsDataURL(file);
            }
        });

        $('#hapus_logo').on('change', function() {
            if ($(this).is(':checked')) {
                $('#preview_kop_logo').addClass('d-none');
                $('#preview_kop_logo_placeholder').removeClass('d-none');
            } else {
                if ($('#logo_thumbnail').attr('src')) {
                    $('#preview_kop_logo').removeClass('d-none');
                    $('#preview_kop_logo_placeholder').addClass('d-none');
                }
            }
        });
    });
</script>
@endpush
