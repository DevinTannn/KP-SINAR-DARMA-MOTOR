<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lepaskan foreign key sementara
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->dropForeign('barang_keluar_detail_id_barang_keluar_foreign');
        });

        // Ubah panjang kolom pada tabel detail
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->string('id_barang_keluar', 6)->change();
        });

        // Ubah panjang kolom pada tabel utama
        Schema::table('barang_keluar', function (Blueprint $table) {
            $table->char('id_barang_keluar', 6)->change();
        });

        // Pasang kembali foreign key
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->foreign('id_barang_keluar', 'barang_keluar_detail_id_barang_keluar_foreign')
                ->references('id_barang_keluar')
                ->on('barang_keluar')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Lepaskan foreign key sementara
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->dropForeign('barang_keluar_detail_id_barang_keluar_foreign');
        });

        // Kembalikan panjang kolom
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->string('id_barang_keluar', 5)->change();
        });

        Schema::table('barang_keluar', function (Blueprint $table) {
            $table->char('id_barang_keluar', 5)->change();
        });

        // Pasang kembali foreign key
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->foreign('id_barang_keluar', 'barang_keluar_detail_id_barang_keluar_foreign')
                ->references('id_barang_keluar')
                ->on('barang_keluar')
                ->cascadeOnDelete();
        });
    }
};