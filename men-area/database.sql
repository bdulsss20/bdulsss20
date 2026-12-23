-- ============================================================
-- Database untuk aplikasi Men Area (toko pakaian pria)
--
-- File ini TIDAK membuat database. Buat dulu database kosong
-- (misalnya bernama `men_area`), lalu import file ini ke database
-- tersebut:
--   phpMyAdmin : pilih database tujuan -> tab Import -> pilih file ini
--   Terminal   : mysql -u root men_area < database.sql
--
-- PERHATIAN: file ini menghapus lalu membuat ulang tabel-tabel
-- aplikasi (data lama di tabel tersebut akan hilang).
-- ============================================================

SET NAMES utf8mb4;

DROP TABLE IF EXISTS pesanan_item;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk_gambar;
DROP TABLE IF EXISTS produk_ukuran;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- ---------- Pengguna (pelanggan & admin) ----------
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telepon VARCHAR(30) NOT NULL DEFAULT '',
  alamat TEXT NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('pelanggan','admin') NOT NULL DEFAULT 'pelanggan',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ---------- Kategori produk ----------
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- ---------- Produk ----------
CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  deskripsi TEXT NOT NULL,
  harga INT NOT NULL DEFAULT 0,
  harga_coret INT NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  gambar VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_produk_kategori (kategori_id),
  CONSTRAINT fk_produk_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------- Stok per ukuran ----------
CREATE TABLE produk_ukuran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produk_id INT NOT NULL,
  ukuran VARCHAR(20) NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  UNIQUE KEY uq_produk_ukuran (produk_id, ukuran),
  CONSTRAINT fk_ukuran_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Galeri foto produk (foto tambahan & panduan ukuran) ----------
CREATE TABLE produk_gambar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produk_id INT NOT NULL,
  file VARCHAR(255) NOT NULL,
  keterangan VARCHAR(50) NOT NULL DEFAULT 'Foto',
  KEY idx_gambar_produk (produk_id),
  CONSTRAINT fk_gambar_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Pesanan ----------
CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kode VARCHAR(30) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(30) NOT NULL,
  alamat TEXT NOT NULL,
  metode VARCHAR(20) NOT NULL,
  total INT NOT NULL DEFAULT 0,
  status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pesanan_kode (kode),
  KEY idx_pesanan_user (user_id),
  KEY idx_pesanan_status (status),
  CONSTRAINT fk_pesanan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Item pesanan (menyimpan salinan nama & harga saat dipesan) ----------
