<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Lepaskan foreign key sementara
        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->dropForeign('barang_masuk_detail_id_barang_masuk_foreign');
        });

        // Ubah panjang ID pada tabel utama
        DB::statement("
            ALTER TABLE barang_masuk
            MODIFY id_barang_masuk CHAR(6)
            COLLATE utf8mb4_unicode_ci NOT NULL
        ");

        // Ubah panjang ID pada tabel detail
        DB::statement("
            ALTER TABLE barang_masuk_detail
            MODIFY id_barang_masuk VARCHAR(6)
            COLLATE utf8mb4_unicode_ci NOT NULL
        ");

        // Buat kembali foreign key
        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->foreign('id_barang_masuk', 'barang_masuk_detail_id_barang_masuk_foreign')
                ->references('id_barang_masuk')
                ->on('barang_masuk')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Lepaskan foreign key
        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->dropForeign('barang_masuk_detail_id_barang_masuk_foreign');
        });

        // Kembalikan panjang kolom
        DB::statement("
            ALTER TABLE barang_masuk
            MODIFY id_barang_masuk CHAR(5)
            COLLATE utf8mb4_unicode_ci NOT NULL
        ");

        DB::statement("
            ALTER TABLE barang_masuk_detail
            MODIFY id_barang_masuk VARCHAR(5)
            COLLATE utf8mb4_unicode_ci NOT NULL
        ");

        // Buat kembali foreign key
        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->foreign('id_barang_masuk', 'barang_masuk_detail_id_barang_masuk_foreign')
                ->references('id_barang_masuk')
                ->on('barang_masuk')
                ->cascadeOnDelete();
        });
    }
};