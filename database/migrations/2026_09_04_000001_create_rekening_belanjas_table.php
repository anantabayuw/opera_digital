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
        Schema::create('rekening_belanjas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rekening', 50)->unique();
            $table->string('nama_rekening', 255);
            $table->foreignId('kategori_rekening_id')->nullable()->constrained('kategori_rekenings')->nullOnDelete();
            $table->string('kategori', 100)->nullable(); // fallback string nama kategori jika diperlukan
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekening_belanjas');
    }
};
