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
        // 1. Tabel Pivot Mapping PPTK <-> Rekening Belanja
        Schema::create('pptk_rekening_belanjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pptk_id')->constrained('pptks')->cascadeOnDelete();
            $table->foreignId('rekening_belanja_id')->constrained('rekening_belanjas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['pptk_id', 'rekening_belanja_id'], 'pptk_rek_unique');
        });

        // 2. Tabel Pivot Mapping Operator (User) <-> Rekening Belanja
        Schema::create('operator_rekening_belanjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('rekening_belanja_id')->constrained('rekening_belanjas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'rekening_belanja_id'], 'user_rek_unique');
        });

        // 3. Tabel History / Log Catatan Mapping
        Schema::create('mapping_histories', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30); // 'pptk' atau 'operator'
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Admin yang melakukan perubahan
            $table->unsignedBigInteger('target_id'); // ID PPTK atau ID User Operator
            $table->string('target_name', 200); // Nama PPTK atau Nama User
            $table->string('action', 50)->default('update_mapping');
            $table->integer('assigned_count')->default(0);
            $table->json('assigned_rekenings')->nullable(); // Snapshot array kode & nama rekening
            $table->text('catatan')->nullable(); // Catatan admin saat mapping
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['type', 'target_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapping_histories');
        Schema::dropIfExists('operator_rekening_belanjas');
        Schema::dropIfExists('pptk_rekening_belanjas');
    }
};
