
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Lepaskan foreign key yang mengarah ke tabel barang
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->dropForeign('barang_keluar_detail_id_barang_foreign');
        });

        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->dropForeign('barang_masuk_detail_id_barang_foreign');
        });

        // Ubah panjang kolom ID barang
        DB::statement("
            ALTER TABLE barang
            MODIFY id_barang VARCHAR(10)
            CHARACTER SET utf8mb4
            COLLATE utf8mb4_unicode_ci
            NOT NULL
        ");

        DB::statement("
            ALTER TABLE barang_masuk_detail
            MODIFY id_barang VARCHAR(10)
            CHARACTER SET utf8mb4
            COLLATE utf8mb4_unicode_ci
            NOT NULL
        ");

        DB::statement("
            ALTER TABLE barang_keluar_detail
            MODIFY id_barang VARCHAR(10)
            CHARACTER SET utf8mb4
            COLLATE utf8mb4_unicode_ci
            NOT NULL
        ");

        // Buat kembali foreign key ke tabel barang
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->foreign('id_barang', 'barang_keluar_detail_id_barang_foreign')
                ->references('id_barang')
                ->on('barang')
                ->restrictOnDelete();
        });

        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->foreign('id_barang', 'barang_masuk_detail_id_barang_foreign')
                ->references('id_barang')
                ->on('barang')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Lepaskan foreign key
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->dropForeign('barang_keluar_detail_id_barang_foreign');
        });

        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->dropForeign('barang_masuk_detail_id_barang_foreign');
        });

        // Kembalikan panjang kolom ke 5 karakter
        DB::statement("
            ALTER TABLE barang
            MODIFY id_barang CHAR(5)
            CHARACTER SET utf8mb4
            COLLATE utf8mb4_unicode_ci
            NOT NULL
        ");

        DB::statement("
            ALTER TABLE barang_masuk_detail
            MODIFY id_barang VARCHAR(5)
            CHARACTER SET utf8mb4
            COLLATE utf8mb4_unicode_ci
            NOT NULL
        ");

        DB::statement("
            ALTER TABLE barang_keluar_detail
            MODIFY id_barang VARCHAR(5)
            CHARACTER SET utf8mb4
            COLLATE utf8mb4_unicode_ci
            NOT NULL
        ");

        // Kembalikan foreign key
        Schema::table('barang_keluar_detail', function (Blueprint $table) {
            $table->foreign('id_barang', 'barang_keluar_detail_id_barang_foreign')
                ->references('id_barang')
                ->on('barang')
                ->restrictOnDelete();
        });

        Schema::table('barang_masuk_detail', function (Blueprint $table) {
            $table->foreign('id_barang', 'barang_masuk_detail_id_barang_foreign')
                ->references('id_barang')
                ->on('barang')
                ->restrictOnDelete();
        });
    }
};
