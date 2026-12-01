
<?php
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_anggota = trim($_POST["id_anggota"]);
    $nama = trim($_POST["nama"]);
    $kontak = trim($_POST["kontak"]);

    if ($id_anggota == "" || $nama == "") {
        $error = "ID Anggota dan Nama Anggota wajib diisi.";
    } else {
        $query = "INSERT INTO anggota (id_anggota, nama, kontak)
                  VALUES ($1, $2, $3)";

        $result = pg_query_params(
            $conn,
            $query,
            [$id_anggota, $nama, $kontak]
        );

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan anggota. Pastikan ID belum digunakan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Anggota</title>

<style>
body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}
.container {
    max-width: 550px;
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
}
input {
    width: 100%;
    padding: 11px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    margin-top: 20px;
    padding: 11px 18px;
    background: #1d4ed8;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.back {
    color: #1d4ed8;
    text-decoration: none;
}
.error {
    color: #b91c1c;
    margin-top: 15px;
}
</style>
</head>

<body>
<div class="container">

<a href="index.php" class="back">← Kembali</a>

<h1>Tambah Anggota</h1>

<?php if ($error != "") { ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<form method="POST">

    <label>ID Anggota</label>
    <input type="text" name="id_anggota" required>

    <label>Nama Anggota</label>
    <input type="text" name="nama" required>

    <label>Kontak</label>
    <input type="text" name="kontak">

    <button type="submit">Simpan Anggota</button>

</form>
</div>
</body>
</html>
