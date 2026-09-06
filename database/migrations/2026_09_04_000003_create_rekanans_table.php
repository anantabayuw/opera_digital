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
        Schema::create('rekanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 255);
            $table->string('nama_pimpinan', 150)->nullable();
            $table->string('npwp', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('bank', 100)->nullable();
            $table->string('nomor_rekening', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekanans');
    }
};
