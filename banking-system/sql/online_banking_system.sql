-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 09:04 AM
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
-- Database: `online_banking_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `log_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `bill_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bill_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','paid','overdue') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `target_user_id` int(11) DEFAULT NULL,
  `transaction_type` enum('deposit','withdraw','transfer','bill') NOT NULL,
  `status` enum('pending','completed','failed') NOT NULL DEFAULT 'completed',
  `amount` decimal(10,2) NOT NULL,
  `balance_after` decimal(10,2) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `user_id`, `target_user_id`, `transaction_type`, `status`, `amount`, `balance_after`, `description`, `transaction_date`) VALUES
(6, 4, NULL, 'deposit', 'completed', 12.00, 12.00, 'Deposit', '2025-12-05 16:15:01'),
(7, 4, NULL, 'withdraw', 'completed', 1.00, 11.00, 'Withdrawal', '2025-12-05 16:15:04'),
(8, 4, NULL, 'bill', 'completed', 1.00, 10.00, 'Paid bill: electricity bill', '2025-12-05 16:15:12'),
(9, 4, NULL, 'deposit', 'completed', 1.00, 11.00, 'Deposit', '2025-12-05 16:35:27'),
(10, 4, NULL, 'withdraw', 'completed', 1.00, 10.00, 'Withdrawal', '2025-12-05 16:35:30'),
(11, 4, NULL, 'bill', 'completed', 1.00, 9.00, 'Paid bill: electricity bill', '2025-12-05 16:35:38'),
(12, 4, NULL, 'deposit', 'completed', 10.00, 0.00, 'Deposit', '2025-12-05 16:41:38'),
(13, 4, NULL, 'deposit', 'completed', 9.00, 0.00, 'Withdrawal', '2025-12-05 16:41:41'),
(14, 4, NULL, 'deposit', 'completed', 10.00, 0.00, 'Deposit', '2025-12-05 16:46:14'),
(15, 4, NULL, 'deposit', 'completed', 9.00, 0.00, 'Withdrawal', '2025-12-05 16:46:18'),
(16, 4, NULL, 'deposit', 'completed', 10.00, 0.00, 'Deposit', '2025-12-05 16:50:14'),
(17, 4, NULL, 'deposit', 'completed', 9.00, 0.00, 'Withdrawal', '2025-12-05 16:50:18'),
(18, 5, NULL, 'deposit', 'completed', 1.00, 0.00, 'Deposit', '2025-12-06 03:44:47'),
(19, 5, NULL, 'deposit', 'completed', 0.00, 0.00, 'Withdrawal', '2025-12-06 03:45:44'),
(20, 5, NULL, 'deposit', 'completed', 1.00, 0.00, 'Deposit', '2025-12-06 03:45:49'),
(21, 5, NULL, '', 'completed', 123.00, 0.00, 'Deposit', '2025-12-06 03:49:35'),
(22, 5, NULL, '', 'completed', 11.00, 0.00, 'Withdrawal', '2025-12-06 03:49:45'),
(23, 6, NULL, 'deposit', 'completed', 1.00, 1.00, '', '2025-12-07 03:24:05'),
(24, 6, NULL, 'withdraw', 'completed', 1.00, 0.00, '', '2025-12-07 03:24:07'),
(25, 6, NULL, 'deposit', 'completed', 1.00, 1.00, 'Deposit funds', '2025-12-07 03:37:18'),
(26, 6, NULL, 'withdraw', 'completed', 1.00, 0.00, 'Withdraw funds', '2025-12-07 03:37:20'),
(27, 10, NULL, 'deposit', 'completed', 1.00, 1.00, 'Deposit', '2025-12-07 06:21:22'),
(28, 10, NULL, 'deposit', 'completed', 1.00, 2.00, 'Deposit', '2025-12-07 06:27:12'),
(29, 10, NULL, 'withdraw', 'completed', 1.00, 1.00, 'Withdrawal', '2025-12-07 06:34:25'),
(30, 10, NULL, 'deposit', 'completed', 1.00, 2.00, '', '2025-12-07 07:07:33'),
(31, 10, NULL, 'withdraw', 'completed', 0.50, 1.50, '', '2025-12-07 07:07:46'),
(32, 12, NULL, 'deposit', 'completed', 1.00, 1.00, '', '2025-12-07 07:31:07'),
(33, 12, NULL, 'withdraw', 'completed', 1.00, 0.00, '', '2025-12-07 07:31:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `unique_id` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `admin_pin` varchar(10) DEFAULT NULL,
  `role` enum('client','admin') NOT NULL DEFAULT 'client',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email_verified` tinyint(1) DEFAULT 0,
  `verify_token` varchar(100) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `unique_id`, `username`, `first_name`, `last_name`, `dob`, `age`, `email`, `password`, `admin_pin`, `role`, `status`, `balance`, `created_at`, `email_verified`, `verify_token`, `updated_at`) VALUES
