# Pasukan Hudang Berang (怒醒军团) — Company Profile + Panel Admin

> **Awaken. Innovate. Lead the Future.**

Website company profile 3 bahasa (Indonesia, English, 中文) dengan panel admin untuk mengubah konten dan tampilan tanpa coding.

**Stack:** Laravel 12 · PHP 8.2+ · MySQL/MariaDB · Blade · Tailwind CSS 3 (Vite) · Alpine.js · SortableJS · TinyMCE · Intervention Image 3

---

## Fitur

**Website publik**
- Beranda one-page: Hero, Tentang, Layanan (2 divisi), Keunggulan, Alur Kerja, Portofolio (filter + modal), Paket Harga (tab + pesan WhatsApp otomatis), Testimoni (slider), FAQ (accordion), CTA, Kontak (form + Maps)
- Halaman detail portofolio (`/portofolio/{slug}`) dengan galeri + lightbox
- Blog (`/blog`, `/blog/{slug}`)
- 3 bahasa (switcher di navbar, disimpan di session, juga bisa lewat `?lang=en`). Konten kosong otomatis memakai versi Indonesia
- SEO: meta & Open Graph dinamis, hreflang, `sitemap.xml`, `robots.txt`, JSON-LD (Organization, FAQPage, BlogPosting)
- Tombol WhatsApp melayang, animasi fade-up, navbar blur saat scroll, mobile-first

**Panel admin (`/admin`)**
- Dashboard, Pengaturan Umum, **Pengaturan Tampilan** (warna, font, hero, statistik, urutan & visibilitas section via drag & drop), Tentang Kami
- CRUD: Layanan, Paket Harga, Portofolio (+ galeri), Keunggulan, Alur Kerja, Testimoni, FAQ, Blog (TinyMCE)
- Pesan masuk (tandai dibaca, hapus, balas via WhatsApp/email), Akun (profil & password)
- Pencarian + pagination, toast, konfirmasi hapus, preview gambar, gambar otomatis di-resize & dikonversi ke WebP

**Keamanan:** middleware `auth` + `admin`, tanpa registrasi publik, CSRF, rate limit login & form kontak, honeypot + jebakan waktu anti-spam, validasi tipe/ukuran file, input warna/font di-whitelist, embed Maps hanya dari domain Google.

---

## Instalasi lokal

```bash
composer install
npm install
cp .env.example .env          # atur DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed    # tabel + data contoh lengkap 3 bahasa
php artisan storage:link
npm run build                 # atau: npm run dev
php artisan serve
```

Login admin: **http://127.0.0.1:8000/admin/login**

| Email | Password |
|---|---|
| `admin@pasukanhb.co.id` | `password` |

> ⚠️ **Wajib ganti password** setelah login pertama (menu **Akun**). Dashboard menampilkan peringatan selama password default masih dipakai.

**Logo:** taruh file logo Anda di `public/images/logo.png`. Selama file itu belum ada, website memakai logo sementara `public/images/logo.svg`. Logo juga bisa diganti dari **Pengaturan Umum** di admin.

**Tes:** `php artisan test`

---

## Deploy ke cPanel (tanpa Node.js)

Hasil build CSS/JS (`public/build`) **sudah ikut di-commit**, jadi server tidak perlu Node. Setiap mengubah tampilan/JS, jalankan `npm run build` di komputer lokal lalu upload ulang folder `public/build`.

### 1. Siapkan file di lokal

```bash
composer install --no-dev --optimize-autoloader
npm run build
```

Kompres seluruh folder project menjadi `.zip`, **kecuali** `node_modules`, `.env`, dan `public/storage` (symlink).
Folder `vendor` ikut di-upload bila hosting tidak punya Composer/Terminal.

### 2. Upload

1. Buka **File Manager** cPanel. Upload zip ke folder **di luar** `public_html`, misalnya `/home/USERNAME/pasukanhb`, lalu **Extract**.
2. Struktur akhirnya:
   ```
   /home/USERNAME/
   ├── pasukanhb/          ← seluruh project Laravel
   │   ├── app/ … vendor/
   │   └── public/
   └── public_html/
   ```

### 3. Database

1. cPanel → **MySQL® Databases**: buat database + user, lalu tambahkan user ke database dengan **ALL PRIVILEGES**.
2. Catat nama database, user, dan password (di cPanel biasanya berprefix, mis. `USERNAME_pasukanhb`).

### 4. File `.env`

Salin `.env.example` menjadi `.env` di folder project, lalu ubah:

