-- Minimal legacy source dataset extracted from provided old schema
-- Target DB for import: Haarlem_legacy_import

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

CREATE TABLE IF NOT EXISTS event_types (
  id int(11) NOT NULL,
  name varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS events (
  id int(11) NOT NULL,
  event_type_id int(11) NOT NULL,
  title varchar(200) NOT NULL,
  slug varchar(200) NOT NULL,
  description text DEFAULT NULL,
  hero_image varchar(255) DEFAULT NULL,
  created_by int(11) NOT NULL,
  created_at datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pages (
  id int(11) NOT NULL,
  event_id int(11) DEFAULT NULL,
  event_type_id int(11) DEFAULT NULL,
  title varchar(200) DEFAULT NULL,
  slug varchar(200) DEFAULT NULL,
  created_by int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS page_sections (
  id int(11) NOT NULL,
  page_id int(11) NOT NULL,
  section_type varchar(100) NOT NULL,
  title varchar(200) DEFAULT NULL,
  content text DEFAULT NULL,
  image_url varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sessions (
  id int(11) NOT NULL,
  event_id int(11) NOT NULL,
  location_id int(11) NOT NULL,
  hall_id int(11) DEFAULT NULL,
  chef_id int(11) DEFAULT NULL,
  session_date date NOT NULL,
  start_time time NOT NULL,
  end_time time NOT NULL,
  language varchar(100) DEFAULT NULL,
  total_seats int(11) NOT NULL,
  available_seats int(11) NOT NULL,
  remarks text DEFAULT NULL,
  created_at datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ticket_prices (
  id int(11) NOT NULL,
  session_id int(11) NOT NULL,
  ticket_type_id int(11) NOT NULL,
  price decimal(10,2) NOT NULL,
  discount decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS images (
  id int(11) NOT NULL,
  event_id int(11) DEFAULT NULL,
  file_name varchar(255) NOT NULL,
  image_type varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS locations (
  id int(11) NOT NULL,
  name varchar(200) NOT NULL,
  address varchar(255) DEFAULT NULL,
  city varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cuisines (
  id int(11) NOT NULL,
  name varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS yummy_cuisines (
  cuisine_id int(11) NOT NULL,
  event_id int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

TRUNCATE TABLE event_types;
TRUNCATE TABLE events;
TRUNCATE TABLE pages;
TRUNCATE TABLE page_sections;
TRUNCATE TABLE sessions;
TRUNCATE TABLE ticket_prices;
TRUNCATE TABLE images;
TRUNCATE TABLE locations;
TRUNCATE TABLE cuisines;
TRUNCATE TABLE yummy_cuisines;

INSERT INTO event_types (id, name) VALUES
(3, 'Dance'),
(5, 'History'),
(1, 'Jazz'),
(4, 'Stories'),
(2, 'Yummy');

INSERT INTO events (id, event_type_id, title, slug, description, hero_image, created_by, created_at) VALUES
(1, 2, 'Café de Roemer', 'cafe-de-roemer', 'Experience fine dining at Café de Roemer.', 'roemer_hero.jpg', 1, '2026-03-01 22:07:45'),
(2, 2, 'Ratatouille', 'ratatouille', 'Experience fine dining at Ratatouille.', 'ratatouille_hero.jpg', 1, '2026-03-01 22:07:45'),
(3, 2, 'Restaurant ML', 'restaurant-ml', 'Experience fine dining at Restaurant ML.', 'ml_hero.jpg', 1, '2026-03-01 22:07:45'),
(4, 2, 'Restaurant Fris', 'restaurant-fris', 'Experience fine dining at Restaurant Fris.', 'fris_hero.jpg', 1, '2026-03-01 22:07:45'),
(5, 2, 'New Vegas', 'new-vegas', 'Experience plant-based dining at New Vegas.', 'vegas_hero.jpg', 1, '2026-03-01 22:07:45'),
(6, 2, 'Grand Cafe Brinkman', 'grand-cafe-brinkman', 'Experience the atmosphere at Grand Cafe Brinkman.', 'brinkman_hero.jpg', 1, '2026-03-01 22:07:45'),
(7, 2, 'Urban Frenchy Bistro Toujours', 'toujours', 'Experience the bistro style of Toujours.', 'toujours_hero.jpg', 1, '2026-03-01 22:07:45');

INSERT INTO pages (id, event_id, event_type_id, title, slug, created_by) VALUES
(1, NULL, NULL, 'Haarlem Festival', 'home', 1),
(2, NULL, 2, 'Yummy Experience', 'yummy', 1),
(3, 1, NULL, NULL, NULL, 1),
(4, 2, NULL, NULL, NULL, 1),
(5, 3, NULL, NULL, NULL, 1),
(6, 4, NULL, NULL, NULL, 1),
(7, 5, NULL, NULL, NULL, 1),
(8, 6, NULL, NULL, NULL, 1),
(9, 7, NULL, NULL, NULL, 1);

INSERT INTO page_sections (id, page_id, section_type, title, content, image_url) VALUES
(1, 1, 'hero_banner', 'Haarlem Festival 2026', 'Four days of jazz, dance, food, history and stories in the heart of Haarlem.', 'home_hero_main.png'),
(2, 1, 'about_section', 'Experience THE FESTIVAL', 'The Haarlem Festival brings together the best of music, culture, food and history across the city. Join thousands of visitors for an unforgettable experience in one of the Netherlands most beautiful cities.', 'about_us_main.png'),
(3, 1, 'event_card', 'Jazz', 'Live jazz performances across iconic Haarlem venues.', 'jazz_card.jpg'),
(4, 1, 'event_card', 'Yummy', 'Fine dining experiences at Haarlem''s best restaurants.', 'yummy_card.jpg'),
(5, 1, 'event_card', 'Dance', 'Late night dance events with world-class DJs.', 'dance_card.jpg'),
(6, 1, 'event_card', 'Stories', 'Fascinating stories from the heart of Haarlem.', 'stories_card.jpg'),
(7, 1, 'event_card', 'History', 'Explore the rich history of Haarlem.', 'history_card.jpg'),
(8, 2, 'hero_banner', 'YUMMY!', 'Enjoy special festival menus, unique flavors, and local restaurants at their best. Discover, dine, and enjoy the city''s culinary side.', 'yummy_hero_salad.png'),
(9, 2, 'about_section', 'The YUMMY Experience', 'YUMMY celebrates the joy of food, craftsmanship, and shared moments. Local restaurants create unique festival menus, giving visitors the chance to taste Haarlem in a fresh and memorable way.', 'yummy_taste_of_craft.jpg'),
(10, 2, 'how_it_works', 'Step 1', 'See all participating YUMMY restaurants and their festival menus.', 'icon_search.png'),
(11, 2, 'how_it_works', 'Step 2', 'Select the date and session that fits your schedule.', 'icon_clock.png'),
(12, 2, 'how_it_works', 'Step 3', 'Add guests, include any allergies, and confirm your booking.', 'icon_reserve.png'),
(13, 2, 'restaurant_cards', 'Our Restaurants', 'Discover the participating restaurants and reserve your table.', NULL),
(15, 3, 'about_us', 'About us', 'Café de Roemer is a charming restaurant in the heart of Haarlem, known for its cozy atmosphere and honest Dutch cuisine with a modern twist. The kitchen focuses on seasonal ingredients sourced locally.', 'roemer_session.jpg'),
(16, 3, 'sessions_timing', 'Sessions & Timing', 'Café de Roemer offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed dinner.', NULL),
(17, 3, 'pricing', 'Available Food & Pricing', 'Experience the finest Dutch cuisine at Café de Roemer during The Festival. A carefully crafted menu for both adults and children.', NULL),
(18, 3, 'chef', 'Chef Bart', 'With a passion for honest, Dutch ingredients, Chef Bart creates dishes that feel like home but taste like luxury. His kitchen focuses on seasonal simplicity.', 'roemer_chef.jpg'),
(21, 4, 'about_us', 'About us', 'Ratatouille Food & Wine is one of Haarlem''s most celebrated fine dining restaurants, holding a prestigious Michelin star since 2014. Chef Jozua Jaring leads the kitchen with a focus on creative, seasonal cuisine.', 'ratatouille_session.jpg'),
(22, 4, 'sessions_timing', 'Sessions & Timing', 'Ratatouille offers three dining sessions on the festival day. Each session lasts 2 hours, allowing enough time for a full fine dining experience.', NULL),
(23, 4, 'pricing', 'Available Food & Pricing', 'Discover the refined taste of French and European cuisine at Ratatouille during The Festival. An exquisite fine dining menu for adults and children.', NULL),
(24, 4, 'chef', 'Jozua Jaring', 'Jozua Jaring is chef and owner of Ratatouille Food & Wine in Haarlem. He opened Ratatouille in 2013, earning a Michelin star in 2014 for his modern and accessible approach to fine dining.', 'ratatouille_chef.jpg'),
(27, 5, 'about_us', 'About us', 'Restaurant ML is a contemporary fine dining destination in Haarlem, combining classic French techniques with modern Dutch boldness. Every course is designed to be a visual and tasteful surprise.', 'ml_session.jpg'),
(28, 5, 'sessions_timing', 'Sessions & Timing', 'Restaurant ML offers two dining sessions on the festival day. Each session lasts 2 hours, providing ample time for a multi-course journey.', NULL),
(29, 5, 'pricing', 'Available Food & Pricing', 'Experience the pinnacle of Dutch and European fine dining at Restaurant ML during The Festival. A meticulously crafted tasting menu for adults and children alike.', NULL),
(30, 5, 'chef', 'Mark Gratama', 'Mark Gratama combines classic French techniques with modern Dutch boldness. He ensures every course is a visual and tasteful surprise, constantly pushing the boundaries of fine dining.', 'ml_chef.jpg'),
(33, 6, 'about_us', 'About us', 'Restaurant Fris lives up to its name — fresh, light, and full of character. Known for its philosophy of using light, sour, and fresh flavors to create balanced and exciting menus that celebrate local produce.', 'fris_session.jpg'),
(34, 6, 'sessions_timing', 'Sessions & Timing', 'Restaurant Fris offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and enjoyable meal.', NULL),
(35, 6, 'pricing', 'Available Food & Pricing', 'Discover the vibrant and fresh flavors of Restaurant Fris during The Festival. A seasonal menu built around local produce for both adults and children.', NULL),
(36, 6, 'chef', 'Rick May', 'Rick May cooks with a philosophy of "Fris" (Fresh). He uses light, sour, and fresh flavors to create balanced and exciting menus that prioritize local produce above all else.', 'fris_chef.jpg'),
(39, 7, 'about_us', 'About us', 'New Vegas is a lively American-style restaurant located in the center of Haarlem, known for its bold flavors, generous portions, and casual atmosphere. The menu focuses on freshly grilled meats, handcrafted burgers, and classic comfort food with a modern touch.', 'vegas_session.jpg'),
(40, 7, 'sessions_timing', 'Sessions & Timing', 'New Vegas offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed dinner.', NULL),
(41, 7, 'pricing', 'Available Food & Pricing', 'Discover the vibrant taste of plant-based cuisine at New Vegas during The Festival. A fully vegan menu with creative dishes for both adults and children.', NULL),
(42, 7, 'chef', 'Chef V. Green', 'A pioneer in plant-based innovation, Chef V transforms humble local vegetables into culinary masterpieces. The kitchen believes in sustainable dining without compromising on rich, deep flavors.', 'vegas_chef.jpg'),
(45, 8, 'about_us', 'About us', 'Grand Cafe Brinkman is a Haarlem institution, situated right on the famous Grote Markt. Known for its grand café atmosphere, Brinkman serves classic Dutch and European dishes with a modern twist.', 'brinkman_session.jpg'),
(46, 8, 'sessions_timing', 'Sessions & Timing', 'Grand Cafe Brinkman offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and sociable meal.', NULL),
(47, 8, 'pricing', 'Available Food & Pricing', 'Experience the vibrant atmosphere of Grand Cafe Brinkman during The Festival. A diverse menu of classic grand café dishes with a modern twist, suitable for every palate.', NULL),
(48, 8, 'chef', 'The Brinkman Team', 'Led by a team of culinary experts, the kitchen at Grand Cafe Brinkman is the heart of Haarlem''s market square, serving classic grand café dishes with a modern twist suitable for every palate.', 'brinkman_chef.jpg'),
(51, 9, 'about_us', 'About us', 'Urban Frenchy Bistro Toujours brings the spirit of Paris to the streets of Haarlem. Celebrated for its authentic French bistro vibe, featuring seafood platters, steak tartare, and a warm Parisian atmosphere.', 'toujours_session.jpg'),
(52, 9, 'sessions_timing', 'Sessions & Timing', 'Urban Frenchy Bistro Toujours offers three dining sessions on the festival day. Each session lasts 1 hour and 30 minutes, allowing enough time for a relaxed and authentic French dinner.', NULL),
(53, 9, 'pricing', 'Available Food & Pricing', 'Experience the authentic flavors of a Parisian bistro at Toujours during The Festival. A classic French menu featuring seafood and signature dishes for adults and children.', NULL),
(54, 9, 'chef', 'Chef Pierre', 'Chef Pierre brings the streets of Paris to Haarlem at Urban Frenchy Bistro Toujours. He focuses on seafood platters, steak tartare, and the perfect urban bistro vibe, ensuring every guest feels the warmth of genuine French hospitality.', 'toujours_chef.jpg');

INSERT INTO locations (id, name, address, city) VALUES
(1, 'Café de Roemer', 'Botermarkt 17, 2011 XL', 'Haarlem'),
(2, 'Ratatouille', 'Spaarne 96, 2011 CL', 'Haarlem'),
(3, 'Restaurant ML', 'Kleine Houtstraat 70, 2011 DR', 'Haarlem'),
(4, 'Restaurant Fris', 'Twijnderslaan 7, 2012 BG', 'Haarlem'),
(5, 'New Vegas', 'Koningstraat 5, 2011 TB', 'Haarlem'),
(6, 'Grand Cafe Brinkman', 'Grote Markt 13, 2011 RC', 'Haarlem'),
(7, 'Urban Frenchy Bistro Toujours', 'Oude Groenmarkt 10-12, 2011 HL', 'Haarlem');

INSERT INTO sessions (id, event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks, created_at) VALUES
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
(20, 7, 7, NULL, 7, '2026-07-26', '20:30:00', '22:00:00', 'English/Dutch', 48, 48, NULL, '2026-03-01 22:07:45');

INSERT INTO ticket_prices (id, session_id, ticket_type_id, price, discount) VALUES
(1, 1, 1, 35.00, 0.00),(2, 1, 2, 17.50, 0.00),(3, 2, 1, 35.00, 0.00),(4, 2, 2, 17.50, 0.00),(5, 3, 1, 35.00, 0.00),(6, 3, 2, 17.50, 0.00),
(7, 4, 1, 45.00, 0.00),(8, 4, 2, 22.50, 0.00),(9, 5, 1, 45.00, 0.00),(10, 5, 2, 22.50, 0.00),(11, 6, 1, 45.00, 0.00),(12, 6, 2, 22.50, 0.00),
(13, 7, 1, 45.00, 0.00),(14, 7, 2, 22.50, 0.00),(15, 8, 1, 45.00, 0.00),(16, 8, 2, 22.50, 0.00),(17, 9, 1, 45.00, 0.00),(18, 9, 2, 22.50, 0.00),
(19, 10, 1, 45.00, 0.00),(20, 10, 2, 22.50, 0.00),(21, 11, 1, 45.00, 0.00),(22, 11, 2, 22.50, 0.00),(23, 12, 1, 35.00, 0.00),(24, 12, 2, 17.50, 0.00),
(25, 13, 1, 35.00, 0.00),(26, 13, 2, 17.50, 0.00),(27, 14, 1, 35.00, 0.00),(28, 14, 2, 17.50, 0.00),(29, 15, 1, 35.00, 0.00),(30, 15, 2, 17.50, 0.00),
(31, 16, 1, 35.00, 0.00),(32, 16, 2, 17.50, 0.00),(33, 17, 1, 35.00, 0.00),(34, 17, 2, 17.50, 0.00),(35, 18, 1, 35.00, 0.00),(36, 18, 2, 17.50, 0.00),
(37, 19, 1, 35.00, 0.00),(38, 19, 2, 17.50, 0.00),(39, 20, 1, 35.00, 0.00),(40, 20, 2, 17.50, 0.00);

INSERT INTO cuisines (id, name) VALUES
(1, 'French'), (2, 'Dutch'), (3, 'European'), (4, 'Seafood'), (5, 'Vegan'), (6, 'Modern');

INSERT INTO yummy_cuisines (cuisine_id, event_id) VALUES
(2, 1),(3, 1),(4, 1),(1, 2),(3, 2),(4, 2),(2, 3),(3, 3),(4, 3),(1, 4),(2, 4),(3, 4),(5, 5),(2, 6),(3, 6),(6, 6),(2, 7),(3, 7),(4, 7);

INSERT INTO images (id, event_id, file_name, image_type) VALUES
(1, NULL, 'home_hero_main.png', 'homepage_hero'),
(2, NULL, 'about_us_main.png', 'about_section'),
(3, 1, 'roemer_card.jpg', 'card_image'), (4, 1, 'roemer_hero.jpg', 'hero_section_bg'), (9, 1, 'roemer_ent.jpg', 'restaurant_entrance'), (10, 1, 'roemer_int.jpg', 'interior_seating_area'), (11, 1, 'roemer_dec.jpg', 'decoration'), (12, 1, 'roemer_dish.jpg', 'dish'),
(13, 2, 'ratatouille_card.jpg', 'card_image'), (14, 2, 'ratatouille_hero.jpg', 'hero_section_bg'), (19, 2, 'ratatouille_ent.jpg', 'restaurant_entrance'), (20, 2, 'ratatouille_int.jpg', 'interior_seating_area'), (21, 2, 'ratatouille_dec.jpg', 'decoration'), (22, 2, 'ratatouille_dish.jpg', 'dish'),
(23, 3, 'ml_card.jpg', 'card_image'), (24, 3, 'ml_hero.jpg', 'hero_section_bg'), (29, 3, 'ml_ent.jpg', 'restaurant_entrance'), (30, 3, 'ml_int.jpg', 'interior_seating_area'), (31, 3, 'ml_dec.jpg', 'decoration'), (32, 3, 'ml_dish.jpg', 'dish'),
(33, 4, 'fris_card.jpg', 'card_image'), (34, 4, 'fris_hero.jpg', 'hero_section_bg'), (39, 4, 'fris_ent.jpg', 'restaurant_entrance'), (40, 4, 'fris_int.jpg', 'interior_seating_area'), (41, 4, 'fris_dec.jpg', 'decoration'), (42, 4, 'fris_dish.jpg', 'dish'),
(43, 5, 'vegas_card.jpg', 'card_image'), (44, 5, 'vegas_hero.jpg', 'hero_section_bg'), (49, 5, 'vegas_ent.jpg', 'restaurant_entrance'), (50, 5, 'vegas_int.jpg', 'interior_seating_area'), (51, 5, 'vegas_dec.jpg', 'decoration'), (52, 5, 'vegas_dish.jpg', 'dish'),
(53, 6, 'brinkman_card.jpg', 'card_image'), (54, 6, 'brinkman_hero.jpg', 'hero_section_bg'), (59, 6, 'brinkman_ent.jpg', 'restaurant_entrance'), (60, 6, 'brinkman_int.jpg', 'interior_seating_area'), (61, 6, 'brinkman_dec.jpg', 'decoration'), (62, 6, 'brinkman_dish.jpg', 'dish'),
(63, 7, 'toujours_card.jpg', 'card_image'), (64, 7, 'toujours_hero.jpg', 'hero_section_bg'), (69, 7, 'toujours_ent.jpg', 'restaurant_entrance'), (70, 7, 'toujours_int.jpg', 'interior_seating_area'), (71, 7, 'toujours_dec.jpg', 'decoration'), (72, 7, 'toujours_dish.jpg', 'dish');

COMMIT;
