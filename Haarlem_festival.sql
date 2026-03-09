it end-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3306
-- Generation Time: Mar 07, 2026 at 09:40 AM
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
-- Table structure for table `artists`
--

CREATE TABLE `artists` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artists`
--

INSERT INTO `artists` (`id`, `name`, `type`) VALUES
(14, 'Winnie de Poeh (4+)', 'Story'),
(15, 'Omdenken Podcast', 'Podcast'),
(16, 'The story of Buurderij Haarlem', 'Story'),
(17, 'Corrie voor kinderen', 'Story'),
(18, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'Story'),
(19, 'Het verhaal van de Oeserzwammerij', 'Story'),
(20, 'Flip Thinking Podcast', 'Podcast'),
(21, 'Meneer Anansi', 'Story'),
(22, 'Mister Anansi', 'Story'),
(23, 'Podcastlast Haarlem Special', 'Podcast'),
(24, 'De geschiedenis van familie ten Boom', 'Story'),
(25, 'The history of the Ten Boom Family', 'Story'),
(26, 'Winners of story telling competition, stories for Haarlem', 'Story');

-- --------------------------------------------------------

--
-- Table structure for table `chefs`
--

CREATE TABLE `chefs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chefs`
--

INSERT INTO `chefs` (`id`, `name`) VALUES
(1, 'Chef Bart'),
(2, 'Jozua Jaring'),
(3, 'Mark Gratama'),
(4, 'Rick May'),
(5, 'Chef V. Green'),
(6, 'The Brinkman Team'),
(7, 'Chef Pierre');

-- --------------------------------------------------------

--
-- Table structure for table `cuisines`
--

CREATE TABLE `cuisines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cuisines`
--

INSERT INTO `cuisines` (`id`, `name`) VALUES
(1, 'French'),
(2, 'Dutch'),
(3, 'European'),
(4, 'Seafood'),
(5, 'Vegan'),
(6, 'Modern');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `event_type_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_type_id`, `title`, `slug`, `description`, `hero_image`, `created_by`, `created_at`) VALUES
(1, 2, 'Café de Roemer', 'cafe-de-roemer', 'Experience fine dining at Café de Roemer.', 'roemer_hero.jpg', 1, '2026-03-01 22:07:45'),
(2, 2, 'Ratatouille', 'ratatouille', 'Experience fine dining at Ratatouille.', 'ratatouille_hero.jpg', 1, '2026-03-01 22:07:45'),
(3, 2, 'Restaurant ML', 'restaurant-ml', 'Experience fine dining at Restaurant ML.', 'ml_hero.jpg', 1, '2026-03-01 22:07:45'),
(4, 2, 'Restaurant Fris', 'restaurant-fris', 'Experience fine dining at Restaurant Fris.', 'fris_hero.jpg', 1, '2026-03-01 22:07:45'),
(5, 2, 'New Vegas', 'new-vegas', 'Experience plant-based dining at New Vegas.', 'vegas_hero.jpg', 1, '2026-03-01 22:07:45'),
(6, 2, 'Grand Cafe Brinkman', 'grand-cafe-brinkman', 'Experience the atmosphere at Grand Cafe Brinkman.', 'brinkman_hero.jpg', 1, '2026-03-01 22:07:45'),
(7, 2, 'Urban Frenchy Bistro Toujours', 'toujours', 'Experience the bistro style of Toujours.', 'toujours_hero.jpg', 1, '2026-03-01 22:07:45'),
(21, 4, 'Winnie de Poeh (4+)', 'winnie-de-poeh-4plus', 'Family storytelling session for children and families.', 'winnie_story_hero.jpg', 1, '2026-03-06 11:32:34'),
(22, 4, 'Omdenken Podcast', 'omdenken-podcast', 'Live podcast recording with audience.', 'omdenken_podcast_hero.jpg', 1, '2026-03-06 11:32:34'),
(23, 4, 'The story of Buurderij Haarlem', 'the-story-of-buurderij-haarlem', 'An impact story session connected to Haarlem community life.', 'buurderij_story_hero.jpg', 1, '2026-03-06 11:32:34'),
(24, 4, 'Corrie voor kinderen', 'corrie-voor-kinderen', 'A family-oriented storytelling event.', 'corrie_kids_hero.jpg', 1, '2026-03-06 11:32:34'),
(25, 4, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'winnaars-van-verhalenvertel-wedstrijd', 'Best-of storytelling event. The contest will be organized in June.', 'story_competition_nl_hero.jpg', 1, '2026-03-06 11:32:34'),
(26, 4, 'Het verhaal van de Oeserzwammerij', 'het-verhaal-van-de-oeserzwammerij', 'A story with impact session.', 'oeserzwammerij_hero.jpg', 1, '2026-03-06 11:32:34'),
(27, 4, 'Flip Thinking Podcast', 'flip-thinking-podcast', 'Live podcast recording with audience.', 'flip_thinking_hero.jpg', 1, '2026-03-06 11:32:34'),
(28, 4, 'Meneer Anansi', 'meneer-anansi', 'Storytelling session for the whole family.', 'meneer_anansi_hero.jpg', 1, '2026-03-06 11:32:34'),
(29, 4, 'Mister Anansi', 'mister-anansi', 'English family storytelling session.', 'mister_anansi_hero.jpg', 1, '2026-03-06 11:32:34'),
(30, 4, 'Podcastlast Haarlem Special', 'podcastlast-haarlem-special', 'Special live podcast session with audience.', 'podcastlast_special_hero.jpg', 1, '2026-03-06 11:32:34'),
(31, 4, 'De geschiedenis van familie ten Boom', 'de-geschiedenis-van-familie-ten-boom', 'Dutch historical story session with impact.', 'ten_boom_nl_hero.jpg', 1, '2026-03-06 11:32:34'),
(32, 4, 'The history of the Ten Boom Family', 'the-history-of-the-ten-boom-family', 'English historical story session with impact.', 'ten_boom_eng_hero.jpg', 1, '2026-03-06 11:32:34'),
(33, 4, 'Winners of story telling competition, stories for Haarlem', 'winners-of-story-telling-competition', 'English best-of storytelling event. The contest will be organized in June.', 'story_competition_eng_hero.jpg', 1, '2026-03-06 11:32:34');

-- --------------------------------------------------------

--
-- Table structure for table `event_types`
--

CREATE TABLE `event_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_types`
--

INSERT INTO `event_types` (`id`, `name`) VALUES
(3, 'Dance'),
(5, 'History'),
(1, 'Jazz'),
(4, 'Stories'),
(2, 'Yummy');

-- --------------------------------------------------------

--
-- Table structure for table `halls`
--

CREATE TABLE `halls` (
  `id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `capacity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `image_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `address`, `city`) VALUES
