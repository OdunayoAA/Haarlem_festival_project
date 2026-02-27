<?php

namespace App\Repository;

use App\Models\Homepage;

final class HomepageRepository extends EventCmsRepository implements IHomepageRepository
{
    private const HOMEPAGE_EVENT = 'homepage';

    public function get(): Homepage
    {
        $pageId = $this->ensureHomepagePageId();
        $this->ensureHomepageStructure($pageId);

        $rows = $this->fetchAll(
            "SELECT s.section_key, f.field_key, f.field_type, f.text_value, f.number_value
             FROM cms_sections s
             INNER JOIN cms_fields f ON f.section_id = s.id
             WHERE s.page_id = ?",
            [$pageId]
        );

        $storedValuesByField = [];
        foreach ($rows as $row) {
            $fieldMapKey = $this->buildFieldMapKey((string)$row['section_key'], (string)$row['field_key']);
            $storedValuesByField[$fieldMapKey] = $this->extractStoredFieldValue($row);
        }

        return $this->mapHomepageFromStoredFields($storedValuesByField);
    }

    public function update(Homepage $homepage): void
    {
        $pageId = $this->ensureHomepagePageId();
        $this->ensureHomepageStructure($pageId);

        foreach ($this->homepageFieldDefinitions() as $definition) {
            $propertyName = $definition['property'];
            $value = $homepage->{$propertyName};

            $this->upsertFieldValue(
                $pageId,
                $definition['section'],
                $definition['field'],
                $definition['type'],
                $definition['label'],
                $value
            );
        }
    }

    public function saveImage(string $fieldKey, string $path): void
    {
        $definition = $this->findDefinitionByProperty($fieldKey);
        if (!$definition) {
            return;
        }

        $pageId = $this->ensureHomepagePageId();
        $this->ensureHomepageStructure($pageId);

        $this->upsertFieldValue(
            $pageId,
            $definition['section'],
            $definition['field'],
            $definition['type'],
            $definition['label'],
            $path
        );
    }

    private function mapHomepageFromStoredFields(array $storedValuesByField): Homepage
    {
        $homepage = new Homepage();
        $defaultHomepage = new Homepage();

        foreach ($this->homepageFieldDefinitions() as $definition) {
            $propertyName = $definition['property'];
            $fieldMapKey = $this->buildFieldMapKey($definition['section'], $definition['field']);

            if (array_key_exists($fieldMapKey, $storedValuesByField)) {
                $resolvedValue = $storedValuesByField[$fieldMapKey];
            } else {
                $resolvedValue = $defaultHomepage->{$propertyName};
            }

            if ($definition['type'] === 'number') {
                $resolvedValue = (int)$resolvedValue;
            }

            $homepage->{$propertyName} = $resolvedValue;
        }

        return $homepage;
    }

    private function ensureHomepagePageId(): int
    {
        $existingPageId = $this->findPageIdByEventName(self::HOMEPAGE_EVENT);
        if ($existingPageId !== null) {
            return $existingPageId;
        }

        return $this->ensureEventPageId(self::HOMEPAGE_EVENT, self::HOMEPAGE_EVENT, 'Homepage CMS');
    }

    private function ensureHomepageStructure(int $pageId): void
    {
        foreach ($this->homepageFieldDefinitions() as $definition) {
            $sectionId = $this->ensureSectionId($pageId, $definition['section']);
            $this->ensureFieldExists($sectionId, $definition);
        }
    }

    private function ensureFieldExists(int $sectionId, array $definition): void
    {
        if ($this->findFieldId($sectionId, (string)$definition['field']) !== null) {
            return;
        }

        $defaultHomepage = new Homepage();
        $defaultValue = $defaultHomepage->{$definition['property']};
        [$textValue, $numberValue] = $this->splitValueByFieldType($definition['type'], $defaultValue);

        $this->exec(
            'INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value, number_value, boolean_value, media_id, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, NOW(), NOW())',
            [$sectionId, $definition['field'], $definition['label'], $definition['type'], $textValue, $numberValue]
        );
    }

