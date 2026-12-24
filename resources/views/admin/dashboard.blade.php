@extends('layouts.app')

@section('title', 'Panel Admin — SIMENKA')

@section('content')
@php
    $waAktifCount =$stands->filter(fn ($s) => !empty($s->whatsapp_url))->count();
@endphp

<!-- Header Admin -->
<header class="sticky top-0 z-40 bg-paper-card/95 backdrop-blur-md border-b border-paper-line pt-safe">
    <div class="h-14 px-gutter flex items-center justify-between gap-2 max-w-5xl mx-auto">
        <div class="flex items-center gap-2 min-w-0">
            <span class="w-2 h-2 rounded-full bg-chili shrink-0" aria-hidden="true"></span>
            <h1 class="font-display text-[19px] font-bold tracking-tight text-ink leading-none">SIMENKA</h1>
            <span class="text-paper-strong text-xs select-none" aria-hidden="true">/</span>
            <span class="text-xs font-medium text-ink-subtle truncate">
                <span class="sm:hidden">Admin</span>
                <span class="hidden sm:inline">Panel Admin</span>
            </span>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('katalog.index') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1.5 rounded-control bg-paper-card border border-paper-line text-ink-muted hover:text-ink hover:border-paper-strong text-[12px] font-medium transition-colors">
                <span>Katalog</span>
                <span class="material-symbols-outlined text-[15px]">north_east</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        aria-label="Keluar"
                        title="Keluar"
                        class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1.5 rounded-control border border-chili/30 text-chili hover:bg-chili-soft text-[12px] font-semibold transition-colors">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>

