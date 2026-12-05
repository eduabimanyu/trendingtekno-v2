# 📦 Panduan Deploy ke Shared Hosting

Panduan lengkap untuk mendeploy **Vanilla PHP MVC Starter Kit** ke shared hosting (cPanel, Plesk, DirectAdmin, dll).

---

## 📋 Prasyarat

- **PHP 8.2+** (wajib)
- **MySQL 5.7+** / **MariaDB 10.3+**
- **Composer** terinstall di server
- **mod_rewrite** aktif (Apache) / **nginx rewrite** (Nginx)
- Akses **SSH** (direkomendasikan) atau **File Manager** + **Terminal**

---

## 🚀 Metode 1: Deploy Otomatis via SSH (Direkomendasikan)

### 1. Upload Project ke Server

```bash
# Via SCP (dari lokal)
scp -r trendingtekno-v2 user@server:/home/user/

# Atau via Git (jika repo private, gunakan deploy key)
git clone https://github.com/username/trendingtekno-v2.git
cd trendingtekno-v2
```

### 2. Jalankan Script Deploy

**Linux/macOS:**
```bash
chmod +x deploy-shared-hosting.sh
./deploy-shared-hosting.sh
```

**Windows (jika server Windows):**
```cmd
deploy-shared-hosting.bat
```

### 3. Script Akan Melakukan Otomatis:

| Step | Aksi |
|------|------|
| 1 | `composer install --no-dev --optimize-autoloader` |
| 2 | Copy `.env.example` → `.env` (jika belum ada) |
| 3 | Generate `APP_KEY` via `php kit key:generate` |
| 4 | Jalankan migration: `php kit db:migrate` |
| 5 | Jalankan seeder: `php kit db:seed` |
| 6 | Set permission `storage/` dan `bootstrap/cache/` |
| 7 | Clear cache: `php kit cache:clear` |
| 8 | **Buat folder `public/assets/` dan copy asset dari `assets/`** |
| 9 | Verifikasi `public/index.php` dan `public/.htaccess` |

### 4. Konfigurasi Domain

- **Document Root** → arahkan ke folder `public/`
- Contoh: `/home/user/trendingtekno-v2/public`

---

## 🛠 Metode 2: Deploy Manual (Tanpa SSH)

Jika hosting **tidak menyediakan akses SSH**:

### 1. Persiapan di Lokal

```bash
# 1. Install dependency production
composer install --no-dev --optimize-autoloader

# 2. Generate APP_KEY
php kit key:generate

# 3. Build asset (copy ke public/assets)
mkdir -p public/assets
cp -r assets/css public/assets/
cp -r assets/js public/assets/
cp -r assets/images public/assets/ 2>/dev/null || true

# 4. Hapus file dev yang tidak perlu
rm -rf tests/ .git/ .github/ deploy-shared-hosting.sh deploy-shared-hosting.bat
```

### 2. Upload via File Manager / FTP

Upload **seluruh folder project** ke server, **kecuali**:
- `vendor/` (akan di-install di server)
- `storage/logs/`, `storage/cache/`
- `.env` (buat manual di server)

### 3. Di Server (via Terminal cPanel / File Manager)

```bash
# Masuk ke folder project
cd /home/user/trendingtekno-v2

# Install vendor (jika belum upload vendor)
composer install --no-dev --optimize-autoloader

# Setup .env
cp .env.example .env
# EDIT .env dengan kredensial database hosting!

# Generate key
php kit key:generate

# Migration & Seeder
php kit db:migrate
php kit db:seed

# Permission
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/

# Clear cache
php kit cache:clear
```

### 4. Buat `public/assets/` Manual

Jika tidak bisa jalankan script, buat manual:
```bash
mkdir -p public/assets
cp -r assets/css public/assets/
cp -r assets/js public/assets/
```

---

## ⚙️ Konfigurasi `.env` Production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainanda.com
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_database

MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinganda.com
MAIL_PORT=465
MAIL_USERNAME=email@domainanda.com
MAIL_PASSWORD=password_email
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=email@domainanda.com
MAIL_FROM_NAME="Nama Aplikasi"

