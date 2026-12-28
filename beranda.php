<?php
// Data dummy pelanggan (biasanya data ini dipanggil dari database)
$customers = [
    ['name' => 'Toko Berkah Jaya', 'address' => 'Jl. Merdeka No. 14', 'type' => 'Grosir', 'color' => 'bg-soft-teal text-on-soft-teal'],
    ['name' => 'Warung Bu Sari', 'address' => 'Pasar Baru Blok B', 'type' => 'Harian', 'color' => 'bg-light-secondary-container text-light-on-secondary-container'],
    ['name' => 'Minimarket Harapan', 'address' => 'Jl. Sudirman No. 88', 'type' => 'Retail', 'color' => 'bg-soft-teal text-on-soft-teal'],
    ['name' => 'Agen Sembako Maju', 'address' => 'Jl. Diponegoro No. 5', 'type' => 'Grosir', 'color' => 'bg-success-container text-on-success-container'],
    ['name' => 'Toko Sinar Pagi', 'address' => 'Komplek Ruko Asri', 'type' => 'Retail', 'color' => 'bg-light-secondary-container text-light-on-secondary-container'],
    ['name' => 'Warung Pak Hendra', 'address' => 'Jl. Melati No. 22', 'type' => 'Harian', 'color' => 'bg-soft-teal text-on-soft-teal'],
    ['name' => 'Koperasi Sejahtera', 'address' => 'Jl. Ahmad Yani No. 9', 'type' => 'Instansi', 'color' => 'bg-success-container text-on-success-container'],
    ['name' => 'Toko Sumber Rejeki', 'address' => 'Pasar Lama Kios 12', 'type' => 'Grosir', 'color' => 'bg-light-secondary-container text-light-on-secondary-container'],
];

