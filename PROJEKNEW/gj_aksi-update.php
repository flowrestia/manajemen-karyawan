<?php
include 'koneksi.php';

$id_gaji        = $_POST['id_gaji'];
$id_karyawan    = $_POST['id_karyawan'];
$bulan          = $_POST['bulan'];
$gaji_pokok     = $_POST['gaji_pokok'];
$tunjangan      = $_POST['tunjangan'];
$potongan       = $_POST['potongan'];
$total_gaji     = $gaji_pokok + $tunjangan - $potongan;
$tanggal        = $_POST['tanggal_transfer'];

mysqli_query($conn, "UPDATE gaji SET 
    id_karyawan = '$id_karyawan',
    bulan = '$bulan',
    gaji_pokok = '$gaji_pokok',
    tunjangan = '$tunjangan',
    potongan = '$potongan',
    total_gaji = '$total_gaji',
    tanggal_transfer = '$tanggal'
    WHERE id_gaji = $id_gaji
");

header("Location: gaji.php");
exit;