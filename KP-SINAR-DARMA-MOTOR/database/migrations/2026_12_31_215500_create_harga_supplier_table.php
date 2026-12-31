
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_supplier', function (Blueprint $table) {
            $table->id('id_harga_supplier');

            $table->char('id_supplier', 6);
            $table->string('id_barang', 10);

            $table->decimal('harga', 12, 2);
            $table->date('tanggal_update');

            $table->timestamps();

            $table->foreign('id_supplier')
                ->references('id_supplier')
                ->on('supplier')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('barang')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->unique(
                ['id_supplier', 'id_barang'],
                'harga_supplier_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_supplier');
    }
};
