# SIMENKA — Spesifikasi Desain Final (Anti-AI-Slop)
Basis: Kertas Menu Kantin Modern | Mobile-First (acuan utama: 393×852 iPhone 16, max-width 720px untuk katalog publik)
Stack: Laravel Blade + Tailwind CSS CDN (v3) — JANGAN gunakan sintaks Tailwind v4 (mis. `backdrop-blur-xs`) dan JANGAN jalankan build tool.

## 1. Design Tokens (basis `layouts/app.blade.php` Antigravity + tambahan token `daun`)
- Font Display: `Fraunces` (600, 700) — khusus brand `SIMENKA`, judul stan, heading seksi, judul menu di modal, judul halaman admin.
- Font UI/Body: `IBM Plex Sans` (400, 500, 600, 700) — seluruh body, deskripsi, input, tombol, tabel admin, dan angka harga (wajib pakai `tabular-nums`).
- Warna Utama:
  - `paper.DEFAULT`: `#FAF6EE` (latar halaman)
  - `paper.card`: `#FFFDF8` (kartu, modal, input, tabel)
  - `paper.muted`: `#F2EADB` (chip/badge kategori netral, tombol tutup, header tabel admin)
  - `paper.line`: `#DDD1BC` (border halus 1px & garis putus-putus nota)
  - `paper.strong`: `#C7B79C` (border hover/tegas)
  - `ink.DEFAULT`: `#221F1C` (teks utama)
  - `ink.muted`: `#5B534A` (deskripsi sekunder)
  - `ink.subtle`: `#7A7065` (label kecil, metadata, placeholder, catatan kaki)
  - `chili.DEFAULT`: `#B84028` | `chili.dark`: `#94301C` | `chili.soft`: `#F7E3DD` | `chili.ink`: `#7D2414` (harga Rp, tag pedas/panas, tombol hapus/error, aksen titik logo)
  - `mustard.DEFAULT`: `#D99B26` | `mustard.soft`: `#FBF0D3` | `mustard.ink`: `#6B4800` (filter aktif teks `ink`, tag sekunder seperti Dingin/Hangat/Manis, status peringatan admin)
  - **TAMBAHKAN** `daun`:
    - `daun.DEFAULT`: `#234B32` (CTA WhatsApp `Chat Penjual` & status sukses/aktif admin)
    - `daun.dark`: `#183623` (hover CTA WhatsApp)
    - `daun.soft`: `#E3EFE7` (badge sukses/WA terhubung di admin)
    - `daun.ink`: `#163321` (teks di atas `daun.soft`)
- Radius: `card: 0.75rem`, `media: 0.5rem`, `control: 0.625rem` (input/tombol form/tombol WA), `chip: 9999px` (khusus filter chip & FAB).
- Elevation: Flat! Pakai `border border-paper-line` + `border-dashed border-paper-line` sebagai pemisah seksi. `shadow-modal` hanya untuk modal & FAB. Tanpa drop shadow kabur di kartu reguler.
- Viewport & Scroll: `<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />` (jangan kunci `user-scalable=no`). Gunakan `.no-scrollbar` hanya pada container scroll horizontal filter chip.

## 2. Komposisi Final Katalog Publik (Target 393×852)

### A. Halaman Utama (`katalog/index.blade.php`)
1. Header (`h-14`, `bg-paper/95 backdrop-blur-md border-b border-paper-line`):
   - Kiri: titik `w-2 h-2 rounded-full bg-chili` + wordmark `SIMENKA` (`font-display font-bold text-ink`).
   - Kanan: `Kantin Lantai 1` (title case, `text-xs font-medium text-ink-subtle`).
2. Search Bar (TANPA paragraf pengantar di atasnya agar langsung ke inti):
   - Placeholder singkat agar tidak terpotong di 393px: `"Cari menu, tag, atau nama stan..."`.
