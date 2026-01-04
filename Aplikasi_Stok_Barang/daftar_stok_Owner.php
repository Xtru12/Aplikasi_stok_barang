<?php
include 'db.php';

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

//Variabel untuk pesan hasil aksi    
$alertmessage = "";


// Proses saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $stok_awal = (int)$_POST['stok_awal'];

    // Query untuk memasukkan data
    $sql = "INSERT INTO daftar_stok (kode_barang, nama_barang, stok_awal) VALUES ('$kode_barang', '$nama_barang', $stok_awal)";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='daftar_stok.php';</script>";
    } else {
        echo "<p>Terjadi kesalahan: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Stok</title>
    <link rel="shortcut icon" href="images/Logo.png" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Styling Global */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            text-align: center;
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            border-color: #3498db;
            outline: none;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        button, .back-link {
            width: 48%;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        button {
            background-color: #3498db;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        .back-link {
            background-color: #e74c3c;
            color: #fff;
        }

        .back-link:hover {
            background-color: #c0392b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #3498db;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .no-data {
            text-align: center;
            font-weight: bold;
            color: #e74c3c;
        }

        /* Gaya untuk tombol hapus */
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background-color: #F72C5B; /* Warna merah untuk tombol hapus */
            color: #fff; /* Warna teks putih */
            padding: 8px 12px; /* Padding untuk ukuran tombol */
            border-radius: 4px; /* Membuat sudut melengkung */
            font-size: 14px; /* Ukuran teks */
            transition: background-color 0.3s ease, transform 0.2s ease; /* Animasi efek hover */
        }

        .btn-delete i {
            margin-right: 6px; /* Jarak antara ikon dan teks */
            font-size: 16px; /* Ukuran ikon */
        }

        /* Hover dan fokus */
        .btn-delete:hover,
        .btn-delete:focus {
            background-color: #c0392b; /* Warna merah lebih gelap saat hover */
            transform: scale(1.05); /* Sedikit memperbesar tombol */
        }

        /* Efek aktif */
        .btn-delete:active {
            transform: scale(0.95); /* Sedikit mengecilkan tombol saat diklik */
            background-color: #a93226; /* Warna lebih gelap untuk klik */
        }
    </style>
</head>
<body>
<a href="owner.php?pages=d_owner" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard</a>
    <div class="container">
        <h2>Daftar Stok yang Tersedia</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stok Awal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Query untuk menampilkan data stok
        $sql_view = "SELECT * FROM daftar_stok";
        $result = $conn->query($sql_view);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['kode_barang']}</td>
                        <td>{$row['nama_barang']}</td>
                        <td>{$row['stok_awal']}</td>
                        <td>
                            <a href='hapus_stok.php?id={$row['id']}' class='btn-delete' title='Hapus' onclick='return confirm(\"Yakin ingin menghapus data ini?\");'>
                                <i class='fa-solid fa-eraser'></i>
                            </a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='no-data'>Tidak ada data stok.</td></tr>";
        }
        ?>
    </tbody>
</table>
    <script>
        // Mengambil nama barang berdasarkan kode_barang yang dipilih
        document.getElementById('kode_barang').addEventListener('change', function() {
            const kodeBarang = this.value;

            if (kodeBarang) {
                fetch(`get_nama_barang.php?kode_barang=${kodeBarang}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('nama_barang').value = data.nama_barang || '';
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        document.getElementById('nama_barang').value = '';
                    });
            } else {
                document.getElementById('nama_barang').value = '';
            }
        });
    </script>
</body>
</html>


