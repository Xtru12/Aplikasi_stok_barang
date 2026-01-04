<?php
session_start();

// Koneksi ke database
$host = "localhost";
$username = "root";
$password = "";
$dbname = "stokbarang_db";

$conn = mysqli_connect($host, $username, $password, $dbname);

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // MD5 hashing for password

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect berdasarkan role
        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else if ($user['role'] == 'owner') {
            header("Location: owner.php");
        }
        exit;
    } else {
        echo "<script>alert('Login failed. Invalid username or password.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page | Aplikasi Stok Barang</title>
    <link rel="stylesheet" href="css/Login.css">
    <link rel="shortcut icon" href="images/Logo.png" type="image/x-icon">
    <!-- Menggunakan FontAwesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <h2>Login | Stok Barang</h2>
        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password</label>
            <div class="select-wrapper">
                <input type="password" id="password" name="password" required>
                <i class="fa fa-eye eye-icon" id="toggle-password"></i>
            </div>
            
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="">-- Login Sebagai --</option>
                <option value="admin">Admin</option>
                <option value="owner">Owner</option>
            </select>
            
            <button type="submit">Login</button>
        </form>
    </div>

    <!--Script untuk toggle password visibility -->
    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('toggle-password');
        const passwordField = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            // Toggle password visibility
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
            // Toggle the eye icon
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>

</body>
</html>
