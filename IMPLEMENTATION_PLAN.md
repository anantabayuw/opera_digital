# 📋 IMPLEMENTATION PLAN (RENCANA & DOKUMENTASI IMPLEMENTASI FITUR)
> **OPERA DIGITAL - Sistem Monitoring & Realisasi Anggaran**

Dokumen ini berisi rencana implementasi fitur, arsitektur teknis, status pengerjaan, dan catatan perubahan untuk setiap pembaruan sistem Opera Digital.

---

## 🚀 Ringkasan Modul & Rencana Implementasi

| Modul / Fitur | Status | Target Role | Keterangan & Rute |
| :--- | :---: | :---: | :--- |
| **1. Ubah Password Pengguna (Self-Service)** | ✅ Selesai | Semua (Operator & Admin) | `PUT /password` (`password.update`) |
| **2. Master Mapping Rekening (PPTK & Operator)** | ✅ Selesai | Admin | `/master/mapping-rekening` |
| **3. Manajemen Master Data (User, PPTK, Rekening, Pagu, Bank, Rekanan)** | ✅ Selesai | Admin / Operator | `/master/*` |
| **4. Transaksi Kontrak & Realisasi Anggaran** | ✅ Selesai | Admin / Operator | `/transaksi/kontrak`, `/transaksi/realisasi` |
| **5. Transaksi Pergeseran PAGU Anggaran** | ✅ Selesai | Admin | `/transaksi/pergeseran-pagu` |
| **6. Modul Laporan & Cetak PDF / Print Preview** | ✅ Selesai | Admin / Operator | `/laporan/*` |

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

### ⚙️ Alur & Logika Backend
1. **Routing**: `PUT /password` -> `App\Http\Controllers\AuthController@updatePassword` dengan nama rute `password.update` di dalam middleware group `auth`.
2. **Aturan Validasi**:
   ```php
   $validated = $request->validate([
       'current_password' => ['required', 'string', 'current_password'],
       'password' => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
   ], [
       'current_password.required' => 'Password saat ini wajib diisi.',
       'current_password.current_password' => 'Password saat ini yang Anda masukkan salah.',
       'password.required' => 'Password baru wajib diisi.',
       'password.min' => 'Password baru minimal terdiri dari 6 karakter.',
       'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
       'password.different' => 'Password baru tidak boleh sama dengan password saat ini.',
   ]);
   ```
3. **Penyimpanan**: Hash kata sandi baru menggunakan `Hash::make()` dan simpan ke model `User` yang sedang aktif (`$request->user()->update(...)`).
4. **Respon**: Redirect kembali (`back()`) dengan session flash `success` yang memicu Toast SweetAlert2.

### 🧪 Pengujian Otomatis (Automated Testing)
File pengujian: [`tests/Feature/UserPasswordTest.php`](file:///c:/xampp/htdocs/opera_digital/tests/Feature/UserPasswordTest.php)
- ✅ `test_guest_cannot_update_password`: Tamu tanpa login ditolak dan diarahkan ke login.
- ✅ `test_operator_can_update_password_with_valid_current_password`: Operator dapat sukses mengubah kata sandi dengan verifikasi password saat ini yang benar.
- ✅ `test_operator_cannot_update_password_with_wrong_current_password`: Validasi gagal jika password lama salah.
- ✅ `test_operator_cannot_update_password_if_confirmation_mismatches`: Validasi gagal jika konfirmasi password baru tidak cocok.
- ✅ `test_operator_cannot_use_same_password_as_current`: Validasi gagal jika password baru sama dengan password lama.
- ✅ `test_operator_can_login_with_new_password_after_change`: Memastikan login berhasil dengan password baru setelah logout.
- ✅ `test_header_contains_ubah_password_menu_and_modal`: Memastikan elemen menu dan modal terpasang di header template.

---

## 🗂 2. Rencana Pembaruan Mendatang (Backlog & Roadmap)

1. **Two-Factor Authentication (2FA) / OTP** (Opsional untuk Admin tingkat lanjut).
2. **Log Riwayat Pergantian Password** (Audit trail keamanan akun).
3. **Profil Pengguna Lengkap**: Pengubahan avatar profil atau foto pengguna.

---
*Dokumen diperbarui otomatis setiap ada perubahan dan penambahan fitur pada Opera Digital.*
