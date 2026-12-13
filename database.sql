CREATE DATABASE IF NOT EXISTS NusaLesCalistung_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE NusaLesCalistung_db;

-- 1. Tabel Akun Pengguna (Admin & Orang Tua)
CREATE TABLE USERS (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'orang_tua') NOT NULL
);

-- 2. Tabel Orang Tua / Wali
CREATE TABLE ORANG_TUA (
    id_orang_tua INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NULL UNIQUE,
    nama_orang_tua VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    CONSTRAINT uq_ortu_telepon UNIQUE (no_telepon),
    CONSTRAINT fk_ortu_user
        FOREIGN KEY (id_user) REFERENCES USERS(id_user)
        ON UPDATE CASCADE ON DELETE SET NULL
);

-- 3. Tabel Murid Aktif
CREATE TABLE MURID (
    id_murid INT AUTO_INCREMENT PRIMARY KEY,
    id_orang_tua INT NOT NULL,
    nama_murid VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat_murid TEXT NOT NULL,
    CONSTRAINT fk_murid_ortu
        FOREIGN KEY (id_orang_tua) REFERENCES ORANG_TUA(id_orang_tua)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 4. Tabel Jurnal Pembelajaran
CREATE TABLE JURNAL_PEMBELAJARAN (
    id_jurnal INT AUTO_INCREMENT PRIMARY KEY,
    id_murid INT NOT NULL,
    tanggal DATE NOT NULL,
    jilid ENUM('Jilid 1', 'Jilid 2', 'Jilid 3', 'Jilid 4', 'Jilid 5', 'Jilid 6', 'Jilid 7', 'Mengaji') NOT NULL,
    halaman INT NOT NULL,
    catatan_pengajar TEXT NULL,
    CONSTRAINT chk_jurnal_halaman CHECK (halaman > 0),
    CONSTRAINT fk_jurnal_murid
        FOREIGN KEY (id_murid) REFERENCES MURID(id_murid)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 5. Tabel Kehadiran (Absensi Harian)
CREATE TABLE KEHADIRAN (
    id_kehadiran INT AUTO_INCREMENT PRIMARY KEY,
    id_murid INT NOT NULL,
    tanggal_pertemuan DATE NOT NULL,
    status_kehadiran ENUM('Hadir', 'Tidak Hadir') NOT NULL,
    CONSTRAINT uq_kehadiran_murid_tanggal UNIQUE (id_murid, tanggal_pertemuan),
    CONSTRAINT fk_kehadiran_murid
        FOREIGN KEY (id_murid) REFERENCES MURID(id_murid)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 6. Tabel Pembayaran
CREATE TABLE PEMBAYARAN (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_murid INT NOT NULL,
    no_kuitansi VARCHAR(30) NOT NULL UNIQUE,
    tanggal DATE NOT NULL,
    jenis_pembayaran ENUM('Bulanan', 'Pendaftaran', 'Perlengkapan Buku') NOT NULL,
    jumlah DECIMAL(12, 2) NOT NULL,
    status_pembayaran ENUM('Lunas', 'Belum Lunas') NOT NULL DEFAULT 'Lunas',
    CONSTRAINT chk_pembayaran_jumlah CHECK (jumlah > 0),
    CONSTRAINT fk_pembayaran_murid
        FOREIGN KEY (id_murid) REFERENCES MURID(id_murid)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 7. Tabel Pra-Pendaftaran Online
CREATE TABLE PENDAFTARAN_ONLINE (
    id_daftar INT AUTO_INCREMENT PRIMARY KEY,
    tanggal_daftar DATE NOT NULL,
    nama_calon_murid VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat_murid TEXT NOT NULL,
    nama_orang_tua VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    status_verifikasi ENUM('Menunggu', 'Diterima', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    id_murid INT NULL,
    CONSTRAINT fk_daftar_murid
        FOREIGN KEY (id_murid) REFERENCES MURID(id_murid)
        ON UPDATE CASCADE ON DELETE SET NULL
);

-- 8. Tabel Pengaturan Profil Web Publik
CREATE TABLE PENGATURAN_WEB (
    id_pengaturan INT PRIMARY KEY,
    nama_bimbel VARCHAR(100) NOT NULL,
    profil_singkat TEXT NOT NULL,
    no_whatsapp VARCHAR(20) NOT NULL,
    jadwal_belajar VARCHAR(150) NOT NULL,
    lokasi_alamat TEXT NOT NULL,
    link_gmaps VARCHAR(255) NOT NULL,
    rincian_program TEXT NOT NULL,
    rincian_biaya TEXT NOT NULL
);

-- 9. Tabel Testimoni Orang Tua
CREATE TABLE TESTIMONI (
    id_testimoni INT AUTO_INCREMENT PRIMARY KEY,
    nama_orang_tua VARCHAR(100) NOT NULL,
    isi_testimoni TEXT NOT NULL,
    status_tampil ENUM('Tampil', 'Sembunyikan') NOT NULL DEFAULT 'Tampil',
    tanggal_dibuat DATE NOT NULL
);


-- ================================================================================
-- DATA AWAL (Password default semua akun contoh: password123)
INSERT INTO USERS (id_user, username, password, role) VALUES
(1, 'admin', '$2y$12$OI84aGfjM8Hlp3/yPaztcO3urXYT0xC5bac3DthawEhmzk997dQwu', 'admin'),
(2, 'ortu_lisa', '$2y$12$OI84aGfjM8Hlp3/yPaztcO3urXYT0xC5bac3DthawEhmzk997dQwu', 'orang_tua'),
(3, 'ortu_trirubi', '$2y$12$OI84aGfjM8Hlp3/yPaztcO3urXYT0xC5bac3DthawEhmzk997dQwu', 'orang_tua');

INSERT INTO ORANG_TUA (id_orang_tua, id_user, nama_orang_tua, no_telepon) VALUES
(1, 2, 'Lisa', '081234567890'),
(2, 3, 'Tri Rubi Yati', '081234567891'),
(3, NULL, 'Dewi Lestari', '081234567895');

INSERT INTO MURID (id_murid, id_orang_tua, nama_murid, tanggal_lahir, alamat_murid) VALUES
(1, 1, 'Arzan', '2019-03-13', 'Gg. Banjar 5'),
(2, 2, 'Aqila Sabrina', '2019-05-30', 'Jl. Poros Dayung No.100'),
(3, 3, 'Fajar Ramadhan', '2018-09-15', 'Jl. Kenanga No.21');

INSERT INTO JURNAL_PEMBELAJARAN (id_murid, tanggal, jilid, halaman, catatan_pengajar) VALUES
(1, '2026-11-24', 'Jilid 3', 14, 'Lancar membaca suku kata terbuka.'),
(2, '2026-11-24', 'Jilid 5', 22, 'Sudah mulai membaca kalimat panjang dengan baik.');

INSERT INTO KEHADIRAN (id_murid, tanggal_pertemuan, status_kehadiran) VALUES
(1, '2026-11-24', 'Hadir'),
(2, '2026-11-24', 'Hadir'),
(3, '2026-11-24', 'Tidak Hadir');

INSERT INTO PEMBAYARAN (id_murid, no_kuitansi, tanggal, jenis_pembayaran, jumlah, status_pembayaran) VALUES
(1, 'INV-20261101-001', '2026-11-01', 'Bulanan', 100000.00, 'Lunas'),
(2, 'INV-20261102-002', '2026-11-02', 'Bulanan', 100000.00, 'Lunas');

INSERT INTO PENDAFTARAN_ONLINE (tanggal_daftar, nama_calon_murid, tanggal_lahir, alamat_murid, nama_orang_tua, no_telepon, status_verifikasi, id_murid) VALUES
('2026-11-25', 'Bima Sakti', '2019-08-10', 'Jl. Melati No. 12', 'Hendra Wijaya', '081299887766', 'Menunggu', NULL);

INSERT INTO PENGATURAN_WEB VALUES (
    1,
    'Nusa Les Calistung',
    'Bimbingan belajar membaca, menulis, berhitung (calistung), dan mengaji yang telah berpengalaman lebih dari 12 tahun di Sangatta Selatan.',
    '6281234567890',
    'Selasa, Rabu, dan Kamis | Pukul 15.00 - 17.00 WITA',
    'Sangatta Selatan, Kutai Timur',
    'https://maps.google.com',
    'Calistung (Buku Membaca Edisi 1-4 & Buku Menulis Edisi 1-2) serta Bimbingan Mengaji',
    'Biaya Pendaftaran: Rp 150.000 | Iuran Bulanan: Rp 100.000 | Perlengkapan Buku & Alat Tulis: Rp 50.000'
);

INSERT INTO TESTIMONI (nama_orang_tua, isi_testimoni, status_tampil, tanggal_dibuat) VALUES
('Ibu Lisa', 'Alhamdulillah anak saya sekarang sudah lancar membaca sebelum masuk SD.', 'Tampil', '2026-11-20');


-- ================================================================================
-- DCL: Akun khusus aplikasi (Non-Root, prinsip hak akses minimum)
CREATE USER IF NOT EXISTS 'nusa_app'@'localhost' IDENTIFIED BY 'NusaCalistung#2026';
CREATE USER IF NOT EXISTS 'nusa_app'@'127.0.0.1' IDENTIFIED BY 'NusaCalistung#2026';

GRANT SELECT, INSERT, UPDATE, DELETE ON NusaLesCalistung_db.* TO 'nusa_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON NusaLesCalistung_db.* TO 'nusa_app'@'127.0.0.1';

FLUSH PRIVILEGES;
