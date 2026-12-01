
<?php
require_once "../config/db.php";

$id = $_GET["id"] ?? "";

$query = "
    SELECT s.id_anggota, a.nama, s.nama_divisi
    FROM staff_divisi s
    JOIN anggota a ON s.id_anggota = a.id_anggota
    WHERE s.id_anggota = $1
";

$result = pg_query_params($conn, $query, [$id]);

if (!$result || pg_num_rows($result) == 0) {
    die("Data staff divisi tidak ditemukan.");
}

$data = pg_fetch_assoc($result);
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_divisi = $_POST["nama_divisi"] ?? "";

    $daftar_divisi = [
        "Marketing",
        "Produksi",
        "Keuangan",
        "Medbrand",
        "Kreatif"
    ];

    if (!in_array($nama_divisi, $daftar_divisi)) {
        $error = "Nama divisi tidak valid.";
    } else {
        $update = "
            UPDATE staff_divisi
            SET nama_divisi = $1
            WHERE id_anggota = $2
        ";

        $hasil = pg_query_params($conn, $update, [$nama_divisi, $id]);

        if ($hasil) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui data staff divisi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Staff Divisi</title>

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

<h1>Edit Staff Divisi</h1>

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

    <label>Nama Divisi</label>
    <select name="nama_divisi" required>
        <?php foreach (["Marketing", "Produksi", "Keuangan", "Medbrand", "Kreatif"] as $divisi) { ?>
            <option value="<?php echo $divisi; ?>"
                <?php echo $data['nama_divisi'] == $divisi ? 'selected' : ''; ?>>
                <?php echo $divisi; ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Simpan Perubahan</button>

</form>
</div>
</body>
</html>
