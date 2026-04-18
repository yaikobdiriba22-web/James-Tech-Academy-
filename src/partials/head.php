<?php /** @var array $config */ ?>
<!doctype html>
<html lang="<?= e(locale()) ?>" data-theme="<?= e(theme()) ?>" class="<?= theme() === 'dark' ? 'dark' : '' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6366f1">

    <title><?= e(($pageTitle ?? t('nav.home')) . ' — ' . t('meta.title')) ?></title>
    <meta name="description" content="<?= e($pageDesc ?? t('meta.description')) ?>">
    <meta property="og:title" content="<?= e(t('meta.title')) ?>">
    <meta property="og:description" content="<?= e(t('meta.description')) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e(rtrim((string) config('app.url'), '/') . current_path()) ?>">
    <meta property="og:image" content="<?= e(asset('img/og.svg')) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              brand: {
                50:  '#eef2ff',
                100: '#e0e7ff',
                200: '#c7d2fe',
                300: '#a5b4fc',
                400: '#818cf8',
                500: '#6366f1',
                600: '#4f46e5',
                700: '#4338ca',
                800: '#3730a3',
                900: '#312e81',
              },
              accent: {
                cyan:   '#06b6d4',
                purple: '#a855f7',
                blue:   '#3b82f6',
              },
            },
            fontFamily: {
              sans:    ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
              display: ['"Space Grotesk"', 'Inter', 'sans-serif'],
            },
            boxShadow: {
              glow: '0 0 40px -10px rgba(99, 102, 241, 0.45)',
              soft: '0 10px 30px -12px rgba(2, 6, 23, 0.12)',
            },
            keyframes: {
              float:     { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
              pulseSoft: { '0%,100%': { opacity: '0.9' }, '50%': { opacity: '1' } },
              slideUp:   { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            },
            animation: {
              float:     'float 6s ease-in-out infinite',
              pulseSoft: 'pulseSoft 3s ease-in-out infinite',
              slideUp:   'slideUp .7s ease-out both',
            },
          },
        },
      };
    </script>

    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 selection:bg-brand-500/30">
    <a href="#main" class="skip-link">Skip to content</a>
    <div class="bg-aurora" aria-hidden="true"></div>
