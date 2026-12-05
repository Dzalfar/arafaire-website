// Walkthrough & Setup Instructions

//We have successfully resolved the environment issues on your new Windows device! Here is a summary of what was fixed and how to get your project running.

---

// 🛠️ Summary of Changes Made

//1. **Restored Missing Configuration File**: 
   - Created [vite.config.js](file:///c:/Users/Lenovo/Documents/GitHub/agafia/vite.config.js) in the project root. This file configure Vite to compile the Vue 3 + InertiaJS + Element Plus + SCSS frontend. (Previously it was omitted from the repo because it was ignored in `.gitignore`).
//2. **Restored Original Files**:
   - Restored [composer.lock](file:///c:/Users/Lenovo/Documents/GitHub/agafia/composer.lock) and matched [composer.json](file:///c:/Users/Lenovo/Documents/GitHub/agafia/composer.json) dependencies to generate older versions of PHP libraries compatible with your local **PHP 8.0.30**.
   - Restored the deleted database structure SQL file **`dev_tki.sql`** from Git history.
//3. **Set Up Environments**:
   - Copied `.env.example` to `.env` and successfully generated the Laravel app key.
   - Installed Composer and NPM dependencies, and verified compilation by running Vite asset builder successfully.

### 7. Perbaikan Pengiriman Email Verifikasi (Konfigurasi Mailer & Mengaktifkan Trigger)
* **Penyebab**: 
  * Pada berkas [RegisterController.php](file:///c:/Users/Lenovo/Documents/GitHub/agafia/app/Http/Controllers/Frontend/Auth/RegisterController.php), pemanggilan fungsi untuk mengirim email verifikasi `$data->sendEmailVerificationNotification()` dikomentari (`//`).
  * Pada berkas konfigurasi [.env](file:///c:/Users/Lenovo/Documents/GitHub/agafia/.env), mailer sebelumnya diatur menggunakan host `mailpit` di port `1025` yang tidak berjalan di komputer Anda, sehingga memicu exception `Connection could not be established`.
* **Solusi**:
  * Mengaktifkan kembali baris `$data->sendEmailVerificationNotification();` di dalam method `register` di [RegisterController.php](file:///c:/Users/Lenovo/Documents/GitHub/agafia/app/Http/Controllers/Frontend/Auth/RegisterController.php) agar email otomatis terkirim saat pendaftaran pertama kali.
  * Mengubah pengaturan mailer di [.env](file:///c:/Users/Lenovo/Documents/GitHub/agafia/.env) untuk menggunakan **Gmail SMTP**:
    * `MAIL_MAILER=smtp`
    * `MAIL_HOST=smtp.gmail.com`
    * `MAIL_PORT=587`
    * `MAIL_USERNAME=hafidzalghi@gmail.com`
    * `MAIL_PASSWORD=immovxvlkfnylzdm` (App Password Google)
    * `MAIL_ENCRYPTION=tls`
    * `MAIL_FROM_ADDRESS="hafidzalghi@gmail.com"`
    * `MAIL_FROM_NAME="Agavia web"`
  * Membersihkan konfigurasi cache Laravel menggunakan `php artisan config:clear` dan `php artisan cache:clear`.
* **Verifikasi**: 
  * Menjalankan registrasi simulasi baru menggunakan email `hafidzalghi@gmail.com`. Sistem berhasil mendaftarkan akun, mengirim email konfirmasi via Gmail SMTP, dan mengarahkan ke halaman verifikasi dengan status sukses tanpa exception. Tautan verifikasi email asli dikirimkan ke kotak masuk Gmail Anda.

---

// 📋 Step-by-Step Installation Instructions for Windows

//Follow these steps in order to get the project fully running on your new machine:

// Langkah 1: Aktifkan Ekstensi PHP `gd`
Proyek ini menggunakan library `intervention/image` untuk memproses gambar, yang membutuhkan ekstensi **GD** aktif di PHP Anda.
//1. Buka file konfigurasi **`php.ini`** Anda (biasanya di folder instalasi PHP atau XAMPP, misal `C:\xampp\php\php.ini`).
//2. Cari baris berikut:
   ```ini
   ;extension=gd
   ```
//3. Hapus tanda titik koma (`;`) di depannya untuk mengaktifkan ekstensi tersebut:
   ```ini
   extension=gd
   ```
//4. Simpan file `php.ini`. Jika Anda menggunakan XAMPP/WampServer, silakan restart Apache/PHP Anda.

/// Langkah 2: Buat Database MySQL & Impor Data
Karena tidak semua skema tabel didefinisikan lewat Laravel migration (proyek menggunakan file SQL dump untuk tabel custom seperti `user_details`, `lowongan`, dll.):
1. Jalankan MySQL Server Anda (misal via XAMPP Control Panel).
2. Buat database baru bernama **`laravel`** (atau nama database lain pilihan Anda).
3. Impor file **[dev_tki.sql](file:///c:/Users/Lenovo/Documents/GitHub/agafia/dev_tki.sql)** ke database tersebut. Anda bisa menggunakan tool seperti phpMyAdmin, DBeaver, HeidiSQL, atau terminal:
   ```powershell
   # Jika menggunakan terminal/cmd:
   mysql -u root -p laravel < dev_tki.sql
   ```

//Langkah 3: Sesuaikan Konfigurasi `.env`
Buka file **[.env](file:///c:/Users/Lenovo/Documents/GitHub/agafia/.env)** dan sesuaikan bagian database dengan kredensial MySQL Anda jika berbeda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4: Jalankan Server Aplikasi
Karena PowerShell membatasi eksekusi file script `.ps1` secara langsung di sistem Anda (yang menyebabkan `npm` error), Anda harus menjalankan `npm` menggunakan file wrapper `.cmd`-nya atau mem-bypass policy:

1. **Jalankan Laravel Backend Server**:
   Buka terminal/PowerShell di folder proyek dan jalankan:
   ```powershell
   php artisan serve
   ```
   Aplikasi backend Anda sekarang dapat diakses di: [http://127.0.0.1:8000](http://127.0.0.1:8000)

2. **Jalankan Vite Frontend Development Server**:
   Buka terminal/PowerShell baru di folder proyek dan jalankan:
   ```powershell
   npm.cmd run dev
   ```
   *Catatan: Pastikan menggunakan `npm.cmd` agar tidak terhalang oleh pembatasan Execution Policy Windows.*

---

## 🎉 Selesai!
Aplikasi Anda sekarang siap digunakan dan berjalan di lokal device baru Anda!
Jika Anda butuh login sebagai Administrator, Anda dapat menggunakan akun admin default yang ada di dalam database.
