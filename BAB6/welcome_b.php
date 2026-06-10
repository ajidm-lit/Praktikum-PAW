<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Halaman B - Club Room</title></head>
<body>
    <h2>Halaman B - Club Room 🏠</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
       (Role: <em><?= htmlspecialchars($_SESSION['role']) ?></em>)!</p>
    <p>Halaman ini bisa diakses oleh <strong>Admin</strong> dan <strong>Member</strong>.</p>
    <hr>
    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="welcome_a.php">Ke Halaman A (Admin Only)</a> |
    <?php endif; ?>
    <a href="welcome_c.php">Ke Halaman C</a> |
    <a href="logout.php">Logout</a>
</body>
</html>
