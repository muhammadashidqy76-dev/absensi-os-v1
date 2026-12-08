# Skema Database

Nama database: `absensi_os`

## Relasi
`sites` 1 ─── N `employees` 1 ─── N `attendances`

## Tabel
### sites
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AI | |
| nama_site | VARCHAR(100) | unik |

### employees
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AI | |
| kode_karyawan | VARCHAR(20) | unik, mis. OS-001 |
| nama_lengkap | VARCHAR(100) | |
| site_id | INT, FK → sites.id | |

### attendances
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AI | |
| employee_id | INT, FK → employees.id | |
| tanggal | DATE | |
| jam_masuk | TIME | |
| jam_pulang | TIME NULL | NULL = belum pulang |

**Constraint penting:** `UNIQUE KEY uq_karyawan_tanggal (employee_id, tanggal)` menjamin satu catatan per karyawan per hari.

## Contoh Query Riwayat
Susun klausa WHERE secara dinamis (tambahkan kondisi hanya jika filter diisi) dengan parameter terikat:
```sql
SELECT e.nama_lengkap, s.nama_site, a.tanggal, a.jam_masuk, a.jam_pulang
FROM attendances a
JOIN employees e ON e.id = a.employee_id
JOIN sites s ON s.id = e.site_id
WHERE a.tanggal BETWEEN :dari AND :sampai
  AND s.id = :site_id          -- hanya ditambahkan jika site dipilih
ORDER BY a.tanggal DESC, a.jam_masuk DESC;
```
