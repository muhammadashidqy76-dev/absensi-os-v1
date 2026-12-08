CREATE DATABASE IF NOT EXISTS absensi_os
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE absensi_os;

DROP TABLE IF EXISTS attendances;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS sites;

CREATE TABLE sites (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_site VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE employees (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_karyawan VARCHAR(20) NOT NULL UNIQUE,
  nama_lengkap VARCHAR(100) NOT NULL,
  site_id INT UNSIGNED NOT NULL,
  CONSTRAINT fk_employees_site FOREIGN KEY (site_id) REFERENCES sites(id)
) ENGINE=InnoDB;

CREATE TABLE attendances (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employee_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  jam_masuk TIME NOT NULL,
  jam_pulang TIME NULL DEFAULT NULL,
  CONSTRAINT fk_attendances_employee FOREIGN KEY (employee_id) REFERENCES employees(id),
  CONSTRAINT uq_karyawan_tanggal UNIQUE (employee_id, tanggal),
  INDEX idx_tanggal (tanggal)
) ENGINE=InnoDB;
