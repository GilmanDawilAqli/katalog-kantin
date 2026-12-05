<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />
    <title>@yield('title', 'Katalog Kantin Kampus')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container-highest": "#dce4df",
                        "on-primary-fixed": "#002115",
                        "secondary": "#a33e00",
                        "secondary-fixed-dim": "#ffb596",
                        "on-tertiary-container": "#90ffd4",
                        "surface-bright": "#f3fbf6",
                        "surface-container-high": "#e2eae5",
                        "inverse-primary": "#7dd8b1",
                        "on-secondary-fixed-variant": "#7c2e00",
                        "surface-container-low": "#edf6f0",
                        "inverse-surface": "#2a322f",
                        "primary": "#005d42",
                        "surface-tint": "#006c4d",
                        "secondary-container": "#ff7a37",
                        "surface-variant": "#dce4df",
                        "on-tertiary-fixed": "#002116",
                        "on-error-container": "#93000a",
                        "error-container": "#ffdad6",
                        "primary-container": "#0d7857",
                        "on-secondary": "#ffffff",
                        "outline-variant": "#bec9c1",
                        "on-tertiary-fixed-variant": "#00513c",
                        "on-secondary-fixed": "#360f00",
                        "tertiary-fixed": "#7af9cb",
                        "surface-dim": "#d3dcd7",
                        "secondary-fixed": "#ffdbcd",
                        "on-background": "#151d1a",
                        "on-primary": "#ffffff",
                        "outline": "#6e7a73",
                        "tertiary-fixed-dim": "#5cdcb0",
                        "on-secondary-container": "#632300",
                        "on-primary-fixed-variant": "#005139",
                        "on-error": "#ffffff",
                        "inverse-on-surface": "#eaf3ee",
                        "surface": "#f3fbf6",
                        "on-surface": "#151d1a",
                        "error": "#ba1a1a",
                        "surface-container": "#e7f0eb",
                        "on-surface-variant": "#3e4943",
                        "on-primary-container": "#a1fdd3",
                        "primary-fixed": "#99f5cc",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "primary-fixed-dim": "#7dd8b1",
                        "tertiary": "#005d45",
                        "background": "#f3fbf6",
                        "tertiary-container": "#00785a"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "gutter": "1rem",
                        "space-xl": "1.5rem",
                        "margin-lg": "2rem",
                        "margin": "1rem",
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "space-3xl": "3rem",
                        "space-2xl": "2rem",
                        "gutter-sm": "0.75rem",
                        "space-2xs": "0.125rem",
                        "space-lg": "1rem",
                        "margin-md": "1.5rem",
                        "space-md": "0.75rem"
                    },
                    fontFamily: {
                        "sans": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "label-lg": ["Plus Jakarta Sans"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "body-sm": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "price-display": ["Plus Jakarta Sans"],
                        "title-md": ["Plus Jakarta Sans"],
                        "display-lg-mobile": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"]
                    },
                    fontSize: {
                        "headline-lg": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
                        "label-sm": ["10px", { "lineHeight": "14px", "letterSpacing": "0.03em", "fontWeight": "500" }],
                        "body-lg": ["15px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-sm": ["17px", { "lineHeight": "24px", "letterSpacing": "-0.005em", "fontWeight": "600" }],
                        "label-lg": ["13px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "display-lg": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg-mobile": ["22px", { "lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }],
                        "headline-md": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "price-display": ["15px", { "lineHeight": "20px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "title-md": ["15px", { "lineHeight": "22px", "fontWeight": "600" }],
                        "display-lg-mobile": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-md": ["13px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "label-md": ["11px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" }]
                    }
                }
            }
        };
    </script>
    <style>
        html, body { width: 100%; margin: 0; padding: 0; min-height: 100dvh; }
        body { overscroll-behavior-y: none; -webkit-tap-highlight-color: transparent; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        ::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md antialiased min-h-screen flex flex-col selection:bg-primary-fixed selection:text-on-primary-fixed">
    @yield('content')
</body>
</html>