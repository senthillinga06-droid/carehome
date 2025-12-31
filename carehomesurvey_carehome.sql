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
-- Database: `carehomesurvey_carehome`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin123', 'admin@carehome.com', '2025-10-07 08:16:54', '2025-10-07 08:16:54');

-- --------------------------------------------------------

--
-- Table structure for table `homes`
--

CREATE TABLE `homes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `total_rooms` int(11) NOT NULL DEFAULT 0,
  `single_rooms` int(11) NOT NULL DEFAULT 0,
  `double_rooms` int(11) NOT NULL DEFAULT 0,
  `beds` int(11) NOT NULL DEFAULT 0,
  `residents` int(11) NOT NULL DEFAULT 0,
  `bank` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cash` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `user_name` varchar(50) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `last_action` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homes`
--

INSERT INTO `homes` (`id`, `name`, `address`, `total_rooms`, `single_rooms`, `double_rooms`, `beds`, `residents`, `bank`, `cash`, `balance`, `user_name`, `user_password`, `last_action`, `created_at`, `updated_at`) VALUES
(1, 'Sunshine Care Home', '123 Main Street, City, State 12345', 20, 10, 10, 30, 0, 0.00, 0.00, 0.00, 'staff1', 'staff123', 'Home created - just now', '2025-10-07 08:16:54', '2025-10-07 08:16:54'),
(2, 'Home1', 'kondavil', 5, 3, 2, 10, 0, 0.00, 0.00, 0.00, 'linag', '1234', 'Home created - just now', '2025-10-07 08:21:31', '2025-10-07 08:21:31');

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(10) NOT NULL DEFAULT 'other',
  `nhs_number` varchar(20) DEFAULT NULL,
  `nok_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `nok_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `medical_conditions` text DEFAULT NULL,
  `medications` text DEFAULT NULL,
  `proof_path` varchar(255) DEFAULT NULL,
  `room_number` varchar(10) DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `emergency_contact` varchar(100) DEFAULT NULL,
  `emergency_phone` varchar(20) DEFAULT NULL,
  `medical_notes` text DEFAULT NULL,
  `status` enum('active','inactive','discharged') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `home_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `nhs_number`, `nok_name`, `phone`, `nok_number`, `address`, `medical_conditions`, `medications`, `proof_path`, `room_number`, `admission_date`, `emergency_contact`, `emergency_phone`, `medical_notes`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'kajan', 'lingajan', '2300-01-01', 'male', '0123456789', '05105', '0755350101', '15461058', 'vbuy7fgvu7y\r\nytciuy', '1541061465', '5410941', NULL, '1651', '2000-01-01', NULL, NULL, NULL, 'active', '2025-10-07 08:27:03', '2025-10-07 08:39:42'),
(2, 2, 'vuy8gb', 'ouiho', '2000-01-02', 'male', '7894561230', '654019504918', '0755350101', '41654069', 'vbuy7fgvu7y\r\nytciuy', '54874108', '2018418', NULL, '10', '2000-01-12', NULL, NULL, NULL, 'active', '2025-10-07 08:38:50', '2025-10-07 08:38:50');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `home_id` int(11) NOT NULL,
  `resident_id` int(11) DEFAULT NULL,
  `type` enum('income','expense','drop') NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','bank') NOT NULL DEFAULT 'cash',
  `description` text DEFAULT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `proof_file` varchar(255) DEFAULT NULL,
  `proof_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `home_id`, `resident_id`, `type`, `category`, `amount`, `payment_method`, `description`, `reference_no`, `created_by`, `proof_file`, `proof_path`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'income', NULL, 2000.00, 'cash', '8710749548', '1590419', 0, NULL, NULL, '2025-10-07 08:33:00', '2025-10-07 08:33:00'),
(2, 2, 1, 'income', NULL, 2000.00, 'cash', '8710749548', '1590419', 0, NULL, 'uploads\\transactions\\2\\proof.jpg', '2025-10-07 08:33:40', '2025-10-07 08:33:40'),
(3, 2, 1, 'expense', NULL, 2000.00, 'cash', '5000', '1590419', 0, NULL, 'uploads\\transactions\\3\\proof.jpg', '2025-10-07 08:34:12', '2025-10-07 08:34:12'),
(4, 2, 1, 'drop', NULL, 500.00, 'cash', '51065', '500', 0, NULL, 'uploads\\transactions\\4\\proof.jpg', '2025-10-07 08:35:18', '2025-10-07 08:35:18'),
(5, 2, 2, 'income', NULL, 200.00, 'cash', 'hujvuhjv', 'nh0uy90 9o', 0, NULL, 'uploads\\transactions\\5\\proof.jpg', '2025-10-07 08:41:08', '2025-10-07 08:41:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `homes`
--
ALTER TABLE `homes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_name` (`user_name`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_id` (`home_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_id` (`home_id`),
  ADD KEY `resident_id` (`resident_id`),
  ADD KEY `type` (`type`),
  ADD KEY `created_at` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `homes`
--
ALTER TABLE `homes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `residents`
--
ALTER TABLE `residents`
  ADD CONSTRAINT `residents_ibfk_1` FOREIGN KEY (`home_id`) REFERENCES `homes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`home_id`) REFERENCES `homes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
