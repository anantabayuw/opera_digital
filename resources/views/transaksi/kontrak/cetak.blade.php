<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat Perjanjian Kontrak - {{ $kontrak->nomor_kontrak }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 5 CSS (for utility & toolbar) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Screen Styles */
        body {
            background-color: #525659;
            margin: 0;
            padding: 0;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            line-height: 1.5;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Fixed Toolbar */
        .print-toolbar {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            background: #1e293b;
            color: #ffffff;
            padding: 12px 24px;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .toolbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            font-size: 13.5px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-print-action {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .btn-print-action:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-back-action {
            background: #334155;
            color: #e2e8f0;
        }

        .btn-back-action:hover {
            background: #475569;
            color: #fff;
        }

        /* Paper Simulation */
        .paper-container {
            padding: 30px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .paper-page {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm 20mm 25mm 20mm;
            background: #ffffff;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            box-sizing: border-box;
            position: relative;
            margin-bottom: 25px;
        }

        /* Typography & Structure */
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
            text-align: center;
        }

        .kop-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .kop-header-text h3 {
            font-size: 16pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-header-text h4 {
            font-size: 14pt;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
        }

        .kop-header-text p {
            font-size: 9.5pt;
            margin: 0;
            color: #222;
        }

        .doc-title {
            text-align: center;
            margin: 20px 0 25px;
        }

        .doc-title h2 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
            text-transform: uppercase;
        }

        .doc-title .doc-nomor {
            font-size: 11pt;
            font-weight: normal;
            margin-top: 4px;
        }

        .content-body {
            font-size: 11pt;
            text-align: justify;
            line-height: 1.5;
        }

        .content-body p {
            margin-bottom: 10px;
        }

        .table-pihak {
            width: 100%;
            margin-bottom: 12px;
            font-size: 11pt;
        }

        .table-pihak td {
            padding: 3px 0;
            vertical-align: top;
        }

        .pasal-title {
            text-align: center;
            font-weight: bold;
            margin: 18px 0 6px;
            text-transform: uppercase;
            font-size: 11pt;
        }

        .pasal-sub {
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 11pt;
        }

        .pasal-content {
            margin-bottom: 12px;
        }

        .pasal-list {
            margin: 0;
            padding-left: 24px;
        }

        .pasal-list li {
            margin-bottom: 6px;
        }

        /* Signature Block */
        .signature-section {
            margin-top: 35px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .signature-table {
            width: 100%;
            text-align: center;
            font-size: 11pt;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
            padding: 0 15px;
        }

        .materai-box {
            width: 110px;
            height: 60px;
            border: 1px dashed #999;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 8pt;
            color: #666;
            margin: 15px auto 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-transform: uppercase;
        }

        .signature-space {
            height: 75px;
        }

        .signee-name {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        .signee-role {
            font-size: 10.5pt;
        }

        /* Print Media Overrides */
        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm 15mm 15mm 15mm;
            }

            body {
                background: #ffffff !important;
                color: #000000 !important;
            }

            .print-toolbar {
                display: none !important;
            }

            .paper-container {
                padding: 0 !important;
            }

            .paper-page {
                width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                box-shadow: none !important;
                margin: 0 !important;
            }

            .signature-section {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Fixed Action Toolbar -->
    <div class="print-toolbar no-print">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="fw-bold fs-6">
                    <i class="fa-solid fa-file-contract text-primary me-2"></i> Print Preview Kontrak
                </div>
                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 px-2 py-1">
                    No: {{ $kontrak->nomor_kontrak }}
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" onclick="window.print()" class="toolbar-btn btn-print-action">
                    <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
                </button>
                <button type="button" onclick="window.close()" class="toolbar-btn btn-back-action">
                    <i class="fa-solid fa-xmark"></i> Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Paper View Container -->
    <div class="paper-container">
        <div class="paper-page">
            
            <!-- KOP SURAT RESMI -->
            <div class="kop-surat">
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                    <tr>
                        @if($profil->logo)
                            <td style="width: 90px; vertical-align: middle; text-align: center; padding-right: 15px;">
                                <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo Instansi" class="kop-logo" style="max-width: 85px; max-height: 85px; object-fit: contain;">
                            </td>
                        @endif
                        <td style="vertical-align: middle; text-align: center;">
                            <div class="kop-header-text">
                                <h3>{{ $profil->nama_instansi_atas }}</h3>
                                <h4>{{ $profil->nama_perusahaan }}</h4>
                                <p>{{ $profil->alamat }}</p>
                                <p>
                                    @if($profil->no_telepon) Telepon: {{ $profil->no_telepon }} @endif
                                    @if($profil->fax) | Faksimile: {{ $profil->fax }} @endif
                                    @if($profil->email) | Email: {{ $profil->email }} @endif
                                    @if($profil->website) | Laman: {{ $profil->website }} @endif
                                </p>
                            </div>
                        </td>
                        @if($profil->logo)
                            <td style="width: 90px; vertical-align: middle;"></td>
                        @endif
                    </tr>
                </table>
            </div>

            <!-- JUDUL DOKUMEN -->
            <div class="doc-title">
                <h2>SURAT PERJANJIAN KERJA (SPK)</h2>
                <div class="doc-nomor">NOMOR: <strong>{{ $kontrak->nomor_kontrak }}</strong></div>
                <div class="small mt-1 text-muted" style="font-size: 10pt;">TENTANG PENGADAAN BARANG / JASA PEMERINTAH</div>
            </div>

            <!-- ISI DOKUMEN KONTRAK -->
            <div class="content-body">
                <p>
                    Pada hari ini, <strong>{{ $kontrak->tanggal_kontrak->translatedFormat('l') }}</strong> 
                    tanggal <strong>{{ $kontrak->tanggal_kontrak->translatedFormat('d') }}</strong> 
                    bulan <strong>{{ $kontrak->tanggal_kontrak->translatedFormat('F') }}</strong> 
                    tahun <strong>{{ $kontrak->tanggal_kontrak->translatedFormat('Y') }}</strong> ({{ $kontrak->tanggal_kontrak->format('d/m/Y') }}), 
                    bertempat di <strong>{{ $profil->kota_surat }}</strong>, kami yang bertanda tangan di bawah ini:
                </p>

                <!-- IDENTITAS PIHAK KESATU -->
                <table class="table-pihak">
                    <tr>
                        <td width="30px" class="fw-bold">I.</td>
                        <td width="170px"><strong>Nama</strong></td>
                        <td width="15px">:</td>
                        <td><strong>{{ $profil->nama_ppk }}</strong></td>
                    </tr>
                    @if($profil->nip_ppk)
                    <tr>
                        <td></td>
                        <td>NIP</td>
                        <td>:</td>
                        <td>{{ $profil->nip_ppk }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td></td>
                        <td>Jabatan</td>
                        <td>:</td>
                        <td>{{ $profil->jabatan_ppk }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Instansi / Alamat</td>
                        <td>:</td>
                        <td>{{ $profil->nama_perusahaan }}, {{ $profil->alamat }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td colspan="3" style="padding-top: 4px;">
                            Bertindak untuk dan atas nama Instansi Pengguna Anggaran, yang selanjutnya disebut sebagai <strong>PIHAK KESATU</strong>.
                        </td>
                    </tr>
                </table>

                <!-- IDENTITAS PIHAK KEDUA -->
                <table class="table-pihak">
                    <tr>
                        <td width="30px" class="fw-bold">II.</td>
                        <td width="170px"><strong>Nama Perusahaan / Rekanan</strong></td>
                        <td width="15px">:</td>
                        <td><strong>{{ $kontrak->rekanan->nama_perusahaan ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Nama Pimpinan / Direktur</td>
                        <td>:</td>
                        <td><strong>{{ $kontrak->rekanan->nama_pimpinan ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Alamat Perusahaan</td>
                        <td>:</td>
                        <td>{{ $kontrak->rekanan->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Nomor Telepon / Email</td>
                        <td>:</td>
                        <td>{{ $kontrak->rekanan->no_telepon ?? '-' }} / {{ $kontrak->rekanan->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>NPWP Perusahaan</td>
                        <td>:</td>
                        <td>{{ $kontrak->rekanan->npwp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Rekening Pembayaran</td>
                        <td>:</td>
                        <td>No. Rekening: <strong>{{ $kontrak->rekanan->nomor_rekening ?? '-' }}</strong> pada <strong>{{ $kontrak->rekanan->masterBank->nama_bank ?? $kontrak->rekanan->bank ?? 'Bank Terdaftar' }}</strong> a.n {{ $kontrak->rekanan->nama_perusahaan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td colspan="3" style="padding-top: 4px;">
                            Bertindak untuk dan atas nama <strong>{{ $kontrak->rekanan->nama_perusahaan ?? 'Penyedia Jasa' }}</strong>, yang selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.
                        </td>
                    </tr>
                </table>

                <p style="margin-top: 15px;">
                    Kedua belah pihak telah sepakat dan menyetujui untuk mengikatkan diri dalam Perjanjian Kerja Pengadaan ini dengan syarat-syarat dan ketentuan sebagaimana tercantum dalam pasal-pasal berikut:
                </p>

                <!-- PASAL 1 -->
                <div class="pasal-title">PASAL 1</div>
                <div class="pasal-sub">LINGKUP DAN NAMA PEKERJAAN</div>
                <div class="pasal-content">
                    <ol class="pasal-list">
                        <li><strong>PIHAK KESATU</strong> memberikan tugas kepada <strong>PIHAK KEDUA</strong> dan <strong>PIHAK KEDUA</strong> menerima tugas tersebut untuk melaksanakan pekerjaan pengadaan: <strong>"{{ $kontrak->nama_pekerjaan }}"</strong>.</li>
                        <li>Ruang lingkup dan spesifikasi pelaksanaan pekerjaan: 
                            <em>{{ $kontrak->keterangan ? $kontrak->keterangan : 'Sesuai dengan Kerangka Acuan Kerja (KAK), rincian anggaran biaya, dan spesifikasi teknis yang telah ditetapkan.' }}</em>
                        </li>
                    </ol>
                </div>

                <!-- PASAL 2 -->
                <div class="pasal-title">PASAL 2</div>
                <div class="pasal-sub">NILAI KONTRAK DAN SUMBER DANA</div>
                <div class="pasal-content">
                    <ol class="pasal-list">
                        <li>Nilai Kontrak untuk pelaksanaan pekerjaan sebagaimana dimaksud pada Pasal 1 adalah sebesar <strong>Rp {{ number_format($kontrak->nilai_kontrak, 0, ',', '.') }}</strong> (<em>{{ $terbilang }} Rupiah</em>).</li>
                        <li>Nilai Kontrak tersebut bersifat <em>Lumsum / Harga Satuan</em> dan sudah termasuk beban Pajak Pertambahan Nilai (PPN), bea materai, serta seluruh biaya operasional resmi sesuai perundang-undangan.</li>
                        <li>Pembiayaan pekerjaan ini dibebankan pada Anggaran Tahun <strong>{{ $kontrak->paguAnggaran->tahun_anggaran ?? date('Y') }}</strong> melalui Rekening Belanja: <strong>[{{ $kontrak->paguAnggaran->rekeningBelanja->kode_rekening ?? '-' }}] {{ $kontrak->paguAnggaran->rekeningBelanja->nama_rekening ?? '-' }}</strong>.</li>
                    </ol>
                </div>

                <!-- PASAL 3 -->
                <div class="pasal-title">PASAL 3</div>
                <div class="pasal-sub">JANGKA WAKTU PELAKSANAAN</div>
                <div class="pasal-content">
                    <ol class="pasal-list">
                        <li>Jangka waktu pelaksanaan pekerjaan ditetapkan mulai tanggal 
                            <strong>{{ $kontrak->jangka_waktu_mulai ? $kontrak->jangka_waktu_mulai->translatedFormat('d F Y') : $kontrak->tanggal_kontrak->translatedFormat('d F Y') }}</strong> 
                            sampai dengan tanggal 
                            <strong>{{ $kontrak->jangka_waktu_selesai ? $kontrak->jangka_waktu_selesai->translatedFormat('d F Y') : '-' }}</strong>.
                        </li>
                        <li><strong>PIHAK KEDUA</strong> berkewajiban menyelesaikan pekerjaan tepat waktu dengan hasil dan kualitas yang memenuhi standar mutu yang dipersyaratkan.</li>
                    </ol>
                </div>

                <!-- PASAL 4 -->
                <div class="pasal-title">PASAL 4</div>
                <div class="pasal-sub">CARA PEMBAYARAN DAN SERAH TERIMA</div>
                <div class="pasal-content">
                    <ol class="pasal-list">
                        <li>Pembayaran prestasi pekerjaan dilakukan oleh <strong>PIHAK KESATU</strong> kepada <strong>PIHAK KEDUA</strong> melalui pemindahbukuan / transfer langsung (LS) ke rekening Bank <strong>PIHAK KEDUA</strong>.</li>
                        <li>Pembayaran dilakukan berdasarkan Berita Acara Pemeriksaan Pekerjaan dan Berita Acara Serah Terima (BAST) yang telah diverifikasi dan disetujui secara sah oleh <strong>PIHAK KESATU</strong>.</li>
                    </ol>
                </div>

                <!-- PASAL 5 -->
                <div class="pasal-title">PASAL 5</div>
                <div class="pasal-sub">SANKSI, DENDA, DAN PENYELESAIAN PERSELISIHAN</div>
                <div class="pasal-content">
                    <ol class="pasal-list">
                        <li>Apabila terjadi keterlambatan dalam penyelesaian pekerjaan karena kelalaian <strong>PIHAK KEDUA</strong>, maka <strong>PIHAK KEDUA</strong> dikenakan denda keterlambatan sebesar 1/1000 (satu permil) dari nilai kontrak untuk setiap hari keterlambatan.</li>
                        <li>Segala perselisihan yang timbul sehubungan dengan pelaksanaan perjanjian ini akan diselesaikan secara musyawarah untuk mufakat.</li>
                    </ol>
                </div>

                <!-- PASAL 6 -->
                <div class="pasal-title">PASAL 6</div>
                <div class="pasal-sub">PENUTUP</div>
                <div class="pasal-content">
                    <p>
                        Surat Perjanjian Kerja (SPK) ini dibuat dan ditandatangani oleh kedua belah pihak di {{ $profil->kota_surat }} pada hari, tanggal, bulan, dan tahun tersebut di atas, dalam rangkap 2 (dua) asli bermaterai cukup dan memiliki kekuatan hukum yang sama.
                    </p>
                </div>

                <!-- AREA TANDA TANGAN KEDUA BELAH PIHAK -->
                <div class="signature-section">
                    <table class="signature-table">
                        <tr>
                            <td>
                                <div>Untuk dan atas nama:</div>
                                <div class="fw-bold">PIHAK KEDUA (PENYEDIA)</div>
                                <div class="fw-bold text-uppercase">{{ $kontrak->rekanan->nama_perusahaan ?? 'Penyedia Jasa' }}</div>
                                
                                <div class="materai-box">
                                    Materai<br>Rp 10.000,-
                                </div>
                                <div style="height: 15px;"></div>
                                
                                <div class="signee-name">{{ $kontrak->rekanan->nama_pimpinan ?? '................................................' }}</div>
                                <div class="signee-role">Direktur / Pimpinan Perusahaan</div>
                            </td>
                            <td>
                                <div>Untuk dan atas nama:</div>
                                <div class="fw-bold">PIHAK KESATU (PENGGUNA ANGGARAN)</div>
                                <div class="fw-bold text-uppercase">{{ $profil->nama_perusahaan }}</div>
                                
                                <div class="signature-space"></div>
                                
                                <div class="signee-name">{{ $profil->nama_ppk }}</div>
                                <div class="signee-role">{{ $profil->jabatan_ppk }}</div>
                                @if($profil->nip_ppk)
                                    <div style="font-size: 9.5pt;">NIP. {{ $profil->nip_ppk }}</div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <!-- Auto trigger print dialog if requested via ?print=true -->
    @if(request()->query('print') == '1')
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    window.print();
                }, 500);
            });
        </script>
    @endif
</body>
</html>
