-- 2. Tabel Users (Admin, Gudang, Pengurus)
-- Termasuk kolom untuk fitur "Sedang Mengetik"
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    role ENUM('Admin', 'Gudang', 'Manajer') DEFAULT 'Admin',
    is_typing TINYINT(1) DEFAULT 0,
    typing_to INT DEFAULT 0,
    last_typing DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel Supplier (Petani/Vendor)
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    kontak_person VARCHAR(100),
    telepon VARCHAR(15),
    alamat TEXT,
    nama_bank VARCHAR(50),
    no_rekening VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Tabel Unit Dapur (Tujuan Pengiriman MBG)
CREATE TABLE IF NOT EXISTS unit_dapur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_dapur VARCHAR(100) NOT NULL,
    lokasi VARCHAR(255),
    penanggung_jawab VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Tabel Master Bahan Baku
CREATE TABLE IF NOT EXISTS bahan_baku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_bahan VARCHAR(100) NOT NULL,
    kategori ENUM('Karbohidrat', 'Protein', 'Sayuran', 'Bumbu', 'Lainnya', 'Buah Lokal', 'Buah Impor', 'Buah Tropis', 'Buah Beri', 'Buah Sitrus', 'Kue Kering', 'Kacang-Kacangan', 'Kerupuk-Rempeyek', 'Camilan Kering', 'Makanan Ringan') NOT NULL,
    tipe ENUM('bahan', 'buah', 'keringan') NOT NULL DEFAULT 'bahan',
    satuan ENUM('Kg', 'Liter', 'Butir', 'Ikat', 'Pcs', 'Lusin', 'Keranjang', 'Pak', 'Gram', 'Bungkus', 'Karung', 'Dus') NOT NULL,
    harga_estimasi DECIMAL(15,2) DEFAULT 0,
    stok_sekarang DECIMAL(10,2) DEFAULT 0,
    stok_minimal DECIMAL(10,2) DEFAULT 10,
    kondisi_simpan VARCHAR(50) NULL,
    estimasi_kadaluarsa VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6. Tabel Stok Masuk (Pembelian/Logistik)
CREATE TABLE IF NOT EXISTS stok_masuk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_bahan INT NOT NULL,
    id_supplier INT,
    jumlah DECIMAL(10,2) NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    total_bayar DECIMAL(15,2) NOT NULL,
    tgl_masuk TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_bahan) REFERENCES bahan_baku(id) ON DELETE CASCADE,
    FOREIGN KEY (id_supplier) REFERENCES suppliers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 7. Tabel Distribusi (Stok Keluar ke Dapur)
CREATE TABLE IF NOT EXISTS distribusi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_bahan INT NOT NULL,
    id_dapur INT NOT NULL,
    jumlah_keluar DECIMAL(10,2) NOT NULL,
    keterangan TEXT,
    tgl_distribusi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_bahan) REFERENCES bahan_baku(id) ON DELETE CASCADE,
    FOREIGN KEY (id_dapur) REFERENCES unit_dapur(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 8. Tabel Permintaan Pembelian Bahan Baku
CREATE TABLE IF NOT EXISTS permintaan_pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_bahan INT NOT NULL,
    id_supplier INT,
    jumlah DECIMAL(10,2) NOT NULL,
    harga_estimasi DECIMAL(15,2) DEFAULT 0,
    total_estimasi DECIMAL(15,2) DEFAULT 0,
    status ENUM('Pending', 'Disetujui', 'Dibeli', 'Ditolak') DEFAULT 'Pending',
    catatan TEXT,
    diajukan_oleh INT,
    disetujui_oleh INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_bahan) REFERENCES bahan_baku(id) ON DELETE CASCADE,
    FOREIGN KEY (id_supplier) REFERENCES suppliers(id) ON DELETE SET NULL,
    FOREIGN KEY (diajukan_oleh) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (disetujui_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 9. Tabel Pesan (Koordinasi Chat)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- DATA AWAL (DUMMY DATA) UNTUK TESTING
-- ==========================================================

-- Password adalah 'admin123' (hash bcrypt)
INSERT INTO users (username, password, nama_lengkap, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Koperasi', 'Admin');

INSERT INTO unit_dapur (nama_dapur, lokasi, penanggung_jawab) VALUES 
('Dapur Unit Pusat', 'Jl. Pendidikan No. 1', 'Bpk. Budi'),
('Dapur Unit Barat', 'Jl. Merdeka No. 45', 'Ibu Siti');

INSERT INTO suppliers (nama_supplier, kontak_person, telepon) VALUES 
('Kelompok Tani Sejahtera', 'Bpk. Joko', '08123456789'),
('Peternakan Ayam Jaya', 'Ibu Sri', '08776543210');

INSERT INTO bahan_baku (nama_bahan, kategori, satuan, harga_estimasi, stok_sekarang, stok_minimal, tipe) VALUES 
('Beras IR64', 'Karbohidrat', 'Kg', 14000, 500, 100, 'bahan'),
('Telur Ayam', 'Protein', 'Butir', 2000, 1000, 200, 'bahan'),
('Daging Ayam', 'Protein', 'Kg', 35000, 50, 20, 'bahan'),
('Wortel', 'Sayuran', 'Kg', 12000, 30, 10, 'bahan'),
('Apel Malang', 'Buah Lokal', 'Kg', 45000, 25, 5, 'buah'),
('Pisang Cavendish', 'Buah Tropis', 'Lusin', 35000, 15, 3, 'buah'),
('Jeruk Bali', 'Buah Sitrus', 'Pcs', 8000, 50, 10, 'buah');

-- ==========================================================
-- TABEL PESANANAN DARI DAPUR
-- ==========================================================

-- 1. Tabel Pesanan Header
CREATE TABLE IF NOT EXISTS pesanan_dapur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pesanan VARCHAR(20) UNIQUE NOT NULL,
    id_unit_dapur INT NOT NULL,
    supplier_name VARCHAR(100),
    supplier_phone VARCHAR(15),
    tanggal_pesanan DATE NOT NULL,
    status ENUM('Pending', 'Proses', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
    total_harga DECIMAL(15,2) DEFAULT 0,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_unit_dapur) REFERENCES unit_dapur(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 2. Tabel Detail Pesanan Items
CREATE TABLE IF NOT EXISTS pesanan_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    ingredient_id INT NULL, -- Reference ke bahan_baku
    keringan_id INT NULL, -- Reference ke keringan (jika ada)
    nama_item VARCHAR(100) NOT NULL,
    tipe_item ENUM('ingredient', 'keringan') NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    unit_price DECIMAL(15,2) NOT NULL,
    total_price DECIMAL(15,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan_dapur(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES bahan_baku(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. Tabel Keringan (Opsional - jika ada item non-bahan baku)
CREATE TABLE IF NOT EXISTS keringan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_keringan VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    satuan VARCHAR(20) NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    stok_tersedia DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;