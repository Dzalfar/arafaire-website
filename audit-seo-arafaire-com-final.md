# Audit SEO Arafaire

Tanggal: 29 Desember 2026

## Verdict

Arafaire sudah muncul di Google dan homepage memperoleh 72 impresi serta 4 klik pada periode 1 November–26 Desember 2026. Prioritas terbesar adalah membuat halaman layanan khusus, memperbaiki indexing halaman Services dan Enquiry, serta memperkuat halaman yang sudah memperoleh impresi agar lebih relevan dan memiliki CTR lebih tinggi.

## Fix list prioritas

### 1. Pastikan halaman Services dan Enquiry diindeks

- **Status:** Checked di Google Search Console. `/layanan` dan `/enquiry` berstatus “Ditemukan - saat ini tidak diindeks”, meskipun keduanya tercantum di sitemap.
- **Perubahan tepat:** Pastikan kedua halaman menghasilkan konten HTML yang lengkap saat dirayapi, memiliki canonical ke URL dirinya sendiri, title dan meta description unik, H1 yang jelas, serta tautan internal dari homepage dan halaman yang sudah diindeks. Setelah perubahan, minta pengindeksan ulang melalui URL Inspection.
- **Dampak:** Sangat tinggi.
- **Usaha:** Sedang.

### 2. Buat halaman layanan khusus berdasarkan kategori

- **Status:** Inferred dari sitemap dan konten layanan yang menggabungkan Domestic Helpers, Baby Sitters & Caregivers, Waiters & Hospitality Staff, serta Drivers pada satu halaman.
- **Perubahan tepat:** Buat halaman terpisah untuk domestic helpers, caregivers, drivers, dan hospitality staff. Setiap halaman perlu H1, layanan, persyaratan, area Brunei, proses, FAQ, bukti verifikasi, dan CTA enquiry. Contoh title: `Domestic Helpers in Brunei | Arafaire Employment Agency`.
- **Dampak:** Tinggi.
- **Usaha:** Sedang hingga tinggi.

### 3. Tingkatkan homepage untuk kueri dengan posisi yang sudah terlihat

- **Status:** Checked. Homepage memperoleh 72 impresi, 4 klik, CTR 5,56%, dan posisi rata-rata 8,22. Kueri relevan yang terlihat antara lain `brunei recruitment agency` pada posisi rata-rata 16, `employment agency brunei` sekitar posisi 9,67, dan `headhunters brunei` pada posisi 7.
- **Perubahan tepat:** Ubah title menjadi `Brunei Recruitment Agency | Domestic Helpers, Caregivers & Skilled Workers`. Jadikan H1 secara eksplisit menyebut recruitment agency dan Brunei. Tambahkan blok singkat untuk tiap layanan dengan tautan deskriptif dan CTA `Request a Recruitment Consultation`.
- **Dampak:** Tinggi.
- **Usaha:** Rendah hingga sedang.

### 4. Perkuat halaman Available Jobs

- **Status:** Checked. Halaman `/lowongan` memperoleh 17 impresi, 0 klik, dan posisi rata-rata 9,35.
- **Perubahan tepat:** Tampilkan posisi atau kategori yang benar-benar tersedia sebagai konten yang dapat dirayapi, dengan nama posisi, lokasi, persyaratan, status, tanggal pembaruan, dan tautan enquiry. Tambahkan title yang mencakup kategori dan Brunei, bukan hanya “Available Job Categories”.
- **Dampak:** Tinggi.
- **Usaha:** Sedang.

### 5. Tambahkan tautan internal kontekstual

- **Status:** Checked. Navigasi menghubungkan Home, About Us, Services, Available Jobs, Guide, dan Contact & Enquiry, tetapi peluang tautan kontekstual masih ada.
- **Perubahan tepat:** Dari homepage dan halaman jobs, tambahkan anchor seperti `Domestic helper options in Brunei`, `Caregiver recruitment`, dan `Enquire about staffing`. Dari setiap halaman layanan, tautkan ke jobs, guide, dan enquiry.
- **Dampak:** Tinggi.
- **Usaha:** Rendah.

### 6. Perjelas sinyal kepercayaan dan lokasi

