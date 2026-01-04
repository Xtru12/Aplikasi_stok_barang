<?php
include 'db.php';

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Hapus data berdasarkan ID
    $sql_delete = "DELETE FROM daftar_stok WHERE id = $id";

    if ($conn->query($sql_delete) === TRUE) {
        // Reset ID agar tetap berurutan
        $conn->query("SET @count = 0");
        $conn->query("UPDATE daftar_stok SET id = @count := @count + 1");
        $conn->query("ALTER TABLE daftar_stok AUTO_INCREMENT = 1");

        echo "<script>alert('Data berhasil dihapus dan ID diatur ulang!'); window.location.href='daftar_stok.php';</script>";
    } else {
        echo "<p>Terjadi kesalahan saat menghapus data: " . $conn->error . "</p>";
    }
} else {
    echo "<p>ID tidak ditemukan.</p>";
}

$conn->close();
?>
