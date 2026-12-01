
<?php
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = trim($_POST['id_produk']);
    $nama = trim($_POST['nama_produk']);
    $harga = trim($_POST['harga_jual']);

    if (!is_numeric($harga) || (float)$harga <= 0) {
        $error = "Harga jual harus berupa angka lebih dari 0.";
    } else {

        $query = "INSERT INTO produk
                  (id_produk, nama_produk, harga_jual)
                  VALUES ($1, $2, $3)";

        $result = pg_query_params($conn, $query, [
            $id,
            $nama,
            $harga
        ]);

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = pg_last_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 550px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            color: #172554;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 11px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            margin-top: 25px;
            padding: 12px 20px;
            background: #1d4ed8;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            color: #1d4ed8;
            text-decoration: none;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="index.php">← Kembali ke Data Produk</a>

    <h1>Tambah Produk</h1>
    <p>Masukkan informasi produk baru.</p>

    <?php if ($error != "") { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST">

        <label>ID Produk</label>
        <input type="text" name="id_produk"
               placeholder="Contoh: PR005" required>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk"
               placeholder="Masukkan nama produk" required>

        <label>Harga Jual (Rp)</label>
        <input type="number" name="harga_jual"
               min="1" step="any"
               placeholder="Contoh: 15000" required>

        <button type="submit">Simpan Produk</button>

    </form>

</div>

</body>
</html>
