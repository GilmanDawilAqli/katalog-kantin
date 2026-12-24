<?php

namespace App\Http\Controllers;

use App\Models\Stand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KatalogController extends Controller
{
    public function index()
    {
        // Mengambil semua stan beserta daftar menunya (agar fitur cari & filter di halaman depan berfungsi)
        $stands = Stand::with('menus')->get();

        return view('katalog.index', compact('stands'));
    }

    public function show(Request $request, $id)
    {
        // Mengambil 1 stan beserta seluruh menunya (jangan dipotong agar chip "Semua" di halaman stan tetap berfungsi)
        $stand = Stand::with('menus')->findOrFail($id);

        // Urutan prioritas chip mengikuti config/kantin.php, tetapi hanya tag yang ADA di menu stan ini yang ditampilkan
        $configOrder = collect(config('kantin.menu_kategori', []))
            ->values()
            ->mapWithKeys(fn ($label, $idx) => [$this->normalizeTagKey((string) $label) => $idx]);

        $availableTagsMap = [];
        $menuTagMap = [];

        foreach ($stand->menus as $menu) {
            $rawLabels = $this->extractMenuTagLabels($menu);
            $keysForMenu = [];

            foreach ($rawLabels as $label) {
                $key = $this->normalizeTagKey($label);
                if ($key === '') {
                    continue;
                }

                if (!isset($availableTagsMap[$key])) {
                    $availableTagsMap[$key] = [
                        'key' => $key,
                        'label' => $label,
                        'slug' => Str::slug($label), // cadangan pencocokan dari ?kategori= halaman depan
                        'order' => $configOrder[$key] ?? (1000 + count($availableTagsMap)),
                    ];
                }

                $keysForMenu[] = $key;
            }

            $menuTagMap[$menu->id] = array_values(array_unique($keysForMenu));
        }

        // Urutkan: kategori utama di depan, tag tambahan menu (mis. Hangat, Pedas, Manis) mengikuti di belakang
        $availableTags = collect($availableTagsMap)
            ->sortBy('order')
            ->values();

        // Cocokkan parameter ?kategori=... dari halaman katalog depan jika ada
        $incomingParam = trim((string) $request->query('kategori', ''));
        $incomingNormalized = $this->normalizeTagKey($incomingParam);
        $incomingSlug = Str::slug($incomingParam);

        $matchedTag = $availableTags->first(
            fn ($tag) => $incomingParam !== '' && (
                $tag['key'] === $incomingNormalized
                || ($incomingSlug !== '' && $tag['slug'] === $incomingSlug)
            )
        );

        $activeFilter = $matchedTag['key'] ?? 'all';
        $totalMenuCount = $stand->menus->count();

        return view('katalog.show', compact(
            'stand',
            'availableTags',
            'menuTagMap',
            'activeFilter',
            'totalMenuCount'
        ));
    }

    private function extractMenuTagLabels($menu): array
    {
        $labels = collect();

        // 1. Dari kolom kategori (bisa dipisah koma)
        foreach (explode(',', (string) $menu->kategori) as $item) {
            $labels->push(trim($item));
        }

        // 2. Dari kolom label_tag (bisa dipisah koma)
        foreach (explode(',', (string) $menu->label_tag) as $item) {
            $labels->push(trim($item));
        }

        // 3. Dari accessor $menu->tags jika model Menu memilikinya
        $modelTags = $menu->tags ?? null;
        if (is_iterable($modelTags)) {
            foreach ($modelTags as $item) {
                if (is_scalar($item)) {
                    $labels->push(trim((string) $item));
                }
            }
        } elseif (is_string($modelTags) && trim($modelTags) !== '') {
            foreach (explode(',', $modelTags) as $item) {
                $labels->push(trim($item));
            }
        }

        // Jika badge "< Rp 10.000" dibuat langsung di Blade (bukan di label_tag / accessor Menu::tags),
        // if (isset($menu->harga) && (int) $menu->harga < 10000) {
        //     $labels->push('< Rp 10.000');
        // }

        return $labels
            ->filter(fn ($label) => $label !== '')
            ->unique()
            ->values()
            ->all();
    }

    private function normalizeTagKey(string $label): string
    {
        // Ubah operator perbandingan agar "< Rp 10.000" tidak bertabrakan dengan "> Rp 10.000" saat di-slug
        $safe = str_replace(['<=', '>=', '<', '>'], [' lte ', ' gte ', ' lt ', ' gt '], trim($label));

        return Str::slug($safe);
    }
}