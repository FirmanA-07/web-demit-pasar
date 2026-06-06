<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Daftarkan PanganSeeder di sini
        $this->call([
            PanganSeeder::class,
        ]);
    }
}
