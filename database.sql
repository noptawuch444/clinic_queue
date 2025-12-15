-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 01:33 PM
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
-- Database: `clinic_queue`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `ip`, `user_agent`, `detail`, `created_at`) VALUES
(3, NULL, 'login_failed', 'users', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"username\":\"admin\",\"reason\":\"user_not_found_or_inactive\"}', '2025-12-15 09:14:13'),
(4, 1, 'login_success', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:14:25'),
(5, 1, 'patient_create', 'patients', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:14:39'),
(6, 1, 'queue_create', 'queues', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:14:46'),
(7, 1, 'queue_call', 'queues', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 09:22:12'),
(8, 1, 'queue_start', 'queues', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 09:23:24'),
(9, 1, 'queue_done', 'queues', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 09:23:27'),
(10, 1, 'queue_create', 'queues', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:24:15'),
(11, 1, 'queue_call', 'queues', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 09:24:33'),
(12, 1, 'queue_start', 'queues', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 09:24:36'),
(13, 1, 'logout', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:26:24'),
(14, 2, 'login_success', 'users', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:26:31'),
(15, 2, 'logout', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:26:48'),
(16, 1, 'login_success', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:26:53'),
(17, 1, 'logout', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:27:18'),
(18, 3, 'login_success', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:27:25'),
(19, 1, 'login_success', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:31:25'),
(20, 1, 'logout', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:40:20'),
(21, 1, 'login_success', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:49:34'),
(22, 1, 'queue_done', 'queues', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 09:50:07'),
(23, 1, 'queue_create', 'queues', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:50:24'),
(24, 1, 'queue_call', 'queues', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 09:50:33'),
(25, 1, 'queue_start', 'queues', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 09:50:42'),
(26, 1, 'queue_done', 'queues', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 09:50:47'),
(27, 1, 'queue_create', 'queues', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 09:55:41'),
(28, 1, 'patient_create', 'patients', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:01:51'),
(29, 1, 'queue_create', 'queues', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:01:57'),
(30, 1, 'queue_call', 'queues', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:02:11'),
(31, 1, 'queue_skip', 'queues', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"skipped\"}', '2025-12-15 10:02:46'),
(32, 1, 'queue_call', 'queues', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:02:49'),
(33, 1, 'queue_skip', 'queues', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"skipped\"}', '2025-12-15 10:03:00'),
(34, 1, 'patient_create', 'patients', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:07:47'),
(35, 1, 'queue_create', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:07:51'),
(36, 1, 'queue_call', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:08:08'),
(37, 1, 'queue_skip', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"skipped\"}', '2025-12-15 10:08:11'),
(38, 1, 'queue_recall', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"skipped\",\"to\":\"waiting\"}', '2025-12-15 10:08:11'),
(39, 1, 'patient_create', 'patients', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:08:44'),
(40, 1, 'patient_create', 'patients', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:09:03'),
(41, 1, 'queue_create', 'queues', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:09:15'),
(42, 1, 'queue_create', 'queues', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:09:29'),
(43, 1, 'queue_call', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:09:41'),
(44, 1, 'patient_create', 'patients', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:09:57'),
(45, 1, 'queue_create', 'queues', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:10:03'),
(46, 1, 'queue_skip', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"skipped\"}', '2025-12-15 10:10:10'),
(47, 1, 'queue_recall', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"skipped\",\"to\":\"waiting\"}', '2025-12-15 10:10:10'),
(48, 1, 'queue_call', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:16:05'),
(49, 1, 'queue_skip', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"skipped\"}', '2025-12-15 10:21:02'),
(50, 1, 'queue_recall', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"skipped\",\"to\":\"waiting\"}', '2025-12-15 10:21:02'),
(51, 1, 'queue_call', 'queues', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:21:04'),
(52, 1, 'queue_call', 'queues', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:21:10'),
(53, 1, 'queue_call', 'queues', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:21:12'),
(54, 1, 'queue_start', 'queues', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 10:21:14'),
(55, 1, 'queue_done', 'queues', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 10:21:18'),
(56, 1, 'queue_call', 'queues', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:21:20'),
(57, 1, 'queue_start', 'queues', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 10:21:23'),
(58, 1, 'queue_done', 'queues', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 10:21:25'),
(59, 1, 'queue_call', 'queues', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:21:26'),
(60, 1, 'queue_create', 'queues', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:23:28'),
(61, 1, 'queue_create', 'queues', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:23:36'),
(62, 1, 'queue_create', 'queues', 12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:23:52'),
(63, 1, 'queue_call', 'queues', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:24:22'),
(64, 1, 'patient_create', 'patients', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:31:32'),
(65, 1, 'queue_create', 'queues', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:31:39'),
(66, 1, 'queue_start', 'queues', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 10:31:53'),
(67, 1, 'queue_done', 'queues', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 10:31:54'),
(68, 1, 'queue_call', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:31:56'),
(69, 1, 'queue_skip', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"skipped\"}', '2025-12-15 10:32:00'),
(70, 1, 'queue_recall', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"skipped\",\"to\":\"waiting\"}', '2025-12-15 10:32:00'),
(71, 1, 'queue_call', 'queues', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:32:03'),
(72, 1, 'queue_start', 'queues', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 10:32:09'),
(73, 1, 'queue_done', 'queues', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 10:32:14'),
(74, 1, 'queue_call', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:32:18'),
(75, 1, 'queue_cancel', 'queues', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"skipped\",\"to\":\"cancelled\"}', '2025-12-15 10:32:33'),
(76, 1, 'queue_cancel', 'queues', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"skipped\",\"to\":\"cancelled\"}', '2025-12-15 10:32:34'),
(77, 1, 'queue_cancel', 'queues', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"cancelled\"}', '2025-12-15 10:32:36'),
(78, 1, 'logout', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:46:27'),
(79, 2, 'login_failed', 'users', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"reason\":\"wrong_password\"}', '2025-12-15 10:46:32'),
(80, 2, 'login_success', 'users', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:46:39'),
(81, 2, 'logout', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:47:08'),
(82, 1, 'login_success', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:47:13'),
(83, 1, 'queue_call', 'queues', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"calling\"}', '2025-12-15 10:47:38'),
(84, 1, 'queue_call', 'queues', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"calling\"}', '2025-12-15 10:47:53'),
(85, 1, 'queue_start', 'queues', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"serving\"}', '2025-12-15 10:47:59'),
(86, 1, 'queue_done', 'queues', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"serving\",\"to\":\"done\"}', '2025-12-15 10:48:01'),
(87, 1, 'queue_call', 'queues', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"waiting\",\"to\":\"calling\"}', '2025-12-15 10:48:03'),
(88, 1, 'queue_call', 'queues', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', '{\"from\":\"calling\",\"to\":\"calling\"}', '2025-12-15 10:48:10'),
(89, 1, 'logout', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:51:15'),
(90, 3, 'login_success', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.131 Safari/537.36 Edg/92.0.902.67', NULL, '2025-12-15 10:51:24');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `citizen_id` varchar(13) NOT NULL,
  `hn` varchar(30) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `first_name`, `last_name`, `phone`, `citizen_id`, `hn`, `created_at`, `updated_at`) VALUES
(1, 'นพธวัช', 'ชูเชิด', '0942801647', '1929901005000', NULL, '2025-12-15 09:14:39', NULL),
(2, 'พุฒิพงศ์', 'ทองจีน', '0942801648', '1234567891111', NULL, '2025-12-15 10:01:51', NULL),
(3, 'รอย', 'รอย', '0942801649', '1111111111111', NULL, '2025-12-15 10:07:47', NULL),
(5, 'ฟกฟกฟก', 'ฟกฟกฟ', '000000000', '1929901005008', NULL, '2025-12-15 10:08:44', NULL),
(6, 'ด', 'ด', '0942801641', '1929901005002', NULL, '2025-12-15 10:09:03', NULL),
(7, 'ดด', 'ด', '0942801645', '1111111111144', NULL, '2025-12-15 10:09:57', NULL),
(8, 'ปอ', 'ปอ', '0942801444', '192990100566', NULL, '2025-12-15 10:31:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `queues`
--

CREATE TABLE `queues` (
  `id` int(11) NOT NULL,
  `queue_date` date NOT NULL,
  `queue_number` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `status` enum('waiting','calling','serving','done','skipped','cancelled') NOT NULL DEFAULT 'waiting',
  `created_by` int(11) DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `called_at` datetime DEFAULT NULL,
  `served_at` datetime DEFAULT NULL,
  `done_at` datetime DEFAULT NULL,
  `skipped_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `queues`
--

INSERT INTO `queues` (`id`, `queue_date`, `queue_number`, `patient_id`, `room_id`, `status`, `created_by`, `cancel_reason`, `created_at`, `called_at`, `served_at`, `done_at`, `skipped_at`) VALUES
(1, '2025-12-15', 1, 1, 1, 'done', NULL, NULL, '2025-12-15 09:14:46', '2025-12-15 09:22:12', '2025-12-15 09:23:24', '2025-12-15 09:23:27', NULL),
(2, '2025-12-15', 2, 1, 1, 'done', NULL, NULL, '2025-12-15 09:24:15', '2025-12-15 09:24:33', '2025-12-15 09:24:36', '2025-12-15 09:50:07', NULL),
(3, '2025-12-15', 3, 1, 1, 'done', NULL, NULL, '2025-12-15 09:50:24', '2025-12-15 09:50:33', '2025-12-15 09:50:42', '2025-12-15 09:50:47', NULL),
(4, '2025-12-15', 4, 1, 1, 'cancelled', NULL, '', '2025-12-15 09:55:41', '2025-12-15 10:02:11', NULL, NULL, '2025-12-15 10:02:46'),
(5, '2025-12-15', 5, 2, 1, 'cancelled', NULL, '', '2025-12-15 10:01:57', '2025-12-15 10:02:49', NULL, NULL, '2025-12-15 10:03:00'),
(6, '2025-12-15', 6, 3, 1, 'cancelled', NULL, '', '2025-12-15 10:32:00', '2025-12-15 10:32:18', NULL, NULL, NULL),
(7, '2025-12-15', 7, 6, 1, 'done', NULL, NULL, '2025-12-15 10:09:15', '2025-12-15 10:21:12', '2025-12-15 10:21:14', '2025-12-15 10:21:18', NULL),
(8, '2025-12-15', 8, 5, 1, 'done', NULL, NULL, '2025-12-15 10:09:29', '2025-12-15 10:21:20', '2025-12-15 10:21:23', '2025-12-15 10:21:25', NULL),
(9, '2025-12-15', 9, 7, 1, 'done', NULL, NULL, '2025-12-15 10:10:03', '2025-12-15 10:21:26', '2025-12-15 10:31:53', '2025-12-15 10:31:54', NULL),
(10, '2025-12-15', 1, 1, 2, 'done', NULL, NULL, '2025-12-15 10:23:27', '2025-12-15 10:47:53', '2025-12-15 10:47:59', '2025-12-15 10:48:01', NULL),
(11, '2025-12-15', 2, 5, 2, 'calling', NULL, NULL, '2025-12-15 10:23:36', '2025-12-15 10:48:10', NULL, NULL, NULL),
(12, '2025-12-15', 3, 7, 2, 'waiting', NULL, NULL, '2025-12-15 10:23:52', NULL, NULL, NULL, NULL),
(13, '2025-12-15', 10, 8, 1, 'done', NULL, NULL, '2025-12-15 10:31:39', '2025-12-15 10:32:03', '2025-12-15 10:32:09', '2025-12-15 10:32:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `queue_events`
--

CREATE TABLE `queue_events` (
  `id` int(11) NOT NULL,
  `queue_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `from_status` varchar(20) DEFAULT NULL,
  `to_status` varchar(20) DEFAULT NULL,
  `by_user_id` int(11) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `queue_events`
--

INSERT INTO `queue_events` (`id`, `queue_id`, `action`, `from_status`, `to_status`, `by_user_id`, `note`, `created_at`) VALUES
(1, 1, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 09:14:46'),
(2, 1, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 09:22:12'),
(3, 1, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 09:23:24'),
(4, 1, 'done', 'serving', 'done', 1, NULL, '2025-12-15 09:23:27'),
(5, 2, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 09:24:15'),
(6, 2, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 09:24:33'),
(7, 2, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 09:24:36'),
(8, 2, 'done', 'serving', 'done', 1, NULL, '2025-12-15 09:50:07'),
(9, 3, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 09:50:24'),
(10, 3, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 09:50:33'),
(11, 3, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 09:50:42'),
(12, 3, 'done', 'serving', 'done', 1, NULL, '2025-12-15 09:50:47'),
(13, 4, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 09:55:41'),
(14, 5, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:01:57'),
(15, 4, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:02:11'),
(16, 4, 'skip', 'calling', 'skipped', 1, NULL, '2025-12-15 10:02:46'),
(17, 5, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:02:49'),
(18, 5, 'skip', 'calling', 'skipped', 1, NULL, '2025-12-15 10:03:00'),
(19, 6, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:07:51'),
(20, 6, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:08:08'),
(21, 6, 'skip', 'calling', 'skipped', 1, NULL, '2025-12-15 10:08:11'),
(22, 6, 'recall', 'skipped', 'waiting', 1, NULL, '2025-12-15 10:08:11'),
(23, 7, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:09:15'),
(24, 8, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:09:29'),
(25, 6, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:09:41'),
(26, 9, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:10:03'),
(27, 6, 'skip', 'calling', 'skipped', 1, NULL, '2025-12-15 10:10:10'),
(28, 6, 'recall', 'skipped', 'waiting', 1, NULL, '2025-12-15 10:10:10'),
(29, 6, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:16:05'),
(30, 6, 'skip', 'calling', 'skipped', 1, NULL, '2025-12-15 10:21:02'),
(31, 6, 'recall', 'skipped', 'waiting', 1, NULL, '2025-12-15 10:21:02'),
(32, 7, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:21:04'),
(33, 8, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:21:10'),
(34, 7, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:21:12'),
(35, 7, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 10:21:14'),
(36, 7, 'done', 'serving', 'done', 1, NULL, '2025-12-15 10:21:18'),
(37, 8, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:21:20'),
(38, 8, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 10:21:23'),
(39, 8, 'done', 'serving', 'done', 1, NULL, '2025-12-15 10:21:25'),
(40, 9, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:21:26'),
(41, 10, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:23:28'),
(42, 11, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:23:36'),
(43, 12, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:23:52'),
(44, 10, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:24:22'),
(45, 13, 'create', NULL, 'waiting', 1, NULL, '2025-12-15 10:31:39'),
(46, 9, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 10:31:53'),
(47, 9, 'done', 'serving', 'done', 1, NULL, '2025-12-15 10:31:54'),
(48, 6, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:31:56'),
(49, 6, 'skip', 'calling', 'skipped', 1, NULL, '2025-12-15 10:32:00'),
(50, 6, 'recall', 'skipped', 'waiting', 1, NULL, '2025-12-15 10:32:00'),
(51, 13, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:32:03'),
(52, 13, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 10:32:09'),
(53, 13, 'done', 'serving', 'done', 1, NULL, '2025-12-15 10:32:14'),
(54, 6, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:32:18'),
(55, 4, 'cancel', 'skipped', 'cancelled', 1, NULL, '2025-12-15 10:32:33'),
(56, 5, 'cancel', 'skipped', 'cancelled', 1, NULL, '2025-12-15 10:32:34'),
(57, 6, 'cancel', 'calling', 'cancelled', 1, NULL, '2025-12-15 10:32:36'),
(58, 10, 'call', 'calling', 'calling', 1, NULL, '2025-12-15 10:47:38'),
(59, 10, 'call', 'calling', 'calling', 1, NULL, '2025-12-15 10:47:53'),
(60, 10, 'start', 'calling', 'serving', 1, NULL, '2025-12-15 10:47:59'),
(61, 10, 'done', 'serving', 'done', 1, NULL, '2025-12-15 10:48:01'),
(62, 11, 'call', 'waiting', 'calling', 1, NULL, '2025-12-15 10:48:03'),
(63, 11, 'call', 'calling', 'calling', 1, NULL, '2025-12-15 10:48:10');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(3, 'doctor'),
(2, 'staff');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_code` varchar(20) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_code`, `room_name`, `is_active`) VALUES
(1, 'R1', 'ห้องตรวจ 1', 1),
(2, 'R2', 'ห้องตรวจ 2', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sms_logs`
--

CREATE TABLE `sms_logs` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `queue_id` int(11) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `template_code` varchar(50) DEFAULT NULL,
  `message` text NOT NULL,
  `provider` varchar(30) NOT NULL DEFAULT 'thaibulks',
  `provider_response` text DEFAULT NULL,
  `status` enum('success','failed','pending') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sms_templates`
--

CREATE TABLE `sms_templates` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sms_templates`
--

INSERT INTO `sms_templates` (`id`, `code`, `name`, `content`, `is_active`) VALUES
(1, 'QUEUE_CREATED', 'แจ้งออกบัตรคิว', 'คลินิก: {clinic}\r\nคุณ{fullname}\r\nคิวของคุณคือ {qno}\r\nห้องตรวจ: {room}\r\nวันที่ {date}', 1),
(2, 'QUEUE_CALLING', 'แจ้งถึงคิวแล้ว', 'คลินิก: {clinic}\r\nถึงคิว {qno} แล้ว\r\nกรุณาไปที่ {room}', 1);

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `k` varchar(100) NOT NULL,
  `v` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`k`, `v`) VALUES
('clinic_name', 'SRU Clinic'),
('sms_enabled', '0'),
('sms_on_calling', '1'),
('sms_on_queue_created', '1'),
('sms_sender', 'SRUCLINIC'),
('thaibulks_api_key', ''),
('thaibulks_api_secret', ''),
('thaibulks_api_url', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `is_active`, `created_at`) VALUES
(1, 'admin', '$2y$10$RhubNheiEUFSJ2nLeEggaeNME6Fc4hRIeu2NB136mWm.sUkf0v30u', 'System Admin', 1, '2025-12-15 09:14:20'),
(2, 'staff', '$2y$10$FOcMZVWuwiHC3GUuWL9Tc.OaXHdW5PQaNmasUSmRv8FK6H0sVOl5q', 'System staff', 1, '2025-12-15 09:26:17'),
(3, 'doctor', '$2y$10$KHnCn34NHPvvDVDzfAFIUu8jjUWpchNfS1NR8bNVMi/HrqryekUQ6', 'System doctor', 1, '2025-12-15 09:27:14');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES
(1, 1),
(2, 2),
(3, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `citizen_id` (`citizen_id`),
  ADD UNIQUE KEY `hn` (`hn`);

--
-- Indexes for table `queues`
--
ALTER TABLE `queues`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_queue` (`queue_date`,`room_id`,`queue_number`),
  ADD KEY `idx_queue_filter` (`queue_date`,`room_id`,`status`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `queue_events`
--
ALTER TABLE `queue_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `queue_id` (`queue_id`),
  ADD KEY `by_user_id` (`by_user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_code` (`room_code`);

--
-- Indexes for table `sms_logs`
--
ALTER TABLE `sms_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `queue_id` (`queue_id`),
  ADD KEY `template_code` (`template_code`);

--
-- Indexes for table `sms_templates`
--
ALTER TABLE `sms_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`k`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `queues`
--
ALTER TABLE `queues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `queue_events`
--
ALTER TABLE `queue_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sms_logs`
--
ALTER TABLE `sms_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_templates`
--
ALTER TABLE `sms_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `queues`
--
ALTER TABLE `queues`
  ADD CONSTRAINT `queues_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `queues_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `queues_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `queue_events`
--
ALTER TABLE `queue_events`
  ADD CONSTRAINT `queue_events_ibfk_1` FOREIGN KEY (`queue_id`) REFERENCES `queues` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `queue_events_ibfk_2` FOREIGN KEY (`by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sms_logs`
--
ALTER TABLE `sms_logs`
  ADD CONSTRAINT `sms_logs_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `sms_logs_ibfk_2` FOREIGN KEY (`queue_id`) REFERENCES `queues` (`id`),
  ADD CONSTRAINT `sms_logs_ibfk_3` FOREIGN KEY (`template_code`) REFERENCES `sms_templates` (`code`);

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
