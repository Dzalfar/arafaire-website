# PRD — Role, Biodata Multi-Negara & Portal Client
Project: Website Arafaire Employment Agency (Laravel + PHP)
Versi: 1.3 (revisi: masa akun dihitung sejak akses pertama, akun tidak pernah diakses terhapus 3 hari sejak dibuat, maks. 4 pilihan, 6 negara Asia dikelola Owner)

---

## 1. Ringkasan

Website **tidak menampilkan biodata pekerja ke publik**. Calon client mengisi data singkat di website lalu diarahkan ke WhatsApp Admin Brunei. Data calon client tersimpan di database dan muncul sebagai **notifikasi di web admin**. Admin Brunei mengonfirmasi lewat web dan memberi **akun + link portal**. Client memilih pekerja di portal, lalu klik tombol WA untuk kembali ke WhatsApp admin.

Biodata pekerja diinput oleh **Admin Indonesia** dan oleh **mitra di negara lain lewat halaman web khusus** yang dibuat **Owner**. Semua tersimpan di database, otomatis menjadi **PDF CV bertemplate**, dan tampil di portal client.

---

## 2. Analisis Struktur Existing (Asumsi — perlu diverifikasi dengan kode)

> Kode project belum terlampir saat dokumen ini dibuat. Sesuaikan nama tabel/file dengan kode sebenarnya.

Fitur existing yang diasumsikan sudah ada:
- Company profile (halaman publik)
- Form biodata otomatis → langsung menghasilkan PDF
- Pencatatan pekerja masuk & diterima per hari/bulan/tahun + laporan Excel/PDF
- Lowongan pekerjaan
- Role lama termasuk **Manajer Operasional** (akan dihapus)
- Tombol/form kontak WA yang menyimpan nomor client + data singkat (jika sudah ada, **dipakai ulang** sebagai dasar fitur enquiry)

Checklist sebelum implementasi:
- [ ] Autentikasi saat ini (Breeze/Jetstream/custom) dan kolom role di `users`
- [ ] Nama tabel biodata pekerja, kolom foto/dokumen
- [ ] Library PDF & template CV yang dipakai
- [ ] Tabel/controller kontak WA yang sudah ada
- [ ] Menu sidebar admin & lokasi middleware role
- [ ] Semua referensi `manajer_operasional` (route, menu, seeder, policy, view)

---

## 3. Role & Hak Akses

| Role | Kode | Hak akses |
|---|---|---|
| Owner (Super Admin) | `owner` | Semua fitur + **Staff**, **Pengaturan WA**, **Link Halaman Biodata Negara** |
| Admin Brunei | `admin_brunei` | Notifikasi calon client, konfirmasi & beri akses, kelola akun client, lihat semua biodata, laporan |
| Admin Indonesia | `admin_indonesia` | **Hanya** pembuatan biodata (form + PDF CV + daftar miliknya) |
| Client | `client` | Login portal, lihat semua biodata, pilih pekerja, unduh PDF, tombol WA ke admin |
| Pengisi Negara (tanpa akun) | — | Hanya halaman biodata negaranya lewat link token dari Owner |

Perubahan:
- **Hapus** Manajer Operasional (menu, route, policy, seeder).
- **Staff** dan **Pengaturan WA** hanya untuk `owner`.
- Implementasi: kolom `role` enum di `users` + middleware `role:owner,admin_brunei`.

### Matriks Menu

| Menu | owner | admin_brunei | admin_indonesia | client |
|---|:-:|:-:|:-:|:-:|
| Dashboard | ✅ | ✅ | ❌ (langsung ke biodata) | ✅ (portal) |
| Buat Biodata | ✅ | ✅ | ✅ | ❌ |
| Daftar Semua Biodata | ✅ | ✅ | ❌ (hanya miliknya) | ✅ (read-only) |
| Notifikasi Calon Client | ✅ | ✅ | ❌ | ❌ |
| Akun Client & Pilihan Pekerja | ✅ | ✅ | ❌ | ❌ |
| Link Halaman Biodata Negara | ✅ | ❌ | ❌ | ❌ |
| Laporan (Excel/PDF) | ✅ | ✅ | ❌ | ❌ |
| Staff | ✅ | ❌ | ❌ | ❌ |
| Pengaturan WA | ✅ | ❌ | ❌ | ❌ |

---

## 4. Fitur 1 — Admin Indonesia (Pembuatan Biodata Saja)

- Setelah login langsung diarahkan ke **Buat Biodata**.
- Hanya melihat biodata buatannya sendiri (`created_by = auth()->id()`).
- Output: simpan ke database + **PDF CV otomatis** (template yang sama dengan halaman negara).
- Akses ke route lain → `403`.

