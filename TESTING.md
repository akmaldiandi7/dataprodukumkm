# 🧪 Panduan Testing - UAS Data Produk UMKM

## Persiapan Testing

Pastikan aplikasi sudah running:
```bash
php artisan serve
```

Akses: `http://localhost:8000`

## 1️⃣ Testing Halaman Public

### ✅ Test Home Page
1. Buka `http://localhost:8000`
2. **Cek komponen**:
   - ✓ Navbar dengan logo dan menu
   - ✓ Hero section dengan judul dan tombol
   - ✓ Section "Tentang UMKM" dengan 3 card
   - ✓ Section "Produk Terbaru" dengan card produk
   - ✓ Section "Kategori Produk" dengan badge
   - ✓ Footer lengkap
3. **Expected**: Semua komponen tampil dengan baik

### ✅ Test Card Produk
1. Scroll ke section "Produk Terbaru"
2. **Cek setiap card**:
   - ✓ Gambar produk (atau placeholder jika tidak ada)
   - ✓ Badge kategori
   - ✓ Nama produk
   - ✓ Harga dengan format Rupiah
   - ✓ Deskripsi singkat
   - ✓ Tombol "Detail Produk"
3. **Test hover effect**: Card naik sedikit saat di-hover
4. **Expected**: Minimal 8 produk ditampilkan

### ✅ Test Detail Produk
1. Klik tombol "Detail Produk" pada salah satu card
2. **Cek halaman detail**:
   - ✓ Breadcrumb
   - ✓ Gambar produk besar
   - ✓ Badge kategori
   - ✓ Nama produk
   - ✓ Harga
   - ✓ Card deskripsi
   - ✓ Card detail produk (ID, Kategori, Harga, Tanggal)
   - ✓ Tombol "Hubungi Penjual" (WhatsApp)
   - ✓ Tombol "Kembali ke Home"
   - ✓ Section "Produk Lainnya"
3. **Expected**: Semua informasi tampil lengkap

### ✅ Test Responsive
1. Buka Chrome DevTools (F12)
2. Toggle device toolbar (Ctrl+Shift+M)
3. **Test pada**:
   - Mobile (375px)
   - Tablet (768px)
   - Desktop (1920px)
4. **Expected**: Layout menyesuaikan dengan baik di semua ukuran

## 2️⃣ Testing Authentication

### ✅ Test Akses Login Page
1. Klik menu "Login Admin" di navbar
2. **Expected**: Redirect ke `/login`
3. **Cek halaman login**:
   - ✓ Logo dan judul "Admin UMKM"
   - ✓ Form email
   - ✓ Form password
   - ✓ Tombol login
   - ✓ Informasi credential default
   - ✓ Link "Kembali ke Home"

### ✅ Test Login Gagal
1. Masukkan email: `wrong@test.com`
2. Masukkan password: `wrongpass`
3. Klik tombol "Login"
4. **Expected**: 
   - Muncul alert error "Email atau password salah"
   - Tetap di halaman login

### ✅ Test Login Sukses
1. Masukkan email: `admin@umkm.com`
2. Masukkan password: `admin123`
3. Klik tombol "Login"
4. **Expected**: 
   - Redirect ke `/dashboard`
   - Muncul alert success "Login berhasil!"
   - Nama user tampil di navbar

### ✅ Test Redirect Jika Sudah Login
1. Pastikan sudah login
2. Akses `http://localhost:8000/login`
3. **Expected**: Langsung redirect ke dashboard

## 3️⃣ Testing Dashboard Admin

### ✅ Test Sidebar & Navbar
1. **Cek sidebar**:
   - ✓ Logo "UMKM Admin"
   - ✓ Menu "Dashboard" (active)
   - ✓ Menu "Data Produk"
   - ✓ Menu "Export PDF"
   - ✓ Tombol "Logout"
2. **Cek navbar**:
   - ✓ Judul halaman "Dashboard"
   - ✓ Nama user di kanan atas

### ✅ Test Statistik Cards
1. **Cek 4 card statistik**:
   - ✓ Total Produk (harus 20)
   - ✓ Total Kategori (harus 5)
   - ✓ Total Nilai Produk (sum harga)
   - ✓ Produk Terbaru (harus 5)
2. **Test hover effect**: Card naik saat di-hover
3. **Expected**: Semua angka sesuai dengan data

