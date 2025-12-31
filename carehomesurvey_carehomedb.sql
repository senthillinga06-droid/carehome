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
-- Database: `carehomesurvey_carehomedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'san', 'san123');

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
(1, 'Rolekulla Care Hom', '12 Elm Street, London', 20, 15, 5, 45, 28, 5000.00, 2500.00, 7500.00, '0', '••••••', 'Payment received - 2h ago', '2025-09-29 07:22:14', '2025-10-09 04:00:09'),
(2, 'Sunshine Care Home', '45 Oak Avenue, Manchester', 18, 12, 6, 35, 32, 3200.00, 1800.00, 5000.00, 'sunadmin', '••••••', 'New resident admitted - 1h ago', '2025-09-29 07:22:14', '2025-09-29 07:22:14'),
(3, 'Golden Years Care Home', '78 Pine Street, Birmingham', 25, 18, 7, 50, 45, 7500.00, 3200.00, 10700.00, 'goldadmin', '••••••', 'Expense recorded - 30m ago', '2025-09-29 07:22:14', '2025-09-29 07:22:14'),
(4, 'Peaceful Living Care Home', '123 Maple Drive, Liverpool', 15, 10, 5, 30, 25, 2100.00, 900.00, 3000.00, 'peaceadmin', '••••••', 'Income added - 15m ago', '2025-09-29 07:22:14', '2025-09-29 07:22:14'),
(5, 'vithu', 'Navatkadu varani', 45, 20, 25, 100, NULL, NULL, NULL, NULL, 'vithu', '123456', NULL, '2025-09-29 08:05:35', '2025-09-29 08:05:35'),
(6, 'Staff Care Home', '456 Staff Street', 10, 8, 2, 20, 15, 1000.00, 500.00, 1500.00, 'staff', 'staff123', 'Staff login - just now', '2025-09-29 09:20:37', '2025-09-29 09:20:37'),
(7, 'vaani Care Home', 'jaffna', 45, 45, 45, 15, 0, 0.00, 0.00, 0.00, 'vaani', '123', 'Home created - just now', '2025-10-08 03:25:44', '2025-10-08 03:25:44'),
(8, 'linga', 'wx', 5, 2, 2, 10, 0, 0.00, 0.00, 0.00, 'linga', '123123', 'Home created - just now', '2025-10-08 04:51:23', '2025-10-08 04:51:23'),
(9, 'linga 123123', 'wx', 5, 2, 2, 10, 0, 0.00, 0.00, 0.00, 'lingakjbdfgjkdfg', '123123123', 'Home created - just now', '2025-10-08 04:52:00', '2025-10-08 04:52:00'),
(10, 'luxury carehome', 'varrani', 100, 20, 70, 450, 0, 0.00, 0.00, 0.00, 'luxadmin', 'lux123', 'Home created - just now', '2025-10-08 05:11:36', '2025-10-08 05:11:36'),
(11, 'svd', '34', 23, 34, 23, 34, 0, 0.00, 0.00, 0.00, 'san', 'san123', 'Home created - just now', '2025-10-08 17:40:54', '2025-10-08 17:40:54');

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
  `phone` varchar(20) DEFAULT NULL,
  `nok_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `medical_conditions` text DEFAULT NULL,
  `medications` text DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `room_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `home_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `nhs_number`, `nok_name`, `phone`, `nok_number`, `address`, `medical_conditions`, `medications`, `admission_date`, `room_number`) VALUES
