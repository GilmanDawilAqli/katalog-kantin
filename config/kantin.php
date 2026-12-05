<?php

return [
    // =========================================================================
    // 1. REKOMENDASI TAG UNTUK STAN
    // =========================================================================
    'stand_tags' => [
        'Halal',
        'Pilihan Pedas',
        'Segar & Dingin',
        'Camilan Gurih',
        'Harga Mahasiswa',
        'Porsi Kenyang',
        'Vegetarian',
    ],

    // =========================================================================
    // 2. KATEGORI UTAMA MENU (ACUAN FILTER PENGUNJUNG - BISA PILIH > 1)
    //    Setiap item di sini otomatis menjadi tombol filter di halaman web!
    // =========================================================================
    'menu_kategori' => [
        'Makanan Berat',
        'Makanan Ringan',
        'Minuman',
        'Dessert',
        '< Rp 10.000',
    ],

    // =========================================================================
    // 3. TAG TAMBAHAN MENU (BISA PILIH > 1)
    // =========================================================================
    'menu_tags' => [
        'utama' => [
            'Pedas',
            'Dingin',
            'Hangat',
            'Panas',
        ],
        'lanjutan' => [
            'Pedas Ringan',
            'Pedas Sedang',
            'Sangat Pedas',
            'Pedas Lv 1-5',
        ],
    ],
];