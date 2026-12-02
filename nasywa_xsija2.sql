-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 01:55 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujian_24nasywa`
--

-- --------------------------------------------------------

--
-- Table structure for table `nasywa_xsija2`
--

CREATE TABLE `nasywa_xsija2` (
  `no` int(5) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `kompetensi` varchar(20) NOT NULL,
  `nis` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tahun_angkatan` int(5) NOT NULL,
  `file_foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `nasywa_xsija2`
--

INSERT INTO `nasywa_xsija2` (`no`, `kode`, `kompetensi`, `nis`, `nama`, `tahun_angkatan`, `file_foto`) VALUES
(2, 'k01', 'SIJA', '1001002', 'Raka', 2024, 'ijinadik.jpeg'),
(3, 'k02', 'TKJ', '10021001', 'Dani', 2024, 'ayanale.jpeg'),
(4, 'k03', 'RPL', '10021001', 'Suhendi', 2024, 'ayanale.jpeg'),
(6, 'k01', 'SIJA', '100345002', 'narskuy', 2025, 'roblok.jpg'),
(7, 'k01', 'SIJA', 'h', 'y', 0, 'roblok1.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `nasywa_xsija2`
--
ALTER TABLE `nasywa_xsija2`
  ADD PRIMARY KEY (`no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `nasywa_xsija2`
--
ALTER TABLE `nasywa_xsija2`
  MODIFY `no` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
