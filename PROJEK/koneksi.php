<?php
$host = "localhost";
$user = "root"; // Ganti jika username MySQL kamu berbeda
$pass = "";     // Ganti jika password MySQL kamu tidak kosong
$db   = "kantor";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>