<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = (int)$_POST['jumlah'];
    $supplier_id = $_POST['supplier_id'];

    if (!empty($kode_barang) && !empty($nama_barang) && !empty($jumlah) && !empty($supplier_id)) {

        // Cek apakah barang sudah ada di tabel barang_masuk
        $cek = $conn->query("
            SELECT jumlah FROM barang_masuk
            WHERE kode_barang = '$kode_barang' AND supplier_id = '$supplier_id'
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
                UPDATE barang_masuk
                SET jumlah = jumlah + $jumlah, updated_at = NOW()
                WHERE kode_barang = '$kode_barang' AND supplier_id = '$supplier_id'
            ");

            // Simpan ke riwayat
            $conn->query("
                INSERT INTO bmasuk_history (kode_barang, jumlah_tambah, created_at)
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
                INSERT INTO barang_masuk (kode_barang, nama_barang, jumlah, supplier_id, created_at, updated_at)
                VALUES ('$kode_barang', '$nama_barang', $jumlah, '$supplier_id', NOW(), NOW())
            ");

            // Simpan ke riwayat
            $conn->query("
                INSERT INTO bmasuk_history (kode_barang, jumlah_tambah, created_at)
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
    <title>Tambah Barang Masuk | Aplikasi Stok Barang</title>
    <link rel="stylesheet" href="css/componen.css">
</head>
<body>

<div class="container-tambah-barang">
<header>
    <h2>Tambah Barang Masuk</h2>
</header>

<form action="" method="POST" class="form-tambah-barang">

    <div class="form-group-tambah">
        <label for="kode_barang">Kode Barang</label>
        <select id="kode_barang" name="kode_barang" required>
            <option value="">Pilih Kode Barang</option>
            <?php
            $data = $conn->query("SELECT kode_barang FROM barang");
            while ($row = $data->fetch_assoc()) {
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

   <div class="form-group-tambah">
        <label for="supplier_id">Supplier</label>
        <select id="supplier_id" name="supplier_id" required>
            <option value="">Pilih Supplier</option>
            <?php
            $supplier = $conn->query("SELECT * FROM supplier");
            while ($row = $supplier->fetch_assoc()) {
                echo "<option value='{$row['id_supplier']}'>{$row['nama_supplier']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Tambah [+]</button>
        <a href="admin.php?pages=b_masuk" class="btn-back">Kembali</a>
    </div>

</form>
</div>

<script>
document.getElementById('kode_barang').addEventListener('change', function() {
    const kode = this.value;

    if (kode) {
        fetch(`get_nama_barang.php?kode_barang=${kode}`)
            .then(res => res.json())
            .then(data => {
                if (data.status !== "not_found") {
                    document.getElementById('nama_barang').value = data.nama_barang;
                    document.getElementById('supplier_id').value = data.supplier_id;
                } else {
                    document.getElementById('nama_barang').value = '';
                    document.getElementById('supplier_id').value = '';
                }
            });
    } else {
        document.getElementById('nama_barang').value = '';
        document.getElementById('supplier_id').value = '';
    }
});
</script>
</body>
</html>
