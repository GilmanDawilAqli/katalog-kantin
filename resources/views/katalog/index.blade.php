@extends('layouts.app')

@section('title', 'SIMENKA — Katalog Kantin Lantai 1')

@section('content')
@php
    $slugTag = fn ($value) => \Illuminate\Support\Str::slug(
        str_replace(['<=', '>=', '<', '>'], [' lte ', ' gte ', ' lt ', ' gt '], trim((string) $value))
    );
@endphp

<!-- Header Utama -->
<header class="fixed top-0 inset-x-0 z-50 bg-paper/95 backdrop-blur-md border-b border-paper-line pt-safe">
    <div class="h-14 px-gutter flex items-center justify-between max-w-app mx-auto">
        <div class="flex items-center gap-2 min-w-0">
            <span class="w-2 h-2 rounded-full bg-chili shrink-0" aria-hidden="true"></span>
            <h1 class="font-display text-[21px] font-bold tracking-tight text-ink leading-none">SIMENKA</h1>
        </div>
        <span class="text-xs font-medium text-ink-subtle shrink-0">Kantin Lantai 1</span>
    </div>
</header>

<main class="flex-1 flex flex-col relative w-full max-w-app mx-auto px-gutter pt-[72px] pb-6 bg-paper">
    <div class="flex flex-col w-full">
        <!-- Kotak Pencarian -->
        <section class="w-full mb-3">
            <div class="relative w-full flex items-center">
                <div class="absolute left-3.5 pointer-events-none text-ink-subtle flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">search</span>
                </div>
                <input
                    class="w-full pl-10 pr-10 py-2.5 bg-paper-card border border-paper-line text-ink text-[14px] rounded-control placeholder:text-ink-subtle transition-colors outline-none focus:border-ink"
                    id="stand-search"
                    placeholder="Cari menu, tag, atau nama stan..."
                    type="search"
                >
                <button
                    aria-label="Hapus pencarian"
                    class="absolute right-2.5 text-ink-subtle hover:text-ink transition-colors hidden p-1"
                    id="clear-search"
                    type="button"
                >
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        </section>

        <!-- Filter Kategori (Horizontal Scroll + Fade Kanan) -->
        <section class="relative mb-5 -mx-gutter">
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar px-gutter pr-8 py-1 scroll-smooth">
                <button
                    class="filter-chip flex-shrink-0 px-3.5 py-2 rounded-chip border border-mustard bg-mustard text-ink text-[12.5px] font-semibold transition-colors"
                    data-category="all"
                    type="button"
                >
                    Semua
                </button>
                @foreach (config('kantin.menu_kategori', []) as $katFilter)
                    <button
                        class="filter-chip flex-shrink-0 px-3.5 py-2 rounded-chip border border-paper-line bg-paper-card text-ink-muted text-[12.5px] font-medium hover:border-paper-strong transition-colors"
                        data-category="{{ $slugTag($katFilter) }}"
                        type="button"
                    >
                        {{ $katFilter }}
                    </button>
                @endforeach
            </div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-paper via-paper/80 to-transparent"></div>
        </section>

        <!-- Header Seksi Daftar Stan -->
        <div class="flex items-baseline justify-between pb-2.5 mb-3 border-b border-dashed border-paper-line">
            <h2 class="font-display text-[18px] font-bold text-ink tracking-tight">Daftar Stan</h2>
            <span class="text-[12px] font-medium text-ink-subtle tabular-nums" id="stand-counter">({{ $stands->count() }} Stan)</span>
        </div>

        <!-- Daftar Kartu Stan -->
        <section class="flex flex-col gap-3 w-full" id="stand-list">
            @foreach ($stands as $stand)
                @php
                    $standKategoriSlugs = collect(explode(',', (string) $stand->kategori_utama))
                        ->map(fn ($k) => $slugTag($k))
                        ->filter();

                    $standTagSlugs = collect(explode(',', (string) $stand->label_tag))
                        ->map(fn ($t) => $slugTag($t))
                        ->filter();

                    $menuCategoryCounts = [];
                    foreach ($stand->menus as $menu) {
                        $slugs = collect(explode(',', (string) $menu->kategori))
                            ->merge(explode(',', (string) $menu->label_tag))
                            ->map(fn ($v) => $slugTag($v))
                            ->filter()
                            ->unique();

                        foreach ($slugs as $slug) {
                            $menuCategoryCounts[$slug] = ($menuCategoryCounts[$slug] ?? 0) + 1;
                        }
                    }

                    $allFilterSlugs = $standKategoriSlugs
                        ->merge($standTagSlugs)
                        ->merge(array_keys($menuCategoryCounts))
                        ->unique()
                        ->implode(' ');

                    $daftarMenuText = $stand->menus->pluck('nama_menu')->filter()->implode(' ')
                        . ' ' . $stand->menus->pluck('label_tag')->filter()->implode(' ')
                        . ' ' . (string) $stand->label_tag;

                    $standTags = collect($stand->tags ?? [])
                        ->map(fn ($t) => trim((string) $t))
                        ->filter()
                        ->unique()
                        ->take(2);
                @endphp

                <a href="{{ route('katalog.show', $stand->id) }}"
                   data-base-href="{{ route('katalog.show', $stand->id) }}"
                   class="stand-card group w-full bg-paper-card border border-paper-line hover:border-paper-strong active:bg-paper-muted/50 rounded-card p-3.5 flex items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                   data-category="{{ $allFilterSlugs }}"
                   data-menu-counts="{{ json_encode((object) $menuCategoryCounts) }}"
                   data-name="{{ $stand->nama_stan }}"
                   data-desc="{{ $stand->deskripsi }} {{ $daftarMenuText }}">

                    <div class="flex items-center gap-3.5 min-w-0 flex-1">
                        <div class="w-[72px] h-[72px] rounded-media overflow-hidden flex-shrink-0 bg-paper-muted border border-paper-line">
                            <img alt="{{ $stand->nama_stan }}"
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                 src="{{ $stand->foto_url }}">
                        </div>
                        <div class="flex flex-col min-w-0 flex-1">
                            <h3 class="font-display text-[16px] font-bold text-ink leading-snug line-clamp-2 group-hover:text-chili transition-colors">
                                {{ $stand->nama_stan }}
                            </h3>
                            @if (trim((string) $stand->deskripsi) !== '')
                                <p class="text-[12.5px] text-ink-muted leading-snug line-clamp-2 sm:line-clamp-1 mt-0.5">
                                    {{ $stand->deskripsi }}
                                </p>
                            @endif
                            <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                @foreach ($standTags as $tag)
                                    <span class="px-2 py-0.5 rounded bg-paper-muted text-ink-muted text-[11px] font-medium leading-tight">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                                <span class="menu-count-badge text-[11.5px] font-medium text-ink-subtle tabular-nums"
                                      data-total="{{ $stand->menus->count() }}">
                                    {{ $stand->menus->count() }} menu
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="text-ink-subtle group-hover:text-chili group-hover:translate-x-0.5 transition-all flex-shrink-0">
                        <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                    </div>
                </a>
            @endforeach
        </section>

        <!-- Empty State -->
        <div class="hidden flex-col items-center justify-center py-14 px-4 text-center" id="empty-state">
            <div class="w-12 h-12 rounded-full bg-paper-muted border border-paper-line flex items-center justify-center text-ink-subtle mb-3">
                <span class="material-symbols-outlined text-[24px]">search_off</span>
            </div>
            <h3 class="font-display text-[18px] font-bold text-ink mb-1">Stan tidak ditemukan</h3>
            <p class="text-[12.5px] text-ink-muted max-w-[260px]">
                Coba kata kunci lain atau ketuk kategori Semua untuk melihat seluruh stan lantai 1.
            </p>
        </div>
    </div>
