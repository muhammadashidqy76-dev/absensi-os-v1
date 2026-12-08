# Daftar Tugas

Kerjakan berurutan. Centang setelah selesai.

## Tahap 1: Fondasi
- [x] `config/app.php` (zona waktu, nama aplikasi)
- [x] `config/database.php` dari `database.example.php`
- [x] `src/Database.php` (koneksi PDO, mode error exception, fetch assoc)
- [x] `src/helpers.php` (`e()`, `flash()`, `redirect()`, format tanggal Indonesia)
- [x] Import `schema.sql` dan `seed.sql` berhasil

## Tahap 2: Logika Inti
- [x] `src/EmployeeModel.php` (semua karyawan, karyawan per site, daftar site)
- [x] `src/AttendanceService.php`: `getTodayStatus()`, `clockIn()`, `clockOut()`
- [x] `src/AttendanceService.php`: `getHistory($filter)`

## Tahap 3: Tampilan
- [x] `templates/` (header dengan CDN Bootstrap + viewport, navbar, footer, flash)
- [x] `public/absen.php` (pilih site, karyawan, status, tombol Masuk/Pulang)
- [x] `public/riwayat.php` (filter tanggal + site, tabel responsif)
- [x] `public/karyawan.php` (daftar karyawan)
- [x] `public/index.php` (ringkasan atau redirect ke absen)
- [x] `public/assets/css/custom.css` dan `js/app.js` (jika diperlukan)

## Tahap 4: Poles
- [x] Uji semua skenario di `docs/TESTING.md`
- [x] Cek tampilan lebar 360px dan desktop
- [x] Lengkapi README (tangkapan layar) dan `CHANGELOG.md`
