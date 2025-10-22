-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 21, 2025 at 07:54 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `monitoring_ugha`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_kegiatan`
--

CREATE TABLE `absensi_kegiatan` (
  `id_absensi` int NOT NULL,
  `id_kegiatan` int DEFAULT NULL,
  `id_anggota` int DEFAULT NULL,
  `status_hadir` enum('Hadir','Tidak Hadir','Izin') DEFAULT 'Tidak Hadir',
  `waktu_absen` datetime DEFAULT CURRENT_TIMESTAMP,
  `keterangan` text,
  `created_at` date NOT NULL,
  `created_by` date NOT NULL,
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `absensi_kegiatan`
--

INSERT INTO `absensi_kegiatan` (`id_absensi`, `id_kegiatan`, `id_anggota`, `status_hadir`, `waktu_absen`, `keterangan`, `created_at`, `created_by`, `updated_at`) VALUES
(2, 1, 17, 'Hadir', '2025-10-20 08:56:15', 'wert', '2025-10-20', '0000-00-00', '0000-00-00'),
(3, 2, 17, 'Hadir', '2025-10-20 09:03:11', 'acaranya keren banget ', '2025-10-20', '0000-00-00', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_panggilan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `angkatan` year DEFAULT NULL,
  `id_program_studi` int DEFAULT NULL,
  `id_fakultas` int DEFAULT NULL,
  `id_universitas` int DEFAULT NULL,
  `id_komisariat` int DEFAULT NULL,
  `id_cabang` int DEFAULT NULL,
  `status_keanggotaan` enum('Anggota-Biasa','Anggota-Luar-Biasa','Masa-Perkenalan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Anggota-Biasa',
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama_lengkap`, `nama_panggilan`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telepon`, `email`, `foto`, `nik`, `angkatan`, `id_program_studi`, `id_fakultas`, `id_universitas`, `id_komisariat`, `id_cabang`, `status_keanggotaan`, `keterangan`, `created_at`, `updated_at`, `created_by`) VALUES
(1, 'Maria Sihombing', 'Maria', 'P', 'Pematangsiantar', '2002-05-18', 'Jl. Dr. Mansyur No. 11, Medan', '081234567890', 'maria.sihombing@example.com', '1760670606_42c160ec4106533ae3c4.jpg', '4321457687900989', '2021', 6, 11, 5, 5, 1, 'Anggota-Biasa', 'Menjadikan mu rumah bukan berrarti kau adalah tempat pulangku , hanya saja ketika aku ingin berteduh kau bisa jadi pilihanku untuk pulang satu satunya.', '2025-10-07 21:47:09', '2025-10-19 23:32:45', NULL),
(2, 'Huminsa R Nainggolan', 'Huminsa', 'L', 'Sipali-pali', '2000-01-21', 'Jalan Setia Budi No. 479 F, Tanjung Sari, Medan Selayang, Medan; Jalan Mataram No. 21, Petisah Hulu, Medan Baru, Medan', '082185458201', 'huminsa@example.com', '1760670617_8e71f38f309195686464.jpg', '190840025', '2019', 16, 15, 5, 5, 1, 'Anggota-Biasa', '', '2025-10-08 02:58:26', '2025-10-19 23:40:52', NULL),
(3, 'Ruth Hutapea', 'Ruth', 'P', 'Pematangsiantar', '2005-01-21', 'JL.Sipituhuta', '082185458201', 'ruth@example.com', '1760670626_9cfa9bf0a3d948e28b80.jpg', '2321002102', '2023', 9, 12, 5, 5, 1, 'Anggota-Biasa', '', '2025-10-08 03:18:15', '2025-10-19 23:36:22', NULL),
(17, 'Jonathan Sihombing', 'Jon', 'L', 'Medan', '2001-06-12', 'Jl. Setia Budi No. 45 Medan', '081234567890', 'jonathan.sihombing@example.com', '1760670638_2ced15cc3b24e0c040f2.png', '1201234567890123', '2020', 11, 13, 5, 5, 1, 'Anggota-Biasa', 'Aktif di bidang kaderisasi', '2025-10-14 01:02:56', '2025-10-19 23:36:34', NULL),
(18, 'Maria Tambunan', 'Ria', 'P', 'Balige', '2002-02-05', 'Jl. Mawar No. 12 Balige', '082134567891', 'maria.tambunan@example.com', '1760495044_ac2f523667b60331cf5d.jpg', '1201234567890456', '2021', 10, 12, 5, 5, 1, 'Anggota-Biasa', 'Sekretaris Komisariat', '2025-10-14 01:02:56', '2025-10-19 23:36:46', NULL),
(19, 'Andreas Gultom', 'Andre', 'L', 'Siantar', '2000-10-14', 'Jl. Diponegoro No. 88 Siantar', '085298765432', 'andreas.gultom@example.com', '1760670650_b926d7c8e8950bbc142f.jpg', '1201234567890789', '2019', 6, 11, 5, 5, 1, 'Anggota-Biasa', 'Koordinator bidang diakonia', '2025-10-14 01:02:56', '2025-10-19 23:36:57', NULL),
(20, 'Tiara Br Ginting', 'Tiara', 'P', 'Kabanjahe', '2003-03-21', 'Jl. Melati No. 9 Kabanjahe', '081298765321', 'tiara.ginting@example.com', '1760670663_2d6dea7b6e8e14703d6d.jpg', '1201234567890112', '2022', 10, 12, 5, 5, 1, 'Masa-Perkenalan', 'Anggota aktif komisariat', '2025-10-14 01:02:56', '2025-10-19 23:37:12', NULL),
(21, 'Samuel Pardede', 'Sam', 'L', 'Tarutung', '1999-09-30', 'Jl. Kenanga No. 7 Tarutung', '082178654321', 'samuel.pardede@example.com', '1760670673_f1065cb70033a4f9b267.jpg', '1201234567890333', '2018', 11, 13, 5, 5, 1, 'Anggota-Biasa', 'Koordinator bidang internal', '2025-10-14 01:02:56', '2025-10-19 23:37:21', NULL),
(22, 'Debora Simanjuntak', 'Debby', 'P', 'Medan', '2002-07-15', 'Jl. Sisingamangaraja No. 23 Medan', '081234567811', 'debora.simanjuntak@example.com', '1760670684_dac8c140e7ae77f69f28.jpg', '1201234567891111', '2021', 12, 13, 5, 5, 1, 'Anggota-Biasa', 'Anggota aktif bidang litbang', '2025-10-14 01:04:25', '2025-10-19 23:37:31', NULL),
(23, 'Ricky Manullang', 'Ricky', 'L', 'Siantar', '2000-11-22', 'Jl. Perintis No. 8 Siantar', '081234567812', 'ricky.manullang@example.com', '1760670707_24e08c5722959ecc3a69.png', '1201234567891112', '2019', 11, 13, 5, 5, 1, 'Anggota-Biasa', 'Koordinator bidang sosial politik', '2025-10-14 01:04:25', '2025-10-19 23:37:41', NULL),
(24, 'Melisa Sitompul', 'Meli', 'P', 'Balige', '2001-01-25', 'Jl. Dahlia No. 10 Balige', '081234567813', 'melisa.sitompul@example.com', 'foto8.jpg', '1201234567891113', '2020', 13, 14, 5, 5, 1, 'Anggota-Biasa', 'Sekretaris Bidang Eksternal', '2025-10-14 01:04:25', '2025-10-19 23:37:54', NULL),
(25, 'Ferdinan Sitorus', 'Nando', 'L', 'Tarutung', '1999-09-10', 'Jl. Merdeka No. 5 Tarutung', '081234567814', 'ferdinan.sitorus@example.com', 'foto9.jpg', '1201234567891114', '2018', 12, 13, 5, 5, 1, 'Anggota-Biasa', 'Ketua bidang komunikasi', '2025-10-14 01:04:25', '2025-10-19 23:38:06', NULL),
(26, 'Nadia Lumbantobing', 'Nadia', 'P', 'Medan', '2003-03-03', 'Jl. Gatot Subroto No. 88 Medan', '081234567815', 'nadia.lumbantobing@example.com', 'foto10.jpg', '1201234567891115', '2022', 13, 14, 5, 5, 1, 'Anggota-Biasa', 'Anggota panitia pelatihan', '2025-10-14 01:04:25', '2025-10-19 23:38:18', NULL),
(27, 'Budi Simbolon', 'Budi', 'L', 'Pematang Siantar', '2001-05-18', 'Jl. Krakatau No. 11 Siantar', '081234567816', 'budi.simbolon@example.com', 'foto11.jpg', '1201234567891116', '2020', 14, 14, 5, 5, 1, 'Anggota-Biasa', 'Bendahara komisariat', '2025-10-14 01:04:25', '2025-10-19 23:38:31', NULL),
(28, 'Clara Sihite', 'Clara', 'P', 'Balige', '2002-09-02', 'Jl. Flamboyan No. 3 Balige', '081234567817', 'clara.sihite@example.com', 'foto12.jpg', '1201234567891117', '2021', 14, 14, 5, 5, 1, 'Anggota-Biasa', 'Anggota aktif bidang diakonia', '2025-10-14 01:04:25', '2025-10-19 23:38:44', NULL),
(29, 'Daniel Manurung', 'Dani', 'L', 'Tarutung', '1998-08-27', 'Jl. Kartini No. 17 Tarutung', '081234567818', 'daniel.manurung@example.com', 'foto13.jpg', '1201234567891118', '2017', 13, 14, 5, 5, 1, 'Anggota-Luar-Biasa', 'Alumni aktif kegiatan kaderisasi', '2025-10-14 01:04:25', '2025-10-19 23:39:02', NULL),
(30, 'Ruth Silalahi', 'Ruth', 'P', 'Medan', '2000-12-12', 'Jl. Setia Budi No. 32 Medan', '081234567819', 'ruth.silalahi@example.com', 'foto14.jpg', '1201234567891119', '2019', 15, 14, 5, 5, 1, 'Anggota-Biasa', 'Staf bidang internal', '2025-10-14 01:04:25', '2025-10-19 23:39:13', NULL),
(31, 'David Pardosi', 'Dave', 'L', 'Siantar', '2002-04-08', 'Jl. Cempaka No. 44 Siantar', '081234567820', 'david.pardosi@example.com', 'foto15.jpg', '1201234567891120', '2021', 13, 14, 5, 5, 1, 'Anggota-Biasa', 'Anggota aktif', '2025-10-14 01:04:25', '2025-10-19 23:39:25', NULL),
(32, 'Monica Hutapea', 'Monic', 'P', 'Balige', '2001-11-11', 'Jl. Jamin Ginting No. 5 Balige', '081234567821', 'monica.hutapea@example.com', 'foto16.jpg', '1201234567891121', '2020', 17, 15, 5, 5, 1, 'Anggota-Biasa', 'Panitia kegiatan Natal', '2025-10-14 01:04:25', '2025-10-19 23:39:36', NULL),
(33, 'Steven Lumbangaol', 'Steve', 'L', 'Tarutung', '1999-01-05', 'Jl. Mawar No. 10 Tarutung', '081234567822', 'steven.lumbangaol@example.com', 'foto17.jpg', '1201234567891122', '2018', 16, 15, 5, 5, 1, 'Anggota-Biasa', 'Koordinator bidang eksternal', '2025-10-14 01:04:25', '2025-10-19 23:39:47', NULL),
(34, 'Fransiska Nababan', 'Siska', 'P', 'Medan', '2003-06-30', 'Jl. Karya No. 20 Medan', '081234567823', 'fransiska.nababan@example.com', 'foto18.jpg', '1201234567891123', '2022', 17, 15, 5, 5, 1, 'Anggota-Biasa', 'Anggota panitia seminar', '2025-10-14 01:04:25', '2025-10-19 23:39:58', NULL),
(36, 'Ruth Hutapea', 'Ruth', 'P', 'Pematangsiantar', '2004-11-21', 'JL.Sipituhuta', '082185458201', 'teknikinformatika16unika@gmail.com', '1760430768_46ceb96e3de502a6e033.jpg', '3232424321435454', '2022', 18, 16, 5, 5, 1, 'Anggota-Biasa', 'ttt', '2025-10-13 18:32:48', '2025-10-19 23:40:08', NULL),
(40, 'Friska Laguna', 'Una', 'P', 'Donghua', '2007-10-02', 'St. Xientien-Xieneleven no.908.', '082161466176', 'friska@example.com', '1760519479_3b48078a786b48994b2e.jpg', '2325450080240405', '2025', 18, 16, 5, 5, 1, 'Anggota-Biasa', 'semangat', '2025-10-15 02:11:19', '2025-10-19 23:40:17', NULL);

--
-- Triggers `anggota`
--
DELIMITER $$
CREATE TRIGGER `after_anggota_insert` AFTER INSERT ON `anggota` FOR EACH ROW BEGIN
    INSERT INTO tb_user (username, password, level, id_anggota, id_komisariat)
    VALUES (NEW.nik, MD5(NEW.nik), 'anggota', NEW.id_anggota, NEW.id_komisariat);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `cabang`
--

CREATE TABLE `cabang` (
  `id_cabang` int NOT NULL,
  `nama_cabang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cabang`
--

INSERT INTO `cabang` (`id_cabang`, `nama_cabang`, `alamat`, `keterangan`, `created_at`) VALUES
(1, 'GMKI Cabang Medan', 'Jl. Iskandar Muda No. 123, Medan', 'Cabang aktif yang membawahi berbagai komisariat universitas di Medan', '2025-10-08 04:23:09');

-- --------------------------------------------------------

--
-- Table structure for table `fakultas`
--

CREATE TABLE `fakultas` (
  `id_fakultas` int NOT NULL,
  `id_universitas` int NOT NULL,
  `nama_fakultas` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `singkatan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fakultas`
--

INSERT INTO `fakultas` (`id_fakultas`, `id_universitas`, `nama_fakultas`, `singkatan`, `created_at`) VALUES
(11, 5, 'FAKULTAS PERTANIAN', 'FP', '2025-10-07 23:54:01'),
(12, 5, 'FAKULTAS TEKNIK', 'FT', '2025-10-07 23:54:22'),
(13, 5, 'FAKULTAS EKONOMI DAN BISNIS', 'FEB', '2025-10-07 23:54:48'),
(14, 5, 'FAKULTAS ILMU BUDAYA', 'FIB', '2025-10-07 23:55:20'),
(15, 5, 'FAKULTAS ILMU KOMPUTER', 'FIKOM', '2025-10-19 21:54:01'),
(16, 5, 'FAKULTAS HUKUM', 'FH', '2025-10-19 21:54:29');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id_jabatan` int NOT NULL,
  `nama_jabatan` varchar(100) NOT NULL,
  `tingkatan` enum('Pusat','Cabang','Komisariat') DEFAULT 'Komisariat',
  `kategori` enum('Struktural','Panitia','Lainnya') DEFAULT 'Struktural',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `level` int DEFAULT '1',
  `parent_id` int DEFAULT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id_jabatan`, `nama_jabatan`, `tingkatan`, `kategori`, `created_at`, `updated_at`, `deleted_at`, `level`, `parent_id`, `keterangan`) VALUES
(1, 'Ketua', 'Komisariat', 'Struktural', '2025-10-09 04:04:37', '2025-10-09 04:04:37', NULL, 1, NULL, 'Siap Ketua'),
(2, 'Sekretaris', 'Komisariat', 'Struktural', '2025-10-09 07:00:21', '2025-10-09 07:00:40', NULL, 2, 1, 'sekretaris'),
(4, 'Bendahara', 'Komisariat', 'Struktural', '2025-10-09 07:05:52', '2025-10-09 07:06:23', NULL, 3, 1, 'Kebijakan Suksesi'),
(5, 'Wakil Ketua', 'Komisariat', 'Struktural', '2025-10-09 07:07:27', '2025-10-09 07:07:27', NULL, 4, 1, 'Hanya Orang Kedua'),
(6, 'Wakil Sekretaris Bidang Aksi dan Pelayanan', 'Komisariat', 'Struktural', '2025-10-09 07:08:54', '2025-10-09 07:20:52', NULL, 5, 2, 'Iya ini lah dulu'),
(7, 'Wakil Sekretaris Bidang Organisasi dan Komunikasi', 'Komisariat', 'Struktural', '2025-10-09 07:18:39', '2025-10-09 07:21:24', NULL, 5, 2, 'yoii gpp'),
(8, 'Wakil Sekretaris Bidang Pendidikan Dan Kader', 'Komisariat', 'Struktural', '2025-10-09 07:20:26', '2025-10-09 07:20:34', NULL, 5, 2, 'haha kok Lucu'),
(9, 'Biro Organisasi dan Komunikasi', 'Komisariat', 'Struktural', '2025-10-09 07:23:19', '2025-10-09 07:23:19', NULL, 6, 7, 'arahan sek'),
(10, 'Biro Pendidikan dan Kader', 'Komisariat', 'Struktural', '2025-10-09 07:24:53', '2025-10-09 07:24:53', NULL, 6, 8, 'ini pintar ini'),
(11, 'Biro Kerohanian', 'Komisariat', 'Struktural', '2025-10-09 07:26:12', '2025-10-09 07:26:12', NULL, 6, 6, 'Alim gak yahhh'),
(12, 'Biro Aksi dan Pelayanan', 'Komisariat', 'Struktural', '2025-10-09 07:29:26', '2025-10-09 15:16:26', NULL, 6, 4, 'semangat hidup!!!!'),
(13, 'Ketua Panitia', 'Komisariat', 'Panitia', '2025-10-15 13:33:47', '2025-10-15 06:35:17', NULL, 2, 1, 'Memimpin kepanitian kegiatan'),
(14, 'Sekretaris Panitia', 'Komisariat', 'Panitia', '2025-10-15 13:33:47', '2025-10-15 13:33:47', NULL, 2, NULL, 'Mengurus administrasi kepanitian'),
(15, 'Bendahara Panitia', 'Komisariat', 'Panitia', '2025-10-15 13:33:47', '2025-10-15 06:35:44', NULL, 2, 13, 'Mengelola keuangan kegiatan'),
(16, 'Koordinator Acara', 'Komisariat', 'Panitia', '2025-10-15 13:33:47', '2025-10-15 06:36:16', NULL, 3, 13, 'Mengatur jalannya acara'),
(17, 'Koordinator Konsumsi', 'Komisariat', 'Panitia', '2025-10-15 13:33:47', '2025-10-15 13:33:47', NULL, 3, NULL, 'Mengatur makanan dan minuman'),
(18, 'Koordinator Dokumentasi', 'Komisariat', 'Panitia', '2025-10-15 13:33:47', '2025-10-15 13:33:47', NULL, 3, NULL, 'Mengatur dokumentasi kegiatan'),
(19, 'Anggota Panitia', 'Komisariat', 'Panitia', '2025-10-15 13:33:47', '2025-10-15 06:36:32', NULL, 4, 13, 'Anggota tim panitia');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id_kegiatan` int NOT NULL,
  `id_proker` int DEFAULT NULL,
  `nama_kegiatan` varchar(150) NOT NULL,
  `deskripsi` text,
  `jenis_kegiatan` enum('MAPER','LKK','Seminar','Ibadah','Aksi Sosial','Pelatihan','Rapat','Lainnya','Internal','Eksternal','Bakti Sosial','Lomba') DEFAULT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `anggaran_diajukan` decimal(15,2) DEFAULT '0.00',
  `anggaran_disahkan` decimal(15,2) DEFAULT '0.00',
  `id_penanggung_jawab` int DEFAULT NULL,
  `status` enum('Perencanaan','Berjalan','Selesai') DEFAULT 'Perencanaan',
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id_kegiatan`, `id_proker`, `nama_kegiatan`, `deskripsi`, `jenis_kegiatan`, `lokasi`, `tanggal_mulai`, `tanggal_selesai`, `anggaran_diajukan`, `anggaran_disahkan`, `id_penanggung_jawab`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Olahraga Bersama', 'Fun Futsal', 'Bakti Sosial', 'Kejora Futsal, Padang Bulan Selayang II, Kec. Medan Selayang, Kota Medan, Sumatera Utara 20155', '2025-10-14', '2025-10-14', 250000.00, 400000.00, 2, 'Selesai', NULL, '2025-10-13 21:59:49', '2025-10-17'),
(2, NULL, 'PA Padang', 'Meningkatkan Nilai Kristiani melalui Alkitab', 'Ibadah', 'Jl. Bunga Rampe IV, Simalingkar B, Kec. Medan Tuntungan, Kota Medan, Sumatera Utara 20135', '2025-12-04', '2025-12-06', 2500000.00, 4000000.00, 2, 'Berjalan', NULL, '2025-10-14 19:36:37', '2025-10-20'),
(4, NULL, 'Rujak Party', 'Meningkatkan Nilai Kebersamaan di Komisariat', 'Lainnya', 'Lapangan Reformasi Unika Santo Thomas Medan', '2025-10-24', '2025-10-24', 200000.00, 500000.00, 2, 'Selesai', NULL, '2025-10-14 20:40:30', '2025-10-15'),
(5, NULL, 'Ibadah Bulanan', 'Demi Kemuliaan Tuhan Dalam Hidup Manusia dan untuk Manusia Itu Sendiri', 'Internal', 'l. Setia Budi No.479, Tj. Sari, Kec. Medan Selayang, Kota Medan, Sumatera Utara 20133', '2025-10-25', '2025-10-25', 100000.00, 1000000.00, 2, 'Perencanaan', NULL, '2025-10-16 23:37:05', '2025-10-20');

-- --------------------------------------------------------

--
-- Table structure for table `komisariat`
--

CREATE TABLE `komisariat` (
  `id_komisariat` int NOT NULL,
  `id_universitas` int NOT NULL,
  `nama_komisariat` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `singkatan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Non-Aktif') COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `komisariat`
