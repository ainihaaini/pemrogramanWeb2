<?php
session_start();
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
if ($username === 'admin' && $password === '12345') {
    $_SESSION['username'] = $username;
    header('Location: praktikum1_modul7.php');
    exit;
}
header('Location: login.php?error=1');
exit;
?>
