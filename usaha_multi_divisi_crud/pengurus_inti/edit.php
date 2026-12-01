
<?php
require_once "../config/db.php";

$id = $_GET["id"] ?? "";

$query = "
    SELECT p.id_anggota, a.nama, p.jabatan
    FROM pengurus_inti p
    JOIN anggota a ON p.id_anggota = a.id_anggota
    WHERE p.id_anggota = $1
";

$result = pg_query_params($conn, $query, [$id]);

if (!$result || pg_num_rows($result) == 0) {
    die("Data pengurus tidak ditemukan.");
}

$data = pg_fetch_assoc($result);
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jabatan = $_POST["jabatan"] ?? "";

    if (!in_array($jabatan, ["Direktur", "Wakil Direktur"])) {
        $error = "Jabatan tidak valid.";
    } else {
        $update = "
            UPDATE pengurus_inti
            SET jabatan = $1
            WHERE id_anggota = $2
        ";

        $hasil = pg_query_params($conn, $update, [$jabatan, $id]);

        if ($hasil) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui jabatan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pengurus Inti</title>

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
input, select {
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
.error { color: #b91c1c; }
</style>
</head>

<body>
<div class="container">

<a href="index.php" class="back">← Kembali</a>

<h1>Edit Pengurus Inti</h1>

<?php if ($error != "") { ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<form method="POST">

    <label>ID Anggota</label>
    <input type="text"
           value="<?php echo htmlspecialchars($data['id_anggota']); ?>"
           disabled>

    <label>Nama Anggota</label>
    <input type="text"
           value="<?php echo htmlspecialchars($data['nama']); ?>"
           disabled>

    <label>Jabatan</label>
    <select name="jabatan" required>
        <option value="Direktur"
            <?php echo $data['jabatan'] == 'Direktur' ? 'selected' : ''; ?>>
            Direktur
        </option>

        <option value="Wakil Direktur"
            <?php echo $data['jabatan'] == 'Wakil Direktur' ? 'selected' : ''; ?>>
            Wakil Direktur
        </option>
    </select>

    <button type="submit">Simpan Perubahan</button>

</form>
</div>
</body>
</html>
