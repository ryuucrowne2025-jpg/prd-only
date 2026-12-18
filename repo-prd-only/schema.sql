-- Skema dan data contoh (MySQL). Impor lewat phpMyAdmin bila memakai MySQL.
CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL,
  nama VARCHAR(80) NOT NULL,
  sks INT NOT NULL,
  nilai VARCHAR(2) NOT NULL,
  bobot DECIMAL(2,1) NOT NULL,
  semester INT NOT NULL,
  tahun INT NOT NULL
) CHARACTER SET utf8mb4;
INSERT INTO courses (kode, nama, sks, nilai, bobot, semester, tahun) VALUES
('MK-101', 'Algoritma dan Pemrograman', 3, 'A', 4.0, 1, 2021),
('MK-102', 'Matematika Diskrit', 3, 'B+', 3.5, 1, 2021),
('MK-103', 'Pengantar Teknologi Informasi', 2, 'A', 4.0, 1, 2021),
('MK-104', 'Bahasa Indonesia', 2, 'A', 4.0, 1, 2021),
('MK-201', 'Basis Data', 3, 'A', 4.0, 2, 2022),
('MK-202', 'Struktur Data', 3, 'B', 3.0, 2, 2022),
('MK-203', 'Jaringan Komputer', 3, 'B+', 3.5, 2, 2022),
('MK-204', 'Kalkulus', 3, 'B', 3.0, 2, 2022),
('MK-301', 'Statistika', 3, 'B', 3.0, 3, 2022),
('MK-302', 'Interaksi Manusia-Komputer', 2, 'A', 4.0, 3, 2023),
('MK-303', 'Sistem Operasi', 3, 'B+', 3.5, 3, 2023),
('MK-304', 'Pemrograman Berorientasi Objek', 3, 'A', 4.0, 3, 2023),
('MK-401', 'Rekayasa Perangkat Lunak', 3, 'A', 4.0, 4, 2023),
('MK-402', 'Pemrograman Web', 3, 'A', 4.0, 4, 2023),
('MK-403', 'Metode Penelitian', 3, 'B+', 3.5, 4, 2024),
('MK-404', 'Kecerdasan Buatan', 3, 'B', 3.0, 4, 2024),
('MK-501', 'Keamanan Informasi', 3, 'B+', 3.5, 5, 2024),
('MK-502', 'Pemrograman Mobile', 3, 'A', 4.0, 5, 2024),
('MK-503', 'Etika Profesi', 2, 'A', 4.0, 5, 2024),
('MK-504', 'Manajemen Proyek TI', 3, 'B', 3.0, 5, 2024);
