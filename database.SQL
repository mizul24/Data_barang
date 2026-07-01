-- ============================================
-- DATABASE: db_uas
-- Jalankan file ini di phpMyAdmin / MySQL untuk
-- membuat database dan tabel yang dibutuhkan
-- ============================================

CREATE DATABASE IF NOT EXISTS db_uas;
USE db_uas;

CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(10) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    harga INT(11) NOT NULL
);

-- Data contoh (sesuai video)
INSERT INTO barang (kode, nama, harga) VALUES
('B01', 'Buku Tulis', 3500),
('B02', 'Bulpen Standart', 1500),
('B03', 'Buku Agenda', 25000),
('B04', 'Pensil Joyko', 1500),
('B05', 'Gunting', 10000);