<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->boolean('status_verifikasi')
                ->default(false)
                ->after('data_laporan');

            $table->char('diperiksa_oleh', 6)
                ->nullable()
                ->after('status_verifikasi');

            $table->timestamp('diperiksa_pada')
                ->nullable()
                ->after('diperiksa_oleh');

            $table->foreign('diperiksa_oleh')
                ->references('id_pengguna')
                ->on('pengguna')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropForeign(['diperiksa_oleh']);

            $table->dropColumn([
                'status_verifikasi',
                'diperiksa_oleh',
                'diperiksa_pada',
            ]);
        });
    }
};