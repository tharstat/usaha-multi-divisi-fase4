
<?php
require_once "../config/db.php";

$id = $_GET["id"] ?? "";

$cek = pg_query_params(
    $conn,
    "SELECT id_pembelian FROM transaksi_pembelian WHERE id_pembelian = $1",
    array($id)
);

if (!$cek || pg_num_rows($cek) === 0) {
    die("Transaksi pembelian tidak ditemukan.");
}

$detail = pg_query_params(
    $conn,
    "SELECT 1 FROM detail_pembelian WHERE id_pembelian = $1 LIMIT 1",
    array($id)
);

if (!$detail) {
    die("Gagal memeriksa detail pembelian.");
}

if (pg_num_rows($detail) > 0) {
    die("Transaksi tidak dapat dihapus karena masih memiliki detail pembelian. Hapus atau kelola detailnya terlebih dahulu.");
}

$hapus = pg_query_params(
    $conn,
    "DELETE FROM transaksi_pembelian WHERE id_pembelian = $1",
    array($id)
);

if (!$hapus) {
    die("Gagal menghapus transaksi pembelian.");
}

header("Location: index.php");
exit;
?>
