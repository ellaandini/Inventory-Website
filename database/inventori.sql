CREATE DATABASE inventori_perusahaan;
USE inventori_perusahaan;

-- TABEL BARANG
CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100),
    spesifikasi TEXT
);

-- TABEL PEGAWAI
CREATE TABLE pegawai (
    id_pegawai INT AUTO_INCREMENT PRIMARY KEY,
    nama_pegawai VARCHAR(100),
    divisi VARCHAR(50),
    departemen VARCHAR(50)
);

-- TABEL DISTRIBUSI
CREATE TABLE distribusi (
    id_distribusi INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT,
    id_pegawai INT,
    tanggal_distribusi DATE,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang),
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai)
);
