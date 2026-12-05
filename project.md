# Dokumen Perencanaan & Struktur Sistem Project Baru: **ARAFAIRE**

> **Catatan Penting**:
> * Sistem pada folder `c:\Users\Lenovo\Documents\GitHub\agafia` **TIDAK DIUBAH SAMA SEKALI** dan tetap utuh sebagai referensi utama.
> * Sistem baru akan dibangun di folder terpisah: `c:\Users\Lenovo\Documents\GitHub\arafaire`.
> * Cara instalasi, konfigurasi, dan perintah menjalankan program (`php artisan serve`, `npm run dev`, `npm run build`, struktur database MySQL) **100% SAMA PERSIS** dengan sistem **Agafia**.

---

## 1. Gambaran Umum & Perbedaan Utama (Agafia vs Arafaire)

| Fitur / Modul | Sistem Lama (`agafia`) | Sistem Baru (`arafaire`) |
| :--- | :--- | :--- |
| **Lokasi Folder** | `c:\Users\Lenovo\Documents\GitHub\agafia` | `c:\Users\Lenovo\Documents\GitHub\arafaire` |
| **Web User (Frontend)** | Memiliki kolom Login & Register untuk Calon Pekerja | **TIDAK ADA Login / Register User**. Web User khusus untuk **Majikan / Pencari Pekerja** melihat Company Profile, memilih Job, dan memilih Calon Pekerja |
| **Company Profile** | Home, Tentang Kami, Layanan, Panduan | **Tetap Ada** (Home, Tentang Kami, Layanan, Panduan Pemesanan Pekerja) |
| **Input Biodata Pekerja** | Diisi sendiri oleh User setelah login | **Diisi & dikendalikan penuh oleh Admin** di Panel Admin |
| **Generate PDF Biodata** | Cetak CV standar | **Direct Generate ke PDF** dari Panel Admin sesuai **Template PDF Khusus** yang akan diberikan |
| **Manajemen Job (Lowongan)** | Admin tambah lowongan untuk dilamar pekerja | Admin tambah **Job yang tersedia** (contoh: **ART, Baby Sitter, Perawat Lansia, Supir**) dan langsung tampil di Web User |
| **Katalog Calon Pekerja** | Hanya terlihat di dalam panel Admin | Ketika Admin selesai mengisi biodata pekerja, **Foto & Profil Calon Pekerja langsung tampil di Web User** dan **otomatis tersortir sesuai Job-nya** |
| **Alur Pilih Pekerja & Order** | Pekerja klik lamar -> upload dokumen -> tahapan seleksi | Majikan klik **Job** (misal: **ART**) -> muncul **daftar Calon Pekerja ART yang tersedia** -> Majikan klik **Calon Pekerja** -> isi **Form Sederhana** -> Submit -> **Direct Otomatis ke WhatsApp Admin** |
| **Pendataan & Laporan** | Export lamaran (CSV & PDF) | **Pendataan Pekerja Masuk & Pekerja Diterima** lengkap dengan filter **Harian, Bulanan, dan Tahunan** serta tombol **Export Laporan Excel & PDF** |

---

## 2. Teknologi & Cara Menjalankan Program (Sama Persis dengan Agafia)

### A. Spesifikasi Teknologi (`composer.json` & `package.json`)
* **Backend**: PHP `^8.0.2` (kompatibel penuh dengan PHP 8.1 / 8.2 / 8.3), Laravel Framework `^9.19`
* **Frontend**: Vue 3 (`^3.2.41`) + Inertia.js (`@inertiajs/vue3 ^1.0.0` & `inertiajs/inertia-laravel ^0.6.10`)
* **UI Component & Styling**:
  * Element Plus (`^2.8.3`) + `@element-plus/icons-vue` (Auto-imported via `unplugin-vue-components` & `unplugin-auto-import`)
  * Bootstrap `^5.3.1` & Sass (`resources/styles/app.scss`)
  * Chart.js `^4.3.0` & ECharts `^5.6.0` (untuk grafik statistik di Dashboard Admin)
* **PDF Engine**: `barryvdh/laravel-dompdf` (`^2.0`)
* **Image Processing**: `intervention/image` (`^2.7`)
* **Routing di Vue**: `tightenco/ziggy` (`^1.0`)
* **Database**: MySQL / MariaDB (phpMyAdmin / Laragon / XAMPP)

### B. Cara Menjalankan Program (`arafaire`)
Cara menjalankan project **Arafaire** dibuat identik dengan **Agafia**:
1. Masuk ke direktori project:
   ```powershell
   cd c:\Users\Lenovo\Documents\GitHub\arafaire
   ```
