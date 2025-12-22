-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2025 at 10:47 AM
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
(6, '1766395402_main IMG.jpeg', NULL, 'on', '2025-12-22 17:23:22', 1),
(7, '1766395548_HD Graduation Wallpaper Full Pictures.jpg', NULL, 'on', '2025-12-22 17:25:48', 1),
(8, '1766395552_CAP_SKY.jpeg', NULL, 'on', '2025-12-22 17:25:52', 1);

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
  `name` varchar(100) NOT NULL,
  `number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  `payment_method` varchar(50) NOT NULL DEFAULT 'cod',
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `name`, `number`, `email`, `address`, `order_date`, `total_amount`, `status`, `payment_method`, `payment_status`) VALUES
(50, 1, 'vellan', '0123456789', 'vellan@gmail.com', 'Kuala Lumpur, KL, asdf, KL, Malaysia, 789456', '2025-12-20 04:16:37', 500.00, 'completed', 'cod', 'paid'),
(51, 1, 'vellan', '0123456789', 'vellan@gmail.com', 'Kuala Lumpur, KL, KL, KL, Malaysia, 7987', '2025-12-20 04:17:00', 800.00, 'completed', 'stripe', 'paid'),
(52, 1, 'vellan', '0123456789', 'vellan@gmail.com', '123, 123, 123, 123, Malaysia, 123', '2025-12-22 17:17:24', 200.00, 'pending', 'cod', 'pending');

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
(93, 50, 12, 1, 100.00),
(95, 50, 14, 1, 100.00),
(96, 51, 15, 1, 200.00),
(97, 51, 19, 1, 300.00),
(98, 51, 18, 1, 300.00),
(99, 52, 15, 1, 200.00);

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
(12, 'Flower1', 'Flowers', 'Handmade crochet sunflowers featuring bright yellow petals and adorable smiley faces. A cheerful, everlasting bouquet that never wilts.', 110.00, 100, 'active', '2025-11-27 22:09:15', 'prod_69285b8b67d627.78288272.webp'),
(13, 'Flower2', 'Flowers', 'Brighten your home with these handcrafted crochet sunflowers. Featuring a playful smiley design and soft yarn petals, they bring a touch of sunshine to any desk or shelf.', 100.00, 100, 'active', '2025-11-27 22:09:24', 'prod_69285b9464c952.05396823.webp'),
(14, 'Flower3', 'Flowers', 'A charming blend of classic and whimsical crochet sunflowers. Whether with a friendly smile or a textured center, these handmade blooms are a delightful gift for any occasion.', 100.00, 100, 'active', '2025-11-27 22:09:33', 'prod_69285b9d8e1c47.95967477.webp'),
(15, 'Gown1', 'GraduationGown', 'A high-quality matte graduation gown paired with a matching square academic cap and tassel', 200.00, 200, 'active', '2025-11-27 22:13:49', 'prod_69285c9d76b038.13222898.jpg'),
(16, 'Gown2', 'GraduationGown', 'A high-quality matte graduation red and yellow gown paired with a matching square academic cap ', 200.00, 200, 'active', '2025-11-27 22:13:58', 'prod_69285ca6bdc2c0.15099673.jpg'),
(17, 'Gown3', 'GraduationGown', 'A timeless academic ensemble featuring a high-quality matte gown, a matching square mortarboard cap, and a long-hanging tassel.', 200.00, 200, 'active', '2025-11-27 22:14:06', 'prod_69285caeb680a2.77952171.jpg'),
(18, 'Dolls1', 'Dolls', 'An adorable plush teddy bear dressed in a miniature graduation cap and gown, complete with round glasses', 300.00, 300, 'active', '2025-11-27 22:18:36', 'prod_69285dbce2e7a9.66858190.jpg'),
(19, 'Dolls2', 'Dolls', 'A soft, cuddly panda featuring a graduation cap with a yellow tassel and a decorative \"Congratulations\" neck scarf.', 300.00, 300, 'active', '2025-11-27 22:19:04', 'prod_69285dd83091d5.07450091.jpg'),
(32, 'Dolls3', 'Dolls', 'A soft, cuddly penguin featuring a graduation cap with a yellow tassel and a decorative &#34;Congratulations&#34; neck scarf.', 111.00, 11, 'active', '2025-12-22 16:46:13', 'prod_694905962f9942.77662798.jpg'),
(33, 'Graduation Scroll 1', 'GraduationScroll', 'A beautifully aged, vintage-style paper scroll tied with a classic brown ribbon, perfect for certificates or personal messages', 30.00, 300, 'active', '2025-12-22 16:53:28', 'prod_69490708605c06.96321332.jpg'),
(34, 'Graduation Scroll 2', 'GraduationScroll', 'Celebrate your milestones with this classic vellum scroll. Featuring an ornate border and a hand-tied black satin ribbon, it’s the perfect symbol of academic or professional achievement.', 30.00, 300, 'active', '2025-12-22 16:56:10', 'prod_694907aa60c336.37645771.jpg'),
(35, 'Graduation Scroll 3', 'GraduationScroll', 'Create a lasting impression with this premium blank scroll paper. Featuring natural wooden rods and an elegant brown ribbon bow, it offers a vintage, professional look for any special message.', 30.00, 300, 'active', '2025-12-22 16:57:28', 'prod_694907f8733db2.45806795.jpg'),
(36, 'Hats 1', 'Hats', 'Celebrate your achievement in style with this royal blue mortarboard. Made from durable 100% polyester, it features an adjustable fit and a commemorative 2025 gold year charm.', 50.00, 400, 'active', '2025-12-22 16:59:08', 'prod_6949085c57a160.39750210.jpg'),
(37, 'Hats 2', 'Hats', 'Celebrate your achievement in style with this Black mortarboard. Made from durable 100% polyester, it features an adjustable fit and a commemorative 2025 gold year charm.', 50.00, 400, 'active', '2025-12-22 17:01:59', 'prod_6949090730f7d4.73261867.jpg'),
(38, 'Hats 3', 'Flowers', 'Celebrate your achievement in style with this White mortarboard. Made from durable 100% polyester, it features an adjustable fit and a commemorative 2025 gold year charm.', 50.00, 400, 'active', '2025-12-22 17:02:25', 'prod_6949095872acd3.76852423.jpg');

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
(111, 32, 'prod_694905962f9942.77662798.jpg', '2025-12-22 08:47:18'),
(112, 32, 'prod_694905962fb112.91641739.jpg', '2025-12-22 08:47:18'),
(113, 33, 'prod_69490708605c06.96321332.jpg', '2025-12-22 08:53:28'),
(114, 33, 'prod_69490708607501.40226009.jpg', '2025-12-22 08:53:28'),
(115, 34, 'prod_694907aa60c336.37645771.jpg', '2025-12-22 08:56:10'),
(116, 35, 'prod_694907f8733db2.45806795.jpg', '2025-12-22 08:57:28'),
(117, 35, 'prod_694907f8735703.19077968.jpg', '2025-12-22 08:57:28'),
(118, 36, 'prod_6949085c57a160.39750210.jpg', '2025-12-22 08:59:08'),
(119, 36, 'prod_6949085c57bb47.80306970.jpg', '2025-12-22 08:59:08'),
(120, 36, 'prod_6949085c57ce54.46676348.jpg', '2025-12-22 08:59:08'),
(121, 36, 'prod_6949085c57e8c1.19251328.jpg', '2025-12-22 08:59:08'),
(122, 37, 'prod_6949090730f7d4.73261867.jpg', '2025-12-22 09:01:59'),
(123, 37, 'prod_694909073110c1.29650645.jpg', '2025-12-22 09:01:59'),
(124, 37, 'prod_69490907312514.29499317.jpg', '2025-12-22 09:01:59'),
(125, 37, 'prod_69490907313b48.04557902.jpg', '2025-12-22 09:01:59'),
(132, 38, 'prod_6949095872acd3.76852423.jpg', '2025-12-22 09:03:20'),
(133, 38, 'prod_6949095872cb17.56108321.jpg', '2025-12-22 09:03:20'),
(134, 38, 'prod_6949095872dfb1.37767757.jpg', '2025-12-22 09:03:20');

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
(1, 'vellan', '$2y$10$kRl27mBeXgqDJ0we6/P31etcM7BOOOZzVotpIMdAcrU105rgW2m3S', 'vellan@gmail.com', '0123456789', 'admin', '2025-10-10 21:56:33', 'vellan.jpg', 1, NULL, NULL),
(3, 'customer01', '$2y$10$Oc3WZPHCmVm.z4GWERL86./yj.Y4lD8MCAixcYBvbtqMsjknYThD.', 'bing@gmail.com', '0171234567', 'customer', '2025-10-10 21:57:04', '', 1, NULL, NULL),
(5, 'marcusfartsalot', '$2y$10$xC/nJiakvIrWNpABKHylGeMgq7kRQi0XZDHfwO1nniNxQlMCy.68m', 'marcus@gmail.com', '0171234567', 'admin', '2025-12-01 12:10:37', '1766396790_Use Case SRS-CRM.drawio (3).png', 1, NULL, NULL);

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
(74, 1, 'Place Order', 'User placed an order', '2025-12-01 21:08:15'),
(75, 1, 'place_order', 'Placed Order #23 via stripe', '2025-12-19 05:04:22'),
(76, 1, 'Update Order', 'Updated order ID: 23 to status: completed', '2025-12-19 05:07:28'),
(77, 1, 'Update Order', 'Updated order ID: 23 to status: completed', '2025-12-19 13:13:16'),
(78, 3, 'place_order', 'Placed Order #24 via stripe', '2025-12-19 15:02:58'),
(79, 3, 'place_order', 'Placed Order #25 via cod', '2025-12-19 16:41:42'),
(80, 3, 'place_order', 'Placed Order #26 via cod', '2025-12-19 18:10:23'),
(81, 3, 'place_order', 'Placed Order #27 via stripe', '2025-12-19 18:12:43'),
(82, 3, 'place_order', 'Placed Order #28 via stripe', '2025-12-19 18:25:13'),
(83, 3, 'place_order', 'Placed Order #29 via cod', '2025-12-19 21:18:00'),
(84, 3, 'place_order', 'Placed Order #30 via stripe', '2025-12-19 21:20:33'),
(85, 3, 'place_order', 'Placed Order #31 via cod', '2025-12-19 21:27:06'),
(86, 1, 'Update Order', 'Updated order ID: 22 to status: cancelled', '2025-12-19 21:29:51'),
(87, 1, 'Update Order', 'Updated order ID: 22 to status: completed', '2025-12-19 21:37:47'),
(88, 1, 'place_order', 'Placed Order #32 via cod', '2025-12-19 21:44:17'),
(89, 1, 'Update Order', 'Updated order ID: 31 to status: completed', '2025-12-19 21:44:45'),
(90, 1, 'place_order', 'Placed Order #33 via cod', '2025-12-19 21:50:48'),
(91, 1, 'delete', 'Deleted product ID: ', '2025-12-19 21:52:46'),
(92, 1, 'place_order', 'Placed Order #34 via cod', '2025-12-19 21:53:43'),
(93, 1, 'place_order', 'Placed Order #35 via cod', '2025-12-19 21:55:31'),
(94, 1, 'place_order', 'Placed Order #36 via stripe', '2025-12-19 21:55:56'),
(95, 1, 'Update Order', 'Updated order ID: 36 to status: completed', '2025-12-19 22:44:12'),
(96, 1, 'Update Order', 'Updated order ID: 36 to status: completed', '2025-12-19 22:44:40'),
(97, 1, 'Update Order', 'Updated order ID: 36 to status: processing', '2025-12-19 22:44:51'),
(98, 1, 'Update Order', 'Updated order ID: 36 to status: pending', '2025-12-19 22:44:59'),
(99, 1, 'Update Order', 'Updated order ID: 36 to status: completed', '2025-12-19 22:46:02'),
(100, 1, 'place_order', 'Placed Order #37 via stripe', '2025-12-19 22:53:45'),
(101, 1, 'place_order', 'Placed Order #38 via stripe', '2025-12-19 22:59:43'),
(102, 1, 'place_order', 'Placed Order #39 via cod', '2025-12-19 23:05:33'),
(103, 1, 'place_order', 'Placed Order #40 via stripe', '2025-12-19 23:07:57'),
(104, 1, 'place_order', 'Placed Order #41 via stripe', '2025-12-19 23:08:39'),
(105, 1, 'Update Order', 'Updated order ID: 39 to status: completed', '2025-12-20 01:03:36'),
(106, 1, 'Update Order', 'Updated order ID: 40 to status: completed', '2025-12-20 01:03:48'),
(107, 1, 'Update Order', 'Updated order ID: 39 to status: pending', '2025-12-20 01:04:27'),
(108, 1, 'Update Order', 'Updated order ID: 39 to status: pending', '2025-12-20 01:06:54'),
(109, 1, 'Update Order', 'Updated order ID: 39 to status: cancelled', '2025-12-20 01:07:39'),
(110, 1, 'Update Order', 'Updated order ID: 39 to status: cancelled', '2025-12-20 01:08:46'),
(111, 1, 'Update Order', 'Updated order ID: 39 to status: cancelled', '2025-12-20 01:09:20'),
(112, 1, 'Update Order', 'Updated order ID: 41 to status: pending', '2025-12-20 01:09:56'),
(113, 1, 'Update Order', 'Updated order ID: 41 to status: completed (Payment: paid)', '2025-12-20 01:12:38'),
(114, 1, 'Update Order', 'Updated order ID: 41 to status: pending (Payment: paid)', '2025-12-20 01:12:44'),
(115, 1, 'Update Order', 'Updated order ID: 39 to status: pending (Payment: pending)', '2025-12-20 01:12:50'),
(116, 1, 'Update Order', 'Updated order ID: 39 to status: cancelled (Payment: cancelled)', '2025-12-20 01:12:52'),
(117, 1, 'Update Order', 'Updated order ID: 41 to status: completed (Payment: paid)', '2025-12-20 01:12:54'),
(118, 1, 'Update Order', 'Updated order ID: 41 to status: cancelled (Payment: cancelled)', '2025-12-20 01:12:55'),
(119, 1, 'Update Order', 'Updated order ID: 41 to status: pending (Payment: paid)', '2025-12-20 01:12:58'),
(120, 1, 'Update Order', 'Updated order ID: 39 to status: completed (Payment: paid)', '2025-12-20 01:13:00'),
(121, 1, 'Update Order', 'Updated order ID: 40 to status: pending (Payment: paid)', '2025-12-20 01:13:02'),
(122, 1, 'Update Order', 'Updated order ID: 38 to status: pending (Payment: paid)', '2025-12-20 01:13:06'),
(123, 1, 'Update Order', 'Updated order ID: 39 to status: pending (Payment: pending)', '2025-12-20 01:13:10'),
(124, 1, 'Update Order', 'Updated order ID: 40 to status: cancelled (Payment: cancelled)', '2025-12-20 01:13:12'),
(125, 1, 'Update Order', 'Updated order ID: 38 to status: completed (Payment: paid)', '2025-12-20 01:21:01'),
(126, 1, 'Update Order', 'Updated order ID: 38 to status: pending (Payment: paid)', '2025-12-20 01:21:03'),
(127, 1, 'Update Order', 'Updated order ID: 38 to status: completed (Payment: paid)', '2025-12-20 01:21:10'),
(128, 1, 'Update Order', 'Updated order ID: 41 to status: pending (Payment: paid)', '2025-12-20 01:42:58'),
(129, 1, 'Update Order', 'Updated order ID: 41 to status: completed (Payment: paid)', '2025-12-20 02:08:04'),
(130, 1, 'Update Order', 'Updated order ID: 40 to status: pending (Payment: paid)', '2025-12-20 02:09:23'),
(131, 1, 'Update Order', 'Updated order ID: 39 to status: cancelled (Payment: cancelled)', '2025-12-20 02:09:24'),
(132, 1, 'Update Order', 'Updated order ID: 39 to status: pending (Payment: pending)', '2025-12-20 02:09:26'),
(133, 1, 'Update Order', 'Updated order ID: 41 to status: pending (Payment: paid)', '2025-12-20 02:39:31'),
(134, 1, 'Update Order', 'Updated order ID: 40 to status: pending (Payment: paid)', '2025-12-20 02:39:33'),
(135, 1, 'Update Order', 'Updated order ID: 39 to status: pending (Payment: pending)', '2025-12-20 02:39:34'),
(136, 1, 'Update Order', 'Updated order ID: 38 to status: pending (Payment: paid)', '2025-12-20 02:39:35'),
(137, 1, 'Update Order', 'Updated order ID: 38 to status: pending (Payment: paid)', '2025-12-20 02:56:39'),
(138, 1, 'Update Order', 'Updated order ID: 39 to status: cancelled (Payment: cancelled)', '2025-12-20 02:56:40'),
(139, 1, 'Update Order', 'Updated order ID: 39 to status: cancelled (Payment: cancelled)', '2025-12-20 02:56:40'),
(140, 1, 'Update Order', 'Updated order ID: 39 to status: pending (Payment: pending)', '2025-12-20 02:56:41'),
(141, 1, 'Update Order', 'Updated order ID: 40 to status: cancelled (Payment: cancelled)', '2025-12-20 02:56:42'),
(142, 1, 'Update Order', 'Updated order ID: 40 to status: cancelled (Payment: cancelled)', '2025-12-20 02:56:42'),
(143, 1, 'Update Order', 'Updated order ID: 40 to status: pending (Payment: paid)', '2025-12-20 02:56:43'),
(144, 1, 'Update Order', 'Updated order ID: 41 to status: pending (Payment: paid)', '2025-12-20 02:56:45'),
(145, 1, 'place_order', 'Placed Order #42 via cod', '2025-12-20 02:57:20'),
(146, 1, 'Update Order', 'Updated order ID: 41 to status: completed (Payment: paid)', '2025-12-20 03:15:13'),
(147, 1, 'Update Order', 'Updated order ID: 42 to status: completed (Payment: paid)', '2025-12-20 03:15:15'),
(148, 1, 'place_order', 'Placed Order #43 via cod', '2025-12-20 03:39:23'),
(149, 1, 'place_order', 'Placed Order #44 via stripe', '2025-12-20 03:39:54'),
(150, 1, 'place_order', 'Placed Order #45 via stripe', '2025-12-20 03:46:57'),
(151, 1, 'place_order', 'Placed Order #46 via stripe', '2025-12-20 03:50:00'),
(152, 1, 'Update Order', 'Updated order ID: 45 to status: cancelled (Payment: cancelled)', '2025-12-20 03:50:52'),
(153, 1, 'place_order', 'Placed Order #47 via stripe', '2025-12-20 03:51:55'),
(154, 1, 'place_order', 'Placed Order #48 via stripe', '2025-12-20 03:56:42'),
(155, 1, 'place_order', 'Placed Order #49 via stripe', '2025-12-20 03:59:24'),
(156, 1, 'place_order', 'Placed Order #50 via cod', '2025-12-20 04:16:37'),
(157, 1, 'place_order', 'Placed Order #51 via stripe', '2025-12-20 04:17:00'),
(158, 1, 'Update Order', 'Updated order ID: 51 to status: completed (Payment: paid)', '2025-12-20 04:19:57'),
(159, 1, 'Update Order', 'Updated order ID: 50 to status: completed (Payment: paid)', '2025-12-20 04:20:06'),
(160, 1, 'add', 'Added new product ID: 31', '2025-12-22 16:02:05'),
(161, 1, 'delete', 'Deleted product ID: 31', '2025-12-22 16:20:57'),
(162, 1, 'update', 'Updated product ID: 29', '2025-12-22 16:21:09'),
(163, 1, 'update', 'Updated product ID: 12', '2025-12-22 16:27:02'),
(164, 1, 'update', 'Updated product ID: 13', '2025-12-22 16:28:02'),
(165, 1, 'update', 'Updated product ID: 13', '2025-12-22 16:28:37'),
(166, 1, 'update', 'Updated product ID: 14', '2025-12-22 16:29:15'),
(167, 1, 'update', 'Updated product ID: 15', '2025-12-22 16:34:19'),
(168, 1, 'update', 'Updated product ID: 16', '2025-12-22 16:34:35'),
(169, 1, 'update', 'Updated product ID: 17', '2025-12-22 16:35:31'),
(170, 1, 'update', 'Updated product ID: 18', '2025-12-22 16:36:45'),
(171, 1, 'update', 'Updated product ID: 19', '2025-12-22 16:37:38'),
(172, 1, 'update', 'Updated product ID: 20', '2025-12-22 16:37:54'),
(173, 1, 'update', 'Updated product ID: 20', '2025-12-22 16:40:06'),
(174, 1, 'update', 'Updated product ID: 20', '2025-12-22 16:40:56'),
(175, 1, 'delete', 'Deleted product ID: 20', '2025-12-22 16:44:22'),
(176, 1, 'delete', 'Deleted product ID: 20', '2025-12-22 16:45:16'),
(177, 1, 'add', 'Added new product ID: 32', '2025-12-22 16:46:13'),
(178, 1, 'update', 'Updated product ID: 32', '2025-12-22 16:46:19'),
(179, 1, 'update', 'Updated product ID: 32', '2025-12-22 16:46:28'),
(180, 1, 'update', 'Updated product ID: 32', '2025-12-22 16:46:44'),
(181, 1, 'update', 'Updated product ID: 32', '2025-12-22 16:47:18'),
(182, 1, 'delete', 'Deleted product ID: 29', '2025-12-22 16:47:48'),
(183, 1, 'delete', 'Deleted product ID: 27', '2025-12-22 16:47:52'),
(184, 1, 'delete', 'Deleted product ID: 26', '2025-12-22 16:47:54'),
(185, 1, 'delete', 'Deleted product ID: 21', '2025-12-22 16:47:58'),
(186, 1, 'delete', 'Deleted product ID: 25', '2025-12-22 16:48:01'),
(187, 1, 'add', 'Added new product ID: 33', '2025-12-22 16:53:28'),
(188, 1, 'add', 'Added new product ID: 34', '2025-12-22 16:56:10'),
(189, 1, 'update', 'Updated product ID: 34', '2025-12-22 16:57:01'),
(190, 1, 'add', 'Added new product ID: 35', '2025-12-22 16:57:28'),
(191, 1, 'add', 'Added new product ID: 36', '2025-12-22 16:59:08'),
(192, 1, 'add', 'Added new product ID: 37', '2025-12-22 17:01:59'),
(193, 1, 'add', 'Added new product ID: 38', '2025-12-22 17:02:25'),
(194, 1, 'update', 'Updated product ID: 38', '2025-12-22 17:02:37'),
(195, 1, 'update', 'Updated product ID: 38', '2025-12-22 17:03:20'),
(196, 1, 'place_order', 'Placed Order #52 via cod', '2025-12-22 17:17:24'),
(197, 1, 'update', 'Updated user ID: 5', '2025-12-22 17:46:30');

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
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `added_at`) VALUES
(15, 1, 12, '2025-12-19 19:43:35');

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
  MODIFY `banner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_actions`
--
ALTER TABLE `user_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
