@extends('layouts.app')

@section('title', isset($menu) ? 'Edit Menu — ' . $menu->nama_menu : 'Tambah Menu Baru — SIMENKA')

@section('content')
<header class="sticky top-0 z-40 bg-paper-card/95 backdrop-blur-md border-b border-paper-line pt-safe">
    <div class="h-14 px-gutter flex items-center gap-2 max-w-[640px] mx-auto">
        <a href="{{ route('admin.menus.index', $stand->id) }}"
           aria-label="Kembali ke daftar menu"
           class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-ink hover:bg-paper-muted transition-colors shrink-0">
            <span class="material-symbols-outlined text-[22px]">arrow_back_ios_new</span>
        </a>
        <div class="min-w-0">
            <h1 class="font-display text-[17px] font-bold text-ink truncate leading-tight">
                {{ isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru' }}
            </h1>
            <p class="text-[11.5px] font-medium text-ink-subtle truncate">{{ $stand->nama_stan }}</p>
        </div>
    </div>
</header>

<main class="flex-1 w-full max-w-[640px] mx-auto px-gutter py-5 sm:py-7 bg-paper">
    <form id="menu-form"
          action="{{ isset($menu) ? route('admin.menus.update', $menu->id) : route('admin.menus.store', $stand->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-paper-card border border-paper-line rounded-card p-5 sm:p-6 flex flex-col gap-5">
        @csrf
        @if (isset($menu))
            @method('PUT')
        @endif

        <!-- Upload Foto Makanan/Minuman -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-2">Foto Produk Menu</label>
            <div class="flex items-center gap-4">
                <img id="preview-img"
                     src="{{ isset($menu) ? $menu->foto_url : 'https://placehold.co/200x200/F2EADB/7A7065?text=Foto+Menu' }}"
                     alt="Preview foto menu"
                     class="w-20 h-20 sm:w-24 sm:h-24 rounded-media object-cover bg-paper-muted border border-paper-line shrink-0">
                <div class="flex-1 min-w-0">
                    <input type="file"
                           name="foto_menu"
                           accept="image/*"
                           onchange="previewImage(event)"
                           class="block w-full text-[12px] text-ink-muted file:mr-3 file:py-2 file:px-3.5 file:rounded-control file:border file:border-paper-line file:text-[12px] file:font-semibold file:bg-paper-muted file:text-ink hover:file:bg-paper-line/60 file:transition-colors cursor-pointer">
                    <p class="text-[11.5px] text-ink-subtle mt-1.5 leading-snug">
                        Rasio 1:1 paling pas untuk kartu. JPG, PNG, atau WEBP (maks. 5MB). {{ isset($menu) ? 'Kosongkan jika foto tidak diganti.' : '' }}
                    </p>
                    @error('foto_menu')
                        <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="border-t border-dashed border-paper-line"></div>

        <!-- Nama Menu & Harga -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-medium text-ink mb-1.5" for="nama_menu">Nama Menu</label>
                <input type="text"
                       id="nama_menu"
                       name="nama_menu"
                       value="{{ old('nama_menu', $menu->nama_menu ?? '') }}"
                       required
                       placeholder="Contoh: Es Teh Manis"
                       class="w-full px-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink placeholder:text-ink-subtle outline-none transition-colors">
                @error('nama_menu')
                    <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-[13px] font-medium text-ink mb-1.5" for="harga">Harga</label>
                <div class="relative flex items-center">
                    <span class="absolute left-3.5 text-[13px] font-semibold text-ink-subtle pointer-events-none">Rp</span>
                    <input type="number"
                           id="harga"
                           name="harga"
                           value="{{ old('harga', $menu->harga ?? '') }}"
                           required
                           min="0"
                           step="500"
                           placeholder="5000"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] font-medium text-ink placeholder:text-ink-subtle tabular-nums outline-none transition-colors">
                </div>
                @error('harga')
                    <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <!-- 1. Kategori Utama -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="kategori-input">
                Kategori Utama <span class="font-normal text-ink-subtle text-[12px]">(Wajib minimal 1, acuan filter)</span>
            </label>

            <input type="hidden" name="kategori" id="kategori-hidden" value="{{ old('kategori', $menu->kategori ?? 'Makanan Berat') }}" required>

            <div onclick="document.getElementById('kategori-input').focus()"
                 class="w-full min-h-[46px] px-3 py-2 rounded-control bg-paper-card border border-paper-line focus-within:border-ink flex flex-wrap items-center gap-1.5 transition-colors cursor-text">
                <div id="kategori-chips" class="flex flex-wrap items-center gap-1.5"></div>
                <input type="text"
                       id="kategori-input"
                       placeholder="Pilih di bawah atau ketik lalu Enter..."
                       class="flex-1 min-w-[160px] bg-transparent text-[14px] text-ink placeholder:text-ink-subtle outline-none py-0.5">
            </div>

            <p class="text-[11.5px] text-ink-subtle mt-1.5 leading-snug">
                Pilih jenis menu terlebih dahulu (mis. Minuman atau Makanan Berat). Tag harga seperti &lt; Rp 10.000 otomatis dipisahkan di modal detail.
            </p>

            @error('kategori')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror

            <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                <span class="text-[11.5px] font-medium text-ink-subtle mr-0.5">Pilihan:</span>
                @foreach (config('kantin.menu_kategori', []) as $katItem)
                    <button type="button"
                            onclick="kategoriManager.add({{ \Illuminate\Support\Js::from($katItem) }})"
                            class="px-2.5 py-1 rounded-chip bg-paper-muted border border-paper-line hover:border-paper-strong text-ink-muted hover:text-ink text-[11px] font-medium transition-colors">
                        + {{ $katItem }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- 2. Tag Tambahan Menu -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="menu-tag-input">
                Tag Tambahan Menu <span class="font-normal text-ink-subtle text-[12px]">(Opsional)</span>
            </label>

            <input type="hidden" name="label_tag" id="menu-tag-hidden" value="{{ old('label_tag', $menu->label_tag ?? '') }}">

            <div onclick="document.getElementById('menu-tag-input').focus()"
                 class="w-full min-h-[46px] px-3 py-2 rounded-control bg-paper-card border border-paper-line focus-within:border-ink flex flex-wrap items-center gap-1.5 transition-colors cursor-text">
                <div id="menu-tag-chips" class="flex flex-wrap items-center gap-1.5"></div>
                <input type="text"
                       id="menu-tag-input"
                       placeholder="Pilih tag di bawah atau ketik lalu Enter..."
                       class="flex-1 min-w-[160px] bg-transparent text-[14px] text-ink placeholder:text-ink-subtle outline-none py-0.5">
            </div>

            @error('label_tag')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror

            <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                <span class="text-[11.5px] font-medium text-ink-subtle mr-0.5">Tag Utama:</span>
                @foreach (config('kantin.menu_tags.utama', []) as $tagUtama)
                    <button type="button"
                            onclick="tagManager.add({{ \Illuminate\Support\Js::from($tagUtama) }})"
                            class="px-2.5 py-1 rounded-chip bg-mustard-soft border border-mustard/30 hover:border-mustard text-mustard-ink text-[11px] font-semibold transition-colors">
                        + {{ $tagUtama }}
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                <span class="text-[11.5px] font-medium text-ink-subtle mr-0.5">Tag Lanjutan:</span>
                @foreach (config('kantin.menu_tags.lanjutan', []) as $tagLanjutan)
                    <button type="button"
                            onclick="tagManager.add({{ \Illuminate\Support\Js::from($tagLanjutan) }})"
                            class="px-2.5 py-1 rounded-chip bg-paper-muted border border-paper-line hover:border-paper-strong text-ink-muted hover:text-ink text-[11px] font-medium transition-colors">
                        + {{ $tagLanjutan }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Keterangan Menu -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="deskripsi">
                Keterangan Menu <span class="font-normal text-ink-subtle text-[12px]">(Opsional, tampil di kartu &amp; modal detail)</span>
            </label>
            <textarea id="deskripsi"
                      name="deskripsi"
                      rows="3"
                      placeholder="Jelaskan bahan utama, topping, atau pilihan penyajian..."
                      class="w-full px-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink placeholder:text-ink-subtle outline-none transition-colors leading-relaxed">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center gap-2.5 mt-1 pt-4 border-t border-dashed border-paper-line">
            <a href="{{ route('admin.menus.index', $stand->id) }}"
               class="flex-1 py-2.5 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink text-center text-[13.5px] font-semibold transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="flex-1 py-2.5 rounded-control bg-chili hover:bg-chili-dark text-paper-card text-[13.5px] font-semibold transition-colors">
                {{ isset($menu) ? 'Simpan Perubahan' : 'Simpan Menu' }}
            </button>
        </div>
    </form>
</main>

<script>
    function previewImage(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function () {
            document.getElementById('preview-img').src = reader.result;
        };
        reader.readAsDataURL(file);
    }

    // Pengelola multi-chip aman (memakai textContent agar teks bertanda '<' tidak rusak)
    function createChipManager(hiddenId, inputId, chipsId, isSecondaryStyle) {
        const hiddenInput = document.getElementById(hiddenId);
        const textInput = document.getElementById(inputId);
        const chipsContainer = document.getElementById(chipsId);

        let items = hiddenInput.value
            .split(',')
            .map((t) => t.trim())
            .filter((t) => t.length > 0);

        function getBadgeClass(item) {
            if (!isSecondaryStyle) {
                return 'bg-mustard text-ink border border-mustard font-semibold';
            }
            const lower = item.toLowerCase();
            if (lower.includes('pedas') || lower.includes('panas')) {
                return 'bg-chili-soft text-chili-ink border border-chili/25 font-semibold';
            }
            if (lower.includes('dingin') || lower.includes('hangat') || lower.includes('manis') || lower.includes('rp')) {
                return 'bg-mustard-soft text-mustard-ink border border-mustard/30 font-semibold';
            }
            return 'bg-paper-muted text-ink border border-paper-strong font-medium';
        }

        function render() {
            chipsContainer.innerHTML = '';
            items.forEach((item, index) => {
                const chip = document.createElement('span');
                chip.className = `inline-flex items-center gap-1.5 px-2.5 py-1 rounded-chip text-[11.5px] ${getBadgeClass(item)}`;

                const label = document.createElement('span');
                label.textContent = item;

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.setAttribute('aria-label', 'Hapus ' + item);
                removeBtn.className = 'opacity-70 hover:opacity-100 focus:outline-none leading-none font-bold';
                removeBtn.textContent = '×';
                removeBtn.addEventListener('click', () => {
                    items.splice(index, 1);
                    render();
                });

                chip.appendChild(label);
                chip.appendChild(removeBtn);
                chipsContainer.appendChild(chip);
            });
            hiddenInput.value = items.join(', ');
        }

        function add(rawText) {
            const clean = String(rawText).replace(/,/g, '').trim();
            if (clean && !items.some((t) => t.toLowerCase() === clean.toLowerCase())) {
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
        return {
            add,
            flush: () => {
                if (textInput.value.trim() !== '') add(textInput.value);
            }
        };
    }

    const kategoriManager = createChipManager('kategori-hidden', 'kategori-input', 'kategori-chips', false);
    const tagManager = createChipManager('menu-tag-hidden', 'menu-tag-input', 'menu-tag-chips', true);

    document.getElementById('menu-form').addEventListener('submit', function () {
        kategoriManager.flush();
        tagManager.flush();
    });
</script>
@endsection