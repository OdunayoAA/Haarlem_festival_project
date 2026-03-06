-- Legacy -> CMS content migration
-- Source DB: Haarlem_legacy_import (old schema)
-- Target DB: Haarlem_festival (new CMS schema)
--
-- Usage:
-- 1) Import old dump into Haarlem_legacy_import
-- 2) Run this script against MariaDB

START TRANSACTION;

SET @src_db = 'Haarlem_legacy_import';
SET @dst_db = 'Haarlem_festival';

-- ------------------------------------------------------------
-- Ensure target CMS pages exist (homepage/story/yummy)
-- ------------------------------------------------------------
INSERT INTO Haarlem_festival.cms_pages (slug, display_name, event_name, publication_status, published_at)
VALUES
  ('homepage-v2', 'Homepage V2', 'homepage', 'draft', NULL),
  ('story', 'Story', 'story', 'published', NOW()),
  ('yummy', 'Yummy', 'yummy', 'published', NOW())
ON DUPLICATE KEY UPDATE
  display_name = VALUES(display_name),
  publication_status = VALUES(publication_status);

SET @homepage_page_id = (SELECT id FROM Haarlem_festival.cms_pages WHERE event_name = 'homepage' ORDER BY id LIMIT 1);
SET @story_page_id    = (SELECT id FROM Haarlem_festival.cms_pages WHERE event_name = 'story' ORDER BY id LIMIT 1);
SET @yummy_page_id    = (SELECT id FROM Haarlem_festival.cms_pages WHERE event_name = 'yummy' ORDER BY id LIMIT 1);

-- ------------------------------------------------------------
-- HOMEPAGE mapping from old pages/page_sections (page_id = 1)
-- ------------------------------------------------------------
INSERT INTO Haarlem_festival.cms_sections (page_id, section_key, section_title, display_order, is_enabled)
VALUES
  (@homepage_page_id, 'hero', 'Hero', 1, 1),
  (@homepage_page_id, 'about', 'About', 2, 1),
  (@homepage_page_id, 'stories', 'Stories', 3, 1),
  (@homepage_page_id, 'food', 'Food', 4, 1),
  (@homepage_page_id, 'history', 'History', 5, 1),
  (@homepage_page_id, 'explore', 'Explore', 6, 1)
ON DUPLICATE KEY UPDATE
  section_title = VALUES(section_title),
  display_order = VALUES(display_order),
  is_enabled = VALUES(is_enabled);

SET @home_hero_id    = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @homepage_page_id AND section_key = 'hero' LIMIT 1);
SET @home_about_id   = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @homepage_page_id AND section_key = 'about' LIMIT 1);
SET @home_stories_id = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @homepage_page_id AND section_key = 'stories' LIMIT 1);
SET @home_food_id    = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @homepage_page_id AND section_key = 'food' LIMIT 1);
SET @home_history_id = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @homepage_page_id AND section_key = 'history' LIMIT 1);
SET @home_explore_id = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @homepage_page_id AND section_key = 'explore' LIMIT 1);

