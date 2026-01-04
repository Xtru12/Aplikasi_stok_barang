<?php
include 'db.php';

if (isset($_GET['kode_barang'])) {
    $kode_barang = $_GET['kode_barang'];
    $query = "SELECT nama_barang FROM barang WHERE kode_barang = '$kode_barang'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['nama_barang' => $row['nama_barang']]);
    } else {
        echo json_encode(['nama_barang' => '']);
    }
}
?>