```dotenv
APP_NAME="Pasukan Hudang Berang"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainanda.com
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=USERNAME_pasukanhb
DB_USERNAME=USERNAME_user
DB_PASSWORD=passwordAnda

FILESYSTEM_DISK=public
SESSION_DRIVER=database
CACHE_STORE=database

# Opsional, untuk fitur "Lupa password"
MAIL_MAILER=smtp
MAIL_HOST=mail.domainanda.com
MAIL_PORT=465
MAIL_USERNAME=no-reply@domainanda.com
MAIL_PASSWORD=...
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=no-reply@domainanda.com
```

> `APP_ENV=production` penting: `robots.txt` baru mengizinkan Google mengindeks situs pada mode production.

### 5. Arahkan domain ke folder `public`

**Opsi A — disarankan (ubah Document Root):**
cPanel → **Domains** → *Manage* domain → ubah **Document Root** menjadi `pasukanhb/public`. Selesai, lanjut ke langkah 6.

**Opsi B — jika Document Root tidak bisa diubah (wajib `public_html`):**
1. Pindahkan **isi** folder `pasukanhb/public/` (termasuk `.htaccess`, `build/`, `images/`, `index.php`) ke `public_html/`.
2. Edit `public_html/index.php`, ganti path menjadi:
   ```php
   if (file_exists($maintenance = __DIR__.'/../pasukanhb/storage/framework/maintenance.php')) {
       require $maintenance;
   }

   require __DIR__.'/../pasukanhb/vendor/autoload.php';

   /** @var Application $app */
   $app = require_once __DIR__.'/../pasukanhb/bootstrap/app.php';

   $app->usePublicPath(__DIR__);

   $app->handleRequest(Request::capture());
   ```

### 6. Jalankan perintah Artisan

Lewat cPanel → **Terminal** (atau SSH):

```bash
cd ~/pasukanhb
php artisan key:generate --force
php artisan migrate --seed --force
php artisan storage:link
php artisan optimize
```

> Gunakan PHP 8.2+ (cPanel → **MultiPHP Manager** / *Select PHP Version*). Aktifkan ekstensi `gd`, `fileinfo`, `pdo_mysql`, `mbstring`, `intl`.
> Jika perintah `php` di Terminal versi lama, pakai path lengkap, mis. `/opt/cpanel/ea-php82/root/usr/bin/php artisan ...`.

**Tidak ada Terminal/SSH?** Jalankan `php artisan migrate --seed` di komputer lokal, ekspor database lewat phpMyAdmin lokal, lalu **Import** ke phpMyAdmin hosting. Upload juga isi `storage/app/public/` (gambar contoh hasil seeder).

### 7. Storage link & fallback

- `php artisan storage:link` membuat `public/storage` → `storage/app/public`. Untuk **Opsi B**, buat link `public_html/storage` → `/home/USERNAME/pasukanhb/storage/app/public` (lewat Terminal: `ln -s ~/pasukanhb/storage/app/public ~/public_html/storage`).
- **Jika symlink tidak didukung hosting**, tidak perlu melakukan apa-apa: aplikasi otomatis mendeteksi tidak adanya folder `public/storage` dan melayani gambar lewat route `/media/{path}`.

### 8. Izin folder & cek akhir

- Pastikan `storage/` dan `bootstrap/cache/` writable (755/775).
- Buka `https://domainanda.com`, lalu `https://domainanda.com/admin/login` → **segera ganti password admin**.
- Lengkapi **Pengaturan Umum** (WhatsApp, email, alamat, sosial media, Google Analytics) dan unggah logo.
- Daftarkan `https://domainanda.com/sitemap.xml` di Google Search Console.

### Update berikutnya

1. Di lokal: `npm run build` (jika ada perubahan tampilan) dan commit.
2. Upload file yang berubah (termasuk `public/build`).
3. Di server: `php artisan migrate --force && php artisan optimize`.

---

## Struktur penting

| Lokasi | Isi |
|---|---|
| `config/site.php` | Bahasa, daftar section beranda, pilihan font, kategori, pengaturan gambar |
| `app/helpers.php` | `setting()`, `setting_t()`, `media_url()`, `wa_link()`, `home_sections()` |
| `app/Models/Setting.php` | Setting key-value dengan cache (`Cache::rememberForever`, otomatis di-flush saat disimpan) |
| `app/Models/Concerns/HasTranslations.php` | `$model->t('title')` — kolom `title_id/en/zh` dengan fallback ke Indonesia |
| `app/Services/ImageService.php` | Resize + konversi WebP |
| `lang/{id,en,zh}/site.php` | Teks statis UI |
| `resources/views/home/sections/` | Satu file per section beranda |
| `resources/views/admin/` | Halaman panel admin |
| `database/seeders/` | Data contoh 3 bahasa |

### Menambah bahasa baru
1. Tambah kode di `config/site.php` → `locales`.
2. Buat migration yang menambah kolom `*_{kode}` pada tabel konten.
3. Salin `lang/en/site.php` ke `lang/{kode}/site.php` dan terjemahkan.
