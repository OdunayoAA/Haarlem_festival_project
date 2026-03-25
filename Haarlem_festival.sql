-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3308
-- Generation Time: Mar 24, 2026 at 11:56 PM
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
(2, 'Winnie de Poeh (4+)', 'Story', 'winnie-de-poeh-4', NULL, NULL),
(3, 'Omdenken Podcast', 'Podcast', 'omdenken-podcast', NULL, NULL),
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
(21, 'Karsu', 'Artist', 'karsu', '/assets/jazz/artists/karsu-card.png', 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.'),
(22, 'Evolve', 'Band', 'evolve', '/assets/jazz/artists/evolve-card.png', 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.'),
(23, 'Gumbo Kings', 'Band', 'gumbo-kings', '/assets/jazz/artists/gumbo-kings-card.png', 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.'),
(24, 'Wicked Jazz Sounds', 'Collective', 'wicked-jazz-sounds', '/assets/jazz/artists/wicked-jazz-sounds-card.png', 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.'),
(25, 'Eric Vloeimans & Hotspot', 'Band', 'eric-vloeimans-hotspot', '/assets/jazz/artists/eric-vloeimans-hotspot-card.png', 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.'),
(26, 'Myles Sanko', 'Artist', 'myles-sanko', '/assets/jazz/artists/myles-sanko-card.png', 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.'),
(27, 'The Nordanians', 'Band', 'the-nordanians', '/assets/jazz/artists/the-nordanians-card.png', 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.'),
(28, 'Nicky Romero', 'DJ', 'nicky-romero', '/assets/dance/artists/nicky-romero.png', 'Dutch DJ and producer known for energetic EDM tracks, melodic hooks, and global festival performances.'),
(29, 'Afrojack', 'DJ', 'afrojack', '/assets/dance/artists/afrojack.png', 'Dutch DJ and producer known for electronic hits, collaborations, and powerful festival performances.'),
(30, 'Armin van Buuren', 'DJ', 'armin-van-buuren', '/assets/dance/artists/armin-van-buuren.png', 'Dutch DJ and producer known for trance, festival anthems, and global live performances.'),
(31, 'TiÃƒÆ’Ã‚Â«sto', 'DJ', 'tiesto', '/assets/dance/artists/tiesto.png', 'Dutch DJ and producer famous for headline festival sets, electronic hits, and international influence.'),
(32, 'Hardwell', 'DJ', 'hardwell', '/assets/dance/artists/hardwell.png', 'Dutch DJ and producer recognized for powerful big-room sound, energetic live shows, and major festival appearances.'),
(33, 'Martin Garrix', 'DJ', 'martin-garrix', '/assets/dance/artists/martin-garrix.png', 'Dutch DJ and producer known for chart-topping EDM tracks, festival performances, and a global fan base.');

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
(1, 1, 'Sex ??????n?????? Jazz', '2007-05-04', 'Seductive groove-jazz classic.', 'sex-n-jazz.png', 'https://example.com/sex-n-jazz', 1, 'LISTEN NOW'),
(2, 1, 'Lilywhite Soul', '2011-09-16', 'Velvet lounge-soul shimmer.', 'lily.png', 'https://example.com/lilywhite-soul', 2, 'LISTEN NOW'),
(3, 21, 'Karsu Live in Haarlem', '2026-07-01', 'Sample album entry for local CMS testing.', 'karsu-album-1.png', 'https://example.com/karsu-live-in-haarlem', 1, 'LISTEN NOW'),
(4, 22, 'Evolve After Dark', '2026-07-01', 'Sample album entry for local CMS testing.', 'evolve-album-1.png', 'https://example.com/evolve-after-dark', 1, 'LISTEN NOW'),
(5, 23, 'Gumbo Kings Festival Session', '2026-07-01', 'Sample album entry for local CMS testing.', 'gumbo-kings-album-1.png', 'https://example.com/gumbo-kings-festival-session', 1, 'LISTEN NOW'),
(6, 24, 'Wicked Jazz Nights', '2026-07-01', 'Sample album entry for local CMS testing.', 'wicked-jazz-sounds-album-1.png', 'https://example.com/wicked-jazz-nights', 1, 'LISTEN NOW'),
(7, 25, 'Hotspot Live Set', '2026-07-01', 'Sample album entry for local CMS testing.', 'eric-vloeimans-hotspot-album-1.png', 'https://example.com/hotspot-live-set', 1, 'LISTEN NOW'),
(8, 26, 'Soul in Summer', '2026-07-01', 'Sample album entry for local CMS testing.', 'myles-sanko-album-1.png', 'https://example.com/soul-in-summer', 1, 'LISTEN NOW'),
(9, 27, 'Nordanians On Stage', '2026-07-01', 'Sample album entry for local CMS testing.', 'the-nordanians-album-1.png', 'https://example.com/nordanians-on-stage', 1, 'LISTEN NOW'),
(28, 28, 'Toulouse ', '2012-01-01', '500M listeners', '/assets/dance/artist-details/nicky-romero/albums/toulouse.png', '#', 1, 'LISTEN NOW'),
(29, 28, 'I Could Be the One', '2024-01-01', '1.4B listeners', '/assets/dance/artist-details/nicky-romero/albums/i-could-be-the-one.png', '#', 2, 'LISTEN NOW'),
(30, 28, 'Higher Off The Ground', '2023-01-01', '100M listeners', '/assets/dance/artist-details/nicky-romero/albums/higher-off-the-ground.png', '#', 3, 'LISTEN NOW'),
(31, 29, 'Ten Feet Tall', '2014-01-01', '300M listeners', '/assets/dance/artist-details/afrojack/albums/ten-feet-tall.png', '#', 1, 'LISTEN NOW'),
(32, 29, 'Take Over Control', '2010-01-01', '600M listeners', '/assets/dance/artist-details/afrojack/albums/take-over-control.png', '#', 2, 'LISTEN NOW'),
(33, 29, 'No Beef', '2011-01-01', '200M listeners', '/assets/dance/artist-details/afrojack/albums/no-beef.png', '#', 3, 'LISTEN NOW'),
(34, 30, 'In And Out Of Love', '2008-01-01', '350M listeners', '/assets/dance/artist-details/armin-van-buuren/albums/in-and-out-of-love.png', '#', 1, 'LISTEN NOW'),
(35, 30, 'This Is What It Feels Like', '2013-01-01', '600M listeners', '/assets/dance/artist-details/armin-van-buuren/albums/this-is-what-it-feels-like.png', '#', 2, 'LISTEN NOW'),
(36, 30, 'Blah Blah Blah', '2018-01-01', '300M listeners', '/assets/dance/artist-details/armin-van-buuren/albums/blah-blah-blah.png', '#', 3, 'LISTEN NOW'),
(37, 31, 'Jackie Chan', '2018-01-01', '1B listeners', '/assets/dance/artist-details/tiesto/albums/jackie-chan.png', '#', 1, 'LISTEN NOW'),
(38, 31, 'The Business', '2020-01-01', '1.5B listeners', '/assets/dance/artist-details/tiesto/albums/the-business.png', '#', 2, 'LISTEN NOW'),
(39, 31, 'Lay Low', '2023-01-01', '700M listeners', '/assets/dance/artist-details/tiesto/albums/lay-low.png', '#', 3, 'LISTEN NOW'),
(40, 32, 'Apollo', '2012-01-01', '300M listeners', '/assets/dance/artist-details/hardwell/albums/apollo.png', '#', 1, 'LISTEN NOW'),
(41, 32, 'Spaceman', '2012-01-01', '400M listeners', '/assets/dance/artist-details/hardwell/albums/spaceman.png', '#', 2, 'LISTEN NOW'),
(42, 32, 'Never Say Goodbye', '2013-01-01', '350M listeners', '/assets/dance/artist-details/hardwell/albums/never-say-goodbye.png', '#', 3, 'LISTEN NOW'),
(43, 33, 'In the Name of Love', '2016-01-01', '1.7B listeners', '/assets/dance/artist-details/martin-garrix/albums/in-the-name-of-love.png', '#', 1, 'LISTEN NOW'),
(44, 33, 'Animals', '2013-01-01', '1.5B listeners', '/assets/dance/artist-details/martin-garrix/albums/animals.png', '#', 2, 'LISTEN NOW'),
(45, 33, 'Scared to Be Lonely', '2017-01-01', '1.1B listeners', '/assets/dance/artist-details/martin-garrix/albums/scared-to-be-lonely.png', '#', 3, 'LISTEN NOW');

-- --------------------------------------------------------

--
-- Table structure for table `artist_media`
--

CREATE TABLE `artist_media` (
  `id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `media_type` varchar(100) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `artist_media`
--

INSERT INTO `artist_media` (`id`, `artist_id`, `file_name`, `media_type`, `alt_text`, `sort_order`) VALUES
(92, 28, '/assets/dance/artist-details/nicky-romero/gallery/gallery-6.png', 'gallery', 'Gallery image 6', 6),
(93, 28, '/assets/dance/artist-details/nicky-romero/nicky-career.png', 'career_banner', 'Career banner', 1),
(94, 28, '/assets/dance/artist-details/nicky-romero/nicky-hero.png', 'hero', 'Nicky Romero hero image', 1),
(95, 28, '/assets/dance/artist-details/nicky-romero/top-songs/song-1.png', 'top_song', 'Top song 1', 1),
(96, 28, '/assets/dance/artist-details/nicky-romero/top-songs/song-2.png', 'top_song', 'Top song 2', 2),
(97, 28, '/assets/dance/artist-details/nicky-romero/top-songs/song-3.png', 'top_song', 'Top song 3', 3),
(98, 28, '/assets/dance/artist-details/nicky-romero/top-albums/album-1.png', 'top_album', 'Top album 1', 1),
(99, 28, '/assets/dance/artist-details/nicky-romero/top-albums/album-2.png', 'top_album', 'Top album 2', 2),
(100, 28, '/assets/dance/artist-details/nicky-romero/top-albums/album-3.png', 'top_album', 'Top album 3', 3),
(101, 28, '/assets/dance/artist-details/nicky-romero/gallery/gallery-1.png', 'gallery', 'Gallery image 1', 1),
(102, 28, '/assets/dance/artist-details/nicky-romero/gallery/gallery-2.png', 'gallery', 'Gallery image 2', 2),
(103, 28, '/assets/dance/artist-details/nicky-romero/gallery/gallery-3.png', 'gallery', 'Gallery image 3', 3),
(104, 28, '/assets/dance/artist-details/nicky-romero/gallery/gallery-4.png', 'gallery', 'Gallery image 4', 4),
(105, 28, '/assets/dance/artist-details/nicky-romero/gallery/gallery-5.png', 'gallery', 'Gallery image 5', 5),
(106, 28, '/assets/dance/career-bg.png', 'career_bg', 'Career background', 1),
(107, 28, '/assets/dance/artist-details/nicky-romero/career.png', 'career_image', 'Nicky Romero career image', 2),
(108, 29, '/assets/dance/artist-details/afrojack/afrojack-hero.png', 'hero', 'Afrojack hero image', 1),
(109, 29, '/assets/dance/artist-details/afrojack/top-songs/ten-feet-tall.png', 'top_song', 'Ten Feet Tall', 1),
(110, 29, '/assets/dance/artist-details/afrojack/top-songs/take-over-control.png', 'top_song', 'Take Over Control', 2),
(111, 29, '/assets/dance/artist-details/afrojack/top-songs/no-beef.png', 'top_song', 'No Beef', 3),
(112, 29, '/assets/dance/artist-details/afrojack/top-albums/afrojack-album-1.png', 'top_album', 'Top album 1', 1),
(113, 29, '/assets/dance/artist-details/afrojack/top-albums/afrojack-album-2.png', 'top_album', 'Top album 2', 2),
(114, 29, '/assets/dance/artist-details/afrojack/top-albums/afrojack-album-3.png', 'top_album', 'Top album 3', 3),
(115, 29, '/assets/dance/career-bg.png', 'career_bg', 'Career background', 1),
(116, 29, '/assets/dance/artist-details/afrojack/career-image.png', 'career_image', 'Afrojack career image', 2),
(117, 29, '/assets/dance/artist-details/afrojack/gallery/gallery-1.png', 'gallery', 'Afrojack gallery image 1', 1),
(118, 29, '/assets/dance/artist-details/afrojack/gallery/gallery-2.png', 'gallery', 'Afrojack gallery image 2', 2),
(119, 29, '/assets/dance/artist-details/afrojack/gallery/gallery-3.png', 'gallery', 'Afrojack gallery image 3', 3),
(120, 29, '/assets/dance/artist-details/afrojack/gallery/gallery-4.png', 'gallery', 'Afrojack gallery image 4', 4),
(121, 29, '/assets/dance/artist-details/afrojack/gallery/gallery-5.png', 'gallery', 'Afrojack gallery image 5', 5),
(122, 29, '/assets/dance/artist-details/afrojack/gallery/gallery-6.png', 'gallery', 'Afrojack gallery image 6', 6),
(123, 30, '/assets/dance/artist-details/armin-van-buuren/armin-hero.png', 'hero', 'Armin van Buuren hero image', 1),
(124, 30, '/assets/dance/artist-details/armin-van-buuren/top-songs/track-1.png', 'top_song', 'Top song 1', 1),
(125, 30, '/assets/dance/artist-details/armin-van-buuren/top-songs/track-2.png', 'top_song', 'Top song 2', 2),
(126, 30, '/assets/dance/artist-details/armin-van-buuren/top-songs/track-3.png', 'top_song', 'Top song 3', 3),
(127, 30, '/assets/dance/artist-details/armin-van-buuren/top-albums/album-1.png', 'top_album', 'Top album 1', 1),
(128, 30, '/assets/dance/artist-details/armin-van-buuren/top-albums/album-2.png', 'top_album', 'Top album 2', 2),
(129, 30, '/assets/dance/artist-details/armin-van-buuren/top-albums/album-3.png', 'top_album', 'Top album 3', 3),
(130, 30, '/assets/dance/career-bg.png', 'career_bg', 'Career background', 1),
(131, 30, '/assets/dance/artist-details/armin-van-buuren/career-image.png', 'career_image', 'Armin van Buuren career image', 2),
(132, 30, '/assets/dance/artist-details/armin-van-buuren/gallery/gallery-1.png', 'gallery', 'Armin gallery image 1', 1),
(133, 30, '/assets/dance/artist-details/armin-van-buuren/gallery/gallery-2.png', 'gallery', 'Armin gallery image 2', 2),
(134, 30, '/assets/dance/artist-details/armin-van-buuren/gallery/gallery-3.png', 'gallery', 'Armin gallery image 3', 3),
(135, 30, '/assets/dance/artist-details/armin-van-buuren/gallery/gallery-4.png', 'gallery', 'Armin gallery image 4', 4),
(136, 30, '/assets/dance/artist-details/armin-van-buuren/gallery/gallery-5.png', 'gallery', 'Armin gallery image 5', 5),
(137, 30, '/assets/dance/artist-details/armin-van-buuren/gallery/gallery-6.png', 'gallery', 'Armin gallery image 6', 6),
(138, 31, '/assets/dance/artist-details/tiesto/tiesto-hero.png', 'hero', 'TiÃƒÆ’Ã‚Â«sto hero image', 1),
(139, 31, '/assets/dance/artist-details/tiesto/top-songs/the-right-song.png', 'top_song', 'The Right Song', 1),
(140, 31, '/assets/dance/artist-details/tiesto/top-songs/adagio-for-strings.png', 'top_song', 'Adagio for Strings', 2),
(141, 31, '/assets/dance/artist-details/tiesto/top-songs/the-business.png', 'top_song', 'The Business', 3),
(142, 31, '/assets/dance/artist-details/tiesto/top-albums/album-1.png', 'top_album', 'Album 1', 1),
(143, 31, '/assets/dance/artist-details/tiesto/top-albums/album-2.png', 'top_album', 'Album 2', 2),
(144, 31, '/assets/dance/artist-details/tiesto/top-albums/album-3.png', 'top_album', 'Album 3', 3),
(145, 31, '/assets/dance/career-bg.png', 'career_bg', 'Career background', 1),
(146, 31, '/assets/dance/artist-details/tiesto/career-image.png', 'career_image', 'TiÃƒÆ’Ã‚Â«sto career image', 2),
(147, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-1.png', 'gallery', 'TiÃƒÆ’Ã‚Â«sto gallery 1', 1),
(148, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-2.png', 'gallery', 'TiÃƒÆ’Ã‚Â«sto gallery 2', 2),
(149, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-3.png', 'gallery', 'TiÃƒÆ’Ã‚Â«sto gallery 3', 3),
(150, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-4.png', 'gallery', 'TiÃƒÆ’Ã‚Â«sto gallery 4', 4),
(151, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-5.png', 'gallery', 'TiÃƒÆ’Ã‚Â«sto gallery 5', 5),
(152, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-6.png', 'gallery', 'TiÃƒÆ’Ã‚Â«sto gallery 6', 6),
(153, 32, '/assets/dance/artist-details/hardwell/hardwell-hero.png', 'hero', 'Hardwell hero image', 1),
(154, 32, '/assets/dance/artist-details/hardwell/top-songs/track-1.png', 'top_song', 'Apollo', 1),
(155, 32, '/assets/dance/artist-details/hardwell/top-songs/track-2.png', 'top_song', 'Spaceman', 2),
(156, 32, '/assets/dance/artist-details/hardwell/top-songs/track-3.png', 'top_song', 'Never Say Goodbye', 3),
(157, 32, '/assets/dance/artist-details/hardwell/top-albums/album-1.png', 'top_album', 'Album 1', 1),
(158, 32, '/assets/dance/artist-details/hardwell/top-albums/album-2.png', 'top_album', 'Album 2', 2),
(159, 32, '/assets/dance/artist-details/hardwell/top-albums/album-3.png', 'top_album', 'Album 3', 3),
(160, 32, '/assets/dance/career-bg.png', 'career_bg', 'Career background', 1),
(161, 32, '/assets/dance/artist-details/hardwell/career-image.png', 'career_image', 'Hardwell career image', 2),
(162, 32, '/assets/dance/artist-details/hardwell/gallery/gallery-1.png', 'gallery', 'Hardwell gallery 1', 1),
(163, 32, '/assets/dance/artist-details/hardwell/gallery/gallery-2.png', 'gallery', 'Hardwell gallery 2', 2),
(164, 32, '/assets/dance/artist-details/hardwell/gallery/gallery-3.png', 'gallery', 'Hardwell gallery 3', 3),
(165, 32, '/assets/dance/artist-details/hardwell/gallery/gallery-4.png', 'gallery', 'Hardwell gallery 4', 4),
(166, 32, '/assets/dance/artist-details/hardwell/gallery/gallery-5.png', 'gallery', 'Hardwell gallery 5', 5),
(167, 32, '/assets/dance/artist-details/hardwell/gallery/gallery-6.png', 'gallery', 'Hardwell gallery 6', 6),
(168, 33, '/assets/dance/artist-details/martin-garrix/hero.png', 'hero', 'Martin Garrix hero', 1),
(169, 33, '/assets/dance/artist-details/martin-garrix/top-songs/track-1.png', 'top_song', 'In the Name of Love', 1),
(170, 33, '/assets/dance/artist-details/martin-garrix/top-songs/track-2.png', 'top_song', 'Animals', 2),
(171, 33, '/assets/dance/artist-details/martin-garrix/top-songs/track-3.png', 'top_song', 'Scared to Be Lonely', 3),
(172, 33, '/assets/dance/artist-details/martin-garrix/top-albums/album-1.png', 'top_album', 'Album 1', 1),
(173, 33, '/assets/dance/artist-details/martin-garrix/top-albums/album-2.png', 'top_album', 'Album 2', 2),
(174, 33, '/assets/dance/artist-details/martin-garrix/top-albums/album-3.png', 'top_album', 'Album 3', 3),
(175, 33, '/assets/dance/career-bg.png', 'career_bg', 'Career background', 1),
(176, 33, '/assets/dance/artist-details/martin-garrix/career.png', 'career_image', 'Martin Garrix career image', 2),
(177, 33, '/assets/dance/artist-details/martin-garrix/gallery/gallery-1.png', 'gallery', 'Gallery 1', 1),
(178, 33, '/assets/dance/artist-details/martin-garrix/gallery/gallery-2.png', 'gallery', 'Gallery 2', 2),
(179, 33, '/assets/dance/artist-details/martin-garrix/gallery/gallery-3.png', 'gallery', 'Gallery 3', 3),
(180, 33, '/assets/dance/artist-details/martin-garrix/gallery/gallery-4.png', 'gallery', 'Gallery 4', 4),
(181, 33, '/assets/dance/artist-details/martin-garrix/gallery/gallery-5.png', 'gallery', 'Gallery 5', 5),
(182, 33, '/assets/dance/artist-details/martin-garrix/gallery/gallery-6.png', 'gallery', 'Gallery 6', 6);

-- --------------------------------------------------------

--
-- Table structure for table `artist_stats`
--

CREATE TABLE `artist_stats` (
  `id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `stat_key` varchar(50) NOT NULL,
  `stat_value` varchar(50) NOT NULL,
  `stat_label` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `artist_stats`
--

INSERT INTO `artist_stats` (`id`, `artist_id`, `stat_key`, `stat_value`, `stat_label`, `sort_order`) VALUES
(19, 28, 'countries', '100+', 'Countries played', 1),
(20, 28, 'streams', '2B+', 'Streams Worldwide', 2),
(21, 28, 'years', '10+', 'Years in EDM Scene', 3),
(22, 29, 'countries', '100+', 'Countries played', 1),
(23, 29, 'streams', '1B+', 'Streams Worldwide', 2),
(24, 29, 'years', '15+', 'Years in EDM Scene', 3),
(25, 30, 'countries', '100+', 'Countries played', 1),
(26, 30, 'streams', '2B+', 'Streams Worldwide', 2),
(27, 30, 'years', '20+', 'Years in EDM Scene', 3),
(28, 31, 'countries', '100+', 'Countries played', 1),
(29, 31, 'streams', '10B+', 'Streams Worldwide', 2),
(30, 31, 'years', '30+', 'Years in EDM Scene', 3),
(31, 32, 'countries', '100+', 'Countries played', 1),
(32, 32, 'streams', '3B+', 'Streams Worldwide', 2),
(33, 32, 'years', '15+', 'Years in EDM Scene', 3),
(34, 33, 'countries', '100+', 'Countries played', 1),
(35, 33, 'streams', '5B+', 'Streams Worldwide', 2),
(36, 33, 'years', '10+', 'Years in EDM Scene', 3);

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
-- Table structure for table `cms_page_definitions`
--

CREATE TABLE `cms_page_definitions` (
  `id` int(11) NOT NULL,
  `code` varchar(100) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `page_type` enum('fixed','landing','event-detail') NOT NULL,
  `event_type_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cms_page_definitions`
--

INSERT INTO `cms_page_definitions` (`id`, `code`, `title`, `slug`, `page_type`, `event_type_id`, `is_active`) VALUES
(1, 'fixed-home', 'Haarlem Festival', 'home', 'fixed', NULL, 1),
(2, 'landing-yummy', 'Yummy Experience', 'yummy', 'landing', 2, 1),
(3, 'landing-jazz', 'Haarlem Jazz', 'jazz', 'landing', 1, 1),
(4, 'landing-stories', 'STORIES IN HAARLEM', 'stories', 'landing', 4, 1),
(5, 'landing-dance', 'Dance', 'dance', 'landing', 3, 1),
(6, 'landing-history', 'History', 'history', 'landing', 5, 1);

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
(1, 2, 'Caf?? de Roemer', 'cafe-de-roemer', 'Experience fine dining at Caf?? de Roemer.', 'roemer_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(2, 2, 'Ratatouille', 'ratatouille', 'Experience fine dining at Ratatouille.', 'ratatouille_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(3, 2, 'Restaurant ML', 'restaurant-ml', 'Experience fine dining at Restaurant ML.', 'ml_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(4, 2, 'Restaurant Fris', 'restaurant-fris', 'Experience fine dining at Restaurant Fris.', 'fris_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(5, 2, 'New Vegas', 'new-vegas', 'Experience plant-based dining at New Vegas.', 'vegas_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(6, 2, 'Grand Cafe Brinkman', 'grand-cafe-brinkman', 'Experience the atmosphere at Grand Cafe Brinkman.', 'brinkman_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(7, 2, 'Urban Frenchy Bistro Toujours', 'toujours', 'Experience the bistro style of Toujours.', 'toujours_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(8, 1, 'Gare du South', 'gare-du-south', 'Gare du Nord brings a bold mix of groove, soul and jazz energy to Haarlem, creating a live experience that feels both classic and electric.', '/uploads/event-hero-20260321182336-2aab568a40e6.jpg', 1, '2026-03-09 12:34:04', NULL, NULL),
(9, 4, 'Winnie de Poeh (4+)', 'winnie-de-poeh-4plus', '', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(10, 4, 'Omdenken Podcast', 'omdenken-podcast', 'Live podcast recording with audience.', '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(11, 4, 'The story of Buurderij Haarlem', 'the-story-of-buurderij-haarlem', 'An impact story session connected to Haarlem community life.', '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(12, 4, 'Corrie voor kinderen', 'corrie-voor-kinderen', 'A family-oriented storytelling event.', '/uploads/event-hero-20260320191142-692134344c3c.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(13, 4, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'winnaars-van-verhalenvertel-wedstrijd-verhalen-voor-haarlem', 'Best-of storytelling event. The contest will be organized in June.', '/uploads/event-hero-20260321162434-b783ff511222.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(14, 4, 'Het verhaal van de Oeserzwammerij', 'het-verhaal-van-de-oeserzwammerij', 'A story with impact session.', '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 1, '2026-03-06 11:32:34', NULL, NULL),
(15, 4, 'Flip Thinking Podcast', 'flip-thinking-podcast', 'Live podcast recording with audience.', '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(16, 4, 'Meneer Anansi', 'meneer-anansi', 'Storytelling session for the whole family.', '/uploads/event-hero-20260321160243-9d37d7db2989.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(17, 4, 'Mister Anansi', 'mister-anansi', 'English family storytelling session.', '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(18, 4, 'Podcastlast Haarlem Special', 'podcastlast-haarlem-special', 'Special live podcast session with audience.', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(19, 4, 'De geschiedenis van familie ten Boom', 'de-geschiedenis-van-familie-ten-boom', 'Dutch historical story session with impact.', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(20, 4, 'The history of the Ten Boom Family', 'the-history-of-the-ten-boom-family', 'English historical story session with impact.', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(21, 4, 'Winners of story telling competition, stories for Haarlem', 'winners-of-story-telling-competition-stories-for-haarlem', 'English best-of storytelling event. The contest will be organized in June.', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 1, '2026-03-06 11:32:34', NULL, NULL),
(28, 3, 'Afrojack / TiÃƒÆ’Ã‚Â«sto / Nicky Romero', 'afrojack-ti-sto-nicky-romero', 'A closing multi-DJ experience.', '/uploads/event-hero-20260321185956-2653a3665399.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(29, 1, 'Karsu', 'karsu', 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.', 'karsu-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(30, 1, 'Evolve', 'evolve', 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.', 'evolve-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(31, 1, 'Gumbo Kings', 'gumbo-kings', 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.', 'gumbo-kings-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(32, 1, 'Wicked Jazz Sounds', 'wicked-jazz-sounds', 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.', 'wicked-jazz-sounds-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(33, 1, 'Eric Vloeimans & Hotspot', 'eric-vloeimans-hotspot', 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.', '/uploads/event-hero-20260321182102-bc6c4560c53e.jpg', 1, '2026-03-17 14:43:21', NULL, NULL),
(34, 1, 'Myles Sanko', 'myles-sanko', 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.', 'myles-sanko-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(35, 1, 'The Nordanians', 'the-nordanians', 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.', 'the-nordanians-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(38, 5, 'don kiko', 'don-kiko', 'welcome to kiki', NULL, 1, '2026-03-20 19:50:32', NULL, NULL),
(39, 3, 'Nicky Romero / Afrojack', 'nicky-romero-afrojack', 'A high-energy back2back dance set.', '/assets/dance/events/nicky-romero-afrojack.jpg', 1, '2026-03-11 18:11:15', NULL, NULL),
(40, 3, 'TiÃƒÆ’Ã‚Â«sto', 'tiesto-live', 'A major TiÃƒÆ’Ã‚Â«sto headline set.', '/assets/dance/events/tiesto.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(41, 3, 'Martin Garrix', 'martin-garrix-live', 'A Martin Garrix festival performance.', '/assets/dance/events/martin-garrix.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(42, 3, 'Armin van Buuren', 'armin-van-buuren-live', 'A trance-driven Armin van Buuren live set.', '/assets/dance/events/armin-van-buuren.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(43, 3, 'Hardwell', 'hardwell-live', 'A Hardwell mainstage performance.', '/assets/dance/events/hardwell.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(44, 3, 'Hardwell / Martin Garrix / Armin van Buuren', 'hardwell-martin-garrix-armin-van-buuren', 'A multi-DJ daytime dance event.', '/assets/dance/events/hardwell-martin-garrix-armin.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(45, 3, 'Afrojack / TiÃƒÆ’Ã‚Â«sto / Nicky Romero', 'afrojack-tiesto-nicky-romero', 'A closing multi-DJ experience.', '/assets/dance/events/afrojack-tiesto-nicky-romero.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(46, 5, 'A Stroll Through History', 'history-walking-tour', 'A guided walking tour visiting 9 historic landmarks that define the soul of Haarlem.', '/assets/history/Hero_Section_History_Landing_Page.jpg', 5, '2026-03-24 21:51:18', NULL, NULL),
(47, 5, 'Church of St. Bavo', 'church-of-st-bavo', 'St. Bavo Church stands on the Grote Markt in the very heart of Haarlem.', '/assets/history/Hero-Image_Church_of_St.Bavo.png', 5, '2026-03-24 21:51:18', NULL, NULL),
(48, 5, 'Molen de Adriaan', 'molen-de-adriaan', 'Molen De Adriaan is a traditional Dutch smock mill on the River Spaarne.', '/assets/history/Hero_Section_Molen_de_Adraain.jpg', 5, '2026-03-24 21:51:18', NULL, NULL);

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
(4, 1, 'All-Access Pass', 'Saturday', 'One-day Saturday access for selected Haarlem Jazz events.', 35.00, NULL, 'Capacity limits apply.', 'pass-saturday.png', 'BUY A PASS', '/tickets/jazz-passes/saturday', 4, 1),
(13, 3, 'All-Access pass', 'Friday, Saturday and Sunday', 'Access to the full Haarlem Dance experience across the whole festival weekend.', 250.00, 'Best Value', '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', '/tickets/dance-passes/all-access', 1, 1),
(14, 3, 'All-Access pass', 'Friday', 'One-day Friday access for selected Haarlem Dance events.', 125.00, NULL, '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', '/tickets/dance-passes/friday', 2, 1),
(15, 3, 'All-Access pass', 'Saturday', 'One-day Saturday access for selected Haarlem Dance events.', 150.00, NULL, '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', '/tickets/dance-passes/saturday', 3, 1),
(16, 3, 'All-Access pass', 'Sunday', 'One-day Sunday access for selected Haarlem Dance events.', 150.00, NULL, '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', '/tickets/dance-passes/sunday', 4, 1);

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
(143, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'detail_hero', 'Winnie de Poeh (4+)', 1),
(144, 10, 'omdenken_podcast_hero.jpg', 'detail_hero', 'Omdenken Podcast', 1),
(145, 11, 'buurderij_story_hero.jpg', 'detail_hero', 'The story of Buurderij Haarlem', 1),
(146, 12, 'corrie_kids_hero.jpg', 'detail_hero', 'Corrie voor kinderen', 1),
(147, 13, 'story_competition_nl_hero.jpg', 'detail_hero', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 1),
(148, 14, 'oeserzwammerij_hero.jpg', 'detail_hero', 'Het verhaal van de Oeserzwammerij', 1),
(149, 15, 'flip_thinking_hero.jpg', 'detail_hero', 'Flip Thinking Podcast', 1),
(150, 16, 'meneer_anansi_hero.jpg', 'detail_hero', 'Meneer Anansi', 1),
(151, 17, 'mister_anansi_hero.jpg', 'detail_hero', 'Mister Anansi', 1),
(152, 18, 'podcastlast_special_hero.jpg', 'detail_hero', 'Podcastlast Haarlem Special', 1),
(153, 19, 'ten_boom_nl_hero.jpg', 'detail_hero', 'De geschiedenis van familie ten Boom', 1),
(154, 20, 'ten_boom_eng_hero.jpg', 'detail_hero', 'The history of the Ten Boom Family', 1),
(155, 21, 'story_competition_eng_hero.jpg', 'detail_hero', 'Winners of story telling competition, stories for Haarlem', 1),
(158, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'card_image', 'Winnie de Poeh (4+) card image', 1),
(159, 10, 'omdenken_podcast_hero.jpg', 'card_image', 'Omdenken Podcast card image', 1),
(160, 11, 'buurderij_story_hero.jpg', 'card_image', 'The story of Buurderij Haarlem card image', 1),
(161, 12, 'corrie_kids_hero.jpg', 'card_image', 'Corrie voor kinderen card image', 1),
(162, 13, 'story_competition_nl_hero.jpg', 'card_image', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem card image', 1),
(163, 14, 'oeserzwammerij_hero.jpg', 'card_image', 'Het verhaal van de Oeserzwammerij card image', 1),
(164, 15, 'flip_thinking_hero.jpg', 'card_image', 'Flip Thinking Podcast card image', 1),
(165, 16, 'meneer_anansi_hero.jpg', 'card_image', 'Meneer Anansi card image', 1),
(166, 17, 'mister_anansi_hero.jpg', 'card_image', 'Mister Anansi card image', 1),
(167, 18, 'podcastlast_special_hero.jpg', 'card_image', 'Podcastlast Haarlem Special card image', 1),
(168, 19, 'ten_boom_nl_hero.jpg', 'card_image', 'De geschiedenis van familie ten Boom card image', 1),
(169, 20, 'ten_boom_eng_hero.jpg', 'card_image', 'The history of the Ten Boom Family card image', 1),
(170, 21, 'story_competition_eng_hero.jpg', 'card_image', 'Winners of story telling competition, stories for Haarlem card image', 1),
(173, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'gallery_1', 'Winnie de Poeh (4+) gallery image 1', 1),
(174, 10, 'omdenken_podcast_hero.jpg', 'gallery_1', 'Omdenken Podcast gallery image 1', 1),
(175, 11, 'buurderij main.jpg', 'gallery_1', 'The story of Buurderij Haarlem gallery image 1', 1),
(176, 12, 'corrie_kids_hero.jpg', 'gallery_1', 'Corrie voor kinderen gallery image 1', 1),
(177, 13, 'story_competition_nl_hero.jpg', 'gallery_1', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem gallery image 1', 1),
(178, 14, 'oeserzwammerij_hero.jpg', 'gallery_1', 'Het verhaal van de Oeserzwammerij gallery image 1', 1),
(179, 15, 'flip_thinking_hero.jpg', 'gallery_1', 'Flip Thinking Podcast gallery image 1', 1),
(180, 16, 'Mr Anansi Holding mic.png', 'gallery_1', 'Meneer Anansi gallery image 1', 1),
(181, 17, 'Mr Anansi Holding mic.png', 'gallery_1', 'Mister Anansi gallery image 1', 1),
(182, 18, 'podcastlast_special_hero.jpg', 'gallery_1', 'Podcastlast Haarlem Special gallery image 1', 1),
(183, 19, 'ten_boom_nl_hero.jpg', 'gallery_1', 'De geschiedenis van familie ten Boom gallery image 1', 1),
(184, 20, 'ten_boom_eng_hero.jpg', 'gallery_1', 'The history of the Ten Boom Family gallery image 1', 1),
(185, 21, 'story_competition_eng_hero.jpg', 'gallery_1', 'Winners of story telling competition, stories for Haarlem gallery image 1', 1),
(188, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'gallery_2', 'Winnie de Poeh (4+) gallery image 2', 2),
(189, 10, 'omdenken_podcast_hero.jpg', 'gallery_2', 'Omdenken Podcast gallery image 2', 2),
(190, 11, 'buurderij_story_hero.jpg', 'gallery_2', 'The story of Buurderij Haarlem gallery image 2', 2),
(191, 12, 'corrie_kids_hero.jpg', 'gallery_2', 'Corrie voor kinderen gallery image 2', 2),
(192, 13, 'story_competition_nl_hero.jpg', 'gallery_2', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem gallery image 2', 2),
(193, 14, 'oeserzwammerij_hero.jpg', 'gallery_2', 'Het verhaal van de Oeserzwammerij gallery image 2', 2),
(194, 15, 'flip_thinking_hero.jpg', 'gallery_2', 'Flip Thinking Podcast gallery image 2', 2),
(195, 16, 'mr anansi tailer.jpeg', 'gallery_2', 'Meneer Anansi gallery image 2', 2),
(196, 17, 'mr anansi tailer.jpeg', 'gallery_2', 'Mister Anansi gallery image 2', 2),
(197, 18, 'podcastlast_special_hero.jpg', 'gallery_2', 'Podcastlast Haarlem Special gallery image 2', 2),
(198, 19, 'ten_boom_nl_hero.jpg', 'gallery_2', 'De geschiedenis van familie ten Boom gallery image 2', 2),
(199, 20, 'ten_boom_eng_hero.jpg', 'gallery_2', 'The history of the Ten Boom Family gallery image 2', 2),
(200, 21, 'story_competition_eng_hero.jpg', 'gallery_2', 'Winners of story telling competition, stories for Haarlem gallery image 2', 2),
(203, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'gallery_3', 'Winnie de Poeh (4+) gallery image 3', 3),
(204, 10, 'omdenken_podcast_hero.jpg', 'gallery_3', 'Omdenken Podcast gallery image 3', 3),
(205, 11, 'buurderij_story_hero.jpg', 'gallery_3', 'The story of Buurderij Haarlem gallery image 3', 3),
(206, 12, 'corrie_kids_hero.jpg', 'gallery_3', 'Corrie voor kinderen gallery image 3', 3),
(207, 13, 'story_competition_nl_hero.jpg', 'gallery_3', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem gallery image 3', 3),
(208, 14, 'oeserzwammerij_hero.jpg', 'gallery_3', 'Het verhaal van de Oeserzwammerij gallery image 3', 3),
(209, 15, 'flip_thinking_hero.jpg', 'gallery_3', 'Flip Thinking Podcast gallery image 3', 3),
(210, 16, 'meneer_anansi_hero.jpg', 'gallery_3', 'Meneer Anansi gallery image 3', 3),
(211, 17, 'mister_anansi_hero.jpg', 'gallery_3', 'Mister Anansi gallery image 3', 3),
(212, 18, 'podcastlast_special_hero.jpg', 'gallery_3', 'Podcastlast Haarlem Special gallery image 3', 3),
(213, 19, 'ten_boom_nl_hero.jpg', 'gallery_3', 'De geschiedenis van familie ten Boom gallery image 3', 3),
(214, 20, 'ten_boom_eng_hero.jpg', 'gallery_3', 'The history of the Ten Boom Family gallery image 3', 3),
(215, 21, 'story_competition_eng_hero.jpg', 'gallery_3', 'Winners of story telling competition, stories for Haarlem gallery image 3', 3),
(218, 12, 'event-hero-20260320191142-692134344c3c.jpg', 'hero_section_bg', 'Corrie voor kinderen hero image', 1),
(219, 19, 'event-hero-20260320192059-9ac64d2d016f.jpg', 'hero_section_bg', 'De geschiedenis van familie ten Boom hero image', 1),
(220, 15, 'event-hero-20260321155633-d33d59713c64.jpg', 'hero_section_bg', 'Flip Thinking Podcast hero image', 1),
(221, 14, 'event-hero-20260321160034-ddf91c23c864.webp', 'hero_section_bg', 'Het verhaal van de Oeserzwammerij hero image', 1),
(222, 16, 'event-hero-20260321160243-9d37d7db2989.jpg', 'hero_section_bg', 'Meneer Anansi hero image', 1),
(223, 17, 'event-hero-20260321160346-d4e94f3631a3.jpg', 'hero_section_bg', 'Mister Anansi hero image', 1),
(224, 13, 'event-hero-20260321162434-b783ff511222.jpg', 'hero_section_bg', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem hero image', 1),
(225, 10, 'event-hero-20260321162624-f76c524fca18.jpg', 'hero_section_bg', 'Omdenken Podcast hero image', 1),
(227, 11, 'event-hero-20260321162951-4de41bf66f1a.jpg', 'hero_section_bg', 'The story of Buurderij Haarlem hero image', 1),
(228, 21, 'event-hero-20260321163132-267dbfa432aa.jpg', 'hero_section_bg', 'Winners of story telling competition, stories for Haarlem hero image', 1),
(229, 18, 'event-hero-20260321163208-1b2b644c3ee9.jpg', 'hero_section_bg', 'Podcastlast Haarlem Special hero image', 1),
(230, 20, 'event-hero-20260321163307-0e235cd7e320.jpg', 'hero_section_bg', 'The history of the Ten Boom Family hero image', 1),
(232, 33, 'event-hero-20260321182102-bc6c4560c53e.jpg', 'hero_section_bg', 'Eric Vloeimans & Hotspot hero image', 1),
(233, 8, 'event-hero-20260321182336-2aab568a40e6.jpg', 'hero_section_bg', 'Gare du South hero image', 1),
(234, 28, 'event-hero-20260321185956-2653a3665399.jpg', 'hero_section_bg', 'Afrojack / TiÃƒÆ’Ã‚Â«sto / Nicky Romero hero image', 1);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `address`, `city`) VALUES
(1, 'Caf?? de Roemer', 'Botermarkt 17, 2011 XL', 'Haarlem'),
(2, 'Ratatouille', 'Spaarne 96, 2011 CL', 'Haarlem'),
(3, 'Restaurant ML', 'Kleine Houtstraat 70, 2011 DR', 'Haarlem'),
(4, 'Restaurant Fris', 'Twijnderslaan 7, 2012 BG', 'Haarlem'),
(5, 'New Vegas', 'Koningstraat 5, 2011 TB', 'Haarlem'),
(6, 'Grand Cafe Brinkman', 'Grote Markt 13, 2011 RC', 'Haarlem'),
(7, 'Urban Frenchy Bistro Toujours', 'Oude Groenmarkt 10-12, 2011 HL', 'Haarlem'),
(8, 'Patronaat', 'Zijlsingel 2, 2013 DN', 'Haarlem'),
(9, 'Verhalenhuis Haarlem', 'van Egmondstraat 7, Haarlem-Noord', 'Haarlem'),
(10, 'De Schuur', 'Lange Begijnestraat 9, 2011 HH', 'Haarlem'),
(11, 'Kweekcaf??', 'Kleverlaan 9, 2023 JC', 'Haarlem'),
(12, 'Corrie ten Boom huis', 'Barteljorisstraat 19', 'Haarlem'),
(13, 'Theater Elswout', 'Elswoutslaan 24-a, 2051 AE', 'Overveen'),
(14, 'Lichtfabriek', 'Minckelersweg 2, 2031 EM', 'Haarlem'),
(15, 'Slachthuis', 'Rockplein 6, 2033 KK', 'Haarlem'),
(16, 'Puncher comedy club', 'Grote Markt 10, 2011 RD', 'Haarlem'),
(17, 'XO the Club', 'Grote Markt 8, 2011 RD', 'Haarlem'),
(18, 'Jopenkerk', 'Gedempte Voldersgracht 2, 2011 WD', 'Haarlem'),
(19, 'Caprera Openluchttheater', 'Hoge Duin en Daalseweg 2, 2061 AG', 'Bloemendaal'),
(20, 'Church of St. Bavo', 'Grote Markt 22, 2011 HL', 'Haarlem'),
(21, 'Grote Markt', 'Grote Markt 22, 2011 HL', 'Haarlem'),
(22, 'De Hallen', 'Grote Markt 16, 2011 RD', 'Haarlem'),
(23, 'Proveniershof', 'Grote Houtstraat 142D, 2011 SW', 'Haarlem'),
(24, 'Jopenkerk', 'Gedempte Voldersgracht 2, 2011 WD', 'Haarlem'),
(25, 'Waalse Kerk Haarlem', 'Begijnhof 28, 2011 HE', 'Haarlem'),
(26, 'Molen de Adriaan', 'Papentorenvest 1A, 2011 AV', 'Haarlem'),
(27, 'Amsterdamse Poort', 'Amsterdamse Poort, 2011 BZ', 'Haarlem'),
(28, 'Haarlem\'s Oldest Courtyard', 'Wijde Appelaarsteeg 11G, 2011 HB', 'Haarlem');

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

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`) VALUES
(1, 1, 325.00, 'pending', '2026-03-22 22:17:40'),
(2, 1, 0.00, 'pending', '2026-03-22 22:18:33'),
(3, 6, 80.00, 'pending', '2026-03-23 12:28:15');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `ticket_price_id` int(11) DEFAULT NULL,
  `festival_pass_id` int(11) DEFAULT NULL,
  `is_reservation` tinyint(1) NOT NULL DEFAULT 1,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `reservation_date` date DEFAULT NULL,
  `reservation_session` int(11) DEFAULT NULL,
  `adults` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `children` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `dietary` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `ticket_price_id`, `festival_pass_id`, `is_reservation`, `quantity`, `unit_price`, `reservation_date`, `reservation_session`, `adults`, `children`, `dietary`) VALUES
(1, 1, 101, NULL, 1, 1, 75.00, NULL, NULL, 0, 0, NULL),
(2, 1, NULL, 13, 1, 1, 250.00, NULL, NULL, 0, 0, NULL),
(6, 3, 112, NULL, 1, 5, 10.00, NULL, NULL, 0, 0, NULL),
(7, 3, 113, NULL, 1, 3, 10.00, '2026-07-26', 6, 2, 1, 'jddjnds');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `page_definition_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `event_type_id` int(11) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `slug` varchar(200) DEFAULT NULL,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `page_definition_id`, `event_id`, `event_type_id`, `title`, `slug`, `created_by`) VALUES
(1, 1, NULL, NULL, 'Haarlem Festival', 'home', 1),
(2, 2, NULL, 2, 'Yummy Experience', 'yummy', 1),
(3, NULL, 1, NULL, NULL, NULL, 1),
(4, NULL, 2, NULL, NULL, NULL, 1),
(5, NULL, 3, NULL, NULL, NULL, 1),
(6, NULL, 4, NULL, NULL, NULL, 1),
(7, NULL, 5, NULL, NULL, NULL, 1),
(8, NULL, 6, NULL, NULL, NULL, 1),
(9, NULL, 7, NULL, NULL, NULL, 1),
(10, 3, NULL, 1, 'Haarlem Jazz', 'jazz', 1),
(11, NULL, 8, 1, 'Gare du South', 'gare-du-south', 1),
(100, 4, NULL, 4, 'STORIES IN HAARLEM', 'stories', 1),
(101, NULL, 9, 4, 'Winnie de Poeh (4+)', 'winnie-de-poeh-4plus', 1),
(102, NULL, 10, 4, 'Omdenken Podcast', 'omdenken-podcast', 1),
(103, NULL, 11, 4, 'The story of Buurderij Haarlem', 'the-story-of-buurderij-haarlem', 1),
(104, NULL, 12, 4, 'Corrie voor kinderen', 'corrie-voor-kinderen', 1),
(105, NULL, 13, 4, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'winnaars-van-verhalenvertel-wedstrijd-verhalen-voor-haarlem', 1),
(106, NULL, 14, 4, 'Het verhaal van de Oeserzwammerij', 'het-verhaal-van-de-oeserzwammerij', 1),
(107, NULL, 15, 4, 'Flip Thinking Podcast', 'flip-thinking-podcast', 1),
(108, NULL, 16, 4, 'Meneer Anansi', 'meneer-anansi', 1),
(109, NULL, 17, 4, 'Mister Anansi', 'mister-anansi', 1),
(110, NULL, 18, 4, 'Podcastlast Haarlem Special', 'podcastlast-haarlem-special', 1),
(111, NULL, 19, 4, 'De geschiedenis van familie ten Boom', 'de-geschiedenis-van-familie-ten-boom', 1),
(112, NULL, 20, 4, 'The history of the Ten Boom Family', 'the-history-of-the-ten-boom-family', 1),
(113, NULL, 21, 4, 'Winners of story telling competition, stories for Haarlem', 'winners-of-story-telling-competition-stories-for-haarlem', 1),
(115, NULL, 22, NULL, NULL, NULL, 1),
(116, NULL, 23, NULL, NULL, NULL, 1),
(117, NULL, 24, NULL, NULL, NULL, 1),
(118, NULL, 25, NULL, NULL, NULL, 1),
(119, NULL, 26, NULL, NULL, NULL, 1),
(120, NULL, 27, NULL, NULL, NULL, 1),
(121, NULL, 28, 3, 'Afrojack / TiÃƒÆ’Ã‚Â«sto / Nicky Romero', 'afrojack-ti-sto-nicky-romero', 1),
(122, NULL, 33, 1, 'Eric Vloeimans & Hotspot', 'eric-vloeimans-hotspot', 1),
(123, NULL, 30, NULL, NULL, NULL, 1),
(124, NULL, 31, NULL, NULL, NULL, 1),
(125, NULL, 29, NULL, NULL, NULL, 1),
(126, NULL, 34, NULL, NULL, NULL, 1),
(127, NULL, 35, NULL, NULL, NULL, 1),
(128, NULL, 32, NULL, NULL, NULL, 1),
(131, NULL, 38, 5, 'don kiko', 'don-kiko', 1),
(138, 5, NULL, 3, 'Dance', 'dance', 1),
(139, NULL, NULL, 3, 'Nicky Romero', 'nicky-romero', 1),
(140, NULL, NULL, 3, 'Afrojack', 'afrojack', 1),
(141, NULL, NULL, 3, 'Armin van Buuren', 'armin-van-buuren', 1),
(142, NULL, NULL, 3, 'TiÃƒÆ’Ã‚Â«sto', 'tiesto', 1),
(143, NULL, NULL, 3, 'Hardwell', 'hardwell', 1),
(144, NULL, NULL, 3, 'Martin Garrix', 'martin-garrix', 1),
(150, 6, NULL, 5, 'History', 'history', 5),
(151, NULL, 47, 5, 'Church of St. Bavo', 'church-of-st-bavo', 5),
(152, NULL, 48, 5, 'Molen de Adriaan', 'molen-de-adriaan', 5);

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
(1, 1, 'hero_banner', NULL, '{\"eyebrow\":\"THE\",\"wordmark\":\"HAARLEM\",\"ribbonText\":\"FESTIVAL\",\"imageAlt\":\"Haarlem festival skyline\"}', '/assets/homepage/hero-banner.jpg', 10, 1, NULL, NULL, NULL, NULL),
(2, 1, 'about_section', 'Experience Haarlem through one festival.', '{\"body\":\"<p>Welcome to Haarlem, where heritage and creativity meet modern life. From historic streets and live music venues to bold menus and intimate stages, the city invites discovery at every turn.</p><p>Through five themes History, Jazz, Yummy, Dance, and Stories, the festival offers one shared way to explore Haarlem from morning into the night.</p>\",\"statsDaysLabel\":\"days\",\"statsEventsLabel\":\"event types\",\"statsVenuesLabel\":\"venues\",\"secondaryImage\":\"/assets/homepage/about-secondary.jpg\"}', '/assets/homepage/about-primary.jpg', 20, 1, NULL, NULL, NULL, 'About'),
(3, 1, 'jazz_card', 'Jazz after sunset.', '<p>Looking for something smoother? Haarlem''s jazz bars offer warm lights, live instruments, and the kind of sets that pull a night into focus.</p>', '/assets/homepage/jazz-card.jpg', 60, 1, 'Explore Jazz', '/jazz', NULL, 'Jazz'),
(4, 1, 'yummy_card', 'Taste the festival.', '<p>Find special festival menus, local ingredients, and memorable tables across Haarlem''s food scene.</p>', '/assets/homepage/yummy-card.jpg', 80, 1, 'Explore Yummy', '/yummy', NULL, 'Yummy'),
(5, 1, 'dance_card', 'Late-night beats in Haarlem.', '<p>When the city gets darker, the dance floors, DJs, and club nights keep the energy moving.</p>', '/assets/homepage/dance-card.jpg', 70, 1, 'Explore Dance', '/dance', NULL, 'Dance'),
(6, 1, 'stories_card', 'Stories that stay with you.', '<p>Discover family shows, live podcasts, and intimate performances that turn listening into an event.</p>', '/assets/homepage/stories-card.jpg', 50, 1, 'Explore Stories', '/stories', NULL, 'Stories'),
(7, 1, 'history_card', 'History in every street.', '<p>Walk through courtyards, churches, and city routes that still shape Haarlem today.</p>', '/assets/history/Grote_Markt_History_Landing_Page.png', 40, 1, NULL, NULL, NULL, 'History'),
(348, 1, 'explore', 'Ready to experience Haarlem from every angle?', '<p>Move from historic landmarks and spoken-word rooms to jazz stages, dance floors, and restaurant tables. Every part of the city gives the festival a different mood.</p>', NULL, 30, 1, 'Check locations', '#home-locations', NULL, 'Explore'),
(349, 1, 'explore_tile_a', 'History', 'Hidden courtyards, monuments, and stories in stone.', '/assets/history/Hero_Image_History_Landing_Pages.jpg', 31, 1, NULL, NULL, NULL, NULL),
(350, 1, 'explore_tile_b', 'Stories', 'Family shows, podcasts, and performances that pull you in.', '/assets/homepage/stories-tile.jpg', 32, 1, NULL, NULL, NULL, NULL),
(351, 1, 'explore_tile_c', 'Jazz', 'Late sets, intimate stages, and warm city nights.', '/assets/homepage/jazz-card.jpg', 33, 1, NULL, NULL, NULL, NULL),
(352, 1, 'explore_tile_d', 'Yummy', 'Festival menus and local flavors worth planning around.', '/assets/homepage/yummy-card.jpg', 34, 1, NULL, NULL, NULL, NULL),
(353, 1, 'locations', 'Check locations', '{\"body\":\"<p>Filter the venues by event type and see where the festival comes to life across Haarlem.</p>\",\"filterHeading\":\"Filter by event type\",\"filterHelp\":\"Browse the venues connected to each part of the festival.\",\"allLabel\":\"All\",\"mapImage\":\"/assets/homepage/locations-map.png\"}', NULL, 90, 1, NULL, NULL, NULL, NULL),
(8, 2, 'hero_banner', 'YUMMY!', 'Enjoy special festival menus, unique flavors, and local restaurants at their best. Discover, dine, and enjoy the city\'s culinary side.', 'yummy_hero_salad.png', 0, 1, NULL, NULL, NULL, NULL),
(9, 2, 'about_section', 'The YUMMY Experience', 'YUMMY celebrates the joy of food, craftsmanship, and shared moments. Local restaurants create unique festival menus, giving visitors the chance to taste Haarlem in a fresh and memorable way.', 'yummy_taste_of_craft.jpg', 0, 1, NULL, NULL, NULL, 'About'),
(10, 2, 'how_it_works', 'Step 1', 'See all participating YUMMY restaurants and their festival menus.', 'icon_search.png', 0, 1, NULL, NULL, NULL, NULL),
(11, 2, 'how_it_works', 'Step 2', 'Select the date and session that fits your schedule.', 'icon_clock.png', 0, 1, NULL, NULL, NULL, NULL),
(12, 2, 'how_it_works', 'Step 3', 'Add guests, include any allergies, and confirm your booking.', 'icon_reserve.png', 0, 1, NULL, NULL, NULL, NULL),
(13, 2, 'restaurant_cards', 'Our Restaurants', 'Discover the participating restaurants and reserve your table.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(14, 3, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(15, 3, 'about_us', 'About us', 'Caf?? de Roemer is a charming restaurant in the heart of Haarlem, known for its cozy atmosphere and honest Dutch cuisine with a modern twist. The kitchen focuses on seasonal ingredients sourced locally.', 'about_roemer.jpg', 0, 1, NULL, NULL, NULL, NULL),
(16, 3, 'sessions_timing', 'Sessions & Timing', 'Caf?? de Roemer offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed dinner.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(17, 3, 'pricing', 'Available Food & Pricing', 'Experience the finest Dutch cuisine at Caf?? de Roemer during The Festival. A carefully crafted menu for both adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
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
(33, 6, 'about_us', 'About us', 'Restaurant Fris lives up to its name ??? fresh, light, and full of character. Known for its philosophy of using light, sour, and fresh flavors to create balanced and exciting menus that celebrate local produce.', 'fris_session.jpg', 0, 1, NULL, NULL, NULL, NULL),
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
(45, 8, 'about_us', 'About us', 'Grand Cafe Brinkman is a Haarlem institution, situated right on the famous Grote Markt. Known for its grand caf?? atmosphere, Brinkman serves classic Dutch and European dishes with a modern twist.', 'brinkman_session.jpg', 0, 1, NULL, NULL, NULL, NULL),
(46, 8, 'sessions_timing', 'Sessions & Timing', 'Grand Cafe Brinkman offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and sociable meal.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(47, 8, 'pricing', 'Available Food & Pricing', 'Experience the vibrant atmosphere of Grand Cafe Brinkman during The Festival. A diverse menu of classic grand caf?? dishes with a modern twist, suitable for every palate.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(48, 8, 'chef', 'The Brinkman Team', 'Led by a team of culinary experts, the kitchen at Grand Cafe Brinkman is the heart of Haarlem\'s market square, serving classic grand caf?? dishes with a modern twist suitable for every palate.', 'brinkman_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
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
(60, 11, 'event_hero', NULL, 'Gare du Nord brings a bold mix of groove, soul and jazz energy to Haarlem, creating a live experience that feels both classic and electric.', '/uploads/cms-20260321183829-e9b75e859b91.jpg', 1, 1, NULL, NULL, NULL, NULL),
(61, 11, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(62, 11, 'event_description', 'About this performance', 'Formed in 2001 as the Dutch-Belgian duo Doc (Ferdi Lancee) and Inca (Barend Fransen), Gare du Nord broke through with (In Search Of) Excellounge - a debut whose warm, lounge-jazz signature helped set the tone for everything that followed. After the original duo split in 2013, the project continued to tour and perform with a new live line-up, keeping that unmistakable ???after-hours club??? atmosphere at the center.\r\n\r\nMusically, Gare du Nord lives in the sweet spot between downtempo lounge, funky jazz, and soulful songwriting - where the rhythm section stays smooth and steady, keys add a velvet glow, and sax lines drift through the mix like perfume in the air. The arrangements feel polished but never sterile: grooves breathe, melodies linger, and the whole sound is built for mood - whether it???s a candlelit room, a night drive, or a packed venue moving in slow motion.\r\n\r\nTheir catalogue moves through stylish, theme-driven eras - from the early lounge identity of Excellounge and Kind of Cool to the more song-forward ???love trilogy??? period around Sex ???n??? Jazz and Love for Lunch. And beyond albums, their music has popped up in mainstream culture too (including placements in Six Feet Under).\r\nLive, Gare du Nord leans into the club band feel: elegant grooves, big dynamic swells, and a strong vocalist presence - the kind of set that???s equally perfect for leaning back and soaking it in, or locking into the rhythm and letting it carry you.\r\n\r\nLine-up: Vocals / Guitar - Aron Raams | Lead Vocals - Leona Philippo | Keys - Ferry Lagendijk | Bass - Sven Happel | Drums - Marc Schenk | Sax / EWI - Miguel Boelens', NULL, 3, 1, NULL, NULL, NULL, NULL),
(63, 11, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(64, 11, 'gallery', 'Gallery', NULL, '/uploads/cms-20260321183402-7046e2ed6a8f.jpg', 5, 1, NULL, NULL, NULL, NULL),
(97, 100, 'hero_banner', 'STORIES IN HAARLEM', '{\"subtitle\":\"Discover family stories, impact stories, and live podcast recordings across Haarlem during the festival weekend.\",\"eyebrow\":\"TELLING\",\"subline\":\"IN HAARLEM\"}', '/uploads/841f34f77fe575fe595b94e000537aee.jpg', 0, 1, NULL, NULL, NULL, NULL),
(102, 100, 'story_info', NULL, '{\"expectTitle\": \"WHAT TO EXPECT\", \"expectBody\": \"At Stories in Haarlem, every performance opens a door into a new world. Across cozy venues, theatres, cafÃƒÆ’Ã‚Â©s, and cultural spaces, storytellers share tales shaped by history, humor, imagination, and personal experience.\\r\\n\\r\\nYou might hear a childrenÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢s story in the afternoon, join a live podcast recording at night, or listen to local voices sharing stories with impact. The festival invites everyone to slow down, gather, and experience Haarlem through words.\", \"budgetTitle\": \"BUDGET FRIENDLY\", \"budgetBody\": \"Low on budget? DonÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢t worry,couple of story telling sessions donÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢t have a fee. You reserve a seat to guarantee entry, and after the performance you donate what you can based on how much you enjoyed it. \\r\\n\\r\\nThis keeps the festival accessible, while still supporting the storytellers and venues.\", \"buttonLabel\": \"View all story schedules\", \"buttonHref\": \"/stories/schedule\", \"galleryImage1\": \"/uploads/cms-20260321104125-02b98f9b8bf2.jpg\", \"galleryImage2\": \"/uploads/cms-20260321104125-d2189de36e35.jpg\", \"galleryImage3\": \"/uploads/cms-20260321104125-9bdede514797.jpg\", \"galleryImage4\": \"/uploads/cms-20260321104125-76d1dce0350b.jpg\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(103, 101, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"Winnie the Pooh brings a beloved classic to Haarlem. A. A. Milne\'s gentle bear from the Hundred Acre Wood arrives with warmth, comfort, and playful wonder for younger audiences and their families.\", \"paragraphTwo\": \"In this family performance, Pooh, Piglet, Eeyore, and Tigger guide the audience through small adventures full of humor, warmth, and honey-sweet surprises.\", \"paragraphThree\": \"Children enjoy the playful storytelling while adults notice the quiet themes of friendship, patience, and courage in everyday worries.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Winnie de Poeh ??? Hundred Acre Tales\"}', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 1, 1, 'Reserve your seat', '/stories', 'A playful Winnie de Poeh storytelling hour for children aged 4+ and their families.', NULL),
(104, 102, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A live Omdenken podcast recording with audience participation at De Schuur.\", \"paragraphTwo\": \"Expect an evening built around sharp observations, live conversation, and audience energy.\", \"paragraphThree\": \"Reserve ahead if you want to be part of the room during the recording.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Omdenken Podcast\"}', 'omdenken_podcast_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A live Omdenken podcast recording with audience participation at De Schuur.', NULL),
(105, 103, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"An English-language impact story connected to Buurderij Haarlem and the local community.\", \"paragraphTwo\": \"This session explores place, people, and everyday initiatives that shape shared city life.\", \"paragraphThree\": \"The event uses a pay-as-you-like model while still requiring reservation.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"The story of Buurderij Haarlem\"}', 'buurderij_story_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'An English-language community story about Buurderij Haarlem and local impact.', NULL),
(106, 104, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A family story session inspired by the world around Corrie ten Boom.\", \"paragraphTwo\": \"This Friday afternoon program welcomes younger listeners inside a meaningful historic setting.\", \"paragraphThree\": \"The session uses a pay-as-you-like model while staying family-friendly and accessible.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Corrie voor kinderen\"}', 'corrie_kids_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A warm family storytelling session in the Corrie ten Boom house.', NULL),
(107, 105, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A best-of Story session featuring winners from the Haarlem storytelling competition.\", \"paragraphTwo\": \"The competition is organized in June and the winning storytellers return in July for this showcase.\", \"paragraphThree\": \"Reserve ahead if you want to experience the strongest festival voices in one evening.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem\"}', 'story_competition_nl_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A best-of evening with winners from the Haarlem storytelling competition.', NULL),
(108, 106, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A Dutch impact story about the Oeserzwammerij and the people behind it.\", \"paragraphTwo\": \"This session connects storytelling with local initiative, people, and community relevance.\", \"paragraphThree\": \"The event uses a pay-as-you-like model while keeping reservation available.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Het verhaal van de Oeserzwammerij\"}', 'oeserzwammerij_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A Dutch impact story about the Oeserzwammerij initiative.', NULL),
(109, 107, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A live English podcast session built around Flip Thinking and audience energy.\", \"paragraphTwo\": \"This session is for listeners who enjoy reflective conversation with a live-performance edge.\", \"paragraphThree\": \"Reserve early if you want to be part of the room during the recording.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Flip Thinking Podcast\"}', 'flip_thinking_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A live English Flip Thinking podcast session with audience.', NULL),
(110, 108, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A Dutch Anansi storytelling performance for all ages in Theater Elswout.\", \"paragraphTwo\": \"This weekend family program combines humor, rhythm, and classic trickster energy.\", \"paragraphThree\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Meneer Anansi\"}', 'meneer_anansi_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A Dutch Anansi performance for all ages in Theater Elswout.', NULL),
(111, 109, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"An English Anansi storytelling performance for all ages in Theater Elswout.\", \"paragraphTwo\": \"This weekend family program combines humor, rhythm, and classic trickster energy for English-speaking audiences.\", \"paragraphThree\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Mister Anansi\"}', 'mister_anansi_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'An English Anansi performance for all ages in Theater Elswout.', NULL),
(112, 110, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A Haarlem special podcast recording created for a live audience.\", \"paragraphTwo\": \"This session brings local atmosphere and live podcast energy into the Story festival weekend.\", \"paragraphThree\": \"Reserve early if you want to be present during the recording.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Podcastlast Haarlem Special\"}', 'podcastlast_special_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A Haarlem special live podcast recording for audience members aged 12+.', NULL),
(113, 111, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"A Dutch storytelling session about the history of the Ten Boom family.\", \"paragraphTwo\": \"The program connects historical narrative, place, and reflection in an intimate setting.\", \"paragraphThree\": \"This event uses a pay-as-you-like model while keeping reservation available.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"De geschiedenis van familie ten Boom\"}', 'ten_boom_nl_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'A Dutch storytelling session on the history of the Ten Boom family.', NULL),
(114, 112, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"An English storytelling session about the history of the Ten Boom family.\", \"paragraphTwo\": \"The program connects historical narrative, place, and reflection in an intimate setting.\", \"paragraphThree\": \"This event uses a pay-as-you-like model while keeping reservation available.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"The history of the Ten Boom Family\"}', 'ten_boom_eng_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'An English storytelling session on the history of the Ten Boom family.', NULL),
(115, 113, 'hero', NULL, '{\"backLabel\": \"Back\", \"paragraphOne\": \"An English best-of session with competition winners and stories for Haarlem.\", \"paragraphTwo\": \"The competition is organized in June and the winning storytellers return in July for this showcase.\", \"paragraphThree\": \"Reserve ahead if you want to experience the strongest festival voices in one evening.\", \"imageCaption\": null, \"reserveLabel\": \"Reserve your seat\", \"imageAlt\": \"Winners of story telling competition, stories for Haarlem\"}', 'story_competition_eng_hero.jpg', 1, 1, 'Reserve your seat', '/stories', 'An English best-of session with competition winners and stories for Haarlem.', NULL),
(133, 122, 'event_hero', NULL, 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(134, 123, 'event_hero', NULL, 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(135, 124, 'event_hero', NULL, 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(136, 125, 'event_hero', NULL, 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(137, 126, 'event_hero', NULL, 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(138, 127, 'event_hero', NULL, 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(139, 128, 'event_hero', NULL, 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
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
(198, 101, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Winnie de Poeh (4+) scene one\", \"galleryImage2Alt\": \"Winnie de Poeh (4+) scene two\", \"galleryImage3Alt\": \"Winnie de Poeh (4+) cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(199, 102, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Omdenken Podcast scene one\", \"galleryImage2Alt\": \"Omdenken Podcast scene two\", \"galleryImage3Alt\": \"Omdenken Podcast cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(200, 103, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"The story of Buurderij Haarlem scene one\", \"galleryImage2Alt\": \"The story of Buurderij Haarlem scene two\", \"galleryImage3Alt\": \"The story of Buurderij Haarlem cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(201, 104, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Corrie voor kinderen scene one\", \"galleryImage2Alt\": \"Corrie voor kinderen scene two\", \"galleryImage3Alt\": \"Corrie voor kinderen cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(202, 105, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem scene one\", \"galleryImage2Alt\": \"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem scene two\", \"galleryImage3Alt\": \"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(203, 106, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Het verhaal van de Oeserzwammerij scene one\", \"galleryImage2Alt\": \"Het verhaal van de Oeserzwammerij scene two\", \"galleryImage3Alt\": \"Het verhaal van de Oeserzwammerij cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(204, 107, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Flip Thinking Podcast scene one\", \"galleryImage2Alt\": \"Flip Thinking Podcast scene two\", \"galleryImage3Alt\": \"Flip Thinking Podcast cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(205, 108, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Meneer Anansi scene one\", \"galleryImage2Alt\": \"Meneer Anansi scene two\", \"galleryImage3Alt\": \"Meneer Anansi cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(206, 109, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Mister Anansi scene one\", \"galleryImage2Alt\": \"Mister Anansi scene two\", \"galleryImage3Alt\": \"Mister Anansi cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(207, 110, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Podcastlast Haarlem Special scene one\", \"galleryImage2Alt\": \"Podcastlast Haarlem Special scene two\", \"galleryImage3Alt\": \"Podcastlast Haarlem Special cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(208, 111, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"De geschiedenis van familie ten Boom scene one\", \"galleryImage2Alt\": \"De geschiedenis van familie ten Boom scene two\", \"galleryImage3Alt\": \"De geschiedenis van familie ten Boom cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(209, 112, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"The history of the Ten Boom Family scene one\", \"galleryImage2Alt\": \"The history of the Ten Boom Family scene two\", \"galleryImage3Alt\": \"The history of the Ten Boom Family cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(210, 113, 'gallery', 'Gallery', '{\"galleryTitle\": \"Gallery\", \"galleryImage1Alt\": \"Winners of story telling competition, stories for Haarlem scene one\", \"galleryImage2Alt\": \"Winners of story telling competition, stories for Haarlem scene two\", \"galleryImage3Alt\": \"Winners of story telling competition, stories for Haarlem cast photo\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(217, 100, 'about_section', 'Haarlem, TOLD  live.', '{\"body\": \"Stories in Haarlem lets you explore the city by listening. During the festival weekend, spoken tales, childrenÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢s stories, live podcasts, and local impact sessions unfold across intimate rooms and cultural stages all around Haarlem. Events run in Dutch and English with options for different ages. Some sessions are pay-as-you-like: reserve a seat, then contribute what you can to keep storytelling accessible for everyone.\", \"paragraphOne\": null, \"paragraphTwo\": null, \"imageAlt\": \"the man talking\"}', '/uploads/cms-20260321100259-363106c9b403.jpg', 1, 1, 'View story highlights', '/stories#story-highlights', 'The city as a stage', 'About'),
(218, 101, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nTicket price: EUR 6.00 per person.\\nPeople with the HaarlemPas get 25% discount on Stories in Haarlem events.\\nBest for age 4+ young children can easily follow the show and enjoy the calm atmosphere.\\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord.\\nArrival: 10 to 15 minutes early to settle in and choose a good seat.\", \"leftInfoNote\": \"Reservation is recommended. Choose a time slot in the schedule below.\", \"rightInfoTitle\": \"Career highlights\", \"rightInfoBody\": \"Debuted in Milne\'s Winnie-the-Pooh (1926) and quickly became a beloved classic of children\'s literature.\\nReached a truly global audience and was translated into many languages.\\nA gentle family favorite that works well for mixed-age festival audiences.\\nFrequently used in school and early-learning settings to support imagination and listening.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(219, 102, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nTicket price: EUR 12.50 per person.\\nPeople with the HaarlemPas get 25% discount on paid Story events.\\nBest for age 16+.\\nLocation: De Schuur, Lange Begijnestraat 9, 2011 HH Haarlem.\", \"leftInfoNote\": \"Reservation is recommended for this live recording.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A podcast recording with audience that fits listeners who enjoy live conversation, reflection, and sharp thinking.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(220, 103, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: English (ENG)\\nPricing model: Pay as you like.\\nBest for age 16+.\\nLocation: Kweekcafe, Kleverlaan 9, 2023 JC Haarlem.\", \"leftInfoNote\": \"A reservation is still recommended to guarantee entry.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A community-centered Story event that connects local place, food, people, and impact.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(221, 104, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nPricing model: Pay as you like.\\nBest for age 10+.\\nLocation: Corrie ten Boom huis, Barteljorisstraat 19, Haarlem.\", \"leftInfoNote\": \"Reservation is recommended to guarantee entry.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A family-focused Story event with room for listening, reflection, and gentle storytelling.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(222, 105, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nTicket price: EUR 12.50.\\nBest for age 12+.\\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord.\", \"leftInfoNote\": \"Competition showcase seats are best reserved in advance.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A concentrated evening of competition winners and standout storytelling for Haarlem.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(223, 106, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nPricing model: Pay as you like.\\nBest for age 16+.\\nLocation: Kweekcafe, Kleverlaan 9, 2023 JC Haarlem.\", \"leftInfoNote\": \"Reservation is recommended to guarantee entry.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A Story session built around impact, initiative, and local meaning.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(224, 107, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: English (ENG)\\nTicket price: EUR 12.50.\\nBest for age 16+.\\nLocation: De Schuur, Lange Begijnestraat 9, 2011 HH Haarlem.\", \"leftInfoNote\": \"Reservation is recommended for this live recording.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A live audience podcast session that turns ideas into a shared evening experience.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(225, 108, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nTicket price: EUR 10.00.\\nBest for age 2-102.\\nLocation: Theater Elswout, Elswoutslaan 24-a, 2051 AE Overveen.\", \"leftInfoNote\": \"This family session works well for children, parents, and grandparents.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A warm Story performance with recognizable character energy and all-ages appeal.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(226, 109, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: English (ENG)\\nTicket price: EUR 10.00.\\nBest for age 2-102.\\nLocation: Theater Elswout, Elswoutslaan 24-a, 2051 AE Overveen.\", \"leftInfoNote\": \"This family session works well for children, parents, and grandparents.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A lively all-ages Story performance designed for English-speaking visitors and families.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(227, 110, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nTicket price: EUR 12.50.\\nBest for age 12+.\\nLocation: De Schuur, Lange Begijnestraat 9, 2011 HH Haarlem.\", \"leftInfoNote\": \"Reservation is recommended for this live recording.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A live audience Story event shaped as a Haarlem-focused podcast special.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(228, 111, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: Dutch (NL)\\nPricing model: Pay as you like.\\nBest for age 12+.\\nLocation: Corrie ten Boom huis, Barteljorisstraat 19, Haarlem.\", \"leftInfoNote\": \"Reservation is recommended to guarantee entry.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A historical Story session with a strong sense of place and memory.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(229, 112, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: English (ENG)\\nPricing model: Pay as you like.\\nBest for age 12+.\\nLocation: Corrie ten Boom huis, Barteljorisstraat 19, Haarlem.\", \"leftInfoNote\": \"Reservation is recommended to guarantee entry.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A historical Story session for English-speaking visitors with a strong sense of place.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(230, 113, 'story_info_panels', NULL, '{\"leftInfoTitle\": \"Tickets & more information\", \"leftInfoBody\": \"Language: English (ENG)\\nTicket price: EUR 12.50.\\nBest for age 12+.\\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord.\", \"leftInfoNote\": \"Competition showcase seats are best reserved in advance.\", \"rightInfoTitle\": \"About this session\", \"rightInfoBody\": \"A concentrated evening of competition winners and standout storytelling for Haarlem in English.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(233, 101, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Pooh and the Honey Tree\", \"highlight1Body\": \"Pooh\'s honey craving becomes a sticky beehive adventure, but his clever plan gets him trapped until friends help him out.\", \"highlight1Image\": \"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\", \"highlight2Title\": \"Winnie The Ice Man\", \"highlight2Body\": \"A playful wintery stage moment where Pooh explores surprise, weather, and wonder with the audience.\", \"highlight2Image\": \"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\", \"highlight3Title\": \"Eeyore\'s Lost Tail\", \"highlight3Body\": \"When Eeyore\'s tail disappears, the Hundred Acre Wood teams up to find it and lift his day.\", \"highlight3Image\": \"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(234, 102, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Live audience energy\", \"highlight1Body\": \"The audience becomes part of the evening atmosphere and the rhythm of the recording.\", \"highlight1Image\": \"omdenken_podcast_hero.jpg\", \"highlight2Title\": \"Omdenken live\", \"highlight2Body\": \"The format turns reflection and humor into a shared live experience.\", \"highlight2Image\": \"omdenken_podcast_hero.jpg\", \"highlight3Title\": \"Festival recording\", \"highlight3Body\": \"This session brings the podcast format directly into the Story festival program.\", \"highlight3Image\": \"omdenken_podcast_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(235, 103, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Local voices\", \"highlight1Body\": \"The story is rooted in people and initiatives close to Haarlem life.\", \"highlight1Image\": \"buurderij main.jpg\", \"highlight2Title\": \"Community rhythm\", \"highlight2Body\": \"The session connects storytelling with social and neighborhood impact.\", \"highlight2Image\": \"buurderij main.jpg\", \"highlight3Title\": \"Shared reflection\", \"highlight3Body\": \"It invites the audience to think about what local community really means.\", \"highlight3Image\": \"buurderij main.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(236, 104, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Historic setting\", \"highlight1Body\": \"The location adds context and atmosphere to the storytelling experience.\", \"highlight1Image\": \"corrie_kids_hero.jpg\", \"highlight2Title\": \"Family focus\", \"highlight2Body\": \"The pace and tone are suitable for younger listeners and parents.\", \"highlight2Image\": \"corrie_kids_hero.jpg\", \"highlight3Title\": \"Accessible format\", \"highlight3Body\": \"The pay-as-you-like model keeps the event open to a wide audience.\", \"highlight3Image\": \"corrie_kids_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(237, 105, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Winner showcase\", \"highlight1Body\": \"The strongest competition entries are brought together in one curated program.\", \"highlight1Image\": \"story_competition_nl_hero.jpg\", \"highlight2Title\": \"Festival best of\", \"highlight2Body\": \"This is one of the clearest ways to sample multiple storytelling voices in one visit.\", \"highlight2Image\": \"story_competition_nl_hero.jpg\", \"highlight3Title\": \"City stories\", \"highlight3Body\": \"The session keeps Haarlem itself at the center of the program.\", \"highlight3Image\": \"story_competition_nl_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(238, 106, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Impact focus\", \"highlight1Body\": \"The session looks at action, people, and outcomes rather than spectacle.\", \"highlight1Image\": \"oeserzwammerij_hero.jpg\", \"highlight2Title\": \"Dutch-language evening\", \"highlight2Body\": \"The storytelling is rooted in a local Dutch-speaking audience.\", \"highlight2Image\": \"oeserzwammerij_hero.jpg\", \"highlight3Title\": \"Community setting\", \"highlight3Body\": \"The venue supports a closer and more reflective atmosphere.\", \"highlight3Image\": \"oeserzwammerij_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(239, 107, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Live recording\", \"highlight1Body\": \"The audience experiences the podcast format as it happens.\", \"highlight1Image\": \"flip_thinking_hero.jpg\", \"highlight2Title\": \"English session\", \"highlight2Body\": \"This event helps keep the Story program welcoming for international visitors too.\", \"highlight2Image\": \"flip_thinking_hero.jpg\", \"highlight3Title\": \"Thinking in public\", \"highlight3Body\": \"The live setting gives the conversation more momentum and immediacy.\", \"highlight3Image\": \"flip_thinking_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(240, 108, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Anansi energy\", \"highlight1Body\": \"The trickster character keeps the storytelling playful, clever, and lively.\", \"highlight1Image\": \"Mr Anansi Holding mic.png\", \"highlight2Title\": \"Family rhythm\", \"highlight2Body\": \"The pace works well for mixed-age audiences across the weekend.\", \"highlight2Image\": \"mr anansi tailer.jpeg\", \"highlight3Title\": \"Accessible format\", \"highlight3Body\": \"A short, clear session that fits well into a family festival day.\", \"highlight3Image\": \"Mr Anansi Holding mic.png\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(241, 109, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Anansi energy\", \"highlight1Body\": \"The trickster character keeps the storytelling playful, clever, and lively.\", \"highlight1Image\": \"Mr Anansi Holding mic.png\", \"highlight2Title\": \"English session\", \"highlight2Body\": \"The event adds a clear English family option to the Story program.\", \"highlight2Image\": \"mr anansi tailer.jpeg\", \"highlight3Title\": \"Weekend family show\", \"highlight3Body\": \"Its running time and tone make it easy to pair with other family events.\", \"highlight3Image\": \"Mr Anansi Holding mic.png\"}', NULL, 3, 1, NULL, NULL, NULL, NULL);
INSERT INTO `page_sections` (`id`, `page_id`, `section_type`, `title`, `content`, `image_url`, `sort_order`, `is_visible`, `button_text`, `button_url`, `subtitle`, `label_text`) VALUES
(242, 110, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Local edition\", \"highlight1Body\": \"The session is tuned specifically to Haarlem and its audience.\", \"highlight1Image\": \"podcastlast_special_hero.jpg\", \"highlight2Title\": \"Live room atmosphere\", \"highlight2Body\": \"The audience is part of the pace and feel of the evening.\", \"highlight2Image\": \"podcastlast_special_hero.jpg\", \"highlight3Title\": \"Festival crossover\", \"highlight3Body\": \"It brings a podcast format into a festival storytelling setting.\", \"highlight3Image\": \"podcastlast_special_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(243, 111, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Historic focus\", \"highlight1Body\": \"The session centers history, place, and people rather than spectacle.\", \"highlight1Image\": \"ten_boom_nl_hero.jpg\", \"highlight2Title\": \"Meaningful venue\", \"highlight2Body\": \"The setting deepens the connection between story and subject.\", \"highlight2Image\": \"ten_boom_nl_hero.jpg\", \"highlight3Title\": \"Reflective pacing\", \"highlight3Body\": \"This is a quieter session that rewards listening and attention.\", \"highlight3Image\": \"ten_boom_nl_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(244, 112, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Historic focus\", \"highlight1Body\": \"The session centers history, place, and people rather than spectacle.\", \"highlight1Image\": \"ten_boom_eng_hero.jpg\", \"highlight2Title\": \"English access\", \"highlight2Body\": \"The event opens the Ten Boom story to a broader audience.\", \"highlight2Image\": \"ten_boom_eng_hero.jpg\", \"highlight3Title\": \"Reflective pacing\", \"highlight3Body\": \"This is a quieter session that rewards listening and attention.\", \"highlight3Image\": \"ten_boom_eng_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(245, 113, 'story_highlights', NULL, '{\"highlightsTitle\": \"Story Highlights\", \"highlight1Title\": \"Winner showcase\", \"highlight1Body\": \"The strongest competition entries are brought together in one curated program.\", \"highlight1Image\": \"story_competition_eng_hero.jpg\", \"highlight2Title\": \"Festival best of\", \"highlight2Body\": \"This is one of the clearest ways to sample multiple storytelling voices in one visit.\", \"highlight2Image\": \"story_competition_eng_hero.jpg\", \"highlight3Title\": \"City stories\", \"highlight3Body\": \"The session keeps Haarlem itself at the center of the program.\", \"highlight3Image\": \"story_competition_eng_hero.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(248, 101, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\", \"mediaLeftImageAlt\": \"Winnie de Poeh ??? Hundred Acre Tales\", \"previewTitle\": \"Winnie de Poeh (4+)\", \"previewMeta\": \"Previous live performance highlight\", \"previewTipPrimary\": \"Read before you go\", \"previewTipSecondary\": \"This performance is designed for families, toddlers, school-age children, and adults who enjoy a gentle story atmosphere.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose a session below during the festival weekend.\", \"scheduleNote\": \"Stories are booked by time slot. HaarlemPas holders receive the shared Story discount automatically.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(249, 102, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"omdenken_podcast_hero.jpg\", \"mediaLeftImageAlt\": \"Omdenken Podcast\", \"previewTitle\": \"Omdenken Podcast\", \"previewMeta\": \"Live podcast recording\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"Arrive early if you want a relaxed seat before the recording starts.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"HaarlemPas holders receive the standard Story event discount on this paid session.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(250, 103, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"buurderij main.jpg\", \"mediaLeftImageAlt\": \"The story of Buurderij Haarlem\", \"previewTitle\": \"The story of Buurderij Haarlem\", \"previewMeta\": \"Stories with impact\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"This is an intimate evening session, so arriving early helps keep the experience relaxed.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"Pay-as-you-like sessions still require reservation to guarantee entry.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(251, 104, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/cms-20260321152429-23495ace04b4.jpg\",\"mediaLeftImageAlt\":\"Corrie voor kinderen\",\"previewTitle\":\"Corrie voor kinderen\",\"previewMeta\":\"Stories for the whole family\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"Plan to arrive early because the venue is intimate and seating is limited.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"Pay-as-you-like sessions still require reservation to guarantee entry.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(252, 105, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"story_competition_nl_hero.jpg\", \"mediaLeftImageAlt\": \"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem\", \"previewTitle\": \"Competition winners\", \"previewMeta\": \"Best of Story showcase\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"The competition is organized in June, so this July session presents the final selected stories.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(254, 106, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"oeserzwammerij_hero.jpg\", \"mediaLeftImageAlt\": \"Het verhaal van de Oeserzwammerij\", \"previewTitle\": \"Het verhaal van de Oeserzwammerij\", \"previewMeta\": \"Stories with impact\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"This is an intimate impact-story session, so arriving early helps keep the evening settled.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"Pay-as-you-like sessions still require reservation to guarantee entry.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(255, 107, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"flip_thinking_hero.jpg\", \"mediaLeftImageAlt\": \"Flip Thinking Podcast\", \"previewTitle\": \"Flip Thinking Podcast\", \"previewMeta\": \"Live podcast recording\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"Arrive early if you want a calmer lead-in before the recording begins.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(256, 108, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"Mr Anansi Holding mic.png\", \"mediaLeftImageAlt\": \"Meneer Anansi\", \"previewTitle\": \"Meneer Anansi\", \"previewMeta\": \"Family Story performance\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"Theater Elswout is a strong fit for mixed-age family audiences, so arriving early helps everyone settle in.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(257, 109, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"Mr Anansi Holding mic.png\", \"mediaLeftImageAlt\": \"Mister Anansi\", \"previewTitle\": \"Mister Anansi\", \"previewMeta\": \"Family Story performance\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"Theater Elswout is a strong fit for mixed-age family audiences, so arriving early helps everyone settle in.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(258, 110, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"podcastlast_special_hero.jpg\", \"mediaLeftImageAlt\": \"Podcastlast Haarlem Special\", \"previewTitle\": \"Podcastlast Haarlem Special\", \"previewMeta\": \"Live podcast recording\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"Arrive early if you want a relaxed seat before the recording starts.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(259, 111, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"ten_boom_nl_hero.jpg\", \"mediaLeftImageAlt\": \"De geschiedenis van familie ten Boom\", \"previewTitle\": \"De geschiedenis van familie ten Boom\", \"previewMeta\": \"Historical Story session\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"The venue is intimate, so arriving early helps keep the experience calm and settled.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"Pay-as-you-like sessions still require reservation to guarantee entry.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(260, 112, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"ten_boom_eng_hero.jpg\", \"mediaLeftImageAlt\": \"The history of the Ten Boom Family\", \"previewTitle\": \"The history of the Ten Boom Family\", \"previewMeta\": \"Historical Story session\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"The venue is intimate, so arriving early helps keep the experience calm and settled.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"Pay-as-you-like sessions still require reservation to guarantee entry.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(261, 113, 'story_media_schedule', NULL, '{\"mediaLeftTitle\": \"Listen to a preview from previous show\", \"mediaLeftImage\": \"story_competition_eng_hero.jpg\", \"mediaLeftImageAlt\": \"Winners of story telling competition, stories for Haarlem\", \"previewTitle\": \"Competition winners\", \"previewMeta\": \"Best of Story showcase\", \"previewTipPrimary\": \"Before you go\", \"previewTipSecondary\": \"The competition is organized in June, so this July session presents the final selected stories.\", \"mediaRightTitle\": \"Schedule during the festival\", \"scheduleIntro\": \"Choose the available session below.\", \"scheduleNote\": \"HaarlemPas holders receive the shared Story discount on this paid session.\", \"scheduleDayLabel\": \"DAY\", \"scheduleTimeLabel\": \"TIME\", \"scheduleShowLabel\": \"SHOW\", \"scheduleLanguageLabel\": \"LANG\", \"schedulePriceLabel\": \"PRICE\", \"scheduleActionLabel\": \"Reserve\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(263, 100, 'story_cards', 'Story Highlights', '{\"introBody\": \"\", \"filtersLabel\": \"Filters\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(305, 138, 'hero_banner', 'DANCE!', NULL, '/assets/dance/hero-bg.jpg', 1, 1, 'SEE THE FESTIVALÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢S DANCE EVENTS', '#dance-events', 'OF HAARLEM', 'THE'),
(306, 138, 'about_section', 'The DANCE Experience', 'DANCE celebrates the energy of nightlife, electronic music, and shared moments on the dancefloor. Local clubs and DJs create unique festival nights, giving visitors the chance to experience Haarlem after dark in an exciting and unforgettable way from intimate club sets to large-scale dance events.\r\n\r\nLocal venues and international artists create unique festival nights that move from intimate late-night club sets to large-scale dance events filled with lights, beats, and collective energy. Whether youÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢re discovering a new DJ, or dancing until sunrise, DANCE offers an unforgettable way to experience Haarlem after dark.', '/assets/dance/about-dance.jpg', 2, 1, 'About', NULL, 'A Taste of Drive', 'ÃƒÂ¢Ã¢â‚¬â€Ã‚Â Where flavor meets experience'),
(307, 138, 'artists_section', 'DJs of Haarlem Nights', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL),
(308, 138, 'program_section', 'Program Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(309, 138, 'festival_passes', '/ All-Access pass', 'Some nights are simply too good to end. With one festival pass, youÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢re free to move through HaarlemÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢s nightlife at your own pace, from club to club and DJ to DJ, following the music wherever it takes you.\r\n\r\nEach night brings new sounds, new faces, and new moments from high-energy dancefloors filled with lights and movement to intimate late-night sets where the music feels closer and more personal. As the city comes alive after dark, the All-Access Pass invites you to experience Haarlem as one connected dancefloor, exploring the festival in your own way.', NULL, 5, 1, NULL, NULL, 'Passes will appear here once they are added in the CMS.', NULL),
(310, 139, 'artist_hero', 'Nicky Romero', 'Nicky Romero ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â Dutch DJ, producer, and founder of Protocol Recordings. Breakout hit ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œToulouseÃƒÂ¢Ã¢â€šÂ¬Ã‚Â turned him into a global EDM name. Known for energetic beats, melodic hooks, and shaping the dance music scene from Amsterdam to the world.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(311, 139, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(312, 139, 'artist_career', 'Career Highlights', 'Nicky Romero broke through globally with his hit ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œToulouse,ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â becoming one of the defining names of the EDM wave. He founded Protocol Recordings, a label that launched and supported rising electronic artists worldwide.\r\n\r\nRomero has headlined major festivals, collaborated with top producers, and shaped modern progressive-house with his signature melodic, high-energy sound.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(313, 139, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(314, 139, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(315, 139, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(316, 140, 'artist_hero', 'AFROJACK', 'Afrojack ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â Dutch DJ, producer, and global festival headliner. Broke through with ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œTake Over Control,ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â defining the electro-house wave. Known for massive drops, high-energy sets, and shaping the big-room sound worldwide.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(317, 140, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(318, 140, 'artist_career', 'Career Highlights', 'Afrojack gained worldwide recognition with his breakout hit ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œTake Over Control,ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â establishing himself as a leading force in electro-house. He has headlined major festivals across the globe and collaborated with top artists across EDM and pop.\r\n\r\nKnown for his powerful big-room sound, Afrojack continues to influence dance music with high-impact productions and unforgettable live performances.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(319, 140, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(320, 140, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(321, 140, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(322, 141, 'artist_hero', 'A. van Buuren', 'Armin van Buuren - Dutch DJ and producer, widely regarded as one of the most influential figures in electronic music. Known for shaping the global trance scene, melody, and high-energy festival moments.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(323, 141, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(324, 141, 'artist_career', 'Career Highlights', 'Armin van Buuren has been a defining force in electronic music for over two decades, shaping the global trance scene and influencing generations of artists, DJs, and fans around the world.\r\n\r\nHis sound has become synonymous with emotional melodies, powerful builds, and unforgettable live moments.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(325, 141, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(326, 141, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(327, 141, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(328, 142, 'artist_hero', 'TÃƒÆ’Ã‚ÂESTO', 'TiÃƒÆ’Ã‚Â«sto - Dutch DJ and producer widely regarded as one of the pioneers of global electronic dance music. Known for constantly evolving his sound, he has played a major role in bringing EDM to mainstream audiences worldwide.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(329, 142, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(330, 142, 'artist_career', 'Career Highlights', 'TiÃƒÆ’Ã‚Â«sto has played a key role in shaping modern dance music, influencing both underground electronic scenes and global festival culture. Through constant reinvention and a strong connection to the dancefloor, he has helped define how electronic music is experienced on the worldÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢s biggest stages.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(331, 142, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(332, 142, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(333, 142, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(334, 143, 'artist_hero', 'HARDWELL', 'Hardwell - Dutch DJ and producer known for defining the big-room house sound that dominated global festival stages in the 2010s. His music is built for massive crowds, powerful drops, and high-energy moments.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(335, 143, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(336, 143, 'artist_career', 'Career Highlights', 'Hardwell played a major role in bringing big-room house to the global mainstream, shaping the sound of modern festival EDM during its peak years. His music became synonymous with massive drops, high-energy builds, and large-scale mainstage moments. Through this sound, he helped define how electronic music was experienced on the worldÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢s biggest festival stages.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(337, 143, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(338, 143, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(339, 143, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(340, 144, 'artist_hero', 'Martin Garrix', 'Martin Garrix - Dutch DJ and producer who rose to global fame at a young age, becoming one of the most influential figures in modern electronic dance music. His sound combines high-energy festival drops with melodic and emotional elements.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(341, 144, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(342, 144, 'artist_career', 'Career Highlights', 'Martin Garrix quickly became one of the youngest global EDM superstars, breaking through with ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œAnimals.ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â He has headlined the biggest festivals worldwide and collaborated with top artists across genres. His ability to blend emotional melodies with powerful drops has made him a defining figure in modern dance music.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(343, 144, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(344, 144, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(345, 144, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(346, 4, 'reservation', 'Ready to Reserve?', 'Reservation required. A ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(347, 5, 'reservation', 'Ready to Reserve?', 'Reservation required. A ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(348, 150, 'history_hero_banner', 'THE HISTORY OF HAARLEM', '{\"hero_text_top\":\"THE\",\"hero_text_middle\":\"History\",\"hero_text_bottom\":\"OF HAARLEM\",\"sphere_image\":\"Hero_Image_History_Landing_Pages.jpg\",\"sphere_caption\":\"Muses, St. Bavo Church\"}', 'Hero_Section_History_Landing_Page.jpg', 1, 1, 'Explore Historic Venues', '#locations', NULL, NULL),
(349, 150, 'history_about', 'A City Of Resilience & Creation', '{\"card_image\":\"A_legacy_in_stone_History_Landing_Page.jpg\",\"card_bullet_text\":\"Where History Lives\",\"card_heading\":\"A legacy in stone\",\"about_body\":\"Haarlem is one of the Netherlands\\u0027 oldest cities, shaped by centuries of trade, art, and innovation. From its early settlement along the River Spaarne to its rise as a medieval trading hub, the city grew into a center of craftsmanship and culture. Granted city rights in 1245 during the Dutch Golden age, Haarlem is a city today that defines creativity, resilience and architecture.\"}', NULL, 2, 1, NULL, NULL, NULL, 'About'),
(350, 150, 'history_explore', 'Ready to walk through Haarlem\'s history?', '{\"body_text\":\"Step back in time and discover the stories that shaped one of the Netherlands\\u0027 most historic cities. Our guided walking tour takes you through 2.5 hours of fascinating history, visiting nine carefully selected landmarks that showcase Haarlem\\u0027s rich and turbulent past.\\n\\nFrom medieval churches to historic windmills, from peaceful courtyards to grand city gates, each stop reveals a chapter in Haarlem\\u0027s extraordinary story. Let our knowledgeable guides bring the past to life as you walk the same streets that merchants, artists, and revolutionaries once traversed.\",\"grid_0_0_image\":\"Amsterdamse_poort_History_Landing_Page.png\",\"grid_0_0_text\":\"Haarlem history lives on, in its streets, landmarks, and stories.\",\"grid_0_1_text\":\"A historic city shaped by resilience, craftsmanship, and architecture.\",\"grid_1_0_text\":\"A city where past and present walk side by side.\",\"grid_1_1_image\":\"History_Church_of_St.Bavo.jpg\",\"grid_1_1_text\":\"Historic landmarks that reveal Haarlem\\u0027s layered past.\"}', NULL, 3, 1, 'Book your Tickets', '#tickets', NULL, 'Explore'),
(351, 150, 'history_stroll', 'A Stroll through History', '{\"subtitle\":\"Join our guided walking tour visiting 9 historic landmarks that define the soul of Haarlem.\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(352, 150, 'history_locations', 'Historic Locations', '{\"locations\":[{\"image\":\"Church_of_St.Bavo_History_Landing_Page.jpg\",\"title\":\"Church of St.Bavo\",\"subtitle\":\"The Gothic Heart of Haarlem\",\"address\":\"Grote Markt 22, 2011 HL \\u00b7 10 min walk from Centrum\",\"slug\":\"church-of-st-bavo\",\"lat\":52.3814,\"lng\":4.6368,\"has_detail\":true},{\"image\":\"Grote_Markt_History_Landing_Page.png\",\"title\":\"Grote Markt\",\"subtitle\":\"The Historic Center\",\"address\":\"Grote Markt 22, 2011 HL \\u00b7 1 min walk from Bavo Church\",\"slug\":\"grote-markt\",\"lat\":52.3813,\"lng\":4.636,\"has_detail\":false},{\"image\":\"De_Hallen_History_Landing_Page.jpg\",\"title\":\"De Hallen\",\"subtitle\":\"The Gothic Heart of Haarlem\",\"address\":\"Grote Markt 16, 2011 RD \\u00b7 1 min walk from Bavo Church\",\"slug\":\"de-hallen\",\"lat\":52.3808,\"lng\":4.6355,\"has_detail\":false},{\"image\":\"Proveniershof_History_Landing_Page.png\",\"title\":\"Proveniershof\",\"subtitle\":\"A Hidden Oasis\",\"address\":\"Grote Houtstraat 142D, 2011 SW \\u00b7 9 min walk from Bavo Church\",\"slug\":\"proveniershof\",\"lat\":52.3778,\"lng\":4.6332,\"has_detail\":false},{\"image\":\"JopenKerk_History_Landing_Page.png\",\"title\":\"Jopenkerk\",\"subtitle\":\"Brewery in a Church\",\"address\":\"Gedempte Voldersgracht 2, 2011 WD \\u00b7 8 min walk from Bavo Church\",\"slug\":\"jopenkerk\",\"lat\":52.383,\"lng\":4.631,\"has_detail\":false},{\"image\":\"Waalse_Kerk_History_landing_Page.png\",\"title\":\"Waalse Kerk Haarlem\",\"subtitle\":\"The Gothic Heart of Haarlem\",\"address\":\"Begijnhof 28, 2011 HE \\u00b7 3 min walk from Bavo Church\",\"slug\":\"waalse-kerk-haarlem\",\"lat\":52.3805,\"lng\":4.6385,\"has_detail\":false},{\"image\":\"Relevance_Molen_de_Adriaan.png\",\"title\":\"Molen de Adriaan\",\"subtitle\":\"Iconic Windmill on the Spaarne\",\"address\":\"Papentorenvest 1A, 2011 AV \\u00b7 11 min walk from Bavo Church\",\"slug\":\"molen-de-adriaan\",\"lat\":52.3836,\"lng\":4.642,\"has_detail\":true},{\"image\":\"Amsterdamse_poort_History_Landing_Page.png\",\"title\":\"Amsterdamse Poort\",\"subtitle\":\"Medieval City Gate\",\"address\":\"2011 BZ \\u00b7 13 min walk from Bavo Church\",\"slug\":\"amsterdamse-poort\",\"lat\":52.377,\"lng\":4.647,\"has_detail\":false},{\"image\":\"Hof_van_Bakenes_History_Landing_Page.png\",\"title\":\"Haarlem\\u0027s Oldest Courtyard\",\"subtitle\":\"Iconic Windmill on the Spaarne\",\"address\":\"Wijde Appelaarsteeg 11G, 2011 HB \\u00b7 4 min walk from Bavo Church\",\"slug\":\"hof-van-bakenes\",\"lat\":52.382,\"lng\":4.64,\"has_detail\":false}]}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(353, 150, 'history_tickets', 'Tickets & Pricing', '{\"intro\":\"Choose the ticket that fits your group. Reservation is mandatory for all tours.\",\"tickets\":[{\"title\":\"Regular Ticket\",\"subtitle\":\"per person (12+ years)\",\"price\":17.50,\"price_label\":\"\\u20ac17.50\",\"perks\":[\"Full 2.5 hour guided tour\",\"1 Drink at Jopenkerk included\",\"Professional Local guide\"],\"btn_text\":\"Buy Ticket\",\"btn_color\":\"#24140C\",\"card_bg\":\"#FFFFFF\",\"border_color\":\"#24140C\",\"image\":\"regular_ticket.png\"},{\"title\":\"Family Ticket\",\"subtitle\":\"Up to 4 people\",\"price\":60.00,\"price_label\":\"\\u20ac60.00\",\"perks\":[\"Valid for 4 people (Save \\u20ac10)\",\"Great for families or groups\",\"4 drinks at Jopenkerk included\"],\"btn_text\":\"Buy Ticket\",\"btn_color\":\"#FFBD7B\",\"card_bg\":\"#F2EEE5\",\"border_color\":\"#FFBD7B\",\"image\":null}],\"days\":[\"Thursday\",\"Friday\",\"Saturday\",\"Sunday\"],\"times\":[\"10:00\",\"13:00\",\"16:00\"],\"languages\":[\"English\",\"Dutch\"],\"max_spots\":12,\"event_id\":46}', NULL, 6, 1, NULL, NULL, NULL, NULL),
(354, 151, 'history_detail_hero', 'Church Of St. Bavo', '{\"title_line1\":\"Church\",\"title_line2\":\"Of St. Bavo\"}', 'Hero-Image_Church_of_St.Bavo.png', 1, 1, 'Book a Tour', '/history/#tickets', NULL, NULL),
(355, 151, 'history_detail_explore', 'Exploring the Gothic Heart of Haarlem', '{\"image\":\"Church_of_Bavo.png\",\"image_caption\":\"Entrance to The Church of St. Bavo\",\"body\":\"St. Bavo Church (Grote Kerk) stands on the Grote Markt in the very heart of Haarlem. It dominates the main square and is easy to reach from all directions in the city centre, making it a natural starting point for a historic walking route. Its 78-metre tower can be seen from far away and acts as a visual anchor when navigating through Haarlem\\u0027s old streets.\\n\\nSt. Bavo is a late-medieval Gothic cross-basilica with a tall central tower, a light wooden vaulted ceiling, colourful stained-glass windows and more than 400 gravestones set in the floor. Inside, visitors see richly carved choir stalls, a brass choir screen and ship models hanging near the former Seamen\\u0027s Chapel, all telling stories of faith, trade and everyday life in old Haarlem. The world-famous M\\u00fcller organ covers the entire west wall and immediately draws the eye when you enter.\"}', NULL, 2, 1, NULL, NULL, NULL, 'Explore'),
(356, 151, 'history_detail_significance', 'History and Significance', '{\"image\":\"Church_of_St.Bavo_History_Landing_Page.jpg\",\"image_caption\":\"Exterior of Church of St. Bavo\",\"body\":\"St. Bavo Church was built between 1370 and 1520, making it one of the finest examples of late-Gothic architecture in the Netherlands. It served as a Catholic church until the Reformation of 1578, after which it became a Protestant church.\\n\\nThe church tower, rising 78 metres above the Grote Markt, was used for centuries as a landmark by sailors navigating the Dutch coastline.\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(357, 151, 'history_detail_relevance', 'Relevance to Haarlem', '{\"image\":\"Relevance_Church_of_St_Bavo.jpg\",\"image_caption\":\"Muller Organ In Church of St. Bavo\",\"body\":\"St. Bavo has long been the centre of religious and civic life in Haarlem, hosting services, markets, ceremonies and public gatherings on the Grote Markt around it. Its M\\u00fcller organ, once the largest in the world and played by Handel, Mozart and other famous musicians, has made the church an international music destination and home to organ concerts and festivals. As one of the city\\u0027s most recognisable landmarks, it symbolises Haarlem\\u0027s history, craftsmanship and cultural identity.\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(358, 151, 'history_detail_location', 'Information about Location', '{\"body\":\"St. Bavo Church is the official starting point of the A Stroll Through History walking tour, which visits nine historic locations in and around the city centre.\\nIt is located at Grote Markt 22, 2011 HL. It is a 11 minutes walk from Haarlem Centrum\",\"lat\":52.3814,\"lng\":4.6368,\"zoom\":19}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(359, 152, 'history_detail_hero', 'Molen De Adriaan', '{\"title_line1\":\"Molen\",\"title_line2\":\"De Adriaan\"}', 'Hero_Section_Molen_de_Adraain.jpg', 1, 1, 'Book a Tour', '/history/#tickets', NULL, NULL),
(360, 152, 'history_detail_explore', 'Exploring the Iconic Windmill on the Spaarne', '{\"image\":\"Explore_Molen_de_adriaan.jpg\",\"image_caption\":\"First model Engine for the Adriaan\",\"body\":\"Molen De Adriaan is a traditional Dutch smock mill with large sails, a wooden cap, and a sturdy stone base beside the water. Visitors can tour the interior, climb up through its floors, and step onto the outer platform where the sails are set. Today it functions as a working demonstration mill and visitor attraction, with museum-style displays and guided tours.\"}', NULL, 2, 1, NULL, NULL, NULL, 'Explore'),
(361, 152, 'history_detail_significance', 'History and Significance', '{\"image\":\"History_Molen_de_Adriaan.jpg\",\"image_caption\":\"Hot Plate for Crushing Flax Seed\",\"body\":\"The original Adriaan windmill was built in 1779 and served as a working mill grinding pigments and later snuff tobacco. It burned down in 1932 during a fireworks display and lay in ruins for decades. After years of community effort and fundraising, the mill was fully reconstructed and reopened in 2002.\\n\\nThe mill name comes from Adriaan Loos, a former owner, and its riverside position on the Spaarne made it a vital part of Haarlem industrial and trading history.\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(362, 152, 'history_detail_relevance', 'Relevance to Haarlem', '{\"image\":\"Relevance_Molen_de_Adriaan.png\",\"image_caption\":\"The Adriaan Windmill\",\"body\":\"Molen De Adriaan is one of Haarlem\\u0027s best-known symbols, linking the city to the Netherlands\\u0027 windmill and trading heritage. Its waterfront setting and dramatic silhouette make it a key part of Haarlem\\u0027s historic skyline and a popular stop for visitors exploring the old town. It also preserves local craft knowledge by showing how wind power was used for real production over centuries.\\nIt offers panoramic views of Haarlem and is also used to host various events, making it a popular destination for both locals and tourists. The windmill symbolizes Haarlem\\u0027s connection to its agricultural roots.\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(363, 152, 'history_detail_location', 'Information about Location', '{\"body\":\"Molen De Adriaan is a historic windmill on the River Spaarne in Haarlem\\u0027s city centre, at Papentorenvest 1A (2011 AV). It sits directly by the waterfront near the old city walls, making it an 11 minutes walk from the Bavo Church. The mill\\u0027s high position gives wide views across Haarlem and makes it a clear landmark along the river route.\",\"lat\":52.3836,\"lng\":4.642,\"zoom\":19}', NULL, 5, 1, NULL, NULL, NULL, NULL);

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

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `amount`, `status`, `created_at`) VALUES
(1, 1, 'stripe_checkout', 325.00, 'pending', '2026-03-22 22:17:40'),
(2, 1, 'stripe_checkout', 325.00, 'pending', '2026-03-22 22:17:49');

-- --------------------------------------------------------

--
-- Table structure for table `phinxlog`
--

CREATE TABLE `phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phinxlog`
--

INSERT INTO `phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20260306190000, 'CreateCurrentAppSchema', '2026-03-22 09:20:36', '2026-03-22 09:20:36', 0),
(20260309170000, 'ExpandUserRoleEnum', '2026-03-22 09:20:36', '2026-03-22 09:20:36', 0),
(20260322123000, 'AddOrderPipelineSupport', '2026-03-22 09:20:36', '2026-03-22 09:20:37', 0);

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
(44, 9, 9, NULL, NULL, '2026-07-23', '16:00:00', '17:00:00', 'NL', 80, 80, 'Recommended age: 4+. Stories for the whole family.', '2026-03-19 14:29:29'),
(45, 10, 10, NULL, NULL, '2026-07-23', '19:00:00', '20:15:00', 'NL', 140, 140, 'Recommended age: 16+. Recording podcast with audience.', '2026-03-19 14:29:29'),
(47, 11, 11, NULL, NULL, '2026-07-23', '20:30:00', '21:45:00', 'ENG', 60, 60, 'Recommended age: 16+. Stories with impact.', '2026-03-19 14:32:56'),
(48, 12, 12, NULL, NULL, '2026-07-24', '16:00:00', '17:00:00', 'NL', 45, 45, 'Recommended age: 10+. Stories for the whole family.', '2026-03-19 14:32:56'),
(49, 13, 9, NULL, NULL, '2026-07-24', '19:00:00', '20:30:00', 'NL', 80, 80, 'Recommended age: 12+. Best of storytelling competition.', '2026-03-19 14:32:56'),
(50, 14, 11, NULL, NULL, '2026-07-24', '19:00:00', '20:15:00', 'NL', 60, 60, 'Recommended age: 16+. Stories with impact.', '2026-03-19 14:32:56'),
(51, 15, 10, NULL, NULL, '2026-07-24', '20:30:00', '21:45:00', 'ENG', 140, 140, 'Recommended age: 16+. Recording podcast with audience.', '2026-03-19 14:32:56'),
(52, 16, 13, NULL, NULL, '2026-07-25', '10:00:00', '11:00:00', 'NL', 120, 120, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(53, 17, 13, NULL, NULL, '2026-07-25', '15:00:00', '16:00:00', 'ENG', 120, 120, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(54, 18, 10, NULL, NULL, '2026-07-25', '14:00:00', '15:15:00', 'NL', 140, 140, 'Recommended age: 12+. Recording podcast with audience.', '2026-03-19 14:32:56'),
(55, 19, 12, NULL, NULL, '2026-07-25', '13:00:00', '14:30:00', 'NL', 45, 45, 'Recommended age: 12+. Stories with impact.', '2026-03-19 14:32:56'),
(56, 17, 13, NULL, NULL, '2026-07-26', '10:00:00', '11:00:00', 'ENG', 120, 120, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(57, 16, 13, NULL, NULL, '2026-07-26', '15:00:00', '16:00:00', 'NL', 120, 120, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(58, 20, 12, NULL, NULL, '2026-07-26', '13:00:00', '14:30:00', 'ENG', 45, 45, 'Recommended age: 12+. Stories with impact.', '2026-03-19 14:32:56'),
(59, 21, 9, NULL, NULL, '2026-07-26', '16:00:00', '17:30:00', 'ENG', 80, 80, 'Recommended age: 12+. Best of storytelling competition.', '2026-03-19 14:32:56'),
(66, 28, 19, NULL, NULL, '2026-07-26', '14:00:00', '23:00:00', 'ENG', 2000, 2000, 'Sunday multi-DJ event', '2026-03-11 18:15:10'),
(67, 39, 14, NULL, NULL, '2026-07-24', '20:00:00', '02:00:00', 'ENG', 1500, 1499, 'Friday dance event', '2026-03-11 18:11:53'),
(68, 40, 15, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(69, 41, 16, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(70, 42, 17, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(71, 43, 18, NULL, NULL, '2026-07-25', '22:00:00', '23:30:00', 'ENG', 300, 300, 'Saturday dance event', '2026-03-11 18:15:09'),
(72, 44, 19, NULL, NULL, '2026-07-25', '14:00:00', '23:00:00', 'ENG', 2000, 2000, 'Saturday multi-DJ event', '2026-03-11 18:15:09'),
(73, 45, 19, NULL, NULL, '2026-07-26', '14:00:00', '23:00:00', 'ENG', 2000, 2000, 'Sunday multi-DJ event', '2026-03-11 18:15:10'),
(80, 46, 20, NULL, NULL, '2026-07-23', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(81, 46, 20, NULL, NULL, '2026-07-23', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(82, 46, 20, NULL, NULL, '2026-07-23', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(83, 46, 20, NULL, NULL, '2026-07-23', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(84, 46, 20, NULL, NULL, '2026-07-23', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(85, 46, 20, NULL, NULL, '2026-07-23', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(86, 46, 20, NULL, NULL, '2026-07-24', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(87, 46, 20, NULL, NULL, '2026-07-24', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(88, 46, 20, NULL, NULL, '2026-07-24', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(89, 46, 20, NULL, NULL, '2026-07-24', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(90, 46, 20, NULL, NULL, '2026-07-24', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(91, 46, 20, NULL, NULL, '2026-07-24', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(92, 46, 20, NULL, NULL, '2026-07-25', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(93, 46, 20, NULL, NULL, '2026-07-25', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(94, 46, 20, NULL, NULL, '2026-07-25', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(95, 46, 20, NULL, NULL, '2026-07-25', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(96, 46, 20, NULL, NULL, '2026-07-25', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(97, 46, 20, NULL, NULL, '2026-07-25', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(98, 46, 20, NULL, NULL, '2026-07-26', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(99, 46, 20, NULL, NULL, '2026-07-26', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(100, 46, 20, NULL, NULL, '2026-07-26', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour — English', '2026-03-24 21:51:18'),
(101, 46, 20, NULL, NULL, '2026-07-26', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(102, 46, 20, NULL, NULL, '2026-07-26', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18'),
(103, 46, 20, NULL, NULL, '2026-07-26', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour — Dutch', '2026-03-24 21:51:18');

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
(44, 2),
(54, 3),
(66, 15),
(66, 16),
(66, 18),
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
(43, 27),
(67, 28),
(73, 28),
(67, 29),
(73, 29),
(70, 30),
(72, 30),
(68, 31),
(73, 31),
(71, 32),
(72, 32),
(69, 33),
(72, 33);

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) UNSIGNED NOT NULL,
  `order_item_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` int(11) DEFAULT NULL,
  `festival_pass_id` int(11) DEFAULT NULL,
  `ticket_code` varchar(64) DEFAULT NULL,
  `qr_token_hash` char(64) DEFAULT NULL,
  `status` enum('valid','used','cancelled') DEFAULT 'valid',
  `scanned_at` datetime DEFAULT NULL,
  `scanned_by_user_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(64, 44, 1, 6.00, 0.00),
(74, 51, 1, 12.50, 0.00),
(75, 50, 2, 0.00, 0.00),
(76, 52, 1, 10.00, 0.00),
(77, 57, 1, 10.00, 0.00),
(78, 53, 1, 10.00, 0.00),
(79, 56, 1, 10.00, 0.00),
(80, 49, 1, 12.50, 0.00),
(81, 45, 1, 12.50, 0.00),
(83, 47, 2, 0.00, 0.00),
(84, 47, 1, 0.00, 0.00),
(85, 59, 1, 12.50, 0.00),
(86, 54, 1, 12.50, 0.00),
(87, 58, 1, 0.00, 0.00),
(96, 39, 1, 15.00, 0.00),
(97, 38, 1, 15.00, 0.00),
(98, 21, 1, 15.00, 0.00),
(99, 22, 1, 0.00, 0.00),
(100, 66, 1, 110.00, 0.00),
(101, 67, 1, 75.00, 0.00),
(102, 68, 1, 60.00, 0.00),
(103, 69, 1, 60.00, 0.00),
(104, 70, 1, 60.00, 0.00),
(105, 71, 1, 60.00, 0.00),
(106, 72, 1, 110.00, 0.00),
(107, 73, 1, 110.00, 0.00),
(108, 1, 3, 10.00, 0.00),
(109, 2, 3, 10.00, 0.00),
(110, 3, 3, 10.00, 0.00),
(111, 4, 3, 10.00, 0.00),
(112, 5, 3, 10.00, 0.00),
(113, 6, 3, 10.00, 0.00),
(114, 7, 3, 10.00, 0.00),
(115, 8, 3, 10.00, 0.00),
(116, 9, 3, 10.00, 0.00),
(117, 10, 3, 10.00, 0.00),
(118, 11, 3, 10.00, 0.00),
(119, 12, 3, 10.00, 0.00),
(120, 13, 3, 10.00, 0.00),
(121, 14, 3, 10.00, 0.00),
(122, 15, 3, 10.00, 0.00),
(123, 16, 3, 10.00, 0.00),
(124, 17, 3, 10.00, 0.00),
(125, 18, 3, 10.00, 0.00),
(126, 19, 3, 10.00, 0.00),
(127, 20, 3, 10.00, 0.00),
(128, 48, 1, 0.00, 0.00),
(129, 55, 1, 0.00, 0.00),
(130, 80, 1, 17.50, 0.00),
(131, 81, 1, 17.50, 0.00),
(132, 82, 1, 17.50, 0.00),
(133, 83, 1, 17.50, 0.00),
(134, 84, 1, 17.50, 0.00),
(135, 85, 1, 17.50, 0.00),
(136, 86, 1, 17.50, 0.00),
(137, 87, 1, 17.50, 0.00),
(138, 88, 1, 17.50, 0.00),
(139, 89, 1, 17.50, 0.00),
(140, 90, 1, 17.50, 0.00),
(141, 91, 1, 17.50, 0.00),
(142, 92, 1, 17.50, 0.00),
(143, 93, 1, 17.50, 0.00),
(144, 94, 1, 17.50, 0.00),
(145, 95, 1, 17.50, 0.00),
(146, 96, 1, 17.50, 0.00),
(147, 97, 1, 17.50, 0.00),
(148, 98, 1, 17.50, 0.00),
(149, 99, 1, 17.50, 0.00),
(150, 100, 1, 17.50, 0.00),
(151, 101, 1, 17.50, 0.00),
(152, 102, 1, 17.50, 0.00),
(153, 103, 1, 17.50, 0.00),
(154, 80, 4, 60.00, 0.00),
(155, 81, 4, 60.00, 0.00),
(156, 82, 4, 60.00, 0.00),
(157, 83, 4, 60.00, 0.00),
(158, 84, 4, 60.00, 0.00),
(159, 85, 4, 60.00, 0.00),
(160, 86, 4, 60.00, 0.00),
(161, 87, 4, 60.00, 0.00),
(162, 88, 4, 60.00, 0.00),
(163, 89, 4, 60.00, 0.00),
(164, 90, 4, 60.00, 0.00),
(165, 91, 4, 60.00, 0.00),
(166, 92, 4, 60.00, 0.00),
(167, 93, 4, 60.00, 0.00),
(168, 94, 4, 60.00, 0.00),
(169, 95, 4, 60.00, 0.00),
(170, 96, 4, 60.00, 0.00),
(171, 97, 4, 60.00, 0.00),
(172, 98, 4, 60.00, 0.00),
(173, 99, 4, 60.00, 0.00),
(174, 100, 4, 60.00, 0.00),
(175, 101, 4, 60.00, 0.00),
(176, 102, 4, 60.00, 0.00),
(177, 103, 4, 60.00, 0.00);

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
(3, 'Reservation Fee', 0),
(4, 'Family (up to 4)', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('admin','visitor','customer','employee') NOT NULL DEFAULT 'visitor',
  `name` varchar(120) NOT NULL,
  `username` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `profile_image_path` varchar(255) DEFAULT NULL,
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

INSERT INTO `users` (`id`, `role`, `name`, `username`, `email`, `password_hash`, `phone`, `address`, `profile_image_path`, `reset_token_hash`, `reset_expires_at`, `created_at`, `email_verified_at`, `email_verify_token_hash`, `email_verify_expires_at`) VALUES
(1, 'admin', 'Odunayo Ajakaye', 'odunayoajakaye00', 'odunayoajakaye00@gmail.com', '$2y$12$LQUldirJIbahapb5nNZFZuSMDecdTLF/jSmfyA4UKh0T8IICqq6ii', '0685508980', 'Lakkade 156', '/uploads/profile-1-4ddde2a45867ab28.png', '4f378370b1d98a7d1e17cb69c12afbcd78c0b1ff44142221a31ac8ec2983685d', '2026-03-22 10:40:58', '2026-02-11 20:28:09', '2026-02-11 20:28:47', NULL, NULL),
(2, 'visitor', 'Nikita Bratus', 'nikita', 'nikita@gmail.com', '$2y$12$rVWlPMLfyWnYEPkJrAFS5.QSIPUVW4HmlqrwX0cAIe9H.ZtojLgUa', '0987458575', 'kiki 66', NULL, NULL, NULL, '2026-02-11 21:02:56', '2026-02-11 21:02:56', NULL, NULL),
(3, 'admin', 'Kawtar Goodwill', 'goodwill', 'goodwill@gmail.com', '$2y$12$ml9/4f9wViqUetCK5vVKxupOqjfZ0msT6oF3zi2j3/6htKtfoEmEO', '98587767676576', 'kiki 78', NULL, NULL, NULL, '2026-02-11 21:04:00', '2026-02-11 21:04:00', NULL, NULL),
(4, 'visitor', 'Zakhar Zikary', 'zakhar', 'zakhar@gmail.com', '$2y$12$LJIKoJzVJA2gcTpTGALBeu5Ovd7qI1XT9yilJdd.sYdOwkAMH6dwi', '9876554444343', 'lalaland 66', NULL, NULL, NULL, '2026-02-11 21:05:13', '2026-02-11 21:05:13', NULL, NULL),
(5, 'visitor', 'Kosisochukwu Ibadun', '733639', '733639@student.inholland.nl', '$2y$12$HU.mDMP889/gOWWSgnvM4urnYa1EG9lCvKot1Dc/JNnycAzBv5mHC', '0976455646464', 'lalaland 76', NULL, NULL, NULL, '2026-02-11 21:06:31', NULL, NULL, NULL),
(6, 'visitor', 'Kawtar sk', 'kawtar', 'sadikkawtar43@gmail.com', '$2y$12$EqGUz82u7hDc5zolBCU02O1xXn7q0fPnqG9VkHWp7opTW/gm.vDjq', '+212661458138', 'casa', '/uploads/profile-6-d1c5e91c06d605ff.jpg', NULL, NULL, '2026-03-23 12:23:40', '2026-03-23 12:23:57', NULL, NULL);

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
-- Indexes for table `artist_media`
--
ALTER TABLE `artist_media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_artist_media_artist_id` (`artist_id`);

--
-- Indexes for table `artist_stats`
--
ALTER TABLE `artist_stats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_artist_stats_artist_id` (`artist_id`);

--
-- Indexes for table `chefs`
--
ALTER TABLE `chefs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_page_definitions`
--
ALTER TABLE `cms_page_definitions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cms_page_definition_code` (`code`),
  ADD UNIQUE KEY `uq_cms_page_definition_slug` (`slug`),
  ADD KEY `fk_cms_page_definition_event_type` (`event_type_id`);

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
  ADD KEY `fk_oi_ticket_price` (`ticket_price_id`),
  ADD KEY `idx_order_items_festival_pass_id` (`festival_pass_id`),
  ADD KEY `fk_oi_session` (`reservation_session`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_page_slug` (`slug`),
  ADD KEY `fk_page_event` (`event_id`),
  ADD KEY `fk_page_event_type` (`event_type_id`),
  ADD KEY `fk_page_user` (`created_by`),
  ADD KEY `idx_page_definition_id` (`page_definition_id`);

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
-- Indexes for table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`);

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
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tickets_ticket_code` (`ticket_code`),
  ADD UNIQUE KEY `uq_tickets_qr_token_hash` (`qr_token_hash`),
  ADD KEY `idx_tickets_order_item_id` (`order_item_id`),
  ADD KEY `idx_tickets_user_id` (`user_id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `festival_pass_id` (`festival_pass_id`),
  ADD KEY `scanned_by_user_id` (`scanned_by_user_id`);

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
  ADD UNIQUE KEY `uq_users_username` (`username`),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `artist_albums`
--
ALTER TABLE `artist_albums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `artist_media`
--
ALTER TABLE `artist_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;

--
-- AUTO_INCREMENT for table `artist_stats`
--
ALTER TABLE `artist_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `chefs`
--
ALTER TABLE `chefs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cms_page_definitions`
--
ALTER TABLE `cms_page_definitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cuisines`
--
ALTER TABLE `cuisines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `event_types`
--
ALTER TABLE `event_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `festival_passes`
--
ALTER TABLE `festival_passes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `halls`
--
ALTER TABLE `halls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=235;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=364;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT for table `ticket_types`
--
ALTER TABLE `ticket_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artist_albums`
--
ALTER TABLE `artist_albums`
  ADD CONSTRAINT `fk_artist_albums_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cms_page_definitions`
--
ALTER TABLE `cms_page_definitions`
  ADD CONSTRAINT `fk_cms_page_definition_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `fk_oi_session` FOREIGN KEY (`reservation_session`) REFERENCES `sessions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_oi_ticket_price` FOREIGN KEY (`ticket_price_id`) REFERENCES `ticket_prices` (`id`),
  ADD CONSTRAINT `fk_order_items_festival_pass_id` FOREIGN KEY (`festival_pass_id`) REFERENCES `festival_passes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Codex sync: missing pay-as-you-like story pricing and shared cart reserve links

INSERT INTO `ticket_prices` (`id`, `session_id`, `ticket_type_id`, `price`, `discount`) VALUES
(128, 48, 1, 0.00, 0.00),
(129, 55, 1, 0.00, 0.00);

-- STORY_SHARED_CLEANUP_START
START TRANSACTION;
UPDATE page_sections SET title = 'Haarlem, <span>TOLD</span> live.', label_text = 'About', subtitle = 'The city as a stage', button_text = 'View story highlights', button_url = '/stories#story-highlights', content = '{"body":"Stories in Haarlem lets you explore the city by listening. During the festival weekend, spoken tales, children\u0027s stories, live podcasts, and local impact sessions unfold across intimate rooms and cultural stages all around Haarlem. Events run in Dutch and English with options for different ages. Some sessions are pay-as-you-like: reserve a seat, then contribute what you can to keep storytelling accessible for everyone.","imageCardLabel":"Stories in Haarlem","imageAlt":"Story audience in Haarlem"}' WHERE id = 217;
UPDATE page_sections SET content = '{"expectTitle":"WHAT TO EXPECT","expectBody":"At Stories in Haarlem, every performance opens a door into a new world. Across cozy venues, theatres, cafes, and cultural spaces, storytellers share tales shaped by history, humor, imagination, and personal experience.\r\n\r\nYou might hear a children\u0027s story in the afternoon, join a live podcast recording at night, or listen to local voices sharing stories with impact. The festival invites everyone to slow down, gather, and experience Haarlem through words.","budgetTitle":"BUDGET FRIENDLY","budgetBody":"Low on budget? Don\u0027t worry, a couple of storytelling sessions don\u0027t have a fee. You reserve a seat to guarantee entry, and after the performance you donate what you can based on how much you enjoyed it.\r\n\r\nThis keeps the festival accessible, while still supporting the storytellers and venues.","buttonLabel":"View all story schedules","buttonHref":"/stories/schedule","galleryImage1":"/uploads/cms-20260321104125-02b98f9b8bf2.jpg","galleryImage1Alt":"Story crowd collage image","galleryImage2":"/uploads/cms-20260321104125-d2189de36e35.jpg","galleryImage2Alt":"Story performance collage image","galleryImage3":"/uploads/cms-20260321104125-9bdede514797.jpg","galleryImage3Alt":"Story archive collage image","galleryImage4":"/uploads/cms-20260321104125-76d1dce0350b.jpg","galleryImage4Alt":"Story community collage image"}' WHERE id = 102;
UPDATE page_sections SET content = '{"introBody":"","filtersLabel":"Filters","allFilterLabel":"All","timeLabel":"Time","locationLabel":"Location","cardActionLabel":"Read more","bottomCtaEyebrow":"Before the story","bottomCtaTitle":"Hungry before the event?","bottomCtaBody":"Find nearby restaurants and make a full evening of it with Yummy! (Gourmet with a twist).","bottomCtaButtonLabel":"Find restaurants nearby","bottomCtaButtonHref":"/yummy"}' WHERE id = 263;
UPDATE page_sections SET image_url = '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Winnie de Poeh (4+)') WHERE id = 103;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', '$.highlight2Image', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', '$.highlight3Image', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg') WHERE id = 233;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', '$.mediaLeftImageAlt', 'Winnie de Poeh (4+)') WHERE id = 248;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', '$.galleryImage2', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', '$.galleryImage3', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg'), '$.galleryTitle') WHERE id = 198;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321162624-f76c524fca18.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Omdenken Podcast') WHERE id = 104;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260321162624-f76c524fca18.jpg', '$.highlight2Image', '/uploads/event-hero-20260321162624-f76c524fca18.jpg', '$.highlight3Image', '/uploads/event-hero-20260321162624-f76c524fca18.jpg') WHERE id = 234;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260321162624-f76c524fca18.jpg', '$.mediaLeftImageAlt', 'Omdenken Podcast') WHERE id = 249;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260321162624-f76c524fca18.jpg', '$.galleryImage2', '/uploads/event-hero-20260321162624-f76c524fca18.jpg', '$.galleryImage3', '/uploads/event-hero-20260321162624-f76c524fca18.jpg'), '$.galleryTitle') WHERE id = 199;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'The story of Buurderij Haarlem') WHERE id = 105;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/assets/media/buurderij main.jpg', '$.highlight2Image', '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', '$.highlight3Image', '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg') WHERE id = 235;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/assets/media/buurderij main.jpg', '$.mediaLeftImageAlt', 'The story of Buurderij Haarlem') WHERE id = 250;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/assets/media/buurderij main.jpg', '$.galleryImage2', '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', '$.galleryImage3', '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg'), '$.galleryTitle') WHERE id = 200;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260320191142-692134344c3c.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Corrie voor kinderen') WHERE id = 106;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260320191142-692134344c3c.jpg', '$.highlight2Image', '/uploads/event-hero-20260320191142-692134344c3c.jpg', '$.highlight3Image', '/uploads/event-hero-20260320191142-692134344c3c.jpg') WHERE id = 236;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/cms-20260321152429-23495ace04b4.jpg', '$.mediaLeftImageAlt', 'Corrie voor kinderen') WHERE id = 251;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260320191142-692134344c3c.jpg', '$.galleryImage2', '/uploads/cms-20260321152429-23495ace04b4.jpg', '$.galleryImage3', '/uploads/cms-20260321152429-bcf12e79885e.jpg'), '$.galleryTitle') WHERE id = 201;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321162434-b783ff511222.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem') WHERE id = 107;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260321162434-b783ff511222.jpg', '$.highlight2Image', '/uploads/event-hero-20260321162434-b783ff511222.jpg', '$.highlight3Image', '/uploads/event-hero-20260321162434-b783ff511222.jpg') WHERE id = 237;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260321162434-b783ff511222.jpg', '$.mediaLeftImageAlt', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem') WHERE id = 252;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260321162434-b783ff511222.jpg', '$.galleryImage2', '/uploads/event-hero-20260321162434-b783ff511222.jpg', '$.galleryImage3', '/uploads/event-hero-20260321162434-b783ff511222.jpg'), '$.galleryTitle') WHERE id = 202;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321160034-ddf91c23c864.webp', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Het verhaal van de Oeserzwammerij') WHERE id = 108;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260321160034-ddf91c23c864.webp', '$.highlight2Image', '/uploads/event-hero-20260321160034-ddf91c23c864.webp', '$.highlight3Image', '/uploads/event-hero-20260321160034-ddf91c23c864.webp') WHERE id = 238;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260321160034-ddf91c23c864.webp', '$.mediaLeftImageAlt', 'Het verhaal van de Oeserzwammerij') WHERE id = 254;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260321160034-ddf91c23c864.webp', '$.galleryImage2', '/uploads/event-hero-20260321160034-ddf91c23c864.webp', '$.galleryImage3', '/uploads/event-hero-20260321160034-ddf91c23c864.webp'), '$.galleryTitle') WHERE id = 203;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321155633-d33d59713c64.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Flip Thinking Podcast') WHERE id = 109;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260321155633-d33d59713c64.jpg', '$.highlight2Image', '/uploads/event-hero-20260321155633-d33d59713c64.jpg', '$.highlight3Image', '/uploads/event-hero-20260321155633-d33d59713c64.jpg') WHERE id = 239;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260321155633-d33d59713c64.jpg', '$.mediaLeftImageAlt', 'Flip Thinking Podcast') WHERE id = 255;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260321155633-d33d59713c64.jpg', '$.galleryImage2', '/uploads/event-hero-20260321155633-d33d59713c64.jpg', '$.galleryImage3', '/uploads/event-hero-20260321155633-d33d59713c64.jpg'), '$.galleryTitle') WHERE id = 204;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321160243-9d37d7db2989.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Meneer Anansi') WHERE id = 110;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/assets/media/Mr Anansi Holding mic.png', '$.highlight2Image', '/assets/media/mr anansi tailer.jpeg', '$.highlight3Image', '/uploads/event-hero-20260321160243-9d37d7db2989.jpg') WHERE id = 240;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/assets/media/Mr Anansi Holding mic.png', '$.mediaLeftImageAlt', 'Meneer Anansi') WHERE id = 256;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/assets/media/Mr Anansi Holding mic.png', '$.galleryImage2', '/assets/media/mr anansi tailer.jpeg', '$.galleryImage3', '/uploads/event-hero-20260321160243-9d37d7db2989.jpg'), '$.galleryTitle') WHERE id = 205;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Mister Anansi') WHERE id = 111;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/assets/media/Mr Anansi Holding mic.png', '$.highlight2Image', '/assets/media/mr anansi tailer.jpeg', '$.highlight3Image', '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg') WHERE id = 241;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/assets/media/Mr Anansi Holding mic.png', '$.mediaLeftImageAlt', 'Mister Anansi') WHERE id = 257;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/assets/media/Mr Anansi Holding mic.png', '$.galleryImage2', '/assets/media/mr anansi tailer.jpeg', '$.galleryImage3', '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg'), '$.galleryTitle') WHERE id = 206;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Podcastlast Haarlem Special') WHERE id = 112;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', '$.highlight2Image', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', '$.highlight3Image', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg') WHERE id = 242;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', '$.mediaLeftImageAlt', 'Podcastlast Haarlem Special') WHERE id = 258;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', '$.galleryImage2', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', '$.galleryImage3', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg'), '$.galleryTitle') WHERE id = 207;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'De geschiedenis van familie ten Boom') WHERE id = 113;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', '$.highlight2Image', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', '$.highlight3Image', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg') WHERE id = 243;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', '$.mediaLeftImageAlt', 'De geschiedenis van familie ten Boom') WHERE id = 259;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', '$.galleryImage2', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', '$.galleryImage3', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg'), '$.galleryTitle') WHERE id = 208;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'The history of the Ten Boom Family') WHERE id = 114;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', '$.highlight2Image', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', '$.highlight3Image', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg') WHERE id = 244;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', '$.mediaLeftImageAlt', 'The history of the Ten Boom Family') WHERE id = 260;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', '$.galleryImage2', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', '$.galleryImage3', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg'), '$.galleryTitle') WHERE id = 209;
UPDATE page_sections SET image_url = '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', title = NULL, subtitle = NULL, button_text = NULL, button_url = NULL, content = JSON_SET(content, '$.imageAlt', 'Winners of story telling competition, stories for Haarlem') WHERE id = 115;
UPDATE page_sections SET content = JSON_SET(content, '$.highlight1Image', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', '$.highlight2Image', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', '$.highlight3Image', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg') WHERE id = 245;
UPDATE page_sections SET content = JSON_SET(content, '$.mediaLeftImage', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', '$.mediaLeftImageAlt', 'Winners of story telling competition, stories for Haarlem') WHERE id = 261;
UPDATE page_sections SET content = JSON_REMOVE(JSON_SET(content, '$.galleryImage1', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', '$.galleryImage2', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', '$.galleryImage3', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg'), '$.galleryTitle') WHERE id = 210;
COMMIT;
-- STORY_SHARED_CLEANUP_END

-- STORY_SHARED_CLEANUP_TEXT_FIX_START
START TRANSACTION;
UPDATE page_sections SET content = '{"body":"Stories in Haarlem lets you explore the city by listening. During the festival weekend, spoken tales, children''s stories, live podcasts, and local impact sessions unfold across intimate rooms and cultural stages all around Haarlem. Events run in Dutch and English with options for different ages. Some sessions are pay-as-you-like: reserve a seat, then contribute what you can to keep storytelling accessible for everyone.","imageCardLabel":"Stories in Haarlem","imageAlt":"Story audience in Haarlem"}' WHERE id = 217;
UPDATE page_sections SET content = '{"expectTitle":"WHAT TO EXPECT","expectBody":"<p>At Stories in Haarlem, every performance opens a door into a new world. Across cozy venues, theatres, cafes, and cultural spaces, storytellers share tales shaped by history, humor, imagination, and personal experience.</p><p>You might hear a children''s story in the afternoon, join a live podcast recording at night, or listen to local voices sharing stories with impact. The festival invites everyone to slow down, gather, and experience Haarlem through words.</p>","budgetTitle":"BUDGET FRIENDLY","budgetBody":"<p>Low on budget? Don''t worry, a couple of storytelling sessions don''t have a fee. You reserve a seat to guarantee entry, and after the performance you donate what you can based on how much you enjoyed it.</p><p>This keeps the festival accessible, while still supporting the storytellers and venues.</p>","buttonLabel":"View all story schedules","buttonHref":"/stories/schedule","galleryImage1":"/uploads/cms-20260321104125-02b98f9b8bf2.jpg","galleryImage1Alt":"Story crowd collage image","galleryImage2":"/uploads/cms-20260321104125-d2189de36e35.jpg","galleryImage2Alt":"Story performance collage image","galleryImage3":"/uploads/cms-20260321104125-9bdede514797.jpg","galleryImage3Alt":"Story archive collage image","galleryImage4":"/uploads/cms-20260321104125-76d1dce0350b.jpg","galleryImage4Alt":"Story community collage image"}' WHERE id = 102;
UPDATE page_sections SET content = '{"introBody":"","filtersLabel":"Filters","allFilterLabel":"All","timeLabel":"Time","locationLabel":"Location","cardActionLabel":"Read more","bottomCtaEyebrow":"Before the story","bottomCtaTitle":"Hungry before the event?","bottomCtaBody":"Find nearby restaurants and make a full evening of it with Yummy! (Gourmet with a twist).","bottomCtaButtonLabel":"Find restaurants nearby","bottomCtaButtonHref":"/yummy"}' WHERE id = 263;
COMMIT;
-- STORY_SHARED_CLEANUP_TEXT_FIX_END


-- STORY_DETAIL_BUTTON_SYNC_START
START TRANSACTION;
UPDATE page_sections ps
JOIN pages p ON p.id = ps.page_id
SET ps.content = JSON_SET(ps.content, '$.backHref', '/stories', '$.reserveHref', CONCAT('/cart?event=', p.event_id))
WHERE ps.section_type = 'hero'
  AND p.id BETWEEN 101 AND 113;

UPDATE page_sections ps
JOIN pages p ON p.id = ps.page_id
SET ps.content = JSON_SET(ps.content, '$.scheduleActionHref', CONCAT('/cart?event=', p.event_id))
WHERE ps.section_type = 'story_media_schedule'
  AND p.id BETWEEN 101 AND 113;
COMMIT;
-- STORY_DETAIL_BUTTON_SYNC_END
