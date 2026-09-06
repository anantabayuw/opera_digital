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
        Schema::create('kontraks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kontrak', 100)->unique();
            $table->date('tanggal_kontrak');
            $table->foreignId('rekanan_id')->constrained('rekanans')->onDelete('cascade');
            $table->foreignId('pagu_anggaran_id')->constrained('pagu_anggarans')->onDelete('cascade');
            $table->text('nama_pekerjaan');
            $table->decimal('nilai_kontrak', 18, 2);
            $table->date('jangka_waktu_mulai')->nullable();
            $table->date('jangka_waktu_selesai')->nullable();
            $table->string('status', 50)->default('berjalan'); // berjalan, selesai, dibatalkan
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontraks');
    }
};
