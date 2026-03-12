<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

$query = "SELECT k.*, j.nama_jabatan, j.tunjangan 
          FROM karyawan k 
          JOIN jabatan j ON k.id_jabatan = j.id_jabatan 
          ORDER BY k.id_karyawan DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>
    <link href="css/styles.css" rel="stylesheet">
</head>
<body class="sb-nav-fixed">
<?php include 'layout/navbar.php'; ?>
<div id="layoutSidenav">
    <?php include 'layout/sidenav.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4">
            <h1 class="mt-4">Data Karyawan</h1>
            <a href="create.php" class="btn btn-primary mb-3">+ Tambah Karyawan</a>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['no_hp'] ?></td>
                                <td><?= $row['alamat'] ?></td>
                                <td><?= $row['nama_jabatan'] ?></td>
                                <td>Rp<?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
                                <td><?= $row['tanggal_masuk'] ?></td>
                                <td><?= $row['status'] ?></td>
                                <td>
                                    <a href="update.php?id=<?= $row['id_karyawan'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id_karyawan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
<script src="js/scripts.js"></script>
</body>
</html>