2. Konfigurasi database pada file `.env` (misal `DB_DATABASE=arafaire_db`), lalu import file SQL atau jalankan migrasi & seeder:
   ```powershell
   php artisan migrate --seed
   ```
3. Jalankan server Laravel (Terminal 1):
   ```powershell
   php artisan serve
   ```
4. Jalankan Vite Frontend (Terminal 2):
   ```powershell
   npm run dev
   ```
   *(Atau `npm run build` untuk produksi).*
5. Akses Aplikasi:
   * **Web User (Publik / Majikan)**: `http://localhost:8000`
   * **Panel Admin**: `http://localhost:8000/admin`

---

## 3. Detail Alur Kerja Sistem (System Workflow)

### Alur 1: Company Profile & Web User Tanpa Login
1. Pengunjung / Majikan membuka website **Arafaire** (`/`).
2. Di bagian navigasi atas (`BaseLayout.vue`), **tidak ada tombol Login atau Register**. Navigasi hanya berisi:
   * **Beranda (Home)** — Banner utama, profil singkat perusahaan, kategori job populer, dan pekerja terbaru.
   * **Tentang Kami (`/tentang-kami`)** — Visi, misi, legalitas, dan profil perusahaan.
   * **Layanan Kami (`/layanan`)** — Penjelasan jasa penyaluran tenaga kerja.
   * **Cari Pekerja / Job (`/lowongan`)** — Daftar kategori Job yang tersedia.
   * **Panduan (`/panduan`)** — Langkah mudah memilih pekerja hingga terhubung ke WhatsApp Admin.

### Alur 2: Admin Menambahkan Job yang Tersedia
1. Admin login melalui `/admin` dan masuk ke menu **Lowongan / Kategori Job** (`/admin/lowongan`).
2. Admin menambahkan Job baru, misalnya:
   * **ART (Asisten Rumah Tangga)**
   * **Baby Sitter / Pengasuh Anak**
   * **Caregiver / Perawat Lansia**
   * **Supir / Driver**
   * *(Beserta foto sampul/ikon, deskripsi tugas, lokasi/penempatan, dan status Buka/Tutup).*
3. Begitu disimpan dengan status `buka`, Job tersebut langsung tampil di halaman Web User.

### Alur 3: Admin Mengisi Biodata Pekerja -> Tampil di Web User & Direct ke PDF
1. Admin masuk ke menu **Data Pekerja / Biodata** (`/admin/pekerja`).
2. Admin mengklik **Tambah Biodata Pekerja** dan mengisi form biodata lengkap:
   * **Pilihan Job (`lowongan_id`)**: Menentukan pekerja ini masuk ke kategori job apa (misal: **ART**).
   * **Status Pekerja**:
     * `tersedia` (Pekerja siap dipilih & otomatis tampil di Web User pada kategori Job-nya).
     * `diterima` (Pekerja sudah mendapatkan majikan / sudah bekerja — otomatis disembunyikan dari katalog tersedia atau ditandai sudah terisi, dan masuk ke laporan Pekerja Diterima).
   * **TanggalPendataan**:
     * `tanggal_masuk` (Otomatis default hari ini / bisa diatur tanggal pekerja masuk ke agensi).
     * `tanggal_diterima` (Diisi saat pekerja resmi diterima oleh majikan).
   * **Data Pribadi & Fisik**: Kode Pekerja, NIK, Nama Lengkap, Tempat & Tanggal Lahir (Umur otomatis terhitung), Jenis Kelamin, Agama, Status Perkawinan, Tinggi Badan (cm), Berat Badan (kg), Golongan Darah, Suku/Asal Daerah, Alamat Lengkap, Nomor Telepon/Darurat.
   * **Foto Pekerja**: Upload Foto Profil / Foto Full Body (tampil di katalog Web User dan tercetak di dalam PDF).
   * **Keahlian, Pengalaman & Pendidikan**: Riwayat pengalaman kerja, keahlian khusus (memasak, mengurus anak, lansia, dll), pendidikan terakhir, kemampuan bahasa, gaji yang diharapkan, serta catatan medis/kesehatan.
3. **Direct ke PDF**:
   * Setelah disimpan (atau langsung dari tabel/detail pekerja), Admin dapat menekan tombol **"Cetak Biodata PDF"** (`/admin/pekerja/{id}/pdf`).
   * Sistem langsung men-generate file PDF menggunakan `DomPDF` sesuai **Template PDF** yang Anda berikan.

