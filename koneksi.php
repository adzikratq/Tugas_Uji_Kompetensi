<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_unibookstore"; // pastikan nama database sesuai di phpMyAdmin

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set karakter agar mendukung UTF-8
mysqli_set_charset($conn, "utf8");
?>
