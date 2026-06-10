<?php
session_start();

$host = 'localhost';
$dbname = 'db_users';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Koneksi gagal: ' . $e->getMessage());
}

$page = $_GET['page'] ?? 'login';

if ($page === 'process_register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username']);
    $passwordInput = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare('SELECT id FROM users WHERE username = :username');
    $stmt->bindParam(':username', $usernameInput);
    $stmt->execute();

    if ($stmt->fetch()) {
        header('location: ?page=register&error=exists');
        exit;
    }

    $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
    $stmt->bindParam(':username', $usernameInput);
    $stmt->bindParam(':password', $passwordInput);
    $stmt->execute();
    header('location: ?page=login&success=registered');
    exit;
}

if ($page === 'process_login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username']);
    $passwordInput = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE username = :username');
    $stmt->bindParam(':username', $usernameInput);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($passwordInput, $user['password'])) {
        $_SESSION['loggedin'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('location: ?page=dashboard');
        exit;
    } else {
        header('location: ?page=login&error=invalid');
        exit;
    }
}

if ($page === 'process_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['loggedin'])) { header('location: ?page=login'); exit; }

    $usernameInput = trim($_POST['username']);
    $idUpdate = $_SESSION['user_id'];

    $stmt = $conn->prepare('UPDATE users SET username = :username WHERE id = :id');
    $stmt->bindParam(':username', $usernameInput);
    $stmt->bindParam(':id', $idUpdate);
    $stmt->execute();

    $_SESSION['username'] = $usernameInput;
    header('location: ?page=dashboard&success=updated');
    exit;
}

if ($page === 'process_delete') {
    if (!isset($_SESSION['loggedin'])) { header('location: ?page=login'); exit; }

    $idDelete = $_SESSION['user_id'];
    $stmt = $conn->prepare('DELETE FROM users WHERE id = :id');
    $stmt->bindParam(':id', $idDelete);
    $stmt->execute();

    session_destroy();
    header('location: ?page=login&success=deleted');
    exit;
}

if ($page === 'logout') {
    session_destroy();
    header('location: ?page=login');
    exit;
}

if (in_array($page, ['dashboard', 'edit_profil']) && !isset($_SESSION['loggedin'])) {
    header('location: ?page=login');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pengelolaan User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 60px auto; padding: 0 20px; }
        input[type=text], input[type=password] { width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; }
        input[type=submit], .btn { padding: 8px 16px; cursor: pointer; }
        .btn-red { background: #e74c3c; color: white; border: none; padding: 8px 16px; cursor: pointer; }
        .success { color: green; } .error { color: red; }
        nav a { margin-right: 12px; }
    </style>
</head>
<body>

<?php if ($page === 'login'): ?>
    <h2>Login</h2>
    <?php if (isset($_GET['error'])): ?><p class="error">Username atau password salah.</p><?php endif; ?>
    <?php if (isset($_GET['success']) && $_GET['success'] === 'registered'): ?><p class="success">Registrasi berhasil, silakan login.</p><?php endif; ?>
    <?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?><p class="success">Akun berhasil dihapus.</p><?php endif; ?>
    <form method="post" action="?page=process_login">
        <label>Username:</label>
        <input type="text" name="username" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <input type="submit" value="Login">
    </form>
    <p>Belum punya akun? <a href="?page=register">Registrasi</a></p>

<?php elseif ($page === 'register'): ?>
    <h2>Registrasi</h2>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'exists'): ?><p class="error">Username sudah digunakan.</p><?php endif; ?>
    <form method="post" action="?page=process_register">
        <label>Username:</label>
        <input type="text" name="username" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <input type="submit" value="Daftar">
    </form>
    <p>Sudah punya akun? <a href="?page=login">Login</a></p>

<?php elseif ($page === 'dashboard'): ?>
    <h2>Dashboard</h2>
    <nav>
        <a href="?page=edit_profil">Ubah Profil</a>
        <a href="?page=logout">Logout</a>
    </nav>
    <hr>
    <?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?><p class="success">Profil berhasil diperbarui.</p><?php endif; ?>
    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
    <hr>
    <p>Hapus akun secara permanen:</p>
    <form method="post" action="?page=process_delete" onsubmit="return confirm('Yakin hapus akun?')">
        <button type="submit" class="btn-red">Hapus Akun</button>
    </form>

<?php elseif ($page === 'edit_profil'): ?>
    <h2>Ubah Profil</h2>
    <nav>
        <a href="?page=dashboard">Kembali</a>
        <a href="?page=logout">Logout</a>
    </nav>
    <hr>
    <form method="post" action="?page=process_update">
        <label>Username Baru:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($_SESSION['username']) ?>" required>
        <input type="submit" value="Simpan Perubahan">
    </form>

<?php endif; ?>

</body>
</html>
