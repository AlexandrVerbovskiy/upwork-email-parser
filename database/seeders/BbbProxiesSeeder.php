<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BbbProxiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bbb_proxies')->insert([
            [
                'ip_address' => '45.127.248.127:5128',
                'login' => 'zhglmjhp',
                'password' => 'wn19hu8a68fc',
                'count' => 0,
                'duration' => 1,
                'duration_done' => 0,
                'failed' => false,
                'failed_message' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ip_address' => '64.64.118.149:6732',
                'login' => 'zhglmjhp',
                'password' => 'wn19hu8a68fc',
                'count' => 0,
                'duration' => 5,
                'duration_done' => 4,
                'failed' => false,
                'failed_message' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ip_address' => '167.160.180.203:6754',
                'login' => 'zhglmjhp',
                'password' => 'wn19hu8a68fc',
                'count' => 0,
                'duration' => 15,
                'duration_done' => 14,
                'failed' => false,
                'failed_message' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ip_address' => '166.88.58.10:5735',
                'login' => 'zhglmjhp',
                'password' => 'wn19hu8a68fc',
                'count' => 0,
                'duration' => 30,
                'duration_done' => 29,
                'failed' => false,
                'failed_message' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
