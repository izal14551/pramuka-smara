-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 29, 2026 at 03:41 PM
-- Server version: 11.8.8-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u892849235_pramukasmara`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensis`
--

CREATE TABLE `absensis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kegiatan_id` bigint(20) UNSIGNED NOT NULL,
  `anggota_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('Hadir','Izin','Sakit','Tidak Hadir') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `absensi_kegiatans`
--

CREATE TABLE `absensi_kegiatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kegiatan_id` bigint(20) UNSIGNED NOT NULL,
  `anggota_id` bigint(20) UNSIGNED NOT NULL,
  `status_kehadiran` enum('Hadir','Tidak Hadir','Izin','Sakit') NOT NULL DEFAULT 'Hadir',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `anggotas`
--

CREATE TABLE `anggotas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nis` varchar(255) DEFAULT NULL,
  `kelas` varchar(255) DEFAULT NULL,
  `angkatan` varchar(255) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `status` enum('Aktif','Alumni','Purna','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anggotas`
--

INSERT INTO `anggotas` (`id`, `nama`, `nis`, `kelas`, `angkatan`, `jenis_kelamin`, `alamat`, `no_hp`, `status`, `created_at`, `updated_at`) VALUES
(29, 'Zoyya Queenza Fauziya Achmad', '4419', 'XI C', '20', 'Perempuan', 'Padamara, RT 03 RW 03', '+62 895-3288-52603', 'Aktif', '2026-07-29 05:33:47', '2026-07-29 08:42:19'),
(30, 'Triasih Oka Ayu Lestari', '11.03.15.702.00135', 'XI H', '20', 'Perempuan', 'Padamara, RT 5 RW 2', '0895396227500', 'Aktif', '2026-07-29 05:34:20', '2026-07-29 08:03:58'),
(31, 'Salsabila Dwi Risqia', '4368', 'XI D', '20', 'Perempuan', 'Kalitinggar, RT 03 RW 03', '085869057550', 'Aktif', '2026-07-29 05:34:52', '2026-07-29 13:07:59'),
(32, 'Saifulloh Hikmawan', '4366', 'XI D', '20', 'Laki-laki', 'Bojanegara, RT 03 RW 01', '082147286088', 'Aktif', '2026-07-29 05:35:24', '2026-07-29 12:35:31'),
(33, 'Rita Nurohmah', NULL, 'XI B', '20', 'Perempuan', 'Padamara, RT 04 RW 01', NULL, 'Aktif', '2026-07-29 05:35:56', '2026-07-29 07:57:38'),
(34, 'Rensi Okta Aditia', NULL, 'XI D', '20', 'Laki-laki', 'Padamara, RT 05 RW 01', NULL, 'Aktif', '2026-07-29 05:36:42', '2026-07-29 07:57:12'),
(35, 'Raihan Putra Setyawan', '4348', 'XI A', '20', 'Laki-laki', 'Karang Sentul, RT 06 RW 02', '089514017514', 'Aktif', '2026-07-29 05:37:14', '2026-07-29 08:11:57'),
(36, 'Raihan Aditya', '4347', 'XI E', '20', 'Laki-laki', 'Karang Jambe, RT 01 RW 01', '089513219641', 'Aktif', '2026-07-29 05:37:41', '2026-07-29 08:42:55'),
(37, 'Putri Adella Kasih', '4341', 'XI C', '20', 'Perempuan', 'Gemuruh, RT 01 RW 01', '0882006229403', 'Aktif', '2026-07-29 05:38:18', '2026-07-29 08:04:36'),
(38, 'Prianka Ashry Triana', '4340', 'XI B', '20', 'Perempuan', 'Karang Banjar, RT 17 07', '081392825358', 'Aktif', '2026-07-29 05:38:45', '2026-07-29 08:09:20'),
(39, 'Pambajeng Putri Fajrina', NULL, 'XI A', '20', 'Perempuan', 'Kebanggan, RT 02 RW 03', NULL, 'Aktif', '2026-07-29 05:39:27', '2026-07-29 07:54:52'),
(40, 'Oktafiola Inggrid Pawestri', NULL, 'XI B', '20', 'Perempuan', 'Gemuruh, RT 02 RW 08', NULL, 'Aktif', '2026-07-29 05:39:51', '2026-07-29 07:54:31'),
(41, 'Nur Faizah', '2223114531', 'XI A', '20', 'Perempuan', 'Brobot, RT 18 RW 05', '085600428651', 'Aktif', '2026-07-29 05:40:19', '2026-07-29 08:05:42'),
(42, 'Noor Fadilah Setiana', NULL, 'XI A', '20', 'Perempuan', 'Kebanggan, RT 03 RW 04', NULL, 'Aktif', '2026-07-29 05:40:57', '2026-07-29 07:53:38'),
(43, 'Nabighah Nailatul Hidayah', '4313', 'XI E', '20', 'Perempuan', 'Bojanegara, RT 11 RW 04', '0882003055587', 'Aktif', '2026-07-29 05:41:23', '2026-07-29 09:15:59'),
(44, 'Mutiara Rifka Az-Zahra', NULL, 'XI G', '20', 'Perempuan', 'Klapasawit, RT 01 RW 06', NULL, 'Aktif', '2026-07-29 05:41:59', '2026-07-29 07:52:15'),
(45, 'Meila Afriani', NULL, 'XI D', '20', 'Perempuan', 'Dawuhan, RT 03 RW 02', NULL, 'Aktif', '2026-07-29 05:42:27', '2026-07-29 07:51:46'),
(46, 'Inka Bintang Nur Aulia', NULL, 'XI D', '20', 'Perempuan', 'Bojanegara, RT 03 RW 01', NULL, 'Aktif', '2026-07-29 05:42:55', '2026-07-29 07:51:03'),
(47, 'Ida Nur Ngaina', '4268', 'XI F', '20', 'Perempuan', 'Bojanegara, RT 09 RW 01', '0883853140614', 'Aktif', '2026-07-29 05:43:27', '2026-07-29 08:09:55'),
(48, 'Ibnu Nur Aziz', '4267', 'XI G', '20', 'Laki-laki', 'Padamara, RT 05 RW 02', '087777496348', 'Aktif', '2026-07-29 05:43:50', '2026-07-29 08:16:27'),
(49, 'Hikmah Latief Maulani', '4264', 'XI G', '20', 'Perempuan', 'Karang Jambe, RT 04 RW 02', '081331495161', 'Aktif', '2026-07-29 05:44:31', '2026-07-29 08:01:38'),
(50, 'Hasbi Ezra Naqa zhorif', '4262', 'XI F', '20', 'Laki-laki', 'Purbayasa, RT 01 RW 02', '087718182699', 'Aktif', '2026-07-29 05:45:03', '2026-07-29 12:37:43'),
(51, 'Haldis Favian', NULL, 'XI C', '20', 'Laki-laki', 'Padamara, RT 02 RW 02', NULL, 'Aktif', '2026-07-29 05:45:27', '2026-07-29 07:48:47'),
(52, 'Frendy Emeraldi Kurniawan', NULL, 'XI G', '20', 'Laki-laki', 'Gemuruh, RT 01 RW 01', NULL, 'Aktif', '2026-07-29 05:45:53', '2026-07-29 07:48:23'),
(53, 'Fadil Hibban Rahmatulloh', '4234', 'XI B', '20', 'Laki-laki', 'Purbadana, Kecamatan Kembaran RT 01 RW 02', '081235443549', 'Aktif', '2026-07-29 05:46:17', '2026-07-29 08:10:37'),
(54, 'Erik Bara Pratama', '4231', 'XI E', '20', 'Laki-laki', 'Karang jambe, RT 04 RW 03', '0882008895070', 'Aktif', '2026-07-29 05:46:42', '2026-07-29 08:11:11'),
(55, 'Dwi Rahayu', NULL, 'XI F', '20', 'Perempuan', 'Kebanggan, RT 03 RW 01', NULL, 'Aktif', '2026-07-29 05:47:08', '2026-07-29 07:46:59'),
(56, 'Dhia Natanelia Lituhayu', '4220', 'XI B', '20', 'Perempuan', 'Sambeng Wetan, RT 06 RW 01', '088227870576', 'Aktif', '2026-07-29 05:47:32', '2026-07-29 08:08:29'),
(57, 'Dewi Ayuning Tias', '4217', 'XI D', '20', 'Perempuan', 'Jl.raya padamara, RT 05 RW 01', '085600521825', 'Aktif', '2026-07-29 05:47:55', '2026-07-29 12:34:05'),
(58, 'Devinta Aufiara', NULL, 'XI G', '20', 'Perempuan', 'Padamara, RT 5 RW 1', NULL, 'Aktif', '2026-07-29 05:48:19', '2026-07-29 07:45:37'),
(59, 'De Safira', '11.03.15.702.00112', 'XI D', '20', 'Perempuan', 'Ciberem, RT 02 RW 02', '082135775447', 'Aktif', '2026-07-29 05:48:42', '2026-07-29 08:16:56'),
(60, 'Da’iyah Nafisah Maribanur', '4209', 'XI B', '20', 'Perempuan', 'Jl Gerbang Bumi, Timbang RT 03 RW 04', '081904272944', 'Aktif', '2026-07-29 05:49:05', '2026-07-29 08:03:05'),
(61, 'Arifah Maulida', '4183', 'XI B', '20', 'Perempuan', 'Bojanegara, RT 11 RW 04', '082136819569', 'Aktif', '2026-07-29 05:49:30', '2026-07-29 12:36:06'),
(62, 'Aprilian Dwi Saputri', NULL, 'XI G', '20', 'Perempuan', 'Karang Jambe, RT 01 RW 02', NULL, 'Aktif', '2026-07-29 05:49:52', '2026-07-29 07:43:59'),
(63, 'Aira Radinda Anugrah', NULL, 'XI C', '20', 'Perempuan', 'Bojanegara, RT 03 RW 01', NULL, 'Aktif', '2026-07-29 05:50:16', '2026-07-29 07:43:10'),
(64, 'Affiani Rohmatun Nisa', NULL, 'XI C', '20', 'Perempuan', 'Karang Pule, RT 05 RW 02', NULL, 'Aktif', '2026-07-29 05:50:39', '2026-07-29 07:42:31');

