<?php

require_once __DIR__ . '/Database.php';

/**
 * Model untuk mengambil data site penempatan dan karyawan outsourcing.
 */
class EmployeeModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Mengambil seluruh daftar site penempatan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllSites(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nama_site FROM sites ORDER BY nama_site ASC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Mengambil seluruh data karyawan beserta nama site penempatannya.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllEmployees(): array
    {
        $stmt = $this->pdo->query(
            'SELECT e.id, e.kode_karyawan, e.nama_lengkap, e.site_id, s.nama_site
             FROM employees e
             JOIN sites s ON s.id = e.site_id
             ORDER BY e.kode_karyawan ASC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Mengambil daftar karyawan berdasarkan ID site penempatan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEmployeesBySite(int $siteId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT e.id, e.kode_karyawan, e.nama_lengkap, e.site_id, s.nama_site
             FROM employees e
             JOIN sites s ON s.id = e.site_id
             WHERE e.site_id = :site_id
             ORDER BY e.nama_lengkap ASC'
        );
        $stmt->execute([':site_id' => $siteId]);

        return $stmt->fetchAll();
    }

    /**
     * Mencari satu data karyawan berdasarkan ID.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $employeeId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT e.id, e.kode_karyawan, e.nama_lengkap, e.site_id, s.nama_site
             FROM employees e
             JOIN sites s ON s.id = e.site_id
             WHERE e.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $employeeId]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }
}
