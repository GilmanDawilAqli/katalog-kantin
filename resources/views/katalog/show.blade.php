@extends('layouts.app')

@section('title', $stand->nama_stan . ' - Katalog Kantin')

@section('content')
<header class="fixed top-0 w-full z-40 pt-safe bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-14 px-gutter flex items-center justify-between max-w-[720px] mx-auto">
        <a aria-label="Kembali" class="w-11 h-11 -ml-space-xs flex items-center justify-center rounded-full text-on-surface active:bg-surface-container-high transition-colors" href="{{ route('katalog.index') }}">
            <span class="material-symbols-outlined text-[24px]">arrow_back_ios_new</span>
        </a>
        <h1 class="font-headline-sm text-headline-sm text-on-surface truncate flex-1 text-center px-space-xs">{{ $stand->nama_stan }}</h1>
        <div aria-hidden="true" class="w-11 h-11 shrink-0"></div>
    </div>
</header>

<main class="flex-1 flex flex-col relative w-full max-w-[720px] mx-auto pt-14 pb-safe bg-surface min-h-screen">
    <div class="flex flex-col w-full pb-10">
        <!-- Vendor Header Information Card -->
        <section class="px-gutter pt-space-md">
            <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
                <div class="flex items-start justify-between gap-space-sm mb-space-xs">
                    <div class="flex-1 min-w-0">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-primary font-label-md text-label-md mb-1.5">
                            <span class="material-symbols-outlined text-[14px]">verified</span>
                            Mitra Resmi Kampus
                        </span>
                        <h2 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface truncate">
                            {{ $stand->nama_stan }}
                        </h2>
                    </div>
                </div>
   
                <!-- Tombol Chat Penjual (Hanya tampil jika stan memiliki nomor WA) -->
                @if ($stand->whatsapp_url)
                    <div class="mt-3 pt-3 border-t border-surface-container flex items-center justify-between gap-3">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">
                            Ingin cek ketersediaan menu?
                        </span>
                        <a href="{{ $stand->whatsapp_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-primary-fixed text-on-primary-fixed hover:bg-primary hover:text-on-primary font-label-lg text-label-lg transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>Chat Penjual</span>
                        </a>
                    </div>
                @endif

                <div class="mt-space-md pt-space-sm flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-lg">
                    <div class="flex items-center gap-1.5 min-w-0 pr-2">
                        <span class="material-symbols-outlined text-[16px] text-tertiary shrink-0">restaurant</span>
                        <span class="truncate">{{ $stand->deskripsi }}</span>
                    </div>
                    <span class="text-primary font-medium shrink-0">Buka Katalog</span>
                </div>
            </div>
        </section>

        <!-- Filter Rail -->
        <div class="flex items-center gap-2 overflow-x-auto px-gutter no-scrollbar py-1">
            <button class="filter-chip shrink-0 px-4 py-2 rounded-full font-label-lg text-label-lg bg-primary text-on-primary shadow-sm transition-all" onclick="filterCatalog(this, 'all')" type="button">
                Semua
            </button>
            @foreach (config('kantin.menu_kategori', []) as $katFilter)
                <button class="filter-chip shrink-0 px-4 py-2 rounded-full font-label-lg text-label-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" onclick="filterCatalog(this, '{{ \Illuminate\Support\Str::slug($katFilter) }}')" type="button">
                    {{ $katFilter }}
                </button>
            @endforeach
        </div>

        <!-- Catalog Menu List Section -->
        <section aria-label="Daftar Menu" class="px-gutter mt-space-lg flex flex-col gap-space-md" id="menu-container">
            @foreach ($stand->menus as $menu)
               @php
                    $fotoUrl = $menu->foto_url;
                    $deskripsiMenu = $menu->deskripsi ?: 'Tidak ada deskripsi tambahan untuk menu ini.';
                    $hargaFormatted = 'Rp ' . number_format($menu->harga, 0, ',', '.');
                    $kategoriList = array_filter(array_map('trim', explode(',', $menu->kategori)));
                    $kategoriSlugs = collect($kategoriList)->map(fn($k) => \Illuminate\Support\Str::slug($k))->implode(' ');
                @endphp

                <article onclick="openMenuModal(this)"
                        role="button"
                        tabindex="0"
                        data-category="{{ $kategoriSlugs }}"
                        data-nama="{{ $menu->nama_menu }}"
                        data-kategori-label="{{ $menu->kategori }}"
                        data-deskripsi="{{ $deskripsiMenu }}"
                        data-harga="{{ $hargaFormatted }}"
                        data-foto="{{ $fotoUrl }}"
                        class="menu-card group bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-[0_6px_16px_rgba(13,120,87,0.08)] active:scale-[0.99] transition-all cursor-pointer flex items-center gap-space-md">
                    
                    <div class="w-24 h-24 shrink-0 rounded-lg overflow-hidden bg-surface-container-high">
                        <img alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="{{ $fotoUrl }}">
                    </div>
                    
                    <div class="flex flex-col justify-between flex-1 min-w-0 h-24 py-0.5">
                        <div>
                            <div class="flex items-center justify-between gap-1.5 mb-1">
                                <div class="flex flex-wrap items-center gap-1 min-w-0">
                                    @foreach ($kategoriList as $katBadge)
                                        <span class="inline-block px-2 py-0.5 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm">
                                            {{ $katBadge }}
                                        </span>
                                    @endforeach
                                    @foreach ($menu->tags as $mTag)
                                        <span class="inline-block px-2 py-0.5 rounded-full {{ str_contains(strtolower($mTag), 'pedas') || str_contains(strtolower($mTag), 'panas') ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-surface-container text-on-surface-variant' }} font-label-sm text-label-sm">
                                            {{ $mTag }}
                                        </span>
                                    @endforeach
                                </div>
                                <span class="text-[11px] text-outline flex items-center gap-0.5 shrink-0">
                                    <span>Detail</span>
                                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                                </span>
                            </div>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface truncate group-hover:text-primary transition-colors">
                                {{ $menu->nama_menu }}
                            </h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant truncate">
                                {{ $deskripsiMenu }}
                            </p>
                        </div>
                        <div class="mt-auto">
                            <span class="font-price-display text-price-display text-primary-container">
                                {{ $hargaFormatted }}
                            </span>
                        </div>
                    </div>
                </article>
            @endforeach

            <!-- kategori kosong -->
            <div class="{{ $stand->menus->isEmpty() ? 'flex' : 'hidden' }} flex-col items-center justify-center py-space-3xl px-gutter text-center" id="empty-state">
                <div class="w-14 h-14 rounded-full bg-surface-container-high flex items-center justify-center text-outline mb-space-sm">
                    <span class="material-symbols-outlined text-[28px]">ramen_dining</span>
                </div>
                <p class="font-title-md text-title-md text-on-surface">Menu Belum Tersedia</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-2xs max-w-xs">
                    Belum ada pilihan menu dalam kategori ini untuk {{ $stand->nama_stan }} saat ini.
                </p>
            </div>
        </section>

        <!-- Footnote -->
        <footer class="px-gutter mt-space-xl text-center">
            <div class="inline-flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm bg-surface-container px-3.5 py-2 rounded-full">
                <span class="material-symbols-outlined text-[15px] shrink-0">info</span>
                <span>Daftar harga dapat berubah sewaktu-waktu sesuai ketentuan kantin</span>
            </div>
        </footer>
    </div>
