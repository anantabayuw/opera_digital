<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriRekening;
use App\Models\RekeningBelanja;
use App\Models\PaguAnggaran;
use App\Models\Bank;
use App\Models\Rekanan;
use App\Models\Kontrak;
use App\Models\RealisasiAnggaran;
use App\Models\KategoriPermasalahan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Default Admin & Operator Users
        User::updateOrCreate(
            ['email' => 'admin@opera.digital'],
            [
                'name' => 'Administrator Opera Digital',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@opera.digital'],
            [
                'name' => 'Operator Opera Digital',
                'password' => Hash::make('password'),
                'role' => 'operator',
            ]
        );

        // 1.1 Seed Kategori Permasalahan
        $kategoriPermasalahanDefaults = [
            ['nama_permasalahan' => 'Fisik', 'deskripsi' => 'Kendala pada fisik pekerjaan / lapangan'],
            ['nama_permasalahan' => 'Dokumen', 'deskripsi' => 'Kendala kelengkapan berkas, administrasi, dan dokumen'],
            ['nama_permasalahan' => 'Lambat', 'deskripsi' => 'Keterlambatan progres atau jadwal pelaksanaan'],
            ['nama_permasalahan' => 'Anggaran', 'deskripsi' => 'Kendala alokasi, ketersediaan, atau pergeseran anggaran'],
            ['nama_permasalahan' => 'Kontrak', 'deskripsi' => 'Kendala klausul, adendum, atau penandatanganan kontrak'],
            ['nama_permasalahan' => 'Penyedia', 'deskripsi' => 'Kendala kinerja, respon, atau kapabilitas rekanan/vendor'],
        ];

        foreach ($kategoriPermasalahanDefaults as $kat) {
            KategoriPermasalahan::firstOrCreate(
                ['nama_permasalahan' => $kat['nama_permasalahan']],
                ['deskripsi' => $kat['deskripsi']]
            );
        }

        // 2. Seed Master Bank
        $bankMandiri = Bank::firstOrCreate(['nama_bank' => 'Bank Mandiri'], [
            'kode_bank' => '008',
            'keterangan' => 'PT Bank Mandiri (Persero) Tbk',
        ]);

        $bankBca = Bank::firstOrCreate(['nama_bank' => 'Bank BCA'], [
            'kode_bank' => '014',
            'keterangan' => 'PT Bank Central Asia Tbk',
        ]);

        $bankBri = Bank::firstOrCreate(['nama_bank' => 'Bank BRI'], [
            'kode_bank' => '002',
            'keterangan' => 'PT Bank Rakyat Indonesia (Persero) Tbk',
        ]);

        $bankBni = Bank::firstOrCreate(['nama_bank' => 'Bank BNI'], [
            'kode_bank' => '009',
            'keterangan' => 'PT Bank Negara Indonesia (Persero) Tbk',
        ]);

        $bankBsi = Bank::firstOrCreate(['nama_bank' => 'Bank Syariah Indonesia (BSI)'], [
            'kode_bank' => '451',
            'keterangan' => 'PT Bank Syariah Indonesia Tbk',
        ]);

        $bankBtn = Bank::firstOrCreate(['nama_bank' => 'Bank BTN'], [
            'kode_bank' => '200',
            'keterangan' => 'PT Bank Tabungan Negara (Persero) Tbk',
        ]);

        $bankCimb = Bank::firstOrCreate(['nama_bank' => 'Bank CIMB Niaga'], [
            'kode_bank' => '022',
            'keterangan' => 'PT Bank CIMB Niaga Tbk',
        ]);

        $bankPermata = Bank::firstOrCreate(['nama_bank' => 'Bank Permata'], [
            'kode_bank' => '013',
            'keterangan' => 'PT Bank Permata Tbk',
        ]);

        $bankDki = Bank::firstOrCreate(['nama_bank' => 'Bank DKI'], [
            'kode_bank' => '111',
            'keterangan' => 'PT Bank DKI - Bank Pembangunan Daerah',
        ]);

        $bankJatim = Bank::firstOrCreate(['nama_bank' => 'Bank Jatim'], [
            'kode_bank' => '114',
            'keterangan' => 'PT Bank Pembangunan Daerah Jawa Timur Tbk',
        ]);

        $bankBjb = Bank::firstOrCreate(['nama_bank' => 'Bank BJB'], [
            'kode_bank' => '110',
            'keterangan' => 'PT Bank Pembangunan Daerah Jawa Barat dan Banten Tbk',
        ]);

        // 3. Seed Master Kategori Rekening
        $kat1 = KategoriRekening::create([
            'kode_kategori' => '5.1.02',
            'nama_kategori' => 'Belanja Barang dan Jasa',
            'deskripsi' => 'Pengadaan barang operasional, perlengkapan kantor, dan jasa pihak ketiga',
        ]);

        $kat2 = KategoriRekening::create([
            'kode_kategori' => '5.2.02',
            'nama_kategori' => 'Belanja Modal',
            'deskripsi' => 'Pengadaan aset tetap, peralatan komputer, server, mesin, dan infrastruktur',
        ]);

        $kat3 = KategoriRekening::create([
            'kode_kategori' => '5.1.01',
            'nama_kategori' => 'Belanja Pegawai',
            'deskripsi' => 'Gaji, tunjangan, dan honorarium pegawai operasional',
        ]);

        $kat4 = KategoriRekening::create([
            'kode_kategori' => '5.1.03',
            'nama_kategori' => 'Belanja Operasional',
            'deskripsi' => 'Biaya operasional kantor, perjalanan dinas, listrik, dan telekomunikasi',
        ]);

        // 4. Seed Master Rekening Belanja
        $rek1 = RekeningBelanja::create([
            'kode_rekening' => '5.1.02.01.01.0024',
            'nama_rekening' => 'Belanja Alat Tulis Kantor (ATK)',
            'kategori_rekening_id' => $kat1->id,
            'kategori' => $kat1->nama_kategori,
            'keterangan' => 'Pengadaan perlengkapan kantor operasional',
        ]);

        $rek2 = RekeningBelanja::create([
            'kode_rekening' => '5.2.02.05.01.0005',
            'nama_rekening' => 'Belanja Modal Peralatan Komputer dan Jaringan',
            'kategori_rekening_id' => $kat2->id,
            'kategori' => $kat2->nama_kategori,
            'keterangan' => 'Pengadaan PC, Laptop, dan Server',
        ]);

        $rek3 = RekeningBelanja::create([
            'kode_rekening' => '5.1.02.02.01.0026',
            'nama_rekening' => 'Belanja Jasa Pengembangan Sistem Informasi & Aplikasi',
            'kategori_rekening_id' => $kat1->id,
            'kategori' => $kat1->nama_kategori,
            'keterangan' => 'Pengembangan software digitalisasi dan integrasi',
        ]);

        $rek4 = RekeningBelanja::create([
            'kode_rekening' => '5.1.02.04.01.0001',
            'nama_rekening' => 'Belanja Perjalanan Dinas Dalam Daerah',
            'kategori_rekening_id' => $kat4->id,
            'kategori' => $kat4->nama_kategori,
            'keterangan' => 'Transport dan akomodasi monitoring lapangan',
        ]);

        // 5. Seed Master PAGU Anggaran
        $pagu1 = PaguAnggaran::create([
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $rek1->id,
            'jumlah_pagu' => 50000000.00, // 50 Juta
            'keterangan' => 'PAGU ATK Semester I & II Tahun 2026',
        ]);

        $pagu2 = PaguAnggaran::create([
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $rek2->id,
            'jumlah_pagu' => 250000000.00, // 250 Juta
            'keterangan' => 'PAGU Pengadaan Server & Komputer Workstation 2026',
        ]);

        $pagu3 = PaguAnggaran::create([
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $rek3->id,
            'jumlah_pagu' => 175000000.00, // 175 Juta
            'keterangan' => 'PAGU Pengembangan Aplikasi Opera Digital 2026',
        ]);

        $pagu4 = PaguAnggaran::create([
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $rek4->id,
            'jumlah_pagu' => 45000000.00, // 45 Juta
            'keterangan' => 'PAGU Perjalanan Dinas 2026',
        ]);

        // 6. Seed Master Rekanan
        $rek_pt1 = Rekanan::create([
            'nama_perusahaan' => 'PT. Sinergi Media Digital',
            'nama_pimpinan' => 'Budi Santoso, S.Kom',
            'npwp' => '01.234.567.8-123.000',
            'alamat' => 'Jl. Sudirman No. 45, Jakarta Pusat',
            'no_telepon' => '021-5551234',
            'email' => 'contact@sinergimedia.co.id',
            'bank_id' => $bankMandiri->id,
            'bank' => $bankMandiri->nama_bank,
            'nomor_rekening' => '123-00-9876543-2',
        ]);

        $rek_cv2 = Rekanan::create([
            'nama_perusahaan' => 'CV. Prima Karya Mandiri',
            'nama_pimpinan' => 'Ir. Hendra Wijaya',
            'npwp' => '02.345.678.9-234.000',
            'alamat' => 'Jl. Gatot Subroto Kav. 12, Jakarta Selatan',
            'no_telepon' => '021-7774567',
            'email' => 'sales@primakarya.id',
            'bank_id' => $bankBca->id,
            'bank' => $bankBca->nama_bank,
            'nomor_rekening' => '882-019-2311',
        ]);

        $rek_pt3 = Rekanan::create([
            'nama_perusahaan' => 'PT. Global Solusi Informatika',
            'nama_pimpinan' => 'Rina Marlina, M.T.',
            'npwp' => '03.456.789.0-345.000',
            'alamat' => 'Jl. HR Rasuna Said Blok X, Jakarta Selatan',
            'no_telepon' => '021-8889900',
            'email' => 'info@globalsolusi.com',
            'bank_id' => $bankBri->id,
            'bank' => $bankBri->nama_bank,
            'nomor_rekening' => '0341-01-002345-50-8',
        ]);

        // 5. Seed Transaksi Kontrak
        $kontrak1 = Kontrak::create([
            'nomor_kontrak' => '027/KTR-TI/OPERA/IV/2026',
            'tanggal_kontrak' => '2026-04-10',
            'rekanan_id' => $rek_pt1->id,
            'pagu_anggaran_id' => $pagu3->id,
            'nama_pekerjaan' => 'Pengembangan Sistem Dashboard Monitoring Opera Digital',
            'nilai_kontrak' => 150000000.00,
            'jangka_waktu_mulai' => '2026-04-15',
            'jangka_waktu_selesai' => '2026-07-15',
            'status' => 'berjalan',
            'keterangan' => 'Kontrak pekerjaan IT berbasis milestone',
        ]);

        $kontrak2 = Kontrak::create([
            'nomor_kontrak' => '028/KTR-PENGADAAN/OPERA/V/2026',
            'tanggal_kontrak' => '2026-05-02',
            'rekanan_id' => $rek_cv2->id,
            'pagu_anggaran_id' => $pagu2->id,
            'nama_pekerjaan' => 'Pengadaan Server dan Perangkat Jaringan Kantor',
            'nilai_kontrak' => 220000000.00,
            'jangka_waktu_mulai' => '2026-05-05',
            'jangka_waktu_selesai' => '2026-06-05',
            'status' => 'selesai',
            'keterangan' => 'Pengadaan perangkat keras lengkap garansi 3 tahun',
        ]);

        // 6. Seed Transaksi Realisasi Anggaran
        RealisasiAnggaran::create([
            'nomor_realisasi' => 'SP2D/001/LS/VI/2026',
            'tanggal_realisasi' => '2026-06-10',
            'pagu_anggaran_id' => $pagu2->id,
            'kontrak_id' => $kontrak2->id,
            'rekanan_id' => $rek_cv2->id,
            'jumlah_realisasi' => 220000000.00,
            'jenis_pembayaran' => 'Sudah Membayar',
            'keterangan' => 'Pembayaran lunas pengadaan server dan perangkat jaringan',
            'bukti_dokumen' => null,
        ]);

        RealisasiAnggaran::create([
            'nomor_realisasi' => 'SP2D/002/LS/V/2026',
            'tanggal_realisasi' => '2026-05-20',
            'pagu_anggaran_id' => $pagu3->id,
            'kontrak_id' => $kontrak1->id,
            'rekanan_id' => $rek_pt1->id,
            'jumlah_realisasi' => 75000000.00,
            'jenis_pembayaran' => 'Sudah Membayar',
            'keterangan' => 'Pembayaran uang muka dan laporan milestone 1 sistem',
            'bukti_dokumen' => null,
        ]);

        RealisasiAnggaran::create([
            'nomor_realisasi' => 'BKU/012/UP/VII/2026',
            'tanggal_realisasi' => '2026-07-02',
            'pagu_anggaran_id' => $pagu1->id,
            'kontrak_id' => null,
            'rekanan_id' => null,
            'jumlah_realisasi' => 12500000.00,
            'jenis_pembayaran' => 'Sudah Membayar',
            'keterangan' => 'Belanja ATK dan kertas untuk operasional kantor triwulan III',
            'bukti_dokumen' => null,
        ]);
    }
}
