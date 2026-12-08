# Aturan Validasi Absensi

| Kondisi | Hasil | Pesan |
|---|---|---|
| Belum ada catatan hari ini, absen masuk | Buat catatan baru | "Absen masuk berhasil pukul HH:MM." |
| Sudah ada catatan hari ini, absen masuk lagi | Ditolak | "Anda sudah absen masuk hari ini." |
| Belum ada catatan hari ini, absen pulang | Ditolak | "Anda belum absen masuk hari ini." |
| Ada catatan, `jam_pulang` NULL, absen pulang | Isi `jam_pulang` | "Absen pulang berhasil pukul HH:MM." |
| `jam_pulang` sudah terisi, absen pulang lagi | Ditolak | "Anda sudah absen pulang hari ini." |
| Karyawan tidak dipilih / tidak ditemukan | Ditolak | "Silakan pilih karyawan terlebih dahulu." |

## Implementasi
- Semua aturan berada di `src/AttendanceService.php`.
- Tanggal dan jam selalu dari server (zona waktu Asia/Jakarta).
- Lapisan pengaman: constraint UNIQUE di database dan `UPDATE ... WHERE jam_pulang IS NULL` + cek `rowCount()`.
