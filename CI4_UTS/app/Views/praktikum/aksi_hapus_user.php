<?php
session_start();
require 'koneksi.php';
$id = $_GET['id'] ?? '';
$stmt = mysqli_prepare($conn, 'DELETE FROM user WHERE id_user = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
$ok = mysqli_stmt_execute($stmt);
$_SESSION['pesan'] = $ok ? 'Data berhasil dihapus' : 'Data gagal dihapus';
header('Location: tampil_user.php');
exit;
?>
