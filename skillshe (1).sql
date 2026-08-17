-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2026 at 12:54 PM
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
-- Database: `skillshe`
--

-- --------------------------------------------------------

--
-- Table structure for table `buyers`
--

CREATE TABLE `buyers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `buyer_id` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `order_date` datetime DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `seller_id`, `service_id`, `total_price`, `buyer_id`, `status`, `order_date`, `created_at`, `price`) VALUES
(1, 3, 1, 5000.00, 5, 'pending', '2026-06-07 22:32:41', '2026-06-07 17:32:41', 5000.00),
(2, 0, 1, NULL, 5, 'pending', '2026-06-07 22:33:35', '2026-06-07 17:33:35', 0.00),
(3, 0, 1, NULL, 5, 'pending', '2026-06-07 22:36:35', '2026-06-07 17:36:35', 0.00),
(4, 0, 1, NULL, 5, 'pending', '2026-06-07 22:38:03', '2026-06-07 17:38:03', 0.00),
(5, 0, 1, NULL, 5, 'pending', '2026-06-07 22:42:46', '2026-06-07 17:42:46', 0.00),
(6, 2, 1, NULL, 5, 'completed', '2026-06-07 23:11:33', '2026-06-07 18:11:33', 0.00),
(7, 2, 1, NULL, 5, 'completed', '2026-06-07 23:11:48', '2026-06-07 18:11:48', 0.00),
(8, 2, 1, NULL, 5, 'completed', '2026-06-07 23:14:22', '2026-06-07 18:14:22', 0.00),
(9, 2, 1, NULL, 10, 'completed', '2026-06-07 23:16:59', '2026-06-07 18:16:59', 0.00),
(10, 2, 1, NULL, 0, 'pending', '2026-06-07 23:23:26', '2026-06-07 18:23:26', 0.00),
(11, 3, 2, NULL, 0, 'pending', '2026-06-07 23:23:52', '2026-06-07 18:23:52', 0.00),
(12, 2, 1, NULL, 0, 'pending', '2026-06-07 23:24:40', '2026-06-07 18:24:40', 0.00),
(13, 2, 1, NULL, 0, 'completed', '2026-06-07 23:39:35', '2026-06-07 18:39:35', 0.00),
(14, 0, 3, NULL, 14, 'pending', '2026-06-08 00:40:52', '2026-06-07 19:40:52', 0.00),
(15, 0, 2, NULL, 14, 'pending', '2026-06-08 00:50:22', '2026-06-07 19:50:22', 0.00),
(16, 0, 4, NULL, 16, 'pending', '2026-06-08 01:00:39', '2026-06-07 20:00:39', 0.00),
(17, 0, 3, NULL, 19, 'pending', '2026-06-08 15:10:34', '2026-06-08 10:10:34', 0.00),
(18, 0, 3, NULL, 19, 'completed', '2026-06-08 15:31:36', '2026-06-08 10:31:36', 0.00),
(19, 0, 6, NULL, 22, 'pending', '2026-06-08 19:46:22', '2026-06-08 14:46:22', 0.00),
(20, 0, 5, NULL, 22, 'completed', '2026-06-08 19:47:19', '2026-06-08 14:47:19', 0.00),
(21, 0, 1, NULL, 23, 'in_progress', '2026-06-08 21:51:13', '2026-06-08 16:51:13', 0.00),
(22, 0, 4, NULL, 23, 'completed', '2026-06-08 21:53:41', '2026-06-08 16:53:41', 0.00),
(23, 0, 6, NULL, 24, 'completed', '2026-06-08 22:40:44', '2026-06-08 17:40:44', 0.00),
(24, 0, 7, NULL, 27, 'pending', '2026-06-09 07:57:08', '2026-06-09 02:57:08', 0.00),
(25, 0, 7, NULL, 29, 'pending', '2026-06-09 11:25:45', '2026-06-09 06:25:45', 0.00),
(26, 0, 7, NULL, 31, 'pending', '2026-06-09 13:07:28', '2026-06-09 08:07:28', 0.00),
(27, 0, 5, NULL, 32, 'pending', '2026-06-09 13:19:41', '2026-06-09 08:19:41', 0.00),
(28, 0, 7, NULL, 33, 'completed', '2026-06-09 13:55:57', '2026-06-09 08:55:57', 0.00),
(29, 0, 4, NULL, 35, 'pending', '2026-06-09 20:32:00', '2026-06-09 15:32:00', 0.00),
(30, 0, 6, NULL, 37, 'pending', '2026-06-10 15:16:37', '2026-06-10 10:16:37', 0.00),
(31, 0, 9, NULL, 39, 'pending', '2026-06-10 15:41:50', '2026-06-10 10:41:50', 0.00),
(32, 0, 7, NULL, 39, 'pending', '2026-06-10 16:21:01', '2026-06-10 11:21:01', 0.00),
(33, 0, 9, NULL, 39, 'pending', '2026-06-10 16:27:58', '2026-06-10 11:27:58', 0.00),
(34, 0, 9, NULL, 39, 'pending', '2026-06-10 16:42:17', '2026-06-10 11:42:17', 0.00),
(35, 0, 10, NULL, 39, 'pending', '2026-06-10 18:36:13', '2026-06-10 13:36:13', 0.00),
(36, 0, 11, NULL, 42, 'pending', '2026-06-11 01:56:21', '2026-06-10 20:56:21', 0.00),
(37, 0, 12, NULL, 39, 'completed', '2026-06-11 15:30:18', '2026-06-11 10:30:18', 0.00),
(38, 0, 12, NULL, 39, 'pending', '2026-06-13 13:13:25', '2026-06-13 08:13:25', 0.00),
(39, 0, 12, NULL, 39, 'pending', '2026-06-13 13:18:07', '2026-06-13 08:18:07', 0.00),
(40, 0, 13, NULL, 50, 'delivered', '2026-06-13 17:16:18', '2026-06-13 12:16:18', 0.00),
(41, 0, 13, NULL, 39, 'delivered', '2026-06-13 19:39:34', '2026-06-13 14:39:34', 0.00),
(42, 0, 13, NULL, 51, 'delivered', '2026-06-13 20:04:29', '2026-06-13 15:04:29', 0.00),
(43, 0, 13, NULL, 39, 'completed', '2026-06-13 20:52:18', '2026-06-13 15:52:18', 0.00),
(44, 0, 13, NULL, 52, 'pending', '2026-06-14 01:48:50', '2026-06-13 20:48:50', 0.00),
(45, 0, 14, NULL, 55, 'completed', '2026-06-15 12:17:26', '2026-06-15 07:17:26', 0.00),
(46, 0, 16, NULL, 56, 'cancelled', '2026-07-06 22:34:32', '2026-07-06 17:34:32', 0.00),
(47, 0, 16, NULL, 59, 'completed', '2026-07-06 22:39:52', '2026-07-06 17:39:52', 0.00),
(48, 58, 16, 5000.00, 60, 'completed', '2026-07-07 00:19:25', '2026-07-06 19:19:25', 5000.00),
(49, 58, 16, 5000.00, 56, 'completed', '2026-07-07 13:29:09', '2026-07-07 08:29:09', 5000.00),
(50, 58, 16, 5000.00, 60, 'completed', '2026-07-07 13:30:37', '2026-07-07 08:30:37', 5000.00),
(51, 62, 17, 5000.00, 61, 'completed', '2026-07-09 00:24:36', '2026-07-08 19:24:36', 5000.00),
(52, 62, 18, 2500.00, 61, 'delivered', '2026-07-09 13:02:27', '2026-07-09 08:02:27', 2500.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_messages`
--

