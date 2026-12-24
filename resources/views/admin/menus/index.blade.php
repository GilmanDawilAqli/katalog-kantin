@extends('layouts.app')

@section('title', 'Kelola Menu — ' . $stand->nama_stan)

@section('content')
<header class="sticky top-0 z-40 bg-paper-card/95 backdrop-blur-md border-b border-paper-line pt-safe">
    <div class="h-14 px-gutter flex items-center justify-between gap-2 max-w-5xl mx-auto">
        <div class="flex items-center gap-2 min-w-0">
            <a href="{{ route('admin.dashboard') }}"
               aria-label="Kembali ke dashboard"
               class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-ink hover:bg-paper-muted transition-colors shrink-0">
                <span class="material-symbols-outlined text-[22px]">arrow_back_ios_new</span>
            </a>
            <div class="min-w-0">
                <h1 class="font-display text-[17px] font-bold text-ink truncate leading-tight">
                    {{ $stand->nama_stan }}
                </h1>
                <p class="hidden sm:block text-[11.5px] font-medium text-ink-subtle truncate">
                    Kelola Menu · {{ $menus->count() }} menu
                </p>
            </div>
        </div>

        <a href="{{ route('admin.menus.create', $stand->id) }}"
           class="inline-flex items-center gap-1 px-3 sm:px-3.5 py-2 rounded-control bg-chili hover:bg-chili-dark text-paper-card text-[12.5px] font-semibold transition-colors shrink-0">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span class="sm:hidden">Tambah</span>
            <span class="hidden sm:inline">Tambah Menu</span>
        </a>
    </div>
</header>

