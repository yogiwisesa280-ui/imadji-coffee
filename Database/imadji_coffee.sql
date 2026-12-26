-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 05:10 AM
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
-- Database: `imadji_coffee`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` int(10) UNSIGNED NOT NULL,
  `nama_menu` varchar(120) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `menu_id`, `nama_menu`, `harga`, `jumlah`, `subtotal`) VALUES
(19, 15, 2, 'Americano', 22000.00, 1, 22000.00),
(20, 15, 4, 'Cappuccino', 28000.00, 1, 28000.00),
(21, 15, 7, 'French Fries', 22000.00, 1, 22000.00),
(22, 16, 17, 'Chicken and Chips', 32000.00, 1, 32000.00),
(23, 16, 12, 'Milos Ice', 26000.00, 1, 26000.00),
(24, 16, 19, 'Pisang Keju', 22000.00, 1, 22000.00),
(31, 19, 2, 'Americano', 19000.00, 1, 19000.00),
(32, 19, 15, 'Antea Body Ice', 21000.00, 1, 21000.00),
(33, 20, 4, 'Cappuccino Ice', 25000.00, 1, 25000.00),
(34, 20, 22, 'Donuts', 15000.00, 1, 15000.00),
(35, 21, 5, 'Green Tea Ice', 23000.00, 1, 23000.00),
(36, 21, 18, 'Mushroom', 25000.00, 1, 25000.00),
(37, 21, 14, 'Red Velvet Ice', 23000.00, 1, 23000.00),
(38, 21, 20, 'Spicy Chicken Popcorn', 32000.00, 1, 32000.00),
(43, 23, 2, 'Americano', 19000.00, 1, 19000.00),
(44, 23, 22, 'Donuts', 15000.00, 1, 15000.00),
(45, 23, 21, 'Croissant', 21000.00, 1, 21000.00),
(46, 23, 1, 'Long Black Ice', 20000.00, 1, 20000.00),
(47, 23, 7, 'French Fries', 22000.00, 1, 22000.00),
(48, 23, 12, 'Milos Ice', 26000.00, 1, 26000.00),
(49, 24, 19, 'Pisang Keju', 22000.00, 1, 22000.00),
(50, 24, 13, 'Valtines Ice', 26000.00, 1, 26000.00),
(51, 25, 21, 'Croissant', 21000.00, 1, 21000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_kategori` varchar(80) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Basic Espresso', 'Minuman kopi', '2026-12-12 14:00:18'),
(2, 'Non Coffee', 'Minuman non-kopi', '2026-12-12 14:00:18'),
(3, 'Main Course', 'Makanan', '2026-12-12 14:00:18'),
(8, 'Signature\'s', 'signature menu by imadji', '2026-12-17 12:40:12'),
(9, 'Tea Series', 'aneka teh', '2026-12-17 12:42:35'),
(10, 'Sweets', 'aneka desserts\r\n', '2026-12-17 12:42:52'),
(11, 'Air Mineral', 'air putih', '2026-12-17 14:13:34');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(10) UNSIGNED NOT NULL,
  `kategori_id` int(10) UNSIGNED NOT NULL,
  `nama_menu` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `foto` varchar(255) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `tersedia` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `kategori_id`, `nama_menu`, `deskripsi`, `harga`, `foto`, `stok`, `tersedia`, `created_at`, `updated_at`) VALUES
