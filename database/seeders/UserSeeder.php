<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat akun default.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'usertype' => 'admin',
        ]);

        // Scanner
        User::create([
            'name' => 'Petugas Scanner',
            'email' => 'scanner@example.com',
            'password' => Hash::make('scanner123'),
            'usertype' => 'scanner',
        ]);

        // Customer
        User::create([
            'name' => 'Pelanggan Umum',
            'email' => 'customer@example.com',
            'password' => Hash::make('customer123'),
            'usertype' => 'customer',
        ]);
    }
}