(4, 'CLIENT-5744', 'derien.aniñon', 'Derien', 'Aniñon', NULL, 20, 'derienz02@yahoo.com', '$2y$10$qlPmKR/n3i.ZUlfsJ35li./xzeYcDkjCHyUJhujPdCef6gH/PR8Km', NULL, 'client', 'inactive', 9.00, '2025-12-05 16:13:45', 0, NULL, '2025-12-07 15:45:56'),
(5, '', '', '', '', NULL, 0, 'cazy@gmail.com', '$2y$10$PPZPnPGpVWBJ.FPoIhzZgeHz.sSQGXJFMTtTyrel1YBL69buS6mvW', NULL, 'client', 'active', 11.00, '2025-12-06 03:41:01', 0, NULL, '2025-12-07 15:39:47'),
(6, 'CLIENT-1090', 'jashtine.bulay', 'Jashtine', 'Bulay', '1995-12-21', 29, 'jashtine@gmail.com', '$2y$10$rX7Ho2jNIEk36fuTEbpS9egrOvupy0FjPDUYOmIxFXQf8U/2Na/Ly', NULL, 'client', 'active', 0.00, '2025-12-07 02:54:02', 0, '11cfe1cb4337cf428fef8819124573fd3121fba7b807dd8888d63ff620a7e35c', '2025-12-07 15:39:47'),
(9, '', 'admin', 'Admin', 'User', NULL, 0, 'admin@example.com', '$2y$10$0BtUcz7C8UtMTLP46TqOYON..OFSW9eBuiFT4GEUnKuHzwdq0eUDy', '1234', 'admin', 'active', 0.00, '2025-12-07 04:40:02', 0, NULL, '2025-12-07 15:39:47'),
(10, '', 'derien', 'Derien', 'Aniñon', NULL, 0, 'aninondeyri@gmail.com', '$2y$10$VYDQxBFkMs72/XA/fKdhzefRaiRm4jBDhwmMql7BngcDnMsLNPkuu', NULL, 'client', 'active', 1.50, '2025-12-07 06:21:02', 0, NULL, '2025-12-07 15:39:47'),
(11, 'CLIENT-4686', 'kim.rodriguez', 'kim', 'rodriguez', '2004-12-04', 21, 'kcazy@gmail.com', '$2y$10$fhvDNz8EZH0ZaiJJFCiHY./taBX0PjhsijYmhWwL.5cLLXfRYwe3K', NULL, 'client', 'active', 0.00, '2025-12-07 07:28:15', 0, 'b17cbbbdc21eec2c78a276635b9d07d051b7a6d38b71790050441d2f3d6adaa1', '2025-12-07 15:39:47'),
(12, '', 'Kim', 'Kim', 'Rodriguez', NULL, 0, 'kimrodrifgshfs@gmail.com', '$2y$10$ngmjrhjPotOFZXj02QtWTuTvlfbBlC0xLqUciFMquliSblWOlTGg6', NULL, 'client', 'active', 0.00, '2025-12-07 07:30:23', 0, NULL, '2025-12-07 15:39:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`bill_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_target_user` (`target_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `admin_logs_ibfk_2` FOREIGN KEY (`client_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `bills_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_target_user` FOREIGN KEY (`target_user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