-- --------------------------------------------------------

--
-- Table structure for table `arsip_dokumens`
--

CREATE TABLE `arsip_dokumens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `tahun` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `arsip_dokumens`
--

INSERT INTO `arsip_dokumens` (`id`, `nama_file`, `kategori`, `tahun`, `file`, `created_at`, `updated_at`) VALUES
(1, 'Data Anggota 2026', 'Data Anggota', '2026', 'Data_Anggota_2026.pdf', '2026-06-02 23:32:58', '2026-06-02 23:32:58'),
(2, 'Data Anggota 2026', 'Data Anggota', '2026', 'Data_Anggota_2026.pdf', '2026-06-02 23:44:55', '2026-06-02 23:44:55');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dokumens`
--

CREATE TABLE `dokumens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul_dokumen` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `retensi_sampai` date DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokumens`
--

INSERT INTO `dokumens` (`id`, `judul_dokumen`, `kategori`, `deskripsi`, `file`, `user_id`, `created_at`, `retensi_sampai`, `updated_at`) VALUES
(33, 'proposal hghjf', 'Proposal', NULL, 'arsip/upload/P6j7KRvYFJEgzhDIZT4EeJgyBbPruZuFxghdJ51Z.pdf', 3, '2026-07-13 01:23:54', '2031-07-13', '2026-07-13 01:23:54'),
(45, 'Data Anggota 2026', 'Data Anggota', 'Data anggota otomatis', 'arsip/anggota/Data_Anggota_2026.pdf', 3, '2026-07-29 08:57:39', '2031-07-29', '2026-07-29 13:08:01'),
(46, 'Data Kegiatan 2026', 'Data Kegiatan', 'Data kegiatan otomatis', 'arsip/data-kegiatan/Data_Kegiatan_2026.pdf', 3, '2026-07-29 09:10:04', '2031-07-29', '2026-07-29 09:10:04'),
(47, 'Riwayat Kesehatan 2026', 'Riwayat Kesehatan', 'Data riwayat kesehatan otomatis', 'arsip/kesehatan/Riwayat_Kesehatan_2026.pdf', 3, '2026-07-29 09:10:32', '2031-07-29', '2026-07-29 13:21:08'),
(49, 'Struktur Organisasi 2026', 'Struktur Organisasi', 'Dokumen struktur organisasi otomatis.', 'arsip/struktur/Struktur_Organisasi_2026.pdf', 3, '2026-07-29 09:31:22', '2031-07-29', '2026-07-29 11:04:54');

-- --------------------------------------------------------

--
-- Table structure for table `dokumentasi_kegiatans`
--

CREATE TABLE `dokumentasi_kegiatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kegiatan_id` bigint(20) UNSIGNED NOT NULL,
  `judul_dokumentasi` varchar(255) NOT NULL,
  `jenis_dokumentasi` enum('Foto Kegiatan','LPJ Kegiatan','Dokumentasi PDF') NOT NULL,
  `file` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_kegiatans`
