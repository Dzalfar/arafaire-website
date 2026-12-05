<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Lowongan;
use App\Models\Pekerja;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Admin::updateOrCreate(
            ['username' => 'owner'],
            [
                'nama' => 'Admin Arafaire',
                'email' => 'owner@demo.com',
                'no_wa' => '6281234567890',
                'password' => '$2y$12$.XArAST2dxNbKpvuSckNoOkFHtYDGPOhafif7vHO0OM1wvUTKvCqu',
                'level' => 'admin_brunei',
                'email_verified_at' => now(),
            ]
        );

        Admin::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Super Admin',
                'email' => 'admin@arafaire.com',
                'no_wa' => '6281234567890',
                'password' => Hash::make('password'),
                'level' => 'owner',
                'email_verified_at' => now(),
            ]
        );

        $jobArt = Lowongan::updateOrCreate(
            ['posisi' => 'ART (Domestic Maids)'],
            [
                'perusahaan' => 'Arafaire Employment Agency',
                'skill' => 'General Housework, Cooking, Taking Care of Children/Aged',
                'deskripsi' => 'Tenaga kerja Asisten Rumah Tangga (Domestic Maids) terlatih untuk pekerjaan rumah tangga umum, memasak, dan merawat keluarga.',
                'kuota' => 25,
                'lokasi' => 'Indonesia & Luar Negeri',
                'status' => 'buka',
            ]
        );

        $jobWaiters = Lowongan::updateOrCreate(
            ['posisi' => 'Waiters'],
            [
                'perusahaan' => 'Arafaire Employment Agency',
                'skill' => 'Food & Beverage Service, Hospitality, Customer Service',
                'deskripsi' => 'Tenaga kerja pramusaji (Waiters) profesional dan berpengalaman di bidang restoran, perhotelan, serta pelayanan tamu.',
                'kuota' => 15,
                'lokasi' => 'Indonesia & Luar Negeri',
                'status' => 'buka',
            ]
        );

        $jobDriver = Lowongan::updateOrCreate(
            ['posisi' => 'Driver / Supir'],
            [
                'perusahaan' => 'Arafaire Employment Agency',
                'skill' => 'Driving, Vehicle Maintenance, Safe Navigation',
                'deskripsi' => 'Tenaga pengemudi pribadi dan operasional yang berpengalaman, memiliki SIM aktif, dan menguasai rute perjalanan.',
                'kuota' => 10,
                'lokasi' => 'Indonesia & Luar Negeri',
                'status' => 'buka',
            ]
        );

        $jobCaregiver = Lowongan::updateOrCreate(
            ['posisi' => 'Baby Sitter & Caregiver'],
            [
                'perusahaan' => 'Arafaire Employment Agency',
                'skill' => 'Taking Care of Aged, Baby Care, First Aid',
                'deskripsi' => 'Pengasuh bayi/anak (Baby Sitter) dan pendamping lansia (Caregiver) yang sabar, telaten, dan bersertifikat.',
                'kuota' => 20,
                'lokasi' => 'Indonesia & Luar Negeri',
                'status' => 'buka',
            ]
        );

        Pekerja::updateOrCreate(
            ['kode_pekerja' => 'ARF-001'],
            [
                'lowongan_id' => $jobWaiters->id,
                'nama' => 'Farhannudin',
                'tempat_lahir' => 'Garut',
                'tanggal_lahir' => '2002-06-12',
                'umur' => 24,
                'jenis_kelamin' => 'Laki-Laki',
                'status_perkawinan' => 'Married',
                'tinggi_badan' => 164,
                'berat_badan' => 47,
                'umur_anak_laki' => '-',
                'umur_anak_perempuan' => '-',
                'umur_saudara_laki' => '1',
                'umur_saudara_perempuan' => '1',
                'anak_ke' => '1',
                'suku' => 'Sunda',
                'agama' => 'Islam',
                'warganegara' => 'Indonesia',
                'nama_pasangan' => 'Siti Rahmah',
                'umur_pasangan' => '22',
                'nama_ayah' => 'Ahmad',
                'umur_ayah' => '52',
                'nama_ibu' => 'Aminah',
                'umur_ibu' => '48',
                'alamat' => 'Garut, Jawa Barat',
                'phone' => '0812-3456-7890',
                'kerja_terakhir' => 'Waiters',
                'medical_check' => true,
                'no_paspor' => 'C1234567',
                'tgl_keluar_paspor' => '2024-01-15',
                'tempat_keluar_paspor' => 'Bandung',
                'tgl_expired_paspor' => '2029-01-15',
                'pendidikan_terakhir' => 'SMK',
                'bahasa_indonesia_tulis' => 'GOOD',
                'bahasa_indonesia_cakap' => 'GOOD',
                'bahasa_inggris_tulis' => 'GOOD',
                'bahasa_inggris_cakap' => 'GOOD',
                'bahasa_mandarin_tulis' => '-',
                'bahasa_mandarin_cakap' => '-',
                'warna_kulit' => 'Tanned',
                'work_preferences' => ['Waiters', 'General Housework / Kerja Rumah'],
                'expected_salary' => '$450 PER MONTH',
                'total_deduction' => '$1,200 PER ENTRY',
                'status' => 'tersedia',
                'tanggal_masuk' => now()->toDateString(),
            ]
        );

        Pekerja::updateOrCreate(
            ['kode_pekerja' => 'ARF-002'],
            [
                'lowongan_id' => $jobArt->id,
                'nama' => 'Ujang Saepul Rohman',
                'tempat_lahir' => 'Cianjur',
                'tanggal_lahir' => '2002-01-25',
                'umur' => 24,
                'jenis_kelamin' => 'Laki-Laki',
                'status_perkawinan' => 'Married',
                'tinggi_badan' => 167,
                'berat_badan' => 63,
                'umur_anak_laki' => '-',
                'umur_anak_perempuan' => '-',
                'umur_saudara_laki' => '-',
                'umur_saudara_perempuan' => '-',
                'anak_ke' => '1',
                'suku' => 'Sunda',
                'agama' => 'Islam',
                'warganegara' => 'Indonesia',
                'nama_pasangan' => 'Aprianti Pertiwi',
                'umur_pasangan' => '23',
                'nama_ayah' => 'Hower',
                'umur_ayah' => '55',
                'nama_ibu' => 'Siti Masrofah',
                'umur_ibu' => '50',
                'alamat' => 'Kp. Pasir Gedang Rt. 05 Rw 03',
                'phone' => '0831-7342-7852',
                'kerja_terakhir' => 'Supir',
                'medical_check' => true,
                'no_paspor' => 'C9876543',
                'tgl_keluar_paspor' => '2024-03-10',
                'tempat_keluar_paspor' => 'Cianjur',
                'tgl_expired_paspor' => '2029-03-10',
                'pendidikan_terakhir' => 'SMA',
                'bahasa_indonesia_tulis' => 'GOOD',
                'bahasa_indonesia_cakap' => 'GOOD',
                'bahasa_inggris_tulis' => '-',
                'bahasa_inggris_cakap' => '-',
                'bahasa_mandarin_tulis' => '-',
                'bahasa_mandarin_cakap' => '-',
                'warna_kulit' => 'Tanned',
                'work_preferences' => ['Driver', 'General Housework / Kerja Rumah'],
                'expected_salary' => '$450 PER MONTH',
                'total_deduction' => '$1,200 PER ENTRY',
                'status' => 'tersedia',
                'tanggal_masuk' => now()->toDateString(),
            ]
        );
    }
}