SET @legacy_home_hero_title = (
  SELECT COALESCE(ps.title, 'Haarlem Festival')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'hero_banner'
  LIMIT 1
);
SET @legacy_home_hero_body = (
  SELECT COALESCE(ps.content, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'hero_banner'
  LIMIT 1
);
SET @legacy_home_hero_image = (
  SELECT COALESCE(ps.image_url, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'hero_banner'
  LIMIT 1
);

SET @legacy_home_about_title = (
  SELECT COALESCE(ps.title, 'About')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'about_section'
  LIMIT 1
);
SET @legacy_home_about_body = (
  SELECT COALESCE(ps.content, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'about_section'
  LIMIT 1
);

SET @legacy_story_card_title = (
  SELECT COALESCE(ps.title, 'Stories')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'stories'
  LIMIT 1
);
SET @legacy_story_card_body = (
  SELECT COALESCE(ps.content, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'stories'
  LIMIT 1
);
SET @legacy_story_card_image = (
  SELECT COALESCE(ps.image_url, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'stories'
  LIMIT 1
);

SET @legacy_food_card_title = (
  SELECT COALESCE(ps.title, 'Yummy')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'yummy'
  LIMIT 1
);
SET @legacy_food_card_body = (
  SELECT COALESCE(ps.content, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'yummy'
  LIMIT 1
);
SET @legacy_food_card_image = (
  SELECT COALESCE(ps.image_url, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'yummy'
  LIMIT 1
);

SET @legacy_history_card_title = (
  SELECT COALESCE(ps.title, 'History')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'history'
  LIMIT 1
);
SET @legacy_history_card_body = (
  SELECT COALESCE(ps.content, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card' AND LOWER(ps.title) = 'history'
  LIMIT 1
);

SET @legacy_home_cards_json = (
  SELECT JSON_ARRAYAGG(
    JSON_OBJECT(
      'title', ps.title,
      'body', COALESCE(ps.content, ''),
      'image', COALESCE(ps.image_url, '')
    )
  )
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 1 AND ps.section_type = 'event_card'
);

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@home_hero_id, 'hero_kicker', 'Hero kicker', 'text', 'THE'),
  (@home_hero_id, 'hero_title', 'Hero title', 'text', @legacy_home_hero_title),
  (@home_hero_id, 'hero_subtitle', 'Hero subtitle', 'text', @legacy_home_hero_body),
  (@home_hero_id, 'hero_image_path', 'Hero image path', 'text', @legacy_home_hero_image)
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@home_about_id, 'about_kicker', 'About kicker', 'text', 'About'),
  (@home_about_id, 'about_title', 'About title', 'text', @legacy_home_about_title),
  (@home_about_id, 'about_body_html', 'About body html', 'html', @legacy_home_about_body)
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@home_stories_id, 'stories_kicker', 'Stories kicker', 'text', 'Explore Story'),
  (@home_stories_id, 'stories_title', 'Stories title', 'text', @legacy_story_card_title),
  (@home_stories_id, 'stories_body_html', 'Stories body html', 'html', @legacy_story_card_body),
  (@home_stories_id, 'stories_image_path', 'Stories image path', 'text', @legacy_story_card_image),
  (@home_stories_id, 'stories_btn_label', 'Stories button label', 'text', 'Discover Stories'),
  (@home_stories_id, 'stories_btn_href', 'Stories button href', 'url', '/events/stories')
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@home_food_id, 'food_bg_word', 'Food background word', 'text', 'FOOD FOOD FOOD'),
  (@home_food_id, 'food_title', 'Food title', 'text', @legacy_food_card_title),
  (@home_food_id, 'food_subtitle', 'Food subtitle', 'text', 'Where Haarlem comes to taste.'),
  (@home_food_id, 'food_body_html', 'Food body html', 'html', @legacy_food_card_body),
  (@home_food_id, 'food_btn_label', 'Food button label', 'text', 'Explore Restaurants'),
  (@home_food_id, 'food_btn_href', 'Food button href', 'url', '/yummy'),
  (@home_food_id, 'food_image_left_path', 'Food image left', 'text', @legacy_food_card_image),
  (@home_food_id, 'food_image_right_path', 'Food image right', 'text', @legacy_food_card_image)
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@home_history_id, 'history_kicker', 'History kicker', 'text', 'Explore'),
  (@home_history_id, 'history_title', 'History title', 'text', @legacy_history_card_title),
  (@home_history_id, 'history_body_html', 'History body html', 'html', @legacy_history_card_body),
  (@home_history_id, 'history_btn_label', 'History button label', 'text', 'Explore History'),
  (@home_history_id, 'history_btn_href', 'History button href', 'url', '/events/history'),
  (@home_history_id, 'history_image_path', 'History image path', 'text', '')
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@home_explore_id, 'event_cards_json', 'Legacy event cards JSON', 'text', @legacy_home_cards_json),
  (@home_explore_id, 'explore_kicker', 'Explore kicker', 'text', 'Explore'),
  (@home_explore_id, 'explore_title', 'Explore title', 'text', 'Explore Haarlem Festival'),
  (@home_explore_id, 'explore_body_html', 'Explore body html', 'html', 'Browse the event categories and discover what Haarlem has to offer.'),
  (@home_explore_id, 'explore_btn_label', 'Explore button label', 'text', 'Explore the locations'),
  (@home_explore_id, 'explore_btn_href', 'Explore button href', 'url', '#')
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

-- ------------------------------------------------------------
-- STORY mapping
-- Legacy dump does not carry Story detail equivalent in old tables;
-- keep current Story CMS content intact.
-- ------------------------------------------------------------

-- ------------------------------------------------------------
-- YUMMY mapping from old pages/page_sections/events/sessions/pricing
-- ------------------------------------------------------------
INSERT INTO Haarlem_festival.cms_sections (page_id, section_key, section_title, display_order, is_enabled)
VALUES
  (@yummy_page_id, 'hero', 'Hero', 1, 1),
  (@yummy_page_id, 'about', 'About Yummy', 2, 1),
  (@yummy_page_id, 'highlights', 'Restaurant Highlights', 3, 1),
  (@yummy_page_id, 'promo', 'Promo', 4, 1)
ON DUPLICATE KEY UPDATE
  section_title = VALUES(section_title),
  display_order = VALUES(display_order),
  is_enabled = VALUES(is_enabled);

SET @yummy_hero_id = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @yummy_page_id AND section_key = 'hero' LIMIT 1);
SET @yummy_about_id = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @yummy_page_id AND section_key = 'about' LIMIT 1);
SET @yummy_highlights_id = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @yummy_page_id AND section_key = 'highlights' LIMIT 1);
SET @yummy_promo_id = (SELECT id FROM Haarlem_festival.cms_sections WHERE page_id = @yummy_page_id AND section_key = 'promo' LIMIT 1);

