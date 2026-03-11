<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class ExpandUserRoleEnum extends AbstractMigration
{
    public function up(): void
    {
        $this->execute(
            "ALTER TABLE users MODIFY COLUMN role ENUM('admin','visitor','customer','employee') NOT NULL DEFAULT 'visitor'"
        );
    }

    public function down(): void
    {
        $this->execute(
            "ALTER TABLE users MODIFY COLUMN role ENUM('admin','visitor') NOT NULL DEFAULT 'visitor'"
        );
    }
}
