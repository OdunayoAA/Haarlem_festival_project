START TRANSACTION;

-- =====================================================
-- 1. STORIES LANDING PAGE
-- =====================================================

INSERT INTO pages (event_id, event_type_id, title, slug, created_by)
SELECT NULL, et.id, 'Stories in Haarlem', 'stories', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (
    SELECT 1 FROM pages p WHERE p.slug = 'stories'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'hero_banner',
       'STORIES IN HAARLEM',
       'Discover family stories, impact stories, and live podcast recordings across Haarlem during the festival weekend.',
       'stories_hero.jpg'
FROM pages p
WHERE p.slug = 'stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'hero_banner'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'about_section',
       'The Stories Experience',
       'Stories in Haarlem lets visitors explore the city through spoken tales, family performances, live podcast recordings, and meaningful local stories in Dutch and English.',
       'stories_about.jpg'
FROM pages p
WHERE p.slug = 'stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'about_section'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'how_it_works',
       'Step 1',
       'Browse all Story events by day, language, and audience.',
       'icon_search.png'
FROM pages p
WHERE p.slug = 'stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'how_it_works' AND ps.title = 'Step 1'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'how_it_works',
       'Step 2',
       'Choose the session that fits your schedule.',
       'icon_clock.png'
FROM pages p
WHERE p.slug = 'stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'how_it_works' AND ps.title = 'Step 2'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'how_it_works',
       'Step 3',
       'Reserve your seat and enjoy Stories in Haarlem.',
       'icon_reserve.png'
FROM pages p
WHERE p.slug = 'stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'how_it_works' AND ps.title = 'Step 3'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'story_cards',
       'Our Story Events',
       'Explore all Story performances, podcasts, and impact sessions.',
       NULL
FROM pages p
WHERE p.slug = 'stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'story_cards'
  );

-- =====================================================
-- 2. LOCATIONS
-- =====================================================

INSERT INTO locations (name, address, city)
SELECT 'Verhalenhuis Haarlem', 'van Egmondstraat 7, Haarlem-Noord', 'Haarlem'
WHERE NOT EXISTS (
  SELECT 1 FROM locations WHERE name = 'Verhalenhuis Haarlem'
);

INSERT INTO locations (name, address, city)
SELECT 'De Schuur', 'Lange Begijnestraat 9, 2011 HH', 'Haarlem'
WHERE NOT EXISTS (
  SELECT 1 FROM locations WHERE name = 'De Schuur'
);

INSERT INTO locations (name, address, city)
SELECT 'Kweekcafé', 'Kleverlaan 9, 2023 JC', 'Haarlem'
WHERE NOT EXISTS (
  SELECT 1 FROM locations WHERE name = 'Kweekcafé'
);

INSERT INTO locations (name, address, city)
SELECT 'Corrie ten Boom huis', 'Barteljorisstraat 19', 'Haarlem'
WHERE NOT EXISTS (
  SELECT 1 FROM locations WHERE name = 'Corrie ten Boom huis'
);

INSERT INTO locations (name, address, city)
SELECT 'Theater Elswout', 'Elswoutslaan 24-a, 2051 AE', 'Overveen'
WHERE NOT EXISTS (
  SELECT 1 FROM locations WHERE name = 'Theater Elswout'
);

-- =====================================================
-- 3. ARTISTS / ACTS
-- =====================================================

INSERT INTO artists (name, type)
SELECT 'Winnie de Poeh (4+)', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Winnie de Poeh (4+)');

INSERT INTO artists (name, type)
SELECT 'Omdenken Podcast', 'Podcast'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Omdenken Podcast');

INSERT INTO artists (name, type)
SELECT 'The story of Buurderij Haarlem', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'The story of Buurderij Haarlem');

INSERT INTO artists (name, type)
SELECT 'Corrie voor kinderen', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Corrie voor kinderen');

INSERT INTO artists (name, type)
SELECT 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem');

