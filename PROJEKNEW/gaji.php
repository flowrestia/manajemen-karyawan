<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$id_karyawan = $_SESSION['id_karyawan'] ?? null;

// Ambil keyword pencarian
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($role === 'Admin') {
    $query = mysqli_query($conn, "
        SELECT g.*, k.nama, j.nama_jabatan 
        FROM gaji g 
        JOIN karyawan k ON g.id_karyawan = k.id_karyawan
        LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan
        " . ($keyword != '' ? "WHERE k.nama LIKE '%$keyword%' OR g.bulan LIKE '%$keyword%'" : "") . "
        ORDER BY g.bulan DESC
    ");
} else {
    $query = mysqli_query($conn, "
        SELECT g.*, k.nama, j.nama_jabatan 
        FROM gaji g 
        JOIN karyawan k ON g.id_karyawan = k.id_karyawan
        LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan
        WHERE g.id_karyawan = $id_karyawan
        " . ($keyword != '' ? "AND (g.bulan LIKE '%$keyword%' OR k.nama LIKE '%$keyword%')" : "") . "
        ORDER BY g.bulan DESC
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Gaji Karyawan</title>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Data Gaji</h3>
        </div>

        <!-- Form pencarian -->
        <form method="GET" action="gaji.php" class="mb-3 d-flex" role="search">
            <input type="text" name="search" class="form-control me-2" placeholder="Cari nama atau bulan..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Cari</button>
        </form>

        <?php if ($role === 'Admin') : ?>
            <a href="gj_create.php" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Gaji</a>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Bulan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Total Gaji</th>
                    <th>Tanggal Transfer</th>
                    <?php if ($role === 'Admin') : ?><th>Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; if (mysqli_num_rows($query) > 0) :
                    while ($row = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['nama_jabatan']; ?></td>
                        <td><?= $row['bulan']; ?></td>
                        <td>Rp<?= number_format($row['gaji_pokok'], 0, ',', '.'); ?></td>
                        <td>Rp<?= number_format($row['tunjangan'], 0, ',', '.'); ?></td>
                        <td>Rp<?= number_format($row['potongan'], 0, ',', '.'); ?></td>
                        <td>Rp<?= number_format($row['total_gaji'], 0, ',', '.'); ?></td>
                        <td><?= $row['tanggal_transfer']; ?></td>
                        <?php if ($role === 'Admin') : ?>
                        <td class="text-center">
                            <a href="gj_update.php?id=<?= $row['id_gaji']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="gj_hapus.php?id=<?= $row['id_gaji']; ?>" onclick="return confirm('Yakin ingin hapus data ini?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="<?= $role === 'Admin' ? '10' : '9' ?>" class="text-center">Data tidak ditemukan.</td></tr>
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