SET @legacy_yummy_hero_title = (
  SELECT COALESCE(ps.title, 'YUMMY!')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 2 AND ps.section_type = 'hero_banner'
  LIMIT 1
);
SET @legacy_yummy_hero_body = (
  SELECT COALESCE(ps.content, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 2 AND ps.section_type = 'hero_banner'
  LIMIT 1
);
SET @legacy_yummy_hero_image = (
  SELECT COALESCE(ps.image_url, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 2 AND ps.section_type = 'hero_banner'
  LIMIT 1
);
SET @legacy_yummy_about_title = (
  SELECT COALESCE(ps.title, 'The YUMMY Experience')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 2 AND ps.section_type = 'about_section'
  LIMIT 1
);
SET @legacy_yummy_about_body = (
  SELECT COALESCE(ps.content, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 2 AND ps.section_type = 'about_section'
  LIMIT 1
);
SET @legacy_yummy_about_image = (
  SELECT COALESCE(ps.image_url, '')
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 2 AND ps.section_type = 'about_section'
  LIMIT 1
);

SET @legacy_yummy_steps_json = (
  SELECT JSON_ARRAYAGG(
    JSON_OBJECT(
      'title', ps.title,
      'body', COALESCE(ps.content, ''),
      'image', COALESCE(ps.image_url, '')
    )
  )
  FROM Haarlem_legacy_import.page_sections ps
  WHERE ps.page_id = 2 AND ps.section_type = 'how_it_works'
);

SET @legacy_yummy_cards_json = (
  SELECT JSON_ARRAYAGG(
    JSON_OBJECT(
      'title', q.title,
      'meta', q.cuisines,
      'price', q.price_label,
      'time', q.session_label,
      'location', q.location_label,
      'image', q.card_image,
      'href', CONCAT('/yummy/', q.slug)
    )
  )
  FROM (
    SELECT
      e.id,
      e.title,
      e.slug,
      COALESCE(loc.address, e.title) AS location_label,
      COALESCE(img_card.file_name, e.hero_image, '') AS card_image,
      COALESCE(cu.cuisines, 'Yummy') AS cuisines,
      CONCAT('€', FORMAT(COALESCE(price.regular_price, 0), 2), ' / €', FORMAT(COALESCE(price.reduced_price, 0), 2)) AS price_label,
      CONCAT(COALESCE(sess.session_count, 0), ' sessions') AS session_label
    FROM Haarlem_legacy_import.events e
    JOIN Haarlem_legacy_import.event_types et
      ON et.id = e.event_type_id AND LOWER(et.name) = 'yummy'
    LEFT JOIN (
      SELECT s.event_id, MIN(s.location_id) AS location_id, COUNT(*) AS session_count
      FROM Haarlem_legacy_import.sessions s
      GROUP BY s.event_id
    ) sess ON sess.event_id = e.id
    LEFT JOIN Haarlem_legacy_import.locations loc ON loc.id = sess.location_id
    LEFT JOIN (
      SELECT i.event_id, MAX(CASE WHEN i.image_type = 'card_image' THEN i.file_name END) AS file_name
      FROM Haarlem_legacy_import.images i
      GROUP BY i.event_id
    ) img_card ON img_card.event_id = e.id
    LEFT JOIN (
      SELECT
        s.event_id,
        MIN(CASE WHEN tp.ticket_type_id = 1 THEN tp.price END) AS regular_price,
        MIN(CASE WHEN tp.ticket_type_id = 2 THEN tp.price END) AS reduced_price
      FROM Haarlem_legacy_import.sessions s
      LEFT JOIN Haarlem_legacy_import.ticket_prices tp ON tp.session_id = s.id
      GROUP BY s.event_id
    ) price ON price.event_id = e.id
    LEFT JOIN (
      SELECT yc.event_id, GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS cuisines
      FROM Haarlem_legacy_import.yummy_cuisines yc
      JOIN Haarlem_legacy_import.cuisines c ON c.id = yc.cuisine_id
      GROUP BY yc.event_id
    ) cu ON cu.event_id = e.id
    ORDER BY e.id
  ) q
);

SET @legacy_yummy_details_json = (
  SELECT JSON_ARRAYAGG(
    JSON_OBJECT(
      'event_id', q.event_id,
      'title', q.title,
      'slug', q.slug,
      'about_title', q.about_title,
      'about_body', q.about_body,
      'sessions_title', q.sessions_title,
      'sessions_body', q.sessions_body,
      'pricing_title', q.pricing_title,
      'pricing_body', q.pricing_body,
      'chef_name', q.chef_name,
      'chef_bio', q.chef_bio,
      'gallery_images', q.gallery_images
    )
  )
  FROM (
    SELECT
      e.id AS event_id,
      e.title,
      e.slug,
      MAX(CASE WHEN ps.section_type = 'about_us' THEN ps.title END) AS about_title,
      MAX(CASE WHEN ps.section_type = 'about_us' THEN ps.content END) AS about_body,
      MAX(CASE WHEN ps.section_type = 'sessions_timing' THEN ps.title END) AS sessions_title,
      MAX(CASE WHEN ps.section_type = 'sessions_timing' THEN ps.content END) AS sessions_body,
      MAX(CASE WHEN ps.section_type = 'pricing' THEN ps.title END) AS pricing_title,
      MAX(CASE WHEN ps.section_type = 'pricing' THEN ps.content END) AS pricing_body,
      MAX(CASE WHEN ps.section_type = 'chef' THEN ps.title END) AS chef_name,
      MAX(CASE WHEN ps.section_type = 'chef' THEN ps.content END) AS chef_bio,
      JSON_ARRAY(
        MAX(CASE WHEN i.image_type = 'restaurant_entrance' THEN i.file_name END),
        MAX(CASE WHEN i.image_type = 'interior_seating_area' THEN i.file_name END),
        MAX(CASE WHEN i.image_type = 'decoration' THEN i.file_name END),
        MAX(CASE WHEN i.image_type = 'dish' THEN i.file_name END)
      ) AS gallery_images
    FROM Haarlem_legacy_import.events e
    JOIN Haarlem_legacy_import.event_types et
      ON et.id = e.event_type_id AND LOWER(et.name) = 'yummy'
    LEFT JOIN Haarlem_legacy_import.pages p ON p.event_id = e.id
    LEFT JOIN Haarlem_legacy_import.page_sections ps ON ps.page_id = p.id
    LEFT JOIN Haarlem_legacy_import.images i ON i.event_id = e.id
    GROUP BY e.id, e.title, e.slug
    ORDER BY e.id
  ) q
);

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@yummy_hero_id, 'eyebrow', 'Hero eyebrow', 'text', 'FOOD FESTIVAL'),
  (@yummy_hero_id, 'title', 'Hero title', 'text', @legacy_yummy_hero_title),
  (@yummy_hero_id, 'subline', 'Hero subline', 'text', 'Taste Haarlem'),
  (@yummy_hero_id, 'subtitle', 'Hero subtitle', 'text', @legacy_yummy_hero_body),
  (@yummy_hero_id, 'background_image_url', 'Hero background image', 'text', @legacy_yummy_hero_image)
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@yummy_about_id, 'chip_label', 'About chip label', 'text', 'About'),
  (@yummy_about_id, 'title', 'About title', 'text', @legacy_yummy_about_title),
  (@yummy_about_id, 'paragraph_one', 'About paragraph one', 'text', @legacy_yummy_about_body),
  (@yummy_about_id, 'main_image_url', 'About image', 'text', @legacy_yummy_about_image),
  (@yummy_about_id, 'button_label', 'About button label', 'text', 'Explore Restaurants'),
  (@yummy_about_id, 'button_href', 'About button href', 'text', '/yummy'),
  (@yummy_about_id, 'steps_json', 'How it works steps JSON', 'text', @legacy_yummy_steps_json)
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@yummy_highlights_id, 'title', 'Highlights title', 'text', 'Our Restaurants'),
  (@yummy_highlights_id, 'filters_label', 'Filters label', 'text', 'Cuisine'),
  (@yummy_highlights_id, 'filters_csv', 'Filters CSV', 'text', 'All,French,Dutch,European,Seafood,Vegan,Modern'),
  (@yummy_highlights_id, 'cards_json', 'Restaurant cards JSON', 'text', @legacy_yummy_cards_json),
  (@yummy_highlights_id, 'details_json', 'Restaurant details JSON', 'text', @legacy_yummy_details_json)
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

INSERT INTO Haarlem_festival.cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
  (@yummy_promo_id, 'title', 'Promo title', 'text', 'Reserve your table'),
  (@yummy_promo_id, 'body', 'Promo body', 'text', 'Select your restaurant, pick a session, and complete your booking for the Haarlem Yummy experience.'),
  (@yummy_promo_id, 'button_label', 'Promo button label', 'text', 'Book Yummy'),
  (@yummy_promo_id, 'button_href', 'Promo button href', 'text', '/yummy')
ON DUPLICATE KEY UPDATE
  field_type = VALUES(field_type),
  field_label = VALUES(field_label),
  text_value = VALUES(text_value),
  number_value = NULL,
  boolean_value = NULL,
  media_id = NULL;

COMMIT;

-- Optional verification
SELECT p.slug, p.event_name, COUNT(s.id) AS section_count
FROM Haarlem_festival.cms_pages p
LEFT JOIN Haarlem_festival.cms_sections s ON s.page_id = p.id
GROUP BY p.id, p.slug, p.event_name
ORDER BY p.id;
