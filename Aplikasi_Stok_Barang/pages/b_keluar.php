<?php 
include 'db.php';

// Query data barang keluar
$result = $conn->query("
    SELECT 
        bk.kode_barang,
        bk.nama_barang,
        SUM(bk.jumlah) AS jumlah,
        MAX(bk.created_at) AS created_at,
        MAX(bk.updated_at) AS last_update,
        MAX(bk.id) AS id
    FROM barang_keluar bk
    GROUP BY 
        bk.kode_barang,
        bk.nama_barang
    ORDER BY last_update DESC
");
?>

<div class="container">
    <header class="header-table">
        <h2>Daftar Barang Keluar</h2>  
        <p>Aplikasi Stok Barang</p>
    </header>

    <div class="actions">
        <a href="tambah_BK.php" class="btn-add"><i class="fas fa-plus"></i> Input Barang Keluar</a>
    </div>

    <table class="user-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah Keluar</th>
                <th>Tanggal Input</th>
                <th>Terakhir Update</th> <!-- Kolom baru -->
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                <td><?= htmlspecialchars($row['jumlah']); ?></td>
                <td><?= htmlspecialchars($row['created_at']); ?></td>
                <td><?= htmlspecialchars($row['last_update']); ?></td> <!-- Tampilkan update -->
                <td>
                    <a href="admin.php?pages=detail_BK&id=<?= $row['id']; ?>" class="btn-detail" title="Detail">
                        <i class="fas fa-info-circle"></i>
                    </a>
                    <a href="edit_BK.php?id=<?= $row['id']; ?>" class="btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="hapus_BK.php?id=<?= $row['id']; ?>" class="btn-delete" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Tidak ada data barang keluar</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