3. Filter Chip Bar:
   - Horizontal scroll + efek fade halus di ujung kanan (`pointer-events-none bg-gradient-to-l from-paper to-transparent`).
   - Chip aktif: `bg-mustard text-ink border-mustard font-semibold`.
   - Chip nonaktif: `bg-paper-card text-ink-muted border-paper-line`.
4. Header Seksi: `Daftar Stan` (`font-display`) di kiri + counter `(N Stan)` (`tabular-nums`) di kanan. Tanpa mengulang label `LANTAI 1`.
5. Kartu Stan (`flex items-center gap-3.5 p-3.5`):
   - Thumbnail `72×72` (`rounded-media`, `object-cover`, `border border-paper-line`).
   - Nama stan: `font-display font-bold text-[16px] leading-snug line-clamp-2` (jangan `truncate` 1 baris agar nama panjang seperti `Stan Nasi Goreng Ibu Siti` atau `Warkop Babeh Kardi Supriyadi` tetap utuh).
   - Deskripsi: `text-[12.5px] text-ink-muted line-clamp-2 sm:line-clamp-1`.
   - Baris meta langsung di bawah deskripsi (TANPA garis putus-putus internal): maksimal 2 tag dari `$stand->tags` (bukan tag menu) dengan pill `bg-paper-muted text-ink-muted text-[11px]` + angka jumlah menu `tabular-nums` (`2 menu` atau `1/2 menu` saat filter aktif).
   - Ikon `chevron_right` tipis di sisi kanan.
6. Footer & FAB Survei:
   - Footer ringkas 1 baris link: `Punya masukan untuk SIMENKA?` + `Isi survei singkat ↗` + subteks `Katalog Menu Kantin · Lantai 1`.
   - FAB: `bg-ink text-paper-card rounded-full` dengan titik `w-2 h-2 rounded-full bg-mustard` + teks `Isi Survei`, diikuti tombol silang `×` terpisah di kanan. Pastikan ada `pb-24` pada main/footer agar tidak menutupi konten terakhir di 393px.

### B. Halaman Detail Stan (`katalog/show.blade.php`)
1. Top Bar: tombol kembali `<` + nama stan `{{ $stand->nama_stan }}` (`font-display font-bold text-[16px] truncate`), JANGAN teks generik `"Daftar Menu Stan"`.
2. Kartu Identitas Stan (`bg-paper-card border border-paper-line rounded-card p-4`):
   - Hanya tampilkan nama stan (`font-display text-[22px] font-bold leading-tight`) + deskripsi (jika tidak kosong). Jangan ulang badge `"Mitra Resmi Kampus"`, `"Kantin Lantai 1"`, `"Buka Katalog"`, atau jumlah menu di dalam kartu ini.
   - Jika `$stand->whatsapp_url` tersedia, pisahkan dengan `border-t border-dashed border-paper-line mt-3.5 pt-3.5 flex items-center justify-between gap-3`:
     - Kiri: `"Cek ketersediaan menu via WhatsApp"` (`text-[12.5px] text-ink-muted leading-snug`).
     - Kanan: Tombol **filled** `bg-daun hover:bg-daun-dark text-paper-card rounded-control px-3.5 py-2 text-[12.5px] font-semibold inline-flex items-center gap-1.5 shrink-0` bertuliskan `Chat Penjual` dengan ikon `chat`.
3. Filter Chip Dinamis (khusus tag menu yang ada di stan ini):
   - Sejajar lurus dengan `px-gutter` (JANGAN pakai `-mx-gutter`), sertakan fade kanan saat horizontal scroll.
   - Aktif: `bg-mustard text-ink border-mustard font-semibold`.
