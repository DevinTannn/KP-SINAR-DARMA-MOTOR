<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_masuk_detail', function (Blueprint $table) {
            $table->id('id_detail_masuk');

            $table->string('id_barang_masuk', 6);
            $table->string('id_barang', 10);

            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);

            $table->timestamps();

            $table->foreign('id_barang_masuk')
                ->references('id_barang_masuk')
                ->on('barang_masuk')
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
        Schema::dropIfExists('barang_masuk_detail');
    }
};