-- =====================================================
-- SAMPLE DATA - UAS DATA PRODUK UMKM
-- =====================================================
-- File ini berisi contoh data untuk testing manual
-- Gunakan jika tidak ingin menggunakan seeder
-- =====================================================

USE db_uas_nim;

-- =====================================================
-- INSERT ADMIN USER
-- =====================================================
-- Password: admin123 (hashed dengan bcrypt)
INSERT INTO `users` (`name`, `email`, `password`, `created_at`, `updated_at`) 
VALUES 
('Administrator', 'admin@umkm.com', '$2y$12$vuMcGm8VeMEtXeX1rddwLeMGmR2zdIGzZ1Mpf5BJp3RQsZn3SE5yW', NOW(), NOW());

-- =====================================================
-- INSERT SAMPLE PRODUCTS - KATEGORI MAKANAN
-- =====================================================
INSERT INTO `products` (`id_produk`, `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `created_at`, `updated_at`) VALUES
('PRD0001', 'products/default.jpg', 'Keripik Pisang Premium', 'Makanan', 25000.00, 
'Keripik pisang premium dengan rasa original yang renyah dan gurih. Terbuat dari pisang pilihan berkualitas tinggi yang digoreng dengan teknik khusus untuk menghasilkan kerenyahan sempurna.', 
NOW(), NOW()),

('PRD0002', 'products/default.jpg', 'Kue Kering Spesial', 'Makanan', 45000.00, 
'Aneka kue kering dengan berbagai varian rasa. Cocok untuk sajian lebaran atau acara spesial. Dibuat dengan resep turun temurun yang terjaga kualitasnya.', 
NOW(), NOW()),

('PRD0003', 'products/default.jpg', 'Sambal Rumahan Pedas', 'Makanan', 20000.00, 
'Sambal rumahan dengan tingkat kepedasan yang pas. Terbuat dari cabai pilihan dan bumbu rempah alami tanpa pengawet. Cocok untuk pelengkap makan sehari-hari.', 
NOW(), NOW()),

('PRD0004', 'products/default.jpg', 'Emping Melinjo Original', 'Makanan', 30000.00, 
'Emping melinjo asli dengan tekstur renyah dan rasa gurih khas. Diproses secara tradisional untuk mempertahankan cita rasa autentik. Tanpa bahan pengawet.', 
NOW(), NOW()),

('PRD0005', 'products/default.jpg', 'Kerupuk Udang Istimewa', 'Makanan', 35000.00, 
'Kerupuk udang dengan kandungan udang asli yang tinggi. Renyah dan gurih, cocok untuk camilan atau pelengkap makanan. Higienis dan berkualitas.', 
NOW(), NOW());

-- =====================================================
-- INSERT SAMPLE PRODUCTS - KATEGORI MINUMAN
-- =====================================================
INSERT INTO `products` (`id_produk`, `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `created_at`, `updated_at`) VALUES
('PRD0006', 'products/default.jpg', 'Kopi Arabika Original', 'Minuman', 75000.00, 
'Kopi arabika asli Indonesia dengan cita rasa khas yang nikmat dan aroma yang harum. Biji kopi pilihan dari perkebunan terbaik. Cocok untuk pecinta kopi sejati yang menghargai kualitas.', 
NOW(), NOW()),

('PRD0007', 'products/default.jpg', 'Sirup Rosella Premium', 'Minuman', 40000.00, 
'Sirup rosella yang kaya manfaat kesehatan dengan rasa yang segar. Terbuat dari bunga rosella pilihan tanpa pewarna buatan. Cocok untuk minuman dingin atau hangat.', 
NOW(), NOW()),

('PRD0008', 'products/default.jpg', 'Wedang Uwuh Tradisional', 'Minuman', 25000.00, 
'Minuman tradisional khas Jogja dengan campuran rempah pilihan. Hangat, sehat, dan menyegarkan. Cocok diminum saat cuaca dingin atau sebagai minuman kesehatan.', 
NOW(), NOW()),

('PRD0009', 'products/default.jpg', 'Teh Daun Pilihan', 'Minuman', 30000.00, 
'Teh daun premium dengan aroma harum dan rasa yang nikmat. Dipetik dari kebun teh terbaik. Kaya antioksidan dan baik untuk kesehatan.', 
NOW(), NOW());

-- =====================================================
-- INSERT SAMPLE PRODUCTS - KATEGORI KERAJINAN
-- =====================================================
INSERT INTO `products` (`id_produk`, `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `created_at`, `updated_at`) VALUES
('PRD0010', 'products/default.jpg', 'Kerajinan Kayu Jati', 'Kerajinan', 250000.00, 
'Kerajinan tangan dari kayu jati berkualitas dengan ukiran detail yang indah. Dibuat oleh pengrajin berpengalaman dengan teknik tradisional. Tahan lama dan bernilai seni tinggi.', 
NOW(), NOW()),

('PRD0011', 'products/default.jpg', 'Anyaman Bambu Premium', 'Kerajinan', 150000.00, 
'Produk anyaman bambu dengan desain modern dan tradisional. Multifungsi dan ramah lingkungan. Dikerjakan dengan detail oleh pengrajin lokal yang terampil.', 
NOW(), NOW()),

('PRD0012', 'products/default.jpg', 'Hiasan Dinding Etnik', 'Kerajinan', 180000.00, 
'Hiasan dinding dengan motif etnik Indonesia yang menarik. Cocok untuk dekorasi rumah atau kantor. Memadukan unsur tradisional dan modern.', 
NOW(), NOW()),

('PRD0013', 'products/default.jpg', 'Keramik Hias Tradisional', 'Kerajinan', 120000.00, 
'Keramik hias dengan motif tradisional yang cantik. Dibuat dengan teknik pembakaran khusus untuk hasil yang berkualitas. Tahan lama dan unik.', 
NOW(), NOW());

-- =====================================================
-- INSERT SAMPLE PRODUCTS - KATEGORI FASHION
-- =====================================================
INSERT INTO `products` (`id_produk`, `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `created_at`, `updated_at`) VALUES
('PRD0014', 'products/default.jpg', 'Batik Tulis Lokal Premium', 'Fashion', 350000.00, 
'Batik tulis asli dengan motif khas Indonesia yang elegan. Dibuat dengan teknik tradisional oleh pengrajin berpengalaman. Cocok untuk acara formal maupun casual. Kualitas kain premium.', 
NOW(), NOW()),

('PRD0015', 'products/default.jpg', 'Kaos Sablon Custom', 'Fashion', 85000.00, 
'Kaos katun combed dengan sablon berkualitas tinggi. Nyaman dipakai dan desain tidak mudah luntur. Tersedia berbagai ukuran dan desain menarik.', 
NOW(), NOW()),

('PRD0016', 'products/default.jpg', 'Kemeja Batik Modern', 'Fashion', 200000.00, 
'Kemeja batik dengan desain modern yang stylish. Cocok untuk ke kantor atau acara semiformal. Bahan adem dan nyaman sepanjang hari.', 
NOW(), NOW());

-- =====================================================
-- INSERT SAMPLE PRODUCTS - KATEGORI AKSESORIS
-- =====================================================
INSERT INTO `products` (`id_produk`, `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `created_at`, `updated_at`) VALUES
('PRD0017', 'products/default.jpg', 'Tas Anyaman Rotan', 'Aksesoris', 175000.00, 
'Tas anyaman rotan asli dengan desain minimalis modern. Kuat, awet, dan ramah lingkungan. Cocok untuk daily use atau acara casual. Size medium yang praktis.', 
NOW(), NOW()),

('PRD0018', 'products/default.jpg', 'Dompet Kulit Asli', 'Aksesoris', 125000.00, 
'Dompet dari kulit asli dengan jahitan rapih dan detail mewah. Banyak slot untuk kartu dan uang. Tahan lama dan semakin bagus seiring waktu.', 
NOW(), NOW()),

('PRD0019', 'products/default.jpg', 'Gelang Etnik Handmade', 'Aksesoris', 50000.00, 
'Gelang dengan desain etnik yang unik, dibuat manual oleh pengrajin. Material berkualitas dan nyaman dipakai. Cocok untuk berbagai gaya fashion.', 
NOW(), NOW()),

('PRD0020', 'products/default.jpg', 'Bros Sulam Premium', 'Aksesoris', 45000.00, 
'Bros sulam dengan detail cantik dan warna-warna menarik. Cocok untuk mempercantik hijab atau pakaian. Pengunci kuat dan aman.', 
NOW(), NOW());

-- =====================================================
-- VERIFIKASI DATA
-- =====================================================

-- Cek jumlah produk per kategori
SELECT kategori, COUNT(*) as total 
FROM products 
GROUP BY kategori;

-- Expected result:
-- Makanan: 5 produk
-- Minuman: 4 produk
-- Kerajinan: 4 produk
-- Fashion: 3 produk
-- Aksesoris: 4 produk
-- TOTAL: 20 produk

-- Cek total nilai produk
SELECT 
    COUNT(*) as total_produk,
    SUM(harga) as total_nilai,
    AVG(harga) as rata_rata_harga,
    MIN(harga) as harga_termurah,
    MAX(harga) as harga_termahal
FROM products;

-- Cek produk termahal
SELECT id_produk, nama_produk, kategori, harga 
FROM products 
ORDER BY harga DESC 
LIMIT 5;

-- Cek produk termurah
SELECT id_produk, nama_produk, kategori, harga 
FROM products 
ORDER BY harga ASC 
LIMIT 5;

-- =====================================================
-- CLEANUP (Jika ingin reset data)
-- =====================================================

-- TRUNCATE TABLE products;
-- TRUNCATE TABLE users;

-- Atau untuk reset auto increment:
-- ALTER TABLE products AUTO_INCREMENT = 1;
-- ALTER TABLE users AUTO_INCREMENT = 1;

-- =====================================================
-- NOTES
-- =====================================================
-- 1. Data ini sudah tersedia otomatis jika menjalankan seeder
-- 2. Gunakan file ini hanya jika ingin insert manual
-- 3. Password admin sudah di-hash dengan bcrypt
-- 4. Gambar produk menggunakan placeholder 'products/default.jpg'
-- 5. Sesuaikan path gambar jika ingin menggunakan gambar real
-- 6. Total 20 produk dengan 5 kategori berbeda
-- 7. Harga produk berkisar dari Rp 20.000 - Rp 350.000

-- =====================================================
-- END OF FILE
-- =====================================================
