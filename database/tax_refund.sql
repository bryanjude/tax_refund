-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 03:32 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tax_refund`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `refund_id` int(11) NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `refund_id`, `old_status`, `new_status`, `message`, `created_at`) VALUES
(3, 7, 11, NULL, 'Changed status to completed', 'cool', '2025-08-20 21:36:10'),
(4, 7, 11, NULL, 'Changed status to rejected', 'nice sir', '2025-08-20 21:37:33'),
(5, 7, 11, 'rejected', 'Changed status to processing', '', '2025-08-21 07:14:05'),
(17, 8, 7, 'rejected', 'Changed status to rejected', '', '2025-08-21 10:26:35'),
(18, 8, 10, 'processing', 'Changed #10 status to processing', 'Your Refund #10: we have verified your refund details and is now processing', '2025-08-21 10:47:20');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `created_at`) VALUES
(4, 'ghghh@gmail.com', 'a0acbda284ebeac5fb96119ae2259c5d0277fb78826fa643939e8692b9f03518', '2025-08-16 01:15:41', '2025-08-15 22:15:41');

-- --------------------------------------------------------

--
-- Table structure for table `refunds`
--

CREATE TABLE `refunds` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `ssn_tax` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `filing_status` enum('single','married_joint','married_separate','head_household') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `w2_income` decimal(12,2) DEFAULT 0.00,
  `income_1099` decimal(12,2) DEFAULT 0.00,
  `interest_income` decimal(12,2) DEFAULT 0.00,
  `dividend_income` decimal(12,2) DEFAULT 0.00,
  `rental_income` decimal(12,2) DEFAULT 0.00,
  `unemployment_compensation` decimal(12,2) DEFAULT 0.00,
  `other_income` decimal(12,2) DEFAULT 0.00,
  `deduction_type` enum('standard','itemized') DEFAULT 'standard',
  `mortgage_interest` decimal(12,2) DEFAULT 0.00,
  `charitable_donations` decimal(12,2) DEFAULT 0.00,
  `child_tax_credit` int(11) DEFAULT 0,
  `child_education_credit` enum('none','american_opportunity','lifetime_learning') DEFAULT 'none',
  `earned_income_credit` tinyint(1) DEFAULT 0,
  `savers_credit` decimal(12,2) DEFAULT 0.00,
  `energy_credit` decimal(12,2) DEFAULT 0.00,
  `bank_name` varchar(255) DEFAULT NULL,
  `routing_number` varchar(20) DEFAULT NULL,
  `account_number` varchar(30) DEFAULT NULL,
  `account_type` enum('checking','savings') DEFAULT NULL,
  `certification` tinyint(1) DEFAULT 0,
  `total_income` decimal(12,2) GENERATED ALWAYS AS (`w2_income` + `income_1099` + `interest_income` + `dividend_income` + `rental_income` + `unemployment_compensation` + `other_income`) STORED,
  `user_id` int(11) NOT NULL,
  `year` int(11) DEFAULT NULL,
  `status` enum('pending','processing','completed','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `refunds`
--

INSERT INTO `refunds` (`id`, `full_name`, `email`, `ssn_tax`, `phone`, `date_of_birth`, `filing_status`, `address`, `w2_income`, `income_1099`, `interest_income`, `dividend_income`, `rental_income`, `unemployment_compensation`, `other_income`, `deduction_type`, `mortgage_interest`, `charitable_donations`, `child_tax_credit`, `child_education_credit`, `earned_income_credit`, `savers_credit`, `energy_credit`, `bank_name`, `routing_number`, `account_number`, `account_type`, `certification`, `user_id`, `year`, `status`, `created_at`, `updated_at`) VALUES
(7, 'bryan jude', 'backdog360@gmail.com', '243434354545', '', '0000-00-00', 'married_separate', '', '0.00', '0.00', '0.00', '0.00', '0.00', '0.00', '0.00', 'standard', '0.00', '0.00', 0, '', 0, '0.00', '0.00', '', '', '', '', 0, 8, 2025, 'rejected', '2025-08-20 05:10:01', '2025-08-21 10:26:35'),
(9, 'bryan jude', 'backdog360@gmail.com', '', '656567565', '0000-00-00', 'single', '', '0.00', '0.00', '0.00', '0.00', '0.00', '0.00', '0.00', 'standard', '0.00', '0.00', 0, '', 0, '0.00', '0.00', '', '', '', '', 1, 8, 2025, 'completed', '2025-08-20 05:45:03', '2025-08-20 10:04:12'),
(10, 'bryan jude', 'backdog360@gmail.com', '', '343434', '0000-00-00', 'married_separate', '65767676', '45465.00', '0.00', '6565.00', '0.00', '6565.00', '0.00', '6576.00', 'standard', '0.00', '0.00', 0, 'american_opportunity', 0, '0.00', '0.00', '', '', '', '', 1, 8, 2025, 'processing', '2025-08-20 05:46:41', '2025-08-21 10:47:20'),
(11, 'bryan jude', 'backdog360@gmail.com', '35465565767', '5657566767', '2025-08-10', 'married_joint', '76768768jhghj y5u76i', '345.00', '7543.00', '4556.00', '54656.00', '33.00', '5655.00', '6664.00', 'standard', '0.00', '0.00', 12, 'american_opportunity', 0, '463.00', '344.00', '', '', '', '', 1, 8, 2025, 'processing', '2025-08-20 06:08:01', '2025-08-21 09:52:30');

-- --------------------------------------------------------

--
-- Table structure for table `security_log`
--

CREATE TABLE `security_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `security_log`
--

