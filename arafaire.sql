-- Database Dump for Arafaire Employment Agency System
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_wa` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '6281234567890',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` enum('operational_manager','talent_divission','admin','owner') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `admins` (`id`, `nama`, `username`, `email`, `no_wa`, `password`, `level`, `created_at`, `updated_at`, `email_verified_at`) VALUES
(1, 'Owner Arafaire', 'owner', 'owner@demo.com', '6281234567890', '$2y$12$.XArAST2dxNbKpvuSckNoOkFHtYDGPOhafif7vHO0OM1wvUTKvCqu', 'operational_manager', NOW(), NOW(), NOW());

CREATE TABLE IF NOT EXISTS `lowongan` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Arafaire Employment Agency',
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `skill` text COLLATE utf8mb4_unicode_ci,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kuota` int NOT NULL DEFAULT '10',
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Indonesia & Luar Negeri',
  `status` enum('buka','tutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buka',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `lowongan` (`id`, `perusahaan`, `posisi`, `skill`, `deskripsi`, `kuota`, `lokasi`, `status`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Arafaire Employment Agency', 'ART (Domestic Maids)', 'General Housework, Cooking, Taking Care of Children/Aged', 'Tenaga kerja Asisten Rumah Tangga (Domestic Maids) terlatih untuk pekerjaan rumah tangga umum, memasak, dan merawat keluarga.', 25, 'Indonesia & Luar Negeri', 'buka', NULL, NOW(), NOW()),
(2, 'Arafaire Employment Agency', 'Waiters', 'Food & Beverage Service, Hospitality, Customer Service', 'Tenaga kerja pramusaji (Waiters) profesional dan berpengalaman di bidang restoran, perhotelan, serta pelayanan tamu.', 15, 'Indonesia & Luar Negeri', 'buka', NULL, NOW(), NOW()),
(3, 'Arafaire Employment Agency', 'Driver / Supir', 'Driving, Vehicle Maintenance, Safe Navigation', 'Tenaga pengemudi pribadi dan operasional yang berpengalaman, memiliki SIM aktif, dan menguasai rute perjalanan.', 10, 'Indonesia & Luar Negeri', 'buka', NULL, NOW(), NOW()),
(4, 'Arafaire Employment Agency', 'Baby Sitter & Caregiver', 'Taking Care of Aged, Baby Care, First Aid', 'Pengasuh bayi/anak (Baby Sitter) dan pendamping lansia (Caregiver) yang sabar, telaten, dan bersertifikat.', 20, 'Indonesia & Luar Negeri', 'buka', NULL, NOW(), NOW());

CREATE TABLE IF NOT EXISTS `pekerja` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `lowongan_id` bigint UNSIGNED NOT NULL,
  `kode_pekerja` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `umur` int DEFAULT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Perempuan',
  `status_perkawinan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Married',
  `tinggi_badan` int DEFAULT NULL,
  `berat_badan` int DEFAULT NULL,
  `umur_anak_laki` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `umur_anak_perempuan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `umur_saudara_laki` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `umur_saudara_perempuan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anak_ke` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `suku` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agama` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Islam',
  `warganegara` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Indonesia',
  `nama_pasangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `umur_pasangan` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ayah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `umur_ayah` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ibu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `umur_ibu` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kerja_terakhir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medical_check` tinyint(1) NOT NULL DEFAULT '1',
  `no_paspor` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_keluar_paspor` date DEFAULT NULL,
  `tempat_keluar_paspor` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_expired_paspor` date DEFAULT NULL,
  `pendidikan_terakhir` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahasa_indonesia_tulis` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'GOOD',
  `bahasa_indonesia_cakap` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'GOOD',
  `bahasa_inggris_tulis` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `bahasa_inggris_cakap` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `bahasa_mandarin_tulis` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `bahasa_mandarin_cakap` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `warna_kulit` enum('Dark','Tanned','Fair') COLLATE utf8mb4_unicode_ci DEFAULT 'Tanned',
  `work_preferences` json DEFAULT NULL,
  `expected_salary` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT '$450 PER MONTH',
  `total_deduction` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT '$1,200 PER ENTRY',
  `catatan_salary` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_passport` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('tersedia','dipesan','diterima','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `tanggal_masuk` date NOT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `nama_majikan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pekerja_lowongan` (`lowongan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pemesanan` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pekerja_id` bigint UNSIGNED NOT NULL,
  `lowongan_id` bigint UNSIGNED NOT NULL,
  `nama_majikan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_wa_majikan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_majikan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','dihubungi','diterima','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