---

## 5. Fitur 2 — Alur Calon Client → Portal

### 5.1 Alur Lengkap

```
[Website publik] Calon client isi form singkat (nama, no. WA, kebutuhan)
   → data tersimpan di DB (client_enquiries) → redirect otomatis ke WA Admin Brunei (pesan terisi)
   → [Web admin] muncul notifikasi calon client baru (nomor + data singkat)
   → Admin Brunei klik "Konfirmasi & Beri Akses" → sistem buat akun + link portal
   → Admin klik tombol WA → buka chat ke client dengan link, username, password
   → Client login PERTAMA KALI → hitungan 3 hari dimulai
     (jika client tidak pernah login dalam 3 hari sejak akun dibuat → akun otomatis terhapus)
   → Client melihat biodata semua negara → klik "Pilih Pekerja" (maks. 4)
   → Client klik tombol "Hubungi Admin via WA" → redirect ke WA Admin Brunei (pesan berisi pekerja pilihan)
   → [Web admin] notifikasi "Client X memilih pekerja Y" → admin proses → status hired / batal
   → Tidak jadi ambil pekerja dalam 3 hari sejak akses pertama → akun dihapus (otomatis / manual oleh Admin Brunei)
```

### 5.2 Form Enquiry Publik (Calon Client)
- Field: nama, nomor WA (dinormalisasi format internasional), kebutuhan (Domestic Helper / Elderly Care / Skilled & General Worker / Lainnya), keterangan singkat (opsional).
- Saat submit: simpan ke `client_enquiries` (status `new`) → kirim notifikasi ke Admin Brunei → redirect ke `https://wa.me/{nomor_admin_brunei}?text={pesan_terisi}`.
- Proteksi: rate limit, honeypot, validasi nomor. Nomor admin Brunei diambil dari Pengaturan WA.
- Tanpa webhook / API WA: seluruh pencatatan dilakukan oleh website sendiri.

```
Pesan terisi contoh:
Halo Arafaire, saya {nama} ({no_wa}). Saya mencari {kebutuhan}. {keterangan}
```

### 5.3 Notifikasi di Web Admin Brunei
- Badge angka + daftar "Calon Client Baru" (nomor WA, nama, kebutuhan, waktu) di dashboard dan sidebar; polling tiap 30 detik (atau Laravel Echo).
- Status enquiry: `new → confirmed (akses diberikan) → selected → hired / expired / cancelled`.
- Aksi di tiap baris: **Konfirmasi & Beri Akses**, Tolak/Batal, Buka WA.

### 5.4 Konfirmasi & Pemberian Akses (oleh Admin Brunei)
- Tombol **"Konfirmasi & Beri Akses"** membuat:
  - `username` otomatis (contoh `client-7421`)
  - `password` acak 10 karakter (ditampilkan sekali, disimpan hash)
  - `valid_days = 3` (default dapat diubah Owner); `first_login_at` dan `expires_at` masih kosong sampai client login pertama kali
- Muncul tombol **"Kirim via WA"** → `wa.me/{no_client}?text=...` berisi pesan dari template:

```
Halo {nama}, terima kasih telah menghubungi Arafaire Employment Agency.
Silakan lihat kandidat pekerja kami:
Link    : {url_portal}
Username: {username}
Password: {password}
Akun berlaku {valid_days} hari sejak pertama kali Anda login.
```

### 5.5 Portal Client
- Semua route biodata wajib `auth` + `role:client`; tidak ada biodata di halaman publik.
- Menampilkan **seluruh biodata dari semua negara** (Indonesia, Malaysia, India, Nigeria, dst.), hanya status `available`.
- Fitur: kartu pekerja, filter (negara, kategori, umur, pengalaman, bahasa), pencarian, detail, unduh PDF CV.
- **Tombol "Pilih Pekerja"**: menyimpan ke `worker_selections` dan memberi notifikasi ke Admin Brunei.
  - **Maksimal 4 pekerja** per client; pilihan ke-5 ditolak dengan pesan jelas. Client dapat membatalkan pilihan sebelum diproses admin.
  - Pekerja yang dipilih **tetap tampil** (status tetap `available`) dan bisa dipilih client lain **sampai admin memproses** (admin mengubah status menjadi `placed`).
- **Tombol "Hubungi Admin via WA"**: redirect ke WA Admin Brunei dengan pesan berisi username dan daftar pekerja pilihan (ID + nama).

```
Pesan contoh:
Halo Admin Arafaire, saya {username}. Saya memilih pekerja: {ID-001 Nama A}, {ID-014 Nama B}. Mohon diproses.
```

