<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head><title>Halaman C - Public Square</title></head>
<body>
    <h2>Halaman C - Public Square 🌐</h2>
    <p>Halaman ini dapat diakses oleh <strong>semua orang</strong> tanpa login.</p>
    <hr>
    <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
        <p>Anda login sebagai: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
           (Role: <em><?= htmlspecialchars($_SESSION['role']) ?></em>)</p>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="welcome_a.php">Ke Halaman A</a> |
        <?php endif; ?>
        <a href="welcome_b.php">Ke Halaman B</a> |
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <p>Anda belum login.</p>
        <a href="login.php">Login</a>
    <?php endif; ?>
</body>
</html>
