@extends('layouts.app')

@section('title', 'Dashboard Admin - Katalog Kantin')

@section('content')
<header class="sticky top-0 z-40 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-14 px-gutter flex items-center justify-between max-w-[840px] mx-auto">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[24px]">storefront</span>
            <h1 class="font-headline-sm text-headline-sm text-on-surface">Kelola Kantin</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('katalog.index') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                <span>Lihat Web</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-error-container text-on-error-container font-label-md text-label-md hover:opacity-90 transition-opacity flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>

<main class="flex-1 w-full max-w-[840px] mx-auto px-gutter py-6 bg-surface">
    @if (session('success'))
        <div class="mb-5 p-3.5 rounded-xl bg-primary-fixed text-on-primary-fixed font-label-lg text-label-lg flex items-center gap-2 shadow-xs">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-2 gap-3 mb-6">
        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-xs">
            <span class="font-label-sm text-label-sm text-outline uppercase">Total Stan Kantin</span>
            <p class="font-display-lg-mobile text-display-lg-mobile text-primary mt-1">{{ $stands->count() }}</p>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-xs">
            <span class="font-label-sm text-label-sm text-outline uppercase">Total Item Menu</span>
            <p class="font-display-lg-mobile text-display-lg-mobile text-tertiary mt-1">{{ $totalMenus }}</p>
        </div>
    </div>

    <!-- Header Daftar Stan & Tombol Tambah -->
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="font-headline-sm text-headline-sm text-on-surface">Daftar Stan (Kantin Lantai 1)</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Pilih stan untuk menambah atau mengedit daftar menu</p>
        </div>
        <a href="{{ route('admin.stands.create') }}" class="px-4 py-2.5 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Stan</span>
        </a>
    </div>

    <!-- Daftar Kartu Stan -->
    <div class="flex flex-col gap-3">
        @forelse ($stands as $stand)
            <div class="bg-surface-container-lowest rounded-xl p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img src="{{ $stand->foto_url }}" alt="{{ $stand->nama_stan }}" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-surface-container">
                    <div class="min-w-0">
                        <!-- Hanya tampilkan perulangan chip tag (hapus span $stand->label_tag yang lama) -->
                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                            @foreach ($stand->tags as $tag)
                                <span class="px-2 py-0.5 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm">
                                    {{ $tag }}
                                </span>
                            @endforeach
                            <span class="font-label-sm text-label-sm text-outline">
                                • {{ $stand->menus_count }} Menu
                            </span>
                        </div>
                        <h3 class="font-title-md text-title-md text-on-surface truncate">{{ $stand->nama_stan }}</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ $stand->deskripsi }}</p>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center gap-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-surface-container justify-end shrink-0">
                    <a href="{{ route('admin.menus.index', $stand->id) }}" class="px-3 py-2 rounded-lg bg-primary-fixed text-on-primary-fixed font-label-md text-label-md hover:opacity-90 transition-opacity flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">restaurant_menu</span>
                        <span>Kelola Menu</span>
                    </a>
                    <a href="{{ route('admin.stands.edit', $stand->id) }}" class="p-2 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" title="Edit Stan">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </a>
                    <form action="{{ route('admin.stands.destroy', $stand->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $stand->nama_stan }} beserta seluruh menunya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg bg-error-container text-on-error-container hover:opacity-90 transition-opacity" title="Hapus Stan">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-surface-container-lowest rounded-xl p-10 text-center">
                <p class="font-title-md text-title-md text-on-surface">Belum ada data stan</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Klik tombol "Tambah Stan" di atas untuk mulai mengisi data kantin.</p>
            </div>
        @endforelse
    </div>
</main>
@endsection