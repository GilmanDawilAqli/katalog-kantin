<?php

namespace App\Http\Controllers;

use App\Models\Stand;

class KatalogController extends Controller
{
    public function index()
    {
        // Mengambil semua stan beserta daftar menunya (agar fitur cari nama menu di halaman depan berfungsi)
        $stands = Stand::with('menus')->get();
        return view('katalog.index', compact('stands'));
    }

    public function show($id)
    {
        // Mengambil 1 stan berdasarkan ID beserta seluruh menunya
        $stand = Stand::with('menus')->findOrFail($id);
        return view('katalog.show', compact('stand'));
    }
}