4. Header Seksi: `Menu Tersedia` (`font-display`) di kiri + `N menu` (`tabular-nums`, bukan `"Item"`) di kanan, di atas `border-b border-dashed border-paper-line`.
5. Kartu Menu (`flex items-start gap-3 p-3.5`):
   - Thumbnail `80×80` (`rounded-media`, `object-cover`, `border border-paper-line`, `shrink-0`).
   - TANPA ikon panah `>` di tiap kartu.
   - Baris 1: Judul menu (`font-semibold text-[15px] text-ink leading-snug min-w-0 flex-1`) sejajar langsung dengan harga di kanan (`font-bold text-[15px] text-chili tabular-nums shrink-0 whitespace-nowrap`). Di layar sangat sempit tetap terjaga via `gap-2`.
   - Baris 2: Deskripsi **hanya dirender jika `$menu->deskripsi` tidak kosong** (hilangkan kalimat `"Tidak ada deskripsi tambahan untuk menu ini."`), tampilkan maksimal `line-clamp-2` (`text-[12.5px] text-ink-muted mt-0.5 leading-snug`).
   - Baris 3: Maksimal 2–3 chip kecil semantik:
     - Kategori utama: `bg-paper-muted text-ink-muted`
     - Tag `pedas` / `panas`: `bg-chili-soft text-chili-ink`
     - Tag suhu/rasa/harga lainnya (`dingin`, `hangat`, `manis`, `< Rp 10.000`): `bg-mustard-soft text-mustard-ink` atau `bg-paper-muted text-ink-muted` (jaga tetap rapi, jangan warna-warni berlebihan).
6. Catatan Kaki: `"Harga & stok mengikuti kondisi stan hari ini. Konfirmasi langsung ke penjual bila perlu."`

### C. Modal Detail Menu (Bottom Sheet di Mobile)
- Di `< 640px` tampil full-width menempel bawah (`items-end rounded-t-2xl pb-safe`); di desktop tampil terpusat (`sm:items-center sm:rounded-2xl max-w-[440px]`).
- Foto full-bleed di atas + tombol tutup `×` bulat `bg-paper-card/95 border border-paper-line`.
- Baris meta: kategori di kiri **teks polos huruf kapital** (`text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle`, TANPA kapsul) + harga di kanan (`text-[19px] font-bold text-chili tabular-nums`).
- Judul menu: `font-display text-[22px] font-bold text-ink`.
- Area `#modal-tags` tepat di bawah judul untuk merender seluruh tag tambahan menu (sembunyikan otomatis jika kosong).
- Divider `border-t border-dashed border-paper-line`, label **`Keterangan`** (`text-[12px] font-semibold text-ink-subtle`), isi deskripsi (sembunyikan seluruh blok jika deskripsi kosong).
- Tombol `Tutup` full-width `bg-paper-muted border border-paper-line text-ink rounded-control`.

## 3. Dasar Update Bagian Admin & Login (`resources/views/admin/*`)
Gunakan sistem token dan nuansa yang SAMA PERSIS (hilangkan seluruh sisa warna emerald/mint Material 3 lama dan shadow tebal):
- **Layout Admin:**
  - Latar `bg-paper`, header/sidebar `bg-paper-card border-b/border-r border-paper-line`. Gunakan max-width `max-w-5xl` untuk desktop dan tumpukan kartu responsif di mobile (`< 768px`).
  - Logo `SIMENKA` (titik `bg-chili` + `Fraunces`) + penanda ruang `Panel Admin`.
  - Tautan pintas `"Lihat Katalog ↗"` yang membuka `katalog.index` di tab baru.
- **Kartu Ringkasan / Statistik Dashboard:**
  - Flat `bg-paper-card border border-paper-line rounded-card p-4`, angka besar `tabular-nums` (`font-display`), label singkat `text-ink-subtle`, tanpa ikon warna-warni atau gradient.