--

CREATE TABLE `dokumen_kegiatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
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
-- Table structure for table `kegiatans`
--

CREATE TABLE `kegiatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kegiatan` varchar(255) NOT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `jenis_kegiatan` varchar(255) DEFAULT NULL,
  `status` enum('Akan Datang','Berlangsung','Selesai') NOT NULL DEFAULT 'Akan Datang',
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kegiatans`
--

INSERT INTO `kegiatans` (`id`, `nama_kegiatan`, `tanggal_kegiatan`, `lokasi`, `jenis_kegiatan`, `status`, `deskripsi`, `created_at`, `updated_at`) VALUES
(13, 'PPTA', '2026-08-08', 'Buper', NULL, 'Akan Datang', 'dvsgs', '2026-07-28 05:16:24', '2026-07-28 05:16:24');

-- --------------------------------------------------------

--
-- Table structure for table `kesehatans`
--

CREATE TABLE `kesehatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `anggota_id` bigint(20) UNSIGNED NOT NULL,
  `golongan_darah` varchar(255) DEFAULT NULL,
  `riwayat_penyakit` text DEFAULT NULL,
  `alergi` text DEFAULT NULL,
  `kondisi_khusus` text DEFAULT NULL,
  `status_kelayakan` enum('Layak','Perlu Perhatian','Tidak Disarankan') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kesehatans`
