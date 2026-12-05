# AI-TEST-AND-FIX.md — Instruksi Testing & Perbaikan Bug (Arafaire, Laravel + PHP)

Dokumen ini untuk AI coding assistant. Tugasmu: **menguji sistem berdasarkan `PRD-ARAFAIRE-v2.md`, menemukan kesalahan, lalu memperbaiki HANYA kesalahan yang kamu temukan.**

---

## 1. Aturan Utama (WAJIB)

1. **Jangan menambah fitur, refactor, mengganti nama, merapikan kode, atau mengubah desain** yang tidak terkait bug temuanmu.
2. **Hanya ubah file/baris yang menjadi penyebab bug.** Perubahan sekecil mungkin.
3. **Jangan mengubah PRD, DESIGN.md, struktur database, atau data** kecuali bug disebabkan langsung olehnya. Jika perlu migrasi, buat migrasi baru (jangan edit migrasi lama yang sudah dijalankan) dan jelaskan alasannya.
4. **Jangan hapus data, file, atau user** untuk "membersihkan" sesuatu.
5. **Jangan upgrade package/versi framework** atau menambah dependency kecuali bug tidak bisa diperbaiki tanpanya (tulis alasannya).
6. Jika ragu apakah sesuatu bug atau fitur yang memang diminta, **catat sebagai "Perlu Konfirmasi"**, jangan diubah.
7. Perbaiki satu bug per langkah, lalu uji ulang bug itu dan area terkait (regresi) sebelum lanjut.
8. Jangan menyentuh `.env` produksi atau kredensial. Gunakan database/environment testing.
9. Jangan menjalankan perintah destruktif (`migrate:fresh`, `db:wipe`, `rm -rf`) di data nyata.

---

## 2. Persiapan

```bash
git status && git checkout -b fix/ai-testing        # kerja di branch terpisah
composer install && cp .env.example .env.testing     # env testing, DB terpisah
php artisan key:generate --env=testing
php artisan migrate --env=testing
php artisan route:list                               # petakan semua route
php artisan test                                     # catat baseline: yang sudah gagal SEBELUM kamu ubah
```

- Catat hasil baseline. Kegagalan yang sudah ada sebelum perubahanmu dilaporkan, bukan otomatis diperbaiki kecuali termasuk bug temuan sesuai skenario di bawah.
- Buat data uji: 1 owner, 1 admin_brunei, 1 admin_indonesia, 1 client, beberapa negara, 5+ pekerja (campur negara/kategori).

---

## 3. Skenario Pengujian

Tandai tiap kasus: ✅ lulus / ❌ gagal / ⚠️ perlu konfirmasi.

### A. Role & Hak Akses
| # | Kasus | Hasil yang benar |
|---|---|---|
| A1 | Cari referensi `manajer|manager|operasional` di app/, routes/, resources/, database/ | Tidak ada role Manajer Operasional tersisa |
| A2 | Admin Indonesia login | Langsung ke Buat Biodata |
| A3 | Admin Indonesia buka `/enquiries`, `/staff`, `/pengaturan-wa`, `/biodata-links`, `/laporan`, `/portal` | 403 semua |
| A4 | Admin Indonesia lihat daftar biodata | Hanya biodata buatannya |
| A5 | Admin Brunei buka `/staff`, `/pengaturan-wa`, `/biodata-links` | 403 |
| A6 | Owner buka semua menu di atas | Berhasil |
| A7 | Client buka rute admin (`/enquiries`, `/biodata`, dll) | 403 / redirect login |
| A8 | Tamu (belum login) buka `/portal`, `/biodata` (admin), `/enquiries` | Redirect ke login |
| A9 | Menu sidebar sesuai role (matriks menu di PRD bagian 3) | Menu yang tidak berhak tidak tampil |

