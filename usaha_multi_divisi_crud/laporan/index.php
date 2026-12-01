
<?php
include "../config/db.php";

// Menentukan periode default: minggu berjalan
$awal_default = date('Y-m-d', strtotime('monday this week'));
$akhir_default = date('Y-m-d', strtotime('sunday this week'));

$awal = $_GET['awal'] ?? $awal_default;
$akhir = $_GET['akhir'] ?? $akhir_default;

// Validasi tanggal
function tanggalValid($tanggal) {
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $d && $d->format('Y-m-d') === $tanggal;
}

if (!tanggalValid($awal) || !tanggalValid($akhir) || $awal > $akhir) {
    $awal = $awal_default;
    $akhir = $akhir_default;
}

// 1. Ringkasan pendapatan dan pengeluaran
$sql_ringkasan = "
    SELECT
        COALESCE((
            SELECT SUM(nominal)
            FROM transaksi_penjualan
            WHERE tanggal_penjualan BETWEEN $1 AND $2
        ), 0) AS total_pendapatan,

        COALESCE((
            SELECT SUM(nominal)
            FROM transaksi_pembelian
            WHERE tanggal_pembelian BETWEEN $1 AND $2
        ), 0) AS total_pengeluaran
";

$result_ringkasan = pg_query_params(
    $conn, $sql_ringkasan, [$awal, $akhir]
);

$ringkasan = pg_fetch_assoc($result_ringkasan);

$pendapatan = (float)$ringkasan['total_pendapatan'];
$pengeluaran = (float)$ringkasan['total_pengeluaran'];
$selisih = $pendapatan - $pengeluaran;

// 2. Laporan pengeluaran pembelian bahan baku
$sql_pembelian = "
    SELECT
        tp.id_pembelian,
        tp.tanggal_pembelian,
        sd.nama_divisi,
        bb.nama_bahan,
        dp.jumlah,
        bb.satuan,
        dp.subtotal,
        tp.nominal AS total_transaksi
    FROM transaksi_pembelian tp
    JOIN staff_divisi sd
        ON tp.id_staff_produksi = sd.id_anggota
    JOIN detail_pembelian dp
        ON tp.id_pembelian = dp.id_pembelian
    JOIN bahan_baku bb
        ON dp.id_bahan = bb.id_bahan
    WHERE tp.tanggal_pembelian BETWEEN $1 AND $2
    ORDER BY tp.tanggal_pembelian, tp.id_pembelian
";

$result_pembelian = pg_query_params(
    $conn, $sql_pembelian, [$awal, $akhir]
);

// 3. Laporan pendapatan penjualan produk
$sql_penjualan = "
    SELECT
        tp.id_penjualan,
        tp.tanggal_penjualan,
        p.nama_pelanggan,
        sd.nama_divisi,
        pr.nama_produk,
        dp.jumlah,
        dp.subtotal,
        tp.nominal AS total_transaksi
    FROM transaksi_penjualan tp
    JOIN pelanggan p
        ON tp.id_pelanggan = p.id_pelanggan
    JOIN staff_divisi sd
        ON tp.id_staff_marketing = sd.id_anggota
    JOIN detail_penjualan dp
        ON tp.id_penjualan = dp.id_penjualan
    JOIN produk pr
        ON dp.id_produk = pr.id_produk
    WHERE tp.tanggal_penjualan BETWEEN $1 AND $2
    ORDER BY tp.tanggal_penjualan, tp.id_penjualan
";

$result_penjualan = pg_query_params(
    $conn, $sql_penjualan, [$awal, $akhir]
);

// 4. Laporan status stok bahan baku
$sql_stok = "
    SELECT id_bahan, nama_bahan, stok_bahan, satuan
    FROM bahan_baku
    ORDER BY nama_bahan
";

$result_stok = pg_query($conn, $sql_stok);

// Format rupiah
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