### 5.6 Masa Berlaku & Penghapusan Akun (3 Hari Sejak Akses Pertama)
- **Hitungan dimulai saat client login pertama kali:** `first_login_at = now()`, `expires_at = first_login_at + valid_days`. Login berikutnya tidak mengubah `expires_at`.
- Halaman portal menampilkan sisa waktu akun (countdown) ke client.
- **Akun tidak pernah diakses:** jika `first_login_at` masih kosong dan `created_at + valid_days` (3 hari) sudah lewat, akun otomatis terhapus. Enquiry menjadi `expired`.
- **Otomatis:** Scheduler `clients:expire` tiap jam menjalankan dua aturan di atas: (a) sudah login tapi `expires_at < now()`, (b) belum pernah login dan sudah lewat 3 hari sejak dibuat. Akun `hired` dikecualikan. Login dicabut dan enquiry menjadi `expired`.
- **Manual:** Admin Brunei punya tombol **Hapus/Nonaktifkan Akun** di halaman Akun Client bila calon majikan tidak mengambil pekerja sebelum 3 hari.
- Bila client `hired`: akun tidak dihapus otomatis; pekerja berubah `placed`.
- Semua aksi dicatat di `activity_logs`.

```php
// app/Console/Commands/ExpireClientAccounts.php
public function handle()
{
    ClientAccount::where('status', 'active')
        ->where(function ($q) {
            // (a) sudah pernah login, masa 3 hari sejak akses pertama habis
            $q->where('expires_at', '<', now())
              // (b) tidak pernah login, 3 hari sejak akun dibuat
              ->orWhere(fn ($q2) => $q2->whereNull('first_login_at')
                  ->whereRaw('created_at < DATE_SUB(NOW(), INTERVAL valid_days DAY)'));
        })
        ->each(function ($acc) {
            $acc->enquiry?->update(['status' => 'expired']);
            $acc->user()->delete();
            $acc->update(['status' => 'expired']);
        });
}

// routes/console.php (Laravel 11)
Schedule::command('clients:expire')->hourly();
```

---

## 6. Fitur 3 — Owner: Staff & Pengaturan WA

- **Staff** (owner only): CRUD akun `admin_brunei` dan `admin_indonesia`, aktif/nonaktif, reset password. Tanpa Manajer Operasional.
- **Pengaturan WA** (owner only):
  - Nomor WA Admin Brunei (tujuan redirect enquiry & pemilihan pekerja)
  - Template pesan enquiry, template akun client, template pemilihan pekerja
  - Durasi default akun client (default 3 hari, dihitung sejak login pertama client)
  - (Opsional) API WA untuk kirim otomatis — tidak wajib

---

## 7. Fitur 4 — Halaman Web Biodata Per Negara (Dikelola Owner)

### 7.1 Tujuan
Owner membuat **link halaman website pengisian biodata** untuk **6 negara Asia** (daftar negara dipilih/ditambah Owner lewat menu). Bukan form sederhana, melainkan halaman web berbrand Arafaire (mengikuti DESIGN.md) yang dipakai mitra di negara tersebut untuk mengisi biodata pekerja. Hasilnya langsung menjadi **PDF CV bertemplate**, tersimpan di database, dan otomatis muncul di portal client.

### 7.2 Halaman Biodata Negara (`/biodata/{token}`)
- **Header** logo Arafaire + nama negara & bendera (terkunci sesuai token).
- **Wizard multi-langkah** dengan progress bar:
  1. Data pribadi
  2. Keluarga
  3. Pendidikan
  4. Pengalaman kerja (bisa tambah banyak baris)
  5. Keahlian & bahasa
  6. Foto & dokumen
  7. Review
- **Pratinjau CV langsung** (live preview template PDF) di sisi kanan / tab di mobile.
- Simpan draft otomatis (session/local storage), validasi tiap langkah, upload foto dengan crop.
- **Submit** → data masuk `workers` → **PDF CV dibuat otomatis dan terunduh** → halaman sukses dengan tombol "Unduh PDF" dan "Isi Biodata Baru".
- Template PDF CV **satu template yang sama** dengan Admin Indonesia (logo, foto, data pribadi, pengalaman, keahlian, kode pekerja).
- Bahasa halaman: Inggris (opsi bahasa lain bisa ditambah).

