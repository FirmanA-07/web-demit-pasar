<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Komoditas;
use App\Models\CatatanPangan;
use Illuminate\Support\Facades\Hash;

class PanganSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Komoditas Master (Ini yang bikin dropdown isi!)
        $beras = Komoditas::query()->create(['nama_komoditas' => 'Beras Medium', 'harga_acuan' => 12000, 'satuan' => 'kg']);
        $cabai = Komoditas::query()->create(['nama_komoditas' => 'Cabai Rawit', 'harga_acuan' => 40000, 'satuan' => 'kg']);
        $bawang = Komoditas::query()->create(['nama_komoditas' => 'Bawang Merah', 'harga_acuan' => 30000, 'satuan' => 'kg']);

        // 2. Buat Akun Contoh Admin & Pedagang jika belum ada
        User::query()->create([
            'name' => 'Admin Disperindag',
            'email' => 'admin@pangan.id',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        $pedagang = User::query()->create([
            'name' => 'Budi Pedagang Wage',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pedagang',
            'pasar' => 'Pasar Wage'
        ]);

        // 3. Catatan Dummy 7 Hari Terakhir untuk grafik
        for ($i = 6; $i >= 0; $i--) {
            CatatanPangan::query()->create([
                'user_id' => $pedagang->id,
                'komoditas_id' => $cabai->id,
                'harga_harian' => 40000 + (rand(-2000, 10000)),
                'stok_tersedia' => rand(50, 150),
                'tanggal_lapor' => now()->subDays($i)->format('Y-m-d'),
                'pasar' => 'Pasar Wage'
            ]);
        }
    }
}
