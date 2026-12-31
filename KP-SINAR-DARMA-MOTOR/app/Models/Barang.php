<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_barang',
        'nama_barang',
        'merek',
        'kategori',
        'stok',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
        ];
    }

    /**
     * Relasi ke transaksi barang masuk.
     */
    public function barangMasuks(): HasMany
    {
        return $this->hasMany(
            BarangMasuk::class,
            'id_barang',
            'id_barang'
        );
    }

    /**
     * Relasi ke transaksi barang keluar.
     */
    public function barangKeluars(): HasMany
    {
        return $this->hasMany(
            BarangKeluar::class,
            'id_barang',
            'id_barang'
        );
    }

    /**
     * Relasi ke data harga supplier.
     */
    public function hargaSuppliers(): HasMany
    {
        return $this->hasMany(
            HargaSupplier::class,
            'id_barang',
            'id_barang'
        );
    }
}