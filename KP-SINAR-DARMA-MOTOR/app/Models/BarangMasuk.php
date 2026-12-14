<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';
    protected $primaryKey = 'id_barang_masuk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_barang_masuk',
        'id_barang',
        'id_supplier',
        'id_pengguna',
        'jumlah',
        'tanggal',
        'harga_satuan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah'       => 'integer',
            'tanggal'      => 'date',
            'harga_satuan' => 'decimal:2',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}