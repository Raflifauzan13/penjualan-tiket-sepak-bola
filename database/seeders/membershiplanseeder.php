<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\membership_plan;

class membershiplanseeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat data membership plan.
     */
    public function run(): void
    {
        membership_plan::create([
            'nama' => 'Silver Membership',
            'harga' => 10000.00, // Rp50.000
            'durasi_perbulan' => 1,
            'discount_percent' => 5, // Diskon 5% untuk early bird
            'early_access_day' => 1, // Bisa akses tiket 1 hari lebih awal
        ]);

        membership_plan::create([
            'nama' => 'Gold Membership',
            'harga' => 20000.00, // Rp120.000
            'durasi_perbulan' => 1,
            'discount_percent' => 10, // Diskon 10%
            'early_access_day' => 2, // Akses tiket 2 hari lebih awal
        ]);
    }
}
