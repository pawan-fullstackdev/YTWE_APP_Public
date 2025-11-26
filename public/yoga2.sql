-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 12, 2025 at 02:34 AM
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
-- Database: `yoga2`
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
  `user_id` bigint UNSIGNED NOT NULL,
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

INSERT INTO `meeting_attendances` (`id`, `zoom_meeting_id`, `user_id`, `join_time`, `leave_time`, `duration`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(46, 46, 1, '2025-11-11 16:52:12', '2025-11-11 16:53:12', 60, 'joined', NULL, '2025-11-11 17:02:21', '2025-11-11 17:02:21');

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
(1, 51, 1, 'csenerds@gmail.com', 'sent', '2025-11-11 17:42:40', NULL, NULL, 0, '2025-11-11 17:42:40', '2025-11-11 17:42:40'),
(2, 51, 20, 'Starkdsouza786@gmail.com', 'sent', '2025-11-11 17:42:42', NULL, NULL, 0, '2025-11-11 17:42:42', '2025-11-11 17:42:42');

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
(50, '2025_11_11_112039_add_missing_fields_to_subscriptions_table', 18),
(51, '2025_11_11_174053_add_personalized_fields_to_zoom_registrants', 19),
(52, '2025_11_11_174524_add_authentication_fields_to_zoom_meetings', 19),
(53, '2025_11_12_000001_add_recurring_support_to_zoom_meetings_table', 19),
(54, '2025_11_12_000002_enhance_zoom_meeting_registrants_table', 20),
(55, '2025_11_12_000003_create_meeting_invitations_table', 20),
(56, '2024_11_11_181700_create_plan_requests_table', 21),
(58, '2025_11_12_003120_create_notifications_table', 22);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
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
(4, 'Balance Plan', 28, 50, 1599.00, 'For working professionals juggling job,\r\n home, and health', NULL, 1, '2025-11-10 16:51:47', '2025-11-10 16:51:47'),
(5, 'Consistency Plan (Most Popular)', 45, 90, 2499.00, 'For those who’ve seen results and want sustainable progress', NULL, 1, '2025-11-10 16:52:19', '2025-11-10 16:56:18'),
(6, 'Discipline Plan', 60, 120, 3299.00, 'For individuals who’ve made yoga part of\r\n their weekly lifestyle', NULL, 1, '2025-11-10 16:52:50', '2025-11-10 16:52:50'),
(7, 'Transformation Plan', 100, 180, 5299.00, 'For members committed to visible body\r\n change and mental calm', NULL, 1, '2025-11-10 16:53:20', '2025-11-10 16:53:20'),
(8, 'Commitment Plan', 150, 260, 7799.00, 'For long-term members serious about\r\n health & structure', NULL, 1, '2025-11-10 16:53:54', '2025-11-10 16:53:54'),
(9, 'Lifestyle Plan', 180, 300, 9299.00, 'For those who’ve made wellness a non\r\nnegotiable way of life', NULL, 1, '2025-11-10 16:54:25', '2025-11-10 16:54:25');

-- --------------------------------------------------------

--
-- Table structure for table `plan_requests`
--

CREATE TABLE `plan_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `message` text COLLATE utf8mb4_unicode_ci,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `requested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_at` timestamp NULL DEFAULT NULL,
  `processed_by` bigint UNSIGNED DEFAULT NULL,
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
  `remaining_sessions` int NOT NULL DEFAULT '0',
  `valid_until` date NOT NULL,
  `status` enum('active','expired') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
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

INSERT INTO `subscriptions` (`id`, `user_id`, `plan_id`, `remaining_sessions`, `valid_until`, `status`, `confirmed_sent`, `expiry_reminder_sent`, `expired_sent`, `post_expiry_2_sent`, `post_expiry_7_sent`, `last_unused_reminder_sent_at`, `created_at`, `updated_at`) VALUES
(3, 1, 1, 10, '2025-11-20', 'active', 0, 0, 0, 0, 0, NULL, '2025-11-08 09:28:25', '2025-11-08 09:28:25'),
(4, 15, 1, 10, '2025-11-10', 'expired', 0, 0, 0, 0, 0, NULL, '2025-11-08 19:07:00', '2025-11-11 08:31:11'),
(5, 13, 1, 10, '2025-12-19', 'active', 0, 0, 0, 0, 0, NULL, '2025-11-08 19:11:40', '2025-11-08 19:11:40'),
(6, 18, 6, 60, '2026-03-10', 'active', 0, 0, 0, 0, 0, NULL, '2025-11-10 16:58:42', '2025-11-10 16:58:42'),
(7, 1, 1, 10, '2025-12-11', 'active', 0, 0, 0, 0, 0, NULL, '2025-11-11 06:08:52', '2025-11-11 06:08:52'),
(8, 9, 3, 10, '2025-12-09', 'active', 0, 0, 0, 0, 0, NULL, '2025-11-11 07:19:08', '2025-11-11 08:30:13'),
(9, 1, 1, 18, '2025-12-27', 'active', 0, 0, 0, 0, 0, NULL, '2025-11-11 07:37:34', '2025-11-11 07:37:34'),
(10, 3, 3, 16, '2025-12-09', 'active', 0, 0, 0, 0, 0, NULL, '2025-11-11 08:38:11', '2025-11-11 08:41:26'),
(13, 20, 4, 28, '2025-12-31', 'active', 1, 0, 0, 0, 0, NULL, '2025-11-11 08:50:20', '2025-11-11 08:50:22'),
(14, 20, 4, 28, '2026-01-01', 'active', 1, 0, 0, 0, 0, NULL, '2025-11-11 18:30:29', '2025-11-11 18:30:32');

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

INSERT INTO `users` (`id`, `name`, `email`, `bio`, `website`, `location`, `active`, `phone`, `role`, `email_verified_at`, `password`, `profile_photo_path`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Prachi Dhillon', 'csenerds@gmail.com', NULL, NULL, NULL, 1, '+91 78890 41267', 'admin', NULL, '$2y$10$H9kptEOCIkaybmTu1Eum5OnI.lN1zAgaVOElSP9Qcq6efIccsqQOi', 'profile-photos/profile-1-1762875826.png', 'ghAOaAIiwTojLM4LsUVd7DiZzOB5AnKs7QkL9rhwb5i0vo4LoUnkOCA6PKCq', '2025-11-07 05:58:50', '2025-11-11 15:43:46'),
(2, 'Yoga Instructor', 'instructor@yogastudio.com', NULL, NULL, NULL, 1, NULL, 'admin', NULL, '$2y$10$zW2p8IJYxxBMv3w7tCFMvOHPmCjMsAG.TCSQnPBwzBwKDzJGHDu7.', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(3, 'Student 1', 'student1@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$ya6lftcyocfQb3j/kIILQOrBTLmnzHMdqAfWnmvhS7IMxxjQ.NxEK', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(4, 'Student 2', 'student2@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$cGug72WGDB1YDEyYyb/M.eIm/rZdobPIsyRy4e6llljRCmSd5ZNWu', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(5, 'Student 3', 'student3@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$gc/UuyYDFcNrjlmTSgEPQO/bawf2rGvv.lYayR84eAtD3m79jH/z6', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(6, 'Student 4', 'student4@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$VJ8msl.jvMbJk/N9cF79oO3Z9N7XyANoum2PJM7WMWZjMfd2t/98m', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(7, 'Student 5', 'student5@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$MuakCv8RPIHeYhukpD8cZ.AoRDty0I2fJNdb9Xi9isRtnxAen5Kq.', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(8, 'Student 6', 'student6@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$jPRoRjI9MiQNTm4OZMyC4uYHx9SKLnU6hfRHy/ljFi4OTZWrQakwy', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(9, 'Student 7', 'student7@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$OWrjly1V.KMdajMx0Hy5pOMbNV0fjdQyarQfrXCAlrzKozaaYBuOW', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(10, 'Student 8', 'student8@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$Wc5e8hrlrTfABbsBrb75GeUNwivra77u0zEtTP7tArf0uVoRRR27m', NULL, NULL, '2025-11-07 05:58:50', '2025-11-07 05:58:50'),
(11, 'Student 9', 'student9@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$qBM.mwFmfjxjP3VzQld3fOiAQX1jby3siOWiQPnkl0.1bsdRGNu4i', NULL, NULL, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(12, 'Student 10', 'student10@example.com', NULL, NULL, NULL, 1, NULL, 'user', NULL, '$2y$10$AprA0kwFU4iS.1E2wJHF.e0vJ4vLqXqgeMQRqoGchLq3EkN5q49Ga', NULL, NULL, '2025-11-07 05:58:51', '2025-11-07 05:58:51'),
(13, 'Prachi Dhillon', 'prachi@yogastudio.com', NULL, NULL, NULL, 1, NULL, 'instructor', '2025-11-07 06:10:35', '$2y$10$aF0fFBCGJ9vcDTpaDkTWGOPQO..LQjTPWIfZmg1nxQs3TBU5sCybG', NULL, NULL, '2025-11-07 06:10:35', '2025-11-07 06:10:35'),
(14, 'Rahul Sharma', 'rahul@example.com', NULL, NULL, NULL, 1, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$Wij3WjZh8u2mFYIUdNN7CuViGTwm7kDLTwyyCZKWlh.pTrzQct1xy', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(15, 'Priya Patel', 'priya@example.com', NULL, NULL, NULL, 1, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$AUE/2ozPJoXF/wkBpU6st.AqkNR8MYyglvZS2l8gZ2Me8yVlj.17y', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(16, 'Amit Singh', 'amit@example.com', NULL, NULL, NULL, 1, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$2JY6dH6.3o1KeMLLiS/u3.VQKXfVGa4BbVJVg0Rkrp49aYS0SVgzS', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(17, 'Neha Gupta', 'neha@example.com', NULL, NULL, NULL, 1, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$D2Q1x/t8s30Fp5h.aaMu/eaZEcT6vU.HMLeix1nRHIij3KchiXxXG', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(18, 'Vikram Mehta', 'vikram@example.com', NULL, NULL, NULL, 1, NULL, 'user', '2025-11-07 06:10:36', '$2y$10$mFkeUvY4f1ihWPwB1MLYguvody1xV1KSMJTiHg3xF9KUXW4Cmfh4m', NULL, NULL, '2025-11-07 06:10:36', '2025-11-07 06:10:36'),
(20, 'Pawan', 'Starkdsouza786@gmail.com', NULL, NULL, NULL, 1, NULL, 'user', '2025-11-11 19:41:41', '$2y$10$U/oaKrGexpvxh5Y.mAtRgucBCyq2bVh90/nNMO/b1MrL5zNyC1tOW', 'profile-photos/profile-20-1762890339.jpg', NULL, '2025-11-11 08:50:20', '2025-11-11 19:45:39');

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
  `meeting_type` enum('one-time','recurring') NOT NULL DEFAULT 'one-time',
  `recurrence_pattern` json DEFAULT NULL,
  `participants_count` int UNSIGNED NOT NULL DEFAULT '0',
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `authentication_required` tinyint(1) NOT NULL DEFAULT '1',
  `authentication_domains` json DEFAULT NULL,
  `waiting_room_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `parent_meeting_id` bigint UNSIGNED DEFAULT NULL,
  `occurrence_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `zoom_meetings`
--

INSERT INTO `zoom_meetings` (`id`, `class_schedule_id`, `meeting_id`, `uuid`, `topic`, `description`, `agenda`, `start_url`, `join_url`, `password`, `start_time`, `duration`, `status`, `meeting_type`, `recurrence_pattern`, `participants_count`, `settings`, `authentication_required`, `authentication_domains`, `waiting_room_enabled`, `created_by`, `created_at`, `updated_at`, `parent_meeting_id`, `occurrence_id`) VALUES
(3, NULL, '81302813342', NULL, 'YTWP TUESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/81302813342?pwd=AKgcbYAmLe35rFH8kpYp2xPtewmwTO.1', NULL, '2025-10-07 18:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-11 17:04:10', NULL, NULL),
(4, NULL, '85738491180', NULL, 'YTWP WEDNESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/85738491180?pwd=VRuaioub5ippxtMyaxa8Wljgln76vN.1', NULL, '2025-10-08 18:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-11 17:04:10', NULL, NULL),
(5, NULL, '86168812311', NULL, 'YTWP THURSDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86168812311?pwd=tg1TxBvGMatbM6t1Sbus1gbSl4Y78S.1', NULL, '2025-10-09 06:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-11 17:04:10', NULL, NULL),
(6, NULL, '85739823190', NULL, 'YTWP THURSDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/85739823190?pwd=dy7gWCd8OBLTLANrpKyv6ASX3qGbU0.1', NULL, '2025-10-09 18:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-11 17:04:10', NULL, NULL),
(7, NULL, '82679269579', NULL, 'YTWP WEDNESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/82679269579?pwd=itU2PTau1gJJbafolAoaxMuxRgqnBj.1', NULL, '2025-10-15 18:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(8, NULL, '84808452477', NULL, 'YTWP NUTRITION CONSULTATION ', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84808452477?pwd=xXa4cpG654DyC2AyqNylO1ZzH7CrCu.1', NULL, '2025-10-16 19:30:00', 60, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(9, NULL, '84415233290', NULL, 'YTWP FRIDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84415233290?pwd=6H9azPoMVO3M23ov7Q7nEYzzXC3UUh.1', NULL, '2025-10-17 06:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(10, NULL, '86963393773', NULL, 'YTWP FRIDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86963393773?pwd=1COGPcObkVxkLio0Eb9ZWLwFyD6kCj.1', NULL, '2025-10-17 18:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(11, NULL, '86739630882', NULL, 'YTWP FRIDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86739630882?pwd=FyU7OVqbpwpN1fdgtj7YsNpWHhwQsb.1', NULL, '2025-10-24 18:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(12, NULL, '86493203435', NULL, 'YTWP TEST MEETING', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86493203435?pwd=9jU8jbtgW2xN2NmoZ4e8EbCKYCNq32.1', NULL, '2025-10-29 22:00:00', 60, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(13, NULL, '86501867853', NULL, 'YTWP FRIDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86501867853?pwd=ryGZMT1OLCajqqFq9RaeXsuVN9uscp.1', NULL, '2025-10-31 18:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(14, NULL, '87345326777', NULL, 'YTWP SUNDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/87345326777?pwd=ODpxds8coXb25YuvFUs34cbyiWylib.1', NULL, '2025-11-02 07:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(15, NULL, '86120198291', NULL, 'YTWP TUESDAY EVENING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/86120198291?pwd=U8iVQPAC7frQFM83iXa2qssbVZA1WE.1', NULL, '2025-11-04 18:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-08 08:44:04', NULL, NULL),
(31, NULL, '85787238665', NULL, 'YTWP SATURDAY WEEKEND YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/85787238665?pwd=7cjujPj9Mm1yUAkNgue09GFZaIbMNa.1', NULL, '2025-11-08 07:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 00:30:13', '2025-11-11 17:04:10', NULL, NULL),
(37, NULL, '84154041853', NULL, 'YTWP SUNDAY WEEKEND YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84154041853?pwd=yemLjz1v9Qnk9ZpF1SKxpEeU1alv5M.1', NULL, '2025-11-09 07:00:00', 120, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-08 18:45:02', '2025-11-08 18:45:02', NULL, NULL),
(38, 13, '84158746431', NULL, 'na', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84158746431?pwd=fgWcEO3JUbSD1OElJCYM38Nkplvg9u.1', NULL, '2025-11-25 05:41:00', 30, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-09 19:09:56', '2025-11-10 20:25:11', NULL, NULL),
(39, NULL, '81413784587', NULL, 'YTWP MONDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/81413784587?pwd=wHxagc4312icqNLBEdlHbNBjKpoVxk.1', NULL, '2025-11-10 06:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-09 15:42:47', '2025-11-11 17:04:10', NULL, NULL),
(41, NULL, '84953200036', NULL, 'YTWP TUESDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84953200036?pwd=Ym9kfiAHp9StlK0QoCstu4DSnzZvTb.1', NULL, '2025-11-11 06:00:00', 120, 'deleted', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-10 20:25:11', '2025-11-11 17:04:10', NULL, NULL),
(42, NULL, '82103190845', NULL, 'My Meeting 11 Nov', NULL, NULL, NULL, 'https://us02web.zoom.us/j/82103190845?pwd=GlZNMqIIYZ1b7tXR6V0aDH1mwutSiH.1', NULL, '2025-11-11 02:03:00', 5, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-10 20:31:02', '2025-11-10 20:35:15', NULL, NULL),
(43, NULL, '84384285453', NULL, 'YTWP WEDNESDAY MORNING YOGA SESSION', NULL, NULL, NULL, 'https://us02web.zoom.us/j/84384285453?pwd=YiDt2wu5mpUfjbJm4O4fGq3rcEi34z.1', NULL, '2025-11-12 06:00:00', 60, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-11 14:22:57', '2025-11-11 14:22:57', NULL, NULL),
(44, NULL, '84104019230', 'u2bQpXYkSp6QKcF4nNu8ig==', 'Test Meeting for Prachi Dhillon', 'Testing meeting creation and invitation', NULL, NULL, 'https://us02web.zoom.us/j/84104019230?pwd=1dDllyXXcCtVzaaGGei7vu4693wgvq.1', NULL, '2025-11-12 00:05:29', 60, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-11 16:35:30', '2025-11-11 16:39:58', NULL, NULL),
(45, NULL, '83385744099', 'PEcdUj5iS9am+2QqwokBkQ==', 'Test Meeting for Prachi Dhillon', 'Testing meeting creation and invitation', NULL, NULL, 'https://us02web.zoom.us/j/83385744099?pwd=gcEweyioHCBzZSf5YwfQyuoacbaOXg.1', NULL, '2025-11-12 00:06:51', 60, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-11 16:36:53', '2025-11-11 16:39:58', NULL, NULL),
(46, NULL, '88434217805', 'ZeZEBkv2T+SNUazyXTwTXg==', 'Test Meeting for Prachi Dhillon', 'Testing meeting creation and invitation', NULL, NULL, 'https://us02web.zoom.us/j/88434217805?pwd=pXLOhuXahDazXuK0PDQyaAT75kvWvV.1', NULL, '2025-11-11 22:16:00', 3, 'scheduled', 'one-time', NULL, 1, '\"[]\"', 1, NULL, 0, 1, '2025-11-11 16:37:56', '2025-11-11 17:02:21', NULL, NULL),
(47, NULL, '82805627133', NULL, 'Test Meeting for Prachi Dhillon', 'Testing meeting creation and invitation', NULL, NULL, 'https://us02web.zoom.us/j/82805627133?pwd=4T9bCVBnrfMpg5OWUkTD97vECH0SiL.1', NULL, '2025-11-12 00:00:22', 60, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-11 16:39:58', '2025-11-11 16:39:58', NULL, NULL),
(48, NULL, '81092924722', NULL, 'Test Meeting for Prachi Dhillon', 'Testing meeting creation and invitation', NULL, NULL, 'https://us02web.zoom.us/j/81092924722?pwd=7Ymfe6quXus6Um72ksblPYO5Fyzxif.1', NULL, '2025-11-12 00:01:15', 60, 'scheduled', 'one-time', NULL, 0, '\"[]\"', 1, NULL, 0, 1, '2025-11-11 16:39:58', '2025-11-11 16:39:58', NULL, NULL),
(51, NULL, '86735262370', 'XDEHcLm8R7yA0qe3Is9gBQ==', 'My Meeting 11 Nov Test', 'NA', NULL, 'https://us02web.zoom.us/s/86735262370?zak=eyJ0eXAiOiJKV1QiLCJzdiI6IjAwMDAwMiIsInptX3NrbSI6InptX28ybSIsImFsZyI6IkhTMjU2In0.eyJpc3MiOiJ3ZWIiLCJjbHQiOjAsIm1udW0iOiI4NjczNTI2MjM3MCIsImF1ZCI6ImNsaWVudHNtIiwidWlkIjoiUVN4VEpHc19TVDZpa3g5ZDdTZ3ExdyIsInppZCI6IjMwYWExZTFmOTQ4YTRhMzRhYWIzMjk3OGU0NTZkMGI0Iiwic2siOiIwIiwic3R5IjoxMDAsIndjZCI6InVzMDIiLCJleHAiOjE3NjI4OTAxNDgsImlhdCI6MTc2Mjg4Mjk0OCwiYWlkIjoicFFWbE1PbzBUazZTTWpmak1jYWpIQSIsImNpZCI6IiJ9.0DvoAHWrPvAKvcoct14fRLPXa_V1-Qn6Uj4vnbCan8A', 'https://us02web.zoom.us/j/86735262370?pwd=Hx7HAaquoWtDK1cifs6gGHauUiPb2h.1', '499975', '2025-11-13 17:31:00', 30, 'scheduled', 'one-time', NULL, 0, '{\"host_video\":true,\"participant_video\":true,\"cn_meeting\":false,\"in_meeting\":false,\"join_before_host\":false,\"jbh_time\":0,\"mute_upon_entry\":true,\"watermark\":false,\"use_pmi\":false,\"approval_type\":1,\"audio\":\"both\",\"auto_recording\":\"none\",\"auto_add_recording_to_video_management\":{\"enable\":false},\"enforce_login\":true,\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"alternative_host_update_polls\":false,\"alternative_host_manage_meeting_summary\":true,\"alternative_host_manage_cloud_recording\":true,\"close_registration\":false,\"show_share_button\":true,\"allow_multiple_devices\":false,\"registrants_confirmation_email\":true,\"waiting_room\":false,\"request_permission_to_unmute_participants\":false,\"global_dial_in_countries\":[\"US\"],\"global_dial_in_numbers\":[{\"country_name\":\"US\",\"number\":\"+1 719 359 4580\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 253 205 0468\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Tacoma\",\"number\":\"+1 253 215 8782\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Washington DC\",\"number\":\"+1 301 715 8592\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 305 224 1968\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 309 205 3325\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Chicago\",\"number\":\"+1 312 626 6799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"Houston\",\"number\":\"+1 346 248 7799\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 360 209 5623\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 386 347 5053\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 507 473 4847\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 564 217 2000\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"New York\",\"number\":\"+1 646 558 8656\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 646 931 3860\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 669 444 9171\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"city\":\"San Jose\",\"number\":\"+1 669 900 9128\",\"type\":\"toll\",\"country\":\"US\"},{\"country_name\":\"US\",\"number\":\"+1 689 278 1000\",\"type\":\"toll\",\"country\":\"US\"}],\"registrants_email_notification\":true,\"meeting_authentication\":true,\"authentication_option\":\"signIn_pQVlMOo0Tk6SMjfjMcajHA\",\"authentication_name\":\"Sign in to Zoom\",\"authentication_domains\":\"\",\"encryption_type\":\"enhanced_encryption\",\"approved_or_denied_countries_or_regions\":{\"enable\":false},\"breakout_room\":{\"enable\":false},\"internal_meeting\":false,\"continuous_meeting_chat\":{\"enable\":false,\"auto_add_invited_external_users\":false,\"auto_add_meeting_participants\":false},\"participant_focused_meeting\":false,\"push_change_to_calendar\":false,\"resources\":[],\"auto_start_meeting_summary\":false,\"auto_start_ai_companion_questions\":false,\"allow_host_control_participant_mute_state\":false,\"alternative_hosts_email_notification\":true,\"show_join_info\":true,\"device_testing\":false,\"focus_mode\":false,\"meeting_invitees\":[],\"private_meeting\":false,\"email_notification\":true,\"host_save_video_order\":false,\"sign_language_interpretation\":{\"enable\":false},\"email_in_attendee_report\":false}', 1, NULL, 0, 1, '2025-11-11 17:42:28', '2025-11-11 17:43:44', NULL, NULL);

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
  `last_reminder_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zoom_meeting_registrants`
--

INSERT INTO `zoom_meeting_registrants` (`id`, `user_id`, `zoom_meeting_id`, `meeting_id`, `email`, `first_name`, `registrant_id`, `join_url`, `personalized_join_url`, `status`, `is_manual`, `is_auto`, `is_recurring_exempt`, `invitation_sent_at`, `reminder_sent_at`, `last_reminder_sent_at`, `created_at`, `updated_at`) VALUES
(1, 1, 46, '88434217805', 'csenerds@gmail.com', 'Prachi Dhillon', 'uIIv7XH_TeWTW2ieDWll_w', 'https://us02web.zoom.us/j/88434217805?pwd=pXLOhuXahDazXuK0PDQyaAT75kvWvV.1', NULL, 'registered', 0, 1, 0, NULL, NULL, NULL, '2025-11-11 16:37:57', '2025-11-11 16:37:57'),
(2, 1, 51, '86735262370', 'csenerds@gmail.com', 'Prachi Dhillon', 'TbzVeOvoQ2W88iqgWUUcjg', 'https://us02web.zoom.us/j/86735262370?pwd=Hx7HAaquoWtDK1cifs6gGHauUiPb2h.1', NULL, 'registered', 0, 1, 0, '2025-11-11 17:42:40', NULL, NULL, '2025-11-11 17:42:29', '2025-11-11 17:42:40'),
(3, 20, 51, '86735262370', 'Starkdsouza786@gmail.com', 'Pawan', 'BnL4_mMORdm6OICMExymQg', 'https://us02web.zoom.us/j/86735262370?pwd=Hx7HAaquoWtDK1cifs6gGHauUiPb2h.1', NULL, 'registered', 0, 1, 0, '2025-11-11 17:42:42', NULL, NULL, '2025-11-11 17:42:41', '2025-11-11 17:42:42');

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
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_user_id_foreign` (`user_id`),
  ADD KEY `subscriptions_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `meeting_invitations`
--
ALTER TABLE `meeting_invitations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `plan_requests`
--
ALTER TABLE `plan_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `yoga_classes`
--
ALTER TABLE `yoga_classes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `zoom_meetings`
--
ALTER TABLE `zoom_meetings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `zoom_meeting_attendance`
--
ALTER TABLE `zoom_meeting_attendance`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `zoom_meeting_registrants`
--
ALTER TABLE `zoom_meeting_registrants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  ADD CONSTRAINT `meeting_attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meeting_attendances_zoom_meeting_id_foreign` FOREIGN KEY (`zoom_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meeting_invitations`
--
ALTER TABLE `meeting_invitations`
  ADD CONSTRAINT `meeting_invitations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meeting_invitations_zoom_meeting_id_foreign` FOREIGN KEY (`zoom_meeting_id`) REFERENCES `zoom_meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `plan_requests`
--
ALTER TABLE `plan_requests`
  ADD CONSTRAINT `plan_requests_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `plan_requests_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `plan_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
