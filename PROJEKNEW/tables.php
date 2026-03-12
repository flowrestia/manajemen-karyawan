<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$id_karyawan = $_SESSION['id_karyawan'] ?? null;

$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($role === 'Admin') {
    $query = mysqli_query($conn, "
        SELECT k.*, j.nama_jabatan 
        FROM karyawan k 
        LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan 
        " . ($keyword !== '' ? "WHERE k.nama LIKE '%$keyword%' OR k.email LIKE '%$keyword%' OR j.nama_jabatan LIKE '%$keyword%'" : "")
    );
} else {
    $query = mysqli_query($conn, "
        SELECT k.*, j.nama_jabatan 
        FROM karyawan k 
        LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan 
        WHERE k.id_karyawan = '$id_karyawan'
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body style="background:#e0e0e0;font-family:'Segoe UI', sans-serif;">
<nav class="navbar navbar-expand-lg sb-topnav navbar-light fixed-top px-4">
    <span class="navbar-brand fw-bold">Joblify.</span>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link nav-btn" href="dashboard.php">Home</a></li>
            <li class="nav-item"><a class="nav-link nav-btn" href="tables.php">Data Karyawan</a></li>
            <li class="nav-item"><a class="nav-link nav-btn" href="jabatan.php">Data Jabatan</a></li>
            <li class="nav-item"><a class="nav-link nav-btn" href="gaji.php">Data Gaji</a></li>
            <li class="nav-item"><a class="nav-link nav-btn" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

<main class="container mt-5 pt-5">
    <div class="neu-card">
        <h3 class="mb-3">Data Karyawan</h3>

        <?php if ($role === 'Admin') : ?>
            <!-- Form pencarian -->
            <form method="GET" action="tables.php" class="mb-3 d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari nama, email, atau jabatan..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Cari</button>
            </form>

            <!-- Tombol aksi -->
            <div class="mb-3 d-flex">
                <a href="create.php" class="btn btn-primary me-2"><i class="fas fa-plus"></i> Tambah Karyawan</a>
                <a href="export_excel.php<?= $keyword ? '?search=' . urlencode($keyword) : '' ?>" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Excel</a>
            </div>
        <?php endif; ?>

        <!-- Tabel data -->
        <table class="table table-bordered">
            <thead class="table-primary text-center">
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
                    <?php if ($role === 'Admin') : ?><th>Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                if (mysqli_num_rows($query) > 0) :
                    while ($row = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['no_hp']; ?></td>
                        <td><?= $row['alamat']; ?></td>
                        <td><?= $row['nama_jabatan']; ?></td>
                        <td>Rp<?= number_format($row['gaji_pokok'], 0, ',', '.'); ?></td>
                        <td><?= $row['tanggal_masuk']; ?></td>
                        <td><?= $row['status']; ?></td>
                        <?php if ($role === 'Admin') : ?>
                        <td class="text-center">
                            <a href="update.php?id=<?= $row['id_karyawan']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="hapus.php?id=<?= $row['id_karyawan']; ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="<?= $role === 'Admin' ? '9' : '8' ?>" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<footer class="text-center py-3 mt-5" style="color: #777; font-size: 14px;">
    &copy; <?= date('Y') ?> Joblify. All rights reserved.
</footer>

<style>
    .sb-topnav {
        background: #e0e0e0 !important;
        box-shadow: 5px 5px 10px #bebebe, -5px -5px 10px #ffffff;
        border-bottom: none !important;
        z-index: 1030;
    }
    .sb-topnav .nav-link {
        color: #333 !important;
        font-weight: 500;
        margin-left: 15px;
        border-radius: 10px;
        transition: all 0.2s ease-in-out;
    }
    .sb-topnav .nav-link:hover,
    .sb-topnav .nav-link:focus {
        background: #d8d8d8;
        box-shadow: inset 2px 2px 5px #bebebe, inset -2px -2px 5px #ffffff;
    }
    .neu-card {
        background: #e0e0e0;
        border-radius: 15px;
        box-shadow: 10px 10px 20px #bebebe, -10px -10px 20px #ffffff;
        padding: 25px;
        margin-bottom: 30px;
    }
</style>
</body>
</html>