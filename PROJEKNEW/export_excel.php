<?php
include 'koneksi.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_karyawan.xls");

$data = mysqli_query($conn, "
    SELECT k.*, j.nama_jabatan 
    FROM karyawan k 
    LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan
");
?>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Tanggal Masuk</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['email']; ?></td>
            <td>'<?= $row['no_hp']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['nama_jabatan']; ?></td>
            <td><?= $row['gaji_pokok']; ?></td>
            <td><?= $row['tanggal_masuk']; ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
