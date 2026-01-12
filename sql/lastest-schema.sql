-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2026 at 08:45 AM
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
-- Database: `cloth-website`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Wedding', NULL),
(2, 'Costume', NULL),
(3, 'Formal', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `clothes`
--

CREATE TABLE `clothes` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `price_per_day` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 1,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('available','unavailable') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `member_code` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `points` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `rental_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(100) DEFAULT NULL,
  `proof_image` varchar(255) DEFAULT NULL,
  `status` enum('waiting','verified','rejected') DEFAULT 'waiting',
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','ongoing','returned','cancelled') DEFAULT 'pending',
  `delivery_method` enum('pickup','delivery') DEFAULT 'pickup',
  `delivery_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rental_items`
--

CREATE TABLE `rental_items` (
  `id` int(11) NOT NULL,
  `rental_id` int(11) NOT NULL,
  `clothes_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price_per_day` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `store_name` varchar(255) DEFAULT 'RentalStyle',
  `whatsapp` varchar(50) DEFAULT '6281234567890',
  `address` text DEFAULT NULL,
  `map_link` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `tos` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `store_name`, `whatsapp`, `address`, `map_link`, `description`, `tos`, `updated_at`) VALUES
(1, 'RentalStyle2', '6281234567890', '123 Fashion Street, City Center', 'https://maps.google.com/maps', 'Best rental store in town.', '1. Ketentuan Umum\r\n1.1 Dengan menyewa kostum di toko kami, penyewa dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan ini.\r\n1.2 Kostum disewakan untuk jangka waktu tertentu sesuai dengan kesepakatan saat pemesanan.\r\n1.3 Pihak toko berhak menolak atau membatalkan penyewaan apabila penyewa tidak memenuhi ketentuan yang berlaku.\r\n\r\n2. Pemesanan dan Pembayaran\r\n2.1 Pemesanan kostum dapat dilakukan secara langsung atau melalui media yang disediakan oleh toko.\r\n2.2 Pembayaran wajib dilakukan penuh sebelum kostum diambil.\r\n2.3 Uang muka (DP) yang telah dibayarkan tidak dapat dikembalikan apabila terjadi pembatalan sepihak oleh penyewa.\r\n2.4 Harga sewa belum termasuk biaya keterlambatan, kerusakan, atau kehilangan kostum.\r\n\r\n3. Pengambilan dan Pengembalian Kostum\r\n3.1 Kostum harus diambil dan dikembalikan sesuai jadwal yang telah disepakati.\r\n3.2 Keterlambatan pengembalian akan dikenakan denda sesuai dengan ketentuan yang berlaku di toko.\r\n3.3 Kostum harus dikembalikan dalam kondisi yang sama seperti saat diterima, kecuali pemakaian wajar.\r\n\r\n4. Penggunaan dan Perawatan Kostum\r\n4.1 Penyewa dilarang mencuci, mengubah, memotong, atau memperbaiki kostum tanpa persetujuan pihak toko.\r\n4.2 Kostum tidak boleh digunakan untuk aktivitas yang berpotensi menyebabkan kerusakan berat.\r\n4.3 Penyewa bertanggung jawab penuh atas kostum selama masa sewa.\r\n\r\n5. Kerusakan dan Kehilangan\r\n5.1 Kerusakan ringan akan dikenakan biaya perbaikan sesuai tingkat kerusakan.\r\n5.2 Kerusakan berat atau kehilangan kostum akan dikenakan biaya penggantian penuh sesuai harga kostum.\r\n5.3 Kerusakan atau kehilangan aksesori akan dikenakan biaya tambahan.\r\n\r\n6. Pembatalan dan Perubahan Jadwal\r\n6.1 Pembatalan sepihak oleh penyewa menyebabkan uang muka (DP) hangus.\r\n6.2 Perubahan jadwal sewa hanya dapat dilakukan dengan persetujuan pihak toko dan tergantung ketersediaan kostum.\r\n6.3 Pembatalan oleh pihak toko karena kondisi tertentu akan ditangani sesuai kebijakan yang berlaku.\r\n\r\n7. Jaminan\r\n7.1 Pihak toko berhak meminta jaminan berupa kartu identitas atau uang jaminan.\r\n7.2 Jaminan akan dikembalikan setelah kostum dikembalikan dalam kondisi baik dan lengkap.\r\n\r\n8. Penutup\r\n8.1 Syarat dan ketentuan ini dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya.\r\n8.2 Dengan melakukan transaksi sewa, penyewa dianggap menyetujui seluruh ketentuan yang berlaku.', '2026-01-12 06:20:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `phone`, `role`, `created_at`) VALUES
(1, 'Super Admin', 'admin@example.com', '$2a$12$e1j6mzmTYAWb4p2mA/u7Z.oDjLVuCMVL545ZGxpfpSAtsMb3wesaK', NULL, 'admin', '2026-01-12 05:43:59'),
(2, 'Test Full Name', 'test@gmail.com', '$2y$10$AJwUJWdTvKt3MWdTvgu7nObNSnDqsIC/6cRDba/P4LFpSxqNST9xy', '089641829381', 'user', '2026-01-12 05:46:27'),
(3, 'test2', 'test2@gmail.com', '$2y$10$GqTlM.DD20uADHCUnJvO8.yIraC41TWfXy3znpzkx0P.igKrm8ubi', 'qwerty12', 'user', '2026-01-12 06:01:22'),
(4, 'test3', 'test3@gmail.com', '$2y$10$mPTiEB9J02vIJZC8NocMbOUqJ51MW.C6.ficI7yxXyqiVMy1Wkzhm', '0896182731827', 'user', '2026-01-12 06:12:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clothes`
--
ALTER TABLE `clothes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_code` (`member_code`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rental_id` (`rental_id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `rental_items`
--
ALTER TABLE `rental_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rental_id` (`rental_id`),
  ADD KEY `clothes_id` (`clothes_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `clothes`
--
ALTER TABLE `clothes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rental_items`
--
ALTER TABLE `rental_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clothes`
--
ALTER TABLE `clothes`
  ADD CONSTRAINT `clothes_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rental_items`
--
ALTER TABLE `rental_items`
  ADD CONSTRAINT `rental_items_ibfk_1` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rental_items_ibfk_2` FOREIGN KEY (`clothes_id`) REFERENCES `clothes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
