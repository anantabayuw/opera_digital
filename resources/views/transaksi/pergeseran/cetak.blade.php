<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara Pergeseran PAGU - {{ $pergeseranPagu->nomor_pergeseran }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 5 CSS (for utility & toolbar) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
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
            line-height: 1.6;
        }

        .table-pergeseran {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px;
            font-size: 10.5pt;
        }

        .table-pergeseran th, .table-pergeseran td {
            border: 1px solid #000;
            padding: 8px 10px;
            vertical-align: middle;
        }

        .table-pergeseran th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .signature-section {
            margin-top: 40px;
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

        .signature-space {
            height: 75px;
        }

        .signee-name {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 2px;
        }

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
        }
    </style>
</head>
<body>

    <!-- Fixed Action Toolbar -->
    <div class="print-toolbar no-print">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="fw-bold fs-6">
                    <i class="fa-solid fa-arrow-right-arrow-left text-primary me-2"></i> Berita Acara Pergeseran PAGU
                </div>
                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 px-2 py-1">
                    No: {{ $pergeseranPagu->nomor_pergeseran }}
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
                <h2>BERITA ACARA PERGESERAN PAGU ANGGARAN</h2>
                <div class="doc-nomor">NOMOR: <strong>{{ $pergeseranPagu->nomor_pergeseran }}</strong></div>
            </div>

            <!-- ISI DOKUMEN -->
            <div class="content-body">
                <p>
                    Pada hari ini, <strong>{{ $pergeseranPagu->tanggal_pergeseran->translatedFormat('l') }}</strong> 
                    tanggal <strong>{{ $pergeseranPagu->tanggal_pergeseran->translatedFormat('d') }}</strong> 
                    bulan <strong>{{ $pergeseranPagu->tanggal_pergeseran->translatedFormat('F') }}</strong> 
                    tahun <strong>{{ $pergeseranPagu->tanggal_pergeseran->translatedFormat('Y') }}</strong> ({{ $pergeseranPagu->tanggal_pergeseran->format('d/m/Y') }}), 
                    berdasarkan: <em>{{ $pergeseranPagu->dasar_pergeseran ?? 'Ketentuan Perubahan Alokasi Anggaran Belanja yang Berlaku' }}</em>, 
                    telah dilaksanakan pergeseran/pengalihan saldo PAGU Anggaran Belanja dengan rincian sebagai berikut:
                </p>

                <table class="table-pergeseran">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="45%">Pos Anggaran (PAGU)</th>
                            <th width="20%">Status Mutasi</th>
                            <th width="30%" class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td>
                                <strong>PAGU Sumber (Asal Pengurangan):</strong><br>
                                [{{ $pergeseranPagu->paguAsal->rekeningBelanja->kode_rekening ?? '-' }}] {{ $pergeseranPagu->paguAsal->rekeningBelanja->nama_rekening ?? '-' }}<br>
                                <small>Tahun Anggaran: {{ $pergeseranPagu->paguAsal->tahun_anggaran ?? '-' }}</small>
                            </td>
                            <td class="text-center fw-bold" style="color: #b91c1c;">BERKURANG (-)</td>
                            <td class="text-end fw-bold">Rp {{ number_format($pergeseranPagu->nominal_pergeseran, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td>
                                <strong>PAGU Penerima (Tujuan Penambahan):</strong><br>
                                [{{ $pergeseranPagu->paguTujuan->rekeningBelanja->kode_rekening ?? '-' }}] {{ $pergeseranPagu->paguTujuan->rekeningBelanja->nama_rekening ?? '-' }}<br>
                                <small>Tahun Anggaran: {{ $pergeseranPagu->paguTujuan->tahun_anggaran ?? '-' }}</small>
                            </td>
                            <td class="text-center fw-bold" style="color: #15803d;">BERTAMBAH (+)</td>
                            <td class="text-end fw-bold">Rp {{ number_format($pergeseranPagu->nominal_pergeseran, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                <p>
                    <strong>Keterangan / Alasan Pergeseran:</strong><br>
                    {{ $pergeseranPagu->keterangan ?? 'Pergeseran dilakukan guna penyesuaian kebutuhan operasional dan realisasi prioritas belanja dinas.' }}
                </p>

                <p>
                    Demikian Berita Acara Pergeseran PAGU Anggaran ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.
                </p>

                <!-- TANDA TANGAN -->
                <div class="signature-section">
                    <table class="signature-table">
                        <tr>
                            <td>
                                <div>Mengetahui,</div>
                                <div class="fw-bold">Pejabat Pembuat Komitmen (PPK)</div>
                                <div class="signature-space"></div>
                                <div class="signee-name">{{ $profil->nama_ppk }}</div>
                                <div>{{ $profil->jabatan_ppk }}</div>
                                @if($profil->nip_ppk)
                                    <div>NIP. {{ $profil->nip_ppk }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $profil->kota_surat }}, {{ $pergeseranPagu->tanggal_pergeseran->translatedFormat('d F Y') }}</div>
                                <div class="fw-bold">Pengelola Anggaran / Bendahara</div>
                                <div class="signature-space"></div>
                                <div class="signee-name">................................................</div>
                                <div>NIP. ........................................</div>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
