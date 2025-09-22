-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2025 at 04:52 PM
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
-- Database: `urbaneye2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `full_name`, `phone`) VALUES
(1, 'Erick Mutuma', '0725560622');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `company_name`, `contact_person`, `phone`, `location`) VALUES
(4, 'Phantom Enterprises', 'Preston Waswa', '0784634526', 'Westlands, Nairobi'),
(11, 'St. Francis Xavier Catholic', 'Silvia Mwende', '0738364573', 'Naivasha'),
(12, 'Slash Beauty & SPA', 'Ashley Wanjiru', '0738266477', 'Nairobi, cbd');

-- --------------------------------------------------------

--
-- Table structure for table `guards`
--

CREATE TABLE `guards` (
  `guard_id` int(11) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `national_id` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guards`
--

INSERT INTO `guards` (`guard_id`, `first_name`, `last_name`, `phone`, `national_id`, `address`) VALUES
(2, 'Maxwell', 'Kim', '0763527472', '27364783', 'Nairobi'),
(3, 'Evans', 'Otieno', '0789364528', '26789365', 'Nakuru'),
(5, 'Francis', 'Kiptoo', '07836474644', '35657833', 'Nakuru'),
(13, 'Eva', 'Roller', '0728364728', '38475823', 'Nairobi'),
(15, 'Tonui', 'kim', '07983736377', '36467477', 'Nairobi');

-- --------------------------------------------------------

--
-- Table structure for table `incidents`
--

CREATE TABLE `incidents` (
  `incident_id` int(11) NOT NULL,
  `guard_id` int(11) NOT NULL,
  `site_id` int(11) DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `incident_time` datetime NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incidents`
--

INSERT INTO `incidents` (`incident_id`, `guard_id`, `site_id`, `title`, `description`, `location`, `incident_time`, `submitted_at`) VALUES
(1, 2, NULL, 'Broken door.', 'The door lock appeared tampered with.', 'Westlands, Nairobi', '2025-08-15 05:40:58', '2025-08-15 03:40:58'),
(2, 3, NULL, 'Wild animals', 'Baboons are in the compound. Beware!', 'southern side, small gate', '2025-08-15 05:44:36', '2025-08-15 03:44:36'),
(3, 5, NULL, 'Fire in the kitchen.', 'caused by a gas leak.', 'kitchen', '2025-08-15 10:41:43', '2025-08-15 08:41:43'),
(4, 13, NULL, 'Unknown intruder', 'Intruder has suspicious movements around the entrance.', 'Railways', '2025-08-21 14:49:28', '2025-08-21 12:49:28'),
(5, 15, NULL, 'fire in  the kitchen', 'gas leak', 'westside kitchen', '2025-08-29 10:45:15', '2025-08-29 08:45:15');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `login_time` datetime DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`log_id`, `user_id`, `login_time`, `ip_address`) VALUES
(3, 1, '2025-08-21 12:30:27', '::1'),
(4, 2, '2025-08-21 12:31:12', '::1'),
(5, 3, '2025-08-21 12:31:56', '::1'),
(6, 1, '2025-08-21 12:32:12', '::1'),
(7, 2, '2025-08-21 12:43:20', '::1'),
(8, 1, '2025-08-21 12:43:59', '::1'),
(10, 2, '2025-08-21 13:51:38', '::1'),
(11, 1, '2025-08-21 13:53:04', '::1'),
(12, 2, '2025-08-21 13:59:23', '::1'),
(13, 1, '2025-08-21 14:06:05', '::1'),
(15, 11, '2025-08-21 14:50:32', '::1'),
(16, 1, '2025-08-21 14:54:12', '::1'),
(17, 12, '2025-08-21 15:06:02', '::1'),
(18, 12, '2025-08-21 15:12:57', '::1'),
(19, 1, '2025-08-21 15:14:18', '::1'),
(20, 4, '2025-08-21 15:34:12', '::1'),
(21, 1, '2025-08-21 15:37:15', '::1'),
(22, 13, '2025-08-21 15:47:42', '::1'),
(23, 12, '2025-08-21 15:49:54', '::1'),
(24, 12, '2025-08-21 20:15:41', '::1'),
(25, 4, '2025-08-21 20:27:32', '::1'),
(26, 1, '2025-08-22 01:22:47', '::1'),
(27, 13, '2025-08-22 01:38:50', '::1'),
(28, 1, '2025-08-22 01:39:30', '::1'),
(29, 12, '2025-08-22 01:57:43', '::1'),
(30, 1, '2025-08-22 02:03:23', '::1'),
(31, 12, '2025-08-22 06:01:34', '::1'),
(32, 1, '2025-08-24 13:54:18', '::1'),
(33, 2, '2025-08-24 14:22:42', '::1'),
(34, 12, '2025-08-24 14:24:26', '::1'),
(35, 4, '2025-08-24 14:25:05', '::1'),
(36, 1, '2025-08-24 14:29:38', '::1'),
(37, 2, '2025-08-24 14:34:06', '::1'),
(38, 1, '2025-08-24 15:16:03', '::1'),
(39, 2, '2025-08-24 15:19:44', '::1'),
(40, 1, '2025-08-24 15:30:25', '::1'),
(41, 12, '2025-08-24 15:36:37', '::1'),
(42, 1, '2025-08-24 15:38:31', '::1'),
(43, 2, '2025-08-24 15:45:54', '::1'),
(44, 1, '2025-08-26 11:46:13', '::1'),
(45, 1, '2025-08-28 21:43:19', '::1'),
(46, 1, '2025-08-29 11:06:30', '::1'),
(47, 12, '2025-08-29 11:06:53', '::1'),
(48, 2, '2025-08-29 11:07:37', '::1'),
(49, 1, '2025-08-29 11:41:43', '::1'),
(50, 15, '2025-08-29 11:44:20', '::1'),
(51, 1, '2025-08-29 11:45:58', '::1'),
(52, 15, '2025-08-29 11:48:18', '::1'),
(53, 1, '2025-08-29 11:51:38', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `guard_id` int(11) DEFAULT NULL,
  `site_id` int(11) DEFAULT NULL,
  `week_day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') DEFAULT NULL,
  `shift_start` time DEFAULT NULL,
  `shift_end` time DEFAULT NULL,
  `post` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `guard_id`, `site_id`, `week_day`, `shift_start`, `shift_end`, `post`) VALUES
