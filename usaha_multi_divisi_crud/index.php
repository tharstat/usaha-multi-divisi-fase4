
<?php
require_once "config/db.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Usaha Multi Divisi</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            padding: 20px;
            box-sizing: border-box;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #1e40af;
        }

        .content {
            margin-left: 240px;
            padding: 35px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>USAHA MULTI DIVISI</h2>

        <a href="index.php">Dashboard</a>
        <a href="anggota/index.php">Data Anggota</a>
        <a href="pengurus_inti/index.php">Pengurus Inti</a>
        <a href="staff_divisi/index.php">Staff Divisi</a>
        <a href="pelanggan/index.php">Data Pelanggan</a>
        <a href="produk/index.php">Data Produk</a>
        <a href="bahan_baku/index.php">Data Bahan Baku</a>
        <a href="transaksi_penjualan/index.php">Transaksi Penjualan</a>
        <a href="detail_penjualan/index.php">Detail Penjualan</a>
        <a href="transaksi_pembelian/index.php">Transaksi Pembelian</a>
        <a href="detail_pembelian/index.php">Detail Pembelian</a>
        <a href="laporan/index.php">Laporan</a>
    </div>

    <div class="content">
        <h1>Dashboard</h1>
        <p>Selamat datang di Sistem Informasi Manajemen Usaha Multi Divisi.</p>

        <div class="card">
            <h2>Ringkasan Sistem</h2>
            <p>Website berhasil terhubung dengan database PostgreSQL.</p>
            <p>Database: <strong>usaha_multi_divisi</strong></p>
            <p>Status: <strong style="color:green;">Terhubung</strong></p>
        </div>
    </div>

</body>
</html>
