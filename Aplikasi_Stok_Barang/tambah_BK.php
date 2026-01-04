<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = (int)$_POST['jumlah'];

    if (!empty($kode_barang) && !empty($nama_barang) && !empty($jumlah)) {

        // Cek apakah barang sudah ada di tabel barang_masuk
        $cek = $conn->query("
            SELECT jumlah FROM barang_keluar
            WHERE kode_barang = '$kode_barang'
        ");

        // Update stok barang utama
        $conn->query("
            INSERT INTO barang (kode_barang, nama_barang, stok)
            VALUES ('$kode_barang', '$nama_barang', $jumlah)
            ON DUPLICATE KEY UPDATE
                stok = stok + $jumlah
        ");

        if ($cek->num_rows > 0) {

            // Update jumlah pada barang_masuk
            $update = $conn->query("
                UPDATE barang_keluar
                SET jumlah = jumlah + $jumlah, updated_at = NOW()
                WHERE kode_barang = '$kode_barang'
            ");

            // Simpan ke riwayat
            $conn->query("
                INSERT INTO bkeluar_history (kode_barang, jumlah_tambah, created_at)
                VALUES ('$kode_barang', $jumlah, NOW())
            ");

            if ($update) {
                echo "<script>alert('Jumlah barang berhasil diperbarui!'); window.location.href='admin.php?pages=b_masuk';</script>";
            } else {
                echo "Query Update Error: " . $conn->error;
            }

        } else {

            // Insert baru ke barang_masuk
            $insert = $conn->query("
                INSERT INTO barang_keluar (kode_barang, nama_barang, jumlah, created_at, updated_at)
                VALUES ('$kode_barang', '$nama_barang', $jumlah, NOW(), NOW())
            ");

            // Simpan ke riwayat
            $conn->query("
                INSERT INTO bkeluar_history (kode_barang, jumlah_tambah, created_at)
                VALUES ('$kode_barang', $jumlah, NOW())
            ");

            if ($insert) {
                echo "<script>alert('Barang berhasil ditambahkan!'); window.location.href='admin.php?pages=b_masuk';</script>";
            } else {
                echo "Query Insert Error: " . $conn->error;
            }
        }

    } else {
        echo "<script>alert('Harap isi semua data!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Keluar | Aplikasi Stok Barang</title>
    <link rel="stylesheet" href="css/componen.css">
    <link rel="shortcut icon" href="images/Logo.png" type="image/x-icon">
</head>
<body>
    <div class="container-tambah-barang">
    <header>
        <h2>Tambah Barang Keluar</h2>
    </header>
   <form action="" method="POST" class="form-tambah-barang">
    <div class="form-group-tambah">
        <label for="kode_barang">Kode Barang</label>
        <select id="kode_barang" name="kode_barang" required>
            <option value="">Pilih Kode Barang</option>
            <?php
            // Ambil daftar kode_barang dan nama_barang dari database
            $query = "SELECT kode_barang, nama_barang FROM barang";
            $result = $conn->query($query);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['kode_barang']}'>{$row['kode_barang']}</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group-tambah">
        <label for="nama_barang">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" readonly>
    </div>
    <div class="form-group-tambah">
        <label for="jumlah">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn-submit">Tambah [+]</button>
        <a href="admin.php?pages=b_keluar" class="btn-back">Kembali</a>
    </div>
</form>
</div>

<script>
document.getElementById('kode_barang').addEventListener('change', function() {
    const kodeBarang = this.value;

    if (kodeBarang) {
        fetch(`get_nama_barang.php?kode_barang=${kodeBarang}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('nama_barang').value = data.nama_barang || '';
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('nama_barang').value = '';
            });
    } else {
        document.getElementById('nama_barang').value = '';
    }
});
</script>
</body>
</html>