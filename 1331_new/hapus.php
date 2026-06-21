<?php
session_start();
include 'koneksi.php';

if (
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
) {
    die("Akses ditolak!");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$delete = mysqli_query($conn, "DELETE FROM resep WHERE id='$id'");

echo "<script>alert('Resep dihapus!'); window.location='index.php';</script>";
?>