### B. Enquiry (Jalur A & B)
| # | Kasus | Hasil yang benar |
|---|---|---|
| B1 | Submit form `/enquiry` dengan data valid | Tersimpan `source=web_form`, redirect ke `wa.me/{nomor admin}` dengan pesan terisi |
| B2 | Submit dengan nomor tidak valid / kosong | Validasi gagal, pesan error jelas |
| B3 | Submit nomor yang sama saat enquiry aktif | Ditolak/ditangani, tidak ada data ganda |
| B4 | Submit >5 kali/menit | Terkena rate limit |
| B5 | Notifikasi muncul di Admin Brunei setelah B1 | Badge + daftar muncul |
| B6 | Admin Brunei "+ Tambah Calon Client" | Tersimpan `source=admin_manual`, `created_by` terisi |
| B7 | Admin Brunei tambah manual nomor duplikat | Ditolak, membuka data lama |
| B8 | Tombol salin/kirim link form enquiry | Link benar sesuai pengaturan |
| B9 | **Resize jendela browser di halaman `/enquiry`** (desktop → kecil → besar, DevTools responsive, rotasi) | **Tetap di halaman, isian tidak hilang, tidak redirect ke Home** |
| B10 | Ketuk input di HP/emulator (keyboard muncul) | Halaman tidak tertutup |

### C. Akun Client & Masa Berlaku
| # | Kasus | Hasil yang benar |
|---|---|---|
| C1 | "Konfirmasi & Beri Akses" | Akun dibuat, username otomatis, password acak tampil sekali, `first_login_at` & `expires_at` kosong |
| C2 | Tombol "Kirim via WA" | URL `wa.me/{no client}` dengan template berisi link, username, password |
| C3 | Client login pertama | `first_login_at` terisi, `expires_at = first_login_at + 3 hari` |
| C4 | Client login kedua kali | `expires_at` TIDAK berubah |
| C5 | Majukan waktu >3 hari sejak login pertama, jalankan `php artisan clients:expire` | Akun terhapus, enquiry `expired` |
| C6 | Akun tidak pernah login, majukan waktu >3 hari sejak dibuat, jalankan `clients:expire` | Akun terhapus |
| C7 | Akun berstatus `hired` | Tidak ikut terhapus |
| C8 | Admin Brunei hapus/nonaktifkan akun manual | Client tidak bisa login lagi |
| C9 | Client dengan akun expired mencoba login / akses `/portal` | Ditolak |
| C10 | Scheduler terdaftar `hourly` | Ada di `php artisan schedule:list` |
| C11 | Password tersimpan hash | Tidak ada plaintext di DB/log |

### D. Portal Client & Pilihan Pekerja
| # | Kasus | Hasil yang benar |
|---|---|---|
| D1 | Portal menampilkan pekerja semua negara | Ya, hanya `available` |
| D2 | Filter negara/kategori/umur/pengalaman/bahasa + pencarian | Hasil sesuai |
| D3 | Biodata tidak bisa dibuka tanpa login (URL langsung/PDF) | Ditolak |
| D4 | Pilih 1–4 pekerja | Tersimpan di `worker_selections`, notifikasi ke Admin Brunei |
| D5 | Pilih pekerja ke-5 | Ditolak dengan pesan jelas |
| D6 | Pilih pekerja yang sama dua kali | Tidak duplikat |
| D7 | Batalkan pilihan | Terhapus/`cancelled` |
| D8 | Pekerja yang sudah dipilih client lain | Tetap tampil sampai admin memproses |
| D9 | Tombol "Hubungi Admin via WA" | Redirect `wa.me` dengan username + daftar pilihan |
| D10 | Unduh PDF CV dari portal | PDF terbuka, data benar |
| D11 | Admin proses (`hired`/`placed`) | Pekerja tidak tampil lagi |