</main>

<!-- Floating Action Button (Survei Kelayakan) -->
@if (config('kantin.survey_url'))
    <div id="survey-fab" class="fixed bottom-5 right-4 z-40 flex items-center gap-1.5 pb-safe">
        <a href="{{ config('kantin.survey_url') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="flex items-center gap-2 pl-3.5 pr-4 py-2.5 rounded-chip bg-ink text-paper-card shadow-modal hover:bg-chili active:scale-95 transition-colors">
            <span class="w-2 h-2 rounded-full bg-mustard shrink-0" aria-hidden="true"></span>
            <span class="text-[12.5px] font-semibold tracking-tight">Isi Survei</span>
        </a>
        <button type="button"
                onclick="document.getElementById('survey-fab').classList.add('hidden')"
                aria-label="Tutup tombol survei"
                title="Sembunyikan sementara"
                class="w-7 h-7 rounded-full bg-paper-card border border-paper-line text-ink-subtle hover:text-ink flex items-center justify-center shadow-modal transition-colors">
            <span class="material-symbols-outlined text-[15px]">close</span>
        </button>
    </div>
@endif

<!-- Footer Ringkas -->
<footer class="pb-24 pt-2 px-gutter max-w-app mx-auto w-full">
    <div class="pt-5 border-t border-dashed border-paper-line text-center">
        <p class="text-[12.5px] text-ink-muted">
            Punya masukan untuk SIMENKA?
            @if (config('kantin.survey_url'))
                <a href="{{ config('kantin.survey_url') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-0.5 font-semibold text-chili hover:text-chili-dark hover:underline ml-1">
                    <span>Isi survei singkat</span>
                    <span class="material-symbols-outlined text-[14px]">north_east</span>
                </a>
            @endif
        </p>
        <p class="text-[11px] text-ink-subtle mt-1">
            Katalog Menu Kantin · Lantai 1
        </p>
    </div>
