
<?php
require_once "../config/db.php";

$id_pembelian = $_GET["id_pembelian"] ?? "";
$id_bahan = $_GET["id_bahan"] ?? "";

$data = pg_query_params(
    $conn,
    "SELECT * FROM detail_pembelian
     WHERE id_pembelian = $1 AND id_bahan = $2",
    array($id_pembelian, $id_bahan)
);

if (!$data || pg_num_rows($data) === 0) {
    die("Detail pembelian tidak ditemukan.");
}

$row = pg_fetch_assoc($data);
$harga_lama = (float)$row["subtotal"] / (float)$row["jumlah"];
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $jumlah_baru = filter_var($_POST["jumlah"], FILTER_VALIDATE_FLOAT);
    $harga_baru = filter_var($_POST["harga_satuan"], FILTER_VALIDATE_FLOAT);

    if ($jumlah_baru === false || $jumlah_baru <= 0 ||
        $harga_baru === false || $harga_baru <= 0) {
        $pesan = "Jumlah dan harga harus lebih dari 0.";
    } else {
        $jumlah_lama = (float)$row["jumlah"];
        $selisih = $jumlah_baru - $jumlah_lama;
        $subtotal_baru = $jumlah_baru * $harga_baru;

        pg_query($conn, "BEGIN");

        $stok = pg_query_params(
            $conn,
            "SELECT stok_bahan FROM bahan_baku WHERE id_bahan = $1 FOR UPDATE",
            array($id_bahan)
        );

        $stok_row = $stok ? pg_fetch_assoc($stok) : false;

        if (!$stok_row || (float)$stok_row["stok_bahan"] + $selisih < 0) {
            pg_query($conn, "ROLLBACK");
            $pesan = "Stok tidak mencukupi untuk perubahan jumlah tersebut.";
        } else {
            $update_detail = pg_query_params(
                $conn,
                "UPDATE detail_pembelian
                 SET jumlah = $1, subtotal = $2
                 WHERE id_pembelian = $3 AND id_bahan = $4",
                array($jumlah_baru, $subtotal_baru, $id_pembelian, $id_bahan)
            );

            $update_stok = $update_detail ? pg_query_params(
                $conn,
                "UPDATE bahan_baku
                 SET stok_bahan = stok_bahan + $1
                 WHERE id_bahan = $2",
                array($selisih, $id_bahan)
            ) : false;

            $update_nominal = $update_stok ? pg_query_params(
                $conn,
                "UPDATE transaksi_pembelian
                 SET nominal = (
                     SELECT COALESCE(SUM(subtotal), 0)
                     FROM detail_pembelian
                     WHERE id_pembelian = $1
                 )
                 WHERE id_pembelian = $1",
                array($id_pembelian)
            ) : false;

            if ($update_detail && $update_stok && $update_nominal) {
                pg_query($conn, "COMMIT");
                header("Location: index.php");
                exit;
            } else {
                pg_query($conn, "ROLLBACK");
                $pesan = "Gagal memperbarui detail pembelian.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Detail Pembelian</title>
<style>
body { font-family:Arial; background:#f4f6f9; padding:30px; }
.container { max-width:550px; margin:auto; background:white; padding:25px; border-radius:10px; }
h1 { color:#172554; }
label { display:block; margin-top:18px; margin-bottom:7px; font-weight:bold; }
input { width:100%; padding:11px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
button { margin-top:22px; padding:11px 18px; background:#1d4ed8; color:white; border:0; border-radius:6px; cursor:pointer; }
a { color:#1d4ed8; text-decoration:none; }
</style>
</head>
<body>
<div class="container">

<a href="index.php">← Kembali</a>
<h1>Edit Detail Pembelian</h1>

<?php if ($pesan !== "") { ?>
<p style="color:#b91c1c"><?php echo htmlspecialchars($pesan); ?></p>
<?php } ?>

<form method="POST">

<label>ID Pembelian</label>
<input type="text" value="<?php echo htmlspecialchars($id_pembelian); ?>" disabled>

<label>Bahan Baku</label>
<input type="text" value="<?php echo htmlspecialchars($id_bahan); ?>" disabled>

<label>Jumlah Pembelian</label>
<input type="number" name="jumlah" min="0.01" step="0.01"
       value="<?php echo htmlspecialchars($row['jumlah']); ?>" required>

<label>Harga Satuan (Rp)</label>
<input type="number" name="harga_satuan" min="0.01" step="0.01"
       value="<?php echo htmlspecialchars(number_format($harga_lama, 2, '.', '')); ?>" required>

<p><small>Perubahan jumlah akan menyesuaikan stok bahan baku. Nominal transaksi dihitung ulang.</small></p>

<button type="submit">Simpan Perubahan</button>
</form>

</div>
</body>
</html>
