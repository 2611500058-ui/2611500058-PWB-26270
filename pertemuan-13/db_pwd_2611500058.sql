-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 07:19 AM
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
-- Database: `db_pwd_2611500058`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontak_2611500058`
--

CREATE TABLE `tbl_kontak_2611500058` (
  `id` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `semester` tinyint DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis_pesan` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `minat` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `prodi` varchar(5) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pesan` varchar(300) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kontak_2611500058`
--

INSERT INTO `tbl_kontak_2611500058` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
(1, 'Budi', 'budi@example.com', 5, '2026-10-11', 'Saran', 'CSS', 'TTI', 'Tampilan bagus'),
(2, 'Anggi Kharisma', 'anggi@example.com', 1, '2026-11-15', 'saran', 'HTML, CSS', 'TI', 'Saya sedang belajar pemrograman web dasar.'),
(3, 'andi gokil', 'asdaaaaasda@gmail.com', 4, '2026-11-24', 'pertanyaan', 'HTML', 'SI', 'aaaa'),
(4, 'aadadad', 'asdaaaaasda@gmail.com', 4, '2026-12-03', 'pertanyaan', 'HTML', 'TI', 'acacacasc');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_kontak_2611500058`
--
ALTER TABLE `tbl_kontak_2611500058`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kontak_2611500058`
--
ALTER TABLE `tbl_kontak_2611500058`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
