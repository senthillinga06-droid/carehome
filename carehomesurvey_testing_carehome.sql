-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2025 at 04:43 AM
-- Server version: 11.4.9-MariaDB
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `carehomesurvey_testing_carehome`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`) VALUES
(1, 'webbuilders', '123@gmail.com', 'webbuilders');

-- --------------------------------------------------------

--
-- Table structure for table `audit_observations`
--

CREATE TABLE `audit_observations` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `audit_month` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `action_required` text NOT NULL,
  `staff_signature` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `audit_observations`
--

INSERT INTO `audit_observations` (`id`, `home_id`, `audit_month`, `date`, `action_required`, `staff_signature`, `created_at`) VALUES
(1, 6, 'November 2025', '2025-11-20', 'They should take some more care', 'Thanu', '2025-11-20 21:55:25'),
(2, 6, 'November 2025', '2025-11-01', 'We can hire a good doctor', 'Mathu', '2025-11-20 21:59:06'),
(3, 6, 'November 2025', '2025-11-20', 'We should add some more staff to take care the residents carefully', 'Thanu', '2025-11-20 21:59:39');

-- --------------------------------------------------------

--
-- Table structure for table `carehome_organizations`
--

CREATE TABLE `carehome_organizations` (
  `id` int(10) UNSIGNED NOT NULL,
  `home_id` int(10) UNSIGNED DEFAULT NULL,
  `org_name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postcode` varchar(20) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `contact_person` varchar(150) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `daily_summary`
--

CREATE TABLE `daily_summary` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `summary_date` date NOT NULL,
  `total_income` decimal(12,2) DEFAULT 0.00,
  `total_expense` decimal(12,2) DEFAULT 0.00,
  `total_drop` decimal(12,2) DEFAULT 0.00,
  `cash_total` decimal(12,2) DEFAULT 0.00,
  `bank_total` decimal(12,2) DEFAULT 0.00,
  `net_total` decimal(12,2) GENERATED ALWAYS AS (`total_income` - (`total_expense` + `total_drop`)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_log`
--

