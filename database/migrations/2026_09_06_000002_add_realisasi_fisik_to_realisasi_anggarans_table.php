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
        Schema::table('realisasi_anggarans', function (Blueprint $table) {
            $table->decimal('realisasi_fisik_persen', 5, 2)->nullable()->default(0)->after('jumlah_realisasi');
            $table->string('realisasi_fisik_uraian', 255)->nullable()->after('realisasi_fisik_persen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('realisasi_anggarans', function (Blueprint $table) {
            $table->dropColumn(['realisasi_fisik_persen', 'realisasi_fisik_uraian']);
        });
    }
};
