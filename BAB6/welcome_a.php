<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: login.php');
    exit;
}
if ($_SESSION['role'] !== 'admin') {
    header('location: welcome_b.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Halaman A - VIP Only</title></head>
<body>
    <h2>Halaman A - VIP Only 🔒</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
    <p>Halaman ini hanya bisa diakses oleh <strong>Admin</strong>.</p>
    <hr>
    <a href="welcome_b.php">Ke Halaman B</a> |
    <a href="welcome_c.php">Ke Halaman C</a> |
    <a href="logout.php">Logout</a>
</body>
</html>
