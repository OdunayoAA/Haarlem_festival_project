<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class DropLegacyHomepageContentTable extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('homepage_content')) {
            $this->table('homepage_content')->drop()->save();
        }
    }

    public function down(): void
    {
        // Intentionally not recreated automatically.
    }
}
