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

$initials = '';
if ($selectedEmployee !== null) {
    $parts = preg_split('/\s+/', trim($selectedEmployee['nama_lengkap'])) ?: [];
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= strtoupper(substr($part, 0, 1));
    }
}

$pageTitle = 'Absen';
$activeMenu = 'absen';
require __DIR__ . '/../templates/header.php';
?>
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="app-card">
            <div class="app-card-header d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div>
                    <h1 class="h5 fw-semibold mb-1">Absensi Harian</h1>
                    <p class="text-secondary small mb-0"><?= e(formatTanggal(date('Y-m-d'), true)) ?></p>
                </div>
                <span class="badge rounded-pill bg-light text-dark border px-3 py-2 d-inline-flex align-items-center gap-2 tabular-nums">
                    <span class="live-dot" aria-hidden="true"></span>
                    <?= e(date('H:i')) ?> WIB
                </span>
            </div>
            <div class="app-card-body">
                <form method="get" action="absen.php" class="mb-4">
                    <div class="mb-3">
                        <label for="site_id" class="form-label small fw-semibold text-secondary">Site Penempatan</label>
                        <select name="site_id" id="site_id" class="form-select js-auto-submit">
                            <option value="">-- Pilih Site --</option>
                            <?php foreach ($sites as $site): ?>
                                <option value="<?= (int) $site['id'] ?>"<?= (int) $site['id'] === $siteId ? ' selected' : '' ?>>
                                    <?= e($site['nama_site']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label for="employee_id" class="form-label small fw-semibold text-secondary">Karyawan</label>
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
                        <button type="submit" class="btn btn-outline-primary w-100 mt-3">Tampilkan Karyawan</button>
                    </noscript>
                </form>

                <?php if ($selectedEmployee !== null): ?>
                    <div class="status-panel mb-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar-initials" aria-hidden="true"><?= e($initials) ?></div>
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate"><?= e($selectedEmployee['nama_lengkap']) ?></div>
                                <div class="small text-secondary">
                                    <code><?= e($selectedEmployee['kode_karyawan']) ?></code> &middot; <?= e($selectedEmployee['nama_site']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                            <span class="small text-secondary">Status Hari Ini</span>
                            <?php if ($todayStatus === null): ?>
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                                    Belum Absen
                                </span>
                            <?php elseif ($todayStatus['jam_pulang'] === null): ?>
                                <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2 tabular-nums">
                                    Sudah Masuk pukul <?= e(formatJam($todayStatus['jam_masuk'])) ?>
                                </span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2 tabular-nums">
                                    Selesai (<?= e(formatJam($todayStatus['jam_masuk'])) ?> &ndash; <?= e(formatJam($todayStatus['jam_pulang'])) ?>)
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form method="post" action="absen.php">
                        <input type="hidden" name="site_id" value="<?= (int) $siteId ?>">
                        <input type="hidden" name="employee_id" value="<?= (int) $selectedEmployee['id'] ?>">
                        <div class="row g-2">
                            <div class="col-12 col-sm-6">
                                <button type="submit" name="aksi" value="masuk" class="btn btn-success btn-lg w-100 btn-absen">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Absen Masuk</span>
                                </button>
                            </div>
                            <div class="col-12 col-sm-6">
                                <button type="submit" name="aksi" value="pulang" class="btn btn-danger btn-lg w-100 btn-absen">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Absen Pulang</span>
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="status-panel text-center text-secondary small py-4">
                        Pilih site dan nama karyawan di atas untuk melihat status hari ini dan mencatat kehadiran.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
