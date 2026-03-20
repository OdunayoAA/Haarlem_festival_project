-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3308
-- Generation Time: Mar 18, 2026 at 06:35 PM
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
-- Table structure for table `artists`
--

CREATE TABLE `artists` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `artists`
--

INSERT INTO `artists` (`id`, `name`, `type`, `slug`, `image_url`, `short_description`) VALUES
(1, 'Gare du Nord', 'Band', NULL, NULL, NULL),
(2, 'Winnie de Poeh (4+)', 'Story', NULL, NULL, NULL),
(3, 'Omdenken Podcast', 'Podcast', NULL, NULL, NULL),
(4, 'The story of Buurderij Haarlem', 'Story', NULL, NULL, NULL),
(5, 'Corrie voor kinderen', 'Story', NULL, NULL, NULL),
(6, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'Story', NULL, NULL, NULL),
(7, 'Het verhaal van de Oeserzwammerij', 'Story', NULL, NULL, NULL),
(8, 'Flip Thinking Podcast', 'Podcast', NULL, NULL, NULL),
(9, 'Meneer Anansi', 'Story', NULL, NULL, NULL),
(10, 'Mister Anansi', 'Story', NULL, NULL, NULL),
(11, 'Podcastlast Haarlem Special', 'Podcast', NULL, NULL, NULL),
(12, 'De geschiedenis van familie ten Boom', 'Story', NULL, NULL, NULL),
(13, 'The history of the Ten Boom Family', 'Story', NULL, NULL, NULL),
(14, 'Winners of story telling competition, stories for Haarlem', 'Story', NULL, NULL, NULL),
(15, 'Nicky Romero', 'DJ', 'nicky-romero', '/assets/dance/artists/nicky-romero.png', 'Dutch DJ and producer known for energetic EDM tracks, melodic hooks, and global festival performances.'),
(16, 'Afrojack', 'DJ', 'afrojack', '/assets/dance/artists/afrojack.png', 'Dutch DJ and producer known for electronic hits, collaborations, and powerful festival performances.'),
(17, 'Armin van Buuren', 'DJ', 'armin-van-buuren', '/assets/dance/artists/armin-van-buuren.png', 'Dutch DJ and producer known for trance, festival anthems, and global live performances.'),
(18, 'Tiësto', 'DJ', 'tiesto', '/assets/dance/artists/tiesto.png', 'Dutch DJ and producer famous for headline festival sets, electronic hits, and international influence.'),
(19, 'Hardwell', 'DJ', 'hardwell', '/assets/dance/artists/hardwell.png', 'Dutch DJ and producer recognized for powerful big-room sound, energetic live shows, and major festival appearances.'),
(20, 'Martin Garrix', 'DJ', 'martin-garrix', '/assets/dance/artists/martin-garrix.png', 'Dutch DJ and producer known for chart-topping EDM tracks, festival performances, and a global fan base.'),
(21, 'Karsu', 'Artist', 'karsu', '/assets/jazz/artists/karsu-card.png', 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.'),
(22, 'Evolve', 'Band', 'evolve', '/assets/jazz/artists/evolve-card.png', 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.'),
(23, 'Gumbo Kings', 'Band', 'gumbo-kings', '/assets/jazz/artists/gumbo-kings-card.png', 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.'),
(24, 'Wicked Jazz Sounds', 'Collective', 'wicked-jazz-sounds', '/assets/jazz/artists/wicked-jazz-sounds-card.png', 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.'),
(25, 'Eric Vloeimans & Hotspot', 'Band', 'eric-vloeimans-hotspot', '/assets/jazz/artists/eric-vloeimans-hotspot-card.png', 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.'),
(26, 'Myles Sanko', 'Artist', 'myles-sanko', '/assets/jazz/artists/myles-sanko-card.png', 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.'),
(27, 'The Nordanians', 'Band', 'the-nordanians', '/assets/jazz/artists/the-nordanians-card.png', 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.');

-- --------------------------------------------------------

--
-- Table structure for table `artist_albums`
--

CREATE TABLE `artist_albums` (
  `id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `release_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `listen_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `button_text` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `artist_albums`
--

INSERT INTO `artist_albums` (`id`, `artist_id`, `title`, `release_date`, `description`, `cover_image`, `listen_url`, `sort_order`, `button_text`) VALUES
(1, 1, 'Sex ‘‘n’’ Jazz', '2007-05-04', 'Seductive groove-jazz classic.', 'sex-n-jazz.png', 'https://example.com/sex-n-jazz', 1, 'LISTEN NOW'),
(2, 1, 'Lilywhite Soul', '2011-09-16', 'Velvet lounge-soul shimmer.', 'lily.png', 'https://example.com/lilywhite-soul', 2, 'LISTEN NOW'),
(3, 21, 'Karsu Live in Haarlem', '2026-07-01', 'Sample album entry for local CMS testing.', 'karsu-album-1.png', 'https://example.com/karsu-live-in-haarlem', 1, 'LISTEN NOW'),
(4, 22, 'Evolve After Dark', '2026-07-01', 'Sample album entry for local CMS testing.', 'evolve-album-1.png', 'https://example.com/evolve-after-dark', 1, 'LISTEN NOW'),
(5, 23, 'Gumbo Kings Festival Session', '2026-07-01', 'Sample album entry for local CMS testing.', 'gumbo-kings-album-1.png', 'https://example.com/gumbo-kings-festival-session', 1, 'LISTEN NOW'),
(6, 24, 'Wicked Jazz Nights', '2026-07-01', 'Sample album entry for local CMS testing.', 'wicked-jazz-sounds-album-1.png', 'https://example.com/wicked-jazz-nights', 1, 'LISTEN NOW'),
(7, 25, 'Hotspot Live Set', '2026-07-01', 'Sample album entry for local CMS testing.', 'eric-vloeimans-hotspot-album-1.png', 'https://example.com/hotspot-live-set', 1, 'LISTEN NOW'),
(8, 26, 'Soul in Summer', '2026-07-01', 'Sample album entry for local CMS testing.', 'myles-sanko-album-1.png', 'https://example.com/soul-in-summer', 1, 'LISTEN NOW'),
(9, 27, 'Nordanians On Stage', '2026-07-01', 'Sample album entry for local CMS testing.', 'the-nordanians-album-1.png', 'https://example.com/nordanians-on-stage', 1, 'LISTEN NOW');

-- --------------------------------------------------------

--
-- Table structure for table `chefs`
--

CREATE TABLE `chefs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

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
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `promo_video_url` varchar(255) DEFAULT NULL,
  `promo_video_thumbnail` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_type_id`, `title`, `slug`, `description`, `hero_image`, `created_by`, `created_at`, `promo_video_url`, `promo_video_thumbnail`) VALUES
(1, 2, 'Café de Roemer', 'cafe-de-roemer', 'Experience fine dining at Café de Roemer.', 'roemer_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(2, 2, 'Ratatouille', 'ratatouille', 'Experience fine dining at Ratatouille.', 'ratatouille_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(3, 2, 'Restaurant ML', 'restaurant-ml', 'Experience fine dining at Restaurant ML.', 'ml_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(4, 2, 'Restaurant Fris', 'restaurant-fris', 'Experience fine dining at Restaurant Fris.', 'fris_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(5, 2, 'New Vegas', 'new-vegas', 'Experience plant-based dining at New Vegas.', 'vegas_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(6, 2, 'Grand Cafe Brinkman', 'grand-cafe-brinkman', 'Experience the atmosphere at Grand Cafe Brinkman.', 'brinkman_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(7, 2, 'Urban Frenchy Bistro Toujours', 'toujours', 'Experience the bistro style of Toujours.', 'toujours_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(8, 1, 'Gare du Nord', 'gare-du-nord', 'Gare du Nord brings a bold mix of groove, soul and jazz energy to Haarlem, creating a live experience that feels both classic and electric.', 'gare-du-nord-card.png', 1, '2026-03-09 12:34:04', NULL, NULL),
(9, 4, 'Winnie de Poeh (4+)', 'winnie-de-poeh-4plus', '', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(10, 4, 'Omdenken Podcast', 'omdenken-podcast', 'Live podcast recording with audience.', 'omdenken_podcast_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(11, 4, 'The story of Buurderij Haarlem', 'the-story-of-buurderij-haarlem', 'An impact story session connected to Haarlem community life.', 'buurderij_story_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(12, 4, 'Corrie voor kinderen', 'corrie-voor-kinderen', 'A family-oriented storytelling event.', 'corrie_kids_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(13, 4, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'winnaars-van-verhalenvertel-wedstrijd', 'Best-of storytelling event. The contest will be organized in June.', 'story_competition_nl_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(14, 4, 'Het verhaal van de Oeserzwammerij', 'het-verhaal-van-de-oeserzwammerij', 'A story with impact session.', 'oeserzwammerij_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(15, 4, 'Flip Thinking Podcast', 'flip-thinking-podcast', 'Live podcast recording with audience.', 'flip_thinking_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(16, 4, 'Meneer Anansi', 'meneer-anansi', 'Storytelling session for the whole family.', 'meneer_anansi_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(17, 4, 'Mister Anansi', 'mister-anansi', 'English family storytelling session.', 'mister_anansi_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(18, 4, 'Podcastlast Haarlem Special', 'podcastlast-haarlem-special', 'Special live podcast session with audience.', 'podcastlast_special_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(19, 4, 'De geschiedenis van familie ten Boom', 'de-geschiedenis-van-familie-ten-boom', 'Dutch historical story session with impact.', 'ten_boom_nl_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(20, 4, 'The history of the Ten Boom Family', 'the-history-of-the-ten-boom-family', 'English historical story session with impact.', 'ten_boom_eng_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(21, 4, 'Winners of story telling competition, stories for Haarlem', 'winners-of-story-telling-competition', 'English best-of storytelling event. The contest will be organized in June.', 'story_competition_eng_hero.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(22, 3, 'Nicky Romero / Afrojack', 'nicky-romero-afrojack', 'A high-energy back2back dance set.', '/assets/dance/events/nicky-romero-afrojack.jpg', 1, '2026-03-11 18:11:15', NULL, NULL),
(23, 3, 'Tiësto', 'tiesto-live', 'A major Tiësto headline set.', '/assets/dance/events/tiesto.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(24, 3, 'Martin Garrix', 'martin-garrix-live', 'A Martin Garrix festival performance.', '/assets/dance/events/martin-garrix.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(25, 3, 'Armin van Buuren', 'armin-van-buuren-live', 'A trance-driven Armin van Buuren live set.', '/assets/dance/events/armin-van-buuren.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(26, 3, 'Hardwell', 'hardwell-live', 'A Hardwell mainstage performance.', '/assets/dance/events/hardwell.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(27, 3, 'Hardwell / Martin Garrix / Armin van Buuren', 'hardwell-martin-garrix-armin-van-buuren', 'A multi-DJ daytime dance event.', '/assets/dance/events/hardwell-martin-garrix-armin.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(28, 3, 'Afrojack / Tiësto / Nicky Romero', 'afrojack-tiesto-nicky-romero', 'A closing multi-DJ experience.', '/assets/dance/events/afrojack-tiesto-nicky-romero.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(29, 1, 'Karsu', 'karsu', 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.', 'karsu-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(30, 1, 'Evolve', 'evolve', 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.', 'evolve-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(31, 1, 'Gumbo Kings', 'gumbo-kings', 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.', 'gumbo-kings-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(32, 1, 'Wicked Jazz Sounds', 'wicked-jazz-sounds', 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.', 'wicked-jazz-sounds-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(33, 1, 'Eric Vloeimans & Hotspot', 'eric-vloeimans-hotspot', 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.', 'eric-vloeimans-hotspot-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(34, 1, 'Myles Sanko', 'myles-sanko', 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.', 'myles-sanko-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(35, 1, 'The Nordanians', 'the-nordanians', 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.', 'the-nordanians-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(36, 5, 'Church of St. Bavo', 'church-of-st-bavo', 'The Gothic Heart of Haarlem', 'Hero-Image_Church_of_St.Bavo.jpg', 5, '2026-03-15 08:50:25', NULL, NULL),
(37, 5, 'Grote Markt', 'grote-markt', 'The Historic Center', 'Grote_Markt_History_Landing_Page.png', 5, '2026-03-15 08:50:25', NULL, NULL),
(38, 5, 'De Hallen', 'de-hallen', 'Haarlem\'s Cultural Powerhouse', 'De_Hallen_History_Landing_Page.jpg', 5, '2026-03-15 08:50:25', NULL, NULL),
(39, 5, 'Proveniershof', 'proveniershof', 'A Hidden Oasis', 'Proveniershof_History_Landing_Page.png', 5, '2026-03-15 08:50:25', NULL, NULL),
(40, 5, 'Jopenkerk', 'jopenkerk', 'Brewery in a Church', 'JopenKerk_History_Landing_Page.png', 5, '2026-03-15 08:50:25', NULL, NULL),
(41, 5, 'Waalse Kerk Haarlem', 'waalse-kerk-haarlem', 'A Church of Refuge', 'Waalse_Kerk_History_landing_Page.png', 5, '2026-03-15 08:50:25', NULL, NULL),
(42, 5, 'Molen de Adriaan', 'molen-de-adriaan', 'Iconic Windmill on the Spaarne', 'Hero_Section_Molen_de_Adraain.jpg', 5, '2026-03-15 08:50:25', NULL, NULL),
(43, 5, 'Amsterdamse Poort', 'amsterdamse-poort', 'Medieval City Gate', 'Amsterdamse_poort_History_Landing_Page.png', 5, '2026-03-15 08:50:25', NULL, NULL),
(44, 5, 'Hof van Bakenes', 'hof-van-bakenes', 'Haarlem\'s Oldest Courtyard', 'Hof_van_Bakenes_History_Landing_Page.png', 5, '2026-03-15 08:50:25', NULL, NULL);
-- --------------------------------------------------------

--
-- Table structure for table `event_types`
--

CREATE TABLE `event_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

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
-- Table structure for table `festival_passes`
--

CREATE TABLE `festival_passes` (
  `id` int(11) NOT NULL,
  `event_type_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `badge_text` varchar(100) DEFAULT NULL,
  `disclaimer` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `festival_passes`
--

INSERT INTO `festival_passes` (`id`, `event_type_id`, `title`, `subtitle`, `description`, `price`, `badge_text`, `disclaimer`, `image_url`, `button_text`, `button_url`, `sort_order`, `is_visible`) VALUES
(1, 1, 'All-Access Pass', NULL, 'Access to the full Haarlem Jazz experience across participating venues.', 80.00, 'Best Value', 'Capacity limits apply. Arrive early for headliners.', 'pass-all.png', 'BUY A PASS', '/tickets/jazz-passes/all-access', 1, 1),
(2, 1, 'All-Access Pass', 'Thursday', 'One-day Thursday access for selected Haarlem Jazz events.', 35.00, NULL, 'Capacity limits apply.', 'pass-thursday.png', 'BUY A PASS', '/tickets/jazz-passes/thursday', 2, 1),
(3, 1, 'All-Access Pass', 'Friday', 'One-day Friday access for selected Haarlem Jazz events.', 35.00, NULL, 'Capacity limits apply.', 'pass-friday.png', 'BUY A PASS', '/tickets/jazz-passes/friday', 3, 1),
(4, 1, 'All-Access Pass', 'Saturday', 'One-day Saturday access for selected Haarlem Jazz events.', 35.00, NULL, 'Capacity limits apply.', 'pass-saturday.png', 'BUY A PASS', '/tickets/jazz-passes/saturday', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `halls`
--

CREATE TABLE `halls` (
  `id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `capacity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `halls`
--

INSERT INTO `halls` (`id`, `location_id`, `name`, `capacity`) VALUES
(1, 8, 'Patronaat Main Hall', 850),
(2, 8, 'Patronaat Small Hall', 250);

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `image_type` varchar(50) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `event_id`, `file_name`, `image_type`, `alt_text`, `sort_order`) VALUES
(1, NULL, 'home_hero_main.png', 'homepage_hero', NULL, 0),
(2, NULL, 'about_us_main.png', 'about_section', NULL, 0),
(3, 1, 'roemer_card.jpg', 'card_image', NULL, 0),
(4, 1, 'roemer_hero.jpg', 'hero_section_bg', NULL, 0),
(5, 1, 'roemer_session.jpg', 'sessions_timing_image', NULL, 0),
(6, 1, 'roemer_p1.jpg', 'pricing_section_img_1', NULL, 0),
(7, 1, 'roemer_p2.jpg', 'pricing_section_img_2', NULL, 0),
(8, 1, 'roemer_p3.jpg', 'pricing_section_img_3', NULL, 0),
(9, 1, 'roemer_ent.jpg', 'restaurant_entrance', NULL, 0),
(10, 1, 'roemer_int.jpg', 'interior_seating_area', NULL, 0),
(11, 1, 'roemer_dec.jpg', 'decoration', NULL, 0),
(12, 1, 'roemer_dish.jpg', 'dish', NULL, 0),
(13, 2, 'ratatouille_card.jpg', 'card_image', NULL, 0),
(14, 2, 'ratatouille_hero.jpg', 'hero_section_bg', NULL, 0),
(15, 2, 'ratatouille_session.jpg', 'sessions_timing_image', NULL, 0),
(16, 2, 'ratatouille_p1.jpg', 'pricing_section_img_1', NULL, 0),
(17, 2, 'ratatouille_p2.jpg', 'pricing_section_img_2', NULL, 0),
(18, 2, 'ratatouille_p3.jpg', 'pricing_section_img_3', NULL, 0),
(19, 2, 'ratatouille_ent.jpg', 'restaurant_entrance', NULL, 0),
(20, 2, 'ratatouille_int.jpg', 'interior_seating_area', NULL, 0),
(21, 2, 'ratatouille_dec.jpg', 'decoration', NULL, 0),
(22, 2, 'ratatouille_dish.jpg', 'dish', NULL, 0),
(23, 3, 'ml_card.jpg', 'card_image', NULL, 0),
(24, 3, 'ml_hero.jpg', 'hero_section_bg', NULL, 0),
(25, 3, 'ml_session.jpg', 'sessions_timing_image', NULL, 0),
(26, 3, 'ml_p1.jpg', 'pricing_section_img_1', NULL, 0),
(27, 3, 'ml_p2.jpg', 'pricing_section_img_2', NULL, 0),
(28, 3, 'ml_p3.jpg', 'pricing_section_img_3', NULL, 0),
(29, 3, 'ml_ent.jpg', 'restaurant_entrance', NULL, 0),
(30, 3, 'ml_int.jpg', 'interior_seating_area', NULL, 0),
(31, 3, 'ml_dec.jpg', 'decoration', NULL, 0),
(32, 3, 'ml_dish.jpg', 'dish', NULL, 0),
(33, 4, 'fris_card.jpg', 'card_image', NULL, 0),
(34, 4, 'fris_hero.jpg', 'hero_section_bg', NULL, 0),
(35, 4, 'fris_session.jpg', 'sessions_timing_image', NULL, 0),
(36, 4, 'fris_p1.jpg', 'pricing_section_img_1', NULL, 0),
(37, 4, 'fris_p2.jpg', 'pricing_section_img_2', NULL, 0),
(38, 4, 'fris_p3.jpg', 'pricing_section_img_3', NULL, 0),
(39, 4, 'fris_ent.jpg', 'restaurant_entrance', NULL, 0),
(40, 4, 'fris_int.jpg', 'interior_seating_area', NULL, 0),
(41, 4, 'fris_dec.jpg', 'decoration', NULL, 0),
(42, 4, 'fris_dish.jpg', 'dish', NULL, 0),
(43, 5, 'vegas_card.jpg', 'card_image', NULL, 0),
(44, 5, 'vegas_hero.jpg', 'hero_section_bg', NULL, 0),
(45, 5, 'vegas_session.jpg', 'sessions_timing_image', NULL, 0),
(46, 5, 'vegas_p1.jpg', 'pricing_section_img_1', NULL, 0),
(47, 5, 'vegas_p2.jpg', 'pricing_section_img_2', NULL, 0),
(48, 5, 'vegas_p3.jpg', 'pricing_section_img_3', NULL, 0),
(49, 5, 'vegas_ent.jpg', 'restaurant_entrance', NULL, 0),
(50, 5, 'vegas_int.jpg', 'interior_seating_area', NULL, 0),
(51, 5, 'vegas_dec.jpg', 'decoration', NULL, 0),
(52, 5, 'vegas_dish.jpg', 'dish', NULL, 0),
(53, 6, 'brinkman_card.jpg', 'card_image', NULL, 0),
(54, 6, 'brinkman_hero.jpg', 'hero_section_bg', NULL, 0),
(55, 6, 'brinkman_session.jpg', 'sessions_timing_image', NULL, 0),
(56, 6, 'brinkman_p1.jpg', 'pricing_section_img_1', NULL, 0),
(57, 6, 'brinkman_p2.jpg', 'pricing_section_img_2', NULL, 0),
(58, 6, 'brinkman_p3.jpg', 'pricing_section_img_3', NULL, 0),
(59, 6, 'brinkman_ent.jpg', 'restaurant_entrance', NULL, 0),
(60, 6, 'brinkman_int.jpg', 'interior_seating_area', NULL, 0),
(61, 6, 'brinkman_dec.jpg', 'decoration', NULL, 0),
(62, 6, 'brinkman_dish.jpg', 'dish', NULL, 0),
(63, 7, 'toujours_card.jpg', 'card_image', NULL, 0),
(64, 7, 'toujours_hero.jpg', 'hero_section_bg', NULL, 0),
(65, 7, 'toujours_session.jpg', 'sessions_timing_image', NULL, 0),
(66, 7, 'toujours_p1.jpg', 'pricing_section_img_1', NULL, 0),
(67, 7, 'toujours_p2.jpg', 'pricing_section_img_2', NULL, 0),
(68, 7, 'toujours_p3.jpg', 'pricing_section_img_3', NULL, 0),
(69, 7, 'toujours_ent.jpg', 'restaurant_entrance', NULL, 0),
(70, 7, 'toujours_int.jpg', 'interior_seating_area', NULL, 0),
(71, 7, 'toujours_dec.jpg', 'decoration', NULL, 0),
(72, 7, 'toujours_dish.jpg', 'dish', NULL, 0),
(73, 8, 'gare-du-nord-card.png', 'card_image', NULL, 0),
(74, 8, 'gare-du-nord-hero.png', 'detail_hero', NULL, 0),
(75, 8, 'gare-gallery-1.png', 'gallery_1', NULL, 0),
(76, 8, 'gare-gallery-2.png', 'gallery_2', NULL, 0),
(77, 8, 'gare-gallery-3.png', 'gallery_3', NULL, 0),
(78, 29, 'karsu-card.png', 'card_image', 'Karsu card image', 1),
(79, 29, 'karsu-hero.png', 'detail_hero', 'Karsu hero image', 1),
(80, 29, 'karsu-gallery-1.png', 'gallery_1', 'Karsu gallery image 1', 1),
(81, 29, 'karsu-gallery-2.png', 'gallery_2', 'Karsu gallery image 2', 2),
(82, 29, 'karsu-gallery-3.png', 'gallery_3', 'Karsu gallery image 3', 3),
(83, 30, 'evolve-card.png', 'card_image', 'Evolve card image', 1),
(84, 30, 'evolve-hero.png', 'detail_hero', 'Evolve hero image', 1),
(85, 30, 'evolve-gallery-1.png', 'gallery_1', 'Evolve gallery image 1', 1),
(86, 30, 'evolve-gallery-2.png', 'gallery_2', 'Evolve gallery image 2', 2),
(87, 30, 'evolve-gallery-3.png', 'gallery_3', 'Evolve gallery image 3', 3),
(88, 31, 'gumbo-kings-card.png', 'card_image', 'Gumbo Kings card image', 1),
(89, 31, 'gumbo-kings-hero.png', 'detail_hero', 'Gumbo Kings hero image', 1),
(90, 31, 'gumbo-kings-gallery-1.png', 'gallery_1', 'Gumbo Kings gallery image 1', 1),
(91, 31, 'gumbo-kings-gallery-2.png', 'gallery_2', 'Gumbo Kings gallery image 2', 2),
(92, 31, 'gumbo-kings-gallery-3.png', 'gallery_3', 'Gumbo Kings gallery image 3', 3),
(93, 32, 'wicked-jazz-sounds-card.png', 'card_image', 'Wicked Jazz Sounds card image', 1),
(94, 32, 'wicked-jazz-sounds-hero.png', 'detail_hero', 'Wicked Jazz Sounds hero image', 1),
(95, 32, 'wicked-jazz-sounds-gallery-1.png', 'gallery_1', 'Wicked Jazz Sounds gallery image 1', 1),
(96, 32, 'wicked-jazz-sounds-gallery-2.png', 'gallery_2', 'Wicked Jazz Sounds gallery image 2', 2),
(97, 32, 'wicked-jazz-sounds-gallery-3.png', 'gallery_3', 'Wicked Jazz Sounds gallery image 3', 3),
(98, 33, 'eric-vloeimans-hotspot-card.png', 'card_image', 'Eric Vloeimans & Hotspot card image', 1),
(99, 33, 'eric-vloeimans-hotspot-hero.png', 'detail_hero', 'Eric Vloeimans & Hotspot hero image', 1),
(100, 33, 'eric-vloeimans-hotspot-gallery-1.png', 'gallery_1', 'Eric Vloeimans & Hotspot gallery image 1', 1),
(101, 33, 'eric-vloeimans-hotspot-gallery-2.png', 'gallery_2', 'Eric Vloeimans & Hotspot gallery image 2', 2),
(102, 33, 'eric-vloeimans-hotspot-gallery-3.png', 'gallery_3', 'Eric Vloeimans & Hotspot gallery image 3', 3),
(103, 34, 'myles-sanko-card.png', 'card_image', 'Myles Sanko card image', 1),
(104, 34, 'myles-sanko-hero.png', 'detail_hero', 'Myles Sanko hero image', 1),
(105, 34, 'myles-sanko-gallery-1.png', 'gallery_1', 'Myles Sanko gallery image 1', 1),
(106, 34, 'myles-sanko-gallery-2.png', 'gallery_2', 'Myles Sanko gallery image 2', 2),
(107, 34, 'myles-sanko-gallery-3.png', 'gallery_3', 'Myles Sanko gallery image 3', 3),
(108, 35, 'the-nordanians-card.png', 'card_image', 'The Nordanians card image', 1),
(109, 35, 'the-nordanians-hero.png', 'detail_hero', 'The Nordanians hero image', 1),
(110, 35, 'the-nordanians-gallery-1.png', 'gallery_1', 'The Nordanians gallery image 1', 1),
(111, 35, 'the-nordanians-gallery-2.png', 'gallery_2', 'The Nordanians gallery image 2', 2),
(112, 35, 'the-nordanians-gallery-3.png', 'gallery_3', 'The Nordanians gallery image 3', 3),
(113, 36, 'Church_of_St.Bavo_History_Landing_Page.jpg', 'card_image', 'Church of St. Bavo', 0),
(114, 36, 'Hero-Image_Church_of_St.Bavo.png', 'hero_section_bg', 'Church of St. Bavo Hero', 0),
(115, 36, 'Church_of_Bavo.png', 'detail_explore', 'Entrance to Church of St. Bavo', 0),
(116, 36, 'Church_of_St.Bavo_History_Landing_Page.jpg', 'detail_history', 'Exterior of Church of St. Bavo', 0),
(117, 36, 'Relevance_Church_of_St_Bavo.jpg', 'detail_relevance', 'Müller Organ in Church of St. Bavo', 0),
(118, 37, 'Grote_Markt_History_Landing_Page.png', 'card_image', 'Grote Markt', 0),
(119, 38, 'De_Hallen_History_Landing_Page.jpg', 'card_image', 'De Hallen', 0),
(120, 39, 'Proveniershof_History_Landing_Page.png', 'card_image', 'Proveniershof', 0),
(121, 40, 'JopenKerk_History_Landing_Page.png', 'card_image', 'Jopenkerk', 0),
(122, 41, 'Waalse_Kerk_History_landing_Page.png', 'card_image', 'Waalse Kerk Haarlem', 0),
(123, 42, 'Relevance_Molen_de_Adriaan.png', 'card_image', 'Molen de Adriaan', 0),
(124, 42, 'Hero_Section_Molen_de_Adraain.jpg', 'hero_section_bg', 'Molen de Adriaan Hero', 0),
(125, 42, 'Explore_Molen_de_adriaan.jpg', 'detail_explore', 'First Model Engine for the Adriaan', 0),
(126, 42, 'History_Molen_de_Adriaan.jpg', 'detail_history', 'Hot Plate for Crushing Flax Seed', 0),
(127, 42, 'Relevance_Molen_de_Adriaan.png', 'detail_relevance', 'The Adriaan Windmill', 0),
(128, 43, 'Amsterdamse_poort_History_Landing_Page.png', 'card_image', 'Amsterdamse Poort', 0),
(129, 44, 'Hof_van_Bakenes_History_Landing_Page.png', 'card_image', 'Haarlem\'s Oldest Courtyard', 0);
-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `address`, `city`, `lat`, `lng`) VALUES
(1, 'Café de Roemer', 'Botermarkt 17, 2011 XL', 'Haarlem', NULL, NULL),
(2, 'Ratatouille', 'Spaarne 96, 2011 CL', 'Haarlem', NULL, NULL),
(3, 'Restaurant ML', 'Kleine Houtstraat 70, 2011 DR', 'Haarlem', NULL, NULL),
(4, 'Restaurant Fris', 'Twijnderslaan 7, 2012 BG', 'Haarlem', NULL, NULL),
(5, 'New Vegas', 'Koningstraat 5, 2011 TB', 'Haarlem', NULL, NULL),
(6, 'Grand Cafe Brinkman', 'Grote Markt 13, 2011 RC', 'Haarlem', NULL, NULL),
(7, 'Urban Frenchy Bistro Toujours', 'Oude Groenmarkt 10-12, 2011 HL', 'Haarlem', NULL, NULL),
(8, 'Patronaat', 'Zijlsingel 2, 2013 DN', 'Haarlem', NULL, NULL),
(9, 'Verhalenhuis Haarlem', 'van Egmondstraat 7, Haarlem-Noord', 'Haarlem', NULL, NULL),
(10, 'De Schuur', 'Lange Begijnestraat 9, 2011 HH', 'Haarlem', NULL, NULL),
(11, 'Kweekcafé', 'Kleverlaan 9, 2023 JC', 'Haarlem', NULL, NULL),
(12, 'Corrie ten Boom huis', 'Barteljorisstraat 19', 'Haarlem', NULL, NULL),
(13, 'Theater Elswout', 'Elswoutslaan 24-a, 2051 AE', 'Overveen', NULL, NULL),
(14, 'Lichtfabriek', 'Minckelersweg 2, 2031 EM', 'Haarlem', NULL, NULL),
(15, 'Slachthuis', 'Rockplein 6, 2033 KK', 'Haarlem', NULL, NULL),
(16, 'Puncher comedy club', 'Grote Markt 10, 2011 RD', 'Haarlem', NULL, NULL),
(17, 'XO the Club', 'Grote Markt 8, 2011 RD', 'Haarlem', NULL, NULL),
(18, 'Jopenkerk', 'Gedempte Voldersgracht 2, 2011 WD', 'Haarlem', NULL, NULL),
(19, 'Caprera Openluchttheater', 'Hoge Duin en Daalseweg 2, 2061 AG', 'Bloemendaal', NULL, NULL),
(20, 'Church of St. Bavo', 'Grote Markt 22, 2011 HL', 'Haarlem', 52.3814000, 4.6368000),
(21, 'Grote Markt', 'Grote Markt, 2011 HL', 'Haarlem', 52.3812000, 4.6363000),
(22, 'De Hallen', 'Grote Markt 16, 2011 RD', 'Haarlem', 52.3810000, 4.6355000),
(23, 'Proveniershof', 'Grote Houtstraat 142D, 2011 SW', 'Haarlem', 52.3778000, 4.6371000),
(24, 'Jopenkerk', 'Gedempte Voldersgracht 2, 2011 WD', 'Haarlem', 52.3799000, 4.6334000),
(25, 'Waalse Kerk Haarlem', 'Begijnhof 28, 2011 HE', 'Haarlem', 52.3808000, 4.6374000),
(26, 'Molen de Adriaan', 'Papentorenvest 1A, 2011 AV', 'Haarlem', 52.3836000, 4.6420000),
(27, 'Amsterdamse Poort', 'Amsterdamsevaart, 2011 BZ', 'Haarlem', 52.3850000, 4.6290000),
(28, 'Hof van Bakenes', 'Wijde Appelaarsteeg 11G, 2011 HB', 'Haarlem', 52.3820000, 4.6390000);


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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `event_id`, `event_type_id`, `title`, `slug`, `created_by`) VALUES
(1, NULL, NULL, 'Haarlem Festival', 'home', 1),
(2, NULL, 2, 'Yummy Experience', 'yummy', 1),
(3, 1, NULL, NULL, NULL, 1),
(4, 2, NULL, NULL, NULL, 1),
(5, 3, NULL, NULL, NULL, 1),
(6, 4, NULL, NULL, NULL, 1),
(7, 5, NULL, NULL, NULL, 1),
(8, 6, NULL, NULL, NULL, 1),
(9, 7, NULL, NULL, NULL, 1),
(10, NULL, 1, 'Haarlem Jazz', 'jazz', 1),
(11, 8, NULL, NULL, NULL, 1),
(100, NULL, 4, 'STORIES IN HAARLEM', 'stories', 1),
(101, 9, 4, 'Winnie de Poeh (4+)', 'stories-winnie-de-poeh-4plus', 1),
(102, 10, NULL, NULL, NULL, 1),
(103, 11, NULL, NULL, NULL, 1),
(104, 12, NULL, NULL, NULL, 1),
(105, 13, NULL, NULL, NULL, 1),
(106, 14, NULL, NULL, NULL, 1),
(107, 15, NULL, NULL, NULL, 1),
(108, 16, NULL, NULL, NULL, 1),
(109, 17, NULL, NULL, NULL, 1),
(110, 18, NULL, NULL, NULL, 1),
(111, 19, NULL, NULL, NULL, 1),
(112, 20, NULL, NULL, NULL, 1),
(113, 21, NULL, NULL, NULL, 1),
(114, NULL, 3, 'Dance', 'dance', 1),
(115, 22, NULL, NULL, NULL, 1),
(116, 23, NULL, NULL, NULL, 1),
(117, 24, NULL, NULL, NULL, 1),
(118, 25, NULL, NULL, NULL, 1),
(119, 26, NULL, NULL, NULL, 1),
(120, 27, NULL, NULL, NULL, 1),
(121, 28, NULL, NULL, NULL, 1),
(122, 33, NULL, NULL, NULL, 1),
(123, 30, NULL, NULL, NULL, 1),
(124, 31, NULL, NULL, NULL, 1),
(125, 29, NULL, NULL, NULL, 1),
(126, 34, NULL, NULL, NULL, 1),
(127, 35, NULL, NULL, NULL, 1),
(128, 32, NULL, NULL, NULL, 1),
(129, NULL, 5, 'History of Haarlem', 'history', 5),
(130, 36, 5, 'Church of St. Bavo', 'church-of-st-bavo', 5),
(131, 37, 5, 'Grote Markt', 'grote-markt', 5),
(132, 38, 5, 'De Hallen', 'de-hallen', 5),
(133, 39, 5, 'Proveniershof', 'proveniershof', 5),
(134, 40, 5, 'Jopenkerk', 'jopenkerk', 5),
(135, 41, 5, 'Waalse Kerk Haarlem', 'waalse-kerk-haarlem', 5),
(136, 42, 5, 'Molen de Adriaan', 'molen-de-adriaan', 5),
(137, 43, 5, 'Amsterdamse Poort', 'amsterdamse-poort', 5),
(138, 44, 5, 'Hof van Bakenes', 'hof-van-bakenes', 5);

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
  `image_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `button_text` varchar(255) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `label_text` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `page_sections`
--

INSERT INTO `page_sections` (`id`, `page_id`, `section_type`, `title`, `content`, `image_url`, `sort_order`, `is_visible`, `button_text`, `button_url`, `subtitle`, `label_text`) VALUES
(1, 1, 'hero_banner', 'Haarlem Festival 2026', 'Four days of jazz, dance, food, history and stories in the heart of Haarlem.', 'home_hero_main.png', 0, 1, NULL, NULL, NULL, NULL),
(2, 1, 'about_section', 'Experience THE FESTIVAL', 'The Haarlem Festival brings together the best of music, culture, food and history across the city. Join thousands of visitors for an unforgettable experience in one of the Netherlands most beautiful cities.', 'about_us_main.png', 0, 1, NULL, NULL, NULL, NULL),
(3, 1, 'jazz_card', 'Jazz', 'Live jazz performances across iconic Haarlem venues.', 'jazz_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(4, 1, 'yummy_card', 'Yummy', 'Fine dining experiences at Haarlem\'s best restaurants.', 'yummy_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(5, 1, 'dance_card', 'Dance', 'Late night dance events with world-class DJs.', 'dance_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(6, 1, 'stories_card', 'Stories', 'Fascinating stories from the heart of Haarlem.', 'stories_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(7, 1, 'history_card', 'History', 'Explore the rich history of Haarlem.', 'history_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(8, 2, 'hero_banner', 'YUMMY!', 'Enjoy special festival menus, unique flavors, and local restaurants at their best. Discover, dine, and enjoy the city\'s culinary side.', 'yummy_hero_salad.png', 0, 1, NULL, NULL, NULL, NULL),
(9, 2, 'about_section', 'The YUMMY Experience', 'YUMMY celebrates the joy of food, craftsmanship, and shared moments. Local restaurants create unique festival menus, giving visitors the chance to taste Haarlem in a fresh and memorable way.', 'yummy_taste_of_craft.jpg', 0, 1, NULL, NULL, NULL, 'About'),
(10, 2, 'how_it_works', 'Step 1', 'See all participating YUMMY restaurants and their festival menus.', 'icon_search.png', 0, 1, NULL, NULL, NULL, NULL),
(11, 2, 'how_it_works', 'Step 2', 'Select the date and session that fits your schedule.', 'icon_clock.png', 0, 1, NULL, NULL, NULL, NULL),
(12, 2, 'how_it_works', 'Step 3', 'Add guests, include any allergies, and confirm your booking.', 'icon_reserve.png', 0, 1, NULL, NULL, NULL, NULL),
(13, 2, 'restaurant_cards', 'Our Restaurants', 'Discover the participating restaurants and reserve your table.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(14, 3, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(15, 3, 'about_us', 'About us', 'Café de Roemer is a charming restaurant in the heart of Haarlem, known for its cozy atmosphere and honest Dutch cuisine with a modern twist. The kitchen focuses on seasonal ingredients sourced locally.', 'about_roemer.jpg', 0, 1, NULL, NULL, NULL, NULL),
(16, 3, 'sessions_timing', 'Sessions & Timing', 'Café de Roemer offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed dinner.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(17, 3, 'pricing', 'Available Food & Pricing', 'Experience the finest Dutch cuisine at Café de Roemer during The Festival. A carefully crafted menu for both adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(18, 3, 'chef', 'Chef Bart', 'With a passion for honest, Dutch ingredients, Chef Bart creates dishes that feel like home but taste like luxury. His kitchen focuses on seasonal simplicity.', 'roemer_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(19, 3, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(20, 4, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(21, 4, 'about_us', 'About us', 'Ratatouille Food & Wine is one of Haarlem\'s most celebrated fine dining restaurants, holding a prestigious Michelin star since 2014. Chef Jozua Jaring leads the kitchen with a focus on creative, seasonal cuisine.', 'about_ratatouille.jpg', 0, 1, NULL, NULL, NULL, NULL),
(22, 4, 'sessions_timing', 'Sessions & Timing', 'Ratatouille offers three dining sessions on the festival day. Each session lasts 2 hours, allowing enough time for a full fine dining experience.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(23, 4, 'pricing', 'Available Food & Pricing', 'Discover the vibrant taste of plant-based cuisine at New Vegas during The Festival. The restaurant offers a fully vegan menu with creative dishes for both adults and children, combined with clear and affordable pricing for a relaxed dining experience.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(24, 4, 'chef', 'Jozua Jaring', 'Jozua Jaring is chef and owner of Ratatouille Food & Wine in Haarlem. He opened Ratatouille in 2013, earning a Michelin star in 2014 for his modern and accessible approach to fine dining.', 'ratatouille_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(25, 4, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(26, 5, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(27, 5, 'about_us', 'About us', 'Restaurant ML is a contemporary fine dining destination in Haarlem, combining classic French techniques with modern Dutch boldness. Every course is designed to be a visual and tasteful surprise.', 'ml_session.jpg', 0, 1, NULL, NULL, NULL, NULL),
(28, 5, 'sessions_timing', 'Sessions & Timing', 'Restaurant ML offers two dining sessions on the festival day. Each session lasts 2 hours, providing ample time for a multi-course journey.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(29, 5, 'pricing', 'Available Food & Pricing', 'Experience the pinnacle of Dutch and European fine dining at Restaurant ML during The Festival. A meticulously crafted tasting menu for adults and children alike.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(30, 5, 'chef', 'Mark Gratama', 'Mark Gratama combines classic French techniques with modern Dutch boldness. He ensures every course is a visual and tasteful surprise, constantly pushing the boundaries of fine dining.', 'ml_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(31, 5, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(32, 6, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(33, 6, 'about_us', 'About us', 'Restaurant Fris lives up to its name — fresh, light, and full of character. Known for its philosophy of using light, sour, and fresh flavors to create balanced and exciting menus that celebrate local produce.', 'fris_session.jpg', 0, 1, NULL, NULL, NULL, NULL),
(34, 6, 'sessions_timing', 'Sessions & Timing', 'Restaurant Fris offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and enjoyable meal.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(35, 6, 'pricing', 'Available Food & Pricing', 'Discover the vibrant and fresh flavors of Restaurant Fris during The Festival. A seasonal menu built around local produce for both adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(36, 6, 'chef', 'Rick May', 'Rick May cooks with a philosophy of \"Fris\" (Fresh). He uses light, sour, and fresh flavors to create balanced and exciting menus that prioritize local produce above all else.', 'fris_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(37, 6, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(38, 7, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(39, 7, 'about_us', 'About us', 'New Vegas is a lively American-style restaurant located in the center of Haarlem, known for its bold flavors, generous portions, and casual atmosphere. The menu focuses on freshly grilled meats, handcrafted burgers, and classic comfort food with a modern touch.', 'vegas_session.jpg', 0, 1, NULL, NULL, NULL, NULL),
(40, 7, 'sessions_timing', 'Sessions & Timing', 'New Vegas offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed dinner.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(41, 7, 'pricing', 'Available Food & Pricing', 'Discover the vibrant taste of plant-based cuisine at New Vegas during The Festival. A fully vegan menu with creative dishes for both adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(42, 7, 'chef', 'Chef V. Green', 'A pioneer in plant-based innovation, Chef V transforms humble local vegetables into culinary masterpieces. The kitchen believes in sustainable dining without compromising on rich, deep flavors.', 'vegas_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(43, 7, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(44, 8, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(45, 8, 'about_us', 'About us', 'Grand Cafe Brinkman is a Haarlem institution, situated right on the famous Grote Markt. Known for its grand café atmosphere, Brinkman serves classic Dutch and European dishes with a modern twist.', 'brinkman_session.jpg', 0, 1, NULL, NULL, NULL, NULL),
(46, 8, 'sessions_timing', 'Sessions & Timing', 'Grand Cafe Brinkman offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and sociable meal.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(47, 8, 'pricing', 'Available Food & Pricing', 'Experience the vibrant atmosphere of Grand Cafe Brinkman during The Festival. A diverse menu of classic grand café dishes with a modern twist, suitable for every palate.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(48, 8, 'chef', 'The Brinkman Team', 'Led by a team of culinary experts, the kitchen at Grand Cafe Brinkman is the heart of Haarlem\'s market square, serving classic grand café dishes with a modern twist suitable for every palate.', 'brinkman_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(49, 8, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(50, 9, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(51, 9, 'about_us', 'About us', 'Urban Frenchy Bistro Toujours brings the spirit of Paris to the streets of Haarlem. Celebrated for its authentic French bistro vibe, featuring seafood platters, steak tartare, and a warm Parisian atmosphere.', 'toujours_session.jpg', 0, 1, NULL, NULL, NULL, NULL),
(52, 9, 'sessions_timing', 'Sessions & Timing', 'Urban Frenchy Bistro Toujours offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and authentic French dinner.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(53, 9, 'pricing', 'Available Food & Pricing', 'Experience the authentic flavors of a Parisian bistro at Toujours during The Festival. A classic French menu featuring seafood and signature dishes for adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(54, 9, 'chef', 'Chef Pierre', 'Chef Pierre brings the streets of Paris to Haarlem at Urban Frenchy Bistro Toujours. He focuses on seafood platters, steak tartare, and the perfect urban bistro vibe, ensuring every guest feels the warmth of genuine French hospitality.', 'toujours_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(55, 9, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(56, 10, 'hero_banner', 'HAARLEM JAZZ', 'CELEBRATING JAZZ SINCE 1949', 'header_image.png', 1, 1, 'SEE THE FESTIVAL\'S JAZZ EVENTS', '#events', 'WELCOME TO', NULL),
(57, 10, 'about_section', 'The Jazz Experience', 'Haarlem Jazz is turning the city into a sun-soaked soundscape, and this year\'s program is stacked with incredible artists. From the soulful elegance of Karsu and the velvet voice of Myles Sanko to the explosive energy of Gumbo Kings, Wicked Jazz Sounds, and The Nordanians - every stage becomes its own little world of rhythm and surprise. Whether you\'re a lifelong jazz fan or just chasing that festival buzz, there\'s a performance waiting to pull you in. Join us on July 23-26 for four days filled with unforgettable music and pure summer atmosphere.\r\n\r\nAcross the whole weekend, Haarlem transforms into a vibrant festival maze - open-air stages, hidden corners perfect for a breather, and sets that make your feet move before you even realize it. Bring your crew, wander through the city streets, and let the music guide you. This is the kind of summer moment that sticks with you.', 'jazz_about.png', 2, 1, NULL, NULL, 'A Taste of True Jazz', 'Where love meets adventure'),
(58, 10, 'artist_overview', 'All Events', 'Explore the full Jazz programme by day.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(59, 10, 'festival_passes', '/ All-Access pass', 'Some nights feel like they\'re made of rhythm and glow. With one festival pass, you can drift from stage to stage, from trumpets to tight grooves, discovering new moods, new voices, and new late-night stories in every corner of Haarlem. Tonight, the city is your jazz club. Explore it in your own tempo.', NULL, 4, 1, NULL, NULL, NULL, NULL),
(60, 11, 'event_hero', NULL, 'Gare du Nord brings a bold mix of groove, soul and jazz energy to Haarlem, creating a live experience that feels both classic and electric.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(61, 11, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(62, 11, 'event_description', 'About this performance', 'Formed in 2001 as the Dutch-Belgian duo Doc (Ferdi Lancee) and Inca (Barend Fransen), Gare du Nord broke through with (In Search Of) Excellounge - a debut whose warm, lounge-jazz signature helped set the tone for everything that followed. After the original duo split in 2013, the project continued to tour and perform with a new live line-up, keeping that unmistakable “after-hours club” atmosphere at the center.\r\n\r\nMusically, Gare du Nord lives in the sweet spot between downtempo lounge, funky jazz, and soulful songwriting - where the rhythm section stays smooth and steady, keys add a velvet glow, and sax lines drift through the mix like perfume in the air. The arrangements feel polished but never sterile: grooves breathe, melodies linger, and the whole sound is built for mood - whether it’s a candlelit room, a night drive, or a packed venue moving in slow motion.\r\n\r\nTheir catalogue moves through stylish, theme-driven eras - from the early lounge identity of Excellounge and Kind of Cool to the more song-forward “love trilogy” period around Sex ’n’ Jazz and Love for Lunch. And beyond albums, their music has popped up in mainstream culture too (including placements in Six Feet Under).\r\nLive, Gare du Nord leans into the club band feel: elegant grooves, big dynamic swells, and a strong vocalist presence - the kind of set that’s equally perfect for leaning back and soaking it in, or locking into the rhythm and letting it carry you.\r\n\r\nLine-up: Vocals / Guitar - Aron Raams | Lead Vocals - Leona Philippo | Keys - Ferry Lagendijk | Bass - Sven Happel | Drums - Marc Schenk | Sax / EWI - Miguel Boelens', NULL, 3, 1, NULL, NULL, NULL, NULL),
(63, 11, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(64, 11, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(97, 100, 'hero_banner', 'STORIES IN HAARLEM', '{\"subtitle\":\"Discover family stories, impact stories, and live podcast recordings across Haarlem during the festival weekend.\",\"eyebrow\":\"TELLING\",\"subline\":\"IN HAARLEM\"}', '/uploads/841f34f77fe575fe595b94e000537aee.jpg', 0, 1, NULL, NULL, NULL, NULL),
(98, 100, 'about_section', 'The Stories Experience', '{\"chipLabel\":\"About\",\"paragraphOne\":\"Stories in Haarlem lets visitors explore the city through spoken tales, family performances, live podcast recordings, and meaningful local stories in Dutch and English.\",\"paragraphTwo\":\"it is all about life and flex\",\"mainImageCaption\":\"The city as a stage\",\"buttonLabel\":\"View story highlights\",\"buttonHref\":\"/events/stories/detail\",\"secondaryButtonLabel\":\"View all story schedules\",\"secondaryButtonHref\":\"/events/stories/detail\",\"galleryImage1\":\"/uploads/03a402ddfc9a7d6531a08aef26cb3205.jpg\",\"galleryImage2\":\"/uploads/19a1080cf0f3cd7d18b0c6d9648cdcce.jpg\",\"galleryImage3\":\"/uploads/49d254d7683c132fbc1cb8c580bf3df3.png\",\"galleryImage4\":\"/uploads/af1deca12194cad2491cd381c3a4cc7b.jpg\",\"expectTitle\":\"WHAT TO EXPECT\",\"expectBody\":\"here in haarlem it will be fun to deal with this things\",\"budgetTitle\":\"BUDGET FRIENDLY\",\"budgetBody\":\"so much for free\"}', '/uploads/e41b295a6883ca4dbd628771ff36900f.jpg', 0, 1, NULL, NULL, NULL, NULL),
(99, 100, 'how_it_works', 'Step 1', 'Browse all Story events by day, language, and audience.', 'icon_search.png', 0, 1, NULL, NULL, NULL, NULL),
(100, 100, 'how_it_works', 'Step 2', 'Choose the session that fits your schedule.', 'icon_clock.png', 0, 1, NULL, NULL, NULL, NULL),
(101, 100, 'how_it_works', 'Step 3', 'Reserve your seat and enjoy Stories in Haarlem.', 'icon_reserve.png', 0, 1, NULL, NULL, NULL, NULL),
(102, 100, 'story_cards', 'Story Highlights', '{\"introBody\":\"\",\"filtersLabel\":\"\",\"filtersCsv\":\"\",\"promoTitle\":\"\",\"promoButtonLabel\":\"\",\"promoButtonHref\":\"\",\"promoBody\":\"\",\"cards\":[{\"title\":\"Winnie de Poeh (4+)\",\"meta\":\"Family storytelling session for children and families.\",\"price\":\"€6.00\",\"time\":\"16:00–17:00\",\"location\":\"Verhalenhuis Haarlem\",\"image\":\"/uploads/36679b19c9baf35ce04dc18b4ddfb503.jpg\",\"href\":\"/stories/winnie-de-poeh-4plus\"}]}', NULL, 0, 1, NULL, NULL, NULL, NULL),
(103, 101, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(104, 102, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(105, 103, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(106, 104, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(107, 105, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(108, 106, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(109, 107, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(110, 108, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(111, 109, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(112, 110, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(113, 111, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(114, 112, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(115, 113, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(116, 101, 'about_us', 'Winnie de Poeh (4+)', '{\"backLabel\":\"Back\",\"backHref\":\"/events/stories\",\"paragraphThree\":\"Winnie the Pooh brings a beloved classic to Haarlem...\"}', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 0, 1, NULL, NULL, NULL, NULL),
(117, 102, 'about_us', 'About us', 'Live podcast recording with audience.', 'omdenken_podcast_hero.jpg', 0, 1, NULL, NULL, NULL, NULL),
(118, 103, 'about_us', 'About us', 'An impact story session connected to Haarlem community life.', 'buurderij_story_hero.jpg', 0, 1, NULL, NULL, NULL, NULL),
(119, 1, 'hero', 'Experience Haarlem', '{\"kicker\": \"Haarlem Festival\", \"subtitle\": \"Four days of music, taste, stories, dance, and history in the heart of the city\"}', '/assets/media/festival_hero.jpg', 0, 1, NULL, NULL, NULL, NULL),
(120, 1, 'stats', '20+', '{\"days\": 4, \"eventCount\": 45, \"imageLeftPath\": \"/assets/media/festival_city.jpg\", \"imageRightPath\": \"/assets/media/festival_crowd.jpg\"}', NULL, 0, 1, NULL, NULL, NULL, NULL),
(121, 1, 'about', 'Discover the spirit of Haarlem Festival', '{\"kicker\": \"About\", \"bodyHtml\": \"<p>Haarlem Festival transforms the city...</p>\"}', NULL, 0, 1, NULL, NULL, NULL, NULL),
(122, 1, 'explore', 'See the city<br>through every festival experience', '{\"kicker\": \"Explore\", \"bodyHtml\": \"<p>From historic spaces and intimate venues...</p>\", \"buttonLabel\": \"Explore the locations\", \"buttonHref\": \"/locations\"}', NULL, 0, 1, NULL, NULL, NULL, NULL),
(123, 1, 'explore_tile_a', 'image', 'Live moments in unforgettable locations', '/assets/media/festival_music.jpg', 0, 1, NULL, NULL, NULL, NULL),
(124, 1, 'explore_tile_b', 'text', 'Wander through Haarlem and encounter performances, flavours, and stories...', NULL, 0, 1, NULL, NULL, NULL, NULL),
(125, 1, 'explore_tile_c', 'text', 'Create your own festival rhythm...', NULL, 0, 1, NULL, NULL, NULL, NULL),
(126, 1, 'explore_tile_d', 'image', 'Culture, atmosphere, and discovery', '/assets/media/festival_food.jpg', 0, 1, NULL, NULL, NULL, NULL),
(127, 1, 'history', 'Step into Haarlem\'s past', '{\"kicker\": \"Explore\", \"bodyHtml\": \"<p>Discover the people, places, and events...</p>\", \"buttonLabel\": \"Explore History\", \"buttonHref\": \"/history\"}', '/assets/media/festival_city.jpg', 0, 1, NULL, NULL, NULL, NULL),
(128, 1, 'stories', 'Stories that connect the city', '{\"kicker\": \"Explore\", \"bodyHtml\": \"<p>Stories in Haarlem brings together imagination...</p>\", \"buttonLabel\": \"Discover Stories\", \"buttonHref\": \"/events/stories\"}', '/assets/media/mr anasi sotry teller no texts.png', 0, 1, NULL, NULL, NULL, NULL),
(129, 114, 'hero_banner', 'DANCE!', NULL, '/assets/dance/hero-bg.jpg', 1, 1, 'SEE THE FESTIVAL’S DANCE EVENTS', '#dance-events', 'OF HAARLEM', 'THE'),
(130, 114, 'about_section', 'The DANCE Experience', 'DANCE celebrates the energy of nightlife, electronic music, and shared moments on the dancefloor. Local clubs and DJs create unique festival nights, giving visitors the chance to experience Haarlem after dark in an exciting and unforgettable way from intimate club sets to large-scale dance events.\n\nLocal venues and international artists create unique festival nights that move from intimate late-night club sets to large-scale dance events filled with lights, beats, and collective energy. Whether you’re discovering a new DJ, or dancing until sunrise, DANCE offers an unforgettable way to experience Haarlem after dark.', '/assets/dance/about-dance.jpg', 2, 1, 'About', NULL, 'A Taste of Drive', '● Where flavor meets experience'),
(132, 114, 'artists_section', 'DJs of Haarlem Nights', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL),
(133, 122, 'event_hero', NULL, 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(134, 123, 'event_hero', NULL, 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(135, 124, 'event_hero', NULL, 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(136, 125, 'event_hero', NULL, 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(137, 126, 'event_hero', NULL, 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(138, 127, 'event_hero', NULL, 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(139, 128, 'event_hero', NULL, 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.', NULL, 1, 1, '← Back to main', '/jazz', NULL, NULL),
(140, 122, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(141, 123, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(142, 124, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(143, 125, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(144, 126, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(145, 127, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(146, 128, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(147, 122, 'event_description', 'About this performance', 'A refined jazz performance centered around expressive trumpet work and elegant ensemble dynamics.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(148, 123, 'event_description', 'About this performance', 'A sleek performance with modern jazz colors, rhythmic tension, and a fresh live sound.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(149, 124, 'event_description', 'About this performance', 'A joyful brass-heavy set full of groove, rhythm and celebration.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(150, 125, 'event_description', 'About this performance', 'A warm and expressive set with piano-led arrangements, rich vocals, and contemporary jazz influences.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(151, 126, 'event_description', 'About this performance', 'A soulful and intimate set with warm vocals, groove-led arrangements and strong melodic hooks.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(152, 127, 'event_description', 'About this performance', 'A lively set with confident ensemble playing, rhythmic drive and a strong festival-stage feel.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(153, 128, 'event_description', 'About this performance', 'A hybrid performance where jazz meets urban rhythm, club atmosphere and festival energy.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(154, 122, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(155, 123, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(156, 124, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(157, 125, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(158, 126, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(159, 127, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(160, 128, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(161, 122, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(162, 123, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(163, 124, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(164, 125, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(165, 126, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(166, 127, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(167, 128, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(168, 129, 'hero_banner', 'History', '{\"title_line1\":\"THE\",\"title_line2\":\"OF HAARLEM\",\"sphere_image\":\"Hero_Image_History_Landing_Pages.jpg\",\"sphere_caption\":\"Muses, St. Bavo Church\"}', 'Hero_Section_History_Landing_Page.jpg', 1, 1, 'Explore Historic Venues', '#venues', NULL, NULL),
(169, 129, 'about_section', 'A City Of Resilience & Creation', 'Haarlem is one of the Netherlands oldest cities, shaped by centuries of trade, art, and innovation. From its early settlement along the River Spaarne to its rise as a medieval trading hub, the city grew into a center of craftsmanship and culture. Granted city rights in 1245 during the Dutch Golden Age, Haarlem is a city today that defines creativity, resilience and architecture.', 'A_legacy_in_stone_History_Landing_Page.jpg', 2, 1, NULL, NULL, 'Where History Lives', 'About'),
(170, 129, 'explore_section', 'Ready to walk through Haarlem\'s history?', '{\"body\":\"Step back in time and discover the stories that shaped one of the Netherlands most historic cities. Our guided walking tour takes you through 2.5 hours of fascinating history, visiting nine carefully selected landmarks that showcase Haarlem\'s rich and turbulent past.\\n\\nFrom medieval churches to historic windmills, from peaceful courtyards to grand city gates, each stop reveals a chapter in Haarlem\'s extraordinary story.\",\"grid\":[{\"type\":\"image\",\"position\":\"0,0\",\"image\":\"Amsterdamse_poort_History_Landing_Page.png\",\"overlay_text\":\"Haarlem history lives on, in its streets, landmarks, and stories.\"},{\"type\":\"text\",\"position\":\"0,1\",\"text\":\"A historic city shaped by resilience, craftsmanship, and architecture.\"},{\"type\":\"text\",\"position\":\"1,0\",\"text\":\"A city where past and present walk side by side.\"},{\"type\":\"image\",\"position\":\"1,1\",\"image\":\"History_Church_of_St.Bavo.jpg\",\"overlay_text\":\"Historic landmarks that reveal Haarlem\'s layered past.\"}]}', NULL, 3, 1, 'Book your Tickets', '#tickets', NULL, 'Explore'),
(171, 129, 'stroll_section', 'A Stroll through History', 'Join our guided walking tour visiting 9 historic landmarks that define the soul of Haarlem.', NULL, 4, 1, NULL, NULL, NULL, NULL),
(172, 129, 'location_cards', 'Explore Our Locations', '{\"intro\":\"Walk through 9 historic landmarks that define the soul of Haarlem.\",\"view_button_label\":\"View Venue\",\"map\":{\"center_lat\":52.3813,\"center_lng\":4.6368,\"zoom\":14}}', NULL, 5, 1, NULL, NULL, NULL, 'Locations'),
(173, 129, 'tickets_section', 'Tickets & Pricing', '{\"subheading\":\"Choose the ticket that fits your group. Reservation is mandatory for all tours.\",\"max_spots\":12,\"regular_ticket\":{\"id\":\"regular\",\"label\":\"Regular Ticket\",\"subtitle\":\"Per person (12+ years)\",\"spots_per_ticket\":1,\"perks\":[\"Full 2.5 hour guided tour\",\"1 Drink at Jopenkerk included\",\"Professional Local guide\"],\"button_text\":\"Buy Ticket\",\"image\":\"regular_ticket.png\"},\"family_ticket\":{\"id\":\"family\",\"label\":\"Family Ticket\",\"badge\":\"Best Value\",\"subtitle\":\"Up to 4 people\",\"spots_per_ticket\":4,\"perks\":[\"Valid for 4 people (Save €10)\",\"Great for families or groups\",\"4 drinks at Jopenkerk included\"],\"button_text\":\"Buy Ticket\"}}', NULL, 6, 1, NULL, NULL, 'Choose the ticket that fits your group. Reservation is mandatory for all tours.', NULL),
(174, 130, 'hero_banner', 'Church\nOf St. Bavo', NULL, 'Hero-Image_Church_of_St.Bavo.jpg', 1, 1, 'Book a Tour', '/history#tickets', NULL, 'Back to History'),
(175, 130, 'explore_section', 'Exploring the Gothic\nHeart of Haarlem', 'St. Bavo Church (Grote Kerk) stands on the Grote Markt in the very heart of Haarlem. It dominates the main square and is easy to reach from all directions in the city centre, making it a natural starting point for a historic walking route.\n\nSt. Bavo is a late-medieval Gothic cross-basilica with a tall central tower, a light wooden vaulted ceiling, colourful stained-glass windows and more than 400 gravestones set in the floor.', 'Church_of_Bavo.png', 2, 1, NULL, NULL, 'Entrance to The Church of St. Bavo', 'Explore'),
(176, 130, 'history_section', 'History and\nSignificance', 'St. Bavo Church was built between 1370 and 1520, making it one of the finest examples of late-Gothic architecture in the Netherlands. It served as a Catholic church until the Reformation of 1578, after which it became a Protestant church.\n\nThe church tower, rising 78 metres above the Grote Markt, was used for centuries as a landmark by sailors navigating the Dutch coastline.', 'Church_of_St.Bavo_History_Landing_Page.jpg', 3, 1, NULL, NULL, 'Exterior of Church of St. Bavo', NULL),
(177, 130, 'relevance_section', 'Relevance to\nHaarlem', 'St. Bavo has long been the centre of religious and civic life in Haarlem, hosting services, markets, ceremonies and public gatherings on the Grote Markt around it. Its Müller organ, once the largest in the world and played by Handel, Mozart and other famous musicians, has made the church an international music destination.\n\nAs one of the city most recognisable landmarks, it symbolises Haarlem history, craftsmanship and cultural identity.', 'Relevance_Church_of_St_Bavo.jpg', 4, 1, NULL, NULL, 'Müller Organ in Church of St. Bavo', NULL),
(178, 130, 'location_section', 'Information\nabout Location', 'St. Bavo Church is the official starting point of the \"A Stroll Through History\" walking tour, which visits nine historic locations in and around the city centre.\n\nIt is located at Grote Markt 22, 2011 HL. It is an 11 minute walk from Haarlem Centrum.', NULL, 5, 1, NULL, NULL, NULL, '{\"lat\":52.3814,\"lng\":4.6368,\"zoom\":19}'),
(179, 136, 'hero_banner', 'Molen\nDe Adriaan', NULL, 'Hero_Section_Molen_de_Adraain.jpg', 1, 1, 'Book a Tour', '/history#tickets', NULL, 'Back to History'),
(180, 136, 'explore_section', 'Exploring the Iconic\nWindmill on the Spaarne', 'Molen De Adriaan is a traditional Dutch smock mill with large sails, a wooden cap, and a sturdy stone base beside the water. Visitors can tour the interior, climb up through its floors, and step onto the outer platform where the sails are set.\n\nToday it functions as a working demonstration mill and visitor attraction, with museum-style displays and guided tours.', 'Explore_Molen_de_adriaan.jpg', 2, 1, NULL, NULL, 'First Model Engine for the Adriaan', 'Explore'),
(181, 136, 'history_section', 'History and\nSignificance', 'The original Adriaan windmill was built in 1779 and served as a working mill grinding pigments and later snuff tobacco. It burned down in 1932 during a fireworks display and lay in ruins for decades. After years of community effort and fundraising, the mill was fully reconstructed and reopened in 2002.\n\nThe mill name comes from Adriaan Loos, a former owner, and its riverside position on the Spaarne made it a vital part of Haarlem industrial and trading history.', 'History_Molen_de_Adriaan.jpg', 3, 1, NULL, NULL, 'Hot Plate for Crushing Flax Seed', NULL),
(182, 136, 'relevance_section', 'Relevance to\nHaarlem', 'Molen De Adriaan is one of Haarlem best-known symbols, linking the city to the Netherlands windmill and trading heritage. Its waterfront setting and dramatic silhouette make it a key part of Haarlem historic skyline.\n\nIt offers panoramic views of Haarlem and is also used to host various events, making it a popular destination for both locals and tourists.', 'The Adriaan Windmill.png', 4, 1, NULL, NULL, 'The Adriaan Windmill', NULL),
(183, 136, 'location_section', 'Information\nabout Location', 'Molen De Adriaan is a historic windmill on the River Spaarne in Haarlem city centre, at Papentorenvest 1A (2011 AV). It sits directly by the waterfront near the old city walls, making it an 11 minute walk from the Bavo Church.\n\nThe mill high position gives wide views across Haarlem and makes it a clear landmark along the river route.', NULL, 5, 1, NULL, NULL, NULL, '{\"lat\":52.3836,\"lng\":4.6420,\"zoom\":19}');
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `event_id`, `location_id`, `hall_id`, `chef_id`, `session_date`, `start_time`, `end_time`, `language`, `total_seats`, `available_seats`, `remarks`, `created_at`) VALUES
(1, 1, 1, NULL, 1, '2026-07-26', '18:00:00', '19:30:00', 'English/Dutch', 35, 35, NULL, '2026-03-01 22:07:45'),
(2, 1, 1, NULL, 1, '2026-07-26', '19:30:00', '21:00:00', 'English/Dutch', 35, 35, NULL, '2026-03-01 22:07:45'),
(3, 1, 1, NULL, 1, '2026-07-26', '21:00:00', '22:30:00', 'English/Dutch', 35, 35, NULL, '2026-03-01 22:07:45'),
(4, 2, 2, NULL, 2, '2026-07-26', '17:00:00', '19:00:00', 'English/Dutch', 52, 52, NULL, '2026-03-01 22:07:45'),
(5, 2, 2, NULL, 2, '2026-07-26', '19:00:00', '21:00:00', 'English/Dutch', 52, 52, NULL, '2026-03-01 22:07:45'),
(6, 2, 2, NULL, 2, '2026-07-26', '21:00:00', '23:00:00', 'English/Dutch', 52, 52, NULL, '2026-03-01 22:07:45'),
(7, 3, 3, NULL, 3, '2026-07-26', '17:00:00', '19:00:00', 'English/Dutch', 60, 60, NULL, '2026-03-01 22:07:45'),
(8, 3, 3, NULL, 3, '2026-07-26', '19:00:00', '21:00:00', 'English/Dutch', 60, 60, NULL, '2026-03-01 22:07:45'),
(9, 4, 4, NULL, 4, '2026-07-26', '17:30:00', '19:00:00', 'English/Dutch', 45, 45, NULL, '2026-03-01 22:07:45'),
(10, 4, 4, NULL, 4, '2026-07-26', '19:00:00', '20:30:00', 'English/Dutch', 45, 45, NULL, '2026-03-01 22:07:45'),
(11, 4, 4, NULL, 4, '2026-07-26', '20:30:00', '22:00:00', 'English/Dutch', 45, 45, NULL, '2026-03-01 22:07:45'),
(12, 5, 5, NULL, 5, '2026-07-26', '17:00:00', '18:30:00', 'English/Dutch', 36, 36, NULL, '2026-03-01 22:07:45'),
(13, 5, 5, NULL, 5, '2026-07-26', '18:30:00', '20:00:00', 'English/Dutch', 36, 36, NULL, '2026-03-01 22:07:45'),
(14, 5, 5, NULL, 5, '2026-07-26', '20:00:00', '21:30:00', 'English/Dutch', 36, 36, NULL, '2026-03-01 22:07:45'),
(15, 6, 6, NULL, 6, '2026-07-26', '16:30:00', '18:00:00', 'English/Dutch', 100, 100, NULL, '2026-03-01 22:07:45'),
(16, 6, 6, NULL, 6, '2026-07-26', '18:00:00', '19:30:00', 'English/Dutch', 100, 100, NULL, '2026-03-01 22:07:45'),
(17, 6, 6, NULL, 6, '2026-07-26', '19:30:00', '21:00:00', 'English/Dutch', 100, 100, NULL, '2026-03-01 22:07:45'),
(18, 7, 7, NULL, 7, '2026-07-26', '17:30:00', '19:00:00', 'English/Dutch', 48, 48, NULL, '2026-03-01 22:07:45'),
(19, 7, 7, NULL, 7, '2026-07-26', '19:00:00', '20:30:00', 'English/Dutch', 48, 48, NULL, '2026-03-01 22:07:45'),
(20, 7, 7, NULL, 7, '2026-07-26', '20:30:00', '22:00:00', 'English/Dutch', 48, 48, NULL, '2026-03-01 22:07:45'),
(21, 8, 8, 1, NULL, '2026-07-25', '18:00:00', '19:00:00', 'English', 850, 850, NULL, '2026-03-09 20:05:37'),
(22, 8, 6, NULL, NULL, '2026-07-26', '20:00:00', '21:00:00', 'English', 500, 500, NULL, '2026-03-09 20:05:37'),
(23, 22, 14, NULL, NULL, '2026-07-24', '20:00:00', '02:00:00', 'ENG', 1500, 1500, 'Friday dance event', '2026-03-11 18:11:53'),
(24, 23, 15, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(25, 24, 16, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(26, 25, 17, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(27, 26, 18, NULL, NULL, '2026-07-25', '22:00:00', '23:30:00', 'ENG', 300, 300, 'Saturday dance event', '2026-03-11 18:15:09'),
(28, 27, 19, NULL, NULL, '2026-07-25', '14:00:00', '23:00:00', 'ENG', 2000, 2000, 'Saturday multi-DJ event', '2026-03-11 18:15:09'),
(29, 28, 19, NULL, NULL, '2026-07-26', '14:00:00', '23:00:00', 'ENG', 2000, 2000, 'Sunday multi-DJ event', '2026-03-11 18:15:10'),
(30, 29, 8, 1, NULL, '2026-07-24', '18:00:00', '19:00:00', 'English', 850, 850, NULL, '2026-03-17 14:43:21'),
(31, 29, 6, NULL, NULL, '2026-07-25', '20:00:00', '21:00:00', 'English', 500, 500, NULL, '2026-03-17 14:43:21'),
(32, 30, 8, 2, NULL, '2026-07-24', '20:00:00', '21:00:00', 'English', 250, 250, NULL, '2026-03-17 14:43:21'),
(33, 30, 6, NULL, NULL, '2026-07-25', '18:30:00', '19:30:00', 'English', 500, 500, NULL, '2026-03-17 14:43:21'),
(34, 31, 6, NULL, NULL, '2026-07-25', '18:00:00', '19:00:00', 'English', 500, 500, NULL, '2026-03-17 14:43:21'),
(35, 31, 8, 1, NULL, '2026-07-26', '16:00:00', '17:00:00', 'English', 850, 850, NULL, '2026-03-17 14:43:21'),
(36, 32, 8, 1, NULL, '2026-07-26', '20:00:00', '21:00:00', 'English', 850, 850, NULL, '2026-03-17 14:43:21'),
(37, 32, 6, NULL, NULL, '2026-07-24', '22:00:00', '23:00:00', 'English', 500, 500, NULL, '2026-03-17 14:43:21'),
(38, 33, 8, 2, NULL, '2026-07-26', '21:00:00', '22:00:00', 'English', 250, 250, NULL, '2026-03-17 14:43:21'),
(39, 33, 6, NULL, NULL, '2026-07-25', '21:00:00', '22:00:00', 'English', 500, 500, NULL, '2026-03-17 14:43:21'),
(40, 34, 8, 1, NULL, '2026-07-24', '19:00:00', '20:00:00', 'English', 850, 850, NULL, '2026-03-17 14:43:21'),
(41, 34, 6, NULL, NULL, '2026-07-26', '18:00:00', '19:00:00', 'English', 500, 500, NULL, '2026-03-17 14:43:21'),
(42, 35, 8, 2, NULL, '2026-07-25', '19:30:00', '20:30:00', 'English', 250, 250, NULL, '2026-03-17 14:43:21'),
(43, 35, 6, NULL, NULL, '2026-07-26', '17:00:00', '18:00:00', 'English', 500, 500, NULL, '2026-03-17 14:43:21'),
(44, 36, 14, NULL, NULL, '2026-07-23', '10:00:00', '12:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(45, 36, 14, NULL, NULL, '2026-07-23', '10:00:00', '12:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(46, 36, 20, NULL, NULL, '2026-07-23', '13:00:00', '15:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(47, 36, 20, NULL, NULL, '2026-07-23', '13:00:00', '15:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(48, 36, 20, NULL, NULL, '2026-07-23', '16:00:00', '18:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(49, 36, 20, NULL, NULL, '2026-07-23', '16:00:00', '18:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(50, 36, 20, NULL, NULL, '2026-07-24', '10:00:00', '12:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(51, 36, 20, NULL, NULL, '2026-07-24', '10:00:00', '12:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(52, 36, 20, NULL, NULL, '2026-07-24', '13:00:00', '15:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(53, 36, 20, NULL, NULL, '2026-07-24', '13:00:00', '15:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(54, 36, 20, NULL, NULL, '2026-07-24', '16:00:00', '18:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(55, 36, 20, NULL, NULL, '2026-07-24', '16:00:00', '18:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(56, 36, 20, NULL, NULL, '2026-07-25', '10:00:00', '12:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(57, 36, 20, NULL, NULL, '2026-07-25', '10:00:00', '12:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(58, 36, 20, NULL, NULL, '2026-07-25', '13:00:00', '15:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(59, 36, 20, NULL, NULL, '2026-07-25', '13:00:00', '15:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(60, 36, 20, NULL, NULL, '2026-07-25', '16:00:00', '18:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(61, 36, 20, NULL, NULL, '2026-07-25', '16:00:00', '18:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(62, 36, 20, NULL, NULL, '2026-07-26', '10:00:00', '12:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(63, 36, 20, NULL, NULL, '2026-07-26', '10:00:00', '12:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(64, 36, 20, NULL, NULL, '2026-07-26', '13:00:00', '15:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(65, 36, 20, NULL, NULL, '2026-07-26', '13:00:00', '15:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06'),
(66, 36, 20, NULL, NULL, '2026-07-26', '16:00:00', '18:30:00', 'English', 12, 12, NULL, '2026-03-15 10:56:06'),
(67, 36, 20, NULL, NULL, '2026-07-26', '16:00:00', '18:30:00', 'Dutch', 12, 12, NULL, '2026-03-15 10:56:06');

-- --------------------------------------------------------

--
-- Table structure for table `session_artists`
--

CREATE TABLE `session_artists` (
  `session_id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `session_artists`
--

INSERT INTO `session_artists` (`session_id`, `artist_id`) VALUES
(21, 1),
(22, 1),
(23, 15),
(29, 15),
(23, 16),
(29, 16),
(26, 17),
(28, 17),
(24, 18),
(29, 18),
(27, 19),
(28, 19),
(25, 20),
(28, 20),
(30, 21),
(31, 21),
(32, 22),
(33, 22),
(34, 23),
(35, 23),
(36, 24),
(37, 24),
(38, 25),
(39, 25),
(40, 26),
(41, 26),
(42, 27),
(43, 27);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ticket_prices`
--

INSERT INTO `ticket_prices` (`id`, `session_id`, `ticket_type_id`, `price`, `discount`) VALUES
(1, 1, 1, 35.00, 0.00),
(2, 1, 2, 17.50, 0.00),
(3, 2, 1, 35.00, 0.00),
(4, 2, 2, 17.50, 0.00),
(5, 3, 1, 35.00, 0.00),
(6, 3, 2, 17.50, 0.00),
(7, 4, 1, 45.00, 0.00),
(8, 4, 2, 22.50, 0.00),
(9, 5, 1, 45.00, 0.00),
(10, 5, 2, 22.50, 0.00),
(11, 6, 1, 45.00, 0.00),
(12, 6, 2, 22.50, 0.00),
(13, 7, 1, 45.00, 0.00),
(14, 7, 2, 22.50, 0.00),
(15, 8, 1, 45.00, 0.00),
(16, 8, 2, 22.50, 0.00),
(17, 9, 1, 45.00, 0.00),
(18, 9, 2, 22.50, 0.00),
(19, 10, 1, 45.00, 0.00),
(20, 10, 2, 22.50, 0.00),
(21, 11, 1, 45.00, 0.00),
(22, 11, 2, 22.50, 0.00),
(23, 12, 1, 35.00, 0.00),
(24, 12, 2, 17.50, 0.00),
(25, 13, 1, 35.00, 0.00),
(26, 13, 2, 17.50, 0.00),
(27, 14, 1, 35.00, 0.00),
(28, 14, 2, 17.50, 0.00),
(29, 15, 1, 35.00, 0.00),
(30, 15, 2, 17.50, 0.00),
(31, 16, 1, 35.00, 0.00),
(32, 16, 2, 17.50, 0.00),
(33, 17, 1, 35.00, 0.00),
(34, 17, 2, 17.50, 0.00),
(35, 18, 1, 35.00, 0.00),
(36, 18, 2, 17.50, 0.00),
(37, 19, 1, 35.00, 0.00),
(38, 19, 2, 17.50, 0.00),
(39, 20, 1, 35.00, 0.00),
(40, 20, 2, 17.50, 0.00),
(41, 21, 1, 15.00, 0.00),
(42, 22, 1, 0.00, 0.00),
(43, 23, 1, 75.00, 0.00),
(44, 24, 1, 60.00, 0.00),
(45, 25, 1, 60.00, 0.00),
(46, 26, 1, 60.00, 0.00),
(47, 27, 1, 60.00, 0.00),
(48, 28, 1, 110.00, 0.00),
(49, 29, 1, 110.00, 0.00),
(50, 38, 1, 15.00, 0.00),
(51, 39, 1, 15.00, 0.00),
(52, 32, 1, 15.00, 0.00),
(53, 33, 1, 15.00, 0.00),
(54, 34, 1, 0.00, 0.00),
(55, 35, 1, 0.00, 0.00),
(56, 30, 1, 15.00, 0.00),
(57, 31, 1, 15.00, 0.00),
(58, 40, 1, 15.00, 0.00),
(59, 41, 1, 15.00, 0.00),
(60, 42, 1, 0.00, 0.00),
(61, 43, 1, 0.00, 0.00),
(62, 36, 1, 0.00, 0.00),
(63, 37, 1, 0.00, 0.00),
(64, 44, 1, 17.50, 0.00),
(65, 45, 1, 17.50, 0.00),
(66, 46, 1, 17.50, 0.00),
(67, 47, 1, 17.50, 0.00),
(68, 48, 1, 17.50, 0.00),
(69, 49, 1, 17.50, 0.00),
(70, 50, 1, 17.50, 0.00),
(71, 51, 1, 17.50, 0.00),
(72, 52, 1, 17.50, 0.00),
(73, 53, 1, 17.50, 0.00),
(74, 54, 1, 17.50, 0.00),
(75, 55, 1, 17.50, 0.00),
(76, 56, 1, 17.50, 0.00),
(77, 57, 1, 17.50, 0.00),
(78, 58, 1, 17.50, 0.00),
(79, 59, 1, 17.50, 0.00),
(80, 60, 1, 17.50, 0.00),
(81, 61, 1, 17.50, 0.00),
(82, 62, 1, 17.50, 0.00),
(83, 63, 1, 17.50, 0.00),
(84, 64, 1, 17.50, 0.00),
(85, 65, 1, 17.50, 0.00),
(86, 66, 1, 17.50, 0.00),
(87, 67, 1, 17.50, 0.00),
(88, 44, 3, 60.00, 0.00),
(89, 45, 3, 60.00, 0.00),
(90, 46, 3, 60.00, 0.00),
(91, 47, 3, 60.00, 0.00),
(92, 48, 3, 60.00, 0.00),
(93, 49, 3, 60.00, 0.00),
(94, 50, 3, 60.00, 0.00),
(95, 51, 3, 60.00, 0.00),
(96, 52, 3, 60.00, 0.00),
(97, 53, 3, 60.00, 0.00),
(98, 54, 3, 60.00, 0.00),
(99, 55, 3, 60.00, 0.00),
(100, 56, 3, 60.00, 0.00),
(101, 57, 3, 60.00, 0.00),
(102, 58, 3, 60.00, 0.00),
(103, 59, 3, 60.00, 0.00),
(104, 60, 3, 60.00, 0.00),
(105, 61, 3, 60.00, 0.00),
(106, 62, 3, 60.00, 0.00),
(107, 63, 3, 60.00, 0.00),
(108, 64, 3, 60.00, 0.00),
(109, 65, 3, 60.00, 0.00),
(110, 66, 3, 60.00, 0.00),
(111, 67, 3, 60.00, 0.00);
-- --------------------------------------------------------

--
-- Table structure for table `ticket_types`
--

CREATE TABLE `ticket_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_all_access` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ticket_types`
--

INSERT INTO `ticket_types` (`id`, `name`, `is_all_access`) VALUES
(1, 'Regular', 0),
(2, 'Reduced (Kids U12)', 0),
(3, 'Family', 0);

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
(5, 'visitor', 'Kosisochukwu Ibadun', '733639@student.inholland.nl', '$2y$12$HU.mDMP889/gOWWSgnvM4urnYa1EG9lCvKot1Dc/JNnycAzBv5mHC', '0976455646464', 'lalaland 76', NULL, NULL, '2026-02-11 21:06:31', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `yummy_cuisines`
--

CREATE TABLE `yummy_cuisines` (
  `cuisine_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `yummy_cuisines`
--

INSERT INTO `yummy_cuisines` (`cuisine_id`, `event_id`) VALUES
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
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `artist_albums`
--
ALTER TABLE `artist_albums`
  ADD PRIMARY KEY (`id`),
  ADD KEY `artist_id` (`artist_id`);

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
-- Indexes for table `festival_passes`
--
ALTER TABLE `festival_passes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_festival_passes_event_type` (`event_type_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `artist_albums`
--
ALTER TABLE `artist_albums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `event_types`
--
ALTER TABLE `event_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `festival_passes`
--
ALTER TABLE `festival_passes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `halls`
--
ALTER TABLE `halls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `ticket_types`
--
ALTER TABLE `ticket_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artist_albums`
--
ALTER TABLE `artist_albums`
  ADD CONSTRAINT `fk_artist_albums_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_event_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`);

--
-- Constraints for table `festival_passes`
--
ALTER TABLE `festival_passes`
  ADD CONSTRAINT `fk_festival_passes_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`) ON DELETE CASCADE;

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
