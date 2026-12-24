@extends('layouts.app')

@section('title', $stand->nama_stan . ' — SIMENKA')

@section('content')
<!-- Top Bar -->
<header class="fixed top-0 inset-x-0 z-40 pt-safe bg-paper/95 backdrop-blur-md border-b border-paper-line">
    <div class="h-14 px-gutter flex items-center justify-between max-w-app mx-auto">
        <a aria-label="Kembali"
           class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-ink hover:bg-paper-muted active:bg-paper-line/50 transition-colors shrink-0"
           href="{{ route('katalog.index') }}">
            <span class="material-symbols-outlined text-[22px]">arrow_back_ios_new</span>
        </a>
        <h1 class="font-display text-[16px] font-bold text-ink truncate flex-1 text-center px-2">
            {{ $stand->nama_stan }}
        </h1>
        <div aria-hidden="true" class="w-10 h-10 shrink-0"></div>
    </div>
</header>

<main class="flex-1 flex flex-col relative w-full max-w-app mx-auto pt-14 pb-safe bg-paper min-h-dvh">
    <div class="flex flex-col w-full pb-12">
        <!-- Kartu Identitas Stan -->
        <section class="px-gutter pt-4">
            <div class="bg-paper-card border border-paper-line rounded-card p-4">
                <h2 class="font-display text-[22px] font-bold text-ink leading-tight tracking-tight">
                    {{ $stand->nama_stan }}
                </h2>

                @if (trim((string) $stand->deskripsi) !== '')
                    <p class="mt-1.5 text-[13px] text-ink-muted leading-relaxed">
                        {{ $stand->deskripsi }}
                    </p>
                @endif

                @if ($stand->whatsapp_url)
                    <div class="mt-3.5 pt-3.5 border-t border-dashed border-paper-line flex items-center justify-between gap-3">
                        <span class="text-[12.5px] text-ink-muted leading-snug">
                            Cek ketersediaan menu via WhatsApp
                        </span>
                        <a href="{{ $stand->whatsapp_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-control bg-daun hover:bg-daun-dark text-paper-card text-[12.5px] font-semibold transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[17px]">chat</span>
                            <span>Chat Penjual</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Filter Tag Dinamis Khusus Menu Stan Ini -->
        @if ($availableTags->isNotEmpty())
            <section class="relative w-full px-gutter mt-4">
                <div id="menu-filter-bar"
                     data-initial-filter="{{ $activeFilter ?? 'all' }}"
                     class="flex items-center gap-2 overflow-x-auto no-scrollbar pr-8 py-1 scroll-smooth">
                    <button type="button"
                            data-filter="all"
                            aria-pressed="true"
                            class="menu-filter-chip flex-shrink-0 px-3.5 py-2 rounded-chip border border-mustard bg-mustard text-ink text-[12.5px] font-semibold transition-colors">
                        Semua
                    </button>

                    @foreach ($availableTags as $tag)
                        <button type="button"
                                data-filter="{{ $tag['key'] }}"
                                aria-pressed="false"
                                class="menu-filter-chip flex-shrink-0 px-3.5 py-2 rounded-chip border border-paper-line bg-paper-card text-ink-muted text-[12.5px] font-medium hover:border-paper-strong transition-colors">
                            {{ $tag['label'] }}
                        </button>
                    @endforeach
                </div>
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-4 w-10 bg-gradient-to-l from-paper via-paper/80 to-transparent"></div>
            </section>
        @endif

        <!-- Header Seksi Daftar Menu -->
        <div class="px-gutter mt-5">
            <div class="flex items-baseline justify-between pb-2.5 border-b border-dashed border-paper-line">
                <h2 class="font-display text-[18px] font-bold text-ink tracking-tight">Menu Tersedia</h2>
                <span id="menu-counter" class="text-[12px] font-medium text-ink-subtle tabular-nums">{{ $stand->menus->count() }} menu</span>
            </div>
        </div>

        <!-- Daftar Menu Stan -->
        <section aria-label="Daftar Menu" class="px-gutter mt-3 flex flex-col gap-3" id="menu-container">
            @foreach ($stand->menus as $menu)
                @php
                    $fotoUrl = $menu->foto_url;
                    $deskripsiAsli = trim((string) $menu->deskripsi);
                    $hargaFormatted = 'Rp ' . number_format($menu->harga, 0, ',', '.');
                    $kategoriList = array_values(array_filter(array_map('trim', explode(',', (string) $menu->kategori))));
                    $kategoriSlugs = collect($kategoriList)->map(fn ($k) => \Illuminate\Support\Str::slug($k))->implode(' ');
                    $menuTagKeys = $menuTagMap[$menu->id] ?? [];

                    // Pisahkan kategori utama (non-harga) dari tag rentang harga seperti "< Rp 10.000"
                    $realKategoriList = collect($kategoriList)
                        ->reject(fn ($k) => str_contains(strtolower($k), 'rp'))
                        ->values()
                        ->all();

                    $displayKategoriList = !empty($realKategoriList) ? $realKategoriList : $kategoriList;
                    $normalizedDisplayKategori = array_map('strtolower', $displayKategoriList);

                    $allTagLabels = collect($menu->tags ?? [])
                        ->merge($kategoriList)
                        ->map(fn ($t) => trim((string) $t))
                        ->filter()
                        ->unique(fn ($t) => strtolower($t))
                        ->values();

                    // Tag tambahan untuk modal (tanpa mengulang kategori utama; tag harga diurutkan paling akhir)
                    $modalTagLabels = $allTagLabels
                        ->reject(fn ($t) => in_array(strtolower($t), $normalizedDisplayKategori, true))
                        ->sortBy(fn ($t) => str_contains(strtolower($t), 'rp') ? 1 : 0)
                        ->values();

                    // Pada kartu, tampilkan kategori utama + maks 2 tag non-harga (prioritas pedas/panas)
                    $primaryKategoriLabel = $displayKategoriList[0] ?? '';
                    $extraCardTags = $modalTagLabels
                        ->reject(fn ($t) => str_contains(strtolower($t), 'rp'))
                        ->sortBy(function ($t) {
                            $lower = strtolower($t);
                            return (str_contains($lower, 'pedas') || str_contains($lower, 'panas')) ? 0 : 1;
                        })
                        ->values()
                        ->take(2);
                @endphp

                <article onclick="openMenuModal(this)"
                         onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openMenuModal(this); }"
                         role="button"
                         tabindex="0"
                         data-tags="{{ implode('|', $menuTagKeys) }}"
                        data-kategori-label="{{ implode(' · ', $displayKategoriList) }}""
                         data-nama="{{ $menu->nama_menu }}"
                         data-kategori-label="{{ implode(' · ', $kategoriList) }}"
                         data-tags-label="{{ $modalTagLabels->implode('|') }}"
                         data-deskripsi="{{ $deskripsiAsli }}"
                         data-harga="{{ $hargaFormatted }}"
                         data-foto="{{ $fotoUrl }}"
                         class="menu-card group bg-paper-card border border-paper-line hover:border-paper-strong active:bg-paper-muted/50 rounded-card p-3.5 transition-colors cursor-pointer flex items-start gap-3">

                    <div class="w-20 h-20 shrink-0 rounded-media overflow-hidden bg-paper-muted border border-paper-line">
                        <img alt="{{ $menu->nama_menu }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                             src="{{ $fotoUrl }}">
                    </div>

                    <div class="flex flex-col flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-[15px] font-semibold text-ink leading-snug min-w-0 flex-1 group-hover:text-chili transition-colors">
                                {{ $menu->nama_menu }}
                            </h3>
                            <span class="text-[15px] font-bold text-chili tabular-nums shrink-0 whitespace-nowrap leading-snug">
                                {{ $hargaFormatted }}
                            </span>
                        </div>

                        @if ($deskripsiAsli !== '')
                            <p class="text-[12.5px] text-ink-muted leading-snug line-clamp-2 mt-0.5">
                                {{ $deskripsiAsli }}
                            </p>
                        @endif

                        @if ($primaryKategoriLabel !== '' || $extraCardTags->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                @if ($primaryKategoriLabel !== '')
                                    <span class="px-2 py-0.5 rounded bg-paper-muted text-ink-muted text-[11px] font-medium leading-tight">
                                        {{ $primaryKategoriLabel }}
                                    </span>
                                @endif
                                @foreach ($extraCardTags as $tagLabel)
                                    @php
                                        $lowerTag = strtolower($tagLabel);
                                        $isSpicyOrHot = str_contains($lowerTag, 'pedas') || str_contains($lowerTag, 'panas');
                                        $tagClass = $isSpicyOrHot
                                            ? 'bg-chili-soft text-chili-ink'
                                            : 'bg-mustard-soft text-mustard-ink';
                                    @endphp
                                    <span class="px-2 py-0.5 rounded {{ $tagClass }} text-[11px] font-semibold leading-tight">
                                        {{ $tagLabel }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach

            <!-- Empty State jika hasil filter tidak menemukan menu -->
            <div id="menu-empty-state" class="hidden flex-col items-center justify-center py-12 px-4 text-center">
                <p class="text-[13px] text-ink-muted mb-3">
                    Tidak ada menu dengan tag tersebut pada stan ini.
                </p>
                <button type="button"
                        id="reset-menu-filter"
                        class="px-4 py-2 rounded-control bg-paper-card border border-paper-line text-ink text-[12.5px] font-semibold hover:border-paper-strong transition-colors">
                    Tampilkan Semua Menu
                </button>
            </div>

            <!-- Empty State jika stan memang belum punya menu -->
            <div class="{{ $stand->menus->isEmpty() ? 'flex' : 'hidden' }} flex-col items-center justify-center py-14 px-gutter text-center" id="empty-state">
                <div class="w-12 h-12 rounded-full bg-paper-muted border border-paper-line flex items-center justify-center text-ink-subtle mb-3">
                    <span class="material-symbols-outlined text-[24px]">ramen_dining</span>
                </div>
                <p class="font-display text-[18px] font-bold text-ink">Menu belum tersedia</p>
                <p class="text-[12.5px] text-ink-muted mt-1 max-w-xs">
                    Belum ada daftar menu untuk {{ $stand->nama_stan }} saat ini.
                </p>
            </div>
        </section>

        <!-- Catatan Kaki -->
        <footer class="px-gutter mt-8">
            <div class="pt-4 border-t border-dashed border-paper-line text-center">
                <p class="text-[11.5px] text-ink-subtle">
                    Harga &amp; stok mengikuti kondisi stan hari ini. Konfirmasi langsung ke penjual bila perlu.
                </p>
            </div>
        </footer>
    </div>
</main>

<!-- Modal Detail Menu (Bottom Sheet di Mobile) -->
<div id="menu-modal"
     class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-ink/50 backdrop-blur-[2px] transition-opacity duration-200"
     onclick="closeMenuModal()">
    <div class="bg-paper-card border border-b-0 sm:border-b border-paper-line w-full sm:max-w-[440px] rounded-t-2xl sm:rounded-2xl overflow-hidden shadow-modal pb-safe sm:pb-0"
         onclick="event.stopPropagation()">
        <div class="relative w-full h-60 bg-paper-muted">
            <img id="modal-foto" src="" alt="Preview Menu" class="w-full h-full object-cover">
            <button type="button"
                    onclick="closeMenuModal()"
                    aria-label="Tutup detail"
                    class="absolute top-3 right-3 w-9 h-9 rounded-full bg-paper-card/95 border border-paper-line text-ink flex items-center justify-center hover:bg-paper-muted transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="p-5 sm:p-6">
            <div class="flex items-center justify-between gap-2 mb-1.5">
                <span id="modal-kategori" class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle truncate">
                    Kategori
                </span>
                <span id="modal-harga" class="text-[19px] font-bold text-chili tabular-nums shrink-0 whitespace-nowrap">
                    Rp 0
                </span>
            </div>

            <h3 id="modal-nama" class="font-display text-[22px] font-bold text-ink leading-snug">
                Nama Menu
            </h3>

            <div id="modal-tags" class="hidden flex-wrap items-center gap-1.5 mt-2.5"></div>

            <div id="modal-deskripsi-wrap" class="border-t border-dashed border-paper-line pt-3.5 mt-4">
                <span class="block text-[12px] font-semibold text-ink-subtle mb-1">
                    Keterangan
                </span>
                <p id="modal-deskripsi" class="text-[13.5px] text-ink-muted leading-relaxed"></p>
            </div>

            <div class="mt-5">
                <button type="button"
                        onclick="closeMenuModal()"
                        class="w-full py-2.5 rounded-control bg-paper-muted border border-paper-line text-ink text-[13px] font-semibold hover:bg-paper-line/50 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Modal Detail Menu
    window.openMenuModal = function (el) {
        const modal = document.getElementById('menu-modal');
        if (!modal || !el) return;

        const nama = el.getAttribute('data-nama') || 'Nama Menu';
        const foto = el.getAttribute('data-foto') || '';
        const deskripsi = (el.getAttribute('data-deskripsi') || '').trim();
        const tagsRaw = el.getAttribute('data-tags-label') || '';

        const modalFoto = document.getElementById('modal-foto');
        modalFoto.src = foto;
        modalFoto.alt = nama;

        document.getElementById('modal-nama').textContent = nama;
        document.getElementById('modal-kategori').textContent = el.getAttribute('data-kategori-label') || 'Menu';
        document.getElementById('modal-harga').textContent = el.getAttribute('data-harga') || 'Rp 0';

        // Render seluruh tag tambahan menu di modal
        const tagsContainer = document.getElementById('modal-tags');
        tagsContainer.innerHTML = '';
        const tags = tagsRaw.split('|').map((t) => t.trim()).filter(Boolean);
        if (tags.length > 0) {
            tags.forEach((tag) => {
                const lower = tag.toLowerCase();
                const isSpicyOrHot = lower.includes('pedas') || lower.includes('panas');
                const isSemantic = lower.includes('dingin') || lower.includes('hangat') || lower.includes('manis') || lower.includes('rp');
                const badge = document.createElement('span');
                badge.textContent = tag;
                badge.className = isSpicyOrHot
                    ? 'px-2 py-0.5 rounded bg-chili-soft text-chili-ink text-[11px] font-semibold'
                    : (isSemantic
                        ? 'px-2 py-0.5 rounded bg-mustard-soft text-mustard-ink text-[11px] font-semibold'
                        : 'px-2 py-0.5 rounded bg-paper-muted text-ink-muted text-[11px] font-medium');
                tagsContainer.appendChild(badge);
            });
            tagsContainer.classList.remove('hidden');
            tagsContainer.classList.add('flex');
        } else {
            tagsContainer.classList.add('hidden');
            tagsContainer.classList.remove('flex');
        }

        // Sembunyikan blok keterangan bila deskripsi kosong
        const deskripsiWrap = document.getElementById('modal-deskripsi-wrap');
        const deskripsiEl = document.getElementById('modal-deskripsi');
        if (deskripsi !== '') {
            deskripsiEl.textContent = deskripsi;
            deskripsiWrap.classList.remove('hidden');
        } else {
            deskripsiEl.textContent = '';
            deskripsiWrap.classList.add('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    window.closeMenuModal = function () {
        const modal = document.getElementById('menu-modal');
        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            window.closeMenuModal();
        }
    });

    // Logika Filter Tag Dinamis Menu Stan
    (function () {
        const filterBar = document.getElementById('menu-filter-bar');
        const filterChips = document.querySelectorAll('.menu-filter-chip');
        const menuCards = document.querySelectorAll('#menu-container .menu-card');
        const menuCounter = document.getElementById('menu-counter');
        const emptyState = document.getElementById('menu-empty-state');
        const resetBtn = document.getElementById('reset-menu-filter');

        const initialFilter = filterBar?.getAttribute('data-initial-filter') || 'all';
        const availableKeys = Array.from(filterChips).map((chip) => chip.getAttribute('data-filter'));
        let activeFilter = availableKeys.includes(initialFilter) ? initialFilter : 'all';

        function setActiveChip(selectedFilter) {
            filterChips.forEach((chip) => {
                const isActive = chip.getAttribute('data-filter') === selectedFilter;
                chip.classList.toggle('bg-mustard', isActive);
                chip.classList.toggle('text-ink', isActive);
                chip.classList.toggle('border-mustard', isActive);
                chip.classList.toggle('font-semibold', isActive);
                chip.classList.toggle('bg-paper-card', !isActive);
                chip.classList.toggle('text-ink-muted', !isActive);
                chip.classList.toggle('border-paper-line', !isActive);
                chip.classList.toggle('font-medium', !isActive);
                chip.classList.toggle('hover:border-paper-strong', !isActive);
                chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        function applyMenuFilter() {
            let visibleCount = 0;

            menuCards.forEach((card) => {
                const rawTags = card.getAttribute('data-tags') || '';
                const cardTags = rawTags.split('|').filter(Boolean);
                const isMatch = activeFilter === 'all' || cardTags.includes(activeFilter);

                card.classList.toggle('hidden', !isMatch);
                card.classList.toggle('flex', isMatch);
                if (isMatch) visibleCount++;
            });

            if (menuCounter) {
                menuCounter.textContent = `${visibleCount} menu`;
            }

            if (emptyState && menuCards.length > 0) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
                emptyState.classList.toggle('flex', visibleCount === 0);
            }

            setActiveChip(activeFilter);
        }

        filterChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                activeFilter = chip.getAttribute('data-filter') || 'all';
                applyMenuFilter();
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                activeFilter = 'all';
                applyMenuFilter();
            });
        }

        applyMenuFilter();
    })();
</script>
@endsection