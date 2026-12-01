
<?php
require_once "../config/db.php";

$error = "";

// Mengambil data pelanggan
$query_pelanggan = "
    SELECT id_pelanggan, nama_pelanggan
    FROM pelanggan
    ORDER BY id_pelanggan
";
$result_pelanggan = pg_query($conn, $query_pelanggan);

// Mengambil staff yang berasal dari divisi Marketing
$query_staff = "
    SELECT s.id_anggota, a.nama
    FROM staff_divisi s
    JOIN anggota a ON s.id_anggota = a.id_anggota
    WHERE s.nama_divisi = 'Marketing'
    ORDER BY s.id_anggota
";
$result_staff = pg_query($conn, $query_staff);

if (!$result_pelanggan || !$result_staff) {
    die("Gagal mengambil data pelanggan atau staff.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_penjualan = trim($_POST["id_penjualan"]);
    $tanggal = $_POST["tanggal_penjualan"];
    $id_pelanggan = $_POST["id_pelanggan"];
    $id_staff = $_POST["id_staff_marketing"];

    if (
        $id_penjualan == "" ||
        $tanggal == "" ||
        $id_pelanggan == "" ||
        $id_staff == ""
    ) {
        $error = "Semua data wajib diisi.";
    } else {
        // Nominal sementara 0.
        // Total akan dihitung dari Detail Penjualan.
        $query = "
            INSERT INTO transaksi_penjualan
            (id_penjualan, tanggal_penjualan, nominal,
             id_pelanggan, id_staff_marketing)
            VALUES ($1, $2, 0, $3, $4)
        ";

        $result = pg_query_params(
            $conn,
            $query,
            [$id_penjualan, $tanggal, $id_pelanggan, $id_staff]
        );

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan transaksi. Pastikan ID transaksi belum digunakan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Transaksi Penjualan</title>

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
.note {
    background: #eff6ff;
    padding: 12px;
    border-radius: 6px;
    color: #1e40af;
    margin-top: 15px;
}
</style>
</head>

<body>
<div class="container">

<a href="index.php" class="back">← Kembali</a>

<h1>Tambah Transaksi Penjualan</h1>

<p class="note">
    Nominal awal diatur menjadi Rp0. Total transaksi akan dihitung
    setelah produk dimasukkan melalui Detail Penjualan.
</p>

<?php if ($error != "") { ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<form method="POST">

    <label>ID Penjualan</label>
    <input type="text" name="id_penjualan"
           placeholder="Contoh: PJ006" required>

    <label>Tanggal Penjualan</label>
    <input type="date" name="tanggal_penjualan"
           value="<?php echo date('Y-m-d'); ?>" required>

    <label>Pelanggan</label>
    <select name="id_pelanggan" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php while ($p = pg_fetch_assoc($result_pelanggan)) { ?>
            <option value="<?php echo htmlspecialchars($p['id_pelanggan']); ?>">
                <?php echo htmlspecialchars($p['id_pelanggan'] . " - " . $p['nama_pelanggan']); ?>
            </option>
        <?php } ?>
    </select>

    <label>Staff Marketing</label>
    <select name="id_staff_marketing" required>
        <option value="">-- Pilih Staff Marketing --</option>
        <?php while ($s = pg_fetch_assoc($result_staff)) { ?>
            <option value="<?php echo htmlspecialchars($s['id_anggota']); ?>">
                <?php echo htmlspecialchars($s['id_anggota'] . " - " . $s['nama']); ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Simpan Transaksi</button>

</form>
</div>
</body>
</html>
