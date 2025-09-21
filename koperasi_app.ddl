-- Buat database
CREATE DATABASE IF NOT EXISTS koperasi_app;
USE koperasi_app;

-- =======================
-- TABEL CUSTOMER
-- =======================
CREATE TABLE customer (
  id_customer INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat VARCHAR(255),
  telepon VARCHAR(20)
);

INSERT INTO customer (nama, alamat, telepon) VALUES
('Budi Santoso', 'Jl. Merdeka No. 10', '081234567890'),
('Siti Aminah', 'Jl. Sudirman No. 5', '082112223334'),
('Andi Wijaya', 'Jl. Diponegoro No. 20', '085612345678');

-- =======================
-- TABEL ITEM
-- =======================
CREATE TABLE item (
  id_item INT AUTO_INCREMENT PRIMARY KEY,
  nama_item VARCHAR(100) NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  stok INT NOT NULL DEFAULT 0
);

INSERT INTO item (nama_item, harga, stok) VALUES
('Beras 5kg', 65000, 50),
('Gula 1kg', 15000, 100),
('Minyak Goreng 1L', 20000, 75);

-- =======================
-- TABEL SALES (Penjualan)
-- =======================
CREATE TABLE sales (
  id_sales INT AUTO_INCREMENT PRIMARY KEY,
  nama_sales VARCHAR(100) NOT NULL,
  telepon VARCHAR(20)
);

INSERT INTO sales (nama_sales, telepon) VALUES
('Agus Prasetyo', '081111111111'),
('Dewi Lestari', '082222222222');

-- =======================
-- TABEL TRANSAKSI
-- =======================
CREATE TABLE transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  id_customer INT,
  id_item INT,
  jumlah INT,
  total DECIMAL(12,2),
  tanggal DATE,
  FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  FOREIGN KEY (id_item) REFERENCES item(id_item)
);

INSERT INTO transaksi (id_customer, id_item, jumlah, total, tanggal) VALUES
(1, 1, 2, 130000, '2025-09-20'),
(2, 3, 1, 20000, '2025-09-21');

-- =======================
-- TABEL PETUGAS (User / Login)
-- =======================
CREATE TABLE petugas (
  id_petugas INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_petugas VARCHAR(100),
  level ENUM('admin','kasir') DEFAULT 'kasir'
);

-- password disimpan pakai md5 untuk contoh
INSERT INTO petugas (username, password, nama_petugas, level) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin'),
('kasir1', MD5('kasir123'), 'Kasir Toko', 'kasir');