(1, 1, 'Long Black Ice', 'long black imadji', 20000.00, '562316371ada16bf8ceb8ce3769164b4.png', 99, 1, '2026-12-12 14:00:18', '2026-12-18 14:01:10'),
(2, 1, 'Americano', 'Espresso dengan air', 19000.00, '2b242007f87a8a98fde4fca5421e1597.png', 95, 1, '2026-12-12 14:00:18', '2026-12-18 14:01:09'),
(3, 1, 'Cafe Latte', 'Espresso dengan susu', 28000.00, 'd18b175e723c0c6ab17325c4c0ac7461.png', 26, 1, '2026-12-12 14:00:18', '2026-12-18 13:59:48'),
(4, 1, 'Cappuccino Ice', 'Espresso, susu, dan foam', 25000.00, 'd78fa3384b8cb79437fbf4d45e56758a.png', 99, 1, '2026-12-12 14:00:18', '2026-12-17 15:02:20'),
(5, 2, 'Green Tea Ice', '', 23000.00, '14db173b4b946fe7d70600ae888a965c.png', 99, 1, '2026-12-12 14:00:18', '2026-12-18 13:55:38'),
(6, 2, 'Chocolate Ice', 'Minuman cokelat', 23000.00, '321ebfa58b611b321095521aa7ea1d3e.png', 100, 1, '2026-12-12 14:00:18', '2026-12-17 13:21:21'),
(7, 3, 'French Fries', 'Kentang goreng', 22000.00, 'e48a2fded78bcde7be72e4e7a6196ae0.png', 97, 1, '2026-12-12 14:00:18', '2026-12-18 14:01:10'),
(10, 8, 'Burries Ice', '', 26000.00, '4df6d077635395b98a164280eba58493.png', 100, 1, '2026-12-17 12:49:25', NULL),
(11, 8, 'Klepons', '', 26000.00, 'b697b911812fef7cda704bb460cc7fa9.png', 100, 1, '2026-12-17 12:51:57', NULL),
(12, 8, 'Milos Ice', '', 26000.00, '05a0bc760ed3ef3c69d760afae52799f.png', 97, 1, '2026-12-17 12:54:22', '2026-12-18 14:01:10'),
(13, 8, 'Valtines Ice', '', 26000.00, 'ab4c3d390839e6fc15b606388ec315b2.png', 99, 1, '2026-12-17 13:10:07', '2026-12-23 03:16:09'),
(14, 2, 'Red Velvet Ice', '', 23000.00, '09029e9c110c5c01f05dee7e00abb347.png', 99, 1, '2026-12-17 13:19:17', '2026-12-18 13:55:38'),
(15, 9, 'Antea Body Ice', '', 21000.00, '7d7335c185f37655778ff77867f378a0.png', 99, 1, '2026-12-17 13:38:42', '2026-12-17 14:28:37'),
(16, 9, 'Lemon Tea Ice', '', 20000.00, 'b43ec743637ccc036998c3f9c7d6237d.png', 100, 1, '2026-12-17 13:39:34', NULL),
(17, 3, 'Chicken and Chips', '', 32000.00, 'ca19844c8f42530def2e7fca5ee54af0.png', 99, 1, '2026-12-17 14:02:54', '2026-12-17 14:20:50'),
(18, 3, 'Mushroom', '', 25000.00, '09d9ea2d12656f5735962596be4d8809.png', 99, 1, '2026-12-17 14:03:30', '2026-12-18 13:55:38'),
(19, 3, 'Pisang Keju', '', 22000.00, 'b71cc7cc95ce5084f309a5625e14a7f8.png', 98, 1, '2026-12-17 14:04:53', '2026-12-23 03:16:09'),
(20, 3, 'Spicy Chicken Popcorn', '', 32000.00, 'e871f66d7ecbb2320ef5dbb95c32c06d.png', 98, 1, '2026-12-17 14:05:44', '2026-12-18 13:59:48'),
(21, 10, 'Croissant', '', 21000.00, '45ea5ff0c088534f8f398edd802b0860.png', 98, 1, '2026-12-17 14:10:29', '2026-12-23 16:16:36'),
(22, 10, 'Donuts', '', 15000.00, '86ddc85de0d17bbf87b39bd67e11166f.png', 98, 0, '2026-12-17 14:11:04', '2026-12-26 03:27:19'),
(23, 11, 'Air Putih', 'air putih', 10000.00, '60b1e12e7e6c908355f0099ae12bede1.png', 100, 1, '2026-12-17 14:14:42', '2026-12-23 04:46:50');

-- --------------------------------------------------------

--
-- Table structure for table `payment_logs`
--

