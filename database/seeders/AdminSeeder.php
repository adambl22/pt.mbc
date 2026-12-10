<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan updateOrCreate agar tidak error jika dijalankan 2x
        User::updateOrCreate(
            ['email' => 'admin@mbc.com'], // Email yang mau dipakai
            [
                'name' => 'Admin MBC',
                // Fungsi Hash::make() ini yang akan mengubah password jadi hash
                'password' => Hash::make('password123'), 
            ]
        );
    }
}