(1, 5, 'Vithusan', 'Nagarasha', '2000-09-24', 'male', '2055520032', 'vithu', '0767875639', '456123', 'Navatkadu varani', 'nothing', 'nothing', '2025-09-24', '5'),
(2, 5, 'mathu', 'san', '2025-09-09', 'male', '1234567891', 'his213', '0771234567', '123456', 'Navatkadu varani', 'no', 'no', '2025-09-08', '10'),
(4, 5, 'Vithusa', 'Nagarasha', '2025-09-03', 'female', '7894561230', 'klk', '0767875639', '456123', 'Navatkadu varani', 'm', 'm', '2025-09-30', '4'),
(5, 5, 'Vithusa', 'rasa', '2014-06-19', 'female', '2231456789', 'iunoj', '0767875639', '56545', 'Navatkadu varani', 'nothing', 'no', '2025-09-30', '20'),
(6, 6, 'H4', 'HAMSA', '2024-07-11', 'female', '7894561230', 'OKMHTRMHT', '0773327016', '6589', 'Navatkadu varani', '659KT5IJG', 'IOTJHYOIT5', '2025-09-30', '8'),
(7, 5, 'saki', 'sana', '2021-12-09', 'female', '7894561230', 'jni', '0767875639', 'kkm', 'jnk', '', 'ik', '2025-10-16', '45');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `home_id`, `resident_id`, `type`, `amount`, `payment_method`, `description`, `reference_no`, `proof_path`, `created_by`, `created_at`) VALUES
(1, 5, NULL, 'income', 1022200.00, 'cash', '78wui];sa', '20122', NULL, 'vithu', '2025-09-30 05:00:26'),
(2, 5, 1, 'expense', 45000.00, 'cash', '5761', '+54', NULL, 'vithu', '2025-09-30 05:02:50'),
(3, 5, NULL, 'drop', 50000.00, 'cash', '565+65', '455+1', NULL, 'vithu', '2025-09-30 05:03:16'),
(15, 5, NULL, 'income', 45000.00, 'cash', 'jk', '4522k', NULL, 'vithu', '2025-09-30 06:05:15'),
(16, 5, NULL, 'income', 45000.00, 'cash', 'jk', '4522k', NULL, 'vithu', '2025-09-30 06:05:50'),
(17, 5, NULL, 'drop', 45000.00, 'cash', 'omyo', '5456h', NULL, 'vithu', '2025-09-30 06:07:18'),
(18, 5, 7, 'income', 50000.00, 'cash', ';koi', '20nv', NULL, 'vithu', '2025-10-01 04:49:06'),
(19, 5, 7, 'expense', 1000.00, 'cash', ';.;', '262', NULL, 'vithu', '2025-10-01 04:49:47'),
(20, 5, 7, 'income', 4000.00, 'bank', 'liiu', '2', NULL, 'san', '2025-10-01 07:31:14'),
(21, 5, 7, 'income', 120.00, 'cash', 'sknj', '00m12', NULL, 'san', '2025-10-01 09:37:46'),
(22, 5, 7, 'income', 120.00, 'cash', 'sknj', '00m12', 'uploads\\transactions\\22\\proof.png', 'san', '2025-10-01 09:43:12'),
(23, 5, 7, 'expense', 22.00, 'cash', 'jnjsacsa', '20022,', 'uploads\\transactions\\23\\proof.png', 'san', '2025-10-01 09:43:48'),
(24, 5, 7, 'expense', 22.00, 'cash', 'jnjsacsa', '20022,', 'uploads\\transactions\\24\\proof.png', 'san', '2025-10-01 09:46:03'),
(25, 5, 7, 'expense', 22.00, 'cash', 'jnjsacsa', '20022,', 'uploads\\transactions\\25\\proof.png', 'san', '2025-10-01 09:46:06'),
(26, 5, 7, 'expense', 22.00, 'cash', 'jnjsacsa', '20022,', 'uploads\\transactions\\26\\proof.png', 'san', '2025-10-01 09:46:15'),
(27, 5, 7, 'expense', 22.00, 'cash', 'jnjsacsa', '20022,', 'uploads\\transactions\\27\\proof.png', 'san', '2025-10-01 09:50:06'),
(28, 5, 7, 'income', 1200.00, 'bank', '.ouh', '12', 'uploads\\transactions\\28\\proof.png', 'san', '2025-10-01 09:50:32'),
(29, 5, 4, 'income', 40000.00, 'bank', 'ljdj', 'sdk', 'uploads\\transactions\\29\\proof.png', 'vithu', '2025-10-01 10:01:03'),
(30, 5, 2, 'expense', 5.00, 'cash', '\'.loi', '54', 'uploads\\transactions\\30\\proof.png', 'vithu', '2025-10-01 10:25:34'),
(31, 5, 7, 'drop', 52.00, 'cash', '4855', '];', 'uploads\\transactions\\31\\proof.png', 'vithu', '2025-10-01 10:28:46'),
(32, 5, 7, 'expense', 1.00, 'cash', ';;', '\\]', 'uploads\\transactions\\32\\proof.png', 'vithu', '2025-10-01 10:30:48');

--
-- Triggers `transactions`
--
DELIMITER $$
CREATE TRIGGER `update_home_balance` AFTER INSERT ON `transactions` FOR EACH ROW BEGIN
    IF NEW.payment_method = 'cash' THEN
        IF NEW.type = 'income' THEN
            UPDATE homes 
            SET cash = cash + NEW.amount 
            WHERE id = NEW.home_id;
        ELSE
            UPDATE homes 
            SET cash = cash - NEW.amount 
            WHERE id = NEW.home_id;
        END IF;
    ELSEIF NEW.payment_method = 'bank' THEN
        IF NEW.type = 'income' THEN
            UPDATE homes 
            SET bank = bank + NEW.amount 
            WHERE id = NEW.home_id;
        ELSE
            UPDATE homes 
            SET bank = bank - NEW.amount 
            WHERE id = NEW.home_id;
        END IF;
    END IF;
END
$$
DELIMITER ;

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
-- Indexes for table `daily_summary`
--
ALTER TABLE `daily_summary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `home_id` (`home_id`,`summary_date`);

--
-- Indexes for table `homes`
--
ALTER TABLE `homes`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `resident_id` (`resident_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `daily_summary`
--
ALTER TABLE `daily_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homes`
--
ALTER TABLE `homes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `daily_summary`
--
ALTER TABLE `daily_summary`
  ADD CONSTRAINT `daily_summary_ibfk_1` FOREIGN KEY (`home_id`) REFERENCES `homes` (`id`) ON DELETE CASCADE;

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
