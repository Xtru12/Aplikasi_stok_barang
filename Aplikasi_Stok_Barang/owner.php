<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$page = isset($_GET['pages']) ? $_GET['pages'] : 'd-owner'; // Pastikan 'pages' yang diterima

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

<?php include 'include/header_owner.php'; ?>
<?php include 'include/sidebar_owner.php';?>

<div class="main-content">
    <div class="content">
        <?php 
        // Menambahkan pengecekan untuk parameter 'pages'
        if (isset($_GET['pages'])) {
            $page = $_GET['pages'];

            switch ($page) {
                case 'd_owner':
                    include 'pages/d_owner.php';
                    break;

                case 'b_masuk_ow':
                    include 'pages/b_masuk_ow.php';   
                    break;
                    
                case 'b_keluar_ow':
                    include 'pages/b_keluar_ow.php';
                    break;

                case 'detail_barang_owner':
                    include 'pages/detail_barang_owner.php';
                    break;
                
                case 'detail_BK':
                    include 'pages/detail_BK.php';
                    break;

                case 'Lihat_kontak_ow':
                    include 'pages/Lihat_kontak_ow.php';
                    break;

                default:
                    echo "<h3>Halaman Tidak Ditemukan!</h3>";
                    break;    

            }
        } else {
            include 'pages/d_owner.php'; // Default Page
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/apps.js"></script>

</body>
</html>
