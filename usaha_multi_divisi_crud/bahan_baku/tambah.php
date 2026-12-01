
<?php
require_once "../config/db.php";

if (isset($_POST['simpan'])) {
    $id_bahan = trim($_POST['id_bahan']);
    $nama_bahan = trim($_POST['nama_bahan']);
    $stok_bahan = trim($_POST['stok_bahan']);
    $satuan = trim($_POST['satuan']);

    if ($id_bahan == "" || $nama_bahan == "" || $stok_bahan == "" || $satuan == "") {
        $error = "Semua kolom wajib diisi!";
    } elseif (!is_numeric($stok_bahan) || $stok_bahan < 0) {
        $error = "Stok harus berupa angka dan tidak boleh negatif!";
    } else {
        $query = "INSERT INTO bahan_baku
                  (id_bahan, nama_bahan, stok_bahan, satuan)
                  VALUES ($1, $2, $3, $4)";

        $result = pg_query_params(
            $conn,
            $query,
            [$id_bahan, $nama_bahan, $stok_bahan, $satuan]
        );

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan data: " . pg_last_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Bahan Baku</title>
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

<h1>Tambah Bahan Baku</h1>

<?php if (isset($error)) { ?>
<p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<form method="POST">
    <label>ID Bahan</label>
    <input type="text" name="id_bahan" required>

    <label>Nama Bahan</label>
    <input type="text" name="nama_bahan" required>

    <label>Stok Bahan</label>
    <input type="number" name="stok_bahan" min="0" step="any" required>

    <label>Satuan</label>
    <input type="text" name="satuan" placeholder="Contoh: kg, liter, pcs" required>

    <button type="submit" name="simpan">Simpan Bahan Baku</button>
</form>
</div>

</body>
</html>
