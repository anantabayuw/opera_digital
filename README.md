# OPERA DIGITAL
> **Optimalisasi Perencanaan dan Monitoring Evaluasi Program Berbasis Digital**  
> *Sistem Terpadu Pengelolaan Pagu Anggaran, Kontrak Pengadaan Barang & Jasa, Realisasi Belanja, dan Pemetaan Rekening.*

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

---

## 📌 Daftar Isi
- [Tentang Projek](#-tentang-projek)
- [Fitur Utama & Keunggulan](#-fitur-utama--keunggulan)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Arsitektur & Skema Database](#-arsitektur--skema-database)
  - [Skema Database & ERD Terpadu](#skema-database--erd-terpadu)
  - [Alur Bisnis Utama (Business Workflow)](#alur-bisnis-utama-business-workflow)
- [Struktur Direktori Projek](#-struktur-direktori-projek)
- [Instalasi & Menjalankan Projek](#-instalasi--menjalankan-projek)
  - [Prasyarat Sistem](#prasyarat-sistem)
  - [Langkah Instalasi](#langkah-instalasi)
  - [Kredensial Default (Seeder)](#kredensial-default-seeder)
- [Daftar Modul Lengkap](#-daftar-modul-lengkap)
- [Panduan SOP Modul Barang & Jasa](#-panduan-sop-modul-barang--jasa)
- [Panduan Kolaborasi & Git Workflow](#-panduan-kolaborasi--git-workflow)
- [Pengujian Otomatis (Testing)](#-pengujian-otomatis-testing)
- [Kontribusi & Lisensi](#-kontribusi--lisensi)

---

## 📖 Tentang Projek

**OPERA DIGITAL** (*Optimalisasi Perencanaan dan Monitoring Evaluasi Program Berbasis Digital*) adalah platform berbasis web modern yang dirancang untuk mengelola, mengendalikan, dan memonitor seluruh siklus anggaran belanja pemerintah/instansi secara transparan, akurat, dan *real-time*.

Sistem ini mengintegrasikan seluruh tahapan mulai dari penetapan DPA / Pagu Anggaran, pemetaan rekening ke PPTK & Operator, penerbitan Kontrak / SPK Pengadaan Barang & Jasa, pencairan realisasi (SP2D / SPM / BKU), pemantauan progres fisik vs keuangan, hingga mutasi pergeseran pagu.

---

## ✨ Fitur Utama & Keunggulan

1. **Pemetaan Rekening (Mapping Rekening)**:
   - Pembagian hak akses rekening belanja untuk **PPTK** dan **Operator Anggaran**.
   - Dilengkapi *Live Auto-Save*, filter pencarian cepat, *Select All*, serta *Audit Log Riwayat Perubahan & Snapshot*.
2. **Manajemen Kontrak & Auto Numbering**:
   - Pembuatan Kontrak / SPK dengan nomor otomatis format Romawi & penyesuaian dinamis per tanggal.
   - Pilihan Rekanan Fleksibel: Dari Master Database atau Teks Bebas (Manual) dengan opsi simpan otomatis ke master.
   - *Live Info Box PAGU* dan *Early Warning System* jika nilai kontrak melebihi sisa anggaran.
3. **Realisasi Anggaran & Evaluasi Fisik**:
   - Pencatatan SP2D/SPM dengan nominal realisasi keuangan dan persentase capaian fisik (0 - 100%).
   - Upload dokumen bukti (PDF/JPG) dan klasifikasi kendala permasalahan lapangan (*Fisik, Dokumen, Lambat, Anggaran, Kontrak, Penyedia*).
   - *Auto-Shifting*: Deteksi otomatis jika realisasi dicairkan dari pos pagu berbeda dengan kontrak.
4. **Pergeseran Pagu Anggaran**:
   - Mutasi dan penyesuaian pagu antar rekening belanja dengan histori audit lengkap dan cetak berita acara.
5. **Dashboard Interaktif & Laporan Eksekutif**:
   - Grafik serapan anggaran, indikator deviasi capaian fisik vs keuangan, dan export laporan ke **PDF**, **Excel**, dan **Print View**.

---

## 🛠 Teknologi yang Digunakan

| Komponen | Teknologi / Library |
| :--- | :--- |
| **Framework Backend** | [Laravel 12](https://laravel.com/) (PHP 8.2+) |
| **Database** | MySQL / MariaDB (Lokal & Produksi), SQLite (Automated Tests) |
| **Frontend Framework** | [Bootstrap 5.3](https://getbootstrap.com/) |
| **UI Components** | DataTables Responsive (BS5), Select2 (BS5 Theme), SweetAlert2, FontAwesome 6 |
| **Typography** | Google Fonts ([Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans)) |
| **Asset Bundler** | [Vite](https://vitejs.dev/) |
| **Testing Engine** | PHPUnit 11 |
| **Code Style** | Laravel Pint (PSR-12) |

---

## 🏛 Arsitektur & Skema Database

### Skema Database & ERD Terpadu

```mermaid
erDiagram
    USERS ||--o{ MAPPING_HISTORY : "mengubah"
    USERS }o--o{ REKENING_BELANJA : "di-mapping ke"
    USERS {
        bigint id PK
        string name
        string email
        string role "admin / operator"
    }

    PPTK }o--o{ REKENING_BELANJA : "membawahi"
    PPTK {
        bigint id PK
        string nama
        string nip
        text keterangan
    }

    KATEGORI_REKENING ||--o{ REKENING_BELANJA : "mengelompokkan"
    KATEGORI_REKENING {
        bigint id PK
        string kode_kategori
        string nama_kategori
    }

    REKENING_BELANJA ||--o{ PAGU_ANGGARAN : "memiliki alokasi"
    REKENING_BELANJA {
        bigint id PK
        bigint kategori_rekening_id FK
        string kode_rekening
        string nama_rekening
    }

    BANK ||--o{ REKANAN : "digunakan oleh"
    BANK {
        bigint id PK
        string kode_bank
        string nama_bank
    }

    REKANAN ||--o{ KONTRAK : "pelaksana"
    REKANAN {
        bigint id PK
        bigint bank_id FK
        string nama_perusahaan
        string nama_pimpinan
        string npwp
        string nomor_rekening
    }

    PAGU_ANGGARAN ||--o{ KONTRAK : "sumber dana"
    PAGU_ANGGARAN ||--o{ REALISASI_ANGGARAN : "dicairkan"
    PAGU_ANGGARAN ||--o{ PERGESERAN_PAGU : "mengalami mutasi"
    PAGU_ANGGARAN {
        bigint id PK
        bigint rekening_belanja_id FK
        year tahun_anggaran
        decimal jumlah_pagu
    }

    KONTRAK ||--o{ REALISASI_ANGGARAN : "dasar pencairan"
    KONTRAK {
        bigint id PK
        bigint pagu_anggaran_id FK
        bigint rekanan_id FK
        string nomor_kontrak
        decimal nilai_kontrak
        date jangka_waktu_mulai
        date jangka_waktu_selesai
        string status
    }

    KATEGORI_PERMASALAHAN ||--o{ REALISASI_ANGGARAN : "klasifikasi kendala"
    KATEGORI_PERMASALAHAN {
        bigint id PK
        string nama_permasalahan
        text deskripsi
    }

    REALISASI_ANGGARAN {
        bigint id PK
        bigint pagu_anggaran_id FK
        bigint kontrak_id FK
        bigint kategori_permasalahan_id FK
        string nomor_realisasi
        decimal jumlah_realisasi
        decimal realisasi_fisik_persen
        string jenis_pembayaran
        date tanggal_realisasi
    }

    PERGESERAN_PAGU {
        bigint id PK
        bigint pagu_anggaran_id FK
        string nomor_dokumen
        decimal pagu_sebelum
        decimal pergeseran
        decimal pagu_setelah
        date tanggal_pergeseran
    }

    MAPPING_HISTORY {
        bigint id PK
        bigint user_id FK
        string type "pptk / operator"
        bigint target_id
        text catatan
        json snapshot_rekenings
    }
```

---

### Alur Bisnis Utama (Business Workflow)

```mermaid
flowchart TD
    A([Mulai]) --> B[1. Master Data: Bank, Rekanan, Kategori, Rekening, PPTK, & Operator]
    B --> C[2. Mapping Rekening Belanja ke PPTK & Operator]
    C --> D[3. Penetapan Pagu Anggaran per Rekening & Tahun]
    D --> E{Apakah Ada Pergeseran Pagu?}
    E -- Ya --> F[Formulir Pergeseran Pagu & Dokumen BA]
    F --> G[Pagu Terupdate]
    E -- Tidak --> G
    G --> H[4. Pembuatan Kontrak / SPK Auto-Number]
    H --> I{Cek Sisa Pagu Anggaran}
    I -- Melebihi --> J[Peringatan Over-Budget / Sesuaikan Nilai]
    J --> H
    I -- Cukup --> K[Simpan Kontrak & Cetak SPK]
    K --> L[5. Rekam Realisasi / SP2D / BKU]
    L --> M[Input Nominal Keuangan & Progres Fisik %]
    L --> N[Upload Bukti SP2D & Catat Kendala jika ada]
    M & N --> O[Auto Update Saldo Pagu & Sisa Tagihan Kontrak]
    O --> P[6. Dashboard Monitoring & Laporan Rekapitulasi]
    P --> Q([Selesai])
```

---

## 📂 Struktur Direktori Projek

```text
opera_digital/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php             # Login & Logout authentication
│   │       ├── Controller.php                 # Base controller
│   │       ├── DashboardController.php        # Widget statistik, serapan pagu, & grafik
│   │       ├── LaporanController.php          # Rekapitulasi laporan anggaran (PDF/Excel)
│   │       ├── Master/                        # Modul Master Data
│   │       │   ├── BankController.php
│   │       │   ├── KategoriRekeningController.php
│   │       │   ├── MappingRekeningController.php  # Mapping PPTK & Operator + History Log
│   │       │   ├── PaguAnggaranController.php
│   │       │   ├── PptkController.php             # Master PPTK
│   │       │   ├── ProfilPerusahaanController.php
│   │       │   ├── RekananController.php
│   │       │   ├── RekeningBelanjaController.php
│   │       │   └── UserController.php             # Manajemen User & Role
│   │       └── Transaksi/                     # Modul Transaksi Operasional
│   │           ├── KontrakController.php          # SPK, Auto Number, Vendor Manual/Master
│   │           ├── PergeseranPaguController.php   # Mutasi & Pergeseran Pagu
│   │           └── RealisasiAnggaranController.php# SP2D, Realisasi Fisik, Permasalahan
│   ├── Models/                                # Eloquent Models & Business Methods
│   │   ├── Bank.php
│   │   ├── KategoriPermasalahan.php
│   │   ├── KategoriRekening.php
│   │   ├── Kontrak.php
│   │   ├── MappingHistory.php
│   │   ├── PaguAnggaran.php
│   │   ├── PergeseranPagu.php
│   │   ├── Pptk.php
│   │   ├── ProfilPerusahaan.php
│   │   ├── RealisasiAnggaran.php
│   │   ├── Rekanan.php
│   │   ├── RekeningBelanja.php
│   │   └── User.php
├── database/
│   ├── migrations/                            # Skema migrasi database
│   └── seeders/                               # Database seeder default
├── resources/
│   ├── css/ & js/                             # Source styling & script
│   └── views/                                 # Blade Views
│       ├── auth/login.blade.php
│       ├── dashboard/index.blade.php
│       ├── laporan/                           # Laporan Realisasi, Kontrak, Pergeseran
│       ├── layouts/                           # Master layout, navbar, sidebar, toast
│       ├── master/                            # User, PPTK, Mapping, Bank, Rekening, Pagu
│       └── transaksi/                         # Kontrak, Realisasi, Pergeseran
├── readme_barangjasa.md                       # SOP Alur Transaksi Pengadaan Barang & Jasa
├── CHANGELOG.txt                              # Riwayat pembaruan versi
└── tests/                                     # Automated test suite
```

---

## 🚀 Instalasi & Menjalankan Projek

### Prasyarat Sistem
- **PHP** `>= 8.2` (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `xml`, `bcmath`)
- **Composer** `>= 2.2`
- **Node.js** `>= 18.x` & **NPM**
- **Web Server & Database**: Apache / Nginx & MySQL / MariaDB (misal via XAMPP)

---

### Langkah Instalasi

1. **Clone Repositori**:
   ```bash
   git clone https://github.com/anantabayuw/opera_digital.git
   cd opera_digital
   ```

2. **Instal Dependensi Backend (Composer)**:
   ```bash
   composer install
   ```

3. **Instal Dependensi Frontend (NPM)**:
   ```bash
   npm install
   ```

4. **Konfigurasi Environment (`.env`)**:
   ```bash
   cp .env.example .env
   ```
   Sesuaikan konfigurasi database pada `.env`:
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=opera_digital
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

6. **Jalankan Migrasi & Database Seeder**:
   ```bash
   php artisan migrate --seed
   ```

7. **Kompilasi Asset Frontend & Storage Link**:
   ```bash
   php artisan storage:link
   npm run build
   ```

8. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser melalui: `http://127.0.0.1:8000` atau via folder XAMPP `http://localhost/opera_digital/public`.

---

### Kredensial Default (Seeder)

| Role | Email / Username | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@opera.digital` | `password` | Akses penuh seluruh master data, transaksi, mapping, dan manajemen user |
| **Operator** | `operator@opera.digital` | `password` | Menginput kontrak & realisasi sesuai rekening belanja yang dimapping |

---

## 📊 Daftar Modul Lengkap

### 1. Modul Master Data
- **Manajemen Pengguna & Role**: Kelola akun Administrator dan Operator, reset password.
- **Master PPTK**: Pendaftaran Pejabat Pelaksana Teknis Kegiatan beserta NIP.
- **Master Mapping Rekening**: Pemetaan rekening belanja ke PPTK dan Operator dengan checklist dinamis, live save, dan audit trail log.
- **Master Rekening Belanja & Kategori**: Kode akun belanja terstruktur.
- **PAGU Anggaran (DPA)**: Alokasi anggaran per tahun dengan riwayat realisasi.
- **Master Rekanan (Vendor) & Bank**: Database rekanan pihak ketiga dan bank pencairan.
- **Profil Instansi**: Identitas instansi, kepala dinas/pimpinan untuk cetak dokumen resmi.

### 2. Modul Transaksi Operasional
- **Kontrak Pengadaan Barang & Jasa**: Auto-numbering SPK, mode vendor master/manual, validasi pagu.
- **Realisasi Anggaran (SP2D)**: Realisasi keuangan vs fisik, upload bukti BAST, pencatatan kendala.
- **Pergeseran Pagu**: Mutasi antar rekening belanja dengan dokumen berita acara.

### 3. Modul Monitoring & Laporan
- **Dashboard Analitik**: Indikator serapan belanja, persentase fisik, status deviasi.
- **Laporan Realisasi & Kontrak**: Filter per rekening, per PPTK, per vendor dengan opsi export PDF dan Excel.

---

## 📑 Panduan SOP Modul Barang & Jasa

Untuk panduan operasional langkah demi langkah penginputan transaksi pengadaan barang dan jasa, silakan baca dokumentasi khusus pada:
👉 **[readme_barangjasa.md](readme_barangjasa.md)**

---

## 🤝 Panduan Kolaborasi & Git Workflow

1. **Branching Strategy**:
   - `main`: Branch produksi yang stabil (*production-ready*).
   - `developer`: Branch integrasi pengembangan aktif.
   - `feat/nama-fitur` atau `fix/nama-bug`: Branch pengerjaan fitur/perbaikan.
2. **Conventional Commits**:
   - `feat:` Penambahan fitur baru.
   - `fix:` Perbaikan bug / error.
   - `docs:` Pembaruan dokumentasi.
   - `refactor:` Restrukturisasi kode.
3. **Pencatatan Riwayat**:
   Setiap perubahan penting dicatat pada [CHANGELOG.txt](CHANGELOG.txt).

---

## 🧪 Pengujian Otomatis (Testing)

Jalankan test suite untuk memastikan integritas logika bisnis:
```bash
php artisan test
```

---

## 📄 Lisensi & Pembuat

- **Sistem**: Opera Digital
- **Pengembang**: Ananta Bayu W. & Tim Pengembang Opera Digital
- **Lisensi**: [MIT License](LICENSE)
