-- Sample Data untuk Aplikasi Perpustakaan Sekolah
-- Jalankan di phpMyAdmin atau MySQL CLI pada database 'db_perpustakaan'
-- SKIP ERROR jika data sudah ada!

-- Hapus data lama (opsional)
DELETE FROM detail_peminjaman;
DELETE FROM peminjaman;
DELETE FROM buku;
DELETE FROM user;
DELETE FROM admin;
ALTER TABLE admin AUTO_INCREMENT = 1;
ALTER TABLE user AUTO_INCREMENT = 1;
ALTER TABLE buku AUTO_INCREMENT = 1;

-- Data Admin
INSERT IGNORE INTO admin (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator'),
('admin2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Dua');

-- Data User
INSERT IGNORE INTO user (username, password, nama_lengkap) VALUES 
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Andi Siswa'),
('user2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Mahasiswa'),
('user3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Citra Guru');

-- Sample Buku (tambahkan jika tabel kosong)
INSERT IGNORE INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES 
('Pemrograman Web dengan PHP', 'Joko Widodo', 'Elex Media', 2023, 10),
('Database MySQL', 'Budi Santoso', 'Gramedia', 2022, 8),
('Algoritma dan Struktur Data', 'Ani Wijaya', 'Erlangga', 2021, 15),
('JavaScript Modern', 'Doni Pratama', 'Niaga Swadaya', 2024, 5);

-- Login Credentials:
-- Admin: username=admin, password=password
-- Admin2: username=admin2, password=password  
-- User1: username=user1, password=password
-- User2: username=user2, password=password
-- User3: username=user3, password=password

-- Password menggunakan bcrypt hash untuk 'password' ✓


