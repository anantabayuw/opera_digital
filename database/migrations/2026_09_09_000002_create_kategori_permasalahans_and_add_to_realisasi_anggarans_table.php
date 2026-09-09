<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat tabel master kategori_permasalahans
        Schema::create('kategori_permasalahans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_permasalahan', 100)->unique();
            $table->string('deskripsi', 255)->nullable();
            $table->timestamps();
        });

        // Seed data awal sesuai kebutuhan (Fisik, Dokumen, Lambat, Anggaran, Kontrak, Penyedia)
        $defaultData = [
            ['nama_permasalahan' => 'Fisik', 'deskripsi' => 'Kendala pada progress/kondisi fisik pekerjaan di lapangan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_permasalahan' => 'Dokumen', 'deskripsi' => 'Kelengkapan administrasi, SP2D, BAST, LPJ atau persuratan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_permasalahan' => 'Lambat', 'deskripsi' => 'Keterlambatan jadwal / deviasi minus dari time schedule', 'created_at' => now(), 'updated_at' => now()],
            ['nama_permasalahan' => 'Anggaran', 'deskripsi' => 'Kekurangan pagu, revisi pos anggaran, atau keterlambatan pencairan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_permasalahan' => 'Kontrak', 'deskripsi' => 'Addendum, perubahan ruang lingkup, atau masa berlaku kontrak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_permasalahan' => 'Penyedia', 'deskripsi' => 'Kinerja vendor/rekanan, komitmen tenaga ahli, atau material', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('kategori_permasalahans')->insert($defaultData);

        // 2. Tambah kolom permasalahan pada tabel realisasi_anggarans
        Schema::table('realisasi_anggarans', function (Blueprint $table) {
            $table->foreignId('kategori_permasalahan_id')->nullable()->after('realisasi_fisik_uraian')->constrained('kategori_permasalahans')->onDelete('set null');
            $table->string('permasalahan', 100)->nullable()->after('kategori_permasalahan_id');
            $table->text('uraian_permasalahan')->nullable()->after('permasalahan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('realisasi_anggarans', function (Blueprint $table) {
            $table->dropForeign(['kategori_permasalahan_id']);
            $table->dropColumn(['kategori_permasalahan_id', 'permasalahan', 'uraian_permasalahan']);
        });

        Schema::dropIfExists('kategori_permasalahans');
    }
};
