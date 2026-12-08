<nav class="navbar navbar-expand-lg app-navbar sticky-top" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark" href="absen.php">
            <img src="assets/images/logo-absensi.svg" alt="" width="34" height="34" class="app-brand-logo">
            <span><?= e($appConfig['name']) ?></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-controls="navUtama" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav ms-auto gap-1 pt-2 pt-lg-0">
                <li class="nav-item">
                    <a class="nav-link app-nav-link"<?= $activeMenu === 'absen' ? ' aria-current="page"' : '' ?> href="absen.php">Absen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link app-nav-link"<?= $activeMenu === 'riwayat' ? ' aria-current="page"' : '' ?> href="riwayat.php">Riwayat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link app-nav-link"<?= $activeMenu === 'karyawan' ? ' aria-current="page"' : '' ?> href="karyawan.php">Karyawan</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
