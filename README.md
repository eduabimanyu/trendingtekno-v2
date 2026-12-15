<div align="center">

![Version](https://img.shields.io/badge/version-2.0_CMS-4F46E5?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)
![REST API](https://img.shields.io/badge/REST_API-JSON-FF6B6B?style=for-the-badge&logo=postman&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-11.x-3F9142?style=for-the-badge&logo=php&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=for-the-badge)

# 📰 TrendingTekno CMS v2

**Portal berita & tren teknologi** — CMS berbasis Vanilla PHP MVC tanpa framework:
artikel, kategori, tag, komentar, banner iklan, menu dinamis, panel admin/super admin,
SEO lengkap (sitemap dinamis + canonical/OG), REST API, dan autentikasi session + OAuth.

[🐙 GitHub](https://github.com/eduabimanyu/trendingtekno-v2) · [📖 Instalasi](#-instalasi-lokalisasi) · [🔍 SEO](#-seo--sitemap) · [🧪 Testing](#-testing)

</div>

---

## 📌 Tentang

**TrendingTekno CMS v2** adalah aplikasi portal berita yang dibangun di atas
[Vanilla PHP MVC Starter Kit](https://github.com/rodrigomarcelo643/php-vanilla-mvc-starterkit)
(karya **MarDev**), lalu dikembangkan menjadi CMS berita lengkap:

- **Situs publik** — beranda, halaman artikel (`/post/{slug}`), arsip kategori & tag,
  pencarian, komentar dengan captcha, halaman about/terms/privacy, menu & banner iklan dinamis.
- **Panel Admin** — dashboard metrik nyata (total berita, views, komentar menunggu,
  tren publikasi, status berita, artikel per kategori, berita terpopuler, aktivitas terakhir),
  CRUD artikel (draft/tayang/arsip, featured & trending, saran SEO otomatis), kategori,
  tag, moderasi komentar, iklan, menu, pengguna, dan pengaturan situs.
- **Panel Super Admin** — kelola akun admin dan overview seluruh pengguna.
- **Autentikasi** — session-based (login, register, lupa/reset password, avatar),
  role-based routing, serta OAuth **Google + GitHub** (opsional).
- **SEO** — `sitemap.xml` dinamis, `robots.txt`, tag `canonical`, `og:url`, `og:type`,
  `og:image` absolut. Panduan lengkap: [`PANDUAN_SEO_SITEMAP.txt`](PANDUAN_SEO_SITEMAP.txt).
- **REST API** — endpoint `/api/*` (JSON) untuk konsumsi eksternal.
- **Zero framework** — struktur MVC transparan (Router, Model, Controller, Middleware)
  yang memudahkan transisi ke Laravel.

### Stack

| Lapisan | Teknologi |
|---|---|
| Backend | PHP 8.0+ (diuji di 8.2), Vanilla MVC |
| Database | MySQL 5.7+ / 8.0 (PDO, prepared statements) |
| Frontend | Tailwind CSS 3 + Alpine.js 3 (CDN, tanpa build step), JavaScript vanilla |
| Auth | Session, bcrypt, OAuth 2.0 (Google + GitHub) |
| Mail | PHPMailer (SMTP) |
| Testing | PHPUnit 11 (unit + feature) |
| Server | Apache/mod_rewrite (XAMPP/Laragon) atau PHP built-in server |

---

## 📁 Struktur Proyek

```
trendingtekno-v2/
├── app/
│   ├── config/            # app, database, mail, oauth (membaca .env)
│   ├── controllers/
│   │   ├── client/        # HomeController, LegalController, SitemapController, CommentController
│   │   ├── admin/         # Dashboard, Post, Category, Tag, Comment, Ad, Menu, Setting, User
│   │   ├── superadmin/    # SuperAdminDashboard, SuperAdminAdmin, SuperAdminUser
│   │   ├── auth/          # Auth, OAuth, Password, Profile
│   │   └── ErrorController.php
│   ├── core/              # Router, Route, Controller, Model, Auth, Session, Database, Mailer
│   ├── helpers/           # helper.php (app_url, url, current_url, extractKeywords, ...)
│   ├── middlewares/       # Auth, Guest, Admin, SuperAdmin
│   ├── models/            # Post, Category, Tag, Comment, Ad, Menu, SiteSetting,
│   │                      # User, Admin, SuperAdmin, PasswordReset
│   └── views/
│       ├── client/        # home, post, category, tag, search, about, blog, docs
│       ├── admin/         # dashboard + posts/ categories/ tags/ comments/ ads/ menus/ users...
│       ├── superadmin/    # dashboard, admins, users, profile, settings
│       ├── auth/ app/     # halaman login/register & panel user
│       ├── components/    # shared/head.php (canonical, og:*), navbar, sidebar, dll.
│       ├── layouts/       # header/footer per role (client, admin, superadmin, app, auth)
│       └── errors/        # 404, 500, dst.
├── routes/
│   ├── web.php            # bootstrap + load semua file rute + dispatch
│   ├── web/               # auth/, client/, admin/, superadmin/, app/ (pages + ajax)
│   └── api.php            # REST API /api/*
├── database/
│   ├── starter.sql        # skema + seed akun (users, admins, super_admins, sessions, ...)
│   └── migrations/        # tabel CMS: posts, categories, tags, ads, menus, comments
├── js/                    # ajax.js, auth.js, avatar.js, theme.js, admin/*, dll.
├── assets/                # CSS & font
├── storage/               # uploads/ (thumbnail, avatar), backups/ (dump SQL), cache/, logs/
├── tests/                 # PHPUnit: unit/ (Router, AuthSession, Helper) + feature/ (Model, Auth)
├── kit_src/               # sumber perintah Kit CLI (commands + installer)
├── kit, kit.bat           # Kit CLI
├── index.php              # entry point (error boundary, headers, CSRF, autoload)
├── server.php             # router untuk PHP built-in server (php kit serve)
├── .env / .env.example    # konfigurasi environment
├── PANDUAN_SEO_SITEMAP.txt# panduan SEO (sitemap, robots, canonical, submit GSC/Bing)
├── DEPLOY_RAILWAY.md      # panduan deploy Railway.app
└── DEPLOY_SHARED_HOSTING.md + deploy-shared-hosting.{sh,bat}
```

---

## ⚙️ Persyaratan

- PHP **8.0+** (dikembangkan & diuji di PHP 8.2)
- MySQL **5.7+** (dikembangkan & diuji di MySQL 8.0)
- Composer
- Apache + **mod_rewrite** (XAMPP / Laragon / WAMP) — *atau* cukup PHP built-in server

---

## 🚀 Instalasi Lokalisasi

```bash
# 1. Clone proyek
git clone https://github.com/eduabimanyu/trendingtekno-v2.git
cd trendingtekno-v2

# 2. Install dependensi (phpmailer + phpunit)
composer install

# 3. Salin & sesuaikan environment
cp .env.example .env
```

Edit `.env`:

```env
APP_NAME="TrendingTekno CMS"
BASE_URL=""                    # "" jika di root, "/subfolder" jika di subfolder

DB_HOST=localhost
DB_NAME=trendingtekno          # nama database Anda
DB_USER=root
DB_PASS=

APP_URL=""                     # "" = auto-detect (disarankan), atau https://domain-anda
```

```bash
# 4. Buat database + tabel dasar + akun seed
php kit db:seed

# 5. Tambahkan tabel CMS (posts, categories, tags, ads, menus, comments)
php kit migrate

# 6. Jalankan server pengembangan
php kit serve localhost 8000
```

Buka **http://localhost:8000** 🎉

> **Alternatif via XAMPP/Laragon:** taruh proyek di `htdocs/`/`www/`, buka
> `http://localhost/trendingtekno-v2` (isi `BASE_URL="/trendingtekno-v2"` di `.env`).

> **Restore data yang sudah ada:** dump tersedia di `storage/backups/*.sql` —
> import dengan `mysql -u root trendingtekno < storage/backups/<file>.sql`.

### Akun Bawaan (seed)

| Role | Email | Password |
|---|---|---|
| Super Admin | `superadmin@starter.com` | acak, dicetak sekali saat seed |
| Admin | `admin@starter.com` | acak, dicetak sekali saat seed |
| User | `alice@example.com` | acak, dicetak sekali saat seed |

> Password akun seed dirotasi otomatis ke password acak kuat saat `php kit db:seed` / `db:fresh` (dicetak sekali di terminal). Untuk import manual `starter.sql`, jalankan `php kit db:seed-passwords` setelahnya. Override lewat `.env`: `SEED_SUPERADMIN_PASSWORD`, `SEED_ADMIN_PASSWORD`, `SEED_USER_PASSWORD` (min. 12 karakter).

---

## 🗄️ Kit CLI

Semua perintah dijalankan lewat `php kit` (Windows: `kit.bat`).

### Database
| Perintah | Fungsi |
|---|---|
| `php kit db:seed` | Buat/import skema + seed dari `database/starter.sql` (nama DB dari `.env`) |
| `php kit db:fresh` | Drop semua tabel lalu seed ulang (konfirmasi `y`) |
| `php kit migrate` | Jalankan migration yang belum jalan |
| `php kit migrate:rollback` | Rollback batch terakhir |

### Server & Debug
| Perintah | Fungsi |
|---|---|
| `php kit serve [host] [port]` | PHP built-in server + router (`server.php`) |
| `php kit route:list` | Daftar semua rute terdaftar |
| `php kit route:test` | Tester endpoint API interaktif di terminal |
| `php kit tinker` | REPL PHP interaktif |
| `php kit cache:clear` / `logs:clear` / `optimize:clear` | Bersihkan cache/log |
| `php kit security:check` | Scan SAST (XSS, SQLi, CSRF, hash, headers) |

### Scaffolding
| Perintah | Fungsi |
|---|---|
| `php kit make:controller [Nama] [--admin] [--resource]` | Generator controller |
| `php kit make:model [Nama] [--resource]` | Generator model |
| `php kit make:view [folder/nama] [--resource]` | Generator view |
| `php kit make:middleware [Nama]` / `make:migration [Nama]` | Generator middleware/migration |

---

## 🗺️ Rute

### Halaman publik
| Method | URI | Keterangan |
|---|---|---|
| GET | `/` | Beranda |
| GET | `/post/{slug}` | Detail artikel |
| GET | `/category/{slug}` | Arsip kategori |
| GET | `/tag/{slug}` | Arsip tag |
| GET | `/search` | Pencarian |
| GET | `/about`, `/terms`, `/privacy` | Halaman statis |
| GET | `/sitemap.xml`, `/robots.txt` | **SEO (dinamis)** |

### Autentikasi & panel
| Method | URI | Keterangan |
|---|---|---|
| GET | `/login`, `/register`, `/forgot-password`, `/reset-password` | Halaman auth |
| POST | `/ajax/login`, `/ajax/register`, `/ajax/logout` | Proses auth (JSON) |
| POST | `/ajax/forgot-password`, `/ajax/reset-password` | Reset password |
| GET | `/oauth/google`, `/oauth/github` (+ `/callback`) | OAuth login |
| GET | `/admin/*` | Panel admin (dashboard, posts, categories, tags, comments, ads, menus, users, settings, profile) |
| GET | `/superadmin/*` | Panel super admin (dashboard, admins, users, settings, profile) |
| GET | `/app/*` | Panel user (home, profile, settings) |
| POST | `/ajax/posts/*`, `/ajax/categories/*`, `/ajax/tags/*`, `/ajax/comments/*`, `/ajax/ads/*`, `/ajax/menus/*`, `/ajax/settings/update`, `/ajax/users/*` | CRUD AJAX (JSON, proteksi CSRF) |

### REST API
| Method | URI | Keterangan |
|---|---|---|
| GET | `/api` / `/api/ping` | Info endpoint / health check |
| POST | `/api/auth/login`, `/register`, `/logout`, `/forgot-password`, `/reset-password` | Auth API |
| GET/POST | `/api/admin/users` (+ `/update`, `/delete`) | Manajemen user (admin) |
| GET/POST | `/api/superadmin/admins` (+ `/update`, `/delete`) | Manajemen admin (superadmin) |
| GET | `/api/superadmin/users`, `/api/admin/dashboard`, `/api/superadmin/dashboard` | Overview |
| GET/POST | `/api/profile`, `/api/profile/avatar`, `/api/profile/update`, `/api/profile/change-password` | Profil |
| GET | `/api/app/home` | Data home user |

> Daftar lengkap: `GET /api` atau `php kit route:list`.

---

## 🔍 SEO & Sitemap

Fitur SEO yang terpasang (semua **dinamis**, tanpa generate manual):

- **`/sitemap.xml`** — dibangun dari database: beranda, halaman statis, semua artikel
  tayang (`lastmod` = `updated_at`), kategori & tag yang punya artikel.
- **`/robots.txt`** — allow publik, blokir area privat (`/admin`, `/api`, `/ajax`,
  `/login`, `/search`, ...), menyertakan URL sitemap.
- **`<link rel="canonical">` + `og:url` + `og:type`** di `<head>` semua halaman
  (self-referencing; parameter `utm_*`/`fbclid`/`gclid` otomatis dibuang).
- **`og:image` absolut** untuk share media sosial.

📖 **Panduan lengkap** (uji di localhost, submit ke Google Search Console & Bing
saat go-live, troubleshooting): lihat [`PANDUAN_SEO_SITEMAP.txt`](PANDUAN_SEO_SITEMAP.txt).

---

## 🧪 Testing

```bash
composer test           # semua suite (77 tes)
composer test:unit      # unit — tidak butuh database (32 tes)
composer test:feature   # feature — butuh MySQL + .env valid (45 tes)

# Atau langsung:
php vendor/phpunit/phpunit/phpunit
php vendor/phpunit/phpunit/phpunit --testsuite Unit
```

| Suite | Tes | Butuh DB | Lokasi |
|---|---|---|---|
| Unit | 32 | ❌ | `tests/unit/` (Router, AuthSession, Helper) |
| Feature | 45 | ✅ | `tests/feature/` (UserModel, AdminModel, AuthValidation) |

> **Catatan:** 8 tes di `tests/unit/RouterTest.php` mengasumsikan `BASE_URL="/starterkit"`,
> sedangkan `.env` proyek ini memakai `BASE_URL=""` (app jalan di root), sehingga tes tersebut
> gagal sampai prefix test disamakan dengan `BASE_URL`. Sisanya (69 tes) berjalan normal.

---

## ☁️ Deployment

Panduan tersedia di dua dokumen:

- [`DEPLOY_RAILWAY.md`](DEPLOY_RAILWAY.md) — deploy ke Railway.app
- [`DEPLOY_SHARED_HOSTING.md`](DEPLOY_SHARED_HOSTING.md) — shared hosting (cPanel),
  termasuk script `deploy-shared-hosting.sh` / `.bat`

Checklist singkat saat go-live:

1. Set `DB_*`, `BASE_URL`, dan (opsional) `APP_URL` di `.env` production
2. `php kit migrate` di server
3. Pastikan HTTPS aktif
4. Cek `https://domain/sitemap.xml` & `/robots.txt`
5. Submit sitemap ke Google Search Console & Bing (lihat `PANDUAN_SEO_SITEMAP.txt`)

---

## 📄 Dokumentasi Lain

| File | Isi |
|---|---|
| [`PANDUAN_SEO_SITEMAP.txt`](PANDUAN_SEO_SITEMAP.txt) | Panduan SEO lengkap (localhost → go-live) |
| [`DEPLOY_RAILWAY.md`](DEPLOY_RAILWAY.md) | Deploy ke Railway |
| [`DEPLOY_SHARED_HOSTING.md`](DEPLOY_SHARED_HOSTING.md) | Deploy shared hosting |
| [`CHANGELOG.md`](CHANGELOG.md) | Riwayat perubahan |
| [`CONTRIBUTING.md`](CONTRIBUTING.md) | Kontribusi |
| [`SECURITY.md`](SECURITY.md) | Kebijakan keamanan |
| [`.agent/context/project.md`](.agent/context/project.md) | Peta proyek untuk AI assistant |

---

## 📄 Lisensi

Proyek ini berlisensi **MIT** — lihat [LICENSE](LICENSE).

Dibangun di atas [Vanilla PHP MVC Starter Kit](https://github.com/rodrigomarcelo643/php-vanilla-mvc-starterkit)
oleh **[MarDev](https://github.com/rodrigomarcelo643)**, dikembangkan menjadi
**TrendingTekno CMS v2** — portal berita teknologi.

