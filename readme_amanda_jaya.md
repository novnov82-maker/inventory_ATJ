# 🏪 Amanda Jaya — Aplikasi Manajemen Distribusi & Penjualan

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Dompdf](https://img.shields.io/badge/Dompdf-PDF_Generator-red?style=for-the-badge)

Aplikasi web manajemen operasional distribusi tisu dan produk kebersihan (**Cleanex**) untuk **Amanda Jaya / Amanda Tisu Jaya** (juga menggunakan tema antarmuka *SariNiaga*). Aplikasi ini dirancang responsif untuk desktop dan perangkat mobile guna memudahkan pengelolaan data pelanggan, katalog produk, pesanan, hingga cetak nota transaksi dalam format PDF maupun printer thermal Bluetooth.

---

## ✨ Fitur Utama

- **🔐 Autentikasi & Keamanan Sesi**
  - Halaman login terhubung ke database MySQL (`auth_db`).
  - Mendukung verifikasi kata sandi **SHA-256** dan fallback `password_verify()` (Bcrypt/Argon2).
  - Fitur **Ingat Saya** (Cookie 30 hari), toggle lihat/sembunyikan kata sandi, dan proteksi sesi.
- **👥 Manajemen Pelanggan (Beranda)**
  - Daftar pelanggan aktif dengan inisial otomatis dan badge kategori (`Grosir`, `Retail`, `Harian`, `Instansi`).
  - Fitur **Live Search** untuk pencarian nama pelanggan secara instan.
  - Tambah pelanggan baru langsung dari modal.
- **📦 Katalog Produk**
  - Filter kategori produk (**Semua**, **Tisu**, dan **Sabun / Cleanex**).
  - Tambah dan edit data produk lengkap dengan **upload & pratinjau foto produk**, harga, stok, dan satuan.
- **🧾 Manajemen Pesanan**
  - Tab pemisah status **Pesanan Masuk** dan **Pesanan Selesai**.
  - Tambah & edit pesanan dengan kalkulasi estimasi total harga otomatis.
- **🖨️ Nota Transaksi & Cetak Struk**
  - Tampilan struk resmi distribusi lengkap dengan rincian karton, diskon grosir, dan ongkos kirim.
  - **Export PDF (Dompdf)**: Unduh nota dalam format A4 PDF langsung dari data database MySQL.
  - **Pratinjau Cetak PDF (Browser)**: Cetak/simpan nota langsung melalui `window.print()`.
  - **Kirim ke WhatsApp**: Membagikan ringkasan nota langsung melalui tautan WhatsApp.
  - **Pratinjau Cetak Thermal Bluetooth (58mm)**: Simulasi cetak struk ke printer POS thermal.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP (Native, PDO & MySQLi)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, JavaScript (Vanilla), Tailwind CSS (via CDN)
- **Tipografi & Ikon:** Google Fonts (`DM Sans`, `Instrument Sans`, `DM Mono`) & Material Symbols Outlined
- **Library Eksternal:** [Dompdf](https://github.com/dompdf/dompdf) untuk pembuatan dokumen PDF

---

## 📂 Struktur Repositori

Berikut adalah gambaran file utama di dalam proyek ini:

```text
├── index.php              # Aplikasi utama terpadu (Login, Dashboard SPA, Cetak PDF)
├── login.php              # Halaman login mandiri
├── cetak_nota.php         # Script generator PDF nota menggunakan Dompdf & MySQL
├── beranda.php            # Halaman daftar pelanggan (SariNiaga)
├── katalog-produk/        # Halaman katalog produk (HTML)
├── pesanan/               # Halaman daftar pesanan (HTML)
├── nota/                  # Halaman nota transaksi (HTML)
└── vendor/                # Dependensi Composer (Dompdf)
```

---

## 🚀 Panduan Instalasi & Menjalankan Secara Lokal

### 1. Prasyarat
- **PHP** >= 7.4 (disarankan PHP 8.x)
- **MySQL / MariaDB** (misalnya melalui XAMPP / Laragon)
- **Composer** (untuk instalasi Dompdf)

### 2. Clone Repositori
```bash
git clone https://github.com/username-anda/nama-repo.git
cd nama-repo
```

### 3. Instal Dependensi (Dompdf)
Pastikan Composer sudah terinstal, lalu jalankan perintah berikut di root folder proyek:
```bash
composer require dompdf/dompdf
```

### 4. Konfigurasi Database
Aplikasi ini menggunakan dua database MySQL yang dapat Anda sesuaikan di dalam kode:

1. **Database Autentikasi (`auth_db`)**
   ```sql
   CREATE DATABASE IF NOT EXISTS auth_db;
   USE auth_db;

   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL UNIQUE,
       password_hash VARCHAR(255) NOT NULL,
       is_active TINYINT(1) DEFAULT 1
   );

   -- Contoh akun default (username: amandaep, password: password123)
   INSERT INTO users (username, password_hash, is_active)
   VALUES ('amandaep', SHA2('password123', 256), 1);
   ```

2. **Database Transaksi (`amanda_tisu_jaya`)**
   ```sql
   CREATE DATABASE IF NOT EXISTS amanda_tisu_jaya;
   USE amanda_tisu_jaya;

   CREATE TABLE pesanan (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nama_pelanggan VARCHAR(100) NOT NULL,
       tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
       total_harga DECIMAL(12, 2) NOT NULL
   );

   CREATE TABLE detail_pesanan (
       id INT AUTO_INCREMENT PRIMARY KEY,
       pesanan_id INT NOT NULL,
       nama_produk VARCHAR(150) NOT NULL,
       jumlah INT NOT NULL,
       harga_satuan DECIMAL(12, 2) NOT NULL,
       subtotal DECIMAL(12, 2) NOT NULL,
       FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
   );
   ```

> **Catatan:** Sesuaikan kredensial database (`$db_host`, `$db_user`, `$db_pass`) pada file `index.php`, `login.php`, dan `cetak_nota.php` jika konfigurasi MySQL lokal Anda berbeda.

### 5. Jalankan Aplikasi
Pindahkan folder proyek ke `htdocs` (XAMPP) atau `www` (Laragon), lalu buka di browser:
```text
http://localhost/nama-repo/
```
Atau jalankan server bawaan PHP dari terminal:
```bash
php -S localhost:8000
```

---

## 📝 Lisensi

Proyek ini dibuat untuk keperluan internal dan pembelajaran **Amanda Jaya**. Silakan sesuaikan lisensi sesuai kebutuhan repositori Anda.