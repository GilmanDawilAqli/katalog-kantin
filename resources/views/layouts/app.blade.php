<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>@yield('title', 'SIMENKA — Katalog Kantin Lantai 1')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Token utama SIMENKA (Kertas Menu Kantin Modern)
                        paper: {
                            DEFAULT: '#FAF6EE', // Latar utama krem kertas menu
                            card: '#FFFDF8',    // Permukaan kartu, modal, input, tabel
                            muted: '#F2EADB',   // Chip netral, header tabel, tombol tutup
                            line: '#DDD1BC',    // Border halus 1px & garis putus-putus
                            strong: '#C7B79C',  // Border tegas / hover
                        },
                        ink: {
                            DEFAULT: '#221F1C', // Teks utama dark charcoal
                            muted: '#5B534A',   // Deskripsi sekunder
                            subtle: '#7A7065',  // Metadata, placeholder, catatan kaki
                        },
                        chili: {
                            DEFAULT: '#B84028', // Harga Rp, aksen titik logo, CTA hapus/error
                            dark: '#94301C',    // Hover / active chili
                            soft: '#F7E3DD',    // Tint tag pedas/panas & kotak error
                            ink: '#7D2414',     // Teks di atas chili-soft
                        },
                        mustard: {
                            DEFAULT: '#D99B26', // Filter aktif (pasangkan dengan teks ink)
                            soft: '#FBF0D3',    // Tint tag dingin/hangat/manis/harga
                            ink: '#6B4800',     // Teks kontras tinggi di atas mustard-soft
                        },
                        daun: {
                            DEFAULT: '#234B32', // CTA WhatsApp Chat Penjual & sukses
                            dark: '#183623',    // Hover / active CTA WhatsApp
                            soft: '#E3EFE7',    // Badge WA aktif / flash sukses admin
                            ink: '#163321',     // Teks kontras tinggi di atas daun-soft
                        },

                        // Alias kompatibilitas untuk halaman admin/login yang belum dimigrasi
                        "background": "#FAF6EE",
                        "surface": "#FAF6EE",
                        "surface-bright": "#FFFDF8",
                        "surface-dim": "#EDE4D5",
                        "surface-variant": "#EDE4D5",
                        "surface-container-lowest": "#FFFDF8",
                        "surface-container-low": "#F5EFE4",
                        "surface-container": "#F2EADB",
                        "surface-container-high": "#EAE0CE",
                        "surface-container-highest": "#E1D5C0",
                        "on-background": "#221F1C",
                        "on-surface": "#221F1C",
                        "on-surface-variant": "#5B534A",
                        "outline": "#7A7065",
                        "outline-variant": "#DDD1BC",
                        "primary": "#B84028",
                        "primary-container": "#94301C",
                        "on-primary": "#FFFDF8",
                        "primary-fixed": "#F7E3DD",
                        "primary-fixed-dim": "#EBC4BA",
                        "on-primary-fixed": "#7D2414",
                        "on-primary-fixed-variant": "#94301C",
                        "on-primary-container": "#FFFDF8",
                        "secondary": "#6B4800",
                        "secondary-container": "#D99B26",
                        "on-secondary": "#221F1C",
                        "secondary-fixed": "#FBF0D3",
                        "secondary-fixed-dim": "#EBD08A",
                        "on-secondary-fixed": "#6B4800",
                        "on-secondary-fixed-variant": "#543800",
                        "on-secondary-container": "#221F1C",
                        "tertiary": "#234B32",
                        "tertiary-container": "#183623",
                        "on-tertiary": "#FFFDF8",
                        "tertiary-fixed": "#E3EFE7",
                        "tertiary-fixed-dim": "#B8D6C3",
                        "on-tertiary-fixed": "#163321",
                        "on-tertiary-fixed-variant": "#234B32",
                        "on-tertiary-container": "#FFFDF8",
                        "error": "#B84028",
                        "error-container": "#F7E3DD",
                        "on-error": "#FFFDF8",
                        "on-error-container": "#7D2414",
                        "inverse-surface": "#221F1C",
                        "inverse-on-surface": "#FAF6EE",
                        "inverse-primary": "#EBC4BA",
                        "surface-tint": "#B84028"
                    },
                    fontFamily: {
                        display: ['"Fraunces"', 'Georgia', 'serif'],
                        sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        // Alias kompatibilitas
                        "display-lg": ['"Fraunces"', 'Georgia', 'serif'],
                        "display-lg-mobile": ['"Fraunces"', 'Georgia', 'serif'],
                        "headline-lg": ['"Fraunces"', 'Georgia', 'serif'],
                        "headline-lg-mobile": ['"Fraunces"', 'Georgia', 'serif'],
                        "headline-md": ['"Fraunces"', 'Georgia', 'serif'],
                        "headline-sm": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "title-md": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "body-lg": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "body-md": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "body-sm": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "label-lg": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "label-md": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "label-sm": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                        "price-display": ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                    },
                    fontSize: {
                        'page-title': ['1.5rem', { lineHeight: '1.875rem', letterSpacing: '-0.02em', fontWeight: '700' }],
                        'section-title': ['1.125rem', { lineHeight: '1.5rem', letterSpacing: '-0.015em', fontWeight: '600' }],
                        'item-title': ['0.9375rem', { lineHeight: '1.25rem', fontWeight: '600' }],
                        'price': ['1rem', { lineHeight: '1.25rem', letterSpacing: '-0.01em', fontWeight: '700' }],
                        'body': ['0.875rem', { lineHeight: '1.3125rem', fontWeight: '400' }],
                        'meta': ['0.75rem', { lineHeight: '1rem', fontWeight: '500' }],
                        'tag': ['0.6875rem', { lineHeight: '0.875rem', letterSpacing: '0.01em', fontWeight: '600' }],
                        // Alias kompatibilitas
                        "display-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "display-lg-mobile": ["26px", { "lineHeight": "34px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg": ["26px", { "lineHeight": "34px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
                        "headline-lg-mobile": ["22px", { "lineHeight": "28px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
                        "headline-md": ["19px", { "lineHeight": "26px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "headline-sm": ["16px", { "lineHeight": "22px", "letterSpacing": "-0.005em", "fontWeight": "600" }],
                        "title-md": ["15px", { "lineHeight": "21px", "fontWeight": "600" }],
                        "body-lg": ["15px", { "lineHeight": "22px", "fontWeight": "400" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "body-sm": ["12.5px", { "lineHeight": "18px", "fontWeight": "400" }],
                        "label-lg": ["13px", { "lineHeight": "18px", "fontWeight": "600" }],
                        "label-md": ["11.5px", { "lineHeight": "16px", "fontWeight": "600" }],
                        "label-sm": ["11px", { "lineHeight": "15px", "fontWeight": "500" }],
                        "price-display": ["16px", { "lineHeight": "20px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                    },
                    spacing: {
                        gutter: '1rem',
                        card: '0.875rem',
                        section: '1.25rem',
                        // Alias kompatibilitas
                        "gutter-sm": "0.75rem",
                        "margin": "1rem",
                        "margin-md": "1.5rem",
                        "margin-lg": "2rem",
                        "space-2xs": "0.125rem",
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "space-md": "0.75rem",
                        "space-lg": "1rem",
                        "space-xl": "1.5rem",
                        "space-2xl": "2rem",
                        "space-3xl": "3rem",
                    },
                    maxWidth: {
                        app: '720px',
                    },
                    borderRadius: {
                        card: '0.75rem',
                        media: '0.5rem',
                        control: '0.625rem',
                        chip: '9999px',
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px",
                    },
                    boxShadow: {
                        modal: '0 12px 32px rgba(34, 31, 28, 0.16)',
                        none: 'none',
                    },
                },
            },
        };
    </script>
    <style>
        html, body { width: 100%; margin: 0; padding: 0; min-height: 100dvh; }
        body { overscroll-behavior-y: none; -webkit-tap-highlight-color: transparent; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 20;
        }
    </style>
</head>
<body class="bg-paper text-ink font-sans text-body antialiased min-h-dvh flex flex-col selection:bg-mustard-soft selection:text-ink">
    @yield('content')
</body>
</html>