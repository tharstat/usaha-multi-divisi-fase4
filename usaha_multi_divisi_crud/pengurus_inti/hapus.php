
<?php
require_once "../config/db.php";

$id = $_GET["id"] ?? "";

if ($id == "") {
    die("ID anggota tidak ditemukan.");
}

$query = "DELETE FROM pengurus_inti WHERE id_anggota = $1";

$result = pg_query_params($conn, $query, [$id]);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    die("Gagal menghapus pengurus inti.");
}
?>