CREATE TABLE `payment_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pembayaran_id` bigint(20) UNSIGNED NOT NULL,
  `status_sebelumnya` varchar(30) DEFAULT NULL,
  `status_baru` varchar(30) NOT NULL,
  `sumber` varchar(30) NOT NULL DEFAULT 'system',
  `transaction_id` varchar(100) DEFAULT NULL,
  `payload` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_logs`
--

INSERT INTO `payment_logs` (`id`, `pembayaran_id`, `status_sebelumnya`, `status_baru`, `sumber`, `transaction_id`, `payload`, `created_at`) VALUES
(1, 15, NULL, 'pending', 'checkout', NULL, '{\"kode_pesanan\":\"IMJ-20261214070845-78E5FF\",\"keterangan\":\"Pesanan online dibuat\"}', '2026-12-14 06:08:45'),
(2, 15, 'pending', 'berhasil', 'midtrans', 'b7025b09-c980-494b-b14a-6c8e491d8c38', '{\"va_numbers\":[{\"va_number\":\"9888442446574769\",\"bank\":\"bni\"}],\"transaction_time\":\"2026-12-14 13:08:58\",\"transaction_status\":\"settlement\",\"transaction_id\":\"b7025b09-c980-494b-b14a-6c8e491d8c38\",\"status_message\":\"midtrans payment notification\",\"status_code\":\"200\",\"signature_key\":\"af01d465e3ca4d3050de58bebe62781ee938bbcc9b55d543c7a93c1649f23a081b0d5057350fbabe24e5db1da4a3fa99aa1e3b21344ab88fd9c8aa3c65887709\",\"settlement_time\":\"2026-12-14 13:09:16\",\"payment_type\":\"bank_transfer\",\"payment_amounts\":[{\"paid_at\":\"2026-12-14 13:09:16\",\"amount\":\"72000.00\"}],\"order_id\":\"IMJ-20261214070845-78E5FF\",\"merchant_id\":\"M221684424\",\"gross_amount\":\"72000.00\",\"fraud_status\":\"accept\",\"expiry_time\":\"2026-12-15 13:08:58\",\"customer_details\":{\"phone\":\"+6281234567891\",\"full_name\":\"Yogi Wisesa Utama\",\"email\":\"yogiwisesa280@gmail.com\"},\"currency\":\"IDR\"}', '2026-12-14 06:09:18'),
(3, 16, 'pending', 'berhasil', 'kasir', NULL, NULL, '2026-12-17 14:20:50'),
(6, 19, NULL, 'pending', 'checkout', NULL, '{\"kode_pesanan\":\"IMJ-20261217152837-865397\",\"keterangan\":\"Pesanan online dibuat\"}', '2026-12-17 14:28:37'),
(7, 19, 'pending', 'berhasil', 'midtrans', '69f151ec-727f-47cd-9a16-6fae0911cfeb', '{\"va_numbers\":[{\"va_number\":\"9888442427360359\",\"bank\":\"bni\"}],\"transaction_time\":\"2026-12-17 21:28:46\",\"transaction_status\":\"settlement\",\"transaction_id\":\"69f151ec-727f-47cd-9a16-6fae0911cfeb\",\"status_message\":\"midtrans payment notification\",\"status_code\":\"200\",\"signature_key\":\"3782d0ea83f384af8b433367cb2a4b689af69290567d7e1e5fd8d4cfc0febee20345bba85fa5236001154d49d6d01c357a6cfc25975689462e905e14004af250\",\"settlement_time\":\"2026-12-17 21:28:55\",\"payment_type\":\"bank_transfer\",\"payment_amounts\":[{\"paid_at\":\"2026-12-17 21:28:55\",\"amount\":\"40000.00\"}],\"order_id\":\"IMJ-20261217152837-865397\",\"merchant_id\":\"M221684424\",\"gross_amount\":\"40000.00\",\"fraud_status\":\"accept\",\"expiry_time\":\"2026-12-18 21:28:46\",\"customer_details\":{\"phone\":\"+6281234567891\",\"full_name\":\"Riski\",\"email\":\"riski@gmail.com\"},\"currency\":\"IDR\"}', '2026-12-17 14:34:25'),
(9, 20, NULL, 'pending', 'checkout', NULL, '{\"kode_pesanan\":\"IMJ-20261217160220-CC4AA5\",\"keterangan\":\"Pesanan online dibuat\"}', '2026-12-17 15:02:20'),
(10, 20, 'pending', 'berhasil', 'midtrans', '4aac34ff-4a0f-4949-8bd2-48e68b494802', '{\"va_numbers\":[{\"va_number\":\"844249933379656425\",\"bank\":\"bri\"}],\"transaction_time\":\"2026-12-17 22:02:57\",\"transaction_status\":\"settlement\",\"transaction_id\":\"4aac34ff-4a0f-4949-8bd2-48e68b494802\",\"status_message\":\"midtrans payment notification\",\"status_code\":\"200\",\"signature_key\":\"b357b3949857c43d0866077f446cb8019a74108caa3aad050c2ee5cf5e909c2af0da81a657cc6cca1d8f9d205c7b6179aa1e30572dc7fdb206abd333e0b4f7c4\",\"settlement_time\":\"2026-12-17 22:03:04\",\"payment_type\":\"bank_transfer\",\"payment_amounts\":[],\"order_id\":\"IMJ-20261217160220-CC4AA5\",\"merchant_id\":\"M221684424\",\"gross_amount\":\"40000.00\",\"fraud_status\":\"accept\",\"expiry_time\":\"2026-12-18 22:02:57\",\"customer_details\":{\"phone\":\"+6281234567891\",\"full_name\":\"Laksmi\",\"email\":\"laksmi@gmail.com\"},\"currency\":\"IDR\"}', '2026-12-17 15:03:05'),
(11, 21, 'pending', 'berhasil', 'kasir', NULL, NULL, '2026-12-18 13:55:38'),
(13, 23, NULL, 'pending', 'checkout', NULL, '{\"kode_pesanan\":\"IMJ-20261218150109-21F412\",\"keterangan\":\"Pesanan online dibuat\"}', '2026-12-18 14:01:10'),
(14, 23, 'pending', 'berhasil', 'midtrans', 'A120261218140211khiPaWtMMMID', '{\"status_message\":\"midtrans payment notification\",\"status_code\":\"200\",\"gross_amount\":\"123000.00\",\"payment_type\":\"bank_transfer\",\"order_id\":\"IMJ-20261218150109-21F412\",\"transaction_id\":\"A120261218140211khiPaWtMMMID\",\"transaction_status\":\"settlement\",\"merchant_id\":\"M221684424\",\"currency\":\"IDR\",\"transaction_time\":\"2026-12-18 21:02:11\",\"signature_key\":\"f53e6b911657b84577318ed027a61a29e7e4797518c333e49990b48a49720e20b6219b072ef544f241019e9247d3c784122516b32f77c01427a69f42c87ada4e\",\"settlement_time\":\"2026-12-18 21:02:21\",\"expiry_time\":\"2026-12-19 21:02:11\",\"fraud_status\":\"accept\",\"bank\":\"seabank\",\"va_numbers\":[{\"bank\":\"seabank\",\"va_number\":\"8442487302079911033\"}],\"reference_id\":\"A120261218140211khiPaWtMMMID\",\"customer_details\":{\"phone\":\"+6281234567895\",\"full_name\":\"Satrya\",\"email\":\"satrya@gmail.com\"}}', '2026-12-18 14:02:22'),
(15, 24, 'pending', 'berhasil', 'kasir', NULL, NULL, '2026-12-23 03:16:09'),
(16, 25, 'pending', 'berhasil', 'kasir', NULL, NULL, '2026-12-23 16:16:23'),
(17, 25, 'berhasil', 'dikembalikan', 'kasir', NULL, '{\"catatan\":\"dikembalikan tunai\",\"user_id\":2}', '2026-12-23 16:27:59');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telepon` varchar(25) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama_pelanggan`, `no_telepon`, `email`, `created_at`) VALUES
(1, 'Yogi', '081234567891', NULL, '2026-12-13 03:28:53'),
(2, 'riski', '081234567892', NULL, '2026-12-13 04:17:15'),
(3, 'tyu', '081234567893', NULL, '2026-12-13 05:02:51'),
(4, 'Yogi Wisesa Utama', '081234567891', 'yogiwisesa280@gmail.com', '2026-12-13 06:21:33'),
(5, 'tyu', '081234567891', 'tyu@gmail.com', '2026-12-13 06:30:17'),
(6, 'Yogi Wisesa Utama', '081234567891', 'yogiwisesa280@gmail.com', '2026-12-13 06:33:49'),
(7, 'riski', '081234567892', 'riski@gmail.com', '2026-12-13 07:06:41'),
(8, 'Yogi Wisesa Utama', '123', 'yogiwisesa280@gmail.com', '2026-12-13 07:11:32'),
(9, 'adi', '081234567891', 'adi@gmail.com', '2026-12-14 02:36:16'),
(10, 'ana', '081234567891', 'ana@gmail.com', '2026-12-14 02:44:09'),
(11, 'Andre', '081234567891', 'andre@gmail.com', '2026-12-14 03:13:26'),
(12, 'satria', '081234567891', 'satria@gmail.com', '2026-12-14 03:35:02'),
(13, 'omki', '081234567891', 'omki@gmail.com', '2026-12-14 04:31:32'),
(14, 'tyuuuuuuuuuu', '081234567891', 'tyuuuu@gmail.com', '2026-12-14 04:39:10'),
(15, 'Yogi Wisesa Utama', '081234567891', 'yogiwisesa280@gmail.com', '2026-12-14 06:08:45'),
(16, 'TYU', '081234567892', NULL, '2026-12-17 14:20:50'),
(17, 'Laksmi Jegeg', '081234567893', 'laksmi@gmail.com', '2026-12-17 14:23:47'),
(18, 'Laksmi Jegeg', '081234567893', 'laksmi@gmail.com', '2026-12-17 14:26:21'),
(19, 'Riski', '081234567891', 'riski@gmail.com', '2026-12-17 14:28:37'),
(20, 'Laksmi', '081234567891', 'laksmi@gmail.com', '2026-12-17 15:02:20'),
(21, 'Anna', '081234567894', NULL, '2026-12-18 13:55:38'),
(22, 'Satrya', '081234567895', 'satrya@gmail.com', '2026-12-18 13:59:48'),
(23, 'Satrya', '081234567895', 'satrya@gmail.com', '2026-12-18 14:01:09'),
(24, 'Adit', '081234567895', NULL, '2026-12-23 03:16:09'),
(25, 'halo', '081234567891', NULL, '2026-12-23 16:16:23');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `order_id_midtrans` varchar(100) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `total_pembayaran` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status_pembayaran` enum('pending','berhasil','gagal','kedaluwarsa','dibatalkan','dikembalikan') NOT NULL DEFAULT 'pending',
  `transaction_id_midtrans` varchar(100) DEFAULT NULL,
  `waktu_pembayaran` datetime DEFAULT NULL,
  `waktu_pengembalian` datetime DEFAULT NULL,
  `user_pengembalian_id` int(10) UNSIGNED DEFAULT NULL,
  `catatan_pengembalian` text DEFAULT NULL,
  `waktu_kedaluwarsa` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `pesanan_id`, `order_id_midtrans`, `snap_token`, `metode_pembayaran`, `total_pembayaran`, `status_pembayaran`, `transaction_id_midtrans`, `waktu_pembayaran`, `waktu_pengembalian`, `user_pengembalian_id`, `catatan_pengembalian`, `waktu_kedaluwarsa`, `created_at`, `updated_at`) VALUES
