# PANDUAN ALUR PENGGUNAAN SISTEM (SOP)
## MODUL PENGADAAN & TRANSAKSI BELANJA BARANG DAN JASA
### Aplikasi Monitoring Realisasi Anggaran — *Opera Digital*

---

## 📌 DAFTAR ISI
1. [Gambaran Umum Modul](#1-gambaran-umum-modul)
2. [Prasyarat Master Data (Sebelum Input Transaksi)](#2-prasyarat-master-data-sebelum-input-transaksi)
3. [Alur 1: Pembuatan Kontrak / SPK Pengadaan Barang & Jasa](#3-alur-1-pembuatan-kontrak--spk-pengadaan-barang--jasa)
4. [Alur 2: Pencatatan Realisasi Anggaran & Pembayaran (SP2D / SPM / BKU)](#4-alur-2-pencatatan-realisasi-anggaran--pembayaran-sp2d--spm--bku)
5. [Alur 3: Penanganan Khusus & Fitur Otomatisasi](#5-alur-3-penanganan-khusus--fitur-otomatisasi)
6. [Alur 4: Monitoring, Evaluasi, dan Laporan](#6-alur-4-monitoring-evaluasi-dan-laporan)
7. [Diagram Alur Kerja (Workflow Diagram)](#7-diagram-alur-kerja-workflow-diagram)

---

## 1. Gambaran Umum Modul
Modul Transaksi Belanja Barang dan Jasa pada **Opera Digital** dirancang untuk mencatat, memonitor, dan mengendalikan seluruh siklus pengadaan mulai dari penerbitan **Kontrak / Surat Perintah Kerja (SPK)** hingga pencairan anggaran melalui **SP2D / SPM / Kuitansi Realisasi**, termasuk memantau kesesuaian antara serapan keuangan (nominal) dan progres fisik pekerjaan.

---

## 2. Prasyarat Master Data (Sebelum Input Transaksi)
Sebelum operator melakukan input transaksi kontrak dan realisasi, pastikan data berikut telah dikonfigurasi oleh Administrator:

1. **Master PPTK & User Operator**:
   - Pejabat Pelaksana Teknis Kegiatan (PPTK) dan Operator penginput sudah terdaftar.
2. **Master Rekening Belanja & Kategori Rekening**:
   - Kode rekening belanja (misal: *5.1.02.01.01.xxxx - Belanja Alat Tulis Kantor*) sudah aktif.
3. **Master Mapping Rekening**:
   - Rekening belanja telah dipetakan ke PPTK dan Operator yang berhak mengakses.
4. **Master Pagu Anggaran (DPA)**:
   - Alokasi pagu tahun anggaran aktif sudah terinput dan memiliki saldo pagu yang valid.
5. **Master Rekanan & Bank (Opsional)**:
   - Daftar pihak ketiga/penyedia dapat didaftarkan di awal atau diinput langsung secara fleksibel saat pembuatan kontrak.

---

## 3. Alur 1: Pembuatan Kontrak / SPK Pengadaan Barang & Jasa

```
[ Menu: Transaksi -> Kontrak Kerja -> Tombol: Buat Kontrak Baru ]
```

### Langkah-langkah Pengisian:
1. **Nomor Kontrak / SPK**:
   - **Otomatis**: Sistem akan men-generate nomor urut kontrak secara otomatis (misal: `001/SPK/DISPORA/IX/2026`).
   - **Tombol Refresh Nomor**: Jika tanggal kontrak diubah, klik tombol *refresh* di samping input untuk menyesuaikan nomor urut dan bulan Romawi sesuai tanggal yang dipilih.
2. **Tanggal Kontrak**:
   - Pilih tanggal penandatanganan kontrak/SPK kerja sama.
3. **Sumber PAGU Anggaran**:
   - Pilih rekening belanja sumber dana.
   - **Live Info Box PAGU**: Sistem menampilkan rincian *Nilai Pagu Asli*, *Realisasi Terpakai*, dan *Sisa Pagu Tersedia*.
   - **Peringatan Real-time**: Jika nilai kontrak melebihi sisa pagu, sistem akan memberikan notifikasi peringatan (*warning*).
4. **Pihak Rekanan / Vendor**:
   Tersedia 2 opsi pemilihan:
   - **Opsi A (Dari Database)**: Pilih penyedia yang sudah terdaftar di Master Rekanan.
   - **Opsi B (Teks Bebas / Manual)**: Ketik nama perusahaan/rekanan baru. Tersedia formulir opsional (*Nama Pimpinan, NPWP, Bank, No. Rekening*) serta *switch* untuk **otomatis menyimpan rekanan tersebut ke master database**.
5. **Nama Pekerjaan / Pengadaan**:
   - Tulis nama paket pekerjaan pengadaan barang/jasa secara lengkap.
6. **Nilai Kontrak (Rp)**:
   - Masukkan total nilai kontrak kerja sama.
7. **Jangka Waktu Pelaksanaan**:
   - Tentukan *Tanggal Mulai* dan *Tanggal Selesai* (Deadline pekerjaan).
8. **Status Kontrak**:
   - Pilih status awal: `Berjalan` (aktif), `Selesai`, atau `Dibatalkan`.
9. **Simpan Kontrak**:
   - Klik **Simpan Kontrak**. Data kontrak akan tampil di tabel daftar kontrak dengan status pembayaran awal Rp 0 (Sisa Tagihan = Nilai Kontrak).

---

## 4. Alur 2: Pencatatan Realisasi Anggaran & Pembayaran (SP2D / SPM / BKU)

```
[ Menu: Transaksi -> Realisasi Anggaran -> Tombol: Input Realisasi ]
```

### Langkah-langkah Pengisian:
1. **Terkait Kontrak Kerja (Opsional)**:
   - **Jika melalui Kontrak**: Pilih nomor kontrak terkait. Sistem akan **otomatis mengisi Pos Pagu dan Rekanan Penerima** sesuai data kontrak tersebut.
   - **Jika Non-Kontrak**: Pilih *Tanpa Kontrak (Non-Kontrak / UP / GU / Belanja Langsung)*, lalu pilih Pos PAGU secara mandiri.
2. **Nomor Realisasi / SP2D / BKU**:
   - Masukkan nomor bukti pengeluaran resmi (contoh: `SP2D/005/LS/IX/2026` atau `BKP-042`).
3. **Tanggal Realisasi / Pencairan**:
   - Masukkan tanggal pencairan dana / kas keluar.
4. **Status Pembayaran**:
   - Pilih `Sudah Membayar` (dana telah cair/dibayarkan) atau `Belum Membayar` (masih proses verifikasi).
5. **Jumlah Realisasi Nominal (Rp)**:
   - Masukkan nominal uang yang dicairkan/dibayarkan pada tahap ini (bisa pembayaran bertahap/termin atau lunas 100%).
6. **Realisasi Fisik (%) & Capaian Output**:
   - **Realisasi Fisik (%)**: Masukkan persentase kemajuan fisik (0% - 100%).
   - **Capaian Fisik yang Dibayarkan**: Rincian volume/output barang/jasa (contoh: *Pekerjaan Fisik 50%*, *Pengadaan 10 Unit Laptop*, atau *Termin I*).
7. **Upload Bukti Dokumen**:
   - Lampirkan scan bukti SP2D / BAST / Kuitansi (Format PDF/JPG/PNG, Max 5MB).
8. **Pencatatan Kendala / Permasalahan (Early Warning System)**:
   - Jika pelaksanaan mengalami kendala, pilih **Kategori Permasalahan** (*Fisik, Dokumen, Lambat, Anggaran, Kontrak, Penyedia*).
   - Tuliskan **Uraian Kendala & Solusi** tindak lanjutnya.
9. **Simpan Realisasi**:
   - Klik **Simpan Realisasi**.
   - Sistem secara otomatis akan memotong **Sisa PAGU Anggaran** dan mengurangi **Sisa Tagihan Kontrak**.

---

## 5. Alur 3: Penanganan Khusus & Fitur Otomatisasi

### A. Otomatisasi Pergeseran PAGU (Auto-Shifting)
- Apabila suatu kontrak awalnya dialokasikan pada *PAGU Rekening A*, namun saat pencairan realisasi dialihkan ke *PAGU Rekening B*, sistem akan mendeteksi perbedaan tersebut dan menampilkan **Notifikasi Pergeseran Otomatis**.
- Transaksi pergeseran pagu akan tercatat otomatis di menu **Transaksi Pergeseran Pagu** untuk menjaga transparansi audit.

### B. Tracking Sisa Tagihan Kontrak (Termin)
- Satu kontrak pengadaan dapat dicairkan melalui beberapa kali realisasi (Termin 1, Termin 2, Pelunasan).
- Setiap kali realisasi baru disimpan, sistem memperbarui sisa kontrak secara *real-time*:
  $$\text{Sisa Pembayaran Kontrak} = \text{Nilai Kontrak} - \sum \text{Realisasi Terbayar}$$

---

## 6. Alur 4: Monitoring, Evaluasi, dan Laporan

1. **Dashboard Eksekutif**:
   - Menampilkan persentase serapan keuangan vs progres fisik pengadaan barang/jasa.
   - Status deviasi (Apakah ada pekerjaan yang deviasi minus / mengalami keterlambatan fisik).
2. **Laporan Realisasi & Kontrak**:
   - Menu **Laporan -> Laporan Kontrak**: Rekapitulasi seluruh paket pengadaan barang dan jasa per tahun anggaran.
   - Menu **Laporan -> Laporan Realisasi**: Rekapitulasi rincian SP2D per rekening belanja, PPTK, dan rekanan.
   - **Export Data**: Seluruh laporan dapat diexport ke format **PDF**, **Excel**, atau langsung **Cetak Dokumen**.

---

## 7. Diagram Alur Kerja (Workflow Diagram)

```mermaid
flowchart TD
    A[Mulai: Perencanaan Pengadaan] --> B[Master Data Siap: Pagu DPA, PPTK, Operator, Rekening]
    B --> C[Input Kontrak / SPK Pengadaan]
    C --> D{Cek Sisa Pagu Anggaran}
    D -- Pagu Cukup --> E[Kontrak Diterbitkan: Status Berjalan]
    D -- Pagu Kurang --> F[Peringatan Saldo Pagu / Pergeseran Pagu]
    F --> E
    E --> G[Pelaksanaan Pekerjaan oleh Rekanan/Penyedia]
    G --> H[Input Transaksi Realisasi / SP2D]
    H --> I[Input Capaian Fisik % & Output Barang/Jasa]
    H --> J[Upload Bukti SP2D / BAST]
    H --> K[Catat Kendala / Permasalahan jika ada]
    I & J & K --> L[Sistem Mengurangi Sisa Pagu & Sisa Kontrak]
    L --> M{Pekerjaan & Pembayaran Selesai?}
    M -- Belum Lunas --> G
    M -- Selesai 100% --> N[Ubah Status Kontrak: Selesai]
    N --> O[Laporan & Rekapitulasi Otomatis: PDF / Excel]
```

---
*Dokumentasi ini dibuat sebagai standar operasional prosedur (SOP) Modul Pengadaan Transaksi Barang & Jasa pada Sistem Opera Digital.*
