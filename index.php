<?php
session_start();

// ============================================================================
// 1. LOGOUT HANDLER
// ============================================================================
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// ============================================================================
// 2. KONFIGURASI DATABASE LOGIN (auth_db) & PROSES POST LOGIN
// ============================================================================
$db_host = '127.0.0.1';
$db_name = 'auth_db';
$db_user = 'root';
$db_pass = '';

$error_message   = '';
$success_message = '';
$saved_username  = $_COOKIE['amanda_remember_user'] ?? '';

if (empty($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember_me']);

    if ($username === '' || $password === '') {
        $error_message = 'Username dan kata sandi wajib diisi.';
    } else {
        try {
            $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);

            $stmt = $pdo->prepare('SELECT id, username, password_hash, is_active FROM users WHERE username = :username LIMIT 1');
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            $password_valid = false;
            if ($user) {
                $stored_hash = $user['password_hash'];
                if (hash_equals(strtolower($stored_hash), hash('sha256', $password))) {
                    $password_valid = true;
                } elseif (password_verify($password, $stored_hash)) {
                    $password_valid = true;
                }
            }

            if (!$user || !$password_valid) {
                $error_message = 'Username atau kata sandi salah.';
            } elseif ((int)$user['is_active'] !== 1) {
                $error_message = 'Akun Anda sedang dinonaktifkan. Hubungi administrator.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];

                if ($remember) {
                    setcookie('amanda_remember_user', $user['username'], time() + (86400 * 30), '/');
                } else {
                    setcookie('amanda_remember_user', '', time() - 3600, '/');
                }

                header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
                exit;
            }
        } catch (PDOException $e) {
            $error_message = 'Gagal terhubung ke database auth_db. Pastikan MySQL aktif.';
        }
    }
}

$isLoggedIn = !empty($_SESSION['user_id']);

