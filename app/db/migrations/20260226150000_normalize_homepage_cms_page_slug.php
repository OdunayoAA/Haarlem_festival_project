<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class NormalizeHomepageCmsPageSlug extends AbstractMigration
{
    private const LEGACY_SLUG = 'homepage-v2';
    private const CANONICAL_SLUG = 'homepage';
    private const HOMEPAGE_EVENT = 'homepage';

    public function up(): void
    {
        if (!$this->hasTable('cms_pages') || !$this->hasTable('cms_sections')) {
            return;
        }

        $legacyPage = $this->fetchRow("SELECT id FROM cms_pages WHERE slug = '" . self::LEGACY_SLUG . "' LIMIT 1");
        if (!$legacyPage) {
            return;
        }

        $legacyPageId = (int)$legacyPage['id'];
        $canonicalPage = $this->fetchRow("SELECT id FROM cms_pages WHERE slug = '" . self::CANONICAL_SLUG . "' LIMIT 1");

        if (!$canonicalPage) {
            $this->execute(
                "UPDATE cms_pages
                 SET slug = '" . self::CANONICAL_SLUG . "', event_name = '" . self::HOMEPAGE_EVENT . "', updated_at = NOW()
                 WHERE id = {$legacyPageId}"
            );
            return;
        }

        $canonicalPageId = (int)$canonicalPage['id'];
        $canonicalSectionCount = (int)($this->fetchRow("SELECT COUNT(*) AS count FROM cms_sections WHERE page_id = {$canonicalPageId}")['count'] ?? 0);
        $legacySectionCount = (int)($this->fetchRow("SELECT COUNT(*) AS count FROM cms_sections WHERE page_id = {$legacyPageId}")['count'] ?? 0);

        if ($canonicalSectionCount === 0 && $legacySectionCount > 0) {
            $this->execute("UPDATE cms_sections SET page_id = {$canonicalPageId}, updated_at = NOW() WHERE page_id = {$legacyPageId}");
        }

        $this->execute("UPDATE cms_pages SET event_name = '" . self::HOMEPAGE_EVENT . "', updated_at = NOW() WHERE id = {$canonicalPageId}");

        if ($legacySectionCount === 0 || $canonicalSectionCount === 0) {
            $this->execute("DELETE FROM cms_pages WHERE id = {$legacyPageId}");
        }
    }

    public function down(): void
    {
        // Non-destructive migration: canonical homepage slug/event are expected by current repository runtime and are not auto-reverted.
    }
}
