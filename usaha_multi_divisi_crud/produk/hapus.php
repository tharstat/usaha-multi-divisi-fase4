
<?php
require_once "../config/db.php";

if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan.");
}

$id = $_GET['id'];

$query = "DELETE FROM produk WHERE id_produk = $1";

$result = pg_query_params($conn, $query, [$id]);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    die("Gagal menghapus produk: " . pg_last_error($conn));
}
?>
