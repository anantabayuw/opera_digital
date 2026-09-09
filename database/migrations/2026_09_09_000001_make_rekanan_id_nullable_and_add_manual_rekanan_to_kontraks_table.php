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
        Schema::table('kontraks', function (Blueprint $table) {
            $table->foreignId('rekanan_id')->nullable()->change();
            $table->string('rekanan_nama_manual', 255)->nullable()->after('rekanan_id');
            $table->string('rekanan_pimpinan_manual', 150)->nullable()->after('rekanan_nama_manual');
            $table->string('rekanan_npwp_manual', 50)->nullable()->after('rekanan_pimpinan_manual');
            $table->text('rekanan_alamat_manual')->nullable()->after('rekanan_npwp_manual');
            $table->string('rekanan_telepon_manual', 30)->nullable()->after('rekanan_alamat_manual');
            $table->string('rekanan_email_manual', 100)->nullable()->after('rekanan_telepon_manual');
            $table->string('rekanan_bank_manual', 100)->nullable()->after('rekanan_email_manual');
            $table->string('rekanan_rekening_manual', 100)->nullable()->after('rekanan_bank_manual');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kontraks', function (Blueprint $table) {
            $table->dropColumn([
                'rekanan_nama_manual',
                'rekanan_pimpinan_manual',
                'rekanan_npwp_manual',
                'rekanan_alamat_manual',
                'rekanan_telepon_manual',
                'rekanan_email_manual',
                'rekanan_bank_manual',
                'rekanan_rekening_manual',
            ]);
            $table->foreignId('rekanan_id')->nullable(false)->change();
        });
    }
};