### E. Biodata Admin Indonesia & Halaman Negara
| # | Kasus | Hasil yang benar |
|---|---|---|
| E1 | Admin Indonesia isi biodata lengkap | Tersimpan + PDF CV otomatis |
| E2 | Owner buat link negara | Token acak 40 karakter, hanya owner yang bisa |
| E3 | Buka `/biodata/{token}` valid | Halaman wizard, negara terkunci |
| E4 | Token salah / nonaktif / kedaluwarsa / sudah regenerate | 404 atau halaman ditolak |
| E5 | Isi wizard 7 langkah + submit | Tersimpan (`source=country_link`, `country_id` benar), PDF CV otomatis terunduh |
| E6 | Upload foto >2 MB / bukan jpg-png / dokumen >5 MB | Ditolak |
| E7 | Biodata dari halaman negara tampil di portal client | Ya |
| E8 | Template PDF dari Admin Indonesia vs halaman negara | Identik |
| E9 | Halaman negara tidak menampilkan data pekerja lain | Benar |
| E10 | Rate limit & honeypot di form negara | Aktif |

### F. Keamanan & Umum
| # | Kasus |
|---|---|
| F1 | File foto/PDF tidak bisa diakses langsung lewat URL publik tanpa otorisasi |
| F2 | CSRF aktif di semua form POST |
| F3 | Validasi server-side (bukan hanya JS) |
| F4 | Tidak ada error 500, stack trace, atau data sensitif tampil di halaman |
| F5 | `storage/logs` bersih dari error baru setelah semua skenario |
| F6 | Responsive di 375px, 768px, 1280px untuk halaman publik, enquiry, portal, wizard |
| F7 | Audit log tercatat untuk aksi penting (akun, link, pilihan, staff) |

### G. Foto Pekerja (Temuan: foto gepeng / kualitas kurang baik)
Temuan awal dari tangkapan layar portal (`Jobs & Candidates`): foto pada kartu pekerja tampil **gepeng/melebar** dan ukurannya tidak seragam antar kartu.

| # | Kasus | Hasil yang benar |
|---|---|---|
| G1 | Lihat kartu pekerja di portal dengan foto rasio berbeda (potret, persegi, lanskap) | Semua foto tampil **proporsional, tidak melar/gepeng**, tinggi kartu seragam |
| G2 | Foto di halaman detail pekerja | Proporsi asli terjaga, tidak terdistorsi |
| G3 | Foto di PDF CV | Proporsi asli terjaga, tidak melar |
| G4 | Foto di daftar admin (Brunei/Indonesia) dan pratinjau CV wizard negara | Proporsional |
| G5 | Tampilan di 375px, 768px, 1280px | Foto tetap proporsional di semua ukuran |
| G6 | Upload foto resolusi rendah (mis. <400×500 px) | Ditolak atau diberi peringatan jelas |
| G7 | Upload foto dengan rasio tidak standar | Tidak merusak tampilan kartu (di-crop saat tampil atau saat upload) |
| G8 | Foto lambat dimuat / kartu loncat saat gambar muncul | Ada ruang tetap (aspect-ratio), `loading="lazy"` |
| G9 | Status label pada kartu ("Dipesan" / "Tersedia") | Sesuai PRD: pekerja tetap tampil dan bisa dipilih sampai admin memproses. **Jika label "Dipesan" muncul tapi PRD tidak punya status `reserved`, catat sebagai "Perlu Konfirmasi", jangan diubah.** |

**Panduan perbaikan foto gepeng (hanya jika G1–G5 gagal):**
- Penyebab yang paling sering: `<img>` diberi lebar dan tinggi tetap tanpa `object-fit`. Cari: `grep -rnE "<img|\.photo|\.worker.*img|object-fit|aspect" resources/views resources/css public/css`.
- Perbaikan CSS minimal pada elemen foto kartu/detail (jangan ubah kelas lain):

```css
.worker-photo {            /* atau kelas yang dipakai di kartu */
  width: 100%;
  aspect-ratio: 3 / 4;     /* rasio potret seragam */
  object-fit: cover;       /* crop, jangan di-stretch */
  object-position: center top; /* wajah tetap terlihat */
  display: block;
}
/* Tailwind: class="w-full aspect-[3/4] object-cover object-top" */
```

