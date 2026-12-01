
<?php
require_once "../config/db.php";

$error = "";

// Mengambil daftar anggota yang belum menjadi pengurus inti
$query_anggota = "
    SELECT a.id_anggota, a.nama
    FROM anggota a
    WHERE NOT EXISTS (
        SELECT 1
        FROM pengurus_inti p
        WHERE p.id_anggota = a.id_anggota
    )
    ORDER BY a.id_anggota
";

$result_anggota = pg_query($conn, $query_anggota);

if (!$result_anggota) {
    die("Gagal mengambil data anggota.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_anggota = $_POST["id_anggota"] ?? "";
    $jabatan = $_POST["jabatan"] ?? "";

    if ($id_anggota == "" || $jabatan == "") {
        $error = "Semua data wajib dipilih.";
    } elseif (!in_array($jabatan, ["Direktur", "Wakil Direktur"])) {
        $error = "Jabatan tidak valid.";
    } else {
        $query = "
            INSERT INTO pengurus_inti (id_anggota, jabatan)
            VALUES ($1, $2)
        ";

        $result = pg_query_params(
            $conn,
            $query,
            [$id_anggota, $jabatan]
        );

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan pengurus. Periksa kembali data anggota.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pengurus Inti</title>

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
select {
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
}
</style>
</head>

<body>
<div class="container">

<a href="index.php" class="back">← Kembali</a>

<h1>Tambah Pengurus Inti</h1>

<?php if ($error != "") { ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<form method="POST">

    <label>Nama Anggota</label>
    <select name="id_anggota" required>
        <option value="">-- Pilih Anggota --</option>

        <?php
        while ($anggota = pg_fetch_assoc($result_anggota)) {
        ?>
            <option value="<?php echo htmlspecialchars($anggota['id_anggota']); ?>">
                <?php echo htmlspecialchars($anggota['id_anggota'] . " - " . $anggota['nama']); ?>
            </option>
        <?php } ?>
    </select>

    <label>Jabatan</label>
    <select name="jabatan" required>
        <option value="">-- Pilih Jabatan --</option>
        <option value="Direktur">Direktur</option>
        <option value="Wakil Direktur">Wakil Direktur</option>
    </select>

    <button type="submit">Simpan Pengurus</button>

</form>
</div>
</body>
</html>