### 7.3 Aturan Akses & Keamanan
- Pembuatan, daftar, nonaktif, regenerate link: **hanya `owner`**.
- Satu link unik per negara: token acak 40 karakter (bukan nama negara), dapat aktif/nonaktif, kedaluwarsa opsional, regenerate (link lama mati).
- Biodata yang masuk: `source = country_link`, `country_id` sesuai token, status `available` (atau `pending_review` bila moderasi diaktifkan).
- Rate limit, honeypot, validasi file (jpg/png maks 2 MB, PDF dokumen maks 5 MB). Halaman tidak menampilkan data pekerja lain. `noindex`.

### 7.4 Seeder Negara
Tabel `countries` dikelola Owner (nama, kode ISO, bendera, aktif), sehingga negara bisa ditambah/diubah tanpa mengubah kode. Seed awal hanya Indonesia; 6 negara Asia lainnya ditambahkan Owner setelah daftar final dari client.

---

## 8. Skema Database (Migrasi)

```
users
  id, name, username/email (unique), password, role (enum: owner|admin_brunei|admin_indonesia|client),
  is_active, last_login_at, timestamps

countries
  id, name, iso_code, flag_path (nullable), is_active, timestamps

biodata_links
  id, country_id (fk), token (unique), is_active, expires_at (nullable),
  created_by (fk users), last_used_at, submissions_count, timestamps

workers                       -- gunakan/ubah tabel biodata existing
  id, worker_code (unique), country_id (fk), source (admin_indonesia|country_link),
  created_by (nullable fk users), biodata_link_id (nullable fk),
  full_name, gender, birth_place, birth_date, religion, marital_status, children_count,
  height, weight, education, languages, work_experience (json), skills (json),
  category (domestic_helper|elderly_care|skilled_general), photo_path,
  status (pending_review|available|reserved|placed|inactive),
  pdf_path (nullable), timestamps, softDeletes

client_enquiries              -- dari form enquiry web
  id, name, phone, need_type, note (nullable),
  status (new|confirmed|selected|hired|expired|cancelled),
  handled_by (nullable fk users), confirmed_at, timestamps

client_accounts
  id, user_id (fk users), enquiry_id (fk), created_by (fk users),
  status (active|hired|expired|deleted), valid_days (default 3),
  first_login_at (nullable), expires_at (nullable, diisi saat login pertama), last_login_at, timestamps

worker_selections             -- pekerja yang dipilih client (maks. 4 per client_account)
  id, client_account_id (fk), worker_id (fk), status (pending|processed|cancelled), timestamps
  unique (client_account_id, worker_id)

wa_settings                   -- 1 baris
  id, brunei_admin_number, enquiry_template, account_template, selection_template,
  account_valid_days (default 3), timestamps

activity_logs
  id, user_id (nullable), action, subject_type, subject_id, meta (json), created_at
```

Notifikasi memakai tabel bawaan Laravel `notifications` (channel `database`): `NewClientEnquiry`, `WorkerSelected`.

---

## 9. Route Utama

```php
// Publik (tanpa login)
Route::post('/enquiry', [PublicEnquiryController::class, 'store'])->middleware('throttle:5,1'); // simpan lalu redirect ke wa.me
Route::get('/biodata/{token}', [CountryBiodataController::class, 'page']);
Route::post('/biodata/{token}', [CountryBiodataController::class, 'store'])->middleware('throttle:10,1');
Route::get('/biodata/{token}/pdf/{worker}', [CountryBiodataController::class, 'pdf']); // signed URL

// Owner saja
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('staff', StaffController::class);
    Route::get('/pengaturan-wa', [WaSettingController::class, 'edit']);
    Route::put('/pengaturan-wa', [WaSettingController::class, 'update']);
    Route::resource('biodata-links', BiodataLinkController::class);
    Route::post('biodata-links/{link}/regenerate', [BiodataLinkController::class, 'regenerate']);
});

// Admin Brunei + Owner
Route::middleware(['auth', 'role:owner,admin_brunei'])->group(function () {
    Route::get('/enquiries', [EnquiryController::class, 'index']);
    Route::post('/enquiries/{enquiry}/confirm', [ClientAccountController::class, 'store']); // buat akun + link
    Route::resource('client-accounts', ClientAccountController::class)->only(['index', 'update', 'destroy']);
    Route::get('/selections', [SelectionController::class, 'index']);
    Route::get('/laporan', [ReportController::class, 'index']);
});

// Admin Indonesia + Brunei + Owner
Route::middleware(['auth', 'role:owner,admin_brunei,admin_indonesia'])->group(function () {
    Route::resource('biodata', WorkerController::class);
    Route::get('/biodata/{worker}/pdf', [WorkerController::class, 'pdf']);
});

// Client
Route::middleware(['auth', 'role:client', 'client.active'])->prefix('portal')->group(function () {
    // Listener event Login: jika first_login_at kosong → isi first_login_at & expires_at
    Route::get('/', [PortalController::class, 'index']);
    Route::get('/pekerja/{worker}', [PortalController::class, 'show']);
    Route::get('/pekerja/{worker}/pdf', [PortalController::class, 'pdf']);
    Route::post('/pilih/{worker}', [PortalSelectionController::class, 'store']);
    Route::get('/hubungi-admin', [PortalSelectionController::class, 'whatsapp']); // redirect wa.me + pilihan
});
```

