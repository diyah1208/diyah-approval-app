<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalPathSeeder extends Seeder
{
    public function run()
    {
        DB::table('tb_approval_paths')->truncate(); // bersihkan dulu (opsional)

        $paths = [
            // RT-001 : Pengadaan Barang → hanya Leader
            [
                'ap_rt_code' => 'RT-001',
                'ap_step'    => 1,
                'ap_role'    => 'Leader',
            ],

            // RT-002 : Perbaikan / Maintenance → Leader → SPV
            [
                'ap_rt_code' => 'RT-002',
                'ap_step'    => 1,
                'ap_role'    => 'Leader',
            ],
            [
                'ap_rt_code' => 'RT-002',
                'ap_step'    => 2,
                'ap_role'    => 'SPV',
            ],

            // RT-003 : Request IT Support → Leader → SPV → Manager
            [
                'ap_rt_code' => 'RT-003',
                'ap_step'    => 1,
                'ap_role'    => 'Leader',
            ],
            [
                'ap_rt_code' => 'RT-003',
                'ap_step'    => 2,
                'ap_role'    => 'SPV',
            ],
            [
                'ap_rt_code' => 'RT-003',
                'ap_step'    => 3,
                'ap_role'    => 'Manager',
            ],
        ];

        foreach ($paths as $p) {
            DB::table('tb_approval_paths')->insert([
                'ap_rt_code' => $p['ap_rt_code'],
                'ap_step'    => $p['ap_step'],
                'ap_role'    => $p['ap_role'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
