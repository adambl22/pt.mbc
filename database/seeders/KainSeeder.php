<?php

namespace Database\Seeders;

use App\Models\Kain;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $kains = [
            [
                'nama_kain' => 'Katun Combed 30s',
                'jenis_kain' => 'Katun',
                'warna' => 'Putih',
                'harga_per_meter' => 45000,
                'stok' => 100,
                'deskripsi' => 'Kain alami dari serat kapas yang lembut, adem, dan menyerap keringat. Nyaman dipakai sehari-hari untuk segala usia.',
                'gambar' => '/gambar 1.jpg',
            ],
            [
                'nama_kain' => 'Polyester Gramasi 150',
                'jenis_kain' => 'Polyester',
                'warna' => 'Hitam',
                'harga_per_meter' => 150000,
                'stok' => 50,
                'deskripsi' => 'Kain sintetis yang kuat, tahan kusut, dan cepat kering. Awet meski sering dipakai dan dicuci.',
                'gambar' => '/gambar 2.webp',
            ],
            [
                'nama_kain' => 'Nylon Gramasi 140',
                'jenis_kain' => 'Nylon',
                'warna' => 'Abu-abu',
                'harga_per_meter' => 120000,
                'stok' => 30,
                'deskripsi' => 'Kain sintetis yang sangat kuat, elastis, dan tahan air. Ringan namun awet.',
                'gambar' => '/gambar 3.webp',
            ],
            [
                'nama_kain' => 'Linen Premium',
                'jenis_kain' => 'Linen',
                'warna' => 'Beige',
                'harga_per_meter' => 85000,
                'stok' => 75,
                'deskripsi' => 'Kain alami dari tanaman rami yang sejuk dan breathable. Memberi kesan natural dan premium.',
                'gambar' => '/gambar 4.webp',
            ],
            [
                'nama_kain' => 'Corduroy Gramasi 240',
                'jenis_kain' => 'Corduroy',
                'warna' => 'Navy',
                'harga_per_meter' => 55000,
                'stok' => 200,
                'deskripsi' => 'Kain katun dengan tekstur bergaris (rib) yang tebal dan hangat. Memberi kesan vintage dan stylish.',
                'gambar' => '/gambar 5.webp',
            ],
            [
                'nama_kain' => 'Spandex Balon YL 28',
                'jenis_kain' => 'Spandex',
                'warna' => 'Hijau',
                'harga_per_meter' => 90000,
                'stok' => 80,
                'deskripsi' => 'Kain sangat elastis, biasanya dicampur dengan kain lain untuk memberi kelenturan maksimal.',
                'gambar' => '/gambar 6.webp',
            ],
            [
                'nama_kain' => 'Bamboo Super Premium',
                'jenis_kain' => 'Bamboo',
                'warna' => 'Kuning',
                'harga_per_meter' => 75000,
                'stok' => 60,
                'deskripsi' => 'Kain dari serat bambu yang lembut, antibakteri, dan ramah lingkungan. Adem dan nyaman di kulit.',
                'gambar' => '/gambar 7.jpg',
            ],
            [
                'nama_kain' => 'Twill Premium',
                'jenis_kain' => 'Twill',
                'warna' => 'Merah',
                'harga_per_meter' => 200000,
                'stok' => 25,
                'deskripsi' => 'Kain dengan tenunan diagonal yang kuat dan tahan lama. Permukaannya rapi dan tidak mudah kusut.',
                'gambar' => '/gambar 8.webp',
            ],
            [
                'nama_kain' => 'Canvas Gramasi 270',
                'jenis_kain' => 'Canvas',
                'warna' => 'Pink',
                'harga_per_meter' => 40000,
                'stok' => 150,
                'deskripsi' => 'Kain tebal dan kuat dari katun atau linen. Serbaguna dan tahan lama untuk berbagai kebutuhan.',
                'gambar' => '/gambar 9.webp',
            ],
            [
                'nama_kain' => 'Corak Fleece',
                'jenis_kain' => 'Fleace',
                'warna' => 'Maroon',
                'harga_per_meter' => 60000,
                'stok' => 90,
                'deskripsi' => 'Kain sintetis berbulu yang hangat dan ringan. Cepat kering dan nyaman dipakai di cuaca dingin.',
                'gambar' => '/gambar 10.webp',
            ],
        ];

        foreach ($kains as $kain) {
            Kain::create($kain);
        }
    }
}