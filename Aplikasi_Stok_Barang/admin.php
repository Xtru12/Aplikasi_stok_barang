<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$page = isset($_GET['pages']) ? $_GET['pages'] : 'd-admin'; // Pastikan 'pages' yang diterima

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Stok Barang</title>
    <link rel="stylesheet" href="css/apps.css">  
    <link rel="shortcut icon" href="images/Logo.png" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>

<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php';?>

<div class="main-content">
    <div class="content">
        <?php 
        // Menambahkan pengecekan untuk parameter 'pages'
        if (isset($_GET['pages'])) {
            $page = $_GET['pages'];

            switch ($page) {
                case 'd-admin':
                    include 'pages/d-admin.php';
                    break;

                case 'b_masuk':
                    include 'pages/b_masuk.php';   
                    break;
                    
                case 'b_keluar':
                    include 'pages/b_keluar.php';
                    break;

                case 'detail_barang':
                    include 'pages/detail_barang.php';
                    break;
                
                case 'detail_BK':
                    include 'pages/detail_BK.php';
                    break;

                case 'Lihat_kontak':
                    include 'pages/Lihat_kontak.php';
                    break;

                case 'tambah_kontak':
                    include 'pages/tambah_kontak.php';
                    break;

                default:
                    echo "<h3>Halaman Tidak Ditemukan!</h3>";
                    break;    

            }
        } else {
            include 'pages/d-admin.php'; // Default Page
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/apps.js"></script>

</body>
</html>