--

INSERT INTO `komisariat` (`id_komisariat`, `id_universitas`, `nama_komisariat`, `singkatan`, `status`, `created_at`) VALUES
(3, 3, 'Komisariat Universitas HKBP Nommensen', 'UHN', 'Aktif', '2025-10-08 04:23:09'),
(4, 4, 'Komisariat Universitas Methodist Indonesia', 'UMI', 'Aktif', '2025-10-08 04:23:09'),
(5, 5, 'Komisariat Universitas Katolik Santo Thomas', NULL, 'Aktif', '2025-10-08 04:23:09'),
(6, 6, 'Komisariat Universitas Prima Indonesia', NULL, 'Aktif', '2025-10-08 04:23:09'),
(7, 7, 'Komisariat Universitas Muhammadiyah Sumatera Utara', NULL, 'Aktif', '2025-10-08 04:23:09'),
(8, 8, 'Komisariat Universitas Pembangunan Panca Budi', NULL, 'Aktif', '2025-10-08 04:23:09');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_kegiatan`
--

CREATE TABLE `laporan_kegiatan` (
  `id_laporan` int NOT NULL,
  `id_kegiatan` int NOT NULL,
  `versi_laporan` int DEFAULT '1',
  `jenis_laporan` enum('Laporan Awal','Laporan Akhir','Laporan Keuangan','Laporan Evaluasi') DEFAULT 'Laporan Akhir',
  `jumlah_peserta_target` int DEFAULT '0',
  `jumlah_peserta_hadir` int DEFAULT '0',
  `jumlah_panitia` int DEFAULT '0',
  `rating_kepuasan_peserta` decimal(3,2) DEFAULT '0.00',
  `rating_kepuasan_panitia` decimal(3,2) DEFAULT '0.00',
  `ringkasan_kegiatan` text,
  `pencapaian_target` text,
  `kendala_hambatan` text,
  `pembelajaran` text,
  `rekomendasi` text,
  `anggaran_rencana` decimal(15,2) DEFAULT '0.00',
  `anggaran_realisasi` decimal(15,2) DEFAULT '0.00',
  `dokumen_laporan` varchar(255) DEFAULT NULL,
  `dokumen_foto` varchar(255) DEFAULT NULL,
  `dokumen_absensi` varchar(255) DEFAULT NULL,
  `status_laporan` enum('Draft','Diserahkan','Ditinjau','Revisi','Disetujui') DEFAULT 'Draft',
  `catatan_pemeriksa` text,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `laporan_kegiatan`
--

INSERT INTO `laporan_kegiatan` (`id_laporan`, `id_kegiatan`, `versi_laporan`, `jenis_laporan`, `jumlah_peserta_target`, `jumlah_peserta_hadir`, `jumlah_panitia`, `rating_kepuasan_peserta`, `rating_kepuasan_panitia`, `ringkasan_kegiatan`, `pencapaian_target`, `kendala_hambatan`, `pembelajaran`, `rekomendasi`, `anggaran_rencana`, `anggaran_realisasi`, `dokumen_laporan`, `dokumen_foto`, `dokumen_absensi`, `status_laporan`, `catatan_pemeriksa`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'Laporan Awal', 80, 129, 0, 4.80, 0.00, 'acara ini di lakukan dengan tujuan untuk menciptakan rasa kebersamaan yang erat antara sesama civitas ', 'seluruh anggota yang hadir merasakan dampak dari kegiatan in yaitu: interaksi yang baik antara sesama civitas', NULL, NULL, NULL, 200000.00, 500000.00, NULL, NULL, NULL, 'Diserahkan', NULL, NULL, '2025-10-15 07:27:05', '2025-10-15 08:06:39'),
(2, 4, 1, 'Laporan Evaluasi', 127, 138, 0, 0.00, 4.70, '\"작은 성공부터 시작해라. 성공에 익숙해지면 큰 성공도 따라온다.\"\r\n\r\nRomanisasi: \"Jageun seonggongbuteo sijakaera. Seonggonge iksukaejimyeon keun seonggongdo ttaraonda.\"\r\n\r\nArtinya: \"Mulailah dari kesuksesan kecil. Jika kamu terbiasa dengan kesuksesan, kesuksesan yang lebih besar akan mengikuti.\"', '오늘 걷지 않으면 내일은 뛰어야 한다.\"\r\n\r\nRomanisasi: \"Oneul geotji aneumyeon naeireun ttwieoya handa.\"\r\n\r\nArtinya: \"Jika kamu tidak berjalan hari ini, kamu harus berlari besok.\" (Maknanya: Jangan menunda pekerjaan yang bisa dilakukan hari ini).', '\"실패는 성공의 어머니다.\"\r\n\r\nRomanisasi: \"Silpaeneun seonggongui eomeonida.\"\r\n\r\nArtinya: \"Kegagalan adalah ibu dari kesuksesan.\" (Pepatah yang sangat umum dan mirip dengan peribahasa di banyak negara).', '너의 하루가 별보다 빛나길.\"\r\n\r\nRomanisasi: \"Neoui haruga byeolboda binnagil.\"\r\n\r\nArtinya: \"Semoga harimu bersinar lebih terang dari bintang.\"', '\"세상에 너를 소리쳐!\"\r\n\r\nRomanisasi: \"Sesange neoreul sorichyeo!\"\r\n\r\nArtinya: \"Teriakkan dirimu pada dunia!\" (Maknanya: Tunjukkan siapa dirimu dan jangan takut untuk bersinar).', 20000000.00, 50000000.00, '1760532514_8c2c851837dcff4f59fa.pdf', '1760532514_b19bcd9d74c932332d9b.png', '1760532514_70a3b0b9acd01c6ddf44.pdf', 'Disetujui', 'terimakasioh untkj usahanya', NULL, '2025-10-15 12:48:34', '2025-10-17 03:32:05'),
(3, 4, 1, 'Laporan Keuangan', 0, 0, 0, 4.30, 4.70, '\"세상에 너를 소리쳐!\"\r\n\r\nRomanisasi: \"Sesange neoreul sorichyeo!\"\r\n\r\nArtinya: \"Teriakkan dirimu pada dunia!\" (Maknanya: Tunjukkan siapa dirimu dan jangan takut untuk bersinar).', '\"세상에 너를 소리쳐!\"\r\n\r\nRomanisasi: \"Sesange neoreul sorichyeo!\"\r\n\r\nArtinya: \"Teriakkan dirimu pada dunia!\" (Maknanya: Tunjukkan siapa dirimu dan jangan takut untuk bersinar).', '\"세상에 너를 소리쳐!\"\r\n\r\nRomanisasi: \"Sesange neoreul sorichyeo!\"\r\n\r\nArtinya: \"Teriakkan dirimu pada dunia!\" (Maknanya: Tunjukkan siapa dirimu dan jangan takut untuk bersinar).', '\"세상에 너를 소리쳐!\"\r\n\r\nRomanisasi: \"Sesange neoreul sorichyeo!\"\r\n\r\nArtinya: \"Teriakkan dirimu pada dunia!\" (Maknanya: Tunjukkan siapa dirimu dan jangan takut untuk bersinar).', '\"세상에 너를 소리쳐!\"\r\n\r\nRomanisasi: \"Sesange neoreul sorichyeo!\"\r\n\r\nArtinya: \"Teriakkan dirimu pada dunia!\" (Maknanya: Tunjukkan siapa dirimu dan jangan takut untuk bersinar).', 20000000.00, 50000000.00, NULL, NULL, NULL, 'Draft', NULL, NULL, '2025-10-15 13:05:46', '2025-10-15 13:05:46'),
(4, 2, 1, 'Laporan Awal', 100, 91, 0, 4.90, 0.00, 'Ibadah Pendalaman Alkitab (PA) Padang, sebuah cara beribadah yang mengajak kita kembali ke alam terbuka—entah itu di taman kota yang asri, di tengah hutan yang tenang, atau di tempat alami lainnya yang indah.\r\n\r\nTujuannya bukan sekadar pindah lokasi, tetapi untuk merasakan pengalaman rohani yang berbeda dan lebih mendalam. Di tengah ketenangan alam, jauh dari hiruk pikuk keseharian, kita sering kali lebih mudah merenungkan kebesaran Tuhan. Kita bisa melihat langsung karya ciptaan-Nya yang luar biasa, dan hal itu membantu kita untuk terhubung dengan-Nya secara lebih personal.\r\n\r\nSelain itu, kegiatan ini adalah tentang membangun hubungan antar sesama. Saat kita menyanyikan lagu-lagu pujian bersama di alam terbuka, bermain permainan seru yang membangun kekompakan, hingga duduk melingkar sambil makan bersama, semua dinding kekakuan seolah runtuh. Suasananya menjadi lebih akrab, hangat, dan penuh empati. Kita tidak hanya menjadi teman sepelayanan, tetapi benar-benar menjadi sebuah keluarga dalam iman.\r\n\r\nSecara tidak langsung, berada di tengah alam juga menumbuhkan rasa cinta dan tanggung jawab kita terhadap lingkungan. Kita menjadi sadar betapa indahnya ciptaan Tuhan yang perlu kita jaga bersama.\r\n\r\nJadi, dalam sebuah Ibadah PA Padang, kita akan menemukan perpaduan yang indah antara ibadah yang khusyuk melalui doa dan khotbah, kegembiraan melalui nyanyian dan permainan, serta kehangatan persaudaraan yang tulus. Ini adalah cara yang menyegarkan untuk memperdalam iman, mempererat persahabatan, dan mensyukuri alam sebagai anugerah dari Sang Pencipta.', 'Target Capaian Ibadah PA Padang\r\n1. Capaian Spiritual (Hubungan dengan Tuhan)\r\nPeningkatan Kesadaran Iman: Peserta diharapkan merasakan kehadiran Tuhan secara lebih nyata melalui perenungan akan kebesaran alam ciptaan-Nya.\r\n\r\nPemahaman Firman yang Kontekstual: Peserta mampu memahami dan mengaplikasikan Firman Tuhan yang disampaikan, dengan mengambil inspirasi dari alam sekitar.\r\n\r\nPembaruan Komitmen Rohani: Suasana yang tenang dan berbeda dari rutinitas diharapkan dapat menyegarkan kembali semangat spiritual dan komitmen pribadi peserta kepada Tuhan.\r\n\r\n2. Capaian Komunitas (Hubungan dengan Sesama)\r\nTerjalinnya Keakraban yang Erat: Melalui aktivitas bersama yang santai seperti permainan dan makan bersama, sekat-sekat formal antar peserta dapat dihilangkan sehingga tercipta hubungan yang lebih tulus dan akrab.\r\n\r\nMeningkatnya Solidaritas dan Empati: Peserta belajar untuk bekerja sama, saling mendukung, dan lebih peduli satu sama lain dalam suasana yang non-kompetitif.\r\n\r\nTerbentuknya Rasa Kekeluargaan: Kegiatan ini bertujuan mengubah status peserta dari sekadar \"anggota gereja/komunitas\" menjadi sebuah \"keluarga dalam iman\" yang saling menguatkan.\r\n\r\n3. Capaian Karakter dan Wawasan (Hubungan dengan Diri Sendiri & Lingkungan)\r\nTumbuhnya Rasa Syukur: Peserta menjadi lebih bersyukur atas anugerah alam yang disediakan Tuhan.\r\n\r\nMeningkatnya Rasa Tanggung Jawab Terhadap Lingkungan: Setelah merasakan langsung keindahan alam, peserta termotivasi untuk lebih aktif dalam menjaga dan melestarikan lingkungan sebagai wujud iman.\r\n\r\nPengembangan Diri: Memberikan pengalaman baru yang dapat mengurangi stres dan memberikan perspektif baru dalam menghadapi tantangan hidup sehari-hari.', 'Menentukan tempat yang kurang sesuai dengan harapan panitia', '1. Pengalaman Spiritual yang Baru dan Pribadi\r\n\r\nKoneksi yang Lebih Dalam dengan Tuhan: Jauh dari rutinitas dan kebisingan, peserta sering kali merasa lebih mudah untuk berdoa, merenung, dan merasakan kehadiran Tuhan secara personal melalui keindahan alam ciptaan-Nya.\r\n\r\nPenyegaran Jiwa: Suasana alam yang tenang dan asri memberikan efek menenangkan, membantu melepaskan stres dan beban pikiran. Peserta pulang dengan perasaan lebih ringan dan semangat yang baru.\r\n\r\nInspirasi dari Firman Tuhan: Mendengarkan Firman Tuhan di alam terbuka memberikan sudut pandang baru yang sering kali lebih mengena dan mudah diingat.\r\n\r\n2. Hubungan yang Lebih Erat dengan Sesama\r\n\r\nTeman Baru Menjadi Sahabat: Suasana yang santai dan penuh permainan membuat semua orang lebih mudah berbaur. Orang yang tadinya hanya saling kenal nama, bisa menjadi teman akrab setelah makan dan tertawa bersama.\r\n\r\nRasa Kekeluargaan yang Kuat: Karena semua kegiatan dilakukan bersama dalam suasana yang informal, rasa individualisme terkikis dan digantikan oleh rasa kebersamaan dan kepedulian. Peserta merasa menjadi bagian dari sebuah keluarga yang saling mendukung.\r\n\r\nKenangan Indah: Momen-momen seru, lucu, dan menyentuh selama kegiatan akan menjadi kenangan berharga yang memperkuat ikatan di antara peserta.\r\n\r\n3. Wawasan dan Apresiasi Baru\r\n\r\nRasa Syukur yang Lebih Besar: Melihat langsung keindahan alam—pohon, langit, suara burung—mendorong munculnya rasa syukur yang tulus atas ciptaan Tuhan yang luar biasa.\r\n\r\nKesadaran untuk Menjaga Lingkungan: Peserta menjadi lebih sadar betapa pentingnya menjaga kelestarian alam sebagai wujud tanggung jawab iman mereka.\r\n\r\nSudut Pandang Baru: Keluar dari rutinitas harian sering kali membantu peserta melihat masalah mereka dari perspektif yang berbeda dan mendapatkan kekuatan baru untuk menghadapinya.', 'Tentu, ini adalah beberapa rekomendasi yang bisa dipertimbangkan agar kegiatan Ibadah PA Padang berjalan lancar, berkesan, dan mencapai tujuannya.\r\n\r\nRekomendasi untuk Kegiatan Ibadah PA Padang\r\n1. Pemilihan Lokasi\r\nAksesibilitas: Pilih lokasi yang tidak terlalu sulit dijangkau oleh sebagian besar peserta, terutama jika ada anak-anak atau lansia yang ikut. Pertimbangkan kondisi jalan dan ketersediaan transportasi.\r\n\r\nFasilitas Dasar: Pastikan lokasi memiliki fasilitas penting seperti toilet yang bersih, sumber air, dan area yang cukup teduh untuk berteduh dari panas atau hujan.\r\n\r\nSuasana yang Mendukung: Cari tempat yang tenang, asri, dan jauh dari kebisingan agar peserta bisa fokus beribadah dan merenung. Contoh: kebun raya, taman hutan raya (tahura), area perkemahan, atau vila dengan halaman yang luas.\r\n\r\nKeamanan: Pastikan lokasi aman, bebas dari hewan liar berbahaya, dan jika memungkinkan, ada penjaga atau pengelola yang bisa dihubungi.\r\n\r\n2. Konten dan Materi Acara\r\nTema yang Relevan: Pilih tema Firman Tuhan yang relevan dengan alam. Contohnya: \"Belajar dari Biji Sesawi\", \"Menjadi Garam dan Terang Dunia\", \"Tuhan Gembalaku yang Baik\", atau kisah penciptaan.\r\n\r\nMetode Penyampaian yang Interaktif: Jangan hanya khotbah satu arah. Gunakan metode yang melibatkan peserta, seperti diskusi kelompok kecil (sharing), studi kasus dari Alkitab, atau meminta peserta mencari objek di alam yang berhubungan dengan tema.\r\n\r\nMusik dan Pujian: Pilih lagu-lagu pujian yang semangat dan ceria, atau yang syahdu dan mudah dinyanyikan bersama. Iringan musik akustik (seperti gitar) akan sangat cocok untuk suasana alam.\r\n\r\n3. Aktivitas dan Permainan\r\nIce Breaking yang Seru: Awali dengan permainan ringan untuk mencairkan suasana dan membuat peserta saling kenal.\r\n\r\nPermainan Membangun Tim (Team Building): Rancang permainan yang membutuhkan kerja sama tim, bukan hanya kompetisi. Contoh: outbound ringan, teka-teki kelompok, atau membuat yel-yel bersama.\r\n\r\nJelajah Alam (Treking Ringan): Adakan sesi berjalan santai menyusuri alam sekitar sambil memberikan beberapa perenungan singkat di titik-titik tertentu. Ini membantu peserta mengapresiasi ciptaan Tuhan secara langsung.\r\n\r\n4. Logistik dan Persiapan Teknis\r\nKonsumsi yang Praktis: Siapkan makanan dan minuman yang mudah dibawa dan disantap di alam terbuka, seperti nasi kotak, roti, atau makanan ringan. Jangan lupa siapkan air minum yang cukup.\r\n\r\nPerlengkapan Ibadah: Siapkan alas duduk (tikar/terpal), pengeras suara portabel jika jumlah peserta banyak, dan buku lagu atau lirik yang sudah dicetak.\r\n\r\nP3K (Kotak Pertolongan Pertama): Ini wajib. Siapkan obat-obatan dasar seperti plester, antiseptik, obat pereda nyeri, dan minyak kayu putih.\r\n\r\nManajemen Sampah: Sediakan kantong sampah dalam jumlah yang cukup dan sosialisasikan kepada semua peserta untuk membuang sampah pada tempatnya dan menjaga kebersihan lokasi. Terapkan prinsip \"bawa pulang sampahmu\".\r\n\r\nRencana Cadangan (Plan B): Selalu siapkan rencana cadangan jika cuaca tidak mendukung, misalnya menyediakan tenda besar atau memiliki alternatif lokasi semi-terbuka.\r\n\r\n5. Panitia dan Pembagian Tugas\r\nBentuk Panitia Kecil: Bentuk tim yang solid dengan pembagian tugas yang jelas (misal: seksi acara, konsumsi, perlengkapan, dan P3K).\r\n\r\nSurvei Lokasi: Panitia wajib melakukan survei ke lokasi sebelum hari-H untuk memastikan semua fasilitas dan kondisi lapangan sesuai dengan rencana.\r\n\r\nInformasi yang Jelas: Berikan informasi yang lengkap kepada peserta sebelum acara, seperti titik kumpul, barang bawaan pribadi (topi, botol minum, obat pribadi), dan dress code yang nyaman untuk aktivitas luar ruangan.', 2500000.00, 4000000.00, 'laporan_4_1760682136.pdf', 'foto_4_1760682136.pdf', 'absensi_4_1760682136.pdf', 'Disetujui', 'Terimakasih\r\n', NULL, '2025-10-17 04:52:59', '2025-10-17 06:29:27');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_kegiatan`
--

