-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 27, 2025 at 02:44 PM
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
-- Database: `wisata_jogja`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `author_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `content`, `image`, `location`, `category`, `author_id`, `created_at`, `updated_at`) VALUES
(1, 'Candi Borobudur - Keajaiban Dunia dari Jawa Tengah', 'Candi Borobudur adalah candi Buddha terbesar di dunia yang terletak di Magelang, Jawa Tengah. Dibangun pada abad ke-9 di bawah pemerintahan wangsa Syailendra. Candi ini terdiri dari enam platform persegi dan tiga platform melingkar, dihiasi dengan 2.672 panel relief dan 504 patung Buddha. Borobudur merupakan situs warisan dunia UNESCO dan salah satu destinasi wisata paling populer di Indonesia. Pengunjung dapat menyaksikan keindahan arsitektur dan belajar tentang sejarah Buddha sambil menikmati pemandangan matahari terbit yang menakjubkan.', NULL, 'Magelang, Jawa Tengah', 'Candi', 1, '2025-10-26 14:55:13', '2025-10-26 15:58:27'),
(2, 'Malioboro - Surga Belanja dan Kuliner Jogja', 'Jalan Malioboro adalah jantung kota Yogyakarta yang terkenal dengan kehidupan malamnya yang semarak dan pusat perbelanjaan. Sepanjang jalan ini terdapat berbagai toko souvenir, pedagang kaki lima, dan restoran tradisional. Malioboro menawarkan pengalaman berbelanja yang unik dengan kerajinan khas Jogja seperti batik, perak, dan wayang. Pada malam hari, kawasan ini berubah menjadi surga kuliner dengan hidangan khas seperti gudeg, sate klatak, dan angkringan. Jangan lewatkan untuk mencoba becak atau andong untuk menjelajahi seluruh area Malioboro.', NULL, 'Yogyakarta', 'Belanja & Kuliner', 1, '2025-10-26 14:55:13', '2025-10-26 15:58:27'),
(3, 'Pantai Parangtritis - Pesona Laut Selatan', 'Pantai Parangtritis adalah destinasi pantai paling terkenal di Yogyakarta yang terletak sekitar 27 km selatan kota. Pantai ini memiliki pemandangan yang dramatis dengan ombak besar, pasir hitam, dan tebing-tebing yang indah. Parangtritis tidak hanya menawarkan keindahan alam tetapi juga nilai-nilai spiritual dan mitos yang kuat dalam budaya Jawa. Pengunjung dapat menikmati berbagai aktivitas seperti bermain air, berjalan di sepanjang pantai, menaiki kereta kuda, atau menyaksikan matahari terbenam yang memukau. Terdapat juga gumuk pasir yang menjadi daya tarik unik pantai ini.', NULL, 'Bantul, Yogyakarta', 'Pantai', 1, '2025-10-26 14:55:13', '2025-10-26 15:58:27'),
(4, 'Keraton Yogyakarta - Jejak Sejarah dan Budaya', 'Keraton Yogyakarta adalah istana resmi Kesultanan Yogyakarta yang didirikan oleh Sri Sultan Hamengkubuwono I pada tahun 1756. Keraton ini tidak hanya berfungsi sebagai tempat tinggal sultan tetapi juga sebagai pusat budaya Jawa yang masih aktif. Arsitektur keraton menggabungkan elemen tradisional Jawa, Islam, dan Eropa. Pengunjung dapat menjelajahi berbagai bangunan seperti bangsal, museum yang menyimpan koleksi kerajaan, dan menyaksikan pertunjukan budaya seperti gamelan dan tari tradisional. Keraton merupakan simbol hidup dari warisan budaya Jawa yang masih dijaga hingga saat ini.', NULL, 'Yogyakarta', 'Sejarah & Budaya', 1, '2025-10-26 14:55:13', '2025-10-26 15:58:27'),
(5, 'Candi Prambanan - Kemegahan Arsitektur Hindu', 'Candi Prambanan adalah kompleks candi Hindu terbesar di Indonesia yang dibangun pada abad ke-9. Terletak di perbatasan antara Yogyakarta dan Jawa Tengah, candi ini dipersembahkan untuk Trimurti: Brahma, Wisnu, dan Siwa. Candi Siwa yang menjadi candi utama memiliki ketinggian 47 meter dan dihiasi dengan relief Ramayana yang memukau. Pada malam hari, pengunjung dapat menyaksikan pertunjukan sendratari Ramayana dengan latar belakang candi yang diterangi cahaya. Prambanan merupakan situs warisan dunia UNESCO yang wajib dikunjungi ketika berada di Jogja.', NULL, 'Sleman, Yogyakarta', 'Candi', 1, '2025-10-26 14:55:13', '2025-10-26 15:58:27'),
(6, 'Gunung Merapi - Volcano yang Perkasa', 'Gunung Merapi adalah salah satu gunung berapi paling aktif di dunia yang terletak di perbatasan Yogyakarta dan Jawa Tengah. Dengan ketinggian 2.930 meter, gunung ini menawarkan pemandangan yang spektakuler dan berbagai aktivitas petualangan. Pengunjung dapat melakukan pendakian, jeep tour ke kawasan bekas erupsi, atau mengunjungi museum Merapi untuk belajar tentang vulkanologi. Desa Kinahrejo yang hancur akibat erupsi 2010 kini menjadi destinasi edukasi yang menarik. Dari puncak bukit, Anda dapat menyaksikan pemandangan Gunung Merapi yang perkasa dengan latar kota Yogyakarta.', '1761491160_beautiful-shot-snowy-mountain-sunset.jpg', 'Sleman, Yogyakarta', 'Alam & Petualangan', 1, '2025-10-26 14:55:13', '2025-10-26 15:58:27');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `article_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `article_id`, `user_id`, `message`, `created_at`) VALUES
(1, 'd', 'ddo@yahoo.com', NULL, NULL, 'dwdsd', '2025-10-26 16:19:53'),
(2, 'efgd', 'g@gmail.com', NULL, NULL, 'gdgfg', '2025-10-26 16:57:32'),
(3, 'efgd', 'g@gmail.com', 5, NULL, 'urtur', '2025-10-26 17:18:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', 'admin123', 'admin@wisatajogja.com', '2025-10-26 14:54:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_articles_author` (`author_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contacts_article` (`article_id`),
  ADD KEY `idx_contacts_user` (`user_id`);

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
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `fk_articles_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `fk_contacts_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_contacts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
