<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';

    protected $primaryKey = 'id_barang_masuk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_barang_masuk',
        'id_supplier',
        'id_pengguna',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke detail barang masuk.
     */
    public function details(): HasMany
    {
        return $this->hasMany(
            BarangMasukDetail::class,
            'id_barang_masuk',
            'id_barang_masuk'
        );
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
     * Relasi ke pengguna yang mencatat transaksi.
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}