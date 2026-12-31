<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangMasukDetail extends Model
{
    protected $table = 'barang_masuk_detail';

    protected $primaryKey = 'id_detail_masuk';

    protected $fillable = [
        'id_detail_masuk',
        'id_barang_masuk',
        'id_barang',
        'jumlah',
        'harga_satuan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke transaksi barang masuk.
     */
    public function barangMasuk(): BelongsTo
    {
        return $this->belongsTo(
            BarangMasuk::class,
            'id_barang_masuk',
            'id_barang_masuk'
        );
    }

    /**
     * Relasi ke barang.
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(
            Barang::class,
            'id_barang',
            'id_barang'
        );
    }
}