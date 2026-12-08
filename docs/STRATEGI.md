# Strategi Pengerjaan

## Prinsip
Validasi penting dilakukan di server (PHP) dan database, bukan hanya di tombol tampilan.

## Tahapan
1. **Database:** 3 tabel (`sites`, `employees`, `attendances`) + seed 2 site dan 6 karyawan.
2. **Logika inti:** `clockIn()` dan `clockOut()` beserta validasi di `AttendanceService`.
3. **Halaman:** absen, riwayat dengan filter, daftar karyawan.
4. **Poles:** responsif, pesan jelas, README, pengujian manual.

## Keputusan Teknis
| Keputusan | Alasan |
|---|---|
| `UNIQUE (employee_id, tanggal)` | Satu baris per karyawan per hari; absen ganda ditolak database walau klik ganda atau dua tab |
| Waktu dari server | Tidak bisa dimanipulasi dari browser |
| PDO + prepared statements | Mencegah SQL injection |
| POST-Redirect-GET | Refresh halaman tidak mengirim ulang form |
| Document root `public/` | File konfigurasi tidak bisa diakses langsung |
| Bootstrap CDN | Responsif tanpa build tool |

## Alur Halaman Absen
Pilih site → dropdown karyawan terfilter → tampil status hari ini (Belum absen / Sudah masuk jam X / Selesai) → tombol Masuk atau Pulang.
