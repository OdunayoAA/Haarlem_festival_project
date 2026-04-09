<?php

declare(strict_types=1);

use App\Models\Database\Content\PageSection;
use App\Services\Admin\Support\PageSectionCatalog;
use Phinx\Migration\AbstractMigration;

final class NormalizeCmsPageSectionLayouts extends AbstractMigration
{
    // This normalizes every CMS-owned page so its stored sections match the fixed public layout. //
    public function up(): void
    {
        if (!$this->hasTable('pages') || !$this->hasTable('page_sections') || !$this->hasTable('cms_page_definitions')) {
            return;
        }

        $catalog = new PageSectionCatalog();

        foreach ($this->pagesToNormalize() as $page) {
            $this->normalizePage((int) $page['id'], (string) $page['page_definition_code'], $catalog);
        }
    }

    // This keeps the normalized fixed section layouts in place when rolling back. //
    public function down(): void
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    // This loads the stored pages that are owned by the fixed CMS layout catalog. //
    private function pagesToNormalize(): array
    {
        return $this->fetchAll(
            'SELECT p.id, COALESCE(pd.code, \'\') AS page_definition_code
             FROM pages p
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             ORDER BY p.id ASC'
        );
    }

    // This normalizes one page against its fixed section layout. //
    private function normalizePage(int $pageId, string $pageDefinitionCode, PageSectionCatalog $catalog): void
    {
        $expectedSections = $this->expectedSections($pageId, $catalog->forPageDefinition($pageDefinitionCode));

        if ($expectedSections === []) {
            return;
        }

        $groupedSections = $this->groupSectionsByType($this->storedSections($pageId));
        $matchedSections = $this->matchedSections($expectedSections, $groupedSections);
        $this->deleteRemainingSections($groupedSections);
        $this->storeExpectedSections($pageId, $expectedSections, $matchedSections);
    }

    /**
     * @param string[] $sectionTypes
     * @return PageSection[]
     */
    // This builds the fixed section rows used by the cleanup migration. //
    private function expectedSections(int $pageId, array $sectionTypes): array
    {
        $items = [];

        foreach ($sectionTypes as $index => $type) {
            $items[] = new PageSection(page_id: $pageId, section_type: $type, sort_order: $index + 1, is_visible: true);
        }

        return $items;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    // This loads the stored sections for one page in public render order. //
    private function storedSections(int $pageId): array
    {
        return $this->fetchAll(
            'SELECT id, page_id, section_type, title, content, image_url, sort_order, is_visible, button_text, button_url, subtitle, label_text
             FROM page_sections
             WHERE page_id = ' . $pageId . '
             ORDER BY sort_order ASC, id ASC'
        );
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<string, array<int, array<string, mixed>>>
     */
    // This groups stored sections by their section type while preserving occurrence order. //
    private function groupSectionsByType(array $rows): array
    {
        $grouped = [];

        foreach ($rows as $row) {
            $grouped[(string) $row['section_type']][] = $row;
        }

        return $grouped;
    }

    /**
     * @param PageSection[] $expectedSections
     * @param array<string, array<int, array<string, mixed>>> $groupedSections
     * @return array<int, array<string, mixed>|null>
     */
    // This matches stored sections onto the fixed layout in occurrence order. //
    private function matchedSections(array $expectedSections, array &$groupedSections): array
    {
        $matched = [];

        foreach ($expectedSections as $expectedSection) {
            $sectionType = $expectedSection->section_type;
            $matched[] = empty($groupedSections[$sectionType]) ? null : array_shift($groupedSections[$sectionType]);
        }

        return $matched;
    }

    /**
     * @param array<string, array<int, array<string, mixed>>> $groupedSections
     */
    // This deletes the leftover stored sections that do not belong to the fixed layout. //
    private function deleteRemainingSections(array $groupedSections): void
    {
        foreach ($groupedSections as $rows) {
            foreach ($rows as $row) {
                $this->execute('DELETE FROM page_sections WHERE id = ' . (int) $row['id']);
            }
        }
    }

    /**
     * @param PageSection[] $expectedSections
     * @param array<int, array<string, mixed>|null> $matchedSections
     */
    // This inserts missing sections and normalizes the order of the kept sections. //
    private function storeExpectedSections(int $pageId, array $expectedSections, array $matchedSections): void
    {
        foreach ($expectedSections as $index => $expectedSection) {
            $matchedSection = $matchedSections[$index] ?? null;

            if ($matchedSection === null) {
                $this->insertSection($pageId, $expectedSection);
                continue;
            }

            $this->updateSortOrder((int) $matchedSection['id'], (int) ($expectedSection->sort_order ?? 0));
        }
    }

    // This inserts one missing fixed section into the selected page. //
    private function insertSection(int $pageId, PageSection $section): void
    {
        $this->execute(sprintf(
            "INSERT INTO page_sections (page_id, section_type, title, content, image_url, sort_order, is_visible, button_text, button_url, subtitle, label_text) VALUES (%d, %s, %s, %s, %s, %d, %d, %s, %s, %s, %s)",
            $pageId,
            $this->quoted($section->section_type),
            $this->quoted($section->title),
            $this->quoted($section->content),
            $this->quoted($section->image_url),
            (int) ($section->sort_order ?? 0),
            $section->is_visible ? 1 : 0,
            $this->quoted($section->button_text),
            $this->quoted($section->button_url),
            $this->quoted($section->subtitle),
            $this->quoted($section->label_text),
        ));
    }

    // This updates one kept section so it follows the fixed public order. //
    private function updateSortOrder(int $sectionId, int $sortOrder): void
    {
        $this->execute('UPDATE page_sections SET sort_order = ' . $sortOrder . ' WHERE id = ' . $sectionId);
    }

    // This safely quotes one scalar SQL value for the layout cleanup migration. //
    private function quoted(?string $value): string
    {
        return $value === null ? 'NULL' : "'" . str_replace("'", "''", $value) . "'";
    }
}
