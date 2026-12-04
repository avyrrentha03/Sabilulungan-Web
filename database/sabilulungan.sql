CREATE DATABASE IF NOT EXISTS sabilulungan CHARACTER SET utf8mb4; USE sabilulungan;
CREATE TABLE pengguna(id_pengguna INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(100),username VARCHAR(50) UNIQUE,password VARCHAR(255),role ENUM('pengelola','pembeli','pengrajin'),status_akun ENUM('aktif','nonaktif','belum_verifikasi') DEFAULT 'aktif',alamat TEXT,no_telepon VARCHAR(20),keahlian VARCHAR(100));
CREATE TABLE katalog(id_katalog INT AUTO_INCREMENT PRIMARY KEY,nama_motif VARCHAR(100),deskripsi TEXT,ukuran VARCHAR(50),harga INT,gambar VARCHAR(255));
CREATE TABLE pesanan(id_pesanan INT AUTO_INCREMENT PRIMARY KEY,id_pembeli INT,id_katalog INT NULL,tgl_pesanan DATETIME DEFAULT CURRENT_TIMESTAMP,jenis_pesanan ENUM('katalog','custom'),jumlah INT,total_harga INT DEFAULT 0,status_pesanan ENUM('Menunggu Konfirmasi','Desain','Produksi','Selesai','Dibatalkan') DEFAULT 'Menunggu Konfirmasi',alamat_pengiriman TEXT,catatan TEXT,FOREIGN KEY(id_pembeli) REFERENCES pengguna(id_pengguna),FOREIGN KEY(id_katalog) REFERENCES katalog(id_katalog));
CREATE TABLE desain(id_desain INT AUTO_INCREMENT PRIMARY KEY,id_pesanan INT NULL,id_pembeli INT,id_pengelola INT NULL,nama_file VARCHAR(255) NULL,tgl_unggah DATETIME NULL,keterangan TEXT,deskripsi_motif TEXT,warna VARCHAR(100),ukuran VARCHAR(50),gambar_referensi VARCHAR(255),status_desain VARCHAR(30) DEFAULT 'Menunggu Review',FOREIGN KEY(id_pesanan) REFERENCES pesanan(id_pesanan),FOREIGN KEY(id_pembeli) REFERENCES pengguna(id_pengguna));
CREATE TABLE revisi_desain(id_revisi INT AUTO_INCREMENT PRIMARY KEY,id_desain INT,tgl_revisi DATETIME DEFAULT CURRENT_TIMESTAMP,catatan_revisi TEXT,FOREIGN KEY(id_desain) REFERENCES desain(id_desain));
CREATE TABLE status_produksi(id_produksi INT AUTO_INCREMENT PRIMARY KEY,id_pesanan INT,id_pengrajin INT,tahap_produksi VARCHAR(30),tgl_update DATETIME DEFAULT CURRENT_TIMESTAMP,keterangan TEXT,FOREIGN KEY(id_pesanan) REFERENCES pesanan(id_pesanan),FOREIGN KEY(id_pengrajin) REFERENCES pengguna(id_pengguna));
CREATE TABLE laporan_pesanan(id_laporan INT AUTO_INCREMENT PRIMARY KEY,periode VARCHAR(40),tgl_cetak DATETIME DEFAULT CURRENT_TIMESTAMP);
-- Semua akun demo: password = "password"
INSERT INTO pengguna(nama,username,password,role,status_akun,alamat,no_telepon,keahlian) VALUES
('Pengelola Sabilulungan','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pengelola','aktif',NULL,NULL,NULL),
('Budi Pembeli','pembeli1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pembeli','aktif','Jl. Contoh No. 1, Tasikmalaya','081234567890',NULL),
('Siti Pengrajin','pengrajin1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pengrajin','aktif',NULL,NULL,'Penenun sutra'),
('Akun Nonaktif','nonaktif1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pembeli','nonaktif',NULL,NULL,NULL);
INSERT INTO katalog(nama_motif,deskripsi,ukuran,harga) VALUES
('Parang Sutra','Motif parang klasik pada benang sutra halus.','200 x 110 cm',850000),
('Mega Mendung','Motif awan bergradasi dengan pewarna alami.','200 x 110 cm',920000),
('Kawung Emas','Motif kawung dengan aksen benang emas.','200 x 110 cm',1250000),
('Lereng Pesisir','Garis diagonal bernuansa laut.','180 x 100 cm',780000),
('Tumpal Priangan','Pola segitiga khas tepian kain.','150 x 50 cm',350000),
('Selendang Polos Sutra','Selendang sutra polos pilihan warna.','180 x 60 cm',275000);
