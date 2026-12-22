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
        Schema::table('agens', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->after('kd_pos');
            $table->string('foto_ktp')->nullable()->after('nik');
            $table->string('foto_selfie')->nullable()->after('foto_ktp');
            $table->enum('status', ['pending_data', 'menunggu_verifikasi', 'disetujui', 'ditolak'])
                ->default('pending_data')
                ->after('foto_selfie');
            $table->text('catatan')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agens', function (Blueprint $table) {
            $table->dropColumn(['nik', 'foto_ktp', 'foto_selfie', 'status', 'catatan']);
        });
    }
};
