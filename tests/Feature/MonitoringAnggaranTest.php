<?php

namespace Tests\Feature;

use App\Models\Bank;
use App\Models\KategoriRekening;
use App\Models\Kontrak;
use App\Models\PaguAnggaran;
use App\Models\RealisasiAnggaran;
use App\Models\Rekanan;
use App\Models\RekeningBelanja;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
