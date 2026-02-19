-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3306
-- Generation Time: Feb 19, 2026 at 09:47 AM
-- Server version: 12.1.2-MariaDB-ubu2404
-- PHP Version: 8.3.30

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
-- Table structure for table `chef`
--

CREATE TABLE `chef` (
  `id` int(11) NOT NULL,
  `yummy_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `chef`
--

INSERT INTO `chef` (`id`, `yummy_id`, `name`, `image`, `description`) VALUES
(1, 1, 'Chef Bart', 'roemer_chef.jpg', 'With a passion for honest, Dutch ingredients, Chef Bart creates dishes that feel like home but taste like luxury. His kitchen focuses on seasonal simplicity.'),
(2, 2, 'Jozua Jaring', 'ratatouille_chef.jpg', 'Jozua Jaring is chef and owner of Ratatouille Food & Wine in Haarlem. After working at several renowned restaurants, he opened Ratatouille in 2013. The restaurant offers creative, seasonal cuisine with signature dishes and carefully selected wines. In 2014, Ratatouille Food & Wine earned a Michelin star, praised for its modern, accessible approach and focus on what’s on the plate.'),
(3, 3, 'Mark Gratama', 'ml_chef.jpg', 'Mark Gratama combines classic French techniques with modern Dutch boldness. He ensures every course is a visual and tasteful surprise, constantly pushing the boundaries of fine dining.'),
(4, 4, 'Rick May', 'fris_chef.jpg', 'Rick May cooks with a philosophy of \"Fris\" (Fresh). He uses light, sour, and fresh flavors to create balanced and exciting menus that prioritize local produce.'),
(5, 5, 'Chef V. Green', 'vegas_chef.jpg', 'A pioneer in plant-based innovation, Chef V transforms humble local vegetables into culinary masterpieces. The kitchen believes in sustainable dining without compromising on rich, deep flavors.'),
(6, 6, 'The Brinkman Team', 'brinkman_chef.jpg', 'Led by a team of culinary experts, the kitchen is the heart of Haarlem’s market square, serving classic grand café dishes with a modern twist suitable for every palate.'),
(7, 7, 'Chef Pierre', 'toujours_chef.jpg', 'Bringing the streets of Paris to Haarlem, Chef Pierre focuses on seafood platters, steak tartare, and the perfect urban bistro vibe, ensuring every guest feels the French hospitality.');

-- --------------------------------------------------------

--
-- Table structure for table `cuisine`
--

CREATE TABLE `cuisine` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cuisine`
--

INSERT INTO `cuisine` (`id`, `name`) VALUES
(1, 'French'),
(2, 'Dutch'),
(3, 'European'),
(4, 'Seafood'),
(5, 'Vegan'),
(6, 'Modern');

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
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `yummy_id` int(11) DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `image_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `yummy_id`, `file_name`, `image_type`) VALUES
(1, NULL, 'home_hero_main.png', 'homepage_hero'),
(2, NULL, 'about_us_main.png', 'about_section'),
(3, 1, 'roemer_card.jpg', 'card_image'),
(4, 1, 'roemer_hero.jpg', 'hero_section_bg'),
(5, 1, 'roemer_session.jpg', 'sessions_timing_image'),
(6, 1, 'roemer_p1.jpg', 'pricing_section_img_1'),
(7, 1, 'roemer_p2.jpg', 'pricing_section_img_2'),
(8, 1, 'roemer_p3.jpg', 'pricing_section_img_3'),
(9, 1, 'roemer_ent.jpg', 'restaurant_entrance'),
(10, 1, 'roemer_int.jpg', 'interior_seating_area'),
(11, 1, 'roemer_dec.jpg', 'decoration'),
(12, 1, 'roemer_dish.jpg', 'dish'),
(13, 2, 'ratatouille_card.jpg', 'card_image'),
(14, 2, 'ratatouille_hero.jpg', 'hero_section_bg'),
(15, 2, 'ratatouille_session.jpg', 'sessions_timing_image'),
(16, 2, 'ratatouille_p1.jpg', 'pricing_section_img_1'),
(17, 2, 'ratatouille_p2.jpg', 'pricing_section_img_2'),
(18, 2, 'ratatouille_p3.jpg', 'pricing_section_img_3'),
(19, 2, 'ratatouille_ent.jpg', 'restaurant_entrance'),
(20, 2, 'ratatouille_int.jpg', 'interior_seating_area'),
(21, 2, 'ratatouille_dec.jpg', 'decoration'),
(22, 2, 'ratatouille_dish.jpg', 'dish'),
(23, 3, 'ml_card.jpg', 'card_image'),
(24, 3, 'ml_hero.jpg', 'hero_section_bg'),
(25, 3, 'ml_session.jpg', 'sessions_timing_image'),
(26, 3, 'ml_p1.jpg', 'pricing_section_img_1'),
(27, 3, 'ml_p2.jpg', 'pricing_section_img_2'),
(28, 3, 'ml_p3.jpg', 'pricing_section_img_3'),
(29, 3, 'ml_ent.jpg', 'restaurant_entrance'),
(30, 3, 'ml_int.jpg', 'interior_seating_area'),
(31, 3, 'ml_dec.jpg', 'decoration'),
(32, 3, 'ml_dish.jpg', 'dish'),
(33, 4, 'fris_card.jpg', 'card_image'),
(34, 4, 'fris_hero.jpg', 'hero_section_bg'),
(35, 4, 'fris_session.jpg', 'sessions_timing_image'),
(36, 4, 'fris_p1.jpg', 'pricing_section_img_1'),
(37, 4, 'fris_p2.jpg', 'pricing_section_img_2'),
(38, 4, 'fris_p3.jpg', 'pricing_section_img_3'),
(39, 4, 'fris_ent.jpg', 'restaurant_entrance'),
(40, 4, 'fris_int.jpg', 'interior_seating_area'),
(41, 4, 'fris_dec.jpg', 'decoration'),
(42, 4, 'fris_dish.jpg', 'dish'),
(43, 5, 'vegas_card.jpg', 'card_image'),
(44, 5, 'vegas_hero.jpg', 'hero_section_bg'),
(45, 5, 'vegas_session.jpg', 'sessions_timing_image'),
(46, 5, 'vegas_p1.jpg', 'pricing_section_img_1'),
(47, 5, 'vegas_p2.jpg', 'pricing_section_img_2'),
(48, 5, 'vegas_p3.jpg', 'pricing_section_img_3'),
(49, 5, 'vegas_ent.jpg', 'restaurant_entrance'),
(50, 5, 'vegas_int.jpg', 'interior_seating_area'),
(51, 5, 'vegas_dec.jpg', 'decoration'),
(52, 5, 'vegas_dish.jpg', 'dish'),
(53, 6, 'brinkman_card.jpg', 'card_image'),
(54, 6, 'brinkman_hero.jpg', 'hero_section_bg'),
(55, 6, 'brinkman_session.jpg', 'sessions_timing_image'),
(56, 6, 'brinkman_p1.jpg', 'pricing_section_img_1'),
(57, 6, 'brinkman_p2.jpg', 'pricing_section_img_2'),
(58, 6, 'brinkman_p3.jpg', 'pricing_section_img_3'),
(59, 6, 'brinkman_ent.jpg', 'restaurant_entrance'),
(60, 6, 'brinkman_int.jpg', 'interior_seating_area'),
(61, 6, 'brinkman_dec.jpg', 'decoration'),
(62, 6, 'brinkman_dish.jpg', 'dish'),
(63, 7, 'toujours_card.jpg', 'card_image'),
(64, 7, 'toujours_hero.jpg', 'hero_section_bg'),
(65, 7, 'toujours_session.jpg', 'sessions_timing_image'),
(66, 7, 'toujours_p1.jpg', 'pricing_section_img_1'),
(67, 7, 'toujours_p2.jpg', 'pricing_section_img_2'),
(68, 7, 'toujours_p3.jpg', 'pricing_section_img_3'),
(69, 7, 'toujours_ent.jpg', 'restaurant_entrance'),
(70, 7, 'toujours_int.jpg', 'interior_seating_area'),
(71, 7, 'toujours_dec.jpg', 'decoration'),
(72, 7, 'toujours_dish.jpg', 'dish');

-- --------------------------------------------------------

--
-- Table structure for table `session`
--

CREATE TABLE `session` (
  `id` int(11) NOT NULL,
  `yummy_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `duration` int(11) NOT NULL COMMENT 'Duration in minutes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `session`
--

INSERT INTO `session` (`id`, `yummy_id`, `start_time`, `end_time`, `duration`) VALUES
(1, 1, '18:00:00', '19:30:00', 90),
(2, 1, '19:30:00', '21:00:00', 90),
(3, 1, '21:00:00', '22:30:00', 90),
(4, 2, '17:00:00', '19:00:00', 120),
(5, 2, '19:00:00', '21:00:00', 120),
(6, 2, '21:00:00', '23:00:00', 120),
(7, 3, '17:00:00', '19:00:00', 120),
(8, 3, '19:00:00', '21:00:00', 120),
(9, 4, '17:30:00', '19:00:00', 90),
(10, 4, '19:00:00', '20:30:00', 90),
(11, 4, '20:30:00', '22:00:00', 90),
(12, 5, '17:00:00', '18:30:00', 90),
(13, 5, '18:30:00', '20:00:00', 90),
(14, 5, '20:00:00', '21:30:00', 90),
(15, 6, '16:30:00', '18:00:00', 90),
(16, 6, '18:00:00', '19:30:00', 90),
(17, 6, '19:30:00', '21:00:00', 90),
(18, 7, '17:30:00', '19:00:00', 90),
(19, 7, '19:00:00', '20:30:00', 90),
(20, 7, '20:30:00', '22:00:00', 90);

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

-- --------------------------------------------------------

--
-- Table structure for table `yummy`
--

CREATE TABLE `yummy` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `reduced_price` decimal(10,2) NOT NULL,
  `stars` int(11) NOT NULL DEFAULT 0,
  `seats` int(11) NOT NULL,
  `about_description` mediumtext NOT NULL,
  `chef_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `yummy`
--

INSERT INTO `yummy` (`id`, `name`, `address`, `price`, `reduced_price`, `stars`, `seats`, `about_description`, `chef_id`) VALUES
(1, 'Café de Roemer', 'Botermarkt 17, 2011 XL Haarlem', 35.00, 17.50, 4, 35, 'Experience fine dining at Café de Roemer.', 1),
(2, 'Ratatouille', 'Spaarne 96, 2011 CL Haarlem', 45.00, 22.50, 4, 52, 'Experience fine dining at Ratatouille.', 2),
(3, 'Restaurant ML', 'Kleine Houtstraat 70, 2011 DR Haarlem', 45.00, 22.50, 4, 60, 'Experience fine dining at Restaurant ML.', 3),
(4, 'Restaurant Fris', 'Twijnderslaan 7, 2012 BG Haarlem', 45.00, 22.50, 4, 45, 'Experience fine dining at Restaurant Fris.', 4),
(5, 'New Vegas', 'Koningstraat 5, 2011 TB Haarlem', 35.00, 17.50, 3, 36, 'Experience plant-based dining at New Vegas.', 5),
(6, 'Grand Cafe Brinkman', 'Grote Markt 13, 2011 RC Haarlem', 35.00, 17.50, 3, 100, 'Experience the atmosphere at Grand Cafe Brinkman.', 6),
(7, 'Urban Frenchy Bistro Toujours', 'Oude Groenmarkt 10-12, 2011 HL Haarlem', 35.00, 17.50, 3, 48, 'Experience the bistro style of Toujours.', 7);

-- --------------------------------------------------------

--
-- Table structure for table `yummy_cuisine`
--

CREATE TABLE `yummy_cuisine` (
  `cuisine_id` int(11) NOT NULL,
  `yummy_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `yummy_cuisine`
--

INSERT INTO `yummy_cuisine` (`cuisine_id`, `yummy_id`) VALUES
(2, 1),
(3, 1),
(4, 1),
(1, 2),
(3, 2),
(4, 2),
(2, 3),
(3, 3),
(4, 3),
(1, 4),
(2, 4),
(3, 4),
(5, 5),
(2, 6),
(3, 6),
(6, 6),
(2, 7),
(3, 7),
(4, 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chef`
--
ALTER TABLE `chef`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chef_yummy` (`yummy_id`);

--
-- Indexes for table `cuisine`
--
ALTER TABLE `cuisine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_content`
--
ALTER TABLE `homepage_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_images_yummy` (`yummy_id`);

--
-- Indexes for table `session`
--
ALTER TABLE `session`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session_yummy` (`yummy_id`);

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
-- Indexes for table `yummy`
--
ALTER TABLE `yummy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `yummy_cuisine`
--
ALTER TABLE `yummy_cuisine`
  ADD PRIMARY KEY (`cuisine_id`,`yummy_id`),
  ADD KEY `idx_yc_yummy` (`yummy_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chef`
--
ALTER TABLE `chef`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cuisine`
--
ALTER TABLE `cuisine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `session`
--
ALTER TABLE `session`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `yummy`
--
ALTER TABLE `yummy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
