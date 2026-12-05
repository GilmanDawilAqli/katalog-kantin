<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Stand;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Default
        User::create([
            'name' => 'Admin Kantin',
            'email' => 'admin@kantin.test',
            'password' => Hash::make('password'),
        ]);

        // Contoh Data Stan & Menu
        $stan1 = Stand::create([
            'nama_stan' => 'Stan Nasi Goreng Ibu Siti',
            'deskripsi' => 'Spesialisasi Masakan Nasi & Bakmi',
            'kategori_utama' => 'makanan-berat',
            'label_tag' => 'Halal',
            'foto_stan' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400&q=80',
        ]);

        Menu::insert([
            [
                'stand_id' => $stan1->id,
                'nama_menu' => 'Nasi Goreng Spesial',
                'deskripsi' => 'Nasi goreng racikan bumbu rempah khas dengan topping suwiran ayam, udang segar, sate ayam, serta telur mata sapi dan acar.',
                'kategori' => 'Makanan Berat',
                'harga' => 18000,
                'foto_menu' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=600&q=80',
            ],
            [
                'stand_id' => $stan1->id,
                'nama_menu' => 'Es Teh Manis',
                'deskripsi' => 'Seduhan daun teh melati pilihan dengan gula batu asli dan es batu kristal yang menyegarkan.',
                'kategori' => 'Minuman',
                'harga' => 4000,
                'foto_menu' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&q=80',
            ],
        ]);
    }
}