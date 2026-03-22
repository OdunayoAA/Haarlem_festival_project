<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class AddOrderPipelineSupport extends AbstractMigration
{
    /**
     * Expands the shared order schema so carts, passes, paid tickets, and scanning
     * can use one DB-backed pipeline instead of page-specific placeholders.
     */
    public function up(): void
    {
        $this->expandUserRoleEnum();
        $this->expandOrderItemsForPasses();
        $this->createTicketsTable();
    }

    /**
     * Rolls the shared order schema back to the previous application state.
     */
    public function down(): void
    {
        if ($this->hasTable('tickets')) {
            $this->table('tickets')->drop()->save();
        }

        if ($this->hasTable('order_items')) {
            if ($this->table('order_items')->hasForeignKey('festival_pass_id')) {
                $this->table('order_items')->dropForeignKey('festival_pass_id')->save();
            }

            if ($this->table('order_items')->hasIndex(['festival_pass_id'])) {
                $this->table('order_items')->removeIndex(['festival_pass_id'])->save();
            }

            if ($this->table('order_items')->hasColumn('festival_pass_id')) {
                $this->table('order_items')->removeColumn('festival_pass_id')->save();
            }

            $this->execute('ALTER TABLE order_items MODIFY COLUMN ticket_price_id INT(11) NOT NULL');
        }

        if ($this->hasTable('users')) {
            $this->execute(
                "ALTER TABLE users MODIFY COLUMN role ENUM('admin','visitor') NOT NULL DEFAULT 'visitor'"
            );
        }
    }

    /**
     * Makes the live users table match the already-supported application roles.
     */
    private function expandUserRoleEnum(): void
    {
        if (!$this->hasTable('users')) {
            return;
        }

        $this->execute(
            "ALTER TABLE users MODIFY COLUMN role ENUM('admin','visitor','customer','employee') NOT NULL DEFAULT 'visitor'"
        );
    }

    /**
     * Allows one order item to point to either a session ticket price or a festival pass.
     */
    private function expandOrderItemsForPasses(): void
    {
        if (!$this->hasTable('order_items')) {
            return;
        }

        $this->execute('ALTER TABLE order_items MODIFY COLUMN ticket_price_id INT(11) NULL');

        $table = $this->table('order_items');

        if (!$table->hasColumn('festival_pass_id')) {
            $table
                ->addColumn('festival_pass_id', 'integer', ['null' => true, 'after' => 'ticket_price_id'])
                ->addIndex(['festival_pass_id'], ['name' => 'idx_order_items_festival_pass_id'])
                ->save();
        }

        if (!$table->hasForeignKey('festival_pass_id')) {
            $table
                ->addForeignKey('festival_pass_id', 'festival_passes', 'id', [
                    'delete' => 'SET_NULL',
                    'update' => 'CASCADE',
                    'constraint' => 'fk_order_items_festival_pass_id',
                ])
                ->save();
        }
    }

    /**
     * Creates the shared ticket records required for ticket emails, QR codes, and scanning.
     */
    private function createTicketsTable(): void
    {
        if ($this->hasTable('tickets')) {
            return;
        }

        $this->table('tickets')
            ->addColumn('order_item_id', 'integer')
            ->addColumn('user_id', 'integer')
            ->addColumn('session_id', 'integer', ['null' => true])
            ->addColumn('festival_pass_id', 'integer', ['null' => true])
            ->addColumn('ticket_code', 'string', ['limit' => 64])
            ->addColumn('qr_token_hash', 'char', ['limit' => 64])
            ->addColumn('status', 'enum', ['values' => ['valid', 'used', 'cancelled'], 'default' => 'valid'])
            ->addColumn('scanned_at', 'datetime', ['null' => true])
            ->addColumn('scanned_by_user_id', 'integer', ['null' => true])
            ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('order_item_id', 'order_items', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('session_id', 'sessions', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->addForeignKey('festival_pass_id', 'festival_passes', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->addForeignKey('scanned_by_user_id', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->addIndex(['ticket_code'], ['unique' => true, 'name' => 'uq_tickets_ticket_code'])
            ->addIndex(['qr_token_hash'], ['unique' => true, 'name' => 'uq_tickets_qr_token_hash'])
            ->addIndex(['order_item_id'], ['name' => 'idx_tickets_order_item_id'])
            ->addIndex(['user_id'], ['name' => 'idx_tickets_user_id'])
            ->create();
    }
}
