<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MasterItemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('tb_master_items')->insert([
            [
                'mi_kode_barang' => 'MI-001',
                'mi_nama_barang' => 'Laptop Lenovo Thinkpad',
                'mi_harga'       => 8500000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'mi_kode_barang' => 'MI-002',
                'mi_nama_barang' => 'Monitor Samsung 24 inch',
                'mi_harga'       => 2200000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'mi_kode_barang' => 'MI-003',
                'mi_nama_barang' => 'Mouse Logitech M590',
                'mi_harga'       => 450000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'mi_kode_barang' => 'MI-004',
                'mi_nama_barang' => 'Keyboard Mechanical Keychron',
                'mi_harga'       => 1200000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'mi_kode_barang' => 'MI-005',
                'mi_nama_barang' => 'Flashdisk Sandisk 64GB',
                'mi_harga'       => 120000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
