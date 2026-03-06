USE Haarlem_festival;

START TRANSACTION;

SET @now_ts = NOW();

-- Ensure core CMS pages exist
INSERT INTO cms_pages (slug, display_name, event_name, publication_status, published_at)
VALUES ('homepage-v2', 'Homepage V2', 'homepage', 'draft', NULL)
ON DUPLICATE KEY UPDATE display_name = VALUES(display_name), event_name = VALUES(event_name);

INSERT INTO cms_pages (slug, display_name, event_name, publication_status, published_at)
VALUES ('story', 'Story', 'story', 'published', @now_ts)
ON DUPLICATE KEY UPDATE display_name = VALUES(display_name), event_name = VALUES(event_name);

INSERT INTO cms_pages (slug, display_name, event_name, publication_status, published_at)
VALUES ('yummy', 'Yummy', 'yummy', 'published', @now_ts)
ON DUPLICATE KEY UPDATE display_name = VALUES(display_name), event_name = VALUES(event_name), publication_status = VALUES(publication_status);

SET @homepage_page_id = (SELECT id FROM cms_pages WHERE event_name = 'homepage' ORDER BY id LIMIT 1);
SET @story_page_id = (SELECT id FROM cms_pages WHERE event_name = 'story' ORDER BY id LIMIT 1);
SET @yummy_page_id = (SELECT id FROM cms_pages WHERE event_name = 'yummy' ORDER BY id LIMIT 1);

-- -------------------------
-- Preserve legacy homepage data inside CMS (non-destructive)
-- -------------------------
INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled)
VALUES (@homepage_page_id, 'legacy_home_hero', 'Legacy Home Hero', 50, 1)
ON DUPLICATE KEY UPDATE section_title = VALUES(section_title), display_order = VALUES(display_order), is_enabled = VALUES(is_enabled);
SET @legacy_home_hero_id = (SELECT id FROM cms_sections WHERE page_id = @homepage_page_id AND section_key = 'legacy_home_hero' LIMIT 1);

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@legacy_home_hero_id, 'title', 'Legacy hero title', 'text', 'Haarlem Festival 2026'),
(@legacy_home_hero_id, 'subtitle', 'Legacy hero subtitle', 'text', 'Four days of jazz, dance, food, history and stories in the heart of Haarlem.'),
(@legacy_home_hero_id, 'image_url', 'Legacy hero image', 'text', 'home_hero_main.png')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled)
VALUES (@homepage_page_id, 'legacy_home_about', 'Legacy Home About', 51, 1)
ON DUPLICATE KEY UPDATE section_title = VALUES(section_title), display_order = VALUES(display_order), is_enabled = VALUES(is_enabled);
SET @legacy_home_about_id = (SELECT id FROM cms_sections WHERE page_id = @homepage_page_id AND section_key = 'legacy_home_about' LIMIT 1);

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@legacy_home_about_id, 'title', 'Legacy about title', 'text', 'Experience THE FESTIVAL'),
(@legacy_home_about_id, 'body', 'Legacy about body', 'html', 'The Haarlem Festival brings together the best of music, culture, food and history across the city. Join thousands of visitors for an unforgettable experience in one of the Netherlands most beautiful cities.'),
(@legacy_home_about_id, 'image_url', 'Legacy about image', 'text', 'about_us_main.png')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled)
VALUES (@homepage_page_id, 'legacy_home_event_cards', 'Legacy Home Event Cards', 52, 1)
ON DUPLICATE KEY UPDATE section_title = VALUES(section_title), display_order = VALUES(display_order), is_enabled = VALUES(is_enabled);
SET @legacy_home_cards_id = (SELECT id FROM cms_sections WHERE page_id = @homepage_page_id AND section_key = 'legacy_home_event_cards' LIMIT 1);

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@legacy_home_cards_id, 'cards_json', 'Legacy home event cards JSON', 'text', '[{"title":"Jazz","body":"Live jazz performances across iconic Haarlem venues.","image":"jazz_card.jpg"},{"title":"Yummy","body":"Fine dining experiences at Haarlem''s best restaurants.","image":"yummy_card.jpg"},{"title":"Dance","body":"Late night dance events with world-class DJs.","image":"dance_card.jpg"},{"title":"Stories","body":"Fascinating stories from the heart of Haarlem.","image":"stories_card.jpg"},{"title":"History","body":"Explore the rich history of Haarlem.","image":"history_card.jpg"}]')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

-- Keep legacy story reference linked in Story page
INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled)
VALUES (@story_page_id, 'legacy_story_reference', 'Legacy Story Reference', 90, 1)
ON DUPLICATE KEY UPDATE section_title = VALUES(section_title), display_order = VALUES(display_order), is_enabled = VALUES(is_enabled);
SET @legacy_story_ref_id = (SELECT id FROM cms_sections WHERE page_id = @story_page_id AND section_key = 'legacy_story_reference' LIMIT 1);

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@legacy_story_ref_id, 'source', 'Legacy source', 'text', 'homepage_event_card'),
(@legacy_story_ref_id, 'title', 'Legacy title', 'text', 'Stories'),
(@legacy_story_ref_id, 'body', 'Legacy body', 'text', 'Fascinating stories from the heart of Haarlem.'),
(@legacy_story_ref_id, 'image_url', 'Legacy card image', 'text', 'stories_card.jpg')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

