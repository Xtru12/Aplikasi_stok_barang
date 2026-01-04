<?php
include 'db.php';

// Ambil request filter
$tanggal = $_POST['tanggal'] ?? '';
$bulan   = $_POST['bulan'] ?? '';
$tahun   = $_POST['tahun'] ?? '';

// Query default
$where = "";

// Jika filter tanggal
if (!empty($tanggal)) {
    $where = "WHERE DATE(bm.created_at) = '$tanggal'";
}
// Jika filter bulan & tahun
elseif (!empty($bulan) && !empty($tahun)) {
    $where = "WHERE MONTH(bm.created_at) = '$bulan' AND YEAR(bm.created_at) = '$tahun'";
}
// Jika filter tahun
elseif (!empty($tahun)) {
    $where = "WHERE YEAR(bm.created_at) = '$tahun'";
}

$query = "
    SELECT bm.*, s.nama_supplier
    FROM barang_masuk bm
    JOIN supplier s ON bm.supplier_id = s.id_supplier
    $where
    ORDER BY bm.created_at DESC
";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Laporan Barang Masuk</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
    body { font-family: Segoe UI, Arial; background:#f6f8fb; padding:20px; }
    .container { background:#fff; padding:25px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }

    .header-table h2 { margin:0; font-size:28px; font-weight:700; }
    .header-table p { color:#444; }

    .btn-back { padding:10px 16px; background:#333; color:#fff; border:none; border-radius:8px; cursor:pointer; }

    .filter-box {
        margin: 20px 0;
        background: #f1f4fa;
        padding: 15px;
        border-radius: 10px;
    }
    .filter-box label { font-weight: 600; }
    .filter-box input, .filter-box select {
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }
    .filter-box button {
        padding: 9px 15px;
        background:#276ef1;
        color:white;
        border:none;
        border-radius:6px;
        cursor:pointer;
    }
    .filter-box button:hover { background:#1e54d9; }

    th { background:#276ef1; color:white; padding:12px; }
    td { padding:10px; border-bottom:1px solid #eee; }

    /* ============================== */
    /*     CUSTOM EXPORT BUTTONS     */
    /* ============================== */
    .dt-buttons {
        margin-bottom: 15px;
        display: flex;
        gap: 12px;
    }

    .btn-export {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        padding: 10px 18px !important;
        border-radius: 10px !important;
        border: none !important;
        font-weight: 600;
        cursor: pointer;
        transition: .3s;
        font-size: 14px !important;
        color: white !important;
    }

    .btn-excel { background:#28a745 !important; }
    .btn-excel:hover { background:#1f8a39 !important; }

    .btn-pdf { background:#dc3545 !important; }
    .btn-pdf:hover { background:#b52b38 !important; }

    .btn-print { background:#343a40 !important; }
    .btn-print:hover { background:#1d1f21 !important; }

</style>
</head>
<body>

<div class="container">

    <header class="header-table">
        <h2>Laporan Barang Masuk</h2>
        <p>Aplikasi Stok Barang</p>
    </header>

    <button class="btn-back" onclick="history.back()"><i class="fa fa-arrow-left"></i> Kembali</button>

    <!-- FILTER FORM -->
    <div class="filter-box">
        <form method="POST" action="">
            <div style="display:flex; gap:20px; flex-wrap:wrap;">

                <!-- Filter tanggal -->
                <div>
                    <label>Per Tanggal:</label><br>
                    <input type="date" name="tanggal" value="<?= $tanggal ?>">
                </div>

                <!-- Filter bulan -->
                <div>
                    <label>Bulan:</label><br>
                    <select name="bulan">
                        <option value="">-- Pilih Bulan --</option>
                        <?php 
                        for ($i = 1; $i <= 12; $i++):
                            $selected = ($bulan == $i) ? "selected" : "";
                        ?>
                            <option value="<?= $i ?>" <?= $selected ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Filter tahun -->
                <div>
                    <label>Tahun:</label><br>
                    <select name="tahun">
                        <option value="">-- Pilih Tahun --</option>
                        <?php 
                        for ($i = 2020; $i <= date('Y'); $i++):
                            $selected = ($tahun == $i) ? "selected" : "";
                        ?>
                            <option value="<?= $i ?>" <?= $selected ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div style="display:flex; align-items:end;">
                    <button type="submit">Filter</button>
                </div>

            </div>
        </form>
    </div>

    <!-- TABEL LAPORAN -->
    <table id="laporan" class="display">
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
            if ($result->num_rows > 0):
                $no = 1;
                while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['kode_barang'] ?></td>
                    <td><?= $row['nama_barang'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= $row['nama_supplier'] ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td><?= $row['updated_at'] ?></td>
                </tr>
            <?php 
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="7">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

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
                text: '<i class="fa-solid fa-file-excel"></i> Excel',
                className: 'btn-export btn-excel'
            },
            { 
                extend: 'pdf', 
                text: '<i class="fa-solid fa-file-pdf"></i> PDF',
                className: 'btn-export btn-pdf'
            },
            { 
                extend: 'print', 
                text: '<i class="fa-solid fa-print"></i> Print',
                className: 'btn-export btn-print'
            }
        ]
    });
});
</script>
</body>
</html>
