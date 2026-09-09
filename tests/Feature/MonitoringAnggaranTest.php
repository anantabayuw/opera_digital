<?php

namespace Tests\Feature;

use App\Models\Bank;
use App\Models\KategoriPermasalahan;
use App\Models\KategoriRekening;
use App\Models\Kontrak;
use App\Models\PaguAnggaran;
use App\Models\PergeseranPagu;
use App\Models\RealisasiAnggaran;
use App\Models\Rekanan;
use App\Models\RekeningBelanja;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MonitoringAnggaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_root_redirects_to_login_for_guest(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Monitoring Realisasi Anggaran');
        $response->assertSee('admin@opera.digital');
    }

    public function test_user_can_login_and_access_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@opera.digital',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');

        $user = User::where('email', 'admin@opera.digital')->first();
        $dashResponse = $this->actingAs($user)->get('/dashboard');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('Dashboard Realisasi Anggaran');
        $dashResponse->assertSee('Total PAGU Anggaran');
    }

    public function test_master_bank_crud(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();

        // 1. Index
        $response = $this->actingAs($user)->get('/master/bank');
        $response->assertStatus(200);
        $response->assertSee('Master Bank');

        // 2. Store
        $namaBank = 'Bank Testing ' . rand(100, 999);
        $createRes = $this->actingAs($user)->post('/master/bank', [
            'kode_bank' => '999',
            'nama_bank' => $namaBank,
            'keterangan' => 'Bank untuk keperluan testing otomatis',
        ]);
        $createRes->assertRedirect('/master/bank');
        $this->assertDatabaseHas('banks', ['nama_bank' => $namaBank]);

        $bank = Bank::where('nama_bank', $namaBank)->first();

        // 3. Update
        $updateRes = $this->actingAs($user)->put('/master/bank/' . $bank->id, [
            'kode_bank' => '998',
            'nama_bank' => $namaBank . ' Edited',
            'keterangan' => 'Keterangan updated',
        ]);
        $updateRes->assertRedirect('/master/bank');
        $this->assertDatabaseHas('banks', ['nama_bank' => $namaBank . ' Edited']);

        // 4. Delete
        $deleteRes = $this->actingAs($user)->delete('/master/bank/' . $bank->id);
        $deleteRes->assertRedirect('/master/bank');
        $this->assertDatabaseMissing('banks', ['id' => $bank->id]);
    }

    public function test_master_kategori_rekening_crud(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();

        // 1. Index
        $response = $this->actingAs($user)->get('/master/kategori-rekening');
        $response->assertStatus(200);
        $response->assertSee('Master Kategori Rekening');

        // 2. Store
        $namaKat = 'Kategori Uji Coba ' . rand(100, 999);
        $createRes = $this->actingAs($user)->post('/master/kategori-rekening', [
            'kode_kategori' => 'KAT-' . rand(10, 99),
            'nama_kategori' => $namaKat,
            'deskripsi' => 'Deskripsi testing kategori',
        ]);
        $createRes->assertRedirect('/master/kategori-rekening');
        $this->assertDatabaseHas('kategori_rekenings', ['nama_kategori' => $namaKat]);

        $kat = KategoriRekening::where('nama_kategori', $namaKat)->first();

        // 3. Update
        $updateRes = $this->actingAs($user)->put('/master/kategori-rekening/' . $kat->id, [
            'kode_kategori' => $kat->kode_kategori,
            'nama_kategori' => $namaKat . ' Edited',
            'deskripsi' => 'Deskripsi updated',
        ]);
        $updateRes->assertRedirect('/master/kategori-rekening');
        $this->assertDatabaseHas('kategori_rekenings', ['nama_kategori' => $namaKat . ' Edited']);

        // 4. Delete
        $deleteRes = $this->actingAs($user)->delete('/master/kategori-rekening/' . $kat->id);
        $deleteRes->assertRedirect('/master/kategori-rekening');
        $this->assertDatabaseMissing('kategori_rekenings', ['id' => $kat->id]);
    }

    public function test_master_rekening_belanja_crud(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $kat = KategoriRekening::first();

        // 1. Index
        $response = $this->actingAs($user)->get('/master/rekening-belanja');
        $response->assertStatus(200);
        $response->assertSee('Master Rekening Belanja');

        // 2. Store
        $kode = '5.1.09.99.99.' . rand(1000, 9999);
        $createRes = $this->actingAs($user)->post('/master/rekening-belanja', [
            'kode_rekening' => $kode,
            'nama_rekening' => 'Belanja Pengujian Otomatis',
            'kategori_rekening_id' => $kat ? $kat->id : null,
            'keterangan' => 'Unit testing rekening',
        ]);
        $createRes->assertRedirect('/master/rekening-belanja');
        $this->assertDatabaseHas('rekening_belanjas', ['kode_rekening' => $kode]);

        $rek = RekeningBelanja::where('kode_rekening', $kode)->first();

        // 3. Update
        $updateRes = $this->actingAs($user)->put('/master/rekening-belanja/' . $rek->id, [
            'kode_rekening' => $kode,
            'nama_rekening' => 'Belanja Pengujian Updated',
            'kategori_rekening_id' => $kat ? $kat->id : null,
            'keterangan' => 'Unit testing updated',
        ]);
        $updateRes->assertRedirect('/master/rekening-belanja');
        $this->assertDatabaseHas('rekening_belanjas', ['nama_rekening' => 'Belanja Pengujian Updated']);

        // 4. Delete
        $deleteRes = $this->actingAs($user)->delete('/master/rekening-belanja/' . $rek->id);
        $deleteRes->assertRedirect('/master/rekening-belanja');
        $this->assertDatabaseMissing('rekening_belanjas', ['id' => $rek->id]);
    }

    public function test_master_pagu_anggaran_crud(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $rek = RekeningBelanja::first();

        $response = $this->actingAs($user)->get('/master/pagu-anggaran');
        $response->assertStatus(200);
        $response->assertSee('Master PAGU Anggaran');

        $createRes = $this->actingAs($user)->post('/master/pagu-anggaran', [
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $rek->id,
            'jumlah_pagu' => 99000000.00,
            'keterangan' => 'PAGU Testing',
        ]);
        $createRes->assertRedirect('/master/pagu-anggaran');
        $this->assertDatabaseHas('pagu_anggarans', ['jumlah_pagu' => 99000000.00]);

        $pagu = PaguAnggaran::where('jumlah_pagu', 99000000.00)->first();
        $this->actingAs($user)->delete('/master/pagu-anggaran/' . $pagu->id);
    }

    public function test_master_rekanan_crud(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $bank = Bank::first();

        $response = $this->actingAs($user)->get('/master/rekanan');
        $response->assertStatus(200);
        $response->assertSee('Master Pihak Rekanan');

        $namaPT = 'PT Test Rekanan ' . rand(100, 999);
        $createRes = $this->actingAs($user)->post('/master/rekanan', [
            'nama_perusahaan' => $namaPT,
            'nama_pimpinan' => 'Direktur Utama',
            'npwp' => '09.876.543.2-111.000',
            'alamat' => 'Jl. Pengujian No. 1',
            'no_telepon' => '08123456789',
            'email' => 'testrekanan@example.com',
            'bank_id' => $bank ? $bank->id : null,
            'nomor_rekening' => '1234567890',
        ]);
        $createRes->assertRedirect('/master/rekanan');
        $rek = Rekanan::where('nama_perusahaan', $namaPT)->first();
        $this->assertNotNull($rek);
        $this->assertEquals($bank->nama_bank, $rek->bank);
        $this->actingAs($user)->delete('/master/rekanan/' . $rek->id);
    }

    public function test_transaksi_kontrak_and_realisasi(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();

        // 1. Index Kontrak
        $resKontrak = $this->actingAs($user)->get('/transaksi/kontrak');
        $resKontrak->assertStatus(200);
        $resKontrak->assertSee('Transaksi Kontrak Pengadaan');

        // 2. Index Realisasi
        $resReal = $this->actingAs($user)->get('/transaksi/realisasi');
        $resReal->assertStatus(200);
        $resReal->assertSee('Transaksi Realisasi Anggaran');

        // 3. Laporan
        $resLap = $this->actingAs($user)->get('/laporan');
        $resLap->assertStatus(200);
        $resLap->assertSee('Laporan Realisasi Anggaran');
    }

    public function test_realisasi_anggaran_can_input_zero_nominal(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagu = PaguAnggaran::first();
        $noRealZero = 'SP2D-ZERO-' . rand(1000, 9999);

        // Store with 0 nominal
        $resStore = $this->actingAs($user)->post('/transaksi/realisasi', [
            'nomor_realisasi' => $noRealZero,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'jumlah_realisasi' => 0,
            'realisasi_fisik_persen' => 10.0,
            'realisasi_fisik_uraian' => 'Uji coba realisasi fisik dengan nominal Rp 0',
            'jenis_pembayaran' => 'LS (Langsung)',
            'keterangan' => 'Realisasi administrasi nominal 0',
        ]);

        $resStore->assertRedirect('/transaksi/realisasi');
        $real = RealisasiAnggaran::where('nomor_realisasi', $noRealZero)->first();
        $this->assertNotNull($real);
        $this->assertEquals(0, (float) $real->jumlah_realisasi);

        // Update with 0 nominal
        $resUpdate = $this->actingAs($user)->put('/transaksi/realisasi/' . $real->id, [
            'nomor_realisasi' => $noRealZero,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'jumlah_realisasi' => 0,
            'realisasi_fisik_persen' => 15.0,
            'keterangan' => 'Updated nominal 0',
        ]);

        $resUpdate->assertRedirect('/transaksi/realisasi');
        $real->refresh();
        $this->assertEquals(0, (float) $real->jumlah_realisasi);

        // Cleanup
        $real->delete();
    }

    public function test_pagu_anggaran_histori_json_and_html(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagu = PaguAnggaran::first();

        // 1. HTML View
        $resHtml = $this->actingAs($user)->get('/master/pagu-anggaran/' . $pagu->id . '/histori');
        $resHtml->assertStatus(200);
        $resHtml->assertSee('Riwayat Realisasi PAGU Anggaran');
        $resHtml->assertSee('Nilai PAGU Asli');
        $resHtml->assertSee('Sisa PAGU Tersedia');

        // 2. JSON AJAX View
        $resJson = $this->actingAs($user)->getJson('/master/pagu-anggaran/' . $pagu->id . '/histori');
        $resJson->assertStatus(200);
        $resJson->assertJsonStructure([
            'success',
            'pagu' => [
                'id',
                'tahun_anggaran',
                'kode_rekening',
                'nama_rekening',
                'jumlah_pagu',
                'total_realisasi',
                'sisa_anggaran',
                'persentase_realisasi',
            ],
            'realisasis',
            'kontraks',
        ]);
        $resJson->assertJson(['success' => true]);
    }

    public function test_kontrak_create_and_edit_screens_display_pagu_asli_and_sisa(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagu = PaguAnggaran::first();
        $kontrak = Kontrak::first();

        // 1. Create form
        $resCreate = $this->actingAs($user)->get('/transaksi/kontrak/create');
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Buat Kontrak Pengadaan Baru');
        $resCreate->assertSee('Pagu Asli:');
        $resCreate->assertSee('Sisa:');
        $resCreate->assertSee('Lihat Riwayat Realisasi Pagu');

        // 2. Edit form
        $resEdit = $this->actingAs($user)->get('/transaksi/kontrak/' . $kontrak->id . '/edit');
        $resEdit->assertStatus(200);
        $resEdit->assertSee('Edit Kontrak Pengadaan');
        $resEdit->assertSee('Pagu Asli:');
        $resEdit->assertSee('Sisa:');
    }

    public function test_kontrak_status_otomatis_selesai_dan_kembali_berjalan(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagu = PaguAnggaran::first();
        $rek = Rekanan::first();

        // 1. Buat Kontrak baru bernilai 10.000.000
        $nomorKontrak = 'KTR-TEST-' . rand(1000, 9999);
        $kontrak = Kontrak::create([
            'nomor_kontrak' => $nomorKontrak,
            'tanggal_kontrak' => now()->toDateString(),
            'rekanan_id' => $rek->id,
            'pagu_anggaran_id' => $pagu->id,
            'nama_pekerjaan' => 'Pekerjaan Uji Coba Status',
            'nilai_kontrak' => 10000000.00,
            'status' => 'berjalan',
        ]);

        $this->assertEquals('berjalan', $kontrak->fresh()->status);

        // 2. Buat Realisasi Pertama (Sebagian: 4.000.000)
        $realisasi1 = RealisasiAnggaran::create([
            'nomor_realisasi' => 'REAL-TEST-' . rand(1000, 9999),
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'kontrak_id' => $kontrak->id,
            'rekanan_id' => $rek->id,
            'jumlah_realisasi' => 4000000.00,
            'jenis_pembayaran' => 'Termin 1',
        ]);

        // Status masih 'berjalan' karena sisa 6.000.000
        $this->assertEquals('berjalan', $kontrak->fresh()->status);
        $this->assertEquals(6000000.00, (float)$kontrak->fresh()->sisa_pembayaran);

        // 3. Buat Realisasi Kedua (Pelunasan: 6.000.000)
        $realisasi2 = RealisasiAnggaran::create([
            'nomor_realisasi' => 'REAL-TEST-' . rand(1000, 9999),
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'kontrak_id' => $kontrak->id,
            'rekanan_id' => $rek->id,
            'jumlah_realisasi' => 6000000.00,
            'jenis_pembayaran' => 'Pelunasan 100%',
        ]);

        // Status harus otomatis berubah menjadi 'selesai'
        $this->assertEquals('selesai', $kontrak->fresh()->status);
        $this->assertEquals(0, (float)$kontrak->fresh()->sisa_pembayaran);

        // 4. Dropdown Realisasi Create TIDAK memunculkan nomor kontrak yang sudah lunas ini
        $resCreate = $this->actingAs($user)->get('/transaksi/realisasi/create');
        $resCreate->assertStatus(200);
        $resCreate->assertDontSee($nomorKontrak);

        // 5. Jika Realisasi Pelunasan dihapus, status kontrak kembali 'berjalan'
        $realisasi2->delete();
        $this->assertEquals('berjalan', $kontrak->fresh()->status);
        $this->assertEquals(6000000.00, (float)$kontrak->fresh()->sisa_pembayaran);

        // Sekarang pada form create nomor kontrak muncul kembali
        $resCreate2 = $this->actingAs($user)->get('/transaksi/realisasi/create');
        $resCreate2->assertStatus(200);
        $resCreate2->assertSee($nomorKontrak);

        // Cleanup
        $realisasi1->delete();
        $kontrak->delete();
    }

    public function test_dashboard_displays_kontrak_selesai_and_belum_selesai(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Kontrak Selesai');
        $response->assertSee('Kontrak Belum Selesai');
        $response->assertSee('Total Kontrak Pengadaan');
    }

    public function test_pergeseran_pagu_crud_and_saldo_adjustment(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagus = PaguAnggaran::take(2)->get();
        $paguAsal = $pagus[0];
        $paguTujuan = $pagus[1];

        $paguAsalAwal = (float) $paguAsal->jumlah_pagu;
        $paguTujuanAwal = (float) $paguTujuan->jumlah_pagu;

        // 1. Index Pergeseran
        $resIndex = $this->actingAs($user)->get('/transaksi/pergeseran-pagu');
        $resIndex->assertStatus(200);
        $resIndex->assertSee('Transaksi Pergeseran PAGU Anggaran');

        // 2. Create Screen
        $resCreate = $this->actingAs($user)->get('/transaksi/pergeseran-pagu/create');
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Input Pergeseran PAGU Anggaran');

        // 3. Test Validasi: Store Gagal jika bukti_dokumen kosong
        $nomorPgs = 'PGS-TEST-' . rand(1000, 9999);
        $nominalGeser = 5000000.00;

        $resStoreFail = $this->actingAs($user)->post('/transaksi/pergeseran-pagu', [
            'nomor_pergeseran' => $nomorPgs,
            'tanggal_pergeseran' => now()->toDateString(),
            'pagu_anggaran_asal_id' => $paguAsal->id,
            'pagu_anggaran_tujuan_id' => $paguTujuan->id,
            'nominal_pergeseran' => $nominalGeser,
            'dasar_pergeseran' => 'Nota Dinas Pengujian',
            'keterangan' => 'Pengujian otomatis pergeseran pagu',
        ]);
        $resStoreFail->assertSessionHasErrors(['bukti_dokumen']);

        // 4. Store Berhasil jika bukti_dokumen diunggah
        Storage::fake('public');
        $fakeDoc = UploadedFile::fake()->create('sk_pergeseran.pdf', 500, 'application/pdf');

        $resStore = $this->actingAs($user)->post('/transaksi/pergeseran-pagu', [
            'nomor_pergeseran' => $nomorPgs,
            'tanggal_pergeseran' => now()->toDateString(),
            'pagu_anggaran_asal_id' => $paguAsal->id,
            'pagu_anggaran_tujuan_id' => $paguTujuan->id,
            'nominal_pergeseran' => $nominalGeser,
            'dasar_pergeseran' => 'Nota Dinas Pengujian',
            'keterangan' => 'Pengujian otomatis pergeseran pagu',
            'bukti_dokumen' => $fakeDoc,
        ]);

        $resStore->assertRedirect('/transaksi/pergeseran-pagu');
        $this->assertDatabaseHas('pergeseran_pagus', ['nomor_pergeseran' => $nomorPgs]);

        // Cek bahwa saldo PAGU Asal berkurang dan PAGU Tujuan bertambah
        $this->assertEquals($paguAsalAwal - $nominalGeser, (float) $paguAsal->fresh()->jumlah_pagu);
        $this->assertEquals($paguTujuanAwal + $nominalGeser, (float) $paguTujuan->fresh()->jumlah_pagu);

        $pergeseran = PergeseranPagu::where('nomor_pergeseran', $nomorPgs)->first();

        // 4. Show & Cetak
        $resShow = $this->actingAs($user)->get('/transaksi/pergeseran-pagu/' . $pergeseran->id);
        $resShow->assertStatus(200);
        $resShow->assertSee($nomorPgs);

        $resCetak = $this->actingAs($user)->get('/transaksi/pergeseran-pagu/' . $pergeseran->id . '/cetak');
        $resCetak->assertStatus(200);
        $resCetak->assertSee('BERITA ACARA PERGESERAN PAGU ANGGARAN');

        // 5. Histori PAGU menampilkan data pergeseran
        $resHistoriJson = $this->actingAs($user)->getJson('/master/pagu-anggaran/' . $paguAsal->id . '/histori');
        $resHistoriJson->assertStatus(200);
        $resHistoriJson->assertJsonFragment(['nomor_pergeseran' => $nomorPgs]);

        // 6. Delete Pergeseran -> Saldo kedua PAGU harus kembali seperti semula
        $resDelete = $this->actingAs($user)->delete('/transaksi/pergeseran-pagu/' . $pergeseran->id);
        $resDelete->assertRedirect('/transaksi/pergeseran-pagu');
        $this->assertDatabaseMissing('pergeseran_pagus', ['id' => $pergeseran->id]);

        $this->assertEquals($paguAsalAwal, (float) $paguAsal->fresh()->jumlah_pagu);
        $this->assertEquals($paguTujuanAwal, (float) $paguTujuan->fresh()->jumlah_pagu);
    }

    public function test_automatic_pergeseran_generated_when_realisasi_uses_different_pagu(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagus = PaguAnggaran::take(2)->get();
        $paguKontrak = $pagus[0];
        $paguLain = $pagus[1];
        $rek = Rekanan::first();

        // 1. Buat Kontrak yang terdaftar di $paguKontrak
        $kontrak = Kontrak::create([
            'nomor_kontrak' => 'KTR-CROSS-' . rand(1000, 9999),
            'tanggal_kontrak' => now()->toDateString(),
            'rekanan_id' => $rek->id,
            'pagu_anggaran_id' => $paguKontrak->id,
            'nama_pekerjaan' => 'Pekerjaan Lintas Pagu',
            'nilai_kontrak' => 20000000.00,
            'status' => 'berjalan',
        ]);

        // 2. Buat Realisasi menggunakan $paguLain (rekening lain)
        $noReal = 'SP2D-CROSS-' . rand(1000, 9999);
        $nominalReal = 7500000.00;

        $resStore = $this->actingAs($user)->post('/transaksi/realisasi', [
            'nomor_realisasi' => $noReal,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $paguLain->id, // Mengambil bukan dari pagu asli kontrak
            'kontrak_id' => $kontrak->id,
            'rekanan_id' => $rek->id,
            'jumlah_realisasi' => $nominalReal,
            'jenis_pembayaran' => 'Termin 1',
        ]);

        $resStore->assertRedirect('/transaksi/realisasi');
        $realisasi = RealisasiAnggaran::where('nomor_realisasi', $noReal)->first();
        $this->assertNotNull($realisasi);

        // 3. Pastikan PergeseranPagu tercatat secara otomatis
        $this->assertDatabaseHas('pergeseran_pagus', [
            'realisasi_anggaran_id' => $realisasi->id,
            'pagu_anggaran_asal_id' => $paguLain->id,
            'pagu_anggaran_tujuan_id' => $paguKontrak->id,
            'nominal_pergeseran' => $nominalReal,
        ]);

        $pergeseran = PergeseranPagu::where('realisasi_anggaran_id', $realisasi->id)->first();
        $this->assertNotNull($pergeseran);
        $this->assertStringContainsString($noReal, $pergeseran->nomor_pergeseran);

        // 4. Update Realisasi agar kembali menggunakan pagu asli kontrak
        $resUpdate = $this->actingAs($user)->put('/transaksi/realisasi/' . $realisasi->id, [
            'nomor_realisasi' => $noReal,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $paguKontrak->id, // Kembali ke pagu asli
            'kontrak_id' => $kontrak->id,
            'rekanan_id' => $rek->id,
            'jumlah_realisasi' => $nominalReal,
            'jenis_pembayaran' => 'Termin 1',
        ]);

        $resUpdate->assertRedirect('/transaksi/realisasi');

        // Pastikan PergeseranPagu otomatis terhapus karena sudah tidak lintas pagu
        $this->assertDatabaseMissing('pergeseran_pagus', [
            'realisasi_anggaran_id' => $realisasi->id,
        ]);

        // 5. Update lagi ke pagu lain untuk memastikan tercipta kembali
        $this->actingAs($user)->put('/transaksi/realisasi/' . $realisasi->id, [
            'nomor_realisasi' => $noReal,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $paguLain->id,
            'kontrak_id' => $kontrak->id,
            'rekanan_id' => $rek->id,
            'jumlah_realisasi' => $nominalReal,
            'jenis_pembayaran' => 'Termin 1',
        ]);

        $this->assertDatabaseHas('pergeseran_pagus', [
            'realisasi_anggaran_id' => $realisasi->id,
            'nominal_pergeseran' => $nominalReal,
        ]);

        // 6. Hapus Realisasi -> PergeseranPagu otomatis terhapus
        $this->actingAs($user)->delete('/transaksi/realisasi/' . $realisasi->id);
        $this->assertDatabaseMissing('pergeseran_pagus', [
            'realisasi_anggaran_id' => $realisasi->id,
        ]);

        // Cleanup
        $kontrak->delete();
    }

    public function test_kontrak_create_with_master_and_manual_rekanan(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagu = PaguAnggaran::first();
        $rek = Rekanan::first();

        // 1. Create with Master Rekanan
        $noKtrMaster = 'KTR-MST-' . rand(1000, 9999);
        $resMaster = $this->actingAs($user)->post('/transaksi/kontrak', [
            'nomor_kontrak' => $noKtrMaster,
            'tanggal_kontrak' => now()->toDateString(),
            'rekanan_tipe' => 'master',
            'rekanan_id' => $rek->id,
            'pagu_anggaran_id' => $pagu->id,
            'nama_pekerjaan' => 'Pengadaan Server Master',
            'nilai_kontrak' => 50000000.00,
            'status' => 'berjalan',
        ]);
        $resMaster->assertRedirect('/transaksi/kontrak');
        $ktrMaster = Kontrak::where('nomor_kontrak', $noKtrMaster)->first();
        $this->assertNotNull($ktrMaster);
        $this->assertEquals($rek->id, $ktrMaster->rekanan_id);
        $this->assertEquals($rek->nama_perusahaan, $ktrMaster->nama_rekanan);
        $this->assertFalse($ktrMaster->is_rekanan_manual);

        // 2. Create with Manual / Free-text Rekanan
        $noKtrManual = 'KTR-MAN-' . rand(1000, 9999);
        $namaVendorBebas = 'CV Mandiri Solusindo Bebas ' . rand(100, 999);
        $resManual = $this->actingAs($user)->post('/transaksi/kontrak', [
            'nomor_kontrak' => $noKtrManual,
            'tanggal_kontrak' => now()->toDateString(),
            'rekanan_tipe' => 'manual',
            'rekanan_nama_manual' => $namaVendorBebas,
            'rekanan_pimpinan_manual' => 'Budi Santoso',
            'rekanan_alamat_manual' => 'Jl. Bebas No. 45',
            'rekanan_bank_manual' => 'Bank Mandiri',
            'rekanan_rekening_manual' => '987654321',
            'pagu_anggaran_id' => $pagu->id,
            'nama_pekerjaan' => 'Pengadaan Jasa Bebas',
            'nilai_kontrak' => 30000000.00,
            'status' => 'berjalan',
        ]);
        $resManual->assertRedirect('/transaksi/kontrak');
        $ktrManual = Kontrak::where('nomor_kontrak', $noKtrManual)->first();
        $this->assertNotNull($ktrManual);
        $this->assertNull($ktrManual->rekanan_id);
        $this->assertEquals($namaVendorBebas, $ktrManual->nama_rekanan);
        $this->assertEquals('Budi Santoso', $ktrManual->nama_pimpinan_rekanan);
        $this->assertEquals('Bank Mandiri', $ktrManual->bank_rekanan);
        $this->assertTrue($ktrManual->is_rekanan_manual);

        // 3. Test Cetak SPK untuk manual vendor
        $resCetak = $this->actingAs($user)->get('/transaksi/kontrak/' . $ktrManual->id . '/cetak');
        $resCetak->assertStatus(200);
        $resCetak->assertSee($namaVendorBebas);
        $resCetak->assertSee('Budi Santoso');
        $resCetak->assertSee('987654321');

        // 4. Create with Manual AND Save to Master Database
        $noKtrSaveMaster = 'KTR-SAVEMST-' . rand(1000, 9999);
        $namaVendorBaru = 'PT Vendor Baru Ke Master ' . rand(100, 999);
        $resSaveMaster = $this->actingAs($user)->post('/transaksi/kontrak', [
            'nomor_kontrak' => $noKtrSaveMaster,
            'tanggal_kontrak' => now()->toDateString(),
            'rekanan_tipe' => 'manual',
            'rekanan_nama_manual' => $namaVendorBaru,
            'rekanan_pimpinan_manual' => 'Siti Rahma',
            'simpan_ke_master_rekanan' => '1',
            'pagu_anggaran_id' => $pagu->id,
            'nama_pekerjaan' => 'Pengadaan Komputer Kantor',
            'nilai_kontrak' => 15000000.00,
            'status' => 'berjalan',
        ]);
        $resSaveMaster->assertRedirect('/transaksi/kontrak');
        $ktrSaveMaster = Kontrak::where('nomor_kontrak', $noKtrSaveMaster)->first();
        $this->assertNotNull($ktrSaveMaster);
        $this->assertNotNull($ktrSaveMaster->rekanan_id);
        $this->assertDatabaseHas('rekanans', [
            'nama_perusahaan' => $namaVendorBaru,
            'nama_pimpinan' => 'Siti Rahma',
        ]);

        // Cleanup
        $ktrMaster->delete();
        $ktrManual->delete();
        $newRekId = $ktrSaveMaster->rekanan_id;
        $ktrSaveMaster->delete();
        if ($newRekId) {
            Rekanan::where('id', $newRekId)->delete();
        }
    }

    public function test_realisasi_anggaran_autocomplete_permasalahan(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagu = PaguAnggaran::first();

        // 1. Verify Create form displays all 6 Permasalahan options
        $resCreate = $this->actingAs($user)->get('/transaksi/realisasi/create');
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Permasalahan / Kendala');
        $resCreate->assertSee('Fisik');
        $resCreate->assertSee('Dokumen');
        $resCreate->assertSee('Lambat');
        $resCreate->assertSee('Anggaran');
        $resCreate->assertSee('Kontrak');
        $resCreate->assertSee('Penyedia');
        $resCreate->assertSee('Uraian / Rincian Kendala');

        // 2. Store Realisasi with Permasalahan
        $katFisik = KategoriPermasalahan::where('nama_permasalahan', 'Fisik')->first();
        $this->assertNotNull($katFisik);

        $noReal = 'SP2D-KENDALA-' . rand(1000, 9999);
        $resStore = $this->actingAs($user)->post('/transaksi/realisasi', [
            'nomor_realisasi' => $noReal,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'jumlah_realisasi' => 5000000.00,
            'realisasi_fisik_persen' => 25.0,
            'kategori_permasalahan_id' => $katFisik->id,
            'uraian_permasalahan' => 'Material semen terlambat datang ke lokasi proyek',
            'jenis_pembayaran' => 'LS (Langsung)',
            'keterangan' => 'Pengujian permasalahan realisasi',
        ]);

        $resStore->assertRedirect('/transaksi/realisasi');
        $real = RealisasiAnggaran::where('nomor_realisasi', $noReal)->first();
        $this->assertNotNull($real);
        $this->assertEquals($katFisik->id, $real->kategori_permasalahan_id);
        $this->assertEquals('Fisik', $real->permasalahan);
        $this->assertEquals('Material semen terlambat datang ke lokasi proyek', $real->uraian_permasalahan);

        // 3. Verify Show page displays permasalahan
        $resShow = $this->actingAs($user)->get('/transaksi/realisasi/' . $real->id);
        $resShow->assertStatus(200);
        $resShow->assertSee('Fisik');
        $resShow->assertSee('Material semen terlambat datang ke lokasi proyek');

        // 4. Verify Edit page displays selected permasalahan and other options
        $resEdit = $this->actingAs($user)->get('/transaksi/realisasi/' . $real->id . '/edit');
        $resEdit->assertStatus(200);
        $resEdit->assertSee('Fisik');
        $resEdit->assertSee('Penyedia');
        $resEdit->assertSee('Material semen terlambat datang ke lokasi proyek');

        // 5. Update Realisasi with different Permasalahan ('Dokumen')
        $katDokumen = KategoriPermasalahan::where('nama_permasalahan', 'Dokumen')->first();
        $this->assertNotNull($katDokumen);

        $resUpdate = $this->actingAs($user)->put('/transaksi/realisasi/' . $real->id, [
            'nomor_realisasi' => $noReal,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'jumlah_realisasi' => 5000000.00,
            'kategori_permasalahan_id' => $katDokumen->id,
            'uraian_permasalahan' => 'Kelengkapan BAST belum ditandatangani PPK',
        ]);

        $resUpdate->assertRedirect('/transaksi/realisasi');
        $real->refresh();
        $this->assertEquals($katDokumen->id, $real->kategori_permasalahan_id);
        $this->assertEquals('Dokumen', $real->permasalahan);
        $this->assertEquals('Kelengkapan BAST belum ditandatangani PPK', $real->uraian_permasalahan);

        // 6. Verify Index page displays badge for permasalahan
        $resIndex = $this->actingAs($user)->get('/transaksi/realisasi');
        $resIndex->assertStatus(200);
        $resIndex->assertSee('Dokumen');

        // Cleanup
        $real->delete();
    }

    public function test_realisasi_anggaran_status_pembayaran(): void
    {
        $user = User::where('email', 'admin@opera.digital')->first();
        $pagu = PaguAnggaran::first();

        // 1. Verify Create form displays Status Pembayaran dropdown with options
        $resCreate = $this->actingAs($user)->get('/transaksi/realisasi/create');
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Status Pembayaran');
        $resCreate->assertSee('Sudah Membayar');
        $resCreate->assertSee('Belum Membayar');

        // 2. Store Realisasi with 'Belum Membayar'
        $noReal = 'SP2D-STATUS-' . rand(1000, 9999);
        $resStore = $this->actingAs($user)->post('/transaksi/realisasi', [
            'nomor_realisasi' => $noReal,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'jumlah_realisasi' => 10000000.00,
            'jenis_pembayaran' => 'Belum Membayar',
            'keterangan' => 'Belanja sedang dalam proses SP2D',
        ]);

        $resStore->assertRedirect('/transaksi/realisasi');
        $real = RealisasiAnggaran::where('nomor_realisasi', $noReal)->first();
        $this->assertNotNull($real);
        $this->assertEquals('Belum Membayar', $real->jenis_pembayaran);

        // 3. Verify Show page displays 'Belum Membayar'
        $resShow = $this->actingAs($user)->get('/transaksi/realisasi/' . $real->id);
        $resShow->assertStatus(200);
        $resShow->assertSee('Status Pembayaran');
        $resShow->assertSee('Belum Membayar');

        // 4. Verify Index page displays 'Belum Membayar' badge
        $resIndex = $this->actingAs($user)->get('/transaksi/realisasi');
        $resIndex->assertStatus(200);
        $resIndex->assertSee('Belum Membayar');

        // 5. Update to 'Sudah Membayar'
        $resUpdate = $this->actingAs($user)->put('/transaksi/realisasi/' . $real->id, [
            'nomor_realisasi' => $noReal,
            'tanggal_realisasi' => now()->toDateString(),
            'pagu_anggaran_id' => $pagu->id,
            'jumlah_realisasi' => 10000000.00,
            'jenis_pembayaran' => 'Sudah Membayar',
        ]);

        $resUpdate->assertRedirect('/transaksi/realisasi');
        $real->refresh();
        $this->assertEquals('Sudah Membayar', $real->jenis_pembayaran);

        // 6. Verify Edit page
        $resEdit = $this->actingAs($user)->get('/transaksi/realisasi/' . $real->id . '/edit');
        $resEdit->assertStatus(200);
        $resEdit->assertSee('Status Pembayaran');
        $resEdit->assertSee('Sudah Membayar');

        // Cleanup
        $real->delete();
    }
}


