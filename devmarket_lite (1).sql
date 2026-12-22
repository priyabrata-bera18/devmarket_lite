-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 07:37 AM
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
-- Database: `devmarket_lite`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Priyabrata Bera', 'devmarketadmin@gmail.com', '$2y$12$/ihZdWPOkAznkn6rPYLISevpK0J6JBJl0lIAc4A0n5LWnzyr4YwVy', 'gk7xfDnPTlRbHNpGG0aAj5orKr2hE2izBJChVDVnYPBdMyGGpMWnGQF2Ho1k', '2026-09-30 18:30:00', '2026-10-04 19:53:19'),
(2, 'Test Admin', 'admin@gmail.com', '$2y$12$j/U6Rp.Ikn/A7AMejFpnsOhA9FIavb5LwXFAtPcwCd2oZs0rWIDf2', NULL, NULL, '2026-12-22 06:35:26');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(140) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(40) NOT NULL DEFAULT 'general_announcement',
  `audience` varchar(30) NOT NULL DEFAULT 'everyone',
  `target_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `display_location` varchar(20) NOT NULL DEFAULT 'banner',
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `action_url` varchar(255) DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_dismissible` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `b2_multipart_uploads`
--

CREATE TABLE `b2_multipart_uploads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `developer_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `upload_id` varchar(255) NOT NULL,
  `object_key` varchar(500) NOT NULL,
  `client_filename` varchar(255) NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL,
  `part_size` int(10) UNSIGNED NOT NULL,
  `total_parts` int(10) UNSIGNED NOT NULL,
  `status` enum('initiated','uploading','completed','aborted','expired') NOT NULL DEFAULT 'initiated',
  `completed_at` timestamp NULL DEFAULT NULL,
  `consumed_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `b2_multipart_uploads`
--

INSERT INTO `b2_multipart_uploads` (`id`, `developer_id`, `project_id`, `upload_id`, `object_key`, `client_filename`, `file_size`, `part_size`, `total_parts`, `status`, `completed_at`, `consumed_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 6, NULL, '4_z0b3f5eb9014aef92a7130e1e_f20009e9db4a18ee0_d20261119_m155839_c005_v0501051_t0044_u01795103919080', 'projects/source-zips/1795103918_SunHSK2k5vbp85ON0b0xmPS9_live-e2e-test-project.zip', 'live_e2e_test_project.zip', 12582912, 10485760, 2, 'uploading', NULL, NULL, '2026-11-19 17:58:39', '2026-11-19 15:58:39', '2026-11-19 15:58:39'),
(2, 6, NULL, '4_z0b3f5eb9014aef92a7130e1e_f200153a62c6ee57c_d20261119_m155923_c005_v0501040_t0021_u01795103963178', 'projects/source-zips/1795103962_JivqHq4jV52xVcv5y4R6x3Tz_live-e2e-test-project.zip', 'live_e2e_test_project.zip', 13634058, 10485760, 2, 'completed', '2026-11-19 16:00:03', '2026-11-19 16:00:04', '2026-11-19 17:59:23', '2026-11-19 15:59:23', '2026-11-19 16:00:04'),
(3, 6, 9, '4_z0b3f5eb9014aef92a7130e1e_f20072324d4f7f000_d20261119_m160037_c005_v0501019_t0005_u01795104037290', 'projects/source-zips/1795104036_LOzN32rLG7YQbnXBZYegngtL_live-e2e-test-project.zip', 'live_e2e_test_project.zip', 13634058, 10485760, 2, 'completed', '2026-11-19 16:00:59', '2026-11-19 16:00:59', '2026-11-19 18:00:37', '2026-11-19 16:00:37', '2026-11-19 16:00:59'),
(4, 6, 10, '4_z0b3f5eb9014aef92a7130e1e_f200911aab164c331_d20261124_m152757_c005_v0501053_t0052_u01795534077678', 'projects/source-zips/1795534076_F75SUFjqvFz1wxmxA8p6y7Cb_electro.zip', 'electro.zip', 102150311, 10485760, 10, 'completed', '2026-11-24 15:28:49', '2026-11-24 15:37:11', '2026-11-24 17:27:57', '2026-11-24 15:27:57', '2026-11-24 15:37:11'),
(5, 6, NULL, '4_z0b3f5eb9014aef92a7130e1e_f2012525f543d10b8_d20261204_m051638_c005_v0501047_t0040_u01796361398526', 'projects/source-zips/1796361397_9AWU56IgAh6P24BWBF4QH8ZA_art-creation.zip', 'Art_creation.zip', 65461358, 10485760, 7, 'completed', '2026-12-04 05:17:58', '2026-12-04 05:19:57', '2026-12-04 07:16:38', '2026-12-04 05:16:38', '2026-12-04 05:19:57'),
(6, 6, 12, '4_z0b3f5eb9014aef92a7130e1e_f200149a8f3aafec3_d20261204_m092400_c005_v0501050_t0058_u01796376240861', 'projects/source-zips/1796376239_kZjyRVIHn4Y0R4npmpaHWmvO_art-creation.zip', 'Art_creation.zip', 65461358, 10485760, 7, 'completed', '2026-12-04 09:24:48', '2026-12-04 09:30:49', '2026-12-04 11:24:00', '2026-12-04 09:24:00', '2026-12-04 09:30:49'),
(7, 6, 13, '4_z0b3f5eb9014aef92a7130e1e_f2011169a9ebad51f_d20261222_m061547_c005_v0501029_t0046_u01797920147918', 'projects/source-zips/1797920134_9ZUBR7AkrjfE9bGKh2kqalta_fasalsguard.zip', 'fasalsguard.zip', 2178443, 10485760, 1, 'completed', '2026-12-22 06:16:55', '2026-12-22 06:19:15', '2026-12-22 08:15:48', '2026-12-22 06:15:48', '2026-12-22 06:19:15');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797918159),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797918159;', 1797918159),
('laravel-cache-ai_daily_admin_1_2026-12-20', 'i:5;', 1797791400),
('laravel-cache-ai_daily_admin_1_2026-12-21', 'i:1;', 1797877800),
('laravel-cache-ai_daily_guest_9c7251bcc4669ee74858a79027e9b616c015ace9_2026-12-21', 'i:3;', 1797877800),
('laravel-cache-ai_daily_guest_cb7d14c613845a72fd1bfa7857999c76c2e6df3f_2026-12-11', 'i:4;', 1797013800),
('laravel-cache-ai_daily_test_5_2026-12-11', 'i:1;', 1797013800),
('laravel-cache-ai_daily_test_5_2026-12-15', 'i:3;', 1797359400),
('laravel-cache-ai_daily_test_6_2026-12-21', 'i:4;', 1797877800),
('laravel-cache-devmarket_active_banner_announcements', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1797921101);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','inactive') NOT NULL DEFAULT 'pending',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `image`, `status`, `created_by`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(14, 15, 'E-commerce Solutions', 'e-commerce-solutions', 'All Ecommerce websites', NULL, 'approved', 6, 1, '2026-11-17 05:19:41', '2026-11-17 05:19:00', '2026-11-24 13:47:26'),
(15, NULL, 'Web Development', 'web-development', 'Web software products, applications, and portal platforms.', NULL, 'approved', NULL, NULL, '2026-11-24 13:03:12', '2026-11-24 13:03:12', '2026-11-24 13:03:12'),
(16, 15, 'Full-Stack Web Application', 'full-stack-web-application', 'Full-stack web applications and platforms.', NULL, 'approved', NULL, NULL, '2026-11-24 13:03:12', '2026-11-24 13:03:12', '2026-11-24 13:03:12'),
(17, NULL, 'App Development', 'app-development', 'Mobile and cross-platform applications.', NULL, 'approved', NULL, NULL, '2026-11-24 13:03:12', '2026-11-24 13:03:12', '2026-11-24 13:03:12'),
(18, 15, 'SaaS Application', 'saas-application', 'Software-as-a-Service cloud applications and multi-tenant systems.', NULL, 'approved', NULL, NULL, NULL, '2026-11-24 13:47:26', '2026-11-24 13:47:26'),
(19, 15, 'E-commerce Website', 'e-commerce-website', 'Online retail storefronts, carts, and digital checkout solutions.', NULL, 'approved', NULL, NULL, NULL, '2026-11-24 13:47:26', '2026-11-24 13:47:26'),
(20, 17, 'E-commerce App', 'e-commerce-app', 'Mobile retail and e-commerce shopping applications.', NULL, 'approved', NULL, NULL, NULL, '2026-11-24 13:47:26', '2026-11-24 13:47:26'),
(21, 17, 'Productivity App', 'productivity-app', 'Productivity, utility, and task management mobile apps.', NULL, 'approved', NULL, NULL, NULL, '2026-11-24 13:47:26', '2026-11-24 13:47:26');

-- --------------------------------------------------------

--
-- Table structure for table `chat_conversations`
--

