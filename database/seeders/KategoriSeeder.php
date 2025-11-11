<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat data kategori.
     */
    public function run(): void
    {
        kategori::create([
            'nama' => 'VIP bawah',
        ]);

        kategori::create([
            'nama' => 'timur',
        ]);

        kategori::create([
            'nama' => 'utara',
        ]);

        kategori::create([
            'nama' => 'selatan',
        ]);

        kategori::create([
            'nama' => 'barat',
        ]);

    }
}
