# 🚂 Panduan Deploy ke Railway.app (Gratis $5/bulan, No Kartu Kredit)

**Railway.app** = Platform modern, deploy dari GitHub, auto-detect PHP, managed MySQL, **gratis $5 credit/bulan** (cukup untuk hobby/small project), login pakai GitHub saja.

---

## 📋 Prasyarat

- **Akun GitHub** (repo sudah di-push)
- **Email** untuk verifikasi Railway
- **Tidak perlu kartu kredit** (free tier $5/bulan)

---

## 🚀 Step-by-Step Deploy

### 1. Push Repo ke GitHub (Sudah dilakukan)
```bash
# Pastikan repo sudah di GitHub: https://github.com/USERNAME/trendingtekno-v2
git push origin master
```

### 2. Daftar Railway
1. Buka: https://railway.app
2. Klik **"Login"** → **"Login with GitHub"**
3. Authorize Railway akses repo
4. Verifikasi email

### 3. Buat Project Baru
1. Dashboard → **"New Project"**
2. **"Deploy from GitHub repo"**
3. Pilih repo: **`trendingtekno-v2`**
4. Klik **"Deploy Now"**

### 4. Railway Auto-Detect PHP
Railway akan otomatis:
- Deteksi `composer.json` → **PHP project**
- Install dependencies: `composer install --no-dev --optimize-autoloader`
- Deteksi `index.php` di root → **Document root: `/`**
- **Tapi project ini butuh document root `public/`** → perlu config

### 5. Config Document Root (WAJIB)

**Cara 1: Via Railway Dashboard (Mudah)**
1. Pilih service `trendingtekno-v2` → **Settings**
2. **Build & Deploy** → **Document Root** → isi: `public`
3. Save → Auto redeploy

**Cara 2: Via `railway.json` (Recommended - di repo)**
Buat file `railway.json` di root project:
```json
{
  "$schema": "https://railway.app/railway.schema.json",
  "build": {
    "builder": "NIXPACKS"
  },
  "deploy": {
    "startCommand": "php -S 0.0.0.0:$PORT -t public",
    "healthcheckPath": "/",
    "healthcheckTimeout": 300,
    "restartPolicyType": "ON_FAILURE",
    "restartPolicyMaxRetries": 10
  }
}
```
Commit & push → Railway auto-redeploy dengan config benar.

### 6. Tambah Database MySQL
1. Project dashboard → **New** → **Database** → **MySQL**
2. Tunggu provisioning (1-2 menit)
3. Klik database → **Connect** → copy **Internal URL** (format: `mysql://user:pass@host:port/db`)
4. **Variables** tab → copy semua `MYSQL_*` variables

### 7. Set Environment Variables
Di service `trendingtekno-v2` → **Variables** → **Add Variable**:

| Variable | Value | Catatan |
|----------|-------|---------|
| `APP_ENV` | `production` | |
| `APP_DEBUG` | `false` | |
| `APP_URL` | `https://xxx.up.railway.app` | Dapat setelah deploy pertama |
| `APP_KEY` | `base64:xxx` | Generate di bawah |
| `DB_CONNECTION` | `mysql` | |
| `DB_HOST` | `${{MYSQLHOST}}` | Dari MySQL service |
| `DB_PORT` | `${{MYSQLPORT}}` | Dari MySQL service |
| `DB_DATABASE` | `${{MYSQLDATABASE}}` | Dari MySQL service |
| `DB_USERNAME` | `${{MYSQLUSER}}` | Dari MySQL service |
| `DB_PASSWORD` | `${{MYSQLPASSWORD}}` | Dari MySQL service |
| `MAIL_MAILER` | `smtp` | |
| `MAIL_HOST` | `smtp.gmail.com` | Atau provider lain |
| `MAIL_PORT` | `587` | |
| `MAIL_USERNAME` | `email@gmail.com` | |
| `MAIL_PASSWORD` | `app_password` | App password, bukan password biasa |
| `MAIL_ENCRYPTION` | `tls` | |
| `MAIL_FROM_ADDRESS` | `email@gmail.com` | |
| `MAIL_FROM_NAME` | `TrendingTekno` | |

**Generate APP_KEY:**
```bash
# Di lokal:
php kit key:generate
# Copy output → paste ke APP_KEY di Railway Variables
```

### 8. Deploy & Migration
1. Railway auto-redeploy setelah set variables
2. Buka **Logs** → tunggu sampai "Application ready"
3. Buka URL Railway (contoh: `https://trendingtekno-v2.up.railway.app`)
4. **Jalankan Migration** (via Railway Shell):
   - Service → **Shell** → klik **"Connect"**
   - Di terminal:
   ```bash
   php kit db:migrate
   php kit db:seed
   ```

### 9. Custom Domain (Opsional)
1. Service → **Settings** → **Domains** → **Custom Domain**
2. Masukkan domain: `trendingtekno.com`
3. Ikuti instruksi DNS (CNAME ke `xxx.up.railway.app`)
4. SSL otomatis via Let's Encrypt

---

## 🔧 File Config Tambahan (Recommended)

### `railway.json` (Simpan di root repo)
```json
{
  "$schema": "https://railway.app/railway.schema.json",
  "build": {
    "builder": "NIXPACKS"
  },
  "deploy": {
    "startCommand": "php -S 0.0.0.0:$PORT -t public",
    "healthcheckPath": "/",
    "healthcheckTimeout": 300,
    "restartPolicyType": "ON_FAILURE",
    "restartPolicyMaxRetries": 10
  }
}
```

