<?php 
include 'db.php';

// Query data barang masuk
$query = "SELECT * FROM kontak";
$result = $conn->query($query);
?>

<div class="container">
    <header class="header-table">
        <h2>Daftar Kontak</h2>  
        <p>Aplikasi Stok Barang</p>
    </header>

    <div class="actions">
        <a href="admin.php?pages=tambah_kontak" class="btn-add"><i class="fas fa-plus"></i>Tambah Kontak</a>
    </div>

    <table class="user-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= htmlspecialchars($row['telepon']); ?></td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td>
                                <a href="hapus_kontak.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus kontak ini?');">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="no-data">Tidak ada kontak yang tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
    </table>
</div>
</body>
</html>