- **Daftar Stan & Menu (Tabel Desktop / Kartu Mobile):**
  - Desktop: tabel bersih `bg-paper-card border border-paper-line rounded-card overflow-hidden`, header `bg-paper-muted text-ink-subtle text-[11px] uppercase tracking-wider`, pemisah baris `border-b border-dashed border-paper-line`.
  - Mobile: ubah tiap baris menjadi kartu ringkas (`bg-paper-card border border-paper-line rounded-card p-3.5`) dengan thumbnail, nama, harga (`tabular-nums` `text-chili`), badge tag semantik yang sama dengan katalog publik, dan tombol aksi sejajar di bawah.
  - Status nomor WhatsApp stan: tampilkan badge `bg-daun-soft text-daun-ink` ("WA Aktif") jika valid atau `bg-paper-muted text-ink-subtle` ("Tanpa WA") jika kosong/tidak valid.
- **Tombol & Hirarki Aksi Admin:**
  - Aksi utama (`Tambah Stan`, `Tambah Menu`, `Simpan`): `bg-ink hover:bg-chili text-paper-card rounded-control` (atau `bg-chili hover:bg-chili-dark text-paper-card` untuk satu tombol CTA utama per halaman).
  - Aksi sekunder (`Edit`, `Batal`, `Kembali`): `bg-paper-card border border-paper-line text-ink hover:border-paper-strong rounded-control`.
  - Aksi berbahaya (`Hapus`): `text-chili hover:bg-chili-soft border border-chili/30 rounded-control`.
- **Form CRUD & Login:**
  - Input/select/textarea: `bg-paper-card border border-paper-line focus:border-ink rounded-control px-3.5 py-2.5 text-ink`, label jelas di atas input (`text-[13px] font-medium text-ink`).
  - Input `no_wa` stan: tambahkan helper text kecil (`"Contoh: 0812..., 812..., atau +62812... (kosongkan jika tidak ada WA)"`) serta pesan error validasi berwarna `chili-ink` di kotak `bg-chili-soft border border-chili/30` jika format tidak valid.
  - Upload foto: tampilkan pratinjau rasio `1:1` (`rounded-media border border-paper-line`) agar sesuai hasil tampil di kartu depan & stan.
  - Pesan flash sukses: `bg-daun-soft border border-daun/25 text-daun-ink rounded-control`. Pesan error: `bg-chili-soft border border-chili/25 text-chili-ink rounded-control`.
  - Halaman Login: satu kartu `max-w-sm bg-paper-card border border-paper-line rounded-card p-6` di tengah layar `bg-paper` tanpa ilustrasi AI atau gradien.

## 4. Aturan Teknis & Hook Wajib (JANGAN DIRUSAK)
- **Larangan Blade:** Jangan menulis teks sintaks direktif Blade (seperti kata `extends`, `include`, atau `section` diawali simbol `@`) di dalam komentar HTML atau JavaScript pada file `.blade.php`, karena compiler tetap mengeksekusinya dan memicu error memori 512 MB. Gunakan komentar Blade `{{-- ... --}}` jika perlu.
- **Hook JS `index.blade.php`:** `#stand-search`, `#clear-search`, `#stand-counter`, `#stand-list`, `#empty-state`, `#survey-fab`, `.filter-chip`, `.stand-card`, `.menu-count-badge`, dan atribut `data-category`, `data-menu-counts`, `data-base-href`, `data-name`, `data-desc`, `data-total`.
- **Hook JS `show.blade.php`:** `#menu-filter-bar`, `#menu-container`, `#menu-empty-state`, `#reset-menu-filter`, `#empty-state`, `#menu-modal`, `#modal-foto`, `#modal-nama`, `#modal-kategori`, `#modal-tags`, `#modal-deskripsi-wrap`, `#modal-deskripsi`, `#modal-harga`, `.menu-filter-chip`, `.menu-card`, atribut `data-initial-filter`, `data-filter`, `data-tags`, `data-tags-label`, `data-category`, `data-nama`, `data-kategori-label`, `data-deskripsi`, `data-harga`, `data-foto`, serta `window.openMenuModal`, `window.closeMenuModal`, dan listener `Escape`.