    private function findDefinitionByProperty(string $propertyName): ?array
    {
        foreach ($this->homepageFieldDefinitions() as $definition) {
            if ($definition['property'] === $propertyName) {
                return $definition;
            }
        }
        return null;
    }

    private function buildFieldMapKey(string $sectionKey, string $fieldKey): string
    {
        return $sectionKey . '.' . $fieldKey;
    }

    private function homepageFieldDefinitions(): array
    {
        return [
            ['section' => 'hero', 'field' => 'hero_image_path', 'property' => 'hero_image_path', 'type' => 'text', 'label' => 'Hero image path'],
            ['section' => 'hero', 'field' => 'hero_kicker', 'property' => 'hero_kicker', 'type' => 'text', 'label' => 'Hero kicker'],
            ['section' => 'hero', 'field' => 'hero_title', 'property' => 'hero_title', 'type' => 'text', 'label' => 'Hero title'],
            ['section' => 'hero', 'field' => 'hero_subtitle', 'property' => 'hero_subtitle', 'type' => 'text', 'label' => 'Hero subtitle'],

            ['section' => 'stats', 'field' => 'stats_days', 'property' => 'stats_days', 'type' => 'number', 'label' => 'Stats days'],
            ['section' => 'stats', 'field' => 'stats_event_count', 'property' => 'stats_event_count', 'type' => 'number', 'label' => 'Stats event count'],
            ['section' => 'stats', 'field' => 'stats_venue_count_label', 'property' => 'stats_venue_count_label', 'type' => 'text', 'label' => 'Stats venue label'],
            ['section' => 'stats', 'field' => 'stats_image_left_path', 'property' => 'stats_image_left_path', 'type' => 'text', 'label' => 'Stats image left'],
            ['section' => 'stats', 'field' => 'stats_image_right_path', 'property' => 'stats_image_right_path', 'type' => 'text', 'label' => 'Stats image right'],

            ['section' => 'about', 'field' => 'about_kicker', 'property' => 'about_kicker', 'type' => 'text', 'label' => 'About kicker'],
            ['section' => 'about', 'field' => 'about_title', 'property' => 'about_title', 'type' => 'text', 'label' => 'About title'],
            ['section' => 'about', 'field' => 'about_body_html', 'property' => 'about_body_html', 'type' => 'html', 'label' => 'About body html'],

            ['section' => 'explore', 'field' => 'explore_kicker', 'property' => 'explore_kicker', 'type' => 'text', 'label' => 'Explore kicker'],
            ['section' => 'explore', 'field' => 'explore_title', 'property' => 'explore_title', 'type' => 'text', 'label' => 'Explore title'],
            ['section' => 'explore', 'field' => 'explore_body_html', 'property' => 'explore_body_html', 'type' => 'html', 'label' => 'Explore body html'],
            ['section' => 'explore', 'field' => 'explore_btn_label', 'property' => 'explore_btn_label', 'type' => 'text', 'label' => 'Explore button label'],
            ['section' => 'explore', 'field' => 'explore_btn_href', 'property' => 'explore_btn_href', 'type' => 'url', 'label' => 'Explore button href'],

            ['section' => 'explore_tiles', 'field' => 'explore_tile_a_mode', 'property' => 'explore_tile_a_mode', 'type' => 'text', 'label' => 'Explore tile A mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_a_text', 'property' => 'explore_tile_a_text', 'type' => 'text', 'label' => 'Explore tile A text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_a_image_path', 'property' => 'explore_tile_a_image_path', 'type' => 'text', 'label' => 'Explore tile A image'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_b_mode', 'property' => 'explore_tile_b_mode', 'type' => 'text', 'label' => 'Explore tile B mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_b_text', 'property' => 'explore_tile_b_text', 'type' => 'text', 'label' => 'Explore tile B text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_b_image_path', 'property' => 'explore_tile_b_image_path', 'type' => 'text', 'label' => 'Explore tile B image'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_c_mode', 'property' => 'explore_tile_c_mode', 'type' => 'text', 'label' => 'Explore tile C mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_c_text', 'property' => 'explore_tile_c_text', 'type' => 'text', 'label' => 'Explore tile C text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_c_image_path', 'property' => 'explore_tile_c_image_path', 'type' => 'text', 'label' => 'Explore tile C image'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_d_mode', 'property' => 'explore_tile_d_mode', 'type' => 'text', 'label' => 'Explore tile D mode'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_d_text', 'property' => 'explore_tile_d_text', 'type' => 'text', 'label' => 'Explore tile D text'],
            ['section' => 'explore_tiles', 'field' => 'explore_tile_d_image_path', 'property' => 'explore_tile_d_image_path', 'type' => 'text', 'label' => 'Explore tile D image'],

            ['section' => 'history', 'field' => 'history_image_path', 'property' => 'history_image_path', 'type' => 'text', 'label' => 'History image path'],
            ['section' => 'history', 'field' => 'history_kicker', 'property' => 'history_kicker', 'type' => 'text', 'label' => 'History kicker'],
            ['section' => 'history', 'field' => 'history_title', 'property' => 'history_title', 'type' => 'text', 'label' => 'History title'],
            ['section' => 'history', 'field' => 'history_body_html', 'property' => 'history_body_html', 'type' => 'html', 'label' => 'History body html'],
            ['section' => 'history', 'field' => 'history_btn_label', 'property' => 'history_btn_label', 'type' => 'text', 'label' => 'History button label'],
            ['section' => 'history', 'field' => 'history_btn_href', 'property' => 'history_btn_href', 'type' => 'url', 'label' => 'History button href'],

            ['section' => 'stories', 'field' => 'stories_image_path', 'property' => 'stories_image_path', 'type' => 'text', 'label' => 'Stories image path'],
            ['section' => 'stories', 'field' => 'stories_kicker', 'property' => 'stories_kicker', 'type' => 'text', 'label' => 'Stories kicker'],
            ['section' => 'stories', 'field' => 'stories_title', 'property' => 'stories_title', 'type' => 'text', 'label' => 'Stories title'],
            ['section' => 'stories', 'field' => 'stories_body_html', 'property' => 'stories_body_html', 'type' => 'html', 'label' => 'Stories body html'],
            ['section' => 'stories', 'field' => 'stories_btn_label', 'property' => 'stories_btn_label', 'type' => 'text', 'label' => 'Stories button label'],
            ['section' => 'stories', 'field' => 'stories_btn_href', 'property' => 'stories_btn_href', 'type' => 'url', 'label' => 'Stories button href'],

            ['section' => 'promo_jazz', 'field' => 'promo_jazz_tag', 'property' => 'promo_jazz_tag', 'type' => 'text', 'label' => 'Promo jazz tag'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_title', 'property' => 'promo_jazz_title', 'type' => 'text', 'label' => 'Promo jazz title'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_body', 'property' => 'promo_jazz_body', 'type' => 'text', 'label' => 'Promo jazz body'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_image_path', 'property' => 'promo_jazz_image_path', 'type' => 'text', 'label' => 'Promo jazz image'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_btn_label', 'property' => 'promo_jazz_btn_label', 'type' => 'text', 'label' => 'Promo jazz button label'],
            ['section' => 'promo_jazz', 'field' => 'promo_jazz_btn_href', 'property' => 'promo_jazz_btn_href', 'type' => 'url', 'label' => 'Promo jazz button href'],

            ['section' => 'promo_late', 'field' => 'promo_late_tag', 'property' => 'promo_late_tag', 'type' => 'text', 'label' => 'Promo late tag'],
            ['section' => 'promo_late', 'field' => 'promo_late_title', 'property' => 'promo_late_title', 'type' => 'text', 'label' => 'Promo late title'],
            ['section' => 'promo_late', 'field' => 'promo_late_body', 'property' => 'promo_late_body', 'type' => 'text', 'label' => 'Promo late body'],
            ['section' => 'promo_late', 'field' => 'promo_late_image_path', 'property' => 'promo_late_image_path', 'type' => 'text', 'label' => 'Promo late image'],
            ['section' => 'promo_late', 'field' => 'promo_late_btn_label', 'property' => 'promo_late_btn_label', 'type' => 'text', 'label' => 'Promo late button label'],
            ['section' => 'promo_late', 'field' => 'promo_late_btn_href', 'property' => 'promo_late_btn_href', 'type' => 'url', 'label' => 'Promo late button href'],

            ['section' => 'food', 'field' => 'food_bg_word', 'property' => 'food_bg_word', 'type' => 'text', 'label' => 'Food background word'],
            ['section' => 'food', 'field' => 'food_title', 'property' => 'food_title', 'type' => 'text', 'label' => 'Food title'],
            ['section' => 'food', 'field' => 'food_subtitle', 'property' => 'food_subtitle', 'type' => 'text', 'label' => 'Food subtitle'],
            ['section' => 'food', 'field' => 'food_body_html', 'property' => 'food_body_html', 'type' => 'html', 'label' => 'Food body html'],
            ['section' => 'food', 'field' => 'food_btn_label', 'property' => 'food_btn_label', 'type' => 'text', 'label' => 'Food button label'],
            ['section' => 'food', 'field' => 'food_btn_href', 'property' => 'food_btn_href', 'type' => 'url', 'label' => 'Food button href'],
            ['section' => 'food', 'field' => 'food_image_left_path', 'property' => 'food_image_left_path', 'type' => 'text', 'label' => 'Food image left'],
            ['section' => 'food', 'field' => 'food_image_right_path', 'property' => 'food_image_right_path', 'type' => 'text', 'label' => 'Food image right'],

            ['section' => 'locations', 'field' => 'locations_title', 'property' => 'locations_title', 'type' => 'text', 'label' => 'Locations title'],
            ['section' => 'locations', 'field' => 'locations_subtitle', 'property' => 'locations_subtitle', 'type' => 'text', 'label' => 'Locations subtitle'],
            ['section' => 'locations', 'field' => 'locations_filter_title', 'property' => 'locations_filter_title', 'type' => 'text', 'label' => 'Locations filter title'],
            ['section' => 'locations', 'field' => 'locations_filter_help', 'property' => 'locations_filter_help', 'type' => 'text', 'label' => 'Locations filter help'],
            ['section' => 'locations', 'field' => 'locations_filter_show_all_label', 'property' => 'locations_filter_show_all_label', 'type' => 'text', 'label' => 'Locations filter show all label'],
            ['section' => 'locations', 'field' => 'locations_filter_food_label', 'property' => 'locations_filter_food_label', 'type' => 'text', 'label' => 'Locations filter food label'],
            ['section' => 'locations', 'field' => 'locations_filter_music_label', 'property' => 'locations_filter_music_label', 'type' => 'text', 'label' => 'Locations filter music label'],
            ['section' => 'locations', 'field' => 'locations_filter_jazz_label', 'property' => 'locations_filter_jazz_label', 'type' => 'text', 'label' => 'Locations filter jazz label'],
            ['section' => 'locations', 'field' => 'locations_filter_story_label', 'property' => 'locations_filter_story_label', 'type' => 'text', 'label' => 'Locations filter story label'],
            ['section' => 'locations', 'field' => 'locations_filter_history_label', 'property' => 'locations_filter_history_label', 'type' => 'text', 'label' => 'Locations filter history label'],
            ['section' => 'locations', 'field' => 'locations_filter_dance_label', 'property' => 'locations_filter_dance_label', 'type' => 'text', 'label' => 'Locations filter dance label'],
            ['section' => 'locations', 'field' => 'locations_body_html', 'property' => 'locations_body_html', 'type' => 'html', 'label' => 'Locations body html'],
            ['section' => 'locations', 'field' => 'locations_map_image_path', 'property' => 'locations_map_image_path', 'type' => 'text', 'label' => 'Locations map image'],
        ];
    }
}
