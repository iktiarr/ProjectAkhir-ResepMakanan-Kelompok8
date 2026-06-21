CREATE DATABASE cookbook_db;
USE cookbook_db;

-- 1. Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    PASSWORD VARCHAR(255) NOT NULL
);

-- 2. Tabel Resep Makanan
CREATE TABLE resep (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_resep VARCHAR(255) NOT NULL,
    kategori VARCHAR(100),
    bahan TEXT,
    langkah TEXT,
    gambar VARCHAR(255) DEFAULT 'default.jpg'
);

-- 3. Tabel Artikel Jurnal
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    tanggal DATE,
    isi_konten TEXT,
    gambar VARCHAR(255) DEFAULT 'default-art.jpg'
);

-- Masukkan 1 user contoh (Username: admin, Password: password123)
INSERT INTO users (username, PASSWORD) VALUES ('admin', 'password123');

ALTER TABLE resep ADD COLUMN video_youtube VARCHAR(255) DEFAULT NULL AFTER gambar;

-- Tambahkan kolom 'role' ke dalam tabel users dengan nilai bawaan 'user'
ALTER TABLE users ADD COLUMN ROLE VARCHAR(20) NOT NULL DEFAULT 'user';

-- 1. Tambahkan kolom role ke tabel users yang sudah ada
ALTER TABLE users ADD COLUMN ROLE VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2. Daftarkan akun Admin baru dengan password aman 'password123'
INSERT INTO users (username, PASSWORD, ROLE) VALUES 
('nin', '$2y$10$wK8rO7R9Ue8W9VjMvBlpGeHjK62vN7/Y6mE3f6KzH5e2A4V2X8Z9G', 'admin');

-- 3. Tambahkan kolom video_youtube ke tabel resep jika belum ada
ALTER TABLE resep ADD COLUMN video_youtube VARCHAR(255) DEFAULT NULL;