// Fungsi untuk membuat inisial otomatis dari 2 kata pertama
function getInitials($name) {
    $words = explode(' ', trim($name));
    $initials = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $initials .= strtoupper(substr($w, 0, 1));
    }
    return $initials;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda — SariNiaga</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    /** @type {import('tailwindcss').Config} */
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'success': '#236B4E', 'on-success': '#FFFFFF',
            'success-container': '#E1F3EA', 'on-success-container': '#134732',
            'soft-teal': '#E6F1F3', 'on-soft-teal': '#0B525A',
            'light-primary': '#0B525A', 'light-on-primary': '#FFFFFF',
            'light-primary-container': '#2D6A73',
            'light-secondary': '#8D4E29', 'light-secondary-container': '#FFEDE6', 'light-on-secondary-container': '#703714',
            'light-surface': '#F7FAFB', 'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F1F4F5', 'light-surface-container': '#EBEEEF',
            'light-on-surface': '#181C1D', 'light-surface-variant': '#DBE4E6',
            'light-on-surface-variant': '#40484A', 'light-outline-variant': '#D5DFE1',
          },
          borderRadius: { 'sm': '8px', 'DEFAULT': '12px', 'md': '12px', 'lg': '16px', 'full': '9999px' },
          spacing: { 'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px', 'gutter-xl': '32px' },
          fontFamily: {
            'headline': ['"DM Sans"', 'sans-serif'],
            'title': ['"DM Sans"', 'sans-serif'],
            'body': ['"Instrument Sans"', 'sans-serif'],
            'label': ['"Instrument Sans"', 'sans-serif'],
          },
          fontSize: {
            'headline-lg': ['24px', { lineHeight: '30px', fontWeight: '700' }],
            'headline-md': ['20px', { lineHeight: '26px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '22px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', fontWeight: '500' }],
          }
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">

    <!-- Desktop Navigation -->
    <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-9 h-9 rounded-md bg-soft-teal text-on-soft-teal flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
          </div>
          <span class="font-headline text-headline-md text-light-on-surface">SariNiaga</span>
        </div>

        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-xs">
          <a href="#" aria-current="page" class="px-gutter-md py-2 rounded-md bg-soft-teal text-on-soft-teal transition-colors">
            <span class="font-label text-label-lg">Beranda</span>
          </a>
          <a href="#" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors">
            <span class="font-label text-label-lg">Katalog Produk</span>
          </a>
          <a href="#" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors">
            <span class="font-label text-label-lg">Pesanan</span>
          </a>
          <a href="#" class="px-gutter-md py-2 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors">
            <span class="font-label text-label-lg">Nota</span>
          </a>
        </nav>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-gutter-md md:px-gutter-lg pt-gutter-lg pb-24 md:pb-gutter-xl flex flex-col gap-gutter-lg">

      <!-- Page Title & Search -->
      <section class="flex flex-col gap-gutter-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Daftar Pelanggan</h1>
            <p id="customer-count" class="font-body text-body-md text-light-on-surface-variant"><?= count($customers) ?> pelanggan aktif terdaftar</p>
          </div>

          <button id="btn-add-customer" type="button" class="self-start sm:self-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span class="font-label text-label-lg">Tambah Pelanggan</span>
          </button>
        </div>

        <div class="w-full md:w-80 relative">
          <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
          <input id="customer-search" type="search" placeholder="Cari nama pelanggan..." class="w-full pl-10 pr-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 transition-colors">
        </div>
      </section>

      <!-- Customer List Dinamis -->
      <section aria-label="Daftar nama pelanggan">
        <ul id="customer-list" class="divide-y divide-light-outline-variant rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm">
          
          <?php foreach ($customers as $customer): ?>
          <li data-customer="<?= htmlspecialchars(strtolower($customer['name'])) ?>" class="px-gutter-md py-3.5 flex items-center justify-between gap-gutter-sm hover:bg-light-surface-container-low transition-colors">
            <a href="#" class="flex-1 flex items-center justify-between gap-gutter-sm min-w-0">
              <div class="flex items-center gap-gutter-md min-w-0">
                <div class="w-10 h-10 rounded-full <?= $customer['color'] ?> flex items-center justify-center shrink-0">
                  <span class="font-title text-title-md"><?= getInitials($customer['name']) ?></span>
                </div>
                <div class="flex flex-col min-w-0">
                  <span class="font-title text-title-md text-light-on-surface"><?= htmlspecialchars($customer['name']) ?></span>
                  <span class="font-body text-body-md text-light-on-surface-variant"><?= htmlspecialchars($customer['address']) ?> • <?= htmlspecialchars($customer['type']) ?></span>
                </div>
              </div>
              <span class="material-symbols-outlined text-light-on-surface-variant text-[20px] shrink-0" aria-hidden="true">chevron_right</span>
            </a>
          </li>
          <?php endforeach; ?>

        </ul>

        <p id="empty-customer" class="hidden text-center py-8 font-body text-body-md text-light-on-surface-variant">
          Nama pelanggan tidak ditemukan.
        </p>
      </section>

    </main>

    <!-- Mobile Bottom Navigation -->
    <nav aria-label="Navigasi bawah" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-light-surface-container-lowest border-t border-light-outline-variant">
      <div class="grid grid-cols-4 h-16">
        <a href="#" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 text-light-primary">
          <span class="font-label text-label-sm">Beranda</span>
        </a>
        <a href="#" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
          <span class="font-label text-label-sm">Katalog</span>
        </a>
        <a href="#" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">receipt_long</span>
          <span class="font-label text-label-sm">Pesanan</span>
        </a>
        <a href="#" class="flex flex-col items-center justify-center gap-0.5 text-light-on-surface-variant hover:text-light-on-surface">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">description</span>
          <span class="font-label text-label-sm">Nota</span>
        </a>
      </div>
    </nav>

  </div>

  <script>
    // Fitur Live Search Interaktif
    const searchInput = document.getElementById('customer-search');
    const items = document.querySelectorAll('#customer-list > li');
    const emptyMsg = document.getElementById('empty-customer');

    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        let visible = 0;
        items.forEach((li) => {
          const name = li.getAttribute('data-customer') || '';
          const match = name.includes(q);
          li.classList.toggle('hidden', !match);
          if (match) visible++;
        });
        emptyMsg.classList.toggle('hidden', visible > 0);
      });
    }
  </script>
</body>
</html>