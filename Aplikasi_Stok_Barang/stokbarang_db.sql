CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'owner') NOT NULL
);

-- Tambahkan data pengguna
INSERT INTO users (username, password, role)
VALUES
('admin', MD5('1234'), 'admin'),
('owner', MD5('123'), 'owner');


-- Code database yang baru --
CREATE TABLE barang (
    kode_barang VARCHAR(50) PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL, 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Insert data ke tabel barang_masuk
INSERT INTO barang (kode_barang, nama_barang)
VALUES
('CM025', 'Celana SD Merah 25'),
('CM026', 'Celana SD Merah 26'),
('CM027', 'Celana SD Merah 27'),
('CM028', 'Celana SD Merah 28'),
('CB025', 'Celana SMP Biru 25'),
('CB026', 'Celana SMP Biru 26'),
('CA025', 'Celana SMA Abu 25'),
('CA026', 'Celana SMA Abu 26'),
('PD04', 'Kemeja Putih Pendek 4'),
('PD05', 'Kemeja Putih Pendek 5'),
('PD06', 'Kemeja Putih Pendek 6'),
('PD07', 'Kemeja Putih Pendek 7'),
('PJ04', 'Kemeja Putih Panjang 4'),
('PJ05', 'Kemeja Putih Panjang 5'),
('PJ06', 'Kemeja Putih Panjang 6'),
('PJ07', 'Kemeja Putih Panjang 7'),
('BDP', 'Batik SD Panjang'),
('BDJ', 'Batik SD Pendek'),
('MDM', 'Muslim SD Merah'),
('MDH', 'Muslim SD Hitam');

-- Code database yang baru --
CREATE TABLE daftar_stok (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    stok_awal INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_barang FOREIGN KEY (kode_barang) 
        REFERENCES barang(kode_barang)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Code database untuk history
CREATE TABLE stok_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL,
    jumlah_tambah INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_history FOREIGN KEY (kode_barang)
        REFERENCES daftar_stok(kode_barang)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Database supplier 
CREATE TABLE supplier (
    id_supplier INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO supplier (supplier_id, nama_supplier)
VALUES
('1','6 Saudara'),
('2','Buk Aji Ujang'),
('3', 'Buk Eli');


-- TABEL BARANG MASUK
CREATE TABLE barang_masuk (
    id_masuk INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL,
    supplier_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES supplier(id_supplier)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Database untuk history barang_masuk
CREATE TABLE bmasuk_history (
    id_history INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL,
    jumlah_tambah INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--Untuk Management Barang Keluar
CREATE TABLE barang_keluar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) NOT NULL,  -- Tanpa UNIQUE Agar Bisa Duplikat Entry Data 
    nama_barang VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Database history barang keluar
CREATE TABLE bkeluar_history (
    id_history INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    jumlah_tambah INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(15) NOT NULL,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Masukkan untuk mengantur Data Agar Berutan
SET @count = 0;
UPDATE daftar_stok SET id = @count := @count + 1;
ALTER TABLE daftar_stok AUTO_INCREMENT = 1;