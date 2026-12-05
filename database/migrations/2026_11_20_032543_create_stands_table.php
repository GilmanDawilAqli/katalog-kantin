<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stands', function (Blueprint $table) {
            $table->id();
            $table->string('nama_stan');       // Contoh: Stan Nasi Goreng Ibu Siti
            $table->string('deskripsi');       // Contoh: Spesialisasi Masakan Nasi & Bakmi
            $table->string('kategori_utama');  // makanan-berat, makanan-ringan, minuman, dessert
            $table->string('label_tag');       // Contoh: Halal, Pilihan Pedas, Segar & Dingin
            $table->string('foto_stan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stands');
    }
};