-- -------------------------
-- Create/Upsert Yummy as a first-class CMS event (Story/Homepage-like structure)
-- -------------------------
INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled)
VALUES
(@yummy_page_id, 'hero', 'Hero', 1, 1),
(@yummy_page_id, 'about', 'About Yummy', 2, 1),
(@yummy_page_id, 'highlights', 'Restaurant Highlights', 3, 1),
(@yummy_page_id, 'promo', 'Promo', 4, 1)
ON DUPLICATE KEY UPDATE section_title = VALUES(section_title), display_order = VALUES(display_order), is_enabled = VALUES(is_enabled);

SET @yummy_hero_id = (SELECT id FROM cms_sections WHERE page_id = @yummy_page_id AND section_key = 'hero' LIMIT 1);
SET @yummy_about_id = (SELECT id FROM cms_sections WHERE page_id = @yummy_page_id AND section_key = 'about' LIMIT 1);
SET @yummy_highlights_id = (SELECT id FROM cms_sections WHERE page_id = @yummy_page_id AND section_key = 'highlights' LIMIT 1);
SET @yummy_promo_id = (SELECT id FROM cms_sections WHERE page_id = @yummy_page_id AND section_key = 'promo' LIMIT 1);

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@yummy_hero_id, 'eyebrow', 'Hero eyebrow', 'text', 'FOOD FESTIVAL'),
(@yummy_hero_id, 'title', 'Hero title', 'text', 'YUMMY!'),
(@yummy_hero_id, 'subline', 'Hero subline', 'text', 'Taste Haarlem'),
(@yummy_hero_id, 'subtitle', 'Hero subtitle', 'text', 'Enjoy special festival menus, unique flavors, and local restaurants at their best. Discover, dine, and enjoy the city\'s culinary side.'),
(@yummy_hero_id, 'background_image_url', 'Hero background image', 'text', 'yummy_hero_salad.png')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@yummy_about_id, 'chip_label', 'About chip label', 'text', 'About'),
(@yummy_about_id, 'title', 'About title', 'text', 'The YUMMY Experience'),
(@yummy_about_id, 'paragraph_one', 'About paragraph one', 'text', 'YUMMY celebrates the joy of food, craftsmanship, and shared moments. Local restaurants create unique festival menus, giving visitors the chance to taste Haarlem in a fresh and memorable way.'),
(@yummy_about_id, 'main_image_url', 'About image', 'text', 'yummy_taste_of_craft.jpg'),
(@yummy_about_id, 'button_label', 'About button label', 'text', 'Explore Restaurants'),
(@yummy_about_id, 'button_href', 'About button href', 'text', '/yummy'),
(@yummy_about_id, 'steps_json', 'How it works steps JSON', 'text', '[{"title":"Step 1","body":"See all participating YUMMY restaurants and their festival menus.","image":"icon_search.png"},{"title":"Step 2","body":"Select the date and session that fits your schedule.","image":"icon_clock.png"},{"title":"Step 3","body":"Add guests, include any allergies, and confirm your booking.","image":"icon_reserve.png"}]')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@yummy_highlights_id, 'title', 'Highlights title', 'text', 'Our Restaurants'),
(@yummy_highlights_id, 'filters_label', 'Filters label', 'text', 'Cuisine'),
(@yummy_highlights_id, 'filters_csv', 'Filters CSV', 'text', 'All,French,Dutch,European,Seafood,Vegan,Modern'),
(@yummy_highlights_id, 'cards_json', 'Restaurant cards JSON', 'text', '[{"title":"Café de Roemer","meta":"Dutch, European, Seafood","price":"€35 / €17.5","time":"3 sessions","location":"Botermarkt 17, Haarlem","image":"roemer_card.jpg","href":"/yummy"},{"title":"Ratatouille","meta":"French, European, Seafood","price":"€45 / €22.5","time":"3 sessions","location":"Spaarne 96, Haarlem","image":"ratatouille_card.jpg","href":"/yummy"},{"title":"Restaurant ML","meta":"Dutch, European, Seafood","price":"€45 / €22.5","time":"2 sessions","location":"Kleine Houtstraat 70, Haarlem","image":"ml_card.jpg","href":"/yummy"},{"title":"Restaurant Fris","meta":"French, Dutch, European","price":"€45 / €22.5","time":"3 sessions","location":"Twijnderslaan 7, Haarlem","image":"fris_card.jpg","href":"/yummy"},{"title":"New Vegas","meta":"Vegan","price":"€35 / €17.5","time":"3 sessions","location":"Koningstraat 5, Haarlem","image":"vegas_card.jpg","href":"/yummy"},{"title":"Grand Cafe Brinkman","meta":"Dutch, European, Modern","price":"€35 / €17.5","time":"3 sessions","location":"Grote Markt 13, Haarlem","image":"brinkman_card.jpg","href":"/yummy"},{"title":"Urban Frenchy Bistro Toujours","meta":"Dutch, European, Seafood","price":"€35 / €17.5","time":"3 sessions","location":"Oude Groenmarkt 10-12, Haarlem","image":"toujours_card.jpg","href":"/yummy"}]')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value)
VALUES
(@yummy_promo_id, 'title', 'Promo title', 'text', 'Reserve your table'),
(@yummy_promo_id, 'body', 'Promo body', 'text', 'Select your restaurant, pick a session, and complete your booking for the Haarlem Yummy experience.'),
(@yummy_promo_id, 'button_label', 'Promo button label', 'text', 'Book Yummy'),
(@yummy_promo_id, 'button_href', 'Promo button href', 'text', '/yummy')
ON DUPLICATE KEY UPDATE
field_label = VALUES(field_label),
field_type = VALUES(field_type),
text_value = VALUES(text_value),
number_value = NULL,
boolean_value = NULL,
media_id = NULL;

COMMIT;
