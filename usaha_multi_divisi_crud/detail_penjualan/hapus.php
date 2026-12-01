
<?php
require_once "../config/db.php";

$id_penjualan = $_GET["id_penjualan"] ?? "";
$id_produk = $_GET["id_produk"] ?? "";

pg_query($conn, "BEGIN");

$hapus = pg_query_params(
    $conn,
    "DELETE FROM detail_penjualan
     WHERE id_penjualan = $1 AND id_produk = $2",
    array($id_penjualan, $id_produk)
);

if ($hapus && pg_affected_rows($hapus) > 0) {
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
    } else {
        pg_query($conn, "ROLLBACK");
        die("Gagal memperbarui nominal transaksi.");
    }
} else {
    pg_query($conn, "ROLLBACK");
    die("Detail penjualan tidak ditemukan atau gagal dihapus.");
}

header("Location: index.php");
exit;
?>