CREATE TABLE `email_log` (
  `id` int(11) NOT NULL,
  `home_name` varchar(255) NOT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `status` enum('sent','failed','skipped') NOT NULL,
  `details` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `homes`
--

CREATE TABLE `homes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `total_rooms` int(11) NOT NULL,
  `single_rooms` int(11) NOT NULL,
  `double_rooms` int(11) NOT NULL,
  `beds` int(11) NOT NULL,
  `residents` int(11) DEFAULT 0,
  `bank` decimal(10,2) DEFAULT 0.00,
  `cash` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `user_name` varchar(100) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `last_action` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homes`
--

INSERT INTO `homes` (`id`, `name`, `address`, `total_rooms`, `single_rooms`, `double_rooms`, `beds`, `residents`, `bank`, `cash`, `balance`, `user_name`, `user_password`, `last_action`, `created_at`, `updated_at`) VALUES
(1, 'WEB Care', '47 Aadiyapatham Rd, Jaffna, Sri Lanka', 50, 25, 25, 200, 5, 0.00, 0.00, 0.00, 'PAVI', 'PAVI17', 'Statistics updated - 2025-11-22 04:30:26', '2025-10-28 09:10:49', '2025-11-22 04:30:26'),
(2, 'Orchid Woodlands', '22 Woodlands Drive, Atherton, M46 9HH', 36, 36, 0, 36, 6, 0.00, 0.00, 0.00, 'Woodlands', 'Woodlands@2025', 'Statistics updated - 2025-11-22 04:30:26', '2025-10-28 22:11:36', '2025-11-22 04:30:26'),
(3, 'Anchorage Care Home', 'Rutland Street, Grimsby DN32 7RS', 42, 42, 0, 42, 6, 1327.33, 1654.78, 0.00, 'Anchorage', 'Anchorage@2025', 'Statistics updated - 2025-11-22 04:30:26', '2025-10-29 02:40:32', '2025-11-22 04:30:26'),
(4, 'Rose Wood Care Home', '10 Woodlands Drive, Atherton, M46 9HH', 46, 46, 0, 46, 7, 0.00, 0.00, 0.00, 'Rosewood', 'Rosewood@2025', 'Statistics updated - 2025-11-22 04:30:26', '2025-10-30 12:52:26', '2025-11-22 04:30:26'),
(5, 'Raleigh Court', 'Cambridge Street, Hull, HU3 2EP', 56, 56, 0, 56, 6, 2684.54, 2141.05, 0.00, 'Raleighcourt', 'Raleigh@2025', 'Statistics updated - 2025-11-22 04:30:26', '2025-11-07 12:07:13', '2025-11-22 04:30:26'),
(6, 'Croxteth Park', 'Altcross Road, Moss Way, Liverpool, L11 0BS', 42, 42, 0, 42, 9, 0.00, 3681.57, 0.00, 'Croxtethpark', 'Croxteth@2025', 'Statistics updated - 2025-11-22 04:30:26', '2025-11-07 12:09:22', '2025-11-22 04:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `home_staff`
--

CREATE TABLE `home_staff` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `home_name` varchar(255) NOT NULL,
  `staff_name` varchar(255) NOT NULL,
  `staff_email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `home_staff`
--

INSERT INTO `home_staff` (`id`, `home_id`, `home_name`, `staff_name`, `staff_email`, `created_at`, `updated_at`) VALUES
(1, 1, 'webbuilders', '123', 'kamalanathanthananchayan05@gmail.com', '2025-10-30 10:24:37', '2025-10-30 10:24:37'),
(2, 2, 'Thanaaaaaaaa', 'thanu', 'thananchayan2002@gmail.com', '2025-11-07 15:03:25', '2025-11-07 15:03:25'),
(3, 6, 'zzzzzzzzzzzzzzzzz', 'thanuas', 'zzzzzz@gmail.com', '2025-11-07 15:12:29', '2025-11-07 15:12:29'),
(4, 7, 'Rolekulla Care Hom', '23', 'kamalanathanthananchayan@gmail.com', '2025-11-07 15:15:10', '2025-11-07 15:15:10'),
(5, 8, 'singham3', 'Surja', 'surja@gmail.com', '2025-11-07 20:05:09', '2025-11-07 20:05:09');

-- --------------------------------------------------------

--
-- Table structure for table `medication_audit`
--

CREATE TABLE `medication_audit` (
  `id` int(11) NOT NULL,
  `home_id` int(11) DEFAULT NULL,
  `resident_id` int(11) DEFAULT NULL,
  `audit_month` varchar(50) DEFAULT NULL,
  `audit_date` datetime DEFAULT current_timestamp(),
  `auditor_id` int(11) DEFAULT NULL,
  `A1` varchar(20) DEFAULT NULL,
  `A2` varchar(20) DEFAULT NULL,
  `B1` varchar(20) DEFAULT NULL,
  `B2` varchar(20) DEFAULT NULL,
  `B3` varchar(20) DEFAULT NULL,
  `B4` varchar(20) DEFAULT NULL,
  `B5` varchar(20) DEFAULT NULL,
  `B6` varchar(20) DEFAULT NULL,
  `C1` varchar(20) DEFAULT NULL,
  `C2` varchar(20) DEFAULT NULL,
  `C3` varchar(20) DEFAULT NULL,
  `C4` varchar(20) DEFAULT NULL,
  `C5` varchar(20) DEFAULT NULL,
  `C6` varchar(20) DEFAULT NULL,
  `C7` varchar(20) DEFAULT NULL,
  `C8` varchar(20) DEFAULT NULL,
  `C9` varchar(20) DEFAULT NULL,
  `D1` varchar(20) DEFAULT NULL,
  `D2` varchar(20) DEFAULT NULL,
  `D3` varchar(20) DEFAULT NULL,
  `D4` varchar(20) DEFAULT NULL,
  `D5` varchar(20) DEFAULT NULL,
  `D6` varchar(20) DEFAULT NULL,
  `D7` varchar(20) DEFAULT NULL,
  `D8` varchar(20) DEFAULT NULL,
  `D9` varchar(20) DEFAULT NULL,
  `D10` varchar(20) DEFAULT NULL,
  `D11` varchar(20) DEFAULT NULL,
  `D12` varchar(20) DEFAULT NULL,
  `D13` varchar(20) DEFAULT NULL,
  `D14` varchar(20) DEFAULT NULL,
  `D15` varchar(20) DEFAULT NULL,
  `D16` varchar(20) DEFAULT NULL,
  `D17` varchar(20) DEFAULT NULL,
  `D18` varchar(20) DEFAULT NULL,
  `E1` varchar(20) DEFAULT NULL,
  `E2` varchar(20) DEFAULT NULL,
  `E3` varchar(20) DEFAULT NULL,
  `E4` varchar(20) DEFAULT NULL,
  `E5` varchar(20) DEFAULT NULL,
  `E6` varchar(20) DEFAULT NULL,
  `E7` varchar(20) DEFAULT NULL,
  `E8` varchar(20) DEFAULT NULL,
  `E9` varchar(20) DEFAULT NULL,
  `E10` varchar(20) DEFAULT NULL,
  `F1` varchar(20) DEFAULT NULL,
  `F2` varchar(20) DEFAULT NULL,
  `F3` varchar(20) DEFAULT NULL,
  `F4` varchar(20) DEFAULT NULL,
  `F5` varchar(20) DEFAULT NULL,
  `F6` varchar(20) DEFAULT NULL,
  `F7` varchar(20) DEFAULT NULL,
  `F8` varchar(20) DEFAULT NULL,
  `F9` varchar(20) DEFAULT NULL,
  `F10` varchar(20) DEFAULT NULL,
  `F11` varchar(20) DEFAULT NULL,
  `F12` varchar(20) DEFAULT NULL,
  `G1` varchar(20) DEFAULT NULL,
  `G2` varchar(20) DEFAULT NULL,
  `H1` varchar(20) DEFAULT NULL,
  `H2` varchar(20) DEFAULT NULL,
  `H3` varchar(20) DEFAULT NULL,
  `H4` varchar(20) DEFAULT NULL,
  `H5` varchar(20) DEFAULT NULL,
  `I1` varchar(20) DEFAULT NULL,
  `I2` varchar(20) DEFAULT NULL,
  `I3` varchar(20) DEFAULT NULL,
  `I4` varchar(20) DEFAULT NULL,
  `I5` varchar(20) DEFAULT NULL,
  `I6` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medication_audit`
--

INSERT INTO `medication_audit` (`id`, `home_id`, `resident_id`, `audit_month`, `audit_date`, `auditor_id`, `A1`, `A2`, `B1`, `B2`, `B3`, `B4`, `B5`, `B6`, `C1`, `C2`, `C3`, `C4`, `C5`, `C6`, `C7`, `C8`, `C9`, `D1`, `D2`, `D3`, `D4`, `D5`, `D6`, `D7`, `D8`, `D9`, `D10`, `D11`, `D12`, `D13`, `D14`, `D15`, `D16`, `D17`, `D18`, `E1`, `E2`, `E3`, `E4`, `E5`, `E6`, `E7`, `E8`, `E9`, `E10`, `F1`, `F2`, `F3`, `F4`, `F5`, `F6`, `F7`, `F8`, `F9`, `F10`, `F11`, `F12`, `G1`, `G2`, `H1`, `H2`, `H3`, `H4`, `H5`, `I1`, `I2`, `I3`, `I4`, `I5`, `I6`) VALUES
(2, 6, 32, 'November 2025', '2025-11-20 15:23:48', 1, 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Non Compliance', 'Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable'),
(4, 6, 39, 'November 2025', '2025-11-20 15:31:50', 1, 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable'),
(5, 6, 33, 'November 2025', '2025-11-20 15:32:45', 1, 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable'),
(6, 6, 34, 'November 2025', '2025-11-20 15:32:47', 1, 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable'),
(7, 6, 35, 'November 2025', '2025-11-20 15:32:49', 1, 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable'),
(8, 5, 27, 'November 2025', '2025-11-20 16:07:15', 1, 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable'),
(9, 6, 32, 'October 2025', '2025-11-20 16:58:20', 1, 'Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Compliance', 'Not Applicable', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance'),
(10, 1, NULL, 'November 2025', '2025-11-21 01:37:28', 1, 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Not Applicable', 'Not Applicable', 'Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Not Applicable', 'Not Applicable', NULL, 'Non Compliance', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Not Applicable', NULL, NULL, 'Compliance', 'Not Applicable', NULL, 'Non Compliance', NULL, NULL, NULL, 'Not Applicable', 'Compliance', 'Non Compliance', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Non Compliance', 'Not Applicable', NULL, NULL, 'Compliance', 'Non Compliance', NULL, NULL, NULL, 'Not Applicable', 'Not Applicable', 'Compliance', NULL),
(12, 6, 32, 'May 2025', '2025-11-24 00:25:48', 1, 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Non Compliance', 'Not Applicable', 'Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Non Compliance', 'Not Applicable', 'Non Compliance', 'Compliance', 'Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Non Compliance', 'Not Applicable'),
(13, 1, 3, 'November 2025', '2025-11-24 04:57:05', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `type` enum('info','success','warning','error') NOT NULL DEFAULT 'info',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `home_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `action_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pettyCash`
--

CREATE TABLE `pettyCash` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `proof_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pettyCash_transactions`
--

CREATE TABLE `pettyCash_transactions` (
  `id` int(11) NOT NULL,
  `petty_cash_id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `transaction_type` enum('add','use') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `proof_path` varchar(255) DEFAULT NULL,
  `staff_name` varchar(255) DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `nhs_number` varchar(20) DEFAULT NULL,
  `nok_name` varchar(100) DEFAULT NULL,
  `nok_relationship` varchar(50) DEFAULT NULL,
  `nok_email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `nok_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `medical_conditions` text DEFAULT NULL,
  `medications` text DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `room_number` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `home_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `nhs_number`, `nok_name`, `nok_relationship`, `nok_email`, `phone`, `nok_number`, `address`, `medical_conditions`, `medications`, `admission_date`, `room_number`, `status`) VALUES
(1, 1, 'Mr Anisto', 'Anton Elmo', '1998-10-11', 'male', '2002742356', '3478900123', 'son', 'PAVI@gamil.com', '0765434123', '0765434123', 'kks,jaffna', '', '', '2025-02-09', '203', 'active'),
(2, 1, 'Mr Alan', 'Booth', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '12345', '12345', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(3, 1, 'Evelyn', 'Maynard', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(4, 1, 'Stuart', 'Kitchen', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(5, 1, 'Susan', 'Blair', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(6, 2, 'Susan', 'Flynn', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(7, 2, 'Sydney', 'Carlton', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(8, 2, 'Sylvia', 'Barrett', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(9, 2, 'Sylvia', 'Best', '1950-01-01', 'female', '1234567890', 'AB', '123', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(10, 2, 'Terence', 'Jay', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(11, 2, 'Valerie', 'Costello', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(12, 3, 'Vera', 'Trick', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(13, 3, 'Veronica', 'Brown', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(14, 3, 'Hazel', 'Everett', '1950-08-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(15, 3, 'Alan', 'Clift', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(16, 3, 'Allan', 'Allard', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '2', 'active'),
(17, 3, 'Amanda', 'Corder', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '3', 'active'),
(18, 4, 'Andrew', 'Carrington', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '4', 'active'),
(19, 4, 'Ann', 'Allwood', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(20, 4, 'Ann', 'Harris', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '5', 'active'),
(21, 4, 'Anthony', 'Hart', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(22, 4, 'Audrey', 'Hutchins', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(23, 4, 'Barbara', 'Rowley', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(24, 4, 'Barbara', 'Wolfe', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(25, 5, 'Betty', 'Lowe', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(26, 5, 'Brenda', 'Webster', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(27, 5, 'Carole', 'Parkin', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(28, 5, 'Doreen', 'Windley', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(29, 5, 'Dorothy', 'Haagensen', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(30, 5, 'Elaine', 'McLearnon', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(31, 6, 'Elsie', 'Parrott', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(32, 6, 'Frances', 'Hool', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-02-26', '1', 'active'),
(33, 6, 'Fredrick', 'Smith', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(34, 6, 'Geoffrey', 'Walsh', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(35, 6, 'George', 'Morton', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(36, 6, 'George', 'Spark', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(37, 6, 'Hin', 'Tsang', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', '', '', '', '2025-08-26', '1', 'active'),
(38, 6, 'Howard', 'Baker', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(39, 6, 'Ivan', 'Scoffin', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` decimal(10,2) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_details`
--

CREATE TABLE `staff_details` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `title` varchar(20) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `surname` varchar(255) DEFAULT NULL,
  `previous_surname` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `residential_postcode` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `staff_details`
--

INSERT INTO `staff_details` (`id`, `first_name`, `title`, `middle_name`, `surname`, `previous_surname`, `dob`, `residential_postcode`, `email`, `mobile`) VALUES
(36, 'Kamalanathan', 'Mr', 'Thananchayan', 'Thanu', 'Thana', '2002-10-06', '40000', 'kamalanathanthananchayan@gmail.com', '0771727687'),
(38, 'zxcvbn', 'Mrs', 'sdfvb', 'fghj', 'sdfg', '2000-02-10', '41000', 'nbjdsjinfo@gmail.com', '0771234567');

-- --------------------------------------------------------

--
-- Table structure for table `staff_documents`
--

CREATE TABLE `staff_documents` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_leave_applications`
--

CREATE TABLE `staff_leave_applications` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `leave_month` varchar(20) DEFAULT NULL,
  `leave_hours` decimal(6,2) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `fiscal_year` int(11) DEFAULT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `staff_leave_applications`
--

INSERT INTO `staff_leave_applications` (`id`, `staff_id`, `leave_month`, `leave_hours`, `reason`, `fiscal_year`, `applied_at`) VALUES
(36, 37, 'dec-2025', 8.00, 'personal', 2025, '2025-11-21 06:11:19');

-- --------------------------------------------------------

--
-- Table structure for table `staff_leave_archive`
--

CREATE TABLE `staff_leave_archive` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `sur_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `working_hours` decimal(6,2) DEFAULT NULL,
  `total_holidays` decimal(6,2) DEFAULT NULL,
  `fiscal_year` int(11) DEFAULT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `april` decimal(6,2) DEFAULT 0.00,
  `may` decimal(6,2) DEFAULT 0.00,
  `june` decimal(6,2) DEFAULT 0.00,
  `july` decimal(6,2) DEFAULT 0.00,
  `august` decimal(6,2) DEFAULT 0.00,
  `september` decimal(6,2) DEFAULT 0.00,
  `october` decimal(6,2) DEFAULT 0.00,
  `november` decimal(6,2) DEFAULT 0.00,
  `december` decimal(6,2) DEFAULT 0.00,
  `january` decimal(6,2) DEFAULT 0.00,
  `february` decimal(6,2) DEFAULT 0.00,
  `march` decimal(6,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `staff_leave_archive`
--

INSERT INTO `staff_leave_archive` (`id`, `staff_id`, `first_name`, `sur_name`, `last_name`, `working_hours`, `total_holidays`, `fiscal_year`, `archived_at`, `april`, `may`, `june`, `july`, `august`, `september`, `october`, `november`, `december`, `january`, `february`, `march`) VALUES
(34, 36, 'Kamalanathan', 'Thanu', 'Thananchayan', 40.00, 149.13, 2025, '2025-11-20 11:08:59', 0.00, 0.00, 0.00, 4.00, 0.00, 0.00, 0.00, 0.00, 9.00, 0.00, 0.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `staff_leave_summary`
--

CREATE TABLE `staff_leave_summary` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `sur_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `working_hours` decimal(6,2) DEFAULT NULL,
  `total_holidays` decimal(6,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `staff_leave_summary`
--

INSERT INTO `staff_leave_summary` (`id`, `staff_id`, `first_name`, `sur_name`, `last_name`, `joining_date`, `working_hours`, `total_holidays`, `created_at`, `is_active`) VALUES
(36, 37, 'JHON', '', 'JOS', '2025-09-01', 40.00, 130.10, '2025-11-21 05:24:13', 1),
(37, 38, 'zxcvbn', 'fghj', 'sdfvb', '2025-07-08', 40.00, 163.86, '2025-11-21 05:49:48', 1);

-- --------------------------------------------------------

--
-- Table structure for table `staff_stage2`
--

CREATE TABLE `staff_stage2` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `employment_start` varchar(50) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `pay_schedule` varchar(50) DEFAULT NULL,
  `pay_amount` varchar(50) DEFAULT NULL,
  `pay_period` varchar(50) DEFAULT NULL,
  `standard_hours` varchar(50) DEFAULT NULL,
  `pay_category` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_stage2`
--

INSERT INTO `staff_stage2` (`id`, `staff_id`, `employment_start`, `gender`, `pay_schedule`, `pay_amount`, `pay_period`, `standard_hours`, `pay_category`, `created_at`) VALUES
(19, 36, '2025-08-01', 'Male', 'monthly', '1000', 'per_week', '40', 'salary', '2025-11-20 11:05:53'),
(21, 38, '2025-07-08', 'Male', '', '1000', 'per_month', '40', 'salary', '2025-11-21 05:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `staff_stage3`
--

CREATE TABLE `staff_stage3` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `sort_code` varchar(50) DEFAULT NULL,
  `account_number` varchar(100) DEFAULT NULL,
  `roll_number` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_stage3`
--

INSERT INTO `staff_stage3` (`id`, `staff_id`, `account_name`, `sort_code`, `account_number`, `roll_number`, `created_at`) VALUES
(19, 36, 'Thanu04', '21-21-21', '121212121212', '34', '2025-11-20 11:05:53'),
(21, 38, 'JHON JOS', '01-02-03', '20020123456', '31', '2025-11-21 05:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `staff_stage4`
--

CREATE TABLE `staff_stage4` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `employee_statement` varchar(50) DEFAULT NULL,
  `tax_code` varchar(50) DEFAULT NULL,
  `nin` varchar(50) DEFAULT NULL,
  `ni_category` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_stage4`
--

INSERT INTO `staff_stage4` (`id`, `staff_id`, `employee_statement`, `tax_code`, `nin`, `ni_category`, `created_at`) VALUES
(19, 36, 'A', '129L', 'AB1234567', 'A', '2025-11-20 11:05:53'),
(21, 38, 'A', '1257L', 'AB123456C', 'A', '2025-11-21 05:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `staff_stage5`
--

CREATE TABLE `staff_stage5` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `employee_initials` varchar(50) DEFAULT NULL,
  `job_role` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `staff_name` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `signature_date` date DEFAULT NULL,
  `approver_name` varchar(255) DEFAULT NULL,
  `approver_designation` varchar(255) DEFAULT NULL,
  `approver_signature` varchar(255) DEFAULT NULL,
  `approver_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_stage5`
--

INSERT INTO `staff_stage5` (`id`, `staff_id`, `employee_initials`, `job_role`, `start_date`, `staff_name`, `designation`, `signature`, `signature_date`, `approver_name`, `approver_designation`, `approver_signature`, `approver_date`, `created_at`) VALUES
(14, 36, 'Goat', 'Actor', '2025-11-01', 'Johnson', 'Assistant Manager', 'John', '2025-11-20', 'Venkatpirabhu', 'Director', 'venkat', '2025-11-21', '2025-11-20 11:05:53'),
(16, 38, '', '', NULL, 'ANTON', 'MANAGING DIRECTOR', 'ANTON', '2025-11-21', 'DAVID', 'ASSISTENT MANAGING DIRECTOR', 'DAVID', '2025-11-20', '2025-11-21 05:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `staff_stage5_items`
--

CREATE TABLE `staff_stage5_items` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `item_key` varchar(255) DEFAULT NULL,
  `have` tinyint(1) DEFAULT 0,
  `type` varchar(10) DEFAULT 'text',
  `value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_stage5_items`
--

INSERT INTO `staff_stage5_items` (`id`, `staff_id`, `item_key`, `have`, `type`, `value`, `created_at`) VALUES
(487, 36, 'application_form', 1, 'file', 'uploads/staff_files/36/1763636753_Document_41.pdf', '2025-11-20 11:05:53'),
(488, 36, 'interview_evidence', 0, 'text', '', '2025-11-20 11:05:53'),
(489, 36, 'person_spec', 0, 'text', '', '2025-11-20 11:05:53'),
(490, 36, 'offer_letter', 1, 'text', 'I got the offer letter now', '2025-11-20 11:05:53'),
(491, 36, 'contract', 0, 'text', '', '2025-11-20 11:05:53'),
(492, 36, 'cos', 0, 'text', '', '2025-11-20 11:05:53'),
(493, 36, 'visa_expiry', 1, 'text', '', '2025-11-20 11:05:53'),
(494, 36, 'job_description', 0, 'text', '', '2025-11-20 11:05:53'),
(495, 36, 'reference_1', 1, 'file', 'uploads/staff_files/36/1763636753_DS_Lab1_IT23440722.pdf', '2025-11-20 11:05:53'),
(496, 36, 'reference_2', 0, 'text', '', '2025-11-20 11:05:53'),
(497, 36, 'dbs_details', 0, 'file', 'uploads/staff_files/36/1763637011_Document_41.pdf', '2025-11-20 11:05:53'),
(498, 36, 'photo_id', 0, 'text', '', '2025-11-20 11:05:53'),
(499, 36, 'bank_details', 1, 'file', 'uploads/staff_files/36/1763636753_ca52f60e-9f96-4f9c-8c01-7a3f90344d90.jpg', '2025-11-20 11:05:53'),
(500, 36, 'employee_shared_code', 0, 'text', '', '2025-11-20 11:05:53'),
(501, 36, 'right_to_work', 1, 'text', '', '2025-11-20 11:05:53'),
(502, 36, 'auto_enrolment', 0, 'text', '', '2025-11-20 11:05:53'),
(503, 36, 'proof_of_address', 1, 'text', '', '2025-11-20 11:05:53'),
(504, 36, 'english_proficiency', 0, 'text', '', '2025-11-20 11:05:53'),
(505, 36, 'driving_licence', 0, 'text', '', '2025-11-20 11:05:53'),
(506, 36, 'fit_to_work', 1, 'text', '', '2025-11-20 11:05:53'),
(507, 36, 'new_start_form', 0, 'text', '', '2025-11-20 11:05:53'),
(508, 36, 'national_insurance', 0, 'text', '', '2025-11-20 11:05:53'),
(509, 36, 'induction_training', 1, 'text', 'Hi Everyone', '2025-11-20 11:05:53'),
(510, 36, 'confidentiality', 0, 'text', '', '2025-11-20 11:05:53'),
(511, 36, 'wtd_opt_out', 1, 'text', '', '2025-11-20 11:05:53'),
(512, 36, 'competency_signoff', 0, 'text', '', '2025-11-20 11:05:53'),
(513, 36, 'employee_handbook', 1, 'file', '/home8/carehomesurvey/my.carehomesurvey.com/adminrole/uploads/staff_files/tmp_uploads/1763636753_Document_41.pdf', '2025-11-20 11:05:53'),
(541, 38, 'application_form', 1, 'text', '', '2025-11-21 05:49:48'),
(542, 38, 'interview_evidence', 1, 'text', '', '2025-11-21 05:49:48'),
(543, 38, 'person_spec', 1, 'text', '', '2025-11-21 05:49:48'),
(544, 38, 'offer_letter', 1, 'text', '', '2025-11-21 05:49:48'),
(545, 38, 'contract', 1, 'text', '', '2025-11-21 05:49:48'),
(546, 38, 'cos', 1, 'text', '', '2025-11-21 05:49:48'),
(547, 38, 'visa_expiry', 1, 'text', '', '2025-11-21 05:49:48'),
(548, 38, 'job_description', 1, 'text', '', '2025-11-21 05:49:48'),
(549, 38, 'reference_1', 1, 'text', '', '2025-11-21 05:49:48'),
(550, 38, 'reference_2', 1, 'text', '', '2025-11-21 05:49:48'),
(551, 38, 'dbs_details', 0, 'text', '', '2025-11-21 05:49:48'),
(552, 38, 'photo_id', 0, 'text', '', '2025-11-21 05:49:48'),
(553, 38, 'bank_details', 1, 'text', '', '2025-11-21 05:49:48'),
(554, 38, 'employee_shared_code', 1, 'text', '', '2025-11-21 05:49:48'),
(555, 38, 'right_to_work', 1, 'text', '', '2025-11-21 05:49:48'),
(556, 38, 'auto_enrolment', 0, 'text', '', '2025-11-21 05:49:48'),
(557, 38, 'proof_of_address', 0, 'text', '', '2025-11-21 05:49:48'),
(558, 38, 'english_proficiency', 0, 'text', '', '2025-11-21 05:49:48'),
(559, 38, 'driving_licence', 0, 'text', '', '2025-11-21 05:49:48'),
(560, 38, 'fit_to_work', 0, 'text', '', '2025-11-21 05:49:48'),
(561, 38, 'new_start_form', 1, 'text', '', '2025-11-21 05:49:48'),
(562, 38, 'national_insurance', 0, 'text', '', '2025-11-21 05:49:48'),
(563, 38, 'induction_training', 0, 'text', '', '2025-11-21 05:49:48'),
(564, 38, 'confidentiality', 1, 'text', '', '2025-11-21 05:49:48'),
(565, 38, 'wtd_opt_out', 1, 'text', '', '2025-11-21 05:49:48'),
(566, 38, 'competency_signoff', 1, 'text', '', '2025-11-21 05:49:48'),
(567, 38, 'employee_handbook', 0, 'text', '', '2025-11-21 05:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `staff_stage6_items`
--

CREATE TABLE `staff_stage6_items` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `item_key` varchar(255) DEFAULT NULL,
  `have` tinyint(1) DEFAULT 0,
  `type` varchar(10) DEFAULT 'text',
  `value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_stage6_items`
--

INSERT INTO `staff_stage6_items` (`id`, `staff_id`, `item_key`, `have`, `type`, `value`, `created_at`) VALUES
(127, 36, 'supervision_forms', 1, 'file', '/home8/carehomesurvey/my.carehomesurvey.com/adminrole/uploads/staff_files/tmp_uploads/1763636753_DS_Lab1_IT23440722.pdf', '2025-11-20 11:05:53'),
(128, 36, 'appraisal_form', 0, 'text', '', '2025-11-20 11:05:53'),
(129, 36, 'spot_check_forms', 1, 'text', '', '2025-11-20 11:05:53'),
(130, 36, 'training_certificates', 0, 'text', '', '2025-11-20 11:05:53'),
(131, 36, 'p60', 1, 'file', '/home8/carehomesurvey/my.carehomesurvey.com/adminrole/uploads/staff_files/tmp_uploads/1763636753_Document_41.pdf', '2025-11-20 11:05:53'),
(132, 36, 'p45', 0, 'text', '', '2025-11-20 11:05:53'),
(133, 36, 'audit', 1, 'text', '', '2025-11-20 11:05:53'),
(141, 38, 'supervision_forms', 1, 'text', '', '2025-11-21 05:49:48'),
(142, 38, 'appraisal_form', 1, 'text', '', '2025-11-21 05:49:48'),
(143, 38, 'spot_check_forms', 1, 'text', '', '2025-11-21 05:49:48'),
(144, 38, 'training_certificates', 1, 'text', '', '2025-11-21 05:49:48'),
(145, 38, 'p60', 1, 'text', '', '2025-11-21 05:49:48'),
(146, 38, 'p45', 1, 'text', '', '2025-11-21 05:49:48'),
(147, 38, 'audit', 1, 'text', '', '2025-11-21 05:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `resident_id` int(11) DEFAULT NULL,
  `type` enum('income','expense','drop') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','bank') NOT NULL,
  `description` text DEFAULT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `proof_path` varchar(255) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `transaction_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `transactions`
--
DELIMITER $$
CREATE TRIGGER `update_home_balance` AFTER INSERT ON `transactions` FOR EACH ROW BEGIN
    IF NEW.payment_method = 'cash' THEN
        IF NEW.type = 'income' THEN
            UPDATE homes SET cash = cash + NEW.amount WHERE id = NEW.home_id;
        ELSE
            UPDATE homes SET cash = cash - NEW.amount WHERE id = NEW.home_id;
        END IF;
    ELSEIF NEW.payment_method = 'bank' THEN
        IF NEW.type = 'income' THEN
            UPDATE homes SET bank = bank + NEW.amount WHERE id = NEW.home_id;
        ELSE
            UPDATE homes SET bank = bank - NEW.amount WHERE id = NEW.home_id;
        END IF;
    END IF;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_observations`
--
ALTER TABLE `audit_observations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_home_month` (`home_id`,`audit_month`);

--
-- Indexes for table `carehome_organizations`
--
ALTER TABLE `carehome_organizations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ux_org_name` (`org_name`),
  ADD KEY `idx_city` (`city`),
  ADD KEY `idx_is_active` (`is_active`),
  ADD KEY `home_id` (`home_id`);

--
-- Indexes for table `daily_summary`
--
ALTER TABLE `daily_summary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `home_date_unique` (`home_id`,`summary_date`);

--
-- Indexes for table `email_log`
--
ALTER TABLE `email_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_home_name` (`home_name`),
  ADD KEY `idx_sent_at` (`sent_at`);

--
-- Indexes for table `homes`
--
ALTER TABLE `homes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_staff`
--
ALTER TABLE `home_staff`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_home_id` (`home_id`),
  ADD KEY `idx_staff_email` (`staff_email`);

--
-- Indexes for table `medication_audit`
--
ALTER TABLE `medication_audit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_id` (`home_id`),
  ADD KEY `resident_id` (`resident_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_type` (`type`);

--
-- Indexes for table `pettyCash`
--
ALTER TABLE `pettyCash`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_id` (`home_id`);

--
-- Indexes for table `pettyCash_transactions`
--
ALTER TABLE `pettyCash_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `petty_cash_id` (`petty_cash_id`),
  ADD KEY `home_id` (`home_id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_id` (`home_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `staff_details`
--
ALTER TABLE `staff_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_documents`
--
ALTER TABLE `staff_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_leave_applications`
--
ALTER TABLE `staff_leave_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_leave_archive`
--
ALTER TABLE `staff_leave_archive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_leave_summary`
--
ALTER TABLE `staff_leave_summary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_stage2`
--
ALTER TABLE `staff_stage2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_stage3`
--
ALTER TABLE `staff_stage3`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_stage4`
--
ALTER TABLE `staff_stage4`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_stage5`
--
ALTER TABLE `staff_stage5`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_stage5_items`
--
ALTER TABLE `staff_stage5_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_stage6_items`
--
ALTER TABLE `staff_stage6_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_observations`
--
ALTER TABLE `audit_observations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `carehome_organizations`
--
ALTER TABLE `carehome_organizations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `daily_summary`
--
ALTER TABLE `daily_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_log`
--
ALTER TABLE `email_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homes`
--
ALTER TABLE `homes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `home_staff`
--
ALTER TABLE `home_staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `medication_audit`
--
ALTER TABLE `medication_audit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pettyCash`
--
ALTER TABLE `pettyCash`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=601;

--
-- AUTO_INCREMENT for table `pettyCash_transactions`
--
ALTER TABLE `pettyCash_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff_details`
--
ALTER TABLE `staff_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `staff_documents`
--
ALTER TABLE `staff_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `staff_leave_applications`
--
ALTER TABLE `staff_leave_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `staff_leave_archive`
--
ALTER TABLE `staff_leave_archive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `staff_leave_summary`
--
ALTER TABLE `staff_leave_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `staff_stage2`
--
ALTER TABLE `staff_stage2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `staff_stage3`
--
ALTER TABLE `staff_stage3`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `staff_stage4`
--
ALTER TABLE `staff_stage4`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `staff_stage5`
--
ALTER TABLE `staff_stage5`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `staff_stage5_items`
--
ALTER TABLE `staff_stage5_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=568;

--
-- AUTO_INCREMENT for table `staff_stage6_items`
--
ALTER TABLE `staff_stage6_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `medication_audit`
--
ALTER TABLE `medication_audit`
  ADD CONSTRAINT `medication_audit_ibfk_1` FOREIGN KEY (`home_id`) REFERENCES `homes` (`id`),
  ADD CONSTRAINT `medication_audit_ibfk_2` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`);

--
-- Constraints for table `staff_stage2`
--
ALTER TABLE `staff_stage2`
  ADD CONSTRAINT `staff_stage2_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff_details` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_stage3`
--
ALTER TABLE `staff_stage3`
  ADD CONSTRAINT `staff_stage3_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff_details` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_stage4`
--
ALTER TABLE `staff_stage4`
  ADD CONSTRAINT `staff_stage4_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff_details` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_stage5`
--
ALTER TABLE `staff_stage5`
  ADD CONSTRAINT `staff_stage5_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff_details` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_stage5_items`
--
ALTER TABLE `staff_stage5_items`
  ADD CONSTRAINT `staff_stage5_items_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff_details` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_stage6_items`
--
ALTER TABLE `staff_stage6_items`
  ADD CONSTRAINT `staff_stage6_items_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff_details` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