### Alur 4: Majikan Memilih Job -> Klik Calon Pekerja -> Isi Form Sederhana -> Direct WA Admin
1. Majikan membuka Web User dan memilih menu **Job / Cari Pekerja** (`/lowongan`).
2. Majikan mengklik salah satu Job, misalnya **ART** (`/lowongan/{id}`).
3. Sistem langsung menampilkan **Daftar Calon Pekerja yang Tersedia khusus Job ART** lengkap dengan:
   * Foto Calon Pekerja
   * Nama, Usia, Asal Daerah, Status Perkawinan
   * Tinggi / Berat Badan, Pengalaman Singkat, dan Keterampilan
4. Majikan mengklik salah satu **Calon Pekerja** yang diinginkan untuk melihat profil detailnya atau langsung klik tombol **"Pilih Pekerja Ini"**.
5. Muncul **Form Sederhana** untuk diisi oleh Majikan:
   * **Nama Lengkap Majikan** (Wajib)
   * **Nomor WhatsApp / HP Majikan** (Wajib)
   * **Alamat / Kota Domisili Majikan** (Wajib)
   * **Catatan / Kebutuhan Tambahan** (Opsional)
6. Saat Majikan menekan tombol **Submit / Hubungi Admin via WhatsApp**:
   * Sistem menyimpan data form tersebut ke tabel `pemesanan` di database (agar Admin memiliki rekap data majikan yang menghubungi).
   * Sistem langsung melakukan **Redirect Otomatis ke WhatsApp Admin** (`https://wa.me/{NOMOR_WA_ADMIN}?text=...`) dengan format pesan otomatis:
     ```text
     Halo Admin Arafaire,
     Saya ingin memilih/memesan calon pekerja berikut:

     *DATA CALON PEKERJA*
     - Nama Pekerja : [Nama Pekerja]
     - Kode Biodata : [Kode Pekerja]
     - Posisi / Job : [Nama Job, misal: ART]

     *DATA MAJIKAN (PEMESAN)*
     - Nama : [Nama Majikan]
     - No. HP/WA : [No WA Majikan]
     - Alamat : [Alamat Majikan]
     - Catatan : [Catatan]

     Mohon informasi lebih lanjut. Terima kasih.
     ```

### Alur 5: Pendataan Pekerja Masuk & Diterima + Laporan Harian, Bulanan, Tahunan (Excel & PDF)
1. Admin membuka menu **Laporan Pekerja** (`/admin/laporan`) atau melalui kartu statistik di Dashboard.
2. Sistem menyediakan **2 Kategori Pendataan Utama**:
   * **Data Pekerja Masuk**: Berdasarkan `tanggal_masuk` pekerja didaftarkan.
   * **Data Pekerja Diterima**: Berdasarkan `tanggal_diterima` dan status `diterima` (pekerja yang sudah resmi diterima bekerja).
   * *(Atau gabungan keduanya dalam satu rekap laporan lengkap).*
3. **Filter Periode Lengkap**:
   * **Filter Harian**: Pilih tanggal tertentu (contoh: `11 November 2026`).
   * **Filter Bulanan**: Pilih Bulan (`Januari` s/d `Desember`) dan Tahun (contoh: `November 2026`).
   * **Filter Tahunan**: Pilih Tahun (contoh: `2026`).
   * **Filter Job**: Semua Job atau spesifik (misal hanya `ART`).
4. **Tombol Export Langsung**:
   * **Download Laporan Excel (`.xlsx` / `.csv` kompatibel Microsoft Excel)**
   * **Download Laporan PDF (`A4 Landscape` siap cetak)**

---

## 4. Perancangan Ulang Skema Database MySQL (`arafaire`)

Database dirancang menggunakan konvensi penamaan yang sama dengan `dev_tki.sql` pada project Agafia agar struktur kodenya konsisten:

### 1. Tabel `admins`
Digunakan untuk autentikasi guard `admin` dan menyimpan nomor WhatsApp Admin utama.
```sql
CREATE TABLE `admins` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `no_wa` varchar(30) DEFAULT '6281234567890' COMMENT 'Nomor WA tujuan direct form majikan',
  `password` varchar(255) NOT NULL,
  `level` enum('operational_manager','talent_divission','admin','owner') NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2. Tabel `lowongan` (Master Job / Kategori Pekerjaan)
Menyimpan daftar Job (contoh: ART, Baby Sitter, Perawat Lansia) yang dikelola Admin dan tampil di Web User.
```sql
CREATE TABLE `lowongan` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `posisi` varchar(255) NOT NULL COMMENT 'Nama Job, contoh: ART, Baby Sitter',
  `perusahaan` varchar(255) DEFAULT 'PT. Arafaire' COMMENT 'Opsional / Nama Penyalur atau Penempatan',
  `skill` text DEFAULT NULL COMMENT 'Keahlian utama yang dibutuhkan',
  `deskripsi` text NOT NULL COMMENT 'Deskripsi pekerjaan yang tampil di web user',
  `kuota` int DEFAULT 0,
  `lokasi` varchar(255) DEFAULT 'Seluruh Indonesia',
  `foto` varchar(255) DEFAULT NULL COMMENT 'Gambar sampul job',
  `status` enum('buka','tutup') NOT NULL DEFAULT 'buka',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3. Tabel `pekerja` (Biodata Calon Pekerja + Status Masuk & Diterima)