INSERT INTO artists (name, type)
SELECT 'Het verhaal van de Oeserzwammerij', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Het verhaal van de Oeserzwammerij');

INSERT INTO artists (name, type)
SELECT 'Flip Thinking Podcast', 'Podcast'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Flip Thinking Podcast');

INSERT INTO artists (name, type)
SELECT 'Meneer Anansi', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Meneer Anansi');

INSERT INTO artists (name, type)
SELECT 'Mister Anansi', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Mister Anansi');

INSERT INTO artists (name, type)
SELECT 'Podcastlast Haarlem Special', 'Podcast'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Podcastlast Haarlem Special');

INSERT INTO artists (name, type)
SELECT 'De geschiedenis van familie ten Boom', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'De geschiedenis van familie ten Boom');

INSERT INTO artists (name, type)
SELECT 'The history of the Ten Boom Family', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'The history of the Ten Boom Family');

INSERT INTO artists (name, type)
SELECT 'Winners of story telling competition, stories for Haarlem', 'Story'
WHERE NOT EXISTS (SELECT 1 FROM artists WHERE name = 'Winners of story telling competition, stories for Haarlem');

-- =====================================================
-- 4. STORY EVENTS
-- =====================================================

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Winnie de Poeh (4+)', 'winnie-de-poeh-4plus',
       'Family storytelling session for children and families.',
       'winnie_story_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'winnie-de-poeh-4plus');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Omdenken Podcast', 'omdenken-podcast',
       'Live podcast recording with audience.',
       'omdenken_podcast_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'omdenken-podcast');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'The story of Buurderij Haarlem', 'the-story-of-buurderij-haarlem',
       'An impact story session connected to Haarlem community life.',
       'buurderij_story_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'the-story-of-buurderij-haarlem');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Corrie voor kinderen', 'corrie-voor-kinderen',
       'A family-oriented storytelling event.',
       'corrie_kids_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'corrie-voor-kinderen');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Winnaars van verhalenvertel wedstrijd, verhalen voor Haarlem', 'winnaars-van-verhalenvertel-wedstrijd',
       'Best-of storytelling event. The contest will be organized in June.',
       'story_competition_nl_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'winnaars-van-verhalenvertel-wedstrijd');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Het verhaal van de Oeserzwammerij', 'het-verhaal-van-de-oeserzwammerij',
       'A story with impact session.',
       'oeserzwammerij_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'het-verhaal-van-de-oeserzwammerij');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Flip Thinking Podcast', 'flip-thinking-podcast',
       'Live podcast recording with audience.',
       'flip_thinking_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'flip-thinking-podcast');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Meneer Anansi', 'meneer-anansi',
       'Storytelling session for the whole family.',
       'meneer_anansi_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'meneer-anansi');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Mister Anansi', 'mister-anansi',
       'English family storytelling session.',
       'mister_anansi_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'mister-anansi');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Podcastlast Haarlem Special', 'podcastlast-haarlem-special',
       'Special live podcast session with audience.',
       'podcastlast_special_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'podcastlast-haarlem-special');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'De geschiedenis van familie ten Boom', 'de-geschiedenis-van-familie-ten-boom',
       'Dutch historical story session with impact.',
       'ten_boom_nl_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'de-geschiedenis-van-familie-ten-boom');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'The history of the Ten Boom Family', 'the-history-of-the-ten-boom-family',
       'English historical story session with impact.',
       'ten_boom_eng_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'the-history-of-the-ten-boom-family');

INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
SELECT et.id, 'Winners of story telling competition, stories for Haarlem', 'winners-of-story-telling-competition',
       'English best-of storytelling event. The contest will be organized in June.',
       'story_competition_eng_hero.jpg', 1
FROM event_types et
WHERE et.name = 'Stories'
  AND NOT EXISTS (SELECT 1 FROM events WHERE slug = 'winners-of-story-telling-competition');

-- =====================================================
-- 5. DETAIL PAGES FOR EACH STORY EVENT
-- =====================================================

