-- =====================================================
-- SPK Metode SAW - VERSI DEMO (FREE) by SUKIDEV
-- Studi kasus: Seleksi Penerima Beasiswa
-- Import file ini lewat phpMyAdmin
-- =====================================================

CREATE DATABASE IF NOT EXISTS spk_saw_demo;
USE spk_saw_demo;

DROP TABLE IF EXISTS penilaian;
DROP TABLE IF EXISTS alternatif;
DROP TABLE IF EXISTS kriteria;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE kriteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  bobot DECIMAL(10,2) NOT NULL,
  jenis ENUM('benefit','cost') NOT NULL
);

CREATE TABLE alternatif (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE penilaian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  alternatif_id INT NOT NULL,
  kriteria_id INT NOT NULL,
  nilai DECIMAL(12,2) NOT NULL,
  UNIQUE KEY uniq_nilai (alternatif_id, kriteria_id),
  FOREIGN KEY (alternatif_id) REFERENCES alternatif(id) ON DELETE CASCADE,
  FOREIGN KEY (kriteria_id) REFERENCES kriteria(id) ON DELETE CASCADE
);

-- Login: admin / admin
INSERT INTO users (username, password, nama) VALUES
('admin', '$2y$10$cHk6vOB1R/Xp2K/Y3E2NEujFZcjJLxJyTub9MXz4PPtaUMxQ3vkLS', 'Administrator');

INSERT INTO kriteria (id, kode, nama, bobot, jenis) VALUES
(1, 'C1', 'IPK', 30, 'benefit'),
(2, 'C2', 'Penghasilan Orang Tua (juta/bln)', 25, 'cost'),
(3, 'C3', 'Jumlah Tanggungan Orang Tua', 20, 'benefit'),
(4, 'C4', 'Nilai Prestasi (1-5)', 25, 'benefit');

INSERT INTO alternatif (id, kode, nama) VALUES
(1, 'A1', 'Andi Pratama'),
(2, 'A2', 'Budi Santoso'),
(3, 'A3', 'Citra Lestari'),
(4, 'A4', 'Dewi Anggraini'),
(5, 'A5', 'Eko Saputra');

INSERT INTO penilaian (alternatif_id, kriteria_id, nilai) VALUES
(1,1,3.60),(1,2,4.5),(1,3,3),(1,4,4),
(2,1,3.20),(2,2,2.0),(2,3,5),(2,4,3),
(3,1,3.85),(3,2,6.0),(3,3,2),(3,4,5),
(4,1,3.45),(4,2,3.0),(4,3,4),(4,4,4),
(5,1,3.10),(5,2,1.5),(5,3,6),(5,4,2);
