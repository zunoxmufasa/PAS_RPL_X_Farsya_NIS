-- Tahap A: database dan dua tabel yang saling berelasi
CREATE DATABASE IF NOT EXISTS db_koperasi_x;
USE db_koperasi_x;
-- Tabel induk dibuat lebih dahulu
CREATE TABLE IF NOT EXISTS kategori (
id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
nama_kategori VARCHAR(50) NOT NULL UNIQUE
);
-- Tabel anak memiliki foreign key ke tabel induk
CREATE TABLE IF NOT EXISTS barang (
id_barang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
kode VARCHAR(10) NOT NULL UNIQUE,
nama_barang VARCHAR(100) NOT NULL,
harga DECIMAL(10,2) NOT NULL,
id_kategori INT UNSIGNED NOT NULL,
FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);
INSERT INTO kategori (nama_kategori) VALUES
('Alat Tulis'),
('Makanan'),
('Minuman');
INSERT INTO barang (kode, nama_barang, harga, id_kategori) VALUES
('ATK-01', 'Buku Tulis', 4000, 1),
('ATK-02', 'Pena Gel', 3500, 1),
('MKN-01', 'Roti Cokelat', 6000, 2),
('MKN-02', 'Keripik Singkong', 5000, 2),
('MNM-01', 'Air Mineral', 4000, 3);