<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Addon;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing packages and addons to avoid foreign key issues
        Package::query()->delete();
        Addon::query()->delete();

        // Create packages
        $packages = [
            [
                'name' => 'Paket Dasar',
                'slug' => 'paket-dasar',
                'description' => "Layanan pemakaman dasar dengan:\n- Ambulance pengangkutan jenazah\n- Pengurusan administrasi dasar\n- Peti jenazah standar",
                'summary' => 'Layanan pemakaman standar untuk keluarga',
                'price' => 5000000,
                'duration_hours' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Paket Lengkap',
                'slug' => 'paket-lengkap',
                'description' => "Layanan pemakaman lengkap dengan:\n- Ambulance 24 jam\n- Pengurusan administrasi lengkap\n- Pengiriman ke area Jabodetabek\n- Peti jenazah pilihan\n- Hiasan bunga salib",
                'summary' => 'Layanan pemakaman lengkap dengan fasilitas premium',
                'price' => 10000000,
                'duration_hours' => 24,
                'is_active' => true,
            ],
            [
                'name' => 'Paket Premium',
                'slug' => 'paket-premium',
                'description' => "Layanan pemakaman premium dengan:\n- Ambulance prioritas 24/7\n- Pengurusan semua dokumen administrasi\n- Pengiriman nasional\n- Peti jenazah premium\n- Dekorasi lengkap dan mewah\n- Sound system dan tenda berkualitas",
                'summary' => 'Layanan pemakaman eksklusif dengan semua fasilitas premium',
                'price' => 15000000,
                'duration_hours' => 48,
                'is_active' => true,
            ],
        ];

        $createdPackages = [];
        foreach ($packages as $packageData) {
            $createdPackages[] = Package::create($packageData);
        }

        // Create addons
        $addons = [
            [
                'name' => 'Dokumentasi Video',
                'description' => 'Layanan dokumentasi upacara pemakaman dengan video profesional 4K',
                'price' => 1500000,
                'is_active' => true,
            ],
            [
                'name' => 'Katering Duka Cita',
                'description' => 'Layanan katering untuk keluarga yang berduka, dengan menu standar',
                'price' => 2000000,
                'is_active' => true,
            ],
            [
                'name' => 'Pengurus Duka Cita Profesional',
                'description' => 'Tim profesional untuk menangani semua detail upacara duka cita',
                'price' => 2500000,
                'is_active' => true,
            ],
            [
                'name' => 'Bunga Duka Cita Premium',
                'description' => 'Rangkaian bunga duka cita dengan bunga impor berkualitas tinggi',
                'price' => 1200000,
                'is_active' => true,
            ],
            [
                'name' => 'Transportasi Peserta',
                'description' => 'Layanan transportasi khusus untuk peserta upacara (bus 1 unit)',
                'price' => 3000000,
                'is_active' => true,
            ],
        ];

        $createdAddons = [];
        foreach ($addons as $addonData) {
            $createdAddons[] = Addon::create($addonData);
        }

        // Attach addons to packages
        // Paket Dasar - dapat addon 1 & 2
        $createdPackages[0]->addons()->attach([$createdAddons[0]->id, $createdAddons[1]->id]);

        // Paket Lengkap - dapat addon 1, 2, 3, & 4
        $createdPackages[1]->addons()->attach([
            $createdAddons[0]->id,
            $createdAddons[1]->id,
            $createdAddons[2]->id,
            $createdAddons[3]->id,
        ]);

        // Paket Premium - dapat semua addon
        $createdPackages[2]->addons()->attach([
            $createdAddons[0]->id,
            $createdAddons[1]->id,
            $createdAddons[2]->id,
            $createdAddons[3]->id,
            $createdAddons[4]->id,
        ]);
    }
}
