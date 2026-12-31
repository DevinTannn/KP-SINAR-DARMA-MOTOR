<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HargaSupplier extends Model
{
    protected $table = 'harga_supplier';

    protected $primaryKey = 'id_harga_supplier';

    protected $fillable = [
        'id_supplier',
        'id_barang',
        'harga',
        'tanggal_update',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'tanggal_update' => 'date',
        ];
    }

    /**
     * Relasi ke supplier.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(
            Supplier::class,
            'id_supplier',
            'id_supplier'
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