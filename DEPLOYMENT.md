# 🚀 Panduan Deployment - UAS Data Produk UMKM

## Deployment ke Production Server

### Persiapan Server

**Requirement Server:**
- PHP 8.3 atau lebih tinggi
- MySQL 8.0 atau MariaDB 10.3
- Composer
- Apache/Nginx Web Server
- SSL Certificate (recommended)

### 1. Upload Project ke Server

**Via FTP/SFTP:**
```bash
# Upload semua file kecuali:
- /node_modules
- /vendor
- .env
- /storage/*.key
```

**Via Git:**
```bash
git clone [repository-url]
cd uas_dataprodukumkm
```

### 2. Install Dependencies

```bash
composer install --optimize-autoloader --no-dev
```

Flag yang digunakan:
- `--optimize-autoloader`: Optimize autoload untuk production
- `--no-dev`: Tidak install dependencies development

### 3. Konfigurasi Environment

**Copy .env.example:**
```bash
cp .env.example .env
```

**Edit .env untuk production:**
```env
APP_NAME="UMKM Indonesia"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://yourdomain.com

# Database Production
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=db_uas_nim
DB_USERNAME=your_db_username
DB_PASSWORD=your_secure_password

# Session & Cache
SESSION_DRIVER=file
CACHE_STORE=file

# Queue (optional)
QUEUE_CONNECTION=database
```

**Generate Application Key:**
```bash
php artisan key:generate
```

### 4. Setup Database

**Buat database:**
```sql
CREATE DATABASE db_uas_nim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Run migration:**
```bash
php artisan migrate --force
```

**Run seeder (optional - untuk data dummy):**
```bash
php artisan db:seed --force
```

### 5. Storage & Permissions

**Buat symbolic link:**
```bash
php artisan storage:link
```

**Set permissions:**
```bash
# Linux/Unix
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache

# Atau
chmod -R 755 storage bootstrap/cache
```

### 6. Optimize untuk Production

**Cache configuration:**
```bash
php artisan config:cache
```

**Cache routes:**
```bash
php artisan route:cache
```

**Cache views:**
```bash
php artisan view:cache
```

**Optimize autoloader:**
```bash
composer dump-autoload --optimize
```

### 7. Web Server Configuration

#### Apache (.htaccess)

File `.htaccess` sudah tersedia di `public/.htaccess`

**Virtual Host Configuration:**
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAdmin admin@yourdomain.com
    DocumentRoot /path/to/uas_dataprodukumkm/public

    <Directory /path/to/uas_dataprodukumkm/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/umkm-error.log
    CustomLog ${APACHE_LOG_DIR}/umkm-access.log combined
</VirtualHost>
```

#### Nginx

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/uas_dataprodukumkm/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 8. SSL Certificate (HTTPS)

**Menggunakan Let's Encrypt (Free):**
```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache

# Generate certificate
sudo certbot --apache -d yourdomain.com

# Auto-renewal
sudo certbot renew --dry-run
```

### 9. Maintenance Mode

**Aktifkan maintenance mode:**
```bash
php artisan down
```

**Custom maintenance message:**
```bash
php artisan down --message="Sedang maintenance" --retry=60
```

**Nonaktifkan maintenance mode:**
```bash
php artisan up
```

## Deployment Checklist

### Pre-Deployment
- [ ] Test semua fitur di local
- [ ] Backup database production (jika update)
- [ ] Update .env untuk production
- [ ] Set APP_DEBUG=false
- [ ] Set APP_ENV=production
- [ ] Update APP_URL

### During Deployment
- [ ] Upload/Pull code ke server
- [ ] Run `composer install --no-dev`
- [ ] Run `php artisan migrate --force`
- [ ] Run `php artisan storage:link`
- [ ] Set permissions (storage, bootstrap/cache)
- [ ] Run optimize commands
- [ ] Clear old cache

