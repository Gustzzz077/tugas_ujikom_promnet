-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 12:27 PM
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
-- Database: `perpustakaan_anggrek`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `nama penulis` varchar(100) NOT NULL,
  `jumlah halaman` varchar(100) NOT NULL,
  `genre buku` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `judul`, `nama penulis`, `jumlah halaman`, `genre buku`, `gambar`) VALUES
(1, 'kepada gema', 'Andi Pratama', '10', 'Action', 'kepada gema.jpg'),
(2, 'beep, beep, maisy', 'Budi Santoso', '100', 'Fantasy', 'beep, beep, maisy.jpg'),
(3, 'bung karno', 'Citra Lestari', '200', 'romance', 'bung karno.jpg'),
(4, 'harry potter', 'Dewi Anjani', '100', 'sejarah', 'harry potter.jpg'),
(5, 'homlees', 'Eko Nugroho', '50', 'horor', 'homlees.jpg'),
(6, 'ketika cinta harus selamanya', 'Fitri Handayani', '60', 'Action', 'ketika cinta harus selamanya.jpg'),
(7, 'lingon', 'Gilang Saputra', '70', 'Misteri', 'lingon.jpg'),
(8, 'negeri para bedebah', 'Hana Puspita', '500', 'Fantasy', 'negeri para bedebah.jpg'),
(9, 'the little prince', 'Irwan Setiawan', '11', 'Horor', 'teh little prince.jpg'),
(10, 'gerakan rakyat', 'Joko Susanto', '100', 'sejarah', 'gerakan rakyat.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