(3, 2, NULL, 'Wednesday', '06:00:00', '18:00:00', 'Main gate'),
(4, 3, NULL, 'Monday', '06:00:00', '18:00:00', 'Door entrance'),
(5, 5, NULL, 'Monday', '06:00:00', '18:00:00', 'Kitchen Area'),
(6, 5, NULL, 'Thursday', '06:00:00', '18:00:00', 'Slash railways'),
(7, 13, NULL, 'Friday', '06:00:00', '18:00:00', 'Main gate'),
(8, 2, NULL, 'Monday', '06:00:00', '18:00:00', 'Main gate'),
(9, 2, NULL, 'Tuesday', '06:00:00', '18:00:00', 'Gate B area'),
(10, 2, NULL, 'Thursday', '06:00:00', '18:00:00', 'Door entrance'),
(11, 2, NULL, 'Friday', '06:00:00', '18:00:00', 'Main gate'),
(12, 2, NULL, 'Saturday', '06:00:00', '18:00:00', 'Gate B area'),
(13, 2, NULL, 'Sunday', '18:00:00', '05:59:00', 'Off Day'),
(14, 15, NULL, 'Monday', '06:00:00', '18:00:00', 'Kitchen Area'),
(15, 15, NULL, 'Tuesday', '06:00:00', '18:00:00', 'Door entrance');

-- --------------------------------------------------------

--
-- Table structure for table `sites`
--

