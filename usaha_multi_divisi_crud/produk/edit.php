
<?php
require_once "../config/db.php";

$error = "";

if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan.");
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama_produk']);
    $harga = trim($_POST['harga_jual']);

    if (!is_numeric($harga) || (float)$harga <= 0) {
        $error = "Harga jual harus berupa angka lebih dari 0.";
    } else {

        $query = "UPDATE produk
                  SET nama_produk = $1, harga_jual = $2
                  WHERE id_produk = $3";

        $result = pg_query_params($conn, $query, [
            $nama,
            $harga,
            $id
        ]);

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = pg_last_error($conn);
        }
    }
}

$query = "SELECT * FROM produk WHERE id_produk = $1";
$result = pg_query_params($conn, $query, [$id]);

if (!$result || pg_num_rows($result) == 0) {
    die("Data produk tidak ditemukan.");
}

$data = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>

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

    <h1>Edit Produk</h1>

    <?php if ($error != "") { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST">

        <label>ID Produk</label>
        <input type="text"
               value="<?php echo htmlspecialchars($data['id_produk']); ?>"
               disabled>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk"
               value="<?php echo htmlspecialchars($data['nama_produk']); ?>"
               required>

        <label>Harga Jual (Rp)</label>
        <input type="number" name="harga_jual"
               min="1" step="any"
               value="<?php echo htmlspecialchars($data['harga_jual']); ?>"
               required>

        <button type="submit">Simpan Perubahan</button>

    </form>

</div>

</body>
</html>