CREATE TABLE `chat_conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_guard` varchar(20) NOT NULL DEFAULT 'guest',
  `user_role` varchar(30) NOT NULL DEFAULT 'guest',
  `guest_session_id` varchar(120) DEFAULT NULL,
  `title` varchar(160) NOT NULL DEFAULT 'New AI Chat',
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_conversations`
--

INSERT INTO `chat_conversations` (`id`, `user_id`, `user_guard`, `user_role`, `guest_session_id`, `title`, `status`, `last_message_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', 'admin', NULL, 'hii', 'active', '2026-12-10 17:17:40', '2026-12-10 17:17:38', '2026-12-10 17:17:40'),
(3, NULL, 'guest', 'guest', '986d4eab-c89a-452d-964b-67fb6db8a388', 'hii', 'active', '2026-12-11 04:53:24', '2026-12-11 04:53:14', '2026-12-11 04:53:24'),
(4, NULL, 'guest', 'guest', '986d4eab-c89a-452d-964b-67fb6db8a388', 'hii', 'active', '2026-12-11 04:55:57', '2026-12-11 04:55:55', '2026-12-11 04:55:57'),
(5, NULL, 'guest', 'guest', '986d4eab-c89a-452d-964b-67fb6db8a388', 'my name', 'active', '2026-12-11 07:05:56', '2026-12-11 07:04:47', '2026-12-11 07:05:56'),
(6, 5, 'test', 'buyer', NULL, 'i want to buy a ecommerce project give me the guid...', 'active', '2026-12-11 07:12:30', '2026-12-11 07:12:27', '2026-12-11 07:12:30'),
(7, 5, 'test', 'buyer', NULL, 'give summary of notification in my account', 'active', '2026-12-15 05:59:19', '2026-12-15 05:29:59', '2026-12-15 05:59:19'),
(9, NULL, 'guest', 'guest', '1cd35bb5-d406-4c10-8c4e-e1e3304a7105', 'How does buying and downloading work?', 'active', '2026-12-20 20:13:23', '2026-12-20 20:11:04', '2026-12-20 20:13:23'),
(10, 6, 'test', 'developer', NULL, 'Check my earnings and available balance', 'active', '2026-12-20 20:17:41', '2026-12-20 20:14:12', '2026-12-20 20:17:41');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `chat_conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_type` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `chat_conversation_id`, `sender_type`, `message`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 'user', 'hii', NULL, '2026-12-10 17:17:38', '2026-12-10 17:17:38'),
(2, 1, 'assistant', 'DevMarket AI encountered a temporary error. Please try again shortly.', NULL, '2026-12-10 17:17:40', '2026-12-10 17:17:40'),
(5, 3, 'user', 'hii', NULL, '2026-12-11 04:53:18', '2026-12-11 04:53:18'),
(6, 3, 'assistant', 'DevMarket AI encountered a temporary error. Please try again shortly.', NULL, '2026-12-11 04:53:24', '2026-12-11 04:53:24'),
(7, 4, 'user', 'hii', NULL, '2026-12-11 04:55:55', '2026-12-11 04:55:55'),
(8, 4, 'assistant', 'Hello! Welcome to DevMarket Lite. I\'m DevMarket AI, your assistant for exploring software projects, checking categories and technologies, or learning how our marketplace works. \n\nHow can I help you today?', NULL, '2026-12-11 04:55:57', '2026-12-11 04:55:57'),
(9, 5, 'user', 'my name', NULL, '2026-12-11 07:04:48', '2026-12-11 07:04:48'),
(10, 5, 'assistant', 'Hello! I am DevMarket AI, your assistant for the DevMarket Lite software marketplace. \n\nSince you are currently browsing as a guest, I don\'t know your name yet! How can I help you explore software projects, categories, or marketplace policies today?', NULL, '2026-12-11 07:04:49', '2026-12-11 07:04:49'),
(11, 5, 'user', 'how to login here', NULL, '2026-12-11 07:05:14', '2026-12-11 07:05:14'),
(12, 5, 'assistant', 'I gathered the marketplace data but reached the tool-call limit. Please ask a more specific question.', NULL, '2026-12-11 07:05:19', '2026-12-11 07:05:19'),
(13, 5, 'user', 'where can i login in this website', NULL, '2026-12-11 07:05:53', '2026-12-11 07:05:53'),
(14, 5, 'assistant', 'On DevMarket Lite, login and account access options (such as logging in or registering) are typically available via the navigation menu or header links at the top of the website (usually in the top right corner). \n\nIf you are looking for specific login pages or account management help, let me know how else I can assist you with browsing projects or exploring the marketplace!', NULL, '2026-12-11 07:05:56', '2026-12-11 07:05:56'),
(15, 6, 'user', 'i want to buy a ecommerce project give me the guidance', NULL, '2026-12-11 07:12:27', '2026-12-11 07:12:27'),
(16, 6, 'assistant', 'Here is the guidance on how to buy an e-commerce project on DevMarket Lite:\n\n1. **Browse & Search:** You can search our marketplace for e-commerce projects (for example, we currently have **Electro Ecommerce** available). You can filter by category, technology, price, or demo availability.\n2. **Review Details:** Click on a project to view its full description, screenshots, pricing, and available live demo URL to test it out before purchasing.\n3. **Purchase:** Once you find the right project, click the **Buy Now** or **Checkout** button to complete your purchase securely.\n4. **Access Your Files:** After your payment is verified, go to your **Buyer Dashboard** (under Purchased Projects / Download Status) to view your order, access full documentation, and download the source code ZIP file.\n\nWould you like more details about the available e-commerce project or need help with checkout?', '{\"projects\":[{\"id\":10,\"title\":\"Electro Ecommerce\",\"slug\":\"electro-ecommerce\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/projects\\/electro-ecommerce\",\"price\":3999,\"currency\":\"INR\",\"category\":\"Full-Stack Web Application\",\"technologies\":[],\"has_demo\":true,\"thumbnail\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1795534631_6b05af2723e3e.jpeg\",\"developer\":\"Nexus\"}]}', '2026-12-11 07:12:30', '2026-12-11 07:12:30'),
(17, 7, 'user', 'give summary of notification in my account', NULL, '2026-12-15 05:30:02', '2026-12-15 05:30:02'),
(18, 7, 'assistant', 'I do not have access to live notifications or personal account alerts through my tools. \n\nHowever, you can check your latest order updates, messages, and download statuses directly in your [DevMarket Lite account orders page](http://127.0.0.1:8000/orders) or your [messages center](http://127.0.0.1:8000/messages). \n\nLet me know if you are looking for information on a specific purchase, download, or project on DevMarket Lite!', NULL, '2026-12-15 05:30:08', '2026-12-15 05:30:08'),
(19, 7, 'user', 'give summery of today notification', NULL, '2026-12-15 05:32:44', '2026-12-15 05:32:44'),
(20, 7, 'assistant', 'As I mentioned earlier, I don\'t have access to your live personal notifications or account alerts through my tools. \n\nTo check your notifications for today, please log into your DevMarket Lite account and visit your [messages center](http://127.0.0.1:8000/messages) or check your [orders page](http://127.0.0.1:8000/orders) for any recent updates regarding your purchases or downloads.\n\nIf you have questions about browsing projects, making a purchase, or how our marketplace works, I\'d be happy to help!', NULL, '2026-12-15 05:32:45', '2026-12-15 05:32:45'),
(21, 7, 'user', 'give summery of today notification', NULL, '2026-12-15 05:59:08', '2026-12-15 05:59:08'),
(22, 7, 'assistant', 'Here is the summary of your recent notifications:\n\n* **Unread Count:** You have **3** unread notifications.\n* **Latest Notifications:**\n  1. **New Message from Nexus** (December 7, 2026, 00:37) — *Message:* \"suree\" (Unread)\n  2. **New Message from Nexus** (December 7, 2026, 00:22) — *Message:* \"hi\" (Unread)\n  3. **New Message from Nexus** (November 19, 2026, 19:39) — *Message:* \"hii\" (Unread)\n\nLet me know if you need help with anything else on DevMarket Lite!', NULL, '2026-12-15 05:59:19', '2026-12-15 05:59:19'),
(33, 9, 'user', 'How does buying and downloading work?', NULL, '2026-12-20 20:11:04', '2026-12-20 20:11:04'),
(34, 9, 'assistant', 'Buying and downloading software projects on DevMarket Lite is a straightforward process:\n\n1. **Browse & Select:** Explore the marketplace using search, categories, and technology filters to find the project you need.\n2. **Purchase:** Complete your purchase securely through the platform. \n3. **Instant Access:** Once your payment is verified, the project download immediately becomes available in your account dashboard. You can re-download your purchased items at any time.\n\nIf you have questions about specific projects or need help with a download, feel free to ask!', NULL, '2026-12-20 20:11:08', '2026-12-20 20:11:08'),
(35, 9, 'user', 'suggest projects', NULL, '2026-12-20 20:11:28', '2026-12-20 20:11:28'),
(36, 9, 'assistant', 'Devora AI could not process that request. Please try rephrasing your question.', '{\"projects\":[{\"id\":12,\"title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\",\"slug\":\"siddha-art-creation-handmade-crafts-artwork-showcase-website\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/projects\\/siddha-art-creation-handmade-crafts-artwork-showcase-website\",\"price\":2500,\"currency\":\"INR\",\"category\":\"E-commerce Website\",\"technologies\":[\"Bootstrap\",\"CSS3\",\"HTML5\",\"MySQL\",\"PHP\"],\"has_demo\":true,\"thumbnail\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1796378897_6b129111e4c62.png\",\"developer\":\"Nexus\"},{\"id\":10,\"title\":\"Electro Ecommerce\",\"slug\":\"electro-ecommerce\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/projects\\/electro-ecommerce\",\"price\":3999,\"currency\":\"INR\",\"category\":\"Full-Stack Web Application\",\"technologies\":[],\"has_demo\":true,\"thumbnail\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1795534631_6b05af2723e3e.jpeg\",\"developer\":\"Nexus\"}]}', '2026-12-20 20:11:32', '2026-12-20 20:11:32'),
(37, 9, 'user', 'suggest projects', NULL, '2026-12-20 20:13:19', '2026-12-20 20:13:19'),
(38, 9, 'assistant', 'Here are some popular software projects available on DevMarket Lite right now:\n\n1. **Siddha Art Creation – Handmade Crafts & Artwork Showcase Website**\n   * **Category:** E-commerce Website\n   * **Price:** ₹2,500\n   * **Technologies:** PHP, MySQL, HTML5, CSS3, Bootstrap\n   * **Features:** Includes a live demo for previewing.\n\n2. **Electro Ecommerce**\n   * **Category:** Full-Stack Web Application\n   * **Price:** ₹3,999\n   * **Features:** Fully-featured e-commerce application with a live demo available.\n\nLet me know if you are looking for a specific category, technology (like React, Laravel, Python), or price range, and I can narrow down the recommendations for you!', '{\"projects\":[{\"id\":12,\"title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\",\"slug\":\"siddha-art-creation-handmade-crafts-artwork-showcase-website\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/projects\\/siddha-art-creation-handmade-crafts-artwork-showcase-website\",\"price\":2500,\"currency\":\"INR\",\"category\":\"E-commerce Website\",\"technologies\":[\"Bootstrap\",\"CSS3\",\"HTML5\",\"MySQL\",\"PHP\"],\"has_demo\":true,\"thumbnail\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1796378897_6b129111e4c62.png\",\"developer\":\"Nexus\"},{\"id\":10,\"title\":\"Electro Ecommerce\",\"slug\":\"electro-ecommerce\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/projects\\/electro-ecommerce\",\"price\":3999,\"currency\":\"INR\",\"category\":\"Full-Stack Web Application\",\"technologies\":[],\"has_demo\":true,\"thumbnail\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1795534631_6b05af2723e3e.jpeg\",\"developer\":\"Nexus\"}]}', '2026-12-20 20:13:23', '2026-12-20 20:13:23'),
(39, 10, 'user', 'Check my earnings and available balance', NULL, '2026-12-20 20:14:13', '2026-12-20 20:14:13'),
(40, 10, 'assistant', 'Here is a summary of your earnings and balance on DevMarket Lite:\n\n* **Gross Sales:** ₹3,999.00\n* **Total Commission (15%):** ₹599.85\n* **Total Net Earnings:** ₹3,399.15\n* **Completed Payouts:** ₹2,000.00\n* **Available Balance:** ₹1,399.15 (Ready for withdrawal)', NULL, '2026-12-20 20:14:18', '2026-12-20 20:14:18'),
(41, 10, 'user', 'who am i', NULL, '2026-12-20 20:14:25', '2026-12-20 20:14:25'),
(42, 10, 'assistant', 'You are logged in as a developer on DevMarket Lite (currently operating with test credentials). \n\nIf you\'d like to check your developer performance summary, project listings, sales history, or withdrawals, just let me know!', NULL, '2026-12-20 20:14:29', '2026-12-20 20:14:29'),
(43, 10, 'user', 'whats my email id connected', NULL, '2026-12-20 20:14:44', '2026-12-20 20:14:44'),
(44, 10, 'assistant', 'I don\'t have access to your personal account profile details such as your email address through my tools, as my role is focused on managing marketplace projects, earnings, sales, and platform help. \n\nIf you need assistance with your account details or settings, you can check your profile or account dashboard directly within DevMarket Lite! Let me know if you\'d like to check your earnings, projects, or withdrawals instead.', NULL, '2026-12-20 20:14:46', '2026-12-20 20:14:46'),
(45, 10, 'user', 'how many notification new', NULL, '2026-12-20 20:17:37', '2026-12-20 20:17:37'),
(46, 10, 'assistant', 'You have **7 unread notifications** in total. Here are your most recent unread alerts:\n\n1. **New Message** (Dec 7, 2026 at 00:38) — *New Message from Priyabrata Bera*: \"ok\"\n2. **New Message** (Dec 7, 2026 at 00:34) — *New Message from Priyabrata Bera*: \"need help\"\n3. **Project Approved** (Dec 4, 2026 at 15:38) — *Siddha Art Creation – Handmade Crafts & Artwork Showcase Website* has been approved and is now live.\n4. **Project Approved** (Dec 4, 2026 at 15:19) — *Siddha Art Creation – Handmade Crafts & Artwork Showcase Website* has been approved and is now live.\n5. **Project Approved** (Dec 4, 2026 at 15:10) — *Siddha Art Creation – Handmade Crafts & Artwork Showcase Website* has been approved and is now live.', NULL, '2026-12-20 20:17:41', '2026-12-20 20:17:41');

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `developer_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `support_status` varchar(20) NOT NULL DEFAULT 'open',
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`id`, `buyer_id`, `developer_id`, `project_id`, `last_message_at`, `support_status`, `priority`, `created_at`, `updated_at`) VALUES
(15, 5, 6, NULL, '2026-12-06 19:08:06', 'open', 'normal', '2026-11-12 12:56:45', '2026-12-06 19:08:06');

-- --------------------------------------------------------

--
-- Table structure for table `developer_earnings`
--

CREATE TABLE `developer_earnings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `developer_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `entry_type` varchar(30) NOT NULL DEFAULT 'sale',
  `gross_amount` decimal(12,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 15.00,
  `commission_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `reference` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `developer_earnings`
--

