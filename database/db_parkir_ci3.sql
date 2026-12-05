-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 05, 2026 at 12:03 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_parkir_ci3`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action_type`, `module`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'ENTRY', 'parking_transactions', 'Kendaraan masuk: B 1234 ASD (Motor) - Tiket PKR-20261130221650-902', '::1', '2026-11-30 22:16:50'),
(2, 1, 'EXIT', 'parking_transactions', 'Kendaraan keluar: B 1234 ASD (1 jam) - Biaya Rp2000, Bayar Rp2000', '::1', '2026-11-30 22:17:11'),
(3, 1, 'ENTRY', 'parking_transactions', 'Kendaraan masuk: B 1234 ASD (Mobil) - Tiket PKR-20261130221817-832', '::1', '2026-11-30 22:18:17'),
(4, 2, 'ENTRY', 'parking_transactions', 'Kendaraan masuk: B 8686 YBJ (Motor) - Tiket PKR-20261130222309-571', '::1', '2026-11-30 22:23:09'),
(5, 2, 'ENTRY', 'parking_transactions', 'Kendaraan masuk: A 8888 FSX (Mobil) - Tiket PKR-20261130222337-689', '::1', '2026-11-30 22:23:37'),
(6, 2, 'ENTRY', 'parking_transactions', 'Kendaraan masuk: KAKDVN123 (Motor) - Tiket PKR-20261130222348-456', '::1', '2026-11-30 22:23:48'),
(7, 2, 'EXIT', 'parking_transactions', 'Kendaraan keluar: KAKDVN123 (1 jam) - Biaya Rp2000, Bayar Rp2000', '::1', '2026-11-30 22:29:34'),
(8, 1, 'UPDATE', 'users', 'Memperbarui akun petugas: Shift-1', '::1', '2026-11-30 22:33:26'),
(9, 1, 'UPDATE', 'users', 'Memperbarui akun petugas: Shift-1', '::1', '2026-11-30 22:34:12'),
(10, 1, 'CREATE', 'users', 'Membuat akun petugas baru: shift-2', '::1', '2026-11-30 22:34:59');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `username_attempt` varchar(50) NOT NULL,
  `event_type` enum('login_success','login_failed','logout') NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `username_attempt`, `event_type`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'admin', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:00:52'),
