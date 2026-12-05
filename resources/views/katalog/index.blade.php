@extends('layouts.app')

@section('title', 'Katalog Kantin Kampus')

@section('content')
<header class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
    <div class="h-14 px-gutter flex items-center justify-start max-w-[720px] mx-auto">
        <h1 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">Katalog Kantin Kampus</h1>
    </div>
</header>

<main class="flex-1 flex flex-col relative w-full max-w-[720px] mx-auto px-gutter pt-20 pb-20 bg-surface">
    <div class="flex flex-col w-full">
        <!-- Search Field Container -->
        <section class="w-full mb-space-md">
            <div class="relative w-full flex items-center">
                <div class="absolute left-3.5 pointer-events-none text-outline flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">search</span>
                </div>
                <input class="w-full pl-10 pr-10 py-3 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-xl placeholder:text-outline transition-colors outline-none focus:bg-surface-container-lowest focus:shadow-sm" id="stand-search" placeholder="Cari nama menu atau stan..." type="search">
                <button aria-label="Hapus pencarian" class="absolute right-3 text-outline hover:text-on-surface transition-colors hidden p-1" id="clear-search" type="button">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        </section>

        <!-- Filter Category Chips -->
        <section class="w-full mb-space-xl -mx-gutter px-gutter">
            <div class="flex items-center gap-space-sm overflow-x-auto py-1 scroll-smooth">
                <button class="filter-chip flex-shrink-0 px-4 py-2 rounded-full font-label-lg text-label-lg transition-all bg-primary-container text-on-primary shadow-sm" data-category="all" type="button">
                    Semua
                </button>
                @foreach (config('kantin.menu_kategori', []) as $katFilter)
                    <button class="filter-chip flex-shrink-0 px-4 py-2 rounded-full font-label-lg text-label-lg transition-all bg-surface-container text-on-surface-variant hover:bg-surface-container-high" data-category="{{ \Illuminate\Support\Str::slug($katFilter) }}" type="button">
                        {{ $katFilter }}
                    </button>
                @endforeach
            </div>
        </section>

        <!-- Header Directory Label -->
        <div class="flex items-center justify-between mb-space-md">
            <div class="flex items-baseline gap-space-xs">
                <h2 class="font-headline-sm text-headline-sm text-on-surface">Daftar Stan Kantin</h2>
                <span class="font-label-sm text-label-sm text-outline font-medium" id="stand-counter">({{ $stands->count() }} Stan)</span>
            </div>
            <span class="font-label-sm text-label-sm text-primary font-semibold tracking-wide uppercase">Gedung Utama</span>
        </div>

        <!-- Stand Cards List -->
        <section class="flex flex-col gap-space-md w-full" id="stand-list">
            @foreach ($stands as $stand)
                @php
                    $daftarMenuText = $stand->menus->pluck('nama_menu')->implode(' ') . ' ' . $stand->menus->pluck('label_tag')->implode(' ') . ' ' . $stand->label_tag;
                    $daftarKategoriMenu = $stand->menus->pluck('kategori')
                        ->flatMap(fn($k) => explode(',', $k))
                        ->map(fn($k) => \Illuminate\Support\Str::slug(trim($k)))
                        ->implode(' ');
                @endphp

                <a href="{{ route('katalog.show', $stand->id) }}" 
                   class="stand-card group w-full bg-surface-container-lowest rounded-xl p-space-md flex items-center justify-between shadow-[0_2px_8px_rgba(0,0,0,0.03)] hover:shadow-[0_8px_20px_rgba(13,120,87,0.06)] transition-all cursor-pointer select-none"
                   data-category="{{ $stand->kategori_utama }} {{ $daftarKategoriMenu }}"
                   data-name="{{ $stand->nama_stan }}"
                   data-desc="{{ $stand->deskripsi }} {{ $daftarMenuText }}">
                    
                    <div class="flex items-center gap-space-md min-w-0 pr-space-sm">
                        <div class="w-[72px] h-[72px] rounded-xl overflow-hidden flex-shrink-0 bg-surface-container">
                            <img alt="{{ $stand->nama_stan }}" 
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" 
                                 src="{{ $stand->foto_url }}">
                        </div>
                        <div class="flex flex-col min-w-0">
                            <h3 class="font-title-md text-title-md text-on-surface truncate group-hover:text-primary transition-colors">{{ $stand->nama_stan }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant truncate mt-0.5">{{ $stand->deskripsi }}</p>
                            <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                @foreach ($stand->tags as $tag)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-surface-container-low text-primary">{{ $tag }}</span>
                                @endforeach
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-surface-container-low text-on-surface-variant">{{ $stand->menus->count() }} Menu</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-outline-variant group-hover:text-primary transition-colors flex-shrink-0">
                        <span class="material-symbols-outlined text-[24px]">chevron_right</span>
                    </div>
                </a>
            @endforeach
        </section>

        <!-- Empty State -->
        <div class="hidden flex-col items-center justify-center py-space-3xl px-space-md text-center" id="empty-state">
            <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center text-outline mb-space-md">
                <span class="material-symbols-outlined text-[32px]">article_shortcut</span>
            </div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Stan Tidak Ditemukan</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant max-w-[280px]">
                Coba gunakan kata kunci lain atau pilih kategori Semua untuk melihat stan yang tersedia.
            </p>
        </div>
    </div>
</main>

<footer class="pb-space-xl px-gutter text-center">
    <p class="font-label-sm text-label-sm text-outline">
        Katalog Informasi Resmi • Kantin Universitas
    </p>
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
                const categories = (card.getAttribute('data-category') || '').toLowerCase().split(' ');

                const matchesCategory = (activeFilter === 'all') || categories.includes(activeFilter);
                const matchesQuery = !normalizedQuery || name.includes(normalizedQuery) || desc.includes(normalizedQuery);

                if (matchesCategory && matchesQuery) {
                    card.classList.remove('hidden');
                    card.classList.add('flex');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                    card.classList.remove('flex');
                }
            });

            if (counterEl) counterEl.textContent = `(${visibleCount} Stan)`;

            if (emptyState) {
                if (visibleCount === 0) {
                    emptyState.classList.remove('hidden');
                    emptyState.classList.add('flex');
                } else {
                    emptyState.classList.add('hidden');
                    emptyState.classList.remove('flex');
                }
            }
        }

        filterChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                filterChips.forEach((c) => {
                    c.classList.remove('bg-primary-container', 'text-on-primary', 'shadow-sm');
                    c.classList.add('bg-surface-container', 'text-on-surface-variant');
                });

                chip.classList.add('bg-primary-container', 'text-on-primary', 'shadow-sm');
                chip.classList.remove('bg-surface-container', 'text-on-surface-variant');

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