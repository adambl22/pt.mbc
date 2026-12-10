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
        $this->call([
            KainSeeder::class,
            AdminSeeder::class,
            // Tambahkan seeder Artikel dan Galeri di sini nanti jika sudah dibuat
            // ArtikelSeeder::class,
            // GaleriSeeder::class,
        ]);
    }
}