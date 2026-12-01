
<?php
require_once "../config/db.php";

$query = "
    SELECT
        d.id_pembelian,
        d.id_bahan,
        b.nama_bahan,
        b.satuan,
        d.jumlah,
        d.subtotal
    FROM detail_pembelian d
    JOIN bahan_baku b ON d.id_bahan = b.id_bahan
    ORDER BY d.id_pembelian, d.id_bahan
";

$result = pg_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pembelian</title>
<style>
body { font-family:Arial; background:#f4f6f9; padding:30px; }
.container { background:white; padding:25px; border-radius:10px; }
h1 { color:#172554; }
a { text-decoration:none; }
.back { display:inline-block; margin-bottom:20px; color:#1d4ed8; }
.btn { display:inline-block; padding:10px 15px; background:#1d4ed8; color:white; border-radius:6px; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th,td { padding:13px; border-bottom:1px solid #ddd; text-align:left; }
th { background:#172554; color:white; }
tr:hover { background:#f1f5f9; }
.aksi a { margin-right:10px; }
</style>
</head>
<body>
<div class="container">

<a class="back" href="../index.php">← Kembali ke Dashboard</a>

<h1>Detail Pembelian</h1>
<p>Daftar bahan baku yang tercatat dalam setiap transaksi pembelian.</p>

<a href="tambah.php" class="btn">+ Tambah Detail Pembelian</a>

<table>
<tr>
    <th>No.</th>
    <th>ID Pembelian</th>
    <th>ID Bahan</th>
    <th>Nama Bahan</th>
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
    <td><?php echo htmlspecialchars($row['id_pembelian']); ?></td>
    <td><?php echo htmlspecialchars($row['id_bahan']); ?></td>
    <td><?php echo htmlspecialchars($row['nama_bahan']); ?></td>
    <td><?php echo htmlspecialchars($row['jumlah'] . " " . $row['satuan']); ?></td>
    <td>Rp <?php echo number_format((float)$row['subtotal'],0,',','.'); ?></td>
    <td class="aksi">
        <a href="edit.php?id_pembelian=<?php echo urlencode($row['id_pembelian']); ?>&id_bahan=<?php echo urlencode($row['id_bahan']); ?>">Edit</a>
        <a href="hapus.php?id_pembelian=<?php echo urlencode($row['id_pembelian']); ?>&id_bahan=<?php echo urlencode($row['id_bahan']); ?>"
           onclick="return confirm('Yakin ingin menghapus detail pembelian ini? Stok bahan baku juga akan dikurangi.')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>
