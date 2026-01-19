-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 18, 2026 at 12:32 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `semira_onshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(2, 'minyak goreng', '2025-11-28 06:25:54', '2025-11-28 06:25:54'),
(3, 'air mineral', '2025-12-02 05:18:18', '2025-12-02 05:18:18'),
(4, 'Beras', '2026-01-06 21:26:19', '2026-01-06 21:26:19'),
(5, 'minuman rasa', '2026-01-07 19:50:14', '2026-01-07 19:50:14'),
(6, 'sabun mandi', '2026-01-07 19:56:25', '2026-01-07 19:56:25'),
(7, 'sabun cuci piring', '2026-01-07 19:56:44', '2026-01-07 19:56:44'),
(8, 'deterjen', '2026-01-07 19:56:54', '2026-01-07 19:56:54');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_28_112259_create_categories_table', 1),
(5, '2025_11_28_112322_create_products_table', 1),
(6, '2025_11_28_112349_create_carts_table', 1),
(7, '2025_11_28_112405_create_orders_table', 1),
(8, '2025_11_28_112426_create_order_items_table', 1),
(9, '2025_12_02_120259_create_user_addresses_table', 2),
(10, '2025_12_11_003855_create_reviews_table', 3),
(11, '2025_12_11_020136_add_discount_price_to_products_table', 4),
(12, '2026_01_05_012500_add_payment_proof_to_orders_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `total_amount` int NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` enum('e_wallet','bank_transfer','cash_on_delivery') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `address`, `phone`, `payment_method`, `status`, `payment_proof`, `created_at`, `updated_at`) VALUES
(2, 2, 41000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'bank_transfer', 'delivered', NULL, '2025-12-02 05:54:10', '2026-01-04 17:38:43'),
(3, 2, 125000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'e_wallet', 'delivered', NULL, '2025-12-02 06:09:56', '2025-12-09 18:19:08'),
(4, 2, 41000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2025-12-09 17:56:50', '2026-01-04 17:39:04'),
(5, 2, 40000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'cancelled', NULL, '2025-12-09 18:27:09', '2025-12-10 16:58:49'),
(6, 2, 82000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2025-12-10 19:20:01', '2026-01-04 17:39:28'),
(7, 2, 41000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'bank_transfer', 'delivered', 'bukti_7_1767576983.png', '2026-01-04 18:35:27', '2026-01-04 18:42:15'),
(8, 2, 20000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'e_wallet', 'delivered', 'bukti_8_1767577418.png', '2026-01-04 18:42:52', '2026-01-04 18:44:11'),
(9, 2, 105000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'cancelled', NULL, '2026-01-04 18:48:20', '2026-01-04 18:48:38'),
(10, 2, 63000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2026-01-04 18:51:59', '2026-01-04 19:36:27'),
(11, 2, 21000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2026-01-04 19:28:29', '2026-01-04 20:07:33'),
(12, 2, 40500, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2026-01-04 19:53:40', '2026-01-06 21:23:45'),
(13, 2, 0, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2026-01-04 19:55:58', '2026-01-06 21:23:55'),
(14, 2, 41000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2026-01-04 20:09:46', '2026-01-04 20:14:17'),
(15, 2, 40500, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'cancelled', NULL, '2026-01-04 20:13:50', '2026-01-04 20:14:25'),
(16, 2, 20000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'e_wallet', 'delivered', 'bukti_16_1767759656.png', '2026-01-06 21:20:32', '2026-01-06 21:24:07'),
(17, 2, 50000, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'cash_on_delivery', 'delivered', NULL, '2026-01-06 21:43:59', '2026-01-06 22:28:09'),
(18, 2, 90500, 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', '089876543210', 'bank_transfer', 'delivered', 'bukti_18_1767764025.png', '2026-01-06 22:33:17', '2026-01-06 22:35:03'),
(20, 5, 14000, 'jl.mawar no.12', '082331549285', 'cash_on_delivery', 'delivered', NULL, '2026-01-08 19:55:41', '2026-01-08 19:56:18'),
(21, 6, 45000, 'kec tarik kab sidoarjo', '081359917386', 'e_wallet', 'delivered', 'bukti_21_1768192815.png', '2026-01-11 21:40:01', '2026-01-11 21:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL,
  `subtotal` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
(2, 2, 3, 1, 21000, '2025-12-02 05:54:10', '2025-12-02 05:54:10'),
(3, 2, 2, 1, 20000, '2025-12-02 05:54:10', '2025-12-02 05:54:10'),
(4, 3, 3, 5, 105000, '2025-12-02 06:09:56', '2025-12-02 06:09:56'),
(5, 3, 2, 1, 20000, '2025-12-02 06:09:56', '2025-12-02 06:09:56'),
(6, 4, 2, 1, 20000, '2025-12-09 17:56:50', '2025-12-09 17:56:50'),
(7, 4, 3, 1, 21000, '2025-12-09 17:56:50', '2025-12-09 17:56:50'),
(8, 5, 2, 2, 40000, '2025-12-09 18:27:09', '2025-12-09 18:27:09'),
(9, 6, 4, 2, 81000, '2025-12-10 19:20:01', '2025-12-10 19:20:01'),
(10, 7, 4, 1, 40500, '2026-01-04 18:35:27', '2026-01-04 18:35:27'),
(11, 8, 2, 1, 20000, '2026-01-04 18:42:52', '2026-01-04 18:42:52'),
(12, 9, 3, 5, 105000, '2026-01-04 18:48:20', '2026-01-04 18:48:20'),
(13, 10, 3, 3, 63000, '2026-01-04 18:51:59', '2026-01-04 18:51:59'),
(14, 11, 3, 1, 21000, '2026-01-04 19:28:30', '2026-01-04 19:28:30'),
(15, 12, 4, 1, 40500, '2026-01-04 19:53:40', '2026-01-04 19:53:40'),
(16, 14, 4, 1, 40500, '2026-01-04 20:09:46', '2026-01-04 20:09:46'),
(17, 15, 4, 1, 40500, '2026-01-04 20:13:50', '2026-01-04 20:13:50'),
(18, 16, 2, 1, 20000, '2026-01-06 21:20:32', '2026-01-06 21:20:32'),
(19, 17, 5, 1, 50000, '2026-01-06 21:43:59', '2026-01-06 21:43:59'),
(20, 18, 5, 1, 50000, '2026-01-06 22:33:17', '2026-01-06 22:33:17'),
(21, 18, 4, 1, 40500, '2026-01-06 22:33:17', '2026-01-06 22:33:17'),
(23, 20, 20, 2, 10000, '2026-01-08 19:55:41', '2026-01-08 19:55:41'),
(24, 20, 19, 2, 4000, '2026-01-08 19:55:41', '2026-01-08 19:55:41'),
(25, 21, 8, 1, 45000, '2026-01-11 21:40:01', '2026-01-11 21:40:01');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `selling_price` int NOT NULL,
  `discount_price` decimal(15,2) DEFAULT NULL,
  `stock` int NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `selling_price`, `discount_price`, `stock`, `description`, `image`, `created_at`, `updated_at`) VALUES
(2, 2, 'minyak sabrina 1L', 18000, 20000, 19000.00, 93, 'harga yang tercantum adalah harga/pcs', '1767839331.png', '2025-12-01 04:53:18', '2026-01-08 19:30:10'),
(3, 3, 'club gelas', 18500, 21000, NULL, 89, 'harga yang tercantum adalah harga/dus', '1767839353.png', '2025-12-02 05:19:28', '2026-01-07 19:36:20'),
(4, 3, 'cleo gelas', 40000, 41000, NULL, 20, 'harga yang tercantum adalah harga/dus', '1767839403.png', '2025-12-10 19:11:59', '2026-01-07 19:36:05'),
(5, 4, 'Beras Cap Lele 5kg', 45000, 50000, 48000.00, 15, 'Beras pulen Cap Lele', '1767839580.png', '2026-01-06 21:27:52', '2026-01-08 19:30:30'),
(6, 3, 'Club Cepuk', 15000, 16500, NULL, 50, 'harga yang tercantum adalah harga/dus', '1767839674.png', '2026-01-07 19:34:34', '2026-01-07 19:35:40'),
(7, 3, 'Le Mineral 360ml', 34000, 37000, NULL, 50, 'harga yang tertera adalah harga/dus', '1767924087.png', '2026-01-08 19:01:27', '2026-01-08 19:01:27'),
(8, 3, 'Le Mineral 600ml', 44500, 46000, 45000.00, 59, 'harga yang tertera adalah harga/dus', '1767924153.png', '2026-01-08 19:02:33', '2026-01-11 21:40:01'),
(9, 2, 'Minyak Sabrina 2L', 21000, 25000, NULL, 30, 'harga yang tertera adalah harga/pcs', '1767924215.png', '2026-01-08 19:03:35', '2026-01-08 19:23:42'),
(10, 2, 'Minyak Kita 1L', 16000, 18000, NULL, 35, 'harga yang tertera adalah harga/pcs', '1767924265.png', '2026-01-08 19:04:25', '2026-01-08 19:04:25'),
(11, 4, 'Beras Bramu Alami 5kg', 24000, 28000, NULL, 25, 'Beras Bramu Pacet Merek Alami', '1767924372.png', '2026-01-08 19:06:12', '2026-01-08 19:06:12'),
(12, 5, 'Golda', 32500, 35000, 34000.00, 30, 'harga yang tertera adalah harga/slop', '1767924484.png', '2026-01-08 19:08:04', '2026-01-08 19:30:49'),
(13, 5, 'Floridina', 25000, 28000, NULL, 20, 'harga yang tertera adalah harga/slop', '1767924529.png', '2026-01-08 19:08:49', '2026-01-08 19:08:49'),
(14, 5, 'Teh Gelas', 16000, 19000, 18500.00, 25, 'harga yang tertera adalah harga/dus', '1767924582.png', '2026-01-08 19:09:42', '2026-01-08 19:31:11'),
(15, 6, 'Giv', 1800, 3000, NULL, 50, 'harga yang tertera adalah harga/pcs', '1767924641.png', '2026-01-08 19:10:41', '2026-01-08 19:10:41'),
(16, 6, 'Nuvo', 1800, 3000, NULL, 35, 'harga yang tertera adalah harga/pcs', '1767924693.png', '2026-01-08 19:11:33', '2026-01-08 19:11:33'),
(17, 6, 'Lifebuoy', 2100, 3500, NULL, 45, 'harga yang tertera adalah harga/pcs', '1767924744.png', '2026-01-08 19:12:24', '2026-01-08 19:12:24'),
(18, 7, 'Mama Lemon 1000an', 800, 1000, 900.00, 25, 'harga yang tertera adalah harga/pcs', '1767924812.png', '2026-01-08 19:13:32', '2026-01-17 16:56:13'),
(19, 7, 'Mama Lemon 2000an', 1800, 2000, NULL, 23, 'harga yang tertera adalah harga/pcs', '1767924885.png', '2026-01-08 19:14:45', '2026-01-08 19:55:41'),
(20, 7, 'Sunlight 5000an', 4700, 5000, NULL, 23, 'harga yang tertera adalah harga/pcs', '1767924983.png', '2026-01-08 19:16:23', '2026-01-08 19:55:41'),
(21, 3, 'Le Mineral 15L', 16000, 18000, NULL, 50, 'harga yang tertera adalah harga/galon', '1768694273.png', '2026-01-17 16:57:53', '2026-01-17 16:57:53');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `order_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 3, 5, 'bagus banget', '2025-12-10 18:11:33', '2025-12-10 18:11:33'),
(2, 2, 2, 3, 5, 'josjis', '2025-12-10 18:12:00', '2025-12-10 18:12:00'),
(3, 2, 2, 2, 5, 'baik', '2026-01-04 17:54:52', '2026-01-04 17:54:52'),
(4, 2, 5, 18, 4, 'bagus pulen', '2026-01-06 22:35:43', '2026-01-06 22:35:43'),
(5, 5, 20, 20, 5, 'bagus', '2026-01-08 19:57:57', '2026-01-08 19:57:57'),
(6, 5, 19, 20, 5, 'barangnya baikk', '2026-01-08 19:58:19', '2026-01-08 19:58:19'),
(7, 6, 8, 21, 5, 'mantap', '2026-01-11 21:42:45', '2026-01-11 21:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6vS0JZpq0UuPiYAigmsnRXnscH1Z6ddkmxwB788S', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZldLbVVMVnBnTERRSjJKVkVONXJTRzZJQkRSUzVSdmh3MDB1MzVySyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9wZXNhbmFuLXNheWEiO3M6NToicm91dGUiO3M6Njoib3JkZXJzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Njt9', 1768192973),
('bCi5rMLUHx4b3ELUJkEDacwjTZnDcNdvUFLCMTc4', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibVppSHBVek83eHh1VmFVYzh6aG11WnBNZ1J6ZVk3UnlLV2dkQ0ZNaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1768695912),
('btYpR7ccoT7cRWaYmAEcLoZBJImXwpjttYzKKhyG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMUIxNUpSa1daY0tqTHJkVG90Y2ZudmZ0SkdsTGloOVlFTVBMdzhOZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1768193697),
('nGBRCq7BwAEl64MHQHLX1YlbdxOBGTcqd2XwZDHK', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNFhyY0dGMTNhTkNvVGpKWnlyY3FGUll4d1hXblp3bnNzbTYzRkZzWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZXNhbmFuLXNheWEiO3M6NToicm91dGUiO3M6Njoib3JkZXJzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1768695186);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `role` enum('admin','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Semira', 'admin@semira.com', '$2y$12$S.QIrwerPOFvWZZ3yRJoL.LXfbJ.rrnacnDgSve7DNo0bU3rYTnZ2', '081234567890', 'Kantor Pusat Semira, Jl. Semangka No. 123, Waluhjangan, Indonesia', 'admin', 'LaF85xuUSTF5XRopeblHz24DsRz7i1ecxWFQCg0FLipSJSAL1hg9ZlsxqckN', '2025-11-28 05:37:07', '2025-11-28 05:37:07'),
(2, 'Pelanggan Setia', 'customer@semira.com', '$2y$12$2P.S11NuAuXdkay9d/ZDs.Yjfa9kGvCg4xYXTtVMB9nc3YzIrHDV.', '089876543210', 'Jl. Pelanggan No. 456, Sukamaju, Indonesia', 'customer', NULL, '2025-11-28 05:37:07', '2025-12-02 05:26:06'),
(5, 'Pelanggan Baru', 'pelanggan@semira.com', '$2y$12$tdBYQCDAl4DzfRZjtGkXeOQhPM47jYylsU4kQT5hTrSdYh54otvVC', '082331549285', 'jl.mawar no.12', 'customer', NULL, '2026-01-07 18:13:16', '2026-01-07 18:46:44'),
(6, 'Amanda', 'amanda@gmail.com', '$2y$12$ItJJqjusMd5m3AfkUoFf5usy3mpoiJWnTQXnkLPcL.egTVUZ5huT2', '081359917386', 'kec tarik kab sidoarjo', 'customer', NULL, '2026-01-11 21:39:22', '2026-01-11 21:39:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_order_id_foreign` (`order_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
