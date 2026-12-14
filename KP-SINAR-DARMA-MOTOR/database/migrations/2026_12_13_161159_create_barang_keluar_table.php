<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->char('id_barang_keluar', 5)->primary();
            $table->char('id_barang', 5);
            $table->char('id_pengguna', 5)->nullable();
            $table->integer('jumlah');
            $table->date('tanggal');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('barang')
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
        Schema::dropIfExists('barang_keluar');
    }
};