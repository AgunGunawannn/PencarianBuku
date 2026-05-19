CREATE DATABASE db_pencarian_buku;

USE db_pencarian_buku;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100),
    deskripsi TEXT
);

CREATE TABLE buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255),
    penulis VARCHAR(150),
    penerbit VARCHAR(150),
    tahun_terbit YEAR,
    stok INT,
    cover VARCHAR(255),
    deskripsi TEXT,
    id_kategori INT
);

CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255),
    nama_admin VARCHAR(100),
    email VARCHAR(100)
);