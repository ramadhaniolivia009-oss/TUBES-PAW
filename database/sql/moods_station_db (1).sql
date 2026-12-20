-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 03:07 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `moods_station_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `capacity` int UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` bigint UNSIGNED NOT NULL,
  `sku` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `temp_option` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size_option` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spice_level` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `sku`, `name`, `category`, `slug`, `description`, `price`, `stock`, `is_available`, `image`, `temp_option`, `size_option`, `spice_level`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'KOPI-001', 'Americano', 'Kopi', 'americano', 'Espresso klasik dengan air dingin atau panas.', 9000.00, 0, 1, 'images/americano (2).png', 'Iced/ Hot', 'Regular', NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(2, 'KOPI-002', 'Cappucino', 'Kopi', 'cappucino', 'Perpaduan espresso dan susu lembut dengan latte art.', 9000.00, 0, 1, 'images/Cappucino.png', 'Iced/ Hot', 'Regular', NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(3, 'KOPI-003', 'Almond Latte', 'Kopi', 'almond-latte', 'Kopi susu creamy dengan aroma kacang almond.', 15000.00, 0, 1, 'images/Almond latte.png', 'Iced/ Hot', 'Regular', NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(4, 'KOPI-004', 'Hazelnut Latte', 'Kopi', 'hazelnut-latte', 'Espresso lembut dengan sirup hazelnut gurih.', 15000.00, 0, 1, 'images/Hazelnut.png', 'Iced/ Hot', 'Regular', NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(5, 'NON-001', 'Teh', 'Non-Kopi', 'teh', 'Teh seduh segar pilihan.', 6000.00, 0, 1, 'images/teh.png', 'Iced/ Hot', 'Regular', NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(6, 'NON-002', 'Matcha', 'Non-Kopi', 'matcha', 'Matcha Jepang creamy dengan susu segar.', 15000.00, 0, 1, 'images/matcha.png', 'Iced/ Hot', 'Regular', NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(7, 'NOOD-001', 'Mie Goreng', 'Noodle', 'mie-goreng', 'Mie goreng spesial lengkap dengan telur.', 8000.00, 0, 1, 'images/mie goreng.png', NULL, NULL, 'Level 1', 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(8, 'NOOD-002', 'Mie Kuah', 'Noodle', 'mie-kuah', 'Mie kuah hangat gurih dan pedas.', 8000.00, 0, 1, 'images/mie kuah.png', NULL, NULL, 'Level 1', 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(9, 'SNCK-001', 'Mood Pao', 'Snack', 'mood-pao', 'Bakpao lembut hangat isi manis/gurih.', 10000.00, 0, 1, 'images/moodpao.png', NULL, NULL, NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(10, 'SNCK-002', 'Dimsum', 'Snack', 'dimsum', 'Dimsum ayam kukus dengan saus sambal.', 11000.00, 0, 1, 'images/dimsum.png', NULL, NULL, NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42'),
(11, 'DESS-001', 'Choco Mood', 'Dessert', 'choco-mood', 'Cake cokelat lembut dengan topping es krim.', 23000.00, 0, 1, 'images/choco mood.png', NULL, NULL, NULL, 1, '2026-12-19 19:42:42', '2026-12-19 19:42:42');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_11_053019_create_personal_access_tokens_table', 1),
(5, '2026_12_11_075311_create_categories_table', 2),
(6, '2026_12_11_142825_create_orders_and_order_items_tables', 3),
(7, '2026_12_11_083515_create_menu_table', 4),
(8, '2026_12_11_142441_add_details_to_menu_table', 4),
(9, '2026_12_11_155931_create_users_table', 4),
(10, '2026_12_12_150706_add_moods_fields_to_users_table', 4),
(11, '2026_12_13_095955_add_stock_to_menus_table', 4),
(12, '2026_12_13_101414_add_kasir_role_to_users_table', 4),
(13, '2026_12_14_154400_drop_otp_code_from_users_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_number` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pickup_time` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_whatsapp` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diterima',
  `total_amount` bigint UNSIGNED NOT NULL DEFAULT '0',
  `ordered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `service_type`, `table_number`, `delivery_address`, `notes`, `pickup_time`, `customer_name`, `customer_whatsapp`, `customer_email`, `status`, `total_amount`, `ordered_at`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20261211-172819-9RFH', 'pick_up', NULL, NULL, NULL, '19:00', 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 10:28:19', '2026-12-11 10:28:19', '2026-12-11 10:28:19'),
(2, 'ORD-20261211-175450-LEJK', 'pick_up', NULL, NULL, NULL, '19:00', 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 10:54:50', '2026-12-11 10:54:50', '2026-12-11 10:54:50'),
(3, 'ORD-20261211-175524-GWAW', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 10:55:24', '2026-12-11 10:55:24', '2026-12-11 10:55:24'),
(4, 'ORD-20261211-181649-F7MF', 'pick_up', NULL, NULL, NULL, '19:00', 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 11:16:49', '2026-12-11 11:16:49', '2026-12-11 11:16:49'),
(5, 'ORD-20261211-183010-J1SR', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 11:30:10', '2026-12-11 11:30:10', '2026-12-11 11:30:10'),
(6, 'ORD-20261211-183325-BKZW', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 11:33:25', '2026-12-11 11:33:25', '2026-12-11 11:33:25'),
(7, 'ORD-20261211-183327-RRS1', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 11:33:27', '2026-12-11 11:33:27', '2026-12-11 11:33:27'),
(8, 'ORD-20261211-183328-60K9', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 11:33:28', '2026-12-11 11:33:28', '2026-12-11 11:33:28'),
(9, 'ORD-20261211-193628-FFNF', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 12:36:28', '2026-12-11 12:36:28', '2026-12-11 12:36:28'),
(10, 'ORD-20261211-194657-QKX7', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 12:46:57', '2026-12-11 12:46:57', '2026-12-11 12:46:57'),
(11, 'ORD-20261211-194759-LSZY', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 12:47:59', '2026-12-11 12:47:59', '2026-12-11 12:47:59'),
(12, 'ORD-20261211-195138-F1OJ', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 12:51:38', '2026-12-11 12:51:38', '2026-12-11 12:51:38'),
(13, 'ORD-20261211-203309-KE7V', 'pick_up', NULL, NULL, NULL, '19:00', 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 13:33:09', '2026-12-11 13:33:09', '2026-12-11 13:33:09'),
(14, 'ORD-20261211-204001-FHBC', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 13:40:01', '2026-12-11 13:40:01', '2026-12-11 13:40:01'),
(15, 'ORD-20261211-204013-4AAU', 'pick_up', NULL, NULL, NULL, '19:00', 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 13:40:13', '2026-12-11 13:40:13', '2026-12-11 13:40:13'),
(16, 'ORD-20261211-211148-LOA0', 'delivery', NULL, 'Arcawinangun Estate blok AD3 no 7, Purwokerto Timur, Banyumas, Jawa Tengah', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 14:11:48', '2026-12-11 14:11:48', '2026-12-11 14:11:48'),
(17, 'ORD-20261211-211228-THM9', 'pick_up', NULL, NULL, NULL, '19:00', 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 14:12:28', '2026-12-11 14:12:28', '2026-12-11 14:12:28'),
(18, 'ORD-20261211-211312-QO02', 'dine_in', '08', NULL, NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 14:13:12', '2026-12-11 14:13:12', '2026-12-11 14:13:12'),
(19, 'ORD-20261211-211427-7GAL', 'dine_in', '08', NULL, NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 37200, '2026-12-11 14:14:27', '2026-12-11 14:14:27', '2026-12-11 14:14:27'),
(20, 'ORD-20261211-214400-JKP9', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 41600, '2026-12-11 14:44:00', '2026-12-11 14:44:00', '2026-12-11 14:44:00'),
(21, 'ORD-20261211-215912-MD61', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-11 14:59:12', '2026-12-11 14:59:12', '2026-12-11 14:59:12'),
(22, 'ORD-20261213-035729-TVUZ', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-12 20:57:29', '2026-12-12 20:57:29', '2026-12-12 20:57:29'),
(23, 'ORD-20261213-040923-SHRD', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-12 21:09:23', '2026-12-12 21:09:23', '2026-12-12 21:09:23'),
(24, 'ORD-20261213-064730-URM6', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-12 23:47:30', '2026-12-12 23:47:30', '2026-12-12 23:47:30'),
(25, 'ORD-20261213-072435-MXZC', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-13 00:24:35', '2026-12-13 00:24:35', '2026-12-13 00:24:35'),
(26, 'ORD-20261213-072947-UDZR', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-13 00:29:47', '2026-12-13 00:29:47', '2026-12-13 00:29:47'),
(27, 'ORD-20261213-093900-RHAS', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-13 02:39:00', '2026-12-13 02:39:00', '2026-12-13 02:39:00'),
(28, 'ORD-20261213-103216-MLHU', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 43000, '2026-12-13 03:32:16', '2026-12-13 03:32:16', '2026-12-13 03:32:16'),
(29, 'ORD-20261213-103514-0GIB', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 43000, '2026-12-13 03:35:14', '2026-12-13 03:35:14', '2026-12-13 03:35:14'),
(30, 'ORD-20261213-104013-YT8P', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 43000, '2026-12-13 03:40:13', '2026-12-13 03:40:13', '2026-12-13 03:40:13'),
(31, 'ORD-20261214-050828-BIGK', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 43000, '2026-12-13 22:08:28', '2026-12-13 22:08:28', '2026-12-13 22:08:28'),
(32, 'ORD-20261214-055552-VDO1', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 43000, '2026-12-13 22:55:52', '2026-12-13 22:55:52', '2026-12-13 22:55:52'),
(33, 'ORD-20261214-055951-IAZA', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 40400, '2026-12-13 22:59:51', '2026-12-13 22:59:52', '2026-12-13 22:59:52'),
(34, 'ORD-20261214-060041-DXOL', 'delivery', NULL, 'Arcawinangun Estate', NULL, NULL, 'Pelanggan Moods', '081234567890', 'customer@moodsstation.id', 'diterima', 43000, '2026-12-13 23:00:41', '2026-12-13 23:00:41', '2026-12-13 23:00:41');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `item_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` bigint UNSIGNED NOT NULL DEFAULT '0',
  `quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `subtotal` bigint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `item_name`, `unit_price`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 10:28:19', '2026-12-11 10:28:19'),
(2, 1, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 10:28:19', '2026-12-11 10:28:19'),
(3, 2, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 10:54:50', '2026-12-11 10:54:50'),
(4, 2, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 10:54:50', '2026-12-11 10:54:50'),
(5, 3, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 10:55:24', '2026-12-11 10:55:24'),
(6, 3, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 10:55:24', '2026-12-11 10:55:24'),
(7, 4, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:16:49', '2026-12-11 11:16:49'),
(8, 4, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:16:49', '2026-12-11 11:16:49'),
(9, 5, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:30:10', '2026-12-11 11:30:10'),
(10, 5, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:30:10', '2026-12-11 11:30:10'),
(11, 6, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:33:25', '2026-12-11 11:33:25'),
(12, 6, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:33:25', '2026-12-11 11:33:25'),
(13, 7, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:33:27', '2026-12-11 11:33:27'),
(14, 7, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:33:27', '2026-12-11 11:33:27'),
(15, 8, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:33:28', '2026-12-11 11:33:28'),
(16, 8, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 11:33:28', '2026-12-11 11:33:28'),
(17, 9, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:36:28', '2026-12-11 12:36:28'),
(18, 9, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:36:28', '2026-12-11 12:36:28'),
(19, 10, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:46:57', '2026-12-11 12:46:57'),
(20, 10, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:46:57', '2026-12-11 12:46:57'),
(21, 11, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:47:59', '2026-12-11 12:47:59'),
(22, 11, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:47:59', '2026-12-11 12:47:59'),
(23, 12, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:51:38', '2026-12-11 12:51:38'),
(24, 12, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 12:51:38', '2026-12-11 12:51:38'),
(25, 13, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 13:33:09', '2026-12-11 13:33:09'),
(26, 13, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 13:33:09', '2026-12-11 13:33:09'),
(27, 14, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 13:40:01', '2026-12-11 13:40:01'),
(28, 14, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 13:40:01', '2026-12-11 13:40:01'),
(29, 15, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 13:40:13', '2026-12-11 13:40:13'),
(30, 15, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 13:40:13', '2026-12-11 13:40:13'),
(31, 16, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:11:48', '2026-12-11 14:11:48'),
(32, 16, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:11:48', '2026-12-11 14:11:48'),
(33, 17, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:12:28', '2026-12-11 14:12:28'),
(34, 17, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:12:28', '2026-12-11 14:12:28'),
(35, 18, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:13:12', '2026-12-11 14:13:12'),
(36, 18, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:13:12', '2026-12-11 14:13:12'),
(37, 19, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:14:27', '2026-12-11 14:14:27'),
(38, 19, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:14:27', '2026-12-11 14:14:27'),
(39, 20, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:44:00', '2026-12-11 14:44:00'),
(40, 20, NULL, 'Air Mineral', 7200, 1, 7200, '2026-12-11 14:44:00', '2026-12-11 14:44:00'),
(41, 20, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-11 14:44:00', '2026-12-11 14:44:00'),
(42, 21, NULL, 'Americano', 18600, 1, 18600, '2026-12-11 14:59:12', '2026-12-11 14:59:12'),
(43, 21, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-11 14:59:12', '2026-12-11 14:59:12'),
(44, 21, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-11 14:59:12', '2026-12-11 14:59:12'),
(45, 22, NULL, 'Americano', 18600, 1, 18600, '2026-12-12 20:57:29', '2026-12-12 20:57:29'),
(46, 22, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-12 20:57:29', '2026-12-12 20:57:29'),
(47, 22, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-12 20:57:29', '2026-12-12 20:57:29'),
(48, 23, NULL, 'Americano', 18600, 1, 18600, '2026-12-12 21:09:23', '2026-12-12 21:09:23'),
(49, 23, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-12 21:09:23', '2026-12-12 21:09:23'),
(50, 23, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-12 21:09:23', '2026-12-12 21:09:23'),
(51, 24, NULL, 'Americano', 18600, 1, 18600, '2026-12-12 23:47:30', '2026-12-12 23:47:30'),
(52, 24, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-12 23:47:30', '2026-12-12 23:47:30'),
(53, 24, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-12 23:47:30', '2026-12-12 23:47:30'),
(54, 25, NULL, 'Americano', 18600, 1, 18600, '2026-12-13 00:24:35', '2026-12-13 00:24:35'),
(55, 25, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-13 00:24:35', '2026-12-13 00:24:35'),
(56, 25, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-13 00:24:35', '2026-12-13 00:24:35'),
(57, 26, NULL, 'Americano', 18600, 1, 18600, '2026-12-13 00:29:47', '2026-12-13 00:29:47'),
(58, 26, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-13 00:29:47', '2026-12-13 00:29:47'),
(59, 26, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-13 00:29:47', '2026-12-13 00:29:47'),
(60, 27, NULL, 'Americano', 18600, 1, 18600, '2026-12-13 02:39:00', '2026-12-13 02:39:00'),
(61, 27, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-13 02:39:00', '2026-12-13 02:39:00'),
(62, 27, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-13 02:39:00', '2026-12-13 02:39:00'),
(63, 28, NULL, 'Caramel Latte', 9000, 1, 9000, '2026-12-13 03:32:16', '2026-12-13 03:32:16'),
(64, 28, NULL, 'Dimsum', 11000, 1, 11000, '2026-12-13 03:32:16', '2026-12-13 03:32:16'),
(65, 28, NULL, 'Choco Mood', 23000, 1, 23000, '2026-12-13 03:32:16', '2026-12-13 03:32:16'),
(66, 29, NULL, 'Caramel Latte', 9000, 1, 9000, '2026-12-13 03:35:14', '2026-12-13 03:35:14'),
(67, 29, NULL, 'Dimsum', 11000, 1, 11000, '2026-12-13 03:35:14', '2026-12-13 03:35:14'),
(68, 29, NULL, 'Choco Mood', 23000, 1, 23000, '2026-12-13 03:35:14', '2026-12-13 03:35:14'),
(69, 30, NULL, 'Caramel Latte', 9000, 1, 9000, '2026-12-13 03:40:13', '2026-12-13 03:40:13'),
(70, 30, NULL, 'Dimsum', 11000, 1, 11000, '2026-12-13 03:40:13', '2026-12-13 03:40:13'),
(71, 30, NULL, 'Choco Mood', 23000, 1, 23000, '2026-12-13 03:40:13', '2026-12-13 03:40:13'),
(72, 31, NULL, 'Caramel Latte', 9000, 1, 9000, '2026-12-13 22:08:28', '2026-12-13 22:08:28'),
(73, 31, NULL, 'Dimsum', 11000, 1, 11000, '2026-12-13 22:08:28', '2026-12-13 22:08:28'),
(74, 31, NULL, 'Choco Mood', 23000, 1, 23000, '2026-12-13 22:08:28', '2026-12-13 22:08:28'),
(75, 32, NULL, 'Caramel Latte', 9000, 1, 9000, '2026-12-13 22:55:52', '2026-12-13 22:55:52'),
(76, 32, NULL, 'Dimsum', 11000, 1, 11000, '2026-12-13 22:55:52', '2026-12-13 22:55:52'),
(77, 32, NULL, 'Choco Mood', 23000, 1, 23000, '2026-12-13 22:55:52', '2026-12-13 22:55:52'),
(78, 33, NULL, 'Americano', 18600, 1, 18600, '2026-12-13 22:59:52', '2026-12-13 22:59:52'),
(79, 33, NULL, 'Teh Manis', 6000, 1, 6000, '2026-12-13 22:59:52', '2026-12-13 22:59:52'),
(80, 33, NULL, 'Mie Goreng Telur', 15800, 1, 15800, '2026-12-13 22:59:52', '2026-12-13 22:59:52'),
(81, 34, NULL, 'Caramel Latte', 9000, 1, 9000, '2026-12-13 23:00:41', '2026-12-13 23:00:41'),
(82, 34, NULL, 'Dimsum', 11000, 1, 11000, '2026-12-13 23:00:41', '2026-12-13 23:00:41'),
(83, 34, NULL, 'Choco Mood', 23000, 1, 23000, '2026-12-13 23:00:41', '2026-12-13 23:00:41');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('77Ai9iWoGDYwif5ervSr0srzLAE5n3bKyDzv444k', NULL, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiIxSFh3MXphcmp0NkY0WkFaTHB6RlB6R3pqSzhVQndiU3oxYlBVOFBnIiwiX29sZF9pbnB1dCI6eyJfdG9rZW4iOiIxSFh3MXphcmp0NkY0WkFaTHB6RlB6R3pqSzhVQndiU3oxYlBVOFBnIiwiZW1haWwiOiJva3RhLmFkbWluQG1vb2RzdGF0aW9uX2NhZmUuY29tIn0sIl9mbGFzaCI6eyJuZXciOltdLCJvbGQiOlsiX29sZF9pbnB1dCIsImVycm9ycyJdfSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJlbWFpbCI6WyJUaGUgZW1haWwgZmllbGQgaXMgcmVxdWlyZWQuIl0sInBhc3N3b3JkIjpbIlRoZSBwYXNzd29yZCBmaWVsZCBpcyByZXF1aXJlZC4iXX19fX0=', 1797735283),
('ATSuDMWi5aGmIixzwnU56E2yaQwWliVRe10ZQ8xH', 7, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJVRmhUQU1XQW5FeVhmb3UzUlVoTTJsVVZIb1ZqNDFONVhTcEhaV0ZHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJhZG1pbi5sb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInBhc3N3b3JkX2hhc2hfd2ViIjoiYTA3ZjI5NDU4ZDE3YmM0ZWE0MjU4OGNiMDZlMTNhMGIxODQ1NTM5YjQ5YjUzNjc5NTJlZjQ2MTFjZjY2YTk3NiIsImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo3fQ==', 1797735304),
('bIuoK0AjIV153Z2PagbmYPRHR6sh2uouSEv8FUdD', 8, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJYMnNCc2VaU21CN3RvUnVoRUtrVDhXa2tVbE1KSm5XRlpocHZZYzV5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJhZG1pbi5sb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInBhc3N3b3JkX2hhc2hfd2ViIjoiYTA3ZjI5NDU4ZDE3YmM0ZWE0MjU4OGNiMDZlMTNhMGIxODQ1NTM5YjQ5YjUzNjc5NTJlZjQ2MTFjZjY2YTk3NiIsImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo4fQ==', 1797735304),
('faq64idFx5AaLgcUv0MLtAgRfUGLwg9uWIIycYi8', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJjV0JMb3JrTVhFQkZBdnhHYTR5aDQxUFltdlcxQmlBRGJhbnQ0VEkyIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NywicGFzc3dvcmRfaGFzaF93ZWIiOiJhMDdmMjk0NThkMTdiYzRlYTQyNTg4Y2IwNmUxM2EwYjE4NDU1MzliNDliNTM2Nzk1MmVmNDYxMWNmNjZhOTc2In0=', 1797735779),
('iXI5mgtukMwK2yRlVCrIOAYmNOUn3DnzsriKd6YC', NULL, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJuQ3QzZ25lcm04MDBRTk5rNzVDMkhKN1VPVVZTNmw3MkFkamx3cVc2IiwiX29sZF9pbnB1dCI6eyJfdG9rZW4iOiJuQ3QzZ25lcm04MDBRTk5rNzVDMkhKN1VPVVZTNmw3MkFkamx3cVc2IiwiZW1haWwiOiJva3RhLmFkbWluQG1vb2RzdGF0aW9uX2NhZmUuY29tIn0sIl9mbGFzaCI6eyJuZXciOltdLCJvbGQiOlsiX29sZF9pbnB1dCIsImVycm9ycyJdfSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJlbWFpbCI6WyJUaGUgZW1haWwgZmllbGQgaXMgcmVxdWlyZWQuIl0sInBhc3N3b3JkIjpbIlRoZSBwYXNzd29yZCBmaWVsZCBpcyByZXF1aXJlZC4iXX19fX0=', 1797735268),
('QPUGcAuaRurg4mQRr1W8OjuiS8vXFFmPN6Q5DWz8', NULL, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJjbDROOWxkNExDTzd0RGF3RWRvWjE1aTZPdm1lbGtYNXl3Z01oY0ozIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797735257),
('r50ZwMQU0GZxVusgRgm771LNQAS7LOdm1WmJ6fBZ', NULL, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJ4ckg4SGhYQUw2SEZMc1VPbG9zcXk5d3lLSG1jVWhFa0hwWXVKbDFrIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJhZG1pbi5sb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1797735304),
('rF5GfXiQZZCIC6nXcWhxVu9Q71iAetJ364YZlFxy', NULL, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJXZXBzVllLNWZGRUJCZU91ZkVjeHYwZXk2N003ZGFoaFpBZWFIOG0xIiwiX29sZF9pbnB1dCI6eyJfdG9rZW4iOiJXZXBzVllLNWZGRUJCZU91ZkVjeHYwZXk2N003ZGFoaFpBZWFIOG0xIiwiZW1haWwiOiJva3RhLmFkbWluQG1vb2RzdGF0aW9uX2NhZmUuY29tIn0sIl9mbGFzaCI6eyJuZXciOltdLCJvbGQiOlsiX29sZF9pbnB1dCIsImVycm9ycyJdfSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJlbWFpbCI6WyJUaGUgZW1haWwgZmllbGQgaXMgcmVxdWlyZWQuIl0sInBhc3N3b3JkIjpbIlRoZSBwYXNzd29yZCBmaWVsZCBpcyByZXF1aXJlZC4iXX19fX0=', 1797735295),
('teEmAjm5aINFisXjb5CiYiAjGiQyw5pyejur6LuA', 7, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJaTmZrcmlxSGw4am40UVg1SDBsY3JIU3R3enVwaUM1VzZDcjJLeTZTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJhZG1pbi5sb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo3LCJwYXNzd29yZF9oYXNoX3dlYiI6ImEwN2YyOTQ1OGQxN2JjNGVhNDI1ODhjYjA2ZTEzYTBiMTg0NTUzOWI0OWI1MzY3OTUyZWY0NjExY2Y2NmE5NzYifQ==', 1797735304);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('customer','admin','kasir') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `is_active` tinyint NOT NULL DEFAULT '1',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'adit', 'adit@gmail.com', NULL, '$2y$12$vymH9TCzKHL8fI6JkQIcBO1ZsJ1fa8oFKWjVMFNMLGPDgX1sweh76', NULL, 'customer', 0, NULL, '2026-12-14 01:38:36', '2026-12-14 01:38:36'),
(2, 'adit', 'adit123@gmail.com', NULL, '$2y$12$9yVwWUtEl7jFfdLyElP9luqV6Qg9HuA7SSJzxGP2dMcLjJ0Mmrl3i', NULL, 'customer', 0, NULL, '2026-12-14 01:39:40', '2026-12-14 01:39:40'),
(3, 'hamka', 'hamka@example.com', NULL, '$2y$12$trcygWbnA3z4t3uK9ZZ4cevOoLsu86x4BKJCR39X/NQTpAGE5.2EK', NULL, 'customer', 1, NULL, '2026-12-14 01:55:59', '2026-12-14 01:55:59'),
(4, 'wanda', 'wanda172@gmail.com', NULL, '$2y$12$2rsobL8/zC9WHg9ym4oc7ONhOLRt7MuEBi4EGDYFwqgd9WEovkveC', NULL, 'customer', 1, NULL, '2026-12-15 23:43:41', '2026-12-15 23:43:41'),
(5, 'Moods Station Official', 'hello@moodsstation.local', NULL, '$2y$12$JW6DlR0Wi55swlvwfciL8.SrEg4VvYaXdng1os6ZnqnN4w61UzB.G', '081200000000', 'admin', 0, NULL, '2026-12-19 19:42:42', '2026-12-19 19:48:29'),
(6, 'Company Admin Moods Station', 'admin-company@moodsstation.local', NULL, '$2y$12$ojtldsn86uW0PnynbL9CQuCe/SQa6jjkH9h7N5utOIYk4OfthnWgy', '081200000099', 'admin', 0, NULL, '2026-12-19 19:42:42', '2026-12-19 19:48:29'),
(7, 'Admin Cafe Moods', 'okta.admin@moodstation_cafe.com', NULL, '$2y$10$AVqpj5NHHsmZqPsWVGiYSOn4ZgPsMQWDCPAIttBORg959Dy.sG/fq', '0812-9000-1122', 'admin', 1, NULL, '2026-12-19 19:42:42', '2026-12-19 19:48:29'),
(8, 'Bestari Siregar', 'bestari.admin@moodstation_cafe.com', NULL, '$2y$10$AVqpj5NHHsmZqPsWVGiYSOn4ZgPsMQWDCPAIttBORg959Dy.sG/fq', '0813-4567-8910', 'kasir', 1, NULL, '2026-12-19 19:42:42', '2026-12-19 19:48:29'),
(9, 'Qolinta Mora', 'qolinta.mora@gmail.com', NULL, '$2y$10$AVqpj5NHHsmZqPsWVGiYSOn4ZgPsMQWDCPAIttBORg959Dy.sG/fq', '0812-3456-7890', 'customer', 1, NULL, '2026-12-19 19:42:42', '2026-12-19 19:48:29'),
(10, 'Agni Olivia', 'agni.olivia@gmail.com', NULL, '$2y$10$AVqpj5NHHsmZqPsWVGiYSOn4ZgPsMQWDCPAIttBORg959Dy.sG/fq', '0857-1122-3344', 'customer', 0, NULL, '2026-12-19 19:42:42', '2026-12-19 19:48:29'),
(11, 'wanda', 'wandakh172@gmail.com', NULL, '$2y$12$yy7j0M0BxrNwpSwLVXxAM.XalqCS02C9X2x8JVrrto5YyIodWDybC', NULL, 'customer', 1, NULL, '2026-12-19 19:44:58', '2026-12-19 19:44:58'),
(12, 'Moods Station Official', 'admin@moodsstation.com', NULL, '$2y$12$Af6iy9JoYbQ8NRKiT2/uTOmZwUEnJiOrILRywFAEL79Q5ACYLtr9m', '081200000000', 'admin', 0, NULL, '2026-12-19 19:48:30', '2026-12-19 19:48:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_code_unique` (`code`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menu_sku_unique` (`sku`),
  ADD UNIQUE KEY `menu_slug_unique` (`slug`);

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
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
