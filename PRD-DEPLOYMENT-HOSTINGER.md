# PRD Deployment — Website Arafaire Employment Agency ke Hostinger via GitHub

Dokumen ini berisi analisis kebutuhan server (**Shared/Cloud Hosting vs VPS**) serta panduan langkah demi langkah deployment aplikasi **Arafaire Employment Agency** (Laravel 9.19 + Inertia.js + Vue 3 + Vite + MySQL) ke **Hostinger** menggunakan **GitHub**.

---

## 1. Apakah Perlu VPS atau Cukup Shared/Cloud Hosting?

### Kesimpulan Singkat
**Tidak wajib VPS.** Website ini sudah dapat berjalan dengan baik di **Hostinger Business Web Hosting / Cloud Startup**, **selama** paket yang dipilih menyediakan:
1. **PHP 8.1 atau 8.2** dengan ekstensi aktif: `gd`, `mbstring`, `pdo_mysql`, `zip`, `bcmath`, `xml`, `fileinfo`, `openssl`, `tokenizer`.
2. **Akses SSH** (untuk menjalankan `composer install`, `php artisan migrate`, dan cache Laravel).
3. **Cron Jobs** di hPanel (untuk menjalankan `php artisan schedule:run` agar command `clients:expire` berjalan otomatis setiap jam).
4. **SSL / HTTPS** aktif.

### Perbandingan Hostinger Web/Cloud Hosting vs VPS

| Kriteria | Business / Cloud Hosting (hPanel) | VPS Hostinger (KVM 1 / KVM 2) |
|---|---|---|
| Kemudahan setup | Sangat mudah (panel siap pakai) | Perlu setup Ubuntu, Nginx, PHP-FPM, MySQL, SSL |
| Cocok untuk sistem Arafaire saat ini? | **Ya, sudah cukup** | Sangat disarankan jika traffic tinggi / butuh performa maksimal |
| Build Vite (`npm run build`) | Sebaiknya build di lokal lalu push ke GitHub | Bisa build langsung di server |
| PHP OPcache & tuning performa | Dikelola Hostinger | Bisa dikonfigurasi penuh (lebih cepat & responsif) |
| Cron Job (`clients:expire`) | Tersedia di hPanel | Tersedia via `crontab -e` |

> **Rekomendasi**: Jika ingin cepat online dan minim maintenance server, gunakan **Hostinger Business / Cloud Hosting**. Jika mengutamakan kecepatan akses maksimal, kontrol penuh server, dan rencana skala besar, gunakan **Hostinger VPS (KVM 1 / KVM 2)**.

---

## 2. Persiapan Project di Lokal & GitHub

Sebelum mengunggah ke Hostinger, lakukan langkah berikut di komputer lokal:

1. **Build Aset Production (Vite)**
   Karena shared hosting sering membatasi RAM/eksekusi Node.js, build aset frontend di lokal terlebih dahulu:
   ```bash
   npx vite build
   ```
   Pastikan folder `public/build/` tidak di-ignore di `.gitignore` jika ingin langsung dipakai lewat `git pull` di Shared Hosting.

2. **Pastikan File Sensitif Tidak Masuk GitHub**
   Periksa `.gitignore` agar selalu mengecualikan:
   - `.env`
   - `vendor/`
   - `node_modules/`
   - `storage/*.key`
   - `storage/logs/*.log`

3. **Push Kode Terbaru ke GitHub**
   ```bash
   git status
   git add .
   git commit -m "chore: prepare production build for deployment"
   git push origin main
   ```

---

## 3. Tata Cara Deployment di Hostinger Shared / Cloud Hosting (hPanel + GitHub)

### Langkah 1 — Buat Database MySQL di hPanel
1. Login ke **Hostinger hPanel** → pilih **Databases → Management**.
2. Buat Database baru (misal `u123456_arafaire`), Username, dan Password yang kuat.
3. Catat nama database, username, dan password tersebut untuk file `.env`.

### Langkah 2 — Hubungkan Repository GitHub ke Hostinger
**Opsi A — Lewat Menu Git di hPanel (Repository Publik/Terhubung):**
1. Buka **hPanel → Advanced → Git**.
2. Masukkan URL repository GitHub Anda (`https://github.com/username/arafaire.git`) dan branch (`main`).
3. Jika repository **Private**, klik **Generate SSH Key** di hPanel, lalu salin public key ke **GitHub → Settings → Deploy Keys** (centang *Allow write access* hanya jika perlu; untuk pull cukup read-only).
4. Set direktori tujuan (misal `arafaire`, di luar `public_html` atau di dalam folder domain).
5. Klik **Create** lalu **Deploy**.

**Opsi B — Lewat Terminal SSH:**
1. Aktifkan SSH di **hPanel → Advanced → SSH Access**.
2. Login ke SSH dari terminal komputer Anda:
   ```bash
   ssh -p 65002 u123456@IP_SERVER_HOSTINGER
   ```
3. Masuk ke folder domain lalu clone repository:
   ```bash
   cd ~/domains/domainanda.com
   git clone https://github.com/username/arafaire.git app
   cd app
   ```

