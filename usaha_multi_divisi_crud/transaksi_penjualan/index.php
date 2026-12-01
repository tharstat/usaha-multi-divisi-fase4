
<?php
require_once "../config/db.php";

$query = "
    SELECT
        t.id_penjualan,
        t.tanggal_penjualan,
        t.nominal,
        t.id_pelanggan,
        p.nama_pelanggan,
        t.id_staff_marketing,
        a.nama AS nama_staff
    FROM transaksi_penjualan t
    JOIN pelanggan p
        ON t.id_pelanggan = p.id_pelanggan
    JOIN anggota a
        ON t.id_staff_marketing = a.id_anggota
    ORDER BY t.id_penjualan
";

$result = pg_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data transaksi: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Penjualan</title>

<style>
body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}
.container {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
h1 { color: #172554; }
a {
    text-decoration: none;
    color: #1d4ed8;
}
.back {
    display: inline-block;
    margin-bottom: 20px;
}
.btn {
    display: inline-block;
    padding: 10px 15px;
    background: #1d4ed8;
    color: white;
    border-radius: 6px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}
th {
    background: #172554;
    color: white;
}
tr:hover {
    background: #f1f5f9;
}
</style>
</head>

<body>
<div class="container">

<a class="back" href="../index.php">← Kembali ke Dashboard</a>

<h1>Transaksi Penjualan</h1>
<p>Daftar transaksi penjualan produk kepada pelanggan.</p>

<a href="tambah.php" class="btn">+ Tambah Transaksi</a>

<table>
<tr>
    <th>No.</th>
    <th>ID Penjualan</th>
    <th>Tanggal</th>
    <th>Pelanggan</th>
    <th>Staff Marketing</th>
    <th>Nominal</th>
</tr>

<?php
$no = 1;
while ($row = pg_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row['id_penjualan']); ?></td>
    <td><?php echo htmlspecialchars($row['tanggal_penjualan']); ?></td>
    <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
    <td><?php echo htmlspecialchars($row['nama_staff']); ?></td>
    <td>Rp <?php echo number_format((float)$row['nominal'], 0, ',', '.'); ?></td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>
