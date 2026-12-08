<?php

$appConfig = require __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/EmployeeModel.php';
require_once __DIR__ . '/../src/AttendanceService.php';

$employeeModel = new EmployeeModel();
$attendanceService = new AttendanceService(null, $employeeModel);

// Proses POST absen masuk / absen pulang dengan pola POST-Redirect-GET
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteId = isset($_POST['site_id']) ? (int) $_POST['site_id'] : 0;
    $employeeId = isset($_POST['employee_id']) && $_POST['employee_id'] !== ''
        ? (int) $_POST['employee_id']
        : null;
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'masuk') {
        $result = $attendanceService->clockIn($employeeId);
    } elseif ($aksi === 'pulang') {
        $result = $attendanceService->clockOut($employeeId);
    } else {
        $result = [
            'success' => false,
            'message' => 'Aksi tidak valid.',
        ];
    }

    flash($result['success'] ? 'success' : 'danger', $result['message']);

    $query = [];
    if ($siteId > 0) {
        $query['site_id'] = $siteId;
    }
    if ($employeeId !== null && $employeeId > 0) {
        $query['employee_id'] = $employeeId;
    }

    $target = 'absen.php' . ($query !== [] ? '?' . http_build_query($query) : '');
    redirect($target);
}

$siteId = isset($_GET['site_id']) ? (int) $_GET['site_id'] : 0;
$employeeId = isset($_GET['employee_id']) ? (int) $_GET['employee_id'] : 0;

$sites = $employeeModel->getAllSites();
$employees = $siteId > 0 ? $employeeModel->getEmployeesBySite($siteId) : [];

$selectedEmployee = null;
foreach ($employees as $emp) {
    if ((int) $emp['id'] === $employeeId) {
        $selectedEmployee = $emp;
        break;
    }
}

$todayStatus = $selectedEmployee !== null
    ? $attendanceService->getTodayStatus((int) $selectedEmployee['id'])
    : null;

$pageTitle = 'Absen';
$activeMenu = 'absen';
require __DIR__ . '/../templates/header.php';
?>
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-1">Absensi Harian Karyawan</h1>
                <div class="text-muted small">
                    <?= e(formatTanggal(date('Y-m-d'), true)) ?> &middot; Pukul <?= e(date('H:i')) ?> WIB
                </div>
            </div>
            <div class="card-body">
                <form method="get" action="absen.php" class="mb-4">
                    <div class="mb-3">
                        <label for="site_id" class="form-label fw-semibold">Site Penempatan</label>
                        <select name="site_id" id="site_id" class="form-select js-auto-submit">
                            <option value="">-- Pilih Site --</option>
                            <?php foreach ($sites as $site): ?>
                                <option value="<?= (int) $site['id'] ?>"<?= (int) $site['id'] === $siteId ? ' selected' : '' ?>>
                                    <?= e($site['nama_site']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="employee_id" class="form-label fw-semibold">Karyawan</label>
                        <select name="employee_id" id="employee_id" class="form-select js-auto-submit"<?= $siteId <= 0 ? ' disabled' : '' ?>>
                            <?php if ($siteId <= 0): ?>
                                <option value="">-- Pilih Site Terlebih Dahulu --</option>
                            <?php else: ?>
                                <option value="">-- Pilih Karyawan --</option>
                                <?php foreach ($employees as $emp): ?>
                                    <option value="<?= (int) $emp['id'] ?>"<?= (int) $emp['id'] === $employeeId ? ' selected' : '' ?>>
                                        <?= e($emp['kode_karyawan']) ?> - <?= e($emp['nama_lengkap']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <noscript>
                        <button type="submit" class="btn btn-outline-primary w-100">Tampilkan Karyawan</button>
                    </noscript>
                </form>

                <?php if ($selectedEmployee !== null): ?>
                    <div class="border rounded p-3 bg-light mb-4">
                        <div class="small text-muted mb-1">Status Hari Ini</div>
                        <div class="fw-semibold mb-2">
                            <?= e($selectedEmployee['kode_karyawan']) ?> &mdash; <?= e($selectedEmployee['nama_lengkap']) ?>
                            <span class="text-muted fw-normal">(<?= e($selectedEmployee['nama_site']) ?>)</span>
                        </div>
                        <?php if ($todayStatus === null): ?>
                            <span class="badge bg-secondary fs-6">Belum Absen</span>
                        <?php elseif ($todayStatus['jam_pulang'] === null): ?>
                            <span class="badge bg-success fs-6">
                                Sudah Masuk pukul <?= e(formatJam($todayStatus['jam_masuk'])) ?>
                            </span>
                        <?php else: ?>
                            <span class="badge bg-primary fs-6">
                                Selesai (Masuk <?= e(formatJam($todayStatus['jam_masuk'])) ?> &ndash; Pulang <?= e(formatJam($todayStatus['jam_pulang'])) ?>)
                            </span>
                        <?php endif; ?>
                    </div>

                    <form method="post" action="absen.php">
                        <input type="hidden" name="site_id" value="<?= (int) $siteId ?>">
                        <input type="hidden" name="employee_id" value="<?= (int) $selectedEmployee['id'] ?>">
                        <div class="row g-2">
                            <div class="col-12 col-sm-6">
                                <button type="submit" name="aksi" value="masuk" class="btn btn-success btn-lg w-100 btn-absen">
                                    Absen Masuk
                                </button>
                            </div>
                            <div class="col-12 col-sm-6">
                                <button type="submit" name="aksi" value="pulang" class="btn btn-danger btn-lg w-100 btn-absen">
                                    Absen Pulang
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info mb-0">
                        Silakan pilih site dan nama karyawan untuk melihat status dan melakukan absensi.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
