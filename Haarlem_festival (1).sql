-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3306
-- Generation Time: Feb 26, 2026 at 09:17 PM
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
-- Table structure for table `cms_fields`
--

CREATE TABLE `cms_fields` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `field_key` varchar(80) NOT NULL,
  `field_label` varchar(120) DEFAULT NULL,
  `field_type` enum('text','html','url','number','boolean','media') NOT NULL DEFAULT 'text',
  `text_value` mediumtext DEFAULT NULL,
  `number_value` decimal(12,2) DEFAULT NULL,
  `boolean_value` tinyint(1) DEFAULT NULL,
  `media_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cms_fields`
--

INSERT INTO `cms_fields` (`id`, `section_id`, `field_key`, `field_label`, `field_type`, `text_value`, `number_value`, `boolean_value`, `media_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'title', 'Hero Title', 'text', 'STORIES', NULL, NULL, NULL, '2026-02-25 16:49:47', '2026-02-25 17:28:21'),
(2, 1, 'subtitle', 'Hero Subtitle', 'text', 'As the Festival reveals, Haarlem becomes a book of living tales. Stories unfold in theaters, cafes, and unexpected corners.', NULL, NULL, NULL, '2026-02-25 16:49:47', '2026-02-25 17:28:21'),
(3, 1, 'hero_image', 'Hero Image', 'media', NULL, NULL, NULL, 1, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(4, 2, 'body', 'Intro Body', 'html', '<p>Every street has a memory. Every stage has a voice.</p>', NULL, NULL, NULL, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(5, 3, 'button_label', 'CTA Button', 'text', 'Open Story CMS', NULL, NULL, NULL, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(6, 3, 'button_href', 'CTA Link', 'url', '/admin/story', NULL, NULL, NULL, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(7, 3, 'is_featured', 'Is Featured', 'boolean', NULL, NULL, 1, NULL, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(8, 4, 'title', 'Highlights Title', 'text', 'Story Highlights', NULL, NULL, NULL, '2026-02-25 17:25:30', '2026-02-25 17:28:21'),
(9, 4, 'filters_label', 'Filters Label', 'text', 'Filters', NULL, NULL, NULL, '2026-02-25 17:25:30', '2026-02-25 17:28:21'),
(10, 4, 'filters_csv', 'Filters CSV', 'text', 'All,Dutch,English,Thursday,Friday,Saturday,Sunday,Age 2+', NULL, NULL, NULL, '2026-02-25 17:25:30', '2026-02-25 17:28:21'),
(11, 4, 'cards_json', 'Story Cards JSON', 'text', '[{\"title\": \"Winnie de Poeh (4+)\", \"meta\": \"Thursday • 4+ • NL\", \"price\": \"€6\", \"time\": \"16:00-17:00\", \"location\": \"Verhalenhuis Haarlem\", \"image\": \"https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Omdenken Podcast\", \"meta\": \"Thursday • 16+ • NL\", \"price\": \"€12.5\", \"time\": \"19:00-20:15\", \"location\": \"De Schuur\", \"image\": \"https://images.unsplash.com/photo-1478737270239-2f02b77fc618?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"The story of Buurderij Haarlem\", \"meta\": \"Thursday • 16+ • ENG\", \"price\": \"Pay as you like\", \"time\": \"20:30-21:45\", \"location\": \"Kweekcafé\", \"image\": \"https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Corrie voor kinderen\", \"meta\": \"Friday • 10+ • NL\", \"price\": \"Pay as you like\", \"time\": \"16:00-17:00\", \"location\": \"Corrie ten Boom huis\", \"image\": \"https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Winnaars van verhalenvertel wedstrijd\", \"meta\": \"Friday • 12+ • NL\", \"price\": \"€12.5\", \"time\": \"19:00-20:30\", \"location\": \"Verhalenhuis Haarlem\", \"image\": \"https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Het verhaal van de Oeserzwammerij\", \"meta\": \"Friday • 16+ • NL\", \"price\": \"Pay as you like\", \"time\": \"19:00-20:15\", \"location\": \"Kweekcafé\", \"image\": \"https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Flip Thinking Podcast\", \"meta\": \"Friday • 16+ • ENG\", \"price\": \"€12.5\", \"time\": \"20:30-21:45\", \"location\": \"De Schuur\", \"image\": \"https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Meneer Anansi\", \"meta\": \"Saturday • 2-102 • NL\", \"price\": \"€10\", \"time\": \"10:00-11:00\", \"location\": \"Theater Elswout\", \"image\": \"https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Mister Anansi\", \"meta\": \"Saturday • 2-102 • ENG\", \"price\": \"€10\", \"time\": \"15:00-16:00\", \"location\": \"Theater Elswout\", \"image\": \"https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Podcastlast Haarlem Special\", \"meta\": \"Saturday • 12+ • NL\", \"price\": \"€12.5\", \"time\": \"14:00-15:15\", \"location\": \"De Schuur\", \"image\": \"https://images.unsplash.com/photo-1478737270239-2f02b77fc618?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"De geschiedenis van familie ten Boom\", \"meta\": \"Saturday • 12+ • NL\", \"price\": \"Pay as you like\", \"time\": \"13:00-14:30\", \"location\": \"Corrie ten Boom huis\", \"image\": \"https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Mister Anansi\", \"meta\": \"Sunday • 2-102 • ENG\", \"price\": \"€10\", \"time\": \"10:00-11:00\", \"location\": \"Theater Elswout\", \"image\": \"https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Meneer Anansi\", \"meta\": \"Sunday • 2-102 • NL\", \"price\": \"€10\", \"time\": \"15:00-16:00\", \"location\": \"Theater Elswout\", \"image\": \"https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"The history of the Ten Boom Family\", \"meta\": \"Sunday • 12+ • ENG\", \"price\": \"Pay as you like\", \"time\": \"13:00-14:30\", \"location\": \"Corrie ten Boom huis\", \"image\": \"https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}, {\"title\": \"Winners of story telling competition\", \"meta\": \"Sunday • 12+ • ENG\", \"price\": \"€12.5\", \"time\": \"16:00-17:30\", \"location\": \"Verhalenhuis Haarlem\", \"image\": \"https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=900&q=80\", \"href\": \"/events/stories/detail\"}]', NULL, NULL, NULL, '2026-02-25 17:25:30', '2026-02-25 17:28:21'),
(12, 1, 'eyebrow', '', 'text', 'TELLING', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 19:35:20'),
(13, 1, 'subline', 'Hero Subline', 'text', 'IN HAARLEM', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(14, 1, 'background_image_url', 'Hero Background Image URL', 'text', 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1800&q=80', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(17, 5, 'chip_label', 'About Chip Label', 'text', 'About', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(18, 5, 'title', 'About Title', 'text', 'Haarlem, <span>TOLD</span> live.', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(19, 5, 'paragraph_one', 'About Paragraph One', 'text', 'Stories in Haarlem lets you explore the city by listening. During the festival weekend, spoken tales, children\'s stories, live podcasts, and local impact sessions unfold across intimate rooms and cultural stages all around Haarlem.', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(20, 5, 'paragraph_two', 'About Paragraph Two', 'text', 'Events run in Dutch and English with options for different ages. Some sessions are pay-as-you-like: reserve a seat, then contribute what you can to keep storytelling accessible for everyone.', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(21, 5, 'main_image_url', 'About Main Image URL', 'text', 'https://images.unsplash.com/photo-1516307365426-bea591f05011?auto=format&fit=crop&w=900&q=80', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(22, 5, 'main_image_caption', 'About Main Image Caption', 'text', 'The city as a stage', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(23, 5, 'button_label', 'About Button Label', 'text', 'View story highlights', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(24, 5, 'button_href', 'About Button Href', 'text', '/events/stories/detail', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(25, 5, 'gallery_image_1_url', 'Gallery Image 1 URL', 'text', 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=700&q=80', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(26, 5, 'gallery_image_2_url', 'Gallery Image 2 URL', 'text', 'https://images.unsplash.com/photo-1515169067865-5387ec356754?auto=format&fit=crop&w=700&q=80', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(27, 5, 'gallery_image_3_url', 'Gallery Image 3 URL', 'text', 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=700&q=80', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(28, 5, 'gallery_image_4_url', 'Gallery Image 4 URL', 'text', 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=700&q=80', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(29, 5, 'expect_title', 'Expect Title', 'text', 'WHAT TO EXPECT', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(30, 5, 'expect_body', 'Expect Body', 'text', 'At Stories in Haarlem, every performance opens a door into a new world. Across story venues, theaters, cafes, and cultural spaces, storytellers share tales shaped by history, humor, imagination, and personal experience.', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(31, 5, 'budget_title', 'Budget Title', 'text', 'BUDGET FRIENDLY', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(32, 5, 'budget_body', 'Budget Body', 'text', 'People with the HaarlemPas will get a 25% discount on entry fees of the Stories in Haarlem events.', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(37, 6, 'title', 'Promo Title', 'text', 'HUNGRY before the event?', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(38, 6, 'body', 'Promo Body', 'text', 'Some activities are priced as pay as you like. We aim to keep these activities as accessible as possible so that everyone has the opportunity to participate. Visitors can donate based on how they valued the experience. Reservation is required to guarantee entry.', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(39, 6, 'button_label', 'Promo Button Label', 'text', 'Find restaurants nearby', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(40, 6, 'button_href', 'Promo Button Href', 'text', '/yummy', NULL, NULL, NULL, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(41, 7, 'back_label', 'Detail back label', 'text', 'Back', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(42, 7, 'back_href', 'Detail back href', 'text', '/events/stories', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(43, 7, 'title', 'Detail hero title', 'text', 'Winnie the Pooh – Hundred Acre Tales', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(44, 7, 'paragraph_one', 'Detail paragraph one', 'text', 'Winnie the Pooh brings a beloved classic to Haarlem: A.A. Milne\'s gentle bear from the Hundred Acre Wood. With Christopher Robin by, the woods feel safe and full of wonder.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(45, 7, 'paragraph_two', 'Detail paragraph two', 'text', 'In this family performance, Pooh, Piglet, Eeyore and Tigger guide the audience through small adventures full of warmth, simple humor and honey-sweet surprises.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(46, 7, 'paragraph_three', 'Detail paragraph three', 'text', 'Children follow the playful voices, songs and cozy moments, while adults notice the quiet themes of friendship, patience and finding courage in everyday worries.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(47, 7, 'image_url', 'Detail hero image URL', 'text', '/assets/media/festival_hero.jpg', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(48, 7, 'image_caption', 'Detail hero image caption', 'text', 'Pooh performing', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(49, 7, 'reserve_label', 'Detail reserve button label', 'text', 'Reserve your seat', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(50, 7, 'reserve_href', 'Detail reserve button href', 'text', '/events/stories', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(51, 8, 'title', 'Detail left info title', 'text', 'Tickets & More Informations', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(52, 8, 'body', 'Detail left info body', 'text', 'Language: Dutch\r\nTicket price: €6 per person.\r\nPeople with the HaarlemPas get 25% discount on Stories in Haarlem events.\r\nBest for age 4+ children can easily follow the show and enjoy the curated atmosphere.\r\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord\r\nArrive 10–15 minutes early to settle in and choose a good seat.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(53, 8, 'note', 'Detail left info note', 'text', 'Reservation is recommended choose a time slot in the schedule below.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(54, 9, 'title', 'Detail right info title', 'text', 'Career Highlights', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(55, 9, 'body', 'Detail right info body', 'text', 'Debuted in Milne\'s Winnie-the-Pooh (1926) and quickly became a beloved classic of children\'s literature.\r\nReached a truly global audience: translated into 50+ languages.\r\nA storybook legend brought to life for stage audiences.\r\nFrequently used in school and early-learning settings to support language, listening and imagination.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(56, 10, 'highlights_title', 'Detail highlights title', 'text', 'Story Highlights', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(57, 10, 'gallery_title', 'Detail gallery title', 'text', 'Gallery', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(58, 11, 'left_image_url', 'Detail media left image', 'text', '/assets/media/festival_music.jpg', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(59, 11, 'left_image_caption', 'Detail media left caption', 'text', 'Listen to a preview from previous show', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(60, 11, 'right_image_url', 'Detail media right image', 'text', '/assets/media/festival_city.jpg', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(61, 11, 'right_image_caption', 'Detail media right caption', 'text', 'Schedule during the festival', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(62, 11, 'preview_title', 'Detail preview title', 'text', 'Winnie De Pooh ground breaking Performance', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(63, 11, 'preview_meta', 'Detail preview meta', 'text', '30 seconds • Family-friendly • Great for first-time listeners', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(64, 11, 'preview_tip_primary', 'Detail preview tip primary', 'text', 'Ready to book?', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(65, 11, 'preview_tip_secondary', 'Detail preview tip secondary', 'text', 'Open the schedule and reserve seats for your preferred language.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(66, 11, 'schedule_intro', 'Detail schedule intro', 'text', 'Winnie de Pooh (4+) • Verhalenhuis Haarlem • Dutch (NL) • €6', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(67, 11, 'schedule_day', 'Detail schedule day', 'text', 'THU', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(68, 11, 'schedule_time', 'Detail schedule time', 'text', '16:00–17:00', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(69, 11, 'schedule_show', 'Detail schedule show', 'text', 'Winnie de Pooh (4+) — Verhalenhuis', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(70, 11, 'schedule_lang', 'Detail schedule language', 'text', 'NL', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(71, 11, 'schedule_price', 'Detail schedule price', 'text', '€6 p.p', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(72, 11, 'schedule_note', 'Detail schedule note', 'text', 'This performance is designed for ikiku: toddlers, school-age children and adults can enjoy it together.\r\nStories are lively but not scary; if your child is around 5 years or older they\'ll follow everything easily.', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:59:24'),
(73, 12, 'cards_json', 'Detail highlight cards JSON', 'text', '[{\"title\":\"Pooh and the Honey Tree\",\"body\":\"Pooh\'s honey craving becomes a sticky beehive adventure, but his clever plan goes hilariously off-track.\",\"image\":\"/assets/media/festival_food.jpg\"},{\"title\":\"Winnie The Ice Man\",\"body\":\"Just like the Icelandic bears, Winnie the Bear brings his icy self into the performance with jokes and winter weather.\",\"image\":\"/assets/media/festival_kids.jpg\"},{\"title\":\"Eeyore\'s Lost Tail\",\"body\":\"When Eeyore\'s tail disappears, the Hundred Acre Wood team up to find it.\",\"image\":\"/assets/media/festival_team.jpg\"}]', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(74, 13, 'images_json', 'Detail gallery images JSON', 'text', '[{\"image\":\"/assets/media/festival_food.jpg\",\"caption\":\"Pooh on a bridge\"},{\"image\":\"/assets/media/festival_kids.jpg\",\"caption\":\"Pooh performing on stage\"},{\"image\":\"/assets/media/festival_team.jpg\",\"caption\":\"Pooh & friends after show\"}]', NULL, NULL, NULL, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(75, 14, 'hero_image_path', 'Hero image path', 'text', '/uploads/7a3e82192e3f576a5a23f06a726a2746.jpg', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(76, 14, 'hero_kicker', 'Hero kicker', 'text', 'THE', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(77, 14, 'hero_title', 'Hero title', 'text', 'HAARLEM', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(78, 14, 'hero_subtitle', 'Hero subtitle', 'text', 'FESTIVAL', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(79, 15, 'stats_days', 'Stats days', 'number', NULL, 7.00, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(80, 15, 'stats_event_count', 'Stats event count', 'number', NULL, 9.00, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(81, 15, 'stats_venue_count_label', 'Stats venue label', 'text', '20+', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(82, 15, 'stats_image_left_path', 'Stats image left', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(83, 15, 'stats_image_right_path', 'Stats image right', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(84, 16, 'about_kicker', 'About kicker', 'text', 'About', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(85, 16, 'about_title', 'About title', 'text', 'Experience THE FESTIVAL in haarlem with best djs and all farmers dancing to a sweet tone', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(86, 16, 'about_body_html', 'About body html', 'html', 'It is a thing for the chief', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(87, 17, 'explore_kicker', 'Explore kicker', 'text', 'Explore', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(88, 17, 'explore_title', 'Explore title', 'text', 'EXPLORE THE CITY SPEAKSKKKKKKKKKKKKKKKKKKKK', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(89, 17, 'explore_body_html', 'Explore body html', 'html', 'This project was an individual project where I worked alone to develope a basic quiz application Using Java and json, to step up my java skills.\r\n\r\nThis project was an agile project where we worked in teams of five, using an iterative approach to design and develop a restaurant ordering system. The team had sprint review every 2 weeks to measure our progress and offer deliverables to the product owner and receive feedbacks from the scrum master. Again i took the lead during this project and ensured that deadlines are met and requirements are followed. This project was developed in C# using MVC structure with Azure databases.', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(90, 17, 'explore_btn_label', 'Explore button label', 'text', 'Explore the locations', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(91, 17, 'explore_btn_href', 'Explore button href', 'url', '#', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(92, 18, 'explore_tile_a_mode', 'Explore tile A mode', 'text', 'image', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(93, 18, 'explore_tile_a_text', 'Explore tile A text', 'text', 'flying dockey', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(94, 18, 'explore_tile_a_image_path', 'Explore tile A image', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(95, 18, 'explore_tile_b_mode', 'Explore tile B mode', 'text', 'image', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(96, 18, 'explore_tile_b_text', 'Explore tile B text', 'text', 'running cow', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(97, 18, 'explore_tile_b_image_path', 'Explore tile B image', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(98, 18, 'explore_tile_c_mode', 'Explore tile C mode', 'text', 'image', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(99, 18, 'explore_tile_c_text', 'Explore tile C text', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(100, 18, 'explore_tile_c_image_path', 'Explore tile C image', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(101, 18, 'explore_tile_d_mode', 'Explore tile D mode', 'text', 'image', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(102, 18, 'explore_tile_d_text', 'Explore tile D text', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(103, 18, 'explore_tile_d_image_path', 'Explore tile D image', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(104, 19, 'history_image_path', 'History image path', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(105, 19, 'history_kicker', 'History kicker', 'text', 'Explore', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(106, 19, 'history_title', 'History title', 'text', 'Step Into Haarlem’s Rich Past', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(107, 19, 'history_body_html', 'History body html', 'html', 'Haarlem’s charm isn’t just in its canals and architecture—it’s in the stories that shaped the city. Over the centuries, Haarlem grew into a hub of art, printing, trade, and craftsmanship, attracting creators and curious minds from across the region.\r\nThe Haarlem Festival is a modern tribute to that legacy. We use historic venues and iconic locations as backdrops for music, food, art, and late-night experiences—so every performance feels connected to the city around it. Come explore the past, and leave with new memories.\r\n\r\nIf you want it to feel more authentic, tell me: is your festival set in modern Haarlem, and do you want references to things like the Grote Markt, Sint-Bavokerk, Teylers Museum, windmills, or the Frans Hals vibe?', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(108, 19, 'history_btn_label', 'History button label', 'text', 'Explore History', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(109, 19, 'history_btn_href', 'History button href', 'url', '#', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(110, 20, 'stories_image_path', 'Stories image path', 'text', '/uploads/1c753b5a95c85d5f6d3830fcaca72ab1.jpg', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(111, 20, 'stories_kicker', 'Stories kicker', 'text', 'Explore Story', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(112, 20, 'stories_title', 'Stories title', 'text', 'Hear the City Speak', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(113, 20, 'stories_body_html', 'Stories body html', 'html', 'Follow the lights, the laughter, and the music—and you’ll find the stories in between. A shared table, a late-night beat, a hidden courtyard performance. Haarlem Festival is full of moments worth telling. Come collect yours.\r\n\r\nIf you meant “Stories” as in user testimonials or blog posts, tell me which one and I’ll write it in that exact style.', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(114, 20, 'stories_btn_label', 'Stories button label', 'text', 'Discover Stories', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(115, 20, 'stories_btn_href', 'Stories button href', 'url', '/', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(116, 21, 'promo_jazz_tag', 'Promo jazz tag', 'text', 'Explore Jazz', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(117, 21, 'promo_jazz_title', 'Promo jazz title', 'text', 'Haarlem Jazz', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(118, 21, 'promo_jazz_body', 'Promo jazz body', 'text', 'Welcome to Haarlem Jazz — where the city’s streets glow after dark and every corner carries a new sound. From smooth swing and soulful blues to modern grooves, Haarlem Jazz brings together local talent and special guests for nights filled with rhythm, energy, and atmosphere.  Step inside intimate venues, follow the music through the city, and discover performances that feel close, warm, and unforgettable. Whether you’re a lifelong jazz lover or just curious to explore, this is your invitation to sit back, feel the vibe, and let the jazz lead the night.', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(119, 21, 'promo_jazz_image_path', 'Promo jazz image', 'text', '/uploads/d9f33d9e8ec592b26c2ef5624d9d20f5.jpg', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(120, 21, 'promo_jazz_btn_label', 'Promo jazz button label', 'text', 'Explore More', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(121, 21, 'promo_jazz_btn_href', 'Promo jazz button href', 'url', '#', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(122, 22, 'promo_late_tag', 'Promo late tag', 'text', 'Explore Dance', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(123, 22, 'promo_late_title', 'Promo late title', 'text', 'Enjoy Dance', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(124, 22, 'promo_late_body', 'Promo late body', 'text', 'Welcome to Haarlem Jazz — where the city’s streets glow after dark and every corner carries a new sound. From smooth swing and soulful blues to modern grooves, Haarlem Jazz brings together local talent and special guests for nights filled with rhythm, energy, and atmosphere.  Step inside intimate venues, follow the music through the city, and discover performances that feel close, warm, and unforgettable. Whether you’re a lifelong jazz lover or just curious to explore, this is your invitation to sit back, feel the vibe, and let the jazz lead the night.', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(125, 22, 'promo_late_image_path', 'Promo late image', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(126, 22, 'promo_late_btn_label', 'Promo late button label', 'text', 'Explore More', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(127, 22, 'promo_late_btn_href', 'Promo late button href', 'url', '#', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(128, 23, 'food_bg_word', 'Food background word', 'text', 'FOOD FOOD FOOD FOOD FOOD FOOD', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(129, 23, 'food_title', 'Food title', 'text', 'YUMMY Experience', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(130, 23, 'food_subtitle', 'Food subtitle', 'text', 'Where Haarlem comes to taste.', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(131, 23, 'food_body_html', 'Food body html', 'html', 'it is here in Haarlem you enjoy food', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(132, 23, 'food_btn_label', 'Food button label', 'text', 'Explore Restaurants', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(133, 23, 'food_btn_href', 'Food button href', 'url', '#', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(134, 23, 'food_image_left_path', 'Food image left', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(135, 23, 'food_image_right_path', 'Food image right', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(136, 24, 'locations_title', 'Locations title', 'text', 'Check locations', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(137, 24, 'locations_subtitle', 'Locations subtitle', 'text', 'Filter by Event Type', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(138, 24, 'locations_body_html', 'Locations body html', 'html', 'IT IUS A GOOD THING TO BE HERE', NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(139, 24, 'locations_map_image_path', 'Locations map image', 'text', NULL, NULL, NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 21:04:39'),
(140, 24, 'locations_filter_title', 'Locations filter title', 'text', 'Filter by Event Type', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(141, 24, 'locations_filter_help', 'Locations filter help', 'text', 'Select the types of events you\'re interested in', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(142, 24, 'locations_filter_show_all_label', 'Locations filter show all label', 'text', 'Show all events', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(143, 24, 'locations_filter_food_label', 'Locations filter food label', 'text', '🍽 Food', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(144, 24, 'locations_filter_music_label', 'Locations filter music label', 'text', '🎵 Music', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(145, 24, 'locations_filter_jazz_label', 'Locations filter jazz label', 'text', '🎷 Jazz', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(146, 24, 'locations_filter_story_label', 'Locations filter story label', 'text', '📖 Story Telling', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(147, 24, 'locations_filter_history_label', 'Locations filter history label', 'text', '🏛 History', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39'),
(148, 24, 'locations_filter_dance_label', 'Locations filter dance label', 'text', '💃 Dance', NULL, NULL, NULL, '2026-02-26 18:04:14', '2026-02-26 21:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `cms_media`
--

CREATE TABLE `cms_media` (
  `id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `width_px` int(11) DEFAULT NULL,
  `height_px` int(11) DEFAULT NULL,
  `file_size_bytes` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cms_media`
--

INSERT INTO `cms_media` (`id`, `file_path`, `mime_type`, `alt_text`, `width_px`, `height_px`, `file_size_bytes`, `created_at`) VALUES
(1, '/uploads/story-hero.jpg', 'image/jpeg', 'Story hero image', 1600, 900, 245000, '2026-02-25 16:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

CREATE TABLE `cms_pages` (
  `id` int(11) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `display_name` varchar(120) NOT NULL,
  `event_name` enum('homepage','dance','jazz','story','history','yummy') NOT NULL DEFAULT 'homepage',
  `publication_status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `updated_by_user_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `slug`, `display_name`, `event_name`, `publication_status`, `published_at`, `updated_by_user_id`, `created_at`, `updated_at`) VALUES
(1, 'story', 'Story', 'story', 'published', '2026-02-25 16:49:47', NULL, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(2, 'homepage-v2', 'Homepage V2', 'homepage', 'draft', NULL, NULL, '2026-02-26 12:49:00', '2026-02-26 12:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `cms_sections`
--

CREATE TABLE `cms_sections` (
  `id` int(11) NOT NULL,
  `page_id` int(11) NOT NULL,
  `section_key` varchar(80) NOT NULL,
  `section_title` varchar(120) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 1,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cms_sections`
--

INSERT INTO `cms_sections` (`id`, `page_id`, `section_key`, `section_title`, `display_order`, `is_enabled`, `created_at`, `updated_at`) VALUES
(1, 1, 'hero', 'Hero', 1, 1, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(2, 1, 'intro', 'Introduction', 2, 1, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(3, 1, 'cta', 'Call To Action', 3, 1, '2026-02-25 16:49:47', '2026-02-25 16:49:47'),
(4, 1, 'highlights', 'Story Highlights', 3, 1, '2026-02-25 17:25:30', '2026-02-25 17:25:30'),
(5, 1, 'about', 'About Story', 2, 1, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(6, 1, 'promo', 'Bottom Promo', 4, 1, '2026-02-25 17:28:21', '2026-02-25 17:28:21'),
(7, 1, 'detail_top', NULL, 1, 1, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(8, 1, 'detail_info_left', NULL, 1, 1, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(9, 1, 'detail_info_right', NULL, 1, 1, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(10, 1, 'detail_general', NULL, 1, 1, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(11, 1, 'detail_media', NULL, 1, 1, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(12, 1, 'detail_highlights', NULL, 1, 1, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(13, 1, 'detail_gallery', NULL, 1, 1, '2026-02-25 20:56:30', '2026-02-25 20:56:30'),
(14, 2, 'hero', 'Hero', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(15, 2, 'stats', 'Stats', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(16, 2, 'about', 'About', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(17, 2, 'explore', 'Explore', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(18, 2, 'explore_tiles', 'Explore Tiles', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(19, 2, 'history', 'History', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(20, 2, 'stories', 'Stories', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(21, 2, 'promo_jazz', 'Promo Jazz', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(22, 2, 'promo_late', 'Promo Late', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(23, 2, 'food', 'Food', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00'),
(24, 2, 'locations', 'Locations', 1, 1, '2026-02-26 12:49:00', '2026-02-26 12:49:00');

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
(20260225130000, 'CreateCmsContentTables', '2026-02-26 12:48:48', '2026-02-26 12:48:48', 0),
(20260225170000, 'CreateCoreAppTables', '2026-02-26 12:48:48', '2026-02-26 12:48:48', 0),
(20260226123000, 'BackfillHomepageV2CmsFields', '2026-02-26 12:49:00', '2026-02-26 12:49:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('admin','visitor','customer','employee') NOT NULL DEFAULT 'customer',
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
(5, 'admin', 'Kosisochukwu Ibadun', '733639@student.inholland.nl', '$2y$12$HU.mDMP889/gOWWSgnvM4urnYa1EG9lCvKot1Dc/JNnycAzBv5mHC', '0976455646464', 'lalaland 76', NULL, NULL, '2026-02-11 21:06:31', NULL, 'f1984c4a850df05c420f69e5a448236d3b19bb05d8ab0777726c4879a42a2dc2', '2026-02-12 21:22:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cms_fields`
--
ALTER TABLE `cms_fields`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cms_fields_section_key` (`section_id`,`field_key`),
  ADD KEY `idx_cms_fields_field_type` (`field_type`),
  ADD KEY `idx_cms_fields_media_id` (`media_id`);

--
-- Indexes for table `cms_media`
--
ALTER TABLE `cms_media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cms_media_file_path` (`file_path`);

--
-- Indexes for table `cms_pages`
--
ALTER TABLE `cms_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cms_pages_slug` (`slug`),
  ADD KEY `idx_cms_pages_event_name` (`event_name`),
  ADD KEY `idx_cms_pages_publication_status` (`publication_status`);

--
-- Indexes for table `cms_sections`
--
ALTER TABLE `cms_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cms_sections_page_key` (`page_id`,`section_key`),
  ADD KEY `idx_cms_sections_order` (`page_id`,`display_order`);

--
-- Indexes for table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`);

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
-- AUTO_INCREMENT for table `cms_fields`
--
ALTER TABLE `cms_fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `cms_media`
--
ALTER TABLE `cms_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cms_pages`
--
ALTER TABLE `cms_pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cms_sections`
--
ALTER TABLE `cms_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cms_fields`
--
ALTER TABLE `cms_fields`
  ADD CONSTRAINT `fk_cms_fields_media` FOREIGN KEY (`media_id`) REFERENCES `cms_media` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_cms_fields_section` FOREIGN KEY (`section_id`) REFERENCES `cms_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cms_sections`
--
ALTER TABLE `cms_sections`
  ADD CONSTRAINT `fk_cms_sections_page` FOREIGN KEY (`page_id`) REFERENCES `cms_pages` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
