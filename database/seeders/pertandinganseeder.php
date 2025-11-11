<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pertandingan;

class PertandinganSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat data pertandingan.
     */
    public function run(): void
    {
        Pertandingan::create([
            'tim_home' => 'Garuda United',
            'tim_away' => 'Borneo FC',
            'nama_stadium' => 'Stadion Utama Gelora Bung Karno',
            'tanggal_dan_waktu' => '2025-11-25 19:30:00',
            'early_bird_start' => '2025-11-10 08:00:00',
            'early_bird_end' => '2025-11-20 23:59:00',
            'normal_sale_start' => '2025-11-21 08:00:00',
            'normal_sale_end' => '2025-11-25 18:00:00',
        ]);

        Pertandingan::create([
            'tim_home' => 'Persija Jakarta',
            'tim_away' => 'Persebaya Surabaya',
            'nama_stadium' => 'Stadion Patriot Candrabhaga',
            'tanggal_dan_waktu' => '2025-11-15 20:00:00',
            'early_bird_start' => '2025-10-26 09:00:00',
            'early_bird_end' => '2025-10-27 23:59:00',
            'normal_sale_start' => '2025-11-10 09:00:00',
            'normal_sale_end' => '2025-11-15 19:00:00',
        ]);

        Pertandingan::create([
            'tim_home' => 'Arema FC',
            'tim_away' => 'Bali United',
            'nama_stadium' => 'Stadion Kanjuruhan',
            'tanggal_dan_waktu' => '2025-11-05 18:45:00',
            'early_bird_start' => '2025-10-20 08:00:00',
            'early_bird_end' => '2025-10-27 23:59:00',
            'normal_sale_start' => '2025-10-30 08:00:00',
            'normal_sale_end' => '2025-11-4 17:00:00',
        ]);
    }
}
