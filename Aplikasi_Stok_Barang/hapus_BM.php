<?php 
include 'db.php';

// Pastikan parameter id_masuk diterima
if (isset($_GET['id_masuk'])) {

    $id_masuk = intval($_GET['id_masuk']); // Amankan input (hindari SQL Injection)

    // Query hapus
    $query  = "DELETE FROM barang_masuk WHERE id_masuk = ?";
    $stmt   = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("i", $id_masuk);

        // Eksekusi query
        if ($stmt->execute()) {
            echo "<script>
                    alert('Barang berhasil dihapus!');
                    window.location='admin.php?pages=b_masuk';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus barang!');
                    window.location='admin.php?pages=b_masuk';
                  </script>";
        }

        $stmt->close();
    } else {
        echo "<script>
                alert('Terjadi kesalahan pada query!');
                window.location='admin.php?pages=b_masuk';
              </script>";
    }

} else {
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='admin.php?pages=b_masuk';
          </script>";
}
?>
