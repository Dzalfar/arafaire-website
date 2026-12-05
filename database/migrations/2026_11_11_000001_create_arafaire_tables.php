<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('admins')) {
            Schema::create('admins', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('username', 191)->unique();
                $table->string('email', 191)->unique();
                $table->string('no_wa', 30)->default('6281234567890');
                $table->string('password')->nullable();
                $table->enum('level', ['operational_manager', 'talent_divission', 'admin', 'owner'])->default('admin');
                $table->rememberToken();
                $table->timestamp('email_verified_at')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('admins', function (Blueprint $table) {
                if (!Schema::hasColumn('admins', 'no_wa')) {
                    $table->string('no_wa', 30)->default('6281234567890')->after('email');
                }
            });
        }

        if (!Schema::hasTable('lowongan')) {
            Schema::create('lowongan', function (Blueprint $table) {
                $table->id();
                $table->string('perusahaan')->default('Arafaire Employment Agency');
                $table->string('posisi');
                $table->text('skill')->nullable();
                $table->text('deskripsi');
                $table->integer('kuota')->default(10);
                $table->string('lokasi')->default('Indonesia / Overseas');
                $table->enum('status', ['buka', 'tutup'])->default('buka');
                $table->string('foto')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pekerja')) {
            Schema::create('pekerja', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lowongan_id')->constrained('lowongan')->onDelete('cascade');
                $table->string('kode_pekerja', 50);

                // 1. Personal Particulars
                $table->string('nama');
                $table->string('tempat_lahir', 100);
                $table->date('tanggal_lahir');
                $table->integer('umur')->nullable();
                $table->enum('jenis_kelamin', ['Laki-Laki', 'Perempuan'])->default('Perempuan');
                $table->string('status_perkawinan', 50)->default('Married');
                $table->integer('tinggi_badan')->nullable();
                $table->integer('berat_badan')->nullable();

                // Children & Siblings
                $table->string('umur_anak_laki', 100)->nullable();
                $table->string('umur_anak_perempuan', 100)->nullable();
                $table->string('umur_saudara_laki', 100)->nullable();
                $table->string('umur_saudara_perempuan', 100)->nullable();
                $table->string('anak_ke', 20)->nullable();

                // Race, Religion, Nationality
                $table->string('suku', 100)->nullable();
                $table->string('agama', 50)->default('Islam');
                $table->string('warganegara', 100)->default('Indonesia');

                // Family / Next-of-Kin
                $table->string('nama_pasangan')->nullable();
                $table->string('umur_pasangan', 20)->nullable();
                $table->string('nama_ayah')->nullable();
                $table->string('umur_ayah', 20)->nullable();
                $table->string('nama_ibu')->nullable();
                $table->string('umur_ibu', 20)->nullable();

                // Address, Tel, Last Job, Medical
                $table->text('alamat');
                $table->string('phone', 30)->nullable();
                $table->string('kerja_terakhir')->nullable();
                $table->boolean('medical_check')->default(true);

                // 2. Agency Use (Passport & Education)
                $table->string('no_paspor', 100)->nullable();
                $table->date('tgl_keluar_paspor')->nullable();
                $table->string('tempat_keluar_paspor', 100)->nullable();
                $table->date('tgl_expired_paspor')->nullable();
                $table->string('pendidikan_terakhir', 100)->nullable();

                // 3. Language Proficiency
                $table->string('bahasa_indonesia_tulis', 50)->default('GOOD');
                $table->string('bahasa_indonesia_cakap', 50)->default('GOOD');
                $table->string('bahasa_inggris_tulis', 50)->default('-');
                $table->string('bahasa_inggris_cakap', 50)->default('-');
                $table->string('bahasa_mandarin_tulis', 50)->default('-');
                $table->string('bahasa_mandarin_cakap', 50)->default('-');

                // 4. Complexion & Work Preferences
                $table->enum('warna_kulit', ['Dark', 'Tanned', 'Fair'])->default('Tanned');
                $table->json('work_preferences')->nullable();

                // 5. Expected Salary & Deduction
                $table->string('expected_salary', 100)->default('$450 PER MONTH');
                $table->string('total_deduction', 100)->default('$1,200 PER ENTRY');
                $table->text('catatan_salary')->nullable();

                // 6. Photos
                $table->string('foto')->nullable();
                $table->string('foto_passport')->nullable();

                // 7. Status & Reporting Dates
                $table->enum('status', ['tersedia', 'dipesan', 'diterima', 'nonaktif'])->default('tersedia');
                $table->date('tanggal_masuk');
                $table->date('tanggal_diterima')->nullable();
                $table->string('nama_majikan')->nullable();
                $table->text('catatan_admin')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pemesanan')) {
            Schema::create('pemesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pekerja_id')->constrained('pekerja')->onDelete('cascade');
                $table->foreignId('lowongan_id')->constrained('lowongan')->onDelete('cascade');
                $table->string('nama_majikan');
                $table->string('no_wa_majikan', 30);
                $table->text('alamat_majikan');
                $table->text('catatan')->nullable();
                $table->enum('status', ['pending', 'dihubungi', 'diterima', 'batal'])->default('pending');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('pemesanan');
        Schema::dropIfExists('pekerja');
        Schema::dropIfExists('lowongan');
    }
};

