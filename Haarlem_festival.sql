-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Generation Time: Feb 12, 2026 at 08:50 AM
-- Server version: 12.0.2-MariaDB-ubu2404
-- PHP Version: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Haarlem_festival`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('admin','visitor') NOT NULL DEFAULT 'visitor',
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `reset_token_hash` char(64) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `email_verified_at` datetime DEFAULT NULL,
  `email_verify_token_hash` char(64) DEFAULT NULL,
  `email_verify_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `name`, `email`, `password_hash`, `phone`, `address`, `reset_token_hash`, `reset_expires_at`, `created_at`, `email_verified_at`, `email_verify_token_hash`, `email_verify_expires_at`) VALUES
(1, 'admin', 'Odunayo Ajakaye', 'odunayoajakaye00@gmail.com', '$2y$12$LQUldirJIbahapb5nNZFZuSMDecdTLF/jSmfyA4UKh0T8IICqq6ii', '0685508980', 'Lakkade 156', NULL, NULL, '2026-02-11 20:28:09', '2026-02-11 20:28:47', NULL, NULL),
(2, 'visitor', 'Nikita Bratus', 'nikita@gmail.com', '$2y$12$rVWlPMLfyWnYEPkJrAFS5.QSIPUVW4HmlqrwX0cAIe9H.ZtojLgUa', '0987458575', 'kiki 66', NULL, NULL, '2026-02-11 21:02:56', '2026-02-11 21:02:56', NULL, NULL),
(3, 'admin', 'Kawtar Goodwill', 'goodwill@gmail.com', '$2y$12$ml9/4f9wViqUetCK5vVKxupOqjfZ0msT6oF3zi2j3/6htKtfoEmEO', '98587767676576', 'kiki 78', NULL, NULL, '2026-02-11 21:04:00', '2026-02-11 21:04:00', NULL, NULL),
(4, 'visitor', 'Zakhar Zikary', 'zakhar@gmail.com', '$2y$12$LJIKoJzVJA2gcTpTGALBeu5Ovd7qI1XT9yilJdd.sYdOwkAMH6dwi', '9876554444343', 'lalaland 66', NULL, NULL, '2026-02-11 21:05:13', '2026-02-11 21:05:13', NULL, NULL),
(5, 'visitor', 'Kosisochukwu Ibadun', '733639@student.inholland.nl', '$2y$12$HU.mDMP889/gOWWSgnvM4urnYa1EG9lCvKot1Dc/JNnycAzBv5mHC', '0976455646464', 'lalaland 76', NULL, NULL, '2026-02-11 21:06:31', NULL, 'f1984c4a850df05c420f69e5a448236d3b19bb05d8ab0777726c4879a42a2dc2', '2026-02-12 21:22:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_reset_token_hash` (`reset_token_hash`),
  ADD KEY `idx_reset_expires_at` (`reset_expires_at`),
  ADD KEY `idx_email_verify_token_hash` (`email_verify_token_hash`),
  ADD KEY `idx_email_verify_expires_at` (`email_verify_expires_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
