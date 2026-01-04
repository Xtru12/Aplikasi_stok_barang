<?php
include 'db.php';

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proses saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $stok_awal = (int)$_POST['stok_awal'];

    // Cek apakah kode_barang sudah ada
    $check = "SELECT stok_awal FROM daftar_stok WHERE kode_barang = '$kode_barang'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        // Sudah ada → update stok
        $row = $result->fetch_assoc();
        $stok_baru = $row['stok_awal'] + $stok_awal;

        $update = "UPDATE daftar_stok 
                   SET stok_awal = $stok_baru, updated_at = NOW() 
                   WHERE kode_barang = '$kode_barang'";

           // simpan riwayat
            $conn->query("INSERT INTO stok_history (kode_barang, jumlah_tambah)
                  VALUES ('$kode_barang', $stok_awal)");

        if ($conn->query($update) === TRUE) {
            echo "<script>alert('Stok berhasil diperbarui!'); window.location.href='daftar_stok.php';</script>";
        } else {
            echo "<p>Terjadi kesalahan: " . $conn->error . "</p>";
        }

    } else {
        // Belum ada → insert baru
        $insert = "INSERT INTO daftar_stok 
                   (kode_barang, nama_barang, stok_awal, created_at, updated_at)
                   VALUES ('$kode_barang', '$nama_barang', $stok_awal, NOW(), NOW())";

        // simpan riwayat awal
            $conn->query("INSERT INTO stok_history (kode_barang, jumlah_tambah)
                VALUES ('$kode_barang', $stok_awal)");

        if ($conn->query($insert) === TRUE) {
            echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='daftar_stok.php';</script>";
        } else {
            echo "<p>Terjadi kesalahan: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Stok Barang</title>
    <link rel="shortcut icon" href="images/Logo.png" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1, h2 { text-align: center; color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; color: #555; }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        input:focus, select:focus {
            border-color: #3498db; outline: none;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        button, .back-link {
            width: 48%;
            padding: 12px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        button {
            background-color: #3498db; color: #fff; border: none;
        }

        button:hover { background-color: #2980b9; }
        .back-link {
            background-color: #e74c3c; color: #fff;
        }

        .back-link:hover { background-color: #c0392b; }

        table {
            width: 100%; border-collapse: collapse; margin-top: 20px;
        }

        th, td {
            padding: 10px; text-align: center; border: 1px solid #ddd;
        }

        th { background-color: #3498db; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }

        .btn-delete {
            background-color: #F72C5B;
            padding: 8px 12px;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-delete:hover { background-color: #c0392b; }

        .btn-detail {
            background-color: #2ecc71;
            padding: 8px 12px;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-detail:hover { background-color: #27ae60; }
    </style>
</head>

<body>
<div class="container">
    <h1>Form Input Stok Barang</h1>

    <form method="post" action="">
        <div class="form-group">
            <label for="kode_barang">Kode Barang</label>
            <select id="kode_barang" name="kode_barang" required>
                <option value="">Pilih Kode Barang</option>
                <?php
                    $query = "SELECT kode_barang, nama_barang FROM barang";
                    $result = $conn->query($query);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['kode_barang']}'>{$row['kode_barang']}</option>";
                    }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" placeholder="Nama otomatis" readonly required>
        </div>

        <div class="form-group">
            <label for="stok_awal">Stok Awal</label>
            <input type="number" id="stok_awal" name="stok_awal" required>
        </div>

        <div class="button-group">
            <button type="submit">Tambah Stok</button>
            <a href="admin.php?pages=d-admin" class="back-link">Kembali</a>
        </div>
    </form>

    <hr>

    <h2>Daftar Stok yang Tersedia</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Dibuat</th>
                <th>Update Terakhir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $sql_view = "SELECT * FROM daftar_stok ORDER BY updated_at ASC";
            $result = $conn->query($sql_view);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['kode_barang']}</td>
                        <td>{$row['nama_barang']}</td>
                        <td>{$row['stok_awal']}</td>
                        <td>{$row['created_at']}</td>
                        <td>{$row['updated_at']}</td>
                        <td>
                            <a href='detail_stok.php?kode_barang={$row['kode_barang']}' class='btn-detail'>
                                <i class='fa-solid fa-circle-info'></i>
                            </a>
                            <a href='hapus_stok.php?id={$row['id']}' class='btn-delete' onclick='return confirm(\"Hapus data ini?\");'>
                                <i class='fa-solid fa-eraser'></i>
                            </a>
                        </td>
                      </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Tidak ada data stok.</td></tr>";
            }
        ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById('kode_barang').addEventListener('change', function() {
    const kode = this.value;
    if (kode) {
        fetch(`get_nama_barang.php?kode_barang=${kode}`)
            .then(res => res.json())
            .then(data => document.getElementById('nama_barang').value = data.nama_barang || '')
            .catch(() => document.getElementById('nama_barang').value = '');
    } else {
        document.getElementById('nama_barang').value = '';
    }
});
</script>

</body>
</html>
