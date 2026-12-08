# AGENTS.md: Panduan untuk AI Coding Agent

Baca file ini sebelum menulis kode. Kerjakan sesuai `docs/TASKS.md`, satu tahap per satu waktu.

## Ringkasan Proyek
Aplikasi absensi sederhana karyawan outsourcing (OS) per site. Fitur wajib: data karyawan (min. 5 karyawan di 2 site), absen masuk/pulang, validasi absensi, riwayat dengan filter tanggal & site, tampilan responsif.

## Batasan Teknologi (WAJIB)
- PHP native, tanpa framework dan tanpa Composer.
- MySQL diakses dengan PDO dan prepared statements.
- Bootstrap 5 via CDN. Tanpa npm, tanpa build tool.
- JavaScript seminimal mungkin (vanilla), hanya untuk kenyamanan UI.
- Antarmuka dan semua pesan dalam bahasa Indonesia.

## Struktur Folder
```
absensi-os/
├── README.md
├── AGENTS.md
├── docs/            # dokumentasi (.md)
├── database/        # schema.sql, seed.sql
├── config/          # app.php, database.php (database.php tidak di-commit)
├── src/             # logika: Database.php, helpers.php, EmployeeModel.php, AttendanceService.php
├── templates/       # header.php, navbar.php, footer.php, flash.php
└── public/          # document root: index.php, absen.php, riwayat.php, karyawan.php, assets/
```

## Aturan Wajib
1. **Waktu dari server.** Tanggal dan jam diambil dari PHP (`date('Y-m-d')`, `date('H:i:s')`) dengan `date_default_timezone_set('Asia/Jakarta')`. Jangan pernah terima tanggal/jam dari input pengguna untuk absen.
2. **Validasi di server dan database.** Semua aturan di `docs/ATURAN-VALIDASI.md` harus ada di `AttendanceService.php`. Constraint `UNIQUE (employee_id, tanggal)` adalah lapisan pengaman terakhir.
3. **Absen pulang** memakai `UPDATE ... WHERE employee_id = ? AND tanggal = ? AND jam_pulang IS NULL`, lalu cek `rowCount()`.
4. **Absen masuk** memakai `INSERT`; tangkap error duplikat (kode 23000) dan ubah menjadi pesan "Sudah absen masuk".
5. **Keamanan:** prepared statements untuk semua query, `htmlspecialchars()` (helper `e()`) untuk semua output, tidak ada SQL yang disusun dari input mentah.
6. **POST-Redirect-GET:** setelah proses form, simpan pesan di session (flash) lalu redirect.
7. **Responsif:** meta viewport, grid Bootstrap, tabel dalam `.table-responsive`, tombol absen besar (`btn-lg w-100` di ponsel). Tombol Masuk hijau, Pulang merah/oranye.
8. **Filter riwayat:** tanggal awal, tanggal akhir, dan site (semua opsional); query dibangun dinamis dengan parameter terikat.
9. `public/` adalah document root; file di `config/`, `src/`, dan `templates/` dimuat dengan `require` memakai path dari `__DIR__`.

## Konvensi Kode
- Nama tabel/kolom: `snake_case` sesuai `database/schema.sql`.
- Komentar singkat dalam bahasa Indonesia pada logika penting.
- Satu tanggung jawab per file; halaman di `public/` hanya merangkai tampilan, logika ada di `src/`.
- Jangan menambah dependensi atau fitur di luar yang diminta.
