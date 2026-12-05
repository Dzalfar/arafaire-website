# Panduan Rekomendasi Hosting, Koneksi Domain & Deploy Website Arafaire

Dokumen ini berisi rekomendasi hosting yang paling sesuai untuk aplikasi **Arafaire Employment Agency** beserta langkah menghubungkan domain yang sudah dibeli dan cara deploy ke server produksi.

---

## 1. Spesifikasi Teknis Aplikasi

Berdasarkan `composer.json` dan struktur aplikasi saat ini:
- **Backend**: Laravel `^9.19` (PHP `^8.0.2`, direkomendasikan **PHP 8.1** atau **PHP 8.2**)
- **Frontend**: Vue 3 + Inertia.js + Vite (asset produksi dikompilasi ke `public/build/`)
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Ekstensi PHP Wajib**: `gd` (untuk DomPDF & Intervention Image), `mbstring`, `dom`, `xml`, `pdo_mysql`, `fileinfo`, `openssl`, `tokenizer`, `ctype`, `json`
- **Penyimpanan File**:
  - Foto publik pekerja & lowongan: `public/uploads/`
  - Dokumen sensitif internal admin (`foto_sim` & `foto_passport`): `storage/app/private/pekerja/` (dilindungi login admin)

> **Catatan:** Jangan menggunakan hosting statis seperti Vercel, Netlify, atau GitHub Pages karena aplikasi ini membutuhkan PHP, MySQL, dan penyimpanan file privat di server.

---

## 2. Rekomendasi Hosting

Karena operasional Arafaire berlokasi di **Brunei Darussalam** (Asia Tenggara), pilihlah paket hosting yang menyediakan **lokasi server Singapura (SG)** agar loading website cepat bagi calon majikan dan admin.

### Opsi A — Cloud Hosting / Shared Hosting dengan cPanel atau hPanel (Paling Praktis & Disarankan)
Cocok jika Anda ingin langsung pakai tanpa perlu mengelola server Linux secara manual.
- **Rekomendasi Provider & Estimasi Harga (Server Singapura)**:
  | Provider | Paket yang Disarankan | Kisaran Harga Promo / Bulan | Estimasi Per Tahun (Promo Awal) | Spesifikasi Utama |
  | :--- | :--- | :--- | :--- | :--- |
  | **Hostinger** | Business / Cloud Startup | Rp116.900 – Rp155.900 / bln | ± Rp1,4 juta – Rp1,87 juta / thn | 2 Core CPU, RAM 3 GB, 100–200 GB NVMe, hPanel, SSL Gratis |
  | **Niagahoster** | Cloud Hosting Startup | Mulai ± Rp116.900 / bln | ± Rp1,4 juta / thn | Resource dedicated, NVMe SSD, SSL Gratis |
  | **DomaiNesia** | Cloud Hosting (Semi-Dedicated) | Mulai ± Rp112.500 / bln | ± Rp1,35 juta / thn | cPanel, NVMe SSD, Backup Harian, SSL Gratis |
  | **Rumahweb / Shared Bisnis** | Cloud / Shared Hosting Bisnis | ± Rp50.000 – Rp120.000 / bln | ± Rp600 ribu – Rp1,4 juta / thn | cPanel, MySQL, cocok untuk awal dengan trafik rendah–menengah |

> **Catatan Harga:**
> - Harga promo di atas umumnya berlaku untuk pembayaran langsung **1–4 tahun** di awal. Saat perpanjangan (*renewal*) di tahun berikutnya, harga normal biasanya lebih tinggi (sekitar 1,5x – 2x harga promo).
> - Karena Anda **sudah membeli domain**, Anda tidak perlu membeli domain baru lagi (cukup beli paket hostingnya saja).

