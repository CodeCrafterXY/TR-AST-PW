CREATE DATABASE IF NOT EXISTS kantin CHARACTER SET utf8mb4;
USE kantin;
DROP TABLE IF EXISTS order_items, orders, menus, categories, users;
CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
 email VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
 role ENUM('admin','user') NOT NULL DEFAULT 'user');
CREATE TABLE categories(
 id INT AUTO_INCREMENT PRIMARY KEY, nama_kategori VARCHAR(50) NOT NULL);
CREATE TABLE menus(
 id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NOT NULL,
 nama VARCHAR(100) NOT NULL, deskripsi TEXT, harga INT NOT NULL,
 stok INT NOT NULL DEFAULT 0, tersedia TINYINT(1) NOT NULL DEFAULT 1,
 FOREIGN KEY(category_id) REFERENCES categories(id));
CREATE TABLE orders(
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL,
 tanggal DATETIME DEFAULT CURRENT_TIMESTAMP, total INT NOT NULL, catatan VARCHAR(255),
 status ENUM('menunggu','diproses','siap','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
 metode ENUM('ambil','antar') NOT NULL DEFAULT 'ambil', kelas VARCHAR(50) NULL,
 FOREIGN KEY(user_id) REFERENCES users(id));
CREATE TABLE order_items(
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, menu_id INT NOT NULL,
 jumlah INT NOT NULL, harga_satuan INT NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY(menu_id) REFERENCES menus(id));
-- password kedua akun: "password"
INSERT INTO users(nama,email,password,role) VALUES
('Admin Kantin','admin@kantin.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Budi User','user@kantin.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','user');
INSERT INTO categories(nama_kategori) VALUES('Makanan Berat'),('Minuman'),('Camilan');
INSERT INTO menus(category_id,nama,deskripsi,harga,stok) VALUES
(1,'Nasi Goreng','Nasi goreng telur',15000,20),(1,'Mie Ayam','Mie ayam bakso',13000,20),
(2,'Es Teh','Es teh manis',4000,50),(2,'Jus Jeruk','Jeruk segar',8000,30),
(3,'Gorengan','Isi 3 pcs',5000,40);