(15, 15, 'IMJ-20261214070845-78E5FF', '7f6f9358-1aae-4fd0-b435-5c8367a3ff9f', 'bank_transfer', 72000.00, 'berhasil', 'b7025b09-c980-494b-b14a-6c8e491d8c38', NULL, NULL, NULL, NULL, NULL, '2026-12-14 06:08:45', '2026-12-14 06:09:18'),
(16, 16, NULL, NULL, 'tunai', 80000.00, 'berhasil', NULL, '2026-12-17 15:20:50', NULL, NULL, NULL, NULL, '2026-12-17 14:20:50', NULL),
(19, 19, 'IMJ-20261217152837-865397', 'ef469772-af43-4d1e-9040-13e7d1cab5dc', 'bank_transfer', 40000.00, 'berhasil', '69f151ec-727f-47cd-9a16-6fae0911cfeb', NULL, NULL, NULL, NULL, NULL, '2026-12-17 14:28:37', '2026-12-17 14:34:25'),
(20, 20, 'IMJ-20261217160220-CC4AA5', '253b50c0-9a96-4078-adda-61807923f0d6', 'bank_transfer', 40000.00, 'berhasil', '4aac34ff-4a0f-4949-8bd2-48e68b494802', NULL, NULL, NULL, NULL, NULL, '2026-12-17 15:02:20', '2026-12-17 15:03:05'),
(21, 21, NULL, NULL, 'tunai', 103000.00, 'berhasil', NULL, '2026-12-18 14:55:38', NULL, NULL, NULL, NULL, '2026-12-18 13:55:38', NULL),
(23, 23, 'IMJ-20261218150109-21F412', '7ceb545d-3a68-40c6-a38e-640a6d0fbda1', 'bank_transfer', 123000.00, 'berhasil', 'A120261218140211khiPaWtMMMID', NULL, NULL, NULL, NULL, NULL, '2026-12-18 14:01:10', '2026-12-18 14:02:22'),
(24, 24, NULL, NULL, 'tunai', 48000.00, 'berhasil', NULL, '2026-12-23 04:16:09', NULL, NULL, NULL, NULL, '2026-12-23 03:16:09', NULL),
(25, 25, NULL, NULL, 'tunai', 21000.00, 'dikembalikan', NULL, '2026-12-23 17:16:23', '2026-12-23 17:27:59', 2, 'dikembalikan tunai', NULL, '2026-12-23 16:16:23', '2026-12-23 16:27:59');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_permission` varchar(80) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `nama_permission`, `deskripsi`) VALUES
(1, 'dashboard', 'Akses dashboard'),
(2, 'users', 'Manajemen pengguna'),
(3, 'roles', 'Manajemen role dan permission'),
(4, 'kategori', 'Manajemen kategori'),
(5, 'menus', 'Manajemen menu'),
(6, 'pelanggan', 'Data pelanggan'),
(7, 'pesanan', 'Manajemen pesanan'),
(8, 'pembayaran', 'Data pembayaran'),
(9, 'riwayat', 'Riwayat transaksi'),
(10, 'laporan', 'Laporan penjualan');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_pesanan` varchar(40) NOT NULL,
  `pelanggan_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `tipe_pesanan` enum('online','kasir') NOT NULL DEFAULT 'online',
  `catatan` text DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status_pesanan` enum('menunggu','diproses','siap_diambil','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `status_pembayaran` enum('pending','berhasil','gagal','kedaluwarsa','dibatalkan','dikembalikan') NOT NULL DEFAULT 'pending',
  `stok_diproses` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `kode_pesanan`, `pelanggan_id`, `user_id`, `tipe_pesanan`, `catatan`, `subtotal`, `total`, `status_pesanan`, `status_pembayaran`, `stok_diproses`, `created_at`, `updated_at`) VALUES
