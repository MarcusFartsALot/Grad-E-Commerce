-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 02:26 PM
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
-- Database: `e-commerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `banner_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `status` enum('on','off') DEFAULT 'on',
  `created_at` datetime DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`banner_id`, `image_path`, `title`, `status`, `created_at`, `user_id`) VALUES
(4, '1761029748_bingxianbf.jpg', NULL, 'on', '2025-10-21 14:55:48', 1),
(5, '1761029756_vellan.jpg', NULL, 'on', '2025-10-21 14:55:56', 1);

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`cart_id`, `user_id`, `created_at`) VALUES
(1, 3, '2025-10-18 19:21:17'),
(2, 1, '2025-11-27 21:29:31'),
(3, 5, '2025-12-01 12:37:36');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address` text DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `address`, `order_date`, `total_amount`, `status`) VALUES
(2, 3, NULL, '2025-10-21 00:55:10', 30.99, 'cancelled'),
(3, 3, NULL, '2025-10-25 00:34:49', 180.53, 'pending'),
(4, 3, NULL, '2025-11-14 10:33:08', 10.99, 'pending'),
(5, 3, NULL, '2025-11-27 21:35:56', 2.00, 'processing'),
(6, 1, NULL, '2025-11-30 20:52:15', 300.00, 'pending'),
(17, 1, NULL, '2025-11-30 22:39:33', 100.00, 'pending'),
(18, 1, NULL, '2025-11-30 22:40:49', 200.00, 'pending'),
(19, 1, NULL, '2025-11-30 22:42:58', 200.00, 'pending'),
(20, 3, NULL, '2025-11-30 22:57:35', 100.00, 'pending'),
(21, 5, NULL, '2025-12-01 12:37:52', 100.00, 'completed'),
(22, 1, NULL, '2025-12-01 21:08:15', 800.00, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `subtotal`) VALUES
(8, 6, 14, 3, 300.00),
(19, 17, 14, 1, 100.00),
(20, 18, 15, 1, 200.00),
(21, 19, 15, 1, 200.00),
(22, 20, 14, 1, 100.00),
(23, 21, 14, 1, 100.00),
(24, 22, 15, 1, 200.00),
(25, 22, 18, 1, 300.00),
(26, 22, 12, 1, 100.00),
(27, 22, 13, 2, 200.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `product_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `category`, `description`, `price`, `stock`, `status`, `created_at`, `product_image`) VALUES
(12, 'Flower1', 'Flowers', 'flowerflowerflowerflowerflowerflowerflowerflower', 100.00, 100, 'active', '2025-11-27 22:09:15', 'prod_69285b8b67d627.78288272.webp'),
(13, 'Flower2', 'Flowers', 'flowerflowerflowerflowerflowerflowerflowerflower', 100.00, 100, 'active', '2025-11-27 22:09:24', 'prod_69285b9464c952.05396823.webp'),
(14, 'Flower3', 'Flowers', 'flowerflowerflowerflowerflowerflowerflowerflower', 100.00, 100, 'active', '2025-11-27 22:09:33', 'prod_69285b9d8e1c47.95967477.webp'),
(15, 'Gown1', 'GraduationGown', 'GownGownGownGownGownGownGownGownGownGownGownGown', 200.00, 200, 'active', '2025-11-27 22:13:49', 'prod_69285c9d76b038.13222898.jpg'),
(16, 'Gown2', 'GraduationGown', 'GownGownGownGownGownGownGownGownGownGownGownGown', 200.00, 200, 'active', '2025-11-27 22:13:58', 'prod_69285ca6bdc2c0.15099673.jpg'),
(17, 'Gown3', 'GraduationGown', 'GownGownGownGownGownGownGownGownGownGownGownGown', 200.00, 200, 'active', '2025-11-27 22:14:06', 'prod_69285caeb680a2.77952171.jpg'),
(18, 'Dolls1', 'Dolls', 'DollsDollsDollsDollsDollsDollsDolls', 300.00, 300, 'active', '2025-11-27 22:18:36', 'prod_69285dbce2e7a9.66858190.jpg'),
(19, 'Dolls2', 'Dolls', 'DollsDollsDollsDollsDollsDollsDolls', 300.00, 300, 'active', '2025-11-27 22:19:04', 'prod_69285dd83091d5.07450091.jpg'),
(20, 'Dolls3', 'Dolls', 'DollsDollsDollsDollsDollsDollsDolls', 300.00, 300, 'active', '2025-11-27 22:19:25', 'prod_69285ded6d0a18.52698778.jpg'),
(21, 'praga', 'Flowers', 'praga boi', 20.00, 20, 'active', '2025-11-30 22:48:18', 'prod_692c5932d3b8d3.82176103.png'),
(25, 'dw1qa', 'Flowers', 'praga boi', 20.00, 45, 'active', '2025-12-01 10:45:35', 'prod_692d014fcad8f9.75325285.png'),
(26, 'praga', 'Hats', 'nigga', 20.00, 45, 'active', '2025-12-01 10:53:37', 'prod_692d0331436745.09681248.jpg'),
(27, 'bingxian', 'Flowers', 'praga boi', 20.00, 45, 'active', '2025-12-01 10:55:25', 'prod_692d039da86547.04684469.jpg'),
(29, 'bingxian', 'Flowers', 'praga boi', 20.00, 20, 'active', '2025-12-01 11:07:23', 'prod_692d066b120715.22979806.jpg'),
(30, 'flower', 'Flowers', 'praga boi', 1000.00, 45, 'active', '2025-12-01 12:58:05', 'prod_692d205d307aa0.92371604.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `file_name`, `created_at`) VALUES
(53, 27, 'prod_69284f748d2a67.71749706.jpg', '2025-11-27 13:17:40'),
(54, 27, 'prod_69284f748d67f7.12419625.png', '2025-11-27 13:17:40'),
(55, 27, 'prod_69284f748d8c75.82328596.jpg', '2025-11-27 13:17:40'),
(56, 27, 'prod_69284f748daab2.21581787.jpg', '2025-11-27 13:17:40'),
(57, 10, 'prod_6928526a06ecf6.07685991.jpg', '2025-11-27 13:30:18'),
(58, 10, 'prod_6928526a0728a6.96159276.png', '2025-11-27 13:30:18'),
(59, 10, 'prod_6928526a074920.08713322.jpg', '2025-11-27 13:30:18'),
(60, 10, 'prod_6928526a076a86.64327280.jpg', '2025-11-27 13:30:18'),
(68, 12, 'prod_69285b8b67d627.78288272.webp', '2025-11-27 14:09:15'),
(69, 12, 'prod_69285b8b680803.21440503.webp', '2025-11-27 14:09:15'),
(70, 13, 'prod_69285b9464c952.05396823.webp', '2025-11-27 14:09:24'),
(71, 13, 'prod_69285b9464fb37.31683873.webp', '2025-11-27 14:09:24'),
(72, 14, 'prod_69285b9d8e1c47.95967477.webp', '2025-11-27 14:09:33'),
(73, 14, 'prod_69285b9d8e4a92.33832934.webp', '2025-11-27 14:09:33'),
(74, 14, 'prod_69285b9d8e6cd7.39612435.webp', '2025-11-27 14:09:33'),
(75, 15, 'prod_69285c9d76b038.13222898.jpg', '2025-11-27 14:13:49'),
(76, 15, 'prod_69285c9d76f382.29075535.jpg', '2025-11-27 14:13:49'),
(77, 16, 'prod_69285ca6bdc2c0.15099673.jpg', '2025-11-27 14:13:58'),
(78, 16, 'prod_69285ca6bdf891.14803673.jpg', '2025-11-27 14:13:58'),
(79, 17, 'prod_69285caeb680a2.77952171.jpg', '2025-11-27 14:14:06'),
(80, 17, 'prod_69285caeb6b654.64865222.jpg', '2025-11-27 14:14:06'),
(81, 18, 'prod_69285dbce2e7a9.66858190.jpg', '2025-11-27 14:18:36'),
(82, 18, 'prod_69285dbce31f98.96217458.jpg', '2025-11-27 14:18:36'),
(83, 18, 'prod_69285dbce5f3d6.65600215.jpg', '2025-11-27 14:18:36'),
(84, 18, 'prod_69285dbce62ff2.42459013.jpg', '2025-11-27 14:18:36'),
(85, 19, 'prod_69285dd83091d5.07450091.jpg', '2025-11-27 14:19:04'),
(86, 19, 'prod_69285dd830c3b0.15167647.jpg', '2025-11-27 14:19:04'),
(87, 20, 'prod_69285ded6d0a18.52698778.jpg', '2025-11-27 14:19:25'),
(88, 20, 'prod_69285ded6d4242.46331491.jpg', '2025-11-27 14:19:25'),
(89, 21, 'prod_692c5932d3b8d3.82176103.png', '2025-11-30 14:48:18'),
(93, 25, 'prod_692d014fcad8f9.75325285.png', '2025-12-01 02:45:35'),
(94, 26, 'prod_692d0331436745.09681248.jpg', '2025-12-01 02:53:37'),
(95, 27, 'prod_692d039da86547.04684469.jpg', '2025-12-01 02:55:26'),
(97, 29, 'prod_692d066b120715.22979806.jpg', '2025-12-01 03:07:23'),
(98, 30, 'prod_692d205d307aa0.92371604.jpg', '2025-12-01 04:58:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `gmail` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `verification_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `gmail`, `phone`, `role`, `created_at`, `profile_image`, `verified`, `verification_token`, `reset_token`) VALUES
(1, 'vellan', '$2y$10$kRl27mBeXgqDJ0we6/P31etcM7BOOOZzVotpIMdAcrU105rgW2m3S', 'vellan@gmail.com', '0123456789', 'admin', '2025-10-10 21:56:33', 'vellan.jpg', 0, NULL, NULL),
(3, 'customer01', '$2y$10$Oc3WZPHCmVm.z4GWERL86./yj.Y4lD8MCAixcYBvbtqMsjknYThD.', 'bing@gmail.com', '0171234567', 'customer', '2025-10-10 21:57:04', '', 0, NULL, NULL),
(5, 'marcusfartsalot', '$2y$10$xC/nJiakvIrWNpABKHylGeMgq7kRQi0XZDHfwO1nniNxQlMCy.68m', 'marcus@gmail.com', '0171234567', 'customer', '2025-12-01 12:10:37', 'user_692d153d9ff5e7.88801598.jpg', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_actions`
--

CREATE TABLE `user_actions` (
  `action_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action_type` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_actions`
--

INSERT INTO `user_actions` (`action_id`, `user_id`, `action_type`, `description`, `created_at`) VALUES
(1, 1, 'add', 'Added new product ID: 1', '2025-10-12 21:43:39'),
(2, 1, 'add', 'Added new product ID: 2', '2025-10-12 21:47:19'),
(3, 1, 'delete', 'Deleted product ID: 2', '2025-10-12 21:57:19'),
(4, 1, 'add', 'Added new product ID: 3', '2025-10-12 21:57:42'),
(5, 1, 'delete', 'Deleted product ID: 3', '2025-10-13 11:37:17'),
(6, 1, 'add', 'Added new product ID: 4', '2025-10-14 01:08:55'),
(7, 1, 'add', 'Added new product ID: 5', '2025-10-21 00:42:10'),
(8, 1, 'add', 'Added new product ID: 6', '2025-10-24 15:53:49'),
(9, 1, 'add', 'Added new product ID: 7', '2025-10-24 15:55:00'),
(10, 1, 'add', 'Added new product ID: 8', '2025-10-24 15:56:16'),
(11, 1, 'add', 'Added new product ID: 9', '2025-10-24 16:09:34'),
(12, 1, 'update', 'Updated product ID: 1', '2025-11-27 21:29:46'),
(13, 1, 'add', 'Added new product ID: 10', '2025-11-27 21:30:18'),
(14, 1, 'update', 'Updated product ID: 9', '2025-11-27 21:32:10'),
(15, 1, 'update', 'Updated product ID: 10', '2025-11-27 21:49:24'),
(16, 1, 'delete', 'Deleted product ID: 1', '2025-11-27 21:59:41'),
(17, 1, 'delete', 'Deleted product ID: 4', '2025-11-27 21:59:42'),
(18, 1, 'delete', 'Deleted product ID: 4', '2025-11-27 21:59:44'),
(19, 1, 'delete', 'Deleted product ID: 4', '2025-11-27 21:59:56'),
(20, 1, 'delete', 'Deleted product ID: 4', '2025-11-27 22:01:19'),
(21, 1, 'delete', 'Deleted product ID: 5', '2025-11-27 22:01:21'),
(22, 1, 'delete', 'Deleted product ID: 6', '2025-11-27 22:01:23'),
(23, 1, 'delete', 'Deleted product ID: 7', '2025-11-27 22:01:24'),
(24, 1, 'delete', 'Deleted product ID: 8', '2025-11-27 22:01:26'),
(25, 1, 'delete', 'Deleted product ID: 9', '2025-11-27 22:01:27'),
(26, 1, 'delete', 'Deleted product ID: 10', '2025-11-27 22:01:55'),
(27, 1, 'add', 'Added new product ID: 11', '2025-11-27 22:04:34'),
(28, 1, 'delete', 'Deleted product ID: 11', '2025-11-27 22:08:18'),
(29, 1, 'add', 'Added new product ID: 12', '2025-11-27 22:09:15'),
(30, 1, 'add', 'Added new product ID: 13', '2025-11-27 22:09:24'),
(31, 1, 'add', 'Added new product ID: 14', '2025-11-27 22:09:33'),
(32, 1, 'add', 'Added new product ID: 15', '2025-11-27 22:13:49'),
(33, 1, 'add', 'Added new product ID: 16', '2025-11-27 22:13:58'),
(34, 1, 'add', 'Added new product ID: 17', '2025-11-27 22:14:06'),
(35, 1, 'update', 'Updated product ID: 15', '2025-11-27 22:14:34'),
(36, 1, 'update', 'Updated product ID: 16', '2025-11-27 22:14:37'),
(37, 1, 'update', 'Updated product ID: 17', '2025-11-27 22:14:40'),
(38, 1, 'update', 'Updated product ID: 15', '2025-11-27 22:15:09'),
(39, 1, 'update', 'Updated product ID: 16', '2025-11-27 22:15:12'),
(40, 1, 'update', 'Updated product ID: 17', '2025-11-27 22:15:16'),
(41, 1, 'add', 'Added new product ID: 18', '2025-11-27 22:18:36'),
(42, 1, 'add', 'Added new product ID: 19', '2025-11-27 22:19:04'),
(43, 1, 'add', 'Added new product ID: 20', '2025-11-27 22:19:25'),
(44, 1, 'place_order', 'Placed order ID: 7 with total RM 200.00', '2025-11-30 21:40:10'),
(45, 1, 'place_order', 'Placed order ID: 8 with total RM 300.00', '2025-11-30 21:50:22'),
(46, 1, 'place_order', 'Placed order ID: 9 with total RM 100.00 (Status: pending)', '2025-11-30 21:57:44'),
(47, 1, 'place_order', 'Placed order ID: 10 with total RM 100.00 (Status: pending)', '2025-11-30 22:06:09'),
(48, 1, 'place_order', 'Placed order ID: 11 with total RM 200.00 (Status: pending)', '2025-11-30 22:12:36'),
(49, 1, 'place_order', 'Placed order ID: 12 with total RM 100.00 (Status: pending)', '2025-11-30 22:19:44'),
(50, 1, 'place_order', 'Placed order ID: 13 with total RM 200.00 (Status: pending)', '2025-11-30 22:21:42'),
(51, 1, 'place_order', 'Placed order ID: 14 with total RM 300.00 (Status: pending)', '2025-11-30 22:25:07'),
(52, 1, 'place_order', 'Placed order ID: 15 with total RM 100.00 (Status: pending)', '2025-11-30 22:27:55'),
(53, 1, 'place_order', 'Placed order ID: 16 with total RM 100.00 (Status: pending)', '2025-11-30 22:32:24'),
(54, 1, 'place_order', 'Placed order ID: 17 with total RM 100.00 (Status: pending)', '2025-11-30 22:39:33'),
(55, 1, 'Place Order', 'User placed an order', '2025-11-30 22:40:49'),
(56, 1, 'Place Order', 'User placed an order', '2025-11-30 22:42:58'),
(57, 1, 'add', 'Added new product ID: 22', '2025-11-30 22:56:16'),
(58, 3, 'Place Order', 'User placed an order', '2025-11-30 22:57:35'),
(59, 1, 'add', 'Added new product ID: 23', '2025-12-01 10:40:49'),
(60, 1, 'delete', 'Deleted product ID: ', '2025-12-01 10:41:59'),
(61, 1, 'delete', 'Deleted product ID: ', '2025-12-01 10:42:03'),
(62, 1, 'add', 'Added new product ID: 24', '2025-12-01 10:42:26'),
(63, 1, 'add', 'Added new product ID: 25', '2025-12-01 10:45:35'),
(64, 1, 'add', 'Added new product ID: 26', '2025-12-01 10:53:37'),
(65, 1, 'delete', 'Deleted product ID: ', '2025-12-01 10:55:13'),
(66, 1, 'add', 'Added new product ID: 27', '2025-12-01 10:55:26'),
(67, 1, 'add', 'Added new product ID: 28', '2025-12-01 11:05:40'),
(68, 1, 'delete', 'Deleted product ID: ', '2025-12-01 11:07:08'),
(69, 1, 'add', 'Added new product ID: 29', '2025-12-01 11:07:23'),
(70, 1, 'delete', 'Deleted user ID: 4', '2025-12-01 11:56:20'),
(71, 1, 'delete', 'Deleted user ID: 2', '2025-12-01 11:56:23'),
(72, 5, 'Place Order', 'User placed an order', '2025-12-01 12:37:52'),
(73, 1, 'add', 'Added new product ID: 30', '2025-12-01 12:58:05'),
(74, 1, 'Place Order', 'User placed an order', '2025-12-01 21:08:15');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`banner_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_actions`
--
ALTER TABLE `user_actions`
  ADD PRIMARY KEY (`action_id`),
  ADD KEY `user_actions_ibfk_1` (`user_id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `banner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_actions`
--
ALTER TABLE `user_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `banners`
--
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `user_actions`
--
ALTER TABLE `user_actions`
  ADD CONSTRAINT `user_actions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