# OAuth (opsional)
GOOGLE_CLIENT_ID=xxx
GOOGLE_CLIENT_SECRET=xxx
GITHUB_CLIENT_ID=xxx
GITHUB_CLIENT_SECRET=xxx
```

> **PENTING:** `APP_URL` harus sama persis dengan domain (termasuk `https://` dan tanpa trailing slash).

---

## 🌐 Konfigurasi Web Server

### Apache (cPanel / Shared Hosting Biasa)

File `public/.htaccess` sudah disediakan. Pastikan:
- **Document Root** → `public/`
- **mod_rewrite** aktif (biasanya default on)

### Nginx (VPS / Cloud Hosting)

```nginx
server {
    listen 80;
    server_name domainanda.com www.domainanda.com;
    root /home/user/trendingtekno-v2/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(env|git|htaccess) {
        deny all;
    }

    # Cache static assets
    location ~* \.(css|js|png|jpg|jpeg|gif|svg|ico)$ {
        expires 1y;
        add_header Cache-Control "public, no-transform";
    }
}
```

---

## ✅ Checklist Post-Deploy

- [ ] Domain mengarah ke `public/`
- [ ] `.env` sudah diisi kredensial production
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` benar (https://domain.com)
- [ ] Database terkoneksi (test: `php kit db:migrate`)
- [ ] `storage/` writable (permission 775)
- [ ] `public/assets/` terisi CSS/JS
- [ ] HTTPS/SSL aktif (Let's Encrypt / cPanel SSL)
- [ ] Test login, register, dashboard
- [ ] Test upload avatar
- [ ] Test AJAX (login, CRUD admin)

---

## 🔧 Troubleshooting Umum

| Error | Solusi |
|-------|--------|
| **500 Internal Server Error** | Cek `storage/logs/laravel.log` atau error_log Apache |
| **No input file specified** | Document Root salah, harus ke `public/` |
| **CSS/JS 404** | `public/assets/` tidak ada → jalankan script deploy atau copy manual |
| **Database connection failed** | Cek kredensial di `.env`, pastikan user DB punya hak akses |
| **APP_KEY missing** | Jalankan `php kit key:generate` |
| **Permission denied storage** | `chmod -R 775 storage/ bootstrap/cache/` |
| **Class not found** | `composer dump-autoload -o` |
| **Route not found** | Pastikan `mod_rewrite` aktif, `.htaccess` terbaca |

---

## 📁 Struktur Folder Setelah Deploy

```
trendingtekno-v2/
├── app/
├── assets/                 # Source asset (dev)
├── bootstrap/
├── config/
├── database/
├── public/                 # DOCUMENT ROOT
│   ├── index.php           # Entry point (proxy ke ../index.php)
│   ├── .htaccess           # Apache config
│   ├── favicon.svg
│   └── assets/             # GENERATED SAAT DEPLOY
│       ├── css/
│       ├── js/
│       └── images/
├── routes/
├── storage/                # PERMISSION 775
│   ├── logs/
│   ├── cache/
│   └── uploads/
├── vendor/                 # GENERATED: composer install
├── .env                    # BUAT MANUAL / COPY DARI .env.example
├── composer.json
├── composer.lock
├── kit                     # CLI tool
└── index.php               # Main entry point
```

---

## 🔄 Update / Redeploy

```bash
# Pull update terbaru
git pull origin main

# Install dependency baru (jika ada)
composer install --no-dev --optimize-autoloader

# Migration baru (jika ada)
php kit db:migrate

# Clear cache
php kit cache:clear

# Rebuild assets (jika ada perubahan CSS/JS)
rm -rf public/assets
mkdir -p public/assets
cp -r assets/css public/assets/
cp -r assets/js public/assets/
```

---

## 📞 Butuh Bantuan?

- **Issue:** [GitHub Issues](https://github.com/rodrigomarcelo643/vanilla-php-mvc-starterkit/issues)
- **Security:** [Security Advisory](https://github.com/rodrigomarcelo643/vanilla-php-mvc-starterkit/security/advisories/new)
- **Email:** marcelo@mardev.id

---

> **Catatan:** Script deploy (`deploy-shared-hosting.sh` / `.bat`) dirancang untuk **otomatisasi penuh**. Gunakan Metode 1 jika memungkinkan. Metode 2 hanya untuk hosting tanpa SSH.