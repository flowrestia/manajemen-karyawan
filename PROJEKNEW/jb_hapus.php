<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM jabatan WHERE id_jabatan=$id");
header("Location: jabatan.php");
exit;