<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->char('id_barang_masuk', 5)->primary();
            $table->char('id_supplier', 6);
            $table->char('id_pengguna', 5)->nullable();
            $table->date('tanggal');
            $table->timestamps();

            $table->foreign('id_supplier')
                ->references('id_supplier')
                ->on('supplier')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
    }
};