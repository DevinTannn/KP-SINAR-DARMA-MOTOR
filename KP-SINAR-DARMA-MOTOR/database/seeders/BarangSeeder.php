<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            [
                'id_barang'   => 'BR0001',
                'nama_barang' => 'Kampas Rem Depan Beat',
                'merek'       => 'Honda',
                'kategori'    => 'Sparepart',
                'stok'        => 35,
            ],
            [
                'id_barang'   => 'BR0002',
                'nama_barang' => 'Kampas Rem Belakang Vario 125',
                'merek'       => 'Honda',
                'kategori'    => 'Sparepart',
                'stok'        => 24,
            ],
            [
                'id_barang'   => 'BR0003',
                'nama_barang' => 'V-Belt Set NMAX',
                'merek'       => 'Yamaha',
                'kategori'    => 'Sparepart',
                'stok'        => 18,
            ],
            [
                'id_barang'   => 'BR0004',
                'nama_barang' => 'Oli Mesin MPX2 0.8L 10W-30',
                'merek'       => 'AHM Oil',
                'kategori'    => 'Oli',
                'stok'        => 60,
            ],
            [
                'id_barang'   => 'BR0005',
                'nama_barang' => 'Oli Gardan Gear 120ml',
                'merek'       => 'Federal Oil',
                'kategori'    => 'Oli',
                'stok'        => 48,
            ],
            [
                'id_barang'   => 'BR0006',
                'nama_barang' => 'Oli Yamalube Sport 1L',
                'merek'       => 'Yamaha',
                'kategori'    => 'Oli',
                'stok'        => 30,
            ],
            [
                'id_barang'   => 'BR0007',
                'nama_barang' => 'Ban Tubeless 80/90-14 Ring 14',
                'merek'       => 'IRC',
                'kategori'    => 'Ban',
                'stok'        => 20,
            ],
            [
                'id_barang'   => 'BR0008',
                'nama_barang' => 'Ban Tubeless 90/90-14 Ring 14',
                'merek'       => 'FDR',
                'kategori'    => 'Ban',
                'stok'        => 16,
            ],
            [
                'id_barang'   => 'BR0009',
                'nama_barang' => 'Aki Kering GTZ5S 12V 3.5Ah',
                'merek'       => 'GS Astra',
                'kategori'    => 'Aki',
                'stok'        => 15,
            ],
            [
                'id_barang'   => 'BR0010',
                'nama_barang' => 'Aki Kering YTZ7V 12V 6Ah',
                'merek'       => 'Yuasa',
                'kategori'    => 'Aki',
                'stok'        => 10,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::updateOrCreate(
                ['id_barang' => $barang['id_barang']],
                [
                    'nama_barang' => $barang['nama_barang'],
                    'merek'       => $barang['merek'],
                    'kategori'    => $barang['kategori'],
                    'stok'        => $barang['stok'],
                ]
            );
        }
    }
}