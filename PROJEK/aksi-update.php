<?php
include 'koneksi.php';

$id_karyawan   = $_POST['id_karyawan'];
$nama          = $_POST['nama_karyawan'];
$email         = $_POST['email'];
$no_hp         = $_POST['no_hp'];
$alamat        = $_POST['alamat'];
$id_jabatan    = $_POST['id_jabatan'];
$gaji_pokok    = $_POST['gaji_pokok'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$status        = $_POST['status'];

$query = "UPDATE karyawan SET 
            nama_karyawan = '$nama',
            email = '$email',
            no_hp = '$no_hp',
            alamat = '$alamat',
            id_jabatan = '$id_jabatan',
            gaji_pokok = '$gaji_pokok',
            tanggal_masuk = '$tanggal_masuk',
            status = '$status'
          WHERE id_karyawan = '$id_karyawan'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data berhasil diupdate'); window.location='tables.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