// Format angka stok
function angka($nilai) {
    return number_format((float)$nilai, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Usaha Multi-Divisi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #263445;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #17365d;
            margin-bottom: 8px;
        }

        h2 {
            color: #17365d;
            font-size: 19px;
            margin-top: 35px;
        }

        .subtitle {
            color: #667085;
            margin-bottom: 25px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #17365d;
            text-decoration: none;
            font-weight: bold;
        }

        .filter {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }

        .filter label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        input {
            padding: 10px;
            border: 1px solid #ccd3dd;
            border-radius: 6px;
        }

        button {
            padding: 11px 18px;
            background: #17365d;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .card p {
            color: #667085;
            margin: 0 0 12px;
        }

        .card h3 {
            font-size: 22px;
            margin: 0;
            color: #17365d;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 650px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #17365d;
            color: white;
        }

        tr:hover {
            background: #f8fafc;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 20px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back" href="../index.php">← Kembali ke Dashboard</a>

    <h1>Laporan Usaha Multi-Divisi</h1>
    <p class="subtitle">
        Ringkasan keuangan, pembelian, penjualan, dan persediaan bahan baku.
    </p>

    <!-- FILTER PERIODE -->
    <form method="GET" class="filter">
        <div>
            <label>Tanggal Awal</label>
            <input type="date" name="awal"
                   value="<?= htmlspecialchars($awal) ?>" required>
        </div>

        <div>
            <label>Tanggal Akhir</label>
            <input type="date" name="akhir"
                   value="<?= htmlspecialchars($akhir) ?>" required>
        </div>

        <button type="submit">Tampilkan Laporan</button>
    </form>

    <!-- RINGKASAN -->
    <h2>Ringkasan Keuangan</h2>

    <div class="cards">
        <div class="card">
            <p>Total Pendapatan Penjualan</p>
            <h3><?= rupiah($pendapatan) ?></h3>
        </div>

        <div class="card">
            <p>Total Pengeluaran Pembelian</p>
            <h3><?= rupiah($pengeluaran) ?></h3>
        </div>

        <div class="card">
            <p>Selisih Pendapatan dan Pengeluaran</p>
            <h3><?= rupiah($selisih) ?></h3>
        </div>
    </div>

    <!-- LAPORAN PEMBELIAN -->
    <h2>Laporan Pengeluaran Pembelian Bahan Baku</h2>

    <div class="table-box">
        <table>
            <tr>
                <th>ID Pembelian</th>
                <th>Tanggal</th>
                <th>Divisi</th>
                <th>Nama Bahan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Total Transaksi</th>
            </tr>

            <?php if (pg_num_rows($result_pembelian) > 0): ?>
                <?php while ($row = pg_fetch_assoc($result_pembelian)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_pembelian']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_pembelian']) ?></td>
                        <td><?= htmlspecialchars($row['nama_divisi']) ?></td>
                        <td><?= htmlspecialchars($row['nama_bahan']) ?></td>
                        <td>
                            <?= angka($row['jumlah']) . ' ' .
                                htmlspecialchars($row['satuan']) ?>
                        </td>
                        <td><?= rupiah($row['subtotal']) ?></td>
                        <td><?= rupiah($row['total_transaksi']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data pembelian pada periode ini.
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- LAPORAN PENJUALAN -->
    <h2>Laporan Pendapatan Penjualan Produk</h2>

    <div class="table-box">
        <table>
            <tr>
                <th>ID Penjualan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Divisi</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Total Transaksi</th>
            </tr>

            <?php if (pg_num_rows($result_penjualan) > 0): ?>
                <?php while ($row = pg_fetch_assoc($result_penjualan)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_penjualan']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_penjualan']) ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td><?= htmlspecialchars($row['nama_divisi']) ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td><?= htmlspecialchars($row['jumlah']) ?></td>
                        <td><?= rupiah($row['subtotal']) ?></td>
                        <td><?= rupiah($row['total_transaksi']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="empty">
                        Belum ada data penjualan pada periode ini.
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- LAPORAN STOK -->
    <h2>Laporan Status Stok Bahan Baku</h2>

    <div class="table-box">
        <table>
            <tr>
                <th>ID Bahan</th>
                <th>Nama Bahan</th>
                <th>Stok Tersedia</th>
                <th>Satuan</th>
                <th>Status</th>
            </tr>

            <?php while ($row = pg_fetch_assoc($result_stok)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_bahan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_bahan']) ?></td>
                    <td><?= angka($row['stok_bahan']) ?></td>
                    <td><?= htmlspecialchars($row['satuan']) ?></td>
                    <td>
                        <?= (float)$row['stok_bahan'] <= 0
                            ? 'Stok Habis'
                            : 'Tersedia' ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>
</body>
</html>