INSERT INTO `developer_earnings` (`id`, `developer_id`, `order_id`, `order_item_id`, `entry_type`, `gross_amount`, `commission_rate`, `commission_amount`, `net_amount`, `currency`, `reference`, `created_at`, `updated_at`) VALUES
(1, 6, 1, 1, 'sale', 3999.00, 15.00, 599.85, 3399.15, 'INR', 'DM-20261125-0FH04L', '2026-12-09 09:27:43', '2026-12-09 09:27:43'),
(2, 6, 2, 2, 'sale', 2500.00, 15.00, 375.00, 2125.00, 'INR', 'DM-20261222-JHMH3X', '2026-12-22 05:30:26', '2026-12-22 05:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `developer_payout_accounts`
--

CREATE TABLE `developer_payout_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `developer_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(50) NOT NULL DEFAULT 'razorpayx',
  `provider_account_reference` varchar(120) DEFAULT NULL,
  `account_holder_name` varchar(150) NOT NULL,
  `account_type` varchar(40) NOT NULL DEFAULT 'bank_account',
  `masked_account_reference` varchar(100) NOT NULL,
  `encrypted_account_reference` text DEFAULT NULL,
  `ifsc_or_routing` varchar(40) DEFAULT NULL,
  `verification_status` varchar(30) NOT NULL DEFAULT 'verified',
  `is_default` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `developer_payout_accounts`
--

INSERT INTO `developer_payout_accounts` (`id`, `developer_id`, `provider`, `provider_account_reference`, `account_holder_name`, `account_type`, `masked_account_reference`, `encrypted_account_reference`, `ifsc_or_routing`, `verification_status`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 6, 'razorpayx', NULL, 'Priyabrata', 'vpa', '01****', 'eyJpdiI6Im4wYmNESXVFWUl3SGgzYUVIY2JYRVE9PSIsInZhbHVlIjoiM3BFUllyMm1wUDVTdG9USEs4blh2Zz09IiwibWFjIjoiMDE0MzhhMjRhZmNmNDc0N2Q4ZTFjMWI0ZGMwNjI4MWExZWFlMzUwNjliNjZlMGRlNTBmN2RmM2FkNjVlOTE4NSIsInRhZyI6IiJ9', 'faggewgwgwe', 'verified', 1, '2026-12-09 09:39:20', '2026-12-09 09:39:20');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `recipient_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `recipient_id`, `body`, `read_at`, `created_at`, `updated_at`) VALUES
(37, 15, 5, 6, 'Hello', '2026-11-12 12:57:09', '2026-11-12 12:56:45', '2026-11-12 12:57:09'),
(38, 15, 6, 5, 'hbsvbbvb', '2026-11-12 12:57:46', '2026-11-12 12:57:43', '2026-11-12 12:57:46'),
(42, 15, 6, 5, 'hellllo', '2026-11-12 14:32:28', '2026-11-12 14:32:10', '2026-11-12 14:32:28'),
(43, 15, 6, 5, '👇', '2026-11-12 15:24:14', '2026-11-12 15:00:36', '2026-11-12 15:24:14'),
(53, 15, 6, 5, 'hii', '2026-11-12 15:43:56', '2026-11-12 15:24:38', '2026-11-12 15:43:56'),
(54, 15, 6, 5, 'hello bro', '2026-11-12 16:13:11', '2026-11-12 16:07:52', '2026-11-12 16:13:11'),
(55, 15, 6, 5, 'hello', '2026-11-13 12:56:51', '2026-11-13 12:24:46', '2026-11-13 12:56:51'),
(56, 15, 6, 5, 'hii', '2026-12-06 18:55:40', '2026-11-19 14:09:00', '2026-12-06 18:55:40'),
(57, 15, 6, 5, 'hi', '2026-12-06 18:55:40', '2026-12-06 18:52:29', '2026-12-06 18:55:40'),
(58, 15, 5, 6, 'need help', '2026-12-06 19:04:28', '2026-12-06 19:04:11', '2026-12-06 19:04:28'),
(59, 15, 6, 5, 'suree', '2026-12-22 04:50:27', '2026-12-06 19:07:46', '2026-12-22 04:50:27'),
(60, 15, 5, 6, 'ok', NULL, '2026-12-06 19:08:06', '2026-12-06 19:08:06');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(6, '0001_01_01_000000_create_users_table', 1),
(7, '0001_01_01_000001_create_cache_table', 1),
(8, '0001_01_01_000002_create_jobs_table', 1),
(9, '2026_08_11_230852_create_registrations_table', 1),
(10, '2026_08_11_233102_create_admins_table', 1),
(11, '2026_09_22_102118_add_google_id_to_registrations_table', 2),
(12, '2026_09_29_111505_add_country_and_currency_to_registrations_table', 3),
(13, '2026_10_06_112620_create_categories_table', 4),
(14, '2026_10_06_114421_create_categories_table', 5),
(15, '2026_10_07_202745_create_projects_table', 6),
(16, '2026_10_13_203935_create_notifications_table', 7),
(17, '2026_11_07_000001_create_conversations_table', 8),
(18, '2026_11_07_000002_create_messages_table', 8),
(19, '2026_11_13_214357_add_source_zip_and_create_project_analyses_table', 9),
(20, '2026_11_17_143130_create_project_images_table', 10),
(21, '2026_11_17_150825_create_technologies_and_project_technology_tables', 11),
(24, '2026_11_18_202708_add_source_zip_disk_to_projects_table', 12),
(25, '2026_11_18_202723_create_b2_multipart_uploads_table', 12),
(26, '2026_11_21_212851_add_rejection_reason_to_projects_table', 13),
(27, '2026_11_22_185036_add_source_zip_size_bytes_to_projects_table', 14),
(29, '2026_11_24_182858_add_parent_id_to_categories_table', 15),
(34, '2026_11_25_000001_create_orders_table', 16),
(35, '2026_11_25_000002_create_order_items_table', 16),
(36, '2026_11_25_000003_create_payments_table', 16),
(37, '2026_11_25_000004_create_project_downloads_table', 16),
(38, '2026_11_25_000005_create_project_reviews_table', 17),
(39, '2026_12_02_000001_create_project_documentations_table', 18),
(40, '2026_12_02_000002_create_project_documentation_files_table', 18),
(41, '2026_12_02_000003_create_project_documentation_reviews_table', 19),
(42, '2026_12_04_000001_add_preview_type_to_projects_table', 20),
(43, '2026_12_07_000001_create_wishlists_table', 21),
(44, '2026_12_09_000001_create_developer_payout_accounts_table', 22),
(45, '2026_12_09_000002_create_developer_earnings_table', 22),
(46, '2026_12_09_000003_create_withdrawal_requests_table', 22),
(47, '2026_12_09_000004_create_payout_transactions_table', 22),
(48, '2026_12_09_000005_add_encrypted_account_reference_to_developer_payout_accounts_table', 23),
(49, '2026_12_10_000001_create_chat_conversations_table', 24),
(50, '2026_12_10_000002_create_chat_messages_table', 24),
(51, '2026_12_21_000001_add_remember_token_to_admins_table', 25),
(52, '2026_12_21_000002_create_announcements_table', 26),
(53, '2026_12_21_000003_add_support_fields_to_conversations_table', 27);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('0eb10356-52b6-4eab-856f-f530744deaf2', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 39, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Inquiring specifically about Alex CRM Starter.\",\"url\":\"http:\\/\\/localhost\\/messages\\/12\",\"related_id\":12,\"meta\":{\"conversation_id\":12,\"message_id\":31,\"sender_id\":38,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":38,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":12,\"message_id\":31,\"created_at\":\"2026-11-12T18:19:30+05:30\"}', NULL, '2026-11-12 12:49:30', '2026-11-12 12:49:30'),
('1048fb74-af3b-4372-a022-2ae69b571920', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"project_approved\",\"title\":\"Project Approved\",\"message\":\"Congratulations! Your project \\\"Electro Ecommerce\\\" has been approved and is now live on DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/projects\",\"related_id\":10,\"meta\":[],\"project_id\":10,\"project_title\":\"Electro Ecommerce\"}', NULL, '2026-11-24 17:45:57', '2026-11-24 17:45:57'),
('15256b7a-5190-4ae9-95c9-bf72849e5a33', 'App\\Notifications\\CategorySuggestionNotification', 'App\\Models\\Admin', 1, '{\"type\":\"category_suggestion\",\"category_id\":14,\"category_name\":\"E-commerce & Retail\",\"developer_id\":6,\"message\":\"A developer suggested a new category.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/categories\"}', '2026-11-21 14:36:43', '2026-11-17 05:19:02', '2026-11-21 14:36:43'),
('19ed5113-6b72-4728-8bb4-37078daba87a', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"new_message\",\"title\":\"New Message from Priyabrata Bera\",\"message\":\"ok\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/messages\\/15\",\"related_id\":15,\"meta\":{\"conversation_id\":15,\"message_id\":60,\"sender_id\":5,\"sender_name\":\"Priyabrata Bera\"},\"sender_id\":5,\"sender_name\":\"Priyabrata Bera\",\"conversation_id\":15,\"message_id\":60,\"created_at\":\"2026-12-07T00:38:06+05:30\"}', NULL, '2026-12-06 19:08:06', '2026-12-06 19:08:06'),
('254887e8-2ec2-436f-863c-9cbd6dce557b', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_submitted\",\"title\":\"Siddha Art Creation\",\"message\":\"Nexus submitted a new project for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/11\",\"related_id\":11}', '2026-12-07 12:46:09', '2026-12-04 05:19:57', '2026-12-07 12:46:09'),
('285723a2-5656-4680-a1cb-c3afea5a3924', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"project_approved\",\"title\":\"Project Approved\",\"message\":\"Congratulations! Your project \\\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\\\" has been approved and is now live on DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/projects\",\"related_id\":12,\"meta\":[],\"project_id\":12,\"project_title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\"}', NULL, '2026-12-04 10:08:37', '2026-12-04 10:08:37'),
('28a4543b-0e30-4bde-9171-166c61bbaa5a', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 42, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Echo\",\"message\":\"Real-time test message: Buyer to Dev\",\"url\":\"http:\\/\\/localhost\\/messages\\/13\",\"related_id\":13,\"meta\":{\"conversation_id\":13,\"message_id\":32,\"sender_id\":41,\"sender_name\":\"Buyer Echo\"},\"sender_id\":41,\"sender_name\":\"Buyer Echo\",\"conversation_id\":13,\"message_id\":32,\"created_at\":\"2026-11-12T18:19:37+05:30\"}', NULL, '2026-11-12 12:49:37', '2026-11-12 12:49:37'),
('30d15ea4-7738-4a2d-a7be-48105b71030c', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_submitted\",\"title\":\"FasalGuard \\u2014 Intelligent Agriculture & Farm Monitoring Platform\",\"message\":\"Nexus submitted a new project for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/13\",\"related_id\":13}', NULL, '2026-12-22 06:19:20', '2026-12-22 06:19:20'),
('3167c58c-1c56-4f61-94b8-345d5547e9e8', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 15, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Alpha\",\"message\":\"Another message from Buyer A to Dev A\",\"url\":\"http:\\/\\/localhost\\/messages\\/3\",\"related_id\":3,\"meta\":{\"conversation_id\":3,\"message_id\":10,\"sender_id\":14,\"sender_name\":\"Buyer Alpha\"},\"sender_id\":14,\"sender_name\":\"Buyer Alpha\",\"conversation_id\":3,\"message_id\":10,\"created_at\":\"2026-11-09T21:46:28+05:30\"}', NULL, '2026-11-09 16:16:28', '2026-11-09 16:16:28'),
('3760c933-311d-4bb6-9b4f-445fbe1e8eba', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 48, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Inquiring specifically about Alex CRM Starter.\",\"url\":\"http:\\/\\/localhost\\/messages\\/17\",\"related_id\":17,\"meta\":{\"conversation_id\":17,\"message_id\":41,\"sender_id\":47,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":47,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":17,\"message_id\":41,\"created_at\":\"2026-11-12T19:26:34+05:30\"}', NULL, '2026-11-12 13:56:34', '2026-11-12 13:56:34'),
('3e74a9b4-8403-4ef1-9982-9b32eb056e71', 'App\\Notifications\\CategorySuggestionNotification', 'App\\Models\\Admin', 1, '{\"type\":\"category_suggestion\",\"category_id\":13,\"category_name\":\"Flutter\",\"developer_id\":7,\"message\":\"A developer suggested a new category.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/categories\"}', '2026-11-05 06:24:41', '2026-11-05 05:47:30', '2026-11-05 06:24:41'),
('47b02db3-b6f5-4d24-b5cc-f3b3fc7e9d38', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 21, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Alpha\",\"message\":\"Another message from Buyer A to Dev A\",\"url\":\"http:\\/\\/localhost\\/messages\\/5\",\"related_id\":5,\"meta\":{\"conversation_id\":5,\"message_id\":15,\"sender_id\":20,\"sender_name\":\"Buyer Alpha\"},\"sender_id\":20,\"sender_name\":\"Buyer Alpha\",\"conversation_id\":5,\"message_id\":15,\"created_at\":\"2026-11-12T13:04:56+05:30\"}', NULL, '2026-11-12 07:34:56', '2026-11-12 07:34:56'),
('4cd59c9e-a39f-478e-b5db-a0cbf8348581', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"new_message\",\"title\":\"New Message from Priyabrata Bera\",\"message\":\"need help\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/messages\\/15\",\"related_id\":15,\"meta\":{\"conversation_id\":15,\"message_id\":58,\"sender_id\":5,\"sender_name\":\"Priyabrata Bera\"},\"sender_id\":5,\"sender_name\":\"Priyabrata Bera\",\"conversation_id\":15,\"message_id\":58,\"created_at\":\"2026-12-07T00:34:12+05:30\"}', NULL, '2026-12-06 19:04:12', '2026-12-06 19:04:12'),
('521c9cd7-9803-4de7-b70a-4af650428278', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 51, '{\"type\":\"new_message\",\"title\":\"New Message from Audit Buyer\",\"message\":\"Real-time test message without refresh\",\"url\":\"http:\\/\\/localhost\\/messages\\/18\",\"related_id\":18,\"meta\":{\"conversation_id\":18,\"message_id\":46,\"sender_id\":50,\"sender_name\":\"Audit Buyer\"},\"sender_id\":50,\"sender_name\":\"Audit Buyer\",\"conversation_id\":18,\"message_id\":46,\"created_at\":\"2026-11-12T20:48:07+05:30\"}', NULL, '2026-11-12 15:18:07', '2026-11-12 15:18:07'),
('5299b2e1-8e92-4f6e-935a-ac8529a4f74a', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 54, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Inquiring specifically about Alex CRM Starter.\",\"url\":\"http:\\/\\/localhost\\/messages\\/20\",\"related_id\":20,\"meta\":{\"conversation_id\":20,\"message_id\":52,\"sender_id\":53,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":53,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":20,\"message_id\":52,\"created_at\":\"2026-11-12T20:48:25+05:30\"}', NULL, '2026-11-12 15:18:25', '2026-11-12 15:18:25'),
('5361d9e9-2dcd-4f91-9221-c7874c7aa1d4', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 5, '{\"type\":\"new_message\",\"title\":\"New Message from Nexus\",\"message\":\"suree\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/messages\\/15\",\"related_id\":15,\"meta\":{\"conversation_id\":15,\"message_id\":59,\"sender_id\":6,\"sender_name\":\"Nexus\"},\"sender_id\":6,\"sender_name\":\"Nexus\",\"conversation_id\":15,\"message_id\":59,\"created_at\":\"2026-12-07T00:37:46+05:30\"}', NULL, '2026-12-06 19:07:46', '2026-12-06 19:07:46'),
('55eda772-d2c6-4412-91dd-3f2866f542d3', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"new_message\",\"title\":\"New Message from Priyabrata Bera\",\"message\":\"Hello\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/messages\\/15\",\"related_id\":15,\"meta\":{\"conversation_id\":15,\"message_id\":37,\"sender_id\":5,\"sender_name\":\"Priyabrata Bera\"},\"sender_id\":5,\"sender_name\":\"Priyabrata Bera\",\"conversation_id\":15,\"message_id\":37,\"created_at\":\"2026-11-12T18:26:45+05:30\"}', '2026-11-12 12:57:09', '2026-11-12 12:56:45', '2026-11-12 12:57:09'),
('59469ec1-98a6-4a73-a5b5-fd4f1769a669', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 27, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Alpha\",\"message\":\"Another message from Buyer A to Dev A\",\"url\":\"http:\\/\\/localhost\\/messages\\/7\",\"related_id\":7,\"meta\":{\"conversation_id\":7,\"message_id\":20,\"sender_id\":26,\"sender_name\":\"Buyer Alpha\"},\"sender_id\":26,\"sender_name\":\"Buyer Alpha\",\"conversation_id\":7,\"message_id\":20,\"created_at\":\"2026-11-12T17:53:10+05:30\"}', NULL, '2026-11-12 12:23:10', '2026-11-12 12:23:10'),
('66ba28c8-8b96-4575-ab59-15e9df09d7bb', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_updated\",\"title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\",\"message\":\"A developer updated this project and submitted it for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/12\",\"related_id\":12}', '2026-12-07 12:46:09', '2026-12-04 10:08:18', '2026-12-07 12:46:09'),
('67800067-ccd9-45b8-aa6d-cbcced993457', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 54, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Second message from buyer.\",\"url\":\"http:\\/\\/localhost\\/messages\\/19\",\"related_id\":19,\"meta\":{\"conversation_id\":19,\"message_id\":51,\"sender_id\":53,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":53,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":19,\"message_id\":51,\"created_at\":\"2026-11-12T20:48:25+05:30\"}', NULL, '2026-11-12 15:18:25', '2026-11-12 15:18:25'),
('6e211073-7777-4918-8a5d-426904a195f6', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 48, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Second message from buyer.\",\"url\":\"http:\\/\\/localhost\\/messages\\/16\",\"related_id\":16,\"meta\":{\"conversation_id\":16,\"message_id\":40,\"sender_id\":47,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":47,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":16,\"message_id\":40,\"created_at\":\"2026-11-12T19:26:34+05:30\"}', NULL, '2026-11-12 13:56:34', '2026-11-12 13:56:34'),
('6f490950-959e-4392-9e3a-fe26258620d5', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 48, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Hello Alex, I want to discuss custom software development for my company.\",\"url\":\"http:\\/\\/localhost\\/messages\\/16\",\"related_id\":16,\"meta\":{\"conversation_id\":16,\"message_id\":39,\"sender_id\":47,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":47,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":16,\"message_id\":39,\"created_at\":\"2026-11-12T19:26:34+05:30\"}', NULL, '2026-11-12 13:56:34', '2026-11-12 13:56:34'),
('73858b4e-5f4a-4fcd-95ba-1664b81dc864', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 33, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Alpha\",\"message\":\"Another message from Buyer A to Dev A\",\"url\":\"http:\\/\\/localhost\\/messages\\/9\",\"related_id\":9,\"meta\":{\"conversation_id\":9,\"message_id\":25,\"sender_id\":32,\"sender_name\":\"Buyer Alpha\"},\"sender_id\":32,\"sender_name\":\"Buyer Alpha\",\"conversation_id\":9,\"message_id\":25,\"created_at\":\"2026-11-12T18:01:12+05:30\"}', NULL, '2026-11-12 12:31:12', '2026-11-12 12:31:12'),
('73feba4b-519b-4e6f-9fb5-8cc073028f46', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 18, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Echo\",\"message\":\"Real-time test message: Buyer to Dev\",\"url\":\"http:\\/\\/localhost\\/messages\\/4\",\"related_id\":4,\"meta\":{\"conversation_id\":4,\"message_id\":12,\"sender_id\":17,\"sender_name\":\"Buyer Echo\"},\"sender_id\":17,\"sender_name\":\"Buyer Echo\",\"conversation_id\":4,\"message_id\":12,\"created_at\":\"2026-11-12T13:04:40+05:30\"}', NULL, '2026-11-12 07:34:42', '2026-11-12 07:34:42'),
('77121c01-a4d4-45a2-98c9-2b279b68c523', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 36, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Echo\",\"message\":\"Real-time test message: Buyer to Dev\",\"url\":\"http:\\/\\/localhost\\/messages\\/10\",\"related_id\":10,\"meta\":{\"conversation_id\":10,\"message_id\":27,\"sender_id\":35,\"sender_name\":\"Buyer Echo\"},\"sender_id\":35,\"sender_name\":\"Buyer Echo\",\"conversation_id\":10,\"message_id\":27,\"created_at\":\"2026-11-12T18:02:24+05:30\"}', NULL, '2026-11-12 12:32:24', '2026-11-12 12:32:24'),
('807f5fc6-e442-462f-a2c4-ffb8ad802c80', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"project_approved\",\"title\":\"Project Approved\",\"message\":\"Congratulations! Your project \\\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\\\" has been approved and is now live on DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/projects\",\"related_id\":12,\"meta\":[],\"project_id\":12,\"project_title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\"}', NULL, '2026-12-04 09:49:11', '2026-12-04 09:49:11'),
('8714089a-1c4a-4526-8f0f-f23c8ab67e5a', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"category_approved\",\"title\":\"Category Proposal Approved\",\"message\":\"Your category suggestion \'dvkjdfbbdfjlbnd\' has been approved and is now live across DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/categories\\/suggest\",\"related_id\":7,\"meta\":[]}', '2026-10-31 07:20:20', '2026-10-31 07:19:51', '2026-10-31 07:20:20'),
('88ea5cb4-df82-4a46-b830-c59bb88b1c85', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_submitted\",\"title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\",\"message\":\"Nexus submitted a new project for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/12\",\"related_id\":12}', '2026-12-07 12:46:09', '2026-12-04 09:30:52', '2026-12-07 12:46:09'),
('8c6d5327-5372-4844-a286-17f7084eb602', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"project_approved\",\"title\":\"Project Approved\",\"message\":\"Congratulations! Your project \\\"FasalGuard \\u2014 Intelligent Agriculture & Farm Monitoring Platform\\\" has been approved and is now live on DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/projects\",\"related_id\":13,\"meta\":[],\"project_id\":13,\"project_title\":\"FasalGuard \\u2014 Intelligent Agriculture & Farm Monitoring Platform\"}', NULL, '2026-12-22 06:20:49', '2026-12-22 06:20:49'),
('8e80f129-bf41-4e86-8f7e-8d1f9780b85d', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_updated\",\"title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\",\"message\":\"A developer updated this project and submitted it for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/12\",\"related_id\":12}', '2026-12-07 12:46:09', '2026-12-04 10:02:16', '2026-12-07 12:46:09'),
('9ab1c997-ddb8-4833-95f9-49393e1dd10b', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_updated\",\"title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\",\"message\":\"A developer updated this project and submitted it for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/12\",\"related_id\":12}', '2026-12-07 12:46:09', '2026-12-04 09:49:01', '2026-12-07 12:46:09'),
('9b3fc48c-aa24-4a52-84ac-bde30c166353', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 39, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Hello Alex, I want to discuss custom software development for my company.\",\"url\":\"http:\\/\\/localhost\\/messages\\/11\",\"related_id\":11,\"meta\":{\"conversation_id\":11,\"message_id\":29,\"sender_id\":38,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":38,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":11,\"message_id\":29,\"created_at\":\"2026-11-12T18:19:30+05:30\"}', NULL, '2026-11-12 12:49:30', '2026-11-12 12:49:30'),
('a245cdcc-bb25-46c7-962d-fb9e466286ec', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 5, '{\"type\":\"new_message\",\"title\":\"New Message from Nexus\",\"message\":\"hi\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/messages\\/15\",\"related_id\":15,\"meta\":{\"conversation_id\":15,\"message_id\":57,\"sender_id\":6,\"sender_name\":\"Nexus\"},\"sender_id\":6,\"sender_name\":\"Nexus\",\"conversation_id\":15,\"message_id\":57,\"created_at\":\"2026-12-07T00:22:29+05:30\"}', NULL, '2026-12-06 18:52:31', '2026-12-06 18:52:31'),
('a7edf086-f016-4ea1-a070-3f62b3438d79', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 54, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Hello Alex, I want to discuss custom software development for my company.\",\"url\":\"http:\\/\\/localhost\\/messages\\/19\",\"related_id\":19,\"meta\":{\"conversation_id\":19,\"message_id\":50,\"sender_id\":53,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":53,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":19,\"message_id\":50,\"created_at\":\"2026-11-12T20:48:24+05:30\"}', NULL, '2026-11-12 15:18:24', '2026-11-12 15:18:24'),
('a85300b2-37ac-4282-a7e0-fbaa495886d6', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 9, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Alpha\",\"message\":\"Another message from Buyer A to Dev A\",\"url\":\"http:\\/\\/localhost\\/messages\\/1\",\"related_id\":1,\"meta\":{\"conversation_id\":1,\"message_id\":4,\"sender_id\":8,\"sender_name\":\"Buyer Alpha\"},\"sender_id\":8,\"sender_name\":\"Buyer Alpha\",\"conversation_id\":1,\"message_id\":4,\"created_at\":\"2026-11-07T13:33:31+05:30\"}', NULL, '2026-11-07 08:03:31', '2026-11-07 08:03:31'),
('ac2fa6d1-0291-4e5d-bfc5-e2503f4f9582', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 24, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Echo\",\"message\":\"Real-time test message: Buyer to Dev\",\"url\":\"http:\\/\\/localhost\\/messages\\/6\",\"related_id\":6,\"meta\":{\"conversation_id\":6,\"message_id\":17,\"sender_id\":23,\"sender_name\":\"Buyer Echo\"},\"sender_id\":23,\"sender_name\":\"Buyer Echo\",\"conversation_id\":6,\"message_id\":17,\"created_at\":\"2026-11-12T17:52:58+05:30\"}', NULL, '2026-11-12 12:22:58', '2026-11-12 12:22:58'),
('bf0e9a2b-5417-4008-b872-815742657a3d', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 12, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Phase4\",\"message\":\"Broadcasting test message from start()\",\"url\":\"http:\\/\\/localhost\\/messages\\/2\",\"related_id\":2,\"meta\":{\"conversation_id\":2,\"message_id\":7,\"sender_id\":11,\"sender_name\":\"Buyer Phase4\"},\"sender_id\":11,\"sender_name\":\"Buyer Phase4\",\"conversation_id\":2,\"message_id\":7,\"created_at\":\"2026-11-09T21:46:16+05:30\"}', NULL, '2026-11-09 16:16:18', '2026-11-09 16:16:18'),
('c1305576-42a6-46a8-82b8-fe9effaa8aaf', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 7, '{\"type\":\"category_approved\",\"title\":\"Category Suggestion Approved\",\"message\":\"Your suggested category \\\"Flutter\\\" has been approved and is now available on DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/categories\\/suggest\",\"related_id\":13,\"meta\":[],\"category_id\":13,\"category_name\":\"Flutter\"}', NULL, '2026-11-05 05:48:00', '2026-11-05 05:48:00'),
('c24bbc28-b962-4def-a8b0-e151ff30f362', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"category_approved\",\"title\":\"Category Suggestion Approved\",\"message\":\"Your suggested category \\\"E-commerce & Retail\\\" has been approved and is now available on DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/categories\\/suggest\",\"related_id\":14,\"meta\":[],\"category_id\":14,\"category_name\":\"E-commerce & Retail\"}', NULL, '2026-11-17 05:19:41', '2026-11-17 05:19:41'),
('c94b6c53-b848-4473-980b-59ed0be66159', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 39, '{\"type\":\"new_message\",\"title\":\"New Message from Explore Buyer Test\",\"message\":\"Second message from buyer.\",\"url\":\"http:\\/\\/localhost\\/messages\\/11\",\"related_id\":11,\"meta\":{\"conversation_id\":11,\"message_id\":30,\"sender_id\":38,\"sender_name\":\"Explore Buyer Test\"},\"sender_id\":38,\"sender_name\":\"Explore Buyer Test\",\"conversation_id\":11,\"message_id\":30,\"created_at\":\"2026-11-12T18:19:30+05:30\"}', NULL, '2026-11-12 12:49:30', '2026-11-12 12:49:30'),
('d5ff92b2-caa7-4097-9bfa-ef2014103f3b', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 45, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Alpha\",\"message\":\"Another message from Buyer A to Dev A\",\"url\":\"http:\\/\\/localhost\\/messages\\/14\",\"related_id\":14,\"meta\":{\"conversation_id\":14,\"message_id\":48,\"sender_id\":44,\"sender_name\":\"Buyer Alpha\"},\"sender_id\":44,\"sender_name\":\"Buyer Alpha\",\"conversation_id\":14,\"message_id\":48,\"created_at\":\"2026-11-12T20:48:17+05:30\"}', NULL, '2026-11-12 15:18:17', '2026-11-12 15:18:17'),
('dc5263f5-bc42-4c94-8552-b7c238e84552', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_updated\",\"title\":\"Siddha Art Creation\",\"message\":\"A developer updated this project and submitted it for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/11\",\"related_id\":11}', '2026-12-07 12:46:09', '2026-12-04 05:51:14', '2026-12-07 12:46:09'),
('e44a5330-dba1-4478-8846-6baccbb0728b', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 30, '{\"type\":\"new_message\",\"title\":\"New Message from Buyer Echo\",\"message\":\"Real-time test message: Buyer to Dev\",\"url\":\"http:\\/\\/localhost\\/messages\\/8\",\"related_id\":8,\"meta\":{\"conversation_id\":8,\"message_id\":22,\"sender_id\":29,\"sender_name\":\"Buyer Echo\"},\"sender_id\":29,\"sender_name\":\"Buyer Echo\",\"conversation_id\":8,\"message_id\":22,\"created_at\":\"2026-11-12T18:01:03+05:30\"}', NULL, '2026-11-12 12:31:04', '2026-11-12 12:31:04'),
('e75b730f-8d72-4334-8ddd-09649bb5e80f', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 6, '{\"type\":\"project_approved\",\"title\":\"Project Approved\",\"message\":\"Congratulations! Your project \\\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\\\" has been approved and is now live on DevMarket Lite.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/developer\\/projects\",\"related_id\":12,\"meta\":[],\"project_id\":12,\"project_title\":\"Siddha Art Creation \\u2013 Handmade Crafts & Artwork Showcase Website\"}', NULL, '2026-12-04 09:40:08', '2026-12-04 09:40:08'),
('f6e57ace-cb79-4056-b760-450dbd30d15a', 'App\\Notifications\\AdminNotification', 'App\\Models\\Admin', 1, '{\"type\":\"project_updated\",\"title\":\"Siddha Art Creation\",\"message\":\"A developer updated this project and submitted it for review.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/projects\\/11\",\"related_id\":11}', '2026-12-07 12:46:09', '2026-12-04 07:25:53', '2026-12-07 12:46:09'),
('fdc4c6c3-128f-4eac-9486-985b66bb576e', 'App\\Notifications\\DeveloperNotification', 'App\\Models\\Registration', 5, '{\"type\":\"new_message\",\"title\":\"New Message from Nexus\",\"message\":\"hii\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/messages\\/15\",\"related_id\":15,\"meta\":{\"conversation_id\":15,\"message_id\":56,\"sender_id\":6,\"sender_name\":\"Nexus\"},\"sender_id\":6,\"sender_name\":\"Nexus\",\"conversation_id\":15,\"message_id\":56,\"created_at\":\"2026-11-19T19:39:00+05:30\"}', NULL, '2026-11-19 14:09:00', '2026-11-19 14:09:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(40) NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal_amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'INR',
  `status` varchar(24) NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `buyer_id`, `subtotal_amount`, `currency`, `status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 'DM-20261125-0FH04L', 5, 3999.00, 'INR', 'paid', '2026-11-25 15:40:34', '2026-11-25 09:15:53', '2026-11-25 15:40:34'),