INSERT INTO `security_log` (`id`, `user_id`, `action`, `ip_address`, `created_at`) VALUES
(1, 2, 'password_change', '::1', '2025-08-15 21:39:39'),
(2, 2, 'password_change', '::1', '2025-08-15 21:42:04'),
(3, 2, 'password_change', '::1', '2025-08-15 21:45:29'),
(4, 2, 'password_change', '::1', '2025-08-15 21:52:54'),
(5, 2, 'password_change', '::1', '2025-08-15 22:09:11'),
(6, 2, 'password_change', '::1', '2025-08-15 22:10:22'),
(7, 2, 'password_change', '::1', '2025-08-15 22:11:12'),
(8, 8, 'password_change', '::1', '2025-08-15 22:17:38'),
(9, 8, 'password_change', '::1', '2025-08-15 22:18:22'),
(10, 8, 'password_change', '::1', '2025-08-15 22:18:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('taxpayer','admin') DEFAULT 'taxpayer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password_updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `company` varchar(255) DEFAULT NULL,
  `job` varchar(255) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `id_photos` text DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `statue` enum('unverified','verified') DEFAULT 'unverified'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `created_at`, `password_updated_at`, `company`, `job`, `country`, `address`, `phone_number`, `image`, `id_photos`, `facebook`, `linkedin`, `instagram`, `twitter`, `about`, `statue`) VALUES
(2, 'bryan jude', 'bryan', 'ghghh@gmail.com', '$2y$10$Fwqxsgg941mFh7aNPzYIb.wqmsI.PbasnK4lOmXdR2SNtWEKZElKy', 'taxpayer', '2025-08-01 13:58:29', '2025-08-15 22:11:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'verified'),
(7, 'Admin', 'admin', 'backdog760@gmail.com', '$2y$10$GdRTJDwI/IsIa.K08C3khO8N82eYoStIFiWByCOykc3ZNFMGq3geG', 'admin', '2025-08-04 14:50:33', '2025-08-15 21:37:55', NULL, NULL, 'US', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'verified'),
(8, 'bryan jude', 'canda', 'backdog360@gmail.com', '$2y$10$yDlaH.ZiYifH1xowgsNSl.y7ph3YBD3s97Vz7jp3yGTJt8reOW1ya', 'taxpayer', '2025-08-15 22:16:25', '2025-08-15 22:18:43', 'primerstech', 'engineer', 'US', NULL, '652289135', 'uploads/profile_images/8_1755775810.png', '[\"uploads\\/id_photos\\/8_id_0_1755441135.png\",\"uploads\\/id_photos\\/8_id_1_1755441135.png\"]', 'https://facebook.com/bryan', NULL, NULL, 'https://x.com/bryan', 'gfgegg', 'verified');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `refunds`
--
ALTER TABLE `refunds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `security_log`
--
ALTER TABLE `security_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `refunds`
--
ALTER TABLE `refunds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `security_log`
--
ALTER TABLE `security_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `refunds`
--
ALTER TABLE `refunds`
  ADD CONSTRAINT `refunds_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
