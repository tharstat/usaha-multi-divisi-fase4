
<?php
require_once "../config/db.php";

$staff = pg_query(
    $conn,
    "SELECT s.id_anggota, a.nama
     FROM staff_divisi s
     JOIN anggota a ON s.id_anggota = a.id_anggota
     WHERE s.nama_divisi = 'Produksi'
     ORDER BY s.id_anggota"
);

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = trim($_POST["id_pembelian"]);
    $tanggal = $_POST["tanggal_pembelian"];
    $id_staff = $_POST["id_staff_produksi"];

    $insert = pg_query_params(
        $conn,
        "INSERT INTO transaksi_pembelian
         (id_pembelian, tanggal_pembelian, nominal, id_staff_produksi)
         VALUES ($1, $2, 0, $3)",
        array($id, $tanggal, $id_staff)
    );

    if ($insert) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Gagal menambahkan transaksi. Pastikan ID belum digunakan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Transaksi Pembelian</title>
<style>
body { font-family:Arial; background:#f4f6f9; padding:30px; }
.container { max-width:550px; margin:auto; background:white; padding:25px; border-radius:10px; }
h1 { color:#172554; }
label { display:block; margin-top:18px; margin-bottom:7px; font-weight:bold; }
input,select { width:100%; padding:11px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
button { margin-top:22px; padding:11px 18px; background:#1d4ed8; color:white; border:0; border-radius:6px; cursor:pointer; }
a { color:#1d4ed8; text-decoration:none; }
.pesan { color:#b91c1c; }
</style>
</head>
<body>
<div class="container">

<a href="index.php">← Kembali</a>
<h1>Tambah Transaksi Pembelian</h1>

<?php if ($pesan !== "") { ?>
<p class="pesan"><?php echo htmlspecialchars($pesan); ?></p>
<?php } ?>

<form method="POST">

<label>ID Pembelian</label>
<input type="text" name="id_pembelian" placeholder="Contoh: PB006" required>

<label>Tanggal Pembelian</label>
<input type="date" name="tanggal_pembelian" value="<?php echo date('Y-m-d'); ?>" required>

<label>Staff Produksi</label>
<select name="id_staff_produksi" required>
    <option value="">-- Pilih Staff Produksi --</option>
    <?php while ($row = pg_fetch_assoc($staff)) { ?>
    <option value="<?php echo htmlspecialchars($row['id_anggota']); ?>">
        <?php echo htmlspecialchars($row['id_anggota'] . " - " . $row['nama']); ?>
    </option>
    <?php } ?>
</select>

<p><small>Nominal akan dihitung otomatis setelah detail pembelian ditambahkan.</small></p>

<button type="submit">Simpan Transaksi</button>
</form>

</div>
</body>
</html>