(2, 'DM-20261222-JHMH3X', 5, 2500.00, 'INR', 'paid', '2026-12-22 05:30:26', '2026-12-22 05:29:10', '2026-12-22 05:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `developer_id` bigint(20) UNSIGNED NOT NULL,
  `project_title_snapshot` varchar(255) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'INR',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `project_id`, `developer_id`, `project_title_snapshot`, `unit_price`, `currency`, `created_at`, `updated_at`) VALUES
(1, 1, 10, 6, 'Electro Ecommerce', 3999.00, 'INR', '2026-11-25 09:15:53', '2026-11-25 09:15:53'),
(2, 2, 12, 6, 'Siddha Art Creation – Handmade Crafts & Artwork Showcase Website', 2500.00, 'INR', '2026-12-22 05:29:10', '2026-12-22 05:29:10');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('registrations:berapriyabrata1234@gmail.com', '$2y$12$ExmPwbP44SFJb4Vg2hNWXez.yrWWF50hszFiXg2hhk2LoKoj0/6RC', '2026-12-20 20:59:16');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(32) NOT NULL,
  `provider_order_id` varchar(120) NOT NULL,
  `provider_payment_id` varchar(120) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'INR',
  `status` varchar(24) NOT NULL DEFAULT 'initiated',
  `payload_meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload_meta`)),
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `provider`, `provider_order_id`, `provider_payment_id`, `amount`, `currency`, `status`, `payload_meta`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'razorpay', 'order_U4M5u1cIRlnOey', 'pay_U4SdjpTvXN2E5D', 3999.00, 'INR', 'verified', '{\"receipt\":\"DM-20261125-0FH04L\",\"mode\":\"test\"}', '2026-11-25 15:40:34', '2026-11-25 09:16:06', '2026-11-25 15:40:34'),
(2, 2, 'razorpay', 'order_UEyfEN6SYdHPN5', 'pay_UEyfSa5VdW4BX3', 2500.00, 'INR', 'verified', '{\"receipt\":\"DM-20261222-JHMH3X\",\"mode\":\"test\"}', '2026-12-22 05:30:26', '2026-12-22 05:29:57', '2026-12-22 05:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `payout_transactions`
--

CREATE TABLE `payout_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `withdrawal_request_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(50) NOT NULL DEFAULT 'sandbox',
  `provider_payout_id` varchar(120) DEFAULT NULL,
  `idempotency_key` varchar(120) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `status` varchar(30) NOT NULL DEFAULT 'initiated',
  `failure_reason` varchar(255) DEFAULT NULL,
  `provider_reference` varchar(120) DEFAULT NULL,
  `initiated_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payout_transactions`
--

INSERT INTO `payout_transactions` (`id`, `withdrawal_request_id`, `provider`, `provider_payout_id`, `idempotency_key`, `amount`, `currency`, `status`, `failure_reason`, `provider_reference`, `initiated_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'sandbox', 'pout_sbx_TOXZFCxLh6sMWU', 'wdr_1_WDR-20261209-7BWGSA', 2000.00, 'INR', 'completed', NULL, 'SBX-WDR-20261209-7BWGSA', '2026-12-09 09:58:16', '2026-12-09 10:15:31', '2026-12-09 09:58:16', '2026-12-09 10:15:31');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `developer_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'INR',
  `thumbnail` varchar(255) DEFAULT NULL,
  `demo_url` varchar(255) DEFAULT NULL,
  `preview_type` varchar(60) DEFAULT NULL,
  `source_zip` varchar(255) DEFAULT NULL,
  `source_zip_disk` varchar(32) NOT NULL DEFAULT 'local',
  `source_zip_size_bytes` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('pending','approved','rejected','inactive') NOT NULL DEFAULT 'pending',
  `rejection_reason` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `developer_id`, `category_id`, `title`, `slug`, `description`, `price`, `currency`, `thumbnail`, `demo_url`, `preview_type`, `source_zip`, `source_zip_disk`, `source_zip_size_bytes`, `status`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(9, 6, 16, 'Live B2 E2E Verified Project', 'live-b2-e2e-verified-project-1795104059', 'Real project created using live Backblaze B2 multipart uploaded archive.', 199.00, 'INR', NULL, NULL, NULL, 'projects/source-zips/1795104036_LOzN32rLG7YQbnXBZYegngtL_live-e2e-test-project.zip', 'b2', NULL, 'pending', NULL, '2026-11-19 16:00:59', '2026-11-19 16:00:59'),
(10, 6, 16, 'Electro Ecommerce', 'electro-ecommerce', 'Electro is a full-stack electronics e-commerce web application built for browsing and purchasing gadgets like smartphones, laptops, and smartwatches. It features complete user authentication with email OTP verification, interactive shopping tools (cart, wishlist, brand filtering, and checkout), a tech blog section, and an integrated AI support chatbot.', 3999.00, 'INR', '1795534631_6b05af2723e3e.jpeg', 'https://electroecom.infinityfreeapp.com', NULL, 'projects/source-zips/1795534076_F75SUFjqvFz1wxmxA8p6y7Cb_electro.zip', 'b2', 102150311, 'approved', NULL, '2026-11-24 15:37:11', '2026-12-04 05:01:59'),
(12, 6, 19, 'Siddha Art Creation – Handmade Crafts & Artwork Showcase Website', 'siddha-art-creation-handmade-crafts-artwork-showcase-website', 'Siddha Art Creation is a modern, responsive handmade crafts and artwork showcase website designed to present traditional Indian craftsmanship and unique handcrafted products through an elegant digital platform.\r\n\r\nThe platform allows visitors to explore a diverse collection of handmade products, including terracotta decorations, clay idols, handcrafted jewellery, wooden wall hangings, flower stands, artistic home decor, and customized creations.\r\n\r\n**Key Features:**\r\n\r\n- **Product Showcase:** Beautiful product galleries with images, descriptions, pricing, and availability information.\r\n- **Category-Based Browsing:** Organized product categories for easy discovery.\r\n- **Product Details:** Dedicated product pages with multiple images, descriptions, and pricing information.\r\n- **External Marketplace Integration:** Customers can proceed to authorized Flipkart and Meesho partner listings for purchasing products.\r\n- **User Authentication:** Registration, login, email OTP verification, and password recovery.\r\n- **Wishlist:** Registered users can save their favourite products.\r\n- **Custom Art Requests:** Customers can express interest in personalized handmade creations.\r\n- **Customer Reviews:** Rating and feedback functionality.\r\n- **Responsive Design:** Optimized browsing experience across desktop, tablet, and mobile devices.\r\n- **Contact & Support:** Contact information, WhatsApp access, and business location details.\r\n\r\n**Business Model:**\r\n\r\nThis platform primarily works as a product discovery and artwork showcase website. It presents handmade products and redirects interested customers to authorized external marketplaces such as Flipkart and Meesho for purchasing. It does not represent an independent payment-processing or checkout platform.\r\n\r\n**Project Highlights:**\r\n\r\nThe project combines product presentation, category management, customer engagement, authentication, and external marketplace referral functionality to create a digital presence for a handmade craft business.', 2500.00, 'INR', '1796378897_6b129111e4c62.png', 'https://siddhaartcreation.com/', NULL, 'projects/source-zips/1796376239_kZjyRVIHn4Y0R4npmpaHWmvO_art-creation.zip', 'b2', 65461358, 'approved', NULL, '2026-12-04 09:30:49', '2026-12-04 10:18:26'),
(13, 6, 18, 'FasalGuard — Intelligent Agriculture & Farm Monitoring Platform', 'fasalguard-intelligent-agriculture-farm-monitoring-platform', '**FasalGuard AI** is an AI-powered agricultural intelligence platform designed to help farmers monitor crop health, identify potential risks, and make better farming decisions.\r\n\r\nPowered by Google\'s Gemini AI and integrated agricultural data, FasalGuard brings together satellite observations, weather information, crop images, and farm history to provide contextual insights and actionable recommendations.\r\n\r\n## Key Features\r\n\r\n### 1. AI-Powered Farm Intelligence\r\n- Uses Gemini AI to analyze farm-related information.\r\n- Generates crop-health assessments and risk insights.\r\n- Provides recommendations based on available farm data.\r\n- Identifies when additional information is needed.\r\n\r\n### 2. Satellite-Based Crop Monitoring\r\n- Uses satellite observations to monitor vegetation conditions.\r\n- Supports vegetation indicators such as NDVI and NDMI.\r\n- Helps identify possible crop stress and field anomalies.\r\n\r\n### 3. Weather Intelligence\r\n- Provides weather-related insights.\r\n- Combines weather conditions with crop type and growth stage.\r\n- Helps farmers understand potential weather-related risks.\r\n\r\n### 4. Crop Image Analysis\r\n- Allows farmers to upload crop images.\r\n- Uses multimodal AI analysis to examine visual crop evidence.\r\n- Combines image information with other available farm context.\r\n\r\n### 5. Smart Crop Roadmaps\r\n- Organizes crop growth stages and farming activities.\r\n- Tracks inspections, irrigation checks, and upcoming tasks.\r\n- Helps farmers plan activities throughout the growing season.\r\n\r\n### 6. Smart Alerts & Notifications\r\n- Highlights potential crop-health and weather risks.\r\n- Supports inspection reminders and follow-up tasks.\r\n- Helps farmers prioritize important farm activities.\r\n\r\n### 7. Farm Dashboard\r\n- Provides an overview of monitored farms.\r\n- Displays crop stages, active tasks, and potential risks.\r\n- Brings important farm information into one dashboard.\r\n\r\n## Technology Stack\r\n\r\n- Frontend: Next.js, React.js, TypeScript\r\n- Database: PostgreSQL, PostGIS\r\n- AI Integration: Google Gemini API\r\n- Mapping: Leaflet.js, OpenStreetMap\r\n- Weather: Open-Meteo API\r\n- Satellite Data: Sentinel-2 integrations\r\n- Other: REST APIs, geospatial data processing, background monitoring\r\n\r\n## How It Works\r\n\r\nFasalGuard follows an intelligent workflow:\r\n\r\n**Observe → Detect → Investigate → Decide → Act → Verify**\r\n\r\nIt combines different sources of farm information to help farmers understand potential problems and decide what actions may be needed.\r\n\r\n## Project Goal\r\n\r\nThe goal of FasalGuard AI is to make modern agricultural intelligence more accessible, help farmers identify potential crop risks earlier, and support informed farming decisions through AI and data-driven insights.', 1999.00, 'INR', '1797920355_6b2a166376d75.png', 'https://fasalsguard.infinityfreeapp.com/', 'web_demo', 'projects/source-zips/1797920134_9ZUBR7AkrjfE9bGKh2kqalta_fasalsguard.zip', 'b2', NULL, 'approved', NULL, '2026-12-22 06:19:15', '2026-12-22 06:20:49');

-- --------------------------------------------------------

--
-- Table structure for table `project_analyses`
--

CREATE TABLE `project_analyses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','processing','completed','failed') NOT NULL DEFAULT 'pending',
  `detected_technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`detected_technologies`)),
  `error_message` text DEFAULT NULL,
  `scanned_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_analyses`
