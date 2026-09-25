<?php

namespace Tests\Feature;

use App\Models\KategoriRekening;
use App\Models\Pptk;
use App\Models\RekeningBelanja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterMappingRekeningTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private Pptk $pptk;
    private RekeningBelanja $rek1;
    private RekeningBelanja $rek2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com',
        ]);

        $this->operator = User::factory()->create([
            'role' => 'operator',
            'email' => 'operator@test.com',
        ]);

        $kategori = KategoriRekening::create([
            'kode_kategori' => '5.1.02',
            'nama_kategori' => 'Belanja Barang dan Jasa',
        ]);

        $this->rek1 = RekeningBelanja::create([
            'kode_rekening' => '5.1.02.01.01.0001',
            'nama_rekening' => 'Belanja ATK',
            'kategori_rekening_id' => $kategori->id,
            'kategori' => $kategori->nama_kategori,
        ]);

        $this->rek2 = RekeningBelanja::create([
            'kode_rekening' => '5.1.02.01.01.0002',
            'nama_rekening' => 'Belanja Cetak',
            'kategori_rekening_id' => $kategori->id,
            'kategori' => $kategori->nama_kategori,
        ]);

        $this->pptk = Pptk::create([
            'nama' => 'Dr. H. Ahmad Fauzi, M.T.',
            'nip' => '198001012005011001',
            'keterangan' => 'PPTK Bidang TI',
        ]);
    }

    public function test_admin_can_access_mapping_index_page()
    {
        $response = $this->actingAs($this->admin)->get(route('master.mapping-rekening.index'));
        $response->assertStatus(200);
        $response->assertSee('Master Mapping Rekening Belanja');
        $response->assertSee($this->pptk->nama);
        $response->assertSee($this->operator->name);
    }

    public function test_operator_cannot_access_mapping_index_page()
    {
        $response = $this->actingAs($this->operator)->get(route('master.mapping-rekening.index'));
        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');

        $jsonResponse = $this->actingAs($this->operator)->getJson(route('master.mapping-rekening.index'));
        $jsonResponse->assertStatus(403);
    }

    public function test_admin_can_get_and_update_pptk_mapping()
    {
        // 1. Get initial mapping
        $resGet = $this->actingAs($this->admin)->get(route('master.mapping-rekening.pptk.get', $this->pptk->id));
        $resGet->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $this->pptk->id,
                    'selected_count' => 0,
                ]
            ]);

        // 2. Update mapping (assign 2 rekenings with notes)
        $resUpdate = $this->actingAs($this->admin)->post(route('master.mapping-rekening.pptk.update', $this->pptk->id), [
            'rekening_ids' => [$this->rek1->id, $this->rek2->id],
            'catatan' => 'Penugasan PPTK TA 2026',
        ]);

        $resUpdate->assertRedirect(route('master.mapping-rekening.index', ['tab' => 'pptk']));

        // Check DB pivot
        $this->assertDatabaseHas('pptk_rekening_belanjas', [
            'pptk_id' => $this->pptk->id,
            'rekening_belanja_id' => $this->rek1->id,
        ]);
        $this->assertDatabaseHas('pptk_rekening_belanjas', [
            'pptk_id' => $this->pptk->id,
            'rekening_belanja_id' => $this->rek2->id,
        ]);

        // Check History Log
        $this->assertDatabaseHas('mapping_histories', [
            'type' => 'pptk',
            'target_id' => $this->pptk->id,
            'target_name' => $this->pptk->nama,
            'assigned_count' => 2,
            'catatan' => 'Penugasan PPTK TA 2026',
        ]);

        // Verify relationship on Model
        $this->assertEquals(2, $this->pptk->fresh()->rekeningBelanjas()->count());
    }

    public function test_admin_can_get_and_update_operator_mapping()
    {
        // 1. Get initial operator mapping
        $resGet = $this->actingAs($this->admin)->get(route('master.mapping-rekening.operator.get', $this->operator->id));
        $resGet->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $this->operator->id,
                    'selected_count' => 0,
                ]
            ]);

        // 2. Update operator mapping
        $resUpdate = $this->actingAs($this->admin)->post(route('master.mapping-rekening.operator.update', $this->operator->id), [
            'rekening_ids' => [$this->rek1->id],
            'catatan' => 'Penetapan operator belanja barang jasa',
        ]);

        $resUpdate->assertRedirect(route('master.mapping-rekening.index', ['tab' => 'operator']));

        // Check DB pivot
        $this->assertDatabaseHas('operator_rekening_belanjas', [
            'user_id' => $this->operator->id,
            'rekening_belanja_id' => $this->rek1->id,
        ]);

        // Check History Log
        $this->assertDatabaseHas('mapping_histories', [
            'type' => 'operator',
            'target_id' => $this->operator->id,
            'assigned_count' => 1,
            'catatan' => 'Penetapan operator belanja barang jasa',
        ]);

        // Verify relationship on Model
        $this->assertEquals(1, $this->operator->fresh()->rekeningBelanjas()->count());
    }

    public function test_auto_save_ajax_returns_json()
    {
        // AJAX update PPTK
        $resAjaxPptk = $this->actingAs($this->admin)->postJson(route('master.mapping-rekening.pptk.update', $this->pptk->id), [
            'rekening_ids' => [$this->rek1->id],
        ]);
        $resAjaxPptk->assertStatus(200)
            ->assertJson(['status' => 'success']);

        // AJAX update Operator
        $resAjaxOp = $this->actingAs($this->admin)->postJson(route('master.mapping-rekening.operator.update', $this->operator->id), [
            'rekening_ids' => [$this->rek1->id],
        ]);
        $resAjaxOp->assertStatus(200)
            ->assertJson(['status' => 'success']);
    }

    public function test_operator_only_sees_mapped_pagus_and_contracts()
    {
        $pagu1 = \App\Models\PaguAnggaran::create([
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $this->rek1->id,
            'jumlah_pagu' => 100000000,
        ]);

        $pagu2 = \App\Models\PaguAnggaran::create([
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $this->rek2->id,
            'jumlah_pagu' => 200000000,
        ]);

        $kontrak1 = \App\Models\Kontrak::create([
            'nomor_kontrak' => 'KTR-001/TEST',
            'tanggal_kontrak' => '2026-01-01',
            'pagu_anggaran_id' => $pagu1->id,
            'rekanan_nama_manual' => 'Vendor A',
            'nama_pekerjaan' => 'Pekerjaan ATK 1',
            'nilai_kontrak' => 50000000,
            'status' => 'berjalan',
        ]);

        $kontrak2 = \App\Models\Kontrak::create([
            'nomor_kontrak' => 'KTR-002/TEST',
            'tanggal_kontrak' => '2026-01-02',
            'pagu_anggaran_id' => $pagu2->id,
            'rekanan_nama_manual' => 'Vendor B',
            'nama_pekerjaan' => 'Pekerjaan Cetak 2',
            'nilai_kontrak' => 75000000,
            'status' => 'berjalan',
        ]);

        // Map operator ONLY to rek1
        $this->operator->rekeningBelanjas()->sync([$this->rek1->id]);

        // 1. Operator accesses Kontrak index: should see KTR-001, but NOT KTR-002
        $resKontrak = $this->actingAs($this->operator)->get(route('transaksi.kontrak.index'));
        $resKontrak->assertStatus(200);
        $resKontrak->assertSee('KTR-001/TEST');
        $resKontrak->assertDontSee('KTR-002/TEST');

        // 2. Admin accesses Kontrak index: should see BOTH
        $resAdmin = $this->actingAs($this->admin)->get(route('transaksi.kontrak.index'));
        $resAdmin->assertStatus(200);
        $resAdmin->assertSee('KTR-001/TEST');
        $resAdmin->assertSee('KTR-002/TEST');
    }

    public function test_pptk_name_appears_in_reports()
    {
        $pagu1 = \App\Models\PaguAnggaran::create([
            'tahun_anggaran' => '2026',
            'rekening_belanja_id' => $this->rek1->id,
            'jumlah_pagu' => 100000000,
        ]);

        // Assign PPTK to rek1
        $this->pptk->rekeningBelanjas()->sync([$this->rek1->id]);

        // Check report view
        $response = $this->actingAs($this->admin)->get(route('laporan.realisasi-anggaran'));
        $response->assertStatus(200);
        $response->assertSee($this->pptk->nama);

        // Check cetak report view
        $resCetak = $this->actingAs($this->admin)->get(route('laporan.realisasi-anggaran.cetak'));
        $resCetak->assertStatus(200);
        $resCetak->assertSee($this->pptk->nama);
    }
}
