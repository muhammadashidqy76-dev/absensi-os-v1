<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/EmployeeModel.php';
require_once __DIR__ . '/helpers.php';

/**
 * Layanan logika absensi masuk, absen pulang, status harian, dan riwayat kehadiran.
 */
class AttendanceService
{
    private PDO $pdo;
    private EmployeeModel $employeeModel;

    public function __construct(?PDO $pdo = null, ?EmployeeModel $employeeModel = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
        $this->employeeModel = $employeeModel ?? new EmployeeModel($this->pdo);
    }

    /**
     * Mengambil catatan absensi karyawan untuk tanggal hari ini (waktu server).
     *
     * @return array<string, mixed>|null
     */
    public function getTodayStatus(int $employeeId): ?array
    {
        $tanggal = date('Y-m-d');

        $stmt = $this->pdo->prepare(
            'SELECT id, employee_id, tanggal, jam_masuk, jam_pulang
             FROM attendances
             WHERE employee_id = :employee_id AND tanggal = :tanggal
             LIMIT 1'
        );
        $stmt->execute([
            ':employee_id' => $employeeId,
            ':tanggal'     => $tanggal,
        ]);

        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Mencatat absen masuk karyawan berdasarkan tanggal dan jam server.
     *
     * @return array{success: bool, message: string}
     */
    public function clockIn(?int $employeeId): array
    {
        $error = $this->validateEmployee($employeeId);
        if ($error !== null) {
            return $error;
        }

        // Cek apakah karyawan sudah memiliki catatan absensi hari ini
        if ($this->getTodayStatus($employeeId) !== null) {
            return [
                'success' => false,
                'message' => 'Anda sudah absen masuk hari ini.',
            ];
        }

        $tanggal = date('Y-m-d');
        $jamMasuk = date('H:i:s');

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO attendances (employee_id, tanggal, jam_masuk)
                 VALUES (:employee_id, :tanggal, :jam_masuk)'
            );
            $stmt->execute([
                ':employee_id' => $employeeId,
                ':tanggal'     => $tanggal,
                ':jam_masuk'   => $jamMasuk,
            ]);
        } catch (PDOException $e) {
            // Lapisan pengaman terakhir jika terjadi klik ganda / race condition (UNIQUE employee_id, tanggal)
            if ($e->getCode() === '23000') {
                return [
                    'success' => false,
                    'message' => 'Anda sudah absen masuk hari ini.',
                ];
            }

            throw $e;
        }

        return [
            'success' => true,
            'message' => sprintf('Absen masuk berhasil pukul %s.', formatJam($jamMasuk)),
        ];
    }

    /**
     * Mencatat absen pulang karyawan berdasarkan tanggal dan jam server.
     *
     * @return array{success: bool, message: string}
     */
    public function clockOut(?int $employeeId): array
    {
        $error = $this->validateEmployee($employeeId);
        if ($error !== null) {
            return $error;
        }

        $today = $this->getTodayStatus($employeeId);
        if ($today === null) {
            return [
                'success' => false,
                'message' => 'Anda belum absen masuk hari ini.',
            ];
        }

        if ($today['jam_pulang'] !== null) {
            return [
                'success' => false,
                'message' => 'Anda sudah absen pulang hari ini.',
            ];
        }

        $tanggal = date('Y-m-d');
        $jamPulang = date('H:i:s');

        // Gunakan kondisi jam_pulang IS NULL dan cek rowCount() untuk mencegah double clock-out
        $stmt = $this->pdo->prepare(
            'UPDATE attendances
             SET jam_pulang = :jam_pulang
             WHERE employee_id = :employee_id AND tanggal = :tanggal AND jam_pulang IS NULL'
        );
        $stmt->execute([
            ':jam_pulang'  => $jamPulang,
            ':employee_id' => $employeeId,
            ':tanggal'     => $tanggal,
        ]);

        if ($stmt->rowCount() === 0) {
            return [
                'success' => false,
                'message' => 'Anda sudah absen pulang hari ini.',
            ];
        }

        return [
            'success' => true,
            'message' => sprintf('Absen pulang berhasil pukul %s.', formatJam($jamPulang)),
        ];
    }

    /**
     * Mengambil riwayat absensi dengan filter opsional (tanggal_awal, tanggal_akhir, site_id).
     *
     * @param array{tanggal_awal?: string|null, tanggal_akhir?: string|null, site_id?: int|string|null} $filter
     * @return array<int, array<string, mixed>>
     */
    public function getHistory(array $filter = []): array
    {
        $sql = 'SELECT a.id, e.kode_karyawan, e.nama_lengkap, s.id AS site_id, s.nama_site,
                       a.tanggal, a.jam_masuk, a.jam_pulang
                FROM attendances a
                JOIN employees e ON e.id = a.employee_id
                JOIN sites s ON s.id = e.site_id';

        $conditions = [];
        $params = [];

        if (!empty($filter['tanggal_awal'])) {
            $conditions[] = 'a.tanggal >= :tanggal_awal';
            $params[':tanggal_awal'] = $filter['tanggal_awal'];
        }

        if (!empty($filter['tanggal_akhir'])) {
            $conditions[] = 'a.tanggal <= :tanggal_akhir';
            $params[':tanggal_akhir'] = $filter['tanggal_akhir'];
        }

        if (!empty($filter['site_id'])) {
            $conditions[] = 's.id = :site_id';
            $params[':site_id'] = (int) $filter['site_id'];
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY a.tanggal DESC, a.jam_masuk DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Memastikan ID karyawan valid dan terdaftar di database.
     *
     * @return array{success: bool, message: string}|null
     */
    private function validateEmployee(?int $employeeId): ?array
    {
        if ($employeeId === null || $employeeId <= 0 || $this->employeeModel->findById($employeeId) === null) {
            return [
                'success' => false,
                'message' => 'Silakan pilih karyawan terlebih dahulu.',
            ];
        }

        return null;
    }
}