### `.railwayignore` (Opsional - exclude file tidak perlu)
```
.git
.github
tests
storage/logs/*
storage/cache/*
.env.example
.env.production
DEPLOY_*.md
README.md
CHANGELOG.md
CODE_OF_CONDUCT.md
CONTRIBUTING.md
LICENSE
SECURITY.md
VISUALS.md
phpunit.xml
deploy-shared-hosting.sh
deploy-shared-hosting.bat
clear_cache.php
install_composer.php
fix_env.php
test_env.php
server.php
kit.bat
```

---

## 💰 **Estimasi Biaya Railway**

| Resource | Free Tier | Project Usage | Cost |
|----------|-----------|---------------|------|
| **Credit/bulan** | $5 | ~$1-3 | **Gratis** |
| **PHP Service** | 512MB RAM, 1 vCPU | 1 service | Termasuk |
| **MySQL** | 1GB storage, 128MB RAM | 1 database | Termasuk |
| **Network** | 100GB egress | < 10GB | Termasuk |
| **Custom Domain** | Gratis | 1 domain | Gratis |

> **$5/bulan cukup untuk:** 1 PHP service + 1 MySQL + low-medium traffic.

---

## 🛠 **Commands Berguna (Railway Shell)**

```bash
# Migration
php kit db:migrate

# Seeder
php kit db:seed

# Clear cache
php kit cache:clear

# Generate key (kalau lupa)
php kit key:generate

# Check status
php kit route:list

# Test database connection
php -r "require 'vendor/autoload.php'; \$db = new PDO('mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); echo 'Connected!';"
```

---

## 🔄 **Auto-Deploy (CI/CD)**

Setiap `git push origin master` → **Railway auto-redeploy**.

**Workflow:**
```bash
# 1. Edit code di lokal
# 2. Commit & push
git add .
git commit -m "feat: tambah fitur baru"
git push origin master
# 3. Railway otomatis build & deploy
# 4. Cek logs di dashboard
```

---

## ⚠️ **Troubleshooting Umum**

| Error | Solusi |
|-------|--------|
| **"No start command"** | Set `startCommand` di `railway.json` atau Settings → Document Root = `public` |
| **500 Internal Server** | Cek Logs → biasanya `.env` salah atau migration belum jalan |
| **Database connection failed** | Pastikan variables `MYSQL*` sudah di-reference dengan benar (`${{MYSQLHOST}}` dll) |
| **APP_KEY missing** | Generate di lokal → set di Variables |
| **Permission denied storage** | Railway handle otomatis, tapi kalau error: `chmod -R 775 storage bootstrap/cache` di Shell |
| **Composer timeout** | Tambah `COMPOSER_MEMORY_LIMIT=-1` di Variables |
| **Build failed** | Cek Logs → biasanya missing PHP extension (gd, zip, bcmath) → Railway NIXPACKS biasanya auto-install |

---

## 📋 **Checklist Go-Live Railway**

- [ ] Repo di GitHub: `trendingtekno-v2`
- [ ] Railway project created & connected to GitHub
- [ ] `railway.json` added dengan `startCommand` benar
- [ ] Document Root = `public` (via Settings atau railway.json)
- [ ] MySQL database added
- [ ] Environment variables all set (termasuk `APP_KEY`)
- [ ] First deploy success (cek Logs)
- [ ] Migration & seeder jalan via Shell
- [ ] Test: Home, Login, Register, Dashboard
- [ ] Custom domain (opsional) configured
- [ ] SSL/HTTPS working

---

## 🎯 **Keuntungan Railway vs Lainnya**

| Fitur | Railway | Render | Helipod | InfinityFree |
|-------|---------|--------|---------|--------------|
| **CLI/Shell** | ✅ Full | ✅ | ✅ | ❌ |
| **Composer auto** | ✅ | ✅ | ✅ | ❌ |
| **MySQL managed** | ✅ | ✅ (90 hari gratis) | ✅ | ✅ |
| **Custom domain + SSL** | ✅ Gratis | ✅ Gratis | ✅ Gratis | ✅ Gratis |
| **Auto-deploy GitHub** | ✅ | ✅ | ✅ | ❌ |
| **Pembayaran** | $5 credit/bln (GitHub login) | Gratis tier (sleep) | QRIS/Transfer | Gratis (limited) |
| **Server location** | US/EU/Asia | US/EU | **Jakarta** | US |

---

## 📞 **Referensi Cepat**

| Link | Fungsi |
|------|--------|
| https://railway.app | Dashboard |
| https://docs.railway.app | Dokumentasi resmi |
| https://railway.app/templates | Template siap pakai |
| `railway login` | CLI login (opsional) |
| `railway link` | Link project lokal ke Railway |

---

## ✅ **Next Steps Setelah Deploy**

1. **Monitor usage** di Dashboard → Usage (jaga < $5/bln)
2. **Setup uptime monitoring** (UptimeRobot gratis)
3. **Backup database** berkala (Railway otomatis backup harian)
4. **Scale up** kalau traffic naik (upgrade plan)

---

**Butuh bantuan setup step-by-step?** Bisa lanjut di sini — saya bantu config variables, migration, dll via chat.