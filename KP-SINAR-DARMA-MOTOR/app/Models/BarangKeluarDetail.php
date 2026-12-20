<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangKeluarDetail extends Model
{
    protected $table = 'barang_keluar_detail';

    protected $primaryKey = 'id_detail_keluar';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_barang_keluar',
        'id_barang',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'integer',
    ];

    // Relasi ke transaksi barang keluar.
    public function barangKeluar(): BelongsTo
    {
        return $this->belongsTo(
            BarangKeluar::class,
            'id_barang_keluar',
            'id_barang_keluar'
        );
    }

    // Relasi ke data barang.
    public function barang(): BelongsTo
    {
        return $this->belongsTo(
            Barang::class,
            'id_barang',
            'id_barang'
        );
    }
}