CREATE DATABASE IF NOT EXISTS pengajuan_rt;
USE pengajuan_rt;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(20),
    role ENUM('warga','admin') NOT NULL DEFAULT 'warga',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pengajuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    jenis_surat VARCHAR(100) NOT NULL,
    keperluan TEXT NOT NULL,
    file_persyaratan VARCHAR(255) DEFAULT NULL,
    status ENUM('Menunggu','Diproses','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
    catatan_admin TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pengajuan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Setelah mendaftar melalui register.php, jadikan akun admin dengan:
-- UPDATE users SET role='admin' WHERE email='emailadmin@example.com';
