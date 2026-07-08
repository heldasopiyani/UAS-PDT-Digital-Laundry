-- ==========================================
-- TABEL CABANG
-- ==========================================

CREATE TABLE cabang (
    id_cabang SERIAL PRIMARY KEY,
    nama_cabang VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telp VARCHAR(20)
);

-- ==========================================
-- TABEL PELANGGAN
-- ==========================================

CREATE TABLE pelanggan (
    id_pelanggan SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(20)
);

-- ==========================================
-- TABEL LAYANAN
-- ==========================================

CREATE TABLE layanan (
    id_layanan SERIAL PRIMARY KEY,
    nama_layanan VARCHAR(100),
    harga NUMERIC(10,2)
);

-- ==========================================
-- TABEL TRANSAKSI
-- ==========================================

CREATE TABLE transaksi (
    id_transaksi SERIAL PRIMARY KEY,
    id_pelanggan INT,
    id_cabang INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total NUMERIC(10,2),
    status VARCHAR(30),

    CONSTRAINT fk_pelanggan
        FOREIGN KEY(id_pelanggan)
        REFERENCES pelanggan(id_pelanggan),

    CONSTRAINT fk_cabang
        FOREIGN KEY(id_cabang)
        REFERENCES cabang(id_cabang)
);

-- ==========================================
-- TABEL DETAIL TRANSAKSI
-- ==========================================

CREATE TABLE detail_transaksi (
    id_detail SERIAL PRIMARY KEY,

    id_transaksi INT,

    id_layanan INT,

    berat NUMERIC(5,2),

    subtotal NUMERIC(10,2),

    CONSTRAINT fk_transaksi
        FOREIGN KEY(id_transaksi)
        REFERENCES transaksi(id_transaksi),

    CONSTRAINT fk_layanan
        FOREIGN KEY(id_layanan)
        REFERENCES layanan(id_layanan)
);

-- ==========================================
-- DATA CABANG
-- ==========================================

INSERT INTO cabang
(nama_cabang, alamat, no_telp)
VALUES
('Laundry Tasik',
'Jl. Cisinga',
'08123456789');

-- ==========================================
-- DATA LAYANAN
-- ==========================================

INSERT INTO layanan
(nama_layanan, harga)
VALUES
('Cuci Kering',7000),
('Cuci Setrika',10000),
('Express',15000);

-- ==========================================
-- DATA PELANGGAN
-- ==========================================

INSERT INTO pelanggan
(nama, alamat, no_hp)
VALUES
('Helda Sopi Yani',
'Tasikmalaya',
'081111111111');

-- ==========================================
-- DATA TRANSAKSI
-- ==========================================

INSERT INTO transaksi
(id_pelanggan,id_cabang,total,status)
VALUES
(1,1,45000,'Diproses');

-- ==========================================
-- DATA DETAIL TRANSAKSI
-- ==========================================

INSERT INTO detail_transaksi
(id_transaksi,id_layanan,berat,subtotal)
VALUES
(1,2,5,45000);