<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('realisasi_anggarans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_realisasi', 100)->unique();
            $table->date('tanggal_realisasi');
            $table->foreignId('pagu_anggaran_id')->constrained('pagu_anggarans')->onDelete('cascade');
            $table->foreignId('kontrak_id')->nullable()->constrained('kontraks')->onDelete('set null');
            $table->foreignId('rekanan_id')->nullable()->constrained('rekanans')->onDelete('set null');
            $table->decimal('jumlah_realisasi', 18, 2);
            $table->string('jenis_pembayaran', 100)->nullable(); // e.g. LS, UP, GU, TU, Termin 1, Pelunasan
            $table->text('keterangan')->nullable();
            $table->string('bukti_dokumen', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realisasi_anggarans');
    }
};
