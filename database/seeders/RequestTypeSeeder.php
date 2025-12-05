<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RequestTypeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('tb_request_types')->insert([
            [
                'rt_code' => 'RT-001',
                'rt_name' => 'Pengadaan Barang',
                'rt_desc' => 'Request untuk pembelian barang',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rt_code' => 'RT-002',
                'rt_name' => 'Perbaikan / Maintenance',
                'rt_desc' => 'Request untuk perbaikan fasilitas atau perangkat',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rt_code' => 'RT-003',
                'rt_name' => 'Request IT Support',
                'rt_desc' => 'Permintaan bantuan teknis IT',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