- **Keunggulan**:
  - Sudah tersedia PHP 8.1/8.2, MySQL/phpMyAdmin, File Manager, dan **SSL Gratis (AutoSSL / Let's Encrypt)**.
  - Mudah mengatur Document Root domain ke folder `public`.
  - Biaya terjangkau dan perawatan minimal.

### Opsi B — Cloud VPS (Untuk Trafik Tinggi & Kontrol Penuh)
Cocok jika ke depan jumlah data dan pengunjung sangat besar atau membutuhkan server khusus.
- **Rekomendasi Provider & Estimasi Harga (Region Singapura)**:
  | Provider | Spesifikasi | Harga Bulanan | Estimasi Per Tahun |
  | :--- | :--- | :--- | :--- |
  | **Vultr** (Regular / High Perf) | 1 vCPU, 1 GB RAM, 25 GB SSD/NVMe | \$5 – \$6 / bln (± Rp80.000 – Rp96.000) | ± Rp960.000 – Rp1,15 juta / thn |
  | **Vultr** (2 GB RAM) | 1 vCPU, 2 GB RAM, 50–55 GB SSD/NVMe | \$10 – \$12 / bln (± Rp160.000 – Rp195.000) | ± Rp1,9 juta – Rp2,3 juta / thn |
  | **DigitalOcean** (Basic / Premium) | 1 vCPU, 1 GB RAM, 25 GB SSD/NVMe | \$6 – \$7 / bln (± Rp96.000 – Rp112.000) | ± Rp1,15 juta – Rp1,35 juta / thn |
  | **DigitalOcean** (2 GB RAM) | 1 vCPU, 2 GB RAM, 50 GB SSD/NVMe | \$12 – \$14 / bln (± Rp195.000 – Rp225.000) | ± Rp2,3 juta – Rp2,7 juta / thn |
  | **DomaiNesia Cloud VPS** | 2 GB RAM, AMD EPYC (Singapura) | ± Rp80.000 – Rp160.000 / bln | ± Rp960.000 – Rp1,9 juta / thn |

- **Panel Gratis yang Bisa Dipakai**: **aaPanel** atau **CyberPanel** (Rp0 / gratis, agar tetap mudah kelola domain, SSL, dan database tanpa biaya lisensi cPanel).
- **Kelebihan Harga VPS**: Tarif bulanan **flat** (tidak ada lonjakan harga perpanjangan seperti shared hosting promo), tetapi butuh setup awal server Linux.

---

## 3. Cara Menghubungkan Domain yang Sudah Dibeli

Setelah membeli hosting, ada **2 cara** menghubungkan domain lama Anda ke hosting baru:

### Cara 1: Mengubah Nameserver (Paling Mudah)
Gunakan cara ini jika Anda ingin semua pengaturan DNS (domain, subdomain, email) dikelola langsung dari panel hosting.
1. Buka dashboard **Hosting** Anda, lalu catat **2 alamat Nameserver (NS)** yang diberikan (contoh: `ns1.namahosting.com` dan `ns2.namahosting.com`).
2. Login ke tempat Anda membeli **Domain** (misalnya Niagahoster, Rumahweb, Namecheap, GoDaddy, atau Cloudflare).
3. Masuk ke menu **Manage Domain** → **Nameservers** / **DNS**.
4. Pilih **Custom Nameservers**, lalu masukkan kedua Nameserver dari hosting Anda.
5. Simpan perubahan dan tunggu propagasi DNS (umumnya **15 menit – 4 jam**, maksimal 24 jam).

### Cara 2: Mengarahkan A Record (Jika Pakai Cloudflare / DNS Terpisah)
Gunakan cara ini jika DNS domain Anda dikelola di Cloudflare atau tidak ingin memindahkan Nameserver.
1. Catat **IP Address (IPv4)** server hosting Anda.
2. Masuk ke menu **DNS Management** di panel domain/Cloudflare.
3. Tambahkan atau ubah record berikut:
   - **Type:** `A` | **Name:** `@` | **Value / IPv4:** `[IP Server Hosting]`
   - **Type:** `A` (atau `CNAME`) | **Name:** `www` | **Value:** `[IP Server Hosting]` atau `@`
4. Jika menggunakan Cloudflare, pastikan mode SSL diset ke **Full (Strict)** setelah SSL di hosting aktif.

### Mengaktifkan HTTPS / SSL (Gembok Aman)
1. Masuk ke panel hosting (cPanel / hPanel).
2. Buka menu **SSL/TLS** atau **Let's Encrypt / AutoSSL**.
3. Klik **Issue / Install SSL** untuk domain utama dan `www.domainanda.com`.
4. Aktifkan opsi **Force HTTPS Redirect** agar semua pengunjung otomatis diarahkan ke `https://`.

---

## 4. Langkah Deploy Aplikasi ke Hosting

### Langkah 1: Siapkan File Aplikasi dari Komputer Lokal
Pastikan sebelum di-upload:
1. Build asset frontend produksi sudah terbaru:
   ```bash
   npx vite build
   ```
2. Pastikan file `public/hot` **tidak ada** di folder `public/` (jika ada, hapus agar website memakai hasil build `public/build/`).
3. Kompres folder proyek menjadi `.zip` (**kecuali** folder `node_modules/` dan `.git/` agar ukuran upload jauh lebih kecil).

### Langkah 2: Upload & Atur Document Root ke Folder `public` (Penting untuk Keamanan)
1. Buat folder di server (misalnya `/home/username/arafaire`), lalu upload dan ekstrak file `.zip` di sana.
2. Pada pengaturan **Domains / Addon Domain** di panel hosting, arahkan **Document Root** domain Anda ke:
   ```
   /home/username/arafaire/public
   ```
   > **Penting:** Document Root wajib mengarah ke folder `public/`, bukan folder root proyek, agar file `.env` dan `storage/app/private/` tidak bisa diakses langsung dari browser.

### Langkah 3: Buat Database & Konfigurasi `.env`
1. Buat database MySQL baru dan user database di panel hosting (catat nama DB, username, dan password).
2. Buka **phpMyAdmin**, pilih database baru tersebut, lalu **Import** file `.sql` export dari database lokal Anda (atau jalankan migrasi dari terminal SSH jika tersedia).
3. Edit file `.env` di server dan sesuaikan pengaturan produksi:
   ```env
   APP_NAME="Arafaire Employment Agency"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domainanda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_hosting
   DB_USERNAME=username_database_hosting
   DB_PASSWORD=password_database_hosting
   ```
   > **Wajib:** Pastikan `APP_DEBUG=false` di server produksi agar detail error tidak bocor ke publik.

### Langkah 4: Jalankan Perintah Artisan (via Terminal / SSH Hosting)
Jika hosting menyediakan akses Terminal/SSH, masuk ke folder proyek lalu jalankan:
```bash
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Pastikan juga folder `storage/` dan `bootstrap/cache/` memiliki izin tulis (`chmod -R 775 storage bootstrap/cache`).

---

## 5. Checklist Pengujian Setelah Online

Setelah domain aktif dengan HTTPS, lakukan pengecekan berikut:
- [ ] Buka `https://domainanda.com` dari **Laptop** dan **HP** (pastikan tampilan responsif & logo favicon Arafaire muncul).
- [ ] Cek bagian **Footer** (Instagram, TikTok, Facebook, Alamat Brunei, dan Google Maps tampil dengan benar).
- [ ] Uji klik tombol **WhatsApp** di halaman frontend (pastikan mengarah ke nomor Admin yang benar).
- [ ] Login ke halaman admin `https://domainanda.com/admin`.
- [ ] Uji role `admin` (tidak bisa akses menu Staff & Pengaturan WA) dan role `super_admin` / `operational_manager` (bisa akses penuh).
- [ ] Uji tambah/edit biodata pekerja termasuk **Pengalaman Kerja**, upload **Foto SIM & Passport**, lalu cek **Cetak PDF Biodata** (pastikan Pengalaman Kerja tampil di PDF, sedangkan Foto SIM & Passport hanya bisa dilihat di Web Admin).

