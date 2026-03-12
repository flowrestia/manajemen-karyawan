<?php
$host = "localhost";
$user = "root";       // ganti kalau username MySQL-mu berbeda
$pass = "";           // ganti kalau MySQL-mu pakai password
$db   = "kantor";     // nama database yang kamu pakai

$conn = mysqli_connect($host, $user, $pass, $db, 3307);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>