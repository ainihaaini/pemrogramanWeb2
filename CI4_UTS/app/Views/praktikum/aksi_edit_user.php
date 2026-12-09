<?php
session_start();
require 'koneksi.php';
$id = $_POST['id_user'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = mysqli_prepare($conn, 'UPDATE user SET username = ?, password = ? WHERE id_user = ?');
mysqli_stmt_bind_param($stmt, 'ssi', $username, $password, $id);
$ok = mysqli_stmt_execute($stmt);
$_SESSION['pesan'] = $ok ? 'Data berhasil diperbarui' : 'Data gagal diperbarui';
header('Location: tampil_user.php');
exit;
?>
