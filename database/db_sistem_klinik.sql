-- ============================================================
-- DATABASE SISTEM INFORMASI KLINIK
-- Project : Project_SistemKlinik
-- Database: db_sistem_klinik
-- Keterangan:
-- File ini berisi struktur database + data awal/dummy.
-- Password user menggunakan password_hash PHP (password_verify).
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_sistem_klinik
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_sistem_klinik;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS rekam_medis;
DROP TABLE IF EXISTS resep_detail;
DROP TABLE IF EXISTS resep;
DROP TABLE IF EXISTS lab_detail;
DROP TABLE IF EXISTS lab_pemeriksaan;
DROP TABLE IF EXISTS pemeriksaan_gigi;
DROP TABLE IF EXISTS pemeriksaan_umum;
DROP TABLE IF EXISTS kunjungan;
DROP TABLE IF EXISTS dokter;
DROP TABLE IF EXISTS obat;
DROP TABLE IF EXISTS pasien;
DROP TABLE IF EXISTS poli;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- 1. USERS
-- ============================================================
CREATE TABLE users (
    id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM(
        'admin',
        'pendaftaran',
        'dokter',
        'perawat',
        'laboratorium',
        'apoteker',
        'rekam_medis'
    ) NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- 2. POLI
-- ============================================================
CREATE TABLE poli (
    id_poli INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_poli VARCHAR(100) NOT NULL UNIQUE,
    keterangan TEXT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;

-- ============================================================
-- 3. PASIEN
-- ============================================================
CREATE TABLE pasien (
    id_pasien INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_rm VARCHAR(20) NOT NULL UNIQUE,
    nik VARCHAR(20) NULL UNIQUE,
    nama_pasien VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(100) NULL,
    tanggal_lahir DATE NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    alamat TEXT NULL,
    no_hp VARCHAR(20) NULL,
    pekerjaan VARCHAR(100) NULL,
    status_perkawinan VARCHAR(30) NULL,
    nama_ibu VARCHAR(100) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nama_pasien (nama_pasien),
    INDEX idx_no_hp (no_hp)
) ENGINE=InnoDB;

-- ============================================================
-- 4. DOKTER
-- ============================================================
CREATE TABLE dokter (
    id_dokter INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_dokter VARCHAR(100) NOT NULL,
    no_sip VARCHAR(50) NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    no_hp VARCHAR(20) NULL,
    id_poli INT UNSIGNED NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    CONSTRAINT fk_dokter_poli
        FOREIGN KEY (id_poli)
        REFERENCES poli(id_poli)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    INDEX idx_dokter_poli (id_poli)
) ENGINE=InnoDB;

-- ============================================================
-- 5. KUNJUNGAN
-- ============================================================
CREATE TABLE kunjungan (
    id_kunjungan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pasien INT UNSIGNED NOT NULL,
    id_poli INT UNSIGNED NOT NULL,
    id_dokter INT UNSIGNED NULL,
    tanggal_kunjungan DATE NOT NULL,
    no_antrian INT UNSIGNED NULL,
    jenis_kunjungan VARCHAR(50) NOT NULL DEFAULT 'Rawat Jalan',
    keluhan_awal TEXT NULL,
    status ENUM(
        'Menunggu',
        'Dipanggil',
        'Diperiksa',
        'Selesai',
        'Batal'
    ) NOT NULL DEFAULT 'Menunggu',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_kunjungan_pasien
        FOREIGN KEY (id_pasien)
        REFERENCES pasien(id_pasien)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_kunjungan_poli
        FOREIGN KEY (id_poli)
        REFERENCES poli(id_poli)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_kunjungan_dokter
        FOREIGN KEY (id_dokter)
        REFERENCES dokter(id_dokter)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    INDEX idx_kunjungan_pasien (id_pasien),
    INDEX idx_kunjungan_poli (id_poli),
    INDEX idx_kunjungan_dokter (id_dokter),
    INDEX idx_kunjungan_tanggal (tanggal_kunjungan),
    INDEX idx_kunjungan_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- 6. PEMERIKSAAN UMUM
-- ============================================================
CREATE TABLE pemeriksaan_umum (
    id_pemeriksaan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kunjungan BIGINT UNSIGNED NOT NULL,
    id_dokter INT UNSIGNED NOT NULL,
    tekanan_darah VARCHAR(20) NULL,
    suhu DECIMAL(4,1) NULL,
    berat_badan DECIMAL(5,2) NULL,
    tinggi_badan DECIMAL(5,2) NULL,
    nadi INT UNSIGNED NULL,
    keluhan TEXT NULL,
    pemeriksaan_fisik TEXT NULL,
    diagnosis TEXT NULL,
    tindakan TEXT NULL,
    catatan TEXT NULL,
    tanggal_pemeriksaan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_umum_kunjungan
        FOREIGN KEY (id_kunjungan)
        REFERENCES kunjungan(id_kunjungan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_umum_dokter
        FOREIGN KEY (id_dokter)
        REFERENCES dokter(id_dokter)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    INDEX idx_umum_kunjungan (id_kunjungan),
    INDEX idx_umum_dokter (id_dokter)
) ENGINE=InnoDB;

-- ============================================================
-- 7. PEMERIKSAAN GIGI
-- ============================================================
CREATE TABLE pemeriksaan_gigi (
    id_pemeriksaan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kunjungan BIGINT UNSIGNED NOT NULL,
    id_dokter INT UNSIGNED NOT NULL,
    keluhan TEXT NULL,
    pemeriksaan_gigi TEXT NULL,
    diagnosis TEXT NULL,
    tindakan TEXT NULL,
    catatan TEXT NULL,
    tanggal_pemeriksaan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_gigi_kunjungan
        FOREIGN KEY (id_kunjungan)
        REFERENCES kunjungan(id_kunjungan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_gigi_dokter
        FOREIGN KEY (id_dokter)
        REFERENCES dokter(id_dokter)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    INDEX idx_gigi_kunjungan (id_kunjungan),
    INDEX idx_gigi_dokter (id_dokter)
) ENGINE=InnoDB;

-- ============================================================
-- 8. LAB PEMERIKSAAN
-- ============================================================
CREATE TABLE lab_pemeriksaan (
    id_lab BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kunjungan BIGINT UNSIGNED NOT NULL,
    id_dokter INT UNSIGNED NULL,
    tanggal_permintaan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    catatan TEXT NULL,
    status ENUM(
        'Menunggu',
        'Diproses',
        'Selesai',
        'Batal'
    ) NOT NULL DEFAULT 'Menunggu',
    CONSTRAINT fk_lab_kunjungan
        FOREIGN KEY (id_kunjungan)
        REFERENCES kunjungan(id_kunjungan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_lab_dokter
        FOREIGN KEY (id_dokter)
        REFERENCES dokter(id_dokter)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    INDEX idx_lab_kunjungan (id_kunjungan),
    INDEX idx_lab_dokter (id_dokter),
    INDEX idx_lab_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- 9. LAB DETAIL
-- ============================================================
CREATE TABLE lab_detail (
    id_detail BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_lab BIGINT UNSIGNED NOT NULL,
    nama_pemeriksaan VARCHAR(100) NOT NULL,
    hasil VARCHAR(100) NULL,
    satuan VARCHAR(50) NULL,
    nilai_normal VARCHAR(100) NULL,
    keterangan TEXT NULL,
    CONSTRAINT fk_lab_detail_lab
        FOREIGN KEY (id_lab)
        REFERENCES lab_pemeriksaan(id_lab)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    INDEX idx_lab_detail_lab (id_lab)
) ENGINE=InnoDB;

-- ============================================================
-- 10. OBAT
-- ============================================================
CREATE TABLE obat (
    id_obat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_obat VARCHAR(30) NOT NULL UNIQUE,
    nama_obat VARCHAR(100) NOT NULL,
    satuan VARCHAR(30) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    tanggal_kadaluarsa DATE NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    INDEX idx_nama_obat (nama_obat),
    INDEX idx_stok_obat (stok)
) ENGINE=InnoDB;

-- ============================================================
-- 11. RESEP
-- ============================================================
CREATE TABLE resep (
    id_resep BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kunjungan BIGINT UNSIGNED NOT NULL,
    id_dokter INT UNSIGNED NOT NULL,
    tanggal_resep DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    catatan TEXT NULL,
    status ENUM(
        'Menunggu',
        'Diproses',
        'Selesai',
        'Batal'
    ) NOT NULL DEFAULT 'Menunggu',
    CONSTRAINT fk_resep_kunjungan
        FOREIGN KEY (id_kunjungan)
        REFERENCES kunjungan(id_kunjungan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_resep_dokter
        FOREIGN KEY (id_dokter)
        REFERENCES dokter(id_dokter)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    INDEX idx_resep_kunjungan (id_kunjungan),
    INDEX idx_resep_dokter (id_dokter),
    INDEX idx_resep_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- 12. RESEP DETAIL
-- ============================================================
CREATE TABLE resep_detail (
    id_detail BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_resep BIGINT UNSIGNED NOT NULL,
    id_obat INT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    aturan_pakai VARCHAR(255) NULL,
    keterangan TEXT NULL,
    CONSTRAINT fk_resep_detail_resep
        FOREIGN KEY (id_resep)
        REFERENCES resep(id_resep)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_resep_detail_obat
        FOREIGN KEY (id_obat)
        REFERENCES obat(id_obat)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    INDEX idx_resep_detail_resep (id_resep),
    INDEX idx_resep_detail_obat (id_obat)
) ENGINE=InnoDB;

-- ============================================================
-- 13. REKAM MEDIS
-- ============================================================
CREATE TABLE rekam_medis (
    id_rekam_medis BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pasien INT UNSIGNED NOT NULL,
    id_kunjungan BIGINT UNSIGNED NOT NULL,
    ringkasan TEXT NULL,
    catatan TEXT NULL,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rekam_pasien
        FOREIGN KEY (id_pasien)
        REFERENCES pasien(id_pasien)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_rekam_kunjungan
        FOREIGN KEY (id_kunjungan)
        REFERENCES kunjungan(id_kunjungan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    UNIQUE KEY uk_rekam_kunjungan (id_kunjungan),
    INDEX idx_rekam_pasien (id_pasien),
    INDEX idx_rekam_tanggal (tanggal)
) ENGINE=InnoDB;

-- ============================================================
-- DATA AWAL
-- ============================================================

-- ------------------------------------------------------------
-- USERS
-- ------------------------------------------------------------
INSERT INTO users (nama, username, password, role, status) VALUES
('Administrator Klinik', 'admin',
 '$2y$12$oGPn3UETMZaURi3LWKasreMkMGXce0.WUoZlu4LEmK0jNaowIcUK2',
 'admin', 'aktif'),

('Petugas Pendaftaran', 'pendaftaran',
 '$2y$12$XhO8BSGUEqjCxg1wbKC9tekuDFV4c3g9wDC7bAeQvKMcIdy7BWoT2',
 'pendaftaran', 'aktif'),

('Dr. Ahmad Fauzan', 'dokter',
 '$2y$12$o13r/Ygr9zUWzCL6IzNtkueHBUFX/bqP68VS09K4DZd7LP7pED6ly',
 'dokter', 'aktif'),

('Petugas Laboratorium', 'laboratorium',
 '$2y$12$EPVzFib2Tnec2FEXr0c58OMNTF9CKGV1Q.6pO8vu1ZlNRm8RoqElu',
 'laboratorium', 'aktif'),

('Petugas Apotek', 'apoteker',
 '$2y$12$0Ol0DbMwxPJ8pgqBLXnlquh2b8KFSl9B41eEcGaRvuIjGU8t24MSS',
 'apoteker', 'aktif'),

('Petugas Rekam Medis', 'rekammedis',
 '$2y$12$0H.oilwWBupl275npZ4fjOP7lfepcEiyzttlNDG3D1Jy6fXAXReke',
 'rekam_medis', 'aktif');

-- ------------------------------------------------------------
-- POLI
-- ------------------------------------------------------------
INSERT INTO poli (nama_poli, keterangan, status) VALUES
('Poli Umum', 'Pelayanan pemeriksaan kesehatan umum', 'aktif'),
('Poli Gigi', 'Pelayanan pemeriksaan dan tindakan gigi', 'aktif');

-- ------------------------------------------------------------
-- PASIEN
-- ------------------------------------------------------------
INSERT INTO pasien
(no_rm, nik, nama_pasien, tempat_lahir, tanggal_lahir, jenis_kelamin,
 alamat, no_hp, pekerjaan, status_perkawinan, nama_ibu)
VALUES
('RM001001', '3578010101900001', 'Andi Pratama', 'Surabaya',
 '1990-01-01', 'Laki-laki',
 'Jl. Mawar No. 10, Surabaya', '081234567801',
 'Karyawan Swasta', 'Menikah', 'Siti Aminah'),

('RM001002', '3578010202950002', 'Siti Rahma', 'Sidoarjo',
 '1995-02-02', 'Perempuan',
 'Jl. Melati No. 12, Sidoarjo', '081234567802',
 'Guru', 'Menikah', 'Nurhayati'),

('RM001003', '3578011507050003', 'Budi Santoso', 'Surabaya',
 '2005-07-15', 'Laki-laki',
 'Jl. Kenanga No. 5, Surabaya', '081234567803',
 'Pelajar', 'Belum Menikah', 'Rina Wati'),

('RM001004', '3578012008800004', 'Dewi Lestari', 'Gresik',
 '1980-08-20', 'Perempuan',
 'Jl. Anggrek No. 8, Gresik', '081234567804',
 'Ibu Rumah Tangga', 'Menikah', 'Sri Wahyuni'),

('RM001005', '3578011012980005', 'Rizky Maulana', 'Surabaya',
 '1998-12-10', 'Laki-laki',
 'Jl. Flamboyan No. 21, Surabaya', '081234567805',
 'Wiraswasta', 'Belum Menikah', 'Lilis Handayani');

-- ------------------------------------------------------------
-- DOKTER
-- ------------------------------------------------------------
INSERT INTO dokter
(nama_dokter, no_sip, jenis_kelamin, no_hp, id_poli, status)
VALUES
('Dr. Ahmad Fauzan', 'SIP-UMUM-001', 'Laki-laki', '081300000001', 1, 'aktif'),
('Dr. Rina Amelia', 'SIP-UMUM-002', 'Perempuan', '081300000002', 1, 'aktif'),
('drg. Sari Wulandari', 'SIP-GIGI-001', 'Perempuan', '081300000003', 2, 'aktif');

-- ------------------------------------------------------------
-- KUNJUNGAN
-- ------------------------------------------------------------
INSERT INTO kunjungan
(id_pasien, id_poli, id_dokter, tanggal_kunjungan, no_antrian,
 jenis_kunjungan, keluhan_awal, status)
VALUES
(1, 1, 1, '2026-12-10', 1, 'Rawat Jalan',
 'Demam dan sakit kepala sejak dua hari', 'Selesai'),

(2, 1, 2, '2026-12-10', 2, 'Rawat Jalan',
 'Batuk dan pilek', 'Selesai'),

(3, 2, 3, '2026-12-10', 1, 'Rawat Jalan',
 'Sakit gigi bagian kanan bawah', 'Selesai'),

(4, 1, 1, '2026-12-11', 1, 'Rawat Jalan',
 'Pusing dan badan terasa lemas', 'Selesai'),

(5, 1, 2, '2026-12-12', 1, 'Rawat Jalan',
 'Nyeri tenggorokan', 'Diperiksa'),

(1, 1, 1, '2026-12-13', 1, 'Rawat Jalan',
 'Kontrol setelah pemeriksaan sebelumnya', 'Menunggu');

-- ------------------------------------------------------------
-- PEMERIKSAAN UMUM
-- ------------------------------------------------------------
INSERT INTO pemeriksaan_umum
(id_kunjungan, id_dokter, tekanan_darah, suhu, berat_badan,
 tinggi_badan, nadi, keluhan, pemeriksaan_fisik, diagnosis,
 tindakan, catatan)
VALUES
(1, 1, '120/80', 38.2, 68.00, 170.00, 88,
 'Demam dan sakit kepala sejak dua hari',
 'Kesadaran baik, tenggorokan sedikit hiperemis',
 'Febris',
 'Istirahat cukup dan terapi simptomatik',
 'Kontrol apabila keluhan tidak membaik'),

(2, 2, '118/78', 37.4, 55.00, 158.00, 82,
 'Batuk dan pilek',
 'Hidung sedikit tersumbat, kondisi umum baik',
 'ISPA ringan',
 'Terapi simptomatik',
 'Perbanyak minum dan istirahat'),

(4, 1, '110/70', 36.8, 60.00, 160.00, 76,
 'Pusing dan badan terasa lemas',
 'Kesadaran baik, tidak ditemukan kelainan fisik bermakna',
 'Vertigo ringan',
 'Observasi dan terapi simptomatik',
 'Kontrol bila keluhan berlanjut');

-- ------------------------------------------------------------
-- PEMERIKSAAN GIGI
-- ------------------------------------------------------------
INSERT INTO pemeriksaan_gigi
(id_kunjungan, id_dokter, keluhan, pemeriksaan_gigi,
 diagnosis, tindakan, catatan)
VALUES
(3, 3,
 'Sakit gigi bagian kanan bawah',
 'Karies pada gigi molar kanan bawah',
 'Karies gigi',
 'Pembersihan area dan edukasi perawatan gigi',
 'Disarankan kontrol kembali untuk tindakan lanjutan');

-- ------------------------------------------------------------
-- LAB PEMERIKSAAN
-- ------------------------------------------------------------
INSERT INTO lab_pemeriksaan
(id_kunjungan, id_dokter, tanggal_permintaan, catatan, status)
VALUES
(1, 1, '2026-12-10 09:15:00',
 'Pemeriksaan darah rutin', 'Selesai'),

(4, 1, '2026-12-11 10:00:00',
 'Pemeriksaan gula darah', 'Selesai'),

(5, 2, '2026-12-12 09:30:00',
 'Pemeriksaan darah rutin', 'Diproses');

-- ------------------------------------------------------------
-- LAB DETAIL
-- ------------------------------------------------------------
INSERT INTO lab_detail
(id_lab, nama_pemeriksaan, hasil, satuan, nilai_normal, keterangan)
VALUES
(1, 'Hemoglobin', '14.2', 'g/dL', '13.0 - 17.0', 'Normal'),
(1, 'Leukosit', '8.200', '/uL', '4.000 - 10.000', 'Normal'),
(1, 'Trombosit', '280.000', '/uL', '150.000 - 450.000', 'Normal'),

(2, 'Gula Darah Sewaktu', '108', 'mg/dL', '< 200', 'Normal'),

(3, 'Hemoglobin', NULL, 'g/dL', '12.0 - 16.0', 'Menunggu hasil'),
(3, 'Leukosit', NULL, '/uL', '4.000 - 10.000', 'Menunggu hasil');

-- ------------------------------------------------------------
-- OBAT
-- ------------------------------------------------------------
INSERT INTO obat
(kode_obat, nama_obat, satuan, stok, harga, tanggal_kadaluarsa, status)
VALUES
('OBT001', 'Paracetamol 500 mg', 'Tablet', 150, 500.00, '2028-05-31', 'aktif'),
('OBT002', 'Amoxicillin 500 mg', 'Kapsul', 100, 1200.00, '2028-03-31', 'aktif'),
('OBT003', 'CTM 4 mg', 'Tablet', 120, 300.00, '2027-12-31', 'aktif'),
('OBT004', 'Vitamin B Complex', 'Tablet', 200, 700.00, '2028-06-30', 'aktif'),
('OBT005', 'Antasida', 'Tablet', 100, 400.00, '2027-11-30', 'aktif'),
('OBT006', 'Ibuprofen 400 mg', 'Tablet', 80, 900.00, '2028-01-31', 'aktif');

-- ------------------------------------------------------------
-- RESEP
-- ------------------------------------------------------------
INSERT INTO resep
(id_kunjungan, id_dokter, tanggal_resep, catatan, status)
VALUES
(1, 1, '2026-12-10 09:30:00',
 'Diminum sesuai aturan pakai', 'Selesai'),

(2, 2, '2026-12-10 10:15:00',
 'Istirahat dan perbanyak minum', 'Selesai'),

(4, 1, '2026-12-11 10:30:00',
 'Obat diminum setelah makan', 'Selesai');

-- ------------------------------------------------------------
-- RESEP DETAIL
-- ------------------------------------------------------------
INSERT INTO resep_detail
(id_resep, id_obat, jumlah, aturan_pakai, keterangan)
VALUES
(1, 1, 10, '3 x 1 tablet sehari', 'Sesudah makan'),
(1, 4, 10, '1 x 1 tablet sehari', 'Sesudah makan'),

(2, 1, 10, '3 x 1 tablet sehari', 'Sesudah makan'),
(2, 3, 10, '3 x 1 tablet sehari', 'Malam hari'),

(3, 1, 10, '3 x 1 tablet sehari', 'Sesudah makan'),
(3, 5, 10, '3 x 1 tablet sehari', 'Sebelum makan');

-- ------------------------------------------------------------
-- REKAM MEDIS
-- ------------------------------------------------------------
INSERT INTO rekam_medis
(id_pasien, id_kunjungan, ringkasan, catatan)
VALUES
(1, 1,
 'Pasien mengalami demam dan sakit kepala. Pemeriksaan fisik dalam kondisi umum baik.',
 'Diberikan terapi simptomatik dan edukasi.'),

(2, 2,
 'Pasien datang dengan keluhan batuk dan pilek. Diagnosis ISPA ringan.',
 'Dianjurkan istirahat dan memperbanyak konsumsi cairan.'),

(3, 3,
 'Pasien mengalami keluhan sakit gigi kanan bawah. Ditemukan karies gigi.',
 'Disarankan kontrol kembali untuk tindakan lanjutan.'),

(4, 4,
 'Pasien mengalami pusing dan badan terasa lemas. Kondisi umum baik.',
 'Observasi dan terapi simptomatik.');

-- ============================================================
-- SELESAI
-- ============================================================
