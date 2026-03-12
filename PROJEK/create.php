<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama           = $_POST['nama'];
    $email          = $_POST['email'];
    $no_hp          = $_POST['no_hp'];
    $alamat         = $_POST['alamat'];
    $id_jabatan     = $_POST['id_jabatan'];
    $gaji_pokok     = $_POST['gaji_pokok'];
    $tanggal_masuk  = $_POST['tanggal_masuk'];
    $status         = $_POST['status'];

    $query = "INSERT INTO karyawan (nama, email, no_hp, alamat, id_jabatan, gaji_pokok, tanggal_masuk, status)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssssssss", $nama, $email, $no_hp, $alamat, $id_jabatan, $gaji_pokok, $tanggal_masuk, $status);

    if ($stmt->execute()) {
        header("Location: tables.php");
        exit();
    } else {
        $error = "Gagal menambahkan data.";
    }
}

// Ambil data jabatan
$jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Karyawan</title>
    <link href="css/styles.css" rel="stylesheet">
</head>
<body class="sb-nav-fixed">
<?php include 'layout/navbar.php'; ?>
<div id="layoutSidenav">
    <?php include 'layout/sidenav.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4">
            <h1 class="mt-4">Tambah Data Karyawan</h1>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST" action="">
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
                        <?php while ($j = mysqli_fetch_assoc($jabatan)) : ?>
                            <option value="<?= $j['id_jabatan'] ?>"><?= $j['nama_jabatan'] ?></option>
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
                        <option value="">-- Pilih Status --</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="tables.php" class="btn btn-secondary">Batal</a>
            </form>
        </main>
    </div>
</div>
<script src="js/scripts.js"></script>
</body>
</html>