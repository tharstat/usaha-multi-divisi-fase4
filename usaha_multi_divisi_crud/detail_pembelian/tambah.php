
<?php
require_once "../config/db.php";

$transaksi = pg_query(
    $conn,
    "SELECT id_pembelian FROM transaksi_pembelian ORDER BY id_pembelian"
);

$bahan = pg_query(
    $conn,
    "SELECT id_bahan, nama_bahan, satuan
     FROM bahan_baku ORDER BY id_bahan"
);

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_pembelian = trim($_POST["id_pembelian"]);
    $id_bahan = trim($_POST["id_bahan"]);
    $jumlah = filter_var($_POST["jumlah"], FILTER_VALIDATE_FLOAT);
    $harga = filter_var($_POST["harga_satuan"], FILTER_VALIDATE_FLOAT);

    if ($jumlah === false || $jumlah <= 0 || $harga === false || $harga <= 0) {
        $pesan = "Jumlah dan harga satuan harus lebih dari 0.";
    } else {
        $subtotal = $jumlah * $harga;

        pg_query($conn, "BEGIN");

        $cek_bahan = pg_query_params(
            $conn,
            "SELECT stok_bahan FROM bahan_baku WHERE id_bahan = $1 FOR UPDATE",
            array($id_bahan)
        );

        if (!$cek_bahan || pg_num_rows($cek_bahan) === 0) {
            pg_query($conn, "ROLLBACK");
            $pesan = "Bahan baku tidak ditemukan.";
        } else {
            $insert = pg_query_params(
                $conn,
                "INSERT INTO detail_pembelian
                    (id_pembelian, id_bahan, jumlah, subtotal)
                 VALUES ($1, $2, $3, $4)
                 ON CONFLICT (id_pembelian, id_bahan)
                 DO UPDATE SET
                    jumlah = detail_pembelian.jumlah + EXCLUDED.jumlah,
                    subtotal = detail_pembelian.subtotal + EXCLUDED.subtotal",
                array($id_pembelian, $id_bahan, $jumlah, $subtotal)
            );

            $update_stok = $insert ? pg_query_params(
                $conn,
                "UPDATE bahan_baku
                 SET stok_bahan = stok_bahan + $1
                 WHERE id_bahan = $2",
                array($jumlah, $id_bahan)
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

            if ($insert && $update_stok && $update_nominal) {
                pg_query($conn, "COMMIT");
                header("Location: index.php");
                exit;
            } else {
                pg_query($conn, "ROLLBACK");
                $pesan = "Gagal menyimpan detail pembelian. Periksa transaksi dan bahan baku.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Detail Pembelian</title>
<style>
body { font-family:Arial; background:#f4f6f9; padding:30px; }
.container { max-width:550px; margin:auto; background:white; padding:25px; border-radius:10px; }
h1 { color:#172554; }
label { display:block; margin-top:18px; margin-bottom:7px; font-weight:bold; }
input,select { width:100%; padding:11px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
button { margin-top:22px; padding:11px 18px; background:#1d4ed8; color:white; border:0; border-radius:6px; cursor:pointer; }
a { color:#1d4ed8; text-decoration:none; }
.pesan { color:#b91c1c; }
</style>
</head>
<body>
<div class="container">

<a href="index.php">← Kembali</a>
<h1>Tambah Detail Pembelian</h1>

<?php if ($pesan !== "") { ?>
<p class="pesan"><?php echo htmlspecialchars($pesan); ?></p>
<?php } ?>

<form method="POST">

<label>ID Pembelian</label>
<select name="id_pembelian" required>
    <option value="">-- Pilih Transaksi --</option>
    <?php while ($row = pg_fetch_assoc($transaksi)) { ?>
    <option value="<?php echo htmlspecialchars($row['id_pembelian']); ?>">
        <?php echo htmlspecialchars($row['id_pembelian']); ?>
    </option>
    <?php } ?>
</select>

<label>Bahan Baku</label>
<select name="id_bahan" required>
    <option value="">-- Pilih Bahan Baku --</option>
    <?php while ($row = pg_fetch_assoc($bahan)) { ?>
    <option value="<?php echo htmlspecialchars($row['id_bahan']); ?>">
        <?php echo htmlspecialchars($row['id_bahan'] . " - " . $row['nama_bahan'] . " (" . $row['satuan'] . ")"); ?>
    </option>
    <?php } ?>
</select>

<label>Jumlah Pembelian</label>
<input type="number" name="jumlah" min="0.01" step="0.01" required>

<label>Harga Satuan (Rp)</label>
<input type="number" name="harga_satuan" min="0.01" step="0.01" required>

<p><small>Subtotal dihitung otomatis. Stok bahan baku dan nominal transaksi juga diperbarui setelah disimpan.</small></p>

<button type="submit">Simpan Detail Pembelian</button>
</form>

</div>
</body>
</html>
