-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2026 at 06:53 AM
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
-- Database: `ebookshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `author` varchar(150) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `pdf` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `price`, `category_id`, `image`, `pdf`, `created_at`) VALUES
(1, 'Creative Art Blocks', 'Goren Gordon', 600.00, 1, 'art1.jpg', 'art1.pdf', '2026-02-11 05:06:40'),
(2, 'Biography One', 'Ganesh Man', 340.00, 4, 'bio1.jpg', 'biography1.pdf', '2026-02-11 05:06:40'),
(3, 'Novel 1', 'laxmi prasad devkota', 400.00, 3, 'nov1.jpg', 'novel1.pdf', '2026-02-11 08:47:16'),
(4, 'Science One', 'Brain', 600.00, 2, 'sci1.jpg', 'science1.pdf', '2026-02-12 07:24:56'),
(5, 'Art 2', 'Kristin', 600.00, 1, 'art2.jpg', 'art2.pdf', '2026-02-12 07:48:29'),
(6, 'Art 3', 'Black', 550.00, 1, 'art3.jpg', 'art3.pdf', '2026-02-12 07:48:29'),
(7, 'Biography 2', 'Bishesow Parsad Koirala', 650.00, 4, 'bio2.jpg', 'biography2.pdf', '2026-02-12 07:48:29'),
(8, 'Biography 3', 'Biggyan', 600.00, 4, 'bio3.jpg', 'biography3.pdf', '2026-02-12 07:48:29'),
(9, 'Novel 2', 'seto ', 450.00, 3, 'nov2.jpg', 'novel2.pdf', '2026-02-12 07:48:29'),
(10, 'Novel 3', 'salina', 500.00, 3, 'nov3.jpg', 'novel3.pdf', '2026-02-12 07:48:29'),
(11, 'Novel 5', 'Jiban', 550.00, 3, 'nov5.jpg', 'novel4.pdf', '2026-02-12 07:48:29'),
(12, 'Science 2', 'kishor', 750.00, 2, 'sci2.jpg', 'science2.pdf', '2026-02-12 07:48:29'),
(13, 'Science 3', 'Hellio', 700.00, 2, 'sci3.jpg', 'science3.pdf', '2026-02-12 07:48:29'),
(14, 'Science 4', 'william', 650.00, 2, 'sci4.jpg', 'science4.pdf', '2026-02-12 07:48:29'),
(15, 'Science 5', 'jhon jhon', 600.00, 2, '1771094522_sci2.jpg', 'science5.pdf', '2026-02-12 07:48:29'),
(17, 'art1', 'happyyyy', 200.00, 3, '1771094642_art1.jpg', '1771087609_biography2.pdf', '2026-02-14 16:46:49');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `description`, `image`, `created_at`) VALUES
(1, 'art', 'Books for personal growth', '1770950127_art1.jpg', '2026-02-11 05:06:40'),
(2, 'Science Fiction', 'Futuristic and imaginative stories', '1770918162_sci2.jpg', '2026-02-11 05:06:40'),
(3, 'Novel', NULL, '1770917724_nov2.jpg', '2026-02-11 08:45:53'),
(4, 'Biography', NULL, '1771087724_nov5.jpg', '2026-02-12 07:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL,
  `method` enum('fonepay','khalti','esewa') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('initiated','success','failed') DEFAULT 'initiated',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `success_message` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `purchase_id`, `method`, `amount`, `status`, `created_at`, `success_message`) VALUES
(1, 84, 'esewa', 600.00, 'success', '2026-02-16 14:58:38', 'Payment Successful via eSewa'),
(2, 85, 'esewa', 550.00, 'success', '2026-02-16 14:59:23', 'Payment Successful via eSewa'),
(3, 88, 'esewa', 550.00, 'success', '2026-02-16 15:08:08', 'Payment Successful via eSewa'),
(4, 90, 'esewa', 1200.00, 'success', '2026-02-16 16:24:33', 'Payment Successful via eSewa'),
(5, 91, 'esewa', 600.00, 'success', '2026-02-17 03:07:12', 'Payment Successful via eSewa'),
(6, 92, 'esewa', 200.00, 'success', '2026-02-17 05:26:55', 'Payment Successful via eSewa'),
(7, 93, 'esewa', 600.00, 'success', '2026-02-17 06:08:58', 'Payment Successful via eSewa');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `purchased_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` enum('fonepay','khalti','esewa') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `user_id`, `book_id`, `quantity`, `price`, `purchased_at`, `payment_method`, `created_at`) VALUES
(48, 3, 15, 1, 600.00, '2026-02-12 18:50:27', 'fonepay', '2026-02-12 18:50:27'),
(49, 3, 14, 1, 650.00, '2026-02-12 18:50:27', 'fonepay', '2026-02-12 18:50:27'),
(50, 3, 9, 1, 450.00, '2026-02-12 18:50:41', 'esewa', '2026-02-12 18:50:41'),
(51, 3, 8, 1, 600.00, '2026-02-12 18:50:41', 'esewa', '2026-02-12 18:50:41'),
(52, 3, 4, 1, 600.00, '2026-02-12 18:50:41', 'esewa', '2026-02-12 18:50:41'),
(53, 3, 2, 1, 340.00, '2026-02-13 01:51:54', 'fonepay', '2026-02-13 01:51:54'),
(54, 3, 15, 1, 600.00, '2026-02-13 02:04:03', 'khalti', '2026-02-13 02:04:03'),
(55, 3, 2, 1, 340.00, '2026-02-13 03:34:35', 'fonepay', '2026-02-13 03:34:35'),
(56, 3, 15, 1, 600.00, '2026-02-13 03:36:56', 'esewa', '2026-02-13 03:36:56'),
(57, 3, 4, 1, 600.00, '2026-02-13 05:42:51', 'khalti', '2026-02-13 05:42:51'),
(58, 3, 3, 1, 400.00, '2026-02-13 08:07:37', 'khalti', '2026-02-13 08:07:37'),
(59, 3, 15, 1, 600.00, '2026-02-13 08:07:37', 'khalti', '2026-02-13 08:07:37'),
(60, 5, 17, 1, 1850.00, '2026-02-14 18:24:12', 'esewa', '2026-02-14 18:24:12'),
(61, 5, 7, 1, 1850.00, '2026-02-14 18:24:12', 'esewa', '2026-02-14 18:24:12'),
(62, 5, 4, 1, 1850.00, '2026-02-14 18:24:12', 'esewa', '2026-02-14 18:24:12'),
(63, 5, 3, 1, 1850.00, '2026-02-14 18:24:12', 'esewa', '2026-02-14 18:24:12'),
(64, 3, 15, 1, 1150.00, '2026-02-14 18:30:51', 'esewa', '2026-02-14 18:30:51'),
(65, 3, 11, 1, 1150.00, '2026-02-14 18:30:51', 'esewa', '2026-02-14 18:30:51'),
(66, 3, 12, 1, 1300.00, '2026-02-14 18:32:50', 'esewa', '2026-02-14 18:32:50'),
(67, 3, 11, 1, 1300.00, '2026-02-14 18:32:50', 'esewa', '2026-02-14 18:32:50'),
(68, 3, 15, 1, 600.00, '2026-02-14 18:38:02', 'esewa', '2026-02-14 18:38:02'),
(69, 5, 6, 1, 1150.00, '2026-02-14 18:40:53', 'esewa', '2026-02-14 18:40:53'),
(70, 5, 5, 1, 1150.00, '2026-02-14 18:40:53', 'esewa', '2026-02-14 18:40:53'),
(71, 3, 17, 1, 800.00, '2026-02-14 18:49:20', 'esewa', '2026-02-14 18:49:20'),
(72, 3, 15, 1, 800.00, '2026-02-14 18:49:20', 'esewa', '2026-02-14 18:49:20'),
(73, 3, 17, 1, 800.00, '2026-02-14 18:52:21', 'esewa', '2026-02-14 18:52:21'),
(74, 3, 15, 1, 800.00, '2026-02-14 18:52:21', 'esewa', '2026-02-14 18:52:21'),
(75, 3, 8, 1, 1200.00, '2026-02-15 06:25:05', 'esewa', '2026-02-15 06:25:05'),
(76, 3, 4, 1, 1200.00, '2026-02-15 06:25:05', 'esewa', '2026-02-15 06:25:05'),
(77, 3, 4, 1, 600.00, '2026-02-15 06:31:42', 'esewa', '2026-02-15 06:31:42'),
(78, 3, 17, 1, 200.00, '2026-02-15 06:40:35', 'esewa', '2026-02-15 06:40:35'),
(79, 3, 14, 1, 650.00, '2026-02-15 06:41:37', 'esewa', '2026-02-15 06:41:37'),
(80, 3, 17, 1, 800.00, '2026-02-16 10:48:37', 'esewa', '2026-02-16 10:48:37'),
(81, 3, 15, 1, 800.00, '2026-02-16 10:48:37', 'esewa', '2026-02-16 10:48:37'),
(82, 3, 15, 1, 1000.00, '2026-02-16 14:51:09', 'esewa', '2026-02-16 14:51:09'),
(83, 3, 3, 1, 1000.00, '2026-02-16 14:51:09', 'esewa', '2026-02-16 14:51:09'),
(84, 3, 15, 1, 600.00, '2026-02-16 14:58:38', 'esewa', '2026-02-16 14:58:38'),
(85, 3, 11, 1, 550.00, '2026-02-16 14:59:23', 'esewa', '2026-02-16 14:59:23'),
(86, 3, 11, 1, 550.00, '2026-02-16 15:01:44', 'esewa', '2026-02-16 15:01:44'),
(87, 3, 14, 1, 650.00, '2026-02-16 15:04:24', 'esewa', '2026-02-16 15:04:24'),
(88, 3, 11, 1, 550.00, '2026-02-16 15:08:08', 'esewa', '2026-02-16 15:08:08'),
(89, 3, 7, 1, 1200.00, '2026-02-16 16:24:33', 'esewa', '2026-02-16 16:24:33'),
(90, 3, 6, 1, 1200.00, '2026-02-16 16:24:33', 'esewa', '2026-02-16 16:24:33'),
(91, 3, 4, 1, 600.00, '2026-02-17 03:07:12', 'esewa', '2026-02-17 03:07:12'),
(92, 3, 17, 1, 200.00, '2026-02-17 05:26:55', 'esewa', '2026-02-17 05:26:55'),
(93, 3, 15, 1, 600.00, '2026-02-17 06:08:58', 'esewa', '2026-02-17 06:08:58');

-- --------------------------------------------------------

--
-- Table structure for table `table_admin`
--

CREATE TABLE `table_admin` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `table_admin`
--

INSERT INTO `table_admin` (`id`, `full_name`, `username`, `password`, `created_at`) VALUES
(1, 'Sudesh Lama', 'admin', '$2y$10$fCR1AGRrCtvOPCU9zX8uk.J7zNOf7SJZChkLqOsQy8pCDPGf9.LPi', '2026-02-11 05:06:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `address`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Nabina paheli', 'sujatabnt123@gmail.com', 'Bhaisepati', '9820202020', '$2y$10$fCR1AGRrCtvOPCU9zX8uk.J7zNOf7SJZChkLqOsQy8pCDPGf9.LPi', 'customer', '2026-02-12 03:18:40'),
(2, 'Kabita Moktan', 'lila@gmail.com', 'Bhaisepati', '9820349429', '$2y$10$fCR1AGRrCtvOPCU9zX8uk.J7zNOf7SJZChkLqOsQy8pCDPGf9.LPi', 'customer', '2026-02-13 08:10:24'),
(3, 'Naina Shakya', 'hari@gmail.com', 'Bhaisepati', '98191919911', '$2y$10$fCR1AGRrCtvOPCU9zX8uk.J7zNOf7SJZChkLqOsQy8pCDPGf9.LPi', 'customer', '2026-02-14 06:24:11'),
(4, 'Narina lama', 'bharat@gmail.com', 'Bhaisepati', '9820202020', '$2y$10$fCR1AGRrCtvOPCU9zX8uk.J7zNOf7SJZChkLqOsQy8pCDPGf9.LPi', 'customer', '2026-02-17 03:06:32');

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_id` (`purchase_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `table_admin`
--
ALTER TABLE `table_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `table_admin`
--
ALTER TABLE `table_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