INSERT INTO pages (event_id, event_type_id, title, slug, created_by)
SELECT e.id, NULL, NULL, NULL, 1
FROM events e
JOIN event_types et ON et.id = e.event_type_id
WHERE et.name = 'Stories'
  AND NOT EXISTS (
    SELECT 1 FROM pages p WHERE p.event_id = e.id
  );

-- =====================================================
-- 6. PAGE SECTIONS FOR EACH STORY DETAIL PAGE
-- =====================================================

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'hero', NULL, NULL, NULL
FROM pages p
JOIN events e ON e.id = p.event_id
JOIN event_types et ON et.id = e.event_type_id
WHERE et.name = 'Stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'hero'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'about_us',
       'About us',
       e.description,
       e.hero_image
FROM pages p
JOIN events e ON e.id = p.event_id
JOIN event_types et ON et.id = e.event_type_id
WHERE et.name = 'Stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'about_us'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'sessions_timing',
       'Sessions & Timing',
       'Check available sessions below for date, time, language, and booking details.',
       NULL
FROM pages p
JOIN events e ON e.id = p.event_id
JOIN event_types et ON et.id = e.event_type_id
WHERE et.name = 'Stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'sessions_timing'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'pricing',
       'Available Tickets & Pricing',
       CASE
         WHEN e.slug IN ('the-story-of-buurderij-haarlem',
                         'corrie-voor-kinderen',
                         'het-verhaal-van-de-oeserzwammerij',
                         'de-geschiedenis-van-familie-ten-boom',
                         'the-history-of-the-ten-boom-family')
           THEN 'This session is pay as you like. Reservation is still required to guarantee entry.'
         ELSE 'Standard ticket pricing applies. People with the HaarlemPas get 25% discount on Stories in Haarlem events.'
       END,
       NULL
FROM pages p
JOIN events e ON e.id = p.event_id
JOIN event_types et ON et.id = e.event_type_id
WHERE et.name = 'Stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'pricing'
  );

INSERT INTO page_sections (page_id, section_type, title, content, image_url)
SELECT p.id, 'gallery',
       'Gallery',
       NULL,
       NULL
FROM pages p
JOIN events e ON e.id = p.event_id
JOIN event_types et ON et.id = e.event_type_id
WHERE et.name = 'Stories'
  AND NOT EXISTS (
    SELECT 1 FROM page_sections ps
    WHERE ps.page_id = p.id AND ps.section_type = 'gallery'
  );

-- =====================================================
-- 7. SESSIONS
-- Thu 2026-06-25
-- Fri 2026-06-26
-- Sat 2026-06-27
-- Sun 2026-06-28
-- =====================================================

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-25', '16:00:00', '17:00:00', 'NL', 80, 80,
       'Age 4+. Type: stories for the whole family.'
FROM events e, locations l
WHERE e.slug = 'winnie-de-poeh-4plus'
  AND l.name = 'Verhalenhuis Haarlem'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-25' AND s.start_time = '16:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-25', '19:00:00', '20:15:00', 'NL', 120, 120,
       'Age 16+. Type: recording podcast with audience.'
FROM events e, locations l
WHERE e.slug = 'omdenken-podcast'
  AND l.name = 'De Schuur'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-25' AND s.start_time = '19:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-25', '20:30:00', '21:45:00', 'ENG', 60, 60,
       'Age 16+. Type: stories with impact. Pay as you like.'
FROM events e, locations l
WHERE e.slug = 'the-story-of-buurderij-haarlem'
  AND l.name = 'Kweekcafé'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-25' AND s.start_time = '20:30:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-26', '16:00:00', '17:00:00', 'NL', 70, 70,
       'Age 10+. Type: stories for the whole family. Pay as you like.'
