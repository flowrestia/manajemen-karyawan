<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama_pengguna = $_SESSION['username'];

if ($role === 'Karyawan') {
    $id = $_SESSION['id_karyawan'];
    $q = mysqli_query($conn, "SELECT k.*, j.nama_jabatan FROM karyawan k LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan WHERE id_karyawan = $id");
    $r = mysqli_fetch_assoc($q);
    $nama_pengguna = $r['nama'];

    $cek_gaji = mysqli_query($conn, "SELECT bulan, total_gaji, tanggal_transfer FROM gaji WHERE id_karyawan = $id ORDER BY bulan DESC LIMIT 1");
    $gaji_terakhir = mysqli_fetch_assoc($cek_gaji);
} else {
    $total_karyawan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM karyawan"))['total'];
    $aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as aktif FROM karyawan WHERE status = 'Aktif'"))['aktif'];
    $tidak_aktif = $total_karyawan - $aktif;
    $total_jabatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jabatan"))['total'];

    $gaji_per_bulan = mysqli_query($conn, "SELECT bulan, SUM(total_gaji) as total FROM gaji GROUP BY bulan ORDER BY bulan ASC");
    $data_bulan = [];
    $data_total = [];
    while ($row = mysqli_fetch_assoc($gaji_per_bulan)) {
        $data_bulan[] = $row['bulan'];
        $data_total[] = $row['total'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    <div class="neu-card text-center">
        <h2>Halo, <?= htmlspecialchars($nama_pengguna); ?></h2>
        <p>Selamat datang di sistem karyawan!</p>
    </div>

    <?php if ($role === 'Karyawan') : ?>
        <div class="neu-card">
            <h4>Informasi Karyawan</h4>
            <p><strong>Nama:</strong> <?= $r['nama']; ?></p>
            <p><strong>Jabatan:</strong> <?= $r['nama_jabatan']; ?></p>
            <p><strong>Status:</strong> <?= $r['status']; ?></p>
            <p><strong>Tanggal Masuk:</strong> <?= $r['tanggal_masuk']; ?></p>
        </div>

        <div class="neu-card">
            <h4>Gaji Terakhir</h4>
            <?php if ($gaji_terakhir) : ?>
                <p><strong>Bulan:</strong> <?= $gaji_terakhir['bulan']; ?></p>
                <p><strong>Total Gaji:</strong> Rp<?= number_format($gaji_terakhir['total_gaji'], 0, ',', '.'); ?></p>
                <p><strong>Tanggal Transfer:</strong> <?= $gaji_terakhir['tanggal_transfer']; ?></p>
            <?php else : ?>
                <p>Belum ada data gaji tersedia.</p>
            <?php endif; ?>
        </div>
    <?php else : ?>
        <div class="neu-card stat-box">
            <div class="stat-item">
                <h4>Total Karyawan</h4>
                <p><?= $total_karyawan ?></p>
            </div>
            <div class="stat-item">
                <h4>Aktif</h4>
                <p><?= $aktif ?></p>
            </div>
            <div class="stat-item">
                <h4>Jabatan</h4>
                <p><?= $total_jabatan ?></p>
            </div>
        </div>

        <div class="neu-card" style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-start;">
            <div style="flex: 1; min-width: 300px;">
                <h4 style="text-align:center;">Gaji per Bulan</h4>
                <canvas id="gajiChart"></canvas>
            </div>
            <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; align-items: center;">
                <h4 style="text-align:center;">Status Karyawan</h4>
                <div style="width: 250px; height: 250px;">
                    <canvas id="statusChart" width="250" height="250"></canvas>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<footer class="text-center py-3 mt-5" style="color: #777; font-size: 14px;">
    &copy; <?= date('Y') ?> Joblify. All rights reserved.
</footer>

<?php if ($role === 'Admin') : ?>
<script>
const gajiChart = new Chart(document.getElementById('gajiChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($data_bulan) ?>,
        datasets: [{
            label: 'Total Gaji',
            data: <?= json_encode($data_total) ?>,
            backgroundColor: '#1cc88a'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

const statusChart = new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Aktif', 'Tidak Aktif'],
        datasets: [{
            data: [<?= $aktif ?>, <?= $tidak_aktif ?>],
            backgroundColor: ['#4e73df', '#fa8072']
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false
    }
});
</script>
<?php endif; ?>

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
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
    }
    .stat-box {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .stat-item {
        flex: 1;
        text-align: center;
        padding: 20px;
        border-radius: 12px;
        box-shadow: inset 2px 2px 6px #bebebe, inset -2px -2px 6px #ffffff;
        min-width: 150px;
    }
</style>
</body>
</html>