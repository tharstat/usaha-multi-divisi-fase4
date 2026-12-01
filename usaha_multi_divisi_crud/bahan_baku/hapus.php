
<?php
require_once "../config/db.php";

$id_bahan = $_GET['id'] ?? '';

if ($id_bahan == '') {
    die("ID bahan baku tidak ditemukan!");
}

$query = "DELETE FROM bahan_baku WHERE id_bahan = $1";
$result = pg_query_params($conn, $query, [$id_bahan]);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    die("Gagal menghapus data. Data mungkin sedang digunakan dalam transaksi pembelian. " . pg_last_error($conn));
}
?>
