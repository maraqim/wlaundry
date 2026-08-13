-- =============================================
-- DATABASE: WLaundry
-- Dibuat berdasarkan Class Diagram jurnal APSI
-- =============================================

CREATE DATABASE IF NOT EXISTS wlaundry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wlaundry;

-- ---------------------------------------------
-- Tabel: data_admin
-- ---------------------------------------------
CREATE TABLE data_admin (
    id_admin     INT PRIMARY KEY AUTO_INCREMENT,
    nama_admin   VARCHAR(100) NOT NULL,
    username     VARCHAR(50)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    role         ENUM('admin','pemilik') DEFAULT 'admin',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------
-- Tabel: data_pelanggan
-- ---------------------------------------------
CREATE TABLE data_pelanggan (
    id_pelanggan    INT PRIMARY KEY AUTO_INCREMENT,
    nama_pelanggan  VARCHAR(100) NOT NULL,
    alamat          TEXT,
    no_telp         VARCHAR(20),
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------
-- Tabel: data_transaksi
-- ---------------------------------------------
CREATE TABLE data_transaksi (
    id_transaksi    INT PRIMARY KEY AUTO_INCREMENT,
    kode_transaksi  VARCHAR(20) NOT NULL UNIQUE,
    id_pelanggan    INT NOT NULL,
    tgl_masuk       DATE NOT NULL,
    tgl_ambil       DATE,
    total_harga     DECIMAL(10,2) DEFAULT 0,
    status          ENUM('antri','diproses','selesai','diambil') DEFAULT 'antri',
    id_admin        INT NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES data_pelanggan(id_pelanggan),
    FOREIGN KEY (id_admin) REFERENCES data_admin(id_admin)
);

-- ---------------------------------------------
-- Tabel: detail_laundry
-- ---------------------------------------------
CREATE TABLE detail_laundry (
    id_detail       INT PRIMARY KEY AUTO_INCREMENT,
    id_transaksi    INT NOT NULL,
    jenis_laundry   VARCHAR(100) NOT NULL,  -- contoh: reguler, express, dry clean
    berat           DECIMAL(5,2) NOT NULL,  -- dalam kg
    harga_per_kg    DECIMAL(10,2) NOT NULL,
    subtotal        DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES data_transaksi(id_transaksi) ON DELETE CASCADE
);

-- ---------------------------------------------
-- Tabel: penempatan_rak
-- ---------------------------------------------
CREATE TABLE penempatan_rak (
    id_rak          INT PRIMARY KEY AUTO_INCREMENT,
    id_transaksi    INT NOT NULL UNIQUE,
    nomor_rak       VARCHAR(10) NOT NULL,
    keterangan      VARCHAR(100),
    FOREIGN KEY (id_transaksi) REFERENCES data_transaksi(id_transaksi)
);

-- ---------------------------------------------
-- Tabel: laporan
-- ---------------------------------------------
CREATE TABLE laporan (
    id_laporan      INT PRIMARY KEY AUTO_INCREMENT,
    periode_bulan   INT NOT NULL,       -- 1-12
    periode_tahun   INT NOT NULL,
    total_transaksi INT DEFAULT 0,
    total_pendapatan DECIMAL(12,2) DEFAULT 0,
    dibuat_oleh     INT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dibuat_oleh) REFERENCES data_admin(id_admin)
);

-- ---------------------------------------------
-- Data awal: akun admin & pemilik
-- Password: admin123 (di-hash dengan password_hash PHP)
-- ---------------------------------------------
INSERT INTO data_admin (nama_admin, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Pemilik WLaundry', 'pemilik', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pemilik');

-- Data pelanggan contoh
INSERT INTO data_pelanggan (nama_pelanggan, alamat, no_telp) VALUES
('Budi Santoso', 'Jl. Merdeka No. 10, Jakarta', '081234567890'),
('Siti Rahayu', 'Jl. Sudirman No. 5, Jakarta', '082345678901'),
('Ahmad Fauzi', 'Jl. Gatot Subroto No. 3, Jakarta', '083456789012');

-- Data transaksi contoh
INSERT INTO data_transaksi (kode_transaksi, id_pelanggan, tgl_masuk, total_harga, status, id_admin) VALUES
('TRX-20240001', 1, CURDATE(), 35000, 'diproses', 1),
('TRX-20240002', 2, CURDATE(), 52000, 'antri', 1),
('TRX-20240003', 3, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 28000, 'selesai', 1);

INSERT INTO detail_laundry (id_transaksi, jenis_laundry, berat, harga_per_kg, subtotal) VALUES
(1, 'Reguler', 3.5, 7000, 24500),
(1, 'Express', 1.0, 10500, 10500),
(2, 'Reguler', 5.0, 7000, 35000),
(2, 'Dry Clean', 1.0, 17000, 17000),
(3, 'Reguler', 4.0, 7000, 28000);
