
<?php
require_once "../config/db.php";

// Mengambil seluruh data pelanggan
$query = "SELECT * FROM pelanggan ORDER BY id_pelanggan";
$result = pg_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data pelanggan: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            color: #172554;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1d4ed8;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #172554;
            color: white;
        }

        tr:hover {
            background: #f1f5f9;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #1d4ed8;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="../index.php">← Kembali ke Dashboard</a>

    <h1>Data Pelanggan</h1>
    <p>Daftar seluruh pelanggan usaha.</p>

    <a href="tambah.php" class="btn">+ Tambah Pelanggan</a>

    <table>
        <tr>
            <th>No.</th>
            <th>ID Pelanggan</th>
            <th>Nama Pelanggan</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($row = pg_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['id_pelanggan']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
            <td><?php echo htmlspecialchars($row['kontak'] ?? '-'); ?></td>
            <td>
                <a href="edit.php?id=<?php echo urlencode($row['id_pelanggan']); ?>">
                    Edit
                </a>

                |

                <a href="hapus.php?id=<?php echo urlencode($row['id_pelanggan']); ?>"
                onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
