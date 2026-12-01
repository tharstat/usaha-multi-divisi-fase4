
<?php
require_once "../config/db.php";

$id = $_GET["id"] ?? "";

$data = pg_query_params(
    $conn,
    "SELECT * FROM transaksi_pembelian WHERE id_pembelian = $1",
    array($id)
);

if (!$data || pg_num_rows($data) === 0) {
    die("Transaksi pembelian tidak ditemukan.");
}

$row = pg_fetch_assoc($data);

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
    $tanggal = $_POST["tanggal_pembelian"];
    $id_staff = $_POST["id_staff_produksi"];

    $update = pg_query_params(
        $conn,
        "UPDATE transaksi_pembelian
         SET tanggal_pembelian = $1,
             id_staff_produksi = $2
         WHERE id_pembelian = $3",
        array($tanggal, $id_staff, $id)
    );

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Gagal mengubah transaksi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Transaksi Pembelian</title>
<style>
body { font-family:Arial; background:#f4f6f9; padding:30px; }
.container { max-width:550px; margin:auto; background:white; padding:25px; border-radius:10px; }
h1 { color:#172554; }
label { display:block; margin-top:18px; margin-bottom:7px; font-weight:bold; }
input,select { width:100%; padding:11px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
button { margin-top:22px; padding:11px 18px; background:#1d4ed8; color:white; border:0; border-radius:6px; cursor:pointer; }
a { color:#1d4ed8; text-decoration:none; }
</style>
</head>
<body>
<div class="container">

<a href="index.php">← Kembali</a>
<h1>Edit Transaksi Pembelian</h1>

<?php if ($pesan !== "") { echo "<p>" . htmlspecialchars($pesan) . "</p>"; } ?>

<form method="POST">

<label>ID Pembelian</label>
<input type="text" value="<?php echo htmlspecialchars($row['id_pembelian']); ?>" disabled>

<label>Tanggal Pembelian</label>
<input type="date" name="tanggal_pembelian"
       value="<?php echo htmlspecialchars($row['tanggal_pembelian']); ?>" required>

<label>Staff Produksi</label>
<select name="id_staff_produksi" required>
    <?php while ($s = pg_fetch_assoc($staff)) { ?>
    <option value="<?php echo htmlspecialchars($s['id_anggota']); ?>"
        <?php echo $s['id_anggota'] === $row['id_staff_produksi'] ? 'selected' : ''; ?>>
        <?php echo htmlspecialchars($s['id_anggota'] . " - " . $s['nama']); ?>
    </option>
    <?php } ?>
</select>

<button type="submit">Simpan Perubahan</button>
</form>

</div>
</body>
</html>
