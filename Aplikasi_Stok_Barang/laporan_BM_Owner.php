<?php
include 'db.php';

// Variabel tanggal, bulan, tahun
$tanggal = $_POST['tanggal'] ?? '';
$bulan   = $_POST['bulan'] ?? '';
$tahun   = $_POST['tahun'] ?? '';

$query = "";

// Filter berdasarkan tanggal
if (!empty($tanggal)) {
    $query = "
        SELECT bm.*, s.nama_supplier
        FROM barang_masuk bm
        JOIN supplier s ON bm.supplier_id = s.id_supplier
        WHERE DATE(bm.created_at) = '$tanggal'
        ORDER BY bm.created_at DESC
    ";
}
// Filter berdasarkan bulan & tahun
elseif (!empty($bulan) && !empty($tahun)) {
    $query = "
        SELECT bm.*, s.nama_supplier
        FROM barang_masuk bm
        JOIN supplier s ON bm.supplier_id = s.id_supplier
        WHERE MONTH(bm.created_at) = '$bulan'
        AND YEAR(bm.created_at) = '$tahun'
        ORDER BY bm.created_at DESC
    ";
}
// Filter berdasarkan tahun saja
elseif (!empty($tahun)) {
    $query = "
        SELECT bm.*, s.nama_supplier
        FROM barang_masuk bm
        JOIN supplier s ON bm.supplier_id = s.id_supplier
        WHERE YEAR(bm.created_at) = '$tahun'
        ORDER BY bm.created_at DESC
    ";
}
// Jika tidak ada filter → tampilkan semua
else {
    $query = "
        SELECT bm.*, s.nama_supplier
        FROM barang_masuk bm
        JOIN supplier s ON bm.supplier_id = s.id_supplier
        ORDER BY bm.created_at DESC
    ";
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Laporan Barang Masuk</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
    body {
        font-family: "Segoe UI", Arial;
        background: #f6f8fb;
        padding: 20px;
    }

    .container {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .header-table h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .header-table p {
        margin-top: 4px;
        color: #444;
    }

    /* STYLE TOMBOL KEMBALI */
    .btn-back {
        padding: 10px 16px;
        background: #555;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-back i {
        font-size: 15px;
    }

    .btn-back:hover {
        background: #333;
        transform: translateY(-2px);
    }

    .btn-area {
        margin: 10px 0 20px 0;
        display: flex;
        gap: 10px;
    }

    /* TABEL */
    .user-table {
        width: 100%;
        border-collapse: collapse;
    }
    .user-table th {
        background: #276ef1;
        color: white;
        padding: 12px;
        text-align: left;
    }
    .user-table td {
        padding: 10px;
        border-bottom: 1px solid #eee;
    }
    .user-table tr:hover {
        background: #f0f6ff;
    }

    /* DATATABLE BUTTON */
    .dataTables_wrapper .dt-buttons .dt-button {
        background: #276ef1 !important;
        border: none !important;
        color: white !important;
        border-radius: 8px;
        padding: 8px 16px;
        margin-right: 5px;
        font-size: 14px;
    }

    .dataTables_filter input {
        padding: 6px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }
</style>
</head>
<body>

<div class="container">
    <header class="header-table">
        <h2>Laporan Barang Masuk</h2>
        <p>Aplikasi Stok Barang</p>
    </header>

    <div class="btn-area">
        <button class="btn btn-back" onclick="history.back()">Kembali</button>
    </div>

    <table id="laporan" class="display user-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Supplier</th>
                <th>Tanggal Input</th>
                <th>Update Terakhir</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if ($result && $result->num_rows > 0):
                $no = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($row['jumlah']) ?></td>
                        <td><?= htmlspecialchars($row['nama_supplier']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        <td><?= htmlspecialchars($row['updated_at']) ?></td>
                    </tr>
                <?php endwhile;
            else: ?>
                <tr><td colspan="7">Tidak ada data.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script>
$(document).ready(function() {
    $('#laporan').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fa fa-file-excel"></i> Excel',
                className: 'btn btn-success'
            },
            {
                extend: 'pdf',
                text: '<i class="fa fa-file-pdf"></i> PDF',
                className: 'btn btn-danger'
            },
            {
                extend: 'print',
                text: '<i class="fa fa-print"></i> Print',
                className: 'btn btn-dark'
            }
        ]
    });
});
</script>

</body>
</html>