Menyimpan seluruh data biodata yang diinput oleh Admin (mengikuti form **Personal Particulars & Agency Use** pada Gambar 2 dan komponen **Salary/Deduction/Medical** pada Gambar 1) untuk ditampilkan di Web User, dicetak ke PDF Biodata bergaya desain **ARAFAIRE (Gambar 1)**, dan direkap pada Laporan Harian/Bulanan/Tahunan.

```sql
CREATE TABLE `pekerja` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `lowongan_id` bigint UNSIGNED NOT NULL COMMENT 'Relasi ke tabel lowongan (Job: ART, Waiters, Domestic Maids, Supir, dll)',
  `kode_pekerja` varchar(50) NOT NULL COMMENT 'Kode unik biodata, misal: ARF-001',
  
  -- 1. PERSONAL PARTICULARS (BUTIR-BUTIR PERIBADI)
  `nama` varchar(255) NOT NULL COMMENT 'Name / Nama',
  `tempat_lahir` varchar(100) NOT NULL COMMENT 'Birth Place / Tempat Lahir',
  `tanggal_lahir` date NOT NULL COMMENT 'D.O.B / Tarikh Lahir',
  `umur` int DEFAULT NULL COMMENT 'Age / Umur (otomatis dari DOB atau input manual)',
  `jenis_kelamin` enum('Laki-Laki','Perempuan') NOT NULL DEFAULT 'Perempuan',
  `status_perkawinan` varchar(50) DEFAULT 'Married' COMMENT 'Marital Status / Taraf Kahwin (Single, Married, Divorced, Widowed)',
  `tinggi_badan` int DEFAULT NULL COMMENT 'Ht / Tinggi (cm)',
  `berat_badan` int DEFAULT NULL COMMENT 'Wt / Berat (kg)',
  
  -- Anak & Saudara Kandung (Children & Siblings)
  `umur_anak_laki` varchar(100) DEFAULT NULL COMMENT 'Children Age - BOYS',
  `umur_anak_perempuan` varchar(100) DEFAULT NULL COMMENT 'Children Age - GIRLS',
  `umur_saudara_laki` varchar(100) DEFAULT NULL COMMENT 'Siblings Age - Boys',
  `umur_saudara_perempuan` varchar(100) DEFAULT NULL COMMENT 'Siblings Age - Girls',
  `anak_ke` varchar(20) DEFAULT NULL COMMENT 'You are No. what? / Awak anak keberapa',
  
  -- Suku, Agama, Warganegara
  `suku` varchar(100) DEFAULT NULL COMMENT 'Race / Suku Kaum (Sunda, Jawa, dll)',
  `agama` varchar(50) DEFAULT 'Islam' COMMENT 'Religion / Agama',
  `warganegara` varchar(100) DEFAULT 'Indonesia' COMMENT 'Nationality / Warganegara',
  
  -- Keluarga / Next-of-Kin (Suami/Istri, Ayah, Ibu + Umur YO)
  `nama_pasangan` varchar(255) DEFAULT NULL COMMENT 'Husband / Wife Name',
  `umur_pasangan` varchar(20) DEFAULT NULL COMMENT 'Husband / Wife Age (YO)',
  `nama_ayah` varchar(255) DEFAULT NULL COMMENT 'Father Name',
  `umur_ayah` varchar(20) DEFAULT NULL COMMENT 'Father Age (YO)',
  `nama_ibu` varchar(255) DEFAULT NULL COMMENT 'Mother Name',
  `umur_ibu` varchar(20) DEFAULT NULL COMMENT 'Mother Age (YO)',
  
  -- Alamat, Telepon, Kerja Terakhir & Medical
  `alamat` text NOT NULL COMMENT 'Home Address (Next-of-Kin) / Alamat Rumah',
  `phone` varchar(30) DEFAULT NULL COMMENT 'Tel. No. / Bil. Tel',
  `kerja_terakhir` varchar(255) DEFAULT NULL COMMENT 'Last Job / Kerja Terakhir (contoh: Supir, ART)',
  `medical_check` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Status Medical Checklist di PDF (1 = Centang)',

  -- 2. AGENCY USE / KEGUNAAN AGEN (PASPOR & PENDIDIKAN)
  `no_paspor` varchar(100) DEFAULT NULL COMMENT 'Passport No. / No. Pasport',
  `tgl_keluar_paspor` date DEFAULT NULL COMMENT 'Issue Date / Tarikh Keluar',
  `tempat_keluar_paspor` varchar(100) DEFAULT NULL COMMENT 'Issued At / Tempat Keluar',
  `tgl_expired_paspor` date DEFAULT NULL COMMENT 'Expiry Date / Tarikh Luput',
  `pendidikan_terakhir` varchar(100) DEFAULT NULL COMMENT 'Education Level / Tahap Pelajaran (SD/SMP/SMA/SMK)',

  -- 3. LANGUAGE PROFICIENCY (KECEKAPAN BERBAHASA: TULIS & CAKAP)
  `bahasa_indonesia_tulis` varchar(50) DEFAULT 'GOOD' COMMENT 'Indonesian Written',
  `bahasa_indonesia_cakap` varchar(50) DEFAULT 'GOOD' COMMENT 'Indonesian Spoken',
  `bahasa_inggris_tulis` varchar(50) DEFAULT '-' COMMENT 'English Written',
  `bahasa_inggris_cakap` varchar(50) DEFAULT '-' COMMENT 'English Spoken',
  `bahasa_mandarin_tulis` varchar(50) DEFAULT '-' COMMENT 'Mandarin Written',
  `bahasa_mandarin_cakap` varchar(50) DEFAULT '-' COMMENT 'Mandarin Spoken',

  -- 4. COMPLEXION / WAJAH & PREFERENCES OF WORK
  `warna_kulit` enum('Dark','Tanned','Fair') DEFAULT 'Tanned' COMMENT 'Complexion: Dark/Gelap, Tanned/Perang, Fair/Cerah',
  `work_preferences` json DEFAULT NULL COMMENT 'Checklist bidang kerja: Driver, Cooking, Taking Care of Aged, General Housework, Waiters, dll',

  -- 5. EXPECTED SALARY, DEDUCTION & NOTE (GAYA GAMBAR 1)
  `expected_salary` varchar(100) DEFAULT '$450 PER MONTH' COMMENT 'Expected Salary di PDF',
  `total_deduction` varchar(100) DEFAULT '$1,200 PER ENTRY' COMMENT 'Total Deduction di PDF',
  `catatan_salary` text DEFAULT NULL COMMENT 'Note potongan gaji di PDF',

  -- 6. FOTO PROFIL & FOTO PASPOR
  `foto` varchar(255) DEFAULT NULL COMMENT 'Photograph / Gambar Utama (Tampil di Web User & PDF)',
  `foto_passport` varchar(255) DEFAULT NULL COMMENT 'Foto ukuran paspor tambahan (opsional)',

  -- 7. STATUS KETERSEDIAAN & PENDATAAN LAPORAN (MASUK & DITERIMA)
  `status` enum('tersedia','dipesan','diterima','nonaktif') NOT NULL DEFAULT 'tersedia',
  `tanggal_masuk` date NOT NULL COMMENT 'Tanggal pekerja masuk/didaftarkan (untuk laporan Harian/Bulanan/Tahunan)',
  `tanggal_diterima` date DEFAULT NULL COMMENT 'Tanggal pekerja resmi diterima majikan (untuk laporan Harian/Bulanan/Tahunan)',
  `nama_majikan` varchar(255) DEFAULT NULL COMMENT 'Nama majikan yang menerima pekerja ini',
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pekerja_lowongan` (`lowongan_id`),
  KEY `idx_pekerja_status` (`status`),
  KEY `idx_pekerja_tgl_masuk` (`tanggal_masuk`),
  KEY `idx_pekerja_tgl_diterima` (`tanggal_diterima`),
  CONSTRAINT `fk_pekerja_lowongan` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 4B. Spesifikasi Desain PDF Biodata (Gabungan Visual Gambar 1 + Data Lengkap Gambar 2)

