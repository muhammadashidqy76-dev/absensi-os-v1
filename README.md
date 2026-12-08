# Aplikasi Absensi Karyawan Outsourcing (OS)

Aplikasi web sederhana untuk mencatat kehadiran karyawan outsourcing berdasarkan lokasi penempatan (site).

## Fitur
- Data karyawan (ID, nama lengkap, site penempatan)
- Absen masuk dan absen pulang (tanggal & jam otomatis dari server)
- Validasi: tidak bisa absen ganda, tidak bisa pulang sebelum masuk
- Riwayat & rekap absensi dengan filter tanggal dan site
- Tampilan responsif (komputer & ponsel)

## Teknologi
PHP native (tanpa framework), MySQL, Bootstrap 5 via CDN, PDO.

## Cara Menjalankan
1. Pindahkan folder proyek ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Import file berikut ke MySQL, berurutan:
   - `database/schema.sql`
   - `database/seed.sql`
3. Salin `config/database.example.php` menjadi `config/database.php`, lalu sesuaikan host, nama database, user, dan password.
4. Buka di browser: `http://localhost/absensi-os/public/`

## Struktur Folder
Lihat `AGENTS.md` bagian "Struktur Folder".

## Dokumentasi
- `docs/STRATEGI.md`: strategi dan keputusan teknis
- `docs/DATABASE.md`: skema database
- `docs/ATURAN-VALIDASI.md`: aturan dan pesan validasi
- `docs/TASKS.md`: daftar tugas pengerjaan
- `docs/TESTING.md`: checklist pengujian manual
- `docs/CHANGELOG.md`: catatan perubahan

## Data Demo
6 karyawan fiktif pada 2 site (lihat `database/seed.sql`).

## Tangkapan Layar
1. **Halaman Absen (`public/absen.php`)**: pilihan site, dropdown karyawan terfilter, badge status harian, dan tombol besar Absen Masuk / Absen Pulang.
2. **Halaman Riwayat (`public/riwayat.php`)**: filter tanggal awal, tanggal akhir, dan site dengan tabel responsif.
3. **Halaman Karyawan (`public/karyawan.php`)**: daftar seluruh karyawan outsourcing beserta site penempatan.

*(Tambahkan gambar tangkapan layar desktop & ponsel 360px setelah verifikasi visual di browser.)*
