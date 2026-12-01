
<?php
require_once "../config/db.php";

$query = "
    SELECT
        p.id_anggota,
        a.nama,
        p.jabatan
    FROM pengurus_inti p
    JOIN anggota a
        ON p.id_anggota = a.id_anggota
    ORDER BY p.id_anggota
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
<title>Data Pengurus Inti</title>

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

<h1>Data Pengurus Inti</h1>
<p>Daftar anggota yang memiliki jabatan dalam kepengurusan inti.</p>

<a href="tambah.php" class="btn">+ Tambah Pengurus</a>

<table>
<tr>
    <th>No.</th>
    <th>ID Anggota</th>
    <th>Nama Anggota</th>
    <th>Jabatan</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while ($row = pg_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row['id_anggota']); ?></td>
    <td><?php echo htmlspecialchars($row['nama']); ?></td>
    <td><?php echo htmlspecialchars($row['jabatan']); ?></td>
    <td>
        <a href="edit.php?id=<?php echo urlencode($row['id_anggota']); ?>">
            Edit
        </a>
    </td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>
