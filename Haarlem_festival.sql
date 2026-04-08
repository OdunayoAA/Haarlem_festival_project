-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3308
-- Generation Time: Apr 08, 2026 at 04:53 PM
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
(24, 'Wicked Jazz Sounds', 'Collective', 'wicked-jazz-sounds-collective', '/assets/jazz/artists/wicked-jazz-sounds-card.png', 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.'),
(25, 'Eric Vloeimans & Hotspot', 'Band', 'eric-vloeimans-hotspot', '/assets/jazz/artists/eric-vloeimans-hotspot-card.png', 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.'),
(26, 'Myles Sanko', 'Artist', 'myles-sanko', '/assets/jazz/artists/myles-sanko-card.png', 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.'),
(27, 'The Nordanians', 'Band', 'the-nordanians', '/assets/jazz/artists/the-nordanians-card.png', 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.'),
(28, 'Nicky Romero', 'DJ', 'nicky-romero', '/assets/dance/artists/nicky-romero.png', 'Dutch DJ and producer known for energetic EDM tracks, melodic hooks, and global festival performances.'),
(29, 'Afrojack', 'DJ', 'afrojack', '/assets/dance/artists/afrojack.png', 'Dutch DJ and producer known for electronic hits, collaborations, and powerful festival performances.'),
(30, 'Armin van Buuren', 'DJ', 'armin-van-buuren', '/assets/dance/artists/armin-van-buuren.png', 'Dutch DJ and producer known for trance, festival anthems, and global live performances.'),
(31, 'Ti??????????????????sto', 'DJ', 'tiesto', '/assets/dance/artists/tiesto.png', 'Dutch DJ and producer famous for headline festival sets, electronic hits, and international influence.'),
(32, 'Hardwell', 'DJ', 'hardwell', '/assets/dance/artists/hardwell.png', 'Dutch DJ and producer recognized for powerful big-room sound, energetic live shows, and major festival appearances.'),
(33, 'Martin Garrix', 'DJ', 'martin-garrix', '/assets/dance/artists/martin-garrix.png', 'Dutch DJ and producer known for chart-topping EDM tracks, festival performances, and a global fan base.'),
(34, 'Don Kiko', 'DJ', 'don-kiko', '/uploads/artist-image-20260328103438-5931fe9857b7.jpg', 'The great killer'),
(35, 'ariyo', 'Band', 'ariyo', '/uploads/artist-image-20260329092837-66e58eaffc33.png', 'ariyo'),
(36, 'Akinkude', 'DJ', 'akinkude', '/uploads/artist-image-20260329104109-14e6e6c13a63.png', 'Akinoluwapo');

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
(1, 1, 'Sex ??????n?????? Jazz', '2007-05-04', 'Seductive groove-jazz classic.', '/uploads/normalized-b91c87195a49-sex-n-jazz.png', 'https://example.com/sex-n-jazz', 1, 'LISTEN NOW'),
(2, 1, 'Lilywhite Soul', '2011-09-16', 'Velvet lounge-soul shimmer.', '/uploads/normalized-75af6fa5c266-lily.png', 'https://example.com/lilywhite-soul', 2, 'LISTEN NOW'),
(3, 21, 'Karsu Live in Haarlem', '2026-07-01', 'Sample album entry for local CMS testing.', '/uploads/normalized-6934a82d0194-karsu-card.png', 'https://example.com/karsu-live-in-haarlem', 1, 'LISTEN NOW'),
(4, 22, 'Evolve After Dark', '2026-07-01', 'Sample album entry for local CMS testing.', '/uploads/normalized-fb2e2e6b2862-evolve-card.png', 'https://example.com/evolve-after-dark', 1, 'LISTEN NOW'),
(5, 23, 'Gumbo Kings Festival Session', '2026-07-01', 'Sample album entry for local CMS testing.', '/uploads/normalized-71091aae18d9-gumbo-kings-card.png', 'https://example.com/gumbo-kings-festival-session', 1, 'LISTEN NOW'),
(6, 24, 'Wicked Jazz Nights', '2026-07-01', 'Sample album entry for local CMS testing.', '/uploads/normalized-919d52ddf84d-wicked-jazz-sounds-card.png', 'https://example.com/wicked-jazz-nights', 1, 'LISTEN NOW'),
(7, 25, 'Hotspot Live Set', '2026-07-01', 'Sample album entry for local CMS testing.', '/uploads/normalized-45e96e251f21-eric-vloeimans-hotspot-card.png', 'https://example.com/hotspot-live-set', 1, 'LISTEN NOW'),
(8, 26, 'Soul in Summer', '2026-07-01', 'Sample album entry for local CMS testing.', '/uploads/normalized-8c95be3d20e5-myles-sanko-card.png', 'https://example.com/soul-in-summer', 1, 'LISTEN NOW'),
(9, 27, 'Nordanians On Stage', '2026-07-01', 'Sample album entry for local CMS testing.', '/uploads/normalized-b50a3f3b1f0d-the-nordanians-card.png', 'https://example.com/nordanians-on-stage', 1, 'LISTEN NOW'),
(28, 28, 'Toulouse ', '2012-01-01', '500M listeners', '/uploads/normalized-bc6a2f52f78e-toulouse.png', '#', 1, 'LISTEN NOW'),
(29, 28, 'I Could Be the One', '2024-01-01', '1.4B listeners', '/uploads/normalized-4ab9e79e3d93-i-could-be-the-one.png', '#', 2, 'LISTEN NOW'),
(30, 28, 'Higher Off The Ground', '2023-01-01', '100M listeners', '/uploads/normalized-d38b7cf2b8ba-higher-off-the-ground.png', '#', 3, 'LISTEN NOW'),
(31, 29, 'Ten Feet Tall', '2014-01-01', '300M listeners', '/uploads/normalized-cb1b7959fec8-ten-feet-tall.png', '#', 1, 'LISTEN NOW'),
(32, 29, 'Take Over Control', '2010-01-01', '600M listeners', '/uploads/normalized-7e97641bfcfe-take-over-control.png', '#', 2, 'LISTEN NOW'),
(33, 29, 'No Beef', '2011-01-01', '200M listeners', '/uploads/normalized-cfa3fa3aefee-no-beef.png', '#', 3, 'LISTEN NOW'),
(34, 30, 'In And Out Of Love', '2008-01-01', '350M listeners', '/uploads/normalized-c58e6d6ee94c-in-and-out-of-love.png', '#', 1, 'LISTEN NOW'),
(35, 30, 'This Is What It Feels Like', '2013-01-01', '600M listeners', '/uploads/normalized-46acea342cbf-this-is-what-it-feels-like.png', '#', 2, 'LISTEN NOW'),
(36, 30, 'Blah Blah Blah', '2018-01-01', '300M listeners', '/uploads/normalized-3ccb08036856-blah-blah-blah.png', '#', 3, 'LISTEN NOW'),
(37, 31, 'Jackie Chan', '2018-01-01', '1B listeners', '/uploads/normalized-af692d1acb06-jackie-chan.png', '#', 1, 'LISTEN NOW'),
(38, 31, 'The Business', '2020-01-01', '1.5B listeners', '/uploads/normalized-969a278bcf40-the-business.png', '#', 2, 'LISTEN NOW'),
(39, 31, 'Lay Low', '2023-01-01', '700M listeners', '/uploads/normalized-bfa1d8db1c1d-lay-low.png', '#', 3, 'LISTEN NOW'),
(40, 32, 'Apollo', '2012-01-01', '300M listeners', '/uploads/normalized-2d75bc00b20d-apollo.png', '#', 1, 'LISTEN NOW'),
(41, 32, 'Spaceman', '2012-01-01', '400M listeners', '/uploads/normalized-9d5d5c2e5fc8-spaceman.png', '#', 2, 'LISTEN NOW'),
(42, 32, 'Never Say Goodbye', '2013-01-01', '350M listeners', '/uploads/normalized-c374e47f6932-never-say-goodbye.png', '#', 3, 'LISTEN NOW'),
(43, 33, 'In the Name of Love', '2016-01-01', '1.7B listeners', '/uploads/normalized-6c6d9e84ecfc-in-the-name-of-love.png', '#', 1, 'LISTEN NOW'),
(44, 33, 'Animals', '2013-01-01', '1.5B listeners', '/uploads/normalized-a400216e8a5e-animals.png', '#', 2, 'LISTEN NOW'),
(45, 33, 'Scared to Be Lonely', '2017-01-01', '1.1B listeners', '/uploads/normalized-fe66a45f3cb2-scared-to-be-lonely.png', '#', 3, 'LISTEN NOW'),
(49, 35, 'Album cads', '2026-03-06', 'artist moving', '/uploads/artist-album-1-20260329092837-23af759e3e8c.png', NULL, 1, NULL),
(50, 35, 'album', '2026-03-21', '<i>italic album</i>', '/uploads/artist-album-2-20260329092837-af393da4e2dd.png', NULL, 2, NULL),
(51, 35, 'almum tttt', '2026-03-27', '<i>it</i>', '/uploads/artist-album-3-20260329092837-1845c4e3d0b3.jpg', NULL, 3, NULL),
(58, 36, 'Album cards', '2026-07-23', '<b>Th album of the year</b>', '/uploads/artist-album-1-20260329104109-c65ec763c0dc.png', NULL, 1, NULL),
(59, 36, 'album', '2026-03-28', '<i>thththhthvtnvn df nvnfdvfd</i>', '/uploads/artist-album-2-20260329104109-5cc61c40d200.png', NULL, 2, NULL),
(60, 36, 'Lbum 3', '2026-03-06', 'hrfjjekfngkjjfkvlfklvk;dsfvkdfv\'opad', '/uploads/artist-album-3-20260329104109-7762c6ddbd2b.png', NULL, 3, NULL);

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
(138, 31, '/assets/dance/artist-details/tiesto/tiesto-hero.png', 'hero', 'Ti??????????????????sto hero image', 1),
(139, 31, '/assets/dance/artist-details/tiesto/top-songs/the-right-song.png', 'top_song', 'The Right Song', 1),
(140, 31, '/assets/dance/artist-details/tiesto/top-songs/adagio-for-strings.png', 'top_song', 'Adagio for Strings', 2),
(141, 31, '/assets/dance/artist-details/tiesto/top-songs/the-business.png', 'top_song', 'The Business', 3),
(142, 31, '/assets/dance/artist-details/tiesto/top-albums/album-1.png', 'top_album', 'Album 1', 1),
(143, 31, '/assets/dance/artist-details/tiesto/top-albums/album-2.png', 'top_album', 'Album 2', 2),
(144, 31, '/assets/dance/artist-details/tiesto/top-albums/album-3.png', 'top_album', 'Album 3', 3),
(145, 31, '/assets/dance/career-bg.png', 'career_bg', 'Career background', 1),
(146, 31, '/assets/dance/artist-details/tiesto/career-image.png', 'career_image', 'Ti??????????????????sto career image', 2),
(147, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-1.png', 'gallery', 'Ti??????????????????sto gallery 1', 1),
(148, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-2.png', 'gallery', 'Ti??????????????????sto gallery 2', 2),
(149, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-3.png', 'gallery', 'Ti??????????????????sto gallery 3', 3),
(150, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-4.png', 'gallery', 'Ti??????????????????sto gallery 4', 4),
(151, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-5.png', 'gallery', 'Ti??????????????????sto gallery 5', 5),
(152, 31, '/assets/dance/artist-details/tiesto/gallery/gallery-6.png', 'gallery', 'Ti??????????????????sto gallery 6', 6),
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
(182, 33, '/assets/dance/artist-details/martin-garrix/gallery/gallery-6.png', 'gallery', 'Gallery 6', 6),
(198, 35, '/uploads/artist-media-hero-20260329092837-c309ab5880f2.png', 'hero', 'Artist Hero Image', 1),
(199, 35, '/uploads/artist-media-top_song_1-20260329092837-4ba186917a92.jpg', 'top_song', 'Top Song Cover 1', 1),
(200, 35, '/uploads/artist-media-top_song_2-20260329092837-cbd564c68350.png', 'top_song', 'Top Song Cover 2', 2),
(201, 35, '/uploads/artist-media-top_song_3-20260329092837-37c2cfe0eb2b.jpg', 'top_song', 'Top Song Cover 3', 3),
(202, 35, '/uploads/artist-media-top_album_1-20260329092837-299121caa2d9.jpg', 'top_album', 'Top Album Cover 1', 1),
(203, 35, '/uploads/artist-media-top_album_2-20260329092837-96a643f74691.jpg', 'top_album', 'Top Album Cover 2', 2),
(204, 35, '/uploads/artist-media-top_album_3-20260329092837-f947ca609159.jpg', 'top_album', 'Top Album Cover 3', 3),
(205, 35, '/uploads/artist-media-career_bg-20260329092837-e3bc962d3a89.jpg', 'career_bg', 'Career Background Image', 1),
(206, 35, '/uploads/artist-media-career_image-20260329092837-c924e91af1a4.png', 'career_image', 'Career Portrait Image', 1),
(207, 35, '/uploads/artist-media-gallery_1-20260329092837-b6f58e3050b7.jpg', 'gallery', 'Gallery Image 1', 1),
(208, 35, '/uploads/artist-media-gallery_2-20260329092837-c536f96cb09d.jpg', 'gallery', 'Gallery Image 2', 2),
(209, 35, '/uploads/artist-media-gallery_3-20260329092837-fee676a2b0fa.jpg', 'gallery', 'Gallery Image 3', 3),
(210, 35, '/uploads/artist-media-gallery_4-20260329092837-98e72bf9dd34.jpg', 'gallery', 'Gallery Image 4', 4),
(211, 35, '/uploads/artist-media-gallery_5-20260329092837-d7a313edf14d.jpg', 'gallery', 'Gallery Image 5', 5),
(212, 35, '/uploads/artist-media-gallery_6-20260329092837-d51d1dec14d2.jpg', 'gallery', 'Gallery Image 6', 6),
(243, 36, '/uploads/artist-media-hero-20260329104109-a7cb51ad09b0.jpg', 'hero', 'Artist Hero Image', 1),
(244, 36, '/uploads/artist-media-top_song_1-20260329104109-27c70076e121.jpg', 'top_song', 'Top Song Cover 1', 1),
(245, 36, '/uploads/artist-media-top_song_2-20260329104109-803721133bcf.png', 'top_song', 'Top Song Cover 2', 2),
(246, 36, '/uploads/artist-media-top_song_3-20260329104109-02eaf660d58c.jpg', 'top_song', 'Top Song Cover 3', 3),
(247, 36, '/uploads/artist-media-top_album_1-20260329104109-0cc01f9f7a18.jpg', 'top_album', 'Top Album Cover 1', 1),
(248, 36, '/uploads/artist-media-top_album_2-20260329104109-81f421e33d88.jpg', 'top_album', 'Top Album Cover 2', 2),
(249, 36, '/uploads/artist-media-top_album_3-20260329104109-28129551c7e5.png', 'top_album', 'Top Album Cover 3', 3),
(250, 36, '/uploads/artist-media-career_bg-20260329104109-18722daf4f26.jpg', 'career_bg', 'Career Background Image', 1),
(251, 36, '/uploads/artist-media-career_image-20260329104109-e4b84805b294.jpg', 'career_image', 'Career Portrait Image', 1),
(252, 36, '/uploads/artist-media-gallery_1-20260329104109-f86d11fc1763.png', 'gallery', 'Gallery Image 1', 1),
(253, 36, '/uploads/artist-media-gallery_2-20260329104109-5ff9b6cb3bdf.jpg', 'gallery', 'Gallery Image 2', 2),
(254, 36, '/uploads/artist-media-gallery_3-20260329104109-c7ede4428d3d.jpg', 'gallery', 'Gallery Image 3', 3),
(255, 36, '/uploads/artist-media-gallery_4-20260329104109-ab11033ebc0d.jpg', 'gallery', 'Gallery Image 4', 4),
(256, 36, '/uploads/artist-media-gallery_5-20260329104109-f88063d1b6f3.png', 'gallery', 'Gallery Image 5', 5),
(257, 36, '/uploads/artist-media-gallery_6-20260329104109-50661dc8ae59.jpg', 'gallery', 'Gallery Image 6', 6);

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
(36, 33, 'years', '10+', 'Years in EDM Scene', 3),
(40, 35, 'countries', '5', 'Countries played', 1),
(41, 35, 'streams', '5', 'Streams worldwide', 2),
(42, 35, 'years', '6', 'Years in EDM scene', 3),
(49, 36, 'countries', '100+ Countries played', 'Countries played', 1),
(50, 36, 'streams', '2B+ Streams Worldwide', 'Streams worldwide', 2),
(51, 36, 'years', '20+ Years in EDM Scene', 'Years in EDM scene', 3);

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
(6, 'landing-history', 'History', 'history', 'landing', 5, 1),
(7, 'detail-jazz-event', 'Jazz Event Detail', 'detail-jazz-event', 'event-detail', 1, 1),
(8, 'detail-yummy-event', 'Yummy Event Detail', 'detail-yummy-event', 'event-detail', 2, 1),
(10, 'detail-stories-event', 'Story Event Detail', 'detail-stories-event', 'event-detail', 4, 1),
(11, 'detail-history-event', 'History Event Detail', 'detail-history-event', 'event-detail', 5, 1),
(12, 'detail-dance-artist', 'Dance Artist Detail', 'detail-dance-artist', 'event-detail', 3, 1);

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
(1, 2, 'Caf de Roemer', 'caf-de-roemer', 'Experience fine dining at Caf de Roemer.', '/uploads/event-card-20260328104633-34b0c83bb804.png', 1, '2026-03-01 22:07:45', NULL, NULL),
(2, 2, 'Ratatouille', 'ratatouille', 'Experience fine dining at Ratatouille.', '/uploads/normalized-9649947f2a7d-ratatouille_hero.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(3, 2, 'Restaurant ML', 'restaurant-ml', 'Experience fine dining at Restaurant ML.', '/uploads/normalized-de3cbf423b38-ml_card.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(4, 2, 'Restaurant Fris', 'restaurant-fris', 'Experience fine dining at Restaurant Fris.', '/uploads/normalized-919d30a1b978-fris_card.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(5, 2, 'New Vegas', 'new-vegas', 'Experience plant-based dining at New Vegas.', '/uploads/normalized-0191cff773c9-vegas_card.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(6, 2, 'Grand Cafe Brinkman', 'grand-cafe-brinkman', 'Experience the atmosphere at Grand Cafe Brinkman.', '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(7, 2, 'Urban Frenchy Bistro Toujours', 'toujours', 'Experience the bistro style of Toujours.', '/uploads/normalized-87c19354e72e-toujours_card.jpg', 1, '2026-03-01 22:07:45', NULL, NULL),
(8, 1, 'Gare du South', 'gare-du-south', 'Gare du Nord brings a bold mix of groove, soul and jazz energy to Haarlem, creating a live experience that feels both classic and electric.', '/uploads/event-card-20260401114238-bfcbe659146d.png', 1, '2026-03-09 12:34:04', NULL, NULL),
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
(29, 1, 'Karsu', 'karsu', 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.', '/uploads/normalized-6934a82d0194-karsu-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(30, 1, 'Evolve', 'evolve', 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.', '/uploads/normalized-fb2e2e6b2862-evolve-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(31, 1, 'Gumbo Kings', 'gumbo-kings', 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.', '/uploads/normalized-71091aae18d9-gumbo-kings-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(32, 1, 'Wicked Jazz Sounds', 'wicked-jazz-sounds', 'Wicked Jazz Sounds mixes jazz, soul, hip-hop and club energy into a dynamic crossover live show.', '/uploads/normalized-919d52ddf84d-wicked-jazz-sounds-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(33, 1, 'Eric Vloeimans & Hotspot', 'eric-vloeimans-hotspot', 'Eric Vloeimans & Hotspot combine lyrical trumpet lines, warm melodies and rich ensemble interplay.', '/uploads/event-card-20260401105728-c39e00a994be.jpg', 1, '2026-03-17 14:43:21', NULL, NULL),
(34, 1, 'Myles Sanko', 'myles-sanko', 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.', '/uploads/normalized-8c95be3d20e5-myles-sanko-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(35, 1, 'The Nordanians', 'the-nordanians', 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.', '/uploads/normalized-b50a3f3b1f0d-the-nordanians-card.png', 1, '2026-03-17 14:43:21', NULL, NULL),
(39, 3, 'Nicky Romero / Afrojack', 'nicky-romero-afrojack', 'A high-energy back2back dance set.', '/uploads/normalized-5c811f47dfe0-nicky-romero-afrojack.jpg', 1, '2026-03-11 18:11:15', NULL, NULL),
(40, 3, 'Ti??????????????????sto', 'tiesto-live', 'A major Ti??????????????????sto headline set.', '/uploads/normalized-99c58ed1b4b6-tiesto.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(41, 3, 'Martin Garrix', 'martin-garrix-live', 'A Martin Garrix festival performance.', '/uploads/normalized-eb00b032ca21-martin-garrix.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(42, 3, 'Armin van Buuren', 'armin-van-buuren-live', 'A trance-driven Armin van Buuren live set.', '/uploads/normalized-739201a3338f-armin-van-buuren.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(43, 3, 'Hardwell', 'hardwell-live', 'A Hardwell mainstage performance.', '/uploads/normalized-0321cdf26188-hardwell.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(44, 3, 'Hardwell / Martin Garrix / Armin van Buuren', 'hardwell-martin-garrix-armin-van-buuren', 'A multi-DJ daytime dance event.', '/uploads/normalized-eefa698b7657-hardwell-martin-garrix-armin.jpg', 1, '2026-03-11 18:14:58', NULL, NULL),
(46, 5, 'A Stroll Through History', 'a-stroll-through-history', 'A guided walking tour visiting 9 historic landmarks that define the soul of Haarlem.', '/uploads/event-card-20260327223135-d1e97183fe31.jpg', 5, '2026-03-25 01:54:24', NULL, NULL),
(47, 5, 'Church of St. Bavo', 'church-of-st-bavo', 'St. Bavo Church stands on the Grote Markt in the very heart of Haarlem.', '/uploads/normalized-e4b97da7a670-Hero-Image_Church_of_St.Bavo.png', 5, '2026-03-25 01:54:24', NULL, NULL),
(48, 5, 'Molen de Adriaan', 'molen-de-adriaan', 'Molen De Adriaan is a traditional Dutch smock mill on the River Spaarne.', '/uploads/normalized-c6fb611d1cb9-Hero_Section_Molen_de_Adraain.jpg', 5, '2026-03-25 01:54:24', NULL, NULL),
(50, 4, 'Kiko', 'kiko', '<b>welcome to kiki</b>', '/uploads/event-card-20260327222715-f5ddadfc0431.png', 1, '2026-03-27 21:45:09', NULL, NULL),
(51, 2, 'Don kiko', 'don-kiko-yummy', 'welcome to the kiko farmer', NULL, 1, '2026-03-28 11:00:56', NULL, NULL),
(52, 2, 'Don kikita', 'don-kikita', 'welcome to the kiko farmer', NULL, 1, '2026-03-28 11:05:56', NULL, NULL),
(53, 4, 'Story eater', 'story-eater', NULL, '/uploads/event-card-20260328111714-f354ffbdfe30.png', 1, '2026-03-28 11:17:14', NULL, NULL),
(54, 5, 'Histopry hunter', 'histopry-hunter', 'story main', '/uploads/event-card-20260328112636-2ff22aea9c50.png', 1, '2026-03-28 11:25:24', NULL, NULL),
(55, 1, 'jazz', 'jazz-event', '<b>jazz eating competition</b>', '/uploads/event-card-20260328204605-1db71afcae0e.png', 1, '2026-03-28 20:46:05', NULL, NULL),
(56, 1, 'erin', 'erin', '<b>bold ass</b>', '/uploads/event-card-20260329093918-4635bb3f9a2e.png', 1, '2026-03-29 09:39:19', NULL, NULL),
(57, 3, 'Dance the dancer', 'dance-the-dancer', NULL, '/uploads/event-card-20260329111232-574197e086a3.png', 1, '2026-03-29 11:12:32', NULL, NULL),
(58, 3, 'Ijo', 'ijo', 'Dance the bigger MEAN', '/uploads/event-card-20260401114121-9d03f6b26193.jpg', 1, '2026-04-01 11:41:22', NULL, NULL),
(59, 5, 'Grote Markt', 'grote-markt', 'The Historic Center', '/assets/history/Grote_Markt_History_Landing_Page.png', 1, '2026-04-08 03:02:04', NULL, NULL),
(60, 5, 'De Hallen', 'de-hallen', 'The Gothic Heart of Haarlem', '/assets/history/De_Hallen_History_Landing_Page.jpg', 1, '2026-04-08 03:02:04', NULL, NULL),
(61, 5, 'Proveniershof', 'proveniershof', 'A Hidden Oasis', '/assets/history/Proveniershof_History_Landing_Page.png', 1, '2026-04-08 03:02:04', NULL, NULL),
(62, 5, 'Jopenkerk', 'jopenkerk', 'Brewery in a Church', '/assets/history/JopenKerk_History_Landing_Page.png', 1, '2026-04-08 03:02:04', NULL, NULL),
(63, 5, 'Waalse Kerk Haarlem', 'waalse-kerk-haarlem', 'The Gothic Heart of Haarlem', '/assets/history/Waalse_Kerk_History_landing_Page.png', 1, '2026-04-08 03:02:04', NULL, NULL),
(64, 5, 'Amsterdamse Poort', 'amsterdamse-poort', 'Medieval City Gate', '/assets/history/Amsterdamse_poort_History_Landing_Page.png', 1, '2026-04-08 03:02:04', NULL, NULL),
(65, 5, 'Haarlem\'s Oldest Courtyard', 'hof-van-bakenes', 'Iconic Windmill on the Spaarne', '/assets/history/Hof_van_Bakenes_History_Landing_Page.png', 1, '2026-04-08 03:02:04', NULL, NULL);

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
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `festival_passes`
--

INSERT INTO `festival_passes` (`id`, `event_type_id`, `title`, `subtitle`, `description`, `price`, `badge_text`, `disclaimer`, `image_url`, `button_text`, `sort_order`, `is_visible`) VALUES
(1, 1, 'All-Access Pass', NULL, 'Access to the full Haarlem Jazz experience across participating venues.', 80.00, 'Best Value', 'Capacity limits apply. Arrive early for headliners.', '/uploads/normalized-733a70b141c7-pass-all.png', 'BUY A PASS', 1, 1),
(2, 1, 'All-Access Pass', 'Thursday', 'One-day Thursday access for selected Haarlem Jazz events.', 35.00, NULL, 'Capacity limits apply.', '/uploads/normalized-eb51a0b5c5c6-pass-thursday.png', 'BUY A PASS', 2, 1),
(3, 1, 'All-Access Pass', 'Friday', 'One-day Friday access for selected Haarlem Jazz events.', 35.00, NULL, 'Capacity limits apply.', '/uploads/normalized-3af9da5c69c0-pass-friday.png', 'BUY A PASS', 3, 1),
(4, 1, 'All-Access Pass', 'Saturday', 'One-day Saturday access for selected Haarlem Jazz events.', 35.00, NULL, 'Capacity limits apply.', '/uploads/normalized-d7e65c014ed6-pass-saturday.png', 'BUY A PASS', 4, 1),
(13, 3, 'All-Access pass', 'Friday, Saturday and Sunday', 'Access to the full Haarlem Dance experience across the whole festival weekend.', 250.00, 'Best Value', '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', 1, 1),
(14, 3, 'All-Access pass', 'Friday', 'One-day Friday access for selected Haarlem Dance events.', 125.00, NULL, '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', 2, 1),
(15, 3, 'All-Access pass', 'Saturday', 'One-day Saturday access for selected Haarlem Dance events.', 150.00, NULL, '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', 3, 1),
(16, 3, 'All-Access pass', 'Sunday', 'One-day Sunday access for selected Haarlem Dance events.', 150.00, NULL, '**Capacity limits apply. Arrive early for headliners.**', NULL, 'BUY A PASS', 4, 1),
(17, 5, '', NULL, NULL, 0.00, NULL, NULL, '/uploads/event-pass-20260401123945-bef8b770c2ff.png', NULL, 0, 1);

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
(1, NULL, '/uploads/normalized-6fe5804b9164-home_hero_main.png', 'homepage_hero', NULL, 0),
(2, NULL, '/uploads/normalized-9eb49eb543d0-about_us_main.png', 'about_section', NULL, 0),
(13, 2, '/uploads/normalized-110968e2bb19-ratatouille_card.jpg', 'card_image', NULL, 0),
(14, 2, '/uploads/normalized-9649947f2a7d-ratatouille_hero.jpg', 'hero_section_bg', NULL, 0),
(15, 2, '/uploads/normalized-8b5939ca28e7-ratatouille_session.jpg', 'sessions_timing_image', NULL, 0),
(16, 2, '/uploads/normalized-91a863c9be70-ratatouille_p1.jpg', 'pricing_section_img_1', NULL, 0),
(17, 2, '/uploads/normalized-a0bd91103d5f-ratatouille_p2.jpg', 'pricing_section_img_2', NULL, 0),
(18, 2, '/uploads/normalized-4a8707544e87-ratatouille_p3.jpg', 'pricing_section_img_3', NULL, 0),
(19, 2, '/uploads/normalized-996670e8b747-ratatouille_ent.jpg', 'restaurant_entrance', NULL, 0),
(20, 2, '/uploads/normalized-d14d3cbd6187-ratatouille_int.jpg', 'interior_seating_area', NULL, 0),
(21, 2, '/uploads/normalized-8b930d65e942-ratatouille_dec.jpg', 'decoration', NULL, 0),
(22, 2, '/uploads/normalized-ad0c3ac09966-ratatouille_dish.jpg', 'dish', NULL, 0),
(23, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'card_image', NULL, 0),
(24, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'hero_section_bg', NULL, 0),
(25, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'sessions_timing_image', NULL, 0),
(26, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'pricing_section_img_1', NULL, 0),
(27, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'pricing_section_img_2', NULL, 0),
(28, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'pricing_section_img_3', NULL, 0),
(29, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'restaurant_entrance', NULL, 0),
(30, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'interior_seating_area', NULL, 0),
(31, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'decoration', NULL, 0),
(32, 3, '/uploads/normalized-de3cbf423b38-ml_card.jpg', 'dish', NULL, 0),
(33, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'card_image', NULL, 0),
(34, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'hero_section_bg', NULL, 0),
(35, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'sessions_timing_image', NULL, 0),
(36, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'pricing_section_img_1', NULL, 0),
(37, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'pricing_section_img_2', NULL, 0),
(38, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'pricing_section_img_3', NULL, 0),
(39, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'restaurant_entrance', NULL, 0),
(40, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'interior_seating_area', NULL, 0),
(41, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'decoration', NULL, 0),
(42, 4, '/uploads/normalized-919d30a1b978-fris_card.jpg', 'dish', NULL, 0),
(43, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'card_image', NULL, 0),
(44, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'hero_section_bg', NULL, 0),
(45, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'sessions_timing_image', NULL, 0),
(46, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'pricing_section_img_1', NULL, 0),
(47, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'pricing_section_img_2', NULL, 0),
(48, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'pricing_section_img_3', NULL, 0),
(49, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'restaurant_entrance', NULL, 0),
(50, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'interior_seating_area', NULL, 0),
(51, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'decoration', NULL, 0),
(52, 5, '/uploads/normalized-0191cff773c9-vegas_card.jpg', 'dish', NULL, 0),
(53, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'card_image', NULL, 0),
(54, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'hero_section_bg', NULL, 0),
(55, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'sessions_timing_image', NULL, 0),
(56, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'pricing_section_img_1', NULL, 0),
(57, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'pricing_section_img_2', NULL, 0),
(58, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'pricing_section_img_3', NULL, 0),
(59, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'restaurant_entrance', NULL, 0),
(60, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'interior_seating_area', NULL, 0),
(61, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'decoration', NULL, 0),
(62, 6, '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 'dish', NULL, 0),
(63, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'card_image', NULL, 0),
(64, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'hero_section_bg', NULL, 0),
(65, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'sessions_timing_image', NULL, 0),
(66, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'pricing_section_img_1', NULL, 0),
(67, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'pricing_section_img_2', NULL, 0),
(68, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'pricing_section_img_3', NULL, 0),
(69, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'restaurant_entrance', NULL, 0),
(70, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'interior_seating_area', NULL, 0),
(71, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'decoration', NULL, 0),
(72, 7, '/uploads/normalized-87c19354e72e-toujours_card.jpg', 'dish', NULL, 0),
(78, 29, '/uploads/normalized-6934a82d0194-karsu-card.png', 'card_image', 'Karsu card image', 1),
(79, 29, '/uploads/normalized-6934a82d0194-karsu-card.png', 'detail_hero', 'Karsu hero image', 1),
(80, 29, '/uploads/normalized-6934a82d0194-karsu-card.png', 'gallery_1', 'Karsu gallery image 1', 1),
(81, 29, '/uploads/normalized-6934a82d0194-karsu-card.png', 'gallery_2', 'Karsu gallery image 2', 2),
(82, 29, '/uploads/normalized-6934a82d0194-karsu-card.png', 'gallery_3', 'Karsu gallery image 3', 3),
(83, 30, '/uploads/normalized-fb2e2e6b2862-evolve-card.png', 'card_image', 'Evolve card image', 1),
(84, 30, '/uploads/normalized-fb2e2e6b2862-evolve-card.png', 'detail_hero', 'Evolve hero image', 1),
(85, 30, '/uploads/normalized-fb2e2e6b2862-evolve-card.png', 'gallery_1', 'Evolve gallery image 1', 1),
(86, 30, '/uploads/normalized-fb2e2e6b2862-evolve-card.png', 'gallery_2', 'Evolve gallery image 2', 2),
(87, 30, '/uploads/normalized-fb2e2e6b2862-evolve-card.png', 'gallery_3', 'Evolve gallery image 3', 3),
(88, 31, '/uploads/normalized-71091aae18d9-gumbo-kings-card.png', 'card_image', 'Gumbo Kings card image', 1),
(89, 31, '/uploads/normalized-71091aae18d9-gumbo-kings-card.png', 'detail_hero', 'Gumbo Kings hero image', 1),
(90, 31, '/uploads/normalized-71091aae18d9-gumbo-kings-card.png', 'gallery_1', 'Gumbo Kings gallery image 1', 1),
(91, 31, '/uploads/normalized-71091aae18d9-gumbo-kings-card.png', 'gallery_2', 'Gumbo Kings gallery image 2', 2),
(92, 31, '/uploads/normalized-71091aae18d9-gumbo-kings-card.png', 'gallery_3', 'Gumbo Kings gallery image 3', 3),
(93, 32, '/uploads/normalized-919d52ddf84d-wicked-jazz-sounds-card.png', 'card_image', 'Wicked Jazz Sounds card image', 1),
(94, 32, '/uploads/normalized-919d52ddf84d-wicked-jazz-sounds-card.png', 'detail_hero', 'Wicked Jazz Sounds hero image', 1),
(95, 32, '/uploads/normalized-919d52ddf84d-wicked-jazz-sounds-card.png', 'gallery_1', 'Wicked Jazz Sounds gallery image 1', 1),
(96, 32, '/uploads/normalized-919d52ddf84d-wicked-jazz-sounds-card.png', 'gallery_2', 'Wicked Jazz Sounds gallery image 2', 2),
(97, 32, '/uploads/normalized-919d52ddf84d-wicked-jazz-sounds-card.png', 'gallery_3', 'Wicked Jazz Sounds gallery image 3', 3),
(103, 34, '/uploads/normalized-8c95be3d20e5-myles-sanko-card.png', 'card_image', 'Myles Sanko card image', 1),
(104, 34, '/uploads/normalized-8c95be3d20e5-myles-sanko-card.png', 'detail_hero', 'Myles Sanko hero image', 1),
(105, 34, '/uploads/normalized-8c95be3d20e5-myles-sanko-card.png', 'gallery_1', 'Myles Sanko gallery image 1', 1),
(106, 34, '/uploads/normalized-8c95be3d20e5-myles-sanko-card.png', 'gallery_2', 'Myles Sanko gallery image 2', 2),
(107, 34, '/uploads/normalized-8c95be3d20e5-myles-sanko-card.png', 'gallery_3', 'Myles Sanko gallery image 3', 3),
(108, 35, '/uploads/normalized-b50a3f3b1f0d-the-nordanians-card.png', 'card_image', 'The Nordanians card image', 1),
(109, 35, '/uploads/normalized-b50a3f3b1f0d-the-nordanians-card.png', 'detail_hero', 'The Nordanians hero image', 1),
(110, 35, '/uploads/normalized-b50a3f3b1f0d-the-nordanians-card.png', 'gallery_1', 'The Nordanians gallery image 1', 1),
(111, 35, '/uploads/normalized-b50a3f3b1f0d-the-nordanians-card.png', 'gallery_2', 'The Nordanians gallery image 2', 2),
(112, 35, '/uploads/normalized-b50a3f3b1f0d-the-nordanians-card.png', 'gallery_3', 'The Nordanians gallery image 3', 3),
(143, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'detail_hero', 'Winnie de Poeh (4+)', 1),
(144, 10, '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 'detail_hero', 'Omdenken Podcast', 1),
(145, 11, '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', 'detail_hero', 'The story of Buurderij Haarlem', 1),
(146, 12, '/uploads/event-hero-20260320191142-692134344c3c.jpg', 'detail_hero', 'Corrie voor kinderen', 1),
(147, 13, '/uploads/event-hero-20260321162434-b783ff511222.jpg', 'detail_hero', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 1),
(148, 14, '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 'detail_hero', 'Het verhaal van de Oeserzwammerij', 1),
(149, 15, '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 'detail_hero', 'Flip Thinking Podcast', 1),
(150, 16, '/uploads/event-hero-20260321160243-9d37d7db2989.jpg', 'detail_hero', 'Meneer Anansi', 1),
(151, 17, '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg', 'detail_hero', 'Mister Anansi', 1),
(152, 18, '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 'detail_hero', 'Podcastlast Haarlem Special', 1),
(153, 19, '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 'detail_hero', 'De geschiedenis van familie ten Boom', 1),
(154, 20, '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 'detail_hero', 'The history of the Ten Boom Family', 1),
(155, 21, '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 'detail_hero', 'Winners of story telling competition, stories for Haarlem', 1),
(158, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'card_image', 'Winnie de Poeh (4+) card image', 1),
(159, 10, '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 'card_image', 'Omdenken Podcast card image', 1),
(160, 11, '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', 'card_image', 'The story of Buurderij Haarlem card image', 1),
(161, 12, '/uploads/event-hero-20260320191142-692134344c3c.jpg', 'card_image', 'Corrie voor kinderen card image', 1),
(162, 13, '/uploads/event-hero-20260321162434-b783ff511222.jpg', 'card_image', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem card image', 1),
(163, 14, '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 'card_image', 'Het verhaal van de Oeserzwammerij card image', 1),
(164, 15, '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 'card_image', 'Flip Thinking Podcast card image', 1),
(165, 16, '/uploads/event-hero-20260321160243-9d37d7db2989.jpg', 'card_image', 'Meneer Anansi card image', 1),
(166, 17, '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg', 'card_image', 'Mister Anansi card image', 1),
(167, 18, '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 'card_image', 'Podcastlast Haarlem Special card image', 1),
(168, 19, '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 'card_image', 'De geschiedenis van familie ten Boom card image', 1),
(169, 20, '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 'card_image', 'The history of the Ten Boom Family card image', 1),
(170, 21, '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 'card_image', 'Winners of story telling competition, stories for Haarlem card image', 1),
(173, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'gallery_1', 'Winnie de Poeh (4+) gallery image 1', 1),
(174, 10, '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 'gallery_1', 'Omdenken Podcast gallery image 1', 1),
(175, 11, '/uploads/normalized-256d21bde19d-buurderij-main.jpg', 'gallery_1', 'The story of Buurderij Haarlem gallery image 1', 1),
(176, 12, '/uploads/event-hero-20260320191142-692134344c3c.jpg', 'gallery_1', 'Corrie voor kinderen gallery image 1', 1),
(177, 13, '/uploads/event-hero-20260321162434-b783ff511222.jpg', 'gallery_1', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem gallery image 1', 1),
(178, 14, '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 'gallery_1', 'Het verhaal van de Oeserzwammerij gallery image 1', 1),
(179, 15, '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 'gallery_1', 'Flip Thinking Podcast gallery image 1', 1),
(180, 16, '/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png', 'gallery_1', 'Meneer Anansi gallery image 1', 1),
(181, 17, '/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png', 'gallery_1', 'Mister Anansi gallery image 1', 1),
(182, 18, '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 'gallery_1', 'Podcastlast Haarlem Special gallery image 1', 1),
(183, 19, '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 'gallery_1', 'De geschiedenis van familie ten Boom gallery image 1', 1),
(184, 20, '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 'gallery_1', 'The history of the Ten Boom Family gallery image 1', 1),
(185, 21, '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 'gallery_1', 'Winners of story telling competition, stories for Haarlem gallery image 1', 1),
(188, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'gallery_2', 'Winnie de Poeh (4+) gallery image 2', 2),
(189, 10, '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 'gallery_2', 'Omdenken Podcast gallery image 2', 2),
(190, 11, '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', 'gallery_2', 'The story of Buurderij Haarlem gallery image 2', 2),
(191, 12, '/uploads/event-hero-20260320191142-692134344c3c.jpg', 'gallery_2', 'Corrie voor kinderen gallery image 2', 2),
(192, 13, '/uploads/event-hero-20260321162434-b783ff511222.jpg', 'gallery_2', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem gallery image 2', 2),
(193, 14, '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 'gallery_2', 'Het verhaal van de Oeserzwammerij gallery image 2', 2),
(194, 15, '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 'gallery_2', 'Flip Thinking Podcast gallery image 2', 2),
(195, 16, '/uploads/normalized-bc435050ecc6-mr-anansi-tailer.jpeg', 'gallery_2', 'Meneer Anansi gallery image 2', 2),
(196, 17, '/uploads/normalized-bc435050ecc6-mr-anansi-tailer.jpeg', 'gallery_2', 'Mister Anansi gallery image 2', 2),
(197, 18, '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 'gallery_2', 'Podcastlast Haarlem Special gallery image 2', 2),
(198, 19, '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 'gallery_2', 'De geschiedenis van familie ten Boom gallery image 2', 2),
(199, 20, '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 'gallery_2', 'The history of the Ten Boom Family gallery image 2', 2),
(200, 21, '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 'gallery_2', 'Winners of story telling competition, stories for Haarlem gallery image 2', 2),
(203, 9, '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 'gallery_3', 'Winnie de Poeh (4+) gallery image 3', 3),
(204, 10, '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 'gallery_3', 'Omdenken Podcast gallery image 3', 3),
(205, 11, '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', 'gallery_3', 'The story of Buurderij Haarlem gallery image 3', 3),
(206, 12, '/uploads/event-hero-20260320191142-692134344c3c.jpg', 'gallery_3', 'Corrie voor kinderen gallery image 3', 3),
(207, 13, '/uploads/event-hero-20260321162434-b783ff511222.jpg', 'gallery_3', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem gallery image 3', 3),
(208, 14, '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 'gallery_3', 'Het verhaal van de Oeserzwammerij gallery image 3', 3),
(209, 15, '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 'gallery_3', 'Flip Thinking Podcast gallery image 3', 3),
(210, 16, '/uploads/event-hero-20260321160243-9d37d7db2989.jpg', 'gallery_3', 'Meneer Anansi gallery image 3', 3),
(211, 17, '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg', 'gallery_3', 'Mister Anansi gallery image 3', 3),
(212, 18, '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 'gallery_3', 'Podcastlast Haarlem Special gallery image 3', 3),
(213, 19, '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 'gallery_3', 'De geschiedenis van familie ten Boom gallery image 3', 3),
(214, 20, '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 'gallery_3', 'The history of the Ten Boom Family gallery image 3', 3),
(215, 21, '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 'gallery_3', 'Winners of story telling competition, stories for Haarlem gallery image 3', 3),
(218, 12, '/uploads/event-hero-20260320191142-692134344c3c.jpg', 'hero_section_bg', 'Corrie voor kinderen hero image', 1),
(219, 19, '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 'hero_section_bg', 'De geschiedenis van familie ten Boom hero image', 1),
(220, 15, '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 'hero_section_bg', 'Flip Thinking Podcast hero image', 1),
(221, 14, '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 'hero_section_bg', 'Het verhaal van de Oeserzwammerij hero image', 1),
(222, 16, '/uploads/event-hero-20260321160243-9d37d7db2989.jpg', 'hero_section_bg', 'Meneer Anansi hero image', 1),
(223, 17, '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg', 'hero_section_bg', 'Mister Anansi hero image', 1),
(224, 13, '/uploads/event-hero-20260321162434-b783ff511222.jpg', 'hero_section_bg', 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem hero image', 1),
(225, 10, '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 'hero_section_bg', 'Omdenken Podcast hero image', 1),
(227, 11, '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', 'hero_section_bg', 'The story of Buurderij Haarlem hero image', 1),
(228, 21, '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 'hero_section_bg', 'Winners of story telling competition, stories for Haarlem hero image', 1),
(229, 18, '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 'hero_section_bg', 'Podcastlast Haarlem Special hero image', 1),
(230, 20, '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 'hero_section_bg', 'The history of the Ten Boom Family hero image', 1),
(232, 33, '/uploads/normalized-45e96e251f21-eric-vloeimans-hotspot-card.png', 'hero_section_bg', 'Eric Vloeimans & Hotspot hero image', 1),
(233, 8, '/uploads/normalized-70d8a217abe0-gare-du-nord-card.png', 'hero_section_bg', 'Gare du South hero image', 1),
(237, 50, '/uploads/event-card-20260327222715-f5ddadfc0431.png', 'card_image', 'Kiko card image', 1),
(241, 1, '/uploads/event-card-20260328104633-34b0c83bb804.png', 'card_image', 'Caf de Roemer card image', 1),
(242, 1, '/uploads/event-media-20260328104633-1cd90cd87ddb.jpg', 'hero_section_bg', 'Caf de Roemer hero section bg', 1),
(243, 1, '/uploads/event-media-20260328104633-edcb3bc0f99c.jpg', 'sessions_timing_image', 'Caf de Roemer sessions timing image', 1),
(244, 1, '/uploads/event-media-20260328104633-8006540e7ea4.jpg', 'pricing_section_img_1', 'Caf de Roemer pricing section img 1', 1),
(245, 1, '/uploads/event-media-20260328104633-5af925915a9b.jpg', 'pricing_section_img_2', 'Caf de Roemer pricing section img 2', 1),
(246, 1, '/uploads/event-media-20260328104633-d51a2ea738b7.jpg', 'pricing_section_img_3', 'Caf de Roemer pricing section img 3', 1),
(247, 1, '/uploads/event-media-20260328104633-86ba3dfdd433.jpg', 'restaurant_entrance', 'Caf de Roemer restaurant entrance', 1),
(248, 1, '/uploads/event-media-20260328104633-c239e46fcea9.jpg', 'interior_seating_area', 'Caf de Roemer interior seating area', 1),
(249, 1, '/uploads/event-media-20260328104633-33c8b70c2276.jpg', 'dish', 'Caf de Roemer dish', 1),
(250, 1, '/uploads/event-media-20260328104633-6ff250cf7525.jpg', 'decoration', 'Caf de Roemer decoration', 1),
(251, 51, '/uploads/event-media-20260328110056-c30d2e6ae2f1.png', 'hero_section_bg', 'Don kiko hero section bg', 1),
(252, 51, '/uploads/event-media-20260328110057-f7b286ec056a.png', 'sessions_timing_image', 'Don kiko sessions timing image', 1),
(253, 51, '/uploads/event-media-20260328110057-bf13a912aa04.jpg', 'pricing_section_img_1', 'Don kiko pricing section img 1', 1),
(254, 51, '/uploads/event-media-20260328110057-1eb237ebbdb7.png', 'pricing_section_img_2', 'Don kiko pricing section img 2', 1),
(255, 51, '/uploads/event-media-20260328110057-d7d690ffa129.png', 'pricing_section_img_3', 'Don kiko pricing section img 3', 1),
(256, 51, '/uploads/event-media-20260328110057-d81b416d9cc6.jpg', 'restaurant_entrance', 'Don kiko restaurant entrance', 1),
(257, 51, '/uploads/event-media-20260328110057-4e55aae5ba18.jpg', 'interior_seating_area', 'Don kiko interior seating area', 1),
(258, 51, '/uploads/event-media-20260328110057-9093baef55ca.jpg', 'dish', 'Don kiko dish', 1),
(259, 51, '/uploads/event-media-20260328110057-93722dab745e.png', 'decoration', 'Don kiko decoration', 1),
(260, 52, '/uploads/event-media-20260328110556-46385fa39895.png', 'hero_section_bg', 'Don kikita hero section bg', 1),
(261, 52, '/uploads/event-media-20260328110556-6edda1abf886.jpg', 'sessions_timing_image', 'Don kikita sessions timing image', 1),
(262, 52, '/uploads/event-media-20260328110556-f4270959abeb.jpg', 'pricing_section_img_1', 'Don kikita pricing section img 1', 1),
(263, 52, '/uploads/event-media-20260328110556-a43406fec49c.jpg', 'pricing_section_img_2', 'Don kikita pricing section img 2', 1),
(264, 52, '/uploads/event-media-20260328110556-a2a34901f8ce.png', 'pricing_section_img_3', 'Don kikita pricing section img 3', 1),
(265, 52, '/uploads/event-media-20260328110556-45a0fd675c37.png', 'restaurant_entrance', 'Don kikita restaurant entrance', 1),
(266, 52, '/uploads/event-media-20260328110556-30a022ad2096.png', 'interior_seating_area', 'Don kikita interior seating area', 1),
(267, 52, '/uploads/event-media-20260328110556-1aa6f71da364.jpg', 'dish', 'Don kikita dish', 1),
(268, 52, '/uploads/event-media-20260328110556-215a1fea52f8.png', 'decoration', 'Don kikita decoration', 1),
(270, 53, '/uploads/event-card-20260328111714-f354ffbdfe30.png', 'card_image', 'Story eater card image', 1),
(272, 54, '/uploads/event-card-20260328112636-2ff22aea9c50.png', 'card_image', 'Histopry hunter card image', 1),
(273, 55, '/uploads/event-card-20260328204605-1db71afcae0e.png', 'card_image', 'jazz card image', 1),
(274, 55, '/uploads/event-media-20260328204605-af4e7abe49ee.png', 'detail_hero', 'jazz detail hero', 1),
(275, 55, '/uploads/event-media-20260328204605-8a67c8123470.png', 'gallery_1', 'jazz gallery 1', 1),
(276, 55, '/uploads/event-media-20260328204605-c9fd0532d51b.png', 'gallery_2', 'jazz gallery 2', 1),
(277, 55, '/uploads/event-media-20260328204605-11ddd538c588.png', 'gallery_3', 'jazz gallery 3', 1),
(278, 56, '/uploads/event-card-20260329093918-4635bb3f9a2e.png', 'card_image', 'erin card image', 1),
(279, 56, '/uploads/event-media-20260329093919-bbcfef5524a6.png', 'detail_hero', 'erin detail hero', 1),
(280, 56, '/uploads/event-media-20260329093919-23e0145a4c93.jpg', 'gallery_1', 'erin gallery 1', 1),
(281, 56, '/uploads/event-media-20260329093919-ad8bdfd87a99.jpg', 'gallery_2', 'erin gallery 2', 1),
(282, 56, '/uploads/event-media-20260329093919-fd949c4713c6.jpg', 'gallery_3', 'erin gallery 3', 1),
(283, 57, '/uploads/event-card-20260329111232-574197e086a3.png', 'card_image', 'Dance the dancer card image', 1),
(289, 33, '/uploads/event-card-20260401105728-c39e00a994be.jpg', 'card_image', 'Eric Vloeimans & Hotspot card image', 1),
(290, 33, '/uploads/event-media-20260401105857-42d39dad24dd.jpg', 'detail_hero', 'Eric Vloeimans & Hotspot detail hero', 1),
(291, 33, '/uploads/normalized-45e96e251f21-eric-vloeimans-hotspot-card.png', 'gallery_1', 'Eric Vloeimans & Hotspot gallery 1', 1),
(292, 33, '/uploads/normalized-45e96e251f21-eric-vloeimans-hotspot-card.png', 'gallery_2', 'Eric Vloeimans & Hotspot gallery 2', 1),
(293, 33, '/uploads/normalized-45e96e251f21-eric-vloeimans-hotspot-card.png', 'gallery_3', 'Eric Vloeimans & Hotspot gallery 3', 1),
(295, 58, '/uploads/event-card-20260401114121-9d03f6b26193.jpg', 'card_image', 'Ijo card image', 1),
(296, 8, '/uploads/event-card-20260401114238-bfcbe659146d.png', 'card_image', 'Gare du South card image', 1),
(297, 8, '/uploads/normalized-21c7d4dd8814-gare-du-nord-hero.png', 'detail_hero', 'Gare du South detail hero', 1),
(298, 8, '/uploads/normalized-9313e47008bc-gare-gallery-1.png', 'gallery_1', 'Gare du South gallery 1', 1),
(299, 8, '/uploads/normalized-89ba39ab412d-gare-gallery-2.png', 'gallery_2', 'Gare du South gallery 2', 1),
(300, 8, '/uploads/normalized-808febb759fe-gare-gallery-3.png', 'gallery_3', 'Gare du South gallery 3', 1),
(304, 46, '/uploads/event-card-20260327223135-d1e97183fe31.jpg', 'card_image', 'A Stroll Through History card image', 1);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `lat` double DEFAULT NULL,
  `lng` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `address`, `city`, `lat`, `lng`) VALUES
(1, 'Caf?? de Roemer', 'Botermarkt 17, 2011 XL', 'Haarlem', 52.3812, 4.6362),
(2, 'Ratatouille', 'Spaarne 96, 2011 CL', 'Haarlem', 52.3818, 4.6395),
(3, 'Restaurant ML', 'Kleine Houtstraat 70, 2011 DR', 'Haarlem', 52.3795, 4.634),
(4, 'Restaurant Fris', 'Twijnderslaan 7, 2012 BG', 'Haarlem', 52.376, 4.629),
(5, 'New Vegas', 'Koningstraat 5, 2011 TB', 'Haarlem', 52.383, 4.637),
(6, 'Grand Cafe Brinkman', 'Grote Markt 13, 2011 RC', 'Haarlem', 52.3811, 4.6358),
(7, 'Urban Frenchy Bistro Toujours', 'Oude Groenmarkt 10-12, 2011 HL', 'Haarlem', 52.3815, 4.6365),
(8, 'Patronaat', 'Zijlsingel 2, 2013 DN', 'Haarlem', 52.3845, 4.628),
(9, 'Verhalenhuis Haarlem', 'van Egmondstraat 7, Haarlem-Noord', 'Haarlem', 52.392, 4.635),
(10, 'De Schuur', 'Lange Begijnestraat 9, 2011 HH', 'Haarlem', 52.3808, 4.6378),
(11, 'Kweekcaf', 'Kleverlaan 9, 2023 JC', 'Haarlem', 52.375, 4.615),
(12, 'Corrie ten Boom huis', 'Barteljorisstraat 19', 'Haarlem', 52.381, 4.6355),
(13, 'Theater Elswout', 'Elswoutslaan 24-a, 2051 AE', 'Overveen', 52.398, 4.587),
(14, 'Lichtfabriek', 'Minckelersweg 2, 2031 EM', 'Haarlem', 52.389, 4.645),
(15, 'Slachthuis', 'Rockplein 6, 2033 KK', 'Haarlem', 52.395, 4.652),
(16, 'Puncher comedy club', 'Grote Markt 10, 2011 RD', 'Haarlem', 52.3809, 4.6352),
(17, 'XO the Club', 'Grote Markt 8, 2011 RD', 'Haarlem', 52.381, 4.635),
(18, 'Jopenkerk', 'Gedempte Voldersgracht 2, 2011 WD', 'Haarlem', 52.383, 4.631),
(19, 'Caprera Openluchttheater', 'Hoge Duin en Daalseweg 2, 2061 AG', 'Bloemendaal', 52.397, 4.572),
(20, 'Church of St. Bavo', 'Grote Markt 22, 2011 HL', 'Haarlem', 52.3814, 4.6368),
(21, 'Grote Markt', 'Grote Markt 22, 2011 HL', 'Haarlem', 52.3813, 4.636),
(22, 'De Hallen', 'Grote Markt 16, 2011 RD', 'Haarlem', 52.3808, 4.6355),
(23, 'Proveniershof', 'Grote Houtstraat 142D, 2011 SW', 'Haarlem', 52.3778, 4.6332),
(24, 'Jopenkerk', 'Gedempte Voldersgracht 2, 2011 WD', 'Haarlem', 52.383, 4.631),
(25, 'Waalse Kerk Haarlem', 'Begijnhof 28, 2011 HE', 'Haarlem', 52.3805, 4.6385),
(26, 'Molen de Adriaan', 'Papentorenvest 1A, 2011 AV', 'Haarlem', 52.3836, 4.642),
(27, 'Amsterdamse Poort', 'Amsterdamse Poort, 2011 BZ', 'Haarlem', 52.377, 4.647),
(28, 'Haarlem\'s Oldest Courtyard', 'Wijde Appelaarsteeg 11G, 2011 HB', 'Haarlem', 52.382, 4.64),
(29, 'Titilope', 'Don Kiko 55', NULL, NULL, NULL),
(30, 'Abakpa', 'Nasco Estate Satelite town', 'Lagos', 52.234, 4.99);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('cart','pending','paid','cancelled') NOT NULL DEFAULT 'cart',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`) VALUES
(1, 1, 325.00, 'cancelled', '2026-03-22 22:17:40'),
(2, 1, 12.50, 'cancelled', '2026-03-26 11:12:49'),
(3, 6, 80.00, 'cart', '2026-03-23 12:28:15'),
(4, 1, 60.00, 'cancelled', '2026-03-28 06:24:04'),
(5, 1, 12.50, 'cancelled', '2026-03-31 14:30:37'),
(6, 1, 78.00, 'cancelled', '2026-04-01 11:48:15'),
(7, 1, 30.00, 'pending', '2026-04-07 18:47:55'),
(8, 1, 10.00, 'pending', '2026-04-07 18:52:39'),
(9, 1, 60.00, 'pending', '2026-04-07 19:00:08'),
(10, 1, 12.50, 'paid', '2026-04-07 19:02:12'),
(11, 1, 12.50, 'paid', '2026-04-07 19:53:42'),
(12, 1, 12.50, 'paid', '2026-04-07 19:57:54'),
(13, 1, 12.50, 'paid', '2026-04-07 21:02:47'),
(14, 1, 155.00, 'pending', '2026-04-08 01:15:16');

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
(7, 3, 113, NULL, 1, 3, 10.00, '2026-07-26', 6, 2, 1, 'jddjnds'),
(8, 2, 81, NULL, 1, 1, 12.50, NULL, NULL, 0, 0, NULL),
(9, 4, 185, NULL, 1, 1, 60.00, NULL, NULL, 0, 0, NULL),
(10, 5, 81, NULL, 1, 1, 12.50, NULL, NULL, 0, 0, NULL),
(11, 6, 250, NULL, 1, 1, 78.00, NULL, 104, 0, 0, NULL),
(12, 7, 78, NULL, 1, 3, 10.00, NULL, 53, 0, 0, NULL),
(13, 8, 78, NULL, 1, 1, 10.00, NULL, 53, 0, 0, NULL),
(14, 9, 102, NULL, 1, 1, 60.00, NULL, 68, 0, 0, NULL),
(15, 10, 80, NULL, 1, 1, 12.50, NULL, 49, 0, 0, NULL),
(16, 11, 74, NULL, 1, 1, 12.50, NULL, 51, 0, 0, NULL),
(17, 12, 80, NULL, 1, 1, 12.50, NULL, 49, 0, 0, NULL),
(18, 13, 81, NULL, 1, 1, 12.50, NULL, 45, 0, 0, NULL),
(23, 14, 192, NULL, 1, 2, 17.50, NULL, 78, 0, 0, NULL),
(24, 14, 191, NULL, 1, 2, 60.00, NULL, 78, 0, 0, NULL);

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
(3, 8, 1, 2, 'Caf de Roemer', 'caf-de-roemer', 1),
(4, 8, 2, 2, 'Ratatouille', 'ratatouille', 1),
(5, 8, 3, 2, 'Restaurant ML', 'restaurant-ml', 1),
(6, 8, 4, 2, 'Restaurant Fris', 'restaurant-fris', 1),
(7, 8, 5, 2, 'New Vegas', 'new-vegas', 1),
(8, 8, 6, 2, 'Grand Cafe Brinkman', 'grand-cafe-brinkman', 1),
(9, 8, 7, 2, 'Urban Frenchy Bistro Toujours', 'toujours', 1),
(10, 3, NULL, 1, 'Haarlem Jazz', 'jazz', 1),
(11, 7, 8, 1, 'Gare du South', 'gare-du-south', 1),
(100, 4, NULL, 4, 'STORIES IN HAARLEM', 'stories', 1),
(101, 10, 9, 4, 'Winnie de Poeh (4+)', 'winnie-de-poeh-4plus', 1),
(102, 10, 10, 4, 'Omdenken Podcast', 'omdenken-podcast', 1),
(103, 10, 11, 4, 'The story of Buurderij Haarlem', 'the-story-of-buurderij-haarlem', 1),
(104, 10, 12, 4, 'Corrie voor kinderen', 'corrie-voor-kinderen', 1),
(105, 10, 13, 4, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'winnaars-van-verhalenvertel-wedstrijd-verhalen-voor-haarlem', 1),
(106, 10, 14, 4, 'Het verhaal van de Oeserzwammerij', 'het-verhaal-van-de-oeserzwammerij', 1),
(107, 10, 15, 4, 'Flip Thinking Podcast', 'flip-thinking-podcast', 1),
(108, 10, 16, 4, 'Meneer Anansi', 'meneer-anansi', 1),
(109, 10, 17, 4, 'Mister Anansi', 'mister-anansi', 1),
(110, 10, 18, 4, 'Podcastlast Haarlem Special', 'podcastlast-haarlem-special', 1),
(111, 10, 19, 4, 'De geschiedenis van familie ten Boom', 'de-geschiedenis-van-familie-ten-boom', 1),
(112, 10, 20, 4, 'The history of the Ten Boom Family', 'the-history-of-the-ten-boom-family', 1),
(113, 10, 21, 4, 'Winners of story telling competition, stories for Haarlem', 'winners-of-story-telling-competition-stories-for-haarlem', 1),
(122, 7, 33, 1, 'Eric Vloeimans & Hotspot', 'eric-vloeimans-hotspot', 1),
(123, 7, 30, 1, 'Evolve', 'evolve', 1),
(124, 7, 31, 1, 'Gumbo Kings', 'gumbo-kings', 1),
(125, 7, 29, 1, 'Karsu', 'karsu', 1),
(126, 7, 34, 1, 'Myles Sanko', 'myles-sanko', 1),
(127, 7, 35, 1, 'The Nordanians', 'the-nordanians', 1),
(138, 5, NULL, 3, 'Dance', 'dance', 1),
(139, 12, NULL, 3, 'Nicky Romero', 'nicky-romero', 1),
(140, 12, NULL, 3, 'Afrojack', 'afrojack', 1),
(141, 12, NULL, 3, 'Armin van Buuren', 'armin-van-buuren', 1),
(142, 12, NULL, 3, 'Ti??????????????????sto', 'tiesto', 1),
(143, 12, NULL, 3, 'Hardwell', 'hardwell', 1),
(144, 12, NULL, 3, 'Martin Garrix', 'martin-garrix', 1),
(145, 6, NULL, 5, 'History', 'history', 5),
(146, 11, 47, 5, 'Church of St. Bavo', 'church-of-st-bavo', 5),
(147, 11, 48, 5, 'Molen de Adriaan', 'molen-de-adriaan', 5),
(149, 10, 50, 4, 'Kiko', 'kiko', 1),
(150, 11, 46, 5, 'A Stroll Through History', 'a-stroll-through-history', 5),
(151, 12, NULL, 3, 'Don Kiko', 'don-kiko', 0),
(153, 8, 52, 2, 'Don kikita', 'don-kikita', 1),
(154, 10, 53, 4, 'Story eater', 'story-eater', 1),
(157, 12, NULL, 3, 'ariyo', 'ariyo', 1),
(158, 7, 56, 1, 'erin', 'erin', 1),
(159, 12, NULL, 3, 'Akinkude', 'akinkude', 1),
(161, 7, 55, 1, 'jazz', 'jazz-event', 1),
(162, 7, 32, 1, 'Wicked Jazz Sounds', 'wicked-jazz-sounds', 1),
(163, 8, 51, 2, 'Don kiko', 'don-kiko-yummy', 1),
(164, 11, 59, 5, 'Grote Markt', 'grote-markt', 1),
(165, 11, 60, 5, 'De Hallen', 'de-hallen', 1),
(166, 11, 61, 5, 'Proveniershof', 'proveniershof', 1),
(167, 11, 62, 5, 'Jopenkerk', 'jopenkerk', 1),
(168, 11, 63, 5, 'Waalse Kerk Haarlem', 'waalse-kerk-haarlem', 1),
(169, 11, 64, 5, 'Amsterdamse Poort', 'amsterdamse-poort', 1),
(170, 11, 65, 5, 'Haarlem\'s Oldest Courtyard', 'hof-van-bakenes', 1);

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
(1, 1, 'hero_banner', NULL, '{\"eyebrow\":\"THE\",\"wordmark\":\"HAARLEM\",\"ribbonText\":\"FESTIVAL\",\"imageAlt\":\"Haarlem festival skyline\"}', '/uploads/normalized-1090bf2ad92c-hero-banner.jpg', 10, 1, NULL, NULL, NULL, NULL),
(2, 1, 'about_section', 'Experience THE\nFESTIVAL', '{\"body\":\"<p>Welcome to Haarlem, where heritage and creativity meet modern life. From historic streets and live music venues to bold menus and intimate stages, the city invites discovery at every turn.</p><p>Through five themes History, Jazz, Yummy, Dance, and Stories, the festival offers one shared way to explore Haarlem from morning into the night.</p>\",\"statsDaysLabel\":\"days\",\"statsEventsLabel\":\"event types\",\"statsVenuesLabel\":\"venues\",\"secondaryImage\":\"/uploads/normalized-cdac5fc06e46-about-secondary.jpg\"}', '/uploads/normalized-ca32af4bd8ef-about-primary.jpg', 20, 1, NULL, NULL, 'Experience', 'About'),
(3, 1, 'jazz_card', 'Let the JAZZ Lead the Night', 'Looking for something smoother? Haarlem\'s jazz bars offer warm lights, live instruments, and music that tells a story. Relax, enjoy the moment, and let the rhythm guide your night.', '/uploads/normalized-b548228278c1-jazz-card.jpg', 60, 1, 'Explore More', '/jazz', NULL, 'Explore'),
(4, 1, 'yummy_card', 'YUMMY Experience', '<p>Taste Haarlem like never before with YUMMY, where top local restaurants serve exclusive festival menus you won\'t find anywhere else.</p>', '/uploads/normalized-e83378a4cb47-yummy-card.jpg', 80, 1, 'Explore Restaurants', '/yummy', 'Where Haarlem comes to taste.', 'Yummy'),
(5, 1, 'dance_card', 'Late-Night Beats in Haarlem.', 'Haarlem\'s DJs, clubs, and late-night parties keep the energy high and the dance floors alive. From pulsing beats to crowded rooms, the city comes alive after dark. Step into the night, follow the rhythm, and let the music carry you through unforgettable hours.', '/uploads/normalized-8225f9a81869-dance-card.jpg', 70, 1, 'Explore More', '/dance', NULL, 'Explore'),
(6, 1, 'stories_card', 'Hear the City Speak', '<p>Let voices, performances, and podcasts bring Haarlem to life. From intimate storytelling spaces to lively café stages, stories for all ages fill the city during the festival. Expect emotion, imagination, and unforgettable moments around every corner.</p>', '/uploads/normalized-5172bfa888a0-stories-card.jpg', 50, 1, 'Discover Stories', '/stories', 'Winnie de Poeh', 'Explore'),
(7, 1, 'history_card', 'Step into Haarlem\'s Rich Past', '<p>Step into a city shaped by centuries of trade, art, and innovation. From medieval streets to Golden Age masterpieces, Haarlem\'s past is still alive today. Discover powerful stories hidden in buildings, alleys, and museums across the city.</p>', '/uploads/normalized-b93156e44c1e-Grote_Markt_History_Landing_Page.png', 40, 1, 'Explore History', '/history', 'St. Bavo Church', 'Explore'),
(8, 2, 'hero_banner', 'YUMMY!', 'Enjoy special festival menus, unique flavors, and local restaurants at their best. Discover, dine, and enjoy the city\'s culinary side.', '/uploads/normalized-f39e2731d48b-yummy_hero_salad.png', 0, 1, NULL, NULL, NULL, 'Haarlem Festival'),
(9, 2, 'about_section', 'The YUMMY Experience', 'YUMMY celebrates the joy of food, craftsmanship, and shared moments. Local restaurants create unique festival menus, giving visitors the chance to taste Haarlem in a fresh and memorable way.', '/uploads/normalized-745815e4932c-yummy_taste_of_craft.jpg', 0, 1, NULL, NULL, NULL, 'About'),
(10, 2, 'how_it_works', 'Step 1', 'See all participating YUMMY restaurants and their festival menus.', '/uploads/normalized-d420efba0b9c-icon_search.png', 0, 1, NULL, NULL, NULL, NULL),
(11, 2, 'how_it_works', 'Step 2', 'Select the date and session that fits your schedule.', '/uploads/normalized-ef4a4fefd850-icon_clock.png', 0, 1, NULL, NULL, NULL, NULL),
(12, 2, 'how_it_works', 'Step 3', 'Add guests, include any allergies, and confirm your booking.', '/uploads/normalized-12494ebdf984-icon_reserve.png', 0, 1, NULL, NULL, NULL, NULL),
(13, 2, 'restaurant_cards', 'Our Restaurants', 'Discover the participating restaurants and reserve your table.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(14, 3, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(15, 3, 'about_us', 'About us', 'Caf?? de Roemer is a charming restaurant in the heart of Haarlem, known for its cozy atmosphere and honest Dutch cuisine with a modern twist. The kitchen focuses on seasonal ingredients sourced locally.', '/uploads/event-media-20260328104633-edcb3bc0f99c.jpg', 0, 1, NULL, NULL, NULL, NULL),
(16, 3, 'sessions_timing', 'Sessions & Timing', '{\"body\":\"Caf?? de Roemer offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed dinner.\"}', NULL, 0, 1, NULL, NULL, NULL, NULL),
(17, 3, 'pricing', 'Available Food & Pricing', 'Experience the finest Dutch cuisine at Caf?? de Roemer during The Festival. A carefully crafted menu for both adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(18, 3, 'chef', 'Chef Bart', '{\"body\":\"With a passion for honest, Dutch ingredients, Chef Bart creates dishes that feel like home but taste like luxury. His kitchen focuses on seasonal simplicity.\"}', '/uploads/cms-20260328104633-ee64c3e6ec9e.png', 0, 1, NULL, NULL, NULL, NULL),
(19, 3, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(20, 4, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(21, 4, 'about_us', 'About us', 'Ratatouille Food & Wine is one of Haarlem\'s most celebrated fine dining restaurants, holding a prestigious Michelin star since 2014. Chef Jozua Jaring leads the kitchen with a focus on creative, seasonal cuisine.', '/uploads/normalized-1d2c285c8b2b-about_ratatouille.jpg', 0, 1, NULL, NULL, NULL, NULL),
(22, 4, 'sessions_timing', 'Sessions & Timing', 'Ratatouille offers three dining sessions on the festival day. Each session lasts 2 hours, allowing enough time for a full fine dining experience.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(23, 4, 'pricing', 'Available Food & Pricing', 'Discover the vibrant taste of plant-based cuisine at New Vegas during The Festival. The restaurant offers a fully vegan menu with creative dishes for both adults and children, combined with clear and affordable pricing for a relaxed dining experience.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(24, 4, 'chef', 'Jozua Jaring', 'Jozua Jaring is chef and owner of Ratatouille Food & Wine in Haarlem. He opened Ratatouille in 2013, earning a Michelin star in 2014 for his modern and accessible approach to fine dining.', '/uploads/normalized-ae49c61d55f1-ratatouille_chef.jpg', 0, 1, NULL, NULL, NULL, NULL),
(25, 4, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(26, 5, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(27, 5, 'about_us', 'About us', 'Restaurant ML is a contemporary fine dining destination in Haarlem, combining classic French techniques with modern Dutch boldness. Every course is designed to be a visual and tasteful surprise.', '/uploads/normalized-de3cbf423b38-ml_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(28, 5, 'sessions_timing', 'Sessions & Timing', 'Restaurant ML offers two dining sessions on the festival day. Each session lasts 2 hours, providing ample time for a multi-course journey.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(29, 5, 'pricing', 'Available Food & Pricing', 'Experience the pinnacle of Dutch and European fine dining at Restaurant ML during The Festival. A meticulously crafted tasting menu for adults and children alike.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(30, 5, 'chef', 'Mark Gratama', 'Mark Gratama combines classic French techniques with modern Dutch boldness. He ensures every course is a visual and tasteful surprise, constantly pushing the boundaries of fine dining.', '/uploads/normalized-de3cbf423b38-ml_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(31, 5, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(32, 6, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(33, 6, 'about_us', 'About us', 'Restaurant Fris lives up to its name ??? fresh, light, and full of character. Known for its philosophy of using light, sour, and fresh flavors to create balanced and exciting menus that celebrate local produce.', '/uploads/normalized-919d30a1b978-fris_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(34, 6, 'sessions_timing', 'Sessions & Timing', 'Restaurant Fris offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and enjoyable meal.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(35, 6, 'pricing', 'Available Food & Pricing', 'Discover the vibrant and fresh flavors of Restaurant Fris during The Festival. A seasonal menu built around local produce for both adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(36, 6, 'chef', 'Rick May', 'Rick May cooks with a philosophy of \"Fris\" (Fresh). He uses light, sour, and fresh flavors to create balanced and exciting menus that prioritize local produce above all else.', '/uploads/normalized-919d30a1b978-fris_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(37, 6, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(38, 7, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(39, 7, 'about_us', 'About us', 'New Vegas is a lively American-style restaurant located in the center of Haarlem, known for its bold flavors, generous portions, and casual atmosphere. The menu focuses on freshly grilled meats, handcrafted burgers, and classic comfort food with a modern touch.', '/uploads/normalized-0191cff773c9-vegas_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(40, 7, 'sessions_timing', 'Sessions & Timing', 'New Vegas offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed dinner.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(41, 7, 'pricing', 'Available Food & Pricing', 'Discover the vibrant taste of plant-based cuisine at New Vegas during The Festival. A fully vegan menu with creative dishes for both adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(42, 7, 'chef', 'Chef V. Green', 'A pioneer in plant-based innovation, Chef V transforms humble local vegetables into culinary masterpieces. The kitchen believes in sustainable dining without compromising on rich, deep flavors.', '/uploads/normalized-0191cff773c9-vegas_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(43, 7, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(44, 8, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(45, 8, 'about_us', 'About us', 'Grand Cafe Brinkman is a Haarlem institution, situated right on the famous Grote Markt. Known for its grand caf?? atmosphere, Brinkman serves classic Dutch and European dishes with a modern twist.', '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(46, 8, 'sessions_timing', 'Sessions & Timing', 'Grand Cafe Brinkman offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and sociable meal.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(47, 8, 'pricing', 'Available Food & Pricing', 'Experience the vibrant atmosphere of Grand Cafe Brinkman during The Festival. A diverse menu of classic grand caf?? dishes with a modern twist, suitable for every palate.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(48, 8, 'chef', 'The Brinkman Team', 'Led by a team of culinary experts, the kitchen at Grand Cafe Brinkman is the heart of Haarlem\'s market square, serving classic grand caf?? dishes with a modern twist suitable for every palate.', '/uploads/normalized-4026380f9fe5-brinkman_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(49, 8, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(50, 9, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(51, 9, 'about_us', 'About us', 'Urban Frenchy Bistro Toujours brings the spirit of Paris to the streets of Haarlem. Celebrated for its authentic French bistro vibe, featuring seafood platters, steak tartare, and a warm Parisian atmosphere.', '/uploads/normalized-87c19354e72e-toujours_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(52, 9, 'sessions_timing', 'Sessions & Timing', 'Urban Frenchy Bistro Toujours offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and authentic French dinner.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(53, 9, 'pricing', 'Available Food & Pricing', 'Experience the authentic flavors of a Parisian bistro at Toujours during The Festival. A classic French menu featuring seafood and signature dishes for adults and children.', NULL, 0, 1, NULL, NULL, NULL, NULL),
(54, 9, 'chef', 'Chef Pierre', 'Chef Pierre brings the streets of Paris to Haarlem at Urban Frenchy Bistro Toujours. He focuses on seafood platters, steak tartare, and the perfect urban bistro vibe, ensuring every guest feels the warmth of genuine French hospitality.', '/uploads/normalized-87c19354e72e-toujours_card.jpg', 0, 1, NULL, NULL, NULL, NULL),
(55, 9, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(56, 10, 'hero_banner', 'HAARLEM JAZZ', 'CELEBRATING JAZZ SINCE 1949', '/uploads/normalized-f74f46d8a73a-header_image.png', 1, 1, 'SEE THE FESTIVAL\'S JAZZ EVENTS', '#events', 'WELCOME TO', NULL),
(57, 10, 'about_section', 'The Jazz Experience', 'Haarlem Jazz is turning the city into a sun-soaked soundscape, and this year\'s program is stacked with incredible artists. From the soulful elegance of Karsu and the velvet voice of Myles Sanko to the explosive energy of Gumbo Kings, Wicked Jazz Sounds, and The Nordanians - every stage becomes its own little world of rhythm and surprise. Whether you\'re a lifelong jazz fan or just chasing that festival buzz, there\'s a performance waiting to pull you in. Join us on July 23-26 for four days filled with unforgettable music and pure summer atmosphere.\r\n\r\nAcross the whole weekend, Haarlem transforms into a vibrant festival maze - open-air stages, hidden corners perfect for a breather, and sets that make your feet move before you even realize it. Bring your crew, wander through the city streets, and let the music guide you. This is the kind of summer moment that sticks with you.', '/uploads/normalized-bb0bb5c8e7be-jazz_about.png', 2, 1, NULL, NULL, 'A Taste of True Jazz', 'Where love meets adventure'),
(58, 10, 'artist_overview', 'All Events', 'Explore the full Jazz programme by day.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(59, 10, 'festival_passes', '/ All-Access pass', 'Some nights feel like they\'re made of rhythm and glow. With one festival pass, you can drift from stage to stage, from trumpets to tight grooves, discovering new moods, new voices, and new late-night stories in every corner of Haarlem. Tonight, the city is your jazz club. Explore it in your own tempo.', NULL, 4, 1, NULL, NULL, NULL, NULL),
(60, 11, 'event_hero', NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL),
(61, 11, 'event_meta', NULL, NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(62, 11, 'event_description', 'About this performance', 'Formed in 2001 as the Dutch-Belgian duo Doc (Ferdi Lancee) and Inca (Barend Fransen), Gare du Nord broke through with (In Search Of) Excellounge - a debut whose warm, lounge-jazz signature helped set the tone for everything that followed. After the original duo split in 2013, the project continued to tour and perform with a new live line-up, keeping that unmistakable ???after-hours club??? atmosphere at the center.\r\n\r\nMusically, Gare du Nord lives in the sweet spot between downtempo lounge, funky jazz, and soulful songwriting - where the rhythm section stays smooth and steady, keys add a velvet glow, and sax lines drift through the mix like perfume in the air. The arrangements feel polished but never sterile: grooves breathe, melodies linger, and the whole sound is built for mood - whether it???s a candlelit room, a night drive, or a packed venue moving in slow motion.\r\n\r\nTheir catalogue moves through stylish, theme-driven eras - from the early lounge identity of Excellounge and Kind of Cool to the more song-forward ???love trilogy??? period around Sex ???n??? Jazz and Love for Lunch. And beyond albums, their music has popped up in mainstream culture too (including placements in Six Feet Under).\r\nLive, Gare du Nord leans into the club band feel: elegant grooves, big dynamic swells, and a strong vocalist presence - the kind of set that???s equally perfect for leaning back and soaking it in, or locking into the rhythm and letting it carry you.\r\n\r\nLine-up: Vocals / Guitar - Aron Raams | Lead Vocals - Leona Philippo | Keys - Ferry Lagendijk | Bass - Sven Happel | Drums - Marc Schenk | Sax / EWI - Miguel Boelens', NULL, 3, 1, NULL, NULL, NULL, NULL),
(63, 11, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(64, 11, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(97, 100, 'hero_banner', 'STORIES IN HAARLEM', '{\"eyebrow\":\"TELLING\",\"subline\":\"IN HAARLEM\",\"subtitle\":\"Discover family stories, impact stories, and live podcast recordings across Haarlem during the festival weekend.\"}', '/uploads/841f34f77fe575fe595b94e000537aee.jpg', 0, 1, NULL, NULL, NULL, NULL),
(102, 100, 'story_info', NULL, '{\"expectTitle\":\"WHAT TO EXPECT\",\"expectBody\":\"<p>At Stories in Haarlem, every performance opens a door into a new world. Across cozy venues, theatres, cafes, and cultural spaces, storytellers share tales shaped by history, humor, imagination, and personal experience.</p><p>You might hear a children\'s story in the afternoon, join a live podcast recording at night, or listen to local voices sharing stories with impact. The festival invites everyone to slow down, gather, and experience Haarlem through words.</p>\",\"budgetTitle\":\"BUDGET FRIENDLY\",\"budgetBody\":\"<p>Low on budget? Don\'t worry, a couple of storytelling sessions don\'t have a fee. You reserve a seat to guarantee entry, and after the performance you donate what you can based on how much you enjoyed it.</p><p>This keeps the festival accessible, while still supporting the storytellers and venues.</p>\",\"buttonLabel\":\"View all story schedules\",\"buttonHref\":\"/stories/schedule\",\"galleryImage1Alt\":\"Story crowd collage image\",\"galleryImage2Alt\":\"Story performance collage image\",\"galleryImage3Alt\":\"Story archive collage image\",\"galleryImage4Alt\":\"Story community collage image\",\"galleryImage1\":\"/uploads/cms-20260321104125-02b98f9b8bf2.jpg\",\"galleryImage2\":\"/uploads/cms-20260321104125-d2189de36e35.jpg\",\"galleryImage3\":\"/uploads/cms-20260321104125-9bdede514797.jpg\",\"galleryImage4\":\"/uploads/cms-20260321104125-76d1dce0350b.jpg\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(103, 101, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"Winnie the Pooh brings a beloved classic to Haarlem. A. A. Milne\'s gentle bear from the Hundred Acre Wood arrives with warmth, comfort, and playful wonder for younger audiences and their families.\",\"paragraphTwo\":\"In this family performance, Pooh, Piglet, Eeyore, and Tigger guide the audience through small adventures full of humor, warmth, and honey-sweet surprises.\",\"paragraphThree\":\"Children enjoy the playful storytelling while adults notice the quiet themes of friendship, patience, and courage in everyday worries.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Winnie de Poeh (4+)\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=9\"}', '/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg', 1, 1, NULL, NULL, NULL, NULL),
(104, 102, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A live Omdenken podcast recording with audience participation at De Schuur.\",\"paragraphTwo\":\"Expect an evening built around sharp observations, live conversation, and audience energy.\",\"paragraphThree\":\"Reserve ahead if you want to be part of the room during the recording.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Omdenken Podcast\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=10\"}', '/uploads/event-hero-20260321162624-f76c524fca18.jpg', 1, 1, NULL, NULL, NULL, NULL),
(105, 103, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"An English-language impact story connected to Buurderij Haarlem and the local community.\",\"paragraphTwo\":\"This session explores place, people, and everyday initiatives that shape shared city life.\",\"paragraphThree\":\"The event uses a pay-as-you-like model while still requiring reservation.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"The story of Buurderij Haarlem\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=11\"}', '/uploads/event-hero-20260321162951-4de41bf66f1a.jpg', 1, 1, NULL, NULL, NULL, NULL),
(106, 104, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A family story session inspired by the world around Corrie ten Boom.\",\"paragraphTwo\":\"This Friday afternoon program welcomes younger listeners inside a meaningful historic setting.\",\"paragraphThree\":\"The session uses a pay-as-you-like model while staying family-friendly and accessible.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Corrie voor kinderen\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=12\"}', '/uploads/event-hero-20260320191142-692134344c3c.jpg', 1, 1, NULL, NULL, NULL, NULL),
(107, 105, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A best-of Story session featuring winners from the Haarlem storytelling competition.\",\"paragraphTwo\":\"The competition is organized in June and the winning storytellers return in July for this showcase.\",\"paragraphThree\":\"Reserve ahead if you want to experience the strongest festival voices in one evening.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=13\"}', '/uploads/event-hero-20260321162434-b783ff511222.jpg', 1, 1, NULL, NULL, NULL, NULL),
(108, 106, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A Dutch impact story about the Oeserzwammerij and the people behind it.\",\"paragraphTwo\":\"This session connects storytelling with local initiative, people, and community relevance.\",\"paragraphThree\":\"The event uses a pay-as-you-like model while keeping reservation available.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Het verhaal van de Oeserzwammerij\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=14\"}', '/uploads/event-hero-20260321160034-ddf91c23c864.webp', 1, 1, NULL, NULL, NULL, NULL),
(109, 107, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A live English podcast session built around Flip Thinking and audience energy.\",\"paragraphTwo\":\"This session is for listeners who enjoy reflective conversation with a live-performance edge.\",\"paragraphThree\":\"Reserve early if you want to be part of the room during the recording.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Flip Thinking Podcast\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=15\"}', '/uploads/event-hero-20260321155633-d33d59713c64.jpg', 1, 1, NULL, NULL, NULL, NULL),
(110, 108, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A Dutch Anansi storytelling performance for all ages in Theater Elswout.\",\"paragraphTwo\":\"This weekend family program combines humor, rhythm, and classic trickster energy.\",\"paragraphThree\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Meneer Anansi\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=16\"}', '/uploads/event-hero-20260321160243-9d37d7db2989.jpg', 1, 1, NULL, NULL, NULL, NULL),
(111, 109, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"An English Anansi storytelling performance for all ages in Theater Elswout.\",\"paragraphTwo\":\"This weekend family program combines humor, rhythm, and classic trickster energy for English-speaking audiences.\",\"paragraphThree\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Mister Anansi\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=17\"}', '/uploads/event-hero-20260321160346-d4e94f3631a3.jpg', 1, 1, NULL, NULL, NULL, NULL),
(112, 110, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A Haarlem special podcast recording created for a live audience.\",\"paragraphTwo\":\"This session brings local atmosphere and live podcast energy into the Story festival weekend.\",\"paragraphThree\":\"Reserve early if you want to be present during the recording.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Podcastlast Haarlem Special\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=18\"}', '/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg', 1, 1, NULL, NULL, NULL, NULL),
(113, 111, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"A Dutch storytelling session about the history of the Ten Boom family.\",\"paragraphTwo\":\"The program connects historical narrative, place, and reflection in an intimate setting.\",\"paragraphThree\":\"This event uses a pay-as-you-like model while keeping reservation available.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"De geschiedenis van familie ten Boom\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=19\"}', '/uploads/event-hero-20260320192059-9ac64d2d016f.jpg', 1, 1, NULL, NULL, NULL, NULL),
(114, 112, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"An English storytelling session about the history of the Ten Boom family.\",\"paragraphTwo\":\"The program connects historical narrative, place, and reflection in an intimate setting.\",\"paragraphThree\":\"This event uses a pay-as-you-like model while keeping reservation available.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"The history of the Ten Boom Family\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=20\"}', '/uploads/event-hero-20260321163307-0e235cd7e320.jpg', 1, 1, NULL, NULL, NULL, NULL),
(115, 113, 'hero', NULL, '{\"backLabel\":\"Back\",\"paragraphOne\":\"An English best-of session with competition winners and stories for Haarlem.\",\"paragraphTwo\":\"The competition is organized in June and the winning storytellers return in July for this showcase.\",\"paragraphThree\":\"Reserve ahead if you want to experience the strongest festival voices in one evening.\",\"imageCaption\":null,\"reserveLabel\":\"Reserve your seat\",\"imageAlt\":\"Winners of story telling competition, stories for Haarlem\",\"backHref\":\"/stories\",\"reserveHref\":\"/cart?event=21\"}', '/uploads/event-hero-20260321163132-267dbfa432aa.jpg', 1, 1, NULL, NULL, NULL, NULL),
(133, 122, 'event_hero', NULL, NULL, NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(134, 123, 'event_hero', NULL, 'Evolve delivers a modern jazz set full of groove, texture, and late-night festival energy.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(135, 124, 'event_hero', NULL, 'Gumbo Kings blend brass, funk, rhythm and infectious New Orleans spirit into a vibrant live performance.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(136, 125, 'event_hero', NULL, 'Karsu brings soulful vocals, elegant piano, and a cinematic jazz-pop atmosphere to Haarlem Jazz.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(137, 126, 'event_hero', NULL, 'Myles Sanko brings smooth soul-jazz songwriting, emotional vocals and refined live presence to the festival.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(138, 127, 'event_hero', NULL, 'The Nordanians deliver a tight, energetic set with jazz attitude, stage chemistry and strong festival momentum.', NULL, 1, 1, '??? Back to main', '/jazz', NULL, NULL),
(140, 122, 'event_meta', NULL, NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(141, 123, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(142, 124, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(143, 125, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(144, 126, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(145, 127, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(147, 122, 'event_description', 'About this performance', 'A refined jazz performance centered around expressive trumpet work and elegant ensemble dynamics.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(148, 123, 'event_description', 'About this performance', 'A sleek performance with modern jazz colors, rhythmic tension, and a fresh live sound.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(149, 124, 'event_description', 'About this performance', 'A joyful brass-heavy set full of groove, rhythm and celebration.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(150, 125, 'event_description', 'About this performance', 'A warm and expressive set with piano-led arrangements, rich vocals, and contemporary jazz influences.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(151, 126, 'event_description', 'About this performance', 'A soulful and intimate set with warm vocals, groove-led arrangements and strong melodic hooks.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(152, 127, 'event_description', 'About this performance', 'A lively set with confident ensemble playing, rhythmic drive and a strong festival-stage feel.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(154, 122, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(155, 123, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(156, 124, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(157, 125, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(158, 126, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(159, 127, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(161, 122, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(162, 123, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(163, 124, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(164, 125, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(165, 126, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(166, 127, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(198, 101, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Winnie de Poeh (4+) scene one\",\"galleryImage2Alt\":\"Winnie de Poeh (4+) scene two\",\"galleryImage3Alt\":\"Winnie de Poeh (4+) cast photo\",\"galleryImage1\":\"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\",\"galleryImage2\":\"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\",\"galleryImage3\":\"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(199, 102, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Omdenken Podcast scene one\",\"galleryImage2Alt\":\"Omdenken Podcast scene two\",\"galleryImage3Alt\":\"Omdenken Podcast cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260321162624-f76c524fca18.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260321162624-f76c524fca18.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260321162624-f76c524fca18.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(200, 103, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"The story of Buurderij Haarlem scene one\",\"galleryImage2Alt\":\"The story of Buurderij Haarlem scene two\",\"galleryImage3Alt\":\"The story of Buurderij Haarlem cast photo\",\"galleryImage1\":\"/uploads/normalized-256d21bde19d-buurderij-main.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260321162951-4de41bf66f1a.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260321162951-4de41bf66f1a.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(201, 104, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Corrie voor kinderen scene one\",\"galleryImage2Alt\":\"Corrie voor kinderen scene two\",\"galleryImage3Alt\":\"Corrie voor kinderen cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260320191142-692134344c3c.jpg\",\"galleryImage2\":\"/uploads/cms-20260321152429-23495ace04b4.jpg\",\"galleryImage3\":\"/uploads/cms-20260321152429-bcf12e79885e.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(202, 105, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem scene one\",\"galleryImage2Alt\":\"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem scene two\",\"galleryImage3Alt\":\"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260321162434-b783ff511222.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260321162434-b783ff511222.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260321162434-b783ff511222.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(203, 106, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Het verhaal van de Oeserzwammerij scene one\",\"galleryImage2Alt\":\"Het verhaal van de Oeserzwammerij scene two\",\"galleryImage3Alt\":\"Het verhaal van de Oeserzwammerij cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260321160034-ddf91c23c864.webp\",\"galleryImage2\":\"/uploads/event-hero-20260321160034-ddf91c23c864.webp\",\"galleryImage3\":\"/uploads/event-hero-20260321160034-ddf91c23c864.webp\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(204, 107, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Flip Thinking Podcast scene one\",\"galleryImage2Alt\":\"Flip Thinking Podcast scene two\",\"galleryImage3Alt\":\"Flip Thinking Podcast cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260321155633-d33d59713c64.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260321155633-d33d59713c64.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260321155633-d33d59713c64.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(205, 108, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Meneer Anansi scene one\",\"galleryImage2Alt\":\"Meneer Anansi scene two\",\"galleryImage3Alt\":\"Meneer Anansi cast photo\",\"galleryImage1\":\"/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png\",\"galleryImage2\":\"/uploads/normalized-bc435050ecc6-mr-anansi-tailer.jpeg\",\"galleryImage3\":\"/uploads/event-hero-20260321160243-9d37d7db2989.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(206, 109, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Mister Anansi scene one\",\"galleryImage2Alt\":\"Mister Anansi scene two\",\"galleryImage3Alt\":\"Mister Anansi cast photo\",\"galleryImage1\":\"/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png\",\"galleryImage2\":\"/uploads/normalized-bc435050ecc6-mr-anansi-tailer.jpeg\",\"galleryImage3\":\"/uploads/event-hero-20260321160346-d4e94f3631a3.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(207, 110, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Podcastlast Haarlem Special scene one\",\"galleryImage2Alt\":\"Podcastlast Haarlem Special scene two\",\"galleryImage3Alt\":\"Podcastlast Haarlem Special cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(208, 111, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"De geschiedenis van familie ten Boom scene one\",\"galleryImage2Alt\":\"De geschiedenis van familie ten Boom scene two\",\"galleryImage3Alt\":\"De geschiedenis van familie ten Boom cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260320192059-9ac64d2d016f.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260320192059-9ac64d2d016f.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260320192059-9ac64d2d016f.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(209, 112, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"The history of the Ten Boom Family scene one\",\"galleryImage2Alt\":\"The history of the Ten Boom Family scene two\",\"galleryImage3Alt\":\"The history of the Ten Boom Family cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260321163307-0e235cd7e320.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260321163307-0e235cd7e320.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260321163307-0e235cd7e320.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(210, 113, 'gallery', 'Gallery', '{\"galleryImage1Alt\":\"Winners of story telling competition, stories for Haarlem scene one\",\"galleryImage2Alt\":\"Winners of story telling competition, stories for Haarlem scene two\",\"galleryImage3Alt\":\"Winners of story telling competition, stories for Haarlem cast photo\",\"galleryImage1\":\"/uploads/event-hero-20260321163132-267dbfa432aa.jpg\",\"galleryImage2\":\"/uploads/event-hero-20260321163132-267dbfa432aa.jpg\",\"galleryImage3\":\"/uploads/event-hero-20260321163132-267dbfa432aa.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(217, 100, 'about_section', 'Haarlem, <span>TOLD</span> live.', '{\"body\":\"Stories in Haarlem lets you explore the city by listening. During the festival weekend, spoken tales, children\'s stories, live podcasts, and local impact sessions unfold across intimate rooms and cultural stages all around Haarlem. Events run in Dutch and English with options for different ages. Some sessions are pay-as-you-like: reserve a seat, then contribute what you can to keep storytelling accessible for everyone.\",\"imageCardLabel\":\"Stories in Haarlem\",\"imageAlt\":\"Story audience in Haarlem\"}', '/uploads/cms-20260321100259-363106c9b403.jpg', 1, 1, 'View story highlights', '/stories#story-highlights', 'The city as a stage', 'About'),
(218, 101, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nTicket price: EUR 6.00 per person.\\nPeople with the HaarlemPas get 25% discount on Stories in Haarlem events.\\nBest for age 4+ young children can easily follow the show and enjoy the calm atmosphere.\\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord.\\nArrival: 10 to 15 minutes early to settle in and choose a good seat.\",\"leftInfoNote\":\"Reservation is recommended. Choose a time slot in the schedule below.\",\"rightInfoTitle\":\"Career highlights\",\"rightInfoBody\":\"Debuted in Milne\'s Winnie-the-Pooh (1926) and quickly became a beloved classic of children\'s literature.\\nReached a truly global audience and was translated into many languages.\\nA gentle family favorite that works well for mixed-age festival audiences.\\nFrequently used in school and early-learning settings to support imagination and listening.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(219, 102, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nTicket price: EUR 12.50 per person.\\nPeople with the HaarlemPas get 25% discount on paid Story events.\\nBest for age 16+.\\nLocation: De Schuur, Lange Begijnestraat 9, 2011 HH Haarlem.\",\"leftInfoNote\":\"Reservation is recommended for this live recording.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A podcast recording with audience that fits listeners who enjoy live conversation, reflection, and sharp thinking.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(220, 103, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: English (ENG)\\nPricing model: Pay as you like.\\nBest for age 16+.\\nLocation: Kweekcafe, Kleverlaan 9, 2023 JC Haarlem.\",\"leftInfoNote\":\"A reservation is still recommended to guarantee entry.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A community-centered Story event that connects local place, food, people, and impact.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(221, 104, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nPricing model: Pay as you like.\\nBest for age 10+.\\nLocation: Corrie ten Boom huis, Barteljorisstraat 19, Haarlem.\",\"leftInfoNote\":\"Reservation is recommended to guarantee entry.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A family-focused Story event with room for listening, reflection, and gentle storytelling.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(222, 105, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nTicket price: EUR 12.50.\\nBest for age 12+.\\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord.\",\"leftInfoNote\":\"Competition showcase seats are best reserved in advance.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A concentrated evening of competition winners and standout storytelling for Haarlem.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(223, 106, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nPricing model: Pay as you like.\\nBest for age 16+.\\nLocation: Kweekcafe, Kleverlaan 9, 2023 JC Haarlem.\",\"leftInfoNote\":\"Reservation is recommended to guarantee entry.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A Story session built around impact, initiative, and local meaning.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(224, 107, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: English (ENG)\\nTicket price: EUR 12.50.\\nBest for age 16+.\\nLocation: De Schuur, Lange Begijnestraat 9, 2011 HH Haarlem.\",\"leftInfoNote\":\"Reservation is recommended for this live recording.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A live audience podcast session that turns ideas into a shared evening experience.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(225, 108, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nTicket price: EUR 10.00.\\nBest for age 2-102.\\nLocation: Theater Elswout, Elswoutslaan 24-a, 2051 AE Overveen.\",\"leftInfoNote\":\"This family session works well for children, parents, and grandparents.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A warm Story performance with recognizable character energy and all-ages appeal.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(226, 109, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: English (ENG)\\nTicket price: EUR 10.00.\\nBest for age 2-102.\\nLocation: Theater Elswout, Elswoutslaan 24-a, 2051 AE Overveen.\",\"leftInfoNote\":\"This family session works well for children, parents, and grandparents.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A lively all-ages Story performance designed for English-speaking visitors and families.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(227, 110, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nTicket price: EUR 12.50.\\nBest for age 12+.\\nLocation: De Schuur, Lange Begijnestraat 9, 2011 HH Haarlem.\",\"leftInfoNote\":\"Reservation is recommended for this live recording.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A live audience Story event shaped as a Haarlem-focused podcast special.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(228, 111, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: Dutch (NL)\\nPricing model: Pay as you like.\\nBest for age 12+.\\nLocation: Corrie ten Boom huis, Barteljorisstraat 19, Haarlem.\",\"leftInfoNote\":\"Reservation is recommended to guarantee entry.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A historical Story session with a strong sense of place and memory.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(229, 112, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: English (ENG)\\nPricing model: Pay as you like.\\nBest for age 12+.\\nLocation: Corrie ten Boom huis, Barteljorisstraat 19, Haarlem.\",\"leftInfoNote\":\"Reservation is recommended to guarantee entry.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A historical Story session for English-speaking visitors with a strong sense of place.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(230, 113, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"Tickets & more information\",\"leftInfoBody\":\"Language: English (ENG)\\nTicket price: EUR 12.50.\\nBest for age 12+.\\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord.\",\"leftInfoNote\":\"Competition showcase seats are best reserved in advance.\",\"rightInfoTitle\":\"About this session\",\"rightInfoBody\":\"A concentrated evening of competition winners and standout storytelling for Haarlem in English.\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(233, 101, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Pooh and the Honey Tree\",\"highlight1Body\":\"Pooh\'s honey craving becomes a sticky beehive adventure, but his clever plan gets him trapped until friends help him out.\",\"highlight1Image\":\"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\",\"highlight2Title\":\"Winnie The Ice Man\",\"highlight2Body\":\"A playful wintery stage moment where Pooh explores surprise, weather, and wonder with the audience.\",\"highlight2Image\":\"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\",\"highlight3Title\":\"Eeyore\'s Lost Tail\",\"highlight3Body\":\"When Eeyore\'s tail disappears, the Hundred Acre Wood teams up to find it and lift his day.\",\"highlight3Image\":\"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(234, 102, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Live audience energy\",\"highlight1Body\":\"The audience becomes part of the evening atmosphere and the rhythm of the recording.\",\"highlight1Image\":\"/uploads/event-hero-20260321162624-f76c524fca18.jpg\",\"highlight2Title\":\"Omdenken live\",\"highlight2Body\":\"The format turns reflection and humor into a shared live experience.\",\"highlight2Image\":\"/uploads/event-hero-20260321162624-f76c524fca18.jpg\",\"highlight3Title\":\"Festival recording\",\"highlight3Body\":\"This session brings the podcast format directly into the Story festival program.\",\"highlight3Image\":\"/uploads/event-hero-20260321162624-f76c524fca18.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(235, 103, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Local voices\",\"highlight1Body\":\"The story is rooted in people and initiatives close to Haarlem life.\",\"highlight1Image\":\"/uploads/normalized-256d21bde19d-buurderij-main.jpg\",\"highlight2Title\":\"Community rhythm\",\"highlight2Body\":\"The session connects storytelling with social and neighborhood impact.\",\"highlight2Image\":\"/uploads/event-hero-20260321162951-4de41bf66f1a.jpg\",\"highlight3Title\":\"Shared reflection\",\"highlight3Body\":\"It invites the audience to think about what local community really means.\",\"highlight3Image\":\"/uploads/event-hero-20260321162951-4de41bf66f1a.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(236, 104, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Historic setting\",\"highlight1Body\":\"The location adds context and atmosphere to the storytelling experience.\",\"highlight1Image\":\"/uploads/event-hero-20260320191142-692134344c3c.jpg\",\"highlight2Title\":\"Family focus\",\"highlight2Body\":\"The pace and tone are suitable for younger listeners and parents.\",\"highlight2Image\":\"/uploads/event-hero-20260320191142-692134344c3c.jpg\",\"highlight3Title\":\"Accessible format\",\"highlight3Body\":\"The pay-as-you-like model keeps the event open to a wide audience.\",\"highlight3Image\":\"/uploads/event-hero-20260320191142-692134344c3c.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(237, 105, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Winner showcase\",\"highlight1Body\":\"The strongest competition entries are brought together in one curated program.\",\"highlight1Image\":\"/uploads/event-hero-20260321162434-b783ff511222.jpg\",\"highlight2Title\":\"Festival best of\",\"highlight2Body\":\"This is one of the clearest ways to sample multiple storytelling voices in one visit.\",\"highlight2Image\":\"/uploads/event-hero-20260321162434-b783ff511222.jpg\",\"highlight3Title\":\"City stories\",\"highlight3Body\":\"The session keeps Haarlem itself at the center of the program.\",\"highlight3Image\":\"/uploads/event-hero-20260321162434-b783ff511222.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(238, 106, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Impact focus\",\"highlight1Body\":\"The session looks at action, people, and outcomes rather than spectacle.\",\"highlight1Image\":\"/uploads/event-hero-20260321160034-ddf91c23c864.webp\",\"highlight2Title\":\"Dutch-language evening\",\"highlight2Body\":\"The storytelling is rooted in a local Dutch-speaking audience.\",\"highlight2Image\":\"/uploads/event-hero-20260321160034-ddf91c23c864.webp\",\"highlight3Title\":\"Community setting\",\"highlight3Body\":\"The venue supports a closer and more reflective atmosphere.\",\"highlight3Image\":\"/uploads/event-hero-20260321160034-ddf91c23c864.webp\"}', NULL, 3, 1, NULL, NULL, NULL, NULL);
INSERT INTO `page_sections` (`id`, `page_id`, `section_type`, `title`, `content`, `image_url`, `sort_order`, `is_visible`, `button_text`, `button_url`, `subtitle`, `label_text`) VALUES
(239, 107, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Live recording\",\"highlight1Body\":\"The audience experiences the podcast format as it happens.\",\"highlight1Image\":\"/uploads/event-hero-20260321155633-d33d59713c64.jpg\",\"highlight2Title\":\"English session\",\"highlight2Body\":\"This event helps keep the Story program welcoming for international visitors too.\",\"highlight2Image\":\"/uploads/event-hero-20260321155633-d33d59713c64.jpg\",\"highlight3Title\":\"Thinking in public\",\"highlight3Body\":\"The live setting gives the conversation more momentum and immediacy.\",\"highlight3Image\":\"/uploads/event-hero-20260321155633-d33d59713c64.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(240, 108, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Anansi energy\",\"highlight1Body\":\"The trickster character keeps the storytelling playful, clever, and lively.\",\"highlight1Image\":\"/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png\",\"highlight2Title\":\"Family rhythm\",\"highlight2Body\":\"The pace works well for mixed-age audiences across the weekend.\",\"highlight2Image\":\"/uploads/normalized-bc435050ecc6-mr-anansi-tailer.jpeg\",\"highlight3Title\":\"Accessible format\",\"highlight3Body\":\"A short, clear session that fits well into a family festival day.\",\"highlight3Image\":\"/uploads/event-hero-20260321160243-9d37d7db2989.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(241, 109, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Anansi energy\",\"highlight1Body\":\"The trickster character keeps the storytelling playful, clever, and lively.\",\"highlight1Image\":\"/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png\",\"highlight2Title\":\"English session\",\"highlight2Body\":\"The event adds a clear English family option to the Story program.\",\"highlight2Image\":\"/uploads/normalized-bc435050ecc6-mr-anansi-tailer.jpeg\",\"highlight3Title\":\"Weekend family show\",\"highlight3Body\":\"Its running time and tone make it easy to pair with other family events.\",\"highlight3Image\":\"/uploads/event-hero-20260321160346-d4e94f3631a3.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(242, 110, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Local edition\",\"highlight1Body\":\"The session is tuned specifically to Haarlem and its audience.\",\"highlight1Image\":\"/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg\",\"highlight2Title\":\"Live room atmosphere\",\"highlight2Body\":\"The audience is part of the pace and feel of the evening.\",\"highlight2Image\":\"/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg\",\"highlight3Title\":\"Festival crossover\",\"highlight3Body\":\"It brings a podcast format into a festival storytelling setting.\",\"highlight3Image\":\"/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(243, 111, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Historic focus\",\"highlight1Body\":\"The session centers history, place, and people rather than spectacle.\",\"highlight1Image\":\"/uploads/event-hero-20260320192059-9ac64d2d016f.jpg\",\"highlight2Title\":\"Meaningful venue\",\"highlight2Body\":\"The setting deepens the connection between story and subject.\",\"highlight2Image\":\"/uploads/event-hero-20260320192059-9ac64d2d016f.jpg\",\"highlight3Title\":\"Reflective pacing\",\"highlight3Body\":\"This is a quieter session that rewards listening and attention.\",\"highlight3Image\":\"/uploads/event-hero-20260320192059-9ac64d2d016f.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(244, 112, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Historic focus\",\"highlight1Body\":\"The session centers history, place, and people rather than spectacle.\",\"highlight1Image\":\"/uploads/event-hero-20260321163307-0e235cd7e320.jpg\",\"highlight2Title\":\"English access\",\"highlight2Body\":\"The event opens the Ten Boom story to a broader audience.\",\"highlight2Image\":\"/uploads/event-hero-20260321163307-0e235cd7e320.jpg\",\"highlight3Title\":\"Reflective pacing\",\"highlight3Body\":\"This is a quieter session that rewards listening and attention.\",\"highlight3Image\":\"/uploads/event-hero-20260321163307-0e235cd7e320.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(245, 113, 'story_highlights', NULL, '{\"highlightsTitle\":\"Story Highlights\",\"highlight1Title\":\"Winner showcase\",\"highlight1Body\":\"The strongest competition entries are brought together in one curated program.\",\"highlight1Image\":\"/uploads/event-hero-20260321163132-267dbfa432aa.jpg\",\"highlight2Title\":\"Festival best of\",\"highlight2Body\":\"This is one of the clearest ways to sample multiple storytelling voices in one visit.\",\"highlight2Image\":\"/uploads/event-hero-20260321163132-267dbfa432aa.jpg\",\"highlight3Title\":\"City stories\",\"highlight3Body\":\"The session keeps Haarlem itself at the center of the program.\",\"highlight3Image\":\"/uploads/event-hero-20260321163132-267dbfa432aa.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(248, 101, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/361f717c79491d5d5b2d84f48b3b0259.jpg\",\"mediaLeftImageAlt\":\"Winnie de Poeh (4+)\",\"previewTitle\":\"Winnie de Poeh (4+)\",\"previewMeta\":\"Previous live performance highlight\",\"previewTipPrimary\":\"Read before you go\",\"previewTipSecondary\":\"This performance is designed for families, toddlers, school-age children, and adults who enjoy a gentle story atmosphere.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose a session below during the festival weekend.\",\"scheduleNote\":\"Stories are booked by time slot. HaarlemPas holders receive the shared Story discount automatically.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=9\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(249, 102, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260321162624-f76c524fca18.jpg\",\"mediaLeftImageAlt\":\"Omdenken Podcast\",\"previewTitle\":\"Omdenken Podcast\",\"previewMeta\":\"Live podcast recording\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"Arrive early if you want a relaxed seat before the recording starts.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"HaarlemPas holders receive the standard Story event discount on this paid session.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=10\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(250, 103, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/normalized-256d21bde19d-buurderij-main.jpg\",\"mediaLeftImageAlt\":\"The story of Buurderij Haarlem\",\"previewTitle\":\"The story of Buurderij Haarlem\",\"previewMeta\":\"Stories with impact\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"This is an intimate evening session, so arriving early helps keep the experience relaxed.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"Pay-as-you-like sessions still require reservation to guarantee entry.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=11\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(251, 104, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/cms-20260321152429-23495ace04b4.jpg\",\"mediaLeftImageAlt\":\"Corrie voor kinderen\",\"previewTitle\":\"Corrie voor kinderen\",\"previewMeta\":\"Stories for the whole family\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"Plan to arrive early because the venue is intimate and seating is limited.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"Pay-as-you-like sessions still require reservation to guarantee entry.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=12\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(252, 105, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260321162434-b783ff511222.jpg\",\"mediaLeftImageAlt\":\"Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem\",\"previewTitle\":\"Competition winners\",\"previewMeta\":\"Best of Story showcase\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"The competition is organized in June, so this July session presents the final selected stories.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=13\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(254, 106, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260321160034-ddf91c23c864.webp\",\"mediaLeftImageAlt\":\"Het verhaal van de Oeserzwammerij\",\"previewTitle\":\"Het verhaal van de Oeserzwammerij\",\"previewMeta\":\"Stories with impact\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"This is an intimate impact-story session, so arriving early helps keep the evening settled.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"Pay-as-you-like sessions still require reservation to guarantee entry.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=14\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(255, 107, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260321155633-d33d59713c64.jpg\",\"mediaLeftImageAlt\":\"Flip Thinking Podcast\",\"previewTitle\":\"Flip Thinking Podcast\",\"previewMeta\":\"Live podcast recording\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"Arrive early if you want a calmer lead-in before the recording begins.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=15\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(256, 108, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png\",\"mediaLeftImageAlt\":\"Meneer Anansi\",\"previewTitle\":\"Meneer Anansi\",\"previewMeta\":\"Family Story performance\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"Theater Elswout is a strong fit for mixed-age family audiences, so arriving early helps everyone settle in.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=16\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(257, 109, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/normalized-b8e1978ec849-Mr-Anansi-Holding-mic.png\",\"mediaLeftImageAlt\":\"Mister Anansi\",\"previewTitle\":\"Mister Anansi\",\"previewMeta\":\"Family Story performance\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"Theater Elswout is a strong fit for mixed-age family audiences, so arriving early helps everyone settle in.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=17\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(258, 110, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260321163208-1b2b644c3ee9.jpg\",\"mediaLeftImageAlt\":\"Podcastlast Haarlem Special\",\"previewTitle\":\"Podcastlast Haarlem Special\",\"previewMeta\":\"Live podcast recording\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"Arrive early if you want a relaxed seat before the recording starts.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=18\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(259, 111, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260320192059-9ac64d2d016f.jpg\",\"mediaLeftImageAlt\":\"De geschiedenis van familie ten Boom\",\"previewTitle\":\"De geschiedenis van familie ten Boom\",\"previewMeta\":\"Historical Story session\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"The venue is intimate, so arriving early helps keep the experience calm and settled.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"Pay-as-you-like sessions still require reservation to guarantee entry.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=19\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(260, 112, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260321163307-0e235cd7e320.jpg\",\"mediaLeftImageAlt\":\"The history of the Ten Boom Family\",\"previewTitle\":\"The history of the Ten Boom Family\",\"previewMeta\":\"Historical Story session\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"The venue is intimate, so arriving early helps keep the experience calm and settled.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"Pay-as-you-like sessions still require reservation to guarantee entry.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=20\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(261, 113, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Listen to a preview from previous show\",\"mediaLeftImage\":\"/uploads/event-hero-20260321163132-267dbfa432aa.jpg\",\"mediaLeftImageAlt\":\"Winners of story telling competition, stories for Haarlem\",\"previewTitle\":\"Competition winners\",\"previewMeta\":\"Best of Story showcase\",\"previewTipPrimary\":\"Before you go\",\"previewTipSecondary\":\"The competition is organized in June, so this July session presents the final selected stories.\",\"mediaRightTitle\":\"Schedule during the festival\",\"scheduleIntro\":\"Choose the available session below.\",\"scheduleNote\":\"HaarlemPas holders receive the shared Story discount on this paid session.\",\"scheduleDayLabel\":\"DAY\",\"scheduleTimeLabel\":\"TIME\",\"scheduleShowLabel\":\"SHOW\",\"scheduleLanguageLabel\":\"LANG\",\"schedulePriceLabel\":\"PRICE\",\"scheduleActionLabel\":\"Reserve\",\"scheduleActionHref\":\"/cart?event=21\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(263, 100, 'story_cards', 'Story Highlights', '{\"filtersLabel\":\"Filters\",\"allFilterLabel\":\"All\",\"timeLabel\":\"Time\",\"locationLabel\":\"Location\",\"cardActionLabel\":\"Read more\",\"bottomCtaEyebrow\":\"Before the story\",\"bottomCtaTitle\":\"Hungry before the event?\",\"bottomCtaBody\":\"Find nearby restaurants and make a full evening of it with Yummy! (Gourmet with a twist).\",\"bottomCtaButtonLabel\":\"Find restaurants nearby\",\"bottomCtaButtonHref\":\"/yummy\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(305, 138, 'hero_banner', 'DANCE!', NULL, '/uploads/cms-20260328102743-4579d51c765b.jpg', 1, 1, 'SEE THE FESTIVALS DANCE EVENTS', '/dance/events', 'OF HAARLEM', 'THE'),
(306, 138, 'about_section', 'The DANCE Experience', 'DANCE celebrates the energy of nightlife, electronic music, and shared moments on the dancefloor. Local clubs and DJs create unique festival nights, giving visitors the chance to experience Haarlem after dark in an exciting and unforgettable way from intimate club sets to large-scale dance events.\r\n\r\nLocal venues and international artists create unique festival nights that move from intimate late-night club sets to large-scale dance events filled with lights, beats, and collective energy. Whether youre discovering a new DJ, or dancing until sunrise, DANCE offers an unforgettable way to experience Haarlem after dark.', '/uploads/cms-20260328102743-db1b459994e5.jpg', 2, 1, 'About', NULL, 'A Taste of Drive', 'Where flavor meets experience'),
(307, 138, 'artists_section', 'DJs of Haarlem Nights', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL),
(308, 138, 'program_section', 'Program Schedule', '{\"allFilterLabel\":\"All\",\"fridayFilterLabel\":\"Friday\",\"saturdayFilterLabel\":\"Saturday\",\"sundayFilterLabel\":\"Sunday\",\"viewArtistLabel\":\"View Artist\",\"addToCartLabel\":\"Add to Cart\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(309, 138, 'festival_passes', 'All-Access pass', 'Some nights are simply too good to end. With one festival pass, youre free to move through Haarlems nightlife at your own pace, from club to club and DJ to DJ, following the music wherever it takes you.\r\n\r\nEach night brings new sounds, new faces, and new moments from high-energy dancefloors filled with lights and movement to intimate late-night sets where the music feels closer and more personal. As the city comes alive after dark, the All-Access Pass invites you to experience Haarlem as one connected dancefloor, exploring the festival in your own way.', NULL, 5, 1, NULL, NULL, 'Passes will appear here once they are added in the CMS.', NULL),
(310, 139, 'artist_hero', 'Nicky Romero', 'Nicky Romero ?????????????????????????????????????? Dutch DJ, producer, and founder of Protocol Recordings. Breakout hit ???????????????????????????????????Toulouse???????????????????????????????? turned him into a global EDM name. Known for energetic beats, melodic hooks, and shaping the dance music scene from Amsterdam to the world.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(311, 139, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(312, 139, 'artist_career', 'Career Highlights', 'Nicky Romero broke through globally with his hit ???????????????????????????????????Toulouse,???????????????????????????????? becoming one of the defining names of the EDM wave. He founded Protocol Recordings, a label that launched and supported rising electronic artists worldwide.\r\n\r\nRomero has headlined major festivals, collaborated with top producers, and shaped modern progressive-house with his signature melodic, high-energy sound.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(313, 139, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(314, 139, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(315, 139, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(316, 140, 'artist_hero', 'AFROJACK', 'Afrojack ?????????????????????????????????????? Dutch DJ, producer, and global festival headliner. Broke through with ???????????????????????????????????Take Over Control,???????????????????????????????? defining the electro-house wave. Known for massive drops, high-energy sets, and shaping the big-room sound worldwide.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(317, 140, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(318, 140, 'artist_career', 'Career Highlights', 'Afrojack gained worldwide recognition with his breakout hit ???????????????????????????????????Take Over Control,???????????????????????????????? establishing himself as a leading force in electro-house. He has headlined major festivals across the globe and collaborated with top artists across EDM and pop.\r\n\r\nKnown for his powerful big-room sound, Afrojack continues to influence dance music with high-impact productions and unforgettable live performances.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(319, 140, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(320, 140, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(321, 140, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(322, 141, 'artist_hero', 'A. van Buuren', 'Armin van Buuren - Dutch DJ and producer, widely regarded as one of the most influential figures in electronic music. Known for shaping the global trance scene, melody, and high-energy festival moments.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(323, 141, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(324, 141, 'artist_career', 'Career Highlights', 'Armin van Buuren has been a defining force in electronic music for over two decades, shaping the global trance scene and influencing generations of artists, DJs, and fans around the world.\r\n\r\nHis sound has become synonymous with emotional melodies, powerful builds, and unforgettable live moments.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(325, 141, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(326, 141, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(327, 141, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(328, 142, 'artist_hero', 'T??????????????????ESTO', 'Ti??????????????????sto - Dutch DJ and producer widely regarded as one of the pioneers of global electronic dance music. Known for constantly evolving his sound, he has played a major role in bringing EDM to mainstream audiences worldwide.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(329, 142, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(330, 142, 'artist_career', 'Career Highlights', 'Ti??????????????????sto has played a key role in shaping modern dance music, influencing both underground electronic scenes and global festival culture. Through constant reinvention and a strong connection to the dancefloor, he has helped define how electronic music is experienced on the world??????????????????????????????????????s biggest stages.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(331, 142, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(332, 142, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(333, 142, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(334, 143, 'artist_hero', 'HARDWELL', 'Hardwell - Dutch DJ and producer known for defining the big-room house sound that dominated global festival stages in the 2010s. His music is built for massive crowds, powerful drops, and high-energy moments.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(335, 143, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(336, 143, 'artist_career', 'Career Highlights', 'Hardwell played a major role in bringing big-room house to the global mainstream, shaping the sound of modern festival EDM during its peak years. His music became synonymous with massive drops, high-energy builds, and large-scale mainstage moments. Through this sound, he helped define how electronic music was experienced on the world??????????????????????????????????????s biggest festival stages.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(337, 143, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(338, 143, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(339, 143, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(340, 144, 'artist_hero', 'Martin Garrix', 'Martin Garrix - Dutch DJ and producer who rose to global fame at a young age, becoming one of the most influential figures in modern electronic dance music. His sound combines high-energy festival drops with melodic and emotional elements.', NULL, 1, 1, 'SEE EVENT SCHEDULE', '#event-schedule', 'Top Songs', 'Top Albums'),
(341, 144, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(342, 144, 'artist_career', 'Career Highlights', 'Martin Garrix quickly became one of the youngest global EDM superstars, breaking through with ???????????????????????????????????Animals.???????????????????????????????? He has headlined the biggest festivals worldwide and collaborated with top artists across genres. His ability to blend emotional melodies with powerful drops has made him a defining figure in modern dance music.', NULL, 3, 1, NULL, NULL, NULL, NULL),
(343, 144, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(344, 144, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(345, 144, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(346, 4, 'reservation', 'Ready to Reserve?', 'Reservation required. A ????????????????????????????????10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(347, 5, 'reservation', 'Ready to Reserve?', 'Reservation required. A ????????????????????????????????10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(348, 1, 'explore', 'Ready to\nexperience Haarlem\nlike never before.', '<p>Step into a four-day celebration of music, food, and culture across Haarlem. Discover unique events, local flavors, and unforgettable stories from morning to night.</p><p>Every corner of the city has something special waiting for you, explore all the locations where the festival comes to life.</p>', NULL, 30, 1, 'Explore The Locations', '#home-locations', NULL, 'Explore'),
(349, 1, 'explore_tile_a', NULL, 'Haarlem blends history, creativity, and vibrant city life.', '/uploads/normalized-36f69480fcd5-Hero_Image_History_Landing_Pages.jpg', 31, 1, NULL, NULL, NULL, NULL),
(350, 1, 'explore_tile_b', NULL, 'A warm, energetic city full of stories, taste, and inspiration.', NULL, 32, 1, NULL, NULL, NULL, NULL),
(351, 1, 'explore_tile_c', NULL, 'A charming city where culture, music, and food meet.', NULL, 33, 1, NULL, NULL, NULL, NULL),
(352, 1, 'explore_tile_d', NULL, 'Haarlem offers historic beauty with a modern, lively spirit.', '/uploads/normalized-e83378a4cb47-yummy-card.jpg', 34, 1, NULL, NULL, NULL, NULL),
(353, 1, 'locations', 'Check locations', '{\"body\":\"<p>Filter the venues by event type and see where the festival comes to life across Haarlem.</p>\",\"filterHeading\":\"Filter by event type\",\"filterHelp\":\"Browse the venues connected to each part of the festival.\",\"allLabel\":\"All\",\"mapImage\":\"/uploads/normalized-eaca55816b7b-locations-map.png\"}', NULL, 90, 1, NULL, NULL, NULL, NULL),
(354, 145, 'history_hero_banner', 'THE HISTORY OF HAARLEM', '{\"hero_text_top\":\"THE\",\"hero_text_middle\":\"History\",\"hero_text_bottom\":\"OF HAARLEM\",\"sphere_image\":\"/uploads/normalized-36f69480fcd5-Hero_Image_History_Landing_Pages.jpg\",\"sphere_caption\":\"Muses, St. Bavo Church\"}', '/uploads/normalized-9344e58d92d1-Hero_Section_History_Landing_Page.jpg', 1, 1, 'Explore Historic Venues', '#locations', NULL, NULL),
(355, 145, 'history_about', 'A City Of Resilience & Creation', '{\"card_image\":\"/uploads/normalized-a73ab8a46feb-A_legacy_in_stone_History_Landing_Page.jpg\",\"card_bullet_text\":\"Where History Lives\",\"card_heading\":\"A legacy in stone\",\"about_body\":\"Haarlem is one of the Netherlands\' oldest cities, shaped by centuries of trade, art, and innovation. From its early settlement along the River Spaarne to its rise as a medieval trading hub, the city grew into a center of craftsmanship and culture. Granted city rights in 1245 during the Dutch Golden age, Haarlem is a city today that defines creativity, resilience and architecture.\"}', NULL, 2, 1, NULL, NULL, NULL, 'About'),
(356, 145, 'history_explore', 'Ready to walk through Haarlem\'s history?', '{\"body_text\":\"Step back in time and discover the stories that shaped one of the Netherlands\' most historic cities. Our guided walking tour takes you through 2.5 hours of fascinating history, visiting nine carefully selected landmarks that showcase Haarlem\'s rich and turbulent past.\\n\\nFrom medieval churches to historic windmills, from peaceful courtyards to grand city gates, each stop reveals a chapter in Haarlem\'s extraordinary story. Let our knowledgeable guides bring the past to life as you walk the same streets that merchants, artists, and revolutionaries once traversed.\",\"grid_0_0_image\":\"/uploads/normalized-490c0b36f3d6-Amsterdamse_poort_History_Landing_Page.png\",\"grid_0_0_text\":\"Haarlem history lives on, in its streets, landmarks, and stories.\",\"grid_0_1_text\":\"A historic city shaped by resilience, craftsmanship, and architecture.\",\"grid_1_0_text\":\"A city where past and present walk side by side.\",\"grid_1_1_image\":\"/uploads/normalized-8fd6f339af9d-History_Church_of_St.Bavo.jpg\",\"grid_1_1_text\":\"Historic landmarks that reveal Haarlem\'s layered past.\"}', NULL, 3, 1, 'Book your Tickets', '#tickets', NULL, 'Explore'),
(357, 145, 'history_stroll', 'A Stroll through History', '{\"subtitle\":\"Join our guided walking tour visiting 9 historic landmarks that define the soul of Haarlem.\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(358, 145, 'history_locations', 'Historic Locations', '{\"locations\":[{\"image\":\"/uploads/normalized-05b0b031b2b3-Church_of_St.Bavo_History_Landing_Page.jpg\",\"title\":\"Church of St.Bavo\",\"subtitle\":\"The Gothic Heart of Haarlem\",\"address\":\"Grote Markt 22, 2011 HL · 10 min walk from Centrum\",\"slug\":\"church-of-st-bavo\",\"lat\":52.3814,\"lng\":4.6368,\"has_detail\":true},{\"image\":\"/uploads/normalized-b93156e44c1e-Grote_Markt_History_Landing_Page.png\",\"title\":\"Grote Markt\",\"subtitle\":\"The Historic Center\",\"address\":\"Grote Markt 22, 2011 HL · 1 min walk from Bavo Church\",\"slug\":\"grote-markt\",\"lat\":52.3813,\"lng\":4.636,\"has_detail\":false},{\"image\":\"/uploads/normalized-630e3ef25713-De_Hallen_History_Landing_Page.jpg\",\"title\":\"De Hallen\",\"subtitle\":\"The Gothic Heart of Haarlem\",\"address\":\"Grote Markt 16, 2011 RD · 1 min walk from Bavo Church\",\"slug\":\"de-hallen\",\"lat\":52.3808,\"lng\":4.6355,\"has_detail\":false},{\"image\":\"/uploads/normalized-acc28d828c21-Proveniershof_History_Landing_Page.png\",\"title\":\"Proveniershof\",\"subtitle\":\"A Hidden Oasis\",\"address\":\"Grote Houtstraat 142D, 2011 SW · 9 min walk from Bavo Church\",\"slug\":\"proveniershof\",\"lat\":52.3778,\"lng\":4.6332,\"has_detail\":false},{\"image\":\"/uploads/normalized-e9b09c709d33-JopenKerk_History_Landing_Page.png\",\"title\":\"Jopenkerk\",\"subtitle\":\"Brewery in a Church\",\"address\":\"Gedempte Voldersgracht 2, 2011 WD · 8 min walk from Bavo Church\",\"slug\":\"jopenkerk\",\"lat\":52.383,\"lng\":4.631,\"has_detail\":false},{\"image\":\"/uploads/normalized-d78335639790-Waalse_Kerk_History_landing_Page.png\",\"title\":\"Waalse Kerk Haarlem\",\"subtitle\":\"The Gothic Heart of Haarlem\",\"address\":\"Begijnhof 28, 2011 HE · 3 min walk from Bavo Church\",\"slug\":\"waalse-kerk-haarlem\",\"lat\":52.3805,\"lng\":4.6385,\"has_detail\":false},{\"image\":\"/uploads/normalized-6f071fc9fb56-Relevance_Molen_de_Adriaan.png\",\"title\":\"Molen de Adriaan\",\"subtitle\":\"Iconic Windmill on the Spaarne\",\"address\":\"Papentorenvest 1A, 2011 AV · 11 min walk from Bavo Church\",\"slug\":\"molen-de-adriaan\",\"lat\":52.3836,\"lng\":4.642,\"has_detail\":true},{\"image\":\"/uploads/normalized-490c0b36f3d6-Amsterdamse_poort_History_Landing_Page.png\",\"title\":\"Amsterdamse Poort\",\"subtitle\":\"Medieval City Gate\",\"address\":\"2011 BZ · 13 min walk from Bavo Church\",\"slug\":\"amsterdamse-poort\",\"lat\":52.377,\"lng\":4.647,\"has_detail\":false},{\"image\":\"/uploads/normalized-283fd3f850f6-Hof_van_Bakenes_History_Landing_Page.png\",\"title\":\"Haarlem\'s Oldest Courtyard\",\"subtitle\":\"Iconic Windmill on the Spaarne\",\"address\":\"Wijde Appelaarsteeg 11G, 2011 HB · 4 min walk from Bavo Church\",\"slug\":\"hof-van-bakenes\",\"lat\":52.382,\"lng\":4.64,\"has_detail\":false}]}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(359, 145, 'history_tickets', 'Tickets & Pricing', '{\"intro\":\"Choose the ticket that fits your group. Reservation is mandatory for all tours.\",\"tickets\":[{\"title\":\"Regular Ticket\",\"subtitle\":\"per person (12+ years)\",\"price\":17.5,\"price_label\":\"€17.50\",\"perks\":[\"Full 2.5 hour guided tour\",\"1 Drink at Jopenkerk included\",\"Professional Local guide\"],\"btn_text\":\"Buy Ticket\",\"btn_color\":\"#24140C\",\"card_bg\":\"#FFFFFF\",\"border_color\":\"#24140C\",\"image\":\"/uploads/normalized-35972d157769-regular_ticket.png\"},{\"title\":\"Family Ticket\",\"subtitle\":\"Up to 4 people\",\"price\":60,\"price_label\":\"€60.00\",\"perks\":[\"Valid for 4 people (Save €10)\",\"Great for families or groups\",\"4 drinks at Jopenkerk included\"],\"btn_text\":\"Buy Ticket\",\"btn_color\":\"#FFBD7B\",\"card_bg\":\"#F2EEE5\",\"border_color\":\"#FFBD7B\",\"image\":null}],\"days\":[\"Thursday\",\"Friday\",\"Saturday\",\"Sunday\"],\"times\":[\"10:00\",\"13:00\",\"16:00\"],\"languages\":[\"English\",\"Dutch\"],\"max_spots\":12,\"event_id\":46}', NULL, 6, 1, NULL, NULL, NULL, NULL),
(360, 146, 'history_detail_hero', 'Church Of St. Bavo', '{\"title_line1\":\"Church\",\"title_line2\":\"Of St. Bavo\"}', '/uploads/normalized-e4b97da7a670-Hero-Image_Church_of_St.Bavo.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(361, 146, 'history_detail_explore', 'Exploring the Gothic Heart of Haarlem', '{\"image\":\"/uploads/normalized-437db293cf6c-Church_of_Bavo.png\",\"image_caption\":\"Entrance to The Church of St. Bavo\",\"body\":\"St. Bavo Church (Grote Kerk) stands on the Grote Markt in the very heart of Haarlem. It dominates the main square and is easy to reach from all directions in the city centre, making it a natural starting point for a historic walking route. Its 78-metre tower can be seen from far away and acts as a visual anchor when navigating through Haarlem\'s old streets.\\n\\nSt. Bavo is a late-medieval Gothic cross-basilica with a tall central tower, a light wooden vaulted ceiling, colourful stained-glass windows and more than 400 gravestones set in the floor. Inside, visitors see richly carved choir stalls, a brass choir screen and ship models hanging near the former Seamen\'s Chapel, all telling stories of faith, trade and everyday life in old Haarlem. The world-famous Müller organ covers the entire west wall and immediately draws the eye when you enter.\"}', NULL, 2, 1, NULL, NULL, NULL, 'Explore'),
(362, 146, 'history_detail_significance', 'History and Significance', '{\"image\":\"/uploads/normalized-05b0b031b2b3-Church_of_St.Bavo_History_Landing_Page.jpg\",\"image_caption\":\"Exterior of Church of St. Bavo\",\"body\":\"St. Bavo Church was built between 1370 and 1520, making it one of the finest examples of late-Gothic architecture in the Netherlands. It served as a Catholic church until the Reformation of 1578, after which it became a Protestant church.\\n\\nThe church tower, rising 78 metres above the Grote Markt, was used for centuries as a landmark by sailors navigating the Dutch coastline.\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(363, 146, 'history_detail_relevance', 'Relevance to Haarlem', '{\"image\":\"/uploads/normalized-e9263f25e6c0-Relevance_Church_of_St_Bavo.jpg\",\"image_caption\":\"Muller Organ In Church of St. Bavo\",\"body\":\"St. Bavo has long been the centre of religious and civic life in Haarlem, hosting services, markets, ceremonies and public gatherings on the Grote Markt around it. Its Müller organ, once the largest in the world and played by Handel, Mozart and other famous musicians, has made the church an international music destination and home to organ concerts and festivals. As one of the city\'s most recognisable landmarks, it symbolises Haarlem\'s history, craftsmanship and cultural identity.\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(364, 146, 'history_detail_location', 'Information about Location', '{\"body\": \"St. Bavo Church is the official starting point of the A Stroll Through History walking tour, which visits nine historic locations in and around the city centre.\\nIt is located at Grote Markt 22, 2011 HL. It is a 11 minutes walk from Haarlem Centrum\", \"lat\": 52.3814, \"lng\": 4.6368, \"zoom\": 19, \"display_address\": \"Grote Markt 22, 2011 HL · 10 min walk from Centrum\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(365, 147, 'history_detail_hero', 'Molen De Adriaan', '{\"title_line1\":\"Molen\",\"title_line2\":\"De Adriaan\"}', '/uploads/normalized-c6fb611d1cb9-Hero_Section_Molen_de_Adraain.jpg', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(366, 147, 'history_detail_explore', 'Exploring the Iconic Windmill on the Spaarne', '{\"image\":\"/uploads/normalized-161c9718c563-Explore_Molen_de_adriaan.jpg\",\"image_caption\":\"First model Engine for the Adriaan\",\"body\":\"Molen De Adriaan is a traditional Dutch smock mill with large sails, a wooden cap, and a sturdy stone base beside the water. Visitors can tour the interior, climb up through its floors, and step onto the outer platform where the sails are set. Today it functions as a working demonstration mill and visitor attraction, with museum-style displays and guided tours.\"}', NULL, 2, 1, NULL, NULL, NULL, 'Explore'),
(367, 147, 'history_detail_significance', 'History and Significance', '{\"image\":\"/uploads/normalized-f3704f74fd39-History_Molen_de_Adriaan.jpg\",\"image_caption\":\"Hot Plate for Crushing Flax Seed\",\"body\":\"The original Adriaan windmill was built in 1779 and served as a working mill grinding pigments and later snuff tobacco. It burned down in 1932 during a fireworks display and lay in ruins for decades. After years of community effort and fundraising, the mill was fully reconstructed and reopened in 2002.\\n\\nThe mill name comes from Adriaan Loos, a former owner, and its riverside position on the Spaarne made it a vital part of Haarlem industrial and trading history.\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(368, 147, 'history_detail_relevance', 'Relevance to Haarlem', '{\"image\":\"/uploads/normalized-6f071fc9fb56-Relevance_Molen_de_Adriaan.png\",\"image_caption\":\"The Adriaan Windmill\",\"body\":\"Molen De Adriaan is one of Haarlem\'s best-known symbols, linking the city to the Netherlands\' windmill and trading heritage. Its waterfront setting and dramatic silhouette make it a key part of Haarlem\'s historic skyline and a popular stop for visitors exploring the old town. It also preserves local craft knowledge by showing how wind power was used for real production over centuries.\\nIt offers panoramic views of Haarlem and is also used to host various events, making it a popular destination for both locals and tourists. The windmill symbolizes Haarlem\'s connection to its agricultural roots.\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(369, 147, 'history_detail_location', 'Information about Location', '{\"body\": \"Molen De Adriaan is a historic windmill on the River Spaarne in Haarlem\'s city centre, at Papentorenvest 1A (2011 AV). It sits directly by the waterfront near the old city walls, making it an 11 minutes walk from the Bavo Church. The mill\'s high position gives wide views across Haarlem and makes it a clear landmark along the river route.\", \"lat\": 52.3836, \"lng\": 4.642, \"zoom\": 19, \"display_address\": \"Papentorenvest 1A, 2011 AV · 11 min walk from Bavo Church\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(377, 149, 'hero', NULL, '{\"backLabel\":\"bla bla\",\"paragraphOne\":\"<b>kiki</b>\",\"paragraphTwo\":\"kiokoo\",\"paragraphThree\":\"<b>tatata</b>\"}', '/uploads/cms-20260327214314-7ab175afe814.png', 1, 1, NULL, NULL, NULL, NULL),
(378, 149, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"iok\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(379, 149, 'story_highlights', NULL, '{\"highlight1Image\":\"/uploads/cms-20260327214314-c014adb27026.png\",\"highlight2Image\":\"/uploads/cms-20260327214314-acfb5940cfc3.jpg\",\"highlight3Image\":\"/uploads/cms-20260327214314-7f1aa54aa46a.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(380, 149, 'story_media_schedule', NULL, '{\"mediaLeftImage\":\"/uploads/cms-20260327214314-7b8507ef2600.jpg\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(381, 149, 'gallery', 'Gallery', '{\"galleryImage1\":\"/uploads/cms-20260327214314-7dde3e2e6c9a.jpg\",\"galleryImage2\":\"/uploads/cms-20260327214314-f47dbe12bb37.png\",\"galleryImage3\":\"/uploads/cms-20260327214314-362b3c37007c.jpg\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(382, 3, 'reservation', 'Ready to Reserve?', 'Reservation required. A 10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', NULL, 'Reservation Information', 'Fill out the form below to reserve your table'),
(383, 6, 'reservation', 'Ready to Reserve?', 'Reservation required. A ????????????????????????????????10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(384, 7, 'reservation', 'Ready to Reserve?', 'Reservation required. A ????????????????????????????????10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(385, 8, 'reservation', 'Ready to Reserve?', 'Reservation required. A ????????????????????????????????10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(386, 9, 'reservation', 'Ready to Reserve?', 'Reservation required. A ????????????????????????????????10 fee per person applies and will be deducted from the final bill.', NULL, 90, 1, 'Reserve your Table', '', 'Reservation Information', 'Fill out the form below to reserve your table'),
(389, 150, 'history_detail_hero', NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL),
(390, 150, 'history_detail_explore', NULL, '{\"image\":\"/uploads/cms-20260401123944-1f9a0d742dcd.png\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(391, 150, 'history_detail_significance', NULL, '{\"image\":\"/uploads/cms-20260401123945-d8276b535377.jpg\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(392, 150, 'history_detail_relevance', NULL, '{\"image\":\"/uploads/cms-20260401123945-6bfe9d891dbd.jpg\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(393, 150, 'history_detail_location', NULL, NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(394, 151, 'artist_hero', 'Nicky Romero', NULL, NULL, 1, 1, NULL, NULL, NULL, NULL),
(395, 151, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(396, 151, 'artist_career', 'Career Highlights', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL),
(397, 151, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(398, 151, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(399, 151, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(400, 153, 'hero', NULL, NULL, NULL, 0, 1, 'SEE THE FESTIVALS DANCE EVENTS', '/History/events', NULL, 'THE'),
(401, 153, 'about_us', 'About us', 'the cooking farmer', NULL, 0, 1, NULL, NULL, NULL, 'Where flavor meets experience'),
(402, 153, 'sessions_timing', 'Sessions & Timing', '{\"availabilityLabel\":\"100\",\"emptyStateLabel\":\"empty state\",\"sessionPrefix\":\"session Prefix\",\"body\":\"Session\"}', NULL, 0, 1, NULL, NULL, NULL, NULL),
(403, 153, 'pricing', 'Available Food & Pricing', 'welcome to the food pricing', NULL, 0, 1, NULL, NULL, NULL, NULL),
(404, 153, 'chef', 'Chef John', '{\"arcText\":\"Curved\",\"body\":\"the chef is a legend\"}', '/uploads/cms-20260328110313-2cea1160b5f1.png', 0, 1, NULL, NULL, NULL, NULL),
(405, 153, 'gallery', 'Gallery', 'galery', NULL, 0, 1, NULL, NULL, NULL, NULL),
(406, 153, 'reservation', 'Ready to Reserve?', NULL, NULL, 90, 1, 'Reserve your Table', NULL, 'Reservation Information', 'Fill out the form below to reserve your table'),
(407, 154, 'hero', NULL, '{\"backLabel\":\"bla bla kiki\",\"backHref\":\"/stories\",\"paragraphOne\":\"homnnrhefhjefhbfebhfshksbhfejbh story bla bla bla&nbsp;\",\"paragraphTwo\":\"this guy is llokking at memememem\",\"paragraphThree\":\"this guy is not nice\",\"reserveHref\":\"/cart?event=15\"}', '/uploads/cms-20260328111624-8eb250452821.jpg', 1, 1, NULL, NULL, NULL, NULL),
(408, 154, 'story_info_panels', NULL, '{\"leftInfoTitle\":\"left info pannel\",\"leftInfoBody\":\"informations over story\",\"leftInfoNote\":\"Info over right story\",\"rightInfoTitle\":\"infor title\",\"rightInfoBody\":\"hipotamous\"}', NULL, 2, 1, NULL, NULL, NULL, NULL),
(409, 154, 'story_highlights', NULL, '{\"highlightsTitle\":\"story_highlight\",\"highlight1Title\":\"highlight 1\",\"highlight1Body\":\"hika\",\"highlight2Title\":\"Highlight 3\",\"highlight2Body\":\"hbuthjerhfghjsdfjsdh\",\"highlight3Title\":\"jgffghurfhrjhbh\",\"highlight3Body\":\"hfduhuefhehf<i>jhvfhhfhjjfj</i>\",\"highlight1Image\":\"/uploads/cms-20260328111624-33e967658662.png\",\"highlight2Image\":\"/uploads/cms-20260328111624-8b6b117a1469.jpg\",\"highlight3Image\":\"/uploads/cms-20260328111624-4e1bb1818781.png\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(410, 154, 'story_media_schedule', NULL, '{\"mediaLeftTitle\":\"Preview\",\"mediaLeftImageAlt\":\"poster image\",\"previewTitle\":\"Don preview\",\"previewTipPrimary\":\"welcoming\",\"previewTipSecondary\":\"<i>previewinggggggg</i>\",\"mediaRightTitle\":\"shedule\",\"scheduleIntro\":\"<b>shechudeuling</b>\",\"scheduleNote\":\"<i>kakakikiki</i>\",\"scheduleDayLabel\":\"day\",\"scheduleTimeLabel\":\"time\",\"scheduleShowLabel\":\"show\",\"scheduleLanguageLabel\":\"language\",\"schedulePriceLabel\":\"price\",\"scheduleActionLabel\":\"action\",\"scheduleActionHref\":\"/admin/events/create?event_type_id=4\",\"mediaLeftImage\":\"/uploads/cms-20260328111624-91a473f3bc3e.png\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(411, 154, 'gallery', 'Gallery', '{\"galleryImage1\":\"/uploads/cms-20260328111624-6f076efee6d5.jpg\",\"galleryImage2\":\"/uploads/cms-20260328111624-9338cb0f5d1e.jpg\",\"galleryImage3\":\"/uploads/cms-20260328111624-b393f6e140e0.png\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(412, 155, 'history_detail_hero', NULL, '{\"title_line1\":\"history of the farmers\",\"title_line2\":\"the farmining line\"}', '/uploads/cms-20260328112523-e744b6de1159.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(413, 155, 'history_detail_explore', 'Exploring the Gothic Heart of Haarlem', '{\"body\":\"the kicking pf history ass\",\"image\":\"/uploads/cms-20260328112523-d6f3f8d29b7c.png\"}', NULL, 2, 1, NULL, NULL, NULL, 'Explore');
INSERT INTO `page_sections` (`id`, `page_id`, `section_type`, `title`, `content`, `image_url`, `sort_order`, `is_visible`, `button_text`, `button_url`, `subtitle`, `label_text`) VALUES
(414, 155, 'history_detail_significance', 'History and Significance', '{\"body\":\"wow wow wow\",\"image\":\"/uploads/cms-20260328112523-df89fde021d4.png\"}', NULL, 3, 1, NULL, NULL, NULL, NULL),
(415, 155, 'history_detail_relevance', 'Relevance to Haarlem', '{\"body\":\"the haarlem relevance\",\"image\":\"/uploads/cms-20260328112523-ef352bf33d35.jpg\"}', NULL, 4, 1, NULL, NULL, NULL, NULL),
(416, 155, 'history_detail_location', 'Information about Location', '{\"body\": \"location is for farmers\", \"lat\": 52.3813, \"lng\": 4.6363, \"zoom\": 17, \"display_address\": \"Grote Markt 13, 2011 RC · Haarlem\"}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(417, 157, 'artist_hero', 'artist as', 'artistic', NULL, 1, 1, NULL, NULL, NULL, NULL),
(418, 157, 'artist_tracks', 'Important tracks and albums', 'really', NULL, 2, 1, NULL, NULL, NULL, NULL),
(419, 157, 'artist_career', 'Career Highlights', 'hdddfg', NULL, 3, 1, NULL, NULL, NULL, NULL),
(420, 157, 'artist_schedule', 'Event Schedule', 'scheduling', NULL, 4, 1, NULL, NULL, NULL, NULL),
(421, 157, 'artist_gallery', 'Gallery', 'content', NULL, 5, 1, NULL, NULL, NULL, NULL),
(422, 157, 'artist_platforms', 'platform', 'otit', NULL, 6, 1, NULL, NULL, NULL, NULL),
(423, 158, 'event_hero', NULL, NULL, NULL, 1, 1, 'Researve', NULL, NULL, NULL),
(424, 158, 'event_meta', NULL, '{\"startsLabel\":\"Start\",\"endsLabel\":\"End\",\"priceLabel\":\"Price\",\"locationLabel\":\"Location\",\"body\":\"Otitidfnfvkfvfv nvjdivjdivjnd dfvmfdkdvnkfbvnjf\"}', NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(425, 158, 'event_description', 'About this performance', 'this is a hero', NULL, 3, 1, NULL, NULL, NULL, NULL),
(426, 158, 'albums_highlights', 'Top Albums and EPs', 'ligend', NULL, 4, 1, NULL, NULL, NULL, NULL),
(427, 158, 'gallery', 'Gallery', 'gallery', NULL, 5, 1, NULL, NULL, NULL, NULL),
(428, 159, 'artist_hero', 'Nicky Romero', NULL, NULL, 1, 1, NULL, NULL, NULL, NULL),
(429, 159, 'artist_tracks', 'Important tracks and albums', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL),
(430, 159, 'artist_career', 'Career Highlights', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL),
(431, 159, 'artist_schedule', 'Event Schedule', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(432, 159, 'artist_gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(433, 159, 'artist_platforms', NULL, NULL, NULL, 6, 1, NULL, NULL, NULL, NULL),
(454, 161, 'event_hero', NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL),
(455, 161, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(456, 161, 'event_description', 'About this performance', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL),
(457, 161, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(458, 161, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(459, 162, 'event_hero', NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL),
(460, 162, 'event_meta', 'Event Details', NULL, NULL, 2, 1, 'BUY TICKETS', '/cart', NULL, NULL),
(461, 162, 'event_description', 'About this performance', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL),
(462, 162, 'albums_highlights', 'Top Albums and EPs', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL),
(463, 162, 'gallery', 'Gallery', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL),
(464, 163, 'hero', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(465, 163, 'about_us', 'About us', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(466, 163, 'sessions_timing', 'Sessions & Timing', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(467, 163, 'pricing', 'Available Food & Pricing', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(468, 163, 'chef', 'Chef Bart', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(469, 163, 'gallery', 'Gallery', NULL, NULL, 0, 1, NULL, NULL, NULL, NULL),
(470, 163, 'reservation', 'Ready to Reserve?', NULL, NULL, 90, 1, 'Reserve your Table', NULL, 'Reservation Information', 'Fill out the form below to reserve your table'),
(471, 164, 'history_detail_hero', 'Grote Markt', '{\"title_line1\":\"Grote\",\"title_line2\":\"Markt\"}', '/assets/history/Grote_Markt_History_Landing_Page.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(472, 164, 'history_detail_location', 'Information about Location', '{\"display_address\":\"Grote Markt 22, 2011 HL · 1 min walk from Bavo Church\",\"lat\":52.3813,\"lng\":4.636,\"zoom\":17}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(473, 165, 'history_detail_hero', 'De Hallen', '{\"title_line1\":\"De\",\"title_line2\":\"Hallen\"}', '/assets/history/De_Hallen_History_Landing_Page.jpg', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(474, 165, 'history_detail_location', 'Information about Location', '{\"display_address\":\"Grote Markt 16, 2011 RD · 1 min walk from Bavo Church\",\"lat\":52.3808,\"lng\":4.6355,\"zoom\":17}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(475, 166, 'history_detail_hero', 'Proveniershof', '{\"title_line1\":\"Proveniershof\",\"title_line2\":\"\"}', '/assets/history/Proveniershof_History_Landing_Page.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(476, 166, 'history_detail_location', 'Information about Location', '{\"display_address\":\"Grote Houtstraat 142D, 2011 SW · 9 min walk from Bavo Church\",\"lat\":52.3778,\"lng\":4.6332,\"zoom\":17}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(477, 167, 'history_detail_hero', 'Jopenkerk', '{\"title_line1\":\"Jopen\",\"title_line2\":\"kerk\"}', '/assets/history/JopenKerk_History_Landing_Page.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(478, 167, 'history_detail_location', 'Information about Location', '{\"display_address\":\"Gedempte Voldersgracht 2, 2011 WD · 8 min walk from Bavo Church\",\"lat\":52.383,\"lng\":4.631,\"zoom\":17}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(479, 168, 'history_detail_hero', 'Waalse Kerk Haarlem', '{\"title_line1\":\"Waalse\",\"title_line2\":\"Kerk\"}', '/assets/history/Waalse_Kerk_History_landing_Page.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(480, 168, 'history_detail_location', 'Information about Location', '{\"display_address\":\"Begijnhof 28, 2011 HE · 3 min walk from Bavo Church\",\"lat\":52.3805,\"lng\":4.6385,\"zoom\":17}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(481, 169, 'history_detail_hero', 'Amsterdamse Poort', '{\"title_line1\":\"Amsterdamse\",\"title_line2\":\"Poort\"}', '/assets/history/Amsterdamse_poort_History_Landing_Page.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(482, 169, 'history_detail_location', 'Information about Location', '{\"display_address\":\"Amsterdamse Poort, 2011 BZ · 13 min walk from Bavo Church\",\"lat\":52.377,\"lng\":4.647,\"zoom\":17}', NULL, 5, 1, NULL, NULL, NULL, NULL),
(483, 170, 'history_detail_hero', 'Haarlem\'s Oldest Courtyard', '{\"title_line1\":\"Haarlem\'s\",\"title_line2\":\"Oldest Courtyard\"}', '/assets/history/Hof_van_Bakenes_History_Landing_Page.png', 1, 1, 'Book a Tour', '/history#tickets', NULL, NULL),
(484, 170, 'history_detail_location', 'Information about Location', '{\"display_address\":\"Wijde Appelaarsteeg 11G, 2011 HB · 4 min walk from Bavo Church\",\"lat\":52.382,\"lng\":4.64,\"zoom\":17}', NULL, 5, 1, NULL, NULL, NULL, NULL);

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
(2, 1, 'stripe_checkout', 325.00, 'pending', '2026-03-22 22:17:49'),
(3, 2, 'stripe_checkout', 12.50, 'failed', '2026-03-26 11:12:49'),
(4, 4, 'stripe_checkout', 60.00, 'failed', '2026-03-28 06:24:04'),
(5, 5, 'stripe_checkout', 12.50, 'pending', '2026-03-31 14:30:37'),
(6, 6, 'stripe_checkout', 78.00, 'pending', '2026-04-01 11:48:25'),
(7, 6, 'stripe_checkout', 78.00, 'pending', '2026-04-01 11:48:40'),
(8, 6, 'stripe_checkout', 78.00, 'pending', '2026-04-01 11:48:48'),
(9, 7, 'stripe_checkout', 30.00, 'pending', '2026-04-07 18:48:05'),
(10, 8, 'stripe_checkout', 10.00, 'failed', '2026-04-07 18:52:47'),
(11, 9, 'stripe_checkout', 60.00, 'pending', '2026-04-07 19:00:15'),
(12, 10, 'stripe_checkout', 12.50, 'successful', '2026-04-07 19:02:22'),
(13, 11, 'stripe_checkout', 12.50, 'successful', '2026-04-07 19:53:49'),
(14, 12, 'stripe_checkout', 12.50, 'successful', '2026-04-07 19:58:02'),
(15, 13, 'stripe_checkout', 12.50, 'successful', '2026-04-07 21:02:55'),
(16, 14, 'stripe_checkout', 155.00, 'pending', '2026-04-08 16:00:11');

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
(20260322123000, 'AddOrderPipelineSupport', '2026-03-22 09:20:36', '2026-03-22 09:20:37', 0),
(20260323110000, 'AddPendingPasswordChangeColumns', '2026-04-01 12:16:03', '2026-04-01 12:16:03', 0),
(20260401183000, 'DropFestivalPassButtonUrl', '2026-04-01 12:16:03', '2026-04-01 12:16:04', 0),
(20260407200000, 'SplitCartFromPendingOrders', '2026-04-07 21:02:02', '2026-04-07 21:02:02', 0);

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
(45, 10, 10, NULL, NULL, '2026-07-23', '19:00:00', '20:15:00', 'NL', 140, 139, 'Recommended age: 16+. Recording podcast with audience.', '2026-03-19 14:29:29'),
(47, 11, 11, NULL, NULL, '2026-07-23', '20:30:00', '21:45:00', 'ENG', 60, 60, 'Recommended age: 16+. Stories with impact.', '2026-03-19 14:32:56'),
(48, 12, 12, NULL, NULL, '2026-07-24', '16:00:00', '17:00:00', 'NL', 45, 45, 'Recommended age: 10+. Stories for the whole family.', '2026-03-19 14:32:56'),
(49, 13, 9, NULL, NULL, '2026-07-24', '19:00:00', '20:30:00', 'NL', 80, 78, 'Recommended age: 12+. Best of storytelling competition.', '2026-03-19 14:32:56'),
(50, 14, 11, NULL, NULL, '2026-07-24', '19:00:00', '20:15:00', 'NL', 60, 60, 'Recommended age: 16+. Stories with impact.', '2026-03-19 14:32:56'),
(51, 15, 10, NULL, NULL, '2026-07-24', '20:30:00', '21:45:00', 'ENG', 140, 139, 'Recommended age: 16+. Recording podcast with audience.', '2026-03-19 14:32:56'),
(52, 16, 13, NULL, NULL, '2026-07-25', '10:00:00', '11:00:00', 'NL', 120, 120, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(53, 17, 13, NULL, NULL, '2026-07-25', '15:00:00', '16:00:00', 'ENG', 120, 116, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(54, 18, 10, NULL, NULL, '2026-07-25', '14:00:00', '15:15:00', 'NL', 140, 140, 'Recommended age: 12+. Recording podcast with audience.', '2026-03-19 14:32:56'),
(55, 19, 12, NULL, NULL, '2026-07-25', '13:00:00', '14:30:00', 'NL', 45, 45, 'Recommended age: 12+. Stories with impact.', '2026-03-19 14:32:56'),
(56, 17, 13, NULL, NULL, '2026-07-26', '10:00:00', '11:00:00', 'ENG', 120, 120, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(57, 16, 13, NULL, NULL, '2026-07-26', '15:00:00', '16:00:00', 'NL', 120, 120, 'Recommended age: 2-102. Stories for the whole family.', '2026-03-19 14:32:56'),
(58, 20, 12, NULL, NULL, '2026-07-26', '13:00:00', '14:30:00', 'ENG', 45, 45, 'Recommended age: 12+. Stories with impact.', '2026-03-19 14:32:56'),
(59, 21, 9, NULL, NULL, '2026-07-26', '16:00:00', '17:30:00', 'ENG', 80, 80, 'Recommended age: 12+. Best of storytelling competition.', '2026-03-19 14:32:56'),
(67, 39, 14, NULL, NULL, '2026-07-24', '20:00:00', '02:00:00', 'ENG', 1500, 1500, 'Friday dance event', '2026-03-11 18:11:53'),
(68, 40, 15, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 199, 'Friday club session', '2026-03-11 18:15:09'),
(69, 41, 16, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(70, 42, 17, NULL, NULL, '2026-07-24', '22:00:00', '23:30:00', 'ENG', 200, 200, 'Friday club session', '2026-03-11 18:15:09'),
(71, 43, 18, NULL, NULL, '2026-07-25', '22:00:00', '23:30:00', 'ENG', 300, 300, 'Saturday dance event', '2026-03-11 18:15:09'),
(72, 44, 19, NULL, NULL, '2026-07-25', '14:00:00', '23:00:00', 'ENG', 2000, 2000, 'Saturday multi-DJ event', '2026-03-11 18:15:09'),
(74, 46, 20, NULL, NULL, '2026-07-23', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(75, 46, 20, NULL, NULL, '2026-07-23', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(76, 46, 20, NULL, NULL, '2026-07-23', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(77, 46, 20, NULL, NULL, '2026-07-23', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(78, 46, 20, NULL, NULL, '2026-07-23', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(79, 46, 20, NULL, NULL, '2026-07-23', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(80, 46, 20, NULL, NULL, '2026-07-24', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(81, 46, 20, NULL, NULL, '2026-07-24', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(82, 46, 20, NULL, NULL, '2026-07-24', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(83, 46, 20, NULL, NULL, '2026-07-24', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(84, 46, 20, NULL, NULL, '2026-07-24', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(85, 46, 20, NULL, NULL, '2026-07-24', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(86, 46, 20, NULL, NULL, '2026-07-25', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(87, 46, 20, NULL, NULL, '2026-07-25', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(88, 46, 20, NULL, NULL, '2026-07-25', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(89, 46, 20, NULL, NULL, '2026-07-25', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(90, 46, 20, NULL, NULL, '2026-07-25', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(91, 46, 20, NULL, NULL, '2026-07-25', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(92, 46, 20, NULL, NULL, '2026-07-26', '10:00:00', '12:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(93, 46, 20, NULL, NULL, '2026-07-26', '13:00:00', '15:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(94, 46, 20, NULL, NULL, '2026-07-26', '16:00:00', '18:30:00', 'English', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(95, 46, 20, NULL, NULL, '2026-07-26', '10:00:00', '12:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(96, 46, 20, NULL, NULL, '2026-07-26', '13:00:00', '15:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(97, 46, 20, NULL, NULL, '2026-07-26', '16:00:00', '18:30:00', 'Dutch', 12, 12, 'Walking tour', '2026-03-25 01:54:24'),
(100, 50, 28, NULL, NULL, '2026-06-04', '22:42:00', '23:44:00', NULL, 3, 2, NULL, '2026-03-27 21:45:09'),
(101, 52, 10, NULL, NULL, '2026-07-24', '11:54:00', '13:56:00', 'ENG', 8, 4, 'where foodf meet eater', '2026-03-28 11:05:56'),
(102, 53, 11, NULL, NULL, '2026-07-23', '13:15:00', '14:18:00', 'ENG', 8, 4, NULL, '2026-03-28 11:17:14'),
(103, 54, 6, NULL, NULL, '2026-07-23', '12:24:00', '14:24:00', 'NL', 5, 2, 'historuy of haarlem', '2026-03-28 11:25:24'),
(104, 56, 5, NULL, NULL, '2026-07-23', '11:38:00', '13:38:00', 'ENG', 11, 11, 'remarks', '2026-03-29 09:39:19'),
(105, 57, 5, NULL, NULL, '2026-07-23', '15:11:00', '17:12:00', NULL, 7, 7, NULL, '2026-03-29 11:12:32'),
(106, 58, 24, NULL, NULL, '2026-07-23', '13:40:00', '16:40:00', 'English', 45, 45, 'no remarks', '2026-04-01 11:41:22');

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
(98, 30),
(106, 30),
(68, 31),
(73, 31),
(71, 32),
(72, 32),
(69, 33),
(72, 33),
(106, 33),
(98, 34),
(98, 35),
(105, 36);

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

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `order_item_id`, `user_id`, `session_id`, `festival_pass_id`, `ticket_code`, `qr_token_hash`, `status`, `scanned_at`, `scanned_by_user_id`, `created_at`) VALUES
(1, 15, 1, 49, NULL, 'HF-10-D8FA86B9', '8f01acb8958536c464db4d3e50f928429654f014e2bae18de277bdf87dfb5f1a', 'valid', NULL, NULL, '2026-04-07 19:02:50'),
(2, 16, 1, 51, NULL, 'HF-11-2925C80F', '408a989620d9a2aec0dee0d0e82ac74b5bd583eb82441243072af595f3ff204d', 'valid', NULL, NULL, '2026-04-07 19:54:11'),
(3, 17, 1, 49, NULL, 'HF-12-CCCFE2B6', '96aee470dd6d9f18205e570551140ec3ef6113e8dc07553377fa4a30a8e558bd', 'valid', NULL, NULL, '2026-04-07 20:04:02'),
(4, 18, 1, 45, NULL, 'HF-13-132E965B', 'ff25cbb21e27763855794ebbe09a4c8872bed02b7e27642dc82c3d1ae90c459b', 'valid', NULL, NULL, '2026-04-07 21:03:17');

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
(101, 67, 1, 75.00, 0.00),
(102, 68, 1, 60.00, 0.00),
(103, 69, 1, 60.00, 0.00),
(104, 70, 1, 60.00, 0.00),
(105, 71, 1, 60.00, 0.00),
(106, 72, 1, 110.00, 0.00),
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
(184, 100, 1, 9.00, 0.00),
(185, 74, 4, 60.00, 0.00),
(186, 74, 1, 17.50, 0.00),
(187, 77, 4, 60.00, 0.00),
(188, 77, 1, 17.50, 0.00),
(189, 75, 4, 60.00, 0.00),
(190, 75, 1, 17.50, 0.00),
(191, 78, 4, 60.00, 0.00),
(192, 78, 1, 17.50, 0.00),
(193, 76, 4, 60.00, 0.00),
(194, 76, 1, 17.50, 0.00),
(195, 79, 4, 60.00, 0.00),
(196, 79, 1, 17.50, 0.00),
(197, 80, 4, 60.00, 0.00),
(198, 80, 1, 17.50, 0.00),
(199, 83, 4, 60.00, 0.00),
(200, 83, 1, 17.50, 0.00),
(201, 81, 4, 60.00, 0.00),
(202, 81, 1, 17.50, 0.00),
(203, 84, 4, 60.00, 0.00),
(204, 84, 1, 17.50, 0.00),
(205, 82, 4, 60.00, 0.00),
(206, 82, 1, 17.50, 0.00),
(207, 85, 4, 60.00, 0.00),
(208, 85, 1, 17.50, 0.00),
(209, 86, 4, 60.00, 0.00),
(210, 86, 1, 17.50, 0.00),
(211, 89, 4, 60.00, 0.00),
(212, 89, 1, 17.50, 0.00),
(213, 87, 4, 60.00, 0.00),
(214, 87, 1, 17.50, 0.00),
(215, 90, 4, 60.00, 0.00),
(216, 90, 1, 17.50, 0.00),
(217, 88, 4, 60.00, 0.00),
(218, 88, 1, 17.50, 0.00),
(219, 91, 4, 60.00, 0.00),
(220, 91, 1, 17.50, 0.00),
(221, 92, 4, 60.00, 0.00),
(222, 92, 1, 17.50, 0.00),
(223, 95, 4, 60.00, 0.00),
(224, 95, 1, 17.50, 0.00),
(225, 93, 4, 60.00, 0.00),
(226, 93, 1, 17.50, 0.00),
(227, 96, 4, 60.00, 0.00),
(228, 96, 1, 17.50, 0.00),
(229, 94, 4, 60.00, 0.00),
(230, 94, 1, 17.50, 0.00),
(231, 97, 4, 60.00, 0.00),
(232, 97, 1, 17.50, 0.00),
(234, 1, 2, 17.50, 0.00),
(235, 1, 1, 35.00, 0.00),
(236, 1, 3, 10.00, 0.00),
(237, 2, 2, 17.50, 0.00),
(238, 2, 1, 35.00, 0.00),
(239, 2, 3, 10.00, 0.00),
(240, 3, 2, 17.50, 0.00),
(241, 3, 1, 35.00, 0.00),
(242, 3, 3, 10.00, 0.00),
(243, 101, 3, 10.00, 0.00),
(246, 102, 1, 0.00, 0.00),
(247, 102, 3, 0.00, 0.00),
(249, 103, 1, 9.00, 0.00),
(250, 104, 1, 78.00, 0.00),
(251, 105, 1, 6.00, 0.00),
(254, 39, 1, 15.00, 0.00),
(255, 38, 1, 15.00, 0.00),
(256, 106, 1, 76.00, 0.00),
(257, 21, 1, 15.00, 0.00),
(258, 22, 1, 0.00, 0.00);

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
  `email_verify_expires_at` datetime DEFAULT NULL,
  `pending_password_hash` varchar(255) DEFAULT NULL,
  `pending_password_token_hash` char(64) DEFAULT NULL,
  `pending_password_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `name`, `username`, `email`, `password_hash`, `phone`, `address`, `profile_image_path`, `reset_token_hash`, `reset_expires_at`, `created_at`, `email_verified_at`, `email_verify_token_hash`, `email_verify_expires_at`, `pending_password_hash`, `pending_password_token_hash`, `pending_password_expires_at`) VALUES
(1, 'admin', 'Odunayo Ajakaye', 'odunayoajakaye00', 'odunayoajakaye00@gmail.com', '$2y$12$LQUldirJIbahapb5nNZFZuSMDecdTLF/jSmfyA4UKh0T8IICqq6ii', '0685508980', 'Lakkade 156', '/uploads/profile-1-4ddde2a45867ab28.png', '4f378370b1d98a7d1e17cb69c12afbcd78c0b1ff44142221a31ac8ec2983685d', '2026-03-22 10:40:58', '2026-02-11 20:28:09', '2026-02-11 20:28:47', NULL, NULL, NULL, NULL, NULL),
(2, 'visitor', 'Nikita Bratus', 'nikita', 'nikita@gmail.com', '$2y$12$rVWlPMLfyWnYEPkJrAFS5.QSIPUVW4HmlqrwX0cAIe9H.ZtojLgUa', '0987458575', 'kiki 66', NULL, NULL, NULL, '2026-02-11 21:02:56', '2026-02-11 21:02:56', NULL, NULL, NULL, NULL, NULL),
(3, 'admin', 'Kawtar Goodwill', 'goodwill', 'goodwill@gmail.com', '$2y$12$ml9/4f9wViqUetCK5vVKxupOqjfZ0msT6oF3zi2j3/6htKtfoEmEO', '98587767676576', 'kiki 78', NULL, NULL, NULL, '2026-02-11 21:04:00', '2026-02-11 21:04:00', NULL, NULL, NULL, NULL, NULL),
(4, 'visitor', 'Zakhar Zikary', 'zakhar', 'zakhar@gmail.com', '$2y$12$LJIKoJzVJA2gcTpTGALBeu5Ovd7qI1XT9yilJdd.sYdOwkAMH6dwi', '9876554444343', 'lalaland 66', NULL, NULL, NULL, '2026-02-11 21:05:13', '2026-02-11 21:05:13', NULL, NULL, NULL, NULL, NULL),
(5, 'visitor', 'Kosisochukwu Ibadun', '733639', '733639@student.inholland.nl', '$2y$12$HU.mDMP889/gOWWSgnvM4urnYa1EG9lCvKot1Dc/JNnycAzBv5mHC', '0976455646464', 'lalaland 76', NULL, NULL, NULL, '2026-02-11 21:06:31', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'visitor', 'Kawtar sk', 'kawtar', 'sadikkawtar43@gmail.com', '$2y$12$EqGUz82u7hDc5zolBCU02O1xXn7q0fPnqG9VkHWp7opTW/gm.vDjq', '+212661458138', 'casa', '/uploads/profile-6-d1c5e91c06d605ff.jpg', NULL, NULL, '2026-03-23 12:23:40', '2026-03-23 12:23:57', NULL, NULL, NULL, NULL, NULL);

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
  ADD KEY `idx_email_verify_expires_at` (`email_verify_expires_at`),
  ADD KEY `idx_pending_password_token_hash` (`pending_password_token_hash`),
  ADD KEY `idx_pending_password_expires_at` (`pending_password_expires_at`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `artist_albums`
--
ALTER TABLE `artist_albums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `artist_media`
--
ALTER TABLE `artist_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=258;

--
-- AUTO_INCREMENT for table `artist_stats`
--
ALTER TABLE `artist_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `chefs`
--
ALTER TABLE `chefs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cms_page_definitions`
--
ALTER TABLE `cms_page_definitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `cuisines`
--
ALTER TABLE `cuisines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `event_types`
--
ALTER TABLE `event_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `festival_passes`
--
ALTER TABLE `festival_passes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `halls`
--
ALTER TABLE `halls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=305;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=490;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=260;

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