<main class="flex-1 w-full max-w-5xl mx-auto px-gutter py-5 sm:py-7 bg-paper">
    @if (session('success'))
        <div class="mb-5 px-4 py-3 rounded-control bg-daun-soft border border-daun/25 text-daun-ink text-[13px] font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] shrink-0">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Ringkasan Statistik -->
    <section class="grid grid-cols-3 gap-2.5 sm:gap-3.5 mb-6">
        <div class="bg-paper-card border border-paper-line rounded-card p-3.5 sm:p-4">
            <span class="block text-[11px] font-semibold uppercase tracking-[0.05em] text-ink-subtle truncate">Total Stan</span>
            <p class="font-display text-[26px] sm:text-[30px] font-bold text-ink tabular-nums leading-tight mt-1">
                {{ $stands->count() }}
            </p>
        </div>
        <div class="bg-paper-card border border-paper-line rounded-card p-3.5 sm:p-4">
            <span class="block text-[11px] font-semibold uppercase tracking-[0.05em] text-ink-subtle truncate">Total Menu</span>
            <p class="font-display text-[26px] sm:text-[30px] font-bold text-chili tabular-nums leading-tight mt-1">
                {{ $totalMenus }}
            </p>
        </div>
        <div class="bg-paper-card border border-paper-line rounded-card p-3.5 sm:p-4">
            <span class="block text-[11px] font-semibold uppercase tracking-[0.05em] text-ink-subtle truncate">WA Aktif</span>
            <p class="font-display text-[26px] sm:text-[30px] font-bold text-daun tabular-nums leading-tight mt-1">
                {{ $waAktifCount }}
            </p>
        </div>
    </section>

    <!-- Header Seksi Daftar Stan & Tombol Tambah -->
    <div class="flex items-end justify-between gap-3 pb-3 mb-4 border-b border-dashed border-paper-line">
        <div class="min-w-0">
            <h2 class="font-display text-[20px] font-bold text-ink tracking-tight leading-snug">Daftar Stan</h2>
            <p class="text-[12.5px] text-ink-muted mt-0.5">Kantin Lantai 1 · Pilih stan untuk mengelola menunya.</p>
        </div>
        <a href="{{ route('admin.stands.create') }}"
           class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-control bg-chili hover:bg-chili-dark text-paper-card text-[13px] font-semibold transition-colors shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Stan</span>
        </a>
    </div>

    @if ($stands->isEmpty())
        <div class="bg-paper-card border border-paper-line rounded-card p-10 text-center">
            <div class="w-12 h-12 mx-auto rounded-full bg-paper-muted border border-paper-line flex items-center justify-center text-ink-subtle mb-3">
                <span class="material-symbols-outlined text-[24px]">storefront</span>
            </div>
            <p class="font-display text-[18px] font-bold text-ink">Belum ada data stan</p>
            <p class="text-[12.5px] text-ink-muted mt-1 max-w-xs mx-auto">
                Klik tombol "Tambah Stan" di kanan atas untuk mulai mengisi daftar kantin lantai 1.
            </p>
        </div>
    @else
        <!-- Tabel Desktop -->
        <div class="hidden md:block bg-paper-card border border-paper-line rounded-card overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-paper-muted border-b border-paper-line text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle">
                        <th class="py-3 pl-4 pr-3">Stan</th>
                        <th class="py-3 px-3">Tag</th>
                        <th class="py-3 px-3 whitespace-nowrap">WhatsApp</th>
                        <th class="py-3 px-3 text-right whitespace-nowrap">Menu</th>
                        <th class="py-3 pl-3 pr-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stands as $stand)
                        @php
                            $hasWa = !empty($stand->whatsapp_url);
                        @endphp
                        <tr class="border-b border-dashed border-paper-line last:border-b-0 hover:bg-paper/60 transition-colors">
                            <td class="py-3.5 pl-4 pr-3 max-w-[300px]">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $stand->foto_url }}"
                                         alt="{{ $stand->nama_stan }}"
                                         class="w-12 h-12 rounded-media object-cover bg-paper-muted border border-paper-line shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-display text-[15px] font-bold text-ink leading-snug truncate">
                                            {{ $stand->nama_stan }}
                                        </p>
                                        @if (trim((string) $stand->deskripsi) !== '')
                                            <p class="text-[12.5px] text-ink-muted truncate mt-0.5">
                                                {{ $stand->deskripsi }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @foreach ($stand->tags as $tag)
                                        <span class="px-2 py-0.5 rounded bg-paper-muted text-ink-muted text-[11px] font-medium whitespace-nowrap">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @if ($hasWa)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-daun-soft text-daun-ink text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-daun" aria-hidden="true"></span>
                                        WA Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-paper-muted text-ink-subtle text-[11px] font-medium">
                                        Tanpa WA
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-right text-[13px] font-medium text-ink-muted tabular-nums whitespace-nowrap">
                                {{ $stand->menus_count }} menu
                            </td>
                            <td class="py-3.5 pl-3 pr-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.menus.index', $stand->id) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink text-[12px] font-semibold transition-colors whitespace-nowrap">
                                        <span class="material-symbols-outlined text-[15px] text-ink-subtle">restaurant_menu</span>
                                        <span>Kelola Menu</span>
                                    </a>
                                    <a href="{{ route('admin.stands.edit', $stand->id) }}"
                                       title="Edit Stan"
                                       aria-label="Edit {{ $stand->nama_stan }}"
                                       class="p-1.5 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink-muted hover:text-ink transition-colors flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                    <form action="{{ route('admin.stands.destroy', $stand->id) }}"
                                          method="POST"
                                          data-confirm="Hapus {{ $stand->nama_stan }} beserta seluruh menunya?"
                                          onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus Stan"
                                                aria-label="Hapus {{ $stand->nama_stan }}"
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
            @foreach ($stands as $stand)
                @php
                    $hasWa = !empty($stand->whatsapp_url);
                @endphp
                <div class="bg-paper-card border border-paper-line rounded-card p-3.5">
                    <div class="flex items-start gap-3 min-w-0">
                        <img src="{{ $stand->foto_url }}"
                             alt="{{ $stand->nama_stan }}"
                             class="w-16 h-16 rounded-media object-cover bg-paper-muted border border-paper-line shrink-0">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-display text-[16px] font-bold text-ink leading-snug line-clamp-2">
                                {{ $stand->nama_stan }}
                            </h3>
                            @if (trim((string) $stand->deskripsi) !== '')
                                <p class="text-[12.5px] text-ink-muted leading-snug line-clamp-2 mt-0.5">
                                    {{ $stand->deskripsi }}
                                </p>
                            @endif
                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                @foreach ($stand->tags as $tag)
                                    <span class="px-2 py-0.5 rounded bg-paper-muted text-ink-muted text-[11px] font-medium">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                                @if ($hasWa)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-daun-soft text-daun-ink text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-daun" aria-hidden="true"></span>
                                        WA Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-paper-muted text-ink-subtle text-[11px] font-medium">
                                        Tanpa WA
                                    </span>
                                @endif
                                <span class="text-[11.5px] font-medium text-ink-subtle tabular-nums">
                                    {{ $stand->menus_count }} menu
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-t border-dashed border-paper-line flex items-center gap-2">
                        <a href="{{ route('admin.menus.index', $stand->id) }}"
                           class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink text-[12.5px] font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[16px] text-ink-subtle">restaurant_menu</span>
                            <span>Kelola Menu</span>
                        </a>
                        <a href="{{ route('admin.stands.edit', $stand->id) }}"
                           title="Edit Stan"
                           aria-label="Edit {{ $stand->nama_stan }}"
                           class="px-3 py-2 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink-muted hover:text-ink transition-colors inline-flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </a>
                        <form action="{{ route('admin.stands.destroy', $stand->id) }}"
                              method="POST"
                              data-confirm="Hapus {{ $stand->nama_stan }} beserta seluruh menunya?"
                              onsubmit="return confirm(this.dataset.confirm)">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    title="Hapus Stan"
                                    aria-label="Hapus {{ $stand->nama_stan }}"
                                    class="px-3 py-2 rounded-control border border-chili/30 text-chili hover:bg-chili-soft transition-colors inline-flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection