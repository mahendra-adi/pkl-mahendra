-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 12, 2026 at 11:21 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `datakependudukan`
--

-- --------------------------------------------------------

--
-- Table structure for table `agama`
--

CREATE TABLE `agama` (
  `id_agama` bigint UNSIGNED NOT NULL,
  `nama_agama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `agama`
--

INSERT INTO `agama` (`id_agama`, `nama_agama`, `created_at`, `updated_at`) VALUES
(1, 'Islam', '2026-01-05 15:56:44', '2026-01-05 15:56:44'),
(2, 'Kristen', '2026-01-05 15:56:44', '2026-01-05 15:56:44'),
(3, 'Katolik', '2026-01-05 15:56:44', '2026-01-05 15:56:44'),
(4, 'Hindu', '2026-01-05 15:56:45', '2026-01-05 15:56:45'),
(5, 'Buddha', '2026-01-05 15:56:45', '2026-01-05 15:56:45'),
(6, 'Konghucu', '2026-01-05 15:56:45', '2026-01-05 15:56:45');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kartu_keluarga`
--

CREATE TABLE `kartu_keluarga` (
  `no_kk` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kelurahan` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kartu_keluarga`
--

INSERT INTO `kartu_keluarga` (`no_kk`, `id_kelurahan`, `nama_lengkap`, `alamat`, `created_at`, `updated_at`) VALUES
('1234567891011121', 1, 'mahendra', 'Jalan Mawar', '2026-01-05 15:59:40', '2026-01-05 15:59:40'),
('1234567891011130', 1, 'hammami', 'Kebun Jeruk 3', '2026-01-05 16:00:32', '2026-01-05 16:00:32'),
('1234567891011145', 1, 'putra', 'ahmad yani 5', '2026-01-06 01:17:39', '2026-01-06 01:17:39'),
('1234567910111233', 1, 'jayadi', 'am sengaji 3', '2026-01-06 01:23:55', '2026-01-06 01:23:55'),
('1564634634475475', 1, 'yunnerja', 'Jalan semangat dalam', '2026-01-09 12:09:40', '2026-01-09 12:09:40');

-- --------------------------------------------------------

--
-- Table structure for table `kecamatan`
--

CREATE TABLE `kecamatan` (
  `id_kecamatan` bigint UNSIGNED NOT NULL,
  `nama_kecamatan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kecamatan`
--

INSERT INTO `kecamatan` (`id_kecamatan`, `nama_kecamatan`, `created_at`, `updated_at`) VALUES
(1, 'Teweh Timur', '2026-01-05 15:56:45', '2026-01-05 15:56:45');

-- --------------------------------------------------------

--
-- Table structure for table `kelurahan`
--

CREATE TABLE `kelurahan` (
  `id_kelurahan` bigint UNSIGNED NOT NULL,
  `id_kecamatan` bigint UNSIGNED NOT NULL,
  `nama_kelurahan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelurahan`
--

INSERT INTO `kelurahan` (`id_kelurahan`, `id_kecamatan`, `nama_kelurahan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Benangin 1', '2026-01-05 15:59:25', '2026-01-05 15:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_10_121217_create_normalisasi_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penduduk`
--

CREATE TABLE `penduduk` (
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_kk` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_hubungan_keluarga` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_agama` bigint UNSIGNED NOT NULL,
  `nik_ibu` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik_ayah` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penduduk`
--

INSERT INTO `penduduk` (`nik`, `no_kk`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `status_hubungan_keluarga`, `id_agama`, `nik_ibu`, `nik_ayah`, `created_at`, `updated_at`) VALUES
('1234567891011121', '1234567891011121', 'Muara Teweh', '2004-02-05', 'L', 'Kepala Keluarga', 1, NULL, NULL, '2026-01-05 16:01:03', '2026-01-05 16:01:03'),
('1234567891011130', '1234567891011130', 'Banjarmasin', '2006-04-05', 'P', 'Istri', 3, NULL, NULL, '2026-01-05 16:22:08', '2026-01-05 16:22:08'),
('1234567891011145', '1234567891011145', 'batola', '2026-10-14', 'L', 'Cucu', 1, NULL, NULL, '2026-01-06 01:19:24', '2026-01-06 01:19:24'),
('1234567910111233', '1234567910111233', 'batolaa', '1999-01-08', 'L', 'Suami', 4, NULL, NULL, '2026-01-06 01:25:25', '2026-01-06 01:25:25'),
('1545434643646558', '1564634634475475', 'batolaa', '1999-01-01', 'L', 'Suami', 2, NULL, NULL, '2026-01-09 12:10:22', '2026-01-09 12:10:22');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('soufoI8U5fzvJhczBXxUQyAeuHZO3Gq0518CyIMz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiblgwR2VmeGQycmYwNlp6UjB4T2hjSTlOVlY4ZDM2Nld2eGkzSVl5aCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9fQ==', 1767951870);

-- --------------------------------------------------------

--
-- Table structure for table `status_penduduk`
--

CREATE TABLE `status_penduduk` (
  `id_status` bigint UNSIGNED NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('aktif','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `tanggal_status` date NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `status_penduduk`
--

INSERT INTO `status_penduduk` (`id_status`, `nik`, `status`, `tanggal_status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, '1234567891011121', 'aktif', '2026-01-05', 'Penduduk baru terdaftar', '2026-01-05 16:01:03', '2026-01-05 16:01:03'),
(2, '1234567891011130', 'aktif', '2026-01-05', 'Penduduk baru terdaftar', '2026-01-05 16:22:08', '2026-01-05 16:22:08'),
(3, '1234567891011145', 'aktif', '2026-01-05', 'Penduduk baru terdaftar', '2026-01-06 01:19:24', '2026-01-06 01:19:24'),
(4, '1234567910111233', 'aktif', '2026-01-05', 'Penduduk baru terdaftar', '2026-01-06 01:25:25', '2026-01-06 01:25:25'),
(5, '1545434643646558', 'aktif', '2026-01-09', 'Penduduk baru terdaftar', '2026-01-09 12:10:22', '2026-01-09 12:10:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'test@example.com', '2026-01-05 15:56:44', '$2y$12$1ASXxOeci6kFNLbPLHtMF.aMOZxmasnihXZthT8Ynv.f0m5agOlB2', 'dAhFJWjiaJqDvqibnZqyBiAsKI2uoP5LpRwvp9dNcsnGlCE9mFxURgAGhAr4', '2026-01-05 15:56:44', '2026-01-05 15:56:44');

-- --------------------------------------------------------

--
-- Table structure for table `validasi_data`
--

CREATE TABLE `validasi_data` (
  `id_validasi` bigint UNSIGNED NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_validasi` enum('pending','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `tanggal_validasi` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `validasi_data`
--

INSERT INTO `validasi_data` (`id_validasi`, `nik`, `status_validasi`, `tanggal_validasi`, `created_at`, `updated_at`) VALUES
(1, '1234567891011121', 'diterima', '2026-01-05 16:21:15', '2026-01-05 16:01:03', '2026-01-05 16:21:15'),
(2, '1234567891011130', 'ditolak', '2026-01-05 16:22:33', '2026-01-05 16:22:08', '2026-01-05 16:22:33'),
(3, '1234567891011145', 'diterima', '2026-01-06 01:19:54', '2026-01-06 01:19:24', '2026-01-06 01:19:54'),
(4, '1234567910111233', 'diterima', '2026-01-06 01:25:49', '2026-01-06 01:25:25', '2026-01-06 01:25:49'),
(5, '1545434643646558', 'pending', '2026-01-09 12:10:22', '2026-01-09 12:10:22', '2026-01-09 12:10:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agama`
--
ALTER TABLE `agama`
  ADD PRIMARY KEY (`id_agama`),
  ADD UNIQUE KEY `agama_nama_agama_unique` (`nama_agama`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kartu_keluarga`
--
ALTER TABLE `kartu_keluarga`
  ADD PRIMARY KEY (`no_kk`),
  ADD KEY `kartu_keluarga_id_kelurahan_index` (`id_kelurahan`);

--
-- Indexes for table `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`id_kecamatan`),
  ADD UNIQUE KEY `kecamatan_nama_kecamatan_unique` (`nama_kecamatan`);

--
-- Indexes for table `kelurahan`
--
ALTER TABLE `kelurahan`
  ADD PRIMARY KEY (`id_kelurahan`),
  ADD KEY `kelurahan_id_kecamatan_index` (`id_kecamatan`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penduduk`
--
ALTER TABLE `penduduk`
  ADD PRIMARY KEY (`nik`),
  ADD KEY `penduduk_id_agama_foreign` (`id_agama`),
  ADD KEY `penduduk_nik_ibu_foreign` (`nik_ibu`),
  ADD KEY `penduduk_nik_ayah_foreign` (`nik_ayah`),
  ADD KEY `penduduk_no_kk_index` (`no_kk`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `status_penduduk`
--
ALTER TABLE `status_penduduk`
  ADD PRIMARY KEY (`id_status`),
  ADD KEY `status_penduduk_nik_index` (`nik`),
  ADD KEY `status_penduduk_status_index` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `validasi_data`
--
ALTER TABLE `validasi_data`
  ADD PRIMARY KEY (`id_validasi`),
  ADD KEY `validasi_data_nik_foreign` (`nik`),
  ADD KEY `validasi_data_status_validasi_index` (`status_validasi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agama`
--
ALTER TABLE `agama`
  MODIFY `id_agama` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kecamatan`
--
ALTER TABLE `kecamatan`
  MODIFY `id_kecamatan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kelurahan`
--
ALTER TABLE `kelurahan`
  MODIFY `id_kelurahan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `status_penduduk`
--
ALTER TABLE `status_penduduk`
  MODIFY `id_status` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `validasi_data`
--
ALTER TABLE `validasi_data`
  MODIFY `id_validasi` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kartu_keluarga`
--
ALTER TABLE `kartu_keluarga`
  ADD CONSTRAINT `kartu_keluarga_id_kelurahan_foreign` FOREIGN KEY (`id_kelurahan`) REFERENCES `kelurahan` (`id_kelurahan`) ON DELETE RESTRICT;

--
-- Constraints for table `kelurahan`
--
ALTER TABLE `kelurahan`
  ADD CONSTRAINT `kelurahan_id_kecamatan_foreign` FOREIGN KEY (`id_kecamatan`) REFERENCES `kecamatan` (`id_kecamatan`) ON DELETE RESTRICT;

--
-- Constraints for table `penduduk`
--
ALTER TABLE `penduduk`
  ADD CONSTRAINT `penduduk_id_agama_foreign` FOREIGN KEY (`id_agama`) REFERENCES `agama` (`id_agama`) ON DELETE RESTRICT,
  ADD CONSTRAINT `penduduk_nik_ayah_foreign` FOREIGN KEY (`nik_ayah`) REFERENCES `penduduk` (`nik`) ON DELETE SET NULL,
  ADD CONSTRAINT `penduduk_nik_ibu_foreign` FOREIGN KEY (`nik_ibu`) REFERENCES `penduduk` (`nik`) ON DELETE SET NULL,
  ADD CONSTRAINT `penduduk_no_kk_foreign` FOREIGN KEY (`no_kk`) REFERENCES `kartu_keluarga` (`no_kk`) ON DELETE CASCADE;

--
-- Constraints for table `status_penduduk`
--
ALTER TABLE `status_penduduk`
  ADD CONSTRAINT `status_penduduk_nik_foreign` FOREIGN KEY (`nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Constraints for table `validasi_data`
--
ALTER TABLE `validasi_data`
  ADD CONSTRAINT `validasi_data_nik_foreign` FOREIGN KEY (`nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
