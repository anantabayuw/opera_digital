# 📋 IMPLEMENTATION PLAN (RENCANA & DOKUMENTASI IMPLEMENTASI FITUR)
> **OPERA DIGITAL - Sistem Monitoring & Realisasi Anggaran**

Dokumen ini berisi rencana implementasi fitur, arsitektur teknis, status pengerjaan, dan catatan perubahan untuk setiap pembaruan sistem Opera Digital.

---

## 🚀 Ringkasan Modul & Rencana Implementasi

| Modul / Fitur | Status | Target Role | Keterangan & Rute |
| :--- | :---: | :---: | :--- |
| **1. Ubah Password Pengguna (Self-Service)** | ✅ Selesai | Semua (Operator & Admin) | `PUT /password` (`password.update`) |
| **2. Nomor Kontrak / SPK Otomatis** | ✅ Selesai | Admin / Operator | `/transaksi/kontrak/*` |
| **3. Tema & Tampilan Antarmuka Asli (Original Palette)** | ✅ Selesai | Semua Pengguna | Modern Classic Blue / Slate Palette |
| **4. Master Mapping Rekening (PPTK & Operator)** | ✅ Selesai | Admin | `/master/mapping-rekening` |
| **5. Manajemen Master Data (User, PPTK, Rekening, Pagu, Bank, Rekanan)** | ✅ Selesai | Admin / Operator | `/master/*` |
| **6. Transaksi Kontrak & Realisasi Anggaran** | ✅ Selesai | Admin / Operator | `/transaksi/kontrak`, `/transaksi/realisasi` |
| **7. Transaksi Pergeseran PAGU Anggaran** | ✅ Selesai | Admin | `/transaksi/pergeseran-pagu` |
| **8. Modul Laporan & Cetak PDF / Print Preview** | ✅ Selesai | Admin / Operator | `/laporan/*` |

---

## 🔒 1. Modul Ubah Password Pengguna (Self-Service)

### 📌 Latar Belakang & Tujuan
Memberikan fleksibilitas dan keamanan bagi seluruh pengguna yang sedang login (khususnya Operator dan Administrator) untuk dapat memperbarui kata sandi akun masing-masing secara mandiri melalui antarmuka navigasi tanpa harus meminta bantuan Administrator.

### 📐 Desain & Penempatan Antarmuka (UI/UX)
- **Lokasi Menu**: Ditempatkan tepat di atas tombol **Logout** pada dropdown profil pengguna di navbar atas (`resources/views/layouts/header.blade.php`).
- **Komponen Interaktif**:
  - Tombol menu dropdown: `<button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalUbahPassword">` dengan ikon kunci emas (`fa-solid fa-key text-warning`).
  - Modal Bootstrap 5 terintegrasi (`#modalUbahPassword`):
    - Input **Password Saat Ini** (wajib, diverifikasi terhadap hash kata sandi aktif).
    - Input **Password Baru** (wajib, minimal 6 karakter, harus berbeda dengan password lama).
    - Input **Konfirmasi Password Baru** (wajib, harus cocok dengan password baru).
    - Fitur **Toggle Show/Hide Password**: Ikon mata interaktif untuk melihat/menyembunyikan teks password di setiap input.
    - Notifikasi Toast SweetAlert2 (Top-Right) untuk status sukses atau pesan kesalahan validasi.

---

## 📑 2. Modul Nomor Kontrak / SPK Otomatis

### 📌 Latar Belakang & Tujuan
Menghilangkan proses input manual nomor kontrak/SPK untuk menghindari kesalahan ketik (*human error*), duplikasi nomor, atau ketidakkonsistenan format penomoran dokumen antar operator dan admin.

### 📐 Format Standar Penomoran
```text
{NO_URUT_3_DIGIT}/SPK/OPERA/{BULAN_ROMAWI}/{TAHUN}
Contoh: 001/SPK/OPERA/IX/2026
```
- **Nomor Urut**: 3 digit (`001`, `002`, `003`, dst.) yang dihitung otomatis berdasarkan nomor tertinggi dan jumlah kontrak pada tahun bersangkutan.
- **Bulan Romawi**: Dikonversi otomatis dari tanggal kontrak (`I` hingga `XII`).
- **Tahun**: 4 digit tahun kalender dari tanggal kontrak.

### ⚙️ Alur & Logika Backend
1. **Method Model**: `App\Models\Kontrak::generateNomorKontrak(?string $tanggal = null): string`.
2. **Endpoint AJAX**: `GET /transaksi/kontrak/generate-nomor?tanggal=YYYY-MM-DD` (`transaksi.kontrak.generate-nomor`) untuk memperbarui nomor secara dinamis di antarmuka saat pengguna memilih/mengubah tanggal kontrak.
3. **Controller & Form**:
   - `create()`: Mengirim `$nomorOtomatis` ke view.
   - `store()`: Jika input nomor kontrak kosong, otomatis diisi oleh backend menggunakan generator.
   - `create.blade.php`: Input `nomor_kontrak` diset `readonly` dengan badge **Dibuat Otomatis** dan tombol refresh nomor.
   - `edit.blade.php`: Input `nomor_kontrak` berstatus `readonly` terdaftar.

### 🧪 Pengujian Otomatis (Automated Testing)
File pengujian: [`tests/Feature/KontrakAutoNumberTest.php`](file:///c:/xampp/htdocs/opera_digital/tests/Feature/KontrakAutoNumberTest.php)
- ✅ `test_generate_nomor_kontrak_format`: Verifikasi format standar dan inkrementasi nomor urut.
- ✅ `test_ajax_generate_nomor_endpoint`: Verifikasi response JSON dari API generator nomor.
- ✅ `test_create_kontrak_screen_displays_auto_nomor`: Memastikan tampilan form membuat kontrak menampilkan nomor otomatis.
- ✅ `test_store_kontrak_auto_generates_if_empty`: Memastikan penyimpanan kontrak secara otomatis men-generate nomor jika tidak dikirim dari form.

---

## 🗂 3. Rencana Pembaruan Mendatang (Backlog & Roadmap)

1. **Two-Factor Authentication (2FA) / OTP** (Opsional untuk Admin tingkat lanjut).
2. **Log Riwayat Pergantian Password** (Audit trail keamanan akun).
3. **Profil Pengguna Lengkap**: Pengubahan avatar profil atau foto pengguna.

---
*Dokumen diperbarui otomatis setiap ada perubahan dan penambahan fitur pada Opera Digital.*
