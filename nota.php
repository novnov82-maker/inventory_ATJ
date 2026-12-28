<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nota Transaksi — SariNiaga</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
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
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@500;600;700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }

    @media print {
      @page {
        size: A4 portrait;
        margin: 12mm;
      }

      body {
        background: #FFFFFF !important;
        color: #181C1D !important;
      }

      .no-print {
        display: none !important;
      }

      body.printing-pdf #pdf-modal {
        display: block !important;
        position: static !important;
        inset: auto !important;
        background: transparent !important;
        padding: 0 !important;
      }

      body.printing-pdf #pdf-modal-card {
        max-width: 100% !important;
        max-height: none !important;
        overflow: visible !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
      }

      body.printing-pdf #pdf-sheet-container {
        background: #FFFFFF !important;
        border: none !important;
        padding: 0 !important;
      }

      body.printing-pdf #pdf-sheet {
        box-shadow: none !important;
        border-color: #D5DFE1 !important;
      }

      body.printing-pdf main > :not(#pdf-modal) {
        display: none !important;
      }

      body:not(.printing-pdf) #receipt-card {
        max-width: 100% !important;
        box-shadow: none !important;
        border-color: #D5DFE1 !important;
      }
    }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">

    <!-- Shared Responsive Top Header -->
    <header class="no-print sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-9 h-9 rounded-md bg-soft-teal text-on-soft-teal flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
          </div>
          <span class="font-headline text-headline-md text-light-on-surface">SariNiaga</span>
        </div>

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-xs">
          <a href="../beranda/Beranda.html" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change">
            <span class="font-label text-label-lg">Beranda</span>
          </a>
          <a href="../katalog-produk/KatalogProduk.html" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change">
            <span class="font-label text-label-lg">Katalog Produk</span>
          </a>
          <a href="../pesanan/Pesanan.html" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change">
            <span class="font-label text-label-lg">Pesanan</span>
          </a>
          <a href="../nota/Nota.html" aria-current="page" class="px-gutter-md py-2 rounded-md bg-soft-teal text-on-soft-teal transition-colors duration-state-change">
            <span class="font-label text-label-lg">Nota</span>
          </a>
        </nav>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-gutter-md md:px-gutter-lg pt-gutter-lg pb-24 md:pb-gutter-xl flex flex-col items-center gap-gutter-lg">

      <!-- Page Header -->
      <div class="no-print w-full max-w-lg flex items-center justify-between gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="../pesanan/Pesanan.html" aria-label="Kembali ke daftar pesanan" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
          </a>
          <h1 class="font-headline text-headline-md sm:text-headline-lg text-light-on-surface truncate">Nota Transaksi</h1>
        </div>
        <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-warning-container text-on-warning-container shrink-0">
          <span class="font-label text-label-sm">Pesanan Masuk</span>
        </span>
      </div>

      <!-- Notifikasi Feedback -->
      <div id="print-feedback" role="status" aria-live="polite" class="no-print hidden w-full max-w-lg rounded-md bg-success-container text-on-success-container border border-success/20 px-gutter-md py-3 font-body text-body-md"></div>

      <!-- Realistic Thermal Receipt Paper Card -->
      <article id="receipt-card" class="w-full max-w-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-4 sm:p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
        <header class="text-center flex flex-col items-center gap-1 pb-gutter-md border-b border-dashed border-light-outline-variant">
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-soft-teal text-on-soft-teal font-label text-label-sm mb-1">STRUK RESMI DISTRIBUSI</span>
          <h2 class="font-headline text-headline-md text-light-on-surface tracking-tight">AMANDA TISU JAYA</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Distributor Tisu &amp; Kebersihan Grosir</p>
          <p class="font-body text-body-md text-light-on-surface-variant">Jl. Soekarno Hatta No. 128, Bandung</p>
          <p class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums break-words">Telp/WA: 0812-3456-7890 • NPWP: 09.876.543.2-423.000</p>
        </header>

        <!-- Transaction & Customer Tax/ID Metadata -->
        <section aria-label="Informasi transaksi dan pelanggan" class="flex flex-col gap-1.5 pb-gutter-md border-b border-dashed border-light-outline-variant">
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">No. Nota</span>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums">INV-2409</span>
          </div>
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">Tanggal</span>
            <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">07 Des 2026, 10:15 WIB</span>
          </div>
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">Pelanggan</span>
            <span class="font-title text-title-md text-light-on-surface text-right">Toko Berkah Jaya</span>
          </div>
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">ID Pelanggan</span>
            <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">PLG-014 (Mitra Grosir)</span>
          </div>
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">NPWP / NIK</span>
            <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">01.234.567.8-423.000</span>
          </div>
        </section>

        <!-- Itemized Carton Breakdown -->
        <section aria-label="Rincian karton barang" class="flex flex-col gap-3 pb-gutter-md border-b border-dashed border-light-outline-variant">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Rincian Karton</span>
            <span class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Jumlah</span>
          </div>

          <div class="flex items-start justify-between gap-gutter-sm">
            <div class="flex flex-col min-w-0">
              <span class="font-body text-body-md text-light-on-surface">Tisu See-U Facial 250s</span>
              <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">10 Ktn (400 pak) x Rp 125.000</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">Rp 1.250.000</span>
          </div>

          <div class="flex items-start justify-between gap-gutter-sm">
            <div class="flex flex-col min-w-0">
              <span class="font-body text-body-md text-light-on-surface">Tisu Tessa Facial 260s</span>
              <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">6 Ktn (240 pak) x Rp 145.000</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">Rp 870.000</span>
          </div>

          <div class="flex items-start justify-between gap-gutter-sm">
            <div class="flex flex-col min-w-0">
              <span class="font-body text-body-md text-light-on-surface">Cleanex Cuci Piring 800ml</span>
              <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">5 Ktn (60 pch) x Rp 140.000</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">Rp 700.000</span>
          </div>

          <div class="flex items-start justify-between gap-gutter-sm">
            <div class="flex flex-col min-w-0">
              <span class="font-body text-body-md text-light-on-surface">Cleanex Detergen Cair 1L</span>
              <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">3 Ktn (36 btl) x Rp 210.000</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">Rp 630.000</span>
          </div>
        </section>

        <!-- Wholesale Discount & Free Shipping Summary -->
        <section aria-label="Ringkasan biaya" class="flex flex-col gap-2">
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">Subtotal (24 Karton)</span>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums">Rp 3.450.000</span>
          </div>
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">Diskon Grosir (5%)</span>
            <span class="font-mono text-mono-md text-success tabular-nums">-Rp 172.500</span>
          </div>
          <div class="flex items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-xs flex-wrap">
              <span class="font-body text-body-md text-light-on-surface-variant">Ongkos Kirim</span>
              <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Gratis Ongkir</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums">Rp 0</span>
          </div>
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">Metode Pembayaran</span>
            <span class="font-body text-body-md text-light-on-surface">Transfer / Tunai</span>
          </div>
          <div class="pt-gutter-sm mt-1 border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <span class="font-title text-title-md text-light-on-surface">Total Bayar</span>
            <span class="font-mono text-headline-md text-light-primary tabular-nums">Rp 3.277.500</span>
          </div>
        </section>

        <!-- Responsive Action Buttons -->
        <div class="no-print pt-gutter-sm border-t border-dashed border-light-outline-variant grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm">
          <button id="btn-cetak-pdf" type="button" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">picture_as_pdf</span>
            <span class="font-label text-label-lg">Cetak PDF</span>
          </button>

          <button id="btn-share-wa" type="button" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 rounded-md bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">share</span>
            <span class="font-label text-label-lg">Kirim WA</span>
          </button>

          <button id="btn-cetak-thermal" type="button" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 rounded-md bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-soft-teal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">bluetooth_connected</span>
            <span class="font-label text-label-lg">Thermal</span>
          </button>
        </div>
      </article>
    </main>

    <!-- Mobile Bottom Navigation -->
    <nav aria-label="Navigasi bawah" class="no-print md:hidden fixed bottom-0 inset-x-0 z-30 bg-light-surface-container-lowest border-t border-light-outline-variant">
      <div class="grid grid-cols-4 h-16">
        <a href="../beranda/Beranda.html" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">group</span>
          <span class="font-label text-label-sm">Beranda</span>
        </a>
        <a href="../katalog-produk/KatalogProduk.html" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
          <span class="font-label text-label-sm">Katalog</span>
        </a>
        <a href="../pesanan/Pesanan.html" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">receipt_long</span>
          <span class="font-label text-label-sm">Pesanan</span>
        </a>
        <a href="../nota/Nota.html" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 text-light-primary">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">description</span>
          <span class="font-label text-label-sm">Nota</span>
        </a>
      </div>
    </nav>

    <!-- Modal Pratinjau File PDF -->
    <div id="pdf-modal" role="dialog" aria-modal="true" aria-labelledby="pdf-modal-title" class="hidden fixed inset-0 z-50 bg-light-on-surface/40 flex items-center justify-center p-3 sm:p-gutter-md">
      <div id="pdf-modal-card" class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-4 sm:p-gutter-lg flex flex-col gap-gutter-md shadow-lg">
        <header class="no-print flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-surface-container">
          <div class="flex items-center gap-gutter-sm min-w-0">
            <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">picture_as_pdf</span>
            <h2 id="pdf-modal-title" class="font-headline text-headline-md text-light-on-surface truncate">Nota_INV-2409.pdf</h2>
          </div>
          <button id="btn-close-pdf" type="button" aria-label="Tutup pratinjau PDF" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
          </button>
        </header>

        <!-- Simulated PDF Document Sheet -->
        <div id="pdf-sheet-container" class="rounded-md bg-light-surface-container-low border border-light-outline-variant p-3 sm:p-gutter-md flex flex-col gap-gutter-sm">
          <div id="pdf-sheet" class="rounded-sm bg-light-surface-container-lowest border border-light-outline-variant p-3 sm:p-gutter-md flex flex-col gap-gutter-sm shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2 pb-gutter-sm border-b border-light-surface-container">
              <div>
                <p class="font-title text-title-md text-light-on-surface">AMANDA TISU JAYA</p>
                <p class="font-body text-body-md text-light-on-surface-variant">Jl. Soekarno Hatta No. 128, Bandung</p>
              </div>
              <div class="sm:text-right">
                <p class="font-mono text-mono-md text-light-primary tabular-nums">INV-2409</p>
                <p class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">07 Des 2026</p>
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-1">
              <span class="font-body text-body-md text-light-on-surface-variant">Kepada (PLG-014):</span>
              <span class="font-title text-title-md text-light-on-surface">Toko Berkah Jaya</span>
            </div>

            <div class="border-t border-b border-light-surface-container py-2 flex flex-col gap-1.5">
              <div class="flex items-start justify-between gap-2 font-mono text-mono-sm text-light-on-surface tabular-nums">
                <span>10 Ktn Tisu See-U Facial 250s</span>
                <span class="shrink-0">Rp 1.250.000</span>
              </div>
              <div class="flex items-start justify-between gap-2 font-mono text-mono-sm text-light-on-surface tabular-nums">
                <span>6 Ktn Tisu Tessa Facial 260s</span>
                <span class="shrink-0">Rp 870.000</span>
              </div>
              <div class="flex items-start justify-between gap-2 font-mono text-mono-sm text-light-on-surface tabular-nums">
                <span>5 Ktn Cleanex Cuci Piring 800ml</span>
                <span class="shrink-0">Rp 700.000</span>
              </div>
              <div class="flex items-start justify-between gap-2 font-mono text-mono-sm text-light-on-surface tabular-nums">
                <span>3 Ktn Cleanex Detergen Cair 1L</span>
                <span class="shrink-0">Rp 630.000</span>
              </div>
              <div class="flex items-start justify-between gap-2 font-mono text-mono-sm text-success tabular-nums pt-1 border-t border-light-surface-container">
                <span>Diskon Grosir (5%)</span>
                <span class="shrink-0">-Rp 172.500</span>
              </div>
              <div class="flex items-start justify-between gap-2 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                <span>Ongkos Kirim (Gratis Ongkir)</span>
                <span class="shrink-0">Rp 0</span>
              </div>
            </div>

            <div class="flex items-center justify-between gap-2 pt-1">
              <span class="font-title text-title-md text-light-on-surface">Total Bayar</span>
              <span class="font-mono text-title-md text-light-primary tabular-nums">Rp 3.277.500</span>
            </div>
          </div>
          <p class="no-print font-label text-label-sm text-light-on-surface-variant text-center">Halaman 1 dari 1 • Format A4</p>
        </div>

        <footer class="no-print flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-gutter-sm">
          <button id="btn-cancel-pdf" type="button" class="px-gutter-md py-2.5 rounded-md bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change">
            <span class="font-label text-label-lg">Tutup</span>
          </button>
          <button id="btn-confirm-pdf" type="button" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
            <span class="font-label text-label-lg">Cetak / Simpan PDF</span>
          </button>
        </footer>
      </div>
    </div>

    <!-- Modal Cetak Thermal Bluetooth -->
    <div id="thermal-modal" role="dialog" aria-modal="true" aria-labelledby="thermal-modal-title" class="no-print hidden fixed inset-0 z-50 bg-light-on-surface/40 flex items-center justify-center p-3 sm:p-gutter-md">
      <div class="w-full max-w-md max-h-[90vh] overflow-y-auto rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-4 sm:p-gutter-lg flex flex-col gap-gutter-md shadow-lg">
        <header class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-surface-container">
          <div class="flex items-center gap-gutter-sm min-w-0">
            <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">bluetooth_connected</span>
            <h2 id="thermal-modal-title" class="font-headline text-headline-md text-light-on-surface truncate">Cetak Thermal Bluetooth</h2>
          </div>
          <button id="btn-close-thermal" type="button" aria-label="Tutup panel thermal" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
          </button>
        </header>

        <div class="flex flex-col gap-gutter-sm">
          <label for="select-printer" class="font-label text-label-sm text-light-on-surface-variant">Perangkat Printer Bluetooth</label>
          <select id="select-printer" class="w-full px-3.5 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="ZKC-5802 Mobile POS">ZKC-5802 Mobile POS (Sinkron)</option>
            <option value="RPP02N-58mm">RPP02N-58mm (Siap)</option>
            <option value="Xprinter XP-58IIH">Xprinter XP-58IIH (Siap)</option>
          </select>
        </div>

        <!-- 58mm Thermal Strip Preview -->
        <div class="rounded-md bg-light-surface-container-low border border-light-outline-variant p-3 sm:p-gutter-md flex justify-center">
          <div class="w-full max-w-[256px] rounded-sm bg-light-surface-container-lowest border border-dashed border-light-outline-variant p-3.5 flex flex-col gap-1.5 font-mono text-mono-sm text-light-on-surface">
            <p class="text-center font-medium">AMANDA TISU JAYA</p>
            <p class="text-center text-light-on-surface-variant">INV-2409 | 07/12/26 10:15</p>
            <p class="border-t border-dashed border-light-outline-variant pt-1.5">Plg: Toko Berkah Jaya (PLG-014)</p>
            <div class="border-t border-b border-dashed border-light-outline-variant py-1.5 flex flex-col gap-1 tabular-nums">
              <div class="flex justify-between gap-2"><span>See-U 250s x10 Ktn</span><span>1.250.000</span></div>
              <div class="flex justify-between gap-2"><span>Tessa 260s x6 Ktn</span><span>870.000</span></div>
              <div class="flex justify-between gap-2"><span>Cleanex Piring x5 Ktn</span><span>700.000</span></div>
              <div class="flex justify-between gap-2"><span>Cleanex Baju x3 Ktn</span><span>630.000</span></div>
              <div class="flex justify-between gap-2 text-success"><span>Diskon Grosir 5%</span><span>-172.500</span></div>
              <div class="flex justify-between gap-2"><span>Gratis Ongkir</span><span>0</span></div>
            </div>
            <div class="flex justify-between font-medium pt-0.5 tabular-nums">
              <span>TOTAL</span>
              <span>Rp 3.277.500</span>
            </div>
            <p class="text-center text-light-on-surface-variant pt-1">Verifikasi: ATJ-2409-VERIFIED</p>
          </div>
        </div>

        <footer class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-gutter-sm">
          <button id="btn-cancel-thermal" type="button" class="px-gutter-md py-2.5 rounded-md bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change">
            <span class="font-label text-label-lg">Batal</span>
          </button>
          <button id="btn-confirm-thermal" type="button" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>
            <span class="font-label text-label-lg">Cetak Struk Sekarang</span>
          </button>
        </footer>
      </div>
    </div>

  </div>

  <script>
    const feedback = document.getElementById('print-feedback');
    const pdfModal = document.getElementById('pdf-modal');
    const thermalModal = document.getElementById('thermal-modal');
    const selectPrinter = document.getElementById('select-printer');
    const originalTitle = document.title;

    function showFeedback(msg) {
      if (!feedback) return;
      feedback.textContent = msg;
      feedback.classList.remove('hidden');
    }

    function openModal(modal) {
      if (!modal) return;
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
    }

    function closeModal(modal) {
      if (!modal) return;
      modal.classList.add('hidden');
      const anyOpen =
        (pdfModal && !pdfModal.classList.contains('hidden')) ||
        (thermalModal && !thermalModal.classList.contains('hidden'));
      if (!anyOpen) {
        document.body.classList.remove('overflow-hidden');
      }
    }

    function printPdfInvoice() {
      const pdfFileName = 'Nota_INV-2409';
      document.body.classList.add('printing-pdf');
      document.title = pdfFileName;

      window.print();

      setTimeout(() => {
        document.body.classList.remove('printing-pdf');
        document.title = originalTitle;
        closeModal(pdfModal);
        showFeedback('Dialog cetak/simpan PDF untuk Nota_INV-2409.pdf telah dibuka.');
      }, 250);
    }

    document.getElementById('btn-cetak-pdf')?.addEventListener('click', () => openModal(pdfModal));
    document.getElementById('btn-close-pdf')?.addEventListener('click', () => closeModal(pdfModal));
    document.getElementById('btn-cancel-pdf')?.addEventListener('click', () => closeModal(pdfModal));
    document.getElementById('btn-confirm-pdf')?.addEventListener('click', printPdfInvoice);

    pdfModal?.addEventListener('click', (e) => {
      if (e.target === pdfModal) closeModal(pdfModal);
    });

    document.getElementById('btn-share-wa')?.addEventListener('click', () => {
      const pesan = encodeURIComponent(
        'Struk Resmi AMANDA TISU JAYA\nNo. Nota: INV-2409\nPelanggan: Toko Berkah Jaya (PLG-014)\nTotal Bayar: Rp 3.277.500'
      );
      showFeedback('Struk INV-2409 siap dikirim ke WhatsApp Toko Berkah Jaya.');
      window.open(`https://wa.me/6281234567890?text=${pesan}`, '_blank', 'noopener,noreferrer');
    });

    document.getElementById('btn-cetak-thermal')?.addEventListener('click', () => openModal(thermalModal));
    document.getElementById('btn-close-thermal')?.addEventListener('click', () => closeModal(thermalModal));
    document.getElementById('btn-cancel-thermal')?.addEventListener('click', () => closeModal(thermalModal));
    document.getElementById('btn-confirm-thermal')?.addEventListener('click', () => {
      const printer = selectPrinter ? selectPrinter.value : 'Printer Thermal';
      closeModal(thermalModal);
      showFeedback(`Struk INV-2409 berhasil dikirim ke ${printer}.`);
    });

    thermalModal?.addEventListener('click', (e) => {
      if (e.target === thermalModal) closeModal(thermalModal);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (pdfModal && !pdfModal.classList.contains('hidden')) closeModal(pdfModal);
        if (thermalModal && !thermalModal.classList.contains('hidden')) closeModal(thermalModal);
      }
    });
  </script>
</body>
</html>