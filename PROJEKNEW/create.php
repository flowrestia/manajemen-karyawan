<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = $_POST['nama'];
    $email         = $_POST['email'];
    $no_hp         = $_POST['no_hp'];
    $alamat        = $_POST['alamat'];
    $id_jabatan    = $_POST['id_jabatan'];
    $gaji_pokok    = $_POST['gaji_pokok'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $status        = $_POST['status'];

    mysqli_query($conn, "INSERT INTO karyawan (nama, email, no_hp, alamat, id_jabatan, gaji_pokok, tanggal_masuk, status)
        VALUES ('$nama', '$email', '$no_hp', '$alamat', '$id_jabatan', '$gaji_pokok', '$tanggal_masuk', '$status')");

    header("Location: tables.php");
    exit;
}

$jabatan = mysqli_query($conn, "SELECT * FROM jabatan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Karyawan</title>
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
        <h2 class="mb-4">Tambah Data Karyawan</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label>Jabatan</label>
                <select name="id_jabatan" class="form-control" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <?php while ($row = mysqli_fetch_assoc($jabatan)) : ?>
                        <option value="<?= $row['id_jabatan']; ?>"><?= $row['nama_jabatan']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Gaji Pokok</label>
                <input type="number" name="gaji_pokok" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
            <a href="tables.php" class="btn btn-secondary">Kembali</a>
        </form>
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
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }
    .btn {
        box-shadow: 4px 4px 8px #bebebe, -4px -4px 8px #ffffff;
        border: none;
    }
    .btn:hover {
        box-shadow: inset 2px 2px 5px #bebebe, inset -2px -2px 5px #ffffff;
    }
</style>
</body>
</html>