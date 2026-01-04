<?php
include 'db.php';

$id = $_GET['id'] ?? 0;

// Ambil kode barang berdasarkan id
$getKode = $conn->query("
    SELECT kode_barang, nama_barang 
    FROM barang_masuk 
    WHERE id_masuk = '$id'
");

$dataKode = $getKode->fetch_assoc();

$kode = $dataKode['kode_barang'];
$nama = $dataKode['nama_barang'];

// Ambil total stok dari barang_masuk
$total = $conn->query("
    SELECT SUM(jumlah) AS total_stok
    FROM barang_masuk
    WHERE kode_barang = '$kode'
");

$stok = $total->fetch_assoc();
$stok_sekarang = $stok['total_stok'] ?? 0;

// Ambil riwayat dari bmasuk_history
$riwayat = $conn->query("
    SELECT jumlah_tambah, created_at
    FROM bmasuk_history
    WHERE kode_barang = '$kode'
    ORDER BY created_at DESC
");

$riwayat_data = [];
if ($riwayat && $riwayat->num_rows > 0) {
    while ($row = $riwayat->fetch_assoc()) {
        $riwayat_data[] = $row;
    }
}
?>
 

<div class="container">
    <h2>Detail Stok Barang</h2>

    <p><strong>Kode Barang:</strong> <?= htmlspecialchars($kode); ?></p>
    <p><strong>Nama Barang:</strong> <?= htmlspecialchars($nama); ?></p>
    <p><strong>Stok Sekarang:</strong> <?= htmlspecialchars($stok_sekarang); ?></p>

    <h3>Riwayat Penambahan Stok</h3>

    <table class="user-table">
        <thead>
            <tr>
                <th>Jumlah Tambah</th>
                <th>Tanggal Dan Jam Update</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($riwayat_data)): ?>
                <?php foreach($riwayat_data as $row): ?>
                    <tr>
                        <td><?= $row['jumlah_tambah']; ?></td>
                        <td><?= $row['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2">Tidak ada penambahan stok</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <br>
    <a href="admin.php?pages=b_masuk" class="btn-back">Kembali</a>
</div>
