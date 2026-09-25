<?php

namespace Tests\Feature;

use App\Models\KategoriRekening;
use App\Models\Kontrak;
use App\Models\PaguAnggaran;
use App\Models\Rekanan;
use App\Models\RekeningBelanja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KontrakAutoNumberTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Rekanan $rekanan;
    private PaguAnggaran $pagu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com',
        ]);

        $this->rekanan = Rekanan::create([
            'nama_perusahaan' => 'PT Mitra Solusi',
            'nama_pimpinan' => 'Ahmad Fauzi',
        ]);

        $kategori = KategoriRekening::create([
            'kode_kategori' => '5.1.02',
            'nama_kategori' => 'Belanja Barang dan Jasa',
        ]);

        $rek = RekeningBelanja::create([
            'kode_rekening' => '5.1.02.01.01.0001',
            'nama_rekening' => 'Belanja Komputer',
            'kategori_rekening_id' => $kategori->id,
            'kategori' => $kategori->nama_kategori,
        ]);

        $this->pagu = PaguAnggaran::create([
            'tahun_anggaran' => 2026,
            'rekening_belanja_id' => $rek->id,
            'jumlah_pagu' => 500000000,
        ]);
    }

    public function test_generate_nomor_kontrak_format(): void
    {
        $nomor = Kontrak::generateNomorKontrak('2026-09-25');
        $this->assertEquals('001/SPK/OPERA/IX/2026', $nomor);

        // Buat satu kontrak dengan nomor tersebut
        Kontrak::create([
            'nomor_kontrak' => $nomor,
            'tanggal_kontrak' => '2026-09-25',
            'rekanan_id' => $this->rekanan->id,
            'pagu_anggaran_id' => $this->pagu->id,
            'nama_pekerjaan' => 'Pengadaan Komputer Kantor',
            'nilai_kontrak' => 50000000,
            'status' => 'berjalan',
        ]);

        // Nomor berikutnya harus 002
        $nomorKedua = Kontrak::generateNomorKontrak('2026-09-25');
        $this->assertEquals('002/SPK/OPERA/IX/2026', $nomorKedua);
    }

    public function test_ajax_generate_nomor_endpoint(): void
    {
        $response = $this->actingAs($this->admin)
            ->getJson(route('transaksi.kontrak.generate-nomor', ['tanggal' => '2026-10-15']));

        $response->assertOk();
        $response->assertJson([
            'nomor_kontrak' => '001/SPK/OPERA/X/2026',
        ]);
    }

    public function test_create_kontrak_screen_displays_auto_nomor(): void
    {
        $response = $this->actingAs($this->admin)->get(route('transaksi.kontrak.create'));
        $response->assertOk();
        $response->assertSee('Dibuat Otomatis');
        $response->assertSee('/SPK/OPERA/');
    }

    public function test_store_kontrak_auto_generates_if_empty(): void
    {
        $response = $this->actingAs($this->admin)->post(route('transaksi.kontrak.store'), [
            'tanggal_kontrak' => '2026-09-25',
            'rekanan_tipe' => 'master',
            'rekanan_id' => $this->rekanan->id,
            'pagu_anggaran_id' => $this->pagu->id,
            'nama_pekerjaan' => 'Pekerjaan Jaringan',
            'nilai_kontrak' => 75000000,
            'status' => 'berjalan',
        ]);

        $response->assertRedirect(route('transaksi.kontrak.index'));
        $this->assertDatabaseHas('kontraks', [
            'nama_pekerjaan' => 'Pekerjaan Jaringan',
            'nomor_kontrak' => '001/SPK/OPERA/IX/2026',
        ]);
    }
}
