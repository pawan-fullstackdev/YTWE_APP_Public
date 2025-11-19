-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 19, 2025 at 03:12 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yogan`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `instructor_id` bigint UNSIGNED NOT NULL,
  `duration` int NOT NULL COMMENT 'Duration in minutes',
  `level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'beginner',
  `price` decimal(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `description`, `instructor_id`, `duration`, `level`, `price`, `created_at`, `updated_at`) VALUES
(1, 'Morning Vinyasa Flow', 'Energizing flow to start your day with breath-synchronized movement', 2, 60, 'Intermediate', 15.00, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(2, 'Gentle Hatha Yoga', 'Slow-paced practice focusing on basic postures and relaxation', 2, 75, 'Beginner', 12.00, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(3, 'Power Yoga', 'Fast-paced, fitness-based approach to vinyasa-style yoga', 2, 90, 'Advanced', 20.00, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(4, 'Yin Yoga', 'Meditative practice with longer-held passive poses', 2, 60, 'All Levels', 15.00, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(5, 'Hot Yoga', 'Yoga practice in a heated room to increase flexibility', 2, 60, 'Intermediate', 18.00, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(6, 'Hatha Yoga', 'A traditional form of yoga that focuses on physical postures and breathing techniques.', 13, 60, 'Beginner', 25.00, '2025-11-07 06:10:36', '2025-11-07 06:10:36');

-- --------------------------------------------------------

--
-- Table structure for table `class_schedules`
--

CREATE TABLE `class_schedules` (
  `id` bigint UNSIGNED NOT NULL,
  `class_id` bigint UNSIGNED NOT NULL,
  `instructor_id` bigint UNSIGNED NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `recurring` tinyint(1) NOT NULL DEFAULT '0',
  `day_of_week` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_schedules`
--

INSERT INTO `class_schedules` (`id`, `class_id`, `instructor_id`, `start_time`, `end_time`, `recurring`, `day_of_week`, `created_at`, `updated_at`) VALUES
(3, 1, 13, '2025-11-10 08:00:00', '2025-11-10 09:00:00', 0, '1', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(4, 1, 13, '2025-11-10 17:30:00', '2025-11-10 18:30:00', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(5, 1, 13, '2025-11-11 08:00:00', '2025-11-11 09:00:00', 0, '2', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(6, 1, 13, '2025-11-12 08:00:00', '2025-11-12 09:00:00', 0, '3', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(7, 1, 13, '2025-11-12 17:30:00', '2025-11-12 18:30:00', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(8, 1, 13, '2025-11-13 08:00:00', '2025-11-13 09:00:00', 0, '4', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(9, 1, 13, '2025-11-14 08:00:00', '2025-11-14 09:00:00', 0, '5', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(10, 1, 13, '2025-11-14 17:30:00', '2025-11-14 18:30:00', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(11, 1, 13, '2025-11-17 08:00:00', '2025-11-17 09:00:00', 0, '1', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(12, 1, 13, '2025-11-17 17:30:00', '2025-11-17 18:30:00', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(13, 1, 13, '2025-11-18 08:00:00', '2025-11-18 09:00:00', 0, '2', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(14, 1, 13, '2025-11-19 08:00:00', '2025-11-19 09:00:00', 0, '3', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(15, 1, 13, '2025-11-19 17:30:00', '2025-11-19 18:30:00', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(16, 1, 13, '2025-11-20 08:00:00', '2025-11-20 09:00:00', 0, '4', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(17, 1, 13, '2025-11-21 08:00:00', '2025-11-21 09:00:00', 0, '5', '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(18, 1, 13, '2025-11-21 17:30:00', '2025-11-21 18:30:00', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19');

-- --------------------------------------------------------

--
-- Table structure for table `class_schedule_user`
--

CREATE TABLE `class_schedule_user` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `class_schedule_id` bigint UNSIGNED NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `attended` tinyint(1) NOT NULL DEFAULT '0',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_schedule_user`
--

INSERT INTO `class_schedule_user` (`id`, `user_id`, `class_schedule_id`, `enrolled_at`, `attended`, `notes`, `created_at`, `updated_at`) VALUES
(1, 17, 3, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(2, 16, 3, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(3, 7, 3, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(4, 14, 4, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(5, 4, 5, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(6, 18, 5, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(7, 15, 5, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(8, 6, 6, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(9, 6, 7, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(10, 3, 7, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(11, 18, 8, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(12, 11, 8, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(13, 15, 8, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(14, 8, 8, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(15, 5, 8, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(16, 6, 9, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(17, 12, 9, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(18, 14, 9, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(19, 11, 9, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(20, 17, 9, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(21, 6, 10, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(22, 3, 10, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(23, 8, 10, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(24, 18, 10, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(25, 10, 11, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(26, 17, 11, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(27, 15, 12, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(28, 14, 12, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(29, 6, 12, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(30, 7, 13, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(31, 4, 13, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(32, 17, 14, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(33, 12, 14, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(34, 11, 15, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(35, 11, 16, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(36, 18, 17, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(37, 8, 17, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(38, 11, 17, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(39, 14, 18, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19'),
(40, 17, 18, '2025-11-07 11:41:19', 0, NULL, '2025-11-07 06:11:19', '2025-11-07 06:11:19');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meeting_attendances`
--

CREATE TABLE `meeting_attendances` (
  `id` bigint UNSIGNED NOT NULL,
  `zoom_meeting_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `zoom_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_participant_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_registrant_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_time` datetime DEFAULT NULL,
  `leave_time` datetime DEFAULT NULL,
  `duration` int NOT NULL DEFAULT '0',
  `status` enum('invited','joined','absent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'invited',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meeting_attendances`
--

INSERT INTO `meeting_attendances` (`id`, `zoom_meeting_id`, `user_id`, `zoom_email`, `zoom_name`, `zoom_participant_id`, `zoom_user_id`, `zoom_registrant_id`, `join_time`, `leave_time`, `duration`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(46, 57, NULL, 'yogatimewithprachi@gmail.com', 'YogaTime With Prachi', 'QSxTJGs_ST6ikx9d7Sgq1w', '16778240', NULL, '2025-11-15 06:46:40', '2025-11-15 08:09:20', 4960, 'joined', NULL, '2025-11-15 17:32:20', '2025-11-15 18:05:56'),
(47, 56, NULL, 'yogatimewithprachi@gmail.com', 'YogaTime With Prachi', 'QSxTJGs_ST6ikx9d7Sgq1w', '16778240', NULL, '2025-11-14 16:16:02', '2025-11-14 16:53:29', 2247, 'joined', NULL, '2025-11-15 17:33:23', '2025-11-15 18:20:16'),
(48, 57, NULL, NULL, 'Prachi Kapte', 'guest-9498c8feafa6791d33fab92bdcd1456a', '16781312', NULL, '2025-11-15 06:47:56', '2025-11-15 08:11:57', 5041, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(49, 57, NULL, NULL, 'Lalitha', 'guest-bd4520fed1c980a3a22c420bba37accf', '16782336', NULL, '2025-11-15 06:55:34', '2025-11-15 08:09:12', 4418, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(50, 57, NULL, NULL, 'Ankita Choudhury', 'guest-fb81dd196e4a0d3d1fdb8b6a33548231', '16783360', NULL, '2025-11-15 06:58:10', '2025-11-15 08:09:13', 4263, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(51, 57, NULL, NULL, 'Hemant', 'guest-33d4db0a8dc4f29a42b5f3d6669406e7', '16784384', NULL, '2025-11-15 06:59:47', '2025-11-15 08:09:16', 4169, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(52, 57, NULL, NULL, 'Anshu', 'guest-0ee758e027c70fc3f430f01bb20387a5', '16785408', NULL, '2025-11-15 07:01:11', '2025-11-15 08:09:16', 4085, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(53, 57, NULL, NULL, 'Ashish Chugh', 'guest-7c1c94749c02d32df5152b4a5a1e08aa', '16786432', NULL, '2025-11-15 07:01:38', '2025-11-15 08:09:14', 4056, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(54, 57, NULL, NULL, 'Vinita Goyal', 'guest-709b1b9f6cb08101ed17e5420d7a3709', '16787456', NULL, '2025-11-15 07:01:49', '2025-11-15 08:09:34', 4065, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(55, 57, NULL, NULL, 'Sandipta Sucharita', 'guest-0d463e17b213027e3a9f783d3873ec80', '16788480', NULL, '2025-11-15 07:02:22', '2025-11-15 08:09:14', 4012, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(56, 57, NULL, NULL, 'AmitaKuthe', 'guest-5fe2f731de9e2f1d547ad524496dce5e', '16789504', NULL, '2025-11-15 07:02:41', '2025-11-15 07:51:36', 2935, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(57, 57, NULL, NULL, 'Com 624', 'guest-788985c735dfc46d200c0f10b276ad75', '16790528', NULL, '2025-11-15 07:04:05', '2025-11-15 08:09:13', 3908, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(58, 57, NULL, NULL, 'SHILPA Sollapur', 'guest-e6a1c54c8c636e5c3b0ed89e7f22d87e', '16791552', NULL, '2025-11-15 07:04:12', '2025-11-15 07:09:11', 299, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(59, 57, NULL, NULL, 'Shweta', 'guest-72a1f69814f98bde7f711deb5f24af2e', '16792576', NULL, '2025-11-15 07:07:52', '2025-11-15 08:09:15', 3683, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(60, 57, NULL, NULL, 'Srishti Gupta', 'guest-180245e1590c3a08b690155935bf5d74', '16793600', NULL, '2025-11-15 07:08:17', '2025-11-15 08:09:14', 3657, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(61, 57, NULL, NULL, 'SHILPA Sollapur', 'guest-7be5422ceb30aaff1cba78e5b8977519', '16794624', NULL, '2025-11-15 07:09:21', '2025-11-15 08:09:04', 3583, 'joined', NULL, '2025-11-15 18:05:56', '2025-11-15 18:05:56'),
(62, 56, NULL, NULL, 'Meghana Deshmukh', 'guest-cd2b3bf0d1ca21c2d680576300096b19', '16781312', NULL, '2025-11-14 16:16:05', '2025-11-14 16:53:26', 2241, 'joined', NULL, '2025-11-15 18:20:16', '2025-11-15 18:20:16'),
(63, 56, NULL, NULL, 'Pratiksha', 'guest-4c4d579b1789775295b4a373a7ffa630', '16782336', NULL, '2025-11-14 16:16:18', '2025-11-14 16:53:28', 2230, 'joined', NULL, '2025-11-15 18:20:16', '2025-11-15 18:20:16'),
(64, 55, NULL, 'yogatimewithprachi@gmail.com', 'YogaTime With Prachi', 'QSxTJGs_ST6ikx9d7Sgq1w', '16778240', NULL, '2025-11-13 20:17:21', '2025-11-13 21:06:42', 2961, 'joined', NULL, '2025-11-15 18:20:38', '2025-11-15 18:20:38'),
(65, 55, NULL, NULL, 'Atharva Yende', 'guest-29678012d8e8bff98b90464289ebbd57', '16781312', NULL, '2025-11-13 20:20:43', '2025-11-13 21:06:41', 2758, 'joined', NULL, '2025-11-15 18:20:38', '2025-11-15 18:20:38'),
(66, 55, NULL, NULL, 'Prachi Kapte', 'guest-c21e64fc21a4ceadff847ad42b4bcf5f', '16782336', NULL, '2025-11-13 20:25:50', '2025-11-13 21:06:41', 2451, 'joined', NULL, '2025-11-15 18:20:39', '2025-11-15 18:20:39'),
(67, 50, NULL, 'yogatimewithprachi@gmail.com', 'YogaTime With Prachi', 'QSxTJGs_ST6ikx9d7Sgq1w', '16778240', NULL, '2025-11-12 17:53:28', '2025-11-12 19:05:30', 4322, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(68, 50, NULL, NULL, 'Lalitha', 'guest-a9d10a3e3bbd29b4468027e33180eaca', '16781312', NULL, '2025-11-12 17:53:55', '2025-11-12 19:05:10', 4275, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(69, 50, NULL, NULL, 'Prachi Kapte', 'guest-f54c25fa4c05e264748d8535208db8c3', '16782336', NULL, '2025-11-12 17:55:01', '2025-11-12 19:07:35', 4354, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(70, 50, NULL, NULL, 'Manyaa Malge', 'guest-6a4737d12cd3ddab417e6a9c5f45b71d', '16783360', NULL, '2025-11-12 17:56:25', '2025-11-12 19:05:26', 4141, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(71, 50, NULL, NULL, 'Sapna Gurudev', 'guest-19e4c4728406ffec4788985de0c51d0b', '16784384', NULL, '2025-11-12 17:56:39', '2025-11-12 18:44:46', 2887, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(72, 50, NULL, NULL, 'Com 624', 'guest-0ea82c0ea348d8dd926da6dfc314ad46', '16785408', NULL, '2025-11-12 17:57:24', '2025-11-12 19:05:11', 4067, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(73, 50, NULL, NULL, 'Seema Gangwar', 'guest-9e26bc097c89f5878256ed9a68bac47b', '16786432', NULL, '2025-11-12 17:58:07', '2025-11-12 19:05:01', 4014, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(74, 50, NULL, NULL, 'Hema', 'guest-fcecc522dfa4f90c45361119382684e0', '16787456', NULL, '2025-11-12 17:59:46', '2025-11-12 19:05:33', 3947, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(75, 50, NULL, NULL, 'Anshu', 'guest-068fc8cc82d6171d26e09013e884458c', '16788480', NULL, '2025-11-12 17:59:58', '2025-11-12 19:05:17', 3919, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(76, 50, NULL, NULL, 'Isha Chandel', 'guest-4505374f7199180ddf61cc6d3e6be388', '16789504', NULL, '2025-11-12 18:02:04', '2025-11-12 18:57:19', 3315, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(77, 50, NULL, NULL, 'Shilpi', 'guest-9aa262429dc154dfdf9d9d367c8d337a', '16790528', NULL, '2025-11-12 18:02:08', '2025-11-12 18:06:51', 283, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(78, 50, NULL, NULL, 'Megha Siju', 'guest-a2829b123704119941ebb6875887c6e2', '16791552', NULL, '2025-11-12 18:07:07', '2025-11-12 19:05:05', 3478, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(79, 50, NULL, NULL, 'Shilpi', 'guest-29b1872dc5796ba892c96f898ee73452', '16792576', NULL, '2025-11-12 18:08:02', '2025-11-12 19:05:08', 3426, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(80, 50, NULL, NULL, 'Apekshya Mohanty', 'guest-5be44473d9ff4a8f15701b9767319508', '16793600', NULL, '2025-11-12 18:09:04', '2025-11-12 19:05:12', 3368, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(81, 50, NULL, NULL, 'Richa Malhotra', 'guest-75b28452e62fcf5d40433f46056d4edb', '16794624', NULL, '2025-11-12 18:35:11', '2025-11-12 19:05:16', 1805, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36'),
(82, 50, NULL, NULL, 'Sapna Gurudev', 'guest-0756abc7104b729c6b83eab7d708e9b6', '16795648', NULL, '2025-11-12 18:46:58', '2025-11-12 19:07:36', 1238, 'joined', NULL, '2025-11-18 11:52:36', '2025-11-18 11:52:36');

-- --------------------------------------------------------

--
-- Table structure for table `meeting_invitations`
--

CREATE TABLE `meeting_invitations` (
  `id` bigint UNSIGNED NOT NULL,
  `zoom_meeting_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','sent','failed','bounced') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT NULL,
  `opened_at` timestamp NULL DEFAULT NULL,
  `error_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `retry_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meeting_invitations`
--

INSERT INTO `meeting_invitations` (`id`, `zoom_meeting_id`, `user_id`, `email`, `status`, `sent_at`, `opened_at`, `error_message`, `retry_count`, `created_at`, `updated_at`) VALUES
(105, 91, 1, 'csenerds@gmail.com', 'sent', '2025-11-17 18:25:01', NULL, NULL, 0, '2025-11-17 18:25:01', '2025-11-17 18:25:01'),
(106, 91, 15, 'priya@example.com', 'sent', '2025-11-17 18:25:02', NULL, NULL, 0, '2025-11-17 18:25:02', '2025-11-17 18:25:02'),
(107, 91, 13, 'prachi@yogastudio.com', 'sent', '2025-11-17 18:25:04', NULL, NULL, 0, '2025-11-17 18:25:04', '2025-11-17 18:25:04'),
(108, 91, 18, 'vikram@example.com', 'sent', '2025-11-17 18:25:06', NULL, NULL, 0, '2025-11-17 18:25:06', '2025-11-17 18:25:06'),
(109, 91, 19, 'RAI.REYANSH1@GMAIL.COM', 'sent', '2025-11-17 18:25:07', NULL, NULL, 0, '2025-11-17 18:25:07', '2025-11-17 18:25:07'),
(110, 91, 22, 'abc1010013@gmail.com', 'sent', '2025-11-17 18:25:08', NULL, NULL, 0, '2025-11-17 18:25:08', '2025-11-17 18:25:08'),
(111, 91, 23, 'Starkdsouza786@gmail.com', 'sent', '2025-11-17 18:25:10', NULL, NULL, 0, '2025-11-17 18:25:10', '2025-11-17 18:25:10');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_11_03_051802_create_subscription_plans_table', 1),
(6, '2025_11_03_052006_create_classes_table', 1),
(7, '2025_11_03_052028_create_class_schedules_table', 1),
(8, '2025_11_03_052041_create_bookings_table', 1),
(9, '2025_11_03_052052_create_attendances_table', 1),
(10, '2025_11_03_052107_create_zoom_meetings_table', 1),
(11, '2025_11_03_064756_add_role_to_users_table', 1),
(12, '2025_11_03_064914_add_role_column_to_users_table', 1),
(13, '2025_11_03_065639_add_role_to_users_table', 1),
(14, '2025_11_03_074632_ensure_role_column_in_users_table', 1),
(15, '2025_11_03_074700_ensure_role_column_in_users_table', 1),
(16, '2025_11_03_111419_create_yoga_classes_table', 1),
(17, '2025_11_03_115936_create_zoom_meeting_user_table', 1),
(18, '2025_11_03_120345_create_class_schedule_user_table', 1),
(19, '2025_11_04_083316_add_profile_photo_path_to_users_table', 1),
(20, '2025_11_04_110256_add_active_to_users_table', 1),
(21, '2025_11_06_000002_create_meeting_attendances_table', 1),
(22, '2025_11_06_083114_add_profile_fields_to_users_table', 1),
(23, '2025_11_06_120626_add_missing_fields_to_users_table', 1),
(24, '2025_11_07_052133_add_description_to_zoom_meetings_table', 1),
(25, '2025_11_07_052503_add_created_by_to_zoom_meetings_table', 1),
(26, '2025_11_07_074143_add_settings_to_zoom_meetings_table', 1),
(27, '2025_11_07_105445_add_agenda_to_zoom_meetings_table', 1),
(28, '2025_11_07_112338_add_status_to_yoga_classes_table', 1),
(29, '2025_11_07_112453_update_class_schedules_foreign_key', 1),
(30, '2025_11_07_105328_make_agenda_nullable_in_zoom_meetings_table', 2),
(31, '2025_11_08_053214_make_class_schedule_id_nullable_in_zoom_meetings_table', 3),
(32, '2025_11_08_053512_make_class_schedule_id_nullable_in_zoom_meetings_table', 3),
(33, '2025_11_08_053732_make_class_schedule_id_nullable_in_zoom_meetings_table', 4),
(34, '2025_11_08_054218_make_start_url_nullable_in_zoom_meetings_table', 5),
(35, '2025_11_08_054441_make_start_url_nullable_in_zoom_meetings_table', 6),
(36, '2025_11_08_141427_create_zoom_meeting_registrants_table', 7),
(37, '2025_11_08_141458_create_zoom_meeting_attendance_table', 7),
(38, '2025_11_08_141517_create_plans_table', 7),
(39, '2025_11_08_141531_create_subscriptions_table', 7),
(40, '2025_11_08_143919_rename_sessions_remaining_column_in_subscriptions_table', 8),
(41, '2025_11_08_144140_rename_sessions_remaining_column_in_subscriptions_table', 9),
(42, '2025_11_08_144416_rename_sessions_remaining_column_in_subscriptions_table', 10),
(43, '2025_11_08_144634_rename_sessions_remaining_column_in_subscriptions_table', 11),
(44, '2025_11_10_221657_add_recommended_for_to_plans_table', 12),
(45, '2025_11_10_230800_add_notification_flags_to_subscriptions_table', 13),
(46, '2025_11_11_011028_add_uuid_to_zoom_meetings_table', 14),
(47, '2025_11_11_012428_add_uuid_to_zoom_meetings_table', 15),
(48, '2025_11_11_023822_add_participants_count_to_zoom_meetings_table', 16),
(49, '2025_11_11_024402_add_participants_count_to_zoom_meetings_table', 17),
(50, '2024_11_11_181700_create_plan_requests_table', 18),
(51, '2025_11_11_112039_add_missing_fields_to_subscriptions_table', 18),
(52, '2025_11_11_174524_add_authentication_fields_to_zoom_meetings', 18),
(53, '2025_11_12_000001_add_recurring_support_to_zoom_meetings_table', 18),
(54, '2025_11_12_000002_enhance_zoom_meeting_registrants_table', 18),
(55, '2025_11_12_000003_create_meeting_invitations_table', 18),
(56, '2025_11_12_003120_create_notifications_table', 18),
(57, '2025_11_12_081500_enhance_subscription_lifecycle', 18),
(58, '2025_11_13_161000_add_city_and_date_of_birth_to_users_table', 19),
(59, '2025_11_14_000000_create_subscription_orders_table', 20),
(60, '2025_11_14_000100_create_payments_table', 20),
(61, '2025_11_14_000200_add_additional_fields_to_payments_table', 21),
(62, '2025_11_15_000001_update_meeting_attendances_add_zoom_details', 22),
(63, '2025_11_17_210000_create_recordings_table', 23),
(64, '2025_11_17_210100_create_recording_accesses_table', 23),
(65, '2025_01_01_000000_create_trial_intakes_table', 24);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('2cd365c8-44b8-4984-9cc0-5856c214eb4e', 'App\\Notifications\\SubscriptionPaymentFailedNotification', 'App\\Models\\User', 1, '{\"type\":\"subscription_payment_failed\",\"payment_id\":\"pay_Rfjv5JI7NKg6Dz\",\"order_id\":\"order_RfjuuIzeayrsWX\",\"user_id\":22,\"plan_id\":5,\"status\":\"failed\",\"amount\":249900,\"currency\":\"INR\",\"payment_method\":null,\"error_code\":\"GATEWAY_ERROR\",\"error_description\":\"Payment failed. Please try again with another bank account.\",\"title\":\"PAYMENT payment failed for Nagender Kumar\",\"body\":\"Nagender Kumar attempted to pay for Consistency Plan (Most Popular) (INR 2,499.00) but Razorpay declined the transaction. Reason: Payment failed. Please try again with another bank account.\"}', '2025-11-17 10:55:51', '2025-11-14 19:43:44', '2025-11-17 10:55:51'),
('a6a5c35e-5616-4340-bddc-df66592a42ed', 'App\\Notifications\\SubscriptionPaymentFailedNotification', 'App\\Models\\User', 22, '{\"type\":\"subscription_payment_failed\",\"payment_id\":\"pay_Rfjv5JI7NKg6Dz\",\"order_id\":\"order_RfjuuIzeayrsWX\",\"user_id\":22,\"plan_id\":5,\"status\":\"failed\",\"amount\":249900,\"currency\":\"INR\",\"payment_method\":null,\"error_code\":\"GATEWAY_ERROR\",\"error_description\":\"Payment failed. Please try again with another bank account.\",\"title\":\"Payment failed\",\"body\":\"Your payment of \\u20b92,499.00 for Consistency Plan (Most Popular) was declined. Reason: Payment failed. Please try again with another bank account.\"}', NULL, '2025-11-14 19:43:44', '2025-11-14 19:43:44'),
('d6427bea-3efe-46c3-ace1-fb1488dc203e', 'App\\Notifications\\SubscriptionPaymentFailedNotification', 'App\\Models\\User', 2, '{\"type\":\"subscription_payment_failed\",\"payment_id\":\"pay_Rfjv5JI7NKg6Dz\",\"order_id\":\"order_RfjuuIzeayrsWX\",\"user_id\":22,\"plan_id\":5,\"status\":\"failed\",\"amount\":249900,\"currency\":\"INR\",\"payment_method\":null,\"error_code\":\"GATEWAY_ERROR\",\"error_description\":\"Payment failed. Please try again with another bank account.\",\"title\":\"PAYMENT payment failed for Nagender Kumar\",\"body\":\"Nagender Kumar attempted to pay for Consistency Plan (Most Popular) (INR 2,499.00) but Razorpay declined the transaction. Reason: Payment failed. Please try again with another bank account.\"}', NULL, '2025-11-14 19:43:44', '2025-11-14 19:43:44');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('abc1010012@gmail.com', '$2y$10$OFdzvKTPFeF2O1yxoPVVdOJy2AgjRFBgB5a491LRVKXbIngHxGw1C', '2025-11-14 18:34:33'),
('rai.reyansh@yahoo.com', '$2y$10$260L/oIriGvabO7B2VhVc.tpUo5D2GgVKAcFMdSpIuFffHIDKbCe2', '2025-11-18 13:25:37');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `subscription_order_id` bigint UNSIGNED NOT NULL,
  `razorpay_payment_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `razorpay_order_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` bigint UNSIGNED DEFAULT NULL,
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `razorpay_signature` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('created','authorized','captured','failed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'created',
  `captured_at` timestamp NULL DEFAULT NULL,
  `error_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `error_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `subscription_order_id`, `razorpay_payment_id`, `razorpay_order_id`, `amount`, `currency`, `payment_method`, `razorpay_signature`, `status`, `captured_at`, `error_code`, `error_description`, `payload`, `created_at`, `updated_at`) VALUES
(1, 19, 6, 'pay_RfhnJEtW3shWv1', 'order_Rfhmc6NsuaOnIH', 100, 'INR', 'upi', 'd3923aca3b561c3fd5782c6392fd2db8b4326d14e55586e6988f21f78ef1d03e', 'captured', '2025-11-14 17:39:00', NULL, NULL, '{\"id\": \"pay_RfhnJEtW3shWv1\", \"fee\": 3, \"tax\": 0, \"upi\": {\"vpa\": \"9888053528-5@ybl\", \"flow\": \"intent\", \"payer_account_type\": \"credit_card\"}, \"vpa\": \"9888053528-5@ybl\", \"bank\": null, \"email\": \"rai.reyansh1@gmail.com\", \"notes\": {\"plan_id\": \"4\", \"user_id\": \"19\", \"plan_name\": \"Balance Plan\", \"activation_mode\": \"queue\"}, \"amount\": 100, \"entity\": \"payment\", \"method\": \"upi\", \"reward\": null, \"status\": \"captured\", \"wallet\": null, \"card_id\": null, \"contact\": \"+917889041267\", \"captured\": true, \"currency\": \"INR\", \"order_id\": \"order_Rfhmc6NsuaOnIH\", \"provider\": null, \"created_at\": 1763141911, \"error_code\": null, \"error_step\": null, \"invoice_id\": null, \"description\": null, \"error_reason\": null, \"error_source\": null, \"acquirer_data\": {\"rrn\": \"841682079177\"}, \"international\": false, \"refund_status\": null, \"amount_captured\": null, \"amount_refunded\": 0, \"error_description\": null}', '2025-11-14 17:39:00', '2025-11-14 17:39:00'),
(2, 22, 7, 'pay_RfipMiLTLBbxDE', 'order_RfioDlrgSvbCVf', 100, 'INR', 'upi', '0c04c4a7042ea076f9db201b8e6e388eb537ac03ec9bcd308c1d2b50b13f45cc', 'captured', '2025-11-14 18:39:45', NULL, NULL, '{\"id\": \"pay_RfipMiLTLBbxDE\", \"fee\": 2, \"tax\": 0, \"upi\": {\"vpa\": \"7889041267@upi\", \"flow\": \"intent\", \"payer_account_type\": \"bank_account\"}, \"vpa\": \"7889041267@upi\", \"bank\": null, \"email\": \"abc1010013@gmail.com\", \"notes\": {\"plan_id\": \"4\", \"user_id\": \"22\", \"plan_name\": \"Balance Plan\", \"activation_mode\": \"queue\"}, \"amount\": 100, \"entity\": \"payment\", \"method\": \"upi\", \"reward\": null, \"status\": \"captured\", \"wallet\": null, \"card_id\": null, \"contact\": \"+917889041267\", \"captured\": true, \"currency\": \"INR\", \"order_id\": \"order_RfioDlrgSvbCVf\", \"provider\": null, \"created_at\": 1763145549, \"error_code\": null, \"error_step\": null, \"invoice_id\": null, \"description\": null, \"error_reason\": null, \"error_source\": null, \"acquirer_data\": {\"rrn\": \"000917200792\", \"upi_transaction_id\": \"UPI625c55f4ed715ea5b7da21ca6ce6729e\"}, \"international\": false, \"refund_status\": null, \"amount_captured\": null, \"amount_refunded\": 0, \"error_description\": null}', '2025-11-14 18:39:45', '2025-11-14 18:39:45'),
(3, 22, 8, 'pay_RfjgVwEV9U6oNb', 'order_RfjgCkoJ7Ca1Ku', 249900, 'INR', NULL, NULL, 'failed', NULL, 'GATEWAY_ERROR', 'Payment failed. Please try again with another bank account.', '{\"id\": \"pay_RfjgVwEV9U6oNb\", \"amount\": 249900, \"method\": null, \"status\": \"failed\", \"currency\": \"INR\", \"order_id\": \"order_RfjgCkoJ7Ca1Ku\", \"error_code\": \"GATEWAY_ERROR\", \"error_description\": \"Payment failed. Please try again with another bank account.\"}', '2025-11-14 19:29:57', '2025-11-14 19:29:57'),
(4, 22, 9, 'pay_Rfjv5JI7NKg6Dz', 'order_RfjuuIzeayrsWX', 249900, 'INR', NULL, NULL, 'failed', NULL, 'GATEWAY_ERROR', 'Payment failed. Please try again with another bank account.', '{\"id\": \"pay_Rfjv5JI7NKg6Dz\", \"amount\": 249900, \"method\": null, \"status\": \"failed\", \"currency\": \"INR\", \"order_id\": \"order_RfjuuIzeayrsWX\", \"error_code\": \"GATEWAY_ERROR\", \"error_description\": \"Payment failed. Please try again with another bank account.\"}', '2025-11-14 19:43:43', '2025-11-14 19:43:43');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sessions` int NOT NULL,
  `validity_days` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `recommended_for` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `sessions`, `validity_days`, `price`, `recommended_for`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Kickstart Plan', 8, 16, 599.00, 'For those restarting fitness after a break  or testing if yoga fits their schedule.', NULL, 1, '2025-11-08 09:27:59', '2025-11-10 16:50:20'),
(2, 'Reboot Plan', 12, 20, 799.00, 'For individuals trying to get consistent\r\n with morning/evening practice', NULL, 1, '2025-11-10 16:50:44', '2025-11-10 16:50:44'),
(3, 'Restart Plan', 16, 28, 999.00, 'For people aiming to lose initial weight  and rebuild stamina', NULL, 1, '2025-11-10 16:51:20', '2025-11-10 16:57:07'),
(4, 'Balance Plan', 28, 50, 1.00, 'For working professionals juggling job, home, and health', NULL, 1, '2025-11-10 16:51:47', '2025-11-14 16:24:56'),
(5, 'Consistency Plan (Most Popular)', 45, 90, 2499.00, 'For those who’ve seen results and want sustainable progress', NULL, 1, '2025-11-10 16:52:19', '2025-11-10 16:56:18'),
(6, 'Discipline Plan', 60, 120, 3299.00, 'For individuals who’ve made yoga part of\r\n their weekly lifestyle', NULL, 1, '2025-11-10 16:52:50', '2025-11-10 16:52:50'),
(7, 'Transformation Plan', 100, 180, 5299.00, 'For members committed to visible body\r\n change and mental calm', NULL, 1, '2025-11-10 16:53:20', '2025-11-10 16:53:20'),
(8, 'Commitment Plan', 150, 260, 7799.00, 'For long-term members serious about\r\n health & structure', NULL, 1, '2025-11-10 16:53:54', '2025-11-10 16:53:54'),
(9, 'Lifestyle Plan', 180, 300, 9299.00, 'For those who’ve made wellness a non\r\nnegotiable way of life', NULL, 1, '2025-11-10 16:54:25', '2025-11-10 16:54:25'),
(10, 'Free Trial', 1, 7, 0.00, 'Trial', NULL, 1, '2025-11-18 13:19:42', '2025-11-18 13:19:42'),
(11, 'Paid Trial', 3, 7, 99.00, 'Trial Paid', NULL, 1, '2025-11-18 13:20:11', '2025-11-18 13:20:11');

-- --------------------------------------------------------

--
-- Table structure for table `plan_requests`
--

CREATE TABLE `plan_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `admin_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `requested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_at` timestamp NULL DEFAULT NULL,
  `processed_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recordings`
--

CREATE TABLE `recordings` (
  `id` bigint UNSIGNED NOT NULL,
  `zoom_meeting_id` bigint UNSIGNED NOT NULL,
  `zoom_meeting_uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_recording_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `topic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `play_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('available','deleted') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `recorded_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recording_accesses`
--

CREATE TABLE `recording_accesses` (
  `id` bigint UNSIGNED NOT NULL,
  `recording_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','active','expired','denied') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `access_started_at` timestamp NULL DEFAULT NULL,
  `access_expires_at` timestamp NULL DEFAULT NULL,
  `session_deducted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `upgraded_from_id` bigint UNSIGNED DEFAULT NULL,
  `remaining_sessions` int NOT NULL DEFAULT '0',
  `sessions_used` int UNSIGNED NOT NULL DEFAULT '0',
  `valid_until` date NOT NULL,
  `activates_at` datetime DEFAULT NULL,
  `activated_at` datetime DEFAULT NULL,
  `ended_at` datetime DEFAULT NULL,
  `status` enum('upcoming','active','expired','cancelled','upgraded') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'upcoming',
  `confirmed_sent` tinyint(1) NOT NULL DEFAULT '0',
  `expiry_reminder_sent` tinyint(1) NOT NULL DEFAULT '0',
  `expired_sent` tinyint(1) NOT NULL DEFAULT '0',
  `post_expiry_2_sent` tinyint(1) NOT NULL DEFAULT '0',
  `post_expiry_7_sent` tinyint(1) NOT NULL DEFAULT '0',
  `last_unused_reminder_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `plan_id`, `upgraded_from_id`, `remaining_sessions`, `sessions_used`, `valid_until`, `activates_at`, `activated_at`, `ended_at`, `status`, `confirmed_sent`, `expiry_reminder_sent`, `expired_sent`, `post_expiry_2_sent`, `post_expiry_7_sent`, `last_unused_reminder_sent_at`, `created_at`, `updated_at`) VALUES
(3, 1, 1, NULL, 10, 0, '2025-11-20', '2025-11-08 14:58:25', '2025-11-08 14:58:25', NULL, 'active', 0, 0, 0, 0, 0, NULL, '2025-11-08 09:28:25', '2025-11-08 09:28:25'),
(4, 15, 1, NULL, 10, 0, '2025-12-19', '2025-11-09 00:37:00', '2025-11-09 00:37:00', NULL, 'active', 0, 0, 0, 0, 0, NULL, '2025-11-08 19:07:00', '2025-11-08 19:07:00'),
(5, 13, 1, NULL, 10, 0, '2025-12-19', '2025-11-09 00:41:40', '2025-11-09 00:41:40', NULL, 'active', 0, 0, 0, 0, 0, NULL, '2025-11-08 19:11:40', '2025-11-08 19:11:40'),
(6, 18, 6, NULL, 60, 0, '2026-03-10', '2025-11-10 22:28:42', '2025-11-10 22:28:42', NULL, 'active', 0, 0, 0, 0, 0, NULL, '2025-11-10 16:58:42', '2025-11-10 16:58:42'),
(7, 19, 4, NULL, 28, 0, '2026-01-03', '2025-11-14 23:09:00', '2025-11-14 23:09:00', NULL, 'active', 1, 0, 0, 0, 0, NULL, '2025-11-14 17:39:00', '2025-11-14 17:39:20'),
(8, 22, 4, NULL, 28, 0, '2026-01-04', '2025-11-15 00:09:45', '2025-11-15 00:09:45', NULL, 'active', 1, 0, 0, 0, 0, NULL, '2025-11-14 18:39:45', '2025-11-14 18:39:47'),
(9, 23, 1, NULL, 233, 0, '2026-12-28', '2025-11-17 11:40:40', '2025-11-17 11:40:40', NULL, 'active', 1, 0, 0, 0, 0, NULL, '2025-11-17 11:40:40', '2025-11-17 06:48:38'),
(10, 24, 10, NULL, 1, 0, '2025-11-26', '2025-11-19 00:12:12', '2025-11-19 00:12:12', NULL, 'active', 0, 0, 0, 0, 0, NULL, '2025-11-18 18:42:13', '2025-11-18 18:42:13');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_histories`
--

CREATE TABLE `subscription_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `subscription_id` bigint UNSIGNED DEFAULT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `event_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sessions` int UNSIGNED NOT NULL DEFAULT '0',
  `sessions_used` int UNSIGNED NOT NULL DEFAULT '0',
  `purchased_at` datetime NOT NULL,
  `activated_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subscription_histories`
--

INSERT INTO `subscription_histories` (`id`, `user_id`, `subscription_id`, `plan_id`, `event_type`, `sessions`, `sessions_used`, `purchased_at`, `activated_at`, `expires_at`, `meta`, `created_at`, `updated_at`) VALUES
(1, 19, 7, 4, 'purchase', 28, 0, '2025-11-14 23:09:00', '2025-11-14 23:09:00', '2026-01-03 23:09:00', '{\"source\": \"razorpay\", \"razorpay_payment_id\": \"pay_RfhnJEtW3shWv1\", \"subscription_order_id\": 6}', '2025-11-14 17:39:00', '2025-11-14 17:39:00'),
(2, 22, 8, 4, 'purchase', 28, 0, '2025-11-15 00:09:45', '2025-11-15 00:09:45', '2026-01-04 00:09:45', '{\"source\": \"razorpay\", \"razorpay_payment_id\": \"pay_RfipMiLTLBbxDE\", \"subscription_order_id\": 7}', '2025-11-14 18:39:45', '2025-11-14 18:39:45'),
(3, 23, 9, 5, 'purchase', 45, 0, '2025-11-17 11:40:40', '2025-11-17 11:40:40', '2026-02-15 11:40:40', '{\"source\":\"admin_user_store\"}', '2025-11-17 11:40:40', '2025-11-17 11:40:40'),
(4, 24, 10, 10, 'purchase', 1, 0, '2025-11-19 00:12:12', '2025-11-19 00:12:12', '2025-11-26 00:12:12', '{\"source\":\"free_trial\",\"via\":\"trial_form\"}', '2025-11-18 18:42:13', '2025-11-18 18:42:13');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_orders`
--

CREATE TABLE `subscription_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `razorpay_order_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` bigint UNSIGNED NOT NULL,
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INR',
  `status` enum('created','processing','paid','failed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'created',
  `activation_mode` enum('queue','upgrade') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'queue',
  `receipt` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subscription_orders`
--

INSERT INTO `subscription_orders` (`id`, `user_id`, `plan_id`, `razorpay_order_id`, `amount`, `currency`, `status`, `activation_mode`, `receipt`, `meta`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 19, 1, 'order_RffsarYpQ36SoC', 59900, 'INR', 'created', 'queue', 'b8e46607-317f-4cbe-98c1-3fd714fe7aa0', '{\"ip\": \"::1\", \"plan_name\": \"Kickstart Plan\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-14 15:46:08', '2025-11-14 15:46:08'),
(2, 19, 2, 'order_RffwPwZ4jPLPvI', 79900, 'INR', 'created', 'queue', '6a35448d-951a-4f9a-a41d-b17874b4233c', '{\"ip\": \"::1\", \"plan_name\": \"Reboot Plan\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-14 15:49:46', '2025-11-14 15:49:46'),
(3, 19, 3, 'order_RffwuwUdaKD1p8', 99900, 'INR', 'created', 'queue', '79d88501-3cea-40d9-bfe2-c9bd97d748ac', '{\"ip\": \"::1\", \"plan_name\": \"Restart Plan\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-14 15:50:14', '2025-11-14 15:50:14'),
(4, 19, 5, 'order_Rfhep2FUPfKv3g', 249900, 'INR', 'created', 'queue', '1120ae1b-b54b-4077-b17f-a216e3bc6d07', '{\"ip\": \"::1\", \"plan_name\": \"Consistency Plan (Most Popular)\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-14 17:30:29', '2025-11-14 17:30:29'),
(5, 19, 6, 'order_RfhkwAGupbfbyY', 329900, 'INR', 'created', 'queue', '805f861c-133f-4596-940d-1771da91c8f7', '{\"ip\": \"::1\", \"plan_name\": \"Discipline Plan\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-14 17:36:17', '2025-11-14 17:36:17'),
(6, 19, 4, 'order_Rfhmc6NsuaOnIH', 100, 'INR', 'paid', 'queue', '745e7be3-363d-4fbd-bff4-8df340dfa29e', '{\"ip\": \"::1\", \"plan_name\": \"Balance Plan\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\", \"razorpay_payment_id\": \"pay_RfhnJEtW3shWv1\"}', '2025-11-14 17:39:00', '2025-11-14 17:37:52', '2025-11-14 17:39:00'),
(7, 22, 4, 'order_RfioDlrgSvbCVf', 100, 'INR', 'paid', 'queue', '6698593e-a324-4cb4-b61f-39b9938b907c', '{\"ip\": \"::1\", \"plan_name\": \"Balance Plan\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\", \"razorpay_payment_id\": \"pay_RfipMiLTLBbxDE\"}', '2025-11-14 18:39:45', '2025-11-14 18:38:05', '2025-11-14 18:39:45'),
(8, 22, 5, 'order_RfjgCkoJ7Ca1Ku', 249900, 'INR', 'failed', 'queue', 'dc292fa2-cf86-44f8-bc6b-81effbca3e5a', '{\"ip\": \"::1\", \"plan_name\": \"Consistency Plan (Most Popular)\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-14 19:29:11', '2025-11-14 19:29:57'),
(9, 22, 5, 'order_RfjuuIzeayrsWX', 249900, 'INR', 'failed', 'queue', '3dd3223d-cf97-43b5-b028-844a1a13f9bb', '{\"ip\": \"::1\", \"plan_name\": \"Consistency Plan (Most Popular)\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-14 19:43:06', '2025-11-14 19:43:43'),
(10, 19, 8, 'order_RgKd7CHjkciYFo', 779900, 'INR', 'created', 'queue', '116b24db-d68f-4b9a-a17a-103e8a5a0cb4', '{\"ip\": \"::1\", \"plan_name\": \"Commitment Plan\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"requested_mode\": \"queue\", \"activation_mode\": \"queue\"}', NULL, '2025-11-16 07:37:56', '2025-11-16 07:37:56'),
(11, 24, 11, 'order_RhIX8QikJxQRTM', 9900, 'INR', 'created', 'queue', '241dee40-5592-4c28-832e-47291c47bc67', '{\"plan_name\":\"Paid Trial\",\"requested_mode\":\"queue\",\"activation_mode\":\"queue\",\"ip\":\"::1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/142.0.0.0 Safari\\/537.36\"}', NULL, '2025-11-18 18:13:52', '2025-11-18 18:13:52');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscription_redemptions`
--

CREATE TABLE `subscription_redemptions` (
  `id` bigint UNSIGNED NOT NULL,
  `subscription_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `sessions_used` int UNSIGNED NOT NULL DEFAULT '1',
  `redeemed_at` datetime NOT NULL,
  `source` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trial_intakes`
--

CREATE TABLE `trial_intakes` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `health_goals` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `injuries` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `medical_conditions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `doctor_approval` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_photo_path` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `bio`, `website`, `location`, `active`, `phone`, `date_of_birth`, `city`, `role`, `email_verified_at`, `password`, `profile_photo_path`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Prachi Dhillon', 'csenerds@gmail.com', NULL, NULL, NULL, 1, '+91 78890 41267', NULL, NULL, 'admin', '2025-11-13 15:58:57', '$2y$10$H9kptEOCIkaybmTu1Eum5OnI.lN1zAgaVOElSP9Qcq6efIccsqQOi', 'profile-photos/profile-1-1763363394.jpg', 'gkUqYom72y7Ss4wj8NDne3DK4X7apEok2jqJn0E2LE5Ujm995wy6DEeAFbv1', '2025-11-07 05:58:50', '2025-11-17 07:09:54'),
(2, 'Yoga Instructor', 'instructor@yogastudio.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'admin', NULL, '$2y$10$zW2p8IJYxxBMv3w7tCFMvOHPmCjMsAG.TCSQnPBwzBwKDzJGHDu7.', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(3, 'Student 1', 'student1@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$ya6lftcyocfQb3j/kIILQOrBTLmnzHMdqAfWnmvhS7IMxxjQ.NxEK', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(4, 'Student 2', 'student2@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$cGug72WGDB1YDEyYyb/M.eIm/rZdobPIsyRy4e6llljRCmSd5ZNWu', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(5, 'Student 3', 'student3@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$gc/UuyYDFcNrjlmTSgEPQO/bawf2rGvv.lYayR84eAtD3m79jH/z6', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(6, 'Student 4', 'student4@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$VJ8msl.jvMbJk/N9cF79oO3Z9N7XyANoum2PJM7WMWZjMfd2t/98m', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(7, 'Student 5', 'student5@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$MuakCv8RPIHeYhukpD8cZ.AoRDty0I2fJNdb9Xi9isRtnxAen5Kq.', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(8, 'Student 6', 'student6@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$jPRoRjI9MiQNTm4OZMyC4uYHx9SKLnU6hfRHy/ljFi4OTZWrQakwy', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(9, 'Student 7', 'student7@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$OWrjly1V.KMdajMx0Hy5pOMbNV0fjdQyarQfrXCAlrzKozaaYBuOW', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(10, 'Student 8', 'student8@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$Wc5e8hrlrTfABbsBrb75GeUNwivra77u0zEtTP7tArf0uVoRRR27m', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(11, 'Student 9', 'student9@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$qBM.mwFmfjxjP3VzQld3fOiAQX1jby3siOWiQPnkl0.1bsdRGNu4i', NULL, NULL, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(12, 'Student 10', 'student10@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', NULL, '$2y$10$AprA0kwFU4iS.1E2wJHF.e0vJ4vLqXqgeMQRqoGchLq3EkN5q49Ga', NULL, NULL, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(13, 'Prachi Dhillon', 'prachi@yogastudio.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'instructor', '2025-11-07 06:10:35', '$2y$10$aF0fFBCGJ9vcDTpaDkTWGOPQO..LQjTPWIfZmg1nxQs3TBU5sCybG', NULL, NULL, '2025-11-07 06:10:35', '2025-11-07 06:10:35'),
(14, 'Rahul Sharma', 'rahul@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$Wij3WjZh8u2mFYIUdNN7CuViGTwm7kDLTwyyCZKWlh.pTrzQct1xy', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(15, 'Priya Patel', 'priya@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$AUE/2ozPJoXF/wkBpU6st.AqkNR8MYyglvZS2l8gZ2Me8yVlj.17y', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(16, 'Amit Singh', 'amit@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$2JY6dH6.3o1KeMLLiS/u3.VQKXfVGa4BbVJVg0Rkrp49aYS0SVgzS', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(17, 'Neha Gupta', 'neha@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$D2Q1x/t8s30Fp5h.aaMu/eaZEcT6vU.HMLeix1nRHIij3KchiXxXG', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(18, 'Vikram Mehta', 'vikram@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$mFkeUvY4f1ihWPwB1MLYguvody1xV1KSMJTiHg3xF9KUXW4Cmfh4m', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(19, 'Reyansh', 'RAI.REYANSH1@GMAIL.COM', NULL, NULL, NULL, 1, '+917889041267', '2000-01-01', 'liudhiana', 'user', NULL, '$2y$10$Jw9KaRFjMWd6lZBeqmaAVuYTnoxBvhLswuhvTMyi.qERRq4LdEx6W', NULL, 'kCBgQVzaruiLpn7fWY6nuJAXT4n1hDQpHS8EVTTvGMkTRaAVjZ5bW0QARprL', '2025-11-13 16:38:21', '2025-11-13 16:40:44'),
(20, 'Test Plan', 'NERDSSAN@gmail.com', NULL, NULL, NULL, 1, '+917889041267', '2000-01-01', NULL, 'user', NULL, '$2y$10$9Q/rzDDjY6U1DGOKKBwjB.O5ymWvyowVGgQ8uaSvA77i7TEnESF1q', NULL, 'C6nZolNudDoObHS3Pil6uZo5P2kWU6XPHJRFP211fSHpRw5ek9sBvWDgXvpZ', '2025-11-13 16:51:34', '2025-11-13 16:53:28'),
(21, 'Nagender Kumar', 'abc1010012@gmail.com', NULL, NULL, NULL, 1, '+917889041267', '2000-01-01', NULL, 'user', NULL, '$2y$10$.5UMiIcaprU1XYUbeaMDleBY4MsgcY7mSXXr.h/KbeCGZjT1QHFg6', NULL, NULL, '2025-11-14 18:34:27', '2025-11-14 18:34:27'),
(22, 'Nagender Kumar', 'abc1010013@gmail.com', NULL, NULL, NULL, 1, '+917889041267', '2000-01-01', NULL, 'user', '2025-11-14 18:37:09', '$2y$10$kCLjEbmca930dXxPBXfCwuK1EPfzpbCGyb0K9TJ2Wb24g3sxLK1si', NULL, 'Fyvqj4KqvVqvfk3S89ekr8R8LJxTIy5FEOKs3gdmMvTsL8ul84kq5i7pAqgx', '2025-11-14 18:36:21', '2025-11-14 18:37:09'),
(23, 'Pawan Kumar', 'Starkdsouza786@gmail.com', NULL, NULL, NULL, 1, '+91 8567927943', NULL, NULL, 'user', NULL, '$2y$10$3NKQaq85Am6X7pntT97hUO0Z0BoI5r9MuC0eKkMCPHCWH.fYFos.i', NULL, 'Btx4PCCPerf69yxd6FadTF85NzrkNVP5Tr2P05ovA01OqViayLy5IznetbGy', '2025-11-17 11:40:39', '2025-11-17 11:40:39'),
(24, 'Nerds', 'rai.reyansh@yahoo.com', NULL, NULL, NULL, 1, '+917889041267', '2000-01-01', 'ludhiana', 'user', NULL, '$2y$10$ZuGb8YgJdX0amAZObsBH6uGNs62.sJtUI3DzbtMCGLwkTZ.TC6qJ.', NULL, NULL, '2025-11-18 13:25:27', '2025-11-18 13:27:46');

-- --------------------------------------------------------

--
-- Table structure for table `yoga_classes`
--

CREATE TABLE `yoga_classes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `instructor_id` bigint UNSIGNED NOT NULL,
  `duration` int NOT NULL COMMENT 'Duration in minutes',
  `level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'beginner',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `price` decimal(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `yoga_classes`
--

INSERT INTO `yoga_classes` (`id`, `name`, `description`, `instructor_id`, `duration`, `level`, `status`, `price`, `created_at`, `updated_at`) VALUES
(1, 'Hatha Yoga', 'A traditional form of yoga that focuses on physical postures and breathing techniques.', 13, 60, 'Beginner', 'active', 25.00, '2025-11-07 06:11:19', '2025-11-07 06:11:19');

-- --------------------------------------------------------

--
-- Table structure for table `zoom_meetings`
--

CREATE TABLE `zoom_meetings` (
  `id` bigint UNSIGNED NOT NULL,
  `class_schedule_id` bigint UNSIGNED DEFAULT NULL,
  `meeting_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `topic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `agenda` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `start_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `join_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_time` datetime NOT NULL,
  `duration` int NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waiting',
  `meeting_type` enum('one-time','recurring') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'one-time',
  `recurrence_pattern` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `participants_count` int UNSIGNED NOT NULL DEFAULT '0',
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `authentication_required` tinyint(1) NOT NULL DEFAULT '1',
  `authentication_domains` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `waiting_room_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `parent_meeting_id` bigint UNSIGNED DEFAULT NULL,
  `occurrence_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `zoom_meetings`
--

INSERT INTO `zoom_meetings` (`id`, `class_schedule_id`, `meeting_id`, `uuid`, `topic`, `description`, `agenda`, `start_url`, `join_url`, `password`, `start_time`, `duration`, `status`, `meeting_type`, `recurrence_pattern`, `participants_count`, `settings`, `authentication_required`, `authentication_domains`, `waiting_room_enabled`, `created_by`, `created_at`, `updated_at`, `parent_meeting_id`, `occurrence_id`) VALUES
(3, NULL, '81302813342', NULL, 'YTWP TUESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/81302813342?pwd=AKgcbYAmLe35rFH8kpYp2xPtewmwTO.1', NULL, '2025-10-07 18:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-10 21:40:43', NULL, NULL),
(4, NULL, '85738491180', NULL, 'YTWP WEDNESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/85738491180?pwd=VRuaioub5ippxtMyaxa8Wljgln76vN.1', NULL, '2025-10-08 18:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-10 21:40:43', NULL, NULL),
(5, NULL, '86168812311', NULL, 'YTWP THURSDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86168812311?pwd=tg1TxBvGMatbM6t1Sbus1gbSl4Y78S.1', NULL, '2025-10-09 06:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-10 21:40:43', NULL, NULL),
(6, NULL, '85739823190', NULL, 'YTWP THURSDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/85739823190?pwd=dy7gWCd8OBLTLANrpKyv6ASX3qGbU0.1', NULL, '2025-10-09 18:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-10 21:40:43', NULL, NULL),
(7, NULL, '82679269579', 'RDnBKyziRFWYjEa2k2zrUQ==', 'YTWP WEDNESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/82679269579?pwd=itU2PTau1gJJbafolAoaxMuxRgqnBj.1', NULL, '2025-10-15 12:30:00', 120, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-15 14:37:21', NULL, NULL),
(8, NULL, '84808452477', 'VhqcZAA7QveZ1PbRtIJdmQ==', 'YTWP NUTRITION CONSULTATION ', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84808452477?pwd=xXa4cpG654DyC2AyqNylO1ZzH7CrCu.1', NULL, '2025-10-16 14:00:00', 60, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-15 14:37:21', NULL, NULL),
(9, NULL, '84415233290', 'zB0JIgjxT8mtIcIdvzuDbQ==', 'YTWP FRIDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84415233290?pwd=6H9azPoMVO3M23ov7Q7nEYzzXC3UUh.1', NULL, '2025-10-17 00:30:00', 120, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-15 14:37:21', NULL, NULL),
(10, NULL, '86963393773', 'mdJJTZa4Tsqgvv7se9gQYg==', 'YTWP FRIDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86963393773?pwd=1COGPcObkVxkLio0Eb9ZWLwFyD6kCj.1', NULL, '2025-10-17 12:30:00', 120, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-15 14:37:21', NULL, NULL),
(11, NULL, '86739630882', '0IVMJpEvQM+ACy+Rt3yAyw==', 'YTWP FRIDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86739630882?pwd=FyU7OVqbpwpN1fdgtj7YsNpWHhwQsb.1', NULL, '2025-10-24 12:30:00', 120, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_299b207645764d2ea6eb1bcaffcef5b3\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-18 03:34:08', NULL, NULL),
(12, NULL, '86493203435', 'ypV9+ZhgR+uat1ZIgzwtrg==', 'YTWP TEST MEETING', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86493203435?pwd=9jU8jbtgW2xN2NmoZ4e8EbCKYCNq32.1', NULL, '2025-10-29 16:30:00', 60, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":false,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_29c05bf539a546d39beaa23d901c6492\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":false,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-18 03:34:08', NULL, NULL),
(13, NULL, '86501867853', 'h9SHP7GnRMuLjBbjt2GSIA==', 'YTWP FRIDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86501867853?pwd=ryGZMT1OLCajqqFq9RaeXsuVN9uscp.1', NULL, '2025-10-31 12:30:00', 120, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_8420ab30f0814f16aa75b75371392e7a\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-18 03:34:09', NULL, NULL),
(14, NULL, '87345326777', 'TlwmVO6UT9+t/NGjKMhcSQ==', 'YTWP SUNDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/87345326777?pwd=ODpxds8coXb25YuvFUs34cbyiWylib.1', NULL, '2025-11-02 01:30:00', 120, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_b0ebf3becba5457e886424d515ae8ae9\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-18 03:34:10', NULL, NULL),
(15, NULL, '86120198291', 'rq5GIl1EQwagX1ME8GZ2OQ==', 'YTWP TUESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86120198291?pwd=U8iVQPAC7frQFM83iXa2qssbVZA1WE.1', NULL, '2025-11-04 12:30:00', 120, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_acf295ca89ad4d848f873016192132c5\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-18 03:34:10', NULL, NULL),
(31, NULL, '85787238665', NULL, 'YTWP SATURDAY WEEKEND YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/85787238665?pwd=7cjujPj9Mm1yUAkNgue09GFZaIbMNa.1', NULL, '2025-11-08 07:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-10 21:40:43', NULL, NULL),
(37, NULL, '84154041853', 'waHcwRtAQrC63ZvvrxNpkQ==', 'YTWP SUNDAY WEEKEND YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84154041853?pwd=yemLjz1v9Qnk9ZpF1SKxpEeU1alv5M.1', NULL, '2025-11-09 01:30:00', 120, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_11312fa08106422fb4d2a6fe2c467e4f\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-08 18:45:02', '2025-11-18 03:34:11', NULL, NULL),
(38, 13, '84158746431', '85L7tmz/TiS2bFRam+sDLw==', 'na', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84158746431?pwd=fgWcEO3JUbSD1OElJCYM38Nkplvg9u.1', NULL, '2025-11-29 18:41:00', 30, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, 1, '2025-11-09 19:09:56', '2025-11-15 14:46:08', NULL, NULL),
(39, NULL, '81413784587', NULL, 'YTWP MONDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/81413784587?pwd=wHxagc4312icqNLBEdlHbNBjKpoVxk.1', NULL, '2025-11-10 06:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-09 15:42:47', '2025-11-10 21:40:43', NULL, NULL),
(41, NULL, '84953200036', NULL, 'YTWP TUESDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84953200036?pwd=Ym9kfiAHp9StlK0QoCstu4DSnzZvTb.1', NULL, '2025-11-11 06:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-10 20:25:11', '2025-11-10 20:25:11', NULL, NULL),
(42, NULL, '82103190845', 'yTOZb+mATNymu5idEyLf5g==', 'My Meeting 11 Nov', NULL, NULL, NULL, 'https://us02web.zoom.us/j/82103190845?pwd=GlZNMqIIYZ1b7tXR6V0aDH1mwutSiH.1', NULL, '2025-11-10 20:33:00', 5, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":false,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":true,\"watermark\":false,\"use_pmi\":false,\"approval_type\":0,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":true,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":true,\"alternative_host_manage_cloud_recording\":true,\"close_registration\":false,\"show_share_button\":true,\"allow_multiple_devices\":true,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":true,\"authentication_option\":\"signIn_pQVlMOo0Tk6SMjfjMcajHA\",\"authentication_name\":\"Sign in to Zoom\",\"authentication_domains\":\"\",\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":false,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"summary_template_id\":\"1e1356ad\",\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":true,\"device_testing\":false,\"focus_mode\":false,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-10 20:31:02', '2025-11-18 03:34:12', NULL, NULL),
(48, NULL, '82998000617', 'YoTnz7SaR12WMvOeyIvzdg==', 'YTWP NUTRITION CONSULTATION ', NULL, NULL, NULL, 'https://us02web.zoom.us/j/82998000617?pwd=B9GFeAXcxrwi5bmZX25Fr1k13ieRhs.1', NULL, '2025-11-12 04:00:00', 60, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":false,\"participant_video\":false,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_576cda00d68b42c6b95ba38c985d9eb1\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":false,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, NULL, '2025-11-15 14:37:21', '2025-11-18 03:34:14', NULL, NULL),
(50, NULL, '89895970626', 'XGug5+N0StaTg0cxFv1AeA==', 'YTWP WEDNESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/89895970626?pwd=Cbzlk5sGk2WxBzezeIHwGuW8h2OGhb.1', NULL, '2025-11-12 12:30:00', 120, 'scheduled', 'one-time', NULL, 16, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_2775284f1ed144bba552b886dd8ecd31\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, NULL, '2025-11-15 14:37:21', '2025-11-18 11:52:36', NULL, NULL),
(55, NULL, '84900745486', 'rRRT45PoR1el+SWqR8B+Lw==', 'YTWP INTERVIEW ', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84900745486?pwd=cE2vNLHDTt91kMQQY9bFDa2Oh9Zcvm.1', NULL, '2025-11-13 15:00:00', 60, 'scheduled', 'one-time', NULL, 3, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_bdc5509ac88648eb8162f3b7343aba13\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":false,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, NULL, '2025-11-15 14:37:21', '2025-11-18 03:34:15', NULL, NULL),
(56, NULL, '82656002481', 'BIijTD2qSXSwC5gwP9gYiA==', 'YTWP CNP CONSULTATION ', NULL, NULL, NULL, 'https://us02web.zoom.us/j/82656002481?pwd=wvQYVWxCoaO5jKpahaCYluH3TJA8FD.1', NULL, '2025-11-14 11:00:00', 60, 'scheduled', 'one-time', NULL, 3, '{\"host_video\":false,\"participant_video\":false,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_99e495e2eee24b8989e0a5e3ce54db19\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":false,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, NULL, '2025-11-15 14:37:21', '2025-11-18 03:34:15', NULL, NULL),
(57, NULL, '89715021295', '0ISLn+FPQCeND8h7HUr6mw==', 'YTWP SATURDAY WEEKEND YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/89715021295?pwd=HUxCxwyGjumX1hWDnavWK7Kw8VXxwB.1', NULL, '2025-11-15 01:30:00', 120, 'scheduled', 'one-time', NULL, 15, '[]', 1, NULL, 0, NULL, '2025-11-15 14:37:21', '2025-11-15 18:05:56', NULL, NULL),
(58, NULL, '81991176269', 'wG5zwIioRZ+4Am/IJ8rZ7w==', 'YTWP SUNDAY WEEKEND YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/81991176269?pwd=CtKlskBM3luJPFTYr3YXBdnhOhT8Ow.1', NULL, '2025-11-16 01:30:00', 120, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, NULL, '2025-11-15 17:34:04', '2025-11-16 09:23:40', NULL, NULL),
(64, NULL, '83904492315', 'TE/FwccxR5SzonO3n1l+hg==', 'YTWP MONDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/83904492315?pwd=9BphIONkM7s4XzVWA1lzrjdpHwmfMZ.1', NULL, '2025-11-17 00:30:00', 120, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, NULL, '2025-11-17 11:09:01', '2025-11-17 11:09:01', NULL, NULL),
(71, NULL, '89897727778', '/5lnfmwnT0+2csmsTrRIcw==', 'YTWP MENTAL HEALTH SESSION DISCUSSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/89897727778?pwd=E7j8EwsmzkbfR5K38x6aKAbd37Mbi8.1', NULL, '2025-11-17 08:30:00', 60, 'scheduled', 'one-time', NULL, 0, '[]', 1, NULL, 0, NULL, '2025-11-17 06:38:30', '2025-11-17 06:38:30', NULL, NULL);
INSERT INTO `zoom_meetings` (`id`, `class_schedule_id`, `meeting_id`, `uuid`, `topic`, `description`, `agenda`, `start_url`, `join_url`, `password`, `start_time`, `duration`, `status`, `meeting_type`, `recurrence_pattern`, `participants_count`, `settings`, `authentication_required`, `authentication_domains`, `waiting_room_enabled`, `created_by`, `created_at`, `updated_at`, `parent_meeting_id`, `occurrence_id`) VALUES
(87, NULL, '85721699167', '8LqcJqOgScypU3vSA7bOHg==', 'YTWP MONDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/85721699167?pwd=Pn4HuslZRZgbny5Mpg1laYfzI6Vf9q.1', NULL, '2025-11-17 12:30:00', 120, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_58998ad7831b4b32afb8f2cb4f0de323\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, NULL, '2025-11-17 15:16:14', '2025-11-18 03:34:16', NULL, NULL),
(91, NULL, '86175526173', 'VYY9n55VT1Gfrs+nU4KwVg==', 'My Meeting 11 Nov Test', 'ns', NULL, NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', '686728', '2025-11-19 05:00:00', 30, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":true,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"cloud\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":true,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":true,\"alternative_host_manage_cloud_recording\":true,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":false,\"meeting_authentication\":true,\"authentication_option\":\"signIn_pQVlMOo0Tk6SMjfjMcajHA\",\"authentication_name\":\"Sign in to Zoom\",\"authentication_domains\":\"\",\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_5f71427607494d3db733b0acdbf86653\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":false,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-17 18:24:50', '2025-11-18 03:34:17', NULL, NULL),
(92, NULL, '87589042785', 'DPv6wbAbQrmLxq2os9Lu4g==', 'YTWP TUESDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/87589042785?pwd=eIxBs6yFeUjcE6HTWNFzMJTyBRHMko.1', NULL, '2025-11-18 00:30:00', 120, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":false,\"watermark\":false,\"use_pmi\":false,\"approval_type\":2,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":false,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":false,\"alternative_host_manage_cloud_recording\":false,\"close_registration\":false,\"show_share_button\":false,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":false,\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":true,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false,\"channel_id\":\"web_sch_076e40d205644fa9ae759f7fcf23e6c1\"},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":false,\"device_testing\":false,\"focus_mode\":true,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, NULL, '2025-11-18 03:28:46', '2025-11-18 03:34:17', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `zoom_meeting_attendance`
--

CREATE TABLE `zoom_meeting_attendance` (
  `id` bigint UNSIGNED NOT NULL,
  `meeting_uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_time` timestamp NULL DEFAULT NULL,
  `leave_time` timestamp NULL DEFAULT NULL,
  `duration` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `zoom_meeting_registrants`
--

CREATE TABLE `zoom_meeting_registrants` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `zoom_meeting_id` bigint UNSIGNED DEFAULT NULL,
  `meeting_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registrant_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `personalized_join_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('registered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registered',
  `is_manual` tinyint(1) NOT NULL DEFAULT '0',
  `is_auto` tinyint(1) NOT NULL DEFAULT '1',
  `is_recurring_exempt` tinyint(1) NOT NULL DEFAULT '0',
  `invitation_sent_at` timestamp NULL DEFAULT NULL,
  `reminder_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zoom_meeting_registrants`
--

INSERT INTO `zoom_meeting_registrants` (`id`, `user_id`, `zoom_meeting_id`, `meeting_id`, `email`, `first_name`, `registrant_id`, `join_url`, `personalized_join_url`, `status`, `is_manual`, `is_auto`, `is_recurring_exempt`, `invitation_sent_at`, `reminder_sent_at`, `created_at`, `updated_at`) VALUES
(116, 1, 91, '86175526173', 'csenerds@gmail.com', 'Prachi Dhillon', NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', NULL, 'registered', 0, 1, 0, '2025-11-17 18:35:06', NULL, '2025-11-17 18:35:02', '2025-11-17 18:35:06'),
(117, 15, 91, '86175526173', 'priya@example.com', 'Priya Patel', NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', NULL, 'registered', 0, 1, 0, '2025-11-17 18:35:14', NULL, '2025-11-17 18:35:07', '2025-11-17 18:35:14'),
(118, 13, 91, '86175526173', 'prachi@yogastudio.com', 'Prachi Dhillon', NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', NULL, 'registered', 0, 1, 0, '2025-11-17 18:35:17', NULL, '2025-11-17 18:35:16', '2025-11-17 18:35:17'),
(119, 18, 91, '86175526173', 'vikram@example.com', 'Vikram Mehta', NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', NULL, 'registered', 0, 1, 0, '2025-11-17 18:35:19', NULL, '2025-11-17 18:35:18', '2025-11-17 18:35:19'),
(120, 19, 91, '86175526173', 'RAI.REYANSH1@GMAIL.COM', 'Reyansh', NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', NULL, 'registered', 0, 1, 0, '2025-11-17 18:35:21', NULL, '2025-11-17 18:35:20', '2025-11-17 18:35:21'),
(121, 22, 91, '86175526173', 'abc1010013@gmail.com', 'Nagender Kumar', NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', NULL, 'registered', 0, 1, 0, '2025-11-17 18:35:22', NULL, '2025-11-17 18:35:21', '2025-11-17 18:35:22'),
(122, 23, 91, '86175526173', 'Starkdsouza786@gmail.com', 'Pawan Kumar', NULL, 'https://us02web.zoom.us/j/86175526173?pwd=0tsBoCQb5XU5DepZDE2DQZw5bKIoPS.1', NULL, 'registered', 0, 1, 0, '2025-11-17 18:35:24', NULL, '2025-11-17 18:35:23', '2025-11-17 18:35:24');

-- --------------------------------------------------------

--
-- Table structure for table `zoom_meeting_user`
--

CREATE TABLE `zoom_meeting_user` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `zoom_meeting_id` bigint UNSIGNED NOT NULL,
  `joined_at` timestamp NULL DEFAULT NULL,
  `left_at` timestamp NULL DEFAULT NULL,
  `duration_seconds` int NOT NULL DEFAULT '0' COMMENT 'Duration in seconds',
  `attended` tinyint(1) NOT NULL DEFAULT '0',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classes_instructor_id_foreign` (`instructor_id`);

--
-- Indexes for table `class_schedules`
--
ALTER TABLE `class_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_schedules_instructor_id_foreign` (`instructor_id`),
  ADD KEY `class_schedules_class_id_foreign` (`class_id`);

--
-- Indexes for table `class_schedule_user`
--
ALTER TABLE `class_schedule_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_schedule_user_user_id_class_schedule_id_unique` (`user_id`,`class_schedule_id`),
  ADD KEY `class_schedule_user_class_schedule_id_foreign` (`class_schedule_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `meeting_attendances`
--
ALTER TABLE `meeting_attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meeting_attendances_zoom_meeting_id_user_id_unique` (`zoom_meeting_id`,`user_id`),
  ADD UNIQUE KEY `meeting_attendances_meeting_email_unique` (`zoom_meeting_id`,`zoom_email`),
  ADD UNIQUE KEY `meeting_attendances_meeting_participant_unique` (`zoom_meeting_id`,`zoom_participant_id`),
  ADD UNIQUE KEY `meeting_attendances_meeting_registrant_unique` (`zoom_meeting_id`,`zoom_registrant_id`),
  ADD KEY `meeting_attendances_user_id_foreign` (`user_id`);

--
-- Indexes for table `meeting_invitations`
--
ALTER TABLE `meeting_invitations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meeting_invitations_zoom_meeting_id_email_unique` (`zoom_meeting_id`,`email`),
  ADD KEY `meeting_invitations_user_id_foreign` (`user_id`),
  ADD KEY `meeting_invitations_status_sent_at_index` (`status`,`sent_at`),
  ADD KEY `meeting_invitations_zoom_meeting_id_index` (`zoom_meeting_id`),
  ADD KEY `meeting_invitations_email_index` (`email`);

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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_razorpay_payment_id_unique` (`razorpay_payment_id`),
  ADD KEY `payments_user_id_foreign` (`user_id`),
  ADD KEY `payments_subscription_order_id_foreign` (`subscription_order_id`),
  ADD KEY `payments_razorpay_order_id_status_index` (`razorpay_order_id`,`status`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_requests`
--
ALTER TABLE `plan_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plan_requests_user_id_foreign` (`user_id`),
  ADD KEY `plan_requests_plan_id_foreign` (`plan_id`),
  ADD KEY `plan_requests_processed_by_foreign` (`processed_by`);

--
-- Indexes for table `recordings`
--
ALTER TABLE `recordings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recordings_zoom_meeting_id_foreign` (`zoom_meeting_id`);

--
-- Indexes for table `recording_accesses`
--
ALTER TABLE `recording_accesses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `recording_accesses_recording_id_user_id_unique` (`recording_id`,`user_id`),
  ADD KEY `recording_accesses_user_id_foreign` (`user_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_user_id_foreign` (`user_id`),
  ADD KEY `subscriptions_plan_id_foreign` (`plan_id`),
  ADD KEY `subscriptions_upgraded_from_id_foreign` (`upgraded_from_id`);

--
-- Indexes for table `subscription_histories`
--
ALTER TABLE `subscription_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscription_histories_user_id_foreign` (`user_id`),
  ADD KEY `subscription_histories_subscription_id_foreign` (`subscription_id`),
  ADD KEY `subscription_histories_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `subscription_orders`
--
ALTER TABLE `subscription_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscription_orders_razorpay_order_id_unique` (`razorpay_order_id`),
  ADD KEY `subscription_orders_plan_id_foreign` (`plan_id`),
  ADD KEY `subscription_orders_user_id_plan_id_index` (`user_id`,`plan_id`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_redemptions`
--
ALTER TABLE `subscription_redemptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscription_redemptions_subscription_id_foreign` (`subscription_id`),
  ADD KEY `subscription_redemptions_user_id_foreign` (`user_id`);

--
-- Indexes for table `trial_intakes`
--
ALTER TABLE `trial_intakes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trial_intakes_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `yoga_classes`
--
ALTER TABLE `yoga_classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `yoga_classes_instructor_id_foreign` (`instructor_id`);

--
-- Indexes for table `zoom_meetings`
--
ALTER TABLE `zoom_meetings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `zoom_meetings_class_schedule_id_foreign` (`class_schedule_id`),
  ADD KEY `zoom_meetings_created_by_foreign` (`created_by`),
  ADD KEY `zoom_meetings_meeting_type_start_time_index` (`meeting_type`,`start_time`),
  ADD KEY `zoom_meetings_parent_meeting_id_index` (`parent_meeting_id`);

--
-- Indexes for table `zoom_meeting_attendance`
--
ALTER TABLE `zoom_meeting_attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `zoom_meeting_attendance_email_index` (`email`);

--
-- Indexes for table `zoom_meeting_registrants`
--
ALTER TABLE `zoom_meeting_registrants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `zoom_meeting_registrants_meeting_id_email_unique` (`meeting_id`,`email`),
  ADD KEY `zoom_meeting_registrants_email_index` (`email`),
  ADD KEY `zoom_meeting_registrants_user_id_index` (`user_id`),
  ADD KEY `zoom_meeting_registrants_zoom_meeting_id_index` (`zoom_meeting_id`),
  ADD KEY `zoom_meeting_registrants_email_status_index` (`email`,`status`);

--
-- Indexes for table `zoom_meeting_user`
--
ALTER TABLE `zoom_meeting_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `zoom_meeting_user_user_id_zoom_meeting_id_unique` (`user_id`,`zoom_meeting_id`),
  ADD KEY `zoom_meeting_user_zoom_meeting_id_foreign` (`zoom_meeting_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `class_schedules`
--
ALTER TABLE `class_schedules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `class_schedule_user`
--
ALTER TABLE `class_schedule_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meeting_attendances`
--
ALTER TABLE `meeting_attendances`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `meeting_invitations`
--
ALTER TABLE `meeting_invitations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `plan_requests`
--
ALTER TABLE `plan_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recordings`
--
ALTER TABLE `recordings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recording_accesses`
--
ALTER TABLE `recording_accesses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subscription_histories`
--
ALTER TABLE `subscription_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `subscription_orders`
--
ALTER TABLE `subscription_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscription_redemptions`
--
ALTER TABLE `subscription_redemptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trial_intakes`
--
ALTER TABLE `trial_intakes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `yoga_classes`
--
ALTER TABLE `yoga_classes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `zoom_meetings`
--
ALTER TABLE `zoom_meetings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `zoom_meeting_attendance`
--
ALTER TABLE `zoom_meeting_attendance`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `zoom_meeting_registrants`
--
ALTER TABLE `zoom_meeting_registrants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `zoom_meeting_user`
--
ALTER TABLE `zoom_meeting_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_schedules`
--
ALTER TABLE `class_schedules`
  ADD CONSTRAINT `class_schedules_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `yoga_classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_schedules_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_schedule_user`
--
ALTER TABLE `class_schedule_user`
  ADD CONSTRAINT `class_schedule_user_class_schedule_id_foreign` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_schedule_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meeting_attendances`
--
ALTER TABLE `meeting_attendances`
  ADD CONSTRAINT `meeting_attendances_zoom_meeting_id_foreign` FOREIGN KEY (`zoom_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meeting_invitations`
--
ALTER TABLE `meeting_invitations`
  ADD CONSTRAINT `meeting_invitations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meeting_invitations_zoom_meeting_id_foreign` FOREIGN KEY (`zoom_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_subscription_order_id_foreign` FOREIGN KEY (`subscription_order_id`) REFERENCES `subscription_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `plan_requests`
--
ALTER TABLE `plan_requests`
  ADD CONSTRAINT `plan_requests_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `plan_requests_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `plan_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recordings`
--
ALTER TABLE `recordings`
  ADD CONSTRAINT `recordings_zoom_meeting_id_foreign` FOREIGN KEY (`zoom_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recording_accesses`
--
ALTER TABLE `recording_accesses`
  ADD CONSTRAINT `recording_accesses_recording_id_foreign` FOREIGN KEY (`recording_id`) REFERENCES `recordings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recording_accesses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscriptions_upgraded_from_id_foreign` FOREIGN KEY (`upgraded_from_id`) REFERENCES `subscriptions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscription_histories`
--
ALTER TABLE `subscription_histories`
  ADD CONSTRAINT `subscription_histories_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscription_histories_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subscription_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscription_orders`
--
ALTER TABLE `subscription_orders`
  ADD CONSTRAINT `subscription_orders_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscription_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscription_redemptions`
--
ALTER TABLE `subscription_redemptions`
  ADD CONSTRAINT `subscription_redemptions_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscription_redemptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trial_intakes`
--
ALTER TABLE `trial_intakes`
  ADD CONSTRAINT `trial_intakes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `yoga_classes`
--
ALTER TABLE `yoga_classes`
  ADD CONSTRAINT `yoga_classes_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zoom_meetings`
--
ALTER TABLE `zoom_meetings`
  ADD CONSTRAINT `zoom_meetings_class_schedule_id_foreign` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `zoom_meetings_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `zoom_meetings_parent_meeting_id_foreign` FOREIGN KEY (`parent_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zoom_meeting_registrants`
--
ALTER TABLE `zoom_meeting_registrants`
  ADD CONSTRAINT `zoom_meeting_registrants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `zoom_meeting_registrants_zoom_meeting_id_foreign` FOREIGN KEY (`zoom_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zoom_meeting_user`
--
ALTER TABLE `zoom_meeting_user`
  ADD CONSTRAINT `zoom_meeting_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `zoom_meeting_user_zoom_meeting_id_foreign` FOREIGN KEY (`zoom_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
