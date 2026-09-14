<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Pergeseran PAGU Anggaran</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- html2pdf.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body {
            background-color: #525659;
            margin: 0;
            padding: 0;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            line-height: 1.4;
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
            cursor: pointer;
        }

        .btn-print-action {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
        }

        .btn-print-action:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
        }

        .btn-pdf-action {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
        }

        .btn-pdf-action:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff;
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
            width: 297mm; /* Landscape */
            min-height: 210mm;
            padding: 15mm 20mm 20mm 20mm;
            background: #ffffff;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            box-sizing: border-box;
            position: relative;
            margin-bottom: 25px;
        }

        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }

        .kop-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .kop-header-text h3 {
            font-size: 15pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-header-text h4 {
            font-size: 13pt;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
        }

        .kop-header-text p {
            font-size: 9pt;
            margin: 0;
            color: #222;
        }

        .doc-title {
            text-align: center;
            margin: 15px 0 20px;
        }

        .doc-title h2 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
            text-transform: uppercase;
        }

        .doc-title .doc-periode {
            font-size: 10.5pt;
            margin-top: 4px;
        }

        .table-laporan {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px;
            font-size: 9.5pt;
        }

        .table-laporan th, .table-laporan td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .table-laporan th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9pt;
        }

        .signature-section {
            margin-top: 30px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .signature-table {
            width: 100%;
            text-align: center;
            font-size: 10.5pt;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
            padding: 0 15px;
        }

        .signature-space {
            height: 65px;
        }

        .signee-name {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm 15mm 10mm 15mm;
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
                    <i class="fa-solid fa-arrow-right-arrow-left text-primary me-2"></i> Print Preview Laporan Pergeseran PAGU
                </div>
                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 px-2 py-1">
                    {{ $data->count() }} Data
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" onclick="window.print()" class="toolbar-btn btn-print-action">
                    <i class="fa-solid fa-print"></i> Cetak Dokumen
                </button>
                <button type="button" onclick="exportPDF()" class="toolbar-btn btn-pdf-action">
                    <i class="fa-solid fa-file-pdf"></i> Unduh PDF
                </button>
                <button type="button" onclick="window.close()" class="toolbar-btn btn-back-action">
                    <i class="fa-solid fa-xmark"></i> Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Paper View Container -->
    <div class="paper-container">
        <div class="paper-page" id="reportContent">
            
            <!-- KOP SURAT RESMI -->
            <div class="kop-surat">
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                    <tr>
                        @if($profil->logo)
                            <td style="width: 85px; vertical-align: middle; text-align: center; padding-right: 15px;">
                                <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo Instansi" class="kop-logo" style="max-width: 80px; max-height: 80px; object-fit: contain;">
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
                            <td style="width: 85px; vertical-align: middle;"></td>
                        @endif
                    </tr>
                </table>
            </div>

            <!-- JUDUL DOKUMEN -->
            <div class="doc-title">
                <h2>LAPORAN REKAPITULASI PERGESERAN PAGU ANGGARAN</h2>
                <div class="doc-periode">
                    @if(request('tahun') && request('tahun') !== 'semua')
                        Tahun Anggaran {{ request('tahun') }}
                    @endif
                    @if(request('tanggal_mulai') || request('tanggal_selesai'))
                        Periode: {{ request('tanggal_mulai') ? date('d/m/Y', strtotime(request('tanggal_mulai'))) : 'Awal' }} s.d {{ request('tanggal_selesai') ? date('d/m/Y', strtotime(request('tanggal_selesai'))) : 'Sekarang' }}
                    @endif
                    @if(!request('tahun') && !request('tanggal_mulai') && !request('tanggal_selesai'))
                        Seluruh Periode Pembukuan
                    @endif
                </div>
            </div>

            <!-- TABEL LAPORAN DATA -->
            <table class="table-laporan">
                <thead>
                    <tr>
                        <th width="4%">No</th>
                        <th width="14%">No. Surat & Tgl</th>
                        <th width="26%">PAGU Sumber (Pengurangan)</th>
                        <th width="26%">PAGU Penerima (Penambahan)</th>
                        <th width="14%">Nominal (Rp)</th>
                        <th width="16%">Dasar / Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $item->nomor_pergeseran }}</strong><br>
                                <small>Tgl: {{ $item->tanggal_pergeseran->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <strong>[{{ $item->paguAsal->rekeningBelanja->kode_rekening ?? '-' }}]</strong> {{ $item->paguAsal->rekeningBelanja->nama_rekening ?? '-' }}<br>
                                <small>TA: {{ $item->paguAsal->tahun_anggaran ?? '-' }}</small>
                            </td>
                            <td>
                                <strong>[{{ $item->paguTujuan->rekeningBelanja->kode_rekening ?? '-' }}]</strong> {{ $item->paguTujuan->rekeningBelanja->nama_rekening ?? '-' }}<br>
                                <small>TA: {{ $item->paguTujuan->tahun_anggaran ?? '-' }}</small>
                            </td>
                            <td class="text-end" style="font-weight: bold;">
                                {{ number_format($item->nominal_pergeseran, 0, ',', '.') }}
                            </td>
                            <td>
                                <div>{{ $item->dasar_pergeseran ?: 'Penyesuaian Anggaran' }}</div>
                                @if($item->keterangan)
                                    <small style="color: #444;">{{ $item->keterangan }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3">Tidak ada catatan data pergeseran PAGU pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background-color: #f2f2f2; font-weight: bold;">
                        <td colspan="4" class="text-end">TOTAL MUTASI PERGESERAN:</td>
                        <td class="text-end">Rp {{ number_format($totalNominal, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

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
                            <div>{{ $profil->kota_surat }}, {{ date('d F Y') }}</div>
                            <div class="fw-bold">Pengelola Anggaran / Bendahara Pengeluaran</div>
                            <div class="signature-space"></div>
                            <div class="signee-name">................................................</div>
                            <div>NIP. ........................................</div>
                        </td>
                    </tr>
                </table>
            </div>

        </div>
    </div>

    <!-- Script Export PDF -->
    <script>
        function exportPDF() {
            const element = document.getElementById('reportContent');
            const opt = {
                margin:       [10, 10, 10, 10],
                filename:     'Laporan_Pergeseran_PAGU_{{ date("Ymd_His") }}.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };
            html2pdf().set(opt).from(element).save();
        }

        @if(request('download') === 'pdf')
            window.addEventListener('DOMContentLoaded', () => {
                setTimeout(exportPDF, 600);
            });
        @endif
    </script>
</body>
</html>