CREATE TABLE `sites` (
  `site_id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `site_name` varchar(100) DEFAULT NULL,
  `site_location` text DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sites`
--

INSERT INTO `sites` (`site_id`, `client_id`, `site_name`, `site_location`, `contact_number`) VALUES
(1, 4, 'Phantom HQ', 'Westlands', '0736473374'),
(2, 4, 'Remote offices', 'Langata', '0738384467'),
(3, 12, 'Slash Beauty', 'Railways', '0736472894'),
(4, 11, 'St.Francis Xavier', 'Naivasha', '0738464437');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guard','client') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Erick Mutuma', 'ErickM', 'effacerick@gmail.com', '$2y$10$vNySKQXaM4LnWJnnomx2se0hP5nwVBCxL6T.HL8HNlZQIZoREnagu', 'admin', '2025-08-15 03:25:15'),
(2, 'Maxwell Kim', 'maxk', 'maxk@gmail.com', '$2y$10$GiXoeQojdk/zIxs/bbSWbeMPtzY6ti9z7jWQG6mSEGKK3fCLCyuoG', 'guard', '2025-08-15 03:30:41'),
(3, 'Evans Otieno', 'evanso', 'evanso@gmail.com', '$2y$10$WzT7SRtlHkF2d4Arg91gu.ZUA/.P3gfqClPQBuGui/frdVEM3Yyyi', 'guard', '2025-08-15 03:32:04'),
(4, 'Charity Korir', 'charitykorir', 'korircharity@gmail.com', '$2y$10$9aIk5nOZXh4EUtE0p1CHe.77MEobAbjIOsUiOsPPAaGV5Z/yvBESu', 'client', '2025-08-15 03:36:48'),
(5, 'Francis Kiptoo', 'francisk', 'francis@gmail.com', '$2y$10$J/aliVwhOQPY0SIq7HObduxDFJy53XzHLuDNlLaEK6EmHZeAGuTWO', 'guard', '2025-08-15 08:33:59'),
(11, 'Joseph Kamau', 'josephkamau', 'kamau@gmail.com', '$2y$10$T/QsRCXoT4sYZuLQyGHBt.Tu/O8SSKsGn8vqWAfq9dC6KDs0aBl8e', 'client', '2025-08-21 11:49:55'),
(12, 'Ashley Wanjiru', 'ashleywanjiru', 'wanjiruash@gmail.com', '$2y$10$QW/89VyWUPh0c6d1gRJXpOMAPLpSYyylFLB3WEHHBgsq7AAcCBwMS', 'client', '2025-08-21 12:00:10'),
(13, 'Eva Roller', 'evar', 'rollereva@gmail.com', '$2y$10$aDVwROwgROljkKPzByvrVOtk6apIEh426L00xzw92x6t4nU3iDwLm', 'guard', '2025-08-21 12:24:25'),
(15, 'Tonui kim', 'tonui', 'tonui@gmail.com', '$2y$10$2f0vE8RmLahIf7As0B2PWOjmVUZEw9xOPzqSV23cXxSiwzw0rDTke', 'guard', '2025-08-29 08:43:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `guards`
--
ALTER TABLE `guards`
  ADD PRIMARY KEY (`guard_id`);

--
-- Indexes for table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`incident_id`),
  ADD KEY `site_id` (`site_id`),
  ADD KEY `idx_incidents_guard` (`guard_id`),
  ADD KEY `idx_incidents_time` (`incident_time`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `site_id` (`site_id`),
  ADD KEY `idx_schedules_guard` (`guard_id`),
  ADD KEY `idx_schedules_day` (`week_day`);

--
-- Indexes for table `sites`
--
ALTER TABLE `sites`
  ADD PRIMARY KEY (`site_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_username` (`username`),
  ADD KEY `idx_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `incident_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sites`
--
ALTER TABLE `sites`
  MODIFY `site_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `guards`
--
ALTER TABLE `guards`
  ADD CONSTRAINT `guards_ibfk_1` FOREIGN KEY (`guard_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `incidents`
--
ALTER TABLE `incidents`
  ADD CONSTRAINT `incidents_ibfk_1` FOREIGN KEY (`guard_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `incidents_ibfk_2` FOREIGN KEY (`site_id`) REFERENCES `sites` (`site_id`) ON DELETE SET NULL;

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`guard_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`site_id`) REFERENCES `sites` (`site_id`) ON DELETE SET NULL;

--
-- Constraints for table `sites`
--
ALTER TABLE `sites`
  ADD CONSTRAINT `sites_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
