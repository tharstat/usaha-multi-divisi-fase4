
<?php

$host = "localhost";
$port = "5432";
$dbname = "usaha_multi_divisi";
$user = "postgres";
$password = "ISI_PASSWORD_DATABASE";

$conn = pg_connect(
    "host=$host port=$port dbname=$dbname user=$user password=$password"
);

if (!$conn) {
    die("Koneksi database gagal!");
}

?>
