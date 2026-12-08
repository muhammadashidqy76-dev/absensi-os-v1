USE absensi_os;

INSERT INTO sites (id, nama_site) VALUES
  (1, 'Gedung Menara Sudirman'),
  (2, 'Pabrik Cikarang');

INSERT INTO employees (kode_karyawan, nama_lengkap, site_id) VALUES
  ('OS-001', 'Budi Santoso', 1),
  ('OS-002', 'Siti Rahmawati', 1),
  ('OS-003', 'Agus Prasetyo', 1),
  ('OS-004', 'Dewi Lestari', 2),
  ('OS-005', 'Rizky Hidayat', 2),
  ('OS-006', 'Nur Aini', 2);