CREATE TABLE `order_messages` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `sender_type` enum('admin','buyer','seller') NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_messages`
--

INSERT INTO `order_messages` (`id`, `order_id`, `seller_id`, `sender_type`, `sender_id`, `message`, `created_at`) VALUES
(1, 28, 0, 'admin', 1, 'hello a ka order place ho gaya hy ', '2026-06-09 15:10:47'),
(2, 26, 0, 'admin', 1, 'place your order', '2026-06-09 15:28:27'),
(3, 26, 0, 'admin', 1, 'place your order', '2026-06-09 15:28:32'),
(4, 29, 0, 'buyer', 35, 'hello', '2026-06-09 15:49:36'),
(5, 29, 0, 'admin', 1, 'place your order', '2026-06-09 15:50:38'),
(6, 29, 0, 'admin', 1, 'place your order', '2026-06-09 15:50:43'),
(7, 30, 0, 'buyer', 37, 'hello', '2026-06-10 10:16:59'),
(8, 31, 0, '', 38, 'place your order', '2026-06-10 11:02:17'),
(9, 31, 0, '', 38, 'hello', '2026-06-10 11:17:47'),
(10, 34, 38, 'buyer', 39, 'maira order vkab tk aye ga ', '2026-06-10 11:42:34'),
(11, 34, 0, '', 38, '1 day left', '2026-06-10 11:46:32'),
(12, 34, 38, '', 38, 'ok ty ', '2026-06-10 11:53:52'),
(13, 35, 38, 'buyer', 39, 'hello  ya order kab tk ana hy buyer hon mainn ', '2026-06-10 13:36:43'),
(14, 35, 38, '', 38, 'kal tk seller ', '2026-06-10 13:37:47'),
(15, 35, 38, 'seller', 38, '3 tk', '2026-06-10 15:40:16'),
(16, 36, 41, 'buyer', 42, 'hi', '2026-06-10 20:56:31'),
(17, 36, 41, 'seller', 41, 'yess ', '2026-06-10 20:57:16'),
(18, 36, 0, 'admin', 1, 'hi', '2026-06-11 06:32:17'),
(19, 37, 48, 'buyer', 39, 'kab tk mill sakta order', '2026-06-11 10:30:34'),
(20, 37, 48, 'seller', 48, 'as soon as possible', '2026-06-11 10:31:58'),
(21, 37, 48, 'seller', 48, 'hi ', '2026-06-13 08:11:54'),
(22, 37, 48, 'seller', 48, 'plz', '2026-06-13 08:16:10'),
(23, 39, 48, 'buyer', 39, 'where my  order', '2026-06-13 08:18:23'),
(24, 39, 48, 'buyer', 39, 'yess', '2026-06-13 08:19:09'),
(25, 39, 48, 'seller', 48, 'heelo', '2026-06-13 08:21:06'),
(26, 37, 48, 'seller', 48, 'hi', '2026-06-13 10:08:51'),
(27, 37, 48, 'buyer', 39, 'acha ok ', '2026-06-13 10:22:46'),
(28, 38, 48, 'buyer', 39, 'hi', '2026-06-13 10:23:00'),
(29, 37, 48, 'seller', 48, 'yess', '2026-06-13 10:23:54'),
(30, 39, 0, 'buyer', 39, 'hi', '2026-06-13 10:40:14'),
(31, 39, 0, 'buyer', 39, 'yess', '2026-06-13 10:41:06'),
(32, 39, 48, 'seller', 48, 'g', '2026-06-13 10:43:14'),
(33, 38, 48, 'seller', 48, 'yess', '2026-06-13 10:49:24'),
(34, 39, 48, 'buyer', 39, 'ap rahty kahan hain saahil', '2026-06-13 10:56:54'),
(35, 39, 48, 'seller', 48, 'me at home', '2026-06-13 10:58:07'),
(36, 39, 48, 'seller', 48, 'nice', '2026-06-13 11:01:42'),
(37, 39, 48, 'buyer', 39, 'nice', '2026-06-13 11:02:27'),
(38, 39, 48, 'seller', 48, 'g', '2026-06-13 11:03:53'),
(39, 39, 48, 'buyer', 39, 'ji', '2026-06-13 11:16:05'),
(40, 38, 48, 'seller', 48, 'hi', '2026-06-13 11:17:48'),
(41, 39, 48, 'seller', 48, 'hi', '2026-06-13 11:22:46'),
(42, 39, 48, 'seller', 48, 'yess', '2026-06-13 11:23:05'),
(43, 39, 48, 'buyer', 39, 'hi', '2026-06-13 11:24:23'),
(44, 38, 48, 'seller', 48, 'g', '2026-06-13 11:25:04'),
(45, 42, 49, 'buyer', 51, 'heelo', '2026-06-13 15:04:40'),
(46, 43, 49, 'buyer', 39, 'hello', '2026-06-13 15:52:44'),
(47, 43, 49, 'buyer', 39, 'hi', '2026-06-13 18:31:08'),
(48, 43, 49, 'seller', 49, 'yess im seller', '2026-06-13 18:51:10'),
(49, 43, 0, 'admin', 49, 'ok', '2026-06-13 19:10:24'),
(50, 43, 0, 'admin', 49, 'seller', '2026-06-13 19:13:46'),
(51, 43, 0, 'admin', 49, 'main seller hon', '2026-06-13 19:14:50'),
(52, 43, 0, 'admin', 39, 'hi', '2026-06-13 19:34:43'),
(53, 43, 0, 'admin', 39, 'hi', '2026-06-13 19:36:05'),
(54, 43, 0, 'admin', 49, 'hi', '2026-06-13 19:39:45'),
(55, 43, 0, 'admin', 49, 'main seller', '2026-06-13 19:41:26'),
(56, 43, 0, 'admin', 49, 'main buyer', '2026-06-13 19:41:35'),
(57, 43, 0, 'admin', 49, 'main seller', '2026-06-13 19:41:58'),
(58, 43, 0, 'admin', 49, 'main buyer', '2026-06-13 19:42:14'),
(59, 43, 0, 'admin', 49, 'main seller', '2026-06-13 19:42:30'),
(60, 43, 0, 'admin', 39, 'hi main buyer hon', '2026-06-13 19:49:01'),
(61, 43, 0, 'admin', 49, 'main seller hon ', '2026-06-13 19:50:28'),
(62, 43, 49, 'seller', 49, 'hi im seller', '2026-06-13 20:20:36'),
(63, 43, 49, 'buyer', 39, 'hi im buyer', '2026-06-13 20:21:21'),
(64, 43, 49, 'buyer', 39, 'kaisy hain a saahil', '2026-06-13 20:23:11'),
(65, 43, 49, 'seller', 49, 'main theek', '2026-06-13 20:24:24'),
(66, 43, 49, 'seller', 49, 'a kaisy', '2026-06-13 20:24:37'),
(67, 43, 49, 'seller', 49, 'main b theek', '2026-06-13 20:24:53'),
(68, 43, 49, 'seller', 49, 'mashaAllah', '2026-06-13 20:25:11'),
(69, 43, 49, 'buyer', 39, 'good', '2026-06-13 20:25:56'),
(70, 44, 49, 'buyer', 52, 'hello silaikarahi', '2026-06-14 14:54:08'),
(71, 44, 49, 'seller', 49, 'yess main i help u', '2026-06-14 14:55:30'),
(72, 45, 54, 'buyer', 55, 'hi', '2026-06-15 07:17:36'),
(73, 45, 54, 'seller', 54, 'yess main i help u', '2026-06-15 07:18:33'),
(74, 45, 54, 'seller', 54, 'order', '2026-06-15 07:19:33'),
(75, 45, 54, 'seller', 54, 'yess', '2026-06-15 07:19:45'),
(76, 45, 54, 'seller', 54, 'kab tk aye ga', '2026-06-15 07:20:06'),
(77, 45, 54, 'buyer', 55, 'g batain kab tk', '2026-06-15 07:21:29'),
(78, 45, 54, 'buyer', 55, 'like which day', '2026-06-15 07:22:30'),
(79, 45, 54, 'seller', 54, 'kal tk', '2026-06-15 07:24:00'),
(80, 45, 54, 'buyer', 55, 'ok', '2026-06-15 09:51:37'),
(81, 45, 54, 'seller', 54, 'g', '2026-06-15 10:02:12'),
(82, 45, 54, 'buyer', 55, 'thanks', '2026-06-15 10:09:30'),
(83, 44, 49, 'seller', 49, 'hi', '2026-06-15 10:10:26'),
(84, 46, 58, 'buyer', 56, 'hello mujy kal tk home decode karwana hy', '2026-07-06 17:35:10'),
(85, 47, 58, 'buyer', 59, 'HI', '2026-07-06 17:40:42'),
(86, 47, 58, 'seller', 58, 'hello', '2026-07-06 18:21:41'),
(87, 46, 58, 'seller', 58, 'ok kis tym', '2026-07-06 18:27:54'),
(88, 46, 58, 'seller', 58, '??', '2026-07-06 19:40:31'),
(89, 46, 58, 'seller', 58, '3 pm', '2026-07-06 19:41:16'),
(90, 46, 58, 'seller', 58, 'ok', '2026-07-06 19:41:49'),
(91, 48, 58, 'seller', 58, 'hi', '2026-07-06 19:48:50'),
(92, 48, 58, 'buyer', 60, 'hello', '2026-07-06 19:49:32'),
(93, 46, 58, 'seller', 58, 'hi', '2026-07-08 12:42:15'),
(94, 51, 62, 'buyer', 61, 'hi', '2026-07-08 19:25:08'),
(95, 51, 62, 'seller', 62, 'yess dear may i help u', '2026-07-08 19:32:36'),
(96, 46, 58, 'seller', 58, 'hi', '2026-07-09 07:01:23'),
(97, 46, 58, 'buyer', 56, 'g', '2026-07-09 07:02:08'),
(98, 52, 62, 'buyer', 61, 'hey is this available', '2026-07-09 08:03:02'),
(99, 52, 62, 'seller', 62, 'yes', '2026-07-09 08:04:31'),
(100, 52, 62, 'buyer', 61, 'ok', '2026-07-09 08:10:44'),
(101, 52, 62, 'seller', 62, 'its delivered', '2026-07-09 08:44:49'),
(102, 52, 62, 'seller', 62, 'hey', '2026-07-09 09:02:12');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `service_id`, `rating`, `comment`, `created_at`) VALUES
(1, 2, 1, 4, 'work so good', '2026-06-07 11:40:31'),
(2, 1, 4, 3, 'kamaal', '2026-06-07 20:59:07'),
(4, 34, 8, 5, 'food was so good', '2026-06-09 14:03:22');

-- --------------------------------------------------------

--
-- Table structure for table `sellers`
--

CREATE TABLE `sellers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `shop_name` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sellers`
--

INSERT INTO `sellers` (`id`, `name`, `email`, `phone`, `shop_name`, `password`, `created_at`) VALUES
(16, 'sumaira', 'sumera@gmail.com', '300199888', 'cooking', '$2y$10$kusvcPaSaRZEO0HGANVDxO/wAdOFBMBNT1hl3IUK7SXgs40P92IPi', '2026-06-08 13:20:48'),
(17, 'hassan', 'hassan@gmail.com', '03457755430', 'acadmic', '$2y$10$88fbjN7zaNtcmHbt3sonD.93hqUCKX4jD4RAhsuSm0uDeoliSAnk.', '2026-06-14 19:07:40'),
(18, 'suman', 'suman@gmail.com', '0987654321', 'creation', '$2y$10$meLeZrTvVm5WV4xO./6PQOlN358fueOsQw/xVMeofEOP9.vvWM1zW', '2026-06-27 09:50:29');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `voice_file` varchar(255) DEFAULT NULL,
  `seller_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `price`, `image`, `voice_file`, `seller_id`, `description`, `category`, `category_id`, `phone`) VALUES
