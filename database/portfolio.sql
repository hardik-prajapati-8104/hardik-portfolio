-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 26, 2026 at 08:53 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `activity_logs_created_at_index` (`created_at`),
  KEY `activity_logs_action_index` (`action`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `activity_logs`
--

TRUNCATE TABLE `activity_logs`;
--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `subject_type`, `subject_id`, `properties`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 'login', 'Super Admin signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-08 23:57:18', '2026-12-08 23:57:18'),
(2, 1, 'login', 'Super Admin signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 05:58:15', '2026-12-09 05:58:15'),
(3, 1, 'updated.menu', 'Menu \"System\" disabled', 'App\\Models\\Menu', 11, NULL, '127.0.0.1', '2026-12-09 06:12:09', '2026-12-09 06:12:09'),
(4, 1, 'deleted.menu', 'Deleted menu \"System\"', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 06:12:14', '2026-12-09 06:12:14'),
(5, 1, 'created.menu', 'Created menu \"Setting\"', 'App\\Models\\Menu', 16, NULL, '127.0.0.1', '2026-12-09 06:12:46', '2026-12-09 06:12:46'),
(6, 1, 'updated.menu', 'Updated menu \"Menu Management\"', 'App\\Models\\Menu', 12, NULL, '127.0.0.1', '2026-12-09 06:12:53', '2026-12-09 06:12:53'),
(7, 1, 'updated.menu', 'Updated menu \"Notifications\"', 'App\\Models\\Menu', 13, NULL, '127.0.0.1', '2026-12-09 06:13:06', '2026-12-09 06:13:06'),
(8, 1, 'updated.menu', 'Updated menu \"Activity Logs\"', 'App\\Models\\Menu', 14, NULL, '127.0.0.1', '2026-12-09 06:13:15', '2026-12-09 06:13:15'),
(9, 1, 'updated.menu', 'Updated menu \"My Profile\"', 'App\\Models\\Menu', 15, NULL, '127.0.0.1', '2026-12-09 06:13:23', '2026-12-09 06:13:23'),
(10, 1, 'updated.menu', 'Menu \"Management\" disabled', 'App\\Models\\Menu', 3, NULL, '127.0.0.1', '2026-12-09 06:13:40', '2026-12-09 06:13:40'),
(11, 1, 'deleted.menu', 'Deleted menu \"Management\"', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 06:13:44', '2026-12-09 06:13:44'),
(12, 1, 'created.menu', 'Created menu \"Contact\"', 'App\\Models\\Menu', 17, NULL, '127.0.0.1', '2026-12-09 06:14:38', '2026-12-09 06:14:38'),
(13, 1, 'updated.menu', 'Updated menu \"Contact Enquiries\"', 'App\\Models\\Menu', 4, NULL, '127.0.0.1', '2026-12-09 06:14:50', '2026-12-09 06:14:50'),
(14, 1, 'updated.menu', 'Updated menu \"Contact Details\"', 'App\\Models\\Menu', 5, NULL, '127.0.0.1', '2026-12-09 06:15:00', '2026-12-09 06:15:00'),
(15, 1, 'deleted.menu', 'Deleted menu \"Access Control\"', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 06:15:21', '2026-12-09 06:15:21'),
(16, 1, 'updated.profile', 'Updated profile information', 'App\\Models\\User', 1, NULL, '127.0.0.1', '2026-12-09 06:17:15', '2026-12-09 06:17:15'),
(17, 1, 'updated.profile', 'Updated profile information', 'App\\Models\\User', 1, NULL, '127.0.0.1', '2026-12-09 06:17:20', '2026-12-09 06:17:20'),
(18, 1, 'password', 'Changed account password', 'App\\Models\\User', 1, NULL, '127.0.0.1', '2026-12-09 06:17:55', '2026-12-09 06:17:55'),
(19, 1, 'updated.contact-details', 'Updated website contact details', 'App\\Models\\ContactDetail', 1, NULL, '127.0.0.1', '2026-12-09 06:21:05', '2026-12-09 06:21:05'),
(20, 1, 'updated.contact-details', 'Updated website contact details', 'App\\Models\\ContactDetail', 1, NULL, '127.0.0.1', '2026-12-09 06:21:36', '2026-12-09 06:21:36'),
(21, 1, 'updated.menu', 'Menu \"Menu\" disabled', 'App\\Models\\Menu', 1, NULL, '127.0.0.1', '2026-12-09 06:33:42', '2026-12-09 06:33:42'),
(22, 1, 'deleted.menu', 'Deleted menu \"Menu\"', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 06:33:45', '2026-12-09 06:33:45'),
(23, 1, 'updated.menu', 'Updated menu \"Contact\"', 'App\\Models\\Menu', 17, NULL, '127.0.0.1', '2026-12-09 06:33:55', '2026-12-09 06:33:55'),
(24, 1, 'updated.menu', 'Updated menu \"Dashboard\"', 'App\\Models\\Menu', 2, NULL, '127.0.0.1', '2026-12-09 06:34:09', '2026-12-09 06:34:09'),
(25, 1, 'updated.menu', 'Updated menu \"Contact\"', 'App\\Models\\Menu', 17, NULL, '127.0.0.1', '2026-12-09 06:34:13', '2026-12-09 06:34:13'),
(26, 1, 'created.menu', 'Created menu \"Configuration\"', 'App\\Models\\Menu', 19, NULL, '127.0.0.1', '2026-12-09 06:46:52', '2026-12-09 06:46:52'),
(27, 1, 'deleted.menu', 'Deleted menu \"Configuration\"', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 06:47:22', '2026-12-09 06:47:22'),
(28, 1, 'updated.configuration', 'Updated configuration \"CONTACT_EMAIL\"', 'App\\Models\\Configuration', 1, NULL, '127.0.0.1', '2026-12-09 06:49:17', '2026-12-09 06:49:17'),
(29, 1, 'updated.configuration', 'Updated configuration \"CONTACT_PHONE\"', 'App\\Models\\Configuration', 2, NULL, '127.0.0.1', '2026-12-09 06:49:38', '2026-12-09 06:49:38'),
(30, 1, 'updated.configuration', 'Updated configuration \"CONTACT_PHONE\"', 'App\\Models\\Configuration', 2, NULL, '127.0.0.1', '2026-12-09 06:49:56', '2026-12-09 06:49:56'),
(31, 1, 'updated.configuration', 'Updated configuration \"OFFICE_ADDRESS\"', 'App\\Models\\Configuration', 3, NULL, '127.0.0.1', '2026-12-09 06:50:18', '2026-12-09 06:50:18'),
(32, 1, 'updated.configuration', 'Updated configuration \"CONTACT_PHONE\"', 'App\\Models\\Configuration', 2, NULL, '127.0.0.1', '2026-12-09 06:50:29', '2026-12-09 06:50:29'),
(33, 1, 'updated.configuration', 'Updated configuration \"FOOTER_COPYRIGHT\"', 'App\\Models\\Configuration', 4, NULL, '127.0.0.1', '2026-12-09 06:51:23', '2026-12-09 06:51:23'),
(34, 1, 'export.configuration', 'Exported configurations to CSV', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 06:51:35', '2026-12-09 06:51:35'),
(35, 1, 'updated.menu', 'Updated menu \"Our Details\"', 'App\\Models\\Menu', 5, NULL, '127.0.0.1', '2026-12-09 07:01:30', '2026-12-09 07:01:30'),
(36, 1, 'updated.user', 'Updated administrator Hardik Prajapati', 'App\\Models\\User', 1, NULL, '127.0.0.1', '2026-12-09 07:33:31', '2026-12-09 07:33:31'),
(37, 1, 'updated.user', 'Updated administrator Hardik Prajapati', 'App\\Models\\User', 1, NULL, '127.0.0.1', '2026-12-09 07:33:50', '2026-12-09 07:33:50'),
(38, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 07:36:31', '2026-12-09 07:36:31'),
(39, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-09 09:47:12', '2026-12-09 09:47:12'),
(40, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 00:58:10', '2026-12-10 00:58:10'),
(41, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 01:01:07', '2026-12-10 01:01:07'),
(42, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 02:24:10', '2026-12-10 02:24:10'),
(43, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 02:24:13', '2026-12-10 02:24:13'),
(44, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 02:43:55', '2026-12-10 02:43:55'),
(45, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 02:44:00', '2026-12-10 02:44:00'),
(46, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 02:44:18', '2026-12-10 02:44:18'),
(47, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 05:15:40', '2026-12-10 05:15:40'),
(48, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 05:16:54', '2026-12-10 05:16:54'),
(49, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 05:17:07', '2026-12-10 05:17:07'),
(50, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 06:56:33', '2026-12-10 06:56:33'),
(51, 1, 'updated.menu', 'Updated menu \"Blogs\"', 'App\\Models\\Menu', 21, NULL, '127.0.0.1', '2026-12-10 07:08:47', '2026-12-10 07:08:47'),
(52, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 07:36:32', '2026-12-10 07:36:32'),
(53, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 23:17:34', '2026-12-10 23:17:34'),
(54, 1, 'created.menu', 'Created menu \"Meta Details\"', 'App\\Models\\Menu', 23, NULL, '127.0.0.1', '2026-12-10 23:24:43', '2026-12-10 23:24:43'),
(55, 1, 'updated.menu', 'Updated menu \"SEO Management\"', 'App\\Models\\Menu', 22, NULL, '127.0.0.1', '2026-12-10 23:24:52', '2026-12-10 23:24:52'),
(56, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-10 23:25:01', '2026-12-10 23:25:01'),
(57, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:32:12', '2026-12-11 04:32:12'),
(58, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:34:47', '2026-12-11 04:34:47'),
(59, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:36:12', '2026-12-11 04:36:12'),
(60, 1, 'updated.menu', 'Updated menu \"AEO Management\"', 'App\\Models\\Menu', 24, NULL, '127.0.0.1', '2026-12-11 04:36:32', '2026-12-11 04:36:32'),
(61, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:36:52', '2026-12-11 04:36:52'),
(62, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:44:13', '2026-12-11 04:44:13'),
(63, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:46:13', '2026-12-11 04:46:13'),
(64, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:55:46', '2026-12-11 04:55:46'),
(65, 1, 'updated.menu', 'Updated menu \"GEO Management\"', 'App\\Models\\Menu', 25, NULL, '127.0.0.1', '2026-12-11 04:58:14', '2026-12-11 04:58:14'),
(66, 1, 'updated.menu', 'Updated menu \"AIO Management\"', 'App\\Models\\Menu', 26, NULL, '127.0.0.1', '2026-12-11 04:58:22', '2026-12-11 04:58:22'),
(67, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 04:59:14', '2026-12-11 04:59:14'),
(68, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 05:05:28', '2026-12-11 05:05:28'),
(69, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-11 05:05:46', '2026-12-11 05:05:46'),
(70, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 00:19:42', '2026-12-15 00:19:42'),
(71, 1, 'updated.menu', 'Updated menu \"LLMO Management\"', 'App\\Models\\Menu', 27, NULL, '127.0.0.1', '2026-12-15 00:49:20', '2026-12-15 00:49:20'),
(72, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 01:01:42', '2026-12-15 01:01:42'),
(73, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 01:18:04', '2026-12-15 01:18:04'),
(74, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 01:26:39', '2026-12-15 01:26:39'),
(75, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 04:23:35', '2026-12-15 04:23:35'),
(76, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 04:24:33', '2026-12-15 04:24:33'),
(77, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 05:32:43', '2026-12-15 05:32:43'),
(78, 1, 'updated.menu', 'Updated menu \"SXO Management\"', 'App\\Models\\Menu', 28, NULL, '127.0.0.1', '2026-12-15 05:35:09', '2026-12-15 05:35:09'),
(79, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 05:38:24', '2026-12-15 05:38:24'),
(80, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 05:56:26', '2026-12-15 05:56:26'),
(81, 1, 'updated.menu', 'Updated menu \"Schema Markup\"', 'App\\Models\\Menu', 29, NULL, '127.0.0.1', '2026-12-15 05:58:51', '2026-12-15 05:58:51'),
(82, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 06:11:23', '2026-12-15 06:11:23'),
(83, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 06:40:13', '2026-12-15 06:40:13'),
(84, 1, 'updated.menu', 'Updated menu \"Redirect Management\"', 'App\\Models\\Menu', 30, NULL, '127.0.0.1', '2026-12-15 06:41:46', '2026-12-15 06:41:46'),
(85, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-15 06:48:22', '2026-12-15 06:48:22'),
(86, 1, 'login', 'Hardik Prajapati signed in', NULL, NULL, NULL, '127.0.0.1', '2026-12-26 03:02:30', '2026-12-26 03:02:30'),
(87, 1, 'created.news', 'Created news #1 “AI-Powered Business Automation: Transforming Modern Businesses”', 'App\\Models\\News', 1, NULL, '127.0.0.1', '2026-12-26 03:16:18', '2026-12-26 03:16:18'),
(88, 1, 'logout', 'Hardik Prajapati signed out', NULL, NULL, NULL, '127.0.0.1', '2026-12-26 03:21:34', '2026-12-26 03:21:34');

-- --------------------------------------------------------

--
-- Table structure for table `aeo_pages`
--

DROP TABLE IF EXISTS `aeo_pages`;
CREATE TABLE IF NOT EXISTS `aeo_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `primary_question` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_questions` json DEFAULT NULL,
  `direct_answer` text COLLATE utf8mb4_unicode_ci,
  `short_answer` text COLLATE utf8mb4_unicode_ci,
  `detailed_answer` longtext COLLATE utf8mb4_unicode_ci,
  `faqs` json DEFAULT NULL,
  `question_intent` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_format` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `featured_snippet_target` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `voice_search_query` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conversational_keywords` json DEFAULT NULL,
  `people_also_ask` json DEFAULT NULL,
  `how_to` json DEFAULT NULL,
  `answer_summary` text COLLATE utf8mb4_unicode_ci,
  `answer_source` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aeo_pages_page_path_unique` (`page_path`),
  KEY `aeo_pages_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `aeo_pages`
--

TRUNCATE TABLE `aeo_pages`;
-- --------------------------------------------------------

--
-- Table structure for table `aio_pages`
--

DROP TABLE IF EXISTS `aio_pages`;
CREATE TABLE IF NOT EXISTS `aio_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ai_content_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ai_content_summary` text COLLATE utf8mb4_unicode_ci,
  `ai_overview_description` text COLLATE utf8mb4_unicode_ci,
  `primary_ai_topic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ai_context_keywords` json DEFAULT NULL,
  `entity_description` text COLLATE utf8mb4_unicode_ci,
  `entity_relationships` json DEFAULT NULL,
  `knowledge_graph_entities` json DEFAULT NULL,
  `content_classification` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_category` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ai_friendly_intro` text COLLATE utf8mb4_unicode_ci,
  `key_takeaways` json DEFAULT NULL,
  `important_facts` json DEFAULT NULL,
  `ai_content_instructions` text COLLATE utf8mb4_unicode_ci,
  `source_attribution` json DEFAULT NULL,
  `content_update_frequency` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `machine_readable_summary` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aio_pages_page_path_unique` (`page_path`),
  KEY `aio_pages_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `aio_pages`
--

TRUNCATE TABLE `aio_pages`;
-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
CREATE TABLE IF NOT EXISTS `banners` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'home',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_news` tinyint(1) NOT NULL DEFAULT '0',
  `news_id` bigint UNSIGNED DEFAULT NULL,
  `event_action` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'click_button',
  `link_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_animate` tinyint(1) NOT NULL DEFAULT '0',
  `animate_name` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `banners_news_id_foreign` (`news_id`),
  KEY `banners_type_is_active_sort_order_index` (`type`,`is_active`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `banners`
--

TRUNCATE TABLE `banners`;
-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `analyst_view` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `keyword` text COLLATE utf8mb4_unicode_ci,
  `ld_json` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`),
  KEY `blogs_is_active_created_at_index` (`is_active`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `blogs`
--

TRUNCATE TABLE `blogs`;
-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `cache`
--

TRUNCATE TABLE `cache`;
--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1798275052),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1798275052;', 1798275052),
('laravel-cache-admin.menu.tree', 'a:7:{i:0;a:11:{s:2:\"id\";i:2;s:4:\"name\";s:9:\"Dashboard\";s:4:\"icon\";s:13:\"bi-house-door\";s:4:\"href\";s:16:\"/admin/dashboard\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:15:\"admin.dashboard\";}s:3:\"url\";N;s:10:\"permission\";s:14:\"dashboard.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:1;a:11:{s:2:\"id\";i:17;s:4:\"name\";s:7:\"Contact\";s:4:\"icon\";s:20:\"bi-person-lines-fill\";s:4:\"href\";s:1:\"#\";s:8:\"has_link\";b:0;s:8:\"patterns\";a:0:{}s:3:\"url\";N;s:10:\"permission\";N;s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:2:{i:0;a:11:{s:2:\"id\";i:4;s:4:\"name\";s:17:\"Contact Enquiries\";s:4:\"icon\";s:17:\"bi-envelope-paper\";s:4:\"href\";s:15:\"/admin/contacts\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:16:\"admin.contacts.*\";}s:3:\"url\";N;s:10:\"permission\";s:13:\"contacts.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:1;a:11:{s:2:\"id\";i:5;s:4:\"name\";s:11:\"Our Details\";s:4:\"icon\";s:10:\"bi-geo-alt\";s:4:\"href\";s:22:\"/admin/contact-details\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:23:\"admin.contact-details.*\";}s:3:\"url\";N;s:10:\"permission\";s:20:\"contact-details.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}}}i:2;a:11:{s:2:\"id\";i:23;s:4:\"name\";s:12:\"Meta Details\";s:4:\"icon\";N;s:4:\"href\";s:1:\"#\";s:8:\"has_link\";b:0;s:8:\"patterns\";a:0:{}s:3:\"url\";N;s:10:\"permission\";N;s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:8:{i:0;a:11:{s:2:\"id\";i:22;s:4:\"name\";s:14:\"SEO Management\";s:4:\"icon\";s:17:\"bi-graph-up-arrow\";s:4:\"href\";s:10:\"/admin/seo\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:11:\"admin.seo.*\";}s:3:\"url\";N;s:10:\"permission\";s:8:\"seo.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:1;a:11:{s:2:\"id\";i:24;s:4:\"name\";s:14:\"AEO Management\";s:4:\"icon\";s:17:\"bi-patch-question\";s:4:\"href\";s:10:\"/admin/aeo\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:11:\"admin.aeo.*\";}s:3:\"url\";N;s:10:\"permission\";s:8:\"aeo.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:2;a:11:{s:2:\"id\";i:25;s:4:\"name\";s:14:\"GEO Management\";s:4:\"icon\";s:8:\"bi-stars\";s:4:\"href\";s:10:\"/admin/geo\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:11:\"admin.geo.*\";}s:3:\"url\";N;s:10:\"permission\";s:8:\"geo.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:3;a:11:{s:2:\"id\";i:27;s:4:\"name\";s:15:\"LLMO Management\";s:4:\"icon\";s:8:\"bi-robot\";s:4:\"href\";s:11:\"/admin/llmo\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:12:\"admin.llmo.*\";}s:3:\"url\";N;s:10:\"permission\";s:9:\"llmo.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:4;a:11:{s:2:\"id\";i:28;s:4:\"name\";s:14:\"SXO Management\";s:4:\"icon\";s:15:\"bi-speedometer2\";s:4:\"href\";s:10:\"/admin/sxo\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:11:\"admin.sxo.*\";}s:3:\"url\";N;s:10:\"permission\";s:8:\"sxo.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:5;a:11:{s:2:\"id\";i:29;s:4:\"name\";s:13:\"Schema Markup\";s:4:\"icon\";s:9:\"bi-braces\";s:4:\"href\";s:13:\"/admin/schema\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:14:\"admin.schema.*\";}s:3:\"url\";N;s:10:\"permission\";s:11:\"schema.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:6;a:11:{s:2:\"id\";i:30;s:4:\"name\";s:19:\"Redirect Management\";s:4:\"icon\";s:17:\"bi-signpost-split\";s:4:\"href\";s:16:\"/admin/redirects\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:17:\"admin.redirects.*\";}s:3:\"url\";N;s:10:\"permission\";s:14:\"redirects.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:7;a:11:{s:2:\"id\";i:26;s:4:\"name\";s:14:\"AIO Management\";s:4:\"icon\";s:6:\"bi-cpu\";s:4:\"href\";s:10:\"/admin/aio\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:11:\"admin.aio.*\";}s:3:\"url\";N;s:10:\"permission\";s:8:\"aio.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}}}i:3;a:11:{s:2:\"id\";i:7;s:4:\"name\";s:14:\"Access Control\";s:4:\"icon\";s:14:\"bi-shield-lock\";s:4:\"href\";s:1:\"#\";s:8:\"has_link\";b:0;s:8:\"patterns\";a:0:{}s:3:\"url\";N;s:10:\"permission\";N;s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:3:{i:0;a:11:{s:2:\"id\";i:8;s:4:\"name\";s:14:\"Administrators\";s:4:\"icon\";s:9:\"bi-people\";s:4:\"href\";s:12:\"/admin/users\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:13:\"admin.users.*\";}s:3:\"url\";N;s:10:\"permission\";s:10:\"users.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:1;a:11:{s:2:\"id\";i:9;s:4:\"name\";s:5:\"Roles\";s:4:\"icon\";s:15:\"bi-person-badge\";s:4:\"href\";s:12:\"/admin/roles\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:13:\"admin.roles.*\";}s:3:\"url\";N;s:10:\"permission\";s:10:\"roles.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:2;a:11:{s:2:\"id\";i:10;s:4:\"name\";s:11:\"Permissions\";s:4:\"icon\";s:6:\"bi-key\";s:4:\"href\";s:18:\"/admin/permissions\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:19:\"admin.permissions.*\";}s:3:\"url\";N;s:10:\"permission\";s:16:\"permissions.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}}}i:4;a:11:{s:2:\"id\";i:16;s:4:\"name\";s:7:\"Setting\";s:4:\"icon\";s:7:\"bi-gear\";s:4:\"href\";s:1:\"#\";s:8:\"has_link\";b:0;s:8:\"patterns\";a:0:{}s:3:\"url\";N;s:10:\"permission\";N;s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:7:{i:0;a:11:{s:2:\"id\";i:12;s:4:\"name\";s:15:\"Menu Management\";s:4:\"icon\";s:14:\"bi-list-nested\";s:4:\"href\";s:12:\"/admin/menus\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:13:\"admin.menus.*\";}s:3:\"url\";N;s:10:\"permission\";s:10:\"menus.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:1;a:11:{s:2:\"id\";i:13;s:4:\"name\";s:13:\"Notifications\";s:4:\"icon\";s:7:\"bi-bell\";s:4:\"href\";s:20:\"/admin/notifications\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:21:\"admin.notifications.*\";}s:3:\"url\";N;s:10:\"permission\";s:18:\"notifications.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:2;a:11:{s:2:\"id\";i:14;s:4:\"name\";s:13:\"Activity Logs\";s:4:\"icon\";s:16:\"bi-clock-history\";s:4:\"href\";s:20:\"/admin/activity-logs\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:21:\"admin.activity-logs.*\";}s:3:\"url\";N;s:10:\"permission\";s:18:\"activity-logs.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:3;a:11:{s:2:\"id\";i:15;s:4:\"name\";s:10:\"My Profile\";s:4:\"icon\";s:16:\"bi-person-circle\";s:4:\"href\";s:14:\"/admin/profile\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:15:\"admin.profile.*\";}s:3:\"url\";N;s:10:\"permission\";s:12:\"profile.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:4;a:11:{s:2:\"id\";i:18;s:4:\"name\";s:13:\"Configuration\";s:4:\"icon\";s:10:\"bi-sliders\";s:4:\"href\";s:21:\"/admin/configurations\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:22:\"admin.configurations.*\";}s:3:\"url\";N;s:10:\"permission\";s:19:\"configurations.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:5;a:11:{s:2:\"id\";i:20;s:4:\"name\";s:4:\"FAQs\";s:4:\"icon\";s:18:\"bi-question-circle\";s:4:\"href\";s:11:\"/admin/faqs\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:12:\"admin.faqs.*\";}s:3:\"url\";N;s:10:\"permission\";s:9:\"faqs.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:6;a:11:{s:2:\"id\";i:21;s:4:\"name\";s:5:\"Blogs\";s:4:\"icon\";s:19:\"bi-journal-richtext\";s:4:\"href\";s:12:\"/admin/blogs\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:13:\"admin.blogs.*\";}s:3:\"url\";N;s:10:\"permission\";s:10:\"blogs.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}}}i:5;a:11:{s:2:\"id\";i:31;s:4:\"name\";s:7:\"Banners\";s:4:\"icon\";s:9:\"bi-images\";s:4:\"href\";s:14:\"/admin/banners\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:15:\"admin.banners.*\";}s:3:\"url\";N;s:10:\"permission\";s:12:\"banners.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}i:6;a:11:{s:2:\"id\";i:32;s:4:\"name\";s:4:\"News\";s:4:\"icon\";s:12:\"bi-newspaper\";s:4:\"href\";s:11:\"/admin/news\";s:8:\"has_link\";b:1;s:8:\"patterns\";a:1:{i:0;s:12:\"admin.news.*\";}s:3:\"url\";N;s:10:\"permission\";s:9:\"news.view\";s:6:\"target\";s:5:\"_self\";s:10:\"is_heading\";b:0;s:8:\"children\";a:0:{}}}', 2113634219),
('laravel-cache-dashboard.0.monthly.2026', 'a:5:{s:4:\"year\";i:2026;s:6:\"labels\";a:12:{i:0;s:3:\"Jan\";i:1;s:3:\"Feb\";i:2;s:3:\"Mar\";i:3;s:3:\"Apr\";i:4;s:3:\"May\";i:5;s:3:\"Jun\";i:6;s:3:\"Jul\";i:7;s:3:\"Aug\";i:8;s:3:\"Sep\";i:9;s:3:\"Oct\";i:10;s:3:\"Nov\";i:11;s:3:\"Dec\";}s:5:\"total\";a:12:{i:0;i:0;i:1;i:0;i:2;i:0;i:3;i:0;i:4;i:0;i:5;i:0;i:6;i:0;i:7;i:0;i:8;i:0;i:9;i:0;i:10;i:0;i:11;i:0;}s:9:\"completed\";a:12:{i:0;i:0;i:1;i:0;i:2;i:0;i:3;i:0;i:4;i:0;i:5;i:0;i:6;i:0;i:7;i:0;i:8;i:0;i:9;i:0;i:10;i:0;i:11;i:0;}s:3:\"sum\";i:0;}', 1798275265),
('laravel-cache-dashboard.0.overview', 'a:2:{s:5:\"total\";i:0;s:4:\"rows\";a:5:{i:0;a:4:{s:3:\"key\";s:3:\"new\";s:5:\"label\";s:3:\"New\";s:5:\"count\";i:0;s:7:\"percent\";d:0;}i:1;a:4:{s:3:\"key\";s:7:\"pending\";s:5:\"label\";s:7:\"Pending\";s:5:\"count\";i:0;s:7:\"percent\";d:0;}i:2;a:4:{s:3:\"key\";s:11:\"in_progress\";s:5:\"label\";s:11:\"In Progress\";s:5:\"count\";i:0;s:7:\"percent\";d:0;}i:3;a:4:{s:3:\"key\";s:9:\"completed\";s:5:\"label\";s:9:\"Completed\";s:5:\"count\";i:0;s:7:\"percent\";d:0;}i:4;a:4:{s:3:\"key\";s:8:\"rejected\";s:5:\"label\";s:8:\"Rejected\";s:5:\"count\";i:0;s:7:\"percent\";d:0;}}}', 1798275265),
('laravel-cache-dashboard.0.stats', 'a:4:{s:8:\"visitors\";a:3:{s:5:\"value\";i:0;s:6:\"change\";i:0;s:10:\"this_month\";i:0;}s:5:\"total\";a:3:{s:5:\"value\";i:0;s:6:\"change\";i:0;s:10:\"this_month\";i:0;}s:7:\"pending\";a:3:{s:5:\"value\";i:0;s:6:\"change\";i:0;s:10:\"this_month\";i:0;}s:9:\"completed\";a:3:{s:5:\"value\";i:0;s:6:\"change\";i:0;s:10:\"this_month\";i:0;}}', 1798275265),
('laravel-cache-dashboard.0.years', 'a:1:{i:0;i:2026;}', 1798275265),
('laravel-cache-site.aeo_pages.v1', 'a:0:{}', 1798278113),
('laravel-cache-site.aio_pages.v1', 'a:0:{}', 1798278113),
('laravel-cache-site.contact_details.id.v1', 'i:1;', 1798277819),
('laravel-cache-site.geo_pages.v1', 'a:0:{}', 1798278113),
('laravel-cache-site.llmo.v1', 'a:0:{}', 2113634512),
('laravel-cache-site.schema_entries.v1', 'a:3:{i:0;a:3:{s:4:\"site\";b:1;s:4:\"path\";s:0:\"\";s:4:\"json\";s:211:\"{\"@context\":\"https://schema.org\",\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1/laravel/hardik-portfolio#website\",\"name\":\"Laravel\",\"url\":\"http://127.0.0.1/laravel/hardik-portfolio\",\"description\":\"Portfolio website.\"}\";}i:1;a:3:{s:4:\"site\";b:1;s:4:\"path\";s:0:\"\";s:4:\"json\";s:241:\"{\"@context\":\"https://schema.org\",\"@type\":\"Person\",\"@id\":\"http://127.0.0.1/laravel/hardik-portfolio#person\",\"name\":\"Hardik Prajapati\",\"description\":\"Web developer.\",\"url\":\"http://127.0.0.1/laravel/hardik-portfolio\",\"jobTitle\":\"Web Developer\"}\";}i:2;a:3:{s:4:\"site\";b:0;s:4:\"path\";s:6:\"/about\";s:4:\"json\";s:321:\"{\"@context\":\"https://schema.org\",\"@type\":\"ProfilePage\",\"name\":\"About Hardik Prajapati\",\"description\":\"Profile of Hardik Prajapati, web developer.\",\"url\":\"http://127.0.0.1/laravel/hardik-portfolio/about\",\"mainEntity\":{\"@type\":\"Person\",\"name\":\"Hardik Prajapati\",\"description\":\"Profile of Hardik Prajapati, web developer.\"}}\";}}', 1798278113),
('laravel-cache-site.seo_pages.v1', 'a:10:{s:1:\"*\";a:31:{s:2:\"id\";i:1;s:9:\"page_name\";s:18:\"Site-wide defaults\";s:9:\"page_path\";s:1:\"*\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";a:2:{i:0;s:5:\"index\";i:1;s:6:\"follow\";}s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";s:2:\"en\";s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";N;s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";i:-1;s:17:\"max_image_preview\";s:5:\"large\";s:17:\"max_video_preview\";i:-1;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:0;s:16:\"sitemap_priority\";d:0.5;s:18:\"sitemap_changefreq\";s:7:\"monthly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:1:\"/\";a:31:{s:2:\"id\";i:2;s:9:\"page_name\";s:4:\"Home\";s:9:\"page_path\";s:1:\"/\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:4:\"Home\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:1;s:18:\"sitemap_changefreq\";s:6:\"weekly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:6:\"/about\";a:31:{s:2:\"id\";i:3;s:9:\"page_name\";s:5:\"About\";s:9:\"page_path\";s:6:\"/about\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:5:\"About\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.8;s:18:\"sitemap_changefreq\";s:7:\"monthly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:9:\"/services\";a:31:{s:2:\"id\";i:4;s:9:\"page_name\";s:8:\"Services\";s:9:\"page_path\";s:9:\"/services\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:8:\"Services\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.9;s:18:\"sitemap_changefreq\";s:7:\"monthly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:5:\"/work\";a:31:{s:2:\"id\";i:5;s:9:\"page_name\";s:4:\"Work\";s:9:\"page_path\";s:5:\"/work\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:4:\"Work\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.9;s:18:\"sitemap_changefreq\";s:6:\"weekly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:8:\"/process\";a:31:{s:2:\"id\";i:6;s:9:\"page_name\";s:7:\"Process\";s:9:\"page_path\";s:8:\"/process\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:7:\"Process\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.6;s:18:\"sitemap_changefreq\";s:6:\"yearly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:7:\"/resume\";a:31:{s:2:\"id\";i:7;s:9:\"page_name\";s:6:\"Resume\";s:9:\"page_path\";s:7:\"/resume\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:6:\"Resume\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.6;s:18:\"sitemap_changefreq\";s:7:\"monthly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:5:\"/blog\";a:31:{s:2:\"id\";i:8;s:9:\"page_name\";s:4:\"Blog\";s:9:\"page_path\";s:5:\"/blog\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:4:\"Blog\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.8;s:18:\"sitemap_changefreq\";s:5:\"daily\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:4:\"/faq\";a:31:{s:2:\"id\";i:9;s:9:\"page_name\";s:3:\"FAQ\";s:9:\"page_path\";s:4:\"/faq\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:3:\"FAQ\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.5;s:18:\"sitemap_changefreq\";s:6:\"yearly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}s:8:\"/contact\";a:31:{s:2:\"id\";i:10;s:9:\"page_name\";s:7:\"Contact\";s:9:\"page_path\";s:8:\"/contact\";s:9:\"seo_title\";N;s:16:\"meta_description\";N;s:13:\"meta_keywords\";N;s:13:\"focus_keyword\";N;s:18:\"secondary_keywords\";N;s:13:\"search_intent\";N;s:13:\"canonical_url\";N;s:11:\"meta_robots\";N;s:11:\"meta_author\";N;s:14:\"meta_publisher\";N;s:13:\"meta_language\";N;s:14:\"meta_copyright\";N;s:16:\"breadcrumb_title\";s:7:\"Contact\";s:8:\"seo_slug\";N;s:16:\"custom_meta_tags\";N;s:12:\"head_scripts\";N;s:11:\"max_snippet\";N;s:17:\"max_image_preview\";N;s:17:\"max_video_preview\";N;s:18:\"canonical_override\";N;s:20:\"pagination_canonical\";s:4:\"self\";s:8:\"hreflang\";N;s:15:\"sitemap_include\";b:1;s:16:\"sitemap_priority\";d:0.7;s:18:\"sitemap_changefreq\";s:6:\"yearly\";s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-11T04:50:40.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-11T04:50:40.000000Z\";}}', 1798278112),
('laravel-cache-site.seo_redirects.v1', 'a:0:{}', 1798278121),
('laravel-cache-site.sxo_pages.v1', 'a:9:{s:1:\"/\";a:28:{s:2:\"id\";i:1;s:9:\"page_name\";s:4:\"Home\";s:9:\"page_path\";s:1:\"/\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:6:\"/about\";a:28:{s:2:\"id\";i:2;s:9:\"page_name\";s:5:\"About\";s:9:\"page_path\";s:6:\"/about\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:9:\"/services\";a:28:{s:2:\"id\";i:3;s:9:\"page_name\";s:8:\"Services\";s:9:\"page_path\";s:9:\"/services\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:5:\"/work\";a:28:{s:2:\"id\";i:4;s:9:\"page_name\";s:4:\"Work\";s:9:\"page_path\";s:5:\"/work\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:8:\"/process\";a:28:{s:2:\"id\";i:5;s:9:\"page_name\";s:7:\"Process\";s:9:\"page_path\";s:8:\"/process\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:7:\"/resume\";a:28:{s:2:\"id\";i:6;s:9:\"page_name\";s:6:\"Resume\";s:9:\"page_path\";s:7:\"/resume\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:5:\"/blog\";a:28:{s:2:\"id\";i:7;s:9:\"page_name\";s:4:\"Blog\";s:9:\"page_path\";s:5:\"/blog\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:4:\"/faq\";a:28:{s:2:\"id\";i:8;s:9:\"page_name\";s:3:\"FAQ\";s:9:\"page_path\";s:4:\"/faq\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}s:8:\"/contact\";a:28:{s:2:\"id\";i:9;s:9:\"page_name\";s:7:\"Contact\";s:9:\"page_path\";s:8:\"/contact\";s:21:\"page_experience_score\";N;s:17:\"target_page_speed\";N;s:10:\"cwv_target\";s:4:\"good\";s:13:\"mobile_status\";s:11:\"not_started\";s:14:\"desktop_status\";s:11:\"not_started\";s:16:\"page_readability\";N;s:25:\"content_readability_score\";N;s:17:\"heading_structure\";s:9:\"unaudited\";s:14:\"internal_links\";N;s:13:\"related_links\";N;s:8:\"cta_text\";N;s:15:\"cta_destination\";N;s:12:\"primary_goal\";N;s:14:\"secondary_goal\";N;s:12:\"user_journey\";N;s:14:\"image_alt_text\";N;s:19:\"accessibility_notes\";N;s:21:\"breadcrumb_navigation\";b:0;s:17:\"table_of_contents\";b:0;s:12:\"lazy_loading\";b:0;s:23:\"mobile_friendly_content\";b:0;s:14:\"monitor_vitals\";b:1;s:9:\"is_active\";b:1;s:10:\"created_at\";s:27:\"2026-12-15T11:01:39.000000Z\";s:10:\"updated_at\";s:27:\"2026-12-15T11:01:39.000000Z\";}}', 1798278113),
('laravel-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:80:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:14:\"dashboard.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:13:\"contacts.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:15:\"contacts.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:13:\"contacts.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:15:\"contacts.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"contacts.export\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:20:\"contact-details.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:20:\"contact-details.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:12:\"profile.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:12:\"profile.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:10:\"menus.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:12:\"menus.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:10:\"menus.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:12:\"menus.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:10:\"roles.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:12:\"roles.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:10:\"roles.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:12:\"roles.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:16:\"permissions.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:18:\"permissions.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:16:\"permissions.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:18:\"permissions.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:10:\"users.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:12:\"users.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:10:\"users.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:12:\"users.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:18:\"notifications.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:18:\"activity-logs.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:20:\"activity-logs.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:19:\"configurations.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:21:\"configurations.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:19:\"configurations.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:21:\"configurations.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:9:\"faqs.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:11:\"faqs.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:9:\"faqs.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:11:\"faqs.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:10:\"blogs.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:12:\"blogs.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:10:\"blogs.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:12:\"blogs.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:8:\"seo.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:10:\"seo.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:8:\"seo.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:10:\"seo.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:11:\"seo.scripts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:8:\"aeo.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:10:\"aeo.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:8:\"aeo.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:10:\"aeo.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:8:\"geo.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:10:\"geo.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:8:\"geo.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:10:\"geo.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:8:\"aio.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:10:\"aio.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:8:\"aio.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:10:\"aio.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:9:\"llmo.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:9:\"llmo.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:8:\"sxo.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:10:\"sxo.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:8:\"sxo.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:10:\"sxo.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:11:\"schema.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:13:\"schema.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:11:\"schema.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:13:\"schema.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:14:\"redirects.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:16:\"redirects.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:14:\"redirects.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:16:\"redirects.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:12:\"banners.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:14:\"banners.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:12:\"banners.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:14:\"banners.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:9:\"news.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:11:\"news.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:9:\"news.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:11:\"news.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:4:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"Super Admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:5:\"Admin\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:7:\"Manager\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:5:\"Staff\";s:1:\"c\";s:3:\"web\";}}}', 1798360618);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `cache_locks`
--

TRUNCATE TABLE `cache_locks`;
-- --------------------------------------------------------

--
-- Table structure for table `configurations`
--

DROP TABLE IF EXISTS `configurations`;
CREATE TABLE IF NOT EXISTS `configurations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `configurations_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `configurations`
--

TRUNCATE TABLE `configurations`;
--
-- Dumping data for table `configurations`
--

INSERT INTO `configurations` (`id`, `name`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'Contact email', 'CONTACT_EMAIL', 'hardikprajapati8104@gmail.com', '2026-12-09 06:44:39', '2026-12-09 06:49:17'),
(2, 'Contact phone', 'CONTACT_PHONE', '+91 9173307640', '2026-12-09 06:44:39', '2026-12-09 06:50:29'),
(3, 'Office address', 'OFFICE_ADDRESS', 'Dholka , Ahemdabad 382225', '2026-12-09 06:44:39', '2026-12-09 06:50:18'),
(4, 'Footer copyright', 'FOOTER_COPYRIGHT', 'Copyright © 2026 Hardik Prajapati. All rights reserved.', '2026-12-09 06:44:40', '2026-12-09 06:51:23');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `handled_by` bigint UNSIGNED DEFAULT NULL,
  `handled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contacts_handled_by_foreign` (`handled_by`),
  KEY `contacts_created_at_index` (`created_at`),
  KEY `contacts_status_created_at_index` (`status`,`created_at`),
  KEY `contacts_email_index` (`email`),
  KEY `contacts_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `contacts`
--

TRUNCATE TABLE `contacts`;
-- --------------------------------------------------------

--
-- Table structure for table `contact_details`
--

DROP TABLE IF EXISTS `contact_details`;
CREATE TABLE IF NOT EXISTS `contact_details` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_logo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alternative_email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `google_maps_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_details_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `contact_details`
--

TRUNCATE TABLE `contact_details`;
--
-- Dumping data for table `contact_details`
--

INSERT INTO `contact_details` (`id`, `company_name`, `company_logo`, `email`, `alternative_email`, `phone`, `whatsapp`, `address`, `google_maps_url`, `website_url`, `facebook_url`, `instagram_url`, `linkedin_url`, `youtube_url`, `twitter_url`, `footer_description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Hardik Prajapati', NULL, 'hello@crimson-corp.test', 'support@crimson-corp.test', '+91 98765 43210', '+91 98765 43210', 'Corporate Tower, 12th Floor\r\nBusiness District, Mumbai 400001, India', 'https://maps.google.com/?q=Mumbai', 'https://crimson-corp.test', 'https://facebook.com/', 'https://instagram.com/', 'https://linkedin.com/', 'https://youtube.com/', 'https://x.com/', 'We deliver dependable, premium corporate services. Reach out and our team will respond within one business day.', 1, '2026-12-08 23:56:38', '2026-12-09 06:21:36');

-- --------------------------------------------------------

--
-- Table structure for table `crawler_hits`
--

DROP TABLE IF EXISTS `crawler_hits`;
CREATE TABLE IF NOT EXISTS `crawler_hits` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `bot` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` smallint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `crawler_hits_bot_created_at_index` (`bot`,`created_at`),
  KEY `crawler_hits_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `crawler_hits`
--

TRUNCATE TABLE `crawler_hits`;
-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `failed_jobs`
--

TRUNCATE TABLE `failed_jobs`;
-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_is_active_sort_order_index` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `faqs`
--

TRUNCATE TABLE `faqs`;
--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'How can I contact you?', 'Use the contact form on the website and we will reply within one business day.', 1, 1, '2026-12-09 07:24:18', '2026-12-09 07:24:18'),
(2, 'What are your working hours?', 'We are available Monday to Saturday, 10:00 AM to 7:00 PM.', 2, 1, '2026-12-09 07:24:18', '2026-12-09 07:24:18'),
(3, 'How long does a project take?', 'It depends on the scope. We share a clear timeline after the first discussion.', 3, 1, '2026-12-09 07:24:18', '2026-12-09 07:24:18');

-- --------------------------------------------------------

--
-- Table structure for table `geo_pages`
--

DROP TABLE IF EXISTS `geo_pages`;
CREATE TABLE IF NOT EXISTS `geo_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `primary_topic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand_identity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `topic_authority` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_summary` text COLLATE utf8mb4_unicode_ci,
  `ai_overview_summary` text COLLATE utf8mb4_unicode_ci,
  `key_facts` json DEFAULT NULL,
  `unique_insights` json DEFAULT NULL,
  `supporting_evidence` json DEFAULT NULL,
  `statistics` json DEFAULT NULL,
  `trusted_sources` json DEFAULT NULL,
  `reference_urls` json DEFAULT NULL,
  `related_entities` json DEFAULT NULL,
  `contextual_keywords` json DEFAULT NULL,
  `semantic_topics` json DEFAULT NULL,
  `expert_author` text COLLATE utf8mb4_unicode_ci,
  `citation_statements` json DEFAULT NULL,
  `content_freshness_date` date DEFAULT NULL,
  `last_verified_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `geo_pages_page_path_unique` (`page_path`),
  KEY `geo_pages_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `geo_pages`
--

TRUNCATE TABLE `geo_pages`;
-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `jobs`
--

TRUNCATE TABLE `jobs`;
-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `job_batches`
--

TRUNCATE TABLE `job_batches`;
-- --------------------------------------------------------

--
-- Table structure for table `llmo_settings`
--

DROP TABLE IF EXISTS `llmo_settings`;
CREATE TABLE IF NOT EXISTS `llmo_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `llm_content_summary` text COLLATE utf8mb4_unicode_ci,
  `brand_identity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand_description` text COLLATE utf8mb4_unicode_ci,
  `about_author` text COLLATE utf8mb4_unicode_ci,
  `professional_expertise` json DEFAULT NULL,
  `technical_skills` json DEFAULT NULL,
  `industry_expertise` json DEFAULT NULL,
  `core_topics` json DEFAULT NULL,
  `related_topics` json DEFAULT NULL,
  `entity_definition` text COLLATE utf8mb4_unicode_ci,
  `entity_relationships` json DEFAULT NULL,
  `faqs` json DEFAULT NULL,
  `author_credentials` text COLLATE utf8mb4_unicode_ci,
  `official_website` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `professional_profiles` json DEFAULT NULL,
  `reference_sources` json DEFAULT NULL,
  `content_attribution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_content_verification` date DEFAULT NULL,
  `llms_txt_content` longtext COLLATE utf8mb4_unicode_ci,
  `ai_crawler_instructions` longtext COLLATE utf8mb4_unicode_ci,
  `llms_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `robots_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `robots_disallow` text COLLATE utf8mb4_unicode_ci,
  `robots_include_sitemap` tinyint(1) NOT NULL DEFAULT '1',
  `bot_policy` json DEFAULT NULL,
  `sitemap_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `force_canonical_host` tinyint(1) NOT NULL DEFAULT '0',
  `structured_data_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `identity_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'person',
  `structured_data_scope` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'home',
  `monitor_crawlers` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `llmo_settings`
--

TRUNCATE TABLE `llmo_settings`;
-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
CREATE TABLE IF NOT EXISTS `menus` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `route_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `permission` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_heading` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menus_parent_id_sort_order_index` (`parent_id`,`sort_order`),
  KEY `menus_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `menus`
--

TRUNCATE TABLE `menus`;
--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `parent_id`, `name`, `icon`, `route_name`, `url`, `permission`, `target`, `sort_order`, `is_heading`, `is_active`, `created_at`, `updated_at`) VALUES
(2, NULL, 'Dashboard', 'bi-house-door', 'admin.dashboard', NULL, 'dashboard.view', '_self', 10, 0, 1, '2026-12-08 23:56:38', '2026-12-09 06:34:09'),
(4, 17, 'Contact Enquiries', 'bi-envelope-paper', 'admin.contacts.index', NULL, 'contacts.view', '_self', 40, 0, 1, '2026-12-08 23:56:38', '2026-12-09 06:14:50'),
(5, 17, 'Our Details', 'bi-geo-alt', 'admin.contact-details.edit', NULL, 'contact-details.view', '_self', 50, 0, 1, '2026-12-08 23:56:38', '2026-12-09 07:01:30'),
(7, NULL, 'Access Control', 'bi-shield-lock', NULL, NULL, NULL, '_self', 70, 0, 1, '2026-12-08 23:56:38', '2026-12-08 23:56:38'),
(8, 7, 'Administrators', 'bi-people', 'admin.users.index', NULL, 'users.view', '_self', 10, 0, 1, '2026-12-08 23:56:38', '2026-12-08 23:56:38'),
(9, 7, 'Roles', 'bi-person-badge', 'admin.roles.index', NULL, 'roles.view', '_self', 20, 0, 1, '2026-12-08 23:56:38', '2026-12-08 23:56:38'),
(10, 7, 'Permissions', 'bi-key', 'admin.permissions.index', NULL, 'permissions.view', '_self', 30, 0, 1, '2026-12-08 23:56:38', '2026-12-08 23:56:38'),
(12, 16, 'Menu Management', 'bi-list-nested', 'admin.menus.index', NULL, 'menus.view', '_self', 10, 0, 1, '2026-12-08 23:56:38', '2026-12-09 07:01:10'),
(13, 16, 'Notifications', 'bi-bell', 'admin.notifications.index', NULL, 'notifications.view', '_self', 20, 0, 1, '2026-12-08 23:56:38', '2026-12-09 07:01:10'),
(14, 16, 'Activity Logs', 'bi-clock-history', 'admin.activity-logs.index', NULL, 'activity-logs.view', '_self', 30, 0, 1, '2026-12-08 23:56:38', '2026-12-09 07:01:10'),
(15, 16, 'My Profile', 'bi-person-circle', 'admin.profile.show', NULL, 'profile.view', '_self', 40, 0, 1, '2026-12-08 23:56:38', '2026-12-09 07:01:10'),
(16, NULL, 'Setting', 'bi-gear', NULL, NULL, NULL, '_self', 130, 0, 1, '2026-12-09 06:12:46', '2026-12-09 06:12:46'),
(17, NULL, 'Contact', 'bi-person-lines-fill', NULL, NULL, NULL, '_self', 20, 0, 1, '2026-12-09 06:14:38', '2026-12-09 06:34:13'),
(18, 16, 'Configuration', 'bi-sliders', 'admin.configurations.index', NULL, 'configurations.view', '_self', 50, 0, 1, '2026-12-09 06:44:39', '2026-12-09 07:01:10'),
(20, 16, 'FAQs', 'bi-question-circle', 'admin.faqs.index', NULL, 'faqs.view', '_self', 60, 0, 1, '2026-12-09 07:24:18', '2026-12-09 07:24:18'),
(21, 16, 'Blogs', 'bi-journal-richtext', 'admin.blogs.index', NULL, 'blogs.view', '_self', 140, 0, 1, '2026-12-10 06:57:02', '2026-12-10 07:08:47'),
(22, 23, 'SEO Management', 'bi-graph-up-arrow', 'admin.seo.index', NULL, 'seo.view', '_self', 140, 0, 1, '2026-12-10 23:20:40', '2026-12-10 23:24:52'),
(23, NULL, 'Meta Details', NULL, NULL, NULL, NULL, '_self', 30, 0, 1, '2026-12-10 23:24:43', '2026-12-10 23:24:43'),
(24, 23, 'AEO Management', 'bi-patch-question', 'admin.aeo.index', NULL, 'aeo.view', '_self', 140, 0, 1, '2026-12-11 04:32:57', '2026-12-11 04:36:32'),
(25, 23, 'GEO Management', 'bi-stars', 'admin.geo.index', NULL, 'geo.view', '_self', 140, 0, 1, '2026-12-11 04:44:36', '2026-12-11 04:58:14'),
(26, 23, 'AIO Management', 'bi-cpu', 'admin.aio.index', NULL, 'aio.view', '_self', 141, 0, 1, '2026-12-11 04:55:29', '2026-12-11 04:58:22'),
(27, 23, 'LLMO Management', 'bi-robot', 'admin.llmo.edit', NULL, 'llmo.view', '_self', 140, 0, 1, '2026-12-15 00:40:57', '2026-12-15 00:49:20'),
(28, 23, 'SXO Management', 'bi-speedometer2', 'admin.sxo.index', NULL, 'sxo.view', '_self', 140, 0, 1, '2026-12-15 05:31:39', '2026-12-15 05:35:09'),
(29, 23, 'Schema Markup', 'bi-braces', 'admin.schema.index', NULL, 'schema.view', '_self', 140, 0, 1, '2026-12-15 05:53:44', '2026-12-15 05:58:51'),
(30, 23, 'Redirect Management', 'bi-signpost-split', 'admin.redirects.index', NULL, 'redirects.view', '_self', 140, 0, 1, '2026-12-15 06:39:33', '2026-12-15 06:41:46'),
(31, NULL, 'Banners', 'bi-images', 'admin.banners.index', NULL, 'banners.view', '_self', 140, 0, 1, '2026-12-26 03:06:48', '2026-12-26 03:06:48'),
(32, NULL, 'News', 'bi-newspaper', 'admin.news.index', NULL, 'news.view', '_self', 150, 0, 1, '2026-12-26 03:06:48', '2026-12-26 03:06:48');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `migrations`
--

TRUNCATE TABLE `migrations`;
--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_01_01_000001_create_permission_tables', 2),
(5, '2026_12_01_000001_add_profile_fields_to_users_table', 2),
(6, '2026_12_01_000002_create_contacts_table', 2),
(7, '2026_12_01_000003_create_menus_table', 2),
(8, '2026_12_01_000004_create_contact_details_table', 2),
(9, '2026_12_01_000005_create_activity_logs_table', 2),
(10, '2026_12_01_000006_create_notifications_table', 2),
(11, '2026_12_01_000007_create_site_visits_table', 2),
(12, '2026_12_09_000001_create_configurations_table', 3),
(13, '2026_12_09_000002_create_faqs_table', 4),
(14, '2026_12_10_000001_create_blogs_table', 5),
(15, '2026_12_10_000002_create_seo_pages_table', 6),
(16, '2026_12_11_000001_create_aeo_pages_table', 7),
(17, '2026_12_11_000002_create_geo_pages_table', 8),
(18, '2026_12_11_000003_create_aio_pages_table', 9),
(19, '2026_12_11_000004_create_llmo_tables', 10),
(20, '2026_12_15_000001_create_sxo_tables', 11),
(21, '2026_12_15_000002_create_schema_entries_table', 12),
(22, '2026_12_15_000003_create_seo_redirects_tables', 13),
(23, '2026_12_26_000001_create_news_table', 14),
(24, '2026_12_26_000002_create_banners_table', 14);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `model_has_permissions`
--

TRUNCATE TABLE `model_has_permissions`;
-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `model_has_roles`
--

TRUNCATE TABLE `model_has_roles`;
--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
CREATE TABLE IF NOT EXISTS `news` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `analyst_view` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `keyword` text COLLATE utf8mb4_unicode_ci,
  `ld_json` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_slug_unique` (`slug`),
  KEY `news_is_active_start_date_end_date_index` (`is_active`,`start_date`,`end_date`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `news`
--

TRUNCATE TABLE `news`;
--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `name`, `slug`, `image`, `image_alt`, `short_description`, `start_date`, `end_date`, `company_name`, `analyst_view`, `description`, `meta_title`, `meta_description`, `keyword`, `ld_json`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'AI-Powered Business Automation: Transforming Modern Businesses', 'ai-powered-business-automation-transforming-modern-businesses', 'news/sjcCSpMioeRTc6XJySQ9QBG63MBqzuBukvBKw9vW.webp', 'AI-powered business automation solutions for modern businesses', 'Discover how AI-powered automation is helping businesses streamline operations, improve productivity, reduce manual tasks, and achieve better business efficiency.', '2026-12-26', '2026-12-31', 'Devotion Technologies', 'Industry experts believe AI-powered automation will play a significant role in improving business productivity, operational efficiency, and digital transformation.', '<h2>AI-Powered Business Automation: Transforming Modern Businesses</h2><h2>Introduction</h2><p>Artificial Intelligence (AI) is transforming the way modern businesses operate. From automating repetitive tasks to improving customer experiences, AI-powered solutions are helping organizations become more productive, efficient, and competitive.</p><p>As businesses continue to adopt digital technologies, automation is becoming an important part of their growth strategy.</p><h2>How AI Automation Helps Businesses</h2><p>AI-powered business automation offers several advantages:</p><h3>1. Improved Productivity</h3><p>Automation reduces repetitive manual work, allowing employees to focus on more important business activities.</p><h3>2. Better Customer Experience</h3><p>AI-powered chatbots and automated communication systems help businesses respond to customer enquiries more efficiently.</p><h3>3. Reduced Operational Costs</h3><p>Automating routine processes can reduce administrative workloads and improve resource utilization.</p><h3>4. Smarter Business Decisions</h3><p>AI-powered analytics can help businesses understand operational data and identify opportunities for improvement.</p><h2>The Future of Business Automation</h2><p>The future of business automation will involve more intelligent systems, integrated workflows, and data-driven decision-making. Businesses that adopt suitable automation technologies can improve their operational processes and adapt more effectively to changing market requirements.</p><h2>Conclusion</h2><p>AI-powered automation is becoming an important technology for modern businesses. By identifying the right processes to automate and implementing suitable digital solutions, organizations can build more efficient and scalable operations.</p><p><strong>Devotion Technologies</strong> focuses on digital solutions and technology-driven business transformation to help organizations move towards a smarter digital future.</p>', 'AI Business Automation Trends & Solutions', 'Explore how AI-powered business automation is transforming workflows, increasing productivity, and helping companies achieve digital growth.', 'AI Automation, Business Automation, Artificial Intelligence, Digital Transformation, Workflow Automation', '{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@type\": \"NewsArticle\",\r\n  \"headline\": \"AI-Powered Business Automation: Transforming Modern Businesses\",\r\n  \"description\": \"Discover how AI-powered automation helps modern businesses improve productivity, streamline workflows, reduce manual tasks, and achieve digital transformation.\",\r\n  \"image\": [\r\n    \"https://www.example.com/uploads/news/ai-business-automation.webp\"\r\n  ],\r\n  \"datePublished\": \"2026-12-26\",\r\n  \"dateModified\": \"2026-12-26\",\r\n  \"author\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"Devotion Technologies\"\r\n  },\r\n  \"publisher\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"Devotion Technologies\",\r\n    \"logo\": {\r\n      \"@type\": \"ImageObject\",\r\n      \"url\": \"https://www.example.com/assets/images/logo.png\"\r\n    }\r\n  },\r\n  \"articleSection\": \"Artificial Intelligence\",\r\n  \"keywords\": [\r\n    \"AI Automation\",\r\n    \"Business Automation\",\r\n    \"Artificial Intelligence\",\r\n    \"Digital Transformation\",\r\n    \"Workflow Automation\"\r\n  ],\r\n  \"articleBody\": \"Artificial Intelligence is transforming modern businesses through intelligent automation, improved productivity, better customer experiences, and efficient business workflows.\"\r\n}', 1, '2026-12-26 03:16:18', '2026-12-26 03:16:18');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `notifications`
--

TRUNCATE TABLE `notifications`;
-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `password_reset_tokens`
--

TRUNCATE TABLE `password_reset_tokens`;
-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `permissions`
--

TRUNCATE TABLE `permissions`;
--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'dashboard.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(2, 'contacts.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(3, 'contacts.create', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(4, 'contacts.edit', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(5, 'contacts.delete', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(6, 'contacts.export', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(7, 'contact-details.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(8, 'contact-details.edit', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(9, 'profile.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(10, 'profile.edit', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(11, 'menus.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(12, 'menus.create', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(13, 'menus.edit', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(14, 'menus.delete', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(15, 'roles.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(16, 'roles.create', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(17, 'roles.edit', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(18, 'roles.delete', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(19, 'permissions.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(20, 'permissions.create', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(21, 'permissions.edit', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(22, 'permissions.delete', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(23, 'users.view', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(24, 'users.create', 'web', '2026-12-08 23:56:35', '2026-12-08 23:56:35'),
(25, 'users.edit', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(26, 'users.delete', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(27, 'notifications.view', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(28, 'activity-logs.view', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(29, 'activity-logs.delete', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(30, 'configurations.view', 'web', '2026-12-09 06:44:39', '2026-12-09 06:44:39'),
(31, 'configurations.create', 'web', '2026-12-09 06:44:39', '2026-12-09 06:44:39'),
(32, 'configurations.edit', 'web', '2026-12-09 06:44:39', '2026-12-09 06:44:39'),
(33, 'configurations.delete', 'web', '2026-12-09 06:44:39', '2026-12-09 06:44:39'),
(34, 'faqs.view', 'web', '2026-12-09 07:24:18', '2026-12-09 07:24:18'),
(35, 'faqs.create', 'web', '2026-12-09 07:24:18', '2026-12-09 07:24:18'),
(36, 'faqs.edit', 'web', '2026-12-09 07:24:18', '2026-12-09 07:24:18'),
(37, 'faqs.delete', 'web', '2026-12-09 07:24:18', '2026-12-09 07:24:18'),
(38, 'blogs.view', 'web', '2026-12-10 06:57:02', '2026-12-10 06:57:02'),
(39, 'blogs.create', 'web', '2026-12-10 06:57:02', '2026-12-10 06:57:02'),
(40, 'blogs.edit', 'web', '2026-12-10 06:57:02', '2026-12-10 06:57:02'),
(41, 'blogs.delete', 'web', '2026-12-10 06:57:02', '2026-12-10 06:57:02'),
(42, 'seo.view', 'web', '2026-12-10 23:20:39', '2026-12-10 23:20:39'),
(43, 'seo.create', 'web', '2026-12-10 23:20:39', '2026-12-10 23:20:39'),
(44, 'seo.edit', 'web', '2026-12-10 23:20:39', '2026-12-10 23:20:39'),
(45, 'seo.delete', 'web', '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(46, 'seo.scripts', 'web', '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(47, 'aeo.view', 'web', '2026-12-11 04:32:57', '2026-12-11 04:32:57'),
(48, 'aeo.create', 'web', '2026-12-11 04:32:57', '2026-12-11 04:32:57'),
(49, 'aeo.edit', 'web', '2026-12-11 04:32:57', '2026-12-11 04:32:57'),
(50, 'aeo.delete', 'web', '2026-12-11 04:32:57', '2026-12-11 04:32:57'),
(51, 'geo.view', 'web', '2026-12-11 04:44:35', '2026-12-11 04:44:35'),
(52, 'geo.create', 'web', '2026-12-11 04:44:36', '2026-12-11 04:44:36'),
(53, 'geo.edit', 'web', '2026-12-11 04:44:36', '2026-12-11 04:44:36'),
(54, 'geo.delete', 'web', '2026-12-11 04:44:36', '2026-12-11 04:44:36'),
(55, 'aio.view', 'web', '2026-12-11 04:55:29', '2026-12-11 04:55:29'),
(56, 'aio.create', 'web', '2026-12-11 04:55:29', '2026-12-11 04:55:29'),
(57, 'aio.edit', 'web', '2026-12-11 04:55:29', '2026-12-11 04:55:29'),
(58, 'aio.delete', 'web', '2026-12-11 04:55:29', '2026-12-11 04:55:29'),
(59, 'llmo.view', 'web', '2026-12-15 00:40:57', '2026-12-15 00:40:57'),
(60, 'llmo.edit', 'web', '2026-12-15 00:40:57', '2026-12-15 00:40:57'),
(61, 'sxo.view', 'web', '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(62, 'sxo.create', 'web', '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(63, 'sxo.edit', 'web', '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(64, 'sxo.delete', 'web', '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(65, 'schema.view', 'web', '2026-12-15 05:53:43', '2026-12-15 05:53:43'),
(66, 'schema.create', 'web', '2026-12-15 05:53:43', '2026-12-15 05:53:43'),
(67, 'schema.edit', 'web', '2026-12-15 05:53:44', '2026-12-15 05:53:44'),
(68, 'schema.delete', 'web', '2026-12-15 05:53:44', '2026-12-15 05:53:44'),
(69, 'redirects.view', 'web', '2026-12-15 06:39:32', '2026-12-15 06:39:32'),
(70, 'redirects.create', 'web', '2026-12-15 06:39:32', '2026-12-15 06:39:32'),
(71, 'redirects.edit', 'web', '2026-12-15 06:39:33', '2026-12-15 06:39:33'),
(72, 'redirects.delete', 'web', '2026-12-15 06:39:33', '2026-12-15 06:39:33'),
(73, 'banners.view', 'web', '2026-12-26 03:06:46', '2026-12-26 03:06:46'),
(74, 'banners.create', 'web', '2026-12-26 03:06:46', '2026-12-26 03:06:46'),
(75, 'banners.edit', 'web', '2026-12-26 03:06:46', '2026-12-26 03:06:46'),
(76, 'banners.delete', 'web', '2026-12-26 03:06:47', '2026-12-26 03:06:47'),
(77, 'news.view', 'web', '2026-12-26 03:06:47', '2026-12-26 03:06:47'),
(78, 'news.create', 'web', '2026-12-26 03:06:47', '2026-12-26 03:06:47'),
(79, 'news.edit', 'web', '2026-12-26 03:06:47', '2026-12-26 03:06:47'),
(80, 'news.delete', 'web', '2026-12-26 03:06:47', '2026-12-26 03:06:47');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `roles`
--

TRUNCATE TABLE `roles`;
--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(2, 'Admin', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(3, 'Manager', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36'),
(4, 'Staff', 'web', '2026-12-08 23:56:36', '2026-12-08 23:56:36');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `role_has_permissions`
--

TRUNCATE TABLE `role_has_permissions`;
--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(19, 2),
(23, 2),
(24, 2),
(25, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(42, 2),
(43, 2),
(44, 2),
(45, 2),
(46, 2),
(47, 2),
(48, 2),
(49, 2),
(50, 2),
(51, 2),
(52, 2),
(53, 2),
(54, 2),
(55, 2),
(56, 2),
(57, 2),
(58, 2),
(59, 2),
(60, 2),
(61, 2),
(62, 2),
(63, 2),
(64, 2),
(65, 2),
(66, 2),
(67, 2),
(68, 2),
(69, 2),
(70, 2),
(71, 2),
(72, 2),
(73, 2),
(74, 2),
(75, 2),
(76, 2),
(77, 2),
(78, 2),
(79, 2),
(80, 2),
(1, 3),
(2, 3),
(3, 3),
(4, 3),
(6, 3),
(7, 3),
(9, 3),
(10, 3),
(27, 3),
(28, 3),
(1, 4),
(2, 4),
(4, 4),
(9, 4),
(10, 4),
(27, 4);

-- --------------------------------------------------------

--
-- Table structure for table `schema_entries`
--

DROP TABLE IF EXISTS `schema_entries`;
CREATE TABLE IF NOT EXISTS `schema_entries` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `schema_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `schema_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `placement` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'page',
  `page_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `schema_description` text COLLATE utf8mb4_unicode_ci,
  `schema_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `schema_id` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publisher_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_published` date DEFAULT NULL,
  `date_modified` date DEFAULT NULL,
  `same_as` json DEFAULT NULL,
  `faq_items` json DEFAULT NULL,
  `howto_steps` json DEFAULT NULL,
  `breadcrumb_items` json DEFAULT NULL,
  `additional_properties` json DEFAULT NULL,
  `custom_jsonld` longtext COLLATE utf8mb4_unicode_ci,
  `custom_only` tinyint(1) NOT NULL DEFAULT '0',
  `validation_status` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `validation_messages` json DEFAULT NULL,
  `validated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `schema_entries_schema_type_index` (`schema_type`),
  KEY `schema_entries_page_path_index` (`page_path`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `schema_entries`
--

TRUNCATE TABLE `schema_entries`;
--
-- Dumping data for table `schema_entries`
--

INSERT INTO `schema_entries` (`id`, `schema_name`, `schema_type`, `placement`, `page_path`, `schema_description`, `schema_url`, `schema_id`, `author_name`, `publisher_name`, `image_url`, `date_published`, `date_modified`, `same_as`, `faq_items`, `howto_steps`, `breadcrumb_items`, `additional_properties`, `custom_jsonld`, `custom_only`, `validation_status`, `validation_messages`, `validated_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Laravel', 'WebSite', 'site', NULL, 'Portfolio website.', '/', '#website', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'warnings', '{\"notes\": [], \"errors\": [], \"warnings\": [\"Recommended: add publisher.\"]}', '2026-12-15 05:53:44', 1, '2026-12-15 05:53:44', '2026-12-15 05:53:44'),
(2, 'Hardik Prajapati', 'Person', 'site', NULL, 'Web developer.', '/', '#person', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[{\"key\": \"jobTitle\", \"value\": \"Web Developer\"}]', NULL, 0, 'warnings', '{\"notes\": [\"Profile markup helps search engines connect your identity; it does not guarantee a rich result or knowledge panel.\"], \"errors\": [], \"warnings\": [\"Recommended: add image.\", \"Recommended: add sameAs URLs.\"]}', '2026-12-15 05:53:44', 1, '2026-12-15 05:53:44', '2026-12-15 05:53:44'),
(3, 'About Hardik Prajapati', 'ProfilePage', 'page', '/about', 'Profile of Hardik Prajapati, web developer.', '/about', NULL, 'Hardik Prajapati', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'warnings', '{\"notes\": [\"Profile markup helps search engines connect your identity; it does not guarantee a rich result or knowledge panel.\"], \"errors\": [], \"warnings\": [\"Recommended: add date modified.\"]}', '2026-12-15 05:53:44', 1, '2026-12-15 05:53:44', '2026-12-15 05:53:44');

-- --------------------------------------------------------

--
-- Table structure for table `seo_pages`
--

DROP TABLE IF EXISTS `seo_pages`;
CREATE TABLE IF NOT EXISTS `seo_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` json DEFAULT NULL,
  `focus_keyword` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_keywords` json DEFAULT NULL,
  `search_intent` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_robots` json DEFAULT NULL,
  `meta_author` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_publisher` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_language` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_copyright` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `breadcrumb_title` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_slug` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `custom_meta_tags` json DEFAULT NULL,
  `head_scripts` longtext COLLATE utf8mb4_unicode_ci,
  `max_snippet` int DEFAULT NULL,
  `max_image_preview` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_video_preview` int DEFAULT NULL,
  `canonical_override` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pagination_canonical` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'self',
  `hreflang` json DEFAULT NULL,
  `sitemap_include` tinyint(1) NOT NULL DEFAULT '1',
  `sitemap_priority` decimal(2,1) NOT NULL DEFAULT '0.5',
  `sitemap_changefreq` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seo_pages_page_path_unique` (`page_path`),
  UNIQUE KEY `seo_pages_seo_slug_unique` (`seo_slug`),
  KEY `seo_pages_is_active_sitemap_include_index` (`is_active`,`sitemap_include`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `seo_pages`
--

TRUNCATE TABLE `seo_pages`;
--
-- Dumping data for table `seo_pages`
--

INSERT INTO `seo_pages` (`id`, `page_name`, `page_path`, `seo_title`, `meta_description`, `meta_keywords`, `focus_keyword`, `secondary_keywords`, `search_intent`, `canonical_url`, `meta_robots`, `meta_author`, `meta_publisher`, `meta_language`, `meta_copyright`, `breadcrumb_title`, `seo_slug`, `custom_meta_tags`, `head_scripts`, `max_snippet`, `max_image_preview`, `max_video_preview`, `canonical_override`, `pagination_canonical`, `hreflang`, `sitemap_include`, `sitemap_priority`, `sitemap_changefreq`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Site-wide defaults', '*', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[\"index\", \"follow\"]', NULL, NULL, 'en', NULL, NULL, NULL, NULL, NULL, -1, 'large', -1, NULL, 'self', NULL, 0, 0.5, 'monthly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(2, 'Home', '/', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Home', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 1.0, 'weekly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(3, 'About', '/about', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'About', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.8, 'monthly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(4, 'Services', '/services', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Services', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.9, 'monthly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(5, 'Work', '/work', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Work', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.9, 'weekly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(6, 'Process', '/process', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Process', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.6, 'yearly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(7, 'Resume', '/resume', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Resume', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.6, 'monthly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(8, 'Blog', '/blog', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Blog', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.8, 'daily', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(9, 'FAQ', '/faq', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'FAQ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.5, 'yearly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40'),
(10, 'Contact', '/contact', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Contact', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, 1, 0.7, 'yearly', 1, '2026-12-10 23:20:40', '2026-12-10 23:20:40');

-- --------------------------------------------------------

--
-- Table structure for table `seo_redirects`
--

DROP TABLE IF EXISTS `seo_redirects`;
CREATE TABLE IF NOT EXISTS `seo_redirects` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `redirect_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `source_url` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `redirect_type` smallint UNSIGNED NOT NULL DEFAULT '301',
  `redirect_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `match_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'exact',
  `preserve_query` tinyint(1) NOT NULL DEFAULT '1',
  `case_sensitive` tinyint(1) NOT NULL DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `expires_at` date DEFAULT NULL,
  `hits` bigint UNSIGNED NOT NULL DEFAULT '0',
  `last_accessed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seo_redirects_redirect_status_is_enabled_index` (`redirect_status`,`is_enabled`),
  KEY `seo_redirects_source_url_index` (`source_url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `seo_redirects`
--

TRUNCATE TABLE `seo_redirects`;
-- --------------------------------------------------------

--
-- Table structure for table `seo_redirect_logs`
--

DROP TABLE IF EXISTS `seo_redirect_logs`;
CREATE TABLE IF NOT EXISTS `seo_redirect_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `redirect_id` bigint UNSIGNED DEFAULT NULL,
  `requested_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_code` smallint UNSIGNED NOT NULL,
  `referrer_host` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `seo_redirect_logs_redirect_id_foreign` (`redirect_id`),
  KEY `seo_redirect_logs_status_code_requested_path_index` (`status_code`,`requested_path`),
  KEY `seo_redirect_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `seo_redirect_logs`
--

TRUNCATE TABLE `seo_redirect_logs`;
-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `sessions`
--

TRUNCATE TABLE `sessions`;
--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('HRglhZiB5YoeUFgtj6BVN4cJEREc6gDVKJfOqJm3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJaMER0UWIyNnZYazhWdXpRbXh5RHo5bFd6THlDeEZXa3F1UzlvdWVXIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xXC9sYXJhdmVsXC9oYXJkaWstcG9ydGZvbGlvXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn19', 1798275095);

-- --------------------------------------------------------

--
-- Table structure for table `site_visits`
--

DROP TABLE IF EXISTS `site_visits`;
CREATE TABLE IF NOT EXISTS `site_visits` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `visitor_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visited_on` date NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_visits_visitor_hash_visited_on_unique` (`visitor_hash`,`visited_on`),
  KEY `site_visits_visited_on_index` (`visited_on`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `site_visits`
--

TRUNCATE TABLE `site_visits`;
-- --------------------------------------------------------

--
-- Table structure for table `sxo_pages`
--

DROP TABLE IF EXISTS `sxo_pages`;
CREATE TABLE IF NOT EXISTS `sxo_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_experience_score` tinyint UNSIGNED DEFAULT NULL,
  `target_page_speed` decimal(4,1) DEFAULT NULL,
  `cwv_target` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `desktop_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page_readability` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_readability_score` tinyint UNSIGNED DEFAULT NULL,
  `heading_structure` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `internal_links` json DEFAULT NULL,
  `related_links` json DEFAULT NULL,
  `cta_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_destination` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_goal` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_goal` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_journey` text COLLATE utf8mb4_unicode_ci,
  `image_alt_text` json DEFAULT NULL,
  `accessibility_notes` text COLLATE utf8mb4_unicode_ci,
  `breadcrumb_navigation` tinyint(1) NOT NULL DEFAULT '0',
  `table_of_contents` tinyint(1) NOT NULL DEFAULT '0',
  `lazy_loading` tinyint(1) NOT NULL DEFAULT '0',
  `mobile_friendly_content` tinyint(1) NOT NULL DEFAULT '0',
  `monitor_vitals` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sxo_pages_page_path_unique` (`page_path`),
  KEY `sxo_pages_is_active_monitor_vitals_index` (`is_active`,`monitor_vitals`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `sxo_pages`
--

TRUNCATE TABLE `sxo_pages`;
--
-- Dumping data for table `sxo_pages`
--

INSERT INTO `sxo_pages` (`id`, `page_name`, `page_path`, `page_experience_score`, `target_page_speed`, `cwv_target`, `mobile_status`, `desktop_status`, `page_readability`, `content_readability_score`, `heading_structure`, `internal_links`, `related_links`, `cta_text`, `cta_destination`, `primary_goal`, `secondary_goal`, `user_journey`, `image_alt_text`, `accessibility_notes`, `breadcrumb_navigation`, `table_of_contents`, `lazy_loading`, `mobile_friendly_content`, `monitor_vitals`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Home', '/', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(2, 'About', '/about', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(3, 'Services', '/services', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(4, 'Work', '/work', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(5, 'Process', '/process', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(6, 'Resume', '/resume', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(7, 'Blog', '/blog', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(8, 'FAQ', '/faq', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39'),
(9, 'Contact', '/contact', NULL, NULL, 'good', 'not_started', 'not_started', NULL, NULL, 'unaudited', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, 1, '2026-12-15 05:31:39', '2026-12-15 05:31:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settings` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `users`
--

TRUNCATE TABLE `users`;
--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `designation`, `company_name`, `address`, `bio`, `avatar`, `settings`, `is_active`, `last_login_at`, `last_login_ip`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Hardik Prajapati', 'hardikprajapati8104@gmail.com', '+91 9173307640', 'Chief Administrator', 'Crimson Corporation', 'Corporate Tower, Business District, Mumbai, India', 'Part of the administration team responsible for customer enquiries and operations.', NULL, NULL, 1, '2026-12-26 03:02:30', '127.0.0.1', '2026-12-08 23:56:36', '$2y$12$vVGkFVfXeUTyHhKtlheaJ.pXNcK62fGvZ02TztQdzeQTTk9ZeMrRG', NULL, '2026-12-08 23:56:36', '2026-12-26 03:02:30'),
(2, 'Aarav Mehta', 'manager@example.com', '+91 98765 43210', 'Operations Manager', 'Crimson Corporation', 'Corporate Tower, Business District, Mumbai, India', 'Part of the administration team responsible for customer enquiries and operations.', NULL, NULL, 1, NULL, NULL, '2026-12-08 23:56:36', '$2y$12$ywGqOUfb07nfjIg3j3JxxePH50dezbJwLUbZ/xXX4h56ig8.pzf3S', NULL, '2026-12-08 23:56:37', '2026-12-08 23:56:37'),
(3, 'Diya Sharma', 'staff@example.com', '+91 98765 43210', 'Support Executive', 'Crimson Corporation', 'Corporate Tower, Business District, Mumbai, India', 'Part of the administration team responsible for customer enquiries and operations.', NULL, NULL, 1, NULL, NULL, '2026-12-08 23:56:37', '$2y$12$DmtbTPT4jMVwy8ejxOLZ4eklictEa2fQ.EsD/Ouz/.G3dpZQGbmJ6', NULL, '2026-12-08 23:56:37', '2026-12-08 23:56:37'),
(4, 'Rohan Kapoor', 'administrator@example.com', '+91 98765 43210', 'Administrator', 'Crimson Corporation', 'Corporate Tower, Business District, Mumbai, India', 'Part of the administration team responsible for customer enquiries and operations.', NULL, NULL, 1, NULL, NULL, '2026-12-08 23:56:37', '$2y$12$LlVb5gcNYlpHy8mNoS2We.TbFkNA6so.eXEIQaltYQSNWEtC7fici', NULL, '2026-12-08 23:56:37', '2026-12-08 23:56:37');

-- --------------------------------------------------------

--
-- Table structure for table `web_vitals`
--

DROP TABLE IF EXISTS `web_vitals`;
CREATE TABLE IF NOT EXISTS `web_vitals` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metric` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `device` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` double NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `web_vitals_page_path_metric_created_at_index` (`page_path`,`metric`,`created_at`),
  KEY `web_vitals_created_at_index` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Truncate table before insert `web_vitals`
--

TRUNCATE TABLE `web_vitals`;
--
-- Dumping data for table `web_vitals`
--

INSERT INTO `web_vitals` (`id`, `page_path`, `metric`, `device`, `value`, `created_at`) VALUES
(1, '/', 'lcp', 'desktop', 1944, '2026-12-15 05:56:14'),
(2, '/', 'cls', 'desktop', 0.0014, '2026-12-15 05:56:14'),
(3, '/', 'lcp', 'desktop', 10836, '2026-12-26 02:46:05'),
(4, '/', 'cls', 'desktop', 0, '2026-12-26 02:46:05'),
(5, '/', 'lcp', 'desktop', 1232, '2026-12-26 02:46:22'),
(6, '/', 'inp', 'desktop', 112, '2026-12-26 02:46:22'),
(7, '/', 'cls', 'desktop', 0.0148, '2026-12-26 02:46:22'),
(8, '/contact', 'inp', 'desktop', 80, '2026-12-26 02:46:40'),
(9, '/blog', 'lcp', 'desktop', 5436, '2026-12-26 02:46:48'),
(10, '/blog', 'inp', 'desktop', 64, '2026-12-26 02:46:48'),
(11, '/blog', 'cls', 'desktop', 0, '2026-12-26 02:46:48'),
(12, '/contact', 'lcp', 'desktop', 7876, '2026-12-26 02:46:58'),
(13, '/contact', 'inp', 'desktop', 80, '2026-12-26 02:46:58'),
(14, '/contact', 'cls', 'desktop', 0, '2026-12-26 02:46:58'),
(15, '/resume', 'lcp', 'desktop', 1828, '2026-12-26 02:47:02'),
(16, '/resume', 'inp', 'desktop', 56, '2026-12-26 02:47:02'),
(17, '/resume', 'cls', 'desktop', 0, '2026-12-26 02:47:02'),
(18, '/faq', 'lcp', 'desktop', 1596, '2026-12-26 02:47:05'),
(19, '/faq', 'inp', 'desktop', 64, '2026-12-26 02:47:05'),
(20, '/faq', 'cls', 'desktop', 0, '2026-12-26 02:47:05'),
(21, '/process', 'lcp', 'desktop', 2696, '2026-12-26 02:47:10'),
(22, '/process', 'inp', 'desktop', 64, '2026-12-26 02:47:10'),
(23, '/process', 'cls', 'desktop', 0, '2026-12-26 02:47:10'),
(24, '/process', 'lcp', 'desktop', 392, '2026-12-26 02:47:12'),
(25, '/process', 'cls', 'desktop', 0, '2026-12-26 02:47:12'),
(26, '/', 'lcp', 'desktop', 464, '2026-12-26 02:53:29'),
(27, '/', 'cls', 'desktop', 0.0146, '2026-12-26 02:53:29'),
(28, '/', 'lcp', 'desktop', 1384, '2026-12-26 03:12:01'),
(29, '/', 'inp', 'desktop', 96, '2026-12-26 03:12:01'),
(30, '/', 'cls', 'desktop', 0.0014, '2026-12-26 03:12:01'),
(31, '/blog', 'inp', 'desktop', 72, '2026-12-26 03:12:08'),
(32, '/about', 'lcp', 'desktop', 1708, '2026-12-26 03:12:12'),
(33, '/about', 'inp', 'desktop', 48, '2026-12-26 03:12:12'),
(34, '/about', 'cls', 'desktop', 0, '2026-12-26 03:12:12'),
(35, '/process', 'lcp', 'desktop', 1352, '2026-12-26 03:12:15'),
(36, '/process', 'inp', 'desktop', 64, '2026-12-26 03:12:15'),
(37, '/process', 'cls', 'desktop', 0, '2026-12-26 03:12:15'),
(38, '/contact', 'inp', 'desktop', 80, '2026-12-26 03:19:52');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `banners`
--
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_news_id_foreign` FOREIGN KEY (`news_id`) REFERENCES `news` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seo_redirect_logs`
--
ALTER TABLE `seo_redirect_logs`
  ADD CONSTRAINT `seo_redirect_logs_redirect_id_foreign` FOREIGN KEY (`redirect_id`) REFERENCES `seo_redirects` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
