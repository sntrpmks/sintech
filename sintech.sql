-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Bulan Mei 2025 pada 01.52
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sintech`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `produk_id`, `qty`, `subtotal`) VALUES
(44, 33, 2, 1, 254000),
(45, 33, 3, 1, 477000),
(46, 34, 2, 1, 254000),
(47, 34, 3, 1, 477000),
(48, 35, 2, 1, 254000),
(49, 36, 2, 1, 254000),
(50, 36, 3, 1, 477000),
(51, 36, 4, 2, 125600),
(52, 36, 6, 1, 800000),
(53, 36, 9, 1, 400000),
(54, 36, 13, 1, 478000),
(55, 36, 8, 1, 2200000),
(56, 37, 17, 1, 4960000),
(57, 38, 22, 1, 1136000),
(58, 39, 18, 1, 310000),
(59, 39, 19, 1, 439000),
(60, 40, 25, 4, 988000),
(61, 41, 20, 1, 49000),
(62, 42, 23, 1, 975000),
(63, 43, 22, 1, 1136000),
(64, 43, 18, 1, 310000),
(65, 43, 23, 1, 975000),
(66, 43, 25, 2, 494000),
(67, 43, 24, 1, 450000),
(68, 43, 21, 1, 1159000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` varchar(30) DEFAULT 'lainnya'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama`, `harga`, `stok`, `gambar`, `kategori`) VALUES
(2, 'Intel Core i5 3470', 254000, 7, 'corei53470.jpeg', 'Processor'),
(3, 'ASUS LGA 1155 B75M-PLUS Motherboard LGA 1155 DDR3 32GB Intel B75 Systemboard SATA', 477000, 14, '4734c6c4bfe440ed19e08d384047d773.jpeg', 'Motherboard'),
(4, 'Samsung RAM Desktop PC 4GB DDR3 PC3-12800', 62800, 26, '828832_58e14b21-13f2-4cf3-bcbb-dafd8029dbd2_500_500.jpg', 'RAM'),
(6, 'Digital Alliance PSU 500W 80 Plus Gold Power Supply - Main Power 24 pin Voltage 220V & Frequency 50H', 800000, 7, '70e3a93fe471b30f2d570a11361ed901.jpg', 'Power Supply'),
(7, 'Gigabyte Geforce GTX 1050 Ti 4GB GV-N105TD5-4GD Graphic Cards', 1850000, 17, '91wSunpXgpL._AC_UF894,1000_QL80_.jpg', 'Graphics Card'),
(8, 'Gigabyte AORUS GeForce GTX 1650 D6 OC 4G NVIDIA 4 GB GDDR6', 2200000, 10, '1650.jpg', 'Graphics Card'),
(9, 'Casing Armaggeddon TRON 1X m-ATX RGB Front Panel - Case TRON 1X - BLACK', 400000, 36, 'armaggeddon.jpg', 'Casing'),
(10, 'ASUS H81M-A Intel H81 LGA 1150 (Soket H3)', 425000, 18, 'lga1150.jpg', 'Motherboard'),
(11, 'Intel Core i3 10100F 3.6GHz 4 Core 8 Thread Comet Lake - LGA1200', 1020000, 24, 'i3gen10.jpg', 'Processor'),
(12, 'SSD RX7 128GB', 174000, 38, 'rx7128gb.jpg', 'Storage'),
(13, 'V-GeN Solid State Drive 512GB SATA 3 2,5\" ', 478000, 36, 'vgen512gb.jpg', 'storage'),
(14, 'WD Blue SN5000 SSD 2TB PCIe Gen4 NVMe M.2 2280', 2467000, 13, 'wdblue1tb.jpg', 'Storage'),
(15, 'Gigabyte B560M DS3H V2 LGA 1200 Micro-ATX Motherboard, microATX, Chipset Intel B560', 1455000, 28, 'lga1200gigabyte.jpg', 'Motherboard'),
(16, 'KINGSTON HYPERX FURY GAMING DDR3 8GB 1600MHz 12800', 117000, 38, '8gbkingston.jpg', 'RAM'),
(17, 'MSI RTX3080 10G Gaming Z TRIO GDDR6X', 4960000, 7, 'rtx3080msi.jpg', 'Graphics Card'),
(18, 'Windows 10 Pro Original License Key Lisensi Lifetime', 310000, 38, 'win10.jpg', 'Software'),
(19, 'Windows 11 Pro Original License Key Lisensi Lifetime', 439000, 55, 'microsoft_windows_11_pro_original_license_key_lisensi_full01_kv391imv.jpeg', 'Software'),
(20, 'Deepcool Dm9 1.5gr Professional Grade Thermal Paste', 49000, 65, 'deepcooltherml.jpg', 'Lainnya'),
(21, 'Acer V950W White Tempered Glass | Casing PC ATX', 1159000, 22, 'casing acer.jpg', 'Casing'),
(22, 'AMD Ryzen 3 3200G 4-Core 3.6GHz Radeon Vega 8 Graphics (Socket AM4)', 1136000, 33, '3200g.jpg', 'Processor'),
(23, 'Asus Prime A520M-K Socket AM4 DDR4 M-ATX Support Ryzen 3000, Ryzen 4000, Ryzen 5000	', 975000, 32, 'asusprime.jpg', 'Motherboard'),
(24, 'Corsair Vs450 Watt 80 Plus White Certified Psu - Power Supply Buka', 450000, 34, '9272466_7ee60831-38d7-4b23-af49-7a4bd36ee3d0_1024_1024.jpg', 'Power Supply'),
(25, 'KINGSTON HyperX FURY RAM DDR4 8GB 2666Mhz', 247000, 37, '8gbkkingston.jpg', 'RAM');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_kasir` varchar(100) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `nama_kasir`, `tanggal`, `total`) VALUES
(33, 2, 'Sinatria', '2025-05-18 08:52:59', 731000),
(34, 2, 'Sinatria', '2025-05-19 08:19:35', 731000),
(35, 2, 'Sinatria', '2025-05-20 14:35:53', 254000),
(36, 2, 'Sinatria', '2025-05-20 06:00:52', 4734600),
(37, 2, 'Sinatria', '2025-05-21 20:10:37', 4960000),
(38, 2, 'Sinatria', '2025-05-22 19:26:51', 1136000),
(39, 2, 'Sinatria', '2025-05-24 06:28:22', 749000),
(40, 2, 'Sinatria', '2025-05-25 06:29:18', 988000),
(41, 2, 'Sinatria', '2025-05-25 06:00:01', 49000),
(42, 2, 'Sinatria', '2025-05-30 06:30:57', 975000),
(43, 2, 'Sinatria', '2025-05-31 06:32:02', 4524000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'admin1234', 'admin'),
(2, 'Sinatria', 'sina1234', 'kasir');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
