<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluar';

    protected $primaryKey = 'id_barang_keluar';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_barang_keluar',
        'id_pengguna',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi ke detail barang keluar.
    public function details(): HasMany
    {
        return $this->hasMany(
            BarangKeluarDetail::class,
            'id_barang_keluar',
            'id_barang_keluar'
        );
    }

    // Relasi ke pengguna yang mencatat transaksi.
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}