Template PDF (`resources/views/pdf/biodata-pekerja.blade.php`) akan dirancang dengan spesifikasi berikut:
1. **Gaya Visual & Tema Warna (Mengikuti Gambar 1)**:
   * **Background Halaman**: *Dark Teal Gradient* (`#12495b` ke `#0b2e3a`).
   * **Header Atas**:
     * Logo **ARAFAIRE — EMPLOYMENT AGENCY** (*CONNECTING TALENT | BUILDING FUTURES | CREATING OPPORTUNITIES*).
     * Judul Kanan Atas: **`BIODATA: [NAMA JOB]`** (dengan aksen pita merah vertikal di sebelah kanan).
   * **Tabel & Panel**:
     * Header Nama & Section memakai latar **Merah Marun (`#b01a1a`)** dengan teks putih tegas dan border putih tipis.
     * Isi tabel memakai latar **Cream/Pink Muda (`#edd9d9` & `#f5ebeb`)** dengan teks gelap yang tajam dan mudah dibaca.
     * Tabel Gaji & Potongan memakai header **Teal Muda (`#62989c`)**.
2. **Isi Informasi di Dalam PDF (Mengikuti Seluruh Field Gambar 2 + Gambar 1)**:
   * **Bagian 1 — Personal Particulars (Butir-Butir Peribadi) & Foto Pekerja**:
     * Nama Lengkap (Banner Merah), Age / Umur, D.O.B / Tarikh Lahir, Birth Place / Tempat Lahir, Marital Status / Taraf Kahwin, Height & Weight (`cm` & `kg`), Race / Suku Kaum, Religion / Agama, Nationality / Warganegara, Last Education, Last Job / Kerja Terakhir, Status Medical (`☑`).
     * Data Anak & Saudara: Children's Age (`Boys` / `Girls`), Siblings Age (`Boys` / `Girls`), Anak keberapa (`You are No. what?`).
     * Data Keluarga (Next-of-Kin): Nama Suami/Istri (`Husband/Wife`), Nama Ayah (`Father` + `YO`), Nama Ibu (`Mother` + `YO`), Alamat Rumah (`Home Address`), dan Nomor Telepon (`Tel. No.`).
     * Foto Pekerja ditampilkan dengan bingkai putih rapi di sisi kanan.
   * **Bagian 2 — Agency Use (Kegunaan Agen) & Language Proficiency**:
     * Passport No., Issue Date, Issued At, Expiry Date, Education Level.
     * Tabel **Language Proficiency** (`Indonesian`, `English`, `Mandarin` — kolom `Written (Tulis)` & `Spoken (Cakap)`).
     * Checklist **Complexion / Wajah**: `[ ] Dark / Gelap`, `[✓] Tanned / Perang`, `[ ] Fair / Cerah`.
   * **Bagian 3 — Work Preference, Expected Salary, Total Deduction & Note**:
     * Kotak **Work Preference / Kecenderungan Bidang Kerja** dengan tanda centang (`✓`) untuk pilihan seperti `Driver`, `Cooking / Memasak`, `Taking Care of Aged / Menjaga Orang Tua`, `General Housework / Kerja Rumah`, `Waiters`, dll.
     * Tabel **Expected Salary** (`$450 PER MONTH`) & **Total Deduction** (`$1,200 PER ENTRY`) beserta poin-poin **NOTE** di bawahnya.