### Post-Deployment
- [ ] Test homepage
- [ ] Test login admin
- [ ] Test CRUD produk
- [ ] Test upload gambar
- [ ] Test export PDF
- [ ] Check error logs
- [ ] Monitor performance

## Troubleshooting Production

### Error 500 - Internal Server Error
```bash
# Check logs
tail -f storage/logs/laravel.log

# Check web server logs
tail -f /var/log/apache2/error.log
tail -f /var/log/nginx/error.log

# Clear all cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Storage Link Not Found
```bash
# Recreate symbolic link
rm public/storage
php artisan storage:link
```

### Permission Denied
```bash
# Fix permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Database Connection Error
```bash
# Check database credentials in .env
# Test connection
php artisan migrate:status
```

### Images Not Showing
```bash
# Check storage link
ls -la public/storage

# Check file permissions
chmod -R 775 storage/app/public

# Check .env APP_URL
APP_URL=https://yourdomain.com
```

## Backup Strategy

### Database Backup

**Manual backup:**
```bash
# Backup
mysqldump -u username -p db_uas_nim > backup_$(date +%Y%m%d).sql

# Restore
mysql -u username -p db_uas_nim < backup_20260630.sql
```

**Automated backup (Cron Job):**
```bash
# Edit crontab
crontab -e

# Add daily backup at 2 AM
0 2 * * * mysqldump -u username -p'password' db_uas_nim > /backups/db_$(date +\%Y\%m\%d).sql

# Keep only last 7 days
0 3 * * * find /backups -name "db_*.sql" -mtime +7 -delete
```

### File Backup

```bash
# Backup uploaded files
tar -czf storage_backup_$(date +%Y%m%d).tar.gz storage/app/public/products

# Restore
tar -xzf storage_backup_20260630.tar.gz
```

## Monitoring & Maintenance

### Performance Monitoring

**Check response time:**
```bash
curl -o /dev/null -s -w "Time: %{time_total}s\n" https://yourdomain.com
```

**Monitor disk space:**
```bash
df -h
du -sh storage/logs
```

**Monitor database size:**
```sql
SELECT 
    table_schema "Database",
    SUM(data_length + index_length) / 1024 / 1024 "Size (MB)"
FROM information_schema.tables 
WHERE table_schema = "db_uas_nim"
GROUP BY table_schema;
```

### Log Management

**Rotate logs:**
```bash
# Add to cron
0 0 * * 0 cd /path/to/project && php artisan log:clear
```

**Monitor error logs:**
```bash
tail -f storage/logs/laravel.log
```

### Security Updates

**Update dependencies:**
```bash
composer update --no-dev
php artisan migrate
php artisan cache:clear
```

**Check for vulnerabilities:**
```bash
composer audit
```

## Rollback Plan

### Quick Rollback

**1. Keep previous version:**
```bash
# Before deploy
cp -r /var/www/umkm /var/www/umkm_backup

# Rollback
mv /var/www/umkm /var/www/umkm_failed
mv /var/www/umkm_backup /var/www/umkm
```

**2. Database rollback:**
```bash
# Restore from backup
mysql -u username -p db_uas_nim < backup_before_deploy.sql
```

**3. Clear cache:**
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Performance Optimization

### Enable OPcache
```ini
; php.ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
```

### Enable Gzip Compression
```apache
# Apache .htaccess
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>
```

### Browser Caching
```apache
# Apache .htaccess
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

## Security Checklist

- [ ] APP_DEBUG=false di production
- [ ] Strong database password
- [ ] SSL Certificate installed (HTTPS)
- [ ] Firewall configured
- [ ] Regular backups
- [ ] File permissions correct (755/644)
- [ ] Composer dependencies updated
- [ ] Remove .git folder if not needed
- [ ] Hide .env file from web access
- [ ] Disable directory listing

## Contact & Support

Jika ada masalah saat deployment:
1. Check error logs first
2. Verify all steps completed
3. Test in staging environment first
4. Keep backup before any changes

---

**Good Luck with Deployment! 🚀**