FROM events e, locations l
WHERE e.slug = 'corrie-voor-kinderen'
  AND l.name = 'Corrie ten Boom huis'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-26' AND s.start_time = '16:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-26', '19:00:00', '20:30:00', 'NL', 80, 80,
       'Age 12+. Type: best of. The contest will be organized in June.'
FROM events e, locations l
WHERE e.slug = 'winnaars-van-verhalenvertel-wedstrijd'
  AND l.name = 'Verhalenhuis Haarlem'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-26' AND s.start_time = '19:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-26', '19:00:00', '20:15:00', 'NL', 60, 60,
       'Age 16+. Type: stories with impact. Pay as you like.'
FROM events e, locations l
WHERE e.slug = 'het-verhaal-van-de-oeserzwammerij'
  AND l.name = 'Kweekcafé'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-26' AND s.start_time = '19:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-26', '20:30:00', '21:45:00', 'ENG', 120, 120,
       'Age 16+. Type: recording podcast with audience.'
FROM events e, locations l
WHERE e.slug = 'flip-thinking-podcast'
  AND l.name = 'De Schuur'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-26' AND s.start_time = '20:30:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-27', '10:00:00', '11:00:00', 'NL', 90, 90,
       'Age 2-102. Type: stories for the whole family.'
FROM events e, locations l
WHERE e.slug = 'meneer-anansi'
  AND l.name = 'Theater Elswout'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-27' AND s.start_time = '10:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-27', '15:00:00', '16:00:00', 'ENG', 90, 90,
       'Age 2-102. Type: stories for the whole family.'
FROM events e, locations l
WHERE e.slug = 'mister-anansi'
  AND l.name = 'Theater Elswout'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-27' AND s.start_time = '15:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-27', '14:00:00', '15:15:00', 'NL', 120, 120,
       'Age 12+. Type: recording podcast with audience.'
FROM events e, locations l
WHERE e.slug = 'podcastlast-haarlem-special'
  AND l.name = 'De Schuur'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-27' AND s.start_time = '14:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-27', '13:00:00', '14:30:00', 'NL', 70, 70,
       'Age 12+. Type: stories with impact. Pay as you like.'
FROM events e, locations l
WHERE e.slug = 'de-geschiedenis-van-familie-ten-boom'
  AND l.name = 'Corrie ten Boom huis'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-27' AND s.start_time = '13:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-28', '10:00:00', '11:00:00', 'ENG', 90, 90,
       'Age 2-102. Type: stories for the whole family.'
FROM events e, locations l
WHERE e.slug = 'mister-anansi'
  AND l.name = 'Theater Elswout'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-28' AND s.start_time = '10:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-28', '15:00:00', '16:00:00', 'NL', 90, 90,
       'Age 2-102. Type: stories for the whole family.'
FROM events e, locations l
WHERE e.slug = 'meneer-anansi'
  AND l.name = 'Theater Elswout'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-28' AND s.start_time = '15:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-28', '13:00:00', '14:30:00', 'ENG', 70, 70,
       'Age 12+. Type: stories with impact. Pay as you like.'
FROM events e, locations l
WHERE e.slug = 'the-history-of-the-ten-boom-family'
  AND l.name = 'Corrie ten Boom huis'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-28' AND s.start_time = '13:00:00'
  );

