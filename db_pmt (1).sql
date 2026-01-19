-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 19, 2026 at 03:26 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pmt`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hasil_uji`
--

CREATE TABLE `tbl_hasil_uji` (
  `uji_id` int NOT NULL,
  `produksi_id` int NOT NULL,
  `user_id` int NOT NULL,
  `tgl_cek_uji` datetime NOT NULL,
  `hasil_kekuatan_uji` decimal(4,2) NOT NULL,
  `hasil_mulur_uji` decimal(5,2) NOT NULL,
  `hasil_denier_uji` decimal(5,2) NOT NULL,
  `cek_fisik_uji` enum('bagus','cacat') NOT NULL,
  `status_akhir_uji` enum('lolos','gagal') NOT NULL,
  `catatan_uji` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_hasil_uji`
--

INSERT INTO `tbl_hasil_uji` (`uji_id`, `produksi_id`, `user_id`, `tgl_cek_uji`, `hasil_kekuatan_uji`, `hasil_mulur_uji`, `hasil_denier_uji`, `cek_fisik_uji`, `status_akhir_uji`, `catatan_uji`) VALUES
(2, 1, 1, '2026-01-13 06:37:34', 2.00, 3.00, 5.00, 'bagus', 'lolos', 'kkkk');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_master_produk`
--

CREATE TABLE `tbl_master_produk` (
  `produk_id` int NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `tenacity_min` decimal(4,2) NOT NULL,
  `tenacity_max` decimal(4,2) NOT NULL,
  `elongation_min` decimal(5,2) NOT NULL,
  `elongation_max` decimal(5,2) NOT NULL,
  `denier_min` decimal(5,2) NOT NULL,
  `denier_max` decimal(5,2) NOT NULL,
  `deskripsi_master` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_master_produk`
--

INSERT INTO `tbl_master_produk` (`produk_id`, `nama_produk`, `tenacity_min`, `tenacity_max`, `elongation_min`, `elongation_max`, `denier_min`, `denier_max`, `deskripsi_master`) VALUES
(1, 'DTY 150/48 SD', 1.00, 2.00, 2.00, 3.00, 4.00, 5.00, 'kkk');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_produksi`
--

CREATE TABLE `tbl_produksi` (
  `produksi_id` int NOT NULL,
  `nomor_produksi` varchar(50) NOT NULL,
  `produk_id` int NOT NULL,
  `tgl_produksi` date NOT NULL,
  `shift_produksi` enum('pagi','siang','malam') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_produksi`
--

INSERT INTO `tbl_produksi` (`produksi_id`, `nomor_produksi`, `produk_id`, `tgl_produksi`, `shift_produksi`) VALUES
(1, 'LOT-2023-A01', 1, '2026-01-13', 'siang');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `passwd_user` varchar(255) NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `role_user` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `username`, `passwd_user`, `nama_user`, `role_user`) VALUES
(1, 'admin', 'admin123', 'administator', 'admin'),
(5, 'akmal', '12345', 'akmal', 'staff'),
(6, 'eky', '12345', 'eky', 'operator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_hasil_uji`
--
ALTER TABLE `tbl_hasil_uji`
  ADD PRIMARY KEY (`uji_id`),
  ADD KEY `BBB` (`user_id`),
  ADD KEY `CCC` (`produksi_id`);

--
-- Indexes for table `tbl_master_produk`
--
ALTER TABLE `tbl_master_produk`
  ADD PRIMARY KEY (`produk_id`);

--
-- Indexes for table `tbl_produksi`
--
ALTER TABLE `tbl_produksi`
  ADD PRIMARY KEY (`produksi_id`),
  ADD KEY `AAA` (`produk_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_hasil_uji`
--
ALTER TABLE `tbl_hasil_uji`
  MODIFY `uji_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_master_produk`
--
ALTER TABLE `tbl_master_produk`
  MODIFY `produk_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_produksi`
--
ALTER TABLE `tbl_produksi`
  MODIFY `produksi_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_hasil_uji`
--
ALTER TABLE `tbl_hasil_uji`
  ADD CONSTRAINT `BBB` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `CCC` FOREIGN KEY (`produksi_id`) REFERENCES `tbl_produksi` (`produksi_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `tbl_produksi`
--
ALTER TABLE `tbl_produksi`
  ADD CONSTRAINT `AAA` FOREIGN KEY (`produk_id`) REFERENCES `tbl_master_produk` (`produk_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
