-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 09:54 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `personal_portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','editor') NOT NULL DEFAULT 'admin',
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `email`, `password`, `role`, `profile_image`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Tariku IBSA', 'yesok', 'tarikuibsa2021@gmail.com', '$2y$10$Xs35KDXNPJeXcaGyYAX1MeQP1V1AMeUfhy7BI/VyTsgHaXH4Eapni', 'super_admin', NULL, 'active', '2026-12-01 05:46:20', '2026-11-29 22:04:48', '2026-12-01 08:46:20');

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--

CREATE TABLE `admin_activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_name` varchar(120) NOT NULL,
  `action` varchar(80) NOT NULL,
  `description` varchar(500) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_activity_logs`
--

INSERT INTO `admin_activity_logs` (`id`, `admin_id`, `admin_name`, `action`, `description`, `entity_type`, `entity_id`, `created_at`) VALUES
(2, 1, 'Tariku', 'content.create', 'Created project: 7rrr', 'content', 30, '2026-11-30 12:26:28'),
(55, 1, 'Tariku', 'content.create', 'Created story: fffffff', 'content', 31, '2026-11-30 12:29:44'),
(56, 1, 'Tariku', 'content.delete', 'Deleted content item #15', 'content', 15, '2026-11-30 12:29:53'),
(57, 1, 'Tariku', 'settings.social_update', 'Updated social profile links', 'settings', NULL, '2026-11-30 12:36:48'),
(58, 1, 'Tariku', 'content.create', 'Created about: rrrrtttt', 'content', 36, '2026-11-30 12:46:15'),
(59, 1, 'Tariku', 'auth.login', 'Administrator signed in', '', NULL, '2026-11-30 12:51:36'),
(60, 1, 'Tariku', 'content.create', 'Created project: 45444', 'content', 38, '2026-11-30 12:54:14'),
(61, 1, 'Tariku', 'content.create', 'Created story: eeeeeee', 'content', 39, '2026-11-30 12:58:35'),
(62, 1, 'Tariku', 'auth.login', 'Administrator signed in', '', NULL, '2026-11-30 19:19:48'),
(63, 1, 'Tariku', 'content.create', 'Created blog: ddddddddddddddddddd', 'content', 40, '2026-11-30 19:23:50'),
(64, 1, 'Tariku', 'settings.profile_image_update', 'Updated the public profile photo.', 'settings', NULL, '2026-11-30 20:33:35'),
(65, 1, 'Tariku', 'settings.profile_image_update', 'Updated the public profile photo.', 'settings', NULL, '2026-11-30 20:42:08'),
(66, 1, 'Tariku', 'settings.profile_update', 'Updated public website profile details.', 'settings', NULL, '2026-11-30 20:48:48'),
(67, 1, 'Tariku', 'settings.profile_update', 'Updated public website profile details.', 'settings', NULL, '2026-11-30 20:49:08'),
(68, 1, 'Tariku', 'settings.profile_image_update', 'Updated the public profile photo.', 'settings', NULL, '2026-11-30 20:50:07'),
(69, 1, 'Tariku', 'forum.moderate_topic', 'Published forum topic #2', 'forum_topic', 2, '2026-11-30 21:08:18'),
(70, 1, 'Tariku', 'auth.login', 'Administrator signed in', '', NULL, '2026-11-30 21:14:54'),
(71, 1, 'Tariku', 'blog.comment.approve', 'Approved blog comment #1', 'blog_comment', 1, '2026-11-30 21:29:08'),
(72, 1, 'Tariku', 'profile.update', 'Updated administrator profile details.', 'admin', 1, '2026-11-30 21:46:33'),
(73, 1, 'Tariku', 'profile.update', 'Updated administrator profile details.', 'admin', 1, '2026-11-30 21:48:03'),
(74, 1, 'Tariku', 'settings.profile_update', 'Updated public website profile details.', 'settings', NULL, '2026-11-30 21:48:55'),
(75, 1, 'Tariku', 'settings.profile_update', 'Updated public website profile details.', 'settings', NULL, '2026-11-30 21:49:07'),
(76, 1, 'Tariku', 'content.create', 'Created award: ok', 'content', 41, '2026-11-30 21:51:23'),
(77, 1, 'Tariku', 'auth.login', 'Administrator signed in', '', NULL, '2026-12-01 06:35:07'),
(78, 1, 'Tariku', 'settings.social_update', 'Updated social profile links', 'settings', NULL, '2026-12-01 06:35:59'),
(79, 1, 'Tariku', 'content.create', 'Created testimonial: wdddddddddddddddddddd', 'content', 42, '2026-12-01 06:38:36'),
(80, 1, 'Tariku', 'content.publish', 'Published content item #42', 'content', 42, '2026-12-01 06:41:30'),
(81, 1, 'Tariku IBSA', 'profile.update', 'Updated administrator profile details.', 'admin', 1, '2026-12-01 07:31:34'),
(82, 1, 'Tariku IBSA', 'profile.update', 'Updated administrator profile details.', 'admin', 1, '2026-12-01 07:31:54'),
(83, 1, 'Tariku IBSA', 'auth.login', 'Administrator signed in', '', NULL, '2026-12-01 07:45:01'),
(84, 1, 'Tariku IBSA', 'backup.download', 'Downloaded a database table backup (25 tables).', 'database', NULL, '2026-12-01 07:53:54'),
(85, 1, 'Tariku IBSA', 'file_wallet.upload', 'Uploaded Foundation of Education -To Students New 2019 E.C.pptx to the admin file wallet.', 'admin_file_wallet_file', 2, '2026-12-01 08:00:09'),
(86, 1, 'Tariku IBSA', 'file_wallet.upload', 'Uploaded download.jpg to the admin file wallet.', 'admin_file_wallet_file', 3, '2026-12-01 08:00:24'),
(87, 1, 'Tariku IBSA', 'tag.create', 'Created tag: Tariku', 'tag', 1, '2026-12-01 08:09:30'),
(88, 1, 'Tariku IBSA', 'settings.profile_update', 'Updated public website profile details.', 'settings', NULL, '2026-12-01 08:13:35'),
(89, 1, 'Tariku IBSA', 'settings.profile_image_update', 'Updated the public profile photo.', 'settings', NULL, '2026-12-01 08:13:58'),
(90, 1, 'Tariku IBSA', 'profile.update', 'Updated administrator profile details.', 'admin', 1, '2026-12-01 08:25:14'),
(91, 1, 'Tariku IBSA', 'settings.maintenance_disable', 'Disabled public website maintenance mode.', 'settings', NULL, '2026-12-01 08:27:55'),
(92, 1, 'Tariku IBSA', 'settings.general_update', 'Updated general public website settings.', 'settings', NULL, '2026-12-01 08:31:32'),
(93, 1, 'Tariku IBSA', 'ai.languages.update', 'Updated AI assistant language settings.', 'ai', NULL, '2026-12-01 08:38:26'),
(94, 1, 'Tariku IBSA', 'auth.login', 'Administrator signed in', '', NULL, '2026-12-01 08:46:20');

