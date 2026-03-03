-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2026 at 12:03 PM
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
-- Database: `nagatomi`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(11) NOT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `harga` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id`, `id_pesanan`, `id_produk`, `jumlah`, `harga`) VALUES
(7, 20, 1, 2, 35000.00),
(8, 20, 2, 1, 78000.00),
(9, 20, 3, 3, 49000.00),
(10, 20, 4, 1, 67000.00),
(11, 20, 5, 2, 45000.00),
(12, 22, 2, 1, 78000.00),
(13, 23, 2, 2, 78000.00),
(14, 24, 4, 1, 67000.00),
(15, 24, 3, 1, 49000.00),
(16, 25, 3, 1, 49000.00);

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keranjang`
--

INSERT INTO `keranjang` (`id`, `user_id`, `produk_id`, `jumlah`) VALUES
(1, 1, 1, 2),
(2, 1, 3, 1),
(3, 2, 2, 1),
(4, 2, 4, 2),
(5, 1, 3, 1),
(6, 1, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id` int(11) NOT NULL,
  `nama_metode` varchar(100) DEFAULT NULL,
  `tipe` enum('transfer','cod','qris','ewallet') DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `nomor_rekening` varchar(100) DEFAULT NULL,
  `atas_nama` varchar(100) DEFAULT NULL,
  `instruksi` text DEFAULT NULL,
  `is_aktif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id`, `nama_metode`, `tipe`, `bank`, `nomor_rekening`, `atas_nama`, `instruksi`, `is_aktif`) VALUES
(1, 'Transfer BCA', 'transfer', 'BCA', '1234567890', 'PT Nagatomi', 'Transfer ke BCA 1234567890 a.n. PT Nagatomi', 1),
(2, 'QRIS (Scan All Payment)', 'qris', NULL, NULL, NULL, 'Silakan scan QR code berikut untuk melakukan pembayaran.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal_pesan` date DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `status` enum('pending','dibayar','dikirim','selesai') DEFAULT 'pending',
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `waktu_dibuat` datetime DEFAULT current_timestamp(),
  `metode_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `user_id`, `tanggal_pesan`, `total`, `status`, `nama`, `alamat`, `telepon`, `email`, `waktu_dibuat`, `metode_id`) VALUES
(16, 1, '2025-06-13', 78000, 'pending', 'kezia', 'tinjomoyo', '082133424529', 'santozpakez07@gmail.com', '2025-06-13 20:17:24', NULL),
(17, 1, '2025-06-13', 49000, 'pending', 'kezia', 'tinjomoyo', '082133424529', 'santozpakez07@gmail.com', '2025-06-13 20:28:20', NULL),
(20, 1, '2025-06-13', 0, 'pending', 'Contoh User', 'Alamat Contoh', '08123456789', 'contoh@email.com', '2025-06-13 20:32:43', NULL),
(22, 2, '2025-06-13', 78000, 'pending', 'Tono', 'jagalan', '082133424529', 'fano@gmail.com', '2025-06-13 20:51:49', NULL),
(23, 2, '2025-06-13', 156000, 'pending', 'bagus', 'mlatiharjo', '8325705285730', 'fano@gmail.com', '2025-06-13 21:12:31', 1),
(24, 2, '2025-06-15', 116000, 'pending', 'fano', 'mawar', '082133424529', 'fano@gmail.com', '2025-06-15 22:25:20', 2),
(25, 2, '2025-06-15', 49000, 'pending', 'fano', 'mawar', '082133424529', 'fano@gmail.com', '2025-06-15 22:26:32', 2);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `stok`, `deskripsi`, `gambar`, `kategori`) VALUES
(1, 'Botol Susu BPA-Free', 35000, 20, 'Botol susu anti tumpah, aman untuk bayi usia 0-12 bulan.', 'botol_susu.jpg', 'Botol Susu'),
(2, 'Popok Bayi Ukuran M', 78000, 50, 'Popok bayi ukuran M isi 40, lembut dan cepat menyerap.', 'popok_m.jpg', 'Popok'),
(3, 'Pakaian Bayi Lengan Panjang', 49000, 30, 'Baju bayi lengan panjang katun premium, nyaman dan adem.', 'baju_lengan_panjang.jpg', 'Pakaian'),
(4, 'Mainan Edukasi Warna-Warni', 67000, 15, 'Mainan edukatif untuk merangsang motorik dan warna anak.', 'mainan_edukasi.jpg', 'Mainan'),
(5, 'Selimut Bayi Polos', 45000, 25, 'Selimut bayi halus dan hangat, cocok untuk tidur malam.', 'selimut_bayi.jpg', 'Pakaian');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `level` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `email`, `level`) VALUES
(1, NULL, 'santoz', '$2y$10$1gfdLDH/kNMETwD.S2dkCu7SRrpljpB6oit.yOgmYxuRTOldD2zia', 'santozpakez07@gmail.com', 'user'),
(2, NULL, 'fano', '$2y$10$M45pCWexepI/EAAKwVgofe1EwIXIkp53xQ705lkn5L1TUpHy0Kpk2', 'fano@gmail.com', 'user'),
(6, NULL, 'bagus', '$2y$10$jycoEPubrS8p.Joha5DHY.qVcCPjzvLxNqOEMizpVzjKlBgMo8KwG', 'bagus@gmail.com', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `detail_pesanan_ibfk_1` (`id_pesanan`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id`);

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`);

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
