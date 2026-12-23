-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 22, 2026 at 02:41 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ekraf_badung`
--

-- --------------------------------------------------------

--
-- Table structure for table `agendas`
--

CREATE TABLE `agendas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `jenis` varchar(30) NOT NULL DEFAULT 'meeting',
  `kategori` varchar(80) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'published',
  `jam` varchar(40) DEFAULT NULL,
  `zona_waktu` varchar(20) NOT NULL DEFAULT 'WITA',
  `lokasi` varchar(150) DEFAULT NULL,
  `peserta` varchar(255) DEFAULT NULL,
  `tautan` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `ketentuan_umkm` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `agendas`
--

INSERT INTO `agendas` (`id`, `tanggal`, `end_date`, `nama`, `jenis`, `kategori`, `status`, `jam`, `zona_waktu`, `lokasi`, `peserta`, `tautan`, `deskripsi`, `ketentuan_umkm`, `gambar`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '2026-11-19', NULL, 'testing', 'meeting', NULL, 'published', '18.00', 'WITA', 'abiansemal', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-18 17:54:20', '2026-11-18 21:22:25'),
(2, '2026-12-20', NULL, 'Mangucita', 'kegiatan', 'Festival UMKM', 'published', '11:11 WITA - Selesai', 'WITA', 'Kabupaten Badung', 'Pelaku UMKM ekonomi kreatif Kabupaten Badung', NULL, 'Kegiatan Mangucita sebagai ruang temu, promosi, dan kolaborasi pelaku UMKM ekonomi kreatif Badung.', NULL, 'events/pUFil6N7Kz6Pz46GPoRJaUlyiDiBSKzCSf9AgtJq.png', NULL, '2026-12-15 02:27:12', '2026-12-15 20:00:51'),
(5, '2025-06-16', NULL, 'Badung Creative Expo 2024', 'kegiatan', NULL, 'published', '10:00', 'WITA', 'Kuta, Badung', NULL, NULL, 'Pameran kreatif tahunan Kabupaten Badung 2024.', NULL, NULL, NULL, '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(6, '2027-01-16', NULL, 'Festival Kuliner Badung 2026', 'kegiatan', NULL, 'published', '08:00', 'WITA', 'Lapangan Mangupraja Mandala', NULL, NULL, 'Festival kuliner dan UMKM Badung.', NULL, NULL, NULL, '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(7, '2026-10-21', NULL, 'Mangucita 2026', 'kegiatan', NULL, 'published', '09:00', 'WITA', 'Puspem Badung', NULL, NULL, 'Event pameran ekonomi kreatif Mangucita.', NULL, NULL, NULL, '2026-12-21 12:12:36', '2026-12-21 12:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT 'Berita',
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `views_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `category`, `excerpt`, `content`, `image_path`, `is_published`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES
(1, 8, 'Badung Ekraf Festival 2026: Merangkul Inovasi dan Budaya Lokal', 'badung-ekraf-festival-2026-merangkul-inovasi-dan-budaya-lokal', 'Kegiatan', 'Ratusan pelaku ekonomi kreatif dari berbagai subsektor berkumpul menampilkan karya terbaik di Badung Ekraf Festival 2026.', 'Komite Ekonomi Kreatif Kabupaten Badung sukses menggelar Badung Ekraf Festival 2026 yang berlangsung selama tiga hari di kawasan pusat pemerintahan.\n\nAcara ini menghadirkan pameran produk unggulan dari 17 subsektor ekonomi kreatif, mulai dari kriya, kuliner, fesyen, hingga aplikasi dan gim lokal. Selain pameran, festival ini juga diisi dengan sesi gelar wicara bersama praktisi industri kreatif dan klinik konsultasi bisnis bagi pelaku UMKM.\n\nMelalui kegiatan ini, diharapkan kolaborasi antar pelaku ekraf di Badung semakin kuat dan mampu memperluas pasar hingga tingkat nasional maupun internasional.', NULL, 1, '2026-12-19 12:23:16', 43, '2026-12-15 23:53:44', '2026-12-21 12:41:29'),
(2, 8, 'Pelatihan Digital Marketing untuk Pelaku UMKM Kreatif Badung', 'pelatihan-digital-marketing-untuk-pelaku-umkm-kreatif-badung', 'Berita', 'Program pendampingan pemasaran digital guna membantu UMKM ekonomi kreatif meningkatkan daya saing di era transformasi digital.', 'Sebanyak 80 pelaku UMKM ekonomi kreatif di Kabupaten Badung mengikuti pelatihan intensif Digital Marketing yang diselenggarakan oleh Komite Ekraf Badung.\n\nMateri yang diberikan mencakup strategi konten media sosial, fotografi produk menggunakan ponsel pintar, serta pemanfaatan lokapasar untuk menjangkau pelanggan yang lebih luas.\n\nPeserta juga mendapatkan pendampingan langsung untuk menyusun katalog digital yang menarik dan profesional.', NULL, 1, '2026-12-20 12:23:16', 31, '2026-12-15 23:53:44', '2026-12-21 12:40:30'),
(3, 8, 'Pendaftaran Kurasi Produk Unggulan Ekraf Badung Resmi Dibuka', 'pendaftaran-kurasi-produk-unggulan-ekraf-badung-resmi-dibuka', 'Pengumuman', 'Pelaku usaha kreatif di Kabupaten Badung kini dapat mendaftarkan produknya untuk mengikuti program kurasi dan promosi resmi.', '<p>Komite Ekonomi Kreatif Kabupaten Badung resmi membuka pendaftaran kurasi produk unggulan bagi seluruh pelaku ekraf yang berdomisili atau beroperasi di wilayah Kabupaten Badung. Produk yang lolos kurasi akan mendapatkan kesempatan promosi melalui kanal resmi Ekraf Badung, fasilitasi pameran, serta akses ke jaringan kemitraan strategis. Pendaftaran dapat dilakukan secara daring melalui portal resmi Ekraf Badung dengan melengkapi profil usaha dan portofolio produk.</p>', 'articles/W1xEjJNoT9yIFBThmpxadDVfOZLoR6mTRxEAv4k9.jpg', 1, '2026-12-21 12:23:16', 20, '2026-12-15 23:53:44', '2026-12-22 11:08:47');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('ekraf-badung-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1797565500),
('ekraf-badung-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1797565500;', 1797565500),
('ekraf-badung-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797945397),
('ekraf-badung-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797945397;', 1797945397);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash_flows`
--

CREATE TABLE `cash_flows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('masuk','keluar') NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cash_flows`
--

INSERT INTO `cash_flows` (`id`, `tanggal`, `jenis`, `nominal`, `keterangan`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '2026-12-22', 'masuk', 23280000.00, 'sdkasnd', 7, '2026-12-22 13:08:34', '2026-12-22 13:08:34'),
(2, '2026-12-22', 'keluar', 231232.00, 'sdsd', 7, '2026-12-22 13:08:59', '2026-12-22 13:08:59');

-- --------------------------------------------------------

--
-- Table structure for table `communities`
--

CREATE TABLE `communities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `about` text DEFAULT NULL,
  `focus_points` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`focus_points`)),
  `icon` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `communities`
--

INSERT INTO `communities` (`id`, `name`, `slug`, `description`, `about`, `focus_points`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Badung Music Society', 'badung-music-society', 'Wadah musisi dan pegiat musik Badung untuk berjejaring, berlatih, dan tampil.', 'Wadah musisi dan pegiat musik Badung untuk berjejaring, berlatih, dan tampil.', '[\"Pertunjukan & kolaborasi musik\",\"Pembinaan musisi lokal\",\"Ekosistem pertunjukan Badung\"]', NULL, 'published', '2026-12-22 13:21:49', '2026-12-22 13:33:16'),
(2, 'Komunitas Fotografer Badung', 'komunitas-fotografer-badung', 'Ruang kolaborasi fotografer untuk belajar, berbagi karya, dan mendokumentasikan Badung.', 'Ruang kolaborasi fotografer untuk belajar, berbagi karya, dan mendokumentasikan Badung.', '[\"Hunting & pameran foto\",\"Dokumentasi potensi daerah\",\"Pengembangan skill fotografi\"]', NULL, 'published', '2026-12-22 13:22:13', '2026-12-22 13:39:21'),
(3, 'Sanggar Seni Mengwi', 'sanggar-seni-mengwi', 'Sanggar pelestarian seni tari, rupa, dan kriya tradisional Bali di wilayah Mengwi.', 'Sanggar pelestarian seni tari, rupa, dan kriya tradisional Bali di wilayah Mengwi.', '[\"Latihan seni tari & rupa\",\"Pelestarian budaya lokal\",\"Pembinaan generasi muda\"]', NULL, 'published', '2026-12-22 13:22:13', '2026-12-22 13:33:16'),
(4, 'Badung Creative Developer', 'badung-creative-developer', 'Komunitas pengembang aplikasi, web, dan produk digital kreatif dari Badung.', 'Komunitas pengembang aplikasi, web, dan produk digital kreatif dari Badung.', '[\"Kolaborasi produk digital\",\"Belajar teknologi & desain\",\"Solusi digital untuk UMKM\"]', NULL, 'published', '2026-12-22 13:22:13', '2026-12-22 13:33:16'),
(5, 'Komunitas Film Badung', 'komunitas-film-badung', 'Jejaring sineas muda untuk produksi, diskusi, dan apresiasi film karya lokal.', 'Jejaring sineas muda untuk produksi, diskusi, dan apresiasi film karya lokal.', '[\"Produksi film & video\",\"Screening & diskusi karya\",\"Kolaborasi sineas muda\"]', NULL, 'published', '2026-12-22 13:22:13', '2026-12-22 13:33:16'),
(6, 'Forum Kuliner Kreatif Badung', 'forum-kuliner-kreatif-badung', 'Forum pelaku kuliner untuk berbagi resep, standar usaha, dan peluang kolaborasi.', 'Forum pelaku kuliner untuk berbagi resep, standar usaha, dan peluang kolaborasi.', '[\"Inovasi produk kuliner\",\"Standar & kemasan usaha\",\"Kolaborasi antar pelaku\"]', NULL, 'published', '2026-12-22 13:22:13', '2026-12-22 13:33:16');

-- --------------------------------------------------------

--
-- Table structure for table `community_registrations`
--

CREATE TABLE `community_registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `community_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_komunitas` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `nama_pengurus` varchar(255) NOT NULL,
  `no_wa` varchar(30) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `extra_answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_answers`)),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_forms`
--

CREATE TABLE `event_forms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `agenda_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_forms`
--

INSERT INTO `event_forms` (`id`, `agenda_id`, `title`, `description`, `status`, `published_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 2, 'Pendaftaran UMKM Mangucita', 'Daftarkan UMKM untuk bergabung dalam kegiatan Mangucita. Pilih UMKM yang akan ditampilkan pada daftar peserta kegiatan.', 'published', '2026-12-21 13:35:53', 7, '2026-12-15 02:27:12', '2026-12-21 13:35:53'),
(3, 5, 'Pendaftaran Badung Creative Expo 2024', 'Formulir pendaftaran Badung Creative Expo 2024.', 'published', '2025-05-15 22:38:50', NULL, '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(4, 6, 'Pendaftaran Festival Kuliner Badung 2026', 'Formulir pendaftaran Festival Kuliner Badung 2026.', 'published', '2026-12-15 22:38:50', NULL, '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(5, 7, 'Pendaftaran Mangucita 2026', 'Formulir pendaftaran tenant UMKM Mangucita 2026.', 'published', '2026-09-21 12:12:36', NULL, '2026-12-21 12:12:36', '2026-12-21 12:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `form_answers`
--

CREATE TABLE `form_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_submission_id` bigint(20) UNSIGNED NOT NULL,
  `form_field_id` bigint(20) UNSIGNED NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `form_fields`
--

CREATE TABLE `form_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_form_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(180) NOT NULL,
  `field_key` varchar(80) NOT NULL,
  `type` varchar(20) NOT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `help_text` varchar(500) DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `form_fields`
--

INSERT INTO `form_fields` (`id`, `event_form_id`, `label`, `field_key`, `type`, `options`, `help_text`, `is_required`, `sort_order`, `created_at`, `updated_at`) VALUES
(9, 1, 'Kategori subsektor ekonomi kreatif', 'kategori-subsektor', 'select', '[\"Kuliner\",\"Fashion\",\"Kriya\",\"Fotografi\",\"Pengembang Permainan\",\"Lainnya\"]', 'Pilih subsektor utama UMKM yang didaftarkan.', 1, 0, '2026-12-21 13:34:48', '2026-12-21 13:36:11'),
(10, 1, 'Produk yang dibawa ke Mangucita', 'produk-mangucita', 'textarea', '[]', 'Tuliskan produk atau layanan yang akan ditampilkan.', 1, 1, '2026-12-21 13:34:48', '2026-12-21 13:34:48'),
(11, 1, 'Kesiapan mengikuti kegiatan', 'kesiapan-kegiatan', 'checkbox', '[\"Siap membawa produk\",\"Siap mengikuti kurasi\",\"Siap berkolaborasi\"]', 'Pilih kesiapan yang sesuai.', 1, 2, '2026-12-21 13:34:48', '2026-12-21 13:34:48');

-- --------------------------------------------------------

--
-- Table structure for table `form_submissions`
--

CREATE TABLE `form_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `registration_code` varchar(32) DEFAULT NULL,
  `applicant_type` varchar(30) NOT NULL DEFAULT 'pelaku_usaha',
  `applicant_name` varchar(255) DEFAULT NULL,
  `applicant_email` varchar(255) DEFAULT NULL,
  `applicant_phone` varchar(30) DEFAULT NULL,
  `event_form_id` bigint(20) UNSIGNED NOT NULL,
  `agenda_id` bigint(20) UNSIGNED NOT NULL,
  `umkm_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `form_submissions`
--

INSERT INTO `form_submissions` (`id`, `registration_code`, `applicant_type`, `applicant_name`, `applicant_email`, `applicant_phone`, `event_form_id`, `agenda_id`, `umkm_id`, `user_id`, `status`, `rejection_reason`, `reviewed_by`, `reviewed_at`, `submitted_at`, `created_at`, `updated_at`) VALUES
(8, NULL, 'pelaku_usaha', NULL, NULL, NULL, 3, 5, 56, 5, 'pending', NULL, NULL, NULL, '2025-06-15 22:38:50', '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(9, NULL, 'pelaku_usaha', NULL, NULL, NULL, 1, 2, 58, 3, 'approved', NULL, NULL, '2026-12-18 03:12:23', '2026-12-18 03:11:40', '2026-12-18 03:11:40', '2026-12-18 03:12:23'),
(10, NULL, 'pelaku_usaha', NULL, NULL, NULL, 5, 7, 55, 5, 'pending', NULL, NULL, NULL, '2026-10-21 12:12:36', '2026-12-21 12:12:36', '2026-12-21 12:12:36'),
(11, NULL, 'pelaku_usaha', NULL, NULL, NULL, 1, 2, 45, 10, 'pending', NULL, NULL, NULL, '2026-12-21 12:23:16', '2026-12-21 12:23:16', '2026-12-21 12:23:16'),
(12, NULL, 'pelaku_usaha', NULL, NULL, NULL, 1, 2, 46, 10, 'pending', NULL, NULL, NULL, '2026-12-21 12:23:16', '2026-12-21 12:23:16', '2026-12-21 12:23:16'),
(13, NULL, 'pelaku_usaha', NULL, NULL, NULL, 1, 2, 47, 10, 'pending', NULL, NULL, NULL, '2026-12-21 12:23:16', '2026-12-21 12:23:16', '2026-12-21 12:23:16'),
(14, NULL, 'pelaku_usaha', NULL, NULL, NULL, 1, 2, 49, 10, 'pending', NULL, NULL, NULL, '2026-12-21 12:23:16', '2026-12-21 12:23:16', '2026-12-21 12:23:16');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `landing_items`
--

CREATE TABLE `landing_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `landing_section_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_items`
--

INSERT INTO `landing_items` (`id`, `landing_section_id`, `title`, `subtitle`, `description`, `image`, `link_url`, `metadata`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kreativitas berakar dari budaya Bali', NULL, NULL, 'assets/images/hero/hero-1.jpg', NULL, '{\"tone\":\"\",\"alt\":\"Candi bentar di waktu senja\"}', 1, 0, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(2, 1, 'Alam Badung, sumber inspirasi', NULL, NULL, 'assets/images/hero/hero-2.jpg', NULL, '{\"tone\":\"sun\",\"alt\":\"Sawah terasering Badung\"}', 1, 1, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(3, 1, 'Tradisi yang terus hidup', NULL, NULL, 'assets/images/hero/hero-3.jpg', NULL, '{\"tone\":\"sky\",\"alt\":\"Penjor Bali menjulang\"}', 1, 2, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(4, 1, 'Komunitas yang saling dukung', NULL, NULL, 'assets/images/hero/hero-4.jpg', NULL, '{\"tone\":\"sun\",\"alt\":\"Pelaku kreatif berkumpul bersama\"}', 1, 3, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(5, 2, 'Motif kain tradisional Bali', NULL, NULL, 'assets/images/hero/about-1.jpg', NULL, '{\"alt\":\"Motif kain tradisional Bali\"}', 1, 0, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(6, 2, 'Gamelan gong Bali', NULL, NULL, 'assets/images/hero/about-2.jpg', NULL, '{\"alt\":\"Gamelan gong Bali\"}', 1, 1, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(7, 3, 'Visi', NULL, 'Terwujudnya Kabupaten Badung sebagai pusat ekonomi kreatif yang mandiri, berdaya saing global, dan berkelanjutan berbasis keluhuran budaya Bali.', NULL, NULL, NULL, 1, 0, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(8, 3, 'Misi', NULL, 'Meningkatkan kapasitas kompetensi dan profesionalisme sumber daya manusia kreatif daerah.\nMendorong inovasi produk lokal berstandar mutu tinggi yang memiliki daya saing pasar global.\nMemperkuat sinergi pentahelix dalam pembiayaan, fasilitasi legalitas, dan pelindungan kekayaan intelektual.\nMemperluas akses promosi dan jaringan rantai pasok pasar domestik serta mancanegara.', NULL, NULL, NULL, 1, 1, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(9, 4, 'Nama Ketua', 'Ketua Komite', NULL, 'assets/images/struktur/org-1.jpg', NULL, NULL, 1, 0, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(10, 4, 'Nama Wakil', 'Wakil Ketua Komite', NULL, 'assets/images/struktur/org-2.jpg', NULL, NULL, 1, 1, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(11, 4, 'Nama Sekretaris', 'Sekretaris Komite', NULL, 'assets/images/struktur/org-3.jpg', NULL, NULL, 1, 2, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(12, 4, 'Nama Bendahara', 'Bendahara Komite', NULL, 'assets/images/struktur/org-4.jpg', NULL, NULL, 1, 3, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(13, 5, 'Badung Music Society', NULL, 'Wadah pembinaan musisi dan penggiat industri seni musik Kabupaten Badung.', 'assets/images/komunitas/musik.jpg', NULL, NULL, 1, 0, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(14, 5, 'Komunitas Fotografer Badung', NULL, 'Asosiasi praktisi fotografi dalam eksplorasi visual serta dokumentasi potensi daerah.', 'assets/images/komunitas/foto.jpg', NULL, NULL, 1, 1, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(15, 5, 'Sanggar Seni Mengwi', NULL, 'Lembaga pelestarian dan pembinaan seni rupa, kriya, dan seni tari tradisional Bali.', 'assets/images/komunitas/sanggar.jpg', NULL, NULL, 1, 2, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(16, 5, 'Badung Creative Developer', NULL, 'Komunitas pengembang teknologi informasi, aplikasi digital, dan pegiat desain grafis.', 'assets/images/komunitas/dev.jpg', NULL, NULL, 1, 3, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(17, 6, 'Go Ekraf', NULL, 'Program pendampingan dan standardisasi usaha pelaku kreatif: fasilitasi legalitas, penguatan merek, dan pemasaran digital.', 'assets/images/program/goekraf.jpg', NULL, NULL, 1, 0, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(18, 6, 'Kolaborasi Kreatif Pentahelix', NULL, 'Fasilitasi sinergi kemitraan yang menghubungkan pelaku usaha kreatif dengan pasar industri, pemodal, dan jaringan kemitraan strategis.', 'assets/images/program/kolaborasi.jpg', NULL, NULL, 1, 1, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(19, 6, 'Pelatihan & Workshop Berkala', NULL, 'Penyelenggaraan bimbingan teknis terstruktur guna meningkatkan kompetensi dan daya saing sumber daya manusia di berbagai subsektor kreatif.', 'assets/images/program/pelatihan.jpg', NULL, NULL, 1, 2, '2026-12-14 22:33:56', '2026-12-14 22:33:56');

-- --------------------------------------------------------

--
-- Table structure for table `landing_sections`
--

CREATE TABLE `landing_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(60) NOT NULL,
  `title` varchar(180) NOT NULL,
  `accent_title` varchar(180) DEFAULT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_sections`
--

INSERT INTO `landing_sections` (`id`, `key`, `title`, `accent_title`, `subtitle`, `content`, `image`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'hero', 'Kreatif dari Badung,', 'untuk semua orang.', 'Halo, Badung!', 'Wadah kolaborasi strategis antara pemerintah daerah, pelaku usaha, akademisi, dan komunitas dalam memajukan potensi ekonomi kreatif yang berdaya saing global berbasis kearifan budaya lokal.', NULL, 1, 0, '2026-12-14 22:33:55', '2026-12-15 00:04:11'),
(2, 'about', 'Profil Komite Ekonomi Kreatif Kabupaten Badung', NULL, 'Komite Ekonomi Kreatif Kabupaten Badung dibentuk sebagai wadah kemitraan strategis antara Pemerintah Daerah dan unsur pentahelix (akademisi, bisnis, komunitas, pemerintah, dan media) dalam mengakselerasi ekosistem ekonomi kreatif daerah.', 'Melalui koordinasi lintas pemangku kepentingan, Komite berperan aktif dalam merumuskan rekomendasi kebijakan, mendampingi standardisasi usaha, memfasilitasi pelindungan hak kekayaan intelektual (HKI), serta memperluas akses pasar produk kreatif unggulan Badung ke tingkat nasional maupun internasional.', NULL, 1, 1, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(3, 'visi-misi', 'Visi & Misi Strategis', NULL, 'Arah haluan pembangunan dan penguatan ekosistem ekonomi kreatif Kabupaten Badung.', '', NULL, 1, 2, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(4, 'struktur', 'Struktur Kepengurusan Komite', NULL, 'Susunan pengurus dan penanggung jawab bidang teknis Komite Ekonomi Kreatif Kabupaten Badung.', '', NULL, 1, 3, '2026-12-14 22:33:55', '2026-12-14 22:33:55'),
(5, 'komunitas', 'Jejaring Komunitas Kreatif', NULL, 'Kolaborasi aktif bersama kelompok penggerak seni, asosiasi profesi, dan komunitas kreatif di Kabupaten Badung.', '', NULL, 1, 4, '2026-12-14 22:33:56', '2026-12-14 22:33:56'),
(6, 'program', 'Program Kerja & Pemberdayaan', NULL, 'Program strategis pendampingan, penguatan kapasitas, dan akselerasi daya saing pelaku usaha ekonomi kreatif daerah.', '', NULL, 1, 5, '2026-12-14 22:33:56', '2026-12-14 22:33:56');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_11_000001_add_role_to_users_table', 1),
(5, '2026_11_11_000002_create_umkms_table', 1),
(6, '2026_11_11_000003_create_agendas_table', 2),
(7, '2026_12_02_000001_update_roles_and_agendas_table', 3),
(8, '2026_12_15_000001_create_event_forms_table', 4),
(9, '2026_12_15_000002_create_form_fields_table', 4),
(10, '2026_12_15_000003_create_form_submissions_table', 4),
(11, '2026_12_15_000004_create_form_answers_table', 4),
(12, '2026_12_15_000005_create_landing_sections_table', 5),
(13, '2026_12_15_000006_create_landing_items_table', 5),
(14, '2026_12_15_000007_add_accent_title_to_landing_sections_table', 6),
(15, '2026_12_15_000008_add_event_metadata_to_agendas_table', 7),
(16, '2026_12_16_000001_add_review_status_to_form_submissions_table', 8),
(17, '2026_12_16_000002_add_gambar_to_agendas_table', 9),
(18, '2026_12_16_000003_add_zona_waktu_to_agendas_table', 10),
(19, '2026_12_16_000004_add_end_date_to_agendas_table', 11),
(20, '2026_12_15_000008_create_articles_table', 12),
(21, '2026_12_16_162725_add_avatar_to_users_table', 13),
(22, '2026_12_21_195718_add_guest_applicant_columns_to_form_submissions_table', 14),
(23, '2026_12_22_000001_create_umkm_form_fields_table', 15),
(24, '2026_12_22_000002_add_extra_answers_to_umkms_table', 15),
(25, '2026_12_22_000001_add_ketentuan_umkm_to_agendas_table', 16),
(26, '2026_12_22_200331_create_community_registrations_table', 16),
(27, '2026_12_22_210000_create_cash_flows_table', 17),
(28, '2026_12_22_211609_add_extra_answers_to_community_registrations_table', 18),
(29, '2026_12_22_212024_create_communities_table', 19),
(30, '2026_12_22_212026_add_community_id_to_tables', 19),
(31, '2026_12_22_213232_add_about_and_focus_points_to_communities_table', 20);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('L5WwxW4rlq1zrH8JVoVXXVQnT3OSgjq2dULCU4C4', 7, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.6 Safari/605.1.15', 'eyJfdG9rZW4iOiJMU2w3ZHBsOHlEaElZdENlVk8zbExJRkxXNTk0OVk5eVptYllQYjF5IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9jb21tdW5pdGllc1wvbWFzdGVyIiwicm91dGUiOiJhZG1pbi5jb21tdW5pdGllcy5tYXN0ZXIuaW5kZXgifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjcsInBhc3N3b3JkX2hhc2hfd2ViIjoiZTUwZTI4ZTRkN2YwZTQzZDIwODAwNTk4MzUyMjhmZTRlMTFjY2RjMWE0MWYzOWRlNGQ1MDc2NzljN2YzOGU0ZSJ9', 1797946761);

-- --------------------------------------------------------

--
-- Table structure for table `umkms`
--

CREATE TABLE `umkms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_pelaku` varchar(255) NOT NULL,
  `nama_brand` varchar(255) NOT NULL,
  `kecamatan` varchar(40) DEFAULT NULL,
  `no_wa` varchar(30) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `media_sosial` text DEFAULT NULL,
  `cerita_usaha` text DEFAULT NULL,
  `legalitas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`legalitas`)),
  `produk` text DEFAULT NULL,
  `kesiapan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`kesiapan`)),
  `kategori` varchar(60) DEFAULT NULL,
  `jam_buka` varchar(100) DEFAULT NULL,
  `setuju_data` tinyint(1) NOT NULL DEFAULT 0,
  `tampilkan_kontak` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(10) NOT NULL DEFAULT 'pending',
  `catatan_admin` text DEFAULT NULL,
  `extra_answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_answers`)),
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `umkms`
--

INSERT INTO `umkms` (`id`, `user_id`, `nama_pelaku`, `nama_brand`, `kecamatan`, `no_wa`, `alamat`, `media_sosial`, `cerita_usaha`, `legalitas`, `produk`, `kesiapan`, `kategori`, `jam_buka`, `setuju_data`, `tampilkan_kontak`, `status`, `catatan_admin`, `extra_answers`, `submitted_at`, `created_at`, `updated_at`) VALUES
(7, NULL, 'I gusti agung ayu yuni andari', 'Istana merta busana', 'Abiansemal', '087861899107', 'Br aseman abiansemal kab badung', 'Istana merta busana', NULL, '[\"HKI\"]', 'Endek,sandal kulit,dan fasion', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:16:39', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(8, NULL, 'I Nyoman Purwayasa', 'Manik Suling Collection', 'Abiansemal', '088236827288', 'Br. Semana, Desa Mambal, Kecamatan Abiansemal, Kabupaten Badung', 'Ig : Manik_Suling_Collection, Tiktok : Manik Suling, Shopee : Manik_Suling_Collection', NULL, '[\"HKI\"]', 'Kerajinan Suling, Rindik dan Wayang Kulit khas Bali', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:17:21', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(9, NULL, 'Niketut arik', 'Arik silver', 'Abiansemal', '082237600022', 'Br agung mambal', 'Ariksilver_bali', NULL, '[]', 'Set bros', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:18:44', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(11, NULL, 'I gede putrawan wiratama', 'Bali glams', 'Kuta', '08123645680', 'Jln Legian 381 Legian kuta', 'Instagram, Facebook, tiktok', NULL, '[\"HKI\"]', 'Sandal kulit dengan hiasan manik manik, dan clutch panda kombinasi kulit dengan decor permata', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:24:39', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(12, NULL, 'Ida ayu eka putri yuliandari', 'Dewisita', 'Kuta Utara', '081933019345', 'Jln. Padang luwih gang padma no 126c dalung', 'Ig. DEWISITASLEATHER\nFB. IDA AYU EKA PUTRI', NULL, '[\"HKI\"]', 'Tas kulit dewisita\nProduk yang di buat dari kulit sapi asli , kwalitas serta keaslian produk dijamin', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:25:13', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(13, NULL, 'Owner', 'Ganasena', 'Kuta', '081246508339', 'Jl perkutut no 33 komplek burung tuban', 'Ganasena_wear', NULL, '[\"HKI\"]', 'One set katun bordir berbahan dasar katun swiss yg di bordir dengan testur yang lembut dan aangat nyaman dipakai untuk acara resmi maupun santai', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:28:01', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(14, NULL, 'I Ketut Nuada', 'Nuada galeri', 'Mengwi', '081337951854', 'Banjar Pande, ds Mengwi, kec. mengwi, Kab. Badung', 'FB ketut nuada', NULL, '[]', 'lukisan telur kayu, dan lukisan kanvas', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:36:57', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(15, NULL, 'Ida ayu nym suastini', 'Blw collection', 'Mengwi', '083119591697', 'Jl raya hanoman no. 2A sempidi', 'Fb, ig, tiktok', NULL, '[\"HKI\"]', 'Tote bag, tas dengan berbahan kulit sapi dg ukuran cukup besar, dan muat untu laptop juga, cocok utk kekantor dan bersantai', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:39:32', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(16, NULL, 'PUTU ANDHINI PRIHANTINI', 'AKAETHNIC', 'Mengwi', '081337281994', 'BR. BATURSARI, MENGWITANI', 'INSTAGRAM @akaethnic.id', NULL, '[]', 'AKAEthnic memiliki visi untuk mendukung Upaya pemerintah mengurangi penggunaan timbulan plastik sekali pakai dengan menciptakan tas berbahan dasar ramah lingkungan untuk membantu Wanita, ibu bekerja, anak sekolah dll membawa barang- barang keperluan sehari-hari.\n\nDengan mengusung tema eco friendly, AKAETHNIC berusaha pula melestarikan budaya Bali dengan memadukan bahan kain interior (kanvas premium), kulit sintetis dipadukan dengan kain tradisional Endek Bali.', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 07:42:10', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(17, NULL, 'Ida ayu gede kartiningrta.p', 'Triyodha dupa wangi', 'Mengwi', '081917733300', 'Jl sanghyang III no 2 buduk mengwi', 'triyodhadupa2017', NULL, '[]', 'Dupa wangi. Abu dingin dan harum', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 08:33:59', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(18, NULL, 'I Gede Agus Mertayasa', 'AM BALI ART COLLECTION', 'Mengwi', '085792568343', 'Br bernasi, jln bernasi kawan no10a, desa buduk, mengwi, badung', 'Instagram (agus_mertayasa14) Facebook (I Gede Agus Mertayasa)', NULL, '[\"HKI\"]', 'lukisan yang bertema tradisi pewayangan Bali yang kemudian dituangkan ke dalam baju, tumbler dan mug(lukisan, baju, tumbler dan mug)', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 09:58:48', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(19, NULL, 'Ni Luh putu utariyani', 'Widhi Bali Collection', 'Mengwi', '08170941031', 'Perum nuansa Kori sading utama II no.11 Sading', 'FB dan IG', NULL, '[]', 'Sandal wanita, terbuat dari bahan semi kulit, kulit ular, kain endek dengan berbagai model', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 10:07:33', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(20, NULL, 'Ni Nyoman Kamiani', 'SASTRA  Minyak Kemiri', 'Mengwi', '085935090953', 'Jln I Gusti Ketut Jelantik GG Salak No 1 Br Serangan, Mengwi', 'minyakkemirisastra', NULL, '[\"HKI\"]', 'Minyak kemiri murni yang berfungsi untuk menyuburkan serta menjaga kesehatan rambut.', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 11:24:51', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(21, NULL, 'Ni Wayan Padmi', 'DuaBe fashion', 'Kuta Selatan', '085792609814', 'Jl pantai sari no 17 jimbaran kutsel badung', 'IG duabe_clothing', NULL, '[\"HKI\"]', 'Kebaya lukis kain kombinasi lukis, padu padan tenun', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'pending', NULL, NULL, '2026-10-19 23:03:53', '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(22, NULL, 'Ni Nyoman Ayu Sumawati', 'Marta Ayu', 'Kuta Utara', '08123802539', 'Jlb Raya Semer no 99x. Badung', 'Instagram: Martaayukebaya', NULL, '[\"HKI\"]', 'Kebaya Bordir : Bordiran handmade bukan komputer dengan kualiatas bordiran yg rapi dan halus\nKain Lukis : Kain dilukis handmade dengan design yg halus dan rapi', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-20 04:16:40', '2026-11-11 05:09:57', '2026-11-18 17:48:01'),
(23, NULL, 'Ni nyoman yeniati', 'Limas boutique', 'Kuta Utara', '081916211223', 'Kerobokan banjar kesambi no 28', 'IG Limas_butik', NULL, '[\"HKI\"]', 'Menyediakan Baju yg sudah jadi dari bahan endek dikombinasi dngn bhn polosan linen,cotton dan juga menyediakan bahan endek lembaran', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-20 12:15:53', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(24, NULL, 'Ni made nuriasih', 'Budaya Ayu Silver', 'Kuta Utara', '08174751330', 'Perum anyar mandiri blok 3b, 59 krobokan kaja kuta utara badung', 'Facebook, instagram', NULL, '[]', 'Cincin perak, bros subeng kuningan', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-21 12:28:32', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(25, NULL, 'Ni Luh Kompiang Ratnadhi', 'Sari Jepun', 'Abiansemal', '0821-4457-3520', 'Jln. Flamboyan III Mambal, Abiansemal, Badung', '-', NULL, '[]', 'Endek airbrush\nBahan : 100% katun\nSisir    : 80\nProses pembuatan pakan yg berbeda yaitu dg proses penyemprotan sehingga kain tdk luntur', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-21 12:40:20', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(26, NULL, 'IDA BAGUS CAKRA MANUABA', 'BALIAGA', 'Abiansemal', '081999769248', 'Jl. Mawar Gang Jepun No. 8 Abiansemal Dauh Yeh Cani, Abiansemal, Badung', 'https://www.instagram.com/baliagabatik?xtok=ODg1djhpN2V3bXlh', NULL, '[\"HKI\"]', 'Wastra, Busana Ready To Wear, Aksesoris', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-21 12:42:07', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(27, NULL, 'Ni Wayan SRi Mustika Dewi,SE', 'TSDC', 'Mengwi', '085738312755', 'jl Jempiring I no 25 Sading Mengwi Badung', '@tsdcstore', NULL, '[\"HKI\"]', 'tas anyaman pandan terbuat dari serat pandan dan produk tas rajutan dan asesoris yang dari benang yang dirajut', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-21 14:48:45', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(28, NULL, 'Anak Agung Purnamawati', 'Dupa Candradewi', 'Kuta Utara', '083114762561', 'Lingkungan Batubelig Kangin', 'dupacandradewi', NULL, '[]', 'Dupa Candradewi merupakan usaha yang bergerak di bidang produksi dan penjualan dupa untuk kebutuhan persembahyangan, upacara adat, dan ritual keagamaan, khususnya bagi masyarakat Hindu di Bali. Produk dupa ditawarkan dengan aroma yang khas dan kualitas yang baik untuk mendukung kenyamanan serta kekhusyukan dalam beribadah.', '[\"Mampu menyediakan stock selama event berlangsung\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-22 00:48:28', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(29, NULL, 'Anak Agung Ari Agung Indira Wiratma', 'Sekar Arunika', 'Mengwi', '081337600700', 'Jl Raya  Sading No68 Mengwi ,Badung Bali', 'Instagram : @sekararunika.batikbali', NULL, '[]', 'Nama Produk: Batik Sekar Arunika\n\nBatik Sekar Arunika merupakan koleksi busana batik yang mengangkat identitas dan kearifan budaya Bali melalui perpaduan motif khas daerah dengan sentuhan desain modern. Koleksi ini hadir dalam beragam model busana untuk pria dan wanita, dengan pilihan motif, warna, dan potongan yang elegan serta relevan dengan gaya masa kini. Mengusung nilai kesinambungan antara tradisi dan inovasi, Batik Sekar Arunika menjadi upaya pelestarian warisan wastra Nusantara sekaligus mendorong generasi muda untuk mengenal, mencintai, dan bangga mengenakan batik sebagai bagian dari identitas budaya Indonesia.', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-22 01:56:57', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(30, NULL, 'I Made Abiana Tri yudhi', 'NAKBALI APPAREL', 'Kuta', '08563840068', 'Jalan raya seminyak', 'nakbali_apparel', NULL, '[]', 'Baju Kaos design bali yang mengedepankan budaya dan ciri khas Bali', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-22 04:26:53', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(31, NULL, 'Ni Wayan Supreni', 'Jegeg Bulan', 'Kuta Utara', '081246979502', 'Jl. Raya Padangluwih no. 108, br. Pendem', 'https://www.instagram.com/jegegbulan08?cplk=OGJ4anB4Mnp6OXc1', NULL, '[\"HKI\"]', 'Ecoprint\nPakaian atau kain atau tas yang memakai bahan alami ramah lingkungan yaitu bahan pewarna dari batang, daun dan akar tanaman. Sedangkan motif memakai daun\"an yg mengeluarkan tanin yang kuat maupun yang tidak mengeluarkan tanin yang ada disekitar kita. Disamping itu ada juga bahan kebaya yang dibordir diberikan motif dari daun\" alami sehingga ada perpaduan antara bordir dan ecoprint', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-22 07:43:06', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(32, NULL, 'Ni Made Anggara Juni Sari', 'Wastra Bali', 'Kuta Utara', '081907821050', 'Jl. Pondok Asri No.3 Kerobokan Kaja', 'Instagram : wastrabali.store_ ; wastralokasouvenir', NULL, '[\"HKI\"]', 'Fashion ready to wear dengan bahan tenun ikat mulai dari pakaian ke kantor, adat, casual look, tote bag, kipas, dll yang mendukung penampilan (fashion) dengan memanfaatkan perca-perca endek.', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-22 22:56:59', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(33, NULL, 'I Putu Pande Agus Ade Wirawan', 'JEMARI BALI', 'Mengwi', '0895800291147', 'Jl. Tukad Bhuana No. 21, Br. Sengguan sempidi', 'Tiktok jemari.bali', NULL, '[]', 'Acecoris wanita, seprti jam fairy, bag charm, gelang, phone strap', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-23 10:08:11', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(34, NULL, 'Ida Ayu Ketut Widnyani Wulan', 'Tenunique, Dahlia Githama', 'Mengwi', '081236265747', 'Jalan puspem Badung akses selatan no52...Br umagunung sempidi', 'Instagram, dahliagithama_boutique', NULL, '[]', 'Pakaian adat bali', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-23 11:05:48', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(35, NULL, 'Aristya Dewi', 'Mahadewi Collection', 'Mengwi', '087860305641', 'Br Selat Desa Sobangan, Mengwi', 'Instagram: Mahadewi_sbg', NULL, '[]', 'Menjual aksesoris wanita seperti anting, sanggul, cucuk, bros dan masih banyak lainnya', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-26 02:40:21', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(36, NULL, 'Indra jaya', 'TENUN WIRAJAYA', 'Abiansemal', '087765432037', 'Jln cempaka1 no12 br samu mekar bhuwana abiansemal. Badung. Bali', 'Tik tok ig', NULL, '[]', 'Songket', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-26 04:09:26', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(37, NULL, 'Ni km ayu trinadi', 'Cetta busana', 'Mengwi', '085936637164', 'Br jeroan anggungan lukluk Mengwi badung', 'Trinadi_cetta', NULL, '[]', 'Pakaian adat', '[]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-26 05:49:52', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(38, NULL, 'I Made Sutata', 'Pande Urip Wesi', 'Abiansemal', '087862264334', 'Br. Batusari  Sangeh, Abiansemal, Badung', 'Pandesangeh', NULL, '[]', 'Produk yang ditawarkan adalah pisau, keris, dan senjata lainnya', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-26 07:17:43', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(39, NULL, 'Ni putu eka jayanti', 'Wika jaya keben', 'Mengwi', '082236669591', 'Jl pura sada no 6 br celuk kapal memgwi', 'Instagram tiktok', NULL, '[]', 'Keben atau sokasi dan bokor pemuspan sarana persembahyangan', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-26 07:45:07', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(40, NULL, 'I wayan adi ambarawata', 'Ambara collection', 'Abiansemal', '085739954053', 'Banjar tengah tegal darmasaba', 'Instragram', NULL, '[]', 'Busana adat bali\nBusana adat rare \nKamen anak dengan model kekinian berbagai jenis dan bisa request sesuai ukuran anak', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-27 05:45:15', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(41, NULL, 'I Made Tangkas Harta Wiguna', 'TAKI UDENG BALI', 'Kuta Utara', '082146330585', 'Jalan Raya Padang Luwih, No.74, Dalung, Kuta Utara,Badung', 'Takiudengbali_', NULL, '[]', 'BUSANA ADAT BALI', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-23 01:58:05', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(42, NULL, 'Lindawati', 'Ikebana', 'Kuta Selatan', '087721349954', 'Perumahan giri Puspa lestari blok N no  8', 'IG.FB', NULL, '[]', 'Ikebana', '[\"Mampu menyediakan stock selama event berlangsung\", \"Penggunaan kemasan ramah lingkungan\", \"Menyediakan tempat pilah sampah\", \"Bersedia mengisi laporan penjualan selama event\", \"Bersedia profil usaha ditampilkan di sosial media pemerintah\"]', NULL, NULL, 1, 0, 'approved', NULL, NULL, '2026-10-28 07:36:27', '2026-11-11 05:09:58', '2026-11-19 00:32:28'),
(45, NULL, 'Kopi Pelangi Badung', 'Kopi Pelangi Badung', 'Mengwi', '6281234560001', 'Jl. Raya Mengwi No. 12, Mengwi, Badung', 'Instagram: kopipelangi.badung', 'Kedai kopi lokal yang menyangrai biji kopi Kintamani dan Pupuan secara kecil-kecilan. Cocok buat nongkrong, kerja, atau oleh-oleh biji kopi.', NULL, 'Kopi susu gula aren\nBiji kopi Kintamani\nCold brew botol', NULL, 'Kuliner', 'Setiap hari, 08.00 – 21.00 WITA', 1, 1, 'approved', NULL, NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(46, NULL, 'Tenun Sari Dewi', 'Tenun Sari Dewi', 'Abiansemal', '6281234560002', 'Jl. Mekar Sari No. 7, Abiansemal, Badung', 'Instagram: tenunsaridewi', 'Pengrajin kain tenun endek dengan motif tradisional dan modern. Dikerjakan manual oleh penenun lokal Abiansemal.', NULL, 'Kain endek\nSelendang\nOuter & kemeja endek', NULL, 'Fashion', 'Senin – Sabtu, 09.00 – 17.00 WITA', 1, 1, 'approved', NULL, NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(47, NULL, 'Ukir Kayu Wirasana', 'Ukir Kayu Wirasana', 'Petang', '6281234560003', 'Banjar Petang Kaja, Petang, Badung', 'Instagram: ukirwirasana', 'Sanggar ukir kayu turun-temurun. Menerima pesanan panel, topeng, dan dekorasi rumah dengan detail khas Bali.', NULL, 'Panel ukir\nTopeng kayu\nDekorasi dinding', NULL, 'Kriya', 'Senin – Sabtu, 08.00 – 16.00 WITA', 1, 1, 'approved', NULL, NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(48, NULL, 'Lensa Badung Studio', 'Lensa Badung Studio', 'Kuta', '6281234560004', 'Jl. Raya Kuta No. 88, Kuta, Badung', 'Instagram: lensabadung.studio', 'Studio foto dan video untuk produk UMKM, prewedding, dan dokumentasi event. Ada paket khusus pelaku usaha kreatif.', NULL, 'Foto produk\nDokumentasi event\nVideo promosi', NULL, 'Fotografi', 'Setiap hari, 09.00 – 20.00 WITA', 1, 1, 'approved', NULL, NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(49, NULL, 'Jajan Bali Ayu', 'Jajan Bali Ayu', 'Kuta Utara', '6281234560005', 'Jl. Gunung Sari No. 21, Kuta Utara, Badung', 'Instagram: jajanbaliayu', 'Aneka jajan pasar Bali yang dibuat segar setiap hari: lapis legit, laklak, dan klepon, tersedia juga paket hampers upacara.', NULL, 'Laklak\nKlepon & dadar gulung\nPaket hampers', NULL, 'Kuliner', 'Setiap hari, 06.00 – 15.00 WITA', 1, 1, 'approved', NULL, NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(50, NULL, 'Garuda Game Lab', 'Garuda Game Lab', 'Kuta Selatan', '6281234560006', 'Jl. Uluwatu No. 5, Kuta Selatan, Badung', 'Instagram: garudagamelab', 'Studio game indie yang mengangkat cerita dan budaya Bali ke dalam game mobile. Terbuka untuk kolaborasi dan magang.', NULL, 'Game mobile\nAplikasi edukasi\nJasa pembuatan app', NULL, 'Pengembang Permainan', 'Senin – Jumat, 09.00 – 17.00 WITA', 1, 1, 'approved', NULL, NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(55, 5, 'Made Wirawan', 'Kopi Badung Nusantara', 'Mengwi', '081234567801', NULL, NULL, NULL, NULL, NULL, NULL, 'Kuliner', NULL, 0, 0, 'approved', NULL, NULL, '2026-08-15 22:38:50', '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(56, 5, 'Ni Luh Sari', 'Tenun Bali Indah', 'Abiansemal', '081234567802', NULL, NULL, NULL, NULL, NULL, NULL, 'Kriya', NULL, 0, 0, 'approved', NULL, NULL, '2025-04-15 22:38:50', '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(57, 5, 'Ketut Budi', 'Kerajinan Bambu Mengwi', 'Mengwi', '081234567803', NULL, NULL, NULL, NULL, NULL, NULL, 'Kriya', NULL, 0, 0, 'approved', NULL, NULL, '2026-12-05 22:38:50', '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(58, 3, 'dalisy', 'nasgor nak badung', 'Abiansemal', '+628938493239', 'jl abiansemal no 44', '@nasgor_nakbadoeng', 'nasgor enak', '[\"HKI\"]', 'nasgor enak', '[\"Komitmen ketersediaan stok produk memadai selama kegiatan berlangsung\",\"Penerapan kemasan ramah lingkungan (eco-friendly packaging)\",\"Penyediaan sarana pemilahan sampah di area pameran\",\"Kepatuhan pelaporan rekapitulasi penjualan selama kegiatan berlangsung\",\"Persetujuan publikasi profil usaha pada media publikasi resmi pemerintah\"]', 'Kuliner', NULL, 1, 1, 'pending', 'bgsfx', NULL, '2026-12-16 00:10:15', '2026-12-16 00:10:15', '2026-12-21 12:31:21');

-- --------------------------------------------------------

--
-- Table structure for table `umkm_files`
--

CREATE TABLE `umkm_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `umkm_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` varchar(15) NOT NULL,
  `label` varchar(30) DEFAULT NULL,
  `path` varchar(255) DEFAULT NULL,
  `url` text DEFAULT NULL,
  `nama_asli` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `umkm_files`
--

INSERT INTO `umkm_files` (`id`, `umkm_id`, `jenis`, `label`, `path`, `url`, `nama_asli`, `created_at`, `updated_at`) VALUES
(7, 7, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1uC2RdUkM2WlSaSqBa9xRfq7pzZEHjd5H', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(8, 7, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1ppkhrdKnS4cA4kJecGc8Aeh63oOoeFek', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(9, 7, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1q4HJ8aiArResG5Q9kM2BIT9sMSRbaG8S', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(10, 7, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1FgYG0XhurQsyzh4gwRSgL1mxXLJT4mmC', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(11, 7, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1tRyE2ScTPCNoZU-twFRsStu7DXYU4nvL', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(12, 8, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1X5sQYK8gk7sHQ56fDqVTXmm1pYl17qix', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(13, 8, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1GU6m4LvnyWL_HZwlJQf40bz6HNNUeXTb', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(14, 8, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1hbfNAfI8OIHOrKMkZ5Pkq0FOzIjcWi5Q', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(15, 8, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1puOv_EVNSp0qBF1gCRXdw4zjr2YliUEF', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(16, 8, 'produk', NULL, NULL, 'https://drive.google.com/open?id=18aStAqBUfujIzm4DzYTvkvKp0la9SoHj', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(17, 8, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1w3pFUVvDcCCqrUAIan5VWgk_S3iFvRwV', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(18, 8, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1aXBincxPps9oXK9VY4W78B4mUnqqvRkH', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(19, 9, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=11XVxlvyJcgkr7oOQb6NXzkOOIsrl0MAs', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(20, 9, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1vga-wpDg4fE202hmiYin9WZ9izmzU4E1', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(21, 9, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1lnkKVzYBiR0RjeyEa_N3txNcW3EDE5e0', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(29, 11, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1cRWf0qll_J2H3skDcDc2Cr_YAlyhq_Lb', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(30, 11, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1cuQ57AGDlZlO-zcj8zwC9R019zrEmw0r', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(31, 11, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1e1Iim_7Mr35DAHliXofUDcBZCK0vby5d', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(32, 11, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1oCLLKewSJVHk_M-JzxL15YWqg3QORhOd', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(33, 11, 'produk', NULL, NULL, 'https://drive.google.com/open?id=13n2YTkJCRzcT6e-Y2CGwz2n-lSQ5aZJ8', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(34, 12, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1Yyn_C9ZWQtHJdPRAjzOEyv85DhJcVHR7', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(35, 12, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1ECQAh9pXrSlTsVrg0ePHkrWc-mSCCo8y', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(36, 12, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1iLZV-98nYHpFx8DIUrDmq7Ak1htCs7ej', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(37, 12, 'produk', NULL, NULL, 'https://drive.google.com/open?id=11xFWJzflP-8-IskLab1JV_XOZBy59i4q', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(38, 12, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1p4hJ2cKJZSyWF-iUYvAJmho0thH-pb11', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(39, 13, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1XIG-IXSLXWfKFaDjxIE99W4BOnMTVAFW', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(40, 13, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1C45c9dTVIJMe3nzjIDbNOguv4PC9VCSu', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(41, 13, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1gsj2aHI2Aq-F8upZrO5ZhKjBA57oEWwv', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(42, 13, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1f_DUYGFMu_DP0UkfjU3uqgkilgumDOXl', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(43, 13, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1aaSWWWGd2slyHPDeX2MN4eA-cSjB3uam', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(44, 14, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1pkHnYL__6Sqgixnak52SNJX6RvgSqNE7', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(45, 14, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1LpaM80U9XDKU3m0NJqyT_GKy_yc62ing', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(46, 14, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1yMy1yfPQpZ40Zfhc4E2bvryA9EVUC10G', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(47, 14, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1dLNRstkiaguuDI2u5ZPhQA09txGA6xI8', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(48, 14, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1HDlISxhkQejETj8qFq1hjvIlj08MpcYj', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(49, 15, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1HuRAT6xkuWfAc8ceR4ZZwWWiKITcvRO_', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(50, 15, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1PI8rMkF88IyZ9fxEejcCsd2RHgRvns6q', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(51, 15, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1EYyLe9UtVpjb3Joy2eWxtAlQ28mO-6eu', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(52, 15, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1aIMwTyHdMmfuvW4Cv_-0ypfQG-hc-b8f', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(53, 15, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1ZMa3jNQWgTlcfUBlaZW1YrrQH6ueJEJj', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(54, 16, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1Pd0A6eVTlsPfyKAKIPS9N2i627iMDqT8', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(55, 16, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1zeC4RmvQTs_SOK2YhfllWOkXx4m9yuH1', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(56, 16, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1H_7xIgULXkZ3ZP9XcRQ3s5Cx-FkgHEVA', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(57, 16, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1IAJPVrYkvxdyqgnj3Q7eDDI3GP20Cxjp', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(58, 16, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1ZkqO-BT2yH1ePrd5LvEcAtR7_iwMZHqC', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(59, 16, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1TEpfI_yJXy25al5HeAv0dfh7o6dyS70S', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(60, 16, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1vOtKQsOnx1rV_9fmCSzDqLn9swlct9R6', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(61, 17, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1Vev-3cW1u6WhDg-W2A4j11yULn5KMW0Z', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(62, 17, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1cERw7VkJG6GtW_cprWgr8DTquHudr-OT', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(63, 17, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1rL0JTTIP4FiFrdBKU4bCN-biIAXY4-nI', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(64, 17, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1XDAG61RZOK7tXmi3tIZ4-kpsNWv2naYT', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(65, 17, 'produk', NULL, NULL, 'https://drive.google.com/open?id=10PnRbELhnOJli2Cz_3ZyYwR-LtWIvzbY', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(66, 17, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1y1Kwom_z_2mA7RIjIX7vbbTRkN_Ryr5e', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(67, 18, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=15Vx4H9J2_npZsRiu1OHqo-cM03OQ9j-_', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(68, 18, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1QXZXT_Vv3hVM6lE_z__gamPg0APe4vm7', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(69, 18, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1G5htVLhPk7cmMPAd5m8qMlh0s3O88aD3', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(70, 18, 'produk', NULL, NULL, 'https://drive.google.com/open?id=14wx5nRTr6pCcWrWLjd8TndQKz8xA23wI', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(71, 18, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1gZMbf0umTSltCvjKkKectp2St56nTG6r', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(72, 18, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1HPKwHNz4uZBajbry5JsHkbdqJvUcA86P', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(73, 18, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1jdJyMhlzLCyq7phHypO0g54XuvrIhd_H', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(74, 19, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1057zDz5LBzI-qV7psJNQRlhC4avyJqWa', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(75, 19, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1AMPHvXW_1cDcSeXUc2ci7jcda_68FNKV', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(76, 19, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1tdB9T8Duv69tZGZCw_ntB8G0m1VZ2xjj', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(77, 19, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1INuBnkcx7FgHo6ksY6k7SjIrt68Dt3ga', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(78, 19, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1w9XG2HBtpe6eEf2vFeWh7C-3T8nvwV9H', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(79, 19, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1xTUmb_v-7cvIbKIq52n3MY5GOshmTxu7', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(80, 19, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1AB4z53E_FrjgBBb1xeetbV2KR62C0ggJ', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(81, 20, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1F-5psLS4C3IIMwm5UiH4ddPEGDXnJ7ZY', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(82, 20, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1Ey40AjFkKW9QpvJ2Wffmi0pY6dZXr5v8', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(83, 20, 'produk', NULL, NULL, 'https://drive.google.com/open?id=10otk6zkTMfePlaz4hkys26HoCdsTEUmj', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(84, 20, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1U2v4N7_pkV2wF98RHncCaL3Hi4lWgasE', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(85, 20, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1vrtsoiA9HyIspkiNIgEIj4DZBzPlOCT0', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(86, 20, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1qzaESmjimep4NG7cagbc04oa8hPP57u7', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(87, 21, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1CHRg7VekZilF-NNXcY0zIILI9jLYb2G2', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(88, 21, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1FVupFnAMviLnMTVuJHnKO-GxZkuItw07', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(89, 21, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1Z_pxhGay24gFGLHxwi1XYYoqAFhkFiUD', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(90, 22, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1t-hQpPduhp1UEuUwwknjirK5LjLkvhbi', NULL, '2026-11-11 05:09:57', '2026-11-11 05:09:57'),
(91, 22, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1xx3icgeUEedczB3yGKRD89L7asmAHYvf', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(92, 22, 'produk', NULL, NULL, 'https://drive.google.com/open?id=14qVPJ5oJojtqVMk2yG47kwDzNuvWzH9B', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(93, 22, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1iTHdfXRfw1oPDO43htALETyQDoc0rZO_', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(94, 22, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1HCbVUVPoetf8V7xkLcSvj3F1L9s8jpDT', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(95, 22, 'produk', NULL, NULL, 'https://drive.google.com/open?id=13XTRaZPVngRlmkcwmvVEX7cfPiJ7Chda', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(96, 23, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1zSQKXlcL8YhNmx0mHPQswMAqK1sCLXZ4', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(97, 23, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1tkNLDSjd3N-0ESp7ekKjunrnoSqy5m2L', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(98, 23, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1mUxeyTV000eGFE4YuZPK16Rw0rlmxaL9', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(99, 23, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1GFVwIMIz6ai-_I8Mkzx07KPjfFX47GFS', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(100, 23, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1_KbkCytSqHgUHkSpYcStniQdFT6nInVW', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(101, 23, 'produk', NULL, NULL, 'https://drive.google.com/open?id=185YY_5SHeM-_TQ0uGG5yHiStlPB9srKC', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(102, 23, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1lt3siZMxAvZQD4JEOUSft4UsiTZGTaPR', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(103, 24, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1MqVTUWQItthoaGfpm_wCxDzKigWWqH-k', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(104, 24, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1ws91EIeGyBHvoEJb1UnHMy8Q_TxBPQBE', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(105, 24, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1qW1eBHwCH6JkQXfTrIthT1qRuwdz2pXf', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(106, 24, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1xWZcQWHxOoNyYQD2PP8Mm791U8iBIvRy', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(107, 24, 'produk', NULL, NULL, 'https://drive.google.com/open?id=171A6AqBcd8Oo4l8wVdtaY4jMNGBtSKd_', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(108, 24, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1I9DH9Ov7tT1qYWnceTn4zrTLoFRVCtoR', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(109, 24, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1bLAXHNr9DDl1eAExXhXQ1cPS_vOmZaoN', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(110, 25, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1Fp7FPJs0S0HAbrJLtUPx6vRaxbP7LWCR', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(111, 25, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1_MNXJt-RFLoiTewQ70ilMUBpb74DfNAo', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(112, 25, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1ShK6yBh8lz2c8P7_zdJc_9CGy7S2k3zL', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(113, 26, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1wc8XjYVy-WzXjeYGvmhfqSbUK5fR8Stq', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(114, 26, 'nib', NULL, NULL, 'https://drive.google.com/open?id=13IjLh-DuykkhiVCWk01zilpR-Xv-DKT8', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(115, 26, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1OkkdPnTMnxFSAX9nm6icCsBn5MhO_7Vy', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(116, 26, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1rhpPMsM8GIcEgm1tDZn76wyyh4ZVy0SH', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(117, 26, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1mg5dfs0tQwb5ox5Z9wVzHZ-RL4o2khOo', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(118, 26, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1yio8ihT-aIyRAFZ1pkk6fPu3k16_MSFv', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(119, 26, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1qFOfzGhle-znue9WG59Zu1PYoJ4m_lwh', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(120, 27, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1c4O1N7G76AZDFLSpyIxaIT_rYOaLg7AG', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(121, 27, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1NDJdcf8BFGdjG5Uvk10GywkoW-jdwCXG', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(122, 27, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1kObscb-pLuhjp-2R8A-c88CH_CIs_hv8', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(123, 27, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1suoVGlAioAlyPI8FJndhdurgmeXoM6xf', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(124, 27, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1kjuHMNCccTrIi1qZXPoSRwpT6Tdgnill', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(125, 27, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1CcDGGyFIkzll4WaUDr6KVIQOPwS1Cvsb', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(126, 27, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1-G2A_KW1IThZG6gy50ymeSYpfddfSgvl', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(127, 28, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1kHz0WJcIKLiOL8F5zhHp9-aUhFlJmesZ', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(128, 28, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1oUDkeg1HhiStVFkYsVvH6e8hON36WatC', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(129, 28, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1-QWEIfEP1JofPvjKvAZdHEQzPzVDXmbz', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(130, 28, 'produk', NULL, NULL, 'https://drive.google.com/open?id=19WZDnED6VVrPcbEJv18SVBhPG9oDrWIi', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(131, 28, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1nwhN4w3Dye42ppUVLbNJItSNlzLbU32N', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(132, 28, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1FrIbfPN-X0nvSb0beLS9MyqnPJs2_WbF', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(133, 29, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1KVaodhmCe-1hFmB6pd7TeoufxrUKQVrd', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(134, 29, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1cMRWAdt9iFFHJe_OAq-xnV0wLBqVpqmb', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(135, 29, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1vAB4v1VFJjJCFnIzHMt51SwAfC7VNA4q', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(136, 29, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1V6W5_Lbcm3D-v73mFSl3NIGjlpf4xfmp', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(137, 29, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1tixGDQ-lSIrPHwG_w7RYQWe6mgcT3i6B', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(138, 30, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1zBMIg4FerHBESmYs1DTarNrfgQ_fJ_JN', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(139, 30, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1hqVD5nSa26s5R7kfz36sYyicfF2GNQ4r', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(140, 30, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1uAK8avZEyKX7IDZ3hru3ygTyPeTRz7fE', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(141, 30, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1QP4r8XQ-bHr1hEk8w6Zl1u01Ah_Q6e4L', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(142, 30, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1FtFPCSgb_fElEMNLz4wTxhqu3uGZYzin', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(143, 30, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1oMATwsgWNRp37Y91ZmsE7kIaWdjMUWWd', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(144, 31, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1yAygQpE8h4W86mXp-iV4gW7QpiWi0a44', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(145, 31, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1-oz134JPSAREF2-R5mvzaND6DSqDdxSP', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(146, 31, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1Dr9UmIb20SD6IgbRqhD38wFD3Jsy93aL', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(147, 32, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1yWFW4w6rHFcrLbIAXHFHHxak4jlcFqWH', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(148, 32, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1es3q3yko7w-71sU8NEve8GT7aKP_2lpo', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(149, 32, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1-nIf5fX13qXZ4v_fLJIe7WLjNGA_nnhl', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(150, 32, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1FPIQmnBFH5WUeQsTqxI-21RIrDDjyFHJ', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(151, 32, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1nXaT2ygWWZ4I0Fw2UTXx_b2_V5NTWS2N', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(152, 32, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1XpZGPW2pSagUbZbEhVRuiJcO_2F6_fC-', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(153, 32, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1-rOwQDeK6BqrE1Xach7KkpbjsTeR-mjy', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(154, 33, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1qNG0_smptyY3iajwahCdF3quDbboFz57', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(155, 33, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1wV_p-8z24E8QwCv0e7iqfUq30_kGU_7I', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(156, 33, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1wIekNy50uGePhmj2mKy8S1Fi_3RCC_9G', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(157, 34, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=11xbasBNddJfPH7T1blVl3ADOvcKhf-wB', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(158, 34, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1Z0jjakWwT7cMn6UY0LWOuKy2OXSTdOGa', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(159, 34, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1WZf6vRjZSEtCdqwDj-qXiJZB7a5sayBJ', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(160, 34, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1WLxuiVOLVPCgZCPh4uCZRan0o0Cvvm1Z', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(161, 34, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1gT4cSUvEGL_kk1TBN_uXqC8A4EkJ03LP', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(162, 34, 'produk', NULL, NULL, 'https://drive.google.com/open?id=18O056264J4qHZ14to3eW7fpLHv1WQZtg', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(163, 35, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=157952BLV2BIE-YGZcZwH0HZgigKtVdKK', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(164, 35, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1X-jm2-qfhlafIUebAGuuGVimMn-62R2H', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(165, 35, 'produk', NULL, NULL, 'https://drive.google.com/open?id=133eLFPQiXSXb4tHEB2zIjquDy0m2gAsH', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(166, 35, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1SHgru9E2FxfgbZlOhF_NWboBipQbDb5X', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(167, 35, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1CjsEHqFOu_MU6kPh5HrIXa-Dku5f79V4', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(168, 35, 'produk', NULL, NULL, 'https://drive.google.com/open?id=15knEl4Xf_hmr_h6PnnLdB1EQ11t0OyeS', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(169, 35, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1TIQy3P9MNBm4ide-vrekCMu0xaD9KmT8', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(170, 36, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1qrDrCcRixxI9v2Uf_rHO2sjKDoJqgMwO', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(171, 36, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1YpAoKsCHUop-QZty2-fgZklNHuuwLzVO', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(172, 36, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1RzUFdykWfFZfmeQsqAGpQCsWPndbGoC7', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(173, 36, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1tKypu6wMPZbiuibB6TvrVzktaQJ_R7aO', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(174, 36, 'produk', NULL, NULL, 'https://drive.google.com/open?id=154azl1NlKZX60bRzwCThEq71i2Brnsc_', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(175, 37, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1GvJb1_P3Urnk87aeRBOqYCt0uBdoAgUh', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(176, 37, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1F2JAjuLxByWY7yvqYHXx6kk8NqAb-lIV', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(177, 37, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1PKP5pjws_Q-uBPjFMbBnNzt_kToL_YoU', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(178, 37, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1RD_nZXI6rZCYepOblibJ8QwNVQ-YtDkp', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(179, 37, 'produk', NULL, NULL, 'https://drive.google.com/open?id=12gtYENiwIS3mckMIIyEgWgr81lUXsZbN', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(180, 38, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1CXjicsy1cVSrlQPG00ZxSiYLorKFiY_h', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(181, 38, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1F6zDhLD9wkU9au9A9Do8iMzcTcoDmu3d', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(182, 38, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1-j88pta7nNhOvqmsvqi-q0-Gcsy0GnwW', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(183, 38, 'produk', NULL, NULL, 'https://drive.google.com/open?id=17ed4oGck_haLAhjYJLkwr__mHuANXwTG', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(184, 38, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1DC5pf08_VW9jc5XGOWquugs4I9nLIHYR', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(185, 38, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1KyJV4oBwxn-Fx86rxEa1tfwzgVumG3HD', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(186, 39, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1NJI4Mp6geN8qqRVG773_OWNLbZi7iWPo', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(187, 39, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1AekgTvEn0OJXLntBGA24AKlRYjFD92Uj', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(188, 39, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1EWoXT2QBBBXaG4X3eX6UvbzE3EV-1-q9', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(189, 39, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1eCMKIBE4_kX28TBcA9GwPnmcDRD0kISu', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(190, 39, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1Mz74F35SnVbmjVln7Til-fiekPsJROgD', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(191, 39, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1fOvpUUqpM6TmSuFQPtFLZTrTfWn_iCrR', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(192, 39, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1n4zUden7_gsW6NOQ88-Py3CBWtmb_Min', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(193, 40, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1crQwYtNdjUKo9CjdjV8bAHWpvajHmDOZ', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(194, 40, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1z60iQFLjk3v5ZOCIATd6-3hNO-Co9dPf', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(195, 40, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1p-bukVDMMBCpIh0ouqLQx_sD5FtbLoo2', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(196, 40, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1mg7AtArYEMHQ-IsNAz8n4Qp4bH9nWjuf', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(197, 40, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1XMuCShGzMysunHkVmLFFPrpwBpmQj3g2', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(198, 40, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1IJ5zj4lBCoIUpst64MKbcmS4gDTMG8de', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(199, 40, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1PaLBARvrDcmFsZWrRhjo2XHvOgaK4lKG', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(200, 41, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1QB0LUa7K4kJvMtsW5cN3eCEbgZegwTpE', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(201, 41, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1W3MEYRSh3dZCacr_3Eyd69id0aAa80O2', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(202, 41, 'produk', NULL, NULL, 'https://drive.google.com/open?id=112F4VSb9qzaKfo2Ukr3ikX7jw8Bc3KFU', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(203, 41, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1_wzqGcB23oSM_UK3O-fPL6hYDDzfhDK1', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(204, 41, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1oOqKYJWiAJQEsp-NlhwKVCv8GnTBQEat', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(205, 41, 'produk', NULL, NULL, 'https://drive.google.com/open?id=12iwwS3mRKuyTazTsFA_awjGwV7DfLTjO', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(206, 41, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1tHKiwckfDYZ56FbnLzLret1xRPHaCFVy', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(207, 42, 'ktp', NULL, NULL, 'https://drive.google.com/open?id=1R8AKqdMleGPB6Y6LfamZyklCaAQSprWw', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(208, 42, 'nib', NULL, NULL, 'https://drive.google.com/open?id=1wnxUlo54MKGH7DgCXhXDzgQIUsDvtu6G', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(209, 42, 'produk', NULL, NULL, 'https://drive.google.com/open?id=17ISw6gV8TgyFQ9YWmzTp5oRtv5_KbWs2', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(210, 42, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1ltucV8JEjagBaAhrZUpfkEYxudCcsVmK', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(211, 42, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1-OJzz7NeZz4LZBgXu3yL_tvBRYqZ-GvI', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(212, 42, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1V6DHlvzEKY1i36m5YOTDemexrGfRMPcm', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(213, 42, 'produk', NULL, NULL, 'https://drive.google.com/open?id=1aYk1txclaEh58zqHkZp22xc4Qt7Afb0l', NULL, '2026-11-11 05:09:58', '2026-11-11 05:09:58'),
(229, 45, 'produk', NULL, NULL, 'assets/images/umkm/kopi.jpg', NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(230, 46, 'produk', NULL, NULL, 'assets/images/umkm/tenun.jpg', NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(231, 47, 'produk', NULL, NULL, 'assets/images/umkm/ukir.jpg', NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(232, 48, 'produk', NULL, NULL, 'assets/images/umkm/lensa.jpg', NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(233, 49, 'produk', NULL, NULL, 'assets/images/umkm/jajan.jpg', NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(234, 50, 'produk', NULL, NULL, 'assets/images/umkm/game.jpg', NULL, '2026-12-05 05:06:31', '2026-12-05 05:06:31'),
(242, 58, 'ktp', NULL, 'umkm/58/ktp/267c2YJ0UT0ZGmY67Czik7uvm2xtmHGfD3NBFWKu.jpg', NULL, ' -2.jpg', '2026-12-16 00:10:15', '2026-12-16 00:10:15'),
(243, 58, 'nib', NULL, 'umkm/58/nib/yVBvHW6jp6U72kueWJceUkualyT7mWII0t52RhxN.png', NULL, 'Screenshot 2026-12-16 at 16.09.01.png', '2026-12-16 00:10:15', '2026-12-16 00:10:15'),
(244, 58, 'produk', NULL, 'umkm/58/produk/6mLpdb9CqNCGLo8xbaWMULqLK18RVC5M9b6Ey89L.jpg', NULL, ' .jpg', '2026-12-16 00:10:15', '2026-12-16 00:10:15'),
(245, 58, 'legalitas', 'HKI', 'umkm/58/legalitas/eRQQJPcWx0bxOnvmWr7Fbjyj4JYZo4ktXlHOK2PT.png', NULL, 'Screenshot 2026-12-16 at 16.09.40.png', '2026-12-16 00:10:15', '2026-12-16 00:10:15');

-- --------------------------------------------------------

--
-- Table structure for table `umkm_form_fields`
--

CREATE TABLE `umkm_form_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_type` varchar(255) NOT NULL DEFAULT 'umkm',
  `community_id` bigint(20) UNSIGNED DEFAULT NULL,
  `label` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `field_type` varchar(255) NOT NULL DEFAULT 'text',
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `umkm_form_fields`
--

INSERT INTO `umkm_form_fields` (`id`, `form_type`, `community_id`, `label`, `name`, `field_type`, `options`, `is_required`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'umkm', NULL, 'Nama pelaku usaha', 'nama_pelaku', 'text', NULL, 1, 1, 1, '2026-12-22 11:28:57', '2026-12-22 12:37:07'),
(2, 'umkm', NULL, 'Nama brand', 'nama_brand', 'text', NULL, 1, 2, 1, '2026-12-22 11:28:57', '2026-12-22 11:46:37'),
(3, 'umkm', NULL, 'Kecamatan', 'kecamatan', 'select', '[\"Abiansemal\",\"Kuta\",\"Kuta Selatan\",\"Kuta Utara\",\"Mengwi\",\"Petang\"]', 1, 3, 1, '2026-12-22 11:28:57', '2026-12-22 12:27:47'),
(4, 'umkm', NULL, 'Subsektor ekraf', 'kategori', 'select', '[\"Kuliner\",\"Fashion\",\"Kriya\",\"Aplikasi\",\"Pengembang Permainan\",\"Teknologi Baru\",\"Konten Digital\",\"Sulih Suara\",\"Fotografi\",\"Film\",\"Animasi & Video\",\"Musik\",\"Seni Pertunjukan\",\"Seni Rupa\",\"Desain Komunikasi Visual\",\"Desain Interior\",\"Desain Produk\",\"Arsitektur\",\"Penerbitan\",\"TV & Radio\",\"Periklanan\",\"Modifikasi Otomotif\"]', 0, 4, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(5, 'umkm', NULL, 'No. WA aktif', 'no_wa', 'text', NULL, 1, 5, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(6, 'umkm', NULL, 'Jam operasional usaha', 'jam_operasional_usaha', 'text', NULL, 0, 6, 1, '2026-12-22 11:28:57', '2026-12-22 12:19:15'),
(7, 'umkm', NULL, 'Alamat usaha', 'alamat', 'textarea', NULL, 1, 7, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(8, 'umkm', NULL, 'Media sosial yang dimiliki', 'media_sosial', 'text', NULL, 0, 8, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(9, 'umkm', NULL, 'Produk yang diajukan', 'produk', 'textarea', NULL, 1, 9, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(10, 'umkm', NULL, 'Ceritakan tentang usaha', 'cerita_usaha', 'textarea', NULL, 0, 10, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(11, 'umkm', NULL, 'Foto KTP', 'foto_ktp', 'file', NULL, 1, 11, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(12, 'umkm', NULL, 'Foto NIB', 'foto_nib', 'file', NULL, 0, 12, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(13, 'umkm', NULL, 'Foto produk', 'foto_produk', 'file', NULL, 1, 13, 1, '2026-12-22 11:28:57', '2026-12-22 12:32:21'),
(14, 'umkm', NULL, 'Legalitas usaha yang dimiliki (HKI, Halal, HACCP, dll)', 'legalitas_usaha_yang_dimiliki_hki_halal_haccp_dll', 'text', NULL, 0, 14, 1, '2026-12-22 11:28:57', '2026-12-22 12:19:15'),
(15, 'umkm', NULL, 'Kesiapan stand & komitmen', 'kesiapan_stand_komitmen', 'textarea', NULL, 0, 15, 1, '2026-12-22 11:28:57', '2026-12-22 12:19:15'),
(29, 'komunitas', 1, 'Nama Komunitas', 'nama_komunitas_1', 'text', NULL, 1, 1, 1, '2026-12-22 13:22:00', '2026-12-22 13:22:19'),
(30, 'komunitas', 1, 'Nama Pengurus / PIC', 'nama_pengurus_1', 'text', NULL, 1, 2, 1, '2026-12-22 13:22:00', '2026-12-22 13:22:19'),
(32, 'komunitas', 1, 'Nomor WhatsApp', 'no_wa_1', 'text', NULL, 1, 3, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(33, 'komunitas', 1, 'Email', 'email_1', 'text', NULL, 0, 4, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(34, 'komunitas', 1, 'Akun Instagram', 'instagram_1', 'text', NULL, 0, 5, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(35, 'komunitas', 1, 'Deskripsi / Kegiatan Komunitas', 'deskripsi_1', 'textarea', NULL, 0, 6, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(36, 'komunitas', 2, 'Nama Komunitas', 'nama_komunitas_2', 'text', NULL, 1, 1, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(37, 'komunitas', 2, 'Nama Pengurus / PIC', 'nama_pengurus_2', 'text', NULL, 1, 2, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(38, 'komunitas', 2, 'Nomor WhatsApp', 'no_wa_2', 'text', NULL, 1, 3, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(39, 'komunitas', 2, 'Email', 'email_2', 'text', NULL, 0, 4, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(40, 'komunitas', 2, 'Akun Instagram', 'instagram_2', 'text', NULL, 0, 5, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(41, 'komunitas', 2, 'Deskripsi / Kegiatan Komunitas', 'deskripsi_2', 'textarea', NULL, 0, 6, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(42, 'komunitas', 3, 'Nama Komunitas', 'nama_komunitas_3', 'text', NULL, 1, 1, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(43, 'komunitas', 3, 'Nama Pengurus / PIC', 'nama_pengurus_3', 'text', NULL, 1, 2, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(44, 'komunitas', 3, 'Nomor WhatsApp', 'no_wa_3', 'text', NULL, 1, 3, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(45, 'komunitas', 3, 'Email', 'email_3', 'text', NULL, 0, 4, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(46, 'komunitas', 3, 'Akun Instagram', 'instagram_3', 'text', NULL, 0, 5, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(47, 'komunitas', 3, 'Deskripsi / Kegiatan Komunitas', 'deskripsi_3', 'textarea', NULL, 0, 6, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(48, 'komunitas', 4, 'Nama Komunitas', 'nama_komunitas_4', 'text', NULL, 1, 1, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(49, 'komunitas', 4, 'Nama Pengurus / PIC', 'nama_pengurus_4', 'text', NULL, 1, 2, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(50, 'komunitas', 4, 'Nomor WhatsApp', 'no_wa_4', 'text', NULL, 1, 3, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(51, 'komunitas', 4, 'Email', 'email_4', 'text', NULL, 0, 4, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(52, 'komunitas', 4, 'Akun Instagram', 'instagram_4', 'text', NULL, 0, 5, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(53, 'komunitas', 4, 'Deskripsi / Kegiatan Komunitas', 'deskripsi_4', 'textarea', NULL, 0, 6, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(54, 'komunitas', 5, 'Nama Komunitas', 'nama_komunitas_5', 'text', NULL, 1, 1, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(55, 'komunitas', 5, 'Nama Pengurus / PIC', 'nama_pengurus_5', 'text', NULL, 1, 2, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(56, 'komunitas', 5, 'Nomor WhatsApp', 'no_wa_5', 'text', NULL, 1, 3, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(57, 'komunitas', 5, 'Email', 'email_5', 'text', NULL, 0, 4, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(58, 'komunitas', 5, 'Akun Instagram', 'instagram_5', 'text', NULL, 0, 5, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(59, 'komunitas', 5, 'Deskripsi / Kegiatan Komunitas', 'deskripsi_5', 'textarea', NULL, 0, 6, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(60, 'komunitas', 6, 'Nama Komunitas', 'nama_komunitas_6', 'text', NULL, 1, 1, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(61, 'komunitas', 6, 'Nama Pengurus / PIC', 'nama_pengurus_6', 'text', NULL, 1, 2, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(62, 'komunitas', 6, 'Nomor WhatsApp', 'no_wa_6', 'text', NULL, 1, 3, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(63, 'komunitas', 6, 'Email', 'email_6', 'text', NULL, 0, 4, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(64, 'komunitas', 6, 'Akun Instagram', 'instagram_6', 'text', NULL, 0, 5, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19'),
(65, 'komunitas', 6, 'Deskripsi / Kegiatan Komunitas', 'deskripsi_6', 'textarea', NULL, 0, 6, 1, '2026-12-22 13:22:13', '2026-12-22 13:22:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `avatar`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(3, 'dania syifa', 'daniasyifa@gmail.com', NULL, NULL, '$2y$12$usir3POl9E.jUOHzEgHsB.P8ZvmsitzyKd4LGrwS49Gd3Lj0Y69gK', 'user', NULL, '2026-12-01 17:27:28', '2026-12-01 17:27:28'),
(5, 'Pelaku UMKM Dummy', 'umkm.dummy@badung.go.id', NULL, NULL, '$2y$12$9pncN2wcXVB2K9UFM.aGD.FJKZKnmyjpJ5ApyhtdZtPVDOPpDXjkK', 'user', NULL, '2026-12-15 22:38:50', '2026-12-15 22:38:50'),
(7, 'Support Admin Ekraf', 'superadmin@gmail.com', NULL, NULL, '$2y$12$A3cmA.Z8wZC75NiY16hNbuv13ZPCAexolfIfxNNU1Z8oe2WiBGsa.', 'support_admin', NULL, '2026-12-21 12:12:35', '2026-12-21 12:23:16'),
(8, 'Admin Ekraf (View Only)', 'admin@gmail.com', NULL, NULL, '$2y$12$FcvXamKTNV.3yQmVa1qDGORk0kVX34mCUHANLFXTw59MRtsU13U.G', 'admin', NULL, '2026-12-21 12:12:35', '2026-12-21 12:23:16'),
(9, 'Pelaku Usaha Contoh', 'user@gmail.com', NULL, NULL, '$2y$12$/EmvjgB/ilCHgaqAsWoop.OeTmWWdc.QTJy6AOMfgRcAXxrcUmN36', 'user', NULL, '2026-12-21 12:12:35', '2026-12-21 12:23:16'),
(10, 'Peserta Demo Mangucita', 'mangucita.demo@ekrafbadung.test', NULL, NULL, '$2y$12$jKU5FysTMRAIGgX.Hs.fhuHWBz7ZJKWoWePMsAO/jPa8n/fIB.Y.2', 'user', NULL, '2026-12-21 12:23:16', '2026-12-21 12:23:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agendas`
--
ALTER TABLE `agendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `agendas_tanggal_index` (`tanggal`),
  ADD KEY `agendas_user_id_foreign` (`user_id`),
  ADD KEY `agendas_jenis_index` (`jenis`),
  ADD KEY `agendas_kategori_index` (`kategori`),
  ADD KEY `agendas_status_index` (`status`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_user_id_foreign` (`user_id`),
  ADD KEY `articles_is_published_published_at_id_index` (`is_published`,`published_at`,`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `cash_flows`
--
ALTER TABLE `cash_flows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cash_flows_created_by_foreign` (`created_by`);

--
-- Indexes for table `communities`
--
ALTER TABLE `communities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `communities_slug_unique` (`slug`);

--
-- Indexes for table `community_registrations`
--
ALTER TABLE `community_registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `community_registrations_slug_index` (`slug`),
  ADD KEY `community_registrations_community_id_foreign` (`community_id`);

--
-- Indexes for table `event_forms`
--
ALTER TABLE `event_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_forms_created_by_foreign` (`created_by`),
  ADD KEY `event_forms_agenda_id_status_index` (`agenda_id`,`status`),
  ADD KEY `event_forms_status_index` (`status`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `form_answers`
--
ALTER TABLE `form_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `form_answers_form_submission_id_form_field_id_unique` (`form_submission_id`,`form_field_id`),
  ADD KEY `form_answers_form_field_id_foreign` (`form_field_id`);

--
-- Indexes for table `form_fields`
--
ALTER TABLE `form_fields`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `form_fields_event_form_id_field_key_unique` (`event_form_id`,`field_key`),
  ADD KEY `form_fields_event_form_id_sort_order_index` (`event_form_id`,`sort_order`);

--
-- Indexes for table `form_submissions`
--
ALTER TABLE `form_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `form_submissions_event_form_id_umkm_id_unique` (`event_form_id`,`umkm_id`),
  ADD UNIQUE KEY `form_submissions_registration_code_unique` (`registration_code`),
  ADD KEY `form_submissions_umkm_id_foreign` (`umkm_id`),
  ADD KEY `form_submissions_user_id_foreign` (`user_id`),
  ADD KEY `form_submissions_agenda_id_umkm_id_index` (`agenda_id`,`umkm_id`),
  ADD KEY `form_submissions_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `form_submissions_status_index` (`status`),
  ADD KEY `form_submissions_applicant_email_index` (`applicant_email`);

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
-- Indexes for table `landing_items`
--
ALTER TABLE `landing_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `landing_items_landing_section_id_sort_order_index` (`landing_section_id`,`sort_order`);

--
-- Indexes for table `landing_sections`
--
ALTER TABLE `landing_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `landing_sections_key_unique` (`key`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `umkms`
--
ALTER TABLE `umkms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `umkms_user_id_foreign` (`user_id`),
  ADD KEY `umkms_kecamatan_index` (`kecamatan`),
  ADD KEY `umkms_kategori_index` (`kategori`),
  ADD KEY `umkms_status_index` (`status`);

--
-- Indexes for table `umkm_files`
--
ALTER TABLE `umkm_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `umkm_files_umkm_id_foreign` (`umkm_id`),
  ADD KEY `umkm_files_jenis_index` (`jenis`);

--
-- Indexes for table `umkm_form_fields`
--
ALTER TABLE `umkm_form_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `umkm_form_fields_community_id_foreign` (`community_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agendas`
--
ALTER TABLE `agendas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cash_flows`
--
ALTER TABLE `cash_flows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `communities`
--
ALTER TABLE `communities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `community_registrations`
--
ALTER TABLE `community_registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_forms`
--
ALTER TABLE `event_forms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `form_answers`
--
ALTER TABLE `form_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `form_fields`
--
ALTER TABLE `form_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `form_submissions`
--
ALTER TABLE `form_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `landing_items`
--
ALTER TABLE `landing_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `landing_sections`
--
ALTER TABLE `landing_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `umkms`
--
ALTER TABLE `umkms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `umkm_files`
--
ALTER TABLE `umkm_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=246;

--
-- AUTO_INCREMENT for table `umkm_form_fields`
--
ALTER TABLE `umkm_form_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `agendas`
--
ALTER TABLE `agendas`
  ADD CONSTRAINT `agendas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cash_flows`
--
ALTER TABLE `cash_flows`
  ADD CONSTRAINT `cash_flows_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `community_registrations`
--
ALTER TABLE `community_registrations`
  ADD CONSTRAINT `community_registrations_community_id_foreign` FOREIGN KEY (`community_id`) REFERENCES `communities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_forms`
--
ALTER TABLE `event_forms`
  ADD CONSTRAINT `event_forms_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agendas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_forms_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `form_answers`
--
ALTER TABLE `form_answers`
  ADD CONSTRAINT `form_answers_form_field_id_foreign` FOREIGN KEY (`form_field_id`) REFERENCES `form_fields` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `form_answers_form_submission_id_foreign` FOREIGN KEY (`form_submission_id`) REFERENCES `form_submissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `form_fields`
--
ALTER TABLE `form_fields`
  ADD CONSTRAINT `form_fields_event_form_id_foreign` FOREIGN KEY (`event_form_id`) REFERENCES `event_forms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `form_submissions`
--
ALTER TABLE `form_submissions`
  ADD CONSTRAINT `form_submissions_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agendas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `form_submissions_event_form_id_foreign` FOREIGN KEY (`event_form_id`) REFERENCES `event_forms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `form_submissions_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `form_submissions_umkm_id_foreign` FOREIGN KEY (`umkm_id`) REFERENCES `umkms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `form_submissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `landing_items`
--
ALTER TABLE `landing_items`
  ADD CONSTRAINT `landing_items_landing_section_id_foreign` FOREIGN KEY (`landing_section_id`) REFERENCES `landing_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `umkms`
--
ALTER TABLE `umkms`
  ADD CONSTRAINT `umkms_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `umkm_files`
--
ALTER TABLE `umkm_files`
  ADD CONSTRAINT `umkm_files_umkm_id_foreign` FOREIGN KEY (`umkm_id`) REFERENCES `umkms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `umkm_form_fields`
--
ALTER TABLE `umkm_form_fields`
  ADD CONSTRAINT `umkm_form_fields_community_id_foreign` FOREIGN KEY (`community_id`) REFERENCES `communities` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
