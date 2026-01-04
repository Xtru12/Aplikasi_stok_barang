<?php
// Koneksi ke database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'stokbarang_db';

$conn = new mysqli($host, $user, $password, $database);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Fungsi untuk mendapatkan total data dari tabel tertentu
function getTotal($conn, $table) {
    $sql = "SELECT COUNT(*) AS total FROM $table";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        return $row['total'];
    }
    return 0;
}

// Ambil total data dari tabel terkait
$totalStok = getTotal($conn, 'daftar_stok');
$totalBarangMasuk = getTotal($conn, 'barang_masuk');
$totalBarangKeluar = getTotal($conn, 'barang_keluar');
$totalKontak = getTotal($conn, 'kontak');

// Tutup koneksi
$conn->close();
?>

<!-- Overview Section -->
<h6>Selamat datang di halaman dashboard.</h6>

<section class="cards">
    <div class="card primary">
        <h3><a href="daftar_stok_Owner.php"><i class="fa-solid fa-book"></i>Daftar Stok</a></h3>
        <p><?php echo $totalStok; ?></p>
    </div>
    <div class="card">
        <h3><a href="owner.php?pages=b_masuk_ow"><i class="fas fa-boxes-stacked"></i>Barang Masuk</a></h3>
        <p><?php echo $totalBarangMasuk; ?></p>
    </div>
    <div class="card">
        <h3><a href="owner.php?pages=b_keluar_ow"><i class="fa-solid fa-cart-flatbed"></i>Barang Keluar</a></h3>
        <p><?php echo $totalBarangKeluar; ?></p>
    </div>
    <div class="card">
        <h3><a href="owner.php?pages=Lihat_kontak_ow"><i class="fa-solid fa-address-book"></i>Lihat Kontak</a></h3>
        <p><?php echo $totalKontak; ?></p>
    </div>
</section>