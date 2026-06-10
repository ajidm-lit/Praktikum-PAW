<?php
session_start();
$username = $_POST['username'];
$password = $_POST['password'];
$users = [
    'admin'  => ['password' => 'admin123',  'role' => 'admin'],
    'member' => ['password' => 'member123', 'role' => 'member'],
];
if (isset($users[$username]) && $users[$username]['password'] === $password) {
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['role']     = $users[$username]['role'];
    header('location: welcome_b.php');
    exit;
} else {
    header('location: login.php?error=1');
    exit;
}
