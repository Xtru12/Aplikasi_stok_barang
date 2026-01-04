<?php 
$server = "localhost";
$user = "root";
$password = "";
$database = "stokbarang_db";

$conn = mysqli_connect($server, $user, $password, $database);
    if (!$conn) {

        die("<script>alert('Gagal tersambung ke database.')</script>");
    }
?>