-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 02, 2025 at 02:39 AM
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
-- Database: `monitoring`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_panggilan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nim` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_anggota` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `komisariat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cabang` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_keanggotaan` enum('Aktif','Non-Aktif','Alumni') COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `tanggal_daftar` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama_lengkap`, `nama_panggilan`, `nim`, `nomor_anggota`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `email`, `komisariat`, `cabang`, `foto`, `status_keanggotaan`, `tanggal_daftar`) VALUES
(1, 'Andi Simanjuntak', 'Andi', '210301', 'GMKI-001', 'L', 'Medan', '2002-03-15', 'Jl. Contoh 1', '081212345678', 'andi@example.com', 'USU', 'Medan', '1758789963_5f705cfd656621b45830.jpg', 'Alumni', '2022-09-03 17:00:00'),
(3, 'Maria Sihombing', 'Maria', '210302', 'GMKI-002', 'P', 'Medan', '2001-06-21', 'Jl. Mawar 2', '081212300001', 'maria@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(4, 'Jefri Samosir', 'Jefri', '210303', 'GMKI-003', 'L', 'Pematangsiantar', '2002-11-12', 'Jl. Melati 3', '081212300002', 'jefri@example.com', 'ITM', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(5, 'Ester Nababan', 'Ester', '210304', 'GMKI-004', 'P', 'Tarutung', '2001-08-05', 'Jl. Anggrek 4', '081212300003', 'ester@example.com', 'USU', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(6, 'Budi Simbolon', 'Budi', '210305', 'GMKI-005', 'L', 'Balige', '2002-02-17', 'Jl. Kenanga 5', '081212300004', 'budi@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(7, 'Ruth Hutapea', 'Ruth', '210306', 'GMKI-006', 'P', 'Medan', '2001-12-01', 'Jl. Dahlia 6', '081212300005', 'ruth@example.com', 'ITM', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(8, 'Daniel Manurung', 'Daniel', '210307', 'GMKI-007', 'L', 'Pematangsiantar', '2002-04-10', 'Jl. Flamboyan 7', '081212300006', 'daniel@example.com', 'USU', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(9, 'Debora Marbun', 'Debora', '210308', 'GMKI-008', 'P', 'Medan', '2001-09-09', 'Jl. Cemara 8', '081212300007', 'debora@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(10, 'Samuel Silitonga', 'Samuel', '210309', 'GMKI-009', 'L', 'Samosir', '2002-05-25', 'Jl. Teratai 9', '081212300008', 'samuel@example.com', 'ITM', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(11, 'Clara Situmorang', 'Clara', '210310', 'GMKI-010', 'P', 'Tarutung', '2001-03-19', 'Jl. Kamboja 10', '081212300009', 'clara@example.com', 'USU', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(12, 'Togar Lumban Gaol', 'Togar', '210311', 'GMKI-011', 'L', 'Balige', '2002-07-30', 'Jl. Seruni 11', '081212300010', 'togar@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:25'),
(13, 'Maria Sihombing', 'Maria', '210302', 'GMKI-002', 'P', 'Medan', '2001-06-21', 'Jl. Mawar 2', '081212300001', 'maria@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(14, 'Jefri Samosir', 'Jefri', '210303', 'GMKI-003', 'L', 'Pematangsiantar', '2002-11-12', 'Jl. Melati 3', '081212300002', 'jefri@example.com', 'ITM', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(15, 'Ester Nababan', 'Ester', '210304', 'GMKI-004', 'P', 'Tarutung', '2001-08-05', 'Jl. Anggrek 4', '081212300003', 'ester@example.com', 'USU', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(16, 'Budi Simbolon', 'Budi', '210305', 'GMKI-005', 'L', 'Balige', '2002-02-17', 'Jl. Kenanga 5', '081212300004', 'budi@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(17, 'Ruth Hutapea', 'Ruth', '210306', 'GMKI-006', 'P', 'Medan', '2001-12-01', 'Jl. Dahlia 6', '081212300005', 'ruth@example.com', 'ITM', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(18, 'Daniel Manurung', 'Daniel', '210307', 'GMKI-007', 'L', 'Pematangsiantar', '2002-04-10', 'Jl. Flamboyan 7', '081212300006', 'daniel@example.com', 'USU', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(19, 'Debora Marbun', 'Debora', '210308', 'GMKI-008', 'P', 'Medan', '2001-09-09', 'Jl. Cemara 8', '081212300007', 'debora@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(20, 'Samuel Silitonga', 'Samuel', '210309', 'GMKI-009', 'L', 'Samosir', '2002-05-25', 'Jl. Teratai 9', '081212300008', 'samuel@example.com', 'ITM', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(21, 'Clara Situmorang', 'Clara', '210310', 'GMKI-010', 'P', 'Tarutung', '2001-03-19', 'Jl. Kamboja 10', '081212300009', 'clara@example.com', 'USU', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(22, 'Togar Lumban Gaol', 'Togar', '210311', 'GMKI-011', 'L', 'Balige', '2002-07-30', 'Jl. Seruni 11', '081212300010', 'togar@example.com', 'UNIMED', 'Medan', NULL, 'Aktif', '2025-09-25 08:33:57'),
(23, 'Huminsa Roganda Nainggolan, S.Kom', 'Huminsa', '190840025', 'GMKI-025', 'L', 'Sipali-pali', '2000-01-21', 'Jl.Sipali Pali', '0812929465', 'teknikinformatika16unika@gmail.com', 'UNIKA-SU', 'Medan', '1758790973_7a3c12d981f038b4029b.jpg', 'Alumni', '2022-09-24 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `kaderisasi`
--

CREATE TABLE `kaderisasi` (
  `id_kaderisasi` int NOT NULL,
  `id_anggota` int NOT NULL,
  `jenis_kaderisasi` enum('Latihan Dasar Kepemimpinan','Intermediate Training','Lanjutan','Sekolah Organisasi','Sekolah Advokasi','Lainnya') COLLATE utf8mb4_unicode_ci DEFAULT 'Latihan Dasar Kepemimpinan',
  `tahun` year DEFAULT NULL,
  `sertifikat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengurus`
--

CREATE TABLE `pengurus` (
  `id_pengurus` int NOT NULL,
  `id_anggota` int NOT NULL,
  `jabatan_utama` enum('Ketua','Sekretaris','Bendahara','Wakil Ketua','Wakil Sekretaris','Wakil Bendahara','Departemen','Biro') COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang` enum('Organisasi dan Komunikasi','Pendidikan Kader dan Kerohanian','Aksi dan Pelayanan','Lainnya') COLLATE utf8mb4_unicode_ci DEFAULT 'Organisasi dan Komunikasi',
  `nama_departemen` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tingkatan` enum('Komisariat','Cabang','Pusat') COLLATE utf8mb4_unicode_ci DEFAULT 'Komisariat',
  `periode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `dokumen_sk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_jabatan` enum('Aktif','Demisioner','Mengundurkan Diri','PAW') COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `keterangan` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengurus`
--

INSERT INTO `pengurus` (`id_pengurus`, `id_anggota`, `jabatan_utama`, `bidang`, `nama_departemen`, `tingkatan`, `periode`, `tanggal_mulai`, `tanggal_selesai`, `dokumen_sk`, `status_jabatan`, `keterangan`) VALUES
(1, 1, 'Ketua', 'Organisasi dan Komunikasi', NULL, 'Komisariat', '2024-2026', '2024-08-01', NULL, '', 'Aktif', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('superadmin','admin','pengurus','anggota') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `id_komisariat` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_anggota` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `username`, `password`, `level`, `id_komisariat`, `id_anggota`, `created_at`) VALUES
(1, 'andi123', '03339dc0dff443f15c254baccde9bece', 'admin', 'USU', 1, '2025-09-25 08:27:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`);
-- Tambahan index untuk optimasi pencarian nama/nim/nomor_anggota
ALTER TABLE `anggota`
  ADD KEY `idx_anggota_nama` (`nama_lengkap`),
  ADD KEY `idx_anggota_nim` (`nim`),
  ADD KEY `idx_anggota_no` (`nomor_anggota`);

--
-- Indexes for table `kaderisasi`
--
ALTER TABLE `kaderisasi`
  ADD PRIMARY KEY (`id_kaderisasi`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- Indexes for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD PRIMARY KEY (`id_pengurus`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `kaderisasi`
--
ALTER TABLE `kaderisasi`
  MODIFY `id_kaderisasi` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengurus`
--
ALTER TABLE `pengurus`
  MODIFY `id_pengurus` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kaderisasi`
--
ALTER TABLE `kaderisasi`
  ADD CONSTRAINT `kaderisasi_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;

--
-- Constraints for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD CONSTRAINT `pengurus_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;

--
-- Constraints for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD CONSTRAINT `tb_user_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
