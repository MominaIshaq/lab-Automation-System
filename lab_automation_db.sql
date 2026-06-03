-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 03, 2026 at 01:03 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lab_automation_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` varchar(50) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `created_at`) VALUES
(1, 1, 'User Login', 'users', '1', NULL, '::1', '2026-06-03 10:26:33'),
(2, 1, 'User Logout', 'users', '1', NULL, '::1', '2026-06-03 10:28:56'),
(3, 2, 'User Login', 'users', '2', NULL, '::1', '2026-06-03 10:29:10'),
(4, 2, 'User Logout', 'users', '2', NULL, '::1', '2026-06-03 10:29:33'),
(5, 3, 'User Login', 'users', '3', NULL, '::1', '2026-06-03 10:30:06'),
(6, 3, 'User Logout', 'users', '3', NULL, '::1', '2026-06-03 10:35:48'),
(7, 2, 'User Login', 'users', '2', NULL, '::1', '2026-06-03 10:36:36'),
(8, 2, 'Status Changed', 'products', '1000000002', 'Passed -> Under Testing', '::1', '2026-06-03 10:37:59'),
(9, 2, 'Test Record Created', 'testing_records', '200102LT0001', NULL, '::1', '2026-06-03 10:37:59'),
(10, 2, 'User Logout', 'users', '2', NULL, '::1', '2026-06-03 10:38:31'),
(11, 1, 'User Login', 'users', '1', NULL, '::1', '2026-06-03 10:38:58'),
(12, 1, 'Product Created', 'products', '1234567890', NULL, '::1', '2026-06-03 10:40:55'),
(13, 1, 'Product Updated', 'products', '1234567890', NULL, '::1', '2026-06-03 10:41:14'),
(14, 1, 'Status Changed', 'products', '1234567890', 'Under Testing -> Passed', '::1', '2026-06-03 10:42:51'),
(15, 1, 'Test Record Created', 'testing_records', '011101VT0001', NULL, '::1', '2026-06-03 10:42:51'),
(16, 1, 'User Logout', 'users', '1', NULL, '::1', '2026-06-03 10:44:22'),
(17, 2, 'User Login', 'users', '2', NULL, '::1', '2026-06-03 10:44:39'),
(18, 2, 'User Logout', 'users', '2', NULL, '::1', '2026-06-03 10:45:16'),
(19, 3, 'User Login', 'users', '3', NULL, '::1', '2026-06-03 10:45:32'),
(20, 3, 'User Logout', 'users', '3', NULL, '::1', '2026-06-03 10:47:59'),
(21, 2, 'User Login', 'users', '2', NULL, '::1', '2026-06-03 10:48:15'),
(22, 2, 'Status Changed', 'products', '1234567890', 'Passed -> Under Testing', '::1', '2026-06-03 10:49:00'),
(23, 2, 'Status Changed', 'products', '1234567890', 'Under Testing -> Failed', '::1', '2026-06-03 10:49:00'),
(24, 2, 'Test Record Created', 'testing_records', '011101LT0001', NULL, '::1', '2026-06-03 10:49:00'),
(25, 2, 'Engineer Added', 'test_engineers', '4', NULL, '::1', '2026-06-03 10:50:58'),
(26, 2, 'User Logout', 'users', '2', NULL, '::1', '2026-06-03 10:51:43'),
(27, 1, 'User Login', 'users', '1', NULL, '::1', '2026-06-03 10:51:54'),
(28, 1, 'User Created', 'users', '4', NULL, '::1', '2026-06-03 10:52:37'),
(29, 1, 'User Logout', 'users', '1', NULL, '::1', '2026-06-03 10:55:23');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` char(10) NOT NULL COMMENT 'Must be exactly 10 digits',
  `product_code` varchar(20) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `revision_number` varchar(10) NOT NULL DEFAULT '01',
  `manufacturing_number` varchar(50) NOT NULL,
  `category_id` int(11) NOT NULL,
  `manufacturing_date` date NOT NULL,
  `current_status` enum('Manufactured','Under Testing','Passed','Failed','Sent For Re-Manufacturing','Sent To CPRI','Approved By CPRI','Released To Market') NOT NULL DEFAULT 'Manufactured',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_code`, `product_name`, `revision_number`, `manufacturing_number`, `category_id`, `manufacturing_date`, `current_status`, `created_by`, `created_at`, `updated_at`) VALUES
('1000000001', 'SG1001', 'Switch Gear Model A', '01', 'MFG-2024-001', 1, '2024-01-15', 'Under Testing', NULL, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
('1000000002', 'FU2001', 'High Voltage Fuse', '02', 'MFG-2024-002', 2, '2024-02-20', 'Under Testing', NULL, '2026-06-03 10:25:54', '2026-06-03 10:37:59'),
('1000000003', 'CP3001', 'Power Capacitor 50uF', '01', 'MFG-2024-003', 3, '2024-03-10', 'Manufactured', NULL, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
('1000000004', 'RS4001', 'Precision Resistor 10K', '01', 'MFG-2024-004', 4, '2024-04-05', 'Failed', NULL, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
('1000000005', 'OA5001', 'Control Panel Unit', '03', 'MFG-2024-005', 5, '2024-05-12', 'Sent To CPRI', NULL, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
('1234567890', '111', 'Capacitor', '01', '1001', 3, '2026-06-03', 'Failed', 1, '2026-06-03 10:40:55', '2026-06-03 10:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`category_id`, `category_name`, `description`, `created_at`) VALUES
(1, 'Switch Gears', 'Electrical switch gear products', '2026-06-03 10:25:54'),
(2, 'Fuses', 'Fuse products', '2026-06-03 10:25:54'),
(3, 'Capacitors', 'Capacitor products', '2026-06-03 10:25:54'),
(4, 'Resistors', 'Resistor products', '2026-06-03 10:25:54'),
(5, 'Other Appliances', 'Other electrical appliances', '2026-06-03 10:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `product_status_history`
--

CREATE TABLE `product_status_history` (
  `history_id` int(11) NOT NULL,
  `product_id` char(10) NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) NOT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `change_reason` text DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_status_history`
