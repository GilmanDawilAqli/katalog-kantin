<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Stand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stands = Stand::withCount('menus')->latest()->get();
        $totalMenus = Menu::count();
        return view('admin.dashboard', compact('stands', 'totalMenus'));
    }

    // ==================== CRUD STAN ====================

    public function createStand()
    {
        return view('admin.stands.form');
    }

    public function storeStand(Request $request)
    {
        $data = $request->validate([
            'nama_stan' => 'required|string|max:255',
            'no_wa' => 'nullable|string|max:20',
            'deskripsi' => 'required|string|max:255',
            'kategori_utama' => 'required|string',
            'label_tag' => 'required|string|max:255',
            'foto_stan' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto_stan')) {
            $data['foto_stan'] = $request->file('foto_stan')->store('stands', 'public');
        }

        Stand::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data stan berhasil ditambahkan.');
    }

    public function editStand(Stand $stand)
    {
        return view('admin.stands.form', compact('stand'));
    }

    public function updateStand(Request $request, Stand $stand)
    {
        $data = $request->validate([
            'nama_stan' => 'required|string|max:255',
            'no_wa' => 'nullable|string|max:20',
            'deskripsi' => 'required|string|max:255',
            'kategori_utama' => 'required|string',
            'label_tag' => 'required|string|max:255',
            'foto_stan' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto_stan')) {
            // Hapus foto lama jika tersimpan di storage lokal
            if ($stand->foto_stan && !str_starts_with($stand->foto_stan, 'http')) {
                Storage::disk('public')->delete($stand->foto_stan);
            }
            $data['foto_stan'] = $request->file('foto_stan')->store('stands', 'public');
        }

        $stand->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data stan berhasil diperbarui.');
    }

    public function destroyStand(Stand $stand)
    {
        if ($stand->foto_stan && !str_starts_with($stand->foto_stan, 'http')) {
            Storage::disk('public')->delete($stand->foto_stan);
        }

        // Hapus juga foto seluruh menu milik stan ini
        foreach ($stand->menus as $menu) {
            if ($menu->foto_menu && !str_starts_with($menu->foto_menu, 'http')) {
                Storage::disk('public')->delete($menu->foto_menu);
            }
        }

        $stand->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Stan beserta seluruh menunya berhasil dihapus.');
    }

    // ==================== CRUD MENU ====================

    public function manageMenus(Stand $stand)
    {
        $menus = $stand->menus()->latest()->get();
        return view('admin.menus.index', compact('stand', 'menus'));
    }

    public function createMenu(Stand $stand)
    {
        return view('admin.menus.form', compact('stand'));
    }

    public function storeMenu(Request $request, Stand $stand)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'no_wa' => 'nullable|string|max:20',
            'kategori' => 'required|string',
            'label_tag' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto_menu' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto_menu')) {
            $data['foto_menu'] = $request->file('foto_menu')->store('menus', 'public');
        }

        $stand->menus()->create($data);

        return redirect()->route('admin.menus.index', $stand->id)->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function editMenu(Menu $menu)
    {
        $stand = $menu->stand;
        return view('admin.menus.form', compact('stand', 'menu'));
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'no_wa' => 'nullable|string|max:20',
            'kategori' => 'required|string',
            'label_tag' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto_menu' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto_menu')) {
            if ($menu->foto_menu && !str_starts_with($menu->foto_menu, 'http')) {
                Storage::disk('public')->delete($menu->foto_menu);
            }
            $data['foto_menu'] = $request->file('foto_menu')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index', $menu->stand_id)->with('success', 'Data menu berhasil diperbarui.');
    }

    public function destroyMenu(Menu $menu)
    {
        $standId = $menu->stand_id;

        if ($menu->foto_menu && !str_starts_with($menu->foto_menu, 'http')) {
            Storage::disk('public')->delete($menu->foto_menu);
        }

        $menu->delete();

        return redirect()->route('admin.menus.index', $standId)->with('success', 'Menu berhasil dihapus.');
    }
}