--

INSERT INTO `project_analyses` (`id`, `project_id`, `status`, `detected_technologies`, `error_message`, `scanned_at`, `created_at`, `updated_at`) VALUES
(1, 9, 'completed', '[{\"name\":\"PHP\",\"category\":\"Language\",\"confidence\":\"medium\",\"version\":null,\"evidence\":\"composer.json\"},{\"name\":\"Laravel\",\"category\":\"Framework\",\"confidence\":\"high\",\"version\":\"12.0\",\"evidence\":\"composer.json (laravel\\/framework: ^12.0)\"},{\"name\":\"Node.js\",\"category\":\"Runtime\",\"confidence\":\"high\",\"version\":null,\"evidence\":\"package.json\"},{\"name\":\"React\",\"category\":\"Framework\",\"confidence\":\"high\",\"version\":\"19.0.0\",\"evidence\":\"package.json (react: ^19.0.0)\"}]', NULL, '2026-11-19 16:01:15', '2026-11-19 16:00:59', '2026-11-19 16:01:15'),
(2, 10, 'completed', '[{\"name\":\"PHP\",\"category\":\"Language\",\"confidence\":\"high\",\"version\":null,\"version_type\":\"unknown\",\"evidence\":\"Found 73 PHP source files in project\",\"evidence_file\":\"source-code\",\"detection_status\":\"detected\",\"canonical_name\":\"PHP\",\"is_matched\":true,\"technology_id\":1,\"is_active\":true,\"catalog_category\":\"Backend\",\"icon\":\"fa-brands fa-php\"},{\"name\":\"MySQL\",\"category\":\"Database\",\"confidence\":\"high\",\"version\":null,\"version_type\":\"unknown\",\"evidence\":\"electro\\/connection.php (direct MySQL connection call)\",\"evidence_file\":\"electro\\/connection.php\",\"detection_status\":\"detected\",\"canonical_name\":\"MySQL\",\"is_matched\":true,\"technology_id\":16,\"is_active\":true,\"catalog_category\":\"Database\",\"icon\":\"fa-solid fa-database\"}]', NULL, '2026-11-24 16:33:06', '2026-11-24 15:37:11', '2026-11-24 16:33:06'),
(4, 12, 'completed', '[{\"name\":\"PHP\",\"category\":\"Language\",\"confidence\":\"high\",\"version\":null,\"version_type\":\"unknown\",\"evidence\":\"Found 34 PHP source files in project\",\"evidence_file\":\"source-code\",\"detection_status\":\"detected\",\"canonical_name\":\"PHP\",\"is_matched\":true,\"technology_id\":1,\"is_active\":true,\"catalog_category\":\"Backend\",\"icon\":\"fa-brands fa-php\"},{\"name\":\"MySQL\",\"category\":\"Database\",\"confidence\":\"high\",\"version\":null,\"version_type\":\"unknown\",\"evidence\":\"Art_creation\\/includes\\/connection.php (direct MySQL connection call)\",\"evidence_file\":\"Art_creation\\/includes\\/connection.php\",\"detection_status\":\"detected\",\"canonical_name\":\"MySQL\",\"is_matched\":true,\"technology_id\":16,\"is_active\":true,\"catalog_category\":\"Database\",\"icon\":\"fa-solid fa-database\"}]', NULL, '2026-12-04 09:31:18', '2026-12-04 09:30:49', '2026-12-04 09:31:18'),
(5, 13, 'completed', '[{\"name\":\"PHP\",\"category\":\"Language\",\"confidence\":\"high\",\"version\":null,\"version_type\":\"unknown\",\"evidence\":\"Found 65 PHP source files in project\",\"evidence_file\":\"source-code\",\"detection_status\":\"detected\",\"canonical_name\":\"PHP\",\"is_matched\":true,\"technology_id\":1,\"is_active\":true,\"catalog_category\":\"Backend\",\"icon\":\"fa-brands fa-php\"},{\"name\":\"Python\",\"category\":\"Language\",\"confidence\":\"medium\",\"version\":null,\"version_type\":\"unknown\",\"evidence\":\"fasalsguard\\/ai_service\\/requirements.txt\",\"evidence_file\":\"fasalsguard\\/ai_service\\/requirements.txt\",\"detection_status\":\"detected\",\"canonical_name\":\"Python\",\"is_matched\":true,\"technology_id\":3,\"is_active\":true,\"catalog_category\":\"Backend\",\"icon\":\"fa-brands fa-python\"},{\"name\":\"Flask\",\"category\":\"Framework\",\"confidence\":\"high\",\"version\":\"2.3.0\",\"version_type\":\"requirement\",\"evidence\":\"fasalsguard\\/ai_service\\/requirements.txt (flask>=2.3.0)\",\"evidence_file\":\"fasalsguard\\/ai_service\\/requirements.txt\",\"detection_status\":\"detected\",\"canonical_name\":\"Flask\",\"is_matched\":false,\"technology_id\":null,\"is_active\":false,\"catalog_category\":\"Framework\",\"icon\":null},{\"name\":\"MySQL\",\"category\":\"Database\",\"confidence\":\"high\",\"version\":null,\"version_type\":\"unknown\",\"evidence\":\"fasalsguard\\/config\\/database.php (direct MySQL connection call)\",\"evidence_file\":\"fasalsguard\\/config\\/database.php\",\"detection_status\":\"detected\",\"canonical_name\":\"MySQL\",\"is_matched\":true,\"technology_id\":16,\"is_active\":true,\"catalog_category\":\"Database\",\"icon\":\"fa-solid fa-database\"}]', NULL, '2026-12-22 06:19:38', '2026-12-22 06:19:15', '2026-12-22 06:19:38');

