<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class SplitCartFromPendingOrders extends AbstractMigration
{
    // Adds a separate cart state so unpaid retries no longer double as editable carts. //
    public function up(): void
    {
        $this->execute(
            "ALTER TABLE orders
             MODIFY COLUMN status ENUM('cart','pending','paid','cancelled') NOT NULL DEFAULT 'cart'"
        );

        $this->execute(
            "UPDATE orders o
             SET o.status = 'cart'
             WHERE o.status = 'pending'
               AND NOT EXISTS (
                   SELECT 1
                   FROM payments p
                   WHERE p.order_id = o.id
               )"
        );
    }

    // Restores the previous status enum and folds carts back into pending rows. //
    public function down(): void
    {
        $this->execute("UPDATE orders SET status = 'pending' WHERE status = 'cart'");
        $this->execute(
            "ALTER TABLE orders
             MODIFY COLUMN status ENUM('pending','paid','cancelled') NOT NULL DEFAULT 'pending'"
        );
    }
}
