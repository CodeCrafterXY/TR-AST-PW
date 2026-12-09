-- Jalankan SEKALI di database `kantin` yang sudah ada (tanpa menghapus data).
-- Menambah pilihan ambil sendiri / diantar ke kelas pada tabel orders.
USE kantin;
ALTER TABLE orders
  ADD COLUMN metode ENUM('ambil','antar') NOT NULL DEFAULT 'ambil' AFTER status,
  ADD COLUMN kelas VARCHAR(50) NULL AFTER metode;
