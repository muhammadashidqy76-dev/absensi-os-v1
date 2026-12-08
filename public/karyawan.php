<?php

$appConfig = require __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/EmployeeModel.php';

$employeeModel = new EmployeeModel();
$employees = $employeeModel->getAllEmployees();

$pageTitle = 'Daftar Karyawan';
$activeMenu = 'karyawan';
require __DIR__ . '/../templates/header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h4 fw-semibold mb-1">Daftar Karyawan</h1>
        <p class="text-secondary small mb-0">Data karyawan outsourcing aktif beserta lokasi site penempatan.</p>
    </div>
    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2 tabular-nums">
        <?= count($employees) ?> karyawan
    </span>
</div>

<div class="app-card overflow-hidden">
    <?php if ($employees === []): ?>
        <div class="p-5 text-center text-secondary">
            Belum ada data karyawan.
        </div>
    <?php else: ?>
        <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel daftar karyawan">
            <table class="table table-hover align-middle app-table mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-3">No</th>
                        <th scope="col">Kode</th>
                        <th scope="col">Nama Lengkap</th>
                        <th scope="col" class="pe-3">Site Penempatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $index => $emp): ?>
                        <tr>
                            <td class="ps-3 text-secondary tabular-nums"><?= $index + 1 ?></td>
                            <td><code class="text-primary"><?= e($emp['kode_karyawan']) ?></code></td>
                            <td class="fw-medium"><?= e($emp['nama_lengkap']) ?></td>
                            <td class="pe-3 text-secondary"><?= e($emp['nama_site']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
