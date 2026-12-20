<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->string('id_pengguna')->nullable()->after('id');
            $table->string('aktivitas')->nullable()->after('id_pengguna');
            $table->string('modul')->nullable()->after('aktivitas');
            $table->text('deskripsi')->nullable()->after('modul');
            $table->longText('data_lama')->nullable()->after('deskripsi');
            $table->longText('data_baru')->nullable()->after('data_lama');
        });
    }

    public function down(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->dropColumn([
                'id_pengguna',
                'aktivitas',
                'modul',
                'deskripsi',
                'data_lama',
                'data_baru',
            ]);
        });
    }
};