--

INSERT INTO `product_status_history` (`history_id`, `product_id`, `old_status`, `new_status`, `changed_by`, `change_reason`, `changed_at`) VALUES
(1, '1000000001', NULL, 'Manufactured', NULL, 'Product created', '2026-06-03 10:25:54'),
(2, '1000000001', 'Manufactured', 'Under Testing', NULL, 'Testing started', '2026-06-03 10:25:54'),
(3, '1000000002', NULL, 'Manufactured', NULL, 'Product created', '2026-06-03 10:25:54'),
(4, '1000000002', 'Manufactured', 'Under Testing', NULL, 'Testing started', '2026-06-03 10:25:54'),
(5, '1000000002', 'Under Testing', 'Passed', NULL, 'All tests passed', '2026-06-03 10:25:54'),
(6, '1000000002', 'Passed', 'Under Testing', 2, 'Test record created', '2026-06-03 10:37:59'),
(7, '1234567890', NULL, 'Manufactured', 1, 'Initial product creation', '2026-06-03 10:40:55'),
(8, '1234567890', 'Under Testing', 'Passed', 1, 'Test passed', '2026-06-03 10:42:51'),
(9, '1234567890', 'Passed', 'Under Testing', 2, 'Test record created', '2026-06-03 10:49:00'),
(10, '1234567890', 'Under Testing', 'Failed', 2, 'Test failed', '2026-06-03 10:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `testing_departments`
--

CREATE TABLE `testing_departments` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `department_code` char(2) NOT NULL COMMENT '2-char code for Test ID',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testing_departments`
--

INSERT INTO `testing_departments` (`department_id`, `department_name`, `department_code`, `description`, `created_at`) VALUES
(1, 'Electrical Lab', 'EL', 'Main electrical testing', '2026-06-03 10:25:54'),
(2, 'Safety Lab', 'SL', 'Safety compliance testing', '2026-06-03 10:25:54'),
(3, 'Quality Lab', 'QL', 'Quality assurance testing', '2026-06-03 10:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `testing_records`
--

CREATE TABLE `testing_records` (
  `test_id` char(12) NOT NULL COMMENT 'Auto-generated 12-digit Test ID',
  `product_id` char(10) NOT NULL,
  `testing_type_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `testing_date` date NOT NULL,
  `result` enum('Passed','Failed','Pending') NOT NULL DEFAULT 'Pending',
  `tested_by_engineer_id` int(11) DEFAULT NULL,
  `tested_by_user_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Active',
  `roll_number` int(11) NOT NULL COMMENT 'Sequential roll for Test ID generation',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testing_records`
--

INSERT INTO `testing_records` (`test_id`, `product_id`, `testing_type_id`, `department_id`, `testing_date`, `result`, `tested_by_engineer_id`, `tested_by_user_id`, `status`, `roll_number`, `created_at`, `updated_at`) VALUES
('011101LT0001', '1234567890', 2, 3, '2026-06-03', 'Failed', 3, 2, 'Active', 1, '2026-06-03 10:49:00', '2026-06-03 10:49:00'),
('011101VT0001', '1234567890', 1, 3, '2026-06-03', 'Passed', 3, 1, 'Active', 1, '2026-06-03 10:42:51', '2026-06-03 10:42:51'),
('100101LT0002', '1000000001', 2, 1, '2024-06-02', 'Pending', 1, NULL, 'Active', 2, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
('100101VT0001', '1000000001', 1, 1, '2024-06-01', 'Passed', 1, NULL, 'Active', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
('200102LT0001', '1000000002', 2, 1, '2026-06-03', 'Pending', 2, 2, 'Active', 1, '2026-06-03 10:37:59', '2026-06-03 10:37:59'),
('200102VT0001', '1000000002', 1, 1, '2024-06-05', 'Passed', 2, NULL, 'Active', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `testing_types`
--

CREATE TABLE `testing_types` (
  `testing_type_id` int(11) NOT NULL,
  `type_name` varchar(100) NOT NULL,
  `testing_code` char(2) NOT NULL COMMENT '2-char code for Test ID',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testing_types`
--

INSERT INTO `testing_types` (`testing_type_id`, `type_name`, `testing_code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Voltage Testing', 'VT', 'Tests voltage ratings and insulation', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(2, 'Load Testing', 'LT', 'Tests under load conditions', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(3, 'Resistance Testing', 'RT', 'Tests resistance values', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(4, 'Safety Testing', 'ST', 'Safety compliance tests', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(5, 'Quality Testing', 'QT', 'Overall quality checks', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `test_engineers`
--

CREATE TABLE `test_engineers` (
  `engineer_id` int(11) NOT NULL,
  `engineer_name` varchar(100) NOT NULL,
  `employee_id` varchar(20) NOT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `test_engineers`
--

INSERT INTO `test_engineers` (`engineer_id`, `engineer_name`, `employee_id`, `contact_phone`, `contact_email`, `department_id`, `is_active`, `created_at`) VALUES
(1, 'Raj Kumar', 'EMP001', '9876543210', 'raj@lab.com', 1, 1, '2026-06-03 10:25:54'),
(2, 'Priya Sharma', 'EMP002', '9876543211', 'priya@lab.com', 2, 1, '2026-06-03 10:25:54'),
(3, 'Amit Patel', 'EMP003', '9876543212', 'amit@lab.com', 2, 1, '2026-06-03 10:25:54'),
(4, 'Amit Patel bro', 'EMP0034', '98765432123', 'amit-patel@gmail.com', 3, 1, '2026-06-03 10:50:58');

-- --------------------------------------------------------

--
-- Table structure for table `test_remarks`
--

CREATE TABLE `test_remarks` (
  `remark_id` int(11) NOT NULL,
  `test_id` char(12) NOT NULL,
  `testing_criteria` text DEFAULT NULL,
  `expected_output` text DEFAULT NULL,
  `actual_output` text DEFAULT NULL,
  `result_analysis` text DEFAULT NULL,
  `engineer_remarks` text DEFAULT NULL,
  `additional_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `test_remarks`
--

INSERT INTO `test_remarks` (`remark_id`, `test_id`, `testing_criteria`, `expected_output`, `actual_output`, `result_analysis`, `engineer_remarks`, `additional_notes`, `created_at`, `updated_at`) VALUES
(1, '100101VT0001', 'Voltage must be within 220-240V', '235V', '234V', 'Within acceptable range', 'Test completed successfully', NULL, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(2, '200102VT0001', 'Breakdown voltage > 11kV', '>11kV', '12.5kV', 'Exceeds minimum requirement', 'Approved for CPRI', NULL, '2026-06-03 10:25:54', '2026-06-03 10:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','engineer','supervisor') NOT NULL DEFAULT 'engineer',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$a1R5eb/4eyVvUbQ/clSnh.UL6ziLZIevIsMLXnkb9Gs8Enxzr1xIK', 'System Administrator', 'admin@lab.com', 'admin', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(2, 'engineer1', '$2y$10$3k9wpEPJJtlw8PU4yATTcegxbPFMpLrNCwDmecgDRNOhtU7voW2NO', 'John Engineer', 'john@lab.com', 'engineer', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(3, 'supervisor1', '$2y$10$/b5NQE4ZFtWkYGjvdTe5CegjGxcns2JIgWO7XAOoHUNmCxtI162hK', 'Mary Supervisor', 'mary@lab.com', 'supervisor', 1, '2026-06-03 10:25:54', '2026-06-03 10:25:54'),
(4, 'momina', '$2y$10$hg5GTkPy9dPVPZf0/LvfI.jBQceBzEYVnqgp4b5VFlbLxDli/khve', 'momina', 'momina@gmail.com', 'engineer', 1, '2026-06-03 10:52:37', '2026-06-03 10:52:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_audit_created` (`created_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `uk_product_code_rev` (`product_code`,`revision_number`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_products_code` (`product_code`),
  ADD KEY `idx_products_name` (`product_name`),
  ADD KEY `idx_products_status` (`current_status`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `product_status_history`
--
ALTER TABLE `product_status_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `changed_by` (`changed_by`);

--
-- Indexes for table `testing_departments`
--
ALTER TABLE `testing_departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `department_name` (`department_name`),
  ADD UNIQUE KEY `department_code` (`department_code`);

--
-- Indexes for table `testing_records`
--
ALTER TABLE `testing_records`
  ADD PRIMARY KEY (`test_id`),
  ADD KEY `testing_type_id` (`testing_type_id`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `tested_by_engineer_id` (`tested_by_engineer_id`),
  ADD KEY `tested_by_user_id` (`tested_by_user_id`),
  ADD KEY `idx_testing_product` (`product_id`),
  ADD KEY `idx_testing_date` (`testing_date`),
  ADD KEY `idx_testing_result` (`result`);

--
-- Indexes for table `testing_types`
--
ALTER TABLE `testing_types`
  ADD PRIMARY KEY (`testing_type_id`),
  ADD UNIQUE KEY `type_name` (`type_name`),
  ADD UNIQUE KEY `testing_code` (`testing_code`);

--
-- Indexes for table `test_engineers`
--
ALTER TABLE `test_engineers`
  ADD PRIMARY KEY (`engineer_id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `test_remarks`
--
ALTER TABLE `test_remarks`
  ADD PRIMARY KEY (`remark_id`),
  ADD UNIQUE KEY `test_id` (`test_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `product_status_history`
--
ALTER TABLE `product_status_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `testing_departments`
--
ALTER TABLE `testing_departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `testing_types`
--
ALTER TABLE `testing_types`
  MODIFY `testing_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `test_engineers`
--
ALTER TABLE `test_engineers`
  MODIFY `engineer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `test_remarks`
--
ALTER TABLE `test_remarks`
  MODIFY `remark_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`category_id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `product_status_history`
--
ALTER TABLE `product_status_history`
  ADD CONSTRAINT `product_status_history_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_status_history_ibfk_2` FOREIGN KEY (`changed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `testing_records`
--
ALTER TABLE `testing_records`
  ADD CONSTRAINT `testing_records_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `testing_records_ibfk_2` FOREIGN KEY (`testing_type_id`) REFERENCES `testing_types` (`testing_type_id`),
  ADD CONSTRAINT `testing_records_ibfk_3` FOREIGN KEY (`department_id`) REFERENCES `testing_departments` (`department_id`),
  ADD CONSTRAINT `testing_records_ibfk_4` FOREIGN KEY (`tested_by_engineer_id`) REFERENCES `test_engineers` (`engineer_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `testing_records_ibfk_5` FOREIGN KEY (`tested_by_user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `test_engineers`
--
ALTER TABLE `test_engineers`
  ADD CONSTRAINT `test_engineers_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `testing_departments` (`department_id`) ON DELETE SET NULL;

--
-- Constraints for table `test_remarks`
--
ALTER TABLE `test_remarks`
  ADD CONSTRAINT `test_remarks_ibfk_1` FOREIGN KEY (`test_id`) REFERENCES `testing_records` (`test_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
