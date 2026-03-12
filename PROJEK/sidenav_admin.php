<!-- layout_sidenav_admin.php -->
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="dashboard_admin.php">Sistem Kantor</a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"><i class="fas fa-user fa-fw"></i></a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="#">Profil</a></li>
                <li><a class="dropdown-item" href="#">Pengaturan</a></li>
                <li><hr class="dropdown-divider" /></li>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
        </li>
    </ul>
</nav>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Menu Utama</div>
                    <a class="nav-link" href="dashboard_admin.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>

                    <div class="sb-sidenav-menu-heading">Kelola Data</div>
                    <a class="nav-link" href="tables_karyawan.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                        Data Karyawan
                    </a>
                    <a class="nav-link" href="tables_jabatan.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-briefcase"></i></div>
                        Data Jabatan
                    </a>
                    <a class="nav-link" href="tables_gaji.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                        Data Gaji
                    </a>
                    <a class="nav-link" href="tables_user.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-user-shield"></i></div>
                        Manajemen User
                    </a>
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Login sebagai:</div>
                <?= $_SESSION['username'] ?? 'Admin' ?>
            </div>
        </nav>
    </div>
