-- Database: crud_kontak
CREATE DATABASE IF NOT EXISTS crud_kontak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crud_kontak;

-- Tabel kontak
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO contacts (nama, email, telepon, alamat) VALUES
('Budi Santoso', 'budi@email.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta'),
('Siti Aminah', 'siti@email.com', '082345678901', 'Jl. Sudirman No. 25, Bandung'),
('Andi Wijaya', 'andi@email.com', '083456789012', 'Jl. Ahmad Yani No. 5, Surabaya');
