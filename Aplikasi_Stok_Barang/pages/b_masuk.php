<?php 
include 'db.php';

// Query data barang masuk + supplier
$result = $conn->query("
    SELECT 
        bm.kode_barang,
        bm.nama_barang,
        SUM(bm.jumlah) AS jumlah,
        s.nama_supplier,
        MIN(bm.created_at) AS created_at,
        MAX(bm.updated_at) AS last_update,
        MAX(bm.id_masuk) AS id_masuk
    FROM barang_masuk bm
    JOIN supplier s ON bm.supplier_id = s.id_supplier
    GROUP BY bm.kode_barang, bm.nama_barang, s.nama_supplier
    ORDER BY id_masuk DESC
");
?>

<div class="container">
    <header class="header-table">
        <h2>Daftar Barang Masuk</h2>  
        <p>Aplikasi Stok Barang</p>
    </header>

    <div class="actions">
        <a href="tambah_barang.php" class="btn-add"><i class="fas fa-plus"></i> Tambah Barang</a>
    </div>

    <table class="user-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah Masuk</th>
                <th>Supplier</th>
                <th>Tanggal Input</th>
                <th>Terakhir Update</th>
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
                <td><?= htmlspecialchars($row['nama_supplier']); ?></td>
                <td><?= htmlspecialchars($row['created_at']); ?></td>
                <td><?= htmlspecialchars($row['last_update']); ?></td>
                <td>
                    <a href="admin.php?pages=detail_barang&id=<?= $row['id_masuk']; ?>" class="btn-detail" title="Detail">
                        <i class="fas fa-info-circle"></i>
                    </a>
                    <a href="edit_b.php?id=<?= $row['id_masuk']; ?>" class="btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="hapus_BM.php?id=<?= $row['id_masuk']; ?>" class="btn-delete" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Tidak ada data barang masuk</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
