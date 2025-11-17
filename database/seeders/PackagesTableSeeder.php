<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PackagesTableSeeder extends Seeder
{
    public function run()
    {
        $packages = [
            [
                'name' => 'Paket Esensial',
                'description' => 'Paket dasar yang mencakup kebutuhan inti pemakaman dengan administrasi dan logistik terintegrasi.',
                'price' => 5000000,
            ],
            [
                'name' => 'Paket Komprehensif',
                'description' => 'Layanan penuh dengan koordinasi profesional, cocok untuk pemakaman dengan tamu banyak.',
                'price' => 12000000,
            ],
            [
                'name' => 'Paket Bespoke',
                'description' => 'Solusi personal yang dirancang khusus sesuai permintaan dan tradisi keluarga Anda.',
                'price' => 0,
            ],
        ];

        foreach ($packages as $pkg) {
            DB::table('packages')->updateOrInsert(
                ['name' => $pkg['name']],
                array_merge($pkg, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
