-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2026 at 08:03 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi_siswa2`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpa') NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `siswa_id`, `tanggal`, `status`, `keterangan`) VALUES
(6, 4, '2026-11-05', 'Hadir', ''),
(10, 4, '2026-11-04', 'Hadir', ''),
(32, 8, '2026-11-05', 'Alpa', ''),
(33, 6, '2026-11-05', 'Alpa', ''),
(34, 7, '2026-11-05', 'Alpa', ''),
(35, 5, '2026-11-05', 'Alpa', ''),
(36, 9, '2026-11-05', 'Alpa', ''),
(37, 12, '2026-11-05', 'Alpa', ''),
(38, 10, '2026-11-05', 'Hadir', ''),
(39, 13, '2026-11-05', 'Alpa', ''),
(41, 11, '2026-11-05', 'Alpa', ''),
(42, 8, '2026-11-09', 'Alpa', ''),
(43, 6, '2026-11-09', 'Alpa', ''),
(44, 7, '2026-11-09', 'Alpa', ''),
(45, 5, '2026-11-09', 'Alpa', ''),
(46, 9, '2026-11-09', 'Hadir', ''),
(47, 12, '2026-11-09', 'Alpa', ''),
(48, 10, '2026-11-09', 'Alpa', ''),
(49, 13, '2026-11-09', 'Hadir', ''),
(50, 4, '2026-11-09', 'Hadir', ''),
(51, 11, '2026-11-09', 'Alpa', ''),
(72, 8, '2026-11-10', 'Alpa', ''),
(73, 6, '2026-11-10', 'Alpa', ''),
(74, 7, '2026-11-10', 'Alpa', ''),
(75, 5, '2026-11-10', 'Alpa', ''),
(76, 9, '2026-11-10', 'Hadir', ''),
(77, 12, '2026-11-10', 'Alpa', ''),
(78, 10, '2026-11-10', 'Hadir', ''),
(79, 13, '2026-11-10', 'Hadir', ''),
(80, 4, '2026-11-10', 'Hadir', ''),
(81, 11, '2026-11-10', 'Alpa', ''),
(82, 8, '2026-11-11', 'Hadir', ''),
(83, 6, '2026-11-11', 'Alpa', ''),
(84, 7, '2026-11-11', 'Hadir', ''),
(85, 5, '2026-11-11', 'Hadir', ''),
(86, 9, '2026-11-11', 'Hadir', ''),
(87, 12, '2026-11-11', 'Hadir', ''),
(88, 10, '2026-11-11', 'Hadir', ''),
(89, 13, '2026-11-11', 'Hadir', ''),
(90, 4, '2026-11-11', 'Hadir', ''),
(91, 11, '2026-11-11', 'Hadir', ''),
(102, 8, '2026-11-12', 'Hadir', ''),
(103, 6, '2026-11-12', 'Alpa', ''),
(104, 7, '2026-11-12', 'Hadir', ''),
(105, 5, '2026-11-12', 'Alpa', ''),
(106, 9, '2026-11-12', 'Hadir', ''),
(107, 12, '2026-11-12', 'Hadir', ''),
(108, 10, '2026-11-12', 'Hadir', ''),
(109, 13, '2026-11-12', 'Hadir', ''),
(110, 4, '2026-11-12', 'Hadir', ''),
(111, 11, '2026-11-12', 'Hadir', ''),
(202, 8, '2026-11-16', 'Alpa', ''),
(203, 6, '2026-11-16', 'Alpa', ''),
(204, 7, '2026-11-16', 'Alpa', ''),
(205, 5, '2026-11-16', 'Alpa', ''),
(206, 9, '2026-11-16', 'Alpa', ''),
(207, 12, '2026-11-16', 'Alpa', ''),
(208, 10, '2026-11-16', 'Alpa', ''),
(209, 13, '2026-11-16', 'Hadir', ''),
(210, 4, '2026-11-16', 'Hadir', ''),
(211, 11, '2026-11-16', 'Alpa', ''),
(212, 8, '2026-11-24', 'Hadir', ''),
(213, 6, '2026-11-24', 'Hadir', ''),
(214, 7, '2026-11-24', 'Hadir', ''),
(215, 5, '2026-11-24', 'Hadir', ''),
(216, 9, '2026-11-24', 'Hadir', ''),
(217, 12, '2026-11-24', 'Hadir', ''),
(218, 10, '2026-11-24', 'Izin', ''),
(219, 13, '2026-11-24', 'Hadir', ''),
(220, 4, '2026-11-24', 'Sakit', ''),
(221, 11, '2026-11-24', 'Hadir', '');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama`, `kelas`) VALUES
(4, '1004', 'RIKY', 'XII RPL'),
(5, '2947', 'FATUR', 'XII RPL'),
(6, '3643', 'DANDI', 'XII RPL'),
(7, '3543', 'DIDA', 'XII RPL'),
(8, '9457', 'ADIT', 'XII RPL'),
(9, '3465', 'HAFIZ', 'XII RPL'),
(10, '3463', 'PUTRA', 'XII RPL'),
(11, '3254', 'SANDY', 'XII RPL'),
(12, '3252', 'KEVIN', 'XII RPL'),
(13, '2543', 'REYFAN', 'XII RPL');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'riky', '$2y$10$FQqQiY9UlynVD1RJJDxp.O9aeQf1HxrB.BAEWntIYFVOgY9PZeHOC');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_absensi` (`siswa_id`,`tanggal`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=222;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
