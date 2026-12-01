
<?php
require_once "../config/db.php";

$transaksi = pg_query(
    $conn,
    "SELECT id_penjualan FROM transaksi_penjualan ORDER BY id_penjualan"
);

$produk = pg_query(
    $conn,
    "SELECT id_produk, nama_produk, harga_jual
     FROM produk
     ORDER BY id_produk"
);

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_penjualan = $_POST["id_penjualan"];
    $id_produk = $_POST["id_produk"];
    $jumlah = filter_var($_POST["jumlah"], FILTER_VALIDATE_INT);

    if ($jumlah === false || $jumlah <= 0) {
        $pesan = "Jumlah produk harus berupa bilangan bulat lebih dari 0.";
    } else {
        pg_query($conn, "BEGIN");

        $harga = pg_query_params(
            $conn,
            "SELECT harga_jual FROM produk WHERE id_produk = $1",
            array($id_produk)
        );

        if (!$harga || pg_num_rows($harga) === 0) {
            pg_query($conn, "ROLLBACK");
            $pesan = "Produk tidak ditemukan.";
        } else {
            $data_harga = pg_fetch_assoc($harga);
            $subtotal = $jumlah * (float)$data_harga["harga_jual"];

            $insert = pg_query_params(
                $conn,
                "INSERT INTO detail_penjualan
                    (id_penjualan, id_produk, jumlah, subtotal)
                 VALUES ($1, $2, $3, $4)
                 ON CONFLICT (id_penjualan, id_produk)
                 DO UPDATE SET
                    jumlah = detail_penjualan.jumlah + EXCLUDED.jumlah,
                    subtotal = detail_penjualan.subtotal + EXCLUDED.subtotal",
                array($id_penjualan, $id_produk, $jumlah, $subtotal)
            );

            if ($insert) {
                $update = pg_query_params(
                    $conn,
                    "UPDATE transaksi_penjualan
                     SET nominal = (
                         SELECT COALESCE(SUM(subtotal), 0)
                         FROM detail_penjualan
                         WHERE id_penjualan = $1
                     )
                     WHERE id_penjualan = $1",
                    array($id_penjualan)
                );

                if ($update) {
                    pg_query($conn, "COMMIT");
                    header("Location: index.php");
                    exit;
                }
            }

            pg_query($conn, "ROLLBACK");
            $pesan = "Gagal menyimpan detail penjualan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Detail Penjualan</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    padding: 30px;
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
    margin-top: 18px;
    margin-bottom: 7px;
    font-weight: bold;
}
select, input {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}
button {
    margin-top: 22px;
    padding: 11px 18px;
    background: #1d4ed8;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.back {
    display: inline-block;
    margin-bottom: 20px;
    color: #1d4ed8;
    text-decoration: none;
}
.pesan {
    color: #b91c1c;
    margin-top: 15px;
}
</style>
</head>

<body>
<div class="container">

<a class="back" href="index.php">← Kembali ke Detail Penjualan</a>

<h1>Tambah Detail Penjualan</h1>
<p>Masukkan produk yang tercatat dalam transaksi penjualan.</p>

<?php if ($pesan !== "") { ?>
    <p class="pesan"><?php echo htmlspecialchars($pesan); ?></p>
<?php } ?>

<form method="POST">

    <label>ID Penjualan</label>
    <select name="id_penjualan" required>
        <option value="">-- Pilih Transaksi --</option>
        <?php while ($row = pg_fetch_assoc($transaksi)) { ?>
            <option value="<?php echo htmlspecialchars($row['id_penjualan']); ?>">
                <?php echo htmlspecialchars($row['id_penjualan']); ?>
            </option>
        <?php } ?>
    </select>

    <label>Produk</label>
    <select name="id_produk" required>
        <option value="">-- Pilih Produk --</option>
        <?php while ($row = pg_fetch_assoc($produk)) { ?>
            <option value="<?php echo htmlspecialchars($row['id_produk']); ?>">
                <?php
                echo htmlspecialchars($row['id_produk'] . " - " .
                    $row['nama_produk'] . " (Rp " .
                    number_format((float)$row['harga_jual'], 0, ',', '.') . ")");
                ?>
            </option>
        <?php } ?>
    </select>

    <label>Jumlah Produk</label>
    <input type="number" name="jumlah" min="1" step="1" required>

    <button type="submit">Simpan Detail Penjualan</button>

</form>
</div>
</body>
</html>