- **Status:** Checked. Homepage dan footer menampilkan nomor lisensi, email, serta telepon. Halaman enquiry menyebut Kiarong, Brunei Darussalam.
- **Perubahan tepat:** Tampilkan nama bisnis resmi, area layanan, alamat yang dapat dipublikasikan, jam operasional, nomor lisensi, cara verifikasi, proses penyaringan, dan kontak yang konsisten di homepage, About, Services, dan Enquiry.
- **Dampak:** Sedang hingga tinggi.
- **Usaha:** Rendah hingga sedang.

### 7. Lengkapi structured data

- **Status:** Checked sebagian. Homepage lulus pemeriksaan rich results dan memiliki Breadcrumb terdeteksi, tetapi item tersebut dilaporkan sebagai “Item tanpa nama”. Structured data pada Services dan Enquiry belum terindeks karena halaman belum diindeks.
- **Perubahan tepat:** Pastikan Breadcrumb memiliki nama yang jelas. Tambahkan Organization atau LocalBusiness pada homepage, Service pada halaman layanan, BreadcrumbList, dan FAQPage hanya untuk FAQ yang terlihat di halaman. Validasi setelah halaman diindeks.
- **Dampak:** Sedang.
- **Usaha:** Sedang.

### 8. Audit gambar, mobile, dan performa

- **Status:** Not checked dari bukti yang tersedia. Search Console tidak memberikan skor Core Web Vitals atau daftar alt text dalam pemeriksaan ini.
- **Perubahan tepat:** Jalankan tes performa mobile dan desktop, periksa alt text setiap gambar informatif, optimalkan gambar hero, dan periksa layout pada layar ponsel.
- **Dampak:** Sedang hingga tinggi bila ada masalah performa.
- **Usaha:** Rendah untuk audit, sedang untuk perbaikan.

## Data Search Console yang checked

Periode: 1 November–26 Desember 2026, pencarian web.

- **Homepage:** 72 impresi, 4 klik, CTR 5,56%, posisi rata-rata 8,22.
- **Available Jobs:** 17 impresi, 0 klik, posisi rata-rata 9,35.
- **About:** 10 impresi, 0 klik, posisi rata-rata 10,10.
- **Terms:** 4 impresi, 0 klik, posisi rata-rata 8.
- **Privacy:** 1 impresi, 0 klik, posisi rata-rata 6.
- **Kueri relevan:** `brunei recruitment agency`, `employment agency brunei`, `agency brunei employment`, `brunei agency`, `headhunters brunei`, dan `agency rumah tangga` muncul dengan impresi terbatas.
- **Kueri tidak relevan:** Sejumlah kueri berbahasa Inggris tampak seperti variasi kata yang salah atau tidak relevan terhadap layanan. Jangan membuat halaman khusus untuk kueri tersebut.

## Indexing dan teknis

- **Homepage:** Checked, diindeks, indexing allowed, fetch berhasil, dirayapi sebagai mobile, canonical Google sama dengan canonical pengguna, dan sitemap terdeteksi.
- **Services:** Checked, ditemukan tetapi saat ini tidak diindeks.
- **Enquiry:** Checked, ditemukan tetapi saat ini tidak diindeks.
- **Website platform:** Checked, Laravel.
- **Robots dan sitemap publik:** Checked, robots mengizinkan crawling umum dengan area admin, portal, dan biodata dibatasi; sitemap mencantumkan URL publik.
- **Mobile usability:** Not checked, pemeriksaan tidak mengembalikan verdict yang dapat digunakan.
- **Core Web Vitals, alt text, canonical detail, hreflang, backlink, dan log server:** Not checked.

## What I couldn't check

Saya belum dapat memastikan skor kecepatan, Core Web Vitals, alt text, hreflang, backlink, log server, atau alasan teknis yang lebih spesifik mengapa Services dan Enquiry belum diindeks hanya dari data Search Console yang tersedia. URL Inspection menunjukkan status ditemukan tetapi belum diindeks, bukan diagnosis lengkap mengenai penyebabnya.

## Pages and sources read

- Homepage
- About Us
- Services
- Available Jobs
- Guide
- Contact & Enquiry
- Terms
- Privacy
- robots.txt
- sitemap.xml
- Data Google Search Console untuk kueri, halaman, dan URL Inspection
- Pencarian publik untuk domain, merek, dan kategori recruitment di Brunei