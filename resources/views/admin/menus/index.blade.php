@extends('layouts.app')

@section('title', 'Kelola Menu - ' . $stand->nama_stan)

@section('content')
<header class="sticky top-0 z-40 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-14 px-gutter flex items-center justify-between max-w-[840px] mx-auto">
        <div class="flex items-center gap-2 min-w-0">
            <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors shrink-0">
                <span class="material-symbols-outlined text-[22px]">arrow_back_ios_new</span>
            </a>
            <h1 class="font-headline-sm text-headline-sm text-on-surface truncate">{{ $stand->nama_stan }}</h1>
        </div>
        <a href="{{ route('admin.menus.create', $stand->id) }}" class="px-3.5 py-2 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors flex items-center gap-1 shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Menu</span>
        </a>
    </div>
</header>

<main class="flex-1 w-full max-w-[840px] mx-auto px-gutter py-6 bg-surface">
    @if (session('success'))
        <div class="mb-5 p-3.5 rounded-xl bg-primary-fixed text-on-primary-fixed font-label-lg text-label-lg flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex flex-col gap-3">
        @forelse ($menus as $menu)
            @php
                $kategoriList = array_filter(array_map('trim', explode(',', $menu->kategori)));
            @endphp

            <div class="bg-surface-container-lowest rounded-xl p-4 shadow-xs flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama_menu }}" class="w-20 h-20 rounded-lg object-cover shrink-0 bg-surface-container">
                    
                    <div class="min-w-0">
                        <!-- Badge Kategori & Tag Tambahan -->
                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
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

                        <!-- Nama Menu -->
                        <h3 class="font-headline-sm text-headline-sm text-on-surface truncate">
                            {{ $menu->nama_menu }}
                        </h3>

                        <!-- Deskripsi Singkat -->
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">
                            {{ $menu->deskripsi ?: 'Tidak ada deskripsi' }}
                        </p>

                        <!-- Harga -->
                        <p class="font-price-display text-price-display text-primary-container mt-1">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <!-- Tombol Edit & Hapus -->
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.menus.edit', $menu->id) }}" class="p-2 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" title="Edit Menu">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </a>
                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg bg-error-container text-on-error-container hover:opacity-90 transition-opacity" title="Hapus Menu">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-surface-container-lowest rounded-xl p-10 text-center">
                <p class="font-title-md text-title-md text-on-surface">Belum ada menu pada stan ini</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Klik tombol "+ Tambah Menu" di pojok kanan atas untuk menambahkan makanan atau minuman.</p>
            </div>
        @endforelse
    </div>
</main>
@endsection