(1, 'Café de Roemer', 'Botermarkt 17, 2011 XL', 'Haarlem'),
(2, 'Ratatouille', 'Spaarne 96, 2011 CL', 'Haarlem'),
(3, 'Restaurant ML', 'Kleine Houtstraat 70, 2011 DR', 'Haarlem'),
(4, 'Restaurant Fris', 'Twijnderslaan 7, 2012 BG', 'Haarlem'),
(5, 'New Vegas', 'Koningstraat 5, 2011 TB', 'Haarlem'),
(6, 'Grand Cafe Brinkman', 'Grote Markt 13, 2011 RC', 'Haarlem'),
(7, 'Urban Frenchy Bistro Toujours', 'Oude Groenmarkt 10-12, 2011 HL', 'Haarlem'),
(13, 'Verhalenhuis Haarlem', 'van Egmondstraat 7, Haarlem-Noord', 'Haarlem'),
(14, 'De Schuur', 'Lange Begijnestraat 9, 2011 HH', 'Haarlem'),
(15, 'Kweekcafé', 'Kleverlaan 9, 2023 JC', 'Haarlem'),
(16, 'Corrie ten Boom huis', 'Barteljorisstraat 19', 'Haarlem'),
(17, 'Theater Elswout', 'Elswoutslaan 24-a, 2051 AE', 'Overveen');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `ticket_price_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `event_type_id` int(11) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `slug` varchar(200) DEFAULT NULL,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `event_id`, `event_type_id`, `title`, `slug`, `created_by`) VALUES
(17, NULL, 4, 'STORIES IN HAARLEM', 'stories', 1),
(18, 21, NULL, NULL, NULL, 1),
(19, 22, NULL, NULL, NULL, 1),
(20, 23, NULL, NULL, NULL, 1),
(21, 24, NULL, NULL, NULL, 1),
(22, 25, NULL, NULL, NULL, 1),
(23, 26, NULL, NULL, NULL, 1),
(24, 27, NULL, NULL, NULL, 1),
(25, 28, NULL, NULL, NULL, 1),
(26, 29, NULL, NULL, NULL, 1),
(27, 30, NULL, NULL, NULL, 1),
(28, 31, NULL, NULL, NULL, 1),
(29, 32, NULL, NULL, NULL, 1),
(30, 33, NULL, NULL, NULL, 1),
(33, NULL, NULL, 'Homepage CMS', 'home', 1);

-- --------------------------------------------------------

--
-- Table structure for table `page_sections`
--

CREATE TABLE `page_sections` (
  `id` int(11) NOT NULL,
  `page_id` int(11) NOT NULL,
  `section_type` varchar(100) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_sections`
