<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profil_perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi_atas')->default('PEMERINTAH REPUBLIK INDONESIA');
            $table->string('nama_perusahaan')->default('SISTEM INFORMASI MONITORING REALISASI ANGGARAN (OPERA DIGITAL)');
            $table->string('nama_aplikasi')->default('OPERA DIGITAL');
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 50)->nullable();
            $table->string('fax', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 100)->nullable();
            $table->string('nama_ppk')->default('Ir. H. AHMAD FAUZI, M.M., M.Kom.');
            $table->string('nip_ppk', 50)->default('19850612 201001 1 008');
            $table->string('jabatan_ppk')->default('Pejabat Pembuat Komitmen (PPK)');
            $table->string('kota_surat', 100)->default('Jakarta');
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        // Seed default profile data
        DB::table('profil_perusahaans')->insert([
            'nama_instansi_atas' => 'PEMERINTAH REPUBLIK INDONESIA',
            'nama_perusahaan' => 'SISTEM INFORMASI MONITORING REALISASI ANGGARAN (OPERA DIGITAL)',
            'nama_aplikasi' => 'OPERA DIGITAL',
            'alamat' => 'Gedung Perkantoran Pemerintah, Jl. Protokol No. 12, Jakarta Pusat 10110',
            'no_telepon' => '(021) 555-0199',
            'fax' => '(021) 555-0198',
            'email' => 'info@opera.digital',
            'website' => 'www.opera.digital',
            'nama_ppk' => 'Ir. H. AHMAD FAUZI, M.M., M.Kom.',
            'nip_ppk' => '19850612 201001 1 008',
            'jabatan_ppk' => 'Pejabat Pembuat Komitmen (PPK)',
            'kota_surat' => 'Jakarta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_perusahaans');
    }
};
