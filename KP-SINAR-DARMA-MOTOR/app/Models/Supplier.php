<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $table = 'supplier';

    protected $primaryKey = 'id_supplier';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_supplier',
        'nama_supplier',
        'nomor_telepon',
        'alamat',
    ];

    /**
     * Relasi ke transaksi barang masuk.
     */
    public function barangMasuks(): HasMany
    {
        return $this->hasMany(
            BarangMasuk::class,
            'id_supplier',
            'id_supplier'
        );
    }

    /**
     * Relasi ke data harga supplier.
     */
    public function hargaSuppliers(): HasMany
    {
        return $this->hasMany(
            HargaSupplier::class,
            'id_supplier',
            'id_supplier'
        );
    }
}