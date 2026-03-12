<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM karyawan WHERE id_karyawan = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

$jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Karyawan</title>
    <link href="css/styles.css" rel="stylesheet">
</head>
<body class="sb-nav-fixed">
<?php include 'layout/navbar.php'; ?>
<div id="layoutSidenav">
    <?php include 'layout/sidenav.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4">
            <h1 class="mt-4">Edit Data Karyawan</h1>
            <form method="POST" action="aksi-update.php">
                <input type="hidden" name="id_karyawan" value="<?= $data['id_karyawan'] ?>">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" required><?= $data['alamat'] ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Jabatan</label>
                    <select name="id_jabatan" class="form-control" required>
                        <?php while ($j = mysqli_fetch_assoc($jabatan)) : ?>
                            <option value="<?= $j['id_jabatan'] ?>" <?= $j['id_jabatan'] == $data['id_jabatan'] ? 'selected' : '' ?>>
                                <?= $j['nama_jabatan'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Gaji Pokok</label>
                    <input type="number" name="gaji_pokok" class="form-control" value="<?= $data['gaji_pokok'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= $data['tanggal_masuk'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Tidak Aktif" <?= $data['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Update</button>
                <a href="tables.php" class="btn btn-secondary">Batal</a>
            </form>
        </main>
    </div>
</div>
<script src="js/scripts.js"></script>
</body>
</html>