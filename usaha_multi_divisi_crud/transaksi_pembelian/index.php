
<?php
require_once "../config/db.php";

$query = "
    SELECT
        t.id_pembelian,
        t.tanggal_pembelian,
        t.nominal,
        t.id_staff_produksi,
        a.nama
    FROM transaksi_pembelian t
    JOIN anggota a
        ON t.id_staff_produksi = a.id_anggota
    ORDER BY t.id_pembelian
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
<title>Transaksi Pembelian</title>
<style>
body { font-family: Arial; background:#f4f6f9; padding:30px; }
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

<h1>Transaksi Pembelian</h1>
<p>Daftar transaksi pembelian bahan baku oleh divisi Produksi.</p>

<a href="tambah.php" class="btn">+ Tambah Transaksi</a>

<table>
<tr>
    <th>No.</th>
    <th>ID Pembelian</th>
    <th>Tanggal</th>
    <th>Staff Produksi</th>
    <th>Nominal</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while ($row = pg_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row['id_pembelian']); ?></td>
    <td><?php echo htmlspecialchars($row['tanggal_pembelian']); ?></td>
    <td><?php echo htmlspecialchars($row['nama']); ?></td>
    <td>Rp <?php echo number_format((float)$row['nominal'],0,',','.'); ?></td>
    <td class="aksi">
        <a href="edit.php?id=<?php echo urlencode($row['id_pembelian']); ?>">Edit</a>
        <a href="hapus.php?id=<?php echo urlencode($row['id_pembelian']); ?>"
           onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>