--

INSERT INTO `page_sections` (`id`, `page_id`, `section_type`, `title`, `content`, `image_url`) VALUES
(82, 17, 'hero_banner', 'STORIES IN HAARLEM', 'Discover family stories, impact stories, and live podcast recordings across Haarlem during the festival weekend.', '/uploads/1217159c2bc7c1369997115ebba6d5e9.jpg'),
(83, 17, 'about_section', 'The Stories Experience', 'Stories in Haarlem lets visitors explore the city through spoken tales, family performances, live podcast recordings, and meaningful local stories in Dutch and English.', '/uploads/1ffc5b189dafd1e9c717229cb260e7f5.jpg'),
(84, 17, 'how_it_works', 'Step 1', 'Browse all Story events by day, language, and audience.', 'icon_search.png'),
(85, 17, 'how_it_works', 'Step 2', 'Choose the session that fits your schedule.', 'icon_clock.png'),
(86, 17, 'how_it_works', 'Step 3', 'Reserve your seat and enjoy Stories in Haarlem.', 'icon_reserve.png'),
(87, 17, 'story_cards', NULL, NULL, NULL),
(88, 18, 'hero', NULL, NULL, NULL),
(89, 19, 'hero', NULL, NULL, NULL),
(90, 20, 'hero', NULL, NULL, NULL),
(91, 21, 'hero', NULL, NULL, NULL),
(92, 22, 'hero', NULL, NULL, NULL),
(93, 23, 'hero', NULL, NULL, NULL),
(94, 24, 'hero', NULL, NULL, NULL),
(95, 25, 'hero', NULL, NULL, NULL),
(96, 26, 'hero', NULL, NULL, NULL),
(97, 27, 'hero', NULL, NULL, NULL),
(98, 28, 'hero', NULL, NULL, NULL),
(99, 29, 'hero', NULL, NULL, NULL),
(100, 30, 'hero', NULL, NULL, NULL),
(103, 18, 'about_us', 'About us', 'Family storytelling session for children and families.', 'winnie_story_hero.jpg'),
(104, 19, 'about_us', 'About us', 'Live podcast recording with audience.', 'omdenken_podcast_hero.jpg'),
(105, 20, 'about_us', 'About us', 'An impact story session connected to Haarlem community life.', 'buurderij_story_hero.jpg'),
(106, 21, 'about_us', 'About us', 'A family-oriented storytelling event.', 'corrie_kids_hero.jpg'),
(107, 22, 'about_us', 'About us', 'Best-of storytelling event. The contest will be organized in June.', 'story_competition_nl_hero.jpg'),
(108, 23, 'about_us', 'About us', 'A story with impact session.', 'oeserzwammerij_hero.jpg'),
(109, 24, 'about_us', 'About us', 'Live podcast recording with audience.', 'flip_thinking_hero.jpg'),
(110, 25, 'about_us', 'About us', 'Storytelling session for the whole family.', 'meneer_anansi_hero.jpg'),
(111, 26, 'about_us', 'About us', 'English family storytelling session.', 'mister_anansi_hero.jpg'),
(112, 27, 'about_us', 'About us', 'Special live podcast session with audience.', 'podcastlast_special_hero.jpg'),
(113, 28, 'about_us', 'About us', 'Dutch historical story session with impact.', 'ten_boom_nl_hero.jpg'),
(114, 29, 'about_us', 'About us', 'English historical story session with impact.', 'ten_boom_eng_hero.jpg'),
(115, 30, 'about_us', 'About us', 'English best-of storytelling event. The contest will be organized in June.', 'story_competition_eng_hero.jpg'),
(118, 18, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(119, 19, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(120, 20, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(121, 21, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(122, 22, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(123, 23, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(124, 24, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(125, 25, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(126, 26, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(127, 27, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(128, 28, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(129, 29, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(130, 30, 'sessions_timing', 'Sessions & Timing', 'Check available sessions below for date, time, language, and booking details.', NULL),
(133, 18, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(134, 19, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(135, 20, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(136, 21, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(137, 22, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(138, 23, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(139, 24, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(140, 25, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(141, 26, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(142, 27, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(143, 28, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(144, 29, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(145, 30, 'pricing', 'Available Tickets & Pricing', 'People with the HaarlemPas will get a 25% on entry fees of the Stories in Haarlem events.\n\nSome activities are priced \'pay as you like\', we aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. We do want to encourage visitors to donate based on how they valued the experience. They do have to make a reservation to guarantee entry.', NULL),
(148, 18, 'gallery', 'Gallery', NULL, NULL),
(149, 19, 'gallery', 'Gallery', NULL, NULL),
(150, 20, 'gallery', 'Gallery', NULL, NULL),
(151, 21, 'gallery', 'Gallery', NULL, NULL),
(152, 22, 'gallery', 'Gallery', NULL, NULL),
(153, 23, 'gallery', 'Gallery', NULL, NULL),
(154, 24, 'gallery', 'Gallery', NULL, NULL),
(155, 25, 'gallery', 'Gallery', NULL, NULL),
(156, 26, 'gallery', 'Gallery', NULL, NULL),
(157, 27, 'gallery', 'Gallery', NULL, NULL),
(158, 28, 'gallery', 'Gallery', NULL, NULL),
(159, 29, 'gallery', 'Gallery', NULL, NULL),
(160, 30, 'gallery', 'Gallery', NULL, NULL),
(326, 33, 'hero', 'Experience Haarlem', '{\"kicker\": \"Haarlem Festival\", \"subtitle\": \"Four days of music, taste, stories, dance, and history in the heart of the city\"}', '/assets/media/festival_hero.jpg'),
(327, 33, 'stats', '20+', '{\"days\": 4, \"eventCount\": 45, \"imageLeftPath\": \"/assets/media/festival_city.jpg\", \"imageRightPath\": \"/assets/media/festival_crowd.jpg\"}', NULL),
(328, 33, 'about', 'Discover the spirit of Haarlem Festival', '{\"kicker\": \"About\", \"bodyHtml\": \"<p>Haarlem Festival transforms the city into a shared stage for culture, creativity, and connection. Over four vibrant days, visitors can experience live music, exceptional dining, storytelling, dance, and history in some of Haarlem\'s most remarkable locations.</p><p>Each programme invites you to explore the city in a different way ? through atmosphere, flavour, movement, memory, and performance. Together, these experiences create a festival that feels both local and unforgettable.</p>\"}', NULL),
(329, 33, 'explore', 'See the city<br>through every festival experience', '{\"kicker\": \"Explore\", \"bodyHtml\": \"<p>From historic spaces and intimate venues to lively restaurants and evening performances, the festival invites you to discover Haarlem from many perspectives. Build your own route and enjoy a programme that moves with your curiosity.</p>\", \"buttonLabel\": \"Explore the locations\", \"buttonHref\": \"/locations\"}', NULL),
(330, 33, 'explore_tile_a', 'image', 'Live moments in unforgettable locations', '/assets/media/festival_music.jpg'),
(331, 33, 'explore_tile_b', 'text', 'Wander through Haarlem and encounter performances, flavours, and stories in places that reveal the city\'s unique character.', NULL),
(332, 33, 'explore_tile_c', 'text', 'Create your own festival rhythm: a historical walk by day, dinner at dusk, and music or dance after dark.', NULL),
(333, 33, 'explore_tile_d', 'image', 'Culture, atmosphere, and discovery', '/assets/media/festival_food.jpg'),
(334, 33, 'history', 'Step into Haarlem\'s past', '{\"kicker\": \"Explore\", \"bodyHtml\": \"<p>Discover the people, places, and events that shaped Haarlem. Through guided experiences and remarkable locations, the History programme offers a thoughtful journey into the city\'s rich and layered past.</p>\", \"buttonLabel\": \"Explore History\", \"buttonHref\": \"/history\"}', '/assets/media/festival_city.jpg'),
(335, 33, 'stories', 'Stories that connect the city', '{\"kicker\": \"Explore\", \"bodyHtml\": \"<p>Stories in Haarlem brings together imagination, memory, and voice. From family performances to powerful personal narratives, each session offers a different way to listen, reflect, and connect with the city and with one another.</p>\", \"buttonLabel\": \"Discover Stories\", \"buttonHref\": \"/events/stories\"}', '/assets/media/mr anasi sotry teller no texts.png'),
(336, 33, 'promo_jazz', 'Let Haarlem Jazz set the tone', '{\"tag\": \"Explore\", \"body\": \"Enjoy a programme filled with atmosphere, improvisation, and live energy as jazz musicians bring Haarlem\'s venues and evenings to life.\", \"buttonLabel\": \"Explore More\", \"buttonHref\": \"/jazz\"}', '/assets/media/festival_music.jpg'),
(337, 33, 'promo_late', 'Discover movement after dark', '{\"tag\": \"Explore\", \"body\": \"From expressive performances to vibrant late-night energy, the Dance programme invites you to experience Haarlem through rhythm, movement, and presence.\", \"buttonLabel\": \"Explore More\", \"buttonHref\": \"/dance\"}', '/assets/media/festival_art.jpg'),
(338, 33, 'food', 'Yummy Experience', '{\"bgWord\": \"FOOD FOOD FOOD FOOD FOOD FOOD\", \"subtitle\": \"Taste the creative side of Haarlem\", \"bodyHtml\": \"<p>The Yummy Experience celebrates Haarlem through flavour. Discover special menus, inviting restaurants, and memorable dining moments that showcase the city\'s culinary scene during the festival.</p>\", \"buttonLabel\": \"Explore Restaurants\", \"buttonHref\": \"/yummy\", \"imageLeftPath\": \"/assets/media/festival_food.jpg\", \"imageRightPath\": \"/assets/media/festival_family.jpg\"}', NULL),
(339, 33, 'locations', 'Check locations', '{\"subtitle\": \"Filter by Event Type\", \"filterTitle\": \"Filter by Event Type\", \"filterHelp\": \"Select the experiences you would like to explore across Haarlem\", \"filterShowAllLabel\": \"Show all events\", \"filterFoodLabel\": \"?? Food\", \"filterMusicLabel\": \"?? Music\", \"filterJazzLabel\": \"?? Jazz\", \"filterStoryLabel\": \"?? Story Telling\", \"filterHistoryLabel\": \"?? History\", \"filterDanceLabel\": \"?? Dance\", \"bodyHtml\": \"<p>Festival events take place throughout Haarlem in theatres, restaurants, churches, historic buildings, and public spaces. Use the filters to discover where each programme happens and create your own route through the city.</p>\"}', '/assets/media/festival_city.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','successful','failed') DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `hall_id` int(11) DEFAULT NULL,
  `chef_id` int(11) DEFAULT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `language` varchar(100) DEFAULT NULL,
  `total_seats` int(11) NOT NULL,
  `available_seats` int(11) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `event_id`, `location_id`, `hall_id`, `chef_id`, `session_date`, `start_time`, `end_time`, `language`, `total_seats`, `available_seats`, `remarks`, `created_at`) VALUES
(16, 21, 13, NULL, NULL, '2026-06-25', '16:00:00', '17:00:00', 'NL', 80, 80, 'Age 4+. Type: stories for the whole family.', '2026-03-06 11:32:34'),
(17, 22, 14, NULL, NULL, '2026-06-25', '19:00:00', '20:15:00', 'NL', 120, 120, 'Age 16+. Type: recording podcast with audience.', '2026-03-06 11:32:34'),
(18, 23, 15, NULL, NULL, '2026-06-25', '20:30:00', '21:45:00', 'ENG', 60, 60, 'Age 16+. Type: stories with impact. Pay as you like.', '2026-03-06 11:32:34'),
(19, 24, 16, NULL, NULL, '2026-06-26', '16:00:00', '17:00:00', 'NL', 70, 70, 'Age 10+. Type: stories for the whole family. Pay as you like.', '2026-03-06 11:32:34'),
(20, 25, 13, NULL, NULL, '2026-06-26', '19:00:00', '20:30:00', 'NL', 80, 80, 'Age 12+. Type: best of. The contest will be organized in June.', '2026-03-06 11:32:34'),
(21, 26, 15, NULL, NULL, '2026-06-26', '19:00:00', '20:15:00', 'NL', 60, 60, 'Age 16+. Type: stories with impact. Pay as you like.', '2026-03-06 11:32:34'),
(22, 27, 14, NULL, NULL, '2026-06-26', '20:30:00', '21:45:00', 'ENG', 120, 120, 'Age 16+. Type: recording podcast with audience.', '2026-03-06 11:32:34'),
(23, 28, 17, NULL, NULL, '2026-06-27', '10:00:00', '11:00:00', 'NL', 90, 90, 'Age 2-102. Type: stories for the whole family.', '2026-03-06 11:32:34'),
(24, 29, 17, NULL, NULL, '2026-06-27', '15:00:00', '16:00:00', 'ENG', 90, 90, 'Age 2-102. Type: stories for the whole family.', '2026-03-06 11:32:34'),
(25, 30, 14, NULL, NULL, '2026-06-27', '14:00:00', '15:15:00', 'NL', 120, 120, 'Age 12+. Type: recording podcast with audience.', '2026-03-06 11:32:34'),
(26, 31, 16, NULL, NULL, '2026-06-27', '13:00:00', '14:30:00', 'NL', 70, 70, 'Age 12+. Type: stories with impact. Pay as you like.', '2026-03-06 11:32:34'),
(27, 29, 17, NULL, NULL, '2026-06-28', '10:00:00', '11:00:00', 'ENG', 90, 90, 'Age 2-102. Type: stories for the whole family.', '2026-03-06 11:32:34'),
(28, 28, 17, NULL, NULL, '2026-06-28', '15:00:00', '16:00:00', 'NL', 90, 90, 'Age 2-102. Type: stories for the whole family.', '2026-03-06 11:32:34'),
(29, 32, 16, NULL, NULL, '2026-06-28', '13:00:00', '14:30:00', 'ENG', 70, 70, 'Age 12+. Type: stories with impact. Pay as you like.', '2026-03-06 11:32:34'),
(30, 33, 13, NULL, NULL, '2026-06-28', '16:00:00', '17:30:00', 'ENG', 80, 80, 'Age 12+. Type: best of. The contest will be organized in June.', '2026-03-06 11:32:34');

-- --------------------------------------------------------

--
-- Table structure for table `session_artists`
--

CREATE TABLE `session_artists` (
  `session_id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `session_artists`
--

INSERT INTO `session_artists` (`session_id`, `artist_id`) VALUES
(16, 14),
(17, 15),
(18, 16),
(19, 17),
(20, 18),
(21, 19),
(22, 20),
(23, 21),
(28, 21),
(24, 22),
(27, 22),
(25, 23),
(26, 24),
(29, 25),
(30, 26);

-- --------------------------------------------------------

--
-- Table structure for table `ticket_prices`
--

CREATE TABLE `ticket_prices` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `ticket_type_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_prices`
--

INSERT INTO `ticket_prices` (`id`, `session_id`, `ticket_type_id`, `price`, `discount`) VALUES
(2, 16, 1, 6.00, 0.00),
(3, 17, 1, 12.50, 0.00),
(4, 18, 1, 0.00, 0.00),
(5, 19, 1, 0.00, 0.00),
(6, 20, 1, 12.50, 0.00),
(7, 21, 1, 0.00, 0.00),
(8, 22, 1, 12.50, 0.00),
(9, 23, 1, 10.00, 0.00),
(10, 28, 1, 10.00, 0.00),
(11, 24, 1, 10.00, 0.00),
(12, 27, 1, 10.00, 0.00),
(13, 25, 1, 12.50, 0.00),
(14, 26, 1, 0.00, 0.00),
(15, 29, 1, 0.00, 0.00),
(16, 30, 1, 12.50, 0.00),
(17, 23, 2, 5.00, 0.00),
(18, 28, 2, 5.00, 0.00),
(19, 24, 2, 5.00, 0.00),
(20, 27, 2, 5.00, 0.00),
(21, 16, 2, 3.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `ticket_types`
--

CREATE TABLE `ticket_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_all_access` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_types`
--

INSERT INTO `ticket_types` (`id`, `name`, `is_all_access`) VALUES
(1, 'Regular', 0),
(2, 'Reduced (Kids U12)', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('admin','visitor','customer','employee') NOT NULL DEFAULT 'visitor',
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `name`, `email`, `password_hash`, `phone`, `address`, `reset_token_hash`, `reset_expires_at`, `created_at`, `email_verified_at`, `email_verify_token_hash`, `email_verify_expires_at`) VALUES
(1, 'admin', 'Odunayo Ajakaye', 'odunayoajakaye00@gmail.com', '$2y$12$LQUldirJIbahapb5nNZFZuSMDecdTLF/jSmfyA4UKh0T8IICqq6ii', '0685508980', 'Lakkade 156', NULL, NULL, '2026-02-11 20:28:09', '2026-02-11 20:28:47', NULL, NULL),
(2, 'visitor', 'Nikita Bratus', 'nikita@gmail.com', '$2y$12$rVWlPMLfyWnYEPkJrAFS5.QSIPUVW4HmlqrwX0cAIe9H.ZtojLgUa', '0987458575', 'kiki 66', NULL, NULL, '2026-02-11 21:02:56', '2026-02-11 21:02:56', NULL, NULL),
(3, 'admin', 'Kawtar Goodwill', 'goodwill@gmail.com', '$2y$12$ml9/4f9wViqUetCK5vVKxupOqjfZ0msT6oF3zi2j3/6htKtfoEmEO', '98587767676576', 'kiki 78', NULL, NULL, '2026-02-11 21:04:00', '2026-02-11 21:04:00', NULL, NULL),
(4, 'visitor', 'Zakhar Zikary', 'zakhar@gmail.com', '$2y$12$LJIKoJzVJA2gcTpTGALBeu5Ovd7qI1XT9yilJdd.sYdOwkAMH6dwi', '9876554444343', 'lalaland 66', NULL, NULL, '2026-02-11 21:05:13', '2026-02-11 21:05:13', NULL, NULL),
(5, 'visitor', 'Kosisochukwu Ibadun', '733639@student.inholland.nl', '$2y$12$HU.mDMP889/gOWWSgnvM4urnYa1EG9lCvKot1Dc/JNnycAzBv5mHC', '0976455646464', 'lalaland 76', NULL, NULL, '2026-02-11 21:06:31', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `yummy_cuisines`
--

CREATE TABLE `yummy_cuisines` (
  `cuisine_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chefs`
--
ALTER TABLE `chefs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cuisines`
--
ALTER TABLE `cuisines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_event_slug` (`slug`),
  ADD KEY `fk_event_type` (`event_type_id`),
  ADD KEY `fk_event_created_by` (`created_by`);

--
-- Indexes for table `event_types`
--
ALTER TABLE `event_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_event_type_name` (`name`);

--
-- Indexes for table `halls`
--
ALTER TABLE `halls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hall_location` (`location_id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_images_event` (`event_id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_oi_order` (`order_id`),
  ADD KEY `fk_oi_ticket_price` (`ticket_price_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_page_slug` (`slug`),
  ADD KEY `fk_page_event` (`event_id`),
  ADD KEY `fk_page_event_type` (`event_type_id`),
  ADD KEY `fk_page_user` (`created_by`);

--
-- Indexes for table `page_sections`
--
ALTER TABLE `page_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_section_page` (`page_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payment_order` (`order_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_session_event` (`event_id`),
  ADD KEY `fk_session_location` (`location_id`),
  ADD KEY `fk_session_hall` (`hall_id`),
  ADD KEY `fk_session_chef` (`chef_id`);

--
-- Indexes for table `session_artists`
--
ALTER TABLE `session_artists`
  ADD PRIMARY KEY (`session_id`,`artist_id`),
  ADD KEY `fk_sa_artist` (`artist_id`);

--
-- Indexes for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tp_session` (`session_id`),
  ADD KEY `fk_tp_ticket_type` (`ticket_type_id`);

--
-- Indexes for table `ticket_types`
--
ALTER TABLE `ticket_types`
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
-- Indexes for table `yummy_cuisines`
--
ALTER TABLE `yummy_cuisines`
  ADD PRIMARY KEY (`cuisine_id`,`event_id`),
  ADD KEY `yc_event` (`event_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artists`
--
ALTER TABLE `artists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `chefs`
--
ALTER TABLE `chefs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cuisines`
--
ALTER TABLE `cuisines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `event_types`
--
ALTER TABLE `event_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `halls`
--
ALTER TABLE `halls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=340;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `ticket_types`
--
ALTER TABLE `ticket_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_event_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`);

--
-- Constraints for table `halls`
--
ALTER TABLE `halls`
  ADD CONSTRAINT `fk_hall_location` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `fk_images_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_oi_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_oi_ticket_price` FOREIGN KEY (`ticket_price_id`) REFERENCES `ticket_prices` (`id`);

--
-- Constraints for table `pages`
--
ALTER TABLE `pages`
  ADD CONSTRAINT `fk_page_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_page_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_page_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `page_sections`
--
ALTER TABLE `page_sections`
  ADD CONSTRAINT `fk_section_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payment_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `fk_session_chef` FOREIGN KEY (`chef_id`) REFERENCES `chefs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_session_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_session_hall` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_session_location` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`);

--
-- Constraints for table `session_artists`
--
ALTER TABLE `session_artists`
  ADD CONSTRAINT `fk_sa_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sa_session` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  ADD CONSTRAINT `fk_tp_session` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tp_ticket_type` FOREIGN KEY (`ticket_type_id`) REFERENCES `ticket_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `yummy_cuisines`
--
ALTER TABLE `yummy_cuisines`
  ADD CONSTRAINT `yc_cuisine` FOREIGN KEY (`cuisine_id`) REFERENCES `cuisines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `yc_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
