<?php
session_start();

// Jika sudah login, langsung arahkan ke beranda
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// ==========================================
// KONFIGURASI DATABASE (Sesuai users.sql)
// ==========================================
$db_host = '127.0.0.1';
$db_name = 'auth_db';
$db_user = 'root';     // Sesuaikan jika hosting/XAMPP memakai user lain
$db_pass = '';         // Sesuaikan jika database memakai password

$error_message = '';
$success_message = '';
$saved_username = $_COOKIE['amanda_remember_user'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                // 1. Cek format SHA-256 (sesuai isi users.sql saat ini)
                if (hash_equals(strtolower($stored_hash), hash('sha256', $password))) {
                    $password_valid = true;
                }
                // 2. Fallback jika suatu saat diganti ke password_hash() PHP (bcrypt/argon2)
                elseif (password_verify($password, $stored_hash)) {
                    $password_valid = true;
                }
            }

            if (!$user || !$password_valid) {
                $error_message = 'Username atau kata sandi salah.';
            } elseif ((int)$user['is_active'] !== 1) {
                $error_message = 'Akun Anda sedang dinonaktifkan. Hubungi administrator.';
            } else {
                // Login berhasil
                session_regenerate_id(true);
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];

                // Fitur Ingat Saya (Cookie 30 hari)
                if ($remember) {
                    setcookie('amanda_remember_user', $user['username'], time() + (86400 * 30), '/');
                } else {
                    setcookie('amanda_remember_user', '', time() - 3600, '/');
                }

                $success_message = 'Login berhasil! Mengalihkan ke halaman utama...';
                header('Refresh: 1.2; URL=index.php');
            }
        } catch (PDOException $e) {
            $error_message = 'Gagal terhubung ke database auth_db. Pastikan MySQL aktif.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Amanda Jaya</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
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
    .material-symbols-outlined {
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
    [hidden] { display: none !important; }
    @keyframes fadeSlideIn {
      from { opacity: 0; transform: translateY(-6px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
      animation: fadeSlideIn 0.22s cubic-bezier(0.2, 0, 0, 1) forwards;
    }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col justify-center items-center px-gutter-md py-gutter-xl">

    <main class="w-full max-w-md flex flex-col gap-gutter-lg">
      <!-- Auth Card -->
      <section aria-labelledby="login-heading" class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg shadow-sm animate-fade-in">
        <!-- Brand Logo & Title -->
        <header class="flex flex-col items-center text-center gap-gutter-sm">
          <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm flex items-center justify-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBBAeTxivCONaWcdBQWB7wHqjTXamTiRaEY7wo3SNlLYyoq0kv57WddsDWRhIl3xVJTeiokWrOlmkY5VWq8jKFlWymhFO4TKr-ICF3mhDUqLfGxLJMgEesy_NMUpkdzrpyNPw9sM8cG3Z9kcxjQmbFnUrDIYrVpTydJIcf3ms7J7K6M4YULpQMaSf5ZwLccpNvyssOTEgAZI55mTmLp9vRum8LGZpHOVEWAbVYc0e4bSlRNsuIE65t-kg" alt="Logo Amanda Jaya Tissue & Chemical" class="w-full h-full object-cover scale-125">
          </div>
          <div class="flex flex-col gap-1 pt-1">
            <h1 id="login-heading" class="font-headline text-headline-lg text-light-on-surface text-balance">Amanda Jaya</h1>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Masuk untuk mengelola stok, pelanggan, dan pesanan penjualan.</p>
          </div>
        </header>

        <!-- Status Feedback Banner (Server-side PHP & Client-side JS) -->
        <?php if (!empty($error_message)): ?>
          <div id="login-feedback" role="alert" class="animate-fade-in flex items-center justify-center gap-2 px-gutter-md py-2.5 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md text-center border border-light-error/20">
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">error</span>
            <span><?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        <?php elseif (!empty($success_message)): ?>
          <div id="login-feedback" role="status" class="animate-fade-in flex items-center justify-center gap-2 px-gutter-md py-2.5 rounded-md bg-success-container text-on-success-container font-body text-body-md text-center border border-success/20">
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">check_circle</span>
            <span><?= htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        <?php else: ?>
          <div id="login-feedback" role="status" class="hidden animate-fade-in px-gutter-md py-2.5 rounded-md bg-soft-teal text-on-soft-teal font-body text-body-md text-center"></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="login-form" method="POST" action="" class="flex flex-col gap-gutter-md" novalidate>
          <div class="flex flex-col gap-1.5">
            <label for="input-username" class="font-label text-label-sm text-light-on-surface-variant">Username</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">person</span>
              <input
                id="input-username"
                name="username"
                type="text"
                autocomplete="username"
                required
                value="<?= htmlspecialchars($_POST['username'] ?? $saved_username, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="amandaep"
                class="w-full pl-11 pr-3.5 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:border-light-primary focus:ring-1 focus:ring-light-primary transition-colors duration-state-change"
              >
            </div>
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="input-password" class="font-label text-label-sm text-light-on-surface-variant">Kata Sandi</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
              <input
                id="input-password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                placeholder="Masukkan kata sandi"
                class="w-full pl-11 pr-11 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:border-light-primary focus:ring-1 focus:ring-light-primary transition-colors duration-state-change"
              >
              <button
                id="btn-toggle-password"
                type="button"
                aria-label="Tampilkan kata sandi"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container-low active:scale-95 transition-all duration-state-change"
              >
                <span id="icon-toggle-password" class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
              </button>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
              <input
                id="remember-me"
                name="remember_me"
                type="checkbox"
                <?= (!empty($saved_username) || isset($_POST['remember_me'])) ? 'checked' : '' ?>
                class="w-4 h-4 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary"
              >
              <span class="font-body text-body-md text-light-on-surface-variant">Ingat saya</span>
            </label>
            <button id="btn-forgot-password" type="button" class="font-label text-label-sm text-light-primary hover:underline focus:outline-none">
              Lupa kata sandi?
            </button>
          </div>

          <button
            id="btn-login"
            type="submit"
            class="w-full mt-1 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-3 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-all duration-state-change shadow-sm disabled:opacity-70 disabled:cursor-not-allowed"
          >
            <span id="icon-login" class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">login</span>
            <span id="spinner-login" class="hidden w-5 h-5 border-2 border-white/40 border-t-white rounded-full animate-spin" aria-hidden="true"></span>
            <span id="text-login" class="font-label text-label-lg">Masuk ke Aplikasi</span>
          </button>
        </form>
      </section>

      <footer class="text-center">
        <p class="font-label text-label-sm text-light-on-surface-variant">Amanda Jaya • Tissue &amp; Chemical Management</p>
      </footer>
    </main>
  </div>

  <!-- Modal Lupa Kata Sandi -->
  <div id="forgot-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] p-4" role="dialog" aria-modal="true" aria-labelledby="forgot-modal-title">
    <div class="w-full max-w-sm rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-lg animate-fade-in flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-2">
        <div class="flex items-center gap-2 text-light-primary">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">help</span>
          <h2 id="forgot-modal-title" class="font-title text-title-md text-light-on-surface">Lupa Kata Sandi?</h2>
        </div>
        <button id="btn-close-modal" type="button" aria-label="Tutup" class="w-8 h-8 rounded-full inline-flex items-center justify-center text-light-on-surface-variant hover:bg-light-surface-container-low">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>
      <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">
        Sistem ini hanya mengizinkan akun terdaftar (<span class="font-mono font-medium text-light-on-surface">amandaep</span>). Silakan hubungi administrator Amanda Jaya untuk mengatur ulang kata sandi langsung melalui database.
      </p>
      <button id="btn-ok-modal" type="button" class="w-full py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
        Mengerti
      </button>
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

    // Modal Lupa Kata Sandi
    const forgotModal = document.getElementById('forgot-modal');
    const btnForgotPassword = document.getElementById('btn-forgot-password');
    const btnCloseModal = document.getElementById('btn-close-modal');
    const btnOkModal = document.getElementById('btn-ok-modal');

    // 1. Toggle lihat / sembunyikan kata sandi
    btnTogglePassword.addEventListener('click', () => {
      const isPassword = inputPassword.type === 'password';
      inputPassword.type = isPassword ? 'text' : 'password';
      iconTogglePassword.textContent = isPassword ? 'visibility_off' : 'visibility';
      btnTogglePassword.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    // 2. Buka & tutup modal lupa kata sandi
    const openModal = () => {
      forgotModal.classList.remove('hidden');
      forgotModal.classList.add('flex');
    };
    const closeModal = () => {
      forgotModal.classList.add('hidden');
      forgotModal.classList.remove('flex');
    };

    btnForgotPassword.addEventListener('click', openModal);
    btnCloseModal.addEventListener('click', closeModal);
    btnOkModal.addEventListener('click', closeModal);
    forgotModal.addEventListener('click', (e) => {
      if (e.target === forgotModal) closeModal();
    });

    // 3. Validasi cepat client-side & efek loading saat submit
    loginForm.addEventListener('submit', (e) => {
      const userVal = inputUsername.value.trim();
      const passVal = inputPassword.value;

      if (!userVal || !passVal) {
        e.preventDefault();
        loginFeedback.textContent = 'Username dan kata sandi wajib diisi.';
        loginFeedback.className = 'animate-fade-in px-gutter-md py-2.5 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md text-center border border-light-error/20';
        loginFeedback.classList.remove('hidden');
        return;
      }

      btnLogin.disabled = true;
      iconLogin.classList.add('hidden');
      spinnerLogin.classList.remove('hidden');
      textLogin.textContent = 'Memeriksa...';
    });
  </script>
</body>
</html>