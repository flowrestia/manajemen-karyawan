<?php // layout_sidenav_karyawan.php ?>
<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <a class="nav-link" href="dashboard_karyawan.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                    Dashboard
                </a>
                <a class="nav-link" href="profile_karyawan.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                    Profil Saya
                </a>
                <a class="nav-link" href="gaji_karyawan.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                    Data Gaji
                </a>
                <a class="nav-link" href="logout.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                    Logout
                </a>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            <?= $_SESSION['username']; ?>
        </div>
    </nav>
</div>

<?php // Tambahan tombol cetak PDF di halaman tabel karyawan (tables.php atau dashboard_admin.php) ?>
<!-- Tambahkan di atas atau di bawah tabel karyawan -->
<div class="mb-3">
    <a href="cetak_pdf_karyawan.php" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Cetak PDF</a>
</div>

<?php // File cetak_pdf_karyawan.php akan disiapkan terpisah dengan library dompdf atau mPDF ?>