-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3306
-- Generation Time: Feb 17, 2026 at 09:38 PM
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
-- Table structure for table `homepage_content`
--

CREATE TABLE `homepage_content` (
  `id` int(11) NOT NULL,
  `hero_image_path` varchar(255) DEFAULT NULL,
  `hero_kicker` varchar(30) NOT NULL DEFAULT 'THE',
  `hero_title` varchar(60) NOT NULL DEFAULT 'HAARLEM',
  `hero_subtitle` varchar(60) NOT NULL DEFAULT 'FESTIVAL',
  `stats_days` int(11) NOT NULL DEFAULT 4,
  `stats_event_count` int(11) NOT NULL DEFAULT 5,
  `stats_venue_count_label` varchar(20) NOT NULL DEFAULT '20+',
  `stats_image_left_path` varchar(255) DEFAULT NULL,
  `stats_image_right_path` varchar(255) DEFAULT NULL,
  `about_kicker` varchar(30) NOT NULL DEFAULT 'About',
  `about_title` varchar(140) NOT NULL DEFAULT 'Experience THE FESTIVAL',
  `about_body_html` mediumtext NOT NULL,
  `explore_kicker` varchar(30) NOT NULL DEFAULT 'Explore',
  `explore_title` varchar(200) NOT NULL,
  `explore_body_html` mediumtext NOT NULL,
  `explore_btn_label` varchar(60) NOT NULL DEFAULT 'Explore the locations',
  `explore_btn_href` varchar(255) NOT NULL DEFAULT '#',
  `explore_tile_a_mode` enum('image','text') NOT NULL DEFAULT 'image',
  `explore_tile_a_text` varchar(220) DEFAULT NULL,
  `explore_tile_a_image_path` varchar(255) DEFAULT NULL,
  `explore_tile_b_mode` enum('image','text') NOT NULL DEFAULT 'text',
  `explore_tile_b_text` varchar(220) DEFAULT NULL,
  `explore_tile_b_image_path` varchar(255) DEFAULT NULL,
  `explore_tile_c_mode` enum('image','text') NOT NULL DEFAULT 'text',
  `explore_tile_c_text` varchar(220) DEFAULT NULL,
  `explore_tile_c_image_path` varchar(255) DEFAULT NULL,
  `explore_tile_d_mode` enum('image','text') NOT NULL DEFAULT 'image',
  `explore_tile_d_text` varchar(220) DEFAULT NULL,
  `explore_tile_d_image_path` varchar(255) DEFAULT NULL,
  `history_image_path` varchar(255) DEFAULT NULL,
  `history_kicker` varchar(30) NOT NULL DEFAULT 'Explore',
  `history_title` varchar(160) NOT NULL,
  `history_body_html` mediumtext NOT NULL,
  `history_btn_label` varchar(60) NOT NULL DEFAULT 'Explore History',
  `history_btn_href` varchar(255) NOT NULL DEFAULT '#',
  `stories_image_path` varchar(255) DEFAULT NULL,
  `stories_kicker` varchar(30) NOT NULL DEFAULT 'Explore',
  `stories_title` varchar(160) NOT NULL,
  `stories_body_html` mediumtext NOT NULL,
  `stories_btn_label` varchar(60) NOT NULL DEFAULT 'Discover Stories',
  `stories_btn_href` varchar(255) NOT NULL DEFAULT '#',
  `promo_jazz_tag` varchar(30) NOT NULL DEFAULT 'Explore',
  `promo_jazz_title` varchar(180) NOT NULL,
  `promo_jazz_body` varchar(220) NOT NULL,
  `promo_jazz_image_path` varchar(255) DEFAULT NULL,
  `promo_jazz_btn_label` varchar(60) NOT NULL DEFAULT 'Explore More',
  `promo_jazz_btn_href` varchar(255) NOT NULL DEFAULT '#',
  `promo_late_tag` varchar(30) NOT NULL DEFAULT 'Explore',
  `promo_late_title` varchar(180) NOT NULL,
  `promo_late_body` varchar(220) NOT NULL,
  `promo_late_image_path` varchar(255) DEFAULT NULL,
  `promo_late_btn_label` varchar(60) NOT NULL DEFAULT 'Explore More',
  `promo_late_btn_href` varchar(255) NOT NULL DEFAULT '#',
  `food_bg_word` varchar(120) NOT NULL DEFAULT 'FOOD FOOD FOOD FOOD FOOD FOOD',
  `food_title` varchar(80) NOT NULL DEFAULT 'YUMMY Experience',
  `food_subtitle` varchar(120) NOT NULL DEFAULT 'Where Haarlem comes to taste.',
  `food_body_html` mediumtext NOT NULL,
  `food_btn_label` varchar(60) NOT NULL DEFAULT 'Explore Restaurants',
  `food_btn_href` varchar(255) NOT NULL DEFAULT '#',
  `food_image_left_path` varchar(255) DEFAULT NULL,
  `food_image_right_path` varchar(255) DEFAULT NULL,
  `locations_title` varchar(80) NOT NULL DEFAULT 'Check locations',
  `locations_subtitle` varchar(120) NOT NULL DEFAULT 'Filter by Event Type',
  `locations_body_html` mediumtext NOT NULL,
  `locations_map_image_path` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `homepage_content`
--

INSERT INTO `homepage_content` (`id`, `hero_image_path`, `hero_kicker`, `hero_title`, `hero_subtitle`, `stats_days`, `stats_event_count`, `stats_venue_count_label`, `stats_image_left_path`, `stats_image_right_path`, `about_kicker`, `about_title`, `about_body_html`, `explore_kicker`, `explore_title`, `explore_body_html`, `explore_btn_label`, `explore_btn_href`, `explore_tile_a_mode`, `explore_tile_a_text`, `explore_tile_a_image_path`, `explore_tile_b_mode`, `explore_tile_b_text`, `explore_tile_b_image_path`, `explore_tile_c_mode`, `explore_tile_c_text`, `explore_tile_c_image_path`, `explore_tile_d_mode`, `explore_tile_d_text`, `explore_tile_d_image_path`, `history_image_path`, `history_kicker`, `history_title`, `history_body_html`, `history_btn_label`, `history_btn_href`, `stories_image_path`, `stories_kicker`, `stories_title`, `stories_body_html`, `stories_btn_label`, `stories_btn_href`, `promo_jazz_tag`, `promo_jazz_title`, `promo_jazz_body`, `promo_jazz_image_path`, `promo_jazz_btn_label`, `promo_jazz_btn_href`, `promo_late_tag`, `promo_late_title`, `promo_late_body`, `promo_late_image_path`, `promo_late_btn_label`, `promo_late_btn_href`, `food_bg_word`, `food_title`, `food_subtitle`, `food_body_html`, `food_btn_label`, `food_btn_href`, `food_image_left_path`, `food_image_right_path`, `locations_title`, `locations_subtitle`, `locations_body_html`, `locations_map_image_path`, `updated_at`) VALUES
(1, '/uploads/57a5a614b0b84910c475c17870a0f621.jpg', 'THE', 'Haarlem', 'FESTIVAL', 4, 5, '20+', NULL, NULL, 'About', 'Experience THE FESTIVAL in haarlem with best djs', '', 'Explore', '', '', 'Explore the locations', '#', 'image', NULL, NULL, 'text', NULL, NULL, 'text', NULL, NULL, 'image', NULL, NULL, NULL, 'Explore', 'Step Into Haarlem’s Rich Past', '', 'Explore History', '#', NULL, 'Explore', 'Hear the City Speak', '', 'Discover Stories', '#', 'Explore', '', '', NULL, 'Explore More', '#', 'Explore', '', '', NULL, 'Explore More', '#', 'FOOD FOOD FOOD FOOD FOOD FOOD', 'YUMMY Experience', 'Where Haarlem comes to taste.', '', 'Explore Restaurants', '#', NULL, NULL, 'Check locations', 'Filter by Event Type', '', NULL, '2026-02-17 20:29:35');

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
-- Indexes for table `homepage_content`
--
ALTER TABLE `homepage_content`
  ADD PRIMARY KEY (`id`);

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
