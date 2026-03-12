<?php
include 'koneksi.php';
$id = $_POST['id_jabatan'];
$nama = $_POST['nama_jabatan'];
$tunjangan = $_POST['tunjangan'];

mysqli_query($conn, "UPDATE jabatan SET nama_jabatan='$nama', tunjangan='$tunjangan' WHERE id_jabatan=$id");

header("Location: jabatan.php");
exit;