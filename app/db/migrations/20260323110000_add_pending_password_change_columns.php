<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class AddPendingPasswordChangeColumns extends AbstractMigration
{
    public function up(): void
    {
        $table = $this->table('users');

        if (!$table->hasColumn('pending_password_hash')) {
            $table->addColumn('pending_password_hash', 'string', ['limit' => 255, 'null' => true])->update();
        }

        if (!$table->hasColumn('pending_password_token_hash')) {
            $table->addColumn('pending_password_token_hash', 'char', ['limit' => 64, 'null' => true])->update();
        }

        if (!$table->hasColumn('pending_password_expires_at')) {
            $table->addColumn('pending_password_expires_at', 'datetime', ['null' => true])->update();
        }

        $table = $this->table('users');

        if (!$table->hasIndex(['pending_password_token_hash'])) {
            $table->addIndex(['pending_password_token_hash'], ['name' => 'idx_pending_password_token_hash'])->update();
        }

        if (!$table->hasIndex(['pending_password_expires_at'])) {
            $table->addIndex(['pending_password_expires_at'], ['name' => 'idx_pending_password_expires_at'])->update();
        }
    }

    public function down(): void
    {
        $table = $this->table('users');

        if ($table->hasIndexByName('idx_pending_password_token_hash')) {
            $table->removeIndexByName('idx_pending_password_token_hash')->update();
        }

        if ($table->hasIndexByName('idx_pending_password_expires_at')) {
            $table->removeIndexByName('idx_pending_password_expires_at')->update();
        }

        $table = $this->table('users');

        if ($table->hasColumn('pending_password_expires_at')) {
            $table->removeColumn('pending_password_expires_at')->update();
        }

        if ($table->hasColumn('pending_password_token_hash')) {
            $table->removeColumn('pending_password_token_hash')->update();
        }

        if ($table->hasColumn('pending_password_hash')) {
            $table->removeColumn('pending_password_hash')->update();
        }
    }
}
