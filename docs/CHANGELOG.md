# Changelog

## [Belum dirilis]
- **Tahap 1 (Fondasi)**:
  - Menambahkan `config/app.php` (zona waktu `Asia/Jakarta` dan nama aplikasi) serta `config/database.php`.
  - Menambahkan `src/Database.php` (koneksi PDO singleton dengan `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, dan `EMULATE_PREPARES = false`).
  - Menambahkan `src/helpers.php` (`e()`, `flash()`, `redirect()`, `formatTanggal()`, `formatJam()`).
  - Mengimpor `database/schema.sql` dan `database/seed.sql` ke MySQL/MariaDB (`absensi_os`).
- **Tahap 2 (Logika Inti)**:
  - Menambahkan `src/EmployeeModel.php` (`getAllSites()`, `getAllEmployees()`, `getEmployeesBySite()`, `findById()`).
  - Menambahkan `src/AttendanceService.php` (`getTodayStatus()`, `clockIn()`, `clockOut()`, `getHistory()`) lengkap dengan validasi server-side dan pengaman duplikasi `UNIQUE` + `rowCount()`.
- **Tahap 3 (Tampilan)**:
  - Menambahkan template `templates/` (`header.php`, `navbar.php`, `flash.php`, `footer.php`) berbasis Bootstrap 5 CDN dan meta `viewport`.
  - Menambahkan aset `public/assets/css/custom.css` dan `public/assets/js/app.js`.
  - Menambahkan halaman `public/index.php`, `public/absen.php` (PRG), `public/riwayat.php` (filter tanggal & site, `.table-responsive`), dan `public/karyawan.php`.
- **Tahap 4 (Poles)**:
  - Memverifikasi skenario 1–10 dan 13 pada `docs/TESTING.md` melalui pengujian HTTP & database.
  - Memperbarui `README.md` dan `docs/CHANGELOG.md`.
- Persiapan awal: struktur folder, dokumentasi, skema database, data demo.
