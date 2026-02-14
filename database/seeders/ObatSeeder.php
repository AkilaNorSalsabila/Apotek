<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Obat;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kd_obat'    => 'OBT001',
                'nm_obat'    => 'Paracetamol 500mg',
                'jenis'      => 'Tablet',
                'satuan'     => 'Strip',
                'stok'       => 50,
                'harga_beli' => 5000,
                'harga_jual' => 7500,
            ],
            [
                'kd_obat'    => 'OBT002',
                'nm_obat'    => 'Amoxicillin 500mg',
                'jenis'      => 'Kapsul',
                'satuan'     => 'Strip',
                'stok'       => 8, // Contoh stok kritis (< 10)
                'harga_beli' => 8000,
                'harga_jual' => 12000,
            ],
            [
                'kd_obat'    => 'OBT003',
                'nm_obat'    => 'OBH Combi Sirup',
                'jenis'      => 'Sirup',
                'satuan'     => 'Botol',
                'stok'       => 20,
                'harga_beli' => 15000,
                'harga_jual' => 18500,
            ],
            [
                'kd_obat'    => 'OBT004',
                'nm_obat'    => 'Betadine Antiseptik',
                'jenis'      => 'Cair',
                'satuan'     => 'Botol',
                'stok'       => 15,
                'harga_beli' => 20000,
                'harga_jual' => 25000,
            ],
            [
                'kd_obat'    => 'OBT005',
                'nm_obat'    => 'Vitamin C 1000mg',
                'jenis'      => 'Tablet Effervescent',
                'satuan'     => 'Tube',
                'stok'       => 30,
                'harga_beli' => 35000,
                'harga_jual' => 42000,
            ],
        ];

        foreach ($data as $item) {
            Obat::create($item);
        }
    }
}