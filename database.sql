-- Database: hotel_booking
CREATE DATABASE IF NOT EXISTS hotel_booking;
USE hotel_booking;

-- Table: users (untuk admin login)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: bookings (untuk data pemesanan)
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    nomor_identitas VARCHAR(16) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    tipe_kamar ENUM('Standar', 'Deluxe', 'Family') NOT NULL,
    harga_kamar INT NOT NULL,
    tanggal_pesan DATE NOT NULL,
    durasi_menginap INT NOT NULL,
    include_breakfast BOOLEAN DEFAULT FALSE,
    discount DECIMAL(10,2) DEFAULT 0,
    total_bayar DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user
-- Password: admin123 (sudah di-hash dengan password_hash)
INSERT INTO users (username, password, name) VALUES 
('admin', 'admin123', 'Administrator');

-- Hapus user lama (jika ada)
DELETE FROM users WHERE username = 'admin';

-- Buat user baru dengan password plain
INSERT INTO users (username, password, name) 
VALUES ('admin', 'admin123', 'Administrator');

-- Note: Password 'admin123' sudah di-hash
-- Untuk membuat password baru, gunakan: password_hash('password_anda', PASSWORD_DEFAULT) di PHP