<main class="flex-1 w-full max-w-5xl mx-auto px-gutter py-5 sm:py-7 bg-paper">
    @if (session('success'))
        <div class="mb-5 px-4 py-3 rounded-control bg-daun-soft border border-daun/25 text-daun-ink text-[13px] font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] shrink-0">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Sub-bar Ringkas & Tautan Pratinjau Stan -->
    <div class="flex items-center justify-between gap-3 pb-3 mb-4 border-b border-dashed border-paper-line">
        <span class="text-[12.5px] font-medium text-ink-muted tabular-nums">
            {{ $menus->count() }} menu terdaftar
        </span>
        <a href="{{ route('katalog.show', $stand->id) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-1 text-[12.5px] font-semibold text-chili hover:text-chili-dark hover:underline shrink-0">
            <span>Lihat di Katalog</span>
            <span class="material-symbols-outlined text-[15px]">north_east</span>
        </a>
    </div>

    @if ($menus->isEmpty())
        <div class="bg-paper-card border border-paper-line rounded-card p-10 text-center">
            <div class="w-12 h-12 mx-auto rounded-full bg-paper-muted border border-paper-line flex items-center justify-center text-ink-subtle mb-3">
                <span class="material-symbols-outlined text-[24px]">ramen_dining</span>
            </div>
            <p class="font-display text-[18px] font-bold text-ink">Belum ada menu pada stan ini</p>
            <p class="text-[12.5px] text-ink-muted mt-1 max-w-xs mx-auto">
                Klik tombol "Tambah Menu" di pojok kanan atas untuk menambahkan makanan atau minuman.
            </p>
        </div>
    @else
        <!-- Tabel Desktop -->
        <div class="hidden md:block bg-paper-card border border-paper-line rounded-card overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-paper-muted border-b border-paper-line text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle">
                        <th class="py-3 pl-4 pr-3">Menu</th>
                        <th class="py-3 px-3">Kategori &amp; Tag</th>
                        <th class="py-3 px-3 text-right whitespace-nowrap">Harga</th>
                        <th class="py-3 pl-3 pr-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menus as $menu)
                        @php
                            $deskripsiAsli = trim((string) $menu->deskripsi);
                            $kategoriList = array_values(array_filter(array_map('trim', explode(',', (string) $menu->kategori))));
                            $realKategoriList = collect($kategoriList)
                                ->reject(fn ($k) => str_contains(strtolower($k), 'rp'))
                                ->values()
                                ->all();
                            $priceTagsFromKategori = collect($kategoriList)
                                ->filter(fn ($k) => str_contains(strtolower($k), 'rp'))
                                ->values();
                            $normalizedRealKat = array_map('strtolower', $realKategoriList);
                            $extraTags = collect($menu->tags ?? [])
                                ->merge($priceTagsFromKategori)
                                ->map(fn ($t) => trim((string) $t))
                                ->filter()
                                ->unique(fn ($t) => strtolower($t))
                                ->reject(fn ($t) => in_array(strtolower($t), $normalizedRealKat, true))
                                ->sortBy(fn ($t) => str_contains(strtolower($t), 'rp') ? 1 : 0)
                                ->values();
                        @endphp
                        <tr class="border-b border-dashed border-paper-line last:border-b-0 hover:bg-paper/60 transition-colors">
                            <td class="py-3.5 pl-4 pr-3 max-w-[340px]">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $menu->foto_url }}"
                                         alt="{{ $menu->nama_menu }}"
                                         class="w-14 h-14 rounded-media object-cover bg-paper-muted border border-paper-line shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-[14.5px] font-semibold text-ink leading-snug truncate">
                                            {{ $menu->nama_menu }}
                                        </p>
                                        @if ($deskripsiAsli !== '')
                                            <p class="text-[12.5px] text-ink-muted line-clamp-1 mt-0.5">
                                                {{ $deskripsiAsli }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @foreach ($realKategoriList as $katBadge)
                                        <span class="px-2 py-0.5 rounded bg-paper-muted text-ink-muted text-[11px] font-medium whitespace-nowrap">
                                            {{ $katBadge }}
                                        </span>
                                    @endforeach
                                    @foreach ($extraTags as $mTag)
                                        @php
                                            $lowerTag = strtolower($mTag);
                                            $isSpicyOrHot = str_contains($lowerTag, 'pedas') || str_contains($lowerTag, 'panas');
                                            $isSemantic = str_contains($lowerTag, 'dingin') || str_contains($lowerTag, 'hangat') || str_contains($lowerTag, 'manis') || str_contains($lowerTag, 'rp');
                                            $tagClass = $isSpicyOrHot
                                                ? 'bg-chili-soft text-chili-ink font-semibold'
                                                : ($isSemantic
                                                    ? 'bg-mustard-soft text-mustard-ink font-semibold'
                                                    : 'bg-paper-muted text-ink-muted font-medium');
                                        @endphp
                                        <span class="px-2 py-0.5 rounded {{ $tagClass }} text-[11px] whitespace-nowrap">
                                            {{ $mTag }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-right text-[14.5px] font-bold text-chili tabular-nums whitespace-nowrap">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 pl-3 pr-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.menus.edit', $menu->id) }}"
                                       title="Edit Menu"
                                       aria-label="Edit {{ $menu->nama_menu }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink-muted hover:text-ink text-[12px] font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}"
                                          method="POST"
                                          data-confirm="Hapus menu {{ $menu->nama_menu }}?"
                                          onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus Menu"
                                                aria-label="Hapus {{ $menu->nama_menu }}"
                                                class="p-1.5 rounded-control border border-chili/30 text-chili hover:bg-chili-soft transition-colors flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Kartu Mobile (< md) -->
        <div class="md:hidden flex flex-col gap-3">
            @foreach ($menus as $menu)
                @php
                    $deskripsiAsli = trim((string) $menu->deskripsi);
                    $kategoriList = array_values(array_filter(array_map('trim', explode(',', (string) $menu->kategori))));
                    $realKategoriList = collect($kategoriList)
                        ->reject(fn ($k) => str_contains(strtolower($k), 'rp'))
                        ->values()
                        ->all();
                    $priceTagsFromKategori = collect($kategoriList)
                        ->filter(fn ($k) => str_contains(strtolower($k), 'rp'))
                        ->values();
                    $normalizedRealKat = array_map('strtolower', $realKategoriList);
                    $extraTags = collect($menu->tags ?? [])
                        ->merge($priceTagsFromKategori)
                        ->map(fn ($t) => trim((string) $t))
                        ->filter()
                        ->unique(fn ($t) => strtolower($t))
                        ->reject(fn ($t) => in_array(strtolower($t), $normalizedRealKat, true))
                        ->sortBy(fn ($t) => str_contains(strtolower($t), 'rp') ? 1 : 0)
                        ->values();
                @endphp
                <div class="bg-paper-card border border-paper-line rounded-card p-3.5">
                    <div class="flex items-start gap-3 min-w-0">
                        <img src="{{ $menu->foto_url }}"
                             alt="{{ $menu->nama_menu }}"
                             class="w-20 h-20 rounded-media object-cover bg-paper-muted border border-paper-line shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-[15px] font-semibold text-ink leading-snug min-w-0 flex-1">
                                    {{ $menu->nama_menu }}
                                </h3>
                                <span class="text-[15px] font-bold text-chili tabular-nums shrink-0 whitespace-nowrap leading-snug">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>
                            </div>

                            @if ($deskripsiAsli !== '')
                                <p class="text-[12.5px] text-ink-muted leading-snug line-clamp-2 mt-0.5">
                                    {{ $deskripsiAsli }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                @foreach ($realKategoriList as $katBadge)
                                    <span class="px-2 py-0.5 rounded bg-paper-muted text-ink-muted text-[11px] font-medium">
                                        {{ $katBadge }}
                                    </span>
                                @endforeach
                                @foreach ($extraTags as $mTag)
                                    @php
                                        $lowerTag = strtolower($mTag);
                                        $isSpicyOrHot = str_contains($lowerTag, 'pedas') || str_contains($lowerTag, 'panas');
                                        $isSemantic = str_contains($lowerTag, 'dingin') || str_contains($lowerTag, 'hangat') || str_contains($lowerTag, 'manis') || str_contains($lowerTag, 'rp');
                                        $tagClass = $isSpicyOrHot
                                            ? 'bg-chili-soft text-chili-ink font-semibold'
                                            : ($isSemantic
                                                ? 'bg-mustard-soft text-mustard-ink font-semibold'
                                                : 'bg-paper-muted text-ink-muted font-medium');
                                    @endphp
                                    <span class="px-2 py-0.5 rounded {{ $tagClass }} text-[11px]">
                                        {{ $mTag }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-t border-dashed border-paper-line flex items-center justify-end gap-2">
                        <a href="{{ route('admin.menus.edit', $menu->id) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink text-[12.5px] font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[16px] text-ink-subtle">edit</span>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('admin.menus.destroy', $menu->id) }}"
                              method="POST"
                              data-confirm="Hapus menu {{ $menu->nama_menu }}?"
                              onsubmit="return confirm(this.dataset.confirm)">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-control border border-chili/30 text-chili hover:bg-chili-soft text-[12.5px] font-semibold transition-colors">
                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection