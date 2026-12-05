CREATE DATABASE db_Praktikum;
USE db_Praktikum;

CREATE TABLE IF NOT EXISTS matakuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100),
    sks INT,
    semester INT,
    jenis ENUM('Wajib', 'Pilihan'),
    dosen_pengampu VARCHAR(50)
);

INSERT INTO matakuliah
(kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu)
VALUES
('IF101', 'Teknologi Informasi', 2, 1, 'Wajib', 'Bapak Agus'),
('IF102', 'Jaringan Komputer', 3, 1, 'Wajib', 'Ibu Ajeng'),
('IF103', 'Basis data', 3, 1, 'Wajib', 'Bapak Bagas'),
('IF201', 'Struktur Data', 3, 2, 'Wajib', 'Bapak Andri'),
('IF202', 'teknologi Informasi', 3, 2, 'Wajib', 'Ibu Rini'),
('IF203', 'Informatika', 2, 2, 'Pilihan', 'Ibu Ratna'),
('IF301', 'Jaringan Komputer', 3, 3, 'Wajib', 'Bapak Joko'),
('IF302', 'Struktur Data', 3, 3, 'Wajib', 'Bapak Slamet');

SELECT * FROM matakuliah;

SELECT SUM(sks) AS total_sks
FROM matakuliah;
