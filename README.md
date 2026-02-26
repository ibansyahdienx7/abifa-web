<p align="center">
  <img src="https://abifateknikindonesia.com/assets/img/iconlogo.png" alt="PT. Abifa Teknik Indonesia" width="80" height="80" />
  &nbsp;&nbsp;
  <strong>PT. Abifa Teknik Indonesia</strong>
</p>

# PT Abifa Teknik Indonesia — Website

Website perusahaan untuk **LIMS (Laboratory Information Management System)**, layanan konsultasi GxP, Computer System Validation (CSV), CQV, dan training untuk industri farmasi, biopharmaceutical, serta food & beverages.

---

## 📋 Daftar Isi

- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Struktur Proyek](#-struktur-proyek)
- [Fitur](#-fitur)
- [SEO & Google](#-seo--google)
- [Email](#-email)
- [Database](#-database)
- [Deployment](#-deployment)

---

## 🔧 Persyaratan Sistem

| Requirement | Version |
|-------------|---------|
| PHP | ^8.2 |
| Composer | ^2.0 |
| Node.js | ^18+ (untuk Vite/asset) |
| Database | PostgreSQL / MySQL |
| Extensions | BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML |

---

## 🚀 Instalasi

### 1. Clone repository

```bash
git clone <repository-url> abifa
cd abifa
```

### 2. Install dependensi PHP

```bash
composer install
```

### 3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi database

Edit `.env` dan sesuaikan:

```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=abifa
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Migrasi database

```bash
php artisan migrate
```

### 6. Install dependensi Node (opsional, untuk development)

```bash
npm install
npm run build:scss
```

---

## ⚙️ Konfigurasi

### Variabel Environment Penting

| Variable | Deskripsi | Contoh |
|----------|-----------|--------|
| `APP_URL` | URL website | `https://abifateknik.co.id` |
| `APP_LOCALE` | Bahasa default | `id` / `en` |
| `APP_WHATSAPP` | Nomor WhatsApp (62xxx) | `6281283803024` |
| `APP_ADDRESS` | Alamat kantor | `INFINITI OFFICE, ...` |
| `APP_EMAIL` | Email utama | `info@abifateknik.co.id` |
| `APP_LONGLAT` | Koordinat peta (lat,lng) | `-6.1750,106.7920` |
| `MAIL_*` | Konfigurasi SMTP | Lihat [Email](#-email) |
| `GOOGLE_SITE_VERIFICATION` | Kode verifikasi Search Console | `abcdef...` |
| `GOOGLE_ADSENSE_ID` | Publisher ID AdSense | `ca-pub-xxx` |

### Storage & Symlink

```bash
php artisan storage:link
```

---

## ▶️ Menjalankan Aplikasi

### Development

```bash
php artisan serve
```

Akses: `http://localhost:8000`

### Queue (untuk email)

Jika email di-queue (`QUEUE_CONNECTION=database`):

```bash
php artisan queue:work
```

### Production

- Pastikan `APP_DEBUG=false` dan `APP_ENV=production`
- Set document root ke folder `public/`
- Jalankan `php artisan config:cache` dan `php artisan route:cache`

---

## 📁 Struktur Proyek

```
abifa/
├── app/
│   ├── Http/Controllers/Web/
│   │   ├── ContactController.php    # Form contact
│   │   ├── FeedbackController.php  # Form feedback + ticketing
│   │   ├── HomeController.php      # Halaman utama
│   │   ├── SitemapController.php   # sitemap.xml
│   │   └── TestimonialController.php
│   ├── Mail/
│   │   ├── ContactFormMail.php
│   │   ├── ContactConfirmationMail.php
│   │   ├── FeedbackMail.php
│   │   └── FeedbackConfirmationMail.php
│   └── Models/Api/
│       ├── MasterTicketing.php     # Feedback ticketing
│       ├── LsMDocument.php        # Lampiran feedback
│       └── SmSPrefrensi.php        # Prefix/suffix nomor
├── config/
│   └── app.php                     # brand, address, google_* 
├── lang/
│   ├── en/messages.php
│   └── id/messages.php
├── resources/views/
│   ├── layout/
│   │   ├── head.blade.php          # SEO, meta, schema
│   │   ├── header.blade.php
│   │   ├── footer.blade.php
│   │   ├── chat-widget.blade.php   # Live chat AI assistant
│   │   └── layout.blade.php
│   ├── page/
│   │   ├── content.blade.php       # Router konten
│   │   ├── contact.blade.php
│   │   ├── feedback.blade.php
│   │   └── ...
│   └── emails/
├── routes/
│   └── web.php
└── public/
    └── assets/
```

---

## ✨ Fitur

### Halaman Publik

| Route | Deskripsi |
|-------|-----------|
| `/` | Home — Hero, sections, testimonials |
| `/about` | Tentang perusahaan |
| `/features` | Fitur LIMS |
| `/services` | Daftar layanan |
| `/services/lims` | Detail LIMS (Product schema) |
| `/services/gxp-consultation` | GxP Consultation |
| `/services/csv` | Computer System Validation |
| `/services/training` | Training Program |
| `/services/cqv-audit` | CQV & Audit |
| `/services/pharmaceutical` | LIMS Farmasi |
| `/services/biopharmaceutical` | LIMS Biopharma |
| `/services/food-beverages` | LIMS F&B |
| `/pricing` | Harga & paket |
| `/contact` | Kontak + peta Leaflet |
| `/feedback` | Form feedback + upload file |
| `/legal` | Legal overview |
| `/privacy-policy` | Kebijakan privasi |
| `/cookie` | Kebijakan cookie |
| `/terms-of-use` | Syarat & ketentuan |

### Live Chat AI Assistant

- **Widget**: Tombol chat mengambang di kanan bawah (semua halaman)
- **AI**: AICC API (opsional) atau rule-based FAQ untuk LIMS, GxP, CSV, kontak
- **Storage**: `chat_conversations` + `chat_messages`
- **Env**: `AICC_API_KEY` (opsional — tanpa ini menggunakan respons FAQ). Buat key: https://api.ai.cc/console/token
- **Routes**: `POST /chat/send`, `GET /chat/history`

### Form & Email

- **Contact**: Form pesan → email ke admin + konfirmasi ke pengirim
- **Feedback**: Form + lampiran file → ticketing (MasterTicketing) + email ke admin + konfirmasi
- **Testimonial**: Submit testimonial (perlu approval)

### Ticketing (Feedback)

- Nomor tiket: `PREFIX/DDMMYY/SEQ` (dari `sm_s_prefrensi`)
- Lampiran disimpan di `storage/app/public/feedback/`
- Docno: `DDMMYY001`, `DDMMYY002`, ...

### Multilingual

- Bahasa: Indonesia (id), English (en)
- Switch via `/locale/{id|en}`

---

## 🔍 SEO & Google

### Sitemap & Robots

- **Sitemap**: `https://domain.com/sitemap.xml` — semua halaman menu
- **Robots**: `https://domain.com/robots.txt` — dinamis, referensi sitemap

### AI Chat SEO

- **SoftwareApplication** schema untuk AI Assistant Chat (discovery di Google)
- **FAQPage** schema dengan Q&A umum (LIMS, GxP, kontak, AI chat) → potensi rich results
- **Keywords**: AI assistant LIMS, chat bot konsultasi LIMS, live chat PT Abifa
- **noscript** fallback dengan deskripsi untuk crawler

### Schema.org (JSON-LD)

- **Organization**: Nama, logo, alamat, contact
- **WebSite**: Publisher, bahasa
- **Product** (halaman LIMS): Untuk pencarian "penjualan LIMS"
- **Service** (halaman LIMS): Penjualan & implementasi LIMS Indonesia
- **BreadcrumbList**: Halaman service detail

### Verifikasi

1. **Google Search Console**: Set `GOOGLE_SITE_VERIFICATION` di `.env`
2. **Google AdSense**: Set `GOOGLE_ADSENSE_ID` di `.env`
3. Submit sitemap di Search Console: `https://domain.com/sitemap.xml`

---

## 📧 Email

### Konfigurasi SMTP (.env)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your@gmail.com
MAIL_FROM_NAME="PT. Abifa Teknik Indonesia"
MAIL_CONTACT_TO=admin@example.com
```

### Development (log ke file)

```env
MAIL_MAILER=log
```

Email akan tersimpan di `storage/logs/laravel.log`.

---

## 🗄️ Database

### Tabel Utama

| Tabel | Deskripsi |
|------|-----------|
| `chat_conversations` | Sesi percakapan live chat AI |
| `chat_messages` | Pesan user & AI assistant |
| `master_ticketing` | Data feedback/ticket |
| `ls_m_document` | Lampiran feedback |
| `sm_s_prefrensi` | Prefix/suffix nomor (branchcode, tranidx) |
| `testimonials` | Testimonial (approval) |

### Master Ticketing

- `priority`: `low`, `medium`, `high`, `critical` (lowercase)
- `number_master_ticketing`: Format dari `sm_s_prefrensi`

---

## 🚢 Deployment

### Checklist Production

1. `APP_DEBUG=false`, `APP_ENV=production`
2. `php artisan config:cache`
3. `php artisan route:cache`
4. `php artisan view:cache`
5. `php artisan storage:link`
6. Set permission: `storage/`, `bootstrap/cache/` writable
7. Web server document root → `public/`

### Build Assets

```bash
npm run build:scss
```

Output: `public/assets/css/main.min.css`

---

## 📄 Lisensi

MIT License

---

## 📞 Kontak

**PT Abifa Teknik Indonesia**  
INFINITI OFFICE, PERMATA REGENCY D/37, Jakarta Barat, Indonesia  
Email: info@abifateknik.co.id