### ✅ Test Tabel Produk Terbaru
1. **Cek tabel**:
   - ✓ Kolom: Gambar, ID, Nama, Kategori, Harga, Tanggal
   - ✓ 5 produk terbaru ditampilkan
   - ✓ Gambar thumbnail 60x60px
   - ✓ Badge kategori
   - ✓ Format harga Rupiah
   - ✓ Format tanggal
2. **Expected**: Data sesuai dengan database

### ✅ Test Quick Actions
1. **Cek 4 tombol**:
   - ✓ Tambah Produk
   - ✓ Lihat Produk
   - ✓ Export PDF
   - ✓ Lihat Website
2. Klik "Lihat Website"
3. **Expected**: Buka home page di tab baru

## 4️⃣ Testing CRUD Produk

### ✅ Test Read (Index)
1. Klik menu "Data Produk" di sidebar
2. **Cek halaman**:
   - ✓ Judul "Daftar Produk UMKM"
   - ✓ Tombol "Tambah Produk"
   - ✓ Tabel dengan DataTables
3. **Test DataTables**:
   - ✓ Search box berfungsi
   - ✓ Pagination berfungsi
   - ✓ Show entries berfungsi
   - ✓ Sorting kolom berfungsi (kecuali Gambar & Aksi)
4. **Expected**: 20 produk ditampilkan

### ✅ Test Create (Tambah Produk)
1. Klik tombol "Tambah Produk"
2. **Cek form**:
   - ✓ Field ID Produk
   - ✓ Field Nama Produk
   - ✓ Dropdown Kategori
   - ✓ Field Harga (dengan prefix Rp)
   - ✓ Textarea Deskripsi
   - ✓ Input File Gambar
   - ✓ Tombol Kembali & Simpan

### ✅ Test Validasi Form
**Test 1: Form Kosong**
1. Klik "Simpan Produk" tanpa mengisi
2. **Expected**: Muncul error validation di setiap field

**Test 2: Nama Produk < 3 karakter**
1. Isi Nama Produk: "AB"
2. Klik "Simpan Produk"
3. **Expected**: Error "Nama Produk minimal 3 karakter"

**Test 3: ID Produk Duplikat**
1. Isi ID Produk dengan ID yang sudah ada (cek di tabel)
2. Lengkapi form lainnya
3. Klik "Simpan Produk"
4. **Expected**: Error "ID Produk sudah terdaftar"

**Test 4: File Bukan Gambar**
1. Upload file PDF atau DOC
2. **Expected**: Error "Format gambar harus jpg, jpeg, atau png"

**Test 5: Gambar > 2MB**
1. Upload gambar lebih dari 2MB
2. **Expected**: Error "Ukuran gambar maksimal 2MB"

### ✅ Test Upload & Preview Gambar
1. Klik "Choose File" pada input gambar
2. Pilih gambar valid (JPG/PNG < 2MB)
3. **Expected**: Preview gambar muncul di bawah input

### ✅ Test Simpan Produk
1. Isi form dengan data valid:
   - ID Produk: `PRD9999`
   - Nama Produk: `Produk Testing`
   - Kategori: `Makanan`
   - Harga: `50000`
   - Deskripsi: `Ini adalah produk untuk testing aplikasi`
   - Gambar: Upload gambar valid
2. Klik "Simpan Produk"
3. **Expected**:
   - Alert success "Produk berhasil ditambahkan!"
   - Redirect ke halaman index
   - Produk baru muncul di tabel

### ✅ Test Show (Detail)
1. Klik tombol "Detail" (icon mata) pada salah satu produk
2. **Cek halaman**:
   - ✓ Gambar produk besar
   - ✓ Tabel informasi lengkap
   - ✓ Tombol Kembali, Edit, Hapus
3. **Expected**: Semua data tampil sesuai database

### ✅ Test Update (Edit)
1. Dari halaman detail, klik tombol "Edit"
2. **Cek form**:
   - ✓ Semua field terisi dengan data lama
   - ✓ Gambar saat ini ditampilkan
3. **Edit data**:
   - Ubah Nama Produk
   - Ubah Harga
   - Upload gambar baru (opsional)
4. Klik "Update Produk"
5. **Expected**:
   - Alert success "Produk berhasil diupdate!"
   - Data berubah di database
   - Jika upload gambar baru, gambar lama terhapus