</footer>

<script>
    (function () {
        const searchInput = document.getElementById('stand-search');
        const clearBtn = document.getElementById('clear-search');
        const filterChips = document.querySelectorAll('.filter-chip');
        const standCards = document.querySelectorAll('.stand-card');
        const counterEl = document.getElementById('stand-counter');
        const emptyState = document.getElementById('empty-state');

        let activeFilter = 'all';
        let searchQuery = '';

        function applyFilterAndSearch() {
            let visibleCount = 0;
            const normalizedQuery = searchQuery.trim().toLowerCase();

            standCards.forEach((card) => {
                const name = (card.getAttribute('data-name') || '').toLowerCase();
                const desc = (card.getAttribute('data-desc') || '').toLowerCase();
                const categories = (card.getAttribute('data-category') || '')
                    .toLowerCase()
                    .split(/\s+/)
                    .filter(Boolean);

                const rawHref = card.getAttribute('data-base-href') || card.getAttribute('href');
                const menuCountBadge = card.querySelector('.menu-count-badge');
                const totalMenus = parseInt(menuCountBadge?.getAttribute('data-total') || '0', 10);

                let menuCounts = {};
                try {
                    menuCounts = JSON.parse(card.getAttribute('data-menu-counts') || '{}');
                } catch (err) {
                    menuCounts = {};
                }

                const matchesCategory = (activeFilter === 'all') || categories.includes(activeFilter);
                const matchesQuery = !normalizedQuery || name.includes(normalizedQuery) || desc.includes(normalizedQuery);

                if (matchesCategory && matchesQuery) {
                    card.classList.remove('hidden');
                    card.classList.add('flex');
                    visibleCount++;

                    if (menuCountBadge) {
                        if (activeFilter === 'all') {
                            menuCountBadge.textContent = `${totalMenus} menu`;
                        } else {
                            const matchedMenus = menuCounts[activeFilter] || 0;
                            menuCountBadge.textContent = matchedMenus > 0
                                ? `${matchedMenus}/${totalMenus} menu`
                                : `${totalMenus} menu`;
                        }
                    }

                    const targetUrl = new URL(rawHref, window.location.origin);
                    if (activeFilter !== 'all') {
                        targetUrl.searchParams.set('kategori', activeFilter);
                    }
                    if (normalizedQuery) {
                        targetUrl.searchParams.set('q', searchQuery.trim());
                    }
                    card.setAttribute('href', targetUrl.toString());
                } else {
                    card.classList.add('hidden');
                    card.classList.remove('flex');
                }
            });

            if (counterEl) counterEl.textContent = `(${visibleCount} Stan)`;

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
                emptyState.classList.toggle('flex', visibleCount === 0);
            }
        }

        filterChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                filterChips.forEach((c) => {
                    c.classList.remove('bg-mustard', 'text-ink', 'border-mustard', 'font-semibold');
                    c.classList.add('bg-paper-card', 'text-ink-muted', 'border-paper-line', 'font-medium', 'hover:border-paper-strong');
                });

                chip.classList.add('bg-mustard', 'text-ink', 'border-mustard', 'font-semibold');
                chip.classList.remove('bg-paper-card', 'text-ink-muted', 'border-paper-line', 'font-medium', 'hover:border-paper-strong');

                activeFilter = chip.getAttribute('data-category') || 'all';
                applyFilterAndSearch();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value;
                clearBtn.classList.toggle('hidden', searchQuery.length === 0);
                applyFilterAndSearch();
            });
        }

        if (clearBtn && searchInput) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchQuery = '';
                clearBtn.classList.add('hidden');
                searchInput.focus();
                applyFilterAndSearch();
            });
        }
    })();
</script>
@endsection