- Hilangkan atribut `width`/`height` yang memaksa dimensi ganda pada `<img>` bila menjadi penyebab.
- Di PDF CV (dompdf): atur dimensi foto dengan satu sisi saja, atau bungkus dalam kotak berukuran tetap dengan `overflow: hidden`, supaya rasio tidak melar.
- Jika foto yang tersimpan sendiri sudah rusak rasionya (di-stretch saat upload), perbaiki proses upload agar **crop**, bukan **resize paksa** (mis. Intervention Image `->cover(600, 800)`), dan simpan hasilnya sebagai file baru. **Jangan memproses ulang atau menimpa foto lama** tanpa konfirmasi.
- Kualitas foto yang kurang baik karena isi fotonya (latar tidak polos, posisi berbeda-beda, buram dari sumbernya) adalah masalah konten, bukan kode: catat di "Perlu Konfirmasi". Usulan validasi resolusi minimum boleh dicatat, tapi **jangan ditambahkan** tanpa persetujuan.

---

## 4. Cara Menangani Bug yang Ditemukan

Untuk setiap ❌:

1. **Reproduksi** dan catat langkahnya.
2. **Cari akar masalah** (file + baris). Untuk bug resize, cek: `grep -rnE "addEventListener\(['\"]resize|innerWidth|matchMedia|location\.href|history\.back|redirect\(\s*['\"]/['\"]" resources/ public/js app/ routes/`.
3. **Perbaiki seminimal mungkin** (satu perubahan, satu bug).
4. **Tambahkan test otomatis** (Feature/Unit test) khusus bug itu bila memungkinkan; jangan mengubah test lain.
5. **Uji ulang** bug tersebut + skenario terkait + `php artisan test`.
6. **Commit terpisah** per bug: `fix(<area>): <ringkas masalah>`.

Dilarang: memperbaiki hal yang tidak ada di daftar temuan, "sekalian merapikan", atau mengubah perilaku yang sudah sesuai PRD.

---

## 5. Format Laporan Akhir (simpan sebagai `TEST-REPORT.md`)

```markdown
# Test Report — <tanggal>

## Ringkasan
- Total kasus diuji: N | Lulus: N | Gagal (diperbaiki): N | Perlu konfirmasi: N | Belum bisa diuji: N

## Baseline
- Hasil `php artisan test` sebelum perubahan: ...

## Bug Ditemukan & Diperbaiki
### BUG-01 — <judul singkat>
- Skenario: <kode, mis. B9>
- Langkah reproduksi: ...
- Akar masalah: <file:baris>
- Perbaikan: <ringkas perubahan> (commit <hash>)
- Bukti uji ulang: <hasil>

## Perlu Konfirmasi (tidak diubah)
- <temuan + alasan ragu>

## Tidak Bisa Diuji
- <kasus + alasan, mis. butuh akun WA asli>

## File yang Diubah
- path/file.php (BUG-01)
```

---

## 6. Kriteria Selesai

- [ ] Semua skenario A–G sudah dijalankan dan dicatat
- [ ] Setiap bug punya akar masalah, perbaikan minimal, dan uji ulang
- [ ] Tidak ada file diubah di luar daftar perbaikan bug
- [ ] `php artisan test` lulus (atau kegagalan yang tersisa sudah dilaporkan sebagai baseline)
- [ ] `TEST-REPORT.md` lengkap

---

## 7. Prompt Siap Pakai

```
Kamu adalah QA engineer sekaligus developer untuk project Laravel + PHP "Arafaire Employment Agency".
Baca PRD-ARAFAIRE-v2.md dan AI-TEST-AND-FIX.md, lalu:
1. Jalankan persiapan dan semua skenario pengujian A–G (termasuk foto pekerja yang tampil gepeng).
2. Temukan kesalahan sistem dibanding PRD.
3. Perbaiki HANYA kesalahan yang kamu temukan, dengan perubahan sekecil mungkin.
   Jangan menambah fitur, refactor, atau mengubah apa pun di luar temuanmu.
4. Jika ragu apakah sesuatu itu bug, catat sebagai "Perlu Konfirmasi" dan jangan ubah.
5. Buat TEST-REPORT.md sesuai format di dokumen.
```
