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
            $table->char('id_barang', 5);
            $table->char('id_supplier', 5);
            $table->char('id_pengguna', 5)->nullable();
            $table->integer('jumlah');
            $table->date('tanggal');
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('barang')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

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