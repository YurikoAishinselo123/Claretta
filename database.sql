CREATE DATABASE IF NOT EXISTS db_berita_fakultas;
USE db_berita_fakultas;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level ENUM('Admin', 'Editor') NOT NULL DEFAULT 'Editor'
);

CREATE TABLE IF NOT EXISTS berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    penulis VARCHAR(100) NOT NULL
);

-- Insert default admin & editor
-- Password is 'password123' hashed using password_hash() in PHP
INSERT INTO admin (username, password, level) VALUES
('admin', '$2y$10$wT8fQ8pB.V/XN.WjZzZ6/.z/vjJ6.K8T6P.R.Y8TqZ.R.Y8TqZ.R.', 'Admin'),
('editor', '$2y$10$wT8fQ8pB.V/XN.WjZzZ6/.z/vjJ6.K8T6P.R.Y8TqZ.R.Y8TqZ.R.', 'Editor')
ON DUPLICATE KEY UPDATE username=username;
