CREATE DATABASE m7_pbw_akademik;
USE m7_pbw_akademik;

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    nim VARCHAR(20),
    prodi VARCHAR(50)
);

INSERT INTO mahasiswa (nama, nim, prodi) VALUES
('Andi', '22001', 'Informatika'),
('Siti', '22002', 'Sistem Informasi'),
('Budi', '22003', 'Informatika');