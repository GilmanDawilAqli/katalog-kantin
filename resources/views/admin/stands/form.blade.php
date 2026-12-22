@extends('layouts.app')

@section('title', isset($stand) ? 'Edit Stan - ' . $stand->nama_stan : 'Tambah Stan Baru')

@section('content')
<header class="sticky top-0 z-40 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-14 px-gutter flex items-center gap-3 max-w-[640px] mx-auto">
        <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-[22px]">arrow_back_ios_new</span>
        </a>
        <h1 class="font-headline-sm text-headline-sm text-on-surface truncate">
            {{ isset($stand) ? 'Edit Data Stan' : 'Tambah Stan Baru' }}
        </h1>
    </div>
</header>

<main class="flex-1 w-full max-w-[640px] mx-auto px-gutter py-6 bg-surface">
    <form action="{{ isset($stand) ? route('admin.stands.update', $stand->id) : route('admin.stands.store') }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-xs flex flex-col gap-4">
        @csrf
        @if (isset($stand))
            @method('PUT')
        @endif

        <!-- Upload Foto Stan dengan Preview -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-2">Foto Stan / Menu Unggulan</label>
            <div class="flex items-center gap-4">
                <img id="preview-img" 
                     src="{{ isset($stand) ? $stand->foto_url : 'https://placehold.co/200x200/e7f0eb/005d42?text=Preview' }}" 
                     alt="Preview" 
                     class="w-24 h-24 rounded-xl object-cover bg-surface-container shrink-0">
                <div class="flex-1 min-w-0">
                    <input type="file" name="foto_stan" accept="image/*" onchange="previewImage(event)"
                           class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary-fixed file:text-on-primary-fixed hover:file:opacity-90 cursor-pointer">
                    <p class="font-label-sm text-label-sm text-outline mt-1.5">
                        Format JPG, PNG, atau WEBP (Maks. 5MB). {{ isset($stand) ? 'Biarkan kosong jika tidak ingin mengganti foto.' : '' }}
                    </p>
                    @error('foto_stan') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Nama Stan -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">Nama Stan</label>
            <input type="text" name="nama_stan" value="{{ old('nama_stan', $stand->nama_stan ?? '') }}" required
                   placeholder="Contoh: Stan Nasi Goreng Ibu Siti"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all">
            @error('nama_stan') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Deskripsi Singkat -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">Deskripsi Singkat / Spesialisasi</label>
            <input type="text" name="deskripsi" value="{{ old('deskripsi', $stand->deskripsi ?? '') }}" required
                   placeholder="Contoh: Spesialisasi Masakan Nasi & Bakmi"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all">
            @error('deskripsi') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Nomor WhatsApp Penjual -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">
                Nomor WhatsApp Penjual <span class="font-normal text-outline text-xs">(Opsional, untuk tombol Chat Penjual)</span>
            </label>
            <input type="tel" name="no_wa" value="{{ old('no_wa', $stand->no_wa ?? '') }}"
                placeholder="Contoh: 081234567890"
                class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all">
            <p class="font-label-sm text-label-sm text-outline mt-1">
                Gunakan format 08... atau 628... Jika dikosongkan, tombol Chat Penjual tidak akan ditampilkan pada stan ini.
            </p>
            @error('no_wa') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Kategori Utama -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">Kategori Utama Stan</label>
            <select name="kategori_utama" required class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all">
                @php $kat = old('kategori_utama', $stand->kategori_utama ?? ''); @endphp
                <option value="makanan-berat" {{ $kat == 'makanan-berat' ? 'selected' : '' }}>Makanan Berat</option>
                <option value="makanan-ringan" {{ $kat == 'makanan-ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                <option value="minuman" {{ $kat == 'minuman' ? 'selected' : '' }}>Minuman</option>
                <option value="dessert" {{ $kat == 'dessert' ? 'selected' : '' }}>Dessert</option>
            </select>
            @error('kategori_utama') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Label Tag Multi-Input -->
        <div>
            <label class="block font-label-lg text-label-lg text-on-surface mb-1.5">
                Label Tag Stan <span class="font-normal text-outline text-xs">(Bisa lebih dari 1)</span>
            </label>

            <input type="hidden" name="label_tag" id="label-tag-hidden" value="{{ old('label_tag', $stand->label_tag ?? 'Halal') }}" required>

            <div id="tag-container" class="w-full min-h-[46px] px-3 py-2 rounded-xl bg-surface-container-low focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary/30 flex flex-wrap items-center gap-1.5 transition-all cursor-text" onclick="document.getElementById('tag-input').focus()">
                <div id="tag-chips" class="flex flex-wrap items-center gap-1.5"></div>
                <input type="text" id="tag-input" 
                       placeholder="Ketik tag lalu tekan Enter..." 
                       class="flex-1 min-w-[140px] bg-transparent text-on-surface font-body-md outline-none py-0.5">
            </div>
            @error('label_tag') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror

            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                <span class="font-label-sm text-label-sm text-outline mr-1">Rekomendasi:</span>
                @foreach (['Halal', 'Pilihan Pedas', 'Segar & Dingin', 'Camilan Gurih', 'Harga Mahasiswa', 'Porsi Kenyang', 'Vegetarian'] as $preset)
                    <button type="button" onclick="addTag('{{ $preset }}')" class="px-2.5 py-1 rounded-full bg-surface-container hover:bg-primary-fixed text-on-surface-variant hover:text-on-primary-fixed font-label-sm text-label-sm transition-colors">
                        + {{ $preset }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Tombol Simpan & Batal -->
        <div class="flex items-center gap-3 mt-4 pt-4 border-t border-surface-container">
            <a href="{{ route('admin.dashboard') }}" class="flex-1 py-3 rounded-xl bg-surface-container text-on-surface text-center font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
                Batal
            </a>
            <button type="submit" class="flex-1 py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                {{ isset($stand) ? 'Simpan Perubahan' : 'Simpan Stan' }}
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

    const hiddenInput = document.getElementById('label-tag-hidden');
    const tagInput = document.getElementById('tag-input');
    const tagChips = document.getElementById('tag-chips');
    const standForm = hiddenInput.closest('form');

    let tags = hiddenInput.value
        .split(',')
        .map(t => t.trim())
        .filter(t => t.length > 0);

    function renderTags() {
        tagChips.innerHTML = '';
        tags.forEach((tag, index) => {
            const chip = document.createElement('span');
            chip.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary text-on-primary font-label-sm text-label-sm shadow-2xs';
            chip.innerHTML = `
                <span>${tag}</span>
                <button type="button" onclick="removeTag(${index})" class="hover:text-primary-fixed focus:outline-none leading-none font-bold ml-0.5">&times;</button>
            `;
            tagChips.appendChild(chip);
        });
        hiddenInput.value = tags.join(', ');
    }

    function addTag(rawText) {
        const cleanTag = rawText.replace(/,/g, '').trim();
        if (cleanTag && !tags.some(t => t.toLowerCase() === cleanTag.toLowerCase())) {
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