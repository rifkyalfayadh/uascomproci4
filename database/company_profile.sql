CREATE DATABASE IF NOT EXISTS company_profile;
USE company_profile;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, nama_lengkap, role)
VALUES ('admin', MD5('admin123'), 'Administrator', 'admin');

CREATE TABLE profil_perusahaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_perusahaan VARCHAR(100) NOT NULL,
    logo VARCHAR(255),
    deskripsi TEXT,
    visi TEXT,
    misi TEXT,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100)
);

INSERT INTO profil_perusahaan
(nama_perusahaan, logo, deskripsi, visi, misi, alamat, telepon, email)
VALUES
(
    'PT Maju Jaya Digital',
    'logo.png',
    'Perusahaan bergerak di bidang layanan digital dan teknologi informasi.',
    'Menjadi perusahaan digital terpercaya dan inovatif.',
    'Memberikan layanan terbaik, membangun solusi modern, dan meningkatkan kepuasan pelanggan.',
    'Jl. Contoh No. 123, Jakarta',
    '08123456789',
    'info@majujayadigital.com'
);

CREATE TABLE layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO layanan (nama_layanan, deskripsi, gambar) VALUES
('Web Development', 'Pembuatan website company profile dan sistem informasi.', 'webdev.jpg'),
('Desain Grafis', 'Layanan desain logo, banner, dan materi promosi.', 'desain.jpg'),
('Digital Marketing', 'Promosi digital melalui media sosial dan platform online.', 'marketing.jpg');

CREATE TABLE galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    gambar VARCHAR(255),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO galeri (judul, gambar, deskripsi) VALUES
('Project Website Sekolah', 'galeri1.jpg', 'Pembuatan website profil sekolah modern.'),
('Desain Banner Promosi', 'galeri2.jpg', 'Hasil desain banner promosi perusahaan.'),
('Kegiatan Tim', 'galeri3.jpg', 'Dokumentasi kegiatan internal perusahaan.');

CREATE TABLE kontak_pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO kontak_pesan (nama, email, pesan) VALUES
('Budi', 'budi@gmail.com', 'Saya tertarik dengan layanan pembuatan website.'),
('Siti', 'siti@gmail.com', 'Apakah perusahaan melayani desain logo?');

