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
-- Database: `carehomesurvey_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(6, '2024_08_23_085420_create_responses_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `responses`
--

CREATE TABLE `responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tel` bigint(20) NOT NULL,
  `job_role` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `type` varchar(15) NOT NULL,
  `Q1` varchar(255) NOT NULL,
  `Q2` varchar(255) NOT NULL,
  `Q3` varchar(255) NOT NULL,
  `Q4` varchar(255) NOT NULL,
  `Q5` varchar(255) NOT NULL,
  `Q6` varchar(255) NOT NULL,
  `Q7` varchar(255) NOT NULL,
  `Q8` varchar(255) NOT NULL,
  `Q9` varchar(255) NOT NULL,
  `Q10` varchar(255) NOT NULL,
  `Q11` varchar(255) NOT NULL,
  `Q12` varchar(255) NOT NULL,
  `Q13` varchar(255) NOT NULL,
  `Q14` varchar(255) NOT NULL,
  `Q15` varchar(255) NOT NULL,
  `Q16` varchar(255) NOT NULL,
  `Q17` varchar(255) NOT NULL,
  `Q18` varchar(255) NOT NULL,
  `Q19` varchar(255) NOT NULL,
  `Q20` varchar(255) NOT NULL,
  `Q21` varchar(255) NOT NULL,
  `Q22` varchar(255) NOT NULL,
  `Q23` varchar(255) NOT NULL,
  `Q24` varchar(255) NOT NULL,
  `Q25` varchar(255) NOT NULL,
  `Q26` varchar(255) NOT NULL,
  `Q27` varchar(255) NOT NULL,
  `Q28` varchar(255) NOT NULL,
  `Q29` varchar(255) NOT NULL,
  `Q30` varchar(255) NOT NULL,
  `Q31` varchar(255) NOT NULL,
  `Q32` varchar(255) NOT NULL,
  `Q33` varchar(255) NOT NULL,
  `Q34` varchar(255) NOT NULL,
  `Q35` varchar(255) NOT NULL,
  `q36` varchar(255) DEFAULT NULL,
  `q37` varchar(255) DEFAULT NULL,
  `q38` varchar(255) DEFAULT NULL,
  `q39` varchar(255) DEFAULT NULL,
  `q40` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `responses`
--

INSERT INTO `responses` (`id`, `full_name`, `email`, `tel`, `job_role`, `department`, `type`, `Q1`, `Q2`, `Q3`, `Q4`, `Q5`, `Q6`, `Q7`, `Q8`, `Q9`, `Q10`, `Q11`, `Q12`, `Q13`, `Q14`, `Q15`, `Q16`, `Q17`, `Q18`, `Q19`, `Q20`, `Q21`, `Q22`, `Q23`, `Q24`, `Q25`, `Q26`, `Q27`, `Q28`, `Q29`, `Q30`, `Q31`, `Q32`, `Q33`, `Q34`, `Q35`, `q36`, `q37`, `q38`, `q39`, `q40`, `created_at`, `updated_at`) VALUES
(34, 'Pakirangan Panchadcharam', 'pakirangan@yahoo.com', 7832677225, NULL, NULL, 'relative', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2024-09-20', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Yes good', 'Test', 'Test', 'Test', 'Test', 'Agree', 'Agree', 'Agree', 'Agree', 'Test', 'Test', 'Test', 'Teat', 'Agree', 'Agree', 'Agree', NULL, NULL, '2024-09-21 02:10:50', '2024-09-21 02:10:50'),
(37, 'Anne Rhodes', 'X8car@aol.com', 7950263417, 'Compliance Manager', 'Management', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2024-09-30', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Agree', '..', '..', '..', '..', '..', 'Regularly', 'Excellent', 'Definitely', 'Very Much', '...', '...', '..', '...', 'Regularly', 'Regularly', 'Regularly', '...', '..', '2024-09-30 14:35:10', '2024-09-30 14:35:10'),
(38, 'Rangan', 'pakirangan@yahoo.com', 7832677225, 'CA', 'Admin', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-08-27', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Good', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'Good', 'Good', 'Good', 'All good', 'Regularly', 'Regularly', 'Regularly', 'Good', 'Good', '2025-08-26 16:20:27', '2025-08-26 16:20:27'),
(40, 'Stalin Joel', 'joelforweb1@gmail.com', 756845678, 'tester', 'web builders', 'staff', 'Bridge House Residential Care Home | Topping Fold Road, Bury, Lancashire BL9 7NQ', '2025-08-29', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'yuguygs', 'hdgsiyug', 'siugusgijh', 'isudhihois', 'uigiudsgi', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'fjhgjyhgfsi', 'shshsh', 'sdsnasf', 'fbndffdn', 'Regularly', 'Regularly', 'Regularly', 'fdndfndf', 'cvncncng', '2025-08-27 07:40:42', '2025-08-27 07:40:42'),
(44, 'Ran', 'Cha', 7832677225, 'Carer', 'Care', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-08-27', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Good', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Regularly', 'Regularly', 'Good', 'Good', '2025-08-27 12:07:32', '2025-08-27 12:07:32'),
(45, 'Charlene', 'Northy', 7852699775, 'CA', 'Carer', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-08-27', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'All Good', 'All good', 'All good', 'All good', 'All good', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'All good', 'All good', 'All good', 'All good', 'Regularly', 'Regularly', 'Regularly', 'All good', 'All good', '2025-08-27 18:36:59', '2025-08-27 18:36:59'),
(46, 'Ithi Ran', 'Iithii@hitmail.co.uk', 7832677226, 'Ca', 'Ca', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-08-27', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Unsure', 'Unsure', 'Disagree', 'Disagree', 'Disagree', 'Strongly Disagree', 'Ok', 'Ok', 'Ok', 'Ok', 'Ok', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'Ok', 'Ok', 'Ok', 'Ok', 'Regularly', 'Regularly', 'Regularly', 'Ok', 'Ok', '2025-08-27 19:52:51', '2025-08-27 19:52:51'),
(48, 'Naleen Samarasinghe', 'naleen7478@gmail.com', 7300418614, 'HCA', 'Care Home', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-08-27', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Agree', 'Agree', 'Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Good', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Good', 'Definitely', 'Somewhat', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Regularly', 'Occasionally', 'Good', 'Good', '2025-08-27 20:47:30', '2025-08-27 20:47:30'),
(49, 'reg ron', 'pakira@gmail.com', 7834211225, 'ca', 'ca', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-08-29', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'ggyftx gdggfdfdffdffdfv  ff', 'fddsfssdsdfgh ljfdf', 'fdrdgsfdxhfc', 'fhdaszs fdsfsstse', 'fsdsfhsgdsgfhvbf', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'ddhdhfgcv', 'gdxfhxdfdhfy', 'dhgdgdhfdygf', 'fdytdfdg', 'Regularly', 'Regularly', 'Regularly', 'fdsfdghghjkj', 'dfdfdfcfcvcvcv', '2025-08-29 13:55:38', '2025-08-29 13:55:38'),
(51, 'David', 'davidmd.@gmail.com', 78866655458, 'Carer', 'Orchid Woodlands', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-08-29', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Good', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Regularly', 'Regularly', 'Team work', 'No', '2025-08-29 16:35:41', '2025-08-29 16:35:41'),
(52, 'Barbara knowls', 'Barnanesy@gmail.com', 7834677226, 'SCA', 'Medication', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-09-28', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Good', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Regularly', 'Regularly', 'Good', 'Good', '2025-09-28 20:18:08', '2025-09-28 20:18:08'),
(54, 'Samatha', 'Samjames@gmail.com', 7832677221, 'Care Assistant', 'Care', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-09-28', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Really good.', 'Good', 'Good.', 'Good.', 'Good.', 'Regularly', 'Excellent', 'Definitely', 'Somewhat', 'Good', 'Good.', 'Good', 'Manager monitoring', 'Regularly', 'Regularly', 'Regularly', 'Quality', 'No', '2025-09-28 22:08:16', '2025-09-28 22:08:16'),
(55, 'Karen desousa', 'Yueheusk@gmail.com', 7684377221, 'Careassitant', 'Care', 'staff', 'Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH', '2025-09-28', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Strongly Agree', 'Good', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Excellent', 'Definitely', 'Very Much', 'Good', 'Good', 'Good', 'Good', 'Regularly', 'Regularly', 'Regularly', 'Good', 'Good', '2025-09-28 22:24:37', '2025-09-28 22:24:37');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0cfPbus6pUlyMLV7ls1kKFgiYsN4khv5v0QVjBOs', NULL, '36.112.209.154', 'Mozilla/5.0 Firefox/35.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibHFjWXV0NkQxNjNtejBRMEhvV0tGSGZlc2lid2tubmk1OHVaNEJmOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766723289),
('1q9jjk37Uj6GbNUp2CMho8JJkOaNj4MDpTo55IwB', NULL, '18.144.147.56', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNk5GSXZuY3RJdllsclo0ZEx1RUl0R3hxbVRDaUw4QW1UaUVBTjJxciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766815521),
('4hHalVwnMWldppmCxhlI1Vn4nAYEFBzsC4aH1bCU', NULL, '104.164.173.231', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicUZ0RWRRQ2pkUVRCenlUZ1cyMmpCbmdiRGpNUGRTeXBXaEpuUTVSZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766728930),
('4WJWytvIR7hoys9DE22mhZoHhaY1JPT7LywRW9HJ', NULL, '35.189.196.137', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU1FETmd3c0RMeDM1YUZVbldCRGU4UG1QbjJMdzUzQ3dGRXVVMjE4diI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766764932),
('529BB67kkZ0gPtAnZpmnw2xwzWFPbrODqOYdh48f', NULL, '142.4.217.39', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/105.0.5195.126 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRGNqT0hHVlBaa3JQRWNMNjVVZ2tPd2Vqd0dTRzJDenNHbXBzdkZ1SSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vd3d3LmNhcmVob21lc3VydmV5LmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766808606),
('5M1RWZm7Dw6qKL9A5aW1ajFrnpkRPTbSmiz6zim2', NULL, '178.128.46.39', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMElDODR5NUpXUHRjbG5GQkpWYWRUdGVic1FEcDZobERUcW9yRUd6RiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vbWFpbC5jYXJlaG9tZXN1cnZleS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1766734918),
('854bNjX9uOgffVBiQjMd7bYLs74ALRSrmcTnh3aj', NULL, '51.222.168.241', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1RzcGU0ZXJobkxGdkdIZTM2MGpCZGtPbkFodndzbFJacWxGSHNPRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tL2F1dGgtc3VydmV5L3VzZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1766757501),
('asVZMn6JAKoFKhdLwhC60Xs5dwEqbrqXBY0L21fu', NULL, '92.253.193.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSkFrSFNYYkZoRFE2akhMVkJEYVNURWMxd0tQTll5eTBKdHNpTTNOZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766902299),
('avxA1mVJgRUEbTeyioixF6aLssP25NPif7wk62Tu', NULL, '3.255.116.235', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNU1xOHNhczdLUW5vU1J1UkMzVklFUzUwSEhNMzJVOE1EZFZXOTZTVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766783064),
('Beg1lbAYOjpKpQQEECbs3DYjjnRB84dvrLEJrRgD', NULL, '180.153.236.208', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0; 360Spider', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVUtHVzhlOVBTWDZJMFZvcjMyMk5neDgxdmVoeHp4UEc1RGdmeEhEMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vd3d3LmNhcmVob21lc3VydmV5LmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766914020),
('C15bWYASwjEymZJC31vE3zR1Pel72fKTsETJrnMC', NULL, '161.118.197.8', 'Go-http-client/2.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicFQ5UXdnbzM0ZkdwbTZKWW9pTnRCbXg0ZGFTYWdMWG9xQTVLUGtrTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766803592),
('EsJZjkV9C3XUGyRKFsi4fitDAE9wiN952PC2m30q', NULL, '154.28.229.210', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVjhQSDhBNmNxNTA3WFVGZTRzRHFNcFk1TWE1a3hiZ090QXNMU2k4UCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766728930),
('eUlHCQDpBPD7vxqk7q4LG49qMkZVJQj4W9TgJpT8', NULL, '51.68.111.238', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.4; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSlJwUlR0VnppTmtFaEV1NUQ1cWZGbHU4UG1ZaERaRXJkbW1SRTU1bSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766734593),
('gjK25tDdT3hOEekD7ki5E3N0yzNcyb7rOhk7TVdJ', NULL, '180.153.236.142', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0; 360Spider', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicnBtY05aVm9WSEZZd0ltMEpudUFVVlMwVlMxU1RTcWlTQWcwRW50TCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vd3d3LmNhcmVob21lc3VydmV5LmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766914011),
('GU63WTNrWA9z4L1PNYARplFzuVkAtNtN7kKuzN7y', NULL, '46.101.246.163', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmlneDRLSG0yQUQ1SThpcDJacnZhbHZrV0RJdnJnOERHUGpDNEV2ZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766795805),
('Hw3KK0468wnLJA58Lx6Xb5sPQ95oVBudUTAgMlUy', NULL, '103.4.250.122', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZHVNcDdscnZmRWJlNjJmbkVqUVVsYXdEa0lxdGVaNG5HdUU1SEt1SyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766931015),
('JxjKUDyWSMFCEqBTv7NieNqFCcFpMXZx80i4OYhP', NULL, '217.31.60.27', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWVYwbklOVmFQTnZTb1JnTkZFSlBocmRTaFRMbGJjSE9VTEdRblRORCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766847054),
('KhjKUKOQkAfWLunOdQPFlIMJXM8gYFw1fGMXyMRx', NULL, '51.68.111.208', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.4; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ1E3b2J1UWs5aXdkekZ0NDhxQ2RFSk1laDBTTk1veUlpSVN4ZFpTayI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766792416),
('LsckuHoKDaOwj9imsZhB1o8YAxRlJw9sxb6Wk9DL', NULL, '107.172.195.173', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieElaTDBhTTBBTVVaVVUwTWZBTFd3QWRqbVhyVmtjT0R4Q2Q4QWFHQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766756964),
('mOYGuLN1snkmQB3NlDgiOJVLDbry7ZCqNwBCmSyQ', NULL, '103.196.9.145', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1FtRlpGbVhHQnZiNnY2RlpOWTZ5OFJyWFpWeFZ0bzVYUEt4eUFrVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766931012),
('NE6XP9lMuxzf3sb1HkDY6i7UQLGSGCqy3czOxlAe', NULL, '192.71.142.146', 'Mozilla/5.0 (Linux; Android 14; SM-S901B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.6099.280 Mobile Safari/537.36 OPR/80.4.4244.7786', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN21HckdEenZaOWFCdUpuT3BUUEpEbXB6UXhiQlp3ZDhrdURObEZtVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tL2F1dGgtc3VydmV5L3VzZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1766790012),
('NRvShp1hSKHa8dMihDh2CaAmPyFRb2vB21S7CTNs', NULL, '103.4.251.246', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZFhaMXpCaUlUTkNDUU5TY0w5NnVXZWFGSGhQdU5PbTY5UkZncVlyZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766927428),
('ntuGIRqJvbGWZfYlib9IKpE5Q1isSyxv0iUdVf38', NULL, '51.68.236.71', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.4; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSXkxcmtsTlR6dGVwRkZjSHIwUzFXV3pyVWkzc05CQXFQQnZ3RmhsUyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766794294),
('O8QP1TUKgCh14jHfwGvrpfbiu1Jl5R8BMr10rTYv', NULL, '92.253.193.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia0dzdkhsbVJ6UnE2dWFSbzA0cks4YlQ4cnptNzlaekhHVU01b0NGVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766902300),
('or0grIDmO5TOYPzn6aWBd2xJM955OkrabbN70kFR', NULL, '192.71.12.10', 'Mozilla/5.0 (Linux; Android 14; SM-S901B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.6099.280 Mobile Safari/537.36 OPR/80.4.4244.7786', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEhPN3Y0RjhkNFlsV0lHeHNEdHNtdGxUNDA3R2kyNDlQclR6NkpJUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766790011),
('PatRfC0BOdVpP4jKM7mrsE4hDUO0lL253q5XE34C', NULL, '148.251.108.27', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidk9GOUJPdndQYWZtdWdmUGlVUnAyYUZ4Q1Q0cXR1RDNSZHc1eWNnSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tL2F1dGgtc3VydmV5L3N0YWZmIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766811810),
('qTuolvtuaZupgtLGuvfUChbtWc0q23YMigCpCXcY', NULL, '51.68.111.199', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.4; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOVNDZXdibnc2WmE3TXFQMWY5cnpCN0lGZzRlUWRVMnRkZXRxRmRUUSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766792956),
('rpTyw71uUIqpdMQ4GZPOoThKsifvjapMDl4WzPFB', NULL, '62.109.145.15', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTW9udzFVNEVGOGVLZmpFWXI2TUhqMUFtV3Fqckh2cXVhQ1FpWTl3TyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766876222),
('saveu6L2SrzqipIyj03hyorXumTPikPMp4qsJbQK', NULL, '154.28.229.209', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ1psRTVPMzNzS3RDWTlBUGF0ZDZlTG1kd2tQTTZNMG53VlNkNkxONiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766927438),
('sl1IreEiCP8XiPVlPQ3m72EdZDCdZQlC7qKHz8e6', NULL, '154.28.229.210', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGxRbEFjcXNHVlBZdUUyTjNrYW5JaHRJR1VQMWRMNEtqRXYxQ2N4cCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766728939),
('suuM9gkutpkyaamOZCndzwehuIOKj1OFn3wIPNxk', NULL, '120.227.117.219', 'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT1pPdkphNmt4eER6TUV2QU4xUU5YS3FES2dFVVRNbU4xSlNLdktPeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vd3d3LmNhcmVob21lc3VydmV5LmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766784030),
('TAsGdDvv9qLLvMH2YrNRlOcw45TOzDX3MOYeuMSV', NULL, '34.123.152.26', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzRBSHY1S3JDbkljMFhDUlRGamE3aFZEM3hzNHFnZ21ob0F6MFRRMCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766916317),
('tEfeiKadrASbQOIiroV48Yvr6sKBIIJhvhw6kRJs', NULL, '34.171.254.127', 'Mozilla/5.0 (Windows NT 6.2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/28.0.1467.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV211RGlxclFyd00wZllhNnF1VnNISzVSNjc4T1d1ZDgwMWFHQno3bCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766832261),
('TVK3mtQ1gakngd6gn2bQ7Asy5NP8TsMDO0f57xOc', NULL, '194.103.212.184', 'Mozilla/5.0 (Linux; Android 14; SM-S901B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.6099.280 Mobile Safari/537.36 OPR/80.4.4244.7786', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRlJueFByaDlPRGFOQ1NZN2RERkRvOHB1NUd1YkhNOEJNdW9EeDkwbiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tL2F1dGgtc3VydmV5L3JlbGF0aXZlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766790011),
('UFWwNttu89k06GinavAuu3vIMXHgSqMp2AfZl8dO', NULL, '104.252.191.44', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieWRDNVhJeUlnZnNVSTVIMWhJZnZISXBWb1hFT1RCTHpJOGFERTRKZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766756964),
('UlfCjxWbZT6GuvLq43zj7VPkxUKMMIEqBdy0OWiK', NULL, '192.71.142.232', 'Mozilla/5.0 (Linux; Android 14; SM-S901B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.6099.280 Mobile Safari/537.36 OPR/80.4.4244.7786', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQVJPT2FnQUtBR0RORUZ3WXNhbG9iUTJ5RGJ0ak16NTNoU3cxQWFtNCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tL2F1dGgtc3VydmV5L3N0YWZmIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766790012),
('UQEqBBUUht7ptdFXgE1aw85R6kn06zsd8A6M1s2E', NULL, '154.28.229.209', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZkRIM0NxMmtZeThsWTIyNzlsNDNIQkxJQ1FnYUVjZnJvNnQyVGpjaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766927430),
('v9rhhL3gNSFXotStpQUiEb2ajeRilIIMcbxOnngS', NULL, '103.4.250.122', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidk1zSkw0Vk9obVExYmFvWU9vV0VmaFN3cFROOVRNVEJMMEV5dEpNdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766931012),
('vdhr4edqdGKjL9XL3MNfjaUnbbU0fH86jv2kCeBB', NULL, '31.97.153.61', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.6478.182 Safari/537.36 Edg/126.0.2592.56', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOTBYWEc3dzlMNm9yYkIxbW11blVoYll1MFEyb0ZQY1VDU0cyb3FzRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766933139),
('w3q4WX7QQ6MVyh0ChkiVXyGWJ8RyHLigpjRFhEkI', NULL, '148.113.128.161', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWhqNE4wRk1EWnlJandVMlF5QXljOVZKWmM3U1YyUlhwNmR5S05nWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766786319),
('WSHKVaDpEqRIr1VbPoNoqqwI28EsumnNoMdU2h2l', NULL, '31.97.153.61', 'Mozilla/5.0 (Windows NT 11.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 GLS/100.10.9939.127', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT1puVG1pUmJPQXpWbEtRNElXNFpzV3c4dUN6d0hEdVVaR3FqQ291dyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766933139),
('XEIOsQBiQKmLTmWrPuFOkDVc2aXMddOzXTNOZHaW', NULL, '34.145.9.9', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUm1qVmpCM2d3NzJGMmVnRHFPVURXUkduSkVORUlCNDljU3EzNEdtRSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766744858),
('Y77itUXL6kFuiK8ZjmlK5DOaQsIG4yAEyuFV0NqN', NULL, '104.252.191.44', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRkQ5RExDb1ZmdDZ3YnJTVXZTM0x5VzR5alZZb1BqTW9KenNUQzFhNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766756972),
('yE0eXSZR968wlKwH5IcVip4rYqpJchEA9QEdPQpM', NULL, '128.192.12.107', 'Mozilla/5.0 (compatible; UGAResearchAgent/1.0; Please visit: NISLabUGA.github.io)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibDBiRXlMVzB6N0RlQmVNS0NhWUY5MnIxaGNMY3BrRTRCSGpySlJhTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766927955),
('ZcZcCekCJqSTrBvhfr78wWxlhfZAGU6MLzW8dZE5', NULL, '51.161.65.86', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV1pkd0RCdjdHeFVPWENQQnFyNE9NcEZlR1B0ajhnTDF0QnY1NEE3diI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vY2FyZWhvbWVzdXJ2ZXkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766897971);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `settings` varchar(20) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `settings`, `value`, `created_at`, `updated_at`) VALUES
(1, 'recive_email', 'Finance@woodlandscare.co.uk', '2024-09-21 05:51:05', '2024-09-21 09:51:05'),
(2, 'contact_url', 'https://www.lotuscare.uk/lotus-care-developments/', '2024-09-23 06:34:58', '2024-09-23 10:34:58');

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

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Finance@woodlandscare.co.uk', '2024-08-23 23:36:46', '$2y$12$mkeJFYaODdwX8Hjc2Ic3wu4KSdIm1mdf9fkg/zl4JENbjoXcuOjvy', 'LVlDeawnXhXcaljcmq5dQJtB6W98Vidsfs5It3ekpQMX7fIRJzyWwXMJVs9j', '2024-08-23 23:36:47', '2024-08-23 23:36:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `responses`
--
ALTER TABLE `responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `responses`
--
ALTER TABLE `responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
