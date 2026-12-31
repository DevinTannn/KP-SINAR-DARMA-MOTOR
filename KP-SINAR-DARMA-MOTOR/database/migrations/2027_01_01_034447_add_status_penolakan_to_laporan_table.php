<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $adaKolomDitolak = Schema::hasColumn('laporan', 'ditolak');
        $adaKolomCatatan = Schema::hasColumn('laporan', 'catatan_verifikasi');

        Schema::table('laporan', function (Blueprint $table) use (
            $adaKolomDitolak,
            $adaKolomCatatan
        ) {
            if (!$adaKolomDitolak) {
                $table->boolean('ditolak')
                    ->default(false)
                    ->after('status_verifikasi');
            }

            if (!$adaKolomCatatan) {
                $table->text('catatan_verifikasi')
                    ->nullable()
                    ->after('ditolak');
            }
        });
    }

    public function down(): void
    {
        $adaKolomDitolak = Schema::hasColumn('laporan', 'ditolak');
        $adaKolomCatatan = Schema::hasColumn('laporan', 'catatan_verifikasi');

        if ($adaKolomDitolak || $adaKolomCatatan) {
            Schema::table('laporan', function (Blueprint $table) use (
                $adaKolomDitolak,
                $adaKolomCatatan
            ) {
                $kolom = [];

                if ($adaKolomDitolak) {
                    $kolom[] = 'ditolak';
                }

                if ($adaKolomCatatan) {
                    $kolom[] = 'catatan_verifikasi';
                }

                $table->dropColumn($kolom);
            });
        }
    }
};