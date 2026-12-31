<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_keluar_detail', function (Blueprint $table) {
            $table->id('id_detail_keluar');

            $table->string('id_barang_keluar', 6);
            $table->string('id_barang', 10);

            $table->integer('jumlah');

            $table->timestamps();

            $table->foreign('id_barang_keluar')
                ->references('id_barang_keluar')
                ->on('barang_keluar')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('barang')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluar_detail');
    }
};