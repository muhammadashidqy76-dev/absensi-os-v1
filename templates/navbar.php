<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="absen.php"><?= e($appConfig['name']) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-controls="navUtama" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link<?= $activeMenu === 'absen' ? ' active fw-semibold' : '' ?>" href="absen.php">Absen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $activeMenu === 'riwayat' ? ' active fw-semibold' : '' ?>" href="riwayat.php">Riwayat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $activeMenu === 'karyawan' ? ' active fw-semibold' : '' ?>" href="karyawan.php">Karyawan</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
