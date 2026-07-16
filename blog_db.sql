-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 16, 2026 at 03:58 PM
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
-- Database: `blog_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci DEFAULT 'published',
  `views` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `image`, `status`, `views`, `created_at`, `updated_at`) VALUES
(1, 1, 'Akselerasi Teknologi: Mengubah Wajah Dunia dan Peradaban Manusia', 'akselerasi-teknologi-mengubah-wajah-dunia-dan-peradaban-manusia', 'Teknologi telah berevolusi dari sekadar alat bantu kerja menjadi penggerak utama peradaban modern. Di era digital saat ini, perkembangan inovasi terjadi dalam skala eksponensial. Hal ini mendefinisikan ulang cara manusia berkomunikasi, bekerja, belajar, dan menjalani kehidupan sehari-hari.', 'Teknologi telah berevolusi dari sekadar alat bantu kerja menjadi penggerak utama peradaban modern. Di era digital saat ini, perkembangan inovasi terjadi dalam skala eksponensial. Hal ini mendefinisikan ulang cara manusia berkomunikasi, bekerja, belajar, dan menjalani kehidupan sehari-hari.\r\nSektor teknologi tidak lagi berdiri sendiri, melainkan menjadi fondasi yang mengintegrasikan berbagai aspek kehidupan global melalui efisiensi dan konektivitas tanpa batas.\r\n## Pilar Utama Inovasi Modern\r\nTransformasi global saat ini digerakkan oleh beberapa sektor teknologi kunci:\r\n\r\n* Kecerdasan Buatan (AI): Mengotomatisasi tugas kompleks, menganalisis data besar, dan membantu pengambilan keputusan cerdas.\r\n* Internet of Things (IoT): Menghubungkan perangkat fisik ke internet untuk menciptakan ekosistem rumah, transportasi, dan kota cerdas (smart city).\r\n* Komputasi Awan (Cloud Computing): Menyediakan ruang penyimpanan data masif dan akses perangkat lunak secara fleksibel dari mana saja.\r\n* Teknologi Finansial (Fintech): Mengubah sistem pembayaran, investasi, dan inklusi keuangan secara digital dan instan.\r\n\r\n## Dampak dan Tantangan Masa Depan\r\nSisi positif dari penetrasi teknologi adalah peningkatan produktivitas, efisiensi waktu, dan demokratisasi informasi di seluruh belahan dunia. Akses terhadap pendidikan tinggi dan layanan kesehatan kini dapat dijangkau dari jarak jauh secara real-time.\r\nNamun, lompatan digital ini juga membawa tantangan baru yang signifikan. Isu keamanan data pribadi (cybersecurity), kesenjangan akses digital antar-wilayah, dan potensi pergeseran lapangan kerja akibat otomatisasi menjadi pekerjaan rumah yang harus diselesaikan oleh para pembuat kebijakan dan pelaku industri.\r\n------------------------------\r\nJika Anda tertarik untuk membahas topik ini lebih dalam, beri tahu saya area mana yang ingin Anda ulas:\r\n\r\n* Perkembangan Kecerdasan Buatan (AI) terbaru\r\n* Ancaman dan solusi Keamanan Siber (Cybersecurity)\r\n* Pengaruh teknologi terhadap Masa Depan Dunia Kerja', 'img_6a58fe89c6f1f4.75419772.jpg', 'published', 6, '2026-07-16 15:53:45', '2026-07-16 15:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@blog.com', '$2y$10$W7JtGHWFeoqL8R6BgS55be59U4arq762TdH9tXwx9z2DoNwCfN1cS', 'admin', '2026-07-16 15:34:40', '2026-07-16 15:51:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