Middleware `client.active`: tolak jika `client_accounts.status != active` atau `expires_at` lewat.

---

## 10. Struktur File yang Ditambah/Diubah

```
app/Http/Middleware/{RoleMiddleware,EnsureClientActive}.php
app/Http/Controllers/{Staff,WaSetting,BiodataLink,CountryBiodata,PublicEnquiry,Enquiry,ClientAccount,Portal,PortalSelection,Selection}Controller.php
app/Console/Commands/ExpireClientAccounts.php
app/Models/{Country,BiodataLink,ClientEnquiry,ClientAccount,WorkerSelection,WaSetting,ActivityLog}.php
app/Notifications/{NewClientEnquiry,WorkerSelected}.php
app/Services/{WhatsappLinkService,PdfCvService}.php      // WhatsappLinkService: bangun URL wa.me + pesan dari template
resources/views/pdf/cv.blade.php                         // 1 template CV untuk semua sumber biodata
resources/views/{owner,brunei,indonesia,portal,public/enquiry,public/country-biodata}/*
database/migrations/*  (tabel bagian 8)
database/seeders/{CountrySeeder,OwnerSeeder}.php
```

Pembersihan: hapus semua referensi `manajer_operasional`; pindahkan/nonaktifkan user lama dengan role tersebut.

---

## 11. Keamanan

- Password client di-hash; plaintext hanya tampil sekali saat dibuat.
- Token link negara acak & dapat di-revoke; halaman tidak membocorkan data pekerja lain.
- File foto/PDF di `storage/app/private`, disajikan lewat controller berotorisasi / signed URL.
- Rate limit pada form enquiry, halaman biodata, dan login; `noindex` untuk portal dan halaman negara.
- Audit log: pembuatan/penghapusan akun, regenerate link, perubahan staff, pemilihan pekerja.

---

## 12. Urutan Pengerjaan

1. Analisis kode existing + checklist bagian 2
2. Role baru, middleware, hapus Manajer Operasional
3. Batasi Admin Indonesia (hanya biodata)
4. Menu Staff & Pengaturan WA khusus Owner
5. Template PDF CV tunggal + `PdfCvService`
6. Tabel `countries`, `biodata_links`, halaman wizard biodata per negara + PDF otomatis
7. Form enquiry publik → simpan → redirect WA + notifikasi Admin Brunei
8. Konfirmasi & pemberian akses (akun, link, tombol WA)
9. Portal client (daftar, filter, detail, PDF, pilih pekerja, tombol WA ke admin)
10. Scheduler akun 3 hari + hapus manual
11. Pengujian (role, expiry, token, upload, alur WA) dan deploy

---

## 13. Kriteria Selesai

- [ ] Manajer Operasional hilang sepenuhnya
- [ ] Admin Indonesia hanya bisa membuka halaman biodata miliknya
- [ ] Staff & Pengaturan WA hanya terlihat dan bisa diakses Owner
- [ ] Biodata tidak bisa diakses tanpa login (cek via URL langsung)
- [ ] Form enquiry menyimpan nomor + data singkat, lalu redirect ke WA Admin Brunei
- [ ] Notifikasi calon client muncul di web Admin Brunei dengan tombol Konfirmasi & Beri Akses
- [ ] Akun + link + password terkirim lewat tombol WA; hitungan 3 hari mulai saat client login pertama
- [ ] Akun hilang otomatis setelah 3 hari sejak akses pertama atau dihapus manual oleh Admin Brunei
- [ ] Akun yang tidak pernah diakses terhapus otomatis 3 hari sejak dibuat
- [ ] Client bisa memilih maksimal 4 pekerja; pilihan ke-5 ditolak
- [ ] Pekerja terpilih tetap tampil sampai admin memproses
- [ ] Tombol WA mengarah kembali ke Admin Brunei dengan data pilihan
- [ ] Owner membuat link halaman biodata untuk 6 negara Asia; hanya Owner yang mengelolanya
- [ ] Biodata dari halaman negara tersimpan, PDF CV otomatis terunduh, dan tampil di portal client
