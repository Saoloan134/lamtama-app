<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ensure a known admin user exists for login
        \App\Models\User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => bcrypt('admin123')]
        );
        // Seed packages for catalog
        $this->call(\Database\Seeders\PackagesTableSeeder::class);
    }
}
