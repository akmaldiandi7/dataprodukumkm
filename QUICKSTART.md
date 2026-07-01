# ⚡ QUICK START GUIDE

## 🚀 Get Started in 5 Minutes!

### Prerequisites
- ✅ PHP 8.3 installed
- ✅ Composer installed
- ✅ MySQL installed
- ✅ Web browser

---

## 📋 Step-by-Step Installation

### 1️⃣ Navigate to Project Directory
```bash
cd uas_dataprodukumkm
```

### 2️⃣ Install Dependencies (if not installed)
```bash
composer install
```

### 3️⃣ Setup Environment
```bash
# Copy .env (Already done in installation)
# Just verify .env exists

# Edit .env if needed - Database configuration:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_nim
DB_USERNAME=root
DB_PASSWORD=
```

### 4️⃣ Create Database
Open MySQL:
```sql
CREATE DATABASE db_uas_nim;
```

Or use phpMyAdmin/MySQL Workbench to create database `db_uas_nim`

### 5️⃣ Run Migration & Seeder
```bash
php artisan migrate:fresh --seed
```

**This will:**
- ✅ Create all tables
- ✅ Create admin user: admin@umkm.com / admin123
- ✅ Create 20 dummy products

### 6️⃣ Create Storage Link
```bash
php artisan storage:link
```

### 7️⃣ Start Server
```bash
php artisan serve
```

### 8️⃣ Open Browser
```
http://localhost:8000
```

---

## 🎯 What to Test Immediately

### Test 1: Public Home Page (No Login Required)
1. Open `http://localhost:8000`
2. ✅ See hero section
3. ✅ See 8 product cards
4. ✅ Click any product for detail

**Expected**: All pages work without login

---

### Test 2: Admin Login
1. Click "Login Admin" in navbar
2. Login with:
   - Email: `admin@umkm.com`
   - Password: `admin123`
3. ✅ Redirect to dashboard

**Expected**: Login success, see dashboard with statistics

---

### Test 3: Dashboard
1. After login, check dashboard
2. ✅ See 4 statistic cards
3. ✅ See latest products table
4. ✅ See quick actions

**Expected**: All statistics showing correct data

---

### Test 4: View Products (DataTables)
1. Click "Data Produk" in sidebar
2. ✅ See table with 20 products
3. ✅ Try search box
4. ✅ Try pagination
5. ✅ Try sorting columns

**Expected**: DataTables features working

---

### Test 5: Add Product
1. Click "Tambah Produk" button
2. Fill form:
   - ID Produk: `PRD9999`
   - Nama: `Test Product`
   - Kategori: `Makanan`
   - Harga: `50000`
   - Deskripsi: `Testing product`
   - Gambar: Upload any image (jpg/png < 2MB)
3. ✅ See image preview
4. Click "Simpan Produk"

**Expected**: Product created, redirected to list

---

### Test 6: Edit Product
1. From product list, click "Edit" (yellow button)
2. ✅ Form filled with current data
3. Change nama or harga
4. Click "Update Produk"

**Expected**: Product updated successfully

---

### Test 7: Delete Product (SweetAlert2)
1. From product list, click "Hapus" (red button)
2. ✅ SweetAlert2 popup appears
3. Click "Ya, Hapus!"

**Expected**: Product deleted, table refreshes

---

### Test 8: Export PDF
1. Click "Export PDF" in sidebar
2. ✅ PDF file downloads automatically

**Expected**: File `laporan-produk-umkm.pdf` downloaded

---

### Test 9: Logout
1. Click "Logout" in sidebar
2. ✅ Redirect to login

**Expected**: Session cleared, can't access admin pages

---

## 🎨 Pages to Explore

### Public Pages (No Login)
```
http://localhost:8000/              → Home
http://localhost:8000/produk/1      → Product Detail
```

### Admin Pages (Need Login)
```
http://localhost:8000/login         → Login
http://localhost:8000/dashboard     → Dashboard
http://localhost:8000/products      → Product List
http://localhost:8000/products/create → Add Product
http://localhost:8000/export-pdf    → Export PDF
```

---

## 🔐 Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@umkm.com | admin123 |

---

## 📂 Important Directories

```
uas_dataprodukumkm/
├── app/Http/Controllers/       → All controllers
├── app/Models/                 → Product & User models
├── database/migrations/        → Database structure
├── database/seeders/           → Dummy data
├── resources/views/            → All blade templates
├── routes/web.php              → All routes
└── storage/app/public/products → Uploaded images
```

---

## 🐛 Common Issues & Solutions

### Issue 1: Database Connection Error
**Solution:**
```bash
# Check .env database settings
DB_DATABASE=db_uas_nim
DB_USERNAME=root
DB_PASSWORD=

# Make sure database exists
# Create it using MySQL or phpMyAdmin
```

### Issue 2: Storage Link Not Found
**Solution:**
```bash
php artisan storage:link
```

### Issue 3: Images Not Showing
**Solution:**
```bash
# Recreate storage link
php artisan storage:link

# Check permissions
chmod -R 775 storage
```

### Issue 4: Migration Failed
**Solution:**
```bash
# Drop all tables and re-migrate
php artisan migrate:fresh --seed
```

### Issue 5: Class Not Found
**Solution:**
```bash
composer dump-autoload
```

---

## 💡 Quick Tips

### Tip 1: Access Database
```bash
# Using artisan tinker
php artisan tinker

# Check products
>>> App\Models\Product::count()
>>> App\Models\Product::all()

# Check users
>>> App\Models\User::all()
```

### Tip 2: Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Tip 3: Check Routes
```bash
php artisan route:list
```

### Tip 4: Check Logs
```bash
# View logs
tail -f storage/logs/laravel.log

# Or check in: storage/logs/laravel.log
```

---

## 📖 Full Documentation

For detailed information:

- **Installation**: See `README.md`
- **Testing**: See `TESTING.md`
- **Deployment**: See `DEPLOYMENT.md`
- **Database**: See `DATABASE_SCHEMA.sql`
- **Overview**: See `PROJECT_SUMMARY.md`
- **Checklist**: See `CHECKLIST.md`

---

## ✅ Success Checklist

After installation, verify:

- [ ] Home page loads successfully
- [ ] Login works with admin credentials
- [ ] Dashboard shows statistics
- [ ] Product list shows 20 items
- [ ] DataTables features work
- [ ] Can add new product with image
- [ ] Can edit existing product
- [ ] Can delete product (SweetAlert2)
- [ ] Can export PDF
- [ ] Can logout successfully

---

## 🎉 You're Ready!

If all tests pass, your installation is successful!

Now you can:
- ✅ Use the application
- ✅ Submit for UAS
- ✅ Present to your lecturer
- ✅ Deploy to production

---

## 📞 Need Help?

1. Check `TESTING.md` for detailed test cases
2. Check `storage/logs/laravel.log` for errors
3. Verify all installation steps completed
4. Make sure database is created and seeded

---

**Happy Coding! 🚀**

**Project Status**: ✅ Ready to Use
