<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('kains', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kain');       // Kolom 1
        $table->string('jenis_kain');      // Kolom 2
        $table->string('warna');           // Kolom 3
        $table->integer('harga_per_meter');// Kolom 4
        $table->integer('stok');           // Kolom 5
        $table->text('deskripsi');         // Kolom 6
        $table->string('gambar');          // Kolom 7 (path atau URL)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kains');
    }
};
