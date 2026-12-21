<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_pengguna',
        'bulan',
        'tahun',
        'nama_laporan',
        'data_laporan',
    ];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'data_laporan' => 'array',
    ];

    /**
     * Relasi pengguna yang membuat laporan.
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