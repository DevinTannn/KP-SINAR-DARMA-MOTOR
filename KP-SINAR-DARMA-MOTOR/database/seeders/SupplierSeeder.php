<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'id_supplier'   => 'SP0001',
                'nama_supplier' => 'PT Astra Otoparts Tbk',
                'nomor_telepon' => '081278901122',
                'alamat'        => 'Jl. Pegangsaan Dua Km 2,2, Kelapa Gading, Jakarta Utara',
            ],
            [
                'id_supplier'   => 'SP0002',
                'nama_supplier' => 'CV Mitra Motor Palembang',
                'nomor_telepon' => '081367448890',
                'alamat'        => 'Jl. Jenderal Sudirman No. 412, Palembang, Sumatera Selatan',
            ],
            [
                'id_supplier'   => 'SP0003',
                'nama_supplier' => 'PT Federal Karyatama',
                'nomor_telepon' => '082180112233',
                'alamat'        => 'Jl. Rawa Gelam III No. 8, Kawasan Industri Pulogadung, Jakarta Timur',
            ],
            [
                'id_supplier'   => 'SP0004',
                'nama_supplier' => 'UD Surya Ban Nusantara',
                'nomor_telepon' => '085268334455',
                'alamat'        => 'Jl. Kolonel H. Burlian KM 5, Sukarami, Palembang',
            ],
            [
                'id_supplier'   => 'SP0005',
                'nama_supplier' => 'PT Yuasa Battery Indonesia',
                'nomor_telepon' => '081171556677',
                'alamat'        => 'Jl. MH Thamrin Blok A10 No. 1, Cikarang, Bekasi',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['id_supplier' => $supplier['id_supplier']],
                [
                    'nama_supplier' => $supplier['nama_supplier'],
                    'nomor_telepon' => $supplier['nomor_telepon'],
                    'alamat'        => $supplier['alamat'],
                ]
            );
        }
    }
}