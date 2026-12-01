
<?php
require_once "../config/db.php";

if (!isset($_GET['id'])) {
    die("ID pelanggan tidak ditemukan.");
}

$id = $_GET['id'];

$query = "DELETE FROM pelanggan WHERE id_pelanggan = $1";

$result = pg_query_params($conn, $query, [$id]);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    die("Gagal menghapus pelanggan: " . pg_last_error($conn));
}
?>
