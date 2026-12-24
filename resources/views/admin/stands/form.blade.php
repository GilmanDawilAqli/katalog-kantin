@extends('layouts.app')

@section('title', isset($stand) ? 'Edit Stan — ' . $stand->nama_stan : 'Tambah Stan Baru — SIMENKA')

@section('content')
<header class="sticky top-0 z-40 bg-paper-card/95 backdrop-blur-md border-b border-paper-line pt-safe">
    <div class="h-14 px-gutter flex items-center gap-2 max-w-[640px] mx-auto">
        <a href="{{ route('admin.dashboard') }}"
           aria-label="Kembali ke dashboard"
           class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-ink hover:bg-paper-muted transition-colors shrink-0">
            <span class="material-symbols-outlined text-[22px]">arrow_back_ios_new</span>
        </a>
        <div class="min-w-0">
            <h1 class="font-display text-[17px] font-bold text-ink truncate leading-tight">
                {{ isset($stand) ? 'Edit Data Stan' : 'Tambah Stan Baru' }}
            </h1>
            @if (isset($stand))
                <p class="text-[11.5px] font-medium text-ink-subtle truncate">{{ $stand->nama_stan }}</p>
            @endif
        </div>
    </div>
</header>

<main class="flex-1 w-full max-w-[640px] mx-auto px-gutter py-5 sm:py-7 bg-paper">
    <form id="stand-form"
          action="{{ isset($stand) ? route('admin.stands.update', $stand->id) : route('admin.stands.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-paper-card border border-paper-line rounded-card p-5 sm:p-6 flex flex-col gap-5">
        @csrf
        @if (isset($stand))
            @method('PUT')
        @endif

        <!-- Upload Foto Stan dengan Preview 1:1 -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-2">Foto Stan / Menu Unggulan</label>
            <div class="flex items-center gap-4">
                <img id="preview-img"
                     src="{{ isset($stand) ? $stand->foto_url : 'https://placehold.co/200x200/F2EADB/7A7065?text=Foto+Stan' }}"
                     alt="Preview foto stan"
                     class="w-20 h-20 sm:w-24 sm:h-24 rounded-media object-cover bg-paper-muted border border-paper-line shrink-0">
                <div class="flex-1 min-w-0">
                    <input type="file"
                           name="foto_stan"
                           accept="image/*"
                           onchange="previewImage(event)"
                           class="block w-full text-[12px] text-ink-muted file:mr-3 file:py-2 file:px-3.5 file:rounded-control file:border file:border-paper-line file:text-[12px] file:font-semibold file:bg-paper-muted file:text-ink hover:file:bg-paper-line/60 file:transition-colors cursor-pointer">
                    <p class="text-[11.5px] text-ink-subtle mt-1.5 leading-snug">
                        Rasio 1:1 paling pas untuk kartu. JPG, PNG, atau WEBP (maks. 5MB). {{ isset($stand) ? 'Kosongkan jika foto tidak diganti.' : '' }}
                    </p>
                    @error('foto_stan')
                        <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="border-t border-dashed border-paper-line"></div>

        <!-- Nama Stan -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="nama_stan">Nama Stan</label>
            <input type="text"
                   id="nama_stan"
                   name="nama_stan"
                   value="{{ old('nama_stan', $stand->nama_stan ?? '') }}"
                   required
                   placeholder="Contoh: Stan Nasi Goreng Ibu Siti"
                   class="w-full px-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink placeholder:text-ink-subtle outline-none transition-colors">
            @error('nama_stan')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Deskripsi Singkat -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="deskripsi">Deskripsi Singkat / Spesialisasi</label>
            <input type="text"
                   id="deskripsi"
                   name="deskripsi"
                   value="{{ old('deskripsi', $stand->deskripsi ?? '') }}"
                   required
                   placeholder="Contoh: Spesialisasi Masakan Nasi & Bakmi"
                   class="w-full px-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink placeholder:text-ink-subtle outline-none transition-colors">
            @error('deskripsi')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Nomor WhatsApp Penjual -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="no_wa">
                Nomor WhatsApp Penjual <span class="font-normal text-ink-subtle text-[12px]">(Opsional)</span>
            </label>
            <input type="tel"
                   id="no_wa"
                   name="no_wa"
                   value="{{ old('no_wa', $stand->no_wa ?? '') }}"
                   placeholder="Contoh: 081234567890"
                   class="w-full px-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink placeholder:text-ink-subtle tabular-nums outline-none transition-colors">
            <p class="text-[11.5px] text-ink-subtle mt-1.5 leading-snug">
                Contoh: 0812..., 812..., atau +62812... (kosongkan jika tidak ada WA; tombol Chat Penjual tidak akan ditampilkan).
            </p>
            @error('no_wa')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Kategori Utama Stan -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="kategori_utama">Kategori Utama Stan</label>
            @php $kat = old('kategori_utama', $stand->kategori_utama ?? ''); @endphp
            <select id="kategori_utama"
                    name="kategori_utama"
                    required
                    class="w-full px-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink outline-none transition-colors">
                <option value="makanan-berat" {{ $kat == 'makanan-berat' ? 'selected' : '' }}>Makanan Berat</option>
                <option value="makanan-ringan" {{ $kat == 'makanan-ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                <option value="minuman" {{ $kat == 'minuman' ? 'selected' : '' }}>Minuman</option>
                <option value="dessert" {{ $kat == 'dessert' ? 'selected' : '' }}>Dessert</option>
            </select>
            @error('kategori_utama')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Label Tag Multi-Input -->
        <div>
            <label class="block text-[13px] font-medium text-ink mb-1.5" for="tag-input">
                Label Tag Stan <span class="font-normal text-ink-subtle text-[12px]">(Maks. 2 tampil di kartu depan)</span>
            </label>

            <input type="hidden" name="label_tag" id="label-tag-hidden" value="{{ old('label_tag', $stand->label_tag ?? 'Halal') }}" required>

            <div id="tag-container"
                 onclick="document.getElementById('tag-input').focus()"
                 class="w-full min-h-[46px] px-3 py-2 rounded-control bg-paper-card border border-paper-line focus-within:border-ink flex flex-wrap items-center gap-1.5 transition-colors cursor-text">
                <div id="tag-chips" class="flex flex-wrap items-center gap-1.5"></div>
                <input type="text"
                       id="tag-input"
                       placeholder="Ketik tag lalu Enter..."
                       class="flex-1 min-w-[140px] bg-transparent text-[14px] text-ink placeholder:text-ink-subtle outline-none py-0.5">
            </div>

            @error('label_tag')
                <p class="mt-1.5 px-2.5 py-1.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12px] font-medium">
                    {{ $message }}
                </p>
            @enderror

            <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                <span class="text-[11.5px] font-medium text-ink-subtle mr-0.5">Rekomendasi:</span>
                @foreach (['Halal', 'Pilihan Pedas', 'Segar & Dingin', 'Camilan Gurih', 'Harga Mahasiswa', 'Porsi Kenyang', 'Vegetarian'] as $preset)
                    <button type="button"
                            onclick="addTag({{ \Illuminate\Support\Js::from($preset) }})"
                            class="px-2.5 py-1 rounded-chip bg-paper-muted border border-paper-line hover:border-paper-strong text-ink-muted hover:text-ink text-[11px] font-medium transition-colors">
                        + {{ $preset }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Tombol Simpan & Batal -->
        <div class="flex items-center gap-2.5 mt-1 pt-4 border-t border-dashed border-paper-line">
            <a href="{{ route('admin.dashboard') }}"
               class="flex-1 py-2.5 rounded-control bg-paper-card border border-paper-line hover:border-paper-strong text-ink text-center text-[13.5px] font-semibold transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="flex-1 py-2.5 rounded-control bg-chili hover:bg-chili-dark text-paper-card text-[13.5px] font-semibold transition-colors">
                {{ isset($stand) ? 'Simpan Perubahan' : 'Simpan Stan' }}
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

    const hiddenInput = document.getElementById('label-tag-hidden');
    const tagInput = document.getElementById('tag-input');
    const tagChips = document.getElementById('tag-chips');
    const standForm = document.getElementById('stand-form');

    let tags = hiddenInput.value
        .split(',')
        .map((t) => t.trim())
        .filter((t) => t.length > 0);

    function renderTags() {
        tagChips.innerHTML = '';
        tags.forEach((tag, index) => {
            const chip = document.createElement('span');
            chip.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-chip bg-ink text-paper-card text-[11.5px] font-semibold';

            const label = document.createElement('span');
            label.textContent = tag;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.setAttribute('aria-label', 'Hapus tag ' + tag);
            removeBtn.className = 'text-paper-card/75 hover:text-paper-card focus:outline-none leading-none font-bold';
            removeBtn.textContent = '×';
            removeBtn.addEventListener('click', () => removeTag(index));

            chip.appendChild(label);
            chip.appendChild(removeBtn);
            tagChips.appendChild(chip);
        });
        hiddenInput.value = tags.join(', ');
    }

    function addTag(rawText) {
        const cleanTag = String(rawText).replace(/,/g, '').trim();
        if (cleanTag && !tags.some((t) => t.toLowerCase() === cleanTag.toLowerCase())) {
            tags.push(cleanTag);
            renderTags();
        }
        tagInput.value = '';
    }

    function removeTag(index) {
        tags.splice(index, 1);
        renderTags();
    }

    tagInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            addTag(tagInput.value);
        } else if (e.key === 'Backspace' && tagInput.value === '' && tags.length > 0) {
            tags.pop();
            renderTags();
        }
    });

    standForm.addEventListener('submit', function () {
        if (tagInput.value.trim() !== '') {
            addTag(tagInput.value);
        }
    });

    renderTags();
</script>
@endsection