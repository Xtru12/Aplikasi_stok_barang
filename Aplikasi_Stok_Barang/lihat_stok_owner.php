<?php
include 'db.php';

// Query untuk mengambil data dari tabel barang_keluar, barang_masuk, dan daftar_stok
$sql = "
    SELECT 
        bk.kode_barang, 
        bk.nama_barang,
        ds.stok_awal,
        COALESCE(SUM(bm.jumlah), 0) AS barang_masuk,
        COALESCE(SUM(bk.jumlah), 0) AS barang_keluar
    FROM 
        barang_keluar bk
    LEFT JOIN 
        barang_masuk bm ON bk.kode_barang = bm.kode_barang
    LEFT JOIN 
        daftar_stok ds ON bk.kode_barang = ds.kode_barang
    GROUP BY 
        bk.kode_barang, bk.nama_barang, ds.stok_awal
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Stok Terkini</title>
    <link rel="shortcut icon" href="images/Logo.png" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <style>
        /* Global Styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Wrapper for Stock Table */
        .stock-table-wrapper {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        /* Heading */
        h1 {
            text-align: center;
            font-size: 1.8rem;
            color: #34495e;
            margin-bottom: 15px;
        }

        /* Table Styling */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
        }

        .data-table thead {
            background-color: #3498db;
            color: #333;
        }

        .data-table th, .data-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 1rem;
        }

        /* Row Styling */
        .data-table tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .data-table tr:hover {
            background-color: #ecf0f1;
        }

        /* Table Column Styling */
        .data-table th {
            font-weight: bold;
            text-transform: uppercase;
        }

        .data-table td {
            font-size: 0.9rem;
            word-wrap: break-word; /* Prevent long words from overflowing */
        }

        /* Styling for No Data Available */
        .data-table td[colspan="7"] {
            text-align: center;
            font-style: italic;
            color: #7f8c8d;
        }

        /* Responsive Styling */
        @media (max-width: 768px) {
            .data-table {
                font-size: 0.9rem;
            }

            .data-table th, .data-table td {
                padding: 10px;
            }

            .data-table thead {
                font-size: 1rem;
            }

            h1 {
                font-size: 1.5rem;
            }
        }

        /* More compact view for very small screens */
        @media (max-width: 480px) {
            .data-table {
                font-size: 0.8rem;
            }

            .stock-table-wrapper {
                padding: 15px;
            }

            .data-table th, .data-table td {
                padding: 8px;
            }

            h1 {
                font-size: 1.2rem;
            }
        }

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px 0;
            background-color: #3498db;
            color: #fff;
            font-size: 1rem;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
<div class="stock-table-wrapper">
    <a href="owner.php?pages=d_owner" class="back-button"><i class="fa-solid fa-arrow-left-long"></i> Kembali ke Dashboard</a>
        <h1>Daftar Stok Terkini</h1>
        <h1>CV. Top Garment</h1>
        <table class="data-table" id="stokTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Stok Awal</th>
                    <th>Barang Masuk</th>
                    <th>Barang Keluar</th>
                    <th>Jumlah Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $no = 1;
                    while ($row = $result->fetch_assoc()) {
                        // Hitung Jumlah Stok berdasarkan rumus
                        $jumlah_stok = $row['stok_awal'] + $row['barang_masuk'] - $row['barang_keluar'];

                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['kode_barang']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['stok_awal']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['barang_masuk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['barang_keluar']) . "</td>";
                        echo "<td>" . htmlspecialchars($jumlah_stok) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>Tidak ada data</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Import jQuery dan Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function() {
    $('#stokTable').DataTable({
        dom: 'Bfrtip',
        buttons: [, 
            'csv', 
            'excel', 
            'pdf', 
            'print'
        ]
    });
});
</script>
</body>
</html>