CREATE TABLE `panitia_kegiatan` (
  `id_panitia_kegiatan` int NOT NULL,
  `id_anggota` int NOT NULL,
  `id_kegiatan` int NOT NULL,
  `id_jabatan_panitia` int NOT NULL,
  `peran` varchar(100) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('Aktif','Selesai','Mengundurkan Diri') DEFAULT 'Aktif',
  `catatan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `panitia_kegiatan`
--

INSERT INTO `panitia_kegiatan` (`id_panitia_kegiatan`, `id_anggota`, `id_kegiatan`, `id_jabatan_panitia`, `peran`, `tanggal_mulai`, `tanggal_selesai`, `status`, `catatan`, `created_at`) VALUES
(1, 26, 2, 13, 'Mengatur Kegiatan', NULL, NULL, 'Aktif', NULL, '2025-10-15 06:53:52'),
(3, 32, 2, 15, 'Mengatur Kegiatan', NULL, NULL, 'Aktif', NULL, '2025-10-15 06:54:38'),
(5, 36, 2, 19, 'Mengatur Kegiatan', NULL, NULL, 'Aktif', NULL, '2025-10-15 07:02:27'),
(6, 19, 1, 13, 'Mengatur Kegiatan', NULL, NULL, 'Aktif', NULL, '2025-10-16 03:07:56');

-- --------------------------------------------------------

--
-- Table structure for table `pengurus`
--

CREATE TABLE `pengurus` (
  `id_pengurus` int NOT NULL,
  `id_anggota` int NOT NULL,
  `id_jabatan` int NOT NULL,
  `tingkatan` enum('Komisariat','Cabang','Pusat') DEFAULT 'Komisariat',
  `periode` varchar(9) NOT NULL,
  `id_kegiatan` int DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `dokumen_sk` varchar(255) DEFAULT NULL,
  `status_jabatan` enum('Aktif','Demisioner','Mengundurkan Diri','PAW','Selesai') DEFAULT 'Aktif',
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengurus`
--

INSERT INTO `pengurus` (`id_pengurus`, `id_anggota`, `id_jabatan`, `tingkatan`, `periode`, `id_kegiatan`, `tanggal_mulai`, `tanggal_selesai`, `dokumen_sk`, `status_jabatan`, `keterangan`, `created_at`, `updated_at`) VALUES
(2, 18, 1, 'Komisariat', '2025-2026', NULL, '2025-10-15', '2026-10-15', '1760495376_ea13669f3adcd65556ac.pdf', 'Aktif', '千里之行，始于足下 – (Perjalanan seribu li dimulai dari satu langkah.)', '2025-10-15 02:29:36', '2025-10-15 02:29:36'),
(3, 17, 2, 'Komisariat', '2025-2026', NULL, '2025-10-14', '2026-10-14', '1760502810_bb84dc61fae1b3f9bc35.pdf', 'Aktif', 'ikut', '2025-10-15 04:33:30', '2025-10-15 04:33:30'),
(4, 1, 9, 'Komisariat', '2025-2026', NULL, '2025-10-14', '2026-10-14', '1760502879_8062c53be5a325b6d44f.pdf', 'Aktif', 'ikut juga\r\n', '2025-10-15 04:34:39', '2025-10-15 04:34:39');

-- --------------------------------------------------------

--
-- Table structure for table `program_kerja`
--

CREATE TABLE `program_kerja` (
  `id_proker` int NOT NULL,
  `nama_proker` varchar(150) NOT NULL,
  `deskripsi` text,
  `periode` varchar(9) NOT NULL,
  `target_capaian` text,
  `anggaran_diajukan` decimal(15,2) DEFAULT '0.00',
  `anggaran_disahkan` decimal(15,2) DEFAULT '0.00',
  `status` enum('Perencanaan','Disetujui','Berjalan','Selesai','Dievaluasi') DEFAULT 'Perencanaan',
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `program_studi`
--

CREATE TABLE `program_studi` (
  `id_prodi` int NOT NULL,
  `id_fakultas` int NOT NULL,
  `nama_prodi` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenjang` enum('D3','S1','S2','S3') COLLATE utf8mb4_unicode_ci DEFAULT 'S1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `program_studi`
--

INSERT INTO `program_studi` (`id_prodi`, `id_fakultas`, `nama_prodi`, `jenjang`, `created_at`) VALUES
(6, 11, 'AGRIBISNIS', 'S1', '2025-10-19 23:28:09'),
(7, 11, 'TEKNOLOGI HASIL PERTANIAN', 'S1', '2025-10-19 23:28:38'),
(8, 11, 'AGROTEKNOLOGI', 'S1', '2025-10-19 23:29:21'),
(9, 12, 'TEKNIK SIPIL', 'S1', '2025-10-19 23:29:42'),
(10, 12, 'ARSITEKTUR', 'S1', '2025-10-19 23:30:11'),
(11, 13, 'AKUNTANSI', 'S1', '2025-10-19 23:30:30'),
(12, 13, 'MANAJEMEN', 'S1', '2025-10-19 23:30:47'),
(13, 14, 'SASTRA INGGRIS', 'S1', '2025-10-19 23:31:02'),
(14, 14, 'PSIKOLOGI', 'S1', '2025-10-19 23:31:14'),
(15, 14, 'PARIWISATA', 'S1', '2025-10-19 23:31:30'),
(16, 15, 'TEKNIK INFORMATIKA', 'S1', '2025-10-19 23:31:45'),
(17, 15, 'SISTEM INFORMASI', 'S1', '2025-10-19 23:32:07'),
(18, 16, 'ILMU HUKUM', 'S1', '2025-10-19 23:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('superadmin','admin','pengurus','anggota') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `id_komisariat` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_anggota` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `username`, `password`, `level`, `id_komisariat`, `id_anggota`, `created_at`) VALUES
(1, '4321457687900989', '03339dc0dff443f15c254baccde9bece', 'admin', '5', 1, '2025-09-25 01:27:15'),
(2, '2325450080240405', 'd55a6b62ba2c111a69d12928d625b304', 'anggota', '5', 40, '2025-10-15 09:11:19'),
(3, '190840025', 'e75f7d9bb39c215a836593b49bf6fa7c', 'admin', '5', 2, '2025-10-16 04:35:54'),
(4, '2321002102', '5c64a701edb9bb5522925aad08d0dc8f', 'anggota', '5', 3, '2025-10-16 04:35:54'),
(5, '1201234567890123', 'cb77894f8e583fe746c09ce2cd9cbeaf', 'anggota', '5', 17, '2025-10-16 04:35:54'),
(6, '1201234567890456', 'f2b949293c56086d46b324c9dfe41929', 'anggota', '5', 18, '2025-10-16 04:35:54'),
(7, '1201234567890789', '4c10d57b33f8eb1b5f5354b1de87ce54', 'anggota', NULL, 19, '2025-10-16 04:35:54'),
(8, '1201234567890112', '5968fc33192336e688d0ac9cec80ca79', 'anggota', '5', 20, '2025-10-16 04:35:54'),
(9, '1201234567890333', 'c85b0c20598fbdadbfa3df5f001956f3', 'anggota', NULL, 21, '2025-10-16 04:35:54'),
(10, '1201234567891111', 'b580162c99ec98b83f9ec404a82f1232', 'anggota', NULL, 22, '2025-10-16 04:35:54'),
(11, '1201234567891112', 'f7c1c2741b0148142fb237feed91fdba', 'anggota', NULL, 23, '2025-10-16 04:35:54'),
(12, '1201234567891113', 'dedb2118597bd598bda00754a2d0528b', 'anggota', '3', 24, '2025-10-16 04:35:54'),
(13, '1201234567891114', '291e19365e5a8501760fb9dbd5e3c72c', 'anggota', '3', 25, '2025-10-16 04:35:54'),
(14, '1201234567891115', '2af28b7767601fc183c8772dab8e02f7', 'anggota', '3', 26, '2025-10-16 04:35:54'),
(15, '1201234567891116', 'ecebc6f50e81a407af0ab0990d8532d8', 'anggota', '3', 27, '2025-10-16 04:35:54'),
(16, '1201234567891117', '5605f42d0d07ceab9a938cb578a0b57e', 'anggota', '3', 28, '2025-10-16 04:35:54'),
(17, '1201234567891118', 'ec76ecc918fddefc50cc7b5371d963fb', 'anggota', '5', 29, '2025-10-16 04:35:54'),
(18, '1201234567891119', '12f85ebf12bdd0b6df4c729ca97ae4d2', 'anggota', '3', 30, '2025-10-16 04:35:54'),
(19, '1201234567891120', 'db5249f8fb6a3172596abcba8d300f0d', 'anggota', '3', 31, '2025-10-16 04:35:54'),
(20, '1201234567891121', '852e24cef94afe5e99837af47761b8db', 'anggota', '3', 32, '2025-10-16 04:35:54'),
(21, '1201234567891122', 'b2314ccb6c160a3237b8ec2f651f8a9d', 'anggota', '3', 33, '2025-10-16 04:35:54'),
(22, '1201234567891123', '342305c86afdfb9aa79dc3cb1b3b0ea3', 'anggota', '5', 34, '2025-10-16 04:35:55'),
(23, '3232424321435454', '5c64a701edb9bb5522925aad08d0dc8f', 'anggota', '5', 36, '2025-10-16 04:35:55');

-- --------------------------------------------------------

--
-- Table structure for table `universitas`
--

CREATE TABLE `universitas` (
  `id_universitas` int NOT NULL,
  `id_cabang` int NOT NULL,
  `nama_universitas` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `singkatan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `universitas`
--

INSERT INTO `universitas` (`id_universitas`, `id_cabang`, `nama_universitas`, `singkatan`, `alamat`, `created_at`) VALUES
(1, 1, 'Universitas Sumatera Utara', 'USU', 'Jl. Dr. Mansyur No.9, Padang Bulan, Medan', '2025-10-08 04:23:09'),
(2, 1, 'Universitas Negeri Medan', 'UNIMED', 'Jl. Willem Iskandar, Medan Estate', '2025-10-08 04:23:09'),
(3, 1, 'Universitas HKBP Nommensen', 'UHN', 'Jl. Sutomo No.4A, Medan', '2025-10-08 04:23:09'),
(4, 1, 'Universitas Methodist Indonesia', 'UMI', 'Jl. Hang Tuah No.8, Medan', '2025-10-08 04:23:09'),
(5, 1, 'Universitas Katolik Santo Thomas', 'UNIKA-SU', 'Jl. Setia Budi No.479F, Medan', '2025-10-08 04:23:09'),
(6, 1, 'Universitas Prima Indonesia', 'UNPRI', 'Jl. Belanga No.1, Medan', '2025-10-08 04:23:09'),
(7, 1, 'Universitas Muhammadiyah Sumatera Utara', 'UMSU', 'Jl. Muchtar Basri No.3, Medan', '2025-10-08 04:23:09'),
(8, 1, 'Universitas Pembangunan Panca Budi', 'UNPAB', 'Jl. Gatot Subroto Km 4.5, Medan', '2025-10-08 04:23:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_kegiatan`
--
ALTER TABLE `absensi_kegiatan`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `id_kegiatan` (`id_kegiatan`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD KEY `fk_anggota_prodi` (`id_program_studi`),
  ADD KEY `fk_anggota_fakultas` (`id_fakultas`),
  ADD KEY `fk_anggota_universitas` (`id_universitas`),
  ADD KEY `fk_anggota_komisariat` (`id_komisariat`),
  ADD KEY `fk_anggota_cabang` (`id_cabang`),
  ADD KEY `fk_anggota_createdby` (`created_by`);

--
-- Indexes for table `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`id_cabang`);

--
-- Indexes for table `fakultas`
--
ALTER TABLE `fakultas`
  ADD PRIMARY KEY (`id_fakultas`),
  ADD KEY `id_universitas` (`id_universitas`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id_jabatan`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id_kegiatan`),
  ADD KEY `fk_kegiatan_penanggungjawab` (`id_penanggung_jawab`),
  ADD KEY `fk_kegiatan_createdby` (`created_by`),
  ADD KEY `fk_kegiatan_proker` (`id_proker`);

--
-- Indexes for table `komisariat`
--
ALTER TABLE `komisariat`
  ADD PRIMARY KEY (`id_komisariat`),
  ADD KEY `id_universitas` (`id_universitas`);

--
-- Indexes for table `laporan_kegiatan`
--
ALTER TABLE `laporan_kegiatan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD UNIQUE KEY `unique_laporan_per_versi` (`id_kegiatan`,`jenis_laporan`,`versi_laporan`),
  ADD KEY `fk_laporan_createdby` (`created_by`);

--
-- Indexes for table `panitia_kegiatan`
--
ALTER TABLE `panitia_kegiatan`
  ADD PRIMARY KEY (`id_panitia_kegiatan`),
  ADD UNIQUE KEY `unique_anggota_per_kegiatan` (`id_anggota`,`id_kegiatan`),
  ADD KEY `fk_panitia_kegiatan` (`id_kegiatan`),
  ADD KEY `fk_panitia_jabatan` (`id_jabatan_panitia`);

--
-- Indexes for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD PRIMARY KEY (`id_pengurus`),
  ADD KEY `fk_pengurus_anggota` (`id_anggota`),
  ADD KEY `fk_pengurus_jabatan` (`id_jabatan`),
  ADD KEY `id_kegiatan` (`id_kegiatan`);

--
-- Indexes for table `program_kerja`
--
ALTER TABLE `program_kerja`
  ADD PRIMARY KEY (`id_proker`),
  ADD KEY `fk_proker_createdby` (`created_by`);

--
-- Indexes for table `program_studi`
--
ALTER TABLE `program_studi`
  ADD PRIMARY KEY (`id_prodi`),
  ADD KEY `id_fakultas` (`id_fakultas`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `universitas`
--
ALTER TABLE `universitas`
  ADD PRIMARY KEY (`id_universitas`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi_kegiatan`
--
ALTER TABLE `absensi_kegiatan`
  MODIFY `id_absensi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `cabang`
--
ALTER TABLE `cabang`
  MODIFY `id_cabang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fakultas`
--
ALTER TABLE `fakultas`
  MODIFY `id_fakultas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id_jabatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id_kegiatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `komisariat`
--
ALTER TABLE `komisariat`
  MODIFY `id_komisariat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `laporan_kegiatan`
--
ALTER TABLE `laporan_kegiatan`
  MODIFY `id_laporan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `panitia_kegiatan`
--
ALTER TABLE `panitia_kegiatan`
  MODIFY `id_panitia_kegiatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengurus`
--
ALTER TABLE `pengurus`
  MODIFY `id_pengurus` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `program_kerja`
--
ALTER TABLE `program_kerja`
  MODIFY `id_proker` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `program_studi`
--
ALTER TABLE `program_studi`
  MODIFY `id_prodi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `universitas`
--
ALTER TABLE `universitas`
  MODIFY `id_universitas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi_kegiatan`
--
ALTER TABLE `absensi_kegiatan`
  ADD CONSTRAINT `absensi_kegiatan_ibfk_1` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id_kegiatan`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensi_kegiatan_ibfk_2` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;

--
-- Constraints for table `anggota`
--
ALTER TABLE `anggota`
  ADD CONSTRAINT `fk_anggota_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_anggota_createdby` FOREIGN KEY (`created_by`) REFERENCES `anggota` (`id_anggota`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_anggota_fakultas` FOREIGN KEY (`id_fakultas`) REFERENCES `fakultas` (`id_fakultas`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_anggota_komisariat` FOREIGN KEY (`id_komisariat`) REFERENCES `komisariat` (`id_komisariat`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_anggota_prodi` FOREIGN KEY (`id_program_studi`) REFERENCES `program_studi` (`id_prodi`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_anggota_universitas` FOREIGN KEY (`id_universitas`) REFERENCES `universitas` (`id_universitas`) ON DELETE SET NULL;

--
-- Constraints for table `fakultas`
--
ALTER TABLE `fakultas`
  ADD CONSTRAINT `fakultas_ibfk_1` FOREIGN KEY (`id_universitas`) REFERENCES `universitas` (`id_universitas`) ON DELETE CASCADE;

--
-- Constraints for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD CONSTRAINT `jabatan_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `jabatan` (`id_jabatan`);

--
-- Constraints for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `fk_kegiatan_createdby` FOREIGN KEY (`created_by`) REFERENCES `anggota` (`id_anggota`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_kegiatan_penanggungjawab` FOREIGN KEY (`id_penanggung_jawab`) REFERENCES `pengurus` (`id_pengurus`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_kegiatan_proker` FOREIGN KEY (`id_proker`) REFERENCES `program_kerja` (`id_proker`) ON DELETE SET NULL;

--
-- Constraints for table `komisariat`
--
ALTER TABLE `komisariat`
  ADD CONSTRAINT `komisariat_ibfk_1` FOREIGN KEY (`id_universitas`) REFERENCES `universitas` (`id_universitas`) ON DELETE CASCADE;

--
-- Constraints for table `laporan_kegiatan`
--
ALTER TABLE `laporan_kegiatan`
  ADD CONSTRAINT `fk_laporan_createdby` FOREIGN KEY (`created_by`) REFERENCES `anggota` (`id_anggota`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_laporan_kegiatan` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id_kegiatan`) ON DELETE CASCADE;

--
-- Constraints for table `panitia_kegiatan`
--
ALTER TABLE `panitia_kegiatan`
  ADD CONSTRAINT `fk_panitia_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_panitia_jabatan` FOREIGN KEY (`id_jabatan_panitia`) REFERENCES `jabatan` (`id_jabatan`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_panitia_kegiatan` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id_kegiatan`) ON DELETE CASCADE;

--
-- Constraints for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD CONSTRAINT `fk_pengurus_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pengurus_jabatan` FOREIGN KEY (`id_jabatan`) REFERENCES `jabatan` (`id_jabatan`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_pengurus_kegiatan` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id_kegiatan`) ON DELETE SET NULL;

--
-- Constraints for table `program_kerja`
--
ALTER TABLE `program_kerja`
  ADD CONSTRAINT `fk_proker_createdby` FOREIGN KEY (`created_by`) REFERENCES `anggota` (`id_anggota`) ON DELETE SET NULL;

--
-- Constraints for table `program_studi`
--
ALTER TABLE `program_studi`
  ADD CONSTRAINT `program_studi_ibfk_1` FOREIGN KEY (`id_fakultas`) REFERENCES `fakultas` (`id_fakultas`) ON DELETE CASCADE;

--
-- Constraints for table `universitas`
--
ALTER TABLE `universitas`
  ADD CONSTRAINT `universitas_ibfk_1` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
