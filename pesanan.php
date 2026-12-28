<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan — SariNiaga</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config" data-stitch-original-src="882979c7600485a9===../../tailwind.config.js">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'success': '#236B4E',
        'on-success': '#FFFFFF',
        'success-container': '#E1F3EA',
        'on-success-container': '#134732',
        'warning': '#8F531B',
        'on-warning': '#FFFFFF',
        'warning-container': '#FCEAD9',
        'on-warning-container': '#5E330B',
        'soft-teal': '#E6F1F3',
        'on-soft-teal': '#0B525A',
        'light-primary': '#0B525A',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#2D6A73',
        'light-on-primary-container': '#FFFFFF',
        'light-secondary': '#8D4E29',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFEDE6',
        'light-on-secondary-container': '#703714',
        'light-tertiary': '#6B3F1D',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#FFEDE4',
        'light-on-tertiary-container': '#4D2606',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F7FAFB',
        'light-on-background': '#181C1D',
        'light-surface': '#F7FAFB',
        'light-surface-dim': '#D7DADB',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F1F4F5',
        'light-surface-container': '#EBEEEF',
        'light-surface-container-high': '#E5E9EA',
        'light-surface-container-highest': '#E0E3E4',
        'light-on-surface': '#181C1D',
        'light-surface-variant': '#DBE4E6',
        'light-on-surface-variant': '#40484A',
        'light-outline': '#70797A',
        'light-outline-variant': '#D5DFE1',
        'light-inverse-surface': '#2D3132',
        'light-inverse-on-surface': '#EEF1F2',
        'light-inverse-primary': '#95D0DA',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '12px',
        'lg': '16px',
        'xl': '20px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '40px',
        'page-margin': '16px',
      },
      fontFamily: {
        'display': ['"DM Sans"', 'sans-serif'],
        'headline': ['"DM Sans"', 'sans-serif'],
        'title': ['"DM Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'],
        'label': ['"Instrument Sans"', 'sans-serif'],
        'mono': ['"DM Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['24px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '700' }],
        'headline-md': ['20px', { lineHeight: '26px', letterSpacing: '-0.1px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '220ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&amp;family=DM+Sans:wght@500;600;700&amp;family=Instrument+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[884px] flex flex-col" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Shared Responsive Top Header -->
    <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-9 h-9 rounded-md bg-soft-teal text-on-soft-teal flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
          </div>
          <span class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">SariNiaga</span>
        </div>

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-xs">
          <a href="../beranda/Beranda.html" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Beranda</span>
          </a>
          <a href="../katalog-produk/KatalogProduk.html" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Katalog Produk</span>
          </a>
          <a href="../pesanan/Pesanan.html" aria-current="page" class="px-gutter-md py-2 rounded-md bg-soft-teal text-on-soft-teal transition-colors duration-state-change">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Pesanan</span>
          </a>
          <a href="../nota/Nota.html" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Nota</span>
          </a>
        </nav>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-gutter-md md:px-gutter-lg pt-gutter-lg pb-24 md:pb-gutter-xl flex flex-col gap-gutter-lg">

      <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
          <h1 class="font-headline text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">Daftar Pesanan</h1>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Pantau, tambah, dan ubah pesanan masuk dengan mudah</p>
        </div>

        <!-- COMPONENT: button-with-icon -->
        <button id="btn-add-order" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" class="self-start sm:self-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change shrink-0">
          <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">add</span>
          <span class="font-label text-label-lg" data-design-text-token="label-lg">Tambah Pesanan</span>
        </button>
      </section>

      <!-- COMPONENT: tabs-horizontal -->
      <section data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="flex flex-col gap-gutter-md">
        <div role="tablist" aria-label="Status pesanan" class="grid grid-cols-2 max-w-md p-1 rounded-md bg-light-surface-container-low border border-light-outline-variant gap-1">
          <button role="tab" id="tab-masuk" aria-selected="true" aria-controls="panel-masuk" tabindex="0" class="px-gutter-md py-2.5 rounded-sm bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Pesanan Masuk</span>
          </button>
          <button role="tab" id="tab-selesai" aria-selected="false" aria-controls="panel-selesai" tabindex="-1" class="px-gutter-md py-2.5 rounded-sm text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Pesanan Selesai</span>
          </button>
        </div>

        <!-- Panel 1: Pesanan Masuk -->
        <div role="tabpanel" id="panel-masuk" aria-labelledby="tab-masuk" tabindex="0" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
          <!-- Order 1 -->
          <article data-order-id="INV-2409" data-customer="Toko Berkah Jaya" data-product="Tisu See-U Facial 250s" data-qty="24" data-price="12500" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-md shadow-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-1">
                <span class="order-meta font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">INV-2409 • Hari ini, 10:15</span>
                <h2 class="order-customer font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Toko Berkah Jaya</h2>
                <p class="order-summary font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Tisu See-U Facial 250s • 24 pak</p>
              </div>
              <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-warning-container text-on-warning-container shrink-0">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan Masuk</span>
              </span>
            </header>
            <footer class="pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
              <span class="order-total font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">Rp 300.000</span>
              <div class="flex items-center gap-gutter-xs">
                <button type="button" class="btn-edit-order inline-flex items-center gap-1 px-3 py-2 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Edit</span>
                </button>
                <a href="../nota/Nota.html" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal hover:bg-light-surface-variant transition-colors duration-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Lihat Nota</span>
                </a>
              </div>
            </footer>
          </article>

          <!-- Order 2 -->
          <article data-order-id="INV-2408" data-customer="Warung Bu Sari" data-product="Cleanex Cuci Piring 800ml" data-qty="15" data-price="14000" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-md shadow-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-1">
                <span class="order-meta font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">INV-2408 • Hari ini, 09:30</span>
                <h2 class="order-customer font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Warung Bu Sari</h2>
                <p class="order-summary font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Cleanex Cuci Piring 800ml • 15 botol</p>
              </div>
              <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-warning-container text-on-warning-container shrink-0">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan Masuk</span>
              </span>
            </header>
            <footer class="pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
              <span class="order-total font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">Rp 210.000</span>
              <div class="flex items-center gap-gutter-xs">
                <button type="button" class="btn-edit-order inline-flex items-center gap-1 px-3 py-2 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Edit</span>
                </button>
                <a href="../nota/Nota.html" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal hover:bg-light-surface-variant transition-colors duration-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Lihat Nota</span>
                </a>
              </div>
            </footer>
          </article>

          <!-- Order 3 -->
          <article data-order-id="INV-2407" data-customer="Minimarket Harapan" data-product="Tisu Tessa Facial 260s" data-qty="30" data-price="14500" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-md shadow-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-1">
                <span class="order-meta font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">INV-2407 • Kemarin, 16:40</span>
                <h2 class="order-customer font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Minimarket Harapan</h2>
                <p class="order-summary font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Tisu Tessa Facial 260s • 30 pak</p>
              </div>
              <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-warning-container text-on-warning-container shrink-0">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan Masuk</span>
              </span>
            </header>
            <footer class="pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
              <span class="order-total font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">Rp 435.000</span>
              <div class="flex items-center gap-gutter-xs">
                <button type="button" class="btn-edit-order inline-flex items-center gap-1 px-3 py-2 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Edit</span>
                </button>
                <a href="../nota/Nota.html" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal hover:bg-light-surface-variant transition-colors duration-state-change">
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">Lihat Nota</span>
                </a>
              </div>
            </footer>
          </article>
        </div>

        <!-- Panel 2: Pesanan Selesai -->
        <div role="tabpanel" id="panel-selesai" aria-labelledby="tab-selesai" tabindex="0" hidden class="hidden grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
          <!-- Completed 1 -->
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-md shadow-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-1">
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">INV-2406 • Kemarin, 14:10</span>
                <h2 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Agen Sembako Maju</h2>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">6 jenis barang • 50 pak/botol</p>
              </div>
              <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-success-container text-on-success-container shrink-0">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan Selesai</span>
              </span>
            </header>
            <footer class="pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
              <span class="font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">Rp 690.000</span>
              <a href="../nota/Nota.html" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal font-label text-label-sm hover:bg-light-surface-variant transition-colors duration-state-change">
                <span data-design-text-token="label-sm">Lihat Nota</span>
              </a>
            </footer>
          </article>

          <!-- Completed 2 -->
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-md shadow-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-1">
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">INV-2405 • 5 Des, 11:20</span>
                <h2 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Toko Sinar Pagi</h2>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">2 jenis barang • 12 pak</p>
              </div>
              <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-success-container text-on-success-container shrink-0">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan Selesai</span>
              </span>
            </header>
            <footer class="pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
              <span class="font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">Rp 162.000</span>
              <a href="../nota/Nota.html" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal font-label text-label-sm hover:bg-light-surface-variant transition-colors duration-state-change">
                <span data-design-text-token="label-sm">Lihat Nota</span>
              </a>
            </footer>
          </article>

          <!-- Completed 3 -->
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-md shadow-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-1">
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">INV-2404 • 4 Des, 15:05</span>
                <h2 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Koperasi Sejahtera</h2>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">4 jenis barang • 28 pak/botol</p>
              </div>
              <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-success-container text-on-success-container shrink-0">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan Selesai</span>
              </span>
            </header>
            <footer class="pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
              <span class="font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">Rp 394.000</span>
              <a href="../nota/Nota.html" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal font-label text-label-sm hover:bg-light-surface-variant transition-colors duration-state-change">
                <span data-design-text-token="label-sm">Lihat Nota</span>
              </a>
            </footer>
          </article>
        </div>
      </section>

    </main>

    <!-- Mobile Bottom Navigation -->
    <nav aria-label="Navigasi bawah" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-light-surface-container-lowest border-t border-light-outline-variant">
      <div class="grid grid-cols-4 h-16">
        <a href="../beranda/Beranda.html" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">group</span>
          <span class="font-label text-label-sm" data-design-text-token="label-sm">Beranda</span>
        </a>
        <a href="../katalog-produk/KatalogProduk.html" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
          <span class="font-label text-label-sm" data-design-text-token="label-sm">Katalog</span>
        </a>
        <a href="../pesanan/Pesanan.html" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 text-light-primary">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">receipt_long</span>
          <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan</span>
        </a>
        <a href="../nota/Nota.html" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">description</span>
          <span class="font-label text-label-sm" data-design-text-token="label-sm">Nota</span>
        </a>
      </div>
    </nav>

    <!-- Modal Tambah / Edit Pesanan Masuk -->
    <div id="order-modal" role="dialog" aria-modal="true" aria-labelledby="order-modal-title" class="hidden fixed inset-0 z-50 bg-light-on-surface/40 flex items-center justify-center p-gutter-md">
      <div class="w-full max-w-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-lg">
        <header class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-surface-container">
          <h2 id="order-modal-title" class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Tambah Pesanan Masuk</h2>
          <button id="btn-close-modal" type="button" aria-label="Tutup formulir" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
          </button>
        </header>

        <form id="order-form" class="flex flex-col gap-gutter-md">
          <div class="flex flex-col gap-1.5">
            <label for="input-customer" class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Pelanggan</label>
            <select id="input-customer" class="w-full px-3.5 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="Toko Berkah Jaya">Toko Berkah Jaya</option>
              <option value="Warung Bu Sari">Warung Bu Sari</option>
              <option value="Minimarket Harapan">Minimarket Harapan</option>
              <option value="Agen Sembako Maju">Agen Sembako Maju</option>
              <option value="Toko Sinar Pagi">Toko Sinar Pagi</option>
              <option value="Warung Pak Hendra">Warung Pak Hendra</option>
              <option value="Koperasi Sejahtera">Koperasi Sejahtera</option>
              <option value="Toko Sumber Rejeki">Toko Sumber Rejeki</option>
            </select>
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="input-product" class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Produk</label>
            <select id="input-product" class="w-full px-3.5 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="Tisu See-U Facial 250s" data-price="12500" data-unit="pak">Tisu See-U Facial 250s (Rp 12.500)</option>
              <option value="Tisu Multi Pop Up 200s" data-price="9500" data-unit="pak">Tisu Multi Pop Up 200s (Rp 9.500)</option>
              <option value="Tisu Livi Eco Facial 150s" data-price="8000" data-unit="pak">Tisu Livi Eco Facial 150s (Rp 8.000)</option>
              <option value="Tisu Momo Travel Pack" data-price="6500" data-unit="pak">Tisu Momo Travel Pack (Rp 6.500)</option>
              <option value="Tisu Pulpies Soft 200s" data-price="10000" data-unit="pak">Tisu Pulpies Soft 200s (Rp 10.000)</option>
              <option value="Tisu Montis Facial 250s" data-price="13000" data-unit="pak">Tisu Montis Facial 250s (Rp 13.000)</option>
              <option value="Tisu Pascoy Smart Pack" data-price="7500" data-unit="pak">Tisu Pascoy Smart Pack (Rp 7.500)</option>
              <option value="Tisu Tessa Facial 260s" data-price="14500" data-unit="pak">Tisu Tessa Facial 260s (Rp 14.500)</option>
              <option value="Tisu Jolly Culinary Towel" data-price="11000" data-unit="roll">Tisu Jolly Culinary Towel (Rp 11.000)</option>
              <option value="Cleanex Cuci Piring 800ml" data-price="14000" data-unit="botol">Cleanex Cuci Piring 800ml (Rp 14.000)</option>
              <option value="Cleanex Cuci Piring Refill 750ml" data-price="11500" data-unit="pouch">Cleanex Cuci Piring Refill 750ml (Rp 11.500)</option>
              <option value="Cleanex Detergen Cair 1L" data-price="21000" data-unit="botol">Cleanex Detergen Cair 1L (Rp 21.000)</option>
              <option value="Cleanex Detergen Bubuk 900g" data-price="18500" data-unit="pak">Cleanex Detergen Bubuk 900g (Rp 18.500)</option>
            </select>
          </div>

          <div class="grid grid-cols-2 gap-gutter-sm items-end">
            <div class="flex flex-col gap-1.5">
              <label for="input-qty" class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Jumlah</label>
              <input id="input-qty" type="number" min="1" value="10" class="w-full px-3.5 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
            <div class="px-3.5 py-2.5 rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Estimasi Total</span>
              <span id="modal-total-preview" class="font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">Rp 125.000</span>
            </div>
          </div>

          <footer class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
            <button id="btn-cancel-modal" type="button" class="px-gutter-md py-2.5 rounded-md bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change">
              <span class="font-label text-label-lg" data-design-text-token="label-lg">Batal</span>
            </button>
            <button id="btn-save-order" type="submit" class="px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
              <span class="font-label text-label-lg" data-design-text-token="label-lg">Simpan Pesanan</span>
            </button>
          </footer>
        </form>
      </div>
    </div>

  </div>

  <script>
    const tabMasuk = document.getElementById('tab-masuk');
    const tabSelesai = document.getElementById('tab-selesai');
    const panelMasuk = document.getElementById('panel-masuk');
    const panelSelesai = document.getElementById('panel-selesai');

    function activateTab(activeTab, inactiveTab, activePanel, inactivePanel) {
      activeTab.setAttribute('aria-selected', 'true');
      activeTab.setAttribute('tabindex', '0');
      activeTab.classList.add('bg-light-primary', 'text-light-on-primary');
      activeTab.classList.remove('text-light-on-surface-variant');

      inactiveTab.setAttribute('aria-selected', 'false');
      inactiveTab.setAttribute('tabindex', '-1');
      inactiveTab.classList.remove('bg-light-primary', 'text-light-on-primary');
      inactiveTab.classList.add('text-light-on-surface-variant');

      activePanel.removeAttribute('hidden');
      activePanel.classList.remove('hidden');
      inactivePanel.setAttribute('hidden', '');
      inactivePanel.classList.add('hidden');
    }

    tabMasuk.addEventListener('click', () => activateTab(tabMasuk, tabSelesai, panelMasuk, panelSelesai));
    tabSelesai.addEventListener('click', () => activateTab(tabSelesai, tabMasuk, panelSelesai, panelMasuk));

    const modal = document.getElementById('order-modal');
    const modalTitle = document.getElementById('order-modal-title');
    const orderForm = document.getElementById('order-form');
    const inputCustomer = document.getElementById('input-customer');
    const inputProduct = document.getElementById('input-product');
    const inputQty = document.getElementById('input-qty');
    const totalPreview = document.getElementById('modal-total-preview');

    let editingCard = null;
    let nextInvoiceNum = 2410;

    function formatRupiah(num) {
      return 'Rp ' + num.toLocaleString('id-ID');
    }

    function updatePreview() {
      const opt = inputProduct.options[inputProduct.selectedIndex];
      const price = Number(opt.getAttribute('data-price') || 0);
      const qty = Math.max(1, Number(inputQty.value || 1));
      totalPreview.textContent = formatRupiah(price * qty);
    }

    function openModal(card) {
      editingCard = card || null;
      if (editingCard) {
        modalTitle.textContent = 'Edit Pesanan Masuk';
        inputCustomer.value = editingCard.getAttribute('data-customer') || 'Toko Berkah Jaya';
        inputProduct.value = editingCard.getAttribute('data-product') || 'Tisu See-U Facial 250s';
        inputQty.value = editingCard.getAttribute('data-qty') || '10';
      } else {
        modalTitle.textContent = 'Tambah Pesanan Masuk';
        inputCustomer.selectedIndex = 0;
        inputProduct.selectedIndex = 0;
        inputQty.value = '10';
      }
      updatePreview();
      modal.classList.remove('hidden');
    }

    function closeModal() {
      modal.classList.add('hidden');
      editingCard = null;
    }

    document.getElementById('btn-add-order').addEventListener('click', () => openModal(null));
    document.getElementById('btn-close-modal').addEventListener('click', closeModal);
    document.getElementById('btn-cancel-modal').addEventListener('click', closeModal);
    inputProduct.addEventListener('change', updatePreview);
    inputQty.addEventListener('input', updatePreview);

    panelMasuk.addEventListener('click', (e) => {
      const editBtn = e.target.closest('.btn-edit-order');
      if (editBtn) {
        openModal(editBtn.closest('article'));
      }
    });

    orderForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const customer = inputCustomer.value;
      const opt = inputProduct.options[inputProduct.selectedIndex];
      const product = opt.value;
      const price = Number(opt.getAttribute('data-price') || 0);
      const unit = opt.getAttribute('data-unit') || 'pak';
      const qty = Math.max(1, Number(inputQty.value || 1));
      const totalStr = formatRupiah(price * qty);
      const summaryStr = `${product} • ${qty} ${unit}`;

      if (editingCard) {
        editingCard.setAttribute('data-customer', customer);
        editingCard.setAttribute('data-product', product);
        editingCard.setAttribute('data-qty', String(qty));
        editingCard.setAttribute('data-price', String(price));
        editingCard.querySelector('.order-customer').textContent = customer;
        editingCard.querySelector('.order-summary').textContent = summaryStr;
        editingCard.querySelector('.order-total').textContent = totalStr;
      } else {
        const inv = 'INV-' + nextInvoiceNum++;
        const card = document.createElement('article');
        card.setAttribute('data-order-id', inv);
        card.setAttribute('data-customer', customer);
        card.setAttribute('data-product', product);
        card.setAttribute('data-qty', String(qty));
        card.setAttribute('data-price', String(price));
        card.setAttribute('data-component-id', 'card-action');
        card.setAttribute('data-component-type', 'card');
        card.setAttribute('data-component-variant', 'action');
        card.className = 'h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-md shadow-sm';
        card.innerHTML = `
          <header class="flex items-start justify-between gap-gutter-sm">
            <div class="flex flex-col gap-1">
              <span class="order-meta font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">${inv} • Baru saja</span>
              <h2 class="order-customer font-title text-title-md text-light-on-surface" data-design-text-token="title-md">${customer}</h2>
              <p class="order-summary font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">${summaryStr}</p>
            </div>
            <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-warning-container text-on-warning-container shrink-0">
              <span class="font-label text-label-sm" data-design-text-token="label-sm">Pesanan Masuk</span>
            </span>
          </header>
          <footer class="pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
            <span class="order-total font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">${totalStr}</span>
            <div class="flex items-center gap-gutter-xs">
              <button type="button" class="btn-edit-order inline-flex items-center gap-1 px-3 py-2 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Edit</span>
              </button>
              <a href="../nota/Nota.html" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal hover:bg-light-surface-variant transition-colors duration-state-change">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">Lihat Nota</span>
              </a>
            </div>
          </footer>
        `;
        panelMasuk.prepend(card);
        activateTab(tabMasuk, tabSelesai, panelMasuk, panelSelesai);
      }
      closeModal();
    });
  </script>


</body></html>