-- --------------------------------------------------------

--
-- Table structure for table `project_documentations`
--

CREATE TABLE `project_documentations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `installation_guide` longtext DEFAULT NULL,
  `technical_requirements` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technical_requirements`)),
  `user_guide` longtext DEFAULT NULL,
  `setup_video_url` varchar(500) DEFAULT NULL,
  `known_issues` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_documentations`
--

INSERT INTO `project_documentations` (`id`, `project_id`, `installation_guide`, `technical_requirements`, `user_guide`, `setup_video_url`, `known_issues`, `created_at`, `updated_at`) VALUES
(1, 12, NULL, '{\"project_type\":\"web_application\"}', NULL, NULL, NULL, '2026-12-04 09:30:49', '2026-12-04 09:30:49'),
(2, 13, NULL, '{\"project_type\":\"web_application\"}', NULL, NULL, NULL, '2026-12-22 06:19:15', '2026-12-22 06:19:15');

-- --------------------------------------------------------

--
-- Table structure for table `project_documentation_files`
--

CREATE TABLE `project_documentation_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `file_type` varchar(24) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_documentation_files`
--

INSERT INTO `project_documentation_files` (`id`, `project_id`, `file_type`, `original_name`, `file_path`, `mime_type`, `file_size`, `created_at`, `updated_at`) VALUES
(1, 12, 'readme', 'README.md', 'project-documentation/12/readme_1796376649_SjISf0uCeK1Z3g1Z.md', 'text/plain', 8076, '2026-12-04 09:30:49', '2026-12-04 09:30:49');

-- --------------------------------------------------------

--
-- Table structure for table `project_documentation_reviews`
--

CREATE TABLE `project_documentation_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `checklist` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`checklist`)),
  `feedback` text DEFAULT NULL,
  `review_status` varchar(32) NOT NULL DEFAULT 'pending_review',
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_downloads`
--

CREATE TABLE `project_downloads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_downloads`
--

INSERT INTO `project_downloads` (`id`, `order_id`, `order_item_id`, `buyer_id`, `project_id`, `ip_address`, `user_agent`, `downloaded_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 15:40:56', '2026-11-25 15:40:56', '2026-11-25 15:40:56'),
(2, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 15:41:00', '2026-11-25 15:41:00', '2026-11-25 15:41:00'),
(3, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:18:57', '2026-12-14 15:18:57', '2026-12-14 15:18:57'),
(4, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:25:42', '2026-12-14 15:25:42', '2026-12-14 15:25:42'),
(5, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:36:11', '2026-12-14 15:36:11', '2026-12-14 15:36:11'),
(6, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:51:40', '2026-12-14 15:51:40', '2026-12-14 15:51:40'),
(7, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:51:59', '2026-12-14 15:51:59', '2026-12-14 15:51:59'),
(8, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:52:11', '2026-12-14 15:52:11', '2026-12-14 15:52:11'),
(9, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:52:23', '2026-12-14 15:52:23', '2026-12-14 15:52:23'),
(10, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:52:34', '2026-12-14 15:52:34', '2026-12-14 15:52:34'),
(11, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:52:36', '2026-12-14 15:52:36', '2026-12-14 15:52:36'),
(12, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:52:40', '2026-12-14 15:52:40', '2026-12-14 15:52:40'),
(13, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:52:44', '2026-12-14 15:52:44', '2026-12-14 15:52:44'),
(14, 1, 1, 5, 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-14 15:52:55', '2026-12-14 15:52:55', '2026-12-14 15:52:55'),
(15, 2, 2, 5, 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-22 05:31:05', '2026-12-22 05:31:05', '2026-12-22 05:31:05');

-- --------------------------------------------------------

--
-- Table structure for table `project_images`
--

CREATE TABLE `project_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_images`
--

INSERT INTO `project_images` (`id`, `project_id`, `image_path`, `is_primary`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 10, '1795534631_6b05af2723e3e.jpeg', 1, 0, '2026-11-24 15:37:11', '2026-11-24 16:10:30'),
(2, 10, '1795534631_6b05af27244e6.png', 0, 1, '2026-11-24 15:37:11', '2026-11-24 16:10:30'),
(3, 10, '1795534631_6b05af2724968.png', 0, 2, '2026-11-24 15:37:11', '2026-11-24 16:10:30'),
(4, 10, '1795534631_6b05af2724dcb.png', 0, 3, '2026-11-24 15:37:11', '2026-11-24 16:10:30'),
(5, 12, '1796378897_6b129111e4c62.png', 1, 1, '2026-12-04 10:08:17', '2026-12-04 10:08:18'),
(6, 12, '1796378897_6b129111e5565.png', 0, 2, '2026-12-04 10:08:17', '2026-12-04 10:08:17'),
(7, 12, '1796378897_6b129111e5afd.png', 0, 3, '2026-12-04 10:08:17', '2026-12-04 10:08:17'),
(8, 12, '1796378897_6b129111e5ffd.png', 0, 4, '2026-12-04 10:08:17', '2026-12-04 10:08:17'),
(9, 12, '1796378897_6b129111f06ac.png', 0, 5, '2026-12-04 10:08:17', '2026-12-04 10:08:17'),
(10, 13, '1797920355_6b2a166376d75.png', 1, 0, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(11, 13, '1797920355_6b2a166378431.png', 0, 1, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(12, 13, '1797920355_6b2a166378d7b.png', 0, 2, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(13, 13, '1797920355_6b2a166379775.png', 0, 3, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(14, 13, '1797920355_6b2a166379eb6.png', 0, 4, '2026-12-22 06:19:15', '2026-12-22 06:19:15');

-- --------------------------------------------------------

--
-- Table structure for table `project_reviews`
--

CREATE TABLE `project_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `is_hidden` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_reviews`
--

INSERT INTO `project_reviews` (`id`, `project_id`, `buyer_id`, `order_id`, `rating`, `comment`, `is_hidden`, `created_at`, `updated_at`) VALUES
(1, 10, 5, 1, 4, 'This is a good electronice project i purchased where all quality features included .  This buy is worthful', 0, '2026-12-20 15:46:41', '2026-12-20 15:46:41');

-- --------------------------------------------------------

--
-- Table structure for table `project_technology`
--

CREATE TABLE `project_technology` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `technology_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_technology`
--

INSERT INTO `project_technology` (`id`, `project_id`, `technology_id`, `created_at`, `updated_at`) VALUES
(4, 12, 14, '2026-12-04 09:30:49', '2026-12-04 09:30:49'),
(5, 12, 13, '2026-12-04 09:30:49', '2026-12-04 09:30:49'),
(6, 12, 12, '2026-12-04 09:30:49', '2026-12-04 09:30:49'),
(7, 12, 16, '2026-12-04 09:30:49', '2026-12-04 09:30:49'),
(8, 12, 1, '2026-12-04 09:30:49', '2026-12-04 09:30:49'),
(9, 13, 14, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(10, 13, 13, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(11, 13, 12, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(12, 13, 16, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(13, 13, 1, '2026-12-22 06:19:15', '2026-12-22 06:19:15'),
(14, 13, 3, '2026-12-22 06:19:15', '2026-12-22 06:19:15');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `phone` bigint(20) NOT NULL,
  `password` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `country_code` varchar(10) DEFAULT NULL,
  `currency_code` varchar(10) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `role`, `name`, `email`, `google_id`, `phone`, `password`, `image`, `status`, `country_code`, `currency_code`, `email_verified_at`, `created_at`, `updated_at`) VALUES
(5, 'buyer', 'Priyabrata Bera', 'priyabratabera67@gmail.com', '102880636668897561778', 9064354375, '$2y$12$tHd3sre5zN1ZAMJcpynHNuAtDYyoxmfQNuAnyD4BhYUxEll/OYZDS', 'users_6ac4955d39266.png', 1, 'IN', 'INR', '2026-09-23 07:23:16', '2026-09-23 07:23:16', '2026-12-20 21:13:22'),
(6, 'developer', 'Nexus', 'berapriyabrata1234@gmail.com', NULL, 9064354375, '$2y$12$wg1T8/3YqP4r7bLFj2/i0uuZZ7ffMHHKVUfXAcyLCzIepnKvDiGKK', 'users_6ac2503b2fce5.jpg', 1, 'IN', 'INR', '2026-09-27 09:47:22', '2026-09-27 09:47:22', '2026-11-04 10:43:11'),
(7, 'developer', 'Santu Sau', 'santusau2006@gmail.com', NULL, 1234567891, '$2y$12$p.LUhUx.HNMjqEJSdhI0NeqgHIaXl7u2SJU2Lv9Sj01HuVUCtdXlu', NULL, 1, 'IN', 'INR', '2026-10-31 07:27:21', '2026-10-31 07:27:21', '2026-10-31 07:30:04'),
(56, 'buyer', 'Test Buyer', 'testbuyer@gmail.com', NULL, 0, '$2y$12$OCIh9G7sEmcBBLEB.jM3vO3FE5VDIZ9Iiinku9y65JRItXlTT9eM2', NULL, 1, NULL, NULL, NULL, NULL, '2026-12-22 06:29:04'),
(58, 'developer', 'Test Developer', 'testdev@gmail.com', NULL, 2222222222, '$2y$12$iU3Et/0VKG25cDDDKj4NEeqgvqXTcdSf.Gifw6BR1Kv8ouoNVC/Uq', NULL, 1, NULL, NULL, NULL, NULL, '2026-12-22 06:31:25');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `technologies`
--

CREATE TABLE `technologies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `technologies`
--

INSERT INTO `technologies` (`id`, `name`, `slug`, `icon`, `category`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'PHP', 'php', 'fa-brands fa-php', 'Backend', 'Server-side scripting language designed for web development.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(2, 'Laravel', 'laravel', 'fa-brands fa-laravel', 'Framework', 'The PHP Framework for Web Artisans.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(3, 'Python', 'python', 'fa-brands fa-python', 'Backend', 'Versatile programming language for web apps, automation, and AI.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(4, 'Django', 'django', 'fa-solid fa-code', 'Framework', 'High-level Python web framework that encourages rapid development.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(5, 'Node.js', 'nodejs', 'fa-brands fa-node-js', 'Backend', 'JavaScript runtime built on Chrome\'s V8 JavaScript engine.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(6, 'Java', 'java', 'fa-brands fa-java', 'Backend', 'Class-based, object-oriented enterprise programming language.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(7, 'Go', 'go', 'fa-brands fa-golang', 'Backend', 'Open source programming language designed by Google for scalable software.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(8, 'JavaScript', 'javascript', 'fa-brands fa-js', 'Frontend', 'Lightweight, interpreted programming language for dynamic web pages.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(9, 'TypeScript', 'typescript', 'fa-solid fa-code', 'Frontend', 'Typed superset of JavaScript that compiles to plain JavaScript.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(10, 'React', 'react', 'fa-brands fa-react', 'Frontend', 'The library for web and native user interfaces.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(11, 'Vue.js', 'vuejs', 'fa-brands fa-vuejs', 'Frontend', 'The Progressive JavaScript Framework.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(12, 'HTML5', 'html5', 'fa-brands fa-html5', 'Frontend', 'Standard markup language for web documents.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(13, 'CSS3', 'css3', 'fa-brands fa-css3-alt', 'Frontend', 'Style sheet language used for describing the presentation of documents.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(14, 'Bootstrap', 'bootstrap', 'fa-brands fa-bootstrap', 'Frontend', 'Powerful, extensible, and feature-packed frontend toolkit.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(15, 'Tailwind CSS', 'tailwind-css', 'fa-solid fa-wind', 'Frontend', 'A utility-first CSS framework for rapid UI development.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(16, 'MySQL', 'mysql', 'fa-solid fa-database', 'Database', 'The world\'s most popular open-source relational database system.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(17, 'PostgreSQL', 'postgresql', 'fa-solid fa-database', 'Database', 'Powerful, open-source object-relational database system.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(18, 'MongoDB', 'mongodb', 'fa-solid fa-leaf', 'Database', 'Document-based distributed database designed for modern applications.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(19, 'SQLite', 'sqlite', 'fa-solid fa-database', 'Database', 'C-language library that implements a small, fast SQL database engine.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(20, 'Redis', 'redis', 'fa-solid fa-server', 'Database', 'In-memory data structure store used as a database, cache, and broker.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(21, 'Flutter', 'flutter', 'fa-solid fa-mobile-screen', 'Mobile', 'Google framework for building multi-platform applications from a single codebase.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(22, 'Git', 'git', 'fa-brands fa-git-alt', 'Tool', 'Distributed version control system to track changes in source code.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20'),
(23, 'Docker', 'docker', 'fa-brands fa-docker', 'Tool', 'Set of platform-as-a-service products using OS-level virtualization.', 'active', '2026-11-17 09:39:20', '2026-11-17 09:39:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdrawal_requests`
--

CREATE TABLE `withdrawal_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `withdrawal_number` varchar(40) NOT NULL,
  `developer_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `payout_account_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `available_balance_snapshot` decimal(12,2) NOT NULL DEFAULT 0.00,
  `requested_at` timestamp NULL DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `withdrawal_requests`
--

INSERT INTO `withdrawal_requests` (`id`, `withdrawal_number`, `developer_id`, `amount`, `currency`, `status`, `payout_account_id`, `admin_id`, `admin_note`, `rejection_reason`, `available_balance_snapshot`, `requested_at`, `reviewed_at`, `processed_at`, `created_at`, `updated_at`) VALUES
(1, 'WDR-20261209-7BWGSA', 6, 2000.00, 'INR', 'completed', 1, 1, NULL, NULL, 3399.15, '2026-12-09 09:39:31', '2026-12-09 09:58:11', '2026-12-09 09:58:16', '2026-12-09 09:39:31', '2026-12-09 10:15:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcements_target_user_id_index` (`target_user_id`),
  ADD KEY `announcements_starts_at_index` (`starts_at`),
  ADD KEY `announcements_expires_at_index` (`expires_at`),
  ADD KEY `announcements_status_index` (`status`),
  ADD KEY `announcements_created_by_index` (`created_by`);

--
-- Indexes for table `b2_multipart_uploads`
--
ALTER TABLE `b2_multipart_uploads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `b2_multipart_uploads_object_key_unique` (`object_key`),
  ADD KEY `b2_multipart_uploads_developer_id_foreign` (`developer_id`),
  ADD KEY `b2_multipart_uploads_project_id_foreign` (`project_id`),
  ADD KEY `b2_multipart_uploads_upload_id_index` (`upload_id`),
  ADD KEY `b2_multipart_uploads_status_index` (`status`),
  ADD KEY `b2_multipart_uploads_consumed_at_index` (`consumed_at`),
  ADD KEY `b2_multipart_uploads_expires_at_index` (`expires_at`);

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
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_index` (`parent_id`);

--
-- Indexes for table `chat_conversations`
--
ALTER TABLE `chat_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chat_conversations_user_id_user_guard_index` (`user_id`,`user_guard`),
  ADD KEY `chat_conversations_guest_session_id_index` (`guest_session_id`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chat_messages_chat_conversation_id_id_index` (`chat_conversation_id`,`id`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversations_project_id_foreign` (`project_id`),
  ADD KEY `conversations_buyer_id_developer_id_index` (`buyer_id`,`developer_id`),
  ADD KEY `conversations_developer_id_index` (`developer_id`),
  ADD KEY `conversations_last_message_at_index` (`last_message_at`),
  ADD KEY `conversations_support_status_index` (`support_status`),
  ADD KEY `conversations_priority_index` (`priority`);

--
-- Indexes for table `developer_earnings`
--
ALTER TABLE `developer_earnings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dev_earnings_item_type_unique` (`order_item_id`,`entry_type`),
  ADD KEY `developer_earnings_order_id_foreign` (`order_id`),
  ADD KEY `dev_earnings_lookup_idx` (`developer_id`,`currency`,`entry_type`);

--
-- Indexes for table `developer_payout_accounts`
--
ALTER TABLE `developer_payout_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dpa_dev_status_idx` (`developer_id`,`verification_status`);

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
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_sender_id_foreign` (`sender_id`),
  ADD KEY `messages_conversation_id_created_at_index` (`conversation_id`,`created_at`),
  ADD KEY `messages_recipient_id_read_at_index` (`recipient_id`,`read_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_buyer_id_status_index` (`buyer_id`,`status`),
  ADD KEY `orders_status_index` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_items_order_id_project_id_unique` (`order_id`,`project_id`),
  ADD KEY `order_items_project_id_index` (`project_id`),
  ADD KEY `order_items_developer_id_index` (`developer_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_provider_provider_order_id_unique` (`provider`,`provider_order_id`),
  ADD UNIQUE KEY `payments_provider_provider_payment_id_unique` (`provider`,`provider_payment_id`),
  ADD KEY `payments_order_id_index` (`order_id`),
  ADD KEY `payments_status_index` (`status`);

--
-- Indexes for table `payout_transactions`
--
ALTER TABLE `payout_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payout_transactions_idempotency_key_unique` (`idempotency_key`),
  ADD UNIQUE KEY `payout_transactions_provider_payout_id_unique` (`provider_payout_id`),
  ADD KEY `pt_wr_status_idx` (`withdrawal_request_id`,`status`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `projects_slug_unique` (`slug`);

--
-- Indexes for table `project_analyses`
--
ALTER TABLE `project_analyses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_analyses_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_documentations`
--
ALTER TABLE `project_documentations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_documentations_project_id_unique` (`project_id`);

--
-- Indexes for table `project_documentation_files`
--
ALTER TABLE `project_documentation_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_documentation_files_project_id_file_type_index` (`project_id`,`file_type`);

--
-- Indexes for table `project_documentation_reviews`
--
ALTER TABLE `project_documentation_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_documentation_reviews_project_id_unique` (`project_id`),
  ADD KEY `project_documentation_reviews_admin_id_foreign` (`admin_id`),
  ADD KEY `project_documentation_reviews_review_status_index` (`review_status`);

--
-- Indexes for table `project_downloads`
--
ALTER TABLE `project_downloads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_downloads_order_item_id_foreign` (`order_item_id`),
  ADD KEY `project_downloads_project_id_foreign` (`project_id`),
  ADD KEY `project_downloads_buyer_id_project_id_index` (`buyer_id`,`project_id`),
  ADD KEY `project_downloads_order_id_index` (`order_id`);

--
-- Indexes for table `project_images`
--
ALTER TABLE `project_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_images_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_reviews`
--
ALTER TABLE `project_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_reviews_project_id_buyer_id_unique` (`project_id`,`buyer_id`),
  ADD KEY `project_reviews_project_id_is_hidden_index` (`project_id`,`is_hidden`),
  ADD KEY `project_reviews_buyer_id_index` (`buyer_id`),
  ADD KEY `project_reviews_order_id_index` (`order_id`);

--
-- Indexes for table `project_technology`
--
ALTER TABLE `project_technology`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proj_tech_unique` (`project_id`,`technology_id`),
  ADD KEY `project_technology_technology_id_foreign` (`technology_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registrations_email_unique` (`email`),
  ADD UNIQUE KEY `registrations_google_id_unique` (`google_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `technologies`
--
ALTER TABLE `technologies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `technologies_name_unique` (`name`),
  ADD UNIQUE KEY `technologies_slug_unique` (`slug`),
  ADD KEY `technologies_status_index` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlists_buyer_project_unique` (`buyer_id`,`project_id`),
  ADD KEY `wishlists_project_id_foreign` (`project_id`),
  ADD KEY `wishlists_buyer_id_index` (`buyer_id`);

--
-- Indexes for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `withdrawal_requests_withdrawal_number_unique` (`withdrawal_number`),
  ADD KEY `withdrawal_requests_payout_account_id_foreign` (`payout_account_id`),
  ADD KEY `withdrawal_requests_admin_id_foreign` (`admin_id`),
  ADD KEY `wr_dev_status_idx` (`developer_id`,`status`),
  ADD KEY `wr_status_created_idx` (`status`,`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `b2_multipart_uploads`
--
ALTER TABLE `b2_multipart_uploads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `chat_conversations`
--
ALTER TABLE `chat_conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `developer_earnings`
--
ALTER TABLE `developer_earnings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `developer_payout_accounts`
--
ALTER TABLE `developer_payout_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payout_transactions`
--
ALTER TABLE `payout_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `project_analyses`
--
ALTER TABLE `project_analyses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `project_documentations`
--
ALTER TABLE `project_documentations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `project_documentation_files`
--
ALTER TABLE `project_documentation_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_documentation_reviews`
--
ALTER TABLE `project_documentation_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_downloads`
--
ALTER TABLE `project_downloads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `project_images`
--
ALTER TABLE `project_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `project_reviews`
--
ALTER TABLE `project_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_technology`
--
ALTER TABLE `project_technology`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `technologies`
--
ALTER TABLE `technologies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `b2_multipart_uploads`
--
ALTER TABLE `b2_multipart_uploads`
  ADD CONSTRAINT `b2_multipart_uploads_developer_id_foreign` FOREIGN KEY (`developer_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `b2_multipart_uploads_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_chat_conversation_id_foreign` FOREIGN KEY (`chat_conversation_id`) REFERENCES `chat_conversations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_developer_id_foreign` FOREIGN KEY (`developer_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `developer_earnings`
--
ALTER TABLE `developer_earnings`
  ADD CONSTRAINT `developer_earnings_developer_id_foreign` FOREIGN KEY (`developer_id`) REFERENCES `registrations` (`id`),
  ADD CONSTRAINT `developer_earnings_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `developer_earnings_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`);

--
-- Constraints for table `developer_payout_accounts`
--
ALTER TABLE `developer_payout_accounts`
  ADD CONSTRAINT `developer_payout_accounts_developer_id_foreign` FOREIGN KEY (`developer_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `registrations` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_developer_id_foreign` FOREIGN KEY (`developer_id`) REFERENCES `registrations` (`id`),
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payout_transactions`
--
ALTER TABLE `payout_transactions`
  ADD CONSTRAINT `payout_transactions_withdrawal_request_id_foreign` FOREIGN KEY (`withdrawal_request_id`) REFERENCES `withdrawal_requests` (`id`);

--
-- Constraints for table `project_analyses`
--
ALTER TABLE `project_analyses`
  ADD CONSTRAINT `project_analyses_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_documentations`
--
ALTER TABLE `project_documentations`
  ADD CONSTRAINT `project_documentations_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_documentation_files`
--
ALTER TABLE `project_documentation_files`
  ADD CONSTRAINT `project_documentation_files_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_documentation_reviews`
--
ALTER TABLE `project_documentation_reviews`
  ADD CONSTRAINT `project_documentation_reviews_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `project_documentation_reviews_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_downloads`
--
ALTER TABLE `project_downloads`
  ADD CONSTRAINT `project_downloads_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `registrations` (`id`),
  ADD CONSTRAINT `project_downloads_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_downloads_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_downloads_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

--
-- Constraints for table `project_images`
--
ALTER TABLE `project_images`
  ADD CONSTRAINT `project_images_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_reviews`
--
ALTER TABLE `project_reviews`
  ADD CONSTRAINT `project_reviews_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_reviews_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_technology`
--
ALTER TABLE `project_technology`
  ADD CONSTRAINT `project_technology_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_technology_technology_id_foreign` FOREIGN KEY (`technology_id`) REFERENCES `technologies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  ADD CONSTRAINT `withdrawal_requests_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `withdrawal_requests_developer_id_foreign` FOREIGN KEY (`developer_id`) REFERENCES `registrations` (`id`),
  ADD CONSTRAINT `withdrawal_requests_payout_account_id_foreign` FOREIGN KEY (`payout_account_id`) REFERENCES `developer_payout_accounts` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