(1, 'Handcrafted', 1500, '1780832358_pic13png.jfif', NULL, 2, 'Unique handmade crafts, customized gifts, home décor items, and creative artistic products made with passion and attention to detail. ✨🎨🧵', 'handcrafted', NULL, '030011113343'),
(2, 'Grafic Desing', 1000, '1780834056_garfic amage png.jpg', NULL, 3, 'Professional graphic designing services available hain jisme logo design, social media posts, banners, flyers aur branding materials shamil hain. Attractive aur modern designs jo aap ke business ko professional aur unique look dete hain. 🎨🚀', 'graphic-design', NULL, '03061888675'),
(3, 'cooking', 500, '1780857822_food4png.jfif', NULL, 13, 'homemade food jo ap chaho or wo b mazeedar', 'lazeez', NULL, '03061888675'),
(4, 'Mahandi', 500, '1780862220_mahandi png.jfif', NULL, 15, '\"Creative and skilled Mehndi Artist with expertise in bridal, Arabic, Indo-Arabic, and traditional henna designs. Passionate about creating elegant and customized patterns that enhance the beauty of every occasion. Dedicated to providing neat, detailed, and long-lasting mehndi artwork while ensuring client satisfaction through professionalism and attention to detail.\"', 'beauty zone', NULL, '030011113343'),
(5, 'nurse', 2000, '1780926200_patient care png.jfif', '1780926200_voice.webm', 20, 'Professional and compassionate nursing care services for patients at home. Assistance with medication management, vital signs monitoring, personal hygiene, mobility support, wound care, elderly care, and post-hospital recovery. Dedicated to providing safe, comfortable, and quality patient care tailored to individual needs.', 'patient-care', NULL, '03061888675'),
(6, 'Studies', 7000, '1780929624_download (14).jfif', '1780929624_voice.webm', 21, 'I offer academic support and tutoring services for students of different grades and subjects. I help with homework, assignments, exam preparation, study planning, and concept understanding in a friendly and professional manner. My goal is to help students improve their learning skills, confidence, and academic performance through personalized guidance.\r\n', 'acadmic', NULL, '030011113343'),
(7, 'photograpic', 5000, '1780941332_pics.jfif', '', 26, 'Capture your special moments with high-quality photography. I offer professional photography services for events, birthdays, family gatherings, product shoots, portraits, and social media content. I use creative angles, proper lighting, and professional editing to deliver beautiful photos that match your needs.', 'photography', NULL, '03061888675'),
(8, 'cooking', 1000, '1780995520_food4png.jfif', '', 34, 'cooking platform', 'lazeez', NULL, '03061888675'),
(13, 'silaikarrai', 5000, '1781350671_silaikarahi.jfif', '', 49, 'we steach all your dream clouth', 'silai karahi', NULL, '03061888675'),
(14, 'Baking', 2200, '1781507636_cakepic.jfif', '1781507636_voice.webm', 54, 'Professional homemade baking services available for birthdays, weddings, anniversaries, baby showers, and all special occasions. I prepare fresh, delicious, and beautifully decorated cakes, cupcakes, brownies, and other baked items using quality ingredients. Customized designs and flavors are available according to your requirements. Order in advance to make your celebrations extra special with tasty and hygienically prepared baked goods.\r\n', 'lazeez', NULL, '03061888675'),
(16, 'home decore', 5000, '1783359152_decore home.jfif', '1783359152_voice.webm', 58, 'Transform your home into a beautiful and comfortable space with our professional home décor service. We provide stylish decoration solutions for bedrooms, living rooms, dining areas, and other home spaces according to your taste and budget. Whether you want a modern, elegant, or traditional look, we ensure quality work, attention to detail, and customer satisfaction. Book now to give your home a fresh and attractive new appearance.', 'beauty zone', NULL, '03061888675'),
(18, 'figeta pizza', 2500, '1783584055_pizza-pizza-filled-with-tomatoes-salami-olives_140725-1200.avif', '', 62, 'Enjoy fresh, delicious, and hygienically prepared homemade pizza made with premium ingredients. We offer a crispy crust, rich cheese, fresh vegetables, and flavorful toppings to satisfy every pizza lover. Perfect for family dinners, parties, birthdays, and special occasions. Every pizza is made fresh after your order to ensure the best taste and quality.\r\n\r\n', 'lazeez', NULL, '030011113343');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT 'default-user.png',
  `role` enum('admin','seller','buyer') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(255) NOT NULL,
  `status` enum('active','blocked') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `profile_image`, `role`, `created_at`, `name`, `status`) VALUES
