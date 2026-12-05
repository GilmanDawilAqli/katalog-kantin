@extends('layouts.app')

@section('title', isset($menu) ? 'Edit Menu - ' . $menu->nama_menu : 'Tambah Menu Baru')

@section('content')
<header class="sticky top-0 z-40 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-14 px-gutter flex items-center gap-3 max-w-[640px] mx-auto">
        <a href="{{ route('admin.menus.index', $stand->id) }}" class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-[22px]">arrow_back_ios_new</span>
        </a>
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface truncate">
                {{ isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru' }}
            </h1>
            <p class="font-label-sm text-label-sm text-primary truncate">{{ $stand->nama_stan }}</p>
        </div>
    </div>
</header>

<main class="flex-1 w-full max-w-[640px] mx-auto px-gutter py-6 bg-surface">
    <form id="menu-form"
          action="{{ isset($menu) ? route('admin.menus.update', $menu->id) : route('admin.menus.store', $stand->id) }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-xs flex flex-col gap-4">
        @csrf
        @if (isset($menu))
            @method('PUT')
        @endif

        <!-- Upload Foto Makanan/Minuman -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-2">Foto Produk Menu</label>
            <div class="flex items-center gap-4">
                <img id="preview-img" 
                     src="{{ isset($menu) ? $menu->foto_url : 'https://placehold.co/200x200/e7f0eb/005d42?text=Foto+Menu' }}" 
                     alt="Preview" 
                     class="w-24 h-24 rounded-xl object-cover bg-surface-container shrink-0">
                <div class="flex-1 min-w-0">
                    <input type="file" name="foto_menu" accept="image/*" onchange="previewImage(event)"
                           class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary-fixed file:text-on-primary-fixed hover:file:opacity-90 cursor-pointer">
                    <p class="font-label-sm text-label-sm text-outline mt-1.5">
                        Format JPG, PNG, atau WEBP (Maks. 5MB). {{ isset($menu) ? 'Biarkan kosong jika tidak ingin mengganti foto.' : '' }}
                    </p>
                    @error('foto_menu') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Nama Menu & Harga -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">Nama Menu</label>
                <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" required
                       placeholder="Contoh: Es Teh Manis / Seblak"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all">
                @error('nama_menu') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $menu->harga ?? '') }}" required min="0" step="500"
                       placeholder="Contoh: 5000"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all">
                @error('harga') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- 1. KATEGORI UTAMA (MULTI-PILIHAN DARI config/kantin.php) -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">
                Kategori Utama (Acuan Filter) <span class="font-normal text-outline text-xs">(Wajib minimal 1, bisa pilih lebih dari 1)</span>
            </label>

            <input type="hidden" name="kategori" id="kategori-hidden" value="{{ old('kategori', $menu->kategori ?? 'Makanan Berat') }}" required>

            <div class="w-full min-h-[46px] px-3 py-2 rounded-xl bg-surface-container-low focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary/30 flex flex-wrap items-center gap-1.5 transition-all cursor-text" onclick="document.getElementById('kategori-input').focus()">
                <div id="kategori-chips" class="flex flex-wrap items-center gap-1.5"></div>
                <input type="text" id="kategori-input" 
                       placeholder="Pilih di bawah atau ketik lalu Enter..." 
                       class="flex-1 min-w-[160px] bg-transparent text-on-surface font-body-md outline-none py-0.5">
            </div>
            @error('kategori') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror

            <!-- Pilihan Kategori Utama dari config/kantin.php -->
            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                <span class="font-label-sm text-label-sm text-outline font-semibold mr-1">Pilihan Kategori:</span>
                @foreach (config('kantin.menu_kategori', []) as $katItem)
                    <button type="button" onclick="kategoriManager.add('{{ $katItem }}')" class="px-2.5 py-1 rounded-full bg-surface-container hover:bg-primary-fixed text-on-surface-variant hover:text-on-primary-fixed font-label-sm text-label-sm transition-colors">
                        + {{ $katItem }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- 2. TAG TAMBAHAN MENU (MULTI-PILIHAN DARI config/kantin.php) -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">
                Tag Tambahan Menu <span class="font-normal text-outline text-xs">(Opsional, bisa pilih lebih dari 1)</span>
            </label>

            <input type="hidden" name="label_tag" id="menu-tag-hidden" value="{{ old('label_tag', $menu->label_tag ?? '') }}">

            <div class="w-full min-h-[46px] px-3 py-2 rounded-xl bg-surface-container-low focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary/30 flex flex-wrap items-center gap-1.5 transition-all cursor-text" onclick="document.getElementById('menu-tag-input').focus()">
                <div id="menu-tag-chips" class="flex flex-wrap items-center gap-1.5"></div>
                <input type="text" id="menu-tag-input" 
                       placeholder="Pilih tag di bawah atau ketik lalu Enter..." 
                       class="flex-1 min-w-[160px] bg-transparent text-on-surface font-body-md outline-none py-0.5">
            </div>
            @error('label_tag') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror

            <!-- Rekomendasi Tag Utama -->
            <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                <span class="font-label-sm text-label-sm text-outline font-semibold mr-1">Tag Utama:</span>
                @foreach (config('kantin.menu_tags.utama', []) as $tagUtama)
                    <button type="button" onclick="tagManager.add('{{ $tagUtama }}')" class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed hover:opacity-85 font-label-sm text-label-sm transition-opacity">
                        + {{ $tagUtama }}
                    </button>
                @endforeach
            </div>

            <!-- Rekomendasi Tag Lanjutan -->
            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                <span class="font-label-sm text-label-sm text-outline font-semibold mr-1">Tag Lanjutan:</span>
                @foreach (config('kantin.menu_tags.lanjutan', []) as $tagLanjutan)
                    <button type="button" onclick="tagManager.add('{{ $tagLanjutan }}')" class="px-2.5 py-1 rounded-full bg-surface-container hover:bg-primary-fixed text-on-surface-variant hover:text-on-primary-fixed font-label-sm text-label-sm transition-colors">
                        + {{ $tagLanjutan }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Deskripsi Menu -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">Deskripsi & Komposisi (Untuk Pop-up Overview)</label>
            <textarea name="deskripsi" rows="3" placeholder="Jelaskan bahan utama, topping, atau pilihan penyajian..."
                      class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center gap-3 mt-4 pt-4 border-t border-surface-container">
            <a href="{{ route('admin.menus.index', $stand->id) }}" class="flex-1 py-3 rounded-xl bg-surface-container text-on-surface text-center font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
                Batal
            </a>
            <button type="submit" class="flex-1 py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                {{ isset($menu) ? 'Simpan Perubahan' : 'Simpan Menu' }}
            </button>
        </div>
    </form>
</main>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('preview-img').src = reader.result;
        };
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }

    // Fungsi Reusable untuk Mengelola Multi-Chip Input
    function createChipManager(hiddenId, inputId, chipsId, isSecondaryStyle = false) {
        const hiddenInput = document.getElementById(hiddenId);
        const textInput = document.getElementById(inputId);
        const chipsContainer = document.getElementById(chipsId);

        let items = hiddenInput.value
            .split(',')
            .map(t => t.trim())
            .filter(t => t.length > 0);

        function render() {
            chipsContainer.innerHTML = '';
            items.forEach((item, index) => {
                let badgeClass = 'bg-primary text-on-primary';
                if (isSecondaryStyle) {
                    const lower = item.toLowerCase();
                    badgeClass = (lower.includes('pedas') || lower.includes('panas'))
                        ? 'bg-secondary text-on-secondary'
                        : 'bg-tertiary text-on-tertiary';
                }

                const chip = document.createElement('span');
                chip.className = `inline-flex items-center gap-1 px-2.5 py-1 rounded-full ${badgeClass} font-label-sm text-label-sm shadow-2xs`;
                chip.innerHTML = `
                    <span>${item}</span>
                    <button type="button" class="opacity-80 hover:opacity-100 focus:outline-none leading-none font-bold ml-0.5">&times;</button>
                `;
                chip.querySelector('button').addEventListener('click', () => {
                    items.splice(index, 1);
                    render();
                });
                chipsContainer.appendChild(chip);
            });
            hiddenInput.value = items.join(', ');
        }

        function add(rawText) {
            const clean = rawText.replace(/,/g, '').trim();
            if (clean && !items.some(t => t.toLowerCase() === clean.toLowerCase())) {
                items.push(clean);
                render();
            }
            textInput.value = '';
        }

        textInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                add(textInput.value);
            } else if (e.key === 'Backspace' && textInput.value === '' && items.length > 0) {
                items.pop();
                render();
            }
        });

        render();
        return { add, flush: () => { if (textInput.value.trim() !== '') add(textInput.value); } };
    }

    const kategoriManager = createChipManager('kategori-hidden', 'kategori-input', 'kategori-chips', false);
    const tagManager = createChipManager('menu-tag-hidden', 'menu-tag-input', 'menu-tag-chips', true);

    document.getElementById('menu-form').addEventListener('submit', function () {
        kategoriManager.flush();
        tagManager.flush();
    });
</script>
@endsection