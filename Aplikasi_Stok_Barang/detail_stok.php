<?php
include 'db.php';

$kode_barang = $_GET['kode_barang'];

$query = "SELECT * FROM daftar_stok WHERE kode_barang = '$kode_barang'";
$data = $conn->query($query)->fetch_assoc();

$history = $conn->query("
    SELECT jumlah_tambah, created_at 
    FROM stok_history 
    WHERE kode_barang = '$kode_barang'
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Stok</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; padding:20px; }
        .box { background:#fff; padding:20px; border-radius:8px; max-width:600px; margin:auto; }
        table { width:100%; border-collapse: collapse; margin-top:15px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; }
        th { background:#3498db; color:#fff; }
        a { display:block; margin-top:15px; padding:10px; background:#e74c3c; color:#fff; text-align:center; border-radius:5px; text-decoration:none; }
    </style>
</head>
<body>

<div class="box">
    <h2>Detail Stok Barang</h2>

    <p><strong>Kode Barang:</strong> <?= $data['kode_barang'] ?></p>
    <p><strong>Nama Barang:</strong> <?= $data['nama_barang'] ?></p>
    <p><strong>Stok Sekarang:</strong> <?= $data['stok_awal'] ?></p>

    <h3>Riwayat Penambahan Stok</h3>

    <table>
        <tr>
            <th>Jumlah Tambah</th>
            <th>Tanggal</th>
        </tr>
        <?php 
        if ($history->num_rows > 0) {
            while($h = $history->fetch_assoc()) {
                echo "<tr>
                        <td>{$h['jumlah_tambah']}</td>
                        <td>{$h['created_at']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='2'>Belum ada riwayat</td></tr>";
        }
        ?>
    </table>

    <a href="daftar_stok.php">Kembali</a>
</div>

</body>
</html>