(1, 'haniya', 'haniya@gmail', '$2y$10$4kbzeFkOexX4C2YYF9jBye4BrklVazQ1z6JMln0kEETNrWEeLFOxa', NULL, 'default-user.png', 'admin', '2026-06-07 10:46:35', '', 'active'),
(2, 'aroj', 'aroj@gmail.com', '$2y$10$2.hCslAqr8gpQ/hCwLSBxeVS/rQAoPy8u.8WSZkbbVg/oY0LDB9K2', NULL, 'default-user.png', 'seller', '2026-06-07 10:53:32', '', 'active'),
(3, 'aiman', 'aiman@gmail.com', '$2y$10$wrlKdIgILqiqecWmVl14ieYLdCH2nxrojzRN.Ss02XN1E3F0Cnj6S', NULL, 'default-user.png', 'seller', '2026-06-07 11:42:00', '', 'active'),
(4, 'Umer Ahmed', 'umer@gmail.com', '$2y$10$8KS2T.oB7dDGgpzzDZEC2.JwVkv9t6dwhj5evMjrNYlffEmR0DITi', NULL, 'default-user.png', 'buyer', '2026-06-07 12:10:31', '', 'active'),
(6, 'amar', 'amar@gmail.com', '$2y$10$iDtbSQ2qhyIl5oOEFYBwbupWwYDCDq2wqd7X.21ocOwziTQOVrmp6', NULL, 'default-user.png', 'buyer', '2026-06-07 12:51:20', '', 'active'),
(7, 'hamza', 'hamza@gamil.com', '$2y$10$Y.ghD7D6BQazL/BwEJzyfew03s5fKEJnk90RMysOeew5HENWAfay2', NULL, 'default-user.png', 'buyer', '2026-06-07 13:53:48', '', 'active'),
(8, 'mantaha', 'mantaha@gmail.com', '$2y$10$wLmCR5hG82lMWzAtpWjRG.WIb3h3jE5syXRNrkBKmY29nIBrmfMZe', NULL, 'default-user.png', 'buyer', '2026-06-07 14:23:12', '', 'active'),
(9, 'nimra', 'nimra@gmail.com', '$2y$10$n0HltXOfLcGuPhijqC1DpuGpYwND6Wjq/9qm0C6w.SjmYYmeoIg8O', NULL, 'default-user.png', 'buyer', '2026-06-07 14:49:36', '', 'active'),
(10, 'feezan', 'feezan@gmail.com', '$2y$10$JGKn9QaGJIaGeXRzUOg2GuMhElPc6mwWsQF0ImLzKRwXsj7zQrI/S', NULL, 'default-user.png', 'buyer', '2026-06-07 18:16:27', '', 'active'),
(11, 'sultana', 'suttana@gmail.com', '$2y$10$2C9nk4WTPcSDPeh0vGxB0OTqC1mRHfNtF9920Wvpcu9PdRQQ4/UA6', NULL, 'default-user.png', 'buyer', '2026-06-07 18:37:53', '', 'active'),
(12, 'sam', 'sam@gmail.com', '$2y$10$trLOjAUo.3vzxpPfsckV4ewfHvX/DwPPYtdK2692ER86qK5flJ.cC', NULL, 'default-user.png', 'buyer', '2026-06-07 18:38:59', '', 'active'),
(13, 'najma', 'najma@gmail.com', '$2y$10$geOe5Q8fAkfjuIwDj456hO8Zcpvr3SNNSXFySmc6CPbph7WnBhD4e', NULL, 'default-user.png', 'seller', '2026-06-07 18:41:16', '', 'active'),
(14, 'kaif', 'kaif@gmail.com', '$2y$10$CsCvnMAp9W9NwReMBboG6OSZtJZwHafml6U6JL4ZMFGDvZECJ8.Jq', NULL, 'default-user.png', 'buyer', '2026-06-07 19:25:39', '', 'active'),
(15, 'reem', 'reem@gmail.com', '$2y$10$aXZgdWvaFNaqYvj2P.bFpu1dtXaNHtdh.X/sw6lNPjxQCUppYPD1m', NULL, 'default-user.png', 'seller', '2026-06-07 19:51:25', '', 'active'),
(16, 'fiza', 'fiza@gmail.com', '$2y$10$NWwHPiqyeBb2XCWomaAJzO5ClZO3vuurEHaZmCd/UjXupvOX7T4am', NULL, 'default-user.png', 'buyer', '2026-06-07 20:00:06', '', 'active'),
(17, 'Gurriya', 'Gurriya@gmail.com', '$2y$10$eySf.c8bG0nNRzMG8ejlmeXIjRWC8saG1A1hQqrcx.IXuJOk4BGP2', NULL, 'default-user.png', 'seller', '2026-06-07 20:42:32', '', 'active'),
(18, 'shezadi', 'shezadi@gmail.com', '$2y$10$bs4LKMWQLbt8s9MugIn8tu8Z0eVbvsZbqzWw03IbpsllYSFAlVOX.', NULL, 'default-user.png', 'seller', '2026-06-07 20:43:31', '', 'active'),
(19, 'simba', 'simba@gmail.com', '$2y$10$g736wi3cZnv19QayWV83huI0d4TcmDZFiKAi/M3.igLZS4iBYtUky', NULL, 'default-user.png', 'buyer', '2026-06-08 10:09:55', '', 'active'),
(20, 'natasha', 'natasha@gmail.com', '$2y$10$zKhp2X7guyGG7m0ledIpyeDdzwFhaIFAdmeZ1Hl9cWPotpv4Aleby', NULL, 'default-user.png', 'seller', '2026-06-08 13:28:44', '', 'active'),
(21, 'rizwana', 'rizwana@gmail.com', '$2y$10$kO09eVLVxwO0na6F9qAHF.cJbpdZUKLwbOn5queZg53bp4O167T/.', NULL, 'default-user.png', 'seller', '2026-06-08 14:27:20', '', 'active'),
(22, 'suraj', 'suraj@gmail.com', '$2y$10$teQ80R1CKKW7CccjDhLEvu3GYPQ5xAjqJFEr0e254QY6DBWWH2v.6', NULL, 'default-user.png', 'buyer', '2026-06-08 14:44:05', '', 'active'),
(23, 'maya', 'maya@gmail.com', '$2y$10$aHHmegf5tgVCfxNZfR6aAe/Y/H/PbntYtnFanXucitoPrmEk4Z41q', NULL, 'default-user.png', 'buyer', '2026-06-08 16:50:24', '', 'active'),
(24, 'arman', 'arman@gmail.com', '$2y$10$Xzyx9e7ofzzBBTFMBXSHIugnF2wLOCSuVHkwAtnf8.XEWwi/aUIyK', NULL, 'default-user.png', 'buyer', '2026-06-08 17:40:24', '', 'active'),
(25, 'sheela', 'sheela@gmail.com', '$2y$10$wlyt0wDnpGxQVdefN39sm.S034PGLkO8DPovHHQV97kcv1J8xUeEG', NULL, 'default-user.png', 'seller', '2026-06-08 17:44:03', '', 'active'),
(26, 'aliya', 'aliya@gmail.com', '$2y$10$nWN.k4V6H2W2wkelRl/mxeFzVips4aS7un7wkDbOGX2BQoW38v9iK', NULL, 'default-user.png', 'seller', '2026-06-08 17:54:50', '', 'active'),
(27, 'sultana', 'sultana@gmail.com', '$2y$10$cnJWfoCAxEbmnTOQjhbnyOvlVti8Wpm09/DvkzLjjbebB..3wMmXe', NULL, 'default-user.png', 'buyer', '2026-06-09 02:56:31', '', 'active'),
(29, 'radhika', 'radhika@gmail.com', '$2y$10$e4OpuoCObGvrkdrowwIhLOWYugdxT9Z3d96xiRvd3guG3KGyi1mKa', NULL, 'default-user.png', 'buyer', '2026-06-09 06:25:04', '', 'active'),
(30, 'rajab', 'rajab@gmail.com', '$2y$10$2P8N8DXSNqhfrSIdg/7TSOm0RuxDPlGEQga35fzqfjC2uibFH2AAa', NULL, 'default-user.png', 'buyer', '2026-06-09 06:48:02', '', 'active'),
(31, 'mosa', 'mosa@gmail.com', '$2y$10$9t8Qzo34BUIoSejJ1/uc1OjT00zTmzXl1OV87KmNESv7ixUCMMTbe', NULL, 'default-user.png', 'buyer', '2026-06-09 08:07:02', '', 'active'),
(32, 'yoosif', 'yoosif@gmail.com', '$2y$10$hLG9PdokUUod/JyqTy3vYeJglEZw0Nww2ud0AWDcuEIpYY4NZbEMO', NULL, 'default-user.png', 'buyer', '2026-06-09 08:19:11', '', 'active'),
(33, 'zee', 'zee@gmail.com', '$2y$10$M40JhpSf7J.x/QIfzO5Ib.8DRPZWTd3fNHpM/cd93W1lzcwi8zb8K', NULL, 'default-user.png', 'buyer', '2026-06-09 08:55:27', '', 'active'),
(35, 'komal', 'komal@gmail.com', '$2y$10$owEQGHcPWzeVTzdcECopAuhKMjwKCYflRDbIUiJaWip5CE8j5z7CW', NULL, 'default-user.png', 'buyer', '2026-06-09 15:31:18', '', 'active'),
(36, 'rimjim', 'rimjim@gmail.com', '$2y$10$7rsVCsDmEuTZ/c/HzNa5Au5ibHL0TBgJV4HJCFBBTlH6QQRj8iW66', NULL, 'default-user.png', 'seller', '2026-06-10 09:44:16', '', 'active'),
(37, 'lubna', 'lubna@gmail.com', '$2y$10$Mf2h2YrxA4e3APmi39PsgOdl9h.8aSiH5bmo3xqZvE/46cE0Dwe3O', NULL, 'default-user.png', 'buyer', '2026-06-10 10:16:06', '', 'active'),
(39, 'ali', 'ali@gmail.com', '$2y$10$99be3memPI3LM7siTyL.5uHGisIDkjaQJIhpCIiKelC9iyEHDvZim', NULL, 'default-user.png', 'buyer', '2026-06-10 10:41:26', '', 'active'),
(40, 'zameer', 'zameer@gmail.com', '$2y$10$xG91xYqPrQjxno2A9t5GtO3u7nZvHgZZK3H.o5Our5PdbqZK1/whG', NULL, 'default-user.png', 'seller', '2026-06-10 20:50:46', '', 'active'),
(41, 'zulfi', 'zulfi@gmail.com', '$2y$10$bcLKn1B.PA2m.ra8qhBnJewIx0g6KsEbJj2gjSqJG.YackEDxn5hm', NULL, 'default-user.png', 'seller', '2026-06-10 20:52:52', '', 'active'),
(42, 'hina', 'hina@gmail.com', '$2y$10$XdmncK70etOX1n9OYbG.I.l9E291oGvRQfZgmjexBSkT6ea1sgeB.', NULL, 'default-user.png', 'buyer', '2026-06-10 20:55:51', '', 'active'),
(43, 'Umer Ahmed', 'umerna@gmail.com', '$2y$10$bLDV9vRl3gizsRXymvzn1ejpwRyAHAeSf9yele3r2d6d2YSa.N4u.', NULL, 'default-user.png', 'buyer', '2026-06-10 21:03:45', '', 'active'),
(47, 'nisa', 'nisa@gmail.com', '$2y$10$y2LCQFgFQjdU3YnTeka2veBsLcaKQKth53tkCVkpI3doPvDz7.8Ny', NULL, 'default-user.png', 'seller', '2026-06-11 10:11:01', '', 'active'),
(49, 'saahil', 'saahil@gmail.com', '$2y$10$Q4sk9Wx.6yQzn.Zhr7OV1utZ7xgLswaKG6jXdU058vb4X/PWffUqm', NULL, 'default-user.png', 'seller', '2026-06-13 11:35:31', '', 'active'),
(50, 'mirza', 'mirza@gmail.com', '$2y$10$hDtSNc.dhWrtq74xJID6sOxs2l2b1fGbDWlqv2gPKiQbVx53o.HNW', NULL, 'default-user.png', 'buyer', '2026-06-13 12:15:38', '', 'active'),
(51, 'rasool', 'rasool@gmail.com', '$2y$10$qQj9P/PJOlVwDPNrxeXmSuc6/ua2RGkHYWHh2aEp0MjR3TNHxfPw.', NULL, 'default-user.png', 'buyer', '2026-06-13 15:04:06', '', 'active'),
(52, 'shakeela', 'shakeela@gmail.com', '$2y$10$yPbXfI1EwbeYT2PbenHRke7j.6H48dFujnfWHkAnfqyokDmONo8yW', NULL, 'default-user.png', 'buyer', '2026-06-13 20:48:15', '', 'active'),
(53, 'hamza', 'hamza@gmail.com', '$2y$10$MWRZj/udX3mzHpJfcHCnN.7JHEWX7QvOwWDIgqIE5s7V5fZqEy016', NULL, 'default-user.png', 'seller', '2026-06-15 07:04:33', '', 'active'),
(54, 'hamzi', 'hamzi@gmail.com', '$2y$10$0zuxxE/z/tISeBl/8wd6iuhA7aa5bcth5OqQzkmf8Kose/yGBvqD2', NULL, 'default-user.png', 'seller', '2026-06-15 07:05:44', '', 'active'),
(55, 'zim', 'zim@gmail.com', '$2y$10$72XClQU8f3S89EUCnQBxR.4mcsEkHvo5HC2N7F4W.mhebplRgEEQ6', NULL, 'default-user.png', 'buyer', '2026-06-15 07:15:09', '', 'active'),
(56, 'nadeem', 'nadeem@gmail.com', '$2y$10$/Dwt4C7my83No37BBm.OP.wrFzBP4oaXEKPYdKMrT8QAnKme2iLL6', NULL, 'default-user.png', 'buyer', '2026-07-05 18:31:03', '', 'active'),
(57, 'nadeem1', 'nadeem1@gmail.com', '$2y$10$2F4pvugcZnbNm46.M.EULOI8.st.8iuPyetEU9kvzc//NEcXEN30.', NULL, 'default-user.png', 'seller', '2026-07-05 18:36:29', '', 'active'),
(58, 'romaisa', 'romaisa@gmail.com', '$2y$10$/oYwO9/kfEJfh9K/qC5KheTRL18MZAX.d2HjkFsiNeEv9BwsJcEV2', NULL, 'default-user.png', 'seller', '2026-07-06 12:35:44', '', 'active'),
(59, 'sajjad', 'sajjad@gmail.com', '$2y$10$YJahlBKISNkSSo5128bJTebhlft7zZPkPOPhVB2dV9CR1fS2Py2z6', NULL, 'default-user.png', 'buyer', '2026-07-06 17:39:21', '', 'active'),
(60, 'manat', 'manat@gmail.com', '$2y$10$bjC1BXlVCPiaIFRiyGWDdOQRrRiLmtnOYKbLr9mJHmHsRT3Uh9jQi', NULL, 'default-user.png', 'buyer', '2026-07-06 19:18:30', '', 'active'),
(61, 'jiya', 'jiya@gmail.com', '$2y$10$Sg2J3pbcHopwMLtCqjbBO.Mp0XWbv49MUpBoymGFUMFcEKMjrjfDq', NULL, 'default-user.png', 'buyer', '2026-07-07 11:47:55', '', 'active'),
(62, 'riya', 'riya@gmail.com', '$2y$10$AHqaEFOUzMVhqkeivyLhd.hnV0cH7OmJH2i9m/YHipWhgQUVq/OnS', NULL, 'default-user.png', 'seller', '2026-07-07 16:30:17', '', 'active'),
(63, 'abdullah', 'abdullah@gmail.com', '$2y$10$nB0URCqXaU0uVa4t/J9yX.hR7tSLSgVzBKI/L4ARiWfBDfUFN9GhS', NULL, 'default-user.png', 'buyer', '2026-07-07 16:55:28', '', 'active'),
(64, 'hassan', 'hassan@gmail.com', '$2y$10$B.E1oH2XUL19sw9WfyZHWOI/YYtWpHDUQjuDdr8rvZhwL.wOkjSD2', NULL, 'default-user.png', 'seller', '2026-07-07 16:56:51', '', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buyers`
--
ALTER TABLE `buyers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_messages`
--
ALTER TABLE `order_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buyers`
--
ALTER TABLE `buyers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `order_messages`
--
ALTER TABLE `order_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sellers`
--
ALTER TABLE `sellers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
