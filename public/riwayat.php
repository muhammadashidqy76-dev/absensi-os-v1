<?php

$appConfig = require __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/EmployeeModel.php';
require_once __DIR__ . '/../src/AttendanceService.php';

$employeeModel = new EmployeeModel();
$attendanceService = new AttendanceService(null, $employeeModel);

$tanggalAwal = trim($_GET['tanggal_awal'] ?? '');
$tanggalAkhir = trim($_GET['tanggal_akhir'] ?? '');
$siteId = isset($_GET['site_id']) && $_GET['site_id'] !== '' ? (int) $_GET['site_id'] : 0;

$sites = $employeeModel->getAllSites();
$history = $attendanceService->getHistory([
    'tanggal_awal'  => $tanggalAwal,
    'tanggal_akhir' => $tanggalAkhir,
    'site_id'       => $siteId,
]);

$pageTitle = 'Riwayat Absensi';
$activeMenu = 'riwayat';
require __DIR__ . '/../templates/header.php';
?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h1 class="h5 mb-0">Filter Riwayat Absensi</h1>
    </div>
    <div class="card-body">
        <form method="get" action="riwayat.php" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="<?= e($tanggalAwal) ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= e($tanggalAkhir) ?>">
            </div>
            <div class="col-12 col-md-4">
                <label for="site_id" class="form-label">Site Penempatan</label>
                <select name="site_id" id="site_id" class="form-select">
                    <option value="">Semua Site</option>
                    <?php foreach ($sites as $site): ?>
                        <option value="<?= (int) $site['id'] ?>"<?= (int) $site['id'] === $siteId ? ' selected' : '' ?>>
                            <?= e($site['nama_site']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                <a href="riwayat.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Data Riwayat Kehadiran</h2>
        <span class="badge bg-secondary"><?= count($history) ?> data</span>
    </div>
    <div class="card-body p-0">
        <?php if ($history === []): ?>
            <div class="p-4 text-center text-muted">
                Belum ada data absensi yang sesuai dengan filter.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Nama Karyawan</th>
                            <th>Site</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e(formatTanggal($row['tanggal'])) ?></td>
                                <td><code><?= e($row['kode_karyawan']) ?></code></td>
                                <td><?= e($row['nama_lengkap']) ?></td>
                                <td><?= e($row['nama_site']) ?></td>
                                <td><?= e(formatJam($row['jam_masuk'])) ?></td>
                                <td><?= e(formatJam($row['jam_pulang'])) ?></td>
                                <td>
                                    <?php if ($row['jam_pulang'] === null): ?>
                                        <span class="badge bg-warning text-dark">Belum Pulang</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
