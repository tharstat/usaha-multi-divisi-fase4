
<?php
require_once "../config/db.php";

$query = "
    SELECT
        d.id_penjualan,
        d.id_produk,
        p.nama_produk,
        d.jumlah,
        d.subtotal
    FROM detail_penjualan d
    JOIN produk p
        ON d.id_produk = p.id_produk
    ORDER BY d.id_penjualan, d.id_produk
";

$result = pg_query($conn, $query);

if (!$result) {
    die("Gagal mengambil detail penjualan: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Penjualan</title>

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

<h1>Detail Penjualan</h1>
<p>Daftar produk yang tercatat dalam setiap transaksi penjualan.</p>

<a href="tambah.php" class="btn">+ Tambah Detail Penjualan</a>

<table>
<tr>
    <th>No.</th>
    <th>ID Penjualan</th>
    <th>ID Produk</th>
    <th>Nama Produk</th>
    <th>Jumlah</th>
    <th>Subtotal</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while ($row = pg_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row['id_penjualan']); ?></td>
    <td><?php echo htmlspecialchars($row['id_produk']); ?></td>
    <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
    <td><?php echo htmlspecialchars($row['jumlah']); ?></td>
    <td>Rp <?php echo number_format((float)$row['subtotal'], 0, ',', '.'); ?></td>
    <td>
        <a
            href="hapus.php?id_penjualan=<?php echo urlencode($row['id_penjualan']); ?>&id_produk=<?php echo urlencode($row['id_produk']); ?>"
            onclick="return confirm('Yakin ingin menghapus detail penjualan ini?')"
        >
            Hapus
        </a>
    </td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>
