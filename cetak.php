<?php
// 1. Panggil autoload Dompdf 
require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// 2. Koneksi ke database MySQL
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "amanda_tisu_jaya"; 
$conn     = new mysqli($host, $user, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID Pesanan dari parameter URL (misal: cetak_nota.php?id=105)
$id_pesanan = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Query data pesanan dan pelanggan
$query_pesanan = "SELECT nama_pelanggan, tanggal, total_harga FROM pesanan WHERE id = $id_pesanan";
$result_pesanan = $conn->query($query_pesanan);
if ($result_pesanan->num_rows == 0) {
    die("Data pesanan tidak ditemukan.");
}
$data_pesanan = $result_pesanan->fetch_assoc();

// Query item produk pesanan
$query_item = "SELECT nama_produk, jumlah, harga_satuan, subtotal FROM detail_pesanan WHERE pesanan_id = $id_pesanan";
$result_item = $conn->query($query_item);

// Format variabel untuk ditampilkan
$no_nota = "INV-" . str_pad($id_pesanan, 4, "0", STR_PAD_LEFT);
$tanggal = date('d M Y, H:i', strtotime($data_pesanan['tanggal'])) . " WIB";
$nama_pelanggan = htmlspecialchars($data_pesanan['nama_pelanggan']);
$total_harga = number_format($data_pesanan['total_harga'], 0, ',', '.');

// 3. Susun kerangka HTML (Diadaptasi dari nota.html dengan CSS yang kompatibel dengan Dompdf)
$html = '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi — ' . $no_nota . '</title>
    <style>
        /* Menggunakan warna dan gaya dari nota.html */
        body { 
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; 
            color: #181C1D; 
            font-size: 14px;
            line-height: 1.5;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #70797A;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .badge {
            background-color: #E6F1F3;
            color: #0B525A;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 5px;
        }
        .header h2 {
            font-size: 24px;
            margin: 5px 0;
            letter-spacing: -0.2px;
        }
        .header p {
            color: #40484A;
            margin: 2px 0;
            font-size: 13px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border-bottom: 1px dashed #70797A;
            padding-bottom: 10px;
        }
        .info-table td {
            padding: 4px 0;
        }
        .info-label {
            color: #40484A;
            width: 150px;
        }
        .info-value {
            text-align: right;
            font-weight: bold;
        }
        .mono {
            font-family: "Courier New", Courier, monospace;
            font-size: 13px;
        }
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border-bottom: 1px dashed #70797A;
        }
        .item-table th {
            text-transform: uppercase;
            font-size: 12px;
            color: #70797A;
            border-bottom: 1px solid #DBE4E6;
            padding-bottom: 8px;
            text-align: left;
        }
        .item-table th.right { text-align: right; }
        .item-table td {
            padding: 10px 0;
        }
        .item-name {
            display: block;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .item-desc {
            color: #70797A;
            font-size: 12px;
        }
        .item-price {
            text-align: right;
            font-weight: bold;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-table td { padding: 5px 0; }
        .summary-label { color: #40484A; }
        .summary-value { text-align: right; font-weight: bold; }
        .total-row td {
            border-top: 1px solid #70797A;
            padding-top: 12px;
            margin-top: 5px;
            font-size: 18px;
            color: #0B525A; /* light-primary */
        }
        .footer {
            text-align: center;
            font-size: 13px;
            color: #70797A;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Kop Surat -->
        <div class="header">
            <span class="badge">STRUK RESMI DISTRIBUSI</span>
            <h2>AMANDA TISU JAYA</h2>
            <p>Distributor Tisu & Kebersihan Grosir</p>
            <p>Jl. Soekarno Hatta No. 128, Bandung</p>
            <p class="mono">Telp/WA: 0812-3456-7890 • NPWP: 09.876.543.2-423.000</p>
        </div>
        
        <!-- Informasi Transaksi -->
        <table class="info-table">
            <tr>
                <td class="info-label">No. Nota</td>
                <td class="info-value mono">' . $no_nota . '</td>
            </tr>
            <tr>
                <td class="info-label">Tanggal</td>
                <td class="info-value mono">' . $tanggal . '</td>
            </tr>
            <tr>
                <td class="info-label">Pelanggan</td>
                <td class="info-value">' . $nama_pelanggan . '</td>
            </tr>
        </table>
        
        <!-- Rincian Produk -->
        <table class="item-table">
            <tr>
                <th>Rincian Karton</th>
                <th class="right">Jumlah</th>
            </tr>';

// Lakukan perulangan (looping) detail pesanan dari database
while($row = $result_item->fetch_assoc()) {
    $subtotal_rp = number_format($row['subtotal'], 0, ',', '.');
    $harga_satuan_rp = number_format($row['harga_satuan'], 0, ',', '.');
    
    $html .= '
            <tr>
                <td>
                    <span class="item-name">' . htmlspecialchars($row['nama_produk']) . '</span>
                    <span class="item-desc mono">' . $row['jumlah'] . ' x Rp ' . $harga_satuan_rp . '</span>
                </td>
                <td class="item-price mono">Rp ' . $subtotal_rp . '</td>
            </tr>';
}

$html .= '
        </table>
        
        <!-- Total Pembayaran -->
        <table class="summary-table">
            <tr>
                <td class="summary-label">Ongkos Kirim</td>
                <td class="summary-value mono">Rp 0</td>
            </tr>
            <tr class="total-row">
                <td style="font-weight: bold;">Total Bayar</td>
                <td class="summary-value mono" style="font-size: 20px;">Rp ' . $total_harga . '</td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda bermitra dengan Amanda Tisu Jaya.</p>
        </div>
    </div>
</body>
</html>';

// 4. Konfigurasi dan Render PDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);

// Atur ukuran kertas
$dompdf->setPaper('A4', 'portrait');

// Proses konversi HTML ke memori
$dompdf->render();

// 5. Paksa unduh file ke perangkat pengguna
$nama_file = $no_nota . "_" . str_replace(' ', '_', $nama_pelanggan) . ".pdf";
$dompdf->stream($nama_file, array("Attachment" => 1)); // Ubah "Attachment" => 0 jika ingin preview di browser dulu
?>