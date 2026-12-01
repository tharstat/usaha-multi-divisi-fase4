
<?php
require_once "../config/db.php";

$id_pembelian = $_GET["id_pembelian"] ?? "";
$id_bahan = $_GET["id_bahan"] ?? "";

pg_query($conn, "BEGIN");

$data = pg_query_params(
    $conn,
    "SELECT jumlah FROM detail_pembelian
     WHERE id_pembelian = $1 AND id_bahan = $2
     FOR UPDATE",
    array($id_pembelian, $id_bahan)
);

if (!$data || pg_num_rows($data) === 0) {
    pg_query($conn, "ROLLBACK");
    die("Detail pembelian tidak ditemukan.");
}

$row = pg_fetch_assoc($data);
$jumlah = (float)$row["jumlah"];

$stok = pg_query_params(
    $conn,
    "SELECT stok_bahan FROM bahan_baku WHERE id_bahan = $1 FOR UPDATE",
    array($id_bahan)
);

$stok_row = $stok ? pg_fetch_assoc($stok) : false;

if (!$stok_row || (float)$stok_row["stok_bahan"] < $jumlah) {
    pg_query($conn, "ROLLBACK");
    die("Stok tidak mencukupi untuk membatalkan pembelian ini. Periksa penggunaan bahan baku terlebih dahulu.");
}

$hapus = pg_query_params(
    $conn,
    "DELETE FROM detail_pembelian
     WHERE id_pembelian = $1 AND id_bahan = $2",
    array($id_pembelian, $id_bahan)
);

$update_stok = $hapus ? pg_query_params(
    $conn,
    "UPDATE bahan_baku
     SET stok_bahan = stok_bahan - $1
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

if ($hapus && $update_stok && $update_nominal) {
    pg_query($conn, "COMMIT");
    header("Location: index.php");
    exit;
}

pg_query($conn, "ROLLBACK");
die("Gagal menghapus detail pembelian.");
?>
