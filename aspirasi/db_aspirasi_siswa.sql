-- Database: db_aspirasi_siswa
-- Gunakan database ini

CREATE DATABASE IF NOT EXISTS db_aspirasi_siswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_aspirasi_siswa;

-- Tabel admin
CREATE TABLE IF NOT EXISTS admin (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
    nis INT(10) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Tabel kategori
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT(5) AUTO_INCREMENT PRIMARY KEY,
    ket_kategori VARCHAR(30) NOT NULL
);

-- Tabel aspirasi
CREATE TABLE IF NOT EXISTS aspirasi (
    id_aspirasi INT(5) AUTO_INCREMENT PRIMARY KEY,
    nis INT(10) NOT NULL,
    id_kategori INT(5) NOT NULL,
    lokasi VARCHAR(50) NOT NULL,
    ket VARCHAR(200) NOT NULL,
    status ENUM('Menunggu','Proses','Selesai') DEFAULT 'Menunggu',
    feedback TEXT NULL,
    tanggal_buat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_selesai DATETIME NULL,
    FOREIGN KEY (nis) REFERENCES siswa(nis),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- Tabel input_aspirasi (log riwayat perubahan status)
CREATE TABLE IF NOT EXISTS input_aspirasi (
    id_input INT(10) AUTO_INCREMENT PRIMARY KEY,
    id_aspirasi INT(5) NOT NULL,
    status_lama ENUM('Menunggu','Proses','Selesai') NOT NULL,
    status_baru ENUM('Menunggu','Proses','Selesai') NOT NULL,
    catatan TEXT NULL,
    diinput_oleh VARCHAR(50) NOT NULL DEFAULT 'admin',
    tanggal_input DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_aspirasi) REFERENCES aspirasi(id_aspirasi) ON DELETE CASCADE
);

-- Data awal admin
INSERT INTO admin (username, password) VALUES ('admin', MD5('admin123'));

-- Data awal kategori
INSERT INTO kategori (ket_kategori) VALUES 
('Kebersihan'),
('Kerusakan Fasilitas'),
('Keamanan'),
('Toilet'),
('Laboratorium'),
('Perpustakaan'),
('Kantin'),
('Lainnya');

-- Data awal siswa (contoh)
INSERT INTO siswa (nis, nama, kelas, password) VALUES 
(1234567890, 'Budi Santoso', 'XII RPL 1', MD5('budi123')),
(9876543210, 'Sari Dewi', 'XII RPL 2', MD5('sari123'));
