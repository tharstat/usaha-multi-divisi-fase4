
<?php
require_once "../config/db.php";

$id_bahan = $_GET['id'] ?? '';

$query = "SELECT * FROM bahan_baku WHERE id_bahan = $1";
$result = pg_query_params($conn, $query, [$id_bahan]);

if (!$result || pg_num_rows($result) == 0) {
    die("Data bahan baku tidak ditemukan!");
}

$data = pg_fetch_assoc($result);

if (isset($_POST['simpan'])) {
    $nama_bahan = trim($_POST['nama_bahan']);
    $stok_bahan = trim($_POST['stok_bahan']);
    $satuan = trim($_POST['satuan']);

    if ($nama_bahan == "" || $stok_bahan == "" || $satuan == "") {
        $error = "Semua kolom wajib diisi!";
    } elseif (!is_numeric($stok_bahan) || $stok_bahan < 0) {
        $error = "Stok harus berupa angka dan tidak boleh negatif!";
    } else {
        $update = "UPDATE bahan_baku
                   SET nama_bahan = $1,
                       stok_bahan = $2,
                       satuan = $3
                   WHERE id_bahan = $4";

        $hasil = pg_query_params(
            $conn,
            $update,
            [$nama_bahan, $stok_bahan, $satuan, $id_bahan]
        );

        if ($hasil) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal mengubah data: " . pg_last_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Bahan Baku</title>
<style>
body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}
.container {
    max-width: 600px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
}
h1 { color: #172554; }
label {
    display: block;
    margin-top: 15px;
    margin-bottom: 7px;
    font-weight: bold;
}
input {
    width: 100%;
    padding: 11px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 6px;
}
button {
    margin-top: 20px;
    padding: 11px 18px;
    background: #1d4ed8;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.back {
    color: #1d4ed8;
    text-decoration: none;
}
.error { color: red; }
</style>
</head>
<body>

<div class="container">
<a class="back" href="index.php">← Kembali ke Data Bahan Baku</a>

<h1>Edit Bahan Baku</h1>

<?php if (isset($error)) { ?>
<p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<form method="POST">
    <label>ID Bahan</label>
    <input type="text"
           value="<?php echo htmlspecialchars($data['id_bahan']); ?>"
           disabled>

    <label>Nama Bahan</label>
    <input type="text" name="nama_bahan"
           value="<?php echo htmlspecialchars($data['nama_bahan']); ?>"
           required>

    <label>Stok Bahan</label>
    <input type="number" name="stok_bahan"
           min="0" step="any"
           value="<?php echo htmlspecialchars($data['stok_bahan']); ?>"
           required>

    <label>Satuan</label>
    <input type="text" name="satuan"
           value="<?php echo htmlspecialchars($data['satuan']); ?>"
           required>

    <button type="submit" name="simpan">Simpan Perubahan</button>
</form>
</div>

</body>
</html>
