-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 27, 2025 at 05:43 PM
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
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `category_id` int DEFAULT NULL,
  `stock` int NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `description`, `price`, `category_id`, `stock`, `image`, `created_at`) VALUES
(1, 'Laskar Pelangi', 'Andrea Hirata', 'Novel inspiratif tentang perjuangan pendidikan', '75000.00', 1, 38, '68ff988939102.jpg', '2025-10-27 16:01:59'),
(2, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Novel sejarah klasik Indonesia', '85000.00', 1, 30, '68ff989c30b47.jpg', '2025-10-27 16:01:59'),
(3, 'Atomic Habits', 'James Clear', 'Membangun kebiasaan baik yang bertahan lama', '95000.00', 2, 99, '68ff98a5f35ad.jpg', '2025-10-27 16:01:59'),
(4, 'The Psychology of Money', 'Morgan Housel', 'Pelajaran abadi tentang kekayaan, ketamakan, dan kebahagiaan', '88000.00', 4, 75, '68ff98aff21c0.jpg', '2025-10-27 16:01:59'),
(5, 'Clean Code', 'Robert C. Martin', 'Panduan menulis kode yang bersih dan efisien', '120000.00', 5, 40, '68ff98b805e8c.jpg', '2025-10-27 16:01:59');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `book_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `book_id`, `quantity`, `created_at`) VALUES
(3, 2, 1, 1, '2025-10-27 16:20:43'),
(6, 1, 1, 1, '2025-10-27 17:26:18');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Fiksi', 'Buku-buku fiksi dan novel', '2025-10-27 16:00:07'),
(2, 'Non-Fiksi', 'Buku-buku non-fiksi dan referensi', '2025-10-27 16:00:23'),
(3, 'Pendidikan', 'Buku pelajaran dan pendidikan', '2025-10-27 16:00:38'),
(4, 'Bisnis', 'Buku tentang bisnis dan manajemen', '2025-10-27 16:01:03'),
(5, 'Teknologi', 'Buku tentang teknologi dan pemrograman', '2025-10-27 16:01:16');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `subject`, `message`, `created_at`) VALUES
(1, 1, 'oinhio', 'vgbugi', '2025-10-27 16:28:35');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered') DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `shipping_address`, `created_at`) VALUES
(1, 1, '170000.00', 'pending', 'Ngampel', '2025-10-27 16:16:43'),
(2, 1, '170000.00', 'pending', 'Ngampel', '2025-10-27 16:16:50'),
(3, 1, '170000.00', 'pending', 'Ngampel', '2025-10-27 16:16:51'),
(4, 1, '170000.00', 'pending', 'Ngampel', '2025-10-27 16:16:51'),
(5, 1, '170000.00', 'pending', 'Ngampel, Harjobinangun, Pakem', '2025-10-27 16:17:08'),
(6, 1, '170000.00', 'pending', 'Ngampel, Harjobinangun, Pakem', '2025-10-27 16:17:09'),
(7, 1, '170000.00', 'pending', 'Ngampel, Harjobinangun, Pakem', '2025-10-27 16:17:09'),
(8, 1, '170000.00', 'delivered', 'Ngampel, Harjobinangun, Pakem', '2025-10-27 16:17:10'),
(9, 1, '170000.00', 'pending', 'Ngampel, Harjobinangun, Pakem', '2025-10-27 16:17:10'),
(10, 1, '95000.00', 'delivered', 'Ngampel', '2025-10-27 16:21:34'),
(11, 1, '150000.00', 'pending', 'kok', '2025-10-27 16:27:39'),
(12, 1, '75000.00', 'pending', 'mkljjop', '2025-10-27 16:32:37');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `book_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `book_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, '75000.00'),
(2, 2, 1, 1, '75000.00'),
(3, 3, 1, 1, '75000.00'),
(4, 4, 1, 1, '75000.00'),
(5, 5, 1, 1, '75000.00'),
(6, 6, 1, 1, '75000.00'),
(7, 7, 1, 1, '75000.00'),
(8, 8, 1, 1, '75000.00'),
(9, 9, 1, 1, '75000.00'),
(10, 10, 3, 1, '95000.00'),
(11, 11, 1, 2, '75000.00'),
(12, 12, 1, 1, '75000.00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'luthfi Nurafiq', 'a@gmail.com', '$2y$10$WcYqTciWFkxr41DPEm/5ReZ.DITVVhWZtvO2E1uz9D/sq736NvOuG', 'user', '2025-10-27 15:48:34'),
(2, 'admin1', 'admin@gmail.com', '$2y$10$KLXui9ZVdDvXVMyFHfBp/OPBBtdCPj0ki2FI1uFVorv37KVIFmSoK', 'admin', '2025-10-27 15:52:53'),
(3, 'gf', 'f@gmail.com', '$2y$10$UKw8jOpgcnJ7ocBfnYRBdegIv6x3VaeFcFQop4f4vZZ8aewSGQKuW', 'admin', '2025-10-27 17:41:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