(15, 'IMJ-20261214070845-78E5FF', 15, NULL, 'online', 'less sugar', 72000.00, 72000.00, 'selesai', 'berhasil', 1, '2026-12-14 06:08:45', '2026-12-14 06:10:23'),
(16, 'KSR-20261217152050-161', 16, 2, 'kasir', NULL, 80000.00, 80000.00, 'selesai', 'berhasil', 1, '2026-12-17 14:20:50', '2026-12-17 14:21:15'),
(19, 'IMJ-20261217152837-865397', 19, NULL, 'online', '', 40000.00, 40000.00, 'selesai', 'berhasil', 1, '2026-12-17 14:28:37', '2026-12-17 15:01:39'),
(20, 'IMJ-20261217160220-CC4AA5', 20, NULL, 'online', '', 40000.00, 40000.00, 'selesai', 'berhasil', 1, '2026-12-17 15:02:20', '2026-12-17 15:03:39'),
(21, 'KSR-20261218145538-582', 21, 2, 'kasir', NULL, 103000.00, 103000.00, 'selesai', 'berhasil', 1, '2026-12-18 13:55:38', '2026-12-18 13:55:59'),
(23, 'IMJ-20261218150109-21F412', 23, NULL, 'online', 'less sugar', 123000.00, 123000.00, 'selesai', 'berhasil', 1, '2026-12-18 14:01:09', '2026-12-23 01:29:47'),
(24, 'KSR-20261223041609-768', 24, 2, 'kasir', NULL, 48000.00, 48000.00, 'selesai', 'berhasil', 1, '2026-12-23 03:16:09', '2026-12-23 03:16:52'),
(25, 'KSR-20261223171623-885', 25, 2, 'kasir', NULL, 21000.00, 21000.00, 'dibatalkan', 'dikembalikan', 0, '2026-12-23 16:16:23', '2026-12-23 16:27:59');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_role` varchar(50) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `nama_role`, `deskripsi`, `created_at`) VALUES
(1, 'Admin', 'Akses penuh sistem', '2026-12-12 14:00:17'),
(2, 'Kasir', 'Mengelola pesanan langsung dan pembayaran tunai', '2026-12-12 14:00:17'),
(3, 'Owner', 'Melihat dashboard dan laporan', '2026-12-12 14:00:17');

-- --------------------------------------------------------

--
-- Table structure for table `role_access_menu`
--

CREATE TABLE `role_access_menu` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `can_view` tinyint(1) NOT NULL DEFAULT 0,
  `can_add` tinyint(1) NOT NULL DEFAULT 0,
  `can_edit` tinyint(1) NOT NULL DEFAULT 0,
  `can_delete` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_access_menu`
