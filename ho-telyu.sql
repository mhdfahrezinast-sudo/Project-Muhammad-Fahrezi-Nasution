-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2026 at 02:42 PM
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
-- Database: `ho-telyu`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Super Administrator', 'admin@hotelyu.com', '$2y$10$AkNrwF34LH3yfCK3x2iUpeAfEj5lW0q0qvnCMMJEhjHbP7mVBJUL.');

-- --------------------------------------------------------

--
-- Table structure for table `detail_reservasi`
--

CREATE TABLE `detail_reservasi` (
  `id_detail` int(11) NOT NULL,
  `id_reservasi` int(11) DEFAULT NULL,
  `id_kamar` int(11) DEFAULT NULL,
  `harga_saat_itu` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_reservasi`
--

INSERT INTO `detail_reservasi` (`id_detail`, `id_reservasi`, `id_kamar`, `harga_saat_itu`) VALUES
(5, 5, 1, 350000),
(6, 6, 4, 550000),
(7, 7, 1, 350000),
(8, 8, 2, 350000),
(9, 9, 1, 350000),
(10, 10, 1, 350000),
(11, 11, 1, 350000);

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_hotel`
--

CREATE TABLE `fasilitas_hotel` (
  `id_fasilitas` int(11) NOT NULL,
  `nama_fasilitas` varchar(100) NOT NULL,
  `ikon` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fasilitas_hotel`
--

INSERT INTO `fasilitas_hotel` (`id_fasilitas`, `nama_fasilitas`, `ikon`, `deskripsi`, `gambar`) VALUES
(1, 'Infinity Pool', 'pool', 'Kolam renang tanpa tepi dengan pemandangan lanskap kota yang memukau. Tempat sempurna untuk bersantai.', 'infinity-pool.jpg'),
(2, 'High-Speed Wi-Fi', 'wifi', 'Tetap terhubung tanpa hambatan. Akses internet nirkabel berkecepatan tinggi tersedia di seluruh area hotel.', 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=500&q=80'),
(3, 'Modern Gym', 'fitness_center', 'Pusat kebugaran modern yang buka 24 jam. Dilengkapi dengan peralatan premium terbaru untuk latihan Anda.', 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=500&q=80'),
(4, 'Spa & Massage', 'spa', 'Manjakan diri Anda dengan layanan spa premium kami untuk memulihkan energi setelah seharian beraktivitas.', 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=500&q=80'),
(5, 'Restaurant', 'restaurant', 'Nikmati hidangan lokal dan internasional yang disajikan oleh koki berbintang kami.', 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=500&q=80'),
(6, 'Meeting Room', 'meeting_room', 'Ruang pertemuan yang nyaman dan dilengkapi fasilitas lengkap untuk kebutuhan bisnis Anda.', 'https://images.unsplash.com/photo-1549109926-58f039549485?auto=format&fit=crop&w=500&q=80');

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int(11) NOT NULL,
  `nomor_kamar` varchar(10) DEFAULT NULL,
  `id_tipe` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id_kamar`, `nomor_kamar`, `id_tipe`, `status`, `gambar`) VALUES
(1, '101', 1, 1, 'single1.jpg'),
(2, '102', 1, 1, 'single2.jpg'),
(3, '103', 1, 1, 'single3.jpg'),
(4, '201', 2, 1, 'double1.jpg'),
(5, '202', 2, 1, 'double2.jpg'),
(6, '203', 2, 1, 'double3.jpg'),
(10, '104', 1, 1, 'single4.jpg'),
(17, '204', 2, 1, '1781575839_download (7).jpg'),
(18, '105', 1, 1, '1781575864_download (7).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nomor_telepon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `email`, `password`, `nomor_telepon`) VALUES
(1, 'Muhammad Fahrezi Nasution', 'mhd.fahrezinast@gmail.com', '$2y$10$JU7qVyPGq4sb59FiOvDOK.Fv3hgmdT0OOlcfWCi5TZYW4HvljHFAS', '085761464600'),
(2, 'Fahrezi', 'rezimuhammad3@gmail.com', '$2y$10$MEQPr4rN13K0ZEt5mz2khOFhS6Dt8StkphQ/Df7dcLjMK2.DdbcXO', '0812418515');

-- --------------------------------------------------------

--
-- Table structure for table `pesan_bantuan`
--

CREATE TABLE `pesan_bantuan` (
  `id_pesan` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subjek` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesan_bantuan`
--

INSERT INTO `pesan_bantuan` (`id_pesan`, `nama`, `email`, `subjek`, `pesan`, `tanggal`) VALUES
(1, 'Bianddd', 'rezimuhammad3@gmail.com', 'Pertanyaan Reservasi', 'Tes Tes', '2026-06-15 13:49:24'),
(2, 'asda', 'asda@m.do', 'Pertanyaan Reservasi', 'adada', '2026-06-16 08:14:13');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `nama_tamu` varchar(100) DEFAULT NULL,
  `email_tamu` varchar(100) DEFAULT NULL,
  `telepon_tamu` varchar(15) DEFAULT NULL,
  `tanggal_booking` datetime DEFAULT current_timestamp(),
  `tanggal_check_in` date DEFAULT NULL,
  `tanggal_check_out` date DEFAULT NULL,
  `total_bayar` int(11) DEFAULT NULL,
  `status_pembayaran` varchar(30) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status_reservasi` varchar(20) NOT NULL DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `id_pelanggan`, `nama_tamu`, `email_tamu`, `telepon_tamu`, `tanggal_booking`, `tanggal_check_in`, `tanggal_check_out`, `total_bayar`, `status_pembayaran`, `metode_pembayaran`, `status_reservasi`) VALUES
(5, 1, 'Bian Dwi Rizky', 'biand13@gmail.com', '0812345678', '2026-06-13 18:58:36', '2026-06-13', '2026-06-14', 350000, 'Lunas', 'Cash', 'Selesai'),
(6, 1, 'Muhammad Fahrezi Nasution', 'mhd.fahrezinast@gmail.com', '085761464600', '2026-06-13 21:00:39', '2026-06-13', '2026-06-25', 6600000, 'Lunas', 'Cash', 'Selesai'),
(7, 1, 'Muhammad Fahrezi Nasution', 'mhd.fahrezinast@gmail.com', '085761464600', '2026-06-15 09:22:41', '2026-06-15', '2026-06-17', 700000, 'Lunas', 'Cash', 'Selesai'),
(8, 1, 'Muhammad Fahrezi Nasution', 'mhd.fahrezinast@gmail.com', '085761464600', '2026-06-15 13:30:38', '2026-06-16', '2026-06-25', 3150000, 'Lunas', 'Cash', 'Selesai'),
(9, 1, 'Muhammad Fahrezi Nasution', 'mhd.fahrezinast@gmail.com', '0812345678', '2026-06-16 09:34:19', '2026-06-16', '2026-06-18', 700000, 'Belum Dibayar', 'Cash', 'Batal'),
(10, 1, 'Muhammad Fahrezi Nasution', 'mhd.fahrezinast@gmail.com', '0812345678', '2026-06-16 09:34:53', '2026-06-16', '2026-06-18', 700000, 'Lunas', 'Cash', 'Selesai'),
(11, 1, 'Muhammad Fahrezi Nasution', 'mhd.fahrezinast@gmail.com', '085761464600', '2026-06-16 09:47:19', '2026-06-16', '2026-06-18', 700000, 'Lunas', 'Cash', 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `tipe_kamar`
--

CREATE TABLE `tipe_kamar` (
  `id_tipe` int(11) NOT NULL,
  `nama_tipe` varchar(50) DEFAULT NULL,
  `harga_per_malam` int(11) DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `kapasitas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tipe_kamar`
--

INSERT INTO `tipe_kamar` (`id_tipe`, `nama_tipe`, `harga_per_malam`, `fasilitas`, `kapasitas`) VALUES
(1, 'Single', 350000, 'WiFi, AC, TV, Kamar Mandi Dalam, Air Mineral', 1),
(2, 'Double', 550000, 'WiFi, AC, TV, Kamar Mandi Dalam, Air Mineral, Breakfast', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `detail_reservasi`
--
ALTER TABLE `detail_reservasi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_reservasi` (`id_reservasi`),
  ADD KEY `id_kamar` (`id_kamar`);

--
-- Indexes for table `fasilitas_hotel`
--
ALTER TABLE `fasilitas_hotel`
  ADD PRIMARY KEY (`id_fasilitas`);

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`),
  ADD UNIQUE KEY `nomor_kamar` (`nomor_kamar`),
  ADD KEY `id_tipe` (`id_tipe`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pesan_bantuan`
--
ALTER TABLE `pesan_bantuan`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  ADD PRIMARY KEY (`id_tipe`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_reservasi`
--
ALTER TABLE `detail_reservasi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `fasilitas_hotel`
--
ALTER TABLE `fasilitas_hotel`
  MODIFY `id_fasilitas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesan_bantuan`
--
ALTER TABLE `pesan_bantuan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  MODIFY `id_tipe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_reservasi`
--
ALTER TABLE `detail_reservasi`
  ADD CONSTRAINT `detail_reservasi_ibfk_1` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_reservasi_ibfk_2` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `kamar`
--
ALTER TABLE `kamar`
  ADD CONSTRAINT `kamar_ibfk_1` FOREIGN KEY (`id_tipe`) REFERENCES `tipe_kamar` (`id_tipe`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
