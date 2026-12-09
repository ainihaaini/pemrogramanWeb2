<?php
session_start();
require 'koneksi.php';
$id = $_POST['id_user'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = mysqli_prepare($conn, 'INSERT INTO user (id_user, username, password) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'iss', $id, $username, $password);
$ok = mysqli_stmt_execute($stmt);
$_SESSION['pesan'] = $ok ? 'Data berhasil disimpan' : 'Data gagal disimpan';
header('Location: tampil_user.php');
exit;
?>