// ============================================================================
// 3. ENDPOINT CETAK PDF (DOMPDF) — Hanya bisa diakses jika sudah login
// ============================================================================
if ($isLoggedIn && isset($_GET['action']) && $_GET['action'] === 'pdf') {
    $autoloadPath = __DIR__ . '/vendor/autoload.php';
    if (!file_exists($autoloadPath)) {
        http_response_code(500);
        exit('Autoload Dompdf tidak ditemukan. Jalankan: composer require dompdf/dompdf');
    }
    require_once $autoloadPath;

    $host     = 'localhost';
    $user     = 'root';
    $password = '';
    $dbname   = 'amanda_tisu_jaya';
    $conn     = @new mysqli($host, $user, $password, $dbname);

    $id_pesanan = isset($_GET['id']) ? max(1, intval($_GET['id'])) : 1;
    $no_nota    = 'INV-' . str_pad((string)$id_pesanan, 4, '0', STR_PAD_LEFT);

    $data_pesanan = [
        'nama_pelanggan' => 'Toko Berkah Jaya',
        'tanggal'        => '2026-12-07 10:15:00',
        'total_harga'    => 3277500,
    ];
    $items = [
        ['nama_produk' => 'Tisu See-U Facial 250s', 'jumlah' => 10, 'harga_satuan' => 125000, 'subtotal' => 1250000],
        ['nama_produk' => 'Tisu Tessa Facial 260s', 'jumlah' => 6, 'harga_satuan' => 145000, 'subtotal' => 870000],
        ['nama_produk' => 'Cleanex Cuci Piring 800ml', 'jumlah' => 5, 'harga_satuan' => 140000, 'subtotal' => 700000],
        ['nama_produk' => 'Cleanex Detergen Cair 1L', 'jumlah' => 3, 'harga_satuan' => 210000, 'subtotal' => 630000],
    ];

    if (!$conn->connect_error) {
        $stmt = $conn->prepare('SELECT nama_pelanggan, tanggal, total_harga FROM pesanan WHERE id = ?');
        if ($stmt) {
            $stmt->bind_param('i', $id_pesanan);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $res->num_rows > 0) {
                $data_pesanan = $res->fetch_assoc();
                $items = [];
                $stmtItem = $conn->prepare('SELECT nama_produk, jumlah, harga_satuan, subtotal FROM detail_pesanan WHERE pesanan_id = ?');
                if ($stmtItem) {
                    $stmtItem->bind_param('i', $id_pesanan);
                    $stmtItem->execute();
                    $resItem = $stmtItem->get_result();
                    while ($row = $resItem->fetch_assoc()) {
                        $items[] = $row;
                    }
                    $stmtItem->close();
                }
            }
            $stmt->close();
        }
        $conn->close();
    }

    $tanggal        = date('d M Y, H:i', strtotime($data_pesanan['tanggal'])) . ' WIB';
    $nama_pelanggan = htmlspecialchars((string)$data_pesanan['nama_pelanggan'], ENT_QUOTES, 'UTF-8');
    $total_harga    = number_format((float)$data_pesanan['total_harga'], 0, ',', '.');

    $rowsHtml = '';
    foreach ($items as $row) {
        $subtotal_rp     = number_format((float)$row['subtotal'], 0, ',', '.');
        $harga_satuan_rp = number_format((float)$row['harga_satuan'], 0, ',', '.');
        $nama_produk     = htmlspecialchars((string)$row['nama_produk'], ENT_QUOTES, 'UTF-8');
        $jumlah          = (int)$row['jumlah'];
        $rowsHtml .= '
            <tr>
                <td>
                    <span class="item-name">' . $nama_produk . '</span>
                    <span class="item-desc mono">' . $jumlah . ' x Rp ' . $harga_satuan_rp . '</span>
                </td>
                <td class="item-price mono">Rp ' . $subtotal_rp . '</td>
            </tr>';
    }

    $html = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Nota ' . $no_nota . '</title><style>
        body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; color: #181C1D; font-size: 13px; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 1px dashed #70797A; padding-bottom: 12px; margin-bottom: 12px; }
        .badge { background: #E6F1F3; color: #0B525A; padding: 2px 10px; border-radius: 12px; font-size: 10px; font-weight: bold; }
        .info-table, .item-table, .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .info-table td, .item-table td, .summary-table td { padding: 6px 0; }
        .right, .item-price, .summary-value, .info-value { text-align: right; }
        .mono { font-family: "Courier New", Courier, monospace; }
        .item-name { display: block; font-weight: bold; }
        .item-desc { color: #70797A; font-size: 11px; }
        .total-row td { border-top: 1px solid #70797A; font-size: 16px; font-weight: bold; color: #0B525A; padding-top: 10px; }
    </style></head><body><div class="container">
        <div class="header">
            <span class="badge">STRUK RESMI DISTRIBUSI</span>
            <h2>AMANDA TISU JAYA</h2>
            <p>Jl. Soekarno Hatta No. 128, Bandung • 0812-3456-7890</p>
        </div>
        <table class="info-table">
            <tr><td>No. Nota</td><td class="info-value mono">' . $no_nota . '</td></tr>
            <tr><td>Tanggal</td><td class="info-value mono">' . $tanggal . '</td></tr>
            <tr><td>Pelanggan</td><td class="info-value">' . $nama_pelanggan . '</td></tr>
        </table>
        <table class="item-table">
            <tr><th>Rincian Karton</th><th class="right">Jumlah</th></tr>' . $rowsHtml . '
        </table>
        <table class="summary-table">
            <tr><td>Ongkos Kirim</td><td class="summary-value mono">Rp 0</td></tr>
            <tr class="total-row"><td>Total Bayar</td><td class="summary-value mono">Rp ' . $total_harga . '</td></tr>
        </table>
    </div></body></html>';

    $options = new \Dompdf\Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new \Dompdf\Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $nama_file = $no_nota . '_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $data_pesanan['nama_pelanggan']) . '.pdf';
    $dompdf->stream($nama_file, ['Attachment' => 1]);
    exit;
}

// ============================================================================
// 4. DATA DUMMY BERANDA & HELPER
// ============================================================================
$customers = [
    ['name' => 'RM Laksana Panauwan', 'address' => 'Jl. Merdeka No. 14', 'type' => 'Grosir', 'color' => 'bg-soft-teal text-on-soft-teal'],
    ['name' => 'PT Imperial Kosmtika Indonesia', 'address' => 'Pasar Baru Blok B', 'type' => 'Harian', 'color' => 'bg-light-secondary-container text-light-on-secondary-container'],
    ['name' => 'Remesan Cumi', 'address' => 'Jl. Sudirman No. 88', 'type' => 'Retail', 'color' => 'bg-soft-teal text-on-soft-teal'],
    ['name' => 'RM Simpang Raya', 'address' => 'Jl. Kartini', 'type' => 'Grosir', 'color' => 'bg-success-container text-on-success-container'],
    ['name' => 'Bubur Berkah', 'address' => 'Jl.Kedawung', 'type' => 'Retail', 'color' => 'bg-light-secondary-container text-light-on-secondary-container'],
    ['name' => 'Puskesmas Perum Utara', 'address' => 'Jl. Melati No. 22', 'type' => 'Harian', 'color' => 'bg-soft-teal text-on-soft-teal'],
    ['name' => 'PMI Indramayu', 'address' => 'Jl. Ahmad Yani No. 9', 'type' => 'Instansi', 'color' => 'bg-success-container text-on-success-container'],
    ['name' => 'CO Chicken', 'address' => 'Jl.Perjuangan', 'type' => 'Grosir', 'color' => 'bg-light-secondary-container text-light-on-secondary-container'],
];

function getInitials(string $name): string {
    $words = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $initials .= strtoupper(mb_substr($w, 0, 1));
    }
    return $initials;
}

$activeTab = $_GET['tab'] ?? 'beranda';
if (!in_array($activeTab, ['beranda', 'katalog', 'pesanan', 'nota'], true)) {
    $activeTab = 'beranda';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isLoggedIn ? 'Amanda Jaya — Aplikasi Tissue' : 'Login — Amanda Jaya' ?></title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'success': '#236B4E', 'on-success': '#FFFFFF',
            'success-container': '#E1F3EA', 'on-success-container': '#134732',
            'warning': '#8F531B', 'on-warning': '#FFFFFF',
            'warning-container': '#FCEAD9', 'on-warning-container': '#5E330B',
            'soft-teal': '#E6F1F3', 'on-soft-teal': '#0B525A',
            'light-primary': '#0B525A', 'light-on-primary': '#FFFFFF',
            'light-primary-container': '#2D6A73', 'light-on-primary-container': '#FFFFFF',
            'light-secondary': '#8D4E29', 'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#FFEDE6', 'light-on-secondary-container': '#703714',
            'light-error': '#BA1A1A', 'light-on-error': '#FFFFFF',
            'light-error-container': '#FFDAD6', 'light-on-error-container': '#93000A',
            'light-surface': '#F7FAFB', 'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F1F4F5', 'light-surface-container': '#EBEEEF',
            'light-on-surface': '#181C1D', 'light-surface-variant': '#DBE4E6',
            'light-on-surface-variant': '#40484A', 'light-outline-variant': '#D5DFE1',
          },
          borderRadius: { 'sm': '8px', 'DEFAULT': '12px', 'md': '12px', 'lg': '16px', 'xl': '20px', 'full': '9999px' },
          spacing: { 'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px', 'gutter-xl': '32px' },
          fontFamily: {
            'headline': ['"DM Sans"', 'sans-serif'],
            'title': ['"DM Sans"', 'sans-serif'],
            'body': ['"Instrument Sans"', 'sans-serif'],
            'label': ['"Instrument Sans"', 'sans-serif'],
            'mono': ['"DM Mono"', 'monospace'],
          },
          fontSize: {
            'headline-lg': ['24px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '700' }],
            'title-md': ['16px', { lineHeight: '22px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
          },
          transitionDuration: { 'state-change': '150ms' },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@500;600;700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
    @keyframes fadeSlideIn {
      from { opacity: 0; transform: translateY(-6px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fadeSlideIn 0.22s cubic-bezier(0.2, 0, 0, 1) forwards; }
    @media print {
      .no-print { display: none !important; }
      body { background: #FFFFFF !important; }
    }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">

<?php if (!$isLoggedIn): ?>
  <!-- ======================================================================== -->
  <!-- HALAMAN LOGIN                                                            -->
  <!-- ======================================================================== -->
  <div class="min-h-screen flex flex-col justify-center items-center px-gutter-md py-gutter-xl">
    <main class="w-full max-w-md flex flex-col gap-gutter-lg">
      <section aria-labelledby="login-heading" class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg shadow-sm animate-fade-in">
        <header class="flex flex-col items-center text-center gap-gutter-sm">
          <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm flex items-center justify-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBBAeTxivCONaWcdBQWB7wHqjTXamTiRaEY7wo3SNlLYyoq0kv57WddsDWRhIl3xVJTeiokWrOlmkY5VWq8jKFlWymhFO4TKr-ICF3mhDUqLfGxLJMgEesy_NMUpkdzrpyNPw9sM8cG3Z9kcxjQmbFnUrDIYrVpTydJIcf3ms7J7K6M4YULpQMaSf5ZwLccpNvyssOTEgAZI55mTmLp9vRum8LGZpHOVEWAbVYc0e4bSlRNsuIE65t-kg" alt="Logo Amanda Jaya Tissue & Chemical" class="w-full h-full object-cover scale-125">
          </div>
          <div class="flex flex-col gap-1 pt-1">
            <h1 id="login-heading" class="font-headline text-headline-lg text-light-on-surface">Amanda Jaya</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Masuk untuk mengelola stok, pelanggan, dan pesanan penjualan.</p>
          </div>
        </header>

        <?php if (!empty($error_message)): ?>
          <div id="login-feedback" role="alert" class="animate-fade-in flex items-center justify-center gap-2 px-gutter-md py-2.5 rounded-md bg-light-error-container text-light-on-error-container text-sm text-center border border-light-error/20">
            <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
            <span><?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        <?php else: ?>
          <div id="login-feedback" role="status" class="hidden animate-fade-in px-gutter-md py-2.5 rounded-md bg-soft-teal text-on-soft-teal text-sm text-center"></div>
        <?php endif; ?>

        <form id="login-form" method="POST" action="" class="flex flex-col gap-gutter-md" novalidate>
          <input type="hidden" name="login_submit" value="1">
          <div class="flex flex-col gap-1.5">
            <label for="input-username" class="font-label text-label-sm text-light-on-surface-variant">Username</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">person</span>
              <input id="input-username" name="username" type="text" autocomplete="username" required value="<?= htmlspecialchars($_POST['username'] ?? $saved_username, ENT_QUOTES, 'UTF-8') ?>" placeholder="amandaep" class="w-full pl-11 pr-3.5 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-sm focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="input-password" class="font-label text-label-sm text-light-on-surface-variant">Kata Sandi</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">lock</span>
              <input id="input-password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi" class="w-full pl-11 pr-11 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-sm focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <button id="btn-toggle-password" type="button" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container-low">
                <span id="icon-toggle-password" class="material-symbols-outlined text-[20px]">visibility</span>
              </button>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
              <input id="remember-me" name="remember_me" type="checkbox" <?= (!empty($saved_username) || isset($_POST['remember_me'])) ? 'checked' : '' ?> class="w-4 h-4 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary">
              <span class="text-sm text-light-on-surface-variant">Ingat saya</span>
            </label>
            <button id="btn-forgot-password" type="button" class="text-xs font-medium text-light-primary hover:underline">Lupa kata sandi?</button>
          </div>

          <button id="btn-login" type="submit" class="w-full mt-1 inline-flex items-center justify-center gap-2 px-gutter-md py-3 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-all shadow-sm disabled:opacity-70">
            <span id="icon-login" class="material-symbols-outlined text-[20px]">login</span>
            <span id="spinner-login" class="hidden w-5 h-5 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
            <span id="text-login" class="text-sm font-semibold">Masuk ke Aplikasi</span>
          </button>
        </form>
      </section>

      <footer class="text-center">
        <p class="text-xs text-light-on-surface-variant">Amanda Jaya • Tissue &amp; Chemical Management</p>
      </footer>
    </main>
  </div>

  <!-- Modal Lupa Kata Sandi -->
  <div id="forgot-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-sm rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-lg animate-fade-in flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-2">
        <div class="flex items-center gap-2 text-light-primary">
          <span class="material-symbols-outlined text-[22px]">help</span>
          <h2 class="font-title text-title-md text-light-on-surface">Lupa Kata Sandi?</h2>
        </div>
        <button id="btn-close-modal" type="button" class="w-8 h-8 rounded-full inline-flex items-center justify-center text-light-on-surface-variant hover:bg-light-surface-container-low">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>
      <p class="text-sm text-light-on-surface-variant leading-relaxed">
        Sistem ini hanya mengizinkan akun terdaftar (<span class="font-mono font-medium text-light-on-surface">amandaep</span>). Silakan hubungi administrator Amanda Jaya untuk mengatur ulang kata sandi langsung melalui database.
      </p>
      <button id="btn-ok-modal" type="button" class="w-full py-2.5 rounded-md bg-light-primary text-light-on-primary text-sm font-semibold hover:bg-light-primary-container">Mengerti</button>
    </div>
  </div>

  <script>
    const loginForm = document.getElementById('login-form');
    const loginFeedback = document.getElementById('login-feedback');
    const inputUsername = document.getElementById('input-username');
    const inputPassword = document.getElementById('input-password');
    const btnTogglePassword = document.getElementById('btn-toggle-password');
    const iconTogglePassword = document.getElementById('icon-toggle-password');
    const btnLogin = document.getElementById('btn-login');
    const iconLogin = document.getElementById('icon-login');
    const spinnerLogin = document.getElementById('spinner-login');
    const textLogin = document.getElementById('text-login');

    btnTogglePassword.addEventListener('click', () => {
      const isPassword = inputPassword.type === 'password';
      inputPassword.type = isPassword ? 'text' : 'password';
      iconTogglePassword.textContent = isPassword ? 'visibility_off' : 'visibility';
    });

    const forgotModal = document.getElementById('forgot-modal');
    const openModal = () => { forgotModal.classList.remove('hidden'); forgotModal.classList.add('flex'); };
    const closeModal = () => { forgotModal.classList.add('hidden'); forgotModal.classList.remove('flex'); };
    document.getElementById('btn-forgot-password').addEventListener('click', openModal);
    document.getElementById('btn-close-modal').addEventListener('click', closeModal);
    document.getElementById('btn-ok-modal').addEventListener('click', closeModal);
    forgotModal.addEventListener('click', (e) => { if (e.target === forgotModal) closeModal(); });

    loginForm.addEventListener('submit', (e) => {
      if (!inputUsername.value.trim() || !inputPassword.value) {
        e.preventDefault();
        loginFeedback.textContent = 'Username dan kata sandi wajib diisi.';
        loginFeedback.className = 'animate-fade-in px-gutter-md py-2.5 rounded-md bg-light-error-container text-light-on-error-container text-sm text-center border border-light-error/20';
        loginFeedback.classList.remove('hidden');
        return;
      }
      btnLogin.disabled = true;
      iconLogin.classList.add('hidden');
      spinnerLogin.classList.remove('hidden');
      textLogin.textContent = 'Memeriksa...';
    });
  </script>

<?php else: ?>
  <!-- ======================================================================== -->
  <!-- HALAMAN UTAMA / DASHBOARD AMANDA JAYA (SETELAH LOGIN)                    -->
  <!-- ======================================================================== -->
  <div class="min-h-screen flex flex-col">

    <!-- Header Navigasi -->
    <header class="no-print sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-9 h-9 rounded-md bg-soft-teal text-on-soft-teal flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]">storefront</span>
          </div>
          <span class="font-headline text-xl font-semibold text-light-on-surface">Amanda Jaya</span>
        </div>

        <div class="flex items-center gap-gutter-sm">
          <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-xs">
            <button type="button" data-nav="beranda" class="nav-tab px-gutter-md py-2 rounded-md text-sm font-semibold transition-colors">Beranda</button>
            <button type="button" data-nav="katalog" class="nav-tab px-gutter-md py-2 rounded-md text-sm font-semibold transition-colors">Katalog Produk</button>
            <button type="button" data-nav="pesanan" class="nav-tab px-gutter-md py-2 rounded-md text-sm font-semibold transition-colors">Pesanan</button>
            <button type="button" data-nav="nota" class="nav-tab px-gutter-md py-2 rounded-md text-sm font-semibold transition-colors">Nota</button>
          </nav>

          <a href="?action=logout" title="Keluar (<?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>)" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md border border-light-outline-variant text-light-error hover:bg-light-error-container/50 text-xs font-semibold transition-colors">
            <span class="material-symbols-outlined text-[18px]">logout</span>
            <span class="hidden sm:inline">Keluar</span>
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 w-full max-w-5xl mx-auto px-gutter-md md:px-gutter-lg pt-gutter-lg pb-24 md:pb-gutter-xl flex flex-col gap-gutter-lg">

      <!-- VIEW 1: BERANDA (PELANGGAN) -->
      <section id="view-beranda" class="page-view flex flex-col gap-gutter-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
          <div>
            <h1 class="font-headline text-2xl font-bold text-light-on-surface">Daftar Pelanggan</h1>
            <p id="customer-count" class="text-sm text-light-on-surface-variant"><?= count($customers) ?> pelanggan aktif terdaftar</p>
          </div>
          <button id="btn-add-customer" type="button" class="self-start sm:self-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container text-sm font-semibold shrink-0">
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Tambah Pelanggan</span>
          </button>
        </div>

        <div class="w-full md:w-80 relative">
          <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
          <input id="customer-search" type="search" placeholder="Cari nama pelanggan..." class="w-full pl-10 pr-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-sm">
        </div>

        <ul id="customer-list" class="divide-y divide-light-outline-variant rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm">
          <?php foreach ($customers as $customer): ?>
          <li data-customer="<?= htmlspecialchars(strtolower($customer['name']), ENT_QUOTES, 'UTF-8') ?>" class="px-gutter-md py-3.5 flex items-center justify-between hover:bg-light-surface-container-low transition-colors">
            <button type="button" data-open-nota="INV-2409" class="flex-1 flex items-center justify-between gap-gutter-sm text-left">
              <div class="flex items-center gap-gutter-md min-w-0">
                <div class="w-10 h-10 rounded-full <?= htmlspecialchars($customer['color'], ENT_QUOTES, 'UTF-8') ?> flex items-center justify-center shrink-0 font-semibold">
                  <?= htmlspecialchars(getInitials($customer['name']), ENT_QUOTES, 'UTF-8') ?>
                </div>
                <div class="flex flex-col min-w-0">
                  <span class="font-semibold text-light-on-surface"><?= htmlspecialchars($customer['name'], ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="text-sm text-light-on-surface-variant"><?= htmlspecialchars($customer['address'], ENT_QUOTES, 'UTF-8') ?> • <?= htmlspecialchars($customer['type'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
              </div>
              <span class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
            </button>
          </li>
          <?php endforeach; ?>
        </ul>
        <p id="empty-customer" class="hidden text-center py-8 text-sm text-light-on-surface-variant">Nama pelanggan tidak ditemukan.</p>
      </section>

      <!-- VIEW 2: KATALOG PRODUK -->
      <section id="view-katalog" class="page-view hidden flex flex-col gap-gutter-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
          <div>
            <h1 class="font-headline text-2xl font-bold text-light-on-surface">Katalog Produk</h1>
            <p class="text-sm text-light-on-surface-variant">Stok tisu dan sabun Cleanex siap kirim</p>
          </div>
          <button id="btn-add-product" type="button" class="self-start sm:self-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container text-sm font-semibold shrink-0">
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Tambah Produk</span>
          </button>
        </div>

        <div class="inline-flex p-1 rounded-md bg-light-surface-container-low border border-light-outline-variant gap-1 self-start" role="group">
          <button type="button" data-filter="all" class="filter-btn px-3.5 py-1.5 rounded-sm bg-light-primary text-light-on-primary text-xs font-medium"><span id="count-all">Semua (4)</span></button>
          <button type="button" data-filter="tisu" class="filter-btn px-3.5 py-1.5 rounded-sm text-light-on-surface-variant text-xs font-medium"><span id="count-tisu">Tisu (2)</span></button>
          <button type="button" data-filter="sabun" class="filter-btn px-3.5 py-1.5 rounded-sm text-light-on-surface-variant text-xs font-medium"><span id="count-sabun">Sabun (2)</span></button>
        </div>

        <div id="section-tisu" class="flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-lg font-semibold">Kategori Tisu</h2>
            <span id="label-tisu-count" class="text-xs text-light-on-surface-variant">2 merk tersedia</span>
          </div>
          <div id="grid-tisu" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            <article class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3">
              <header class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-2 min-w-0">
                    <div class="product-thumb w-10 h-10 rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                      <span class="material-symbols-outlined text-[20px] text-light-primary">layers</span>
                    </div>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-soft-teal text-on-soft-teal text-xs font-medium">See-U</span>
                  </div>
                  <span class="product-stock text-xs text-light-on-surface-variant tabular-nums">Stok 48</span>
                </div>
                <h3 class="font-semibold text-light-on-surface">Tisu See-U Facial 250s</h3>
              </header>
              <div class="pt-2 border-t border-light-surface-container flex items-center justify-between text-sm gap-2">
                <span class="font-mono text-light-primary font-medium tabular-nums">Rp 12.500</span>
                <span class="text-xs text-light-on-surface-variant">per pak</span>
                <button type="button" class="btn-edit-product inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant text-xs font-medium">
                  <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit</span>
                </button>
              </div>
            </article>

            <article class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3">
              <header class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-2 min-w-0">
                    <div class="product-thumb w-10 h-10 rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                      <span class="material-symbols-outlined text-[20px] text-light-primary">layers</span>
                    </div>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-soft-teal text-on-soft-teal text-xs font-medium">Tessa</span>
                  </div>
                  <span class="product-stock text-xs text-light-on-surface-variant tabular-nums">Stok 40</span>
                </div>
                <h3 class="font-semibold text-light-on-surface">Tisu Tessa Facial 260s</h3>
              </header>
              <div class="pt-2 border-t border-light-surface-container flex items-center justify-between text-sm gap-2">
                <span class="font-mono text-light-primary font-medium tabular-nums">Rp 14.500</span>
                <span class="text-xs text-light-on-surface-variant">per pak</span>
                <button type="button" class="btn-edit-product inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant text-xs font-medium">
                  <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit</span>
                </button>
              </div>
            </article>
          </div>
        </div>

        <div id="section-sabun" class="flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-lg font-semibold">Kategori Sabun (Cleanex)</h2>
            <span id="label-sabun-count" class="text-xs text-light-on-surface-variant">2 varian</span>
          </div>
          <div id="grid-sabun" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <article class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3">
              <header class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-2 min-w-0">
                    <div class="product-thumb w-10 h-10 rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                      <span class="material-symbols-outlined text-[20px] text-light-secondary">water_drop</span>
                    </div>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-medium">Cleanex • Cuci Piring</span>
                  </div>
                  <span class="product-stock text-xs text-light-on-surface-variant tabular-nums">Stok 32</span>
                </div>
                <h3 class="font-semibold text-light-on-surface">Cleanex Cuci Piring Jeruk Nipis 800ml</h3>
              </header>
              <div class="pt-2 border-t border-light-surface-container flex items-center justify-between text-sm gap-2">
                <span class="font-mono text-light-primary font-medium tabular-nums">Rp 14.000</span>
                <span class="text-xs text-light-on-surface-variant">per botol</span>
                <button type="button" class="btn-edit-product inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant text-xs font-medium">
                  <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit</span>
                </button>
              </div>
            </article>

            <article class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3">
              <header class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-2 min-w-0">
                    <div class="product-thumb w-10 h-10 rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                      <span class="material-symbols-outlined text-[20px] text-light-secondary">water_drop</span>
                    </div>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-medium">Cleanex • Cuci Baju</span>
                  </div>
                  <span class="product-stock text-xs text-light-on-surface-variant tabular-nums">Stok 26</span>
                </div>
                <h3 class="font-semibold text-light-on-surface">Cleanex Detergen Cair Konsentrat 1L</h3>
              </header>
              <div class="pt-2 border-t border-light-surface-container flex items-center justify-between text-sm gap-2">
                <span class="font-mono text-light-primary font-medium tabular-nums">Rp 21.000</span>
                <span class="text-xs text-light-on-surface-variant">per botol</span>
                <button type="button" class="btn-edit-product inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant text-xs font-medium">
                  <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit</span>
                </button>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- VIEW 3: PESANAN -->
      <section id="view-pesanan" class="page-view hidden flex flex-col gap-gutter-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
          <div>
            <h1 class="font-headline text-2xl font-bold text-light-on-surface">Daftar Pesanan</h1>
            <p class="text-sm text-light-on-surface-variant">Pantau, tambah, dan ubah pesanan masuk dengan mudah</p>
          </div>
          <button id="btn-add-order" type="button" class="self-start sm:self-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container text-sm font-semibold shrink-0">
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Tambah Pesanan</span>
          </button>
        </div>

        <div role="tablist" class="grid grid-cols-2 max-w-md p-1 rounded-md bg-light-surface-container-low border border-light-outline-variant gap-1">
          <button role="tab" id="tab-masuk" aria-selected="true" class="px-4 py-2 rounded-sm bg-light-primary text-light-on-primary text-sm font-semibold">Pesanan Masuk</button>
          <button role="tab" id="tab-selesai" aria-selected="false" class="px-4 py-2 rounded-sm text-light-on-surface-variant text-sm font-semibold">Pesanan Selesai</button>
        </div>

        <div id="panel-masuk" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
          <article data-order-id="INV-2409" data-customer="Toko Berkah Jaya" data-product="Tisu See-U Facial 250s" data-qty="24" data-price="12500" class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between gap-2">
              <div>
                <span class="order-meta font-mono text-xs text-light-on-surface-variant">INV-2409 • Hari ini, 10:15</span>
                <h2 class="order-customer font-semibold text-light-on-surface">Toko Berkah Jaya</h2>
                <p class="order-summary text-sm text-light-on-surface-variant">Tisu See-U Facial 250s • 24 pak</p>
              </div>
              <span class="px-3 py-1 rounded-full bg-warning-container text-on-warning-container text-xs font-medium">Pesanan Masuk</span>
            </div>
            <div class="pt-2 border-t border-light-surface-container flex items-center justify-between gap-2">
              <span class="order-total font-mono text-light-primary font-medium">Rp 300.000</span>
              <div class="flex items-center gap-1.5">
                <button type="button" class="btn-edit-order inline-flex items-center gap-1 px-3 py-2 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant text-xs font-semibold">
                  <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit</span>
                </button>
                <button type="button" data-open-nota="INV-2409" class="px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal text-xs font-semibold">Lihat Nota</button>
              </div>
            </div>
          </article>
        </div>

        <div id="panel-selesai" class="hidden grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
          <article class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between gap-2">
              <div>
                <span class="font-mono text-xs text-light-on-surface-variant">INV-2406 • Kemarin, 14:10</span>
                <h2 class="font-semibold text-light-on-surface">Agen Sembako Maju</h2>
                <p class="text-sm text-light-on-surface-variant">6 jenis barang • 50 pak/botol</p>
              </div>
              <span class="px-3 py-1 rounded-full bg-success-container text-on-success-container text-xs font-medium">Pesanan Selesai</span>
            </div>
            <div class="pt-2 border-t border-light-surface-container flex items-center justify-between">
              <span class="font-mono text-light-primary font-medium">Rp 690.000</span>
              <button type="button" data-open-nota="INV-2406" class="px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal text-xs font-semibold">Lihat Nota</button>
            </div>
          </article>
        </div>
      </section>

      <!-- VIEW 4: NOTA TRANSAKSI -->
      <section id="view-nota" class="page-view hidden flex flex-col items-center gap-gutter-md">
        <div id="print-feedback" role="status" class="no-print hidden w-full max-w-lg rounded-md bg-success-container text-on-success-container px-4 py-3 text-sm"></div>

        <article id="receipt-card" class="w-full max-w-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col gap-4">
          <header class="text-center pb-4 border-b border-dashed border-light-outline-variant">
            <span class="inline-flex px-2.5 py-0.5 rounded-full bg-soft-teal text-on-soft-teal text-xs font-medium mb-1">STRUK RESMI DISTRIBUSI</span>
            <h1 class="font-headline text-xl font-bold text-light-on-surface">AMANDA TISU JAYA</h1>
            <p class="text-sm text-light-on-surface-variant">Jl. Soekarno Hatta No. 128, Bandung</p>
          </header>

          <div class="flex flex-col gap-1.5 pb-3 border-b border-dashed border-light-outline-variant text-sm">
            <div class="flex justify-between"><span class="text-light-on-surface-variant">No. Nota</span><span class="font-mono">INV-2409</span></div>
            <div class="flex justify-between"><span class="text-light-on-surface-variant">Pelanggan</span><span class="font-semibold">Toko Berkah Jaya</span></div>
            <div class="flex justify-between"><span class="text-light-on-surface-variant">Total Bayar</span><span class="font-mono text-lg text-light-primary font-semibold">Rp 3.277.500</span></div>
          </div>

          <div class="no-print grid grid-cols-1 sm:grid-cols-3 gap-2">
            <a href="?action=pdf&id=1" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-md bg-light-primary text-light-on-primary text-sm font-semibold">
              <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span><span>PDF Dompdf</span>
            </a>
            <button type="button" id="btn-share-wa" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-md border border-light-outline-variant text-sm font-semibold">
              <span class="material-symbols-outlined text-[18px]">share</span><span>Kirim WA</span>
            </button>
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-md border border-light-outline-variant text-light-primary text-sm font-semibold">
              <span class="material-symbols-outlined text-[18px]">print</span><span>Print</span>
            </button>
          </div>
        </article>
      </section>

    </main>

    <!-- Mobile Bottom Nav -->
    <nav aria-label="Navigasi bawah" class="no-print md:hidden fixed bottom-0 inset-x-0 z-30 bg-light-surface-container-lowest border-t border-light-outline-variant">
      <div class="grid grid-cols-4 h-16">
        <button type="button" data-nav="beranda" class="mobile-tab flex flex-col items-center justify-center text-xs">Beranda</button>
        <button type="button" data-nav="katalog" class="mobile-tab flex flex-col items-center justify-center text-xs">Katalog</button>
        <button type="button" data-nav="pesanan" class="mobile-tab flex flex-col items-center justify-center text-xs">Pesanan</button>
        <button type="button" data-nav="nota" class="mobile-tab flex flex-col items-center justify-center text-xs">Nota</button>
      </div>
    </nav>

    <!-- MODAL 1: TAMBAH PELANGGAN -->
    <div id="customer-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-light-on-surface/40 flex items-center justify-center p-4">
      <div class="w-full max-w-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-4 shadow-lg">
        <div class="flex items-center justify-between pb-2 border-b border-light-surface-container">
          <h2 class="font-headline text-lg font-semibold">Tambah Pelanggan</h2>
          <button id="btn-close-customer-modal" type="button" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">close</span></button>
        </div>
        <form id="customer-form" class="flex flex-col gap-3">
          <input id="input-cust-name" type="text" required placeholder="Nama Pelanggan (Contoh: Toko Mawar)" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
          <input id="input-cust-address" type="text" required placeholder="Alamat (Contoh: Jl. Kenanga No. 10)" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
          <select id="input-cust-type" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
            <option value="Grosir">Grosir</option>
            <option value="Retail">Retail</option>
            <option value="Harian">Harian</option>
            <option value="Instansi">Instansi</option>
          </select>
          <div class="pt-2 flex justify-end gap-2">
            <button id="btn-cancel-customer-modal" type="button" class="px-4 py-2 rounded-md border border-light-outline-variant text-sm">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-semibold">Simpan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- MODAL 2: TAMBAH / EDIT PRODUK -->
    <div id="product-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-light-on-surface/40 flex items-center justify-center p-4">
      <div class="w-full max-w-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-4 shadow-lg">
        <div class="flex items-center justify-between pb-2 border-b border-light-surface-container">
          <h2 id="product-modal-title" class="font-headline text-lg font-semibold">Tambah Produk</h2>
          <button id="btn-close-product-modal" type="button" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">close</span></button>
        </div>
        <form id="product-form" class="flex flex-col gap-3">
          <div class="flex items-center gap-3 p-2.5 rounded-md bg-light-surface-container-low border border-dashed border-light-outline-variant">
            <div class="w-14 h-14 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex items-center justify-center overflow-hidden shrink-0">
              <span id="photo-preview-icon" class="material-symbols-outlined text-light-on-surface-variant">add_photo_alternate</span>
              <img id="photo-preview-img" src="" alt="Pratinjau" class="hidden w-full h-full object-cover">
            </div>
            <div class="flex flex-col gap-1">
              <label for="input-photo" class="cursor-pointer inline-flex items-center gap-1 px-3 py-1 rounded-md bg-soft-teal text-on-soft-teal text-xs font-medium w-fit">Pilih Foto</label>
              <input id="input-photo" type="file" accept="image/*" class="sr-only">
              <span id="photo-file-hint" class="text-xs text-light-on-surface-variant">Format JPG atau PNG</span>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <select id="input-category" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
              <option value="tisu">Tisu</option>
              <option value="sabun">Sabun</option>
            </select>
            <input id="input-brand" type="text" required placeholder="Merk (mis. See-U)" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
          </div>
          <input id="input-product-name" type="text" required placeholder="Nama produk" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
          <div class="grid grid-cols-3 gap-2">
            <input id="input-price" type="number" min="100" step="100" required value="12500" class="px-3 py-2 rounded-md border border-light-outline-variant font-mono text-sm">
            <input id="input-stock" type="number" min="0" required value="20" class="px-3 py-2 rounded-md border border-light-outline-variant font-mono text-sm">
            <select id="input-unit" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
              <option value="per pak">per pak</option>
              <option value="per roll">per roll</option>
              <option value="per botol">per botol</option>
              <option value="per pouch">per pouch</option>
            </select>
          </div>
          <div class="pt-2 flex justify-end gap-2">
            <button id="btn-cancel-product-modal" type="button" class="px-4 py-2 rounded-md border border-light-outline-variant text-sm">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-semibold">Simpan Produk</button>
          </div>
        </form>
      </div>
    </div>

    <!-- MODAL 3: TAMBAH / EDIT PESANAN -->
    <div id="order-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-light-on-surface/40 flex items-center justify-center p-4">
      <div class="w-full max-w-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-4 shadow-lg">
        <div class="flex items-center justify-between pb-2 border-b border-light-surface-container">
          <h2 id="order-modal-title" class="font-headline text-lg font-semibold">Tambah Pesanan Masuk</h2>
          <button id="btn-close-order-modal" type="button" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">close</span></button>
        </div>
        <form id="order-form" class="flex flex-col gap-3">
          <select id="input-customer" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
            <?php foreach ($customers as $c): ?>
            <option value="<?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
          <select id="input-product" class="px-3 py-2 rounded-md border border-light-outline-variant text-sm">
            <option value="Tisu See-U Facial 250s" data-price="12500" data-unit="pak">Tisu See-U Facial 250s (Rp 12.500)</option>
            <option value="Tisu Tessa Facial 260s" data-price="14500" data-unit="pak">Tisu Tessa Facial 260s (Rp 14.500)</option>
            <option value="Cleanex Cuci Piring 800ml" data-price="14000" data-unit="botol">Cleanex Cuci Piring 800ml (Rp 14.000)</option>
            <option value="Cleanex Detergen Cair 1L" data-price="21000" data-unit="botol">Cleanex Detergen Cair 1L (Rp 21.000)</option>
          </select>
          <div class="grid grid-cols-2 gap-2 items-end">
            <input id="input-qty" type="number" min="1" value="10" class="px-3 py-2 rounded-md border border-light-outline-variant font-mono text-sm">
            <div class="px-3 py-2 rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col">
              <span class="text-xs text-light-on-surface-variant">Estimasi Total</span>
              <span id="modal-total-preview" class="font-mono text-sm text-light-primary font-medium">Rp 125.000</span>
            </div>
          </div>
          <div class="pt-2 flex justify-end gap-2">
            <button id="btn-cancel-order-modal" type="button" class="px-4 py-2 rounded-md border border-light-outline-variant text-sm">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-semibold">Simpan Pesanan</button>
          </div>
        </form>
      </div>
    </div>

  </div>

  <script>
    const initialTab = <?= json_encode($activeTab, JSON_UNESCAPED_SLASHES) ?>;
    const views = document.querySelectorAll('.page-view');
    const desktopTabs = document.querySelectorAll('.nav-tab');
    const mobileTabs = document.querySelectorAll('.mobile-tab');

    function switchTab(tab) {
      views.forEach((v) => v.classList.toggle('hidden', v.id !== 'view-' + tab));
      desktopTabs.forEach((btn) => {
        const active = btn.dataset.nav === tab;
        btn.className = 'nav-tab px-gutter-md py-2 rounded-md text-sm font-semibold transition-colors ' +
          (active ? 'bg-soft-teal text-on-soft-teal' : 'text-light-on-surface-variant hover:bg-light-surface-container-low');
      });
      mobileTabs.forEach((btn) => {
        const active = btn.dataset.nav === tab;
        btn.className = 'mobile-tab flex flex-col items-center justify-center text-xs ' +
          (active ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant');
      });
      const url = new URL(window.location.href);
      url.searchParams.set('tab', tab);
      window.history.replaceState({}, '', url);
    }

    document.querySelectorAll('[data-nav]').forEach((btn) => btn.addEventListener('click', () => switchTab(btn.dataset.nav)));
    document.querySelectorAll('[data-open-nota]').forEach((btn) => btn.addEventListener('click', () => switchTab('nota')));

    // Pelanggan
    const customerList = document.getElementById('customer-list');
    const customerCount = document.getElementById('customer-count');
    const customerModal = document.getElementById('customer-modal');
    const customerForm = document.getElementById('customer-form');
    const inputCustomerSelect = document.getElementById('input-customer');

    function updateCustomerCount() {
      const total = customerList.querySelectorAll('li').length;
      if (customerCount) customerCount.textContent = `${total} pelanggan aktif terdaftar`;
    }

    document.getElementById('btn-add-customer')?.addEventListener('click', () => customerModal.classList.remove('hidden'));
    document.getElementById('btn-close-customer-modal')?.addEventListener('click', () => customerModal.classList.add('hidden'));
    document.getElementById('btn-cancel-customer-modal')?.addEventListener('click', () => customerModal.classList.add('hidden'));

    customerForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('input-cust-name').value.trim();
      const address = document.getElementById('input-cust-address').value.trim();
      const type = document.getElementById('input-cust-type').value;
      if (!name) return;

      const initials = name.split(/\s+/).slice(0, 2).map((w) => w[0]?.toUpperCase() || '').join('');
      const li = document.createElement('li');
      li.dataset.customer = name.toLowerCase();
      li.className = 'px-gutter-md py-3.5 flex items-center justify-between hover:bg-light-surface-container-low transition-colors';
      li.innerHTML = `
        <button type="button" data-open-nota="INV-2409" class="flex-1 flex items-center justify-between gap-gutter-sm text-left">
          <div class="flex items-center gap-gutter-md min-w-0">
            <div class="w-10 h-10 rounded-full bg-soft-teal text-on-soft-teal flex items-center justify-center shrink-0 font-semibold">${initials}</div>
            <div class="flex flex-col min-w-0">
              <span class="font-semibold text-light-on-surface">${name}</span>
              <span class="text-sm text-light-on-surface-variant">${address} • ${type}</span>
            </div>
          </div>
          <span class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
        </button>`;
      li.querySelector('[data-open-nota]')?.addEventListener('click', () => switchTab('nota'));
      customerList.prepend(li);

      const opt = document.createElement('option');
      opt.value = name;
      opt.textContent = name;
      inputCustomerSelect?.prepend(opt);

      updateCustomerCount();
      customerForm.reset();
      customerModal.classList.add('hidden');
    });

    const searchInput = document.getElementById('customer-search');
    const emptyCustomer = document.getElementById('empty-customer');
    searchInput?.addEventListener('input', (e) => {
      const q = e.target.value.trim().toLowerCase();
      let visible = 0;
      customerList.querySelectorAll('li').forEach((li) => {
        const match = (li.dataset.customer || '').includes(q);
        li.classList.toggle('hidden', !match);
        if (match) visible++;
      });
      emptyCustomer?.classList.toggle('hidden', visible > 0);
    });

    // Katalog
    const gridTisu = document.getElementById('grid-tisu');
    const gridSabun = document.getElementById('grid-sabun');
    const secTisu = document.getElementById('section-tisu');
    const secSabun = document.getElementById('section-sabun');
    const productModal = document.getElementById('product-modal');
    const productForm = document.getElementById('product-form');
    const inputPhoto = document.getElementById('input-photo');
    const photoPreviewImg = document.getElementById('photo-preview-img');
    const photoPreviewIcon = document.getElementById('photo-preview-icon');
    let editingProductCard = null;
    let currentPhotoData = '';

    function updateProductCounts() {
      const t = gridTisu.querySelectorAll('article').length;
      const s = gridSabun.querySelectorAll('article').length;
      document.getElementById('count-all').textContent = `Semua (${t + s})`;
      document.getElementById('count-tisu').textContent = `Tisu (${t})`;
      document.getElementById('count-sabun').textContent = `Sabun (${s})`;
      document.getElementById('label-tisu-count').textContent = `${t} merk tersedia`;
      document.getElementById('label-sabun-count').textContent = `${s} varian`;
    }

    document.querySelectorAll('.filter-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const f = btn.dataset.filter;
        document.querySelectorAll('.filter-btn').forEach((b) => {
          const active = b === btn;
          b.className = 'filter-btn px-3.5 py-1.5 rounded-sm text-xs font-medium ' +
            (active ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant');
        });
        secTisu.classList.toggle('hidden', f === 'sabun');
        secSabun.classList.toggle('hidden', f === 'tisu');
      });
    });

    inputPhoto?.addEventListener('change', () => {
      const file = inputPhoto.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        currentPhotoData = ev.target.result;
        photoPreviewImg.src = currentPhotoData;
        photoPreviewImg.classList.remove('hidden');
        photoPreviewIcon.classList.add('hidden');
        document.getElementById('photo-file-hint').textContent = file.name;
      };
      reader.readAsDataURL(file);
    });

    function openProductModal(card) {
      editingProductCard = card || null;
      document.getElementById('product-modal-title').textContent = card ? 'Edit Produk' : 'Tambah Produk';
      currentPhotoData = card?.dataset.photoSrc || '';
      if (currentPhotoData) {
        photoPreviewImg.src = currentPhotoData;
        photoPreviewImg.classList.remove('hidden');
        photoPreviewIcon.classList.add('hidden');
      } else {
        photoPreviewImg.src = '';
        photoPreviewImg.classList.add('hidden');
        photoPreviewIcon.classList.remove('hidden');
      }
      if (card) {
        document.getElementById('input-category').value = card.closest('#section-sabun') ? 'sabun' : 'tisu';
        document.getElementById('input-brand').value = card.querySelector('span.rounded-full').textContent.trim();
        document.getElementById('input-product-name').value = card.querySelector('h3').textContent.trim();
        document.getElementById('input-stock').value = Number(card.querySelector('.product-stock').textContent.replace(/\D/g, '')) || 0;
        const spans = card.querySelectorAll('div.border-t > span');
        document.getElementById('input-price').value = Number(spans[0].textContent.replace(/\D/g, '')) || 12500;
        document.getElementById('input-unit').value = spans[1].textContent.trim();
      } else {
        productForm.reset();
      }
      productModal.classList.remove('hidden');
    }

    document.getElementById('btn-add-product')?.addEventListener('click', () => openProductModal(null));
    document.getElementById('btn-close-product-modal')?.addEventListener('click', () => productModal.classList.add('hidden'));
    document.getElementById('btn-cancel-product-modal')?.addEventListener('click', () => productModal.classList.add('hidden'));
    document.getElementById('view-katalog')?.addEventListener('click', (e) => {
      const btn = e.target.closest('.btn-edit-product');
      if (btn) openProductModal(btn.closest('article'));
    });

    productForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      const cat = document.getElementById('input-category').value;
      const brand = document.getElementById('input-brand').value.trim();
      const name = document.getElementById('input-product-name').value.trim();
      const priceStr = 'Rp ' + Number(document.getElementById('input-price').value).toLocaleString('id-ID');
      const stockStr = `Stok ${Math.max(0, Number(document.getElementById('input-stock').value || 0))}`;
      const unitStr = document.getElementById('input-unit').value;
      const badgeCls = cat === 'sabun' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-soft-teal text-on-soft-teal';
      const targetGrid = cat === 'sabun' ? gridSabun : gridTisu;
      const thumbHtml = currentPhotoData
        ? `<img src="${currentPhotoData}" alt="${name}" class="w-full h-full object-cover">`
        : `<span class="material-symbols-outlined text-[20px] ${cat === 'sabun' ? 'text-light-secondary' : 'text-light-primary'}">${cat === 'sabun' ? 'water_drop' : 'layers'}</span>`;

      const card = editingProductCard || document.createElement('article');
      card.dataset.photoSrc = currentPhotoData;
      card.className = 'rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3';
      card.innerHTML = `
        <header class="flex flex-col gap-2">
          <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
              <div class="product-thumb w-10 h-10 rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center overflow-hidden shrink-0">${thumbHtml}</div>
              <span class="inline-flex px-2.5 py-0.5 rounded-full ${badgeCls} text-xs font-medium">${brand}</span>
            </div>
            <span class="product-stock text-xs text-light-on-surface-variant tabular-nums">${stockStr}</span>
          </div>
          <h3 class="font-semibold text-light-on-surface">${name}</h3>
        </header>
        <div class="pt-2 border-t border-light-surface-container flex items-center justify-between text-sm gap-2">
          <span class="font-mono text-light-primary font-medium tabular-nums">${priceStr}</span>
          <span class="text-xs text-light-on-surface-variant">${unitStr}</span>
          <button type="button" class="btn-edit-product inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant text-xs font-medium">
            <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit</span>
          </button>
        </div>`;
      if (!editingProductCard || card.parentElement !== targetGrid) targetGrid.prepend(card);
      updateProductCounts();
      productModal.classList.add('hidden');
    });

    // Pesanan
    const tabMasuk = document.getElementById('tab-masuk');
    const tabSelesai = document.getElementById('tab-selesai');
    const panelMasuk = document.getElementById('panel-masuk');
    const panelSelesai = document.getElementById('panel-selesai');
    const orderModal = document.getElementById('order-modal');
    const orderForm = document.getElementById('order-form');
    const inputProductSelect = document.getElementById('input-product');
    const inputQty = document.getElementById('input-qty');
    let editingOrderCard = null;
    let nextInv = 2410;

    function activateOrderTab(masuk) {
      tabMasuk.setAttribute('aria-selected', String(masuk));
      tabSelesai.setAttribute('aria-selected', String(!masuk));
      tabMasuk.className = 'px-4 py-2 rounded-sm text-sm font-semibold ' + (masuk ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant');
      tabSelesai.className = 'px-4 py-2 rounded-sm text-sm font-semibold ' + (!masuk ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant');
      panelMasuk.classList.toggle('hidden', !masuk);
      panelSelesai.classList.toggle('hidden', masuk);
    }

    tabMasuk?.addEventListener('click', () => activateOrderTab(true));
    tabSelesai?.addEventListener('click', () => activateOrderTab(false));

    function updateOrderPreview() {
      const opt = inputProductSelect.options[inputProductSelect.selectedIndex];
      const price = Number(opt?.dataset.price || 0);
      const qty = Math.max(1, Number(inputQty.value || 1));
      document.getElementById('modal-total-preview').textContent = 'Rp ' + (price * qty).toLocaleString('id-ID');
    }

    function openOrderModal(card) {
      editingOrderCard = card || null;
      document.getElementById('order-modal-title').textContent = card ? 'Edit Pesanan Masuk' : 'Tambah Pesanan Masuk';
      if (card) {
        inputCustomerSelect.value = card.dataset.customer || inputCustomerSelect.options[0]?.value || '';
        inputProductSelect.value = card.dataset.product || inputProductSelect.options[0]?.value || '';
        inputQty.value = card.dataset.qty || '10';
      } else {
        orderForm.reset();
        inputQty.value = '10';
      }
      updateOrderPreview();
      orderModal.classList.remove('hidden');
    }

    document.getElementById('btn-add-order')?.addEventListener('click', () => openOrderModal(null));
    document.getElementById('btn-close-order-modal')?.addEventListener('click', () => orderModal.classList.add('hidden'));
    document.getElementById('btn-cancel-order-modal')?.addEventListener('click', () => orderModal.classList.add('hidden'));
    inputProductSelect?.addEventListener('change', updateOrderPreview);
    inputQty?.addEventListener('input', updateOrderPreview);

    panelMasuk?.addEventListener('click', (e) => {
      const btn = e.target.closest('.btn-edit-order');
      if (btn) openOrderModal(btn.closest('article'));
    });

    orderForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      const customer = inputCustomerSelect.value;
      const opt = inputProductSelect.options[inputProductSelect.selectedIndex];
      const product = opt.value;
      const price = Number(opt.dataset.price || 0);
      const unit = opt.dataset.unit || 'pak';
      const qty = Math.max(1, Number(inputQty.value || 1));
      const totalStr = 'Rp ' + (price * qty).toLocaleString('id-ID');
      const summaryStr = `${product} • ${qty} ${unit}`;

      if (editingOrderCard) {
        editingOrderCard.dataset.customer = customer;
        editingOrderCard.dataset.product = product;
        editingOrderCard.dataset.qty = String(qty);
        editingOrderCard.querySelector('.order-customer').textContent = customer;
        editingOrderCard.querySelector('.order-summary').textContent = summaryStr;
        editingOrderCard.querySelector('.order-total').textContent = totalStr;
      } else {
        const inv = 'INV-' + (nextInv++);
        const card = document.createElement('article');
        card.dataset.orderId = inv;
        card.dataset.customer = customer;
        card.dataset.product = product;
        card.dataset.qty = String(qty);
        card.className = 'rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md shadow-sm flex flex-col justify-between gap-3';
        card.innerHTML = `
          <div class="flex items-start justify-between gap-2">
            <div>
              <span class="order-meta font-mono text-xs text-light-on-surface-variant">${inv} • Baru saja</span>
              <h2 class="order-customer font-semibold text-light-on-surface">${customer}</h2>
              <p class="order-summary text-sm text-light-on-surface-variant">${summaryStr}</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-warning-container text-on-warning-container text-xs font-medium">Pesanan Masuk</span>
          </div>
          <div class="pt-2 border-t border-light-surface-container flex items-center justify-between gap-2">
            <span class="order-total font-mono text-light-primary font-medium">${totalStr}</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="btn-edit-order inline-flex items-center gap-1 px-3 py-2 rounded-md bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-variant text-xs font-semibold">
                <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit</span>
              </button>
              <button type="button" data-open-nota="${inv}" class="px-3.5 py-2 rounded-md bg-soft-teal text-on-soft-teal text-xs font-semibold">Lihat Nota</button>
            </div>
          </div>`;
        card.querySelector('[data-open-nota]')?.addEventListener('click', () => switchTab('nota'));
        panelMasuk.prepend(card);
        activateOrderTab(true);
      }
      orderModal.classList.add('hidden');
    });

    // Share WA
    document.getElementById('btn-share-wa')?.addEventListener('click', () => {
      const pesan = encodeURIComponent('Struk Resmi AMANDA TISU JAYA\nNo. Nota: INV-2409\nTotal Bayar: Rp 3.277.500');
      const fb = document.getElementById('print-feedback');
      if (fb) {
        fb.textContent = 'Struk INV-2409 siap dikirim ke WhatsApp.';
        fb.classList.remove('hidden');
      }
      window.open(`https://wa.me/6285722117705?text=${pesan}`, '_blank', 'noopener,noreferrer');
    });

    switchTab(initialTab);
  </script>
<?php endif; ?>
</body>
</html>
```[cite: 1, 2]