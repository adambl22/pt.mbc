<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kain extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit
    protected $table = 'kains';

    // Menentukan field/kolom mana saja yang boleh diisi
    protected $fillable = [
        'nama_kain',
        'jenis_kain',
        'warna',
        'harga_per_meter',
        'stok',
        'deskripsi',
        'gambar',
    ];
}
