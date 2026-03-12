<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM gaji WHERE id_gaji=$id");
header("Location: gaji.php");
exit;