INSERT INTO sessions
(event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
SELECT e.id, l.id, NULL, NULL, '2026-06-28', '16:00:00', '17:30:00', 'ENG', 80, 80,
       'Age 12+. Type: best of. The contest will be organized in June.'
FROM events e, locations l
WHERE e.slug = 'winners-of-story-telling-competition'
  AND l.name = 'Verhalenhuis Haarlem'
  AND NOT EXISTS (
    SELECT 1 FROM sessions s
    WHERE s.event_id = e.id AND s.session_date = '2026-06-28' AND s.start_time = '16:00:00'
  );

-- =====================================================
-- 8. SESSION_ARTISTS
-- =====================================================

INSERT INTO session_artists (session_id, artist_id)
SELECT s.id, a.id
FROM sessions s
JOIN events e ON e.id = s.event_id
JOIN artists a ON a.name = e.title
WHERE e.event_type_id = (SELECT id FROM event_types WHERE name = 'Stories')
  AND NOT EXISTS (
    SELECT 1 FROM session_artists sa
    WHERE sa.session_id = s.id AND sa.artist_id = a.id
  );

-- =====================================================
-- 9. TICKET PRICES (PATCHED)
-- =====================================================

INSERT INTO ticket_types (name, is_all_access)
SELECT 'Regular', 0
WHERE NOT EXISTS (SELECT 1 FROM ticket_types WHERE name = 'Regular');

INSERT INTO ticket_types (name, is_all_access)
SELECT 'Reduced (Kids U12)', 0
WHERE NOT EXISTS (SELECT 1 FROM ticket_types WHERE name = 'Reduced (Kids U12)');

INSERT INTO ticket_prices (session_id, ticket_type_id, price, discount)
SELECT s.id, tt.id,
       CASE
         WHEN e.slug = 'winnie-de-poeh-4plus' THEN 6.00
         WHEN e.slug = 'omdenken-podcast' THEN 12.50
         WHEN e.slug = 'the-story-of-buurderij-haarlem' THEN 0.00
         WHEN e.slug = 'corrie-voor-kinderen' THEN 0.00
         WHEN e.slug = 'winnaars-van-verhalenvertel-wedstrijd' THEN 12.50
         WHEN e.slug = 'het-verhaal-van-de-oeserzwammerij' THEN 0.00
         WHEN e.slug = 'flip-thinking-podcast' THEN 12.50
         WHEN e.slug = 'meneer-anansi' THEN 10.00
         WHEN e.slug = 'mister-anansi' THEN 10.00
         WHEN e.slug = 'podcastlast-haarlem-special' THEN 12.50
         WHEN e.slug = 'de-geschiedenis-van-familie-ten-boom' THEN 0.00
         WHEN e.slug = 'the-history-of-the-ten-boom-family' THEN 0.00
         WHEN e.slug = 'winners-of-story-telling-competition' THEN 12.50
       END,
       0.00
FROM sessions s
JOIN events e ON e.id = s.event_id
JOIN ticket_types tt ON tt.name = 'Regular'
WHERE e.event_type_id = (SELECT id FROM event_types WHERE name = 'Stories')
  AND e.slug IN (
    'winnie-de-poeh-4plus',
    'omdenken-podcast',
    'the-story-of-buurderij-haarlem',
    'corrie-voor-kinderen',
    'winnaars-van-verhalenvertel-wedstrijd',
    'het-verhaal-van-de-oeserzwammerij',
    'flip-thinking-podcast',
    'meneer-anansi',
    'mister-anansi',
    'podcastlast-haarlem-special',
    'de-geschiedenis-van-familie-ten-boom',
    'the-history-of-the-ten-boom-family',
    'winners-of-story-telling-competition'
  )
  AND NOT EXISTS (
    SELECT 1 FROM ticket_prices tp
    WHERE tp.session_id = s.id AND tp.ticket_type_id = tt.id
  );

INSERT INTO ticket_prices (session_id, ticket_type_id, price, discount)
SELECT s.id, tt.id,
       CASE
         WHEN e.slug = 'winnie-de-poeh-4plus' THEN 3.00
         WHEN e.slug = 'meneer-anansi' THEN 5.00
         WHEN e.slug = 'mister-anansi' THEN 5.00
       END,
       0.00
FROM sessions s
JOIN events e ON e.id = s.event_id
JOIN ticket_types tt ON tt.name = 'Reduced (Kids U12)'
WHERE e.slug IN ('winnie-de-poeh-4plus', 'meneer-anansi', 'mister-anansi')
  AND NOT EXISTS (
    SELECT 1 FROM ticket_prices tp
    WHERE tp.session_id = s.id AND tp.ticket_type_id = tt.id
  );

COMMIT;
