<?php
session_start(); // Memulai sesi

// Menghapus semua variabel sesi
$_SESSION = [];

// Menghapus sesi pengguna dari server
session_unset();
session_destroy();

// Mengarahkan kembali ke halaman login
header('Location: login.php');
exit;
?>