# Test Report — 2026-11-22

## Ringkasan
- Total temuan yang ditindaklanjuti: 5 perbaikan | Lulus uji ulang: Semua route & skenario inti lulus

## Baseline
- `php artisan test` awal: `1 passed` (`Unit\ExampleTest`), `23 failed` (test bawaan Breeze gagal karena `2026_06_29_065324_alter_admins_level_column_enum` dieksekusi sebelum tabel `admins` dibuat).
- `php artisan schedule:list`: `clients:expire` terdaftar tiap jam (`0 * * * *`).

## Bug Ditemukan & Diperbaiki

### BUG-01 — Sisa Referensi `operational_manager`
- Skenario: `A1`
- Akar masalah: `resources/js/Admin/Lowongan/Show.vue:6` dan `database/seeders/DatabaseSeeder.php:22,34` masih memakai role lama `operational_manager` / `super_admin`.
- Perbaikan: Diubah ke `['owner', 'admin_brunei']` di `Lowongan/Show.vue` serta `admin_brunei` / `owner` di `DatabaseSeeder.php`.

### BUG-02 — Foto Pekerja Gepeng di PDF CV & Proporsi Kartu Portal
- Skenario: `G1`, `G3`, `G9`
- Akar masalah: `.photo-cell img` di `resources/views/pdf/biodata-pekerja.blade.php:156-160` memaksa `width: 100%; height: 204px;`, kartu portal di `Portal/Index.vue` & `Portal/Show.vue` belum memakai `aspect-ratio: 3 / 4` + `object-position: center top`, dan label `"Dipesan"` masih muncul di portal.
- Perbaikan:
  - PDF CV: `.photo-cell img` memakai `max-width: 100%; max-height: 204px; width: auto; height: auto;` dengan `overflow: hidden` pada `.photo-cell`.
  - Portal: memakai `aspect-ratio: 3 / 4`, `object-fit: cover`, `object-position: center top`, `loading="lazy"`, dan menyeragamkan badge status menjadi **Tersedia** hingga diproses admin.

### BUG-03 — Duplikat Nomor Enquiry Aktif
- Skenario: `B3`
- Akar masalah: `PublicEnquiryController::store()` langsung membuat baris baru meski nomor WA yang sama masih berstatus `new`.
- Perbaikan: Jika nomor WA ternormalisasi sudah memiliki enquiry berstatus `new`, data diperbarui dan langsung mengembalikan `wa_url` tanpa membuat baris duplikat.

### BUG-04 — Urutan Migrasi `alter_admins_level_column_enum`
- Skenario: Persiapan / Migrasi dari DB kosong
- Akar masalah: `database/migrations/2026_06_29_065324_alter_admins_level_column_enum.php` bertanggal lebih awal dari `2026_11_11_000001_create_arafaire_tables.php`.
- Perbaikan: Menambahkan guard `if (Schema::hasTable('admins'))` pada `up()` dan `down()`, lalu menjalankan `migrate` + `DatabaseSeeder` + `CountrySeeder`.

## Tidak Diubah Sesuai Konfirmasi User
- Jalur B (`+ Tambah Calon Client` manual oleh Admin Brunei — `B6–B8`) tidak ditambahkan.
- Foto profil pekerja tetap di `public/uploads/` (`F1`).
- Validasi resolusi minimum foto (`G6`) tidak ditambahkan.

## Bukti Uji Ulang
- `php -l` pada seluruh file PHP/Blade yang diubah: `0 syntax error`.
- `npx.cmd vite build`: exit code `0`.
- `php artisan migrate --force` + `DatabaseSeeder` + `CountrySeeder`: exit code `0`.
- Smoke test HTTP (`GET /`, `/enquiry`, `/lowongan/1`, `/pekerja/1`, `/portal`, `/portal/login`, `/biodata/nonexistent-token`, `/admin`), `PublicEnquiryController::store()`, dan query `Country`: semua **PASS**.

## File yang Diubah
- `resources/js/Admin/Lowongan/Show.vue` (BUG-01)
- `database/seeders/DatabaseSeeder.php` (BUG-01)
- `resources/views/pdf/biodata-pekerja.blade.php` (BUG-02)
- `resources/js/Frontend/Portal/Index.vue` (BUG-02)
- `resources/js/Frontend/Portal/Show.vue` (BUG-02)
- `app/Http/Controllers/PublicEnquiryController.php` (BUG-03)
- `database/migrations/2026_06_29_065324_alter_admins_level_column_enum.php` (BUG-04)
- `TEST-REPORT.md`