--

INSERT INTO `role_access_menu` (`id`, `role_id`, `permission_id`, `can_view`, `can_add`, `can_edit`, `can_delete`) VALUES
(1, 1, 1, 1, 1, 1, 1),
(2, 1, 2, 1, 1, 1, 1),
(3, 1, 3, 1, 1, 1, 1),
(4, 1, 4, 1, 1, 1, 1),
(5, 1, 5, 1, 1, 1, 1),
(6, 1, 6, 1, 1, 1, 1),
(7, 1, 7, 1, 1, 1, 1),
(8, 1, 8, 1, 1, 1, 1),
(9, 1, 9, 1, 1, 1, 1),
(10, 1, 10, 1, 1, 1, 1),
(11, 2, 1, 1, 0, 0, 0),
(12, 2, 4, 1, 0, 0, 0),
(13, 2, 5, 1, 0, 0, 0),
(14, 2, 6, 1, 0, 0, 0),
(15, 2, 7, 1, 1, 1, 0),
(16, 2, 8, 1, 1, 0, 0),
(17, 2, 9, 1, 0, 0, 0),
(18, 3, 1, 1, 0, 0, 0),
(19, 3, 4, 1, 0, 0, 0),
(20, 3, 5, 1, 0, 0, 0),
(21, 3, 7, 1, 0, 0, 0),
(22, 3, 8, 1, 0, 0, 0),
(23, 3, 9, 1, 0, 0, 0),
(24, 3, 10, 1, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `nama_lengkap`, `username`, `password`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrator', 'admin', '$2y$10$I01zvEoLoUSTXwuJKvtmceGjmgA8nfIRJLsNhPChRKhYRuK4xv4s6', 'aktif', '2026-12-12 14:07:56', '2026-12-17 09:29:57'),
(2, 2, 'Kasir Imadji', 'kasir', '$2y$10$VXKICDoME3FpgNt7UHCqxO5QJn68t/eMZREoos3nVjJMms67wnHNK', 'aktif', '2026-12-12 14:07:56', '2026-12-17 09:30:07'),
(3, 3, 'Owner Imadji', 'owner', '$2y$10$.CnXrzs9fKNZOYEFb3I2ce2J2WqSsZe0lEqTv9XecfYpLZpNQ2o12', 'aktif', '2026-12-12 14:07:56', '2026-12-17 09:30:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detail_pesanan` (`pesanan_id`),
  ADD KEY `fk_detail_menu` (`menu_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_menu_kategori` (`kategori_id`),
  ADD KEY `idx_menu_nama` (`nama_menu`);

--
-- Indexes for table `payment_logs`
--
ALTER TABLE `payment_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payment_logs_payment` (`pembayaran_id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pelanggan_telepon` (`no_telepon`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id_midtrans` (`order_id_midtrans`),
  ADD KEY `idx_pembayaran_status` (`status_pembayaran`),
  ADD KEY `fk_pembayaran_pesanan` (`pesanan_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_permission` (`nama_permission`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  ADD KEY `idx_pesanan_tanggal` (`created_at`),
  ADD KEY `idx_pesanan_status` (`status_pesanan`,`status_pembayaran`),
  ADD KEY `fk_pesanan_pelanggan` (`pelanggan_id`),
  ADD KEY `fk_pesanan_user` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_role` (`nama_role`);

--
-- Indexes for table `role_access_menu`
--
ALTER TABLE `role_access_menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_role_permission` (`role_id`,`permission_id`),
  ADD KEY `fk_ram_permission` (`permission_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payment_logs`
--
ALTER TABLE `payment_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `role_access_menu`
--
ALTER TABLE `role_access_menu`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`),
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `fk_menu_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);

--
-- Constraints for table `payment_logs`
--
ALTER TABLE `payment_logs`
  ADD CONSTRAINT `fk_payment_logs_pembayaran` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayaran` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `fk_pesanan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `role_access_menu`
--
ALTER TABLE `role_access_menu`
  ADD CONSTRAINT `fk_ram_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ram_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
