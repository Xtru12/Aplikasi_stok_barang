<?php 
include 'db.php';

// Cek apakah parameter id diterima
if (isset($_GET['id'])) {
    $id = $_GET['id']; // Mengamankan input ID

    // Query untuk menghapus data berdasarkan ID
    $query  = "DELETE FROM barang_keluar WHERE id = ?";
    $stmt   = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    // Eksekusi Query 
    if ($stmt->execute()) {
        echo "<script>alert('Barang berhasil dihapus!'); window.location='admin.php?pages=b_keluar';</script>";
    } else {
        echo "<script>alert('Gagal menghapus barang!'); window.location='admin.php?pages=b_keluar';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location='admin.php?pages=b_keluar';</script>";
}
?>