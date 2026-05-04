-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2026 at 10:08 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `peternakan`
--

-- --------------------------------------------------------

--
-- Table structure for table `kandang`
--

CREATE TABLE `kandang` (
  `id` int(11) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `nama_kandang` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kandang`
--

INSERT INTO `kandang` (`id`, `lokasi`, `nama_kandang`) VALUES
(1, 'Ubud', 'Kandang A'),
(2, 'Gianyar ', 'Kandang B'),
(3, 'Pantai Kuta', 'Kandang C');

-- --------------------------------------------------------

--
-- Table structure for table `keuangan`
--

CREATE TABLE `keuangan` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` enum('masuk','keluar') DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `status` enum('lunas','belum') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keuangan`
--

INSERT INTO `keuangan` (`id`, `tanggal`, `jenis`, `jumlah`, `keterangan`, `qty`, `status`) VALUES
(1, '2026-04-18', 'masuk', 100000, 'Jual Telur ', NULL, NULL),
(2, '2026-04-18', 'keluar', 20000, 'Biaya Transport', NULL, NULL),
(3, '2026-04-18', 'keluar', 20000, 'Biaya Transport', 0, ''),
(4, '2026-04-25', 'masuk', 20000, 'Jual Telur ', 9, 'lunas');

-- --------------------------------------------------------

--
-- Table structure for table `pakan`
--

CREATE TABLE `pakan` (
  `id` int(11) NOT NULL,
  `stok` float DEFAULT NULL,
  `nama_pakan` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pakan`
--

INSERT INTO `pakan` (`id`, `stok`, `nama_pakan`, `kategori`) VALUES
(2, 9, 'tes', 'Starter');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `departemen` varchar(50) NOT NULL,
  `posisi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nama`, `departemen`, `posisi`) VALUES
(1, 'Andrian Suherman', 'IT', 'Junior IT');

-- --------------------------------------------------------

--
-- Table structure for table `pembelian_pakan`
--

CREATE TABLE `pembelian_pakan` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `id_pakan` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembelian_pakan`
--

INSERT INTO `pembelian_pakan` (`id`, `tanggal`, `id_pakan`, `qty`, `harga`, `total`) VALUES
(1, '2026-04-17', 2, 2, 50000, 100000),
(2, '2026-04-18', 2, 9, 5000, 45000);

-- --------------------------------------------------------

--
-- Table structure for table `penggunaan_pakan`
--

CREATE TABLE `penggunaan_pakan` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `id_kandang` int(11) DEFAULT NULL,
  `id_pakan` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penggunaan_pakan`
--

INSERT INTO `penggunaan_pakan` (`id`, `tanggal`, `id_kandang`, `id_pakan`, `qty`) VALUES
(1, '2026-04-18', 2, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `produksi`
--

CREATE TABLE `produksi` (
  `id` int(11) NOT NULL,
  `id_kandang` int(11) DEFAULT NULL,
  `jumlah_telur` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produksi`
--

INSERT INTO `produksi` (`id`, `id_kandang`, `jumlah_telur`, `tanggal`, `grade`, `harga`) VALUES
(12, 1, 10, '2026-04-17', 'A', 5000),
(13, 2, 90, '2026-04-18', 'A', 50000),
(14, 2, 20, '2026-04-17', 'B', 5000),
(15, 3, 20, '2026-04-16', 'C', 4000);

-- --------------------------------------------------------

--
-- Table structure for table `rencana_pakan`
--

CREATE TABLE `rencana_pakan` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `id_kandang` int(11) DEFAULT NULL,
  `id_pakan` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rencana_pakan`
--

INSERT INTO `rencana_pakan` (`id`, `tanggal`, `id_kandang`, `id_pakan`, `jumlah`) VALUES
(1, '2026-04-18', 1, 2, 20);

-- --------------------------------------------------------

--
-- Table structure for table `ternak`
--

CREATE TABLE `ternak` (
  `id` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'hidup'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`) VALUES
(1, 'Andrian Suherman', 'Admin', '$2y$10$7qp1Ss4anFMV83STgSXlOeGEyZuIuCdDo.sRF7lwbIj9JptwzR2l.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kandang`
--
ALTER TABLE `kandang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keuangan`
--
ALTER TABLE `keuangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pakan`
--
ALTER TABLE `pakan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembelian_pakan`
--
ALTER TABLE `pembelian_pakan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pakan` (`id_pakan`);

--
-- Indexes for table `penggunaan_pakan`
--
ALTER TABLE `penggunaan_pakan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kandang` (`id_kandang`),
  ADD KEY `id_pakan` (`id_pakan`);

--
-- Indexes for table `produksi`
--
ALTER TABLE `produksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kandang` (`id_kandang`);

--
-- Indexes for table `rencana_pakan`
--
ALTER TABLE `rencana_pakan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kandang` (`id_kandang`),
  ADD KEY `id_pakan` (`id_pakan`);

--
-- Indexes for table `ternak`
--
ALTER TABLE `ternak`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `kandang`
--
ALTER TABLE `kandang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `keuangan`
--
ALTER TABLE `keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pakan`
--
ALTER TABLE `pakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pembelian_pakan`
--
ALTER TABLE `pembelian_pakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `penggunaan_pakan`
--
ALTER TABLE `penggunaan_pakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produksi`
--
ALTER TABLE `produksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `rencana_pakan`
--
ALTER TABLE `rencana_pakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ternak`
--
ALTER TABLE `ternak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembelian_pakan`
--
ALTER TABLE `pembelian_pakan`
  ADD CONSTRAINT `pembelian_pakan_ibfk_1` FOREIGN KEY (`id_pakan`) REFERENCES `pakan` (`id`);

--
-- Constraints for table `penggunaan_pakan`
--
ALTER TABLE `penggunaan_pakan`
  ADD CONSTRAINT `penggunaan_pakan_ibfk_1` FOREIGN KEY (`id_kandang`) REFERENCES `kandang` (`id`),
  ADD CONSTRAINT `penggunaan_pakan_ibfk_2` FOREIGN KEY (`id_pakan`) REFERENCES `pakan` (`id`);

--
-- Constraints for table `produksi`
--
ALTER TABLE `produksi`
  ADD CONSTRAINT `produksi_ibfk_1` FOREIGN KEY (`id_kandang`) REFERENCES `kandang` (`id`);

--
-- Constraints for table `rencana_pakan`
--
ALTER TABLE `rencana_pakan`
  ADD CONSTRAINT `rencana_pakan_ibfk_1` FOREIGN KEY (`id_kandang`) REFERENCES `kandang` (`id`),
  ADD CONSTRAINT `rencana_pakan_ibfk_2` FOREIGN KEY (`id_pakan`) REFERENCES `pakan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
