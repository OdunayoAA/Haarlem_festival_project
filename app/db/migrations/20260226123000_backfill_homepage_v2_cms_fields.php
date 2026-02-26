<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class BackfillHomepageV2CmsFields extends AbstractMigration
{
    private const HOMEPAGE_V2_SLUG = 'homepage-v2';

    public function up(): void
    {
        if (!$this->hasTable('homepage_content') || !$this->hasTable('cms_pages') || !$this->hasTable('cms_sections') || !$this->hasTable('cms_fields')) {
            return;
        }

        $homepageRow = $this->fetchRow('SELECT * FROM homepage_content WHERE id = 1 LIMIT 1');
        if (!$homepageRow) {
            return;
        }

        $pdo = $this->getAdapter()->getConnection();

        $pageId = $this->ensureHomepageV2PageId($pdo);

        foreach ($this->fieldDefinitions() as $definition) {
            $sectionId = $this->ensureSectionId($pdo, $pageId, $definition['section']);
            $this->insertFieldIfMissing($pdo, $sectionId, $definition, $homepageRow);
        }
    }

    public function down(): void
    {
        // Non-destructive migration: keep backfilled CMS data intact.
    }

    private function ensureHomepageV2PageId(\PDO $pdo): int
    {
        $select = $pdo->prepare('SELECT id FROM cms_pages WHERE slug = ? LIMIT 1');
        $select->execute([self::HOMEPAGE_V2_SLUG]);
        $existingPageId = (int)($select->fetchColumn() ?: 0);

        if ($existingPageId > 0) {
            return $existingPageId;
        }

        $insert = $pdo->prepare("INSERT INTO cms_pages (slug, display_name, event_name, publication_status, created_at, updated_at)
            VALUES (?, 'Homepage V2', 'homepage', 'draft', NOW(), NOW())");
        $insert->execute([self::HOMEPAGE_V2_SLUG]);

        return (int)$pdo->lastInsertId();
    }

    private function ensureSectionId(\PDO $pdo, int $pageId, string $sectionKey): int
    {
        $select = $pdo->prepare('SELECT id FROM cms_sections WHERE page_id = ? AND section_key = ? LIMIT 1');
        $select->execute([$pageId, $sectionKey]);
        $existingSectionId = (int)($select->fetchColumn() ?: 0);

        if ($existingSectionId > 0) {
            return $existingSectionId;
        }

        $insert = $pdo->prepare('INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled, created_at, updated_at)
            VALUES (?, ?, ?, 1, 1, NOW(), NOW())');
        $insert->execute([$pageId, $sectionKey, ucwords(str_replace('_', ' ', $sectionKey))]);

        return (int)$pdo->lastInsertId();
    }

    private function insertFieldIfMissing(\PDO $pdo, int $sectionId, array $definition, array $homepageRow): void
    {
        $select = $pdo->prepare('SELECT id FROM cms_fields WHERE section_id = ? AND field_key = ? LIMIT 1');
        $select->execute([$sectionId, $definition['field']]);
        $existingFieldId = (int)($select->fetchColumn() ?: 0);

        if ($existingFieldId > 0) {
            return;
        }

        $valueFromLegacyTable = $homepageRow[$definition['legacy_column']] ?? null;

        $textValue = null;
        $numberValue = null;

        if ($definition['type'] === 'number') {
            $numberValue = $valueFromLegacyTable !== null ? (float)$valueFromLegacyTable : null;
        } else {
            $textValue = $valueFromLegacyTable !== null ? (string)$valueFromLegacyTable : null;
        }

        $insert = $pdo->prepare('INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value, number_value, boolean_value, media_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, NOW(), NOW())');

        $insert->execute([
            $sectionId,
            $definition['field'],
            $definition['label'],
            $definition['type'],
            $textValue,
            $numberValue,
        ]);
    }

    private function fieldDefinitions(): array
    {
        return [
            ['section' => 'hero', 'field' => 'hero_image_path', 'legacy_column' => 'hero_image_path', 'type' => 'text', 'label' => 'Hero image path'],
            ['section' => 'hero', 'field' => 'hero_kicker', 'legacy_column' => 'hero_kicker', 'type' => 'text', 'label' => 'Hero kicker'],
            ['section' => 'hero', 'field' => 'hero_title', 'legacy_column' => 'hero_title', 'type' => 'text', 'label' => 'Hero title'],
            ['section' => 'hero', 'field' => 'hero_subtitle', 'legacy_column' => 'hero_subtitle', 'type' => 'text', 'label' => 'Hero subtitle'],

            ['section' => 'stats', 'field' => 'stats_days', 'legacy_column' => 'stats_days', 'type' => 'number', 'label' => 'Stats days'],
            ['section' => 'stats', 'field' => 'stats_event_count', 'legacy_column' => 'stats_event_count', 'type' => 'number', 'label' => 'Stats event count'],
            ['section' => 'stats', 'field' => 'stats_venue_count_label', 'legacy_column' => 'stats_venue_count_label', 'type' => 'text', 'label' => 'Stats venue label'],
            ['section' => 'stats', 'field' => 'stats_image_left_path', 'legacy_column' => 'stats_image_left_path', 'type' => 'text', 'label' => 'Stats image left'],
            ['section' => 'stats', 'field' => 'stats_image_right_path', 'legacy_column' => 'stats_image_right_path', 'type' => 'text', 'label' => 'Stats image right'],

            ['section' => 'about', 'field' => 'about_kicker', 'legacy_column' => 'about_kicker', 'type' => 'text', 'label' => 'About kicker'],
            ['section' => 'about', 'field' => 'about_title', 'legacy_column' => 'about_title', 'type' => 'text', 'label' => 'About title'],
            ['section' => 'about', 'field' => 'about_body_html', 'legacy_column' => 'about_body_html', 'type' => 'html', 'label' => 'About body html'],

            ['section' => 'explore', 'field' => 'explore_kicker', 'legacy_column' => 'explore_kicker', 'type' => 'text', 'label' => 'Explore kicker'],
            ['section' => 'explore', 'field' => 'explore_title', 'legacy_column' => 'explore_title', 'type' => 'text', 'label' => 'Explore title'],
            ['section' => 'explore', 'field' => 'explore_body_html', 'legacy_column' => 'explore_body_html', 'type' => 'html', 'label' => 'Explore body html'],
            ['section' => 'explore', 'field' => 'explore_btn_label', 'legacy_column' => 'explore_btn_label', 'type' => 'text', 'label' => 'Explore button label'],
            ['section' => 'explore', 'field' => 'explore_btn_href', 'legacy_column' => 'explore_btn_href', 'type' => 'url', 'label' => 'Explore button href'],

            ['section' => 'explore_tiles', 'field' => 'explore_tile_a_mode', 'legacy_column' => 'explore_tile_a_mode', 'type' => 'text', 'label' => 'Explore tile A mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_a_text', 'legacy_column' => 'explore_tile_a_text', 'type' => 'text', 'label' => 'Explore tile A text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_a_image_path', 'legacy_column' => 'explore_tile_a_image_path', 'type' => 'text', 'label' => 'Explore tile A image'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_b_mode', 'legacy_column' => 'explore_tile_b_mode', 'type' => 'text', 'label' => 'Explore tile B mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_b_text', 'legacy_column' => 'explore_tile_b_text', 'type' => 'text', 'label' => 'Explore tile B text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_b_image_path', 'legacy_column' => 'explore_tile_b_image_path', 'type' => 'text', 'label' => 'Explore tile B image'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_c_mode', 'legacy_column' => 'explore_tile_c_mode', 'type' => 'text', 'label' => 'Explore tile C mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_c_text', 'legacy_column' => 'explore_tile_c_text', 'type' => 'text', 'label' => 'Explore tile C text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_c_image_path', 'legacy_column' => 'explore_tile_c_image_path', 'type' => 'text', 'label' => 'Explore tile C image'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_d_mode', 'legacy_column' => 'explore_tile_d_mode', 'type' => 'text', 'label' => 'Explore tile D mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_d_text', 'legacy_column' => 'explore_tile_d_text', 'type' => 'text', 'label' => 'Explore tile D text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_d_image_path', 'legacy_column' => 'explore_tile_d_image_path', 'type' => 'text', 'label' => 'Explore tile D image'],

            ['section' => 'history', 'field' => 'history_image_path', 'legacy_column' => 'history_image_path', 'type' => 'text', 'label' => 'History image path'],
            ['section' => 'history', 'field' => 'history_kicker', 'legacy_column' => 'history_kicker', 'type' => 'text', 'label' => 'History kicker'],
            ['section' => 'history', 'field' => 'history_title', 'legacy_column' => 'history_title', 'type' => 'text', 'label' => 'History title'],
            ['section' => 'history', 'field' => 'history_body_html', 'legacy_column' => 'history_body_html', 'type' => 'html', 'label' => 'History body html'],
            ['section' => 'history', 'field' => 'history_btn_label', 'legacy_column' => 'history_btn_label', 'type' => 'text', 'label' => 'History button label'],
            ['section' => 'history', 'field' => 'history_btn_href', 'legacy_column' => 'history_btn_href', 'type' => 'url', 'label' => 'History button href'],

            ['section' => 'stories', 'field' => 'stories_image_path', 'legacy_column' => 'stories_image_path', 'type' => 'text', 'label' => 'Stories image path'],
            ['section' => 'stories', 'field' => 'stories_kicker', 'legacy_column' => 'stories_kicker', 'type' => 'text', 'label' => 'Stories kicker'],
            ['section' => 'stories', 'field' => 'stories_title', 'legacy_column' => 'stories_title', 'type' => 'text', 'label' => 'Stories title'],
            ['section' => 'stories', 'field' => 'stories_body_html', 'legacy_column' => 'stories_body_html', 'type' => 'html', 'label' => 'Stories body html'],
            ['section' => 'stories', 'field' => 'stories_btn_label', 'legacy_column' => 'stories_btn_label', 'type' => 'text', 'label' => 'Stories button label'],
            ['section' => 'stories', 'field' => 'stories_btn_href', 'legacy_column' => 'stories_btn_href', 'type' => 'url', 'label' => 'Stories button href'],

            ['section' => 'promo_jazz', 'field' => 'promo_jazz_tag', 'legacy_column' => 'promo_jazz_tag', 'type' => 'text', 'label' => 'Promo jazz tag'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_title', 'legacy_column' => 'promo_jazz_title', 'type' => 'text', 'label' => 'Promo jazz title'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_body', 'legacy_column' => 'promo_jazz_body', 'type' => 'text', 'label' => 'Promo jazz body'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_image_path', 'legacy_column' => 'promo_jazz_image_path', 'type' => 'text', 'label' => 'Promo jazz image'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_btn_label', 'legacy_column' => 'promo_jazz_btn_label', 'type' => 'text', 'label' => 'Promo jazz button label'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_btn_href', 'legacy_column' => 'promo_jazz_btn_href', 'type' => 'url', 'label' => 'Promo jazz button href'],

            ['section' => 'promo_late', 'field' => 'promo_late_tag', 'legacy_column' => 'promo_late_tag', 'type' => 'text', 'label' => 'Promo late tag'],
            ['section' => 'promo_late', 'field' => 'promo_late_title', 'legacy_column' => 'promo_late_title', 'type' => 'text', 'label' => 'Promo late title'],
            ['section' => 'promo_late', 'field' => 'promo_late_body', 'legacy_column' => 'promo_late_body', 'type' => 'text', 'label' => 'Promo late body'],
            ['section' => 'promo_late', 'field' => 'promo_late_image_path', 'legacy_column' => 'promo_late_image_path', 'type' => 'text', 'label' => 'Promo late image'],
            ['section' => 'promo_late', 'field' => 'promo_late_btn_label', 'legacy_column' => 'promo_late_btn_label', 'type' => 'text', 'label' => 'Promo late button label'],
            ['section' => 'promo_late', 'field' => 'promo_late_btn_href', 'legacy_column' => 'promo_late_btn_href', 'type' => 'url', 'label' => 'Promo late button href'],

            ['section' => 'food', 'field' => 'food_bg_word', 'legacy_column' => 'food_bg_word', 'type' => 'text', 'label' => 'Food background word'],
            ['section' => 'food', 'field' => 'food_title', 'legacy_column' => 'food_title', 'type' => 'text', 'label' => 'Food title'],
            ['section' => 'food', 'field' => 'food_subtitle', 'legacy_column' => 'food_subtitle', 'type' => 'text', 'label' => 'Food subtitle'],
            ['section' => 'food', 'field' => 'food_body_html', 'legacy_column' => 'food_body_html', 'type' => 'html', 'label' => 'Food body html'],
            ['section' => 'food', 'field' => 'food_btn_label', 'legacy_column' => 'food_btn_label', 'type' => 'text', 'label' => 'Food button label'],
            ['section' => 'food', 'field' => 'food_btn_href', 'legacy_column' => 'food_btn_href', 'type' => 'url', 'label' => 'Food button href'],
            ['section' => 'food', 'field' => 'food_image_left_path', 'legacy_column' => 'food_image_left_path', 'type' => 'text', 'label' => 'Food image left'],
            ['section' => 'food', 'field' => 'food_image_right_path', 'legacy_column' => 'food_image_right_path', 'type' => 'text', 'label' => 'Food image right'],

            ['section' => 'locations', 'field' => 'locations_title', 'legacy_column' => 'locations_title', 'type' => 'text', 'label' => 'Locations title'],
            ['section' => 'locations', 'field' => 'locations_subtitle', 'legacy_column' => 'locations_subtitle', 'type' => 'text', 'label' => 'Locations subtitle'],
            ['section' => 'locations', 'field' => 'locations_body_html', 'legacy_column' => 'locations_body_html', 'type' => 'html', 'label' => 'Locations body html'],
            ['section' => 'locations', 'field' => 'locations_map_image_path', 'legacy_column' => 'locations_map_image_path', 'type' => 'text', 'label' => 'Locations map image'],
        ];
    }
}
