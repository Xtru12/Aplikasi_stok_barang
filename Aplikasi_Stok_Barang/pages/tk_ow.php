<?php 
include 'db.php'; // Pastikan koneksi database benar

// Proses saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $telepon = htmlspecialchars($_POST['telepon']);
    $alamat = htmlspecialchars($_POST['alamat']);

    // Validasi input
    if (!empty($nama) && !empty($email) && !empty($telepon) && !empty($alamat)) {
        $query = "INSERT INTO kontak (nama, email, telepon, alamat) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param('ssss', $nama, $email, $telepon, $alamat);
            if ($stmt->execute()) {
                echo "<script>alert('Kontak berhasil ditambahkan!'); window.location.href='owner.php?pages=lihat_kontak_ow';</script>";
            } else {
                echo "<script>alert('Gagal menambahkan kontak: " . $stmt->error . "');</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('Gagal menyiapkan query.');</script>";
        }
    } else {
        echo "<script>alert('Semua field wajib diisi!');</script>";
    }
}
?>

<div class="form-container-kontak">
    <h2>Tambah Kontak</h2>
    <form method="POST" action=""> <!-- Ubah action agar tetap di file yang sama -->
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email" required>

        <label for="telepon">Telepon</label>
        <input type="text" id="telepon" name="telepon" placeholder="Masukkan nomor telepon" required>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4" placeholder="Masukkan alamat" required></textarea>

        <button type="submit">Tambah Kontak</button>
    </form>
    <a href="owner.php?pages=lihat_kontak_ow" class="back-link">&larr; Kembali ke Daftar Kontak</a>
</div>