### 4. Tabel `pemesanan` (Data Form Sederhana dari Majikan di Web User)
Menyimpan riwayat majikan yang mengklik calon pekerja dan mengisi form sebelum diarahkan ke WhatsApp Admin.
```sql
CREATE TABLE `pemesanan` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pekerja_id` bigint UNSIGNED NOT NULL,
  `lowongan_id` bigint UNSIGNED NOT NULL,
  `nama_majikan` varchar(255) NOT NULL,
  `no_wa_majikan` varchar(30) NOT NULL,
  `alamat_majikan` text NOT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('pending','dihubungi','diterima','batal') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pemesanan_pekerja` (`pekerja_id`),
  CONSTRAINT `fk_pemesanan_pekerja` FOREIGN KEY (`pekerja_id`) REFERENCES `pekerja` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pemesanan_lowongan` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 5. Struktur File & Folder Lengkap Project `arafaire`

```text
c:\Users\Lenovo\Documents\GitHub\arafaire\
├── app/
│   ├── Helpers/
│   │   ├── Collection.php
│   │   ├── GeneralHelp.php
│   │   └── MenuHelper.php                      # Menu Sidebar Admin (Beranda, Biodata Pekerja, Lowongan/Job, Pemesanan Majikan, Laporan Masuk & Diterima, Staff/Pengaturan WA)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Frontend/
│   │   │   │   ├── HomeController.php          # Landing page, Tentang, Layanan, Panduan, Daftar Job, Daftar Calon Pekerja per Job, Detail Pekerja
│   │   │   │   └── PemesananController.php     # Simpan form sederhana majikan & generate link redirect WhatsApp Admin
│   │   │   └── Admin/
│   │   │       ├── Auth/
│   │   │       │   └── LoginController.php     # Login & Logout Admin
│   │   │       ├── DashboardController.php     # Ringkasan total pekerja masuk, tersedia, diterima, grafik bulanan/tahunan
│   │   │       ├── LowonganController.php      # CRUD Job (ART, Baby Sitter, dll) yang tampil di web user
│   │   │       ├── PekerjaController.php       # CRUD Pengisian Biodata oleh Admin + Direct Generate PDF Biodata
│   │   │       ├── PemesananController.php     # Daftar majikan yang mengisi form + tombol konfirmasi "Terima Pekerja"
│   │   │       ├── LaporanController.php       # Laporan Pekerja Masuk & Diterima (Filter Harian, Bulanan, Tahunan -> Export Excel & PDF)
│   │   │       ├── StaffController.php         # Manajemen akun Admin
│   │   │       └── UserController.php          # Pengaturan Profil Admin, Password & Nomor WhatsApp Admin
│   │   └── Middleware/
│   │       └── HandleInertiaRequests.php       # Share state Inertia untuk Admin & Frontend (tanpa auth user publik)
│   └── Models/
│       ├── Admin.php
│       ├── Lowongan.php
│       ├── Pekerja.php
│       └── Pemesanan.php
│
├── database/
│   ├── migrations/                             # Migrasi seluruh tabel (admins, lowongan, pekerja, pemesanan)
│   └── seeders/                                # Data awal Admin, contoh Job (ART, Baby Sitter, dll), & contoh Pekerja
│
├── public/
│   ├── images/                                 # Logo, Banner, Gambar Company Profile
│   └── uploads/                                # Folder penyimpanan foto lowongan & foto calon pekerja
│
├── resources/
│   ├── styles/
│   │   └── app.scss                            # Stylesheet utama (identik dengan Agafia)
│   ├── views/
│   │   ├── app.blade.php                       # Root template Vite + Inertia
│   │   └── pdf/
│   │       ├── biodata-pekerja.blade.php       # Template PDF Biodata Calon Pekerja (Sesuai template yang akan Anda berikan)
│   │       └── laporan-pekerja.blade.php       # Template PDF Laporan Pekerja Masuk & Diterima (Harian/Bulanan/Tahunan)
│   └── js/
│       ├── app.js                              # Entrypoint Vue Frontend (Web User)
│       ├── admin.js                            # Entrypoint Vue Admin
│       ├── Layouts/
│       │   ├── AuthenticatedLayout.vue         # Layout utama Panel Admin
│       │   ├── BaseHeader.vue
│       │   ├── BaseSidebar.vue
│       │   └── BaseNavigation.vue
│       ├── Frontend/                           # HALAMAN WEB USER (TANPA LOGIN)
│       │   ├── Layouts/
│       │   │   ├── BaseLayout.vue              # Header Navigasi (Tanpa tombol Masuk/Daftar) + Footer + Floating WA
│       │   │   └── Banner.vue
│       │   ├── Home.vue                        # Company Profile + Kategori Job Tersedia + Preview Calon Pekerja
│       │   ├── Tentang.vue                     # Halaman Tentang Kami
│       │   ├── Layanan.vue                     # Halaman Layanan Kami
│       │   ├── Panduan.vue                     # Halaman Panduan Memilih Pekerja
│       │   ├── Lowongan.vue                    # Halaman Pilih Job (Contoh: ART, Baby Sitter, Perawat Lansia)
│       │   ├── LowonganDetail.vue              # Halaman Katalog Calon Pekerja yang tersedia sesuai Job yang diklik
│       │   └── PekerjaDetail.vue               # Halaman Detail Foto & Profil Pekerja + Modal Form Sederhana -> Direct WA Admin
│       └── Admin/                              # HALAMAN PANEL ADMIN
│           ├── Auth/
│           │   └── Login.vue                   # Halaman Login Admin
│           ├── Dashboard.vue                   # Statistik Pekerja Masuk, Tersedia, Diterima (Harian/Bulanan/Tahunan)
│           ├── Lowongan/                       # Manajemen Job
│           │   ├── Index.vue
│           │   ├── Form.vue
│           │   └── Show.vue
│           ├── Pekerja/                        # Pengisian Biodata oleh Admin & Cetak PDF
│           │   ├── Index.vue                   # Tabel daftar pekerja, filter per Job & Status, tombol Download PDF
│           │   ├── Form.vue                    # Form pengisian biodata lengkap oleh Admin (Simpan & Cetak PDF)
│           │   └── Show.vue                    # Preview biodata lengkap & tombol ubah status (Tersedia / Diterima)
│           ├── Pemesanan/                      # Data Form Masuk dari Majikan
│           │   └── Index.vue                   # Daftar majikan yang memesan pekerja + tombol langsung ubah status pekerja jadi "Diterima"
│           ├── Laporan/                        # Modul Laporan Masuk & Diterima
│           │   └── Index.vue                   # Filter Harian, Bulanan, Tahunan + Tabel Preview + Export Excel & Export PDF
│           └── Staff/
│               ├── Index.vue
│               └── Form.vue
│
├── routes/
│   └── web.php                                 # Routing Publik (Web User) & Routing Admin (`/admin/*`)
├── .env                                        # Konfigurasi environment & database MySQL
├── arafaire.sql                                # Dump database siap pakai
├── composer.json
├── package.json
└── vite.config.js
```

---

## 6. Rincian Route (`routes/web.php`) pada Project `arafaire`

### A. Route Web User (Publik — Tanpa Login)
* `GET /` -> `Frontend\HomeController@index` (`home`) — Company Profile, daftar Job aktif, dan preview pekerja tersedia.
* `GET /tentang-kami` -> Halaman Tentang Kami.
* `GET /layanan` -> Halaman Layanan.
* `GET /panduan` -> Halaman Panduan Pemesanan Pekerja.
* `GET /lowongan` -> `Frontend\HomeController@lowongan` (`lowongan`) — Menampilkan semua Job yang tersedia (ART, Baby Sitter, dll).
* `GET /lowongan/{id}` -> `Frontend\HomeController@lowonganDetail` (`lowongan.detail`) — Ketika Job diklik (misal ART), menampilkan **daftar foto & profil calon pekerja** yang berstatus `tersedia` pada Job tersebut.
* `GET /pekerja/{id}` -> `Frontend\HomeController@pekerjaDetail` (`pekerja.detail`) — Menampilkan detail profil calon pekerja beserta **Form Sederhana Majikan**.
* `POST /pemesanan/store` -> `Frontend\PemesananController@store` (`pemesanan.store`) — Menyimpan form majikan dan mengembalikan URL redirect ke WhatsApp Admin.

### B. Route Panel Admin (`/admin`)
* `GET /admin` & `POST /admin` -> Login Admin.
* `GET /admin/beranda` -> `Admin\DashboardController@index` (`admin.dashboard`).
* **Modul Biodata Pekerja (`/admin/pekerja`)**:
  * `GET /admin/pekerja` -> Halaman daftar pekerja.
  * `GET /admin/pekerja/create` -> Form pengisian biodata oleh Admin.
  * `POST /admin/pekerja/store` -> Simpan biodata pekerja (bisa langsung pilih *Simpan* atau *Simpan & Cetak PDF*).
  * `GET /admin/pekerja/{id}` -> Detail biodata pekerja.
  * `GET /admin/pekerja/{id}/edit` & `POST /admin/pekerja/{id}/update` -> Edit biodata.
  * `POST /admin/pekerja/{id}/status` -> Ubah status pekerja (`tersedia` / `diterima` beserta `tanggal_diterima` & `nama_majikan`).
  * `GET /admin/pekerja/{id}/pdf` -> **Direct Generate & Stream/Download PDF Biodata Pekerja**.
* **Modul Job / Lowongan (`/admin/lowongan`)**:
  * CRUD Job yang tersedia untuk ditampilkan di Web User.
* **Modul Pemesanan Majikan (`/admin/pemesanan`)**:
  * Melihat daftar majikan yang mengisi form di web user dan menghubungkannya dengan status penerimaan pekerja.
* **Modul Laporan Pekerja Masuk & Diterima (`/admin/laporan`)**:
  * `GET /admin/laporan` -> Halaman filter laporan (Harian, Bulanan, Tahunan, Jenis Data: Pekerja Masuk / Pekerja Diterima / Semua).
  * `GET /admin/laporan/data` -> Data JSON untuk preview tabel & ringkasan jumlah.
  * `GET /admin/laporan/export-excel` -> **Download Laporan dalam format Excel**.
  * `GET /admin/laporan/export-pdf` -> **Download Laporan dalam format PDF**.

---

## 7. Tahapan Pengerjaan Selanjutnya

1. **Menunggu Template PDF Biodata dari Anda** (atau jika Anda ingin kita mulai membuat kerangka project `arafaire` terlebih dahulu sambil menyusul detail template PDF-nya).
2. **Duplikasi & Setup Base System ke `c:\Users\Lenovo\Documents\GitHub\arafaire`** (agar seluruh dependency Composer, Node Modules/Vite, styling, dan cara menjalankan program langsung siap seperti `agafia`).
3. **Implementasi Database, Backend Controller, Halaman Vue Admin & Web User, serta Template PDF & Laporan Excel/PDF**.