(2, 1, 'admin', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:00:59'),
(3, 1, 'admin', 'login_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:01:03'),
(4, 1, 'admin', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:01:07'),
(5, 1, 'admin', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:13:03'),
(6, 2, 'petugas', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:13:09'),
(7, 2, 'petugas', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:13:23'),
(8, 1, 'admin', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:13:29'),
(9, 1, 'admin', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:22:42'),
(10, 2, 'petugas', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:22:49'),
(11, 2, 'petugas', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:32:40'),
(12, 1, 'admin', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 22:32:45'),
(13, 1, 'admin', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:49:07'),
(14, 1, 'admin', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:52:52'),
(15, NULL, 'petugas', 'login_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:52:57'),
(16, NULL, 'petugas', 'login_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:53:02'),
(17, NULL, 'petugas', 'login_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:53:16'),
(18, NULL, 'petugas', 'login_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:53:25'),
(19, 1, 'admin', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:53:30'),
(20, 1, 'admin', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:53:44'),
(21, 3, 'shift-2', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:53:52'),
(22, 3, 'shift-2', 'logout', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:54:21'),
(23, 1, 'admin', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 21:54:25');

-- --------------------------------------------------------

--
-- Table structure for table `parking_settings`
--

CREATE TABLE `parking_settings` (
  `id` int UNSIGNED NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parking_settings`
--

INSERT INTO `parking_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES
(1, 'max_capacity', '10', 'Kapasitas maksimal slot parkir kendaraan', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parking_transactions`
--

CREATE TABLE `parking_transactions` (
  `id` int UNSIGNED NOT NULL,
  `ticket_code` varchar(30) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `vehicle_type_id` int UNSIGNED NOT NULL,
  `entry_time` datetime NOT NULL,
  `exit_time` datetime DEFAULT NULL,
  `duration_hours` int UNSIGNED DEFAULT NULL,
  `snapshot_first_hour_rate` decimal(10,2) NOT NULL,
  `snapshot_next_hour_rate` decimal(10,2) NOT NULL,
  `total_fee` decimal(10,2) DEFAULT NULL,
  `status` enum('active','completed') NOT NULL DEFAULT 'active',
  `entry_by` int UNSIGNED NOT NULL,
  `exit_by` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parking_transactions`
--

INSERT INTO `parking_transactions` (`id`, `ticket_code`, `plate_number`, `vehicle_type_id`, `entry_time`, `exit_time`, `duration_hours`, `snapshot_first_hour_rate`, `snapshot_next_hour_rate`, `total_fee`, `status`, `entry_by`, `exit_by`, `created_at`, `updated_at`) VALUES
(1, 'PKR-20261130221650-902', 'B 1234 ASD', 1, '2026-11-30 22:16:50', '2026-11-30 22:17:11', 1, 2000.00, 1000.00, 2000.00, 'completed', 1, 1, '2026-11-30 22:16:50', '2026-11-30 22:17:11'),
(2, 'PKR-20261130221817-832', 'B 1234 ASD', 2, '2026-11-30 22:18:17', NULL, NULL, 5000.00, 2000.00, NULL, 'active', 1, NULL, '2026-11-30 22:18:17', NULL),
(3, 'PKR-20261130222309-571', 'B 8686 YBJ', 1, '2026-11-30 22:23:09', NULL, NULL, 2000.00, 1000.00, NULL, 'active', 2, NULL, '2026-11-30 22:23:09', NULL),
(4, 'PKR-20261130222337-689', 'A 8888 FSX', 2, '2026-11-30 22:23:37', NULL, NULL, 5000.00, 2000.00, NULL, 'active', 2, NULL, '2026-11-30 22:23:37', NULL),
(5, 'PKR-20261130222348-456', 'KAKDVN123', 1, '2026-11-30 22:23:48', '2026-11-30 22:29:34', 1, 2000.00, 1000.00, 2000.00, 'completed', 2, 2, '2026-11-30 22:23:48', '2026-11-30 22:29:34');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int UNSIGNED NOT NULL,
  `transaction_id` int UNSIGNED NOT NULL,
  `amount_due` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `change_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','qris','debit') NOT NULL DEFAULT 'cash',
  `paid_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_by` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `transaction_id`, `amount_due`, `amount_paid`, `change_amount`, `payment_method`, `paid_at`, `processed_by`) VALUES
(1, 1, 2000.00, 2000.00, 0.00, 'cash', '2026-11-30 22:17:11', 1),
(2, 5, 2000.00, 2000.00, 0.00, 'cash', '2026-11-30 22:29:34', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL DEFAULT 'petugas',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Administrator Utama', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2026-11-30 21:27:10', NULL),
(2, 'Ujang Parkir', 'Shift-1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas', 1, '2026-11-30 21:27:10', '2026-11-30 22:34:12'),
(3, 'Ujang Kedu', 'shift-2', '$2y$10$VMD0DSSms25FCi/.IvqQaebgtG/ts3MJu69lHpNgVaFMw4fH2MGfK', 'petugas', 1, '2026-11-30 22:34:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_types`
--

CREATE TABLE `vehicle_types` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `first_hour_rate` decimal(10,2) NOT NULL,
  `next_hour_rate` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vehicle_types`
--

INSERT INTO `vehicle_types` (`id`, `name`, `first_hour_rate`, `next_hour_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Motor', 2000.00, 1000.00, 1, '2026-11-30 21:27:10', NULL),
(2, 'Mobil', 5000.00, 2000.00, 1, '2026-11-30 21:27:10', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_act_user` (`user_id`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_login_user` (`user_id`);

--
-- Indexes for table `parking_settings`
--
ALTER TABLE `parking_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `parking_transactions`
--
ALTER TABLE `parking_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_code` (`ticket_code`),
  ADD KEY `fk_trx_vehicle_type` (`vehicle_type_id`),
  ADD KEY `fk_trx_entry_by` (`entry_by`),
  ADD KEY `fk_trx_exit_by` (`exit_by`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD KEY `fk_pay_processed_by` (`processed_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `vehicle_types`
--
ALTER TABLE `vehicle_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `parking_settings`
--
ALTER TABLE `parking_settings`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `parking_transactions`
--
ALTER TABLE `parking_transactions`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicle_types`
--
ALTER TABLE `vehicle_types`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_act_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `fk_login_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `parking_transactions`
--
ALTER TABLE `parking_transactions`
  ADD CONSTRAINT `fk_trx_entry_by` FOREIGN KEY (`entry_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_exit_by` FOREIGN KEY (`exit_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_vehicle_type` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_pay_processed_by` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pay_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `parking_transactions` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