### Langkah 3 — Setup `.env` Production
Salin `.env.example` menjadi `.env`:
```bash
cp .env.example .env
nano .env
```
Sesuaikan pengaturan wajib berikut untuk **Production**:
```env
APP_NAME="Arafaire Employment Agency"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://domainanda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u123456_arafaire
DB_USERNAME=u123456_user
DB_PASSWORD=password_database_kuat

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
```
> **PENTING**: Pastikan `APP_DEBUG=false` di production agar pesan error atau stack trace tidak pernah bocor ke publik.

### Langkah 4 — Install Dependency PHP, Migrasi, & Seeder
Jalankan perintah berikut di dalam folder project (`~/domains/domainanda.com/app`) melalui SSH:
```bash
composer install --optimize-autoloader --no-dev
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=DatabaseSeeder --force
php artisan db:seed --class=CountrySeeder --force
php artisan storage:link
```
Pastikan folder `storage` dan `bootstrap/cache` memiliki izin tulis:
```bash
chmod -R 775 storage bootstrap/cache
```
Lalu aktifkan cache konfigurasi, route, dan view:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Langkah 5 — Arahkan Domain (`public_html`) ke Folder `public/` Laravel
Di Laravel, document root **harus** mengarah ke folder `public/`, bukan root project (agar `.env` dan file `app/` tidak bisa diakses publik).

Cara paling aman di Hostinger Shared Hosting:
1. Backup/hapus isi bawaan `public_html` (jika masih kosong).
2. Buat symlink dari `public_html` ke `app/public` via SSH:
   ```bash
   cd ~/domains/domainanda.com
   rm -rf public_html
   ln -s ~/domains/domainanda.com/app/public public_html
   ```
   *(Jika host tidak mengizinkan symlink, gunakan menu **Custom Document Root** atau tempatkan `.htaccess` redirect internal ke `public/`.)*

### Langkah 6 — Setup Cron Job (Wajib untuk `clients:expire`)
Agar akun client yang melewati masa aktif 3 hari otomatis dinonaktifkan setiap jam:
1. Buka **hPanel → Advanced → Cron Jobs**.
2. Pilih tipe **Custom** dengan jadwal `* * * * *` (setiap menit) dan isi command:
   ```bash
   /usr/bin/php /home/u123456/domains/domainanda.com/app/artisan schedule:run >> /dev/null 2>&1
   ```
   *(Sesuaikan `u123456` dan path `/usr/bin/php` sesuai versi PHP 8.1/8.2 di Hostinger, misalnya `/opt/alt/php82/usr/bin/php`.)*

### Langkah 7 — Aktifkan SSL (HTTPS)
1. Buka **hPanel → Security → SSL**.
2. Install **Let's Encrypt SSL** untuk domain Anda dan aktifkan **Force HTTPS**.

---

## 4. Tata Cara Deployment di Hostinger VPS (Opsional)

Jika Anda memilih **Hostinger VPS (Ubuntu 22.04/24.04)**:
1. Install stack: **Nginx**, **PHP 8.2-FPM** (`php8.2-mysql php8.2-gd php8.2-mbstring php8.2-xml php8.2-zip php8.2-curl php8.2-opcache`), **MySQL / MariaDB**, **Composer**, dan **Certbot** (SSL).
2. Clone repository GitHub ke `/var/www/arafaire`.
3. Arahkan `root /var/www/arafaire/public;` pada konfigurasi server block Nginx.
4. Aktifkan OPcache di `/etc/php/8.2/fpm/php.ini` (`opcache.enable=1`).
5. Jalankan `crontab -e` dan tambahkan:
   ```cron
   * * * * * cd /var/www/arafaire && php artisan schedule:run >> /dev/null 2>&1
   ```
6. Jalankan `certbot --nginx -d domainanda.com` untuk mengaktifkan HTTPS.

---

## 5. Alur Update Kode Selanjutnya via GitHub

Setiap kali ada perubahan kode di lokal:
1. **Di Lokal**:
   ```bash
   npx vite build
   git add .
   git commit -m "update: deskripsi perubahan"
   git push origin main
   ```
2. **Di Server Hostinger (via SSH atau tombol Deploy hPanel)**:
   ```bash
   cd ~/domains/domainanda.com/app
   git pull origin main
   composer install --optimize-autoloader --no-dev
   php artisan migrate --force
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 6. Checklist Verifikasi Pasca-Deployment

- [ ] Akses `https://domainanda.com` terbuka normal tanpa warning SSL.
- [ ] Akses `https://domainanda.com/.env` mengembalikan `403` / `404` (tidak bisa dibaca publik).
- [ ] Login **Owner** di `/admin` berhasil dan **segera ganti password default** (`admin` / `password`).
- [ ] Atur **Nomor WhatsApp Admin Brunei** yang asli di `/admin/pengaturan-wa`.
- [ ] Uji form **Enquiry** (`/enquiry`) → data masuk ke Admin & membuka WhatsApp.
- [ ] Uji login **Client Portal** (`/portal/login`) → filter negara & unduh PDF CV berfungsi.
- [ ] Uji link **Biodata Negara** (`/biodata/{token}`) → submit & unduh PDF CV berfungsi.
- [ ] Cek Cron Job berjalan (`php artisan clients:expire` tidak error saat dijalankan manual).