### ✅ Test Delete (Hapus)
1. Dari halaman index, klik tombol "Hapus" (icon trash)
2. **Expected**: 
   - Muncul SweetAlert2 konfirmasi
   - Title: "Konfirmasi Hapus"
   - Text: "Apakah Anda yakin ingin menghapus produk..."
   - Tombol: "Ya, Hapus!" & "Batal"
3. Klik "Batal"
4. **Expected**: Alert tutup, produk tidak dihapus
5. Klik "Hapus" lagi, klik "Ya, Hapus!"
6. **Expected**:
   - Alert success "Produk berhasil dihapus!"
   - Produk hilang dari tabel (reload otomatis)
   - Gambar produk terhapus dari storage

## 5️⃣ Testing Export PDF

### ✅ Test Export dari Sidebar
1. Klik menu "Export PDF" di sidebar
2. **Expected**:
   - File `laporan-produk-umkm.pdf` otomatis terdownload
   - Browser membuka/download PDF

### ✅ Test Konten PDF
1. Buka file PDF yang didownload
2. **Cek konten**:
   - ✓ Header: "LAPORAN DATA PRODUK UMKM"
   - ✓ Tanggal cetak
   - ✓ Tabel produk:
     - No, ID Produk, Nama, Kategori, Harga, Tanggal
   - ✓ Baris TOTAL di akhir tabel
   - ✓ Footer: Total produk, total nilai, nama user
3. **Expected**: 
   - Semua produk tercantum
   - Total harga benar
   - Format landscape A4

## 6️⃣ Testing Middleware & Security

### ✅ Test Akses Tanpa Login
1. **Logout** terlebih dahulu
2. Coba akses URL berikut langsung:
   - `http://localhost:8000/dashboard`
   - `http://localhost:8000/products`
   - `http://localhost:8000/products/create`
3. **Expected**: Semua redirect ke `/login` dengan pesan error

### ✅ Test Session
1. Login sebagai admin
2. Tutup browser
3. Buka browser baru
4. Akses `http://localhost:8000/dashboard`
5. **Expected**: Harus login ulang (session expired)

### ✅ Test CSRF Protection
1. Buka form tambah produk
2. Buka DevTools > Elements
3. Hapus input `@csrf` dari form
4. Submit form
5. **Expected**: Error 419 (CSRF token mismatch)

## 7️⃣ Testing Logout

### ✅ Test Logout dari Sidebar
1. Login sebagai admin
2. Klik tombol "Logout" di sidebar
3. **Expected**:
   - Alert success "Logout berhasil!"
   - Redirect ke `/login`
   - Session dihapus
4. Coba akses `/dashboard`
5. **Expected**: Redirect ke login

## 📊 Checklist Testing Lengkap

### Public Pages
- [ ] Home page tampil sempurna
- [ ] Card produk dengan gambar & info
- [ ] Detail produk lengkap
- [ ] Kategori & tentang UMKM
- [ ] Responsive di semua device
- [ ] Footer lengkap

### Authentication
- [ ] Login dengan kredensial benar
- [ ] Login dengan kredensial salah
- [ ] Redirect jika sudah login
- [ ] Logout berhasil

### Dashboard
- [ ] 4 statistik card tampil
- [ ] Tabel produk terbaru (5 items)
- [ ] Quick actions berfungsi
- [ ] Sidebar & navbar lengkap

### CRUD Produk
- [ ] Index dengan DataTables
- [ ] Create dengan validasi
- [ ] Upload gambar dengan preview
- [ ] Show detail produk
- [ ] Edit produk
- [ ] Delete dengan SweetAlert2
- [ ] Gambar tersimpan di storage

### Export PDF
- [ ] PDF terdownload
- [ ] Konten PDF lengkap
- [ ] Format landscape A4
- [ ] Total harga benar

### Security
- [ ] Middleware proteksi
- [ ] CSRF protection
- [ ] Password hashed
- [ ] Session management

## 🐛 Jika Menemukan Bug

Catat informasi berikut:
1. **URL** saat bug terjadi
2. **Langkah** yang dilakukan
3. **Expected result** vs **Actual result**
4. **Error message** jika ada
5. **Screenshot** jika perlu

## ✅ Hasil Testing yang Diharapkan

Semua test case harus **PASS** ✅

Jika ada yang **FAIL** ❌:
1. Cek error di browser console (F12)
2. Cek error di `storage/logs/laravel.log`
3. Pastikan semua migration & seeder sudah dijalankan
4. Pastikan storage link sudah dibuat
5. Clear cache: `php artisan cache:clear`

---

**Happy Testing! 🚀**