CREATE TABLE pesanan_item (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  produk_id INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  harga INT NOT NULL,
  qty INT NOT NULL,
  ukuran VARCHAR(20) NOT NULL,
  KEY idx_item_pesanan (pesanan_id),
  CONSTRAINT fk_item_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- DATA AWAL
-- ============================================================

-- Akun demo:
--   Admin     : admin@menarea.id     / admin123
--   Pelanggan : pelanggan@menarea.id / pelanggan123
-- Segera ganti password admin setelah login pertama.
INSERT INTO users (id, nama, email, telepon, alamat, password, role) VALUES
(1, 'Admin Men Area', 'admin@menarea.id', '6282120802009', 'Jl. Pemda, Pangkalan Kerinci Kota, Kec. Pangkalan Kerinci, Kabupaten Pelalawan, Riau 28300', '$2y$10$sx9FBjzpYLFg0EUuI2aW7OVHQJgJkiQRppsZA133bPRacl07QCTiG', 'admin'),
(2, 'Pelanggan Demo', 'pelanggan@menarea.id', '081234567890', 'Jl. Contoh No. 1, Pangkalan Kerinci, Pelalawan, Riau', '$2y$10$Ub7C5h0EpdH85qO0zZQjFupl.fJutwwf0Ncd6d74GFrCwBACQ4Yje', 'pelanggan');

INSERT INTO kategori (id, nama) VALUES
(1, 'Kaos'),
(2, 'Kemeja'),
(3, 'Celana'),
(4, 'Hoodie & Jaket'),
(5, 'Topi'),
(6, 'Tas'),
(7, 'Aksesoris');

INSERT INTO produk (id, kategori_id, nama, deskripsi, harga, harga_coret, stok, gambar) VALUES
(1, 1, 'Kaos Confidence',
 'Kaos lengan pendek bahan cotton combed 24s dengan sablon grafis alien "Confidence" di bagian depan dan belakang. Potongan reguler fit, bahan adem dan nyaman dipakai untuk cuaca Riau. Warna: Hitam.',
 89000, 119000, 28, 'CONFIDENCE DEPAN.jpg'),
(2, 1, 'Kaos Intuisi',
 'Kaos lengan pendek bahan cotton combed 24s dengan sablon tipografi "Intuisi - Song of Ice and Flames" di bagian depan dan belakang. Potongan reguler fit. Warna: Hitam.',
 85000, 110000, 29, 'KAOS INTUISE DEPAN.jpg'),
(3, 1, 'Kaos Oversize',
 'Kaos oversize bahan cotton combed 24s dengan sablon grafis bowling "Intuisi". Potongan longgar (oversize fit) yang sedang tren, cocok untuk gaya streetwear kasual. Warna: Hitam.',
 95000, 125000, 23, 'KAOS OVERSIZE.jpg'),
(4, 3, 'Celana Pendek Dongker',
 'Celana pendek cargo bahan ripstop warna dongker (navy). Pinggang karet dengan tali serut, dilengkapi saku samping berbutton. Nyaman untuk aktivitas santai sehari-hari.',
 79000, 99000, 22, 'CELPEN DONGKER.jpg'),
(5, 3, 'Celana Pendek Tentara',
 'Celana pendek motif tentara (camouflage) bahan ripstop. Pinggang karet dengan tali serut dan saku samping. Warna: motif tentara.',
 79000, 99000, 18, 'CELPEN TENTARA.jpg'),
(6, 4, 'Hoodie Hitam',
 'Hoodie zipper (full zip) warna hitam dengan sablon "Frcts" di bagian dada. Bahan fleece tebal dan hangat, dilengkapi kantong kanguru. Cocok untuk gaya streetwear.',
 165000, 199000, 16, 'HOODIE HITAM DEPAN.jpg'),
(7, 4, 'Hoodie Putih',
 'Hoodie zipper (full zip) warna putih dengan sablon "troublemaker" di bagian dada. Bahan fleece, dilengkapi kantong kanguru. Cocok untuk gaya streetwear.',
 165000, 199000, 16, 'HOODIE PUTIH DEPAN.jpg'),
(8, 6, 'Tas Sling Bag Hitam',
 'Tas sling bag warna hitam berbahan kulit sintetis dengan bordir "Limited Gluk". Tali panjang dapat disetel, muat ponsel, dompet, dan barang-barang kecil.',
 89000, 120000, 8, 'TAS 1.jpg'),
(9, 6, 'Tas Duffel Mini',
 'Tas duffel/barrel kecil warna hitam berbahan kanvas tebal dengan bordir "Middlchick". Dilengkapi tali selempang yang dapat dilepas, bisa dipakai sebagai tas pinggang atau tas selempang.',
 109000, 139000, 6, 'TAS 2.jpg');

INSERT INTO produk_ukuran (produk_id, ukuran, stok) VALUES
(1, 'S', 5), (1, 'M', 8), (1, 'L', 8), (1, 'XL', 5), (1, 'XXL', 2),
(2, 'S', 4), (2, 'M', 8), (2, 'L', 8), (2, 'XL', 6), (2, 'XXL', 3),
(3, 'M', 6), (3, 'L', 8), (3, 'XL', 6), (3, 'XXL', 3),
(4, '28', 4), (4, '30', 6), (4, '32', 6), (4, '34', 4), (4, '36', 2),
(5, '28', 3), (5, '30', 5), (5, '32', 5), (5, '34', 3), (5, '36', 2),
(6, 'M', 4), (6, 'L', 6), (6, 'XL', 4), (6, 'XXL', 2),
(7, 'M', 4), (7, 'L', 6), (7, 'XL', 4), (7, 'XXL', 2),
(8, 'All Size', 8),
(9, 'All Size', 6);

INSERT INTO produk_gambar (produk_id, file, keterangan) VALUES
(1, 'CONFIDENCE BELAKANG.jpg', 'Foto'),
(1, 'Ukuran-kaos-laki-laki-standar-Internasional.png', 'Ukuran'),
(2, 'KAOS INTUISIE BELAKANG.jpg', 'Foto'),
(2, 'Ukuran-kaos-laki-laki-standar-Internasional.png', 'Ukuran'),
(3, 'Ukuran-kaos-laki-laki-standar-Internasional.png', 'Ukuran'),
(6, 'HOODIE HITAM BELAKANG.jpg', 'Foto'),
(7, 'HOODIE PUTIH BELAKANG.jpg', 'Foto'),
(9, 'TAS 2 SAMPING.jpg', 'Foto');
