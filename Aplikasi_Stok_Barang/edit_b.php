<?php 
include 'db.php';

// Cek parameter apakah id diterima
if (isset($_GET['id'])) {
    $id = $_GET['id']; // Mengamakan input ID 

    // Query untuk mengambil data barang berdasarkan ID
    $query = "SELECT * FROM barang_masuk WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt -> execute();
    $result = $stmt -> get_result();

    // Memeriksa apakah data barang ditemukan
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else { 
        echo "<script>alert('Data Barang Tidak Ditemukan!'); window.location='admin.php?pages=b_masuk';</script>";
        exit;
    }
}

// Cek apakah form sudah di submit 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $supplier = $_POST['supplier']; 

    // Query untuk memperbarui data barang
    $query = "UPDATE barang_masuk SET
    kode_barang = ?,
    nama_barang = ?,
    jumlah = ?,
    tanggal = ?,
    supplier = ?
    WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssissi', $kode_barang, $nama_barang, $jumlah, $tanggal, $supplier, $id); // Sesuaikan Tipe Datanya


        if ($stmt->execute()) {
            echo "<script>alert('Barang berhasil diperbarui!'); window.location='admin.php?pages=b_masuk';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui barang!'); window.location='admin.php?pages=b_masuk';</script>";
        }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang | Aplikasi Stok Barang</title>
    <link rel="stylesheet" href="css/componen.css">
    <link rel="shortcut icon" href="images/Logo.png" type="image/x-icon">
</head>
<body>
<div class="container-edit">
    <header class="header-edit">
        <h2 class="title-edit">Perbarui Informasi Barang</h2>
    </header>
    <section class="content-edit">
        <form method="POST" class="form-edit">
            <div class="row-edit">
                <label class="label-edit" for="kode_barang">Kode Barang</label>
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
            <div class="row-edit">
                <label class="label-edit" for="nama_barang">Nama Barang</label>
                <input class="input-edit" type="text" id="nama_barang" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
            </div>
            <div class="row-edit">
                <label class="label-edit" for="jumlah">Jumlah</label>
                <input class="input-edit" type="number" id="jumlah" name="jumlah" value="<?= htmlspecialchars($data['jumlah']); ?>" required>
            </div>
            <div class="row-edit">
                <label class="label-edit" for="tanggal">Tanggal</label>
                <input class="input-edit" type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($data['tanggal']); ?>" required>
            </div>
            <div class="row-edit">
                <label class="label-edit" for="supplier">Supplier</label>
                <input class="input-edit" type="text" id="supplier" name="supplier" value="<?= htmlspecialchars($data['supplier']); ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-submit">Simpan</button>
                <a href="admin.php?pages=b_masuk" class="btn-back">Batal</a>
            </div>
        </form>
    </section>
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
