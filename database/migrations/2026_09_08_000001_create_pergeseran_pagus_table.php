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
        Schema::create('pergeseran_pagus', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pergeseran', 100)->unique();
            $table->date('tanggal_pergeseran');
            $table->foreignId('realisasi_anggaran_id')->nullable()->constrained('realisasi_anggarans')->onDelete('cascade');
            $table->foreignId('pagu_anggaran_asal_id')->constrained('pagu_anggarans')->onDelete('cascade');
            $table->foreignId('pagu_anggaran_tujuan_id')->constrained('pagu_anggarans')->onDelete('cascade');
            $table->decimal('nominal_pergeseran', 18, 2);
            $table->string('dasar_pergeseran', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('bukti_dokumen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pergeseran_pagus');
    }
};
