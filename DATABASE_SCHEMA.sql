-- =====================================================
-- DATABASE SCHEMA - UAS DATA PRODUK UMKM
-- =====================================================
-- Database: db_uas_nim
-- Laravel Version: 12
-- Created: 2026
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS db_uas_nim;
USE db_uas_nim;

-- =====================================================
-- TABEL: users
-- Deskripsi: Menyimpan data user admin
-- =====================================================
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data: Admin User
INSERT INTO `users` (`name`, `email`, `password`, `created_at`, `updated_at`) 
VALUES 
('Administrator', 'admin@umkm.com', '$2y$12$vuMcGm8VeMEtXeX1rddwLeMGmR2zdIGzZ1Mpf5BJp3RQsZn3SE5yW', NOW(), NOW());
-- Password: admin123 (hashed dengan bcrypt)

-- =====================================================
-- TABEL: products
-- Deskripsi: Menyimpan data produk UMKM
-- =====================================================
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_produk` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_produk` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_id_produk_unique` (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data: Contoh Produk
INSERT INTO `products` (`id_produk`, `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `created_at`, `updated_at`) 
VALUES 
('PRD0001', 'products/default.jpg', 'Keripik Pisang Premium', 'Makanan', 25000.00, 
 'Keripik pisang premium dengan rasa original yang renyah dan gurih. Terbuat dari pisang pilihan berkualitas tinggi.',
 NOW(), NOW()),
 
('PRD0002', 'products/default.jpg', 'Kopi Arabika Original', 'Minuman', 75000.00, 
 'Kopi arabika asli Indonesia dengan cita rasa khas yang nikmat. Cocok untuk pecinta kopi sejati.',
 NOW(), NOW()),
 
('PRD0003', 'products/default.jpg', 'Batik Lokal Istimewa', 'Fashion', 350000.00, 
 'Batik tulis asli dengan motif khas Indonesia. Dibuat dengan teknik tradisional oleh pengrajin berpengalaman.',
 NOW(), NOW());

-- =====================================================
-- TABEL: cache (Laravel Cache)
-- =====================================================
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL: jobs (Laravel Queue)
-- =====================================================
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL: migrations (Laravel Migration History)
-- =====================================================
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- QUERIES BERGUNA
-- =====================================================

-- 1. Lihat semua produk
SELECT * FROM products ORDER BY created_at DESC;

-- 2. Lihat produk berdasarkan kategori
SELECT * FROM products WHERE kategori = 'Makanan';

-- 3. Hitung total produk per kategori
SELECT kategori, COUNT(*) as total, SUM(harga) as total_harga 
FROM products 
GROUP BY kategori;

-- 4. Cari produk berdasarkan nama
SELECT * FROM products WHERE nama_produk LIKE '%pisang%';

-- 5. Lihat 5 produk termahal
SELECT * FROM products ORDER BY harga DESC LIMIT 5;

-- 6. Lihat 5 produk terbaru
SELECT * FROM products ORDER BY created_at DESC LIMIT 5;

-- 7. Total nilai semua produk
SELECT SUM(harga) as total_nilai FROM products;

-- 8. Rata-rata harga produk
SELECT AVG(harga) as rata_rata FROM products;

-- 9. Produk dengan harga range
SELECT * FROM products WHERE harga BETWEEN 20000 AND 100000;

-- 10. Update harga produk
UPDATE products SET harga = 30000 WHERE id_produk = 'PRD0001';

-- 11. Delete produk
DELETE FROM products WHERE id_produk = 'PRD0001';

-- 12. Cek duplikat ID Produk
SELECT id_produk, COUNT(*) FROM products GROUP BY id_produk HAVING COUNT(*) > 1;

-- =====================================================
-- BACKUP & RESTORE
-- =====================================================

-- Backup database
-- mysqldump -u root -p db_uas_nim > backup_db_uas_nim.sql

-- Restore database
-- mysql -u root -p db_uas_nim < backup_db_uas_nim.sql

-- =====================================================
-- INDEX RECOMMENDATIONS (Optional - untuk performa)
-- =====================================================

-- Index untuk pencarian produk berdasarkan kategori
CREATE INDEX idx_kategori ON products(kategori);

-- Index untuk pencarian produk berdasarkan nama
CREATE INDEX idx_nama_produk ON products(nama_produk);

-- Index untuk sorting berdasarkan harga
CREATE INDEX idx_harga ON products(harga);

-- =====================================================
-- NOTES
-- =====================================================
-- 1. Field 'gambar' nullable karena gambar bersifat opsional
-- 2. Field 'id_produk' harus unique untuk mencegah duplikasi
-- 3. Field 'harga' menggunakan decimal(12,2) untuk presisi
-- 4. Password di-hash menggunakan bcrypt (Laravel Hash::make)
-- 5. Timestamps (created_at, updated_at) otomatis diisi Laravel
-- 6. Foreign key tidak digunakan karena tidak ada relasi antar tabel
-- 7. Engine InnoDB untuk mendukung transactions
-- 8. Charset utf8mb4_unicode_ci untuk support emoji & karakter khusus

-- =====================================================
-- END OF FILE
-- =====================================================
