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
<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h1 class="h5 mb-0">Daftar Karyawan Outsourcing</h1>
        <span class="badge bg-primary"><?= count($employees) ?> karyawan</span>
    </div>
    <div class="card-body p-0">
        <?php if ($employees === []): ?>
            <div class="p-4 text-center text-muted">
                Belum ada data karyawan.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Karyawan</th>
                            <th>Nama Lengkap</th>
                            <th>Site Penempatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $index => $emp): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><code><?= e($emp['kode_karyawan']) ?></code></td>
                                <td><?= e($emp['nama_lengkap']) ?></td>
                                <td><?= e($emp['nama_site']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
