<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kain;
use App\Models\Artikel;
use App\Models\Galeri;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. SEEDER USER (ADMIN)
        // ==========================================
        User::firstOrCreate(
            ['email' => 'admin@mbc.com'], // Cek berdasarkan email
            [
                'name' => 'Admin MBC',
                'password' => Hash::make('password123'),
            ]
        );

        // ==========================================
        // 2. SEEDER KAIN
        // ==========================================
        Kain::firstOrCreate(
            ['nama_kain' => 'Polyester Gramasi 150'], // Cek berdasarkan nama
            [
                'jenis_kain' => 'Polyester',
                'warna' => 'Hitam',
                'stok' => 50,
                'harga_per_meter' => 150000,
                'deskripsi' => 'Kain sintetis yang kuat, tahan kusut, dan cepat kering. Awet meski sering dipakai dan dicuci.',
                'gambar' => 'polyester.jpg', 
            ]
        );

        Kain::firstOrCreate(
            ['nama_kain' => 'Nylon Gramasi 140'],
            [
                'jenis_kain' => 'Nylon',
                'warna' => 'Abu-abu',
                'stok' => 30,
                'harga_per_meter' => 120000,
                'deskripsi' => 'Kain sintetis yang sangat kuat, elastis, dan tahan air. Ringan namun awet.',
                'gambar' => 'nylon.jpg', 
            ]
        );

        // ==========================================
        // 3. SEEDER ARTIKEL
        // ==========================================
        Artikel::firstOrCreate(
            ['judul' => 'Tips Memilih Kain untuk Seragam Kantor'], // Cek berdasarkan judul
            [
                'slug' => Str::slug('Tips Memilih Kain untuk Seragam Kantor'),
                'konten' => 'Memilih kain untuk seragam kantor tidak boleh sembarangan. Anda harus mempertimbangkan kenyamanan, daya tahan, dan tampilan. Kain polyester sering menjadi pilihan karena tidak mudah kusut dan warnanya tahan lama. Namun, jika Anda menginginkan bahan yang lebih sejuk, katun combed bisa menjadi alternatif yang tepat.',
                'gambar' => null, // Atau isi dengan nama file jika ada di folder public/img
            ]
        );

        Artikel::firstOrCreate(
            ['judul' => 'Tren Warna Kain di Tahun 2026'],
            [
                'slug' => Str::slug('Tren Warna Kain di Tahun 2026'),
                'konten' => 'Memasuki tahun 2026, tren warna kain didominasi oleh warna-warna earthy tone seperti beige, coklat muda, dan hijau sage. Warna-warna ini memberikan kesan elegan dan natural, sangat cocok untuk berbagai jenis pakaian maupun dekorasi interior.',
                'gambar' => null,
            ]
        );

        // ==========================================
        // 4. SEEDER GALERI
        // ==========================================
        Galeri::firstOrCreate(
            ['judul' => 'Gudang Penyimpanan Kain'], // Cek berdasarkan judul
            [
                'gambar' => 'gudang.jpg', // Pastikan file ini ada di folder public/img atau storage
            ]
        );

        Galeri::firstOrCreate(
            ['judul' => 'Proses Pemotongan Kain'],
            [
                'gambar' => 'pemotongan.jpg',
            ]
        );
    }
}