--

INSERT INTO `kesehatans` (`id`, `anggota_id`, `golongan_darah`, `riwayat_penyakit`, `alergi`, `kondisi_khusus`, `status_kelayakan`, `created_at`, `updated_at`) VALUES
(23, 30, NULL, 'Asma', NULL, NULL, 'Perlu Perhatian', '2026-07-29 08:22:16', '2026-07-29 08:22:16'),
(24, 41, NULL, 'Asam Lambung', NULL, NULL, 'Perlu Perhatian', '2026-07-29 08:23:05', '2026-07-29 08:23:05'),
(25, 64, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:23:57', '2026-07-29 08:23:57'),
(26, 63, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:24:13', '2026-07-29 08:24:13'),
(27, 62, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:24:36', '2026-07-29 08:24:36'),
(28, 61, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:24:52', '2026-07-29 08:24:52'),
(29, 60, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:25:04', '2026-07-29 08:25:04'),
(30, 59, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:25:16', '2026-07-29 08:25:16'),
(31, 58, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:32:53', '2026-07-29 08:32:53'),
(32, 57, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:35:13', '2026-07-29 08:35:13'),
(33, 56, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:35:24', '2026-07-29 08:35:24'),
(34, 55, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:35:36', '2026-07-29 08:35:36'),
(35, 54, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:35:47', '2026-07-29 08:35:47'),
(36, 53, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:35:58', '2026-07-29 08:35:58'),
(37, 52, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:36:08', '2026-07-29 08:36:08'),
(38, 51, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:36:19', '2026-07-29 08:36:19'),
(39, 50, NULL, NULL, 'Alergi Dingin', NULL, 'Perlu Perhatian', '2026-07-29 08:36:30', '2026-07-29 13:21:05'),
(40, 49, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:36:41', '2026-07-29 08:36:41'),
(41, 48, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:36:51', '2026-07-29 08:36:51'),
(42, 47, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:37:03', '2026-07-29 08:37:03'),
(43, 46, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:37:16', '2026-07-29 08:37:16'),
(44, 45, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:37:26', '2026-07-29 08:37:26'),
(45, 44, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:37:37', '2026-07-29 08:37:37'),
(46, 43, NULL, 'Asam Lambung', NULL, NULL, 'Perlu Perhatian', '2026-07-29 08:37:48', '2026-07-29 09:18:06'),
(47, 42, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:37:59', '2026-07-29 08:37:59'),
(48, 40, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:38:11', '2026-07-29 08:38:11'),
(49, 39, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:38:22', '2026-07-29 08:38:22'),
(50, 38, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:38:34', '2026-07-29 08:38:34'),
(51, 37, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:38:45', '2026-07-29 08:38:45'),
(52, 36, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:38:56', '2026-07-29 08:38:56'),
(53, 35, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:39:07', '2026-07-29 08:39:07'),
(54, 34, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:39:18', '2026-07-29 08:39:18'),
(55, 33, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:39:29', '2026-07-29 08:39:29'),
(56, 32, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:39:43', '2026-07-29 08:39:43'),
(57, 31, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:39:54', '2026-07-29 08:39:54'),
(58, 29, NULL, NULL, NULL, NULL, 'Layak', '2026-07-29 08:40:05', '2026-07-29 08:40:05');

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
(4, '2026_04_24_052805_add_role_to_users_table', 2),
(5, '2026_04_24_073022_create_anggotas_table', 1),
(8, '2026_04_24_083800_create_dokumens_table', 3),
(10, '2026_05_26_035459_create_kegiatans_table', 4),
(14, '2026_04_24_080833_create_kesehatans_table', 5),
(15, '2026_05_26_051557_add_anggota_id_to_kesehatans_table', 5),
(16, '2026_05_26_051946_create_kesehatans_table', 1),
(17, '2026_05_26_054142_create_peserta_kegiatans_table', 6),
(18, '2026_06_02_040146_add_jenis_kegiatan_to_kegiatans_table', 7),
(19, '2026_06_02_043244_create_dokumentasi_kegiatans_table', 8),
(20, '2026_06_02_050205_create_absensi_kegiatans_table', 9),
(21, '2026_06_02_053720_create_absensis_table', 10),
(22, '2026_04_24_080637_create_struktur_organisasis_table', 11),
(23, '2026_06_03_043059_create_arsip_dokumens_table', 12),
(24, '2026_06_08_053217_create_dokumen_kegiatans_table', 13),
(25, '2026_07_02_152603_add_angkatan_to_anggotas_table', 14),
(26, '2026_07_23_034148_add_retensi_sampai_to_dokumens_table', 14),
(27, '2026_07_23_044436_fill_retensi_sampai_on_existing_dokumens', 15);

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
-- Table structure for table `peserta_kegiatans`
--

CREATE TABLE `peserta_kegiatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kegiatan_id` bigint(20) UNSIGNED NOT NULL,
  `anggota_id` bigint(20) UNSIGNED NOT NULL,
  `status_kelayakan` enum('Layak','Perlu Perhatian','Tidak Disarankan') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
('Bwikl4BgnnQiNx9DoC0dT1kn3cImT1DwiEdPVoh6', NULL, '185.214.196.68', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV1kxMnAxODZoZnR3RkI0UkFZQVJLWEpQZWlwUjZucXlCc0poRkZWRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785329648),
('Cv7ldwo2t1DLB4FKsnHsRPk9UqkbcdEP5Fe4VPmn', NULL, '17.246.19.87', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15 (Applebot/0.1; +http://www.apple.com/go/applebot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMm51SVowcTMyRnRPdk5aOFJ4YnM1NW92aHZFVThKeUJzaXpWYkptYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZSI7czo1OiJyb3V0ZSI7czoyNzoiZ2VuZXJhdGVkOjpidTZ6cTJldEplQkxNQUd5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785325021),
('egGQPnPUYXYfKVGYrlTlImmdqWkLo0QmYjxJagvv', NULL, '8.211.49.86', 'Go-http-client/1.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicDBXNTdQVHppd2J5d2VWOHpqVTltVDV5akRTYTA0TnF2MmZKcFAwciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZSI7czo1OiJyb3V0ZSI7czoyNzoiZ2VuZXJhdGVkOjpidTZ6cTJldEplQkxNQUd5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785330265),
('fzruaaux90d4OO7Juu2STxzDvTvijt3yh4558cCS', NULL, '186.108.198.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2dMOFRMWmtDZHJBTFR1U01BSDJsZVFSUThIMnpYYlhzaWUxNWRBdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785321694),
('gj17FAnKfz4Gf22aT4JSGPXmNZuOMkxQDjjYMZGX', 3, '160.19.86.111', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRUlPVkNwSkFRU1VWUjJVeW5rbHVmTFFsR1JwcmtCdDVzb3pPUDRqMyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9kb2t1bWVuIjtzOjU6InJvdXRlIjtzOjEzOiJkb2t1bWVuLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1785331334),
('JSUpLAgk7mmJQWn0e9OArWOWVhFE519SOPImcJ0C', NULL, '205.169.39.124', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/79.0.3945.79 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicGQ3WFBwNklwWlVrcTd5R3hDbkpTUjZoSERwNHJUTXNETkw1RzkyMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785321914),
('lmCoG6OE6MlyXgCkEdcE4gnoH9ABgBKIiJosszRA', NULL, '17.241.75.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15 (Applebot/0.1; +http://www.apple.com/go/applebot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMmx5VzJNOUhCWFl2aG9adE1HUWQyQzJwU01tTllPV09xY3N4OFVuQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vd3d3LnNvZWdhcmRhbGFuamFyLnNpdGUiO3M6NToicm91dGUiO3M6Mjc6ImdlbmVyYXRlZDo6YnU2enEyZXRKZUJMTUFHeSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785328201),
('nzTlxTvkLYhQ2n2wISAcECVFh820K4PtrV2tOTQE', NULL, '2600:1900:0:4001::601', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/120.0.6099.119 Version/17.2 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTVRoZzFBeHNyelJLU3pOZ0ZHb1VObWFvZE5qV25SZ0p1Y1NVNkZYeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785335794),
('pWYzFUNqtuwUPsIqb5OklUhCaXQKsSosUW9yLzgk', NULL, '17.246.19.87', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15 (Applebot/0.1; +http://www.apple.com/go/applebot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXJFR1J3YUdHSUtqNzNxckJ2enVKMXNvYmhUcm9ZUU5rZ2ppQzBNaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785325021),
('RsLatsmVBbcb3HpUNGGOkhNzwWOXvcvYFTWJrtQE', NULL, '185.214.196.68', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGVPNGFocjFCek0zeFlQMEN3TTFsZThlRUZnZENPQ0JGdGIyV3pRRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785329648),
('UN3kzsHc5nVcDOmfqTGEYp3UqDquWmetc47p1sOy', NULL, '149.22.80.135', 'Mozilla/5.0 (compatible; MSIE 10.0; Windows NT 6.1; Trident/6.0)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQWpsRmNqQzRtN3dXaW8yRHBYWnZ1cXJYWVRGY0ZwWUtHNWhpZDhXMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZSI7czo1OiJyb3V0ZSI7czoyNzoiZ2VuZXJhdGVkOjpidTZ6cTJldEplQkxNQUd5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785325032),
('VE2rF5JOwx2dmCy1v557Fqprcd2HFM1CMaqk9uDq', NULL, '17.241.75.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15 (Applebot/0.1; +http://www.apple.com/go/applebot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidzd1WFQyRlhsMzhwbmUyTWVPMmUyNHEzTjhjaXB5cEpZeENEbEhVOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vd3d3LnNvZWdhcmRhbGFuamFyLnNpdGUvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785328201),
('wMLgqM9xEfeZB9HENgob9K4KXFFbCDHMVe8lRqOC', NULL, '149.22.80.135', 'Mozilla/5.0 (compatible; MSIE 10.0; Windows NT 6.1; Trident/6.0)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWpKQm1OSnFXY2x6MlBLQUFMM2h4MmcwZnNlUnVRbGhBUW5rUHJvTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785325033),
('WnxeQfhA1FzTD0S6DB1F4POFgAd8eXwReh92f5Ws', NULL, '149.57.180.20', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOE90YmV6bVdXWlEwNzNHM21PanpYczAwbllMWlQ4QlpyUHJ4MVkycyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785337335),
('yp5moBdpKjftOwo4qjGvkbYqXBOJhMrCuRV9nLzy', NULL, '8.211.49.86', 'Go-http-client/1.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjROa3dPUHRPYnVoeDBnN2RrUUY2WkFaWEtGWUdyUGZnbzBrWWJVRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785330267),
('yVd6ICuTyDqMGddMOfeKDLijqm6LrFwmXujDD4eu', NULL, '2a02:6ea0:c318:2::e00a', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidGk1eE1ZRnl1aDV1c21ZVHk3ODlwOFBLNGR3U3kxSzl3ckFuY2ZhdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785329423),
('ZdWkOfKFTiJs9ZU7m48G9R2WEydZb0GDYmWyXH3F', NULL, '205.169.39.124', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/83.0.4103.61 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibWlEcnJWRU1PNTV3R3d1S0JURk9tOGliTXZGTXRpWGVQZUZqUzZqSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785321909),
('ZF1fk4WvUE03NshlRNlyGFw1cFr7AVtsmw8ZYiq5', NULL, '45.39.223.79', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEdsWkdYTzFqMFRUcGNneUlWaTBkUDNyeTE3WjZFa2c3Y2VNc21lWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vc29lZ2FyZGFsYW5qYXIuc2l0ZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785327026);

-- --------------------------------------------------------

--
-- Table structure for table `struktur_organisasis`
--

CREATE TABLE `struktur_organisasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `anggota_id` bigint(20) UNSIGNED NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `periode` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `struktur_organisasis`
--

INSERT INTO `struktur_organisasis` (`id`, `anggota_id`, `jabatan`, `periode`, `created_at`, `updated_at`) VALUES
(35, 35, 'Pradana Putra', '2026/2027', '2026-07-29 09:28:31', '2026-07-29 09:28:31'),
(36, 59, 'Pradana Putri', '2026/2027', '2026-07-29 09:28:59', '2026-07-29 09:28:59'),
(37, 42, 'Jurdat Putra', '2026/2027', '2026-07-29 09:29:30', '2026-07-29 09:29:30'),
(38, 56, 'Jurdat Putri', '2026/2027', '2026-07-29 09:29:52', '2026-07-29 09:29:52'),
(39, 48, 'Kerani Putra', '2026/2027', '2026-07-29 09:30:17', '2026-07-29 09:30:17'),
(40, 29, 'Kerani Putri', '2026/2027', '2026-07-29 09:30:36', '2026-07-29 09:30:36'),
(41, 51, 'Juang Putra', '2026/2027', '2026-07-29 09:31:20', '2026-07-29 09:31:20'),
(42, 41, 'Juang Putri', '2026/2027', '2026-07-29 09:31:46', '2026-07-29 09:31:46'),
(43, 50, 'Evabang', '2026/2027', '2026-07-29 09:42:44', '2026-07-29 09:42:44'),
(44, 52, 'Evabang', '2026/2027', '2026-07-29 09:43:06', '2026-07-29 09:43:06'),
(47, 43, 'Evabang', '2026/2027', '2026-07-29 09:50:47', '2026-07-29 09:50:47'),
(48, 33, 'Evabang', '2026/2027', '2026-07-29 09:51:18', '2026-07-29 09:51:18'),
(49, 39, 'Tekpram', '2026/2027', '2026-07-29 09:54:28', '2026-07-29 09:54:28'),
(50, 30, 'Tekpram', '2026/2027', '2026-07-29 09:54:56', '2026-07-29 09:54:56'),
(51, 60, 'Tekpram', '2026/2027', '2026-07-29 09:55:12', '2026-07-29 09:55:12'),
(52, 32, 'Tekpram', '2026/2027', '2026-07-29 09:55:32', '2026-07-29 09:55:32'),
(53, 38, 'Tekpram', '2026/2027', '2026-07-29 09:55:49', '2026-07-29 09:55:49'),
(54, 47, 'Tekpram', '2026/2027', '2026-07-29 09:56:06', '2026-07-29 09:56:06'),
(55, 54, 'Perkap', '2026/2027', '2026-07-29 09:56:28', '2026-07-29 09:56:28'),
(56, 53, 'Perkap', '2026/2027', '2026-07-29 09:56:53', '2026-07-29 09:56:53'),
(57, 45, 'Perkap', '2026/2027', '2026-07-29 09:58:22', '2026-07-29 09:58:22'),
(58, 49, 'Perkap', '2026/2027', '2026-07-29 09:58:43', '2026-07-29 09:58:43'),
(59, 62, 'Perkap', '2026/2027', '2026-07-29 09:59:01', '2026-07-29 09:59:01'),
(60, 31, 'Perkap', '2026/2027', '2026-07-29 10:00:24', '2026-07-29 10:00:24'),
(61, 37, 'Humas', '2026/2027', '2026-07-29 10:00:46', '2026-07-29 10:00:46'),
(62, 40, 'Humas', '2026/2027', '2026-07-29 10:01:04', '2026-07-29 10:01:04'),
(63, 44, 'Humas', '2026/2027', '2026-07-29 10:01:25', '2026-07-29 10:01:25'),
(64, 34, 'Humas', '2026/2027', '2026-07-29 10:01:50', '2026-07-29 10:01:50'),
(65, 61, 'Humas', '2026/2027', '2026-07-29 10:02:08', '2026-07-29 10:02:08'),
(66, 57, 'Giat', '2026/2027', '2026-07-29 10:02:28', '2026-07-29 10:02:28'),
(67, 46, 'Giat', '2026/2027', '2026-07-29 10:02:44', '2026-07-29 10:02:44'),
(68, 64, 'Giat', '2026/2027', '2026-07-29 10:03:03', '2026-07-29 10:03:03'),
(69, 36, 'Giat', '2026/2027', '2026-07-29 10:03:21', '2026-07-29 10:03:21'),
(70, 55, 'Giat', '2026/2027', '2026-07-29 10:03:37', '2026-07-29 10:03:37'),
(71, 58, 'Giat', '2026/2027', '2026-07-29 10:03:55', '2026-07-29 10:03:55'),
(72, 63, 'Perkap', '2026/2027', '2026-07-29 10:04:23', '2026-07-29 10:04:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'pradana',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `roles` varchar(255) NOT NULL DEFAULT 'pembina',
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `roles`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Pembina', 'pembina@gmail.com', 'Pembina', NULL, 'pembina', '$2y$12$zXDQ1Enqdh2vf7POhYDblewyZkz/.RBsrIzEvhMMdU.O5jJC9FctK', NULL, '2026-04-23 22:41:09', '2026-07-29 01:00:01'),
(2, 'Pelatih', 'pelatih@gmail.com', 'Pelatih', NULL, 'pelatih', '$2y$12$vXqNNLZ7LvLufExu3NJJjOLvM3FDc25iSChWwfKjM6MyxAghQ7aD2', NULL, '2026-04-23 22:41:18', '2026-07-29 05:20:16'),
(3, 'Pradana', 'pradana@gmail.com', 'Pradana', NULL, 'pradana', '$2y$12$VEYawc7p6ZyQGExURO.2gOlKSzfOH58ZtMcjvjeVThxlqUi7zxd8W', NULL, '2026-04-23 22:41:28', '2026-04-23 22:41:28'),
(7, 'Kerani', 'kerani@gmail.com', 'Kerani', NULL, 'pembina', '$2y$12$EkNcyGFopUyCegBA73ypSudMt9wJsfyR5ph/wwTKGTNyopyiNrYKe', NULL, '2026-07-02 07:21:11', '2026-07-29 05:19:51'),
(11, 'Pengurus', 'pengurus@gmail.com', 'Pengurus', NULL, 'pembina', '$2y$12$4eAc2i7N/8kboq2WiglaeuCCaAOhm76YHC8l1wXtFJnvoaGSBro.u', NULL, '2026-07-29 05:21:14', '2026-07-29 05:21:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensis`
--
ALTER TABLE `absensis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absensis_kegiatan_id_foreign` (`kegiatan_id`),
  ADD KEY `absensis_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `absensi_kegiatans`
--
ALTER TABLE `absensi_kegiatans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absensi_kegiatans_kegiatan_id_foreign` (`kegiatan_id`),
  ADD KEY `absensi_kegiatans_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `anggotas`
--
ALTER TABLE `anggotas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `arsip_dokumens`
--
ALTER TABLE `arsip_dokumens`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `dokumens`
--
ALTER TABLE `dokumens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokumens_user_id_foreign` (`user_id`);

--
-- Indexes for table `dokumentasi_kegiatans`
--
ALTER TABLE `dokumentasi_kegiatans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokumentasi_kegiatans_kegiatan_id_foreign` (`kegiatan_id`);

--
-- Indexes for table `dokumen_kegiatans`
--
ALTER TABLE `dokumen_kegiatans`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `kegiatans`
--
ALTER TABLE `kegiatans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kesehatans`
--
ALTER TABLE `kesehatans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kesehatans_anggota_id_foreign` (`anggota_id`);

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
-- Indexes for table `peserta_kegiatans`
--
ALTER TABLE `peserta_kegiatans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peserta_kegiatans_kegiatan_id_foreign` (`kegiatan_id`),
  ADD KEY `peserta_kegiatans_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `struktur_organisasis`
--
ALTER TABLE `struktur_organisasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `struktur_organisasis_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensis`
--
ALTER TABLE `absensis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `absensi_kegiatans`
--
ALTER TABLE `absensi_kegiatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `anggotas`
--
ALTER TABLE `anggotas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `arsip_dokumens`
--
ALTER TABLE `arsip_dokumens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dokumens`
--
ALTER TABLE `dokumens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `dokumentasi_kegiatans`
--
ALTER TABLE `dokumentasi_kegiatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `dokumen_kegiatans`
--
ALTER TABLE `dokumen_kegiatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kegiatans`
--
ALTER TABLE `kegiatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `kesehatans`
--
ALTER TABLE `kesehatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `peserta_kegiatans`
--
ALTER TABLE `peserta_kegiatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `struktur_organisasis`
--
ALTER TABLE `struktur_organisasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensis`
--
ALTER TABLE `absensis`
  ADD CONSTRAINT `absensis_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensis_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `absensi_kegiatans`
--
ALTER TABLE `absensi_kegiatans`
  ADD CONSTRAINT `absensi_kegiatans_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensi_kegiatans_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dokumens`
--
ALTER TABLE `dokumens`
  ADD CONSTRAINT `dokumens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dokumentasi_kegiatans`
--
ALTER TABLE `dokumentasi_kegiatans`
  ADD CONSTRAINT `dokumentasi_kegiatans_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kesehatans`
--
ALTER TABLE `kesehatans`
  ADD CONSTRAINT `kesehatans_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `peserta_kegiatans`
--
ALTER TABLE `peserta_kegiatans`
  ADD CONSTRAINT `peserta_kegiatans_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peserta_kegiatans_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `struktur_organisasis`
--
ALTER TABLE `struktur_organisasis`
  ADD CONSTRAINT `struktur_organisasis_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
