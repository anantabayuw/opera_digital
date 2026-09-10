# OPERA DIGITAL
> **Sistem Informasi Monitoring & Realisasi Anggaran, Kontrak Pengadaan, dan Pergeseran Pagu**

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

---

## 📌 Daftar Isi
- [Tentang Projek](#-tentang-projek)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Arsitektur Projek](#-arsitektur-projek)
  - [Pola Desain (Architecture Pattern)](#pola-desain-architecture-pattern)
  - [Skema & Relasi Database (ERD)](#skema--relasi-database-erd)
  - [Alur Bisnis Utama (Business Workflow)](#alur-bisnis-utama-business-workflow)
- [Struktur Direktori](#-struktur-direktori)
- [Instalasi & Menjalankan Projek](#-instalasi--menjalankan-projek)
  - [Prasyarat Sistem](#prasyarat-sistem)
  - [Langkah Instalasi](#langkah-instalasi)
  - [Kredensial Default (Seeder)](#kredensial-default-seeder)
- [Daftar Modul & Fitur](#-daftar-modul--fitur)
- [Panduan Kolaborasi Tim](#-panduan-kolaborasi-tim)
  - [Git Workflow & Branching Strategy](#git-workflow--branching-strategy)
  - [Standar Pesan Commit (Conventional Commits)](#standar-pesan-commit-conventional-commits)
  - [Standar Kode (Code Quality)](#standar-kode-code-quality)
  - [Pencatatan Riwayat (CHANGELOG.txt)](#pencatatan-riwayat-changelogtxt)
- [Pengujian Otomatis (Testing)](#-pengujian-otomatis-testing)
- [Kontribusi & Lisensi](#-kontribusi--lisensi)

---

## 📖 Tentang Projek

**OPERA DIGITAL** adalah platform berbasis web untuk mengelola, memonitor, dan merealisasikan alokasi anggaran belanja secara transparan dan akurat. Sistem ini dirancang untuk mencakup siklus pengelolaan anggaran dari penetapan pagu, penerbitan kontrak pengadaan barang/jasa, pencairan realisasi (keuangan dan fisik), hingga mutasi/pergeseran pagu antar rekening.

### Fitur Utama:
1. **Pemantauan Pagu & Realisasi Real-Time**: Perhitungan serapan anggaran, sisa saldo pagu, dan riwayat realisasi per rekening belanja.
2. **Manajemen Kontrak & Pihak Rekanan**: Pengelolaan kontrak pekerjaan dengan validasi sisa pagu, opsi rekanan master atau manual, dan template cetak SPK.
3. **Realisasi Anggaran & Evaluasi Fisik**: Pencatatan pencairan (SPM/SP2D/Kuitansi) dengan pemantauan persentase fisik dan identifikasi kategori kendala/permasalahan.
4. **Pergeseran Pagu Anggaran**: Mekanisme revisi/mutasi pagu belanja secara tercatat dengan dokumen berita acara/cetak pergeseran.
5. **Dashboard Analitik**: Visualisasi statistik anggaran, progress bar serapan belanja, dan daftar kontrak/realisasi terbaru.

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

## 🏛 Arsitektur Projek

### Pola Desain (Architecture Pattern)
Projek ini dibangun menggunakan arsitektur **Model-View-Controller (MVC)** standar Laravel yang terstruktur rapi:
- **Models (`app/Models`)**: Menangani representasi data, mutator/accessor bisnis (seperti hitung sisa pagu otomatis), relasi antar tabel Eloquent, dan *casts*.
- **Controllers (`app/Http/Controllers`)**: Terbagi menjadi 2 sub-domain utama:
  - `Master/`: Pengelolaan entitas master (Bank, Rekanan, Kategori Rekening, Rekening Belanja, Pagu Anggaran, Profil Perusahaan).
  - `Transaksi/`: Alur operasional bisnis (Kontrak, Realisasi Anggaran, Pergeseran Pagu).
- **Views (`resources/views`)**: Menggunakan Blade template engine dengan komponen modular (Layout induk, Header, Sidebar, Modals, Cetak Print View).
- **Middleware & Security**: Proteksi rute berbasis otentikasi (`auth` / `guest`), CSRF Protection, dan validasi request server-side.

---

### Skema & Relasi Database (ERD)

```mermaid
erDiagram
    PROFIL_PERUSAHAAN {
        bigint id PK
        string nama_instansi
        string alamat
        string pimpinan_nama
        string pimpinan_nip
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
        string nama_rekanan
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
        string nomor_bukti
        decimal nominal_realisasi
        decimal realisasi_fisik_persen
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
```

---

### Alur Bisnis Utama (Business Workflow)

```mermaid
flowchart TD
    A([Mulai]) --> B[1. Input Master Data: Bank, Rekanan, Kategori & Rekening]
    B --> C[2. Input Pagu Anggaran per Rekening & Tahun]
    C --> D{Apakah ada Pergeseran Pagu?}
    D -- Ya --> E[Proses Pergeseran Pagu & Cetak Dokumen Revisi]
    E --> F[Pagu Terupdate]
    D -- Tidak --> F
    F --> G[3. Buat Kontrak Pengadaan / SPK]
    G --> H{Cek Nilai Kontrak vs Sisa Pagu}
    H -- Melebihi --> I[Peringatan Validasi: Saldo Pagu Tidak Cukup]
    I --> G
    H -- Cukup --> J[Simpan Kontrak & Cetak SPK]
    J --> K[4. Rekam Realisasi Anggaran / SP2D]
    K --> L[Input Realisasi Keuangan & Realisasi Fisik %]
    L --> M[Identifikasi Kategori Permasalahan Jika Ada Kendala]
    M --> N[5. Monitoring Dashboard & Laporan Rekapitulasi]
    N --> O([Selesai])
```

---

## 📂 Struktur Direktori

Berikut adalah peta struktur direktori projek **Opera Digital**:

```text
opera_digital/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php             # Login & Logout authentication
│   │       ├── Controller.php                 # Base controller
│   │       ├── DashboardController.php        # Widget statistik, serapan pagu, & grafik
│   │       ├── LaporanController.php          # Rekapitulasi laporan anggaran
│   │       ├── Master/                        # Modul Master Data
│   │       │   ├── BankController.php
│   │       │   ├── KategoriRekeningController.php
│   │       │   ├── PaguAnggaranController.php
│   │       │   ├── ProfilPerusahaanController.php
│   │       │   ├── RekananController.php
│   │       │   └── RekeningBelanjaController.php
│   │       └── Transaksi/                     # Modul Transaksi Operasional
│   │           ├── KontrakController.php
│   │           ├── PergeseranPaguController.php
│   │           └── RealisasiAnggaranController.php
│   ├── Models/                                # Eloquent Models & Business Methods
│   │   ├── Bank.php
│   │   ├── KategoriPermasalahan.php
│   │   ├── KategoriRekening.php
│   │   ├── Kontrak.php
│   │   ├── PaguAnggaran.php
│   │   ├── PergeseranPagu.php
│   │   ├── ProfilPerusahaan.php
│   │   ├── RealisasiAnggaran.php
│   │   ├── Rekanan.php
│   │   ├── RekeningBelanja.php
│   │   └── User.php
│   └── Providers/
├── config/                                    # Konfigurasi aplikasi Laravel
├── database/
│   ├── factories/                             # Factory untuk seeding data
│   ├── migrations/                            # Skema migrasi database
│   └── seeders/
│       └── DatabaseSeeder.php                 # Seeder user, bank, master akun, & data sampel
├── public/                                    # Public assets (images, compiled assets)
├── resources/
│   ├── css/                                   # Custom stylesheet
│   ├── js/                                    # Javascript source
│   └── views/                                 # Blade Template Views
│       ├── auth/                              # Halaman Login
│       ├── dashboard/                         # Tampilan Dashboard Utama
│       ├── laporan/                           # Halaman Laporan Anggaran
│       ├── layouts/                           # Layout master (app, sidebar, header)
│       ├── master/                            # View CRUD Master Data
│       │   ├── bank/
│       │   ├── kategori_rekening/
│       │   ├── pagu_anggaran/
│       │   ├── profil/
│       │   ├── rekanan/
│       │   └── rekening_belanja/
│       └── transaksi/                         # View CRUD Transaksi
│           ├── kontrak/
│           ├── pergeseran_pagu/
│           └── realisasi/
├── routes/
│   ├── web.php                                # Definisi rute web aplikasi
│   └── console.php                            # Definisi rute CLI artisan
├── tests/
│   ├── Feature/                               # Test suite fungsional & skenario bisnis
│   │   └── MonitoringAnggaranTest.php
│   └── Unit/
├── CHANGELOG.txt                              # Log riwayat perubahan versi & modul
├── composer.json                              # PHP dependencies & autoloader
├── package.json                               # Node.js dependencies
└── vite.config.js                             # Konfigurasi Vite
```

---

## 🚀 Instalasi & Menjalankan Projek

### Prasyarat Sistem
Pastikan perangkat lokal Anda telah memenuhi spesifikasi berikut:
- **PHP** `>= 8.2` (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `xml`, `bcmath`)
- **Composer** `>= 2.2`
- **Node.js** `>= 18.x` & **NPM**
- **Web Server & Database**: Apache / Nginx & MySQL / MariaDB (misal via XAMPP)

---

### Langkah Instalasi

1. **Clone Repositori**:
   ```bash
   git clone https://github.com/username/opera_digital.git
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
   Salin file konfigurasi contoh:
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

7. **Kompilasi Asset Frontend**:
   - Mode Development:
     ```bash
     npm run dev
     ```
   - Mode Production:
     ```bash
     npm run build
     ```

8. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser melalui URL: `http://127.0.0.1:8000` atau melalui path XAMPP `http://localhost/opera_digital/public`.

---

### Kredensial Default (Seeder)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat login menggunakan akun administrator default:

| Field | Nilai Default |
| :--- | :--- |
| **URL Login** | `/login` |
| **Email** | `admin@opera.digital` |
| **Password** | `password` |
| **Role** | `admin` |

---

## 📊 Daftar Modul & Fitur

### 1. Master Data
- **Profil Perusahaan/Instansi**: Konfigurasi nama OPD/instansi, alamat, pimpinan, NIP untuk keperluan kop surat dan laporan.
- **Master Bank**: Registrasi kode & nama bank mitra untuk pencairan rekening penyedia.
- **Kategori Rekening**: Pengelompokan jenis belanja (Belanja Operasional, Belanja Modal, dll).
- **Rekening Belanja**: Pendaftaran kode akun dan nama akun belanja sesuai bagan akun standar.
- **PAGU Anggaran**: Penetapan pagu per rekening belanja per tahun anggaran, dilengkapi modal histori realisasi interaktif.
- **Pihak Rekanan (Vendor)**: Database vendor, pimpinan perusahaan, NPWP, kontak, dan nomor rekening bank.

### 2. Transaksi
- **Kontrak Pengadaan**: Pencatatan nomor kontrak, waktu pelaksanaan, nilai kontrak (dengan proteksi limit pagu), status aktif/selesai, serta cetak surat perintah kerja.
- **Realisasi Anggaran**: Pencatatan pencairan SPM/SP2D/Kuitansi, persentase kemajuan fisik, unggah bukti transaksi, dan identifikasi kategori kendala.
- **Pergeseran Pagu**: Formulir revisi/mutasi anggaran pagu dengan riwayat perubahan dan template cetak dokumen resmi pergeseran pagu.

### 3. Monitoring & Laporan
- **Dashboard**: Statistik ketersediaan saldo, grafik persentase serapan anggaran, tabel ringkasan transaksi aktif.
- **Laporan Realisasi**: Rekapitulasi serapan anggaran dan sisa pagu per mata anggaran.

---

## 🤝 Panduan Kolaborasi Tim

Untuk menjaga kualitas kode, konsistensi arsitektur, dan kemudahan pelacakan versi saat berkolaborasi, seluruh kontributor **wajib** mematuhi pedoman di bawah ini:

### Git Workflow & Branching Strategy
1. **Branch Utama**:
   - `main`: Branch produksi yang selalu siap rilis (*stable production-ready*).
   - `develop`: Branch integrasi pengembangan aktif.
2. **Branch Fitur & Perbaikan**:
   - Fitur baru: `feat/nama-fitur` (contoh: `feat/export-excel-laporan`)
   - Perbaikan bug: `fix/nama-masalah` (contoh: `fix/validasi-sisa-pagu`)
   - Refactoring: `refactor/nama-modul` (contoh: `refactor/kontrak-controller`)
3. **Pull Request (PR)**:
   - Setiap PR harus memiliki deskripsi yang jelas mengenai perubahan yang dilakukan.
   - Pastikan seluruh automated tests lolos sebelum mengajukan PR.

---

### Standar Pesan Commit (Conventional Commits)
Gunakan format standar pesan commit berikut:
```text
<tipe>(<lingkup/modul>): <penjelasan singkat perubahan>
```

**Tipe Commit yang Digunakan:**
- `feat:` Penambahan fitur atau endpoint baru.
- `fix:` Perbaikan bug atau kesalahan kalkulasi.
- `refactor:` Restrukturisasi kode tanpa mengubah fungsionalitas.
- `docs:` Perubahan atau penambahan dokumentasi.
- `style:` Penyesuaian format/tampilan (Blade, CSS, indentation).
- `test:` Penambahan atau perbaikan unit/feature test.
- `chore:` Pembaruan dependensi, konfigurasi build, dsb.

*Contoh:*
```bash
git commit -m "feat(kontrak): tambah fitur cetak lembar SPK dan validasi pagu"
git commit -m "fix(realisasi): perbaiki perhitungan sisa pagu saat edit pencairan"
```

---

### Standar Kode (Code Quality)
- Ikuti standar **PSR-12** untuk penulisan PHP.
- Jalankan formatting linter menggunakan **Laravel Pint** sebelum melakukan commit:
  ```bash
  ./vendor/bin/pint
  ```

---

### Pencatatan Riwayat (`CHANGELOG.txt`)
Setiap kali menyelesaikan modul, rilis versi baru, atau perbaikan penting, wajib mencatat riwayat pada file [`CHANGELOG.txt`](CHANGELOG.txt) dengan tag standar:
- `[TAMBAH]` : Fitur/modul baru
- `[UBAH]` : Perubahan alur atau tampilan
- `[PERBAIKAN]` : Perbaikan bug
- `[HAPUS]` : Penghapusan modul/kode
- `[DATABASE]` : Perubahan migration / seeder

---

## 🧪 Pengujian Otomatis (Testing)

Projek ini dilengkapi dengan automated feature tests untuk memverifikasi logika bisnis (pagu, realisasi, kontrak, dsb):

Jalankan seluruh test suite dengan perintah:
```bash
php artisan test
```

Untuk menjalankan file test spesifik:
```bash
php artisan test --filter=MonitoringAnggaranTest
```

---

## 📄 Lisensi & Pembuat

- **Pengembang**: Tim Pengembang Opera Digital
- **Lisensi**: [MIT License](LICENSE)
- Dibuat untuk sistem tata kelola anggaran yang terintegrasi, transparan, dan akuntabel.
