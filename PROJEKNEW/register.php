<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_karyawan = $_POST['id_karyawan'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username = '$id_karyawan'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah terdaftar.";
    } else {
        mysqli_query($conn, "INSERT INTO user (username, password, role) VALUES ('$id_karyawan', '$password', 'Karyawan')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #e0e0e0; font-family: 'Segoe UI', sans-serif;">
<nav class="navbar navbar-expand-lg sb-topnav navbar-light px-4">
    <span class="navbar-brand fw-bold">Joblify.</span>
</nav>

<main class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="neu-card" style="max-width: 450px; width: 100%;">
        <h2 class="mb-4 text-center">Registrasi</h2>
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"> <?= $error ?> </div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label for="id_karyawan" class="form-label">ID Karyawan</label>
                <input type="text" class="form-control" id="id_karyawan" name="id_karyawan" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Daftar</button>
            <a href="login.php" class="btn btn-link w-100 mt-2">Sudah punya akun? Login</a>
        </form>
    </div>
</main>

<footer class="text-center py-3 mt-4" style="color: #777; font-size: 14px;">
    &copy; <?= date('Y') ?> Joblify. All rights reserved.
</footer>

<style>
    .sb-topnav {
        background: #e0e0e0 !important;
        box-shadow: 5px 5px 10px #bebebe, -5px -5px 10px #ffffff;
        border-bottom: none !important;
    }
    .neu-card {
        background: #e0e0e0;
        border-radius: 15px;
        box-shadow: 10px 10px 20px #bebebe, -10px -10px 20px #ffffff;
        padding: 30px;
    }
    .form-control {
        background: #e0e0e0;
        border: none;
        box-shadow: inset 3px 3px 6px #bebebe, inset -3px -3px 6px #ffffff;
        border-radius: 10px;
    }
    .btn {
        box-shadow: 4px 4px 8px #bebebe, -4px -4px 8px #ffffff;
        border: none;
        border-radius: 10px;
    }
    .btn:hover {
        box-shadow: inset 3px 3px 6px #bebebe, inset -3px -3px 6px #ffffff;
    }
</style>
</body>
</html>
