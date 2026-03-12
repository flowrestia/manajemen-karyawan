<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'karyawan') {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Ambil data karyawan berdasarkan id_user (asumsinya 1:1 user dan karyawan)
$id_user = $_SESSION['user_id'];

$query = "SELECT k.*, j.nama_jabatan, j.tunjangan 
          FROM karyawan k 
          JOIN jabatan j ON k.id_jabatan = j.id_jabatan 
          WHERE k.id_karyawan = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$data_karyawan = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Dashboard Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">

<!-- Navbar -->
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="#">Karyawan Panel</a>
    <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" data-bs-toggle="dropdown">
                <i class="fas fa-user fa-fw"></i> <?= $_SESSION['username'] ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
        </li>
    </ul>
</nav>

<!-- Sidebar -->
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Menu</div>
                    <a class="nav-link" href="dashboard_karyawan.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <a class="nav-link" href="slip_gaji.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-money-check-alt"></i></div>
                        Slip Gaji
                    </a>
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Login sebagai:</div>
                Karyawan
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Dashboard Karyawan</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Selamat datang, <?= $_SESSION['username'] ?>!</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-user"></i> Informasi Pribadi
                    </div>
                    <div class="card-body">
                        <p><strong>Nama:</strong> <?= $data_karyawan['nama'] ?></p>
                        <p><strong>Email:</strong> <?= $data_karyawan['email'] ?></p>
                        <p><strong>No HP:</strong> <?= $data_karyawan['no_hp'] ?></p>
                        <p><strong>Alamat:</strong> <?= $data_karyawan['alamat'] ?></p>
                        <p><strong>Jabatan:</strong> <?= $data_karyawan['nama_jabatan'] ?></p>
                        <p><strong>Tunjangan:</strong> Rp<?= number_format($data_karyawan['tunjangan'], 0, ',', '.') ?></p>
                        <p><strong>Status:</strong> <?= $data_karyawan['status'] ?></p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">&copy; Kantor <?= date('Y') ?></div>
                    <div>
                        <a href="#">Privacy</a>
                        &middot;
                        <a href="#">Terms</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js"></script>
</body>
</html>