-- --------------------------------------------------------

--
-- Table structure for table `admin_file_wallet_files`
--

CREATE TABLE `admin_file_wallet_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `file_extension` varchar(12) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `mime_type` varchar(127) NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_file_wallet_files`
--

INSERT INTO `admin_file_wallet_files` (`id`, `original_name`, `stored_name`, `file_extension`, `mime_type`, `file_size`, `uploaded_by`, `uploaded_at`) VALUES
(2, 'Foundation of Education -To Students New 2019 E.C.pptx', '67a9d27e64a44ae0ef08e9c1d75856f6.pptx', 'pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 260263, 1, '2026-12-01 08:00:09'),
(3, 'download.jpg', '5c9807fafe9e67dd6c354c374683c9ca.jpg', 'jpg', 'image/jpeg', 7568, 1, '2026-12-01 08:00:24');

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_resets`
--

CREATE TABLE `admin_password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` varchar(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_conversations`
--

CREATE TABLE `ai_conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` varchar(190) NOT NULL,
  `visitor_name` varchar(150) DEFAULT NULL,
  `visitor_email` varchar(190) DEFAULT NULL,
  `language` varchar(20) DEFAULT 'en',
  `status` enum('active','closed','flagged') NOT NULL DEFAULT 'active',
  `started_at` timestamp NULL DEFAULT current_timestamp(),
  `last_activity` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_faq`
--

CREATE TABLE `ai_faq` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` text NOT NULL,
  `answer` longtext NOT NULL,
  `language` varchar(20) DEFAULT 'en',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_faqs`
--

CREATE TABLE `ai_faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` longtext NOT NULL,
  `language` varchar(20) NOT NULL DEFAULT 'en',
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ai_faqs`
--

INSERT INTO `ai_faqs` (`id`, `question`, `answer`, `language`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(3, 'trrrr', 'rt', 'en', 'published', 0, '2026-11-30 08:35:49', '2026-11-30 08:35:49');

-- --------------------------------------------------------

--
-- Table structure for table `ai_messages`
--

CREATE TABLE `ai_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender` enum('user','assistant','system') NOT NULL,
  `message` longtext NOT NULL,
  `tokens_used` int(10) UNSIGNED DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_message_feedback`
--

CREATE TABLE `ai_message_feedback` (
  `message_id` bigint(20) UNSIGNED NOT NULL,
  `rating` enum('helpful','not_helpful') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_settings`
--

CREATE TABLE `ai_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(150) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ai_settings`
--

INSERT INTO `ai_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'ai_enabled', '1', '2026-11-28 19:48:59'),
(2, 'ai_name', 'Portfolio Assistant', '2026-11-28 19:48:59'),
(3, 'welcome_message', 'Hello! Welcome to my portfolio. How can I help you?', '2026-11-28 19:48:59'),
(4, 'ai_language', 'auto', '2026-11-28 19:48:59'),
(5, 'ai_model', '', '2026-11-28 19:48:59'),
(6, 'max_tokens', '500', '2026-11-28 19:48:59'),
(7, 'temperature', '0.7', '2026-11-28 19:48:59');

-- --------------------------------------------------------

--
-- Table structure for table `analytics`
--

CREATE TABLE `analytics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(100) NOT NULL,
  `page_url` varchar(500) DEFAULT NULL,
  `visitor_id` varchar(190) DEFAULT NULL,
  `ip_hash` varchar(255) DEFAULT NULL,
  `device_type` varchar(50) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `analytics_daily_page_views`
--

CREATE TABLE `analytics_daily_page_views` (
  `view_date` date NOT NULL,
  `page_path` varchar(255) NOT NULL,
  `referrer_host` varchar(255) NOT NULL DEFAULT '',
  `view_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `analytics_daily_page_views`
--

INSERT INTO `analytics_daily_page_views` (`view_date`, `page_path`, `referrer_host`, `view_count`, `updated_at`) VALUES
('2026-12-01', '/personal-website/about.php', '', 1, '2026-12-01 08:14:43'),
('2026-12-01', '/personal-website/contact.php', '', 1, '2026-12-01 08:14:32'),
('2026-12-01', '/personal-website/index.php', '', 6, '2026-12-01 08:28:35');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content_id` bigint(20) UNSIGNED NOT NULL,
  `author_name` varchar(80) NOT NULL,
  `body` text NOT NULL,
  `status` enum('pending','published','rejected') NOT NULL DEFAULT 'pending',
  `moderated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `moderated_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`id`, `content_id`, `author_name`, `body`, `status`, `moderated_by`, `moderated_at`, `created_at`) VALUES
(1, 40, 't554ttttttrtr', ';;;;;;;;;;[[[[[[', 'published', 1, '2026-11-30 18:29:08', '2026-11-30 21:28:59');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Web Development', 'web-development', 'Web development projects and content.', 'active', '2026-11-28 19:48:59', '2026-11-28 19:48:59'),
(2, 'Technology', 'technology', 'Technology related articles and stories.', 'active', '2026-11-28 19:48:59', '2026-11-28 19:48:59'),
(3, 'Education', 'education', 'Educational background and achievements.', 'active', '2026-11-28 19:48:59', '2026-11-28 19:48:59'),
(4, 'Personal Journey', 'personal-journey', 'Personal stories and experiences.', 'active', '2026-11-28 19:48:59', '2026-11-28 19:48:59'),
(5, 'Design', 'design', 'Design and creative projects.', 'active', '2026-11-28 19:48:59', '2026-11-28 19:48:59');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `comment` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contents`
--

CREATE TABLE `contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contents`
--

INSERT INTO `contents` (`id`, `category_id`, `type`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `video_url`, `organization`, `position`, `start_date`, `end_date`, `is_current`, `sort_order`, `is_featured`, `status`, `seo_title`, `seo_description`, `published_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(20, NULL, 'story', 'dsgs', 'yaaad', 'dddas', 'adddddddddd', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:11:56', '2026-11-30 12:11:56'),
(21, NULL, 'service', 'rwwwwwwwwwwwwwwwwwww', 'grssss111', 'aaasssss', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:13:06', '2026-11-30 12:13:06'),
(22, NULL, 'blog', 'dfffffffffffffff', 'dfffffffffffff', 'dfffffff', 'df', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:14:13', '2026-11-30 12:14:13'),
(23, NULL, 'experience', 'rddddddddde', 'eeeeeeeeeeeeeeeeeee', 'errr', 'errrr', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:14:39', '2026-11-30 12:14:39'),
(24, NULL, 'certificate', 'sfdsfdsfdsfdsfdsfdsfdsfdsfdsfdsfd', 'fdssssssdfss', 'fdddsfsdsdsdsdsdsdsdsdsdsdsdsd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:15:05', '2026-11-30 12:15:05'),
(25, NULL, 'blog', 'sdggggggg', 'sdgggggggggg', 'dgsss', 'sdgggggggggggg', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:15:30', '2026-11-30 12:15:30'),
(26, NULL, 'certificate', 'cvvvvvvvvvvv', 'fffddddd', 'ddddddddddddddd', 'dfsssssssssssssssss', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:16:00', '2026-11-30 12:16:00'),
(27, NULL, '', 'yrrrrrrrrrrrrrrrr', 'yyyyyyyyyyyyyyyyyt', 'tyyyyyyyyyyyy', 'yrrrrrrr', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:16:22', '2026-11-30 12:25:01'),
(28, NULL, 'education', 'dssssssssssssss', 'dsasasasasasasasasasa', 'dasssssss', 'daaaaaaa', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:16:51', '2026-11-30 12:16:51'),
(29, NULL, 'skill', 'gdffffffffffffff', 'fgddddddddddddddddd', 'gfddddd', 'gfddd', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:19:18', '2026-11-30 12:19:18'),
(30, NULL, 'project', '7rrr', 'rrrrrrrrrrrrrrrrrrrrrrr', 'rrrrrrrrrrrrrr', 'rrrrrrrrrrrrrrrrr7', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:26:28', '2026-11-30 12:26:28'),
(31, NULL, 'story', 'fffffff', 'rrrrrrrrrrrrrrraaaaaaaaaa', 'ffftg', 'fffffff', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:29:44', '2026-11-30 12:29:44'),
(36, NULL, 'about', 'rrrrtttt', 'rtrtrtrtrtrtrtrtrtrtrt', 'rttttttttt', 'trerererererere', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:46:15', '2026-11-30 12:46:15'),
(38, NULL, 'project', '45444', '45444', '545454545454545454545454', '4343434343434343434343', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:54:14', '2026-11-30 12:54:14'),
(39, NULL, 'story', 'eeeeeee', 'eeeeeeeeeeeeeeeeeeetee', 'eeeeeeeeeeee', 'eeeeeqw', 'uploads/content/81684a2fecdc08b56a0cd64b72dc3547.jpg', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 12:58:35', '2026-11-30 12:58:35'),
(40, NULL, 'blog', 'ddddddddddddddddddd', 'dddd', 'aaaaaaaaaaa', 'aaaaaaaaaaaaaaaaaaazzzzzzzzzzzzzzz', 'uploads/content/1b5c4bd525ca429162cd1aa842c66999.jpg', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 19:23:49', '2026-11-30 19:23:49'),
(41, NULL, 'award', 'ok', 'eeeeeeeeeeeeeeeeeee121', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-11-30 21:51:23', '2026-11-30 21:51:23'),
(42, NULL, 'testimonial', 'wdddddddddddddddddddd', 'wdwwwwwwwwwwwwww', 'dwwwwwwwww', 'dwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwww', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 'published', NULL, NULL, NULL, NULL, '2026-12-01 06:38:36', '2026-12-01 06:41:30');

-- --------------------------------------------------------

--
-- Table structure for table `content_tags`
--

CREATE TABLE `content_tags` (
  `content_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forum_replies`
--

CREATE TABLE `forum_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topic_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `author_name` varchar(80) NOT NULL,
  `status` enum('pending','published','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forum_topics`
--

CREATE TABLE `forum_topics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `body` text NOT NULL,
  `author_name` varchar(80) NOT NULL,
  `status` enum('pending','published','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forum_topics`
--

INSERT INTO `forum_topics` (`id`, `title`, `body`, `author_name`, `status`, `created_at`) VALUES
(2, 'rtrrttttttttttttttttttttrrrgg', 'rtrttttrdffffffffffffffffffffffffff', 't554ttttttrtr', 'published', '2026-11-30 20:09:58');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT 0,
  `alt_text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied','archived') NOT NULL DEFAULT 'unread',
  `ip_hash` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `status`, `ip_hash`, `created_at`) VALUES
(2, 'tar', 'wwwew@gmail.com', 'kkkkkkkkkkkkkkk', 'kkkkkkkkkkkkk', 'unread', NULL, '2026-11-30 07:28:52'),
(3, 'Tariku', 'tarikuibsa2021@gmail.com', 'kkkkkkkkkkkkkkk', 'wwwwwwwwwwwqqqqqqqq', 'unread', NULL, '2026-11-30 21:54:12');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `created_at`) VALUES
(1, 'tarikuibsa2021@gmail.com', '2026-12-01 07:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(150) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site_name', 'My Personal Portfolio', '2026-11-28 19:48:59'),
(2, 'owner_name', 'Your Name: TARIKU Ibsa', '2026-11-30 21:48:55'),
(3, 'profession', 'Full Stack Web Developer', '2026-11-28 19:48:59'),
(4, 'hero_title', 'Building Digital Experiences That Matter.', '2026-11-28 19:48:59'),
(5, 'hero_subtitle', 'I create modern, creative, and user-friendly digital solutions.', '2026-11-30 21:48:55'),
(6, 'about_text', 'nu qunnamaa', '2026-12-01 08:13:35'),
(7, 'profile_image', 'uploads/profile/32ea585d3510b53a67bc923bf9aca862.jpg', '2026-12-01 08:13:58'),
(8, 'email', 'tarikuibsa2021@gmail.com', '2026-11-30 21:48:55'),
(9, 'phone', '', '2026-11-28 19:48:59'),
(10, 'location', 'Ethiopia/oromia', '2026-12-01 08:13:35'),
(11, 'facebook', 'https://tarikuibsa.com', '2026-11-30 12:36:47'),
(12, 'telegram', 'https://@tariku15', '2026-12-01 06:35:59'),
(13, 'linkedin', '', '2026-11-28 19:48:59'),
(14, 'github', '', '2026-11-28 19:48:59'),
(15, 'short_bio', 'Creative developer and technology enthusiast.', '2026-11-28 19:48:59'),
(16, 'footer_text', 'All Rights Reserved.', '2026-11-28 19:48:59'),
(79, 'instagram', '', '2026-12-01 06:35:58'),
(83, 'youtube', '', '2026-12-01 06:35:59'),
(84, 'x', '', '2026-12-01 06:35:59'),
(85, 'tiktok', '', '2026-12-01 06:35:59'),
(86, 'whatsapp', '', '2026-12-01 06:35:59'),
(87, 'pinterest', '', '2026-12-01 06:35:59'),
(88, 'discord', '', '2026-12-01 06:35:59'),
(89, 'reddit', '', '2026-12-01 06:35:59'),
(90, 'twitch', '', '2026-12-01 06:35:59'),
(91, 'medium', '', '2026-12-01 06:35:59'),
(92, 'behance', '', '2026-12-01 06:35:59'),
(93, 'dribbble', '', '2026-12-01 06:35:59'),
(103, 'maintenance_enabled', '0', '2026-12-01 08:27:55'),
(104, 'maintenance_message', 'The website is temporarily unavailable while we make improvements. Please check back soon.', '2026-12-01 08:27:55'),
(112, 'ai_default_language', 'en', '2026-12-01 08:38:26'),
(113, 'ai_enabled_languages', '[\"en\",\"am\",\"ar\",\"fr\",\"de\",\"es\",\"zh-CN\"]', '2026-12-01 08:38:26');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `status` enum('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
  `subscribed_at` timestamp NULL DEFAULT current_timestamp(),
  `unsubscribed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'Tariku', 'fdssssssdfss', '2026-12-01 08:09:30');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `client_position` varchar(150) DEFAULT NULL,
  `company` varchar(150) DEFAULT NULL,
  `client_image` varchar(255) DEFAULT NULL,
  `testimonial` text NOT NULL,
  `rating` tinyint(3) UNSIGNED DEFAULT 5,
  `status` enum('pending','published','hidden') NOT NULL DEFAULT 'pending',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_activity_logs_created_at` (`created_at`),
  ADD KEY `admin_activity_logs_admin_created_at` (`admin_id`,`created_at`),
  ADD KEY `admin_activity_logs_action_created_at` (`action`,`created_at`);

--
-- Indexes for table `admin_file_wallet_files`
--
ALTER TABLE `admin_file_wallet_files`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_file_wallet_stored_name` (`stored_name`),
  ADD KEY `admin_file_wallet_uploaded_at` (`uploaded_at`),
  ADD KEY `admin_file_wallet_uploaded_by` (`uploaded_by`);

--
-- Indexes for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_password_resets_token_hash` (`token_hash`),
  ADD KEY `admin_password_resets_admin_created_at` (`admin_id`,`created_at`),
  ADD KEY `admin_password_resets_expires_at` (`expires_at`);

--
-- Indexes for table `ai_conversations`
--
ALTER TABLE `ai_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ai_session` (`session_id`),
  ADD KEY `idx_ai_status` (`status`),
  ADD KEY `idx_ai_started` (`started_at`);

--
-- Indexes for table `ai_faq`
--
ALTER TABLE `ai_faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ai_faqs`
--
ALTER TABLE `ai_faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ai_faqs_status_sort_order` (`status`,`sort_order`),
  ADD KEY `ai_faqs_updated_at` (`updated_at`);

--
-- Indexes for table `ai_messages`
--
ALTER TABLE `ai_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ai_messages_conversation` (`conversation_id`),
  ADD KEY `idx_ai_messages_created` (`created_at`);

--
-- Indexes for table `ai_message_feedback`
--
ALTER TABLE `ai_message_feedback`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `ai_settings`
--
ALTER TABLE `ai_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `analytics`
--
ALTER TABLE `analytics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_analytics_event` (`event_type`),
  ADD KEY `idx_analytics_created` (`created_at`);

--
-- Indexes for table `analytics_daily_page_views`
--
ALTER TABLE `analytics_daily_page_views`
  ADD PRIMARY KEY (`view_date`,`page_path`,`referrer_host`),
  ADD KEY `analytics_daily_page_views_page_date` (`page_path`,`view_date`),
  ADD KEY `analytics_daily_page_views_date` (`view_date`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_comments_content_status_created` (`content_id`,`status`,`created_at`),
  ADD KEY `blog_comments_status_created` (`status`,`created_at`),
  ADD KEY `fk_blog_comments_moderator` (`moderated_by`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comments_content` (`content_id`),
  ADD KEY `fk_comments_parent` (`parent_id`),
  ADD KEY `idx_comments_status` (`status`);

--
-- Indexes for table `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_contents_category` (`category_id`),
  ADD KEY `idx_contents_type` (`type`),
  ADD KEY `idx_contents_status` (`status`),
  ADD KEY `idx_contents_created` (`created_at`),
  ADD KEY `idx_contents_published` (`published_at`),
  ADD KEY `idx_contents_featured` (`is_featured`);

--
-- Indexes for table `content_tags`
--
ALTER TABLE `content_tags`
  ADD PRIMARY KEY (`content_id`,`tag_id`),
  ADD KEY `fk_content_tags_tag` (`tag_id`);

--
-- Indexes for table `forum_replies`
--
ALTER TABLE `forum_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forum_replies_topic_status_created_at` (`topic_id`,`status`,`created_at`);

--
-- Indexes for table `forum_topics`
--
ALTER TABLE `forum_topics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forum_topics_status_created_at` (`status`,`created_at`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_media_admin` (`admin_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_messages_status` (`status`),
  ADD KEY `idx_messages_created` (`created_at`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscribers_email_unique` (`email`),
  ADD KEY `newsletter_subscribers_created_at` (`created_at`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `admin_file_wallet_files`
--
ALTER TABLE `admin_file_wallet_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ai_conversations`
--
ALTER TABLE `ai_conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ai_faq`
--
ALTER TABLE `ai_faq`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ai_faqs`
--
ALTER TABLE `ai_faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ai_messages`
--
ALTER TABLE `ai_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ai_settings`
--
ALTER TABLE `ai_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `analytics`
--
ALTER TABLE `analytics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contents`
--
ALTER TABLE `contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `forum_replies`
--
ALTER TABLE `forum_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forum_topics`
--
ALTER TABLE `forum_topics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ai_messages`
--
ALTER TABLE `ai_messages`
  ADD CONSTRAINT `fk_ai_messages_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `ai_conversations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ai_message_feedback`
--
ALTER TABLE `ai_message_feedback`
  ADD CONSTRAINT `fk_ai_message_feedback_message` FOREIGN KEY (`message_id`) REFERENCES `ai_messages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `fk_blog_comments_content` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_blog_comments_moderator` FOREIGN KEY (`moderated_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comments_content` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_parent` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contents`
--
ALTER TABLE `contents`
  ADD CONSTRAINT `fk_contents_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `content_tags`
--
ALTER TABLE `content_tags`
  ADD CONSTRAINT `fk_content_tags_content` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_content_tags_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `forum_replies`
--
ALTER TABLE `forum_replies`
  ADD CONSTRAINT `fk_forum_replies_topic` FOREIGN KEY (`topic_id`) REFERENCES `forum_topics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `fk_media_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
