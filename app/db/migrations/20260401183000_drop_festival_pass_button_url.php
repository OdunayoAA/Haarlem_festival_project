<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class DropFestivalPassButtonUrl extends AbstractMigration
{
    // This removes the unused festival-pass button_url column now that pass links are generated in code.
    public function up(): void
    {
        if (!$this->hasTable('festival_passes')) {
            return;
        }

        $table = $this->table('festival_passes');

        if ($table->hasColumn('button_url')) {
            $table->removeColumn('button_url')->save();
        }
    }

    // This restores the previous festival-pass button_url column if the migration is rolled back.
    public function down(): void
    {
        if (!$this->hasTable('festival_passes')) {
            return;
        }

        $table = $this->table('festival_passes');

        if (!$table->hasColumn('button_url')) {
            $table->addColumn('button_url', 'string', ['limit' => 255, 'null' => true, 'after' => 'button_text'])->save();
        }
    }
}
