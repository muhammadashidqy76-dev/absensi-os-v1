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
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h4 fw-semibold mb-1">Riwayat Kehadiran</h1>
        <p class="text-secondary small mb-0">Saring catatan absensi berdasarkan rentang tanggal dan site penempatan.</p>
    </div>
</div>

<div class="app-card mb-4">
    <div class="app-card-body">
        <form method="get" action="riwayat.php" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_awal" class="form-label small fw-semibold text-secondary">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="<?= e($tanggalAwal) ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_akhir" class="form-label small fw-semibold text-secondary">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= e($tanggalAkhir) ?>">
            </div>
            <div class="col-12 col-md-4">
                <label for="site_id" class="form-label small fw-semibold text-secondary">Site Penempatan</label>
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

<div class="app-card overflow-hidden">
    <div class="app-card-header d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-semibold mb-0">Data Riwayat Absensi</h2>
        <span class="badge rounded-pill bg-light text-secondary border tabular-nums"><?= count($history) ?> data</span>
    </div>
    <?php if ($history === []): ?>
        <div class="p-5 text-center text-secondary">
            Belum ada data absensi yang sesuai dengan filter.
        </div>
    <?php else: ?>
        <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel riwayat absensi">
            <table class="table table-hover align-middle app-table mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-3">No</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Kode</th>
                        <th scope="col">Nama Karyawan</th>
                        <th scope="col">Site</th>
                        <th scope="col">Jam Masuk</th>
                        <th scope="col">Jam Pulang</th>
                        <th scope="col" class="pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $index => $row): ?>
                        <tr>
                            <td class="ps-3 text-secondary tabular-nums"><?= $index + 1 ?></td>
                            <td class="tabular-nums"><?= e(formatTanggal($row['tanggal'])) ?></td>
                            <td><code class="text-primary"><?= e($row['kode_karyawan']) ?></code></td>
                            <td class="fw-medium"><?= e($row['nama_lengkap']) ?></td>
                            <td class="text-secondary"><?= e($row['nama_site']) ?></td>
                            <td class="tabular-nums"><?= e(formatJam($row['jam_masuk'])) ?></td>
                            <td class="tabular-nums"><?= e(formatJam($row['jam_pulang'])) ?></td>
                            <td class="pe-3">
                                <?php if ($row['jam_pulang'] === null): ?>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-2.5 py-1">Belum Pulang</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-2.5 py-1">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