</main>

<!-- Modal / Pop-Up Overview Menu -->
<div id="menu-modal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-on-surface/50 backdrop-blur-xs transition-opacity duration-200" onclick="closeMenuModal()">
    <div class="bg-surface-container-lowest w-full max-w-[440px] rounded-t-2xl sm:rounded-2xl overflow-hidden shadow-2xl transform transition-all" onclick="event.stopPropagation()">
        <!-- Gambar Produk -->
        <div class="relative w-full h-60 bg-surface-container-high">
            <img id="modal-foto" src="" alt="Preview Menu" class="w-full h-full object-cover">
            <button type="button" onclick="closeMenuModal()" aria-label="Tutup detail" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-on-surface flex items-center justify-center shadow-md hover:bg-surface-container-lowest transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Konten Detail Lengkap -->
        <div class="p-space-xl">
            <div class="flex items-center justify-between gap-2 mb-2">
                <span id="modal-kategori" class="inline-block px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-md text-label-md">
                    Kategori
                </span>
                <span id="modal-harga" class="font-headline-md text-headline-md text-primary-container font-bold">
                    Rp 0
                </span>
            </div>

            <h3 id="modal-nama" class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface mb-2">
                Nama Menu
            </h3>

            <div class="border-t border-surface-container-high pt-3 mt-3">
                <span class="block font-label-sm text-label-sm text-outline uppercase tracking-wider mb-1">
                    Deskripsi & Komposisi Menu
                </span>
                <p id="modal-deskripsi" class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
                    Deskripsi lengkap menu akan tampil di sini.
                </p>
            </div>

            <div class="mt-6">
                <button type="button" onclick="closeMenuModal()" class="w-full py-3 rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Fungsi Filter Kategori
    function filterCatalog(activeBtn, targetCategory) {
        const chips = document.querySelectorAll('.filter-chip');
        chips.forEach(chip => {
            chip.className = 'filter-chip shrink-0 px-4 py-2 rounded-full font-label-lg text-label-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors';
        });
        
        activeBtn.className = 'filter-chip shrink-0 px-4 py-2 rounded-full font-label-lg text-label-lg bg-primary text-on-primary shadow-sm transition-all';

        const cards = document.querySelectorAll('.menu-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const categoryArray = cardCategory.split(' ');
            if (targetCategory === 'all' || categoryArray.includes(targetCategory)) {
                card.classList.remove('hidden');
                card.classList.add('flex');
                visibleCount++;
            } else {
                card.classList.add('hidden');
                card.classList.remove('flex');
            }
        });

        const emptyState = document.getElementById('empty-state');
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
            emptyState.classList.add('flex');
        } else {
            emptyState.classList.add('hidden');
            emptyState.classList.remove('flex');
        }
    }

    // 2. Fungsi Modal Overview Menu
    const modal = document.getElementById('menu-modal');

    function openMenuModal(cardElement) {
        document.getElementById('modal-nama').textContent = cardElement.getAttribute('data-nama');
        document.getElementById('modal-kategori').textContent = cardElement.getAttribute('data-kategori-label');
        document.getElementById('modal-harga').textContent = cardElement.getAttribute('data-harga');
        document.getElementById('modal-deskripsi').textContent = cardElement.getAttribute('data-deskripsi');
        document.getElementById('modal-foto').src = cardElement.getAttribute('data-foto');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden'; // Mengunci scroll layar belakang
    }

    function closeMenuModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = ''; // Mengembalikan scroll layar belakang
    }

    // Tutup modal dengan tombol ESC di keyboard
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeMenuModal();
        }
    });
</script>
@endsection