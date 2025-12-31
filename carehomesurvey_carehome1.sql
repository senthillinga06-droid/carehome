-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2025 at 04:42 AM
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
-- Database: `carehomesurvey_carehome1`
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
(1, 'san', 'san@gmail.com', 'san123');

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

--
-- Dumping data for table `email_log`
--

INSERT INTO `email_log` (`id`, `home_name`, `recipient_email`, `status`, `details`, `sent_at`) VALUES
(1, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-03 14:00:19'),
(2, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-11-03 14:00:19'),
(3, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-11-03 14:00:20'),
(4, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-11-03 14:00:20'),
(5, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-11-03 14:00:20'),
(6, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-10 14:00:03'),
(7, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-10 14:00:03'),
(8, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-11-10 14:00:03'),
(9, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-10 14:00:03'),
(10, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-11-10 14:00:04'),
(11, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-11-10 14:00:04'),
(12, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-11-10 14:00:04'),
(13, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-17 14:00:03'),
(14, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-17 14:00:04'),
(15, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-11-17 14:00:04'),
(16, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-17 14:00:04'),
(17, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-11-17 14:00:04'),
(18, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-11-17 14:00:04'),
(19, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-11-17 14:00:05'),
(20, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-24 14:00:26'),
(21, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-24 14:00:26'),
(22, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-11-24 14:00:27'),
(23, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-11-24 14:00:27'),
(24, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-11-24 14:00:28'),
(25, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-11-24 14:00:28'),
(26, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-11-24 14:00:28'),
(27, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-01 14:00:05'),
(28, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-01 14:00:05'),
(29, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-12-01 14:00:06'),
(30, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-01 14:00:06'),
(31, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-12-01 14:00:06'),
(32, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-12-01 14:00:06'),
(33, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-12-01 14:00:06'),
(34, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-08 14:00:35'),
(35, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-08 14:00:35'),
(36, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-12-08 14:00:36'),
(37, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-08 14:00:36'),
(38, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-12-08 14:00:36'),
(39, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-12-08 14:00:36'),
(40, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-12-08 14:00:37'),
(41, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-12 14:12:03'),
(42, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-12 14:12:03'),
(43, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-12-12 14:12:03'),
(44, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-12 14:12:03'),
(45, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-12-12 14:12:04'),
(46, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-12-12 14:12:04'),
(47, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-12-12 14:12:04'),
(48, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-15 14:12:20'),
(49, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-15 14:12:21'),
(50, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-12-15 14:12:21'),
(51, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-15 14:12:21'),
(52, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-12-15 14:12:21'),
(53, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-12-15 14:12:22'),
(54, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-12-15 14:12:22'),
(55, 'Anchorage Care Home', 'admin.anchorage@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-22 14:12:03'),
(56, 'Croxteth Park', 'manager.croxteth@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-22 14:12:04'),
(57, 'Orchid Woodlands', 'Finance@woodlandscare.co.uk', 'sent', 'Weekly summary sent successfully', '2025-12-22 14:12:05'),
(58, 'Raleigh Court', 'admin.raleighcourt@lotuscare.uk', 'sent', 'Weekly summary sent successfully', '2025-12-22 14:12:05'),
(59, 'Rose Wood Care Home', 'Rangan@sslhealthcare.com', 'sent', 'Weekly summary sent successfully', '2025-12-22 14:12:06'),
(60, 'WEB Care', 'pavi@gmail.com', 'sent', 'Weekly summary sent successfully', '2025-12-22 14:12:07'),
(61, 'ADMIN_SUMMARY', 'san@gmail.com', 'sent', 'Weekly admin summary sent', '2025-12-22 14:12:07');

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
(1, 'WEB Care', '47 Aadiyapatham Rd, Jaffna, Sri Lanka', 50, 25, 25, 200, 1, 0.00, 0.00, 0.00, 'PAVI', 'PAVI17', 'Statistics updated - 2025-10-29 06:17:23', '2025-10-28 05:10:49', '2025-10-29 06:17:23'),
(2, 'Orchid Woodlands', '22 Woodlands Drive, Atherton, M46 9HH', 36, 36, 0, 36, 0, 0.00, 0.00, 0.00, 'Woodlands', 'Woodlands@2025', 'Statistics updated - 2025-10-29 06:17:23', '2025-10-28 18:11:36', '2025-10-29 06:17:23'),
(3, 'Anchorage Care Home', 'Rutland Street, Grimsby DN32 7RS', 42, 42, 0, 42, 13, 1327.33, 2126.45, 0.00, 'Anchorage', 'Anchorage@2025', 'Statistics updated - 2025-10-29 06:17:23', '2025-10-28 22:40:32', '2025-12-03 15:31:11'),
(4, 'Rose Wood Care Home', '10 Woodlands Drive, Atherton, M46 9HH', 46, 46, 0, 46, 0, 0.00, 0.00, 0.00, 'Rosewood', 'Rosewood@2025', 'Home created - just now', '2025-10-30 08:52:26', '2025-10-30 09:29:13'),
(5, 'Raleigh Court', 'Cambridge Street, Hull, HU3 2EP', 56, 56, 0, 56, 0, 2684.54, 2141.05, 0.00, 'Raleighcourt', 'Raleigh@2025', 'Home created - just now', '2025-11-07 07:07:13', '2025-11-10 06:43:06'),
(6, 'Croxteth Park', 'Altcross Road, Moss Way, Liverpool, L11 0BS', 42, 42, 0, 42, 0, 0.00, 3681.57, 0.00, 'Croxtethpark', 'Croxteth@2025', 'Home created - just now', '2025-11-07 07:09:22', '2025-11-13 07:10:21');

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
(1, 1, 'WEB Care', 'PAVI', 'pavi@gmail.com', '2025-10-28 05:10:49', '2025-10-28 05:10:49'),
(2, 2, 'Orchid Woodlands', 'Woodlands', 'Finance@woodlandscare.co.uk', '2025-10-28 18:11:36', '2025-10-28 18:11:36'),
(3, 3, 'Anchorage Care Home', 'Anchorage', 'admin.anchorage@lotuscare.uk', '2025-10-28 22:40:33', '2025-10-28 22:40:33'),
(4, 4, 'Rose Wood Care Home', 'Rosewood', 'Rangan@sslhealthcare.com', '2025-10-30 08:52:26', '2025-10-30 08:52:26'),
(5, 5, 'Raleigh Court', 'Raleighcourt', 'admin.raleighcourt@lotuscare.uk', '2025-11-07 07:07:13', '2025-11-07 07:07:13'),
(6, 6, 'Croxteth Park', 'Croxtethpark', 'manager.croxteth@lotuscare.uk', '2025-11-07 07:09:22', '2025-11-07 07:09:22');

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
(2, 3, 'Mr Alan', 'Booth', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '12345', '12345', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(3, 3, 'Evelyn', 'Maynard', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(4, 3, 'Stuart', 'Kitchen', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(5, 3, 'Susan', 'Blair', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(6, 3, 'Susan', 'Flynn', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(7, 3, 'Sydney', 'Carlton', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(8, 3, 'Sylvia', 'Barrett', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(9, 3, 'Sylvia', 'Best', '1950-01-01', 'female', '1234567890', 'AB', '123', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(10, 3, 'Terence', 'Jay', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(11, 3, 'Valerie', 'Costello', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(12, 3, 'Vera', 'Trick', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(13, 3, 'Veronica', 'Brown', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(14, 3, 'Hazel', 'Everett', '1950-08-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(15, 3, 'Alan', 'Clift', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(16, 3, 'Allan', 'Allard', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '2', 'active'),
(17, 3, 'Amanda', 'Corder', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '3', 'active'),
(18, 3, 'Andrew', 'Carrington', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '4', 'active'),
(19, 3, 'Ann', 'Allwood', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(20, 3, 'Ann', 'Harris', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '5', 'active'),
(21, 3, 'Anthony', 'Hart', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(22, 3, 'Audrey', 'Hutchins', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(23, 3, 'Barbara', 'Rowley', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(24, 3, 'Barbara', 'Wolfe', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(25, 3, 'Betty', 'Lowe', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(26, 3, 'Brenda', 'Webster', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(27, 3, 'Carole', 'Parkin', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(28, 3, 'Doreen', 'Windley', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(29, 3, 'Dorothy', 'Haagensen', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(30, 3, 'Elaine', 'McLearnon', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(31, 3, 'Elsie', 'Parrott', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(32, 3, 'Frances', 'Hool', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-02-26', '1', 'active'),
(33, 3, 'Fredrick', 'Smith', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(34, 3, 'Geoffrey', 'Walsh', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(35, 3, 'George', 'Morton', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(36, 3, 'George', 'Spark', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(37, 3, 'Hin', 'Tsang', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', '', '', '', '2025-08-26', '1', 'active'),
(38, 3, 'Howard', 'Baker', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(39, 3, 'Ivan', 'Scoffin', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(40, 3, 'Jackie', 'Reader', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(41, 3, 'James', 'Linstead', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(43, 3, 'Janet', 'Horrocks', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(44, 3, 'Jean', 'Stafford', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(45, 3, 'Josephine', 'Smith', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(46, 3, 'Joyce', 'Deveroux', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(47, 3, 'Joyce', 'Squire', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(48, 3, 'June', 'James', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(49, 3, 'Margaret', 'Lee', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(50, 3, 'Margaret', 'Norval', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(51, 3, 'Margaret', 'Roberts', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(52, 3, 'Margaret', 'Westfield', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(53, 3, 'Michael', 'Croft', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(54, 3, 'Myrtle', 'Austwick', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(55, 3, 'Norman', 'Ingham', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(56, 3, 'Patricia', 'Kellitt', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(57, 3, 'Pauline', 'Preston', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(58, 3, 'Penelope', 'Bradley', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(59, 3, 'Robert', 'Hill', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(60, 3, 'Ronald', 'Timmus', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(61, 3, 'Rose', 'Gibson', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(62, 3, 'Roy', 'Oxborough', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(63, 3, 'Ruth', 'Harrison', '1950-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(64, 3, 'Samual', 'Carter', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'Rutland Street, Grimsby DN32 7RS', '', '', '2025-08-26', '1', 'active'),
(65, 3, 'Kevin', 'Best', '1950-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.anchorage@lotuscare.uk', '123456', '123456', 'admin.anchorage@lotuscare.uk', '', '', '2025-08-26', '1', 'active'),
(66, 4, 'Mr Allan', 'Barnes', '1943-05-16', 'male', '1234567890', 'Tina Dickinson', 'Daughter', 'tina.dickinson@gmail.com', '01942 875054', '07789406107', '22 Woodlands Drive, M46 9HH', '', '', '2025-04-01', '30', 'active'),
(67, 5, 'Alan', 'McClean', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '12345', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(68, 5, 'Mr Stephen', 'Massey', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(69, 5, 'Ms Audrey', 'Griffiths', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(70, 5, 'Mr Christopher', 'Duffield', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(71, 5, 'Ms Debra', 'Ward', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(72, 5, 'Ms Edna', 'Arnold', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(73, 5, 'Ms Eileen', 'Train', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(74, 5, 'Ms Enid', 'Ellerington', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(75, 5, 'Ms Ernest', 'Law', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(76, 5, 'Ms Ernest', 'Rusling', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(77, 5, 'Ms Ethel', 'Wade', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(78, 5, 'Ms Florence', 'Lee', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(79, 5, 'Mr Geoffrey', 'Lycett', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(80, 5, 'Ms Jacqueline', 'Collingwood', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(81, 5, 'Ms Jessie', 'Seaman', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(82, 5, 'Ms Jill', 'Scott', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(83, 5, 'Mr John', 'Harper', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(84, 5, 'Mr John', 'Peck', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(85, 5, 'Ms Joyce', 'Grundy', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(86, 5, 'Ms Katrina', 'White', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(87, 5, 'Mr Keith', 'Brown', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(88, 5, 'Mr Leonard', 'Peach', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(89, 5, 'Ms Linda', 'Spencer', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(90, 5, 'Ms Margaret', 'Denton', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(91, 5, 'Ms Margaret', 'Hudson', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(92, 5, 'Ms Maureen', 'Booth', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(93, 5, 'Ms May', 'Duckles', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(94, 5, 'Mr Michael', 'Walsh', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(95, 5, 'Mr Micheal', 'George', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(96, 5, 'Ms Neli', 'Grefiene', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(97, 5, 'Ms Patricia', 'Jeffrey', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(98, 5, 'Ms Pauline', 'Pickering', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(99, 5, 'Ms Rita', 'Calver', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(100, 5, 'Ms Rita', 'O\'Brien', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(101, 5, 'Mr Robert', 'Ellis', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(102, 5, 'Ms Rose', 'Varley', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(103, 5, 'Ms Sandra', 'Lake', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(104, 5, 'Mr Simon', 'Robertson', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(105, 5, 'Mr Stephen', 'Osadnik', '1945-01-01', 'male', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(106, 5, 'Ms Susan', 'Lnglis', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(107, 5, 'Ms Sylvia', 'Murphy', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(108, 5, 'Ms Terrence', 'Collinson', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(109, 5, 'Ms Terrence', 'Jeffrey', '1945-01-01', 'female', '1234567890', 'AB', 'AB', 'admin.raleighcourt@lotuscare.uk', '01482224964', '123456', 'Cambridge St, Hull, HU3 2EP', '', '', '2025-08-26', '1', 'active'),
(111, 6, 'Ms Doris', 'Cain', '1929-08-16', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '01512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-12-16', 'SFG04', 'active'),
(112, 6, 'Mr Patrick', 'Daniels', '1931-04-21', 'male', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '01512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-07-24', 'SFG05', 'active'),
(113, 6, 'Ms Kenneth', 'Braben', '1949-10-02', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2022-11-03', 'SFG06', 'active'),
(115, 6, 'Ms Thelma', 'Evans', '1940-06-04', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-02-02', 'SFG07', 'active'),
(116, 6, 'Ms Thelma', 'Gantley', '1937-07-16', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-02-13', 'SFG09', 'active'),
(117, 6, 'Ms Barbara', 'Sweeney', '1939-10-08', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2022-08-10', 'SFG10', 'active'),
(118, 6, 'Mr Henry', 'Connell', '1944-12-19', 'male', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-04-04', 'SFG12', 'active'),
(119, 6, 'Mr Thomas', 'Duffy', '1947-09-18', 'male', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2023-09-07', 'SFG13', 'active'),
(120, 6, 'Mr Aiden', 'Carr', '1939-10-21', 'male', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-02-24', 'SFG14', 'active'),
(121, 6, 'Mr Thomas', 'Baker', '1937-02-07', 'male', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-10-23', 'SFG15', 'active'),
(122, 6, 'Ms Susan', 'Bytheway', '1953-10-19', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-04-25', 'SFG16', 'active'),
(123, 6, 'Mr Jean', 'Bellis', '1937-11-13', 'male', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-07-09', 'SFG17', 'active'),
(124, 6, 'Ms Millicent', 'Jones', '1931-11-19', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-08-10', 'PL01', 'active'),
(125, 6, 'Ms Barbara', 'Gillepie', '1944-10-24', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-06-07', 'PLO2', 'active'),
(126, 6, 'Ms Ann', 'Hanlon', '1940-04-23', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-12-09', 'PL03', 'active'),
(127, 6, 'Ms Veronica', 'Owen', '1930-10-04', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-01-14', 'PL04', 'active'),
(128, 6, 'Ms Dorothy', 'Gunson', '1925-07-28', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2023-09-28', 'PL05', 'active'),
(129, 6, 'Ms Ann Marie', 'Day', '1934-04-25', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-07-22', 'PL06', 'active'),
(130, 6, 'Ms Jeanette', 'Parry', '1950-02-14', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2021-09-06', 'PL07', 'active'),
(131, 6, 'Ms Ann', 'Allen', '1943-08-10', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '1943-08-10', 'PL08', 'active'),
(132, 6, 'Ms Mandher', 'Kaur', '1954-11-09', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2021-10-22', 'PL09', 'active'),
(133, 6, 'Ms Patricia', 'Brady', '1947-07-23', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2022-11-21', 'PL10', 'active'),
(134, 6, 'Ms Joyce', 'Mcdonald', '1940-09-01', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2023-07-20', 'PL11', 'active'),
(135, 6, 'Ms Dorothy', 'O\'Brien', '1929-07-10', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2020-07-24', 'PL12', 'active'),
(136, 6, 'Ms Elizabeth', 'Stewart', '1937-07-24', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-04-01', 'PL13', 'active'),
(137, 6, 'Ms Joan', 'Hoy', '1928-08-18', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-08-22', 'PL14', 'active'),
(138, 6, 'Mr Thomas', 'Kent', '1942-11-08', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2022-03-18', 'PL15', 'active'),
(139, 6, 'Ms Veronica', 'Redford', '1931-09-14', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2019-06-10', 'PL16', 'active'),
(140, 6, 'Mr Norman', 'Maitland', '1931-04-09', 'male', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-12-16', 'PL17', 'active'),
(141, 6, 'Ms Marie', 'Disley', '1944-01-28', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2019-04-03', 'PL18', 'active'),
(142, 6, 'Ms Joan', 'Ratchford', '1944-01-31', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-09-25', 'PL19', 'active'),
(143, 6, 'Ms Margaret', 'Dutton', '1943-01-18', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2023-02-25', 'PL20', 'active'),
(144, 6, 'Ms Murial', 'Purcell', '1939-02-04', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2019-09-30', 'PL21', 'active'),
(145, 6, 'Ms Joyce', 'Logan', '1940-08-30', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '01642211500', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2023-07-31', 'PL22', 'active'),
(146, 6, 'Ms Barbara', 'Lismore', '1944-09-19', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2023-07-04', 'PL23', 'active'),
(147, 6, 'Ms Florence', 'Morton', '1939-09-13', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2024-12-02', 'PL24', 'active'),
(148, 6, 'Ms Irene', 'Dalton', '1943-03-31', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2022-06-16', 'PL25', 'active'),
(149, 6, 'Ms Carole Fay', 'Hughes', '1943-11-13', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2023-03-15', 'PL26', 'active'),
(150, 6, 'Ms Dorothy', 'Fletcher', '1936-07-13', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2025-06-03', 'PL27', 'active'),
(151, 6, 'Ms Marina', 'Hopkins', '1934-09-27', 'female', '1234567890', 'AB', 'AB', 'Manager.Croxteth@lotuscare.uk', '1512866280', '123456', 'Altcross Road, Moss Way, Liverpool, L11 0BS', '', '', '2022-08-30', 'PL28', 'active'),
(152, 3, 'Janet', 'Austin', '1938-07-18', 'female', '4988566919', 'Claire Whitehead', 'Daughter', 'whiteheadc65@yahoo.co.uk', 'n/a', '07515 888682', '', 'N/A', 'N/A', '2025-10-10', '23', 'active'),
(153, 3, 'Mrs Eppy', 'Johnson', '1934-10-24', 'female', '4990017501', 'Shelly Barber', 'Daughter', 'none@none', 'n/a', '07516 188088', 'n/a', 'n/a', 'n/a', '2025-11-05', '24', 'active'),
(154, 3, 'Paul', 'Oliver', '1961-07-06', 'male', '4803424322', 'Ann Clark', 'Sister', 'nextofkin@email.com', 'n/a', '07772 892050', 'n/a', 'n/a', 'n/a', '2025-09-01', '30', 'active'),
(155, 3, 'John', 'Boon', '1943-09-16', 'male', '4085565303', 'Sue Boon', 'Wife', 'nextofkin@email.com', 'n/a', '07933 731564', 'n/a', 'n/a', 'n/a', '2025-11-03', '32', 'active'),
(156, 3, 'Ann', 'Hannigan', '1944-10-06', 'female', '6047579310', 'David Page', 'Son', 'nextofkin@email.com', 'n/a', '07531 192559', '', 'n/a', 'n/a', '2025-09-24', '29', 'active'),
(157, 3, 'Mr Joseph', 'Clarke', '1928-03-16', 'male', '4988692264', 'Mrs Diane Clarke', 'Wife', 'nextofkin@email.com', 'n/a', '00000000', '', 'n/a', 'n/a', '2025-10-13', '25', 'active');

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
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `home_id`, `resident_id`, `type`, `amount`, `payment_method`, `description`, `reference_no`, `proof_path`, `created_by`, `created_at`, `transaction_date`) VALUES
(1, 3, 2, 'income', 47.59, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 22:52:13', '2025-08-26'),
(2, 3, 2, 'income', 2.41, 'bank', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 22:52:39', '2025-08-26'),
(3, 3, 3, 'income', 2.00, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 22:59:55', '2025-08-26'),
(4, 3, 3, 'expense', 4.00, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:00:39', '2025-08-26'),
(5, 3, 4, 'income', 5.00, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:04:54', '2025-08-26'),
(6, 3, 5, 'income', 21.29, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:08:09', '2025-08-26'),
(7, 3, 6, 'income', 15.00, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:10:18', '2025-08-26'),
(8, 3, 7, 'income', 92.40, 'cash', 'Transfer from HIC', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:13:43', '2025-08-26'),
(9, 3, 8, 'income', 60.34, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:15:56', '2025-08-26'),
(10, 3, 9, 'income', 49.00, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:18:16', '2025-08-26'),
(11, 3, 10, 'income', 114.70, 'bank', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:20:40', '2025-08-26'),
(12, 3, 10, 'income', 1.00, 'cash', 'Transfer from HICA - Adjustment', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:21:20', '2025-08-26'),
(13, 3, 10, 'expense', 91.03, 'cash', 'Adjustment', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:21:50', '2025-08-26'),
(14, 3, 11, 'income', 14.00, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:24:48', '2025-08-26'),
(15, 3, 12, 'income', 54.30, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:27:08', '2025-08-26'),
(16, 3, 12, 'income', 97.70, 'bank', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:27:42', '2025-08-26'),
(17, 3, 13, 'income', 81.78, 'bank', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:29:30', '2025-08-26'),
(18, 3, 13, 'income', 1.00, 'cash', 'Transfer from HICA - Adjusment', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:30:01', '2025-08-26'),
(19, 3, 13, 'expense', 15.85, 'cash', 'Transfer from HICA - Adjustment', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:30:37', '2025-08-26'),
(20, 3, 14, 'income', 1.00, 'cash', 'Transfer from HICA - Adjustment', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:36:49', '2025-08-26'),
(21, 3, 14, 'expense', 5.98, 'cash', 'Transfer from HICA - Adjustment', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:37:26', '2025-08-26'),
(22, 3, 14, 'income', 123.00, 'bank', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Anchorage', '2025-10-28 23:37:55', '2025-08-26'),
(23, 3, 15, 'income', 77.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 06:45:20', '2025-08-26'),
(24, 3, 16, 'income', 1.20, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 06:48:55', '2025-01-26'),
(25, 3, 16, 'income', 4.65, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 06:49:47', '2025-08-26'),
(26, 3, 17, 'income', 8.87, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 06:56:33', '2025-08-26'),
(27, 3, 18, 'income', 46.72, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 06:59:44', '2025-08-26'),
(28, 3, 18, 'income', 61.39, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:00:36', '2025-08-26'),
(29, 3, 19, 'income', 17.59, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:04:39', '2025-08-26'),
(30, 3, 20, 'income', 35.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:07:41', '2025-08-26'),
(31, 3, 21, 'income', 42.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:11:16', '2025-08-26'),
(32, 3, 22, 'income', 17.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:14:59', '2025-08-26'),
(33, 3, 22, 'income', 25.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:15:39', '2025-08-26'),
(34, 3, 23, 'income', 32.99, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:21:04', '2025-08-26'),
(35, 3, 24, 'income', 1.20, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:23:51', '2025-08-26'),
(36, 3, 25, 'income', 0.80, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:28:53', '2025-08-26'),
(37, 3, 26, 'income', 3.92, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 07:33:01', '2025-08-26'),
(38, 3, 27, 'income', 21.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:15:23', '2025-08-26'),
(39, 3, 28, 'income', 3.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:18:38', '2025-08-26'),
(40, 3, 29, 'income', 68.20, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:21:47', '2025-08-26'),
(41, 3, 29, 'income', 3.97, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:22:29', '2025-08-26'),
(42, 3, 30, 'income', 9.40, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:26:02', '2025-08-26'),
(43, 3, 30, 'income', 87.05, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:26:52', '2025-08-26'),
(44, 3, 31, 'income', 38.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:30:02', '2025-08-26'),
(45, 3, 31, 'income', 40.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:30:33', '2025-08-26'),
(46, 3, 32, 'income', 35.46, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:33:29', '2025-08-26'),
(47, 3, 32, 'income', 35.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:34:09', '2025-08-26'),
(48, 3, 33, 'income', 11.30, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:36:59', '2025-08-26'),
(49, 3, 33, 'income', 41.20, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:37:42', '2025-08-26'),
(50, 3, 34, 'income', 72.60, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:40:40', '2025-08-26'),
(51, 3, 34, 'income', 55.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:41:15', '2025-08-26'),
(52, 3, 35, 'income', 24.56, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:44:52', '2025-08-26'),
(53, 3, 35, 'income', 25.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:45:58', '2025-08-26'),
(54, 3, 36, 'income', 136.85, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:49:06', '2025-08-26'),
(55, 3, 36, 'income', 45.91, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:50:22', '2025-08-26'),
(56, 3, 37, 'income', 0.30, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:54:15', '2025-08-26'),
(57, 3, 38, 'income', 31.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 08:58:04', '2025-08-26'),
(58, 3, 39, 'income', 11.26, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:01:35', '2025-08-26'),
(59, 3, 40, 'income', 35.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:04:55', '2025-08-26'),
(60, 3, 41, 'income', 16.49, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:12:58', '2025-08-26'),
(61, 3, 43, 'income', 10.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:18:18', '2025-08-26'),
(62, 3, 43, 'income', 13.65, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:18:59', '2025-08-26'),
(63, 3, 44, 'income', 10.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:22:51', '2025-08-26'),
(64, 3, 45, 'income', 54.85, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:25:47', '2025-08-26'),
(65, 3, 45, 'income', 10.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:27:54', '2025-08-26'),
(66, 3, 46, 'income', 29.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:32:52', '2025-08-26'),
(67, 3, 46, 'income', 3.20, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:33:41', '2025-08-26'),
(68, 3, 47, 'income', 9.55, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:35:50', '2025-08-26'),
(69, 3, 47, 'income', 110.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:36:46', '2025-08-26'),
(70, 3, 48, 'income', 22.03, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:39:07', '2025-08-26'),
(71, 3, 48, 'income', 2.37, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:39:42', '2025-08-26'),
(72, 3, 49, 'income', 66.24, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:42:47', '2025-08-26'),
(73, 3, 49, 'income', 24.45, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:43:22', '2025-08-26'),
(74, 3, 50, 'income', 34.72, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:46:27', '2025-08-26'),
(75, 3, 50, 'income', 13.33, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:46:55', '2025-08-26'),
(76, 3, 51, 'income', 2.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:49:28', '2025-08-26'),
(77, 3, 51, 'income', 5.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:49:58', '2025-08-26'),
(78, 3, 52, 'income', 45.50, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:52:23', '2025-08-26'),
(79, 3, 52, 'income', 2.64, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:52:54', '2025-08-26'),
(80, 3, 53, 'income', 52.08, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:55:11', '2025-08-26'),
(81, 3, 53, 'income', 0.20, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:55:46', '2025-08-26'),
(82, 3, 54, 'income', 40.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 09:58:28', '2025-08-26'),
(83, 3, 55, 'income', 62.85, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:01:10', '2025-08-26'),
(84, 3, 55, 'income', 42.72, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:01:48', '2025-08-26'),
(85, 3, 56, 'income', 2.64, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:04:21', '2025-08-26'),
(86, 3, 56, 'income', 13.44, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:04:48', '2025-08-26'),
(87, 3, 57, 'income', 10.05, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:07:22', '2025-08-26'),
(88, 3, 57, 'income', 14.87, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:07:53', '2025-08-26'),
(89, 3, 58, 'income', 23.50, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:11:00', '2025-08-26'),
(90, 3, 58, 'income', 3.06, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:11:33', '2025-08-26'),
(91, 3, 59, 'income', 72.08, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:13:51', '2025-08-26'),
(92, 3, 59, 'income', 61.27, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:15:45', '2025-08-26'),
(93, 3, 60, 'income', 78.12, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:18:02', '2025-08-26'),
(94, 3, 60, 'income', 5.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:18:41', '2025-08-26'),
(95, 3, 61, 'income', 6.11, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:20:38', '2025-08-26'),
(96, 3, 62, 'income', 27.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:22:29', '2025-08-26'),
(97, 3, 63, 'income', 52.87, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:24:40', '2025-08-26'),
(98, 3, 63, 'income', 119.50, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:25:08', '2025-08-26'),
(99, 3, 64, 'income', 15.20, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:27:53', '2025-08-26'),
(100, 3, 64, 'income', 30.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:28:16', '2025-08-26'),
(101, 3, 65, 'income', 70.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Anchorage', '2025-10-29 10:32:24', '2025-08-26'),
(102, 4, 66, 'income', 100.00, 'cash', 'Paid by Tina', 'Paid by Tina', NULL, 'Rosewood', '2025-10-30 09:08:51', '2025-09-01'),
(103, 4, 66, 'income', 200.00, 'bank', 'Transferred by Friend - Fredie', 'Transferred by Friend - Fredie', NULL, 'Rosewood', '2025-10-30 09:10:25', '2025-09-03'),
(104, 4, 66, 'expense', 18.00, 'cash', 'Paid by Cash', 'Paid by Cash', NULL, 'Rosewood', '2025-10-30 09:12:09', '2025-09-05'),
(105, 4, 66, 'expense', 50.00, 'bank', 'Personal Trainer arranged by Manager', 'Personal Trainer arranged by Manager', NULL, 'Rosewood', '2025-10-30 09:16:51', '2025-09-09'),
(106, 4, 66, 'expense', 82.00, 'cash', 'Paid by Cash', 'Paid by Cash', NULL, 'Rosewood', '2025-10-30 09:19:57', '2025-09-15'),
(107, 4, 66, 'expense', 100.00, 'bank', 'Withdraw by Admin', 'Withdraw by Admin', NULL, 'Rosewood', '2025-10-30 09:24:35', '2025-09-20'),
(108, 4, 66, 'income', 100.00, 'cash', 'Withdraw by Admin', 'Withdraw by Admin', NULL, 'Rosewood', '2025-10-30 09:24:35', '2025-09-20'),
(109, 4, 66, 'drop', 100.00, 'cash', 'Resident left on 30/09 and we paid back', 'Resident left on 30/09 and we paid back', NULL, 'Rosewood', '2025-10-30 09:28:28', '2025-09-30'),
(110, 4, 66, 'drop', 50.00, 'bank', 'Transferred back', 'Transferred back', NULL, 'Rosewood', '2025-10-30 09:29:13', '2025-09-30'),
(111, 5, 67, 'income', 149.86, 'cash', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Raleighcourt', '2025-11-07 07:22:43', '2025-08-26'),
(112, 5, 67, 'income', 472.00, 'bank', 'Transfer from HICA', 'Transfer from HICA', NULL, 'Raleighcourt', '2025-11-07 07:23:15', '2025-08-26'),
(113, 5, 68, 'income', 3.25, 'cash', 'Transfer from HICA - Adjusment', 'Transfer from HICA', NULL, 'Raleighcourt', '2025-11-09 23:28:06', '2025-08-26'),
(114, 5, 68, 'expense', 10.00, 'cash', 'adjustment', 'Transfer from HICA', NULL, 'Raleighcourt', '2025-11-09 23:28:41', '2025-08-26'),
(115, 5, 69, 'income', 40.00, 'cash', 'HICA TRANSFER', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 04:45:47', '2025-08-26'),
(116, 5, 70, 'income', 0.02, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 04:48:55', '2025-08-26'),
(117, 5, 71, 'income', 1.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 04:51:15', '2025-08-26'),
(118, 5, 72, 'income', 35.70, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 04:53:41', '2025-08-26'),
(119, 5, 72, 'income', 47.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 04:54:24', '2025-08-26'),
(120, 5, 73, 'income', 0.07, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 04:57:23', '2025-08-26'),
(121, 5, 74, 'income', 75.90, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:01:14', '2025-08-26'),
(122, 5, 74, 'income', 30.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:02:04', '2025-08-26'),
(123, 5, 75, 'income', 82.22, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:04:59', '2025-08-26'),
(124, 5, 76, 'income', 200.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:07:46', '2025-08-26'),
(125, 5, 76, 'income', 40.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:08:29', '2025-08-26'),
(126, 5, 77, 'income', 3.64, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:11:02', '2025-08-26'),
(127, 5, 77, 'income', 25.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:11:32', '2025-08-26'),
(128, 5, 78, 'income', 29.21, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:14:21', '2025-08-26'),
(129, 5, 78, 'income', 13.59, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:14:56', '2025-08-26'),
(130, 5, 79, 'income', 56.44, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:17:22', '2025-08-26'),
(131, 5, 79, 'income', 27.52, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:18:08', '2025-08-26'),
(132, 5, 80, 'income', 137.09, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:22:44', '2025-08-26'),
(133, 5, 80, 'income', 10.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:23:24', '2025-08-26'),
(134, 5, 81, 'income', 183.86, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:25:56', '2025-08-26'),
(135, 5, 81, 'income', 1048.59, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:26:34', '2025-08-26'),
(136, 5, 82, 'income', 5.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:29:14', '2025-08-26'),
(137, 5, 83, 'income', 21.86, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:31:53', '2025-08-26'),
(138, 5, 83, 'income', 4.86, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:32:35', '2025-08-26'),
(139, 5, 84, 'income', 0.17, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:35:19', '2025-08-26'),
(140, 5, 84, 'income', 30.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:35:50', '2025-08-26'),
(141, 5, 85, 'income', 23.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:38:25', '2025-08-26'),
(142, 5, 86, 'income', 54.85, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:41:22', '2025-08-26'),
(143, 5, 87, 'income', 70.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:43:51', '2025-08-26'),
(144, 5, 88, 'income', 31.51, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:46:36', '2025-08-26'),
(145, 5, 88, 'income', 20.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:47:18', '2025-08-26'),
(146, 5, 89, 'income', 0.01, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:49:40', '2025-08-26'),
(147, 5, 89, 'income', 0.01, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:50:15', '2025-08-26'),
(148, 5, 90, 'income', 6.35, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:52:54', '2025-08-26'),
(149, 5, 90, 'income', 177.90, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:53:41', '2025-08-26'),
(150, 5, 91, 'income', 0.01, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:56:23', '2025-08-26'),
(151, 5, 92, 'income', 95.07, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:58:50', '2025-08-26'),
(152, 5, 92, 'income', 12.59, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 05:59:32', '2025-08-26'),
(153, 5, 93, 'income', 5.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:02:11', '2025-08-26'),
(154, 5, 94, 'income', 41.34, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:04:45', '2025-08-26'),
(155, 5, 95, 'income', 4.14, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:07:18', '2025-08-26'),
(156, 5, 96, 'income', 157.09, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:10:03', '2025-08-26'),
(157, 5, 96, 'income', 54.51, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:10:39', '2025-08-26'),
(158, 5, 97, 'income', 8.97, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:13:24', '2025-08-26'),
(159, 5, 97, 'income', 0.01, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:13:54', '2025-08-26'),
(160, 5, 98, 'income', 20.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:16:38', '2025-08-26'),
(161, 5, 99, 'income', 175.84, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:18:45', '2025-08-26'),
(162, 5, 99, 'income', 14.38, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:19:18', '2025-08-26'),
(163, 5, 100, 'income', 7.70, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:21:49', '2025-08-26'),
(164, 5, 101, 'income', 69.21, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:24:04', '2025-08-26'),
(165, 5, 102, 'income', 7.85, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:26:36', '2025-08-26'),
(166, 5, 103, 'income', 230.59, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:28:43', '2025-08-26'),
(167, 5, 103, 'income', 380.02, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:29:14', '2025-08-26'),
(168, 5, 104, 'income', 83.00, 'bank', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:31:35', '2025-08-26'),
(169, 5, 105, 'income', 98.64, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:34:00', '2025-08-26'),
(170, 5, 106, 'income', 84.87, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:36:31', '2025-08-26'),
(171, 5, 107, 'income', 20.50, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:38:43', '2025-08-26'),
(172, 5, 108, 'income', 14.51, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:40:59', '2025-08-26'),
(173, 5, 109, 'income', 92.27, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Raleighcourt', '2025-11-10 06:43:06', '2025-08-26'),
(174, 3, 15, 'expense', 15.00, 'cash', 'Receipt No. 875974', '', NULL, 'Anchorage', '2025-11-11 15:39:33', '2025-09-03'),
(175, 3, 60, 'expense', 11.50, 'cash', 'Toiletries purchased by keyworker', '', NULL, 'Anchorage', '2025-11-11 16:22:46', '2025-09-18'),
(176, 3, 60, 'expense', 15.00, 'cash', 'Receipt No. 875974', '', NULL, 'Anchorage', '2025-11-11 16:24:41', '2025-09-02'),
(177, 3, 9, 'expense', 15.00, 'cash', 'Receipt No. 875974', '', NULL, 'Anchorage', '2025-11-11 16:29:42', '2025-09-02'),
(178, 3, 31, 'expense', 15.00, 'cash', 'Receipt No. 875974', '', NULL, 'Anchorage', '2025-11-11 16:34:45', '2025-09-02'),
(179, 3, 31, 'income', 40.00, 'cash', 'Cash paid in by P. Parrott', '', NULL, 'Anchorage', '2025-11-11 16:37:04', '2025-10-01'),
(180, 3, 46, 'expense', 10.00, 'cash', 'Receipt No. 875954', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 16:41:52', '2025-08-28'),
(181, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 875959', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 16:43:14', '2025-09-04'),
(182, 3, 46, 'income', 100.00, 'cash', 'Funds paid in', 'receipt no. 875966', NULL, 'Anchorage', '2025-11-11 17:08:35', '2025-09-15'),
(183, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 875963', 'hairdresser', NULL, 'Anchorage', '2025-11-11 17:10:19', '2025-09-11'),
(184, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 875969', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 17:11:29', '2025-09-18'),
(185, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 875972', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 17:13:02', '2025-09-25'),
(186, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 875979', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 17:13:59', '2025-10-02'),
(187, 3, 46, 'expense', 16.00, 'cash', 'receipt no. 875983', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 17:14:53', '2025-10-09'),
(188, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 875987', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 17:20:07', '2025-10-16'),
(189, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 875989', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 17:21:08', '2025-10-23'),
(190, 3, 46, 'expense', 10.00, 'cash', 'receipt no. 876000', 'Hairdresser', NULL, 'Anchorage', '2025-11-11 17:22:19', '2025-11-06'),
(191, 6, 111, 'income', 15.56, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:01:17', '2025-11-01'),
(192, 6, 112, 'income', 198.80, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:13:36', '2025-11-01'),
(193, 6, 113, 'income', 31.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:19:36', '2025-11-01'),
(194, 6, 114, 'income', 376.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:24:28', '2024-01-11'),
(195, 6, 115, 'income', 376.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:33:30', '2025-11-01'),
(196, 6, 116, 'income', 250.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:40:38', '2025-11-01'),
(197, 6, 117, 'income', 0.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:46:53', '2025-11-01'),
(198, 6, 118, 'income', 10.50, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 08:53:50', '2025-11-01'),
(199, 6, 119, 'income', 0.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:00:35', '2025-11-01'),
(200, 6, 120, 'income', 28.20, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:05:29', '2025-11-01'),
(201, 6, 121, 'income', 0.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:17:22', '2025-11-01'),
(202, 6, 122, 'income', 0.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:23:50', '2025-11-01'),
(203, 6, 123, 'income', 78.50, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:30:08', '2025-11-01'),
(204, 6, 124, 'income', 50.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:38:41', '2025-11-01'),
(205, 6, 125, 'income', 45.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:44:16', '2025-11-01'),
(206, 6, 126, 'income', 112.94, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:54:45', '2025-11-01'),
(207, 6, 127, 'income', 7.11, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 09:57:41', '2025-11-01'),
(208, 6, 128, 'income', 59.80, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 10:00:43', '2025-11-01'),
(209, 6, 129, 'income', 125.66, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-12 10:03:36', '2025-11-01'),
(210, 3, 44, 'expense', 15.00, 'cash', 'Visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 15:48:25', '2025-10-01'),
(211, 3, 65, 'expense', 15.00, 'cash', 'visit 02.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 15:52:46', '2025-10-01'),
(212, 3, 65, 'expense', 8.00, 'cash', 'receipt no. 875979', '', NULL, 'Anchorage', '2025-11-12 16:19:34', '2025-10-02'),
(213, 3, 35, 'income', 100.00, 'cash', 'Funds credit', 'receipt no. 875965', NULL, 'Anchorage', '2025-11-12 16:23:04', '2025-09-16'),
(214, 3, 35, 'expense', 15.00, 'cash', 'visit 02.09.25', 'receipt no. 875979', NULL, 'Anchorage', '2025-11-12 16:25:19', '2025-10-02'),
(215, 3, 35, 'expense', 8.00, 'cash', 'haircut', 'receipt no. 875979', NULL, 'Anchorage', '2025-11-12 16:26:51', '2025-10-02'),
(216, 3, 35, 'expense', 70.00, 'cash', 'newspapers', '', NULL, 'Anchorage', '2025-11-12 16:27:57', '2025-10-14'),
(217, 3, 24, 'expense', 15.00, 'cash', 'visit 02.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 16:30:25', '2025-10-01'),
(218, 3, 24, 'income', 20.00, 'cash', 'Funds Credit', 'receipt no. 875973', NULL, 'Anchorage', '2025-11-12 16:31:34', '2025-09-25'),
(219, 3, 7, 'expense', 15.00, 'cash', 'visit 02.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 16:33:49', '2025-10-01'),
(220, 3, 7, 'expense', 8.00, 'cash', 'receipt no. 875979', '', NULL, 'Anchorage', '2025-11-12 16:35:18', '2025-10-02'),
(221, 3, 7, 'expense', 10.00, 'cash', 'Toiletries', '', NULL, 'Anchorage', '2025-11-12 16:36:46', '2025-10-09'),
(222, 3, 20, 'expense', 11.00, 'cash', 'Phone cover purchased by Lindsey', '', NULL, 'Anchorage', '2025-11-12 16:39:08', '2025-09-04'),
(223, 3, 20, 'expense', 7.58, 'cash', 'Incontinence pants purchased by Lindsey', '', NULL, 'Anchorage', '2025-11-12 16:40:02', '2025-09-05'),
(224, 3, 20, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 16:42:22', '2025-10-02'),
(225, 3, 20, 'income', 100.00, 'cash', 'Funds credited', '', NULL, 'Anchorage', '2025-11-12 16:43:16', '2025-09-19'),
(226, 3, 20, 'expense', 7.58, 'cash', 'Incontinence pads purchased by Lindsey', '', NULL, 'Anchorage', '2025-11-12 16:44:15', '2025-09-27'),
(227, 3, 29, 'expense', 10.00, 'cash', 'Hairdresser', 'receipt no 875954', NULL, 'Anchorage', '2025-11-12 16:46:24', '2025-08-28'),
(228, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875959', NULL, 'Anchorage', '2025-11-12 16:47:29', '2025-09-04'),
(229, 3, 29, 'income', 100.00, 'cash', 'Funds credited', 'receipt no. 875964', NULL, 'Anchorage', '2025-11-12 16:51:27', '2025-09-13'),
(230, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875963', NULL, 'Anchorage', '2025-11-12 16:54:25', '2025-09-11'),
(231, 3, 29, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 16:55:55', '2025-10-01'),
(232, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875969', NULL, 'Anchorage', '2025-11-12 16:57:44', '2025-09-18'),
(233, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875972', NULL, 'Anchorage', '2025-11-12 16:58:50', '2025-09-25'),
(234, 3, 29, 'expense', 16.00, 'cash', 'hairdresser', 'receipt no. 875979', NULL, 'Anchorage', '2025-11-12 16:59:41', '2025-10-02'),
(235, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875983', NULL, 'Anchorage', '2025-11-12 17:01:11', '2025-10-09'),
(236, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875987', NULL, 'Anchorage', '2025-11-12 17:02:21', '2025-10-16'),
(237, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875989', NULL, 'Anchorage', '2025-11-12 17:03:39', '2025-10-23'),
(238, 3, 29, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876000', NULL, 'Anchorage', '2025-11-12 17:04:44', '2025-11-06'),
(239, 3, 22, 'expense', 15.00, 'cash', 'visit 03.09.24', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 17:06:52', '2025-10-01'),
(240, 3, 48, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 17:09:18', '2025-10-02'),
(241, 3, 41, 'income', 20.00, 'cash', 'Funds credit', 'receipt no. 875962', NULL, 'Anchorage', '2025-11-12 17:11:39', '2025-09-11'),
(242, 3, 41, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-12 17:12:56', '2025-10-01'),
(243, 6, 130, 'income', 247.44, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 05:02:01', '2025-11-01'),
(244, 6, 131, 'income', 41.39, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 05:06:21', '2025-11-01'),
(245, 6, 132, 'income', 95.67, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 05:11:27', '2025-11-01'),
(246, 6, 133, 'income', 79.35, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 05:15:46', '2025-11-01'),
(247, 6, 134, 'income', 88.44, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 05:24:12', '2025-11-01'),
(248, 6, 135, 'income', 24.67, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 05:30:57', '2025-11-01'),
(249, 6, 136, 'income', 13.24, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 05:48:22', '2025-11-01'),
(250, 6, 137, 'income', 44.30, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:07:33', '2025-11-01'),
(251, 6, 138, 'income', 78.22, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:16:31', '2025-11-01'),
(252, 6, 139, 'income', 54.92, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:34:28', '2025-11-01'),
(253, 6, 140, 'income', 41.41, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:37:49', '2025-11-01'),
(254, 6, 141, 'income', 65.12, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:41:12', '2025-11-01'),
(255, 6, 142, 'income', 25.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:44:59', '2025-11-01'),
(256, 6, 143, 'income', 176.52, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:48:04', '2025-11-01'),
(257, 6, 144, 'income', 122.18, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:51:32', '2025-11-01'),
(258, 6, 145, 'income', 35.60, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:55:05', '2025-11-01'),
(259, 6, 146, 'income', 196.19, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 06:57:59', '2025-11-01'),
(260, 6, 147, 'income', 5.10, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 07:00:17', '2025-11-01'),
(261, 6, 148, 'income', 229.54, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 07:02:47', '2025-11-01'),
(262, 6, 149, 'income', 169.00, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 07:05:24', '2025-11-01'),
(263, 6, 150, 'income', 14.30, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 07:07:47', '2025-11-01'),
(264, 6, 151, 'income', 68.90, 'cash', 'HICA Transfer', 'HICA Transfer', NULL, 'Croxtethpark', '2025-11-13 07:10:21', '2025-11-01'),
(265, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875954', NULL, 'Anchorage', '2025-11-13 09:34:00', '2025-08-28'),
(266, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875959', NULL, 'Anchorage', '2025-11-13 09:35:06', '2025-09-04'),
(267, 3, 23, 'income', 20.00, 'cash', 'funds credit', 'receipt no. 875960', NULL, 'Anchorage', '2025-11-13 09:36:12', '2025-09-04'),
(268, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no 875963', NULL, 'Anchorage', '2025-11-13 09:37:15', '2025-09-11'),
(269, 3, 23, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 09:40:32', '2025-10-01'),
(270, 3, 23, 'expense', 16.00, 'cash', 'hairdresser', 'receipt no. 875969', NULL, 'Anchorage', '2025-11-13 09:42:05', '2025-09-18'),
(271, 3, 23, 'income', 20.00, 'cash', 'funds credit', 'receipt no. 875971', NULL, 'Anchorage', '2025-11-13 09:43:32', '2025-09-22'),
(272, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875972', NULL, 'Anchorage', '2025-11-13 09:46:14', '2025-09-25'),
(273, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875979', NULL, 'Anchorage', '2025-11-13 09:47:14', '2025-10-02'),
(274, 3, 23, 'income', 20.00, 'cash', 'funds credit', 'receipt no. 875982', NULL, 'Anchorage', '2025-11-13 09:48:16', '2025-10-09'),
(275, 3, 23, 'income', 20.00, 'cash', 'funds credit', 'receipt no. 875978', NULL, 'Anchorage', '2025-11-13 09:49:55', '2025-10-02'),
(276, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875983', NULL, 'Anchorage', '2025-11-13 09:51:42', '2025-10-09'),
(277, 3, 23, 'income', 20.00, 'cash', 'funds credit', 'receipt no. 875988', NULL, 'Anchorage', '2025-11-13 09:52:43', '2025-10-17'),
(278, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875988', NULL, 'Anchorage', '2025-11-13 09:53:41', '2025-10-23'),
(279, 3, 23, 'income', 10.00, 'cash', 'funds credit', 'receipt no. 875993', NULL, 'Anchorage', '2025-11-13 09:57:46', '2025-10-29'),
(280, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876000', NULL, 'Anchorage', '2025-11-13 09:58:57', '2025-11-06'),
(281, 3, 14, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 10:14:44', '2025-10-01'),
(282, 3, 14, 'expense', 31.00, 'cash', 'hairdresser', 'receipt no. 875969', NULL, 'Anchorage', '2025-11-13 10:16:15', '2025-09-18'),
(283, 3, 14, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875979', NULL, 'Anchorage', '2025-11-13 10:17:37', '2025-10-02'),
(284, 3, 14, 'expense', 16.00, 'cash', 'hairdresser', 'receipt no. 875989', NULL, 'Anchorage', '2025-11-13 10:18:43', '2025-10-23'),
(285, 3, 18, 'expense', 8.00, 'cash', 'hairdresser', 'receipt no. 875963', NULL, 'Anchorage', '2025-11-13 10:20:43', '2025-09-11'),
(286, 3, 18, 'expense', 15.00, 'cash', 'visit 03.09.25', '', NULL, 'Anchorage', '2025-11-13 10:22:09', '2025-10-01'),
(287, 3, 47, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 10:23:37', '2025-10-01'),
(288, 3, 47, 'expense', 9.00, 'cash', 'hairdresser', 'receipt no. 875987', NULL, 'Anchorage', '2025-11-13 10:24:39', '2025-10-16'),
(289, 3, 152, 'income', 45.00, 'cash', 'funds credit', 'receipt no. 875986', NULL, 'Anchorage', '2025-11-13 10:37:04', '2025-10-16'),
(290, 3, 153, 'income', 30.00, 'cash', 'funds credit', 'receipt no. 875999', NULL, 'Anchorage', '2025-11-13 10:44:20', '2025-11-05'),
(291, 3, 153, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876000', NULL, 'Anchorage', '2025-11-13 10:45:33', '2025-11-06'),
(292, 3, 15, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 10:47:54', '2025-10-01'),
(293, 3, 15, 'income', 15.00, 'cash', 'Payment for podiatrist deducted in error', '', NULL, 'Anchorage', '2025-11-13 10:54:04', '2025-09-03'),
(294, 3, 53, 'expense', 3.43, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 11:45:52', '2025-09-18'),
(295, 3, 53, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 11:49:10', '2025-10-01'),
(296, 3, 53, 'expense', 8.00, 'cash', 'hairdresser', 'receipt no. 876000', NULL, 'Anchorage', '2025-11-13 11:50:59', '2025-11-06'),
(297, 3, 52, 'expense', 9.00, 'cash', 'hairdresser', 'receipt no. 875963', NULL, 'Anchorage', '2025-11-13 12:04:38', '2025-09-11'),
(298, 3, 52, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 12:05:41', '2025-10-01'),
(299, 3, 154, 'expense', 15.00, 'cash', 'visit 03.09.2025', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 12:16:04', '2025-10-01'),
(300, 3, 154, 'income', 30.00, 'cash', 'funds credit', 'receipt no. 875981', NULL, 'Anchorage', '2025-11-13 12:17:27', '2025-10-09'),
(301, 3, 154, 'expense', 8.00, 'cash', 'hairdresser', 'receipt no. 875989', NULL, 'Anchorage', '2025-11-13 12:18:21', '2025-10-23'),
(302, 3, 5, 'expense', 3.77, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 12:19:39', '2025-09-02'),
(303, 3, 5, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 12:20:36', '2025-10-01'),
(304, 3, 5, 'expense', 4.00, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 12:21:23', '2025-09-25'),
(305, 3, 5, 'income', 40.00, 'cash', 'funds credit', 'receipt no. 875980', NULL, 'Anchorage', '2025-11-13 12:22:17', '2025-10-03'),
(306, 3, 155, 'income', 25.00, 'cash', 'funds credit', 'receipt no. 875996', NULL, 'Anchorage', '2025-11-13 12:27:34', '2025-11-03'),
(307, 3, 32, 'expense', 15.00, 'cash', 'visit 03.09.2025', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 12:28:48', '2025-10-01'),
(308, 3, 32, 'expense', 5.00, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 12:29:29', '2025-09-20'),
(309, 3, 32, 'expense', 8.87, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 12:30:20', '2025-10-18'),
(310, 3, 32, 'expense', 16.00, 'cash', 'hairdresser', 'receipt no. 875989', NULL, 'Anchorage', '2025-11-13 12:41:22', '2025-10-23'),
(311, 3, 54, 'income', 20.00, 'cash', 'funds credit', 'receipt no. 875967', NULL, 'Anchorage', '2025-11-13 12:43:04', '2025-09-15'),
(312, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875954', NULL, 'Anchorage', '2025-11-13 12:46:06', '2025-08-28'),
(313, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875959', NULL, 'Anchorage', '2025-11-13 12:47:10', '2025-09-04'),
(314, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875963', NULL, 'Anchorage', '2025-11-13 12:48:23', '2025-09-11'),
(315, 3, 13, 'expense', 15.00, 'cash', 'visit 03.09.2025', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 12:49:53', '2025-09-03'),
(316, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875969', NULL, 'Anchorage', '2025-11-13 12:50:59', '2025-09-18'),
(317, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875972', NULL, 'Anchorage', '2025-11-13 12:52:09', '2025-09-25'),
(318, 3, 13, 'expense', 16.00, 'cash', 'hairdresser', 'receipt no. 875979', NULL, 'Anchorage', '2025-11-13 12:53:25', '2025-10-02'),
(319, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875983', NULL, 'Anchorage', '2025-11-13 12:55:30', '2025-10-09'),
(320, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875987', NULL, 'Anchorage', '2025-11-13 13:23:50', '2025-10-16'),
(321, 3, 13, 'expense', 8.70, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 13:24:34', '2025-10-18'),
(322, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875989', NULL, 'Anchorage', '2025-11-13 13:34:36', '2025-10-23'),
(323, 3, 13, 'income', 200.00, 'cash', 'funds credited Focus (Guardianship)', 'receipt no. 875991', NULL, 'Anchorage', '2025-11-13 13:37:28', '2025-10-28'),
(324, 3, 13, 'income', 200.00, 'cash', 'Funds credited Focus (Public Guardian)', 'receipt no. 875994', NULL, 'Anchorage', '2025-11-13 13:38:44', '2025-11-29'),
(325, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876000', NULL, 'Anchorage', '2025-11-13 13:39:50', '2025-11-06'),
(326, 3, 8, 'expense', 9.50, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 13:41:46', '2025-09-03'),
(327, 3, 8, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 13:42:54', '2025-10-01'),
(328, 3, 8, 'expense', 9.44, 'cash', 'toiletries', '', NULL, 'Anchorage', '2025-11-13 13:44:01', '2025-10-29'),
(329, 3, 30, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 13:45:33', '2025-10-01'),
(330, 3, 25, 'income', 100.00, 'cash', 'funds credit', 'receipt no. 875965', NULL, 'Anchorage', '2025-11-13 13:47:16', '2025-09-13'),
(331, 3, 25, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 13:48:02', '2025-10-01'),
(332, 3, 25, 'expense', 9.00, 'cash', 'hairdresser', 'receipt no. 875969', NULL, 'Anchorage', '2025-11-13 13:49:31', '2025-09-18'),
(333, 3, 59, 'expense', 8.00, 'cash', 'hairdresser', 'receipt no. 875954', NULL, 'Anchorage', '2025-11-13 13:50:44', '2025-08-28'),
(334, 3, 59, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 13:51:45', '2025-10-01'),
(335, 3, 59, 'expense', 8.00, 'cash', 'hairdresser', 'receipt no. 875989', NULL, 'Anchorage', '2025-11-13 13:52:43', '2025-10-23'),
(336, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875954', NULL, 'Anchorage', '2025-11-13 13:55:13', '2025-08-28'),
(337, 3, 3, 'expense', 16.00, 'cash', 'hairdresser', 'receipt no. 875959', NULL, 'Anchorage', '2025-11-13 14:18:58', '2025-09-04'),
(338, 3, 3, 'income', 60.00, 'cash', 'funds credit', 'receipt no. 875953', NULL, 'Anchorage', '2025-11-13 14:20:37', '2025-08-27'),
(339, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875963', NULL, 'Anchorage', '2025-11-13 14:21:50', '2025-09-11'),
(340, 3, 3, 'expense', 15.00, 'cash', 'visit 03.09.25', 'Receipt No. 875974', NULL, 'Anchorage', '2025-11-13 14:22:51', '2025-10-01'),
(341, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875969', NULL, 'Anchorage', '2025-11-13 14:24:08', '2025-09-18'),
(342, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875972', NULL, 'Anchorage', '2025-11-13 14:25:27', '2025-09-25'),
(343, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875979', NULL, 'Anchorage', '2025-11-13 14:26:21', '2025-10-02'),
(344, 3, 3, 'income', 45.00, 'cash', 'funds credit', 'receipt no. 875977', NULL, 'Anchorage', '2025-11-13 14:27:17', '2025-10-02'),
(345, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875987', NULL, 'Anchorage', '2025-11-13 14:28:22', '2025-10-16'),
(346, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 875989', NULL, 'Anchorage', '2025-11-13 14:32:25', '2025-10-23'),
(347, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876000', NULL, 'Anchorage', '2025-11-13 14:33:29', '2025-11-06'),
(348, 3, 3, 'income', 50.00, 'cash', 'funds credit', 'receipt no. 875998', NULL, 'Anchorage', '2025-11-13 14:34:21', '2025-11-04'),
(349, 3, 38, 'drop', 31.00, 'cash', 'Balance of Fund', '', NULL, 'Anchorage', '2025-11-13 14:46:23', '2025-09-25'),
(350, 3, 28, 'drop', 3.00, 'cash', 'Resident discharged', 'receipt no. 875957', NULL, 'Anchorage', '2025-11-13 15:09:22', '2025-09-03'),
(351, 3, 36, 'expense', 9.90, 'cash', 'Toiletries', '', NULL, 'Anchorage', '2025-11-14 10:29:45', '2025-11-12'),
(352, 3, 156, 'income', 50.00, 'cash', 'Funds credit', 'receipt no. 876002', NULL, 'Anchorage', '2025-11-14 10:38:23', '2025-11-12'),
(353, 3, 5, 'expense', 2.24, 'cash', 'Toiletries', '', NULL, 'Anchorage', '2025-11-14 10:43:09', '2025-11-11'),
(354, 3, 9, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:37:59', '2025-11-12'),
(355, 3, 31, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:38:57', '2025-11-12'),
(356, 3, 10, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:41:11', '2025-11-12'),
(357, 3, 65, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:43:09', '2025-11-12'),
(358, 3, 35, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:44:18', '2025-11-12'),
(359, 3, 7, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:46:05', '2025-11-12'),
(360, 3, 20, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:46:55', '2025-11-12'),
(361, 3, 29, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:47:43', '2025-11-12'),
(362, 3, 41, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:49:04', '2025-11-12'),
(363, 3, 23, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:50:14', '2025-11-12'),
(364, 3, 18, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:51:20', '2025-11-12'),
(365, 3, 5, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:52:37', '2025-11-12'),
(366, 3, 32, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:53:45', '2025-11-12'),
(367, 3, 22, 'expense', 15.00, 'cash', 'visit 27.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:55:14', '2025-11-12'),
(368, 3, 14, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:57:09', '2025-11-12'),
(369, 3, 47, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:58:22', '2025-11-12'),
(370, 3, 152, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 12:59:52', '2025-11-12'),
(371, 3, 52, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 13:03:13', '2025-11-12'),
(372, 3, 8, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 13:05:38', '2025-11-12'),
(373, 3, 25, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 13:08:21', '2025-11-12'),
(374, 3, 59, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 13:09:05', '2025-11-12'),
(375, 3, 3, 'expense', 15.00, 'cash', 'visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-14 13:10:39', '2025-11-12'),
(376, 3, 13, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876005', NULL, 'Anchorage', '2025-11-14 13:13:06', '2025-11-13'),
(377, 3, 3, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876005', NULL, 'Anchorage', '2025-11-14 13:13:45', '2025-11-13'),
(378, 3, 29, 'expense', 15.00, 'cash', 'hairdresser', 'receipt no. 876005', NULL, 'Anchorage', '2025-11-14 13:14:23', '2025-11-13'),
(379, 3, 23, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876005', NULL, 'Anchorage', '2025-11-14 13:15:25', '2025-11-13'),
(380, 3, 20, 'expense', 16.00, 'cash', 'hairdresser', '', NULL, 'Anchorage', '2025-11-14 13:16:03', '2025-11-13'),
(381, 3, 46, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876005', NULL, 'Anchorage', '2025-11-14 13:16:41', '2025-11-13'),
(382, 3, 14, 'expense', 10.00, 'cash', 'hairdresser', 'receipt no. 876005', NULL, 'Anchorage', '2025-11-14 13:17:32', '2025-11-13');
INSERT INTO `transactions` (`id`, `home_id`, `resident_id`, `type`, `amount`, `payment_method`, `description`, `reference_no`, `proof_path`, `created_by`, `created_at`, `transaction_date`) VALUES
(383, 3, 23, 'income', 20.00, 'cash', 'funds credit', '876006', NULL, 'Anchorage', '2025-11-14 13:45:16', '2025-11-14'),
(384, 3, 24, 'income', 10.00, 'cash', 'funds credit', 'receipt no. 876007', NULL, 'Anchorage', '2025-11-14 17:15:30', '2025-11-14'),
(385, 3, 154, 'income', 25.00, 'cash', 'Funds credit', 'receipt no. 876008', NULL, 'Anchorage', '2025-11-18 16:05:52', '2025-11-17'),
(386, 3, 53, 'income', 20.00, 'cash', 'Funds Credit', 'Receipt no. 876009', NULL, 'Anchorage', '2025-11-18 16:06:58', '2025-11-18'),
(387, 3, 157, 'income', 8.00, 'cash', 'Funds Credit', '', NULL, 'Anchorage', '2025-11-18 16:12:38', '2025-11-17'),
(388, 3, 59, 'expense', 26.83, 'cash', 'Toiletries and Incontinence Pads', '', NULL, 'Anchorage', '2025-11-21 16:01:10', '2025-11-21'),
(389, 3, 153, 'income', 40.00, 'cash', 'Funds Credit', 'Receipt No. 876012', NULL, 'Anchorage', '2025-11-21 16:03:44', '2025-11-19'),
(390, 3, 52, 'income', 100.00, 'cash', 'Funds Credit', 'receipt no. 876011', NULL, 'Anchorage', '2025-11-21 16:16:08', '2025-11-19'),
(391, 3, 24, 'expense', 15.00, 'cash', 'Visit 27.10.2025', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-21 16:20:32', '2025-11-12'),
(392, 3, 154, 'expense', 15.00, 'cash', 'Visit 27.10.2025', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-21 16:23:25', '2025-11-12'),
(393, 3, 23, 'income', 20.00, 'cash', 'Funds credit', 'receipt no. 876014', NULL, 'Anchorage', '2025-11-24 16:27:31', '2025-11-24'),
(394, 3, 3, 'income', 60.00, 'cash', 'Funds credit', 'receipt no. 876015', NULL, 'Anchorage', '2025-11-26 15:39:04', '2025-11-26'),
(395, 3, 157, 'income', 20.00, 'cash', 'Funds Credit', 'receipt no. 876016', NULL, 'Anchorage', '2025-11-26 15:48:36', '2025-11-26'),
(396, 3, 157, 'expense', 15.00, 'cash', 'Podiatrist Visit 28.10.2025', 'receipt no. 876004', NULL, 'Anchorage', '2025-11-26 15:57:30', '2025-11-26'),
(397, 3, 5, 'expense', 0.99, 'cash', 'Toiletries', '', NULL, 'Anchorage', '2025-11-26 16:03:19', '2025-11-25'),
(398, 3, 30, 'expense', 0.99, 'cash', 'Shower Gel', '', NULL, 'Anchorage', '2025-11-26 16:05:20', '2025-11-25'),
(399, 3, 13, 'expense', 10.00, 'cash', 'Hairdresser', 'receipt no. 876013', NULL, 'Anchorage', '2025-11-26 16:07:21', '2025-11-20'),
(400, 3, 46, 'expense', 10.00, 'cash', 'Hairdresser', 'receipt no. 876013', NULL, 'Anchorage', '2025-11-26 16:08:11', '2025-11-20'),
(401, 3, 3, 'expense', 31.00, 'cash', 'Hairdresser', 'receipt no. 876013', NULL, 'Anchorage', '2025-11-26 16:08:54', '2025-11-20'),
(402, 3, 23, 'expense', 10.00, 'cash', 'Hairdresser', 'receipt no. 876013', NULL, 'Anchorage', '2025-11-26 16:12:38', '2025-11-20'),
(403, 3, 153, 'expense', 31.00, 'cash', 'Hairdresser', 'receipt no. 876013', NULL, 'Anchorage', '2025-11-26 16:13:38', '2025-11-20'),
(404, 3, 157, 'expense', 8.00, 'cash', 'Haircut', 'receipt no. 876013', NULL, 'Anchorage', '2025-11-26 16:17:31', '2025-11-20'),
(405, 3, 29, 'expense', 10.00, 'cash', 'Hairdresser', 'receipt no. 876013', NULL, 'Anchorage', '2025-11-26 16:18:33', '2025-11-20'),
(406, 3, 29, 'income', 100.00, 'cash', 'Funds Credit', 'receipt no. 876017', NULL, 'Anchorage', '2025-11-26 16:19:37', '2025-11-26'),
(407, 3, 9, 'income', 10.00, 'cash', 'Funds Credit', 'receipt no. 876018', NULL, 'Anchorage', '2025-11-27 10:50:24', '2025-11-27'),
(408, 3, 23, 'income', 40.00, 'cash', 'Funds Credit', 'receipt no. 876019', NULL, 'Anchorage', '2025-11-27 10:51:16', '2025-11-27'),
(409, 3, 41, 'income', 20.00, 'cash', 'Funds Credit', 'receipt no. 876020', NULL, 'Anchorage', '2025-11-27 11:40:44', '2025-11-27'),
(410, 3, 44, 'income', 80.00, 'cash', 'funds credit', 'receipt no. 876023', NULL, 'Anchorage', '2025-12-02 11:22:48', '2025-12-02'),
(411, 3, 35, 'income', 100.00, 'cash', 'Funds Credit', '876024', NULL, 'Anchorage', '2025-12-03 15:11:35', '2025-12-03'),
(412, 3, 46, 'income', 100.00, 'cash', 'Funds Credit', 'receipt no. 876022', NULL, 'Anchorage', '2025-12-03 15:13:13', '2025-11-30'),
(413, 3, 53, 'expense', 11.52, 'cash', 'Toiletries', '', NULL, 'Anchorage', '2025-12-03 15:16:46', '2025-12-02'),
(414, 3, 44, 'expense', 15.00, 'cash', 'Visit 28.10.25', 'receipt no. 876004', NULL, 'Anchorage', '2025-12-03 15:22:59', '2025-11-12'),
(415, 3, 41, 'expense', 8.00, 'cash', 'Hairdresser', '', NULL, 'Anchorage', '2025-12-03 15:31:11', '2025-11-20');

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
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daily_summary`
--
ALTER TABLE `daily_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_log`
--
ALTER TABLE `email_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `homes`
--
ALTER TABLE `homes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `home_staff`
--
ALTER TABLE `home_staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pettyCash`
--
ALTER TABLE `pettyCash`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pettyCash_transactions`
--
ALTER TABLE `pettyCash_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=416;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
