-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2026 at 06:35 PM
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
  `nama_kandang` varchar(100) DEFAULT NULL,
  `kapasitas` int(11) DEFAULT NULL,
  `lokasi` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `kode_kandang` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kandang`
--

INSERT INTO `kandang` (`id`, `nama_kandang`, `kapasitas`, `lokasi`, `status`, `kode_kandang`) VALUES
(1, 'Kandang A', 100, 'Ubud', 'aktif', 'KD-001');

-- --------------------------------------------------------

--
-- Table structure for table `keuangan`
--

CREATE TABLE `keuangan` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `arus_kas` enum('Masuk','Keluar') DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `qty` decimal(10,2) DEFAULT NULL,
  `satuan` varchar(50) DEFAULT NULL,
  `harga_satuan` bigint(20) DEFAULT NULL,
  `total_nominal` bigint(20) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keuangan`
--

INSERT INTO `keuangan` (`id`, `tanggal`, `arus_kas`, `kategori`, `qty`, `satuan`, `harga_satuan`, `total_nominal`, `keterangan`) VALUES
(1, '2026-05-12', 'Masuk', 'Penjualan Telur', 4.00, 'Kg', 5000, 20000, '');

-- --------------------------------------------------------

--
-- Table structure for table `pakan`
--

CREATE TABLE `pakan` (
  `id` int(11) NOT NULL,
  `nama_pakan` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `stok` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pakan`
--

INSERT INTO `pakan` (`id`, `nama_pakan`, `kategori`, `stok`) VALUES
(2, 'Pakan B', 'Starter', 16),
(3, 'Pakan B', 'Starter', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id` int(11) NOT NULL,
  `id_pakan` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `harga` bigint(20) DEFAULT NULL,
  `total` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembelian`
--

INSERT INTO `pembelian` (`id`, `id_pakan`, `tanggal`, `qty`, `harga`, `total`) VALUES
(1, 2, '2026-05-12', 20, 5000, 100000);

-- --------------------------------------------------------

--
-- Table structure for table `penggunaan_pakan`
--

CREATE TABLE `penggunaan_pakan` (
  `id` int(11) NOT NULL,
  `id_pakan` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penggunaan_pakan`
--

INSERT INTO `penggunaan_pakan` (`id`, `id_pakan`, `tanggal`, `qty`, `keterangan`) VALUES
(1, 2, '2026-05-12', 5, 'Untuk Kandang A ');

-- --------------------------------------------------------

--
-- Table structure for table `produksi`
--

CREATE TABLE `produksi` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `id_kandang` int(11) DEFAULT NULL,
  `jumlah_ayam_aktif` int(11) DEFAULT NULL,
  `jumlah_telur` int(11) DEFAULT NULL,
  `hdp` decimal(5,2) DEFAULT NULL,
  `reject_telur` int(11) DEFAULT NULL,
  `mortalitas_harian` int(11) DEFAULT NULL,
  `pemakaian_pakan` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produksi`
--

INSERT INTO `produksi` (`id`, `tanggal`, `id_kandang`, `jumlah_ayam_aktif`, `jumlah_telur`, `hdp`, `reject_telur`, `mortalitas_harian`, `pemakaian_pakan`) VALUES
(1, '2026-05-12', 1, 50, 70, 140.00, 12, 12, 20.00),
(8, '2026-05-13', 1, 20, 25, 125.00, 2, 30, 2.00),
(9, '2026-05-14', 1, 25, 25, 100.00, 2, 0, 10.00);

-- --------------------------------------------------------

--
-- Table structure for table `rencana_pakan`
--

CREATE TABLE `rencana_pakan` (
  `id` int(11) NOT NULL,
  `id_pakan` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stok`
--

CREATE TABLE `stok` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `qty` int(11) DEFAULT 0,
  `satuan` varchar(20) DEFAULT NULL,
  `stok_minimum` int(11) DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Andrian Suherman', 'Admin', '21232f297a57a5a743894a0e4a801fc3', 'staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kandang`
--
ALTER TABLE `kandang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kandang` (`kode_kandang`);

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
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pakan` (`id_pakan`);

--
-- Indexes for table `penggunaan_pakan`
--
ALTER TABLE `penggunaan_pakan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pakan` (`id_pakan`);

--
-- Indexes for table `produksi`
--
ALTER TABLE `produksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kandang` (`id_kandang`);

--
-- Indexes for table `rencana_pakan`
--
ALTER TABLE `rencana_pakan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pakan` (`id_pakan`);

--
-- Indexes for table `stok`
--
ALTER TABLE `stok`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keuangan`
--
ALTER TABLE `keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pakan`
--
ALTER TABLE `pakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `penggunaan_pakan`
--
ALTER TABLE `penggunaan_pakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produksi`
--
ALTER TABLE `produksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `rencana_pakan`
--
ALTER TABLE `rencana_pakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stok`
--
ALTER TABLE `stok`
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
-- Constraints for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD CONSTRAINT `pembelian_ibfk_1` FOREIGN KEY (`id_pakan`) REFERENCES `pakan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `penggunaan_pakan`
--
ALTER TABLE `penggunaan_pakan`
  ADD CONSTRAINT `penggunaan_pakan_ibfk_1` FOREIGN KEY (`id_pakan`) REFERENCES `pakan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `produksi`
--
ALTER TABLE `produksi`
  ADD CONSTRAINT `fk_kandang` FOREIGN KEY (`id_kandang`) REFERENCES `kandang` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `rencana_pakan`
--
ALTER TABLE `rencana_pakan`
  ADD CONSTRAINT `rencana_pakan_ibfk_1` FOREIGN KEY (`id_pakan`) REFERENCES `pakan` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
