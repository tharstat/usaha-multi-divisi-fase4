
<?php
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = trim($_POST['id_pelanggan']);
    $nama = trim($_POST['nama_pelanggan']);
    $kontak = trim($_POST['kontak']);

    $query = "INSERT INTO pelanggan
              (id_pelanggan, nama_pelanggan, kontak)
              VALUES ($1, $2, $3)";

    $result = pg_query_params($conn, $query, [
        $id,
        $nama,
        $kontak === "" ? null : $kontak
    ]);

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        $error = pg_last_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>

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
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="index.php">← Kembali ke Data Pelanggan</a>

    <h1>Tambah Pelanggan</h1>
    <p>Masukkan informasi pelanggan baru.</p>

    <?php if ($error != "") { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST">

        <label>ID Pelanggan</label>
        <input type="text" name="id_pelanggan" placeholder="Contoh: PL006" required>

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" placeholder="Masukkan nama" required>

        <label>Kontak</label>
        <input type="text" name="kontak" placeholder="Masukkan kontak">

        <button type="submit">Simpan Pelanggan</button>

    </form>

</div>

</body>
</html>
