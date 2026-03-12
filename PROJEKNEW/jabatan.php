<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

if ($role !== 'Admin') {
    echo "<script>
        alert('Akses ditolak! Halaman ini hanya bisa diakses oleh Admin.');
        window.location.href = 'dashboard.php';
    </script>";
    exit;
}

// Proses pencarian
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($keyword != '') {
    $query = mysqli_query($conn, "SELECT * FROM jabatan WHERE nama_jabatan LIKE '%$keyword%'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM jabatan");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Jabatan</title>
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
        <h3 class="mb-3">Data Jabatan</h3>

        <!-- Form Pencarian -->
        <form method="GET" action="jabatan.php" class="mb-3 d-flex" role="search">
            <input type="text" name="search" class="form-control me-2" placeholder="Cari nama jabatan..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Cari</button>
        </form>

        <a href="jb_create.php" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Jabatan</a>
        <table class="table table-bordered">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>Jabatan</th>
                    <th>Tunjangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                if (mysqli_num_rows($query) > 0) :
                    while ($row = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama_jabatan']; ?></td>
                        <td>Rp<?= number_format($row['tunjangan'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <a href="jb_update.php?id=<?= $row['id_jabatan']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="jb_hapus.php?id=<?= $row['id_jabatan']; ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="4" class="text-center">Data tidak ditemukan.</td></tr>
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