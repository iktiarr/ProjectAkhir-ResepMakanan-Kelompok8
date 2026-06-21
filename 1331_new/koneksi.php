<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cookbook_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// TAMBAHKAN BARIS INI untuk memastikan data string dibaca dengan akurat
mysqli_set_charset($conn, "utf8mb4");
?>