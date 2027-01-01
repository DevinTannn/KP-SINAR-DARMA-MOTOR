<?php

namespace Database\Seeders;

use App\Models\BarangMasuk;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangMasukSeeder extends Seeder
{
    public function run(): void
    {
        $idPengguna = Pengguna::query()->value('id_pengguna');

        $transaksis = [
            [
                'id_barang_masuk' => 'BM0001',
                'id_supplier'     => 'SP0001',
                'tanggal'         => '2026-11-10',
                'items'           => [
                    ['id_barang' => 'BR0001', 'jumlah' => 15, 'harga_satuan' => 65000],
                    ['id_barang' => 'BR0002', 'jumlah' => 10, 'harga_satuan' => 75000],
                    ['id_barang' => 'BR0009', 'jumlah' => 5,  'harga_satuan' => 150000],
                ],
            ],
            [
                'id_barang_masuk' => 'BM0002',
                'id_supplier'     => 'SP0003',
                'tanggal'         => '2026-12-04',
                'items'           => [
                    ['id_barang' => 'BR0004', 'jumlah' => 20, 'harga_satuan' => 55000],
                    ['id_barang' => 'BR0005', 'jumlah' => 15, 'harga_satuan' => 38000],
                    ['id_barang' => 'BR0006', 'jumlah' => 10, 'harga_satuan' => 70000],
                ],
            ],
            [
                'id_barang_masuk' => 'BM0003',
                'id_supplier'     => 'SP0004',
                'tanggal'         => '2026-12-18',
                'items'           => [
                    ['id_barang' => 'BR0007', 'jumlah' => 8, 'harga_satuan' => 165000],
                    ['id_barang' => 'BR0008', 'jumlah' => 6, 'harga_satuan' => 205000],
                ],
            ],
        ];

        DB::transaction(function () use ($transaksis, $idPengguna) {
            foreach ($transaksis as $trx) {
                $header = BarangMasuk::updateOrCreate(
                    ['id_barang_masuk' => $trx['id_barang_masuk']],
                    [
                        'id_supplier' => $trx['id_supplier'],
                        'id_pengguna' => $idPengguna,
                        'tanggal'     => $trx['tanggal'],
                    ]
                );

                $header->details()->delete();

                foreach ($trx['items'] as $item) {
                    $header->details()->create([
                        'id_barang'    => $item['id_barang'],
                        'jumlah'       => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                    ]);
                }
            }
        });
    }
}