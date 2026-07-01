# UAS Data Produk UMKM

Aplikasi web untuk mengelola data produk UMKM menggunakan Laravel 12, PHP 8.3, dan MySQL.

## 📋 Spesifikasi

- **Framework**: Laravel 12
- **PHP**: 8.3
- **Database**: MySQL
- **Frontend**: Bootstrap 5
- **Library**: DataTables, SweetAlert2, DomPDF

## 🚀 Fitur Utama

### Frontend (Public)
- ✅ Halaman Home dengan Hero Section
- ✅ Tampilan produk dalam bentuk card Bootstrap
- ✅ Detail produk
- ✅ Kategori produk
- ✅ Responsive design
- ✅ Tidak perlu login untuk mengakses

### Backend (Admin)
- ✅ Authentication manual Laravel
- ✅ Dashboard dengan statistik
- ✅ CRUD Produk lengkap (Create, Read, Update, Delete)
- ✅ Upload gambar produk
- ✅ DataTables untuk tabel data
- ✅ SweetAlert2 untuk notifikasi
- ✅ Export PDF dengan DomPDF
- ✅ Middleware untuk proteksi halaman admin

## 📦 Instalasi

### 1. Clone/Download Project
```bash
cd uas_dataprodukumkm
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Konfigurasi Environment
Salin file `.env.example` ke `.env` (sudah otomatis saat install):
```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_nim
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Buat Database
Buat database MySQL dengan nama `db_uas_nim`

### 6. Jalankan Migration & Seeder
```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat semua tabel yang diperlukan
- Membuat user admin default
- Mengisi 20 data produk dummy

### 7. Buat Symbolic Link untuk Storage
```bash
php artisan storage:link
```

### 8. Jalankan Server Development
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 👤 Login Credentials

**Email**: `admin@umkm.com`  
**Password**: `admin123`

## 📁 Struktur Database

### Tabel: `products`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key, auto increment |
| id_produk | varchar(20) | ID produk, unique |
| gambar | varchar(255) | Path gambar, nullable |
| nama_produk | varchar(150) | Nama produk |
| kategori | varchar(100) | Kategori produk |
| harga | decimal(12,2) | Harga produk |
| deskripsi | text | Deskripsi produk |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

### Tabel: `users`
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary key, auto increment |
| name | varchar(255) | Nama user |
| email | varchar(255) | Email user, unique |
| password | varchar(255) | Password (hashed) |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

## 🎯 Validasi Form

### Produk
- **id_produk**: Required, unique
- **nama_produk**: Required, minimal 3 karakter
- **kategori**: Required
- **harga**: Required, numeric
- **deskripsi**: Required
- **gambar**: Optional, image (jpg, jpeg, png), maksimal 2MB

## 🌐 Route List

### Public Routes
```
GET  /                    - Home page
GET  /produk/{id}         - Detail produk
GET  /login               - Halaman login
POST /login               - Proses login
```

### Admin Routes (Protected)
```
GET  /dashboard           - Dashboard admin
GET  /products            - Daftar produk
GET  /products/create     - Form tambah produk
POST /products            - Simpan produk baru
GET  /products/{id}       - Detail produk
GET  /products/{id}/edit  - Form edit produk
PUT  /products/{id}       - Update produk
DELETE /products/{id}     - Hapus produk
GET  /export-pdf          - Export produk ke PDF
POST /logout              - Logout
```

## 📂 Struktur File Penting

```
uas_dataprodukumkm/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── HomeController.php
│   │   │   └── ProductController.php
│   │   ├── Middleware/
│   │   │   └── CheckAuth.php
│   │   └── Requests/
│   │       └── ProductRequest.php
│   └── Models/
│       ├── Product.php
│       └── User.php
├── database/
│   ├── factories/
│   │   └── ProductFactory.php
│   ├── migrations/
│   │   └── xxxx_create_products_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── ProductSeeder.php
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   └── products/
│       │       ├── index.blade.php
│       │       ├── create.blade.php
│       │       ├── edit.blade.php
│       │       ├── show.blade.php
│       │       └── pdf.blade.php
│       ├── auth/
│       │   └── login.blade.php
│       ├── layouts/
│       │   ├── admin.blade.php
│       │   └── app.blade.php
│       ├── home.blade.php
│       └── detail.blade.php
└── routes/
    └── web.php
```

## 🧪 Testing

### 1. Test Halaman Public
- Akses `http://localhost:8000`
- Lihat daftar produk
- Klik detail produk
- Cek tampilan responsive

### 2. Test Login
- Akses `http://localhost:8000/login`
- Login dengan: `admin@umkm.com` / `admin123`
- Harus redirect ke dashboard

### 3. Test Dashboard
- Lihat statistik: Total Produk, Kategori, Nilai
- Lihat produk terbaru
- Test quick actions

### 4. Test CRUD Produk
- **Create**: Tambah produk baru dengan upload gambar
- **Read**: Lihat daftar produk (DataTables berfungsi)
- **Update**: Edit produk yang sudah ada
- **Delete**: Hapus produk (SweetAlert2 muncul)

### 5. Test Upload Gambar
- Upload gambar dengan format JPG/PNG
- Ukuran maksimal 2MB
- Preview gambar saat dipilih
- Gambar tersimpan di storage/app/public/products

### 6. Test Validasi
- Coba submit form kosong
- Coba ID Produk duplikat
- Coba upload file selain gambar
- Coba upload gambar > 2MB

### 7. Test Export PDF
- Klik menu "Export PDF"
- File `laporan-produk-umkm.pdf` harus terdownload
- PDF berisi semua produk dalam bentuk tabel

### 8. Test Logout
- Klik logout
- Harus redirect ke login
- Akses halaman admin tanpa login harus redirect ke login

## 🎨 Kategori Produk

- Makanan
- Minuman
- Kerajinan
- Fashion
- Aksesoris

## 📸 Screenshot Guide

1. **Home Page**: Hero section, produk terbaru, kategori
2. **Detail Produk**: Gambar besar, info lengkap, tombol hubungi
3. **Login**: Form login dengan desain modern
4. **Dashboard**: Statistik card, produk terbaru, quick actions
5. **Data Produk**: Tabel dengan DataTables
6. **Form Tambah/Edit**: Form lengkap dengan preview gambar
7. **PDF Export**: Laporan produk dalam format PDF

## 🔧 Troubleshooting

### Error: Storage link not found
```bash
php artisan storage:link
```

### Error: Migration failed
```bash
php artisan migrate:fresh --seed
```

### Error: Permission denied (storage)
Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write

### Error: Class not found
```bash
composer dump-autoload
```

## 📝 Catatan

- Project ini dibuat untuk UAS Rekayasa Web
- Menggunakan Laravel 12 (versi terbaru)
- Kompatibel dengan PHP 8.3
- Semua dependencies sudah terinstall via Composer
- Data dummy dibuat menggunakan Factory & Faker
- Authentication menggunakan sistem manual (bukan Breeze/Jetstream)
- Upload gambar menggunakan Laravel Storage
- Password di-hash menggunakan Hash::make()

## 📄 License

Project ini dibuat untuk keperluan akademik.

## 👨‍💻 Developer

Sistem Informasi Data Produk UMKM - 2026
