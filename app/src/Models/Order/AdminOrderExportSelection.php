<?php

namespace App\Models\Order;

final class AdminOrderExportSelection
{
    public const FORMAT_CSV = 'csv';
    public const FORMAT_EXCEL = 'excel';

    public const COLUMN_ORDER_ID = 'order_id';
    public const COLUMN_USER_NAME = 'user_name';
    public const COLUMN_USER_EMAIL = 'user_email';
    public const COLUMN_STATUS = 'status';
    public const COLUMN_PAYMENT_METHOD = 'payment_method';
    public const COLUMN_PAID_AMOUNT = 'paid_amount';
    public const COLUMN_TOTAL_AMOUNT = 'total_amount';
    public const COLUMN_ITEM_COUNT = 'item_count';
    public const COLUMN_CREATED_AT = 'created_at';

    public function __construct(
        public readonly string $format = self::FORMAT_CSV,
        public readonly bool $includeOrderId = true,
        public readonly bool $includeUserName = true,
        public readonly bool $includeUserEmail = true,
        public readonly bool $includeStatus = true,
        public readonly bool $includePaymentMethod = true,
        public readonly bool $includePaidAmount = true,
        public readonly bool $includeTotalAmount = true,
        public readonly bool $includeItemCount = true,
        public readonly bool $includeCreatedAt = true,
    ) {}

    /**
     * Builds one typed export selection from the current query-string values.
     * Uses no mapper dependencies.
     */
    public static function fromRequest(array $query): self
    {
        $selectedColumns = array_values(array_filter($query['columns'] ?? [], 'is_string'));

        if ($selectedColumns === []) {
            return self::default();
        }

        return new self(
            format: self::normalizeFormat((string) ($query['format'] ?? self::FORMAT_CSV)),
            includeOrderId: in_array(self::COLUMN_ORDER_ID, $selectedColumns, true),
            includeUserName: in_array(self::COLUMN_USER_NAME, $selectedColumns, true),
            includeUserEmail: in_array(self::COLUMN_USER_EMAIL, $selectedColumns, true),
            includeStatus: in_array(self::COLUMN_STATUS, $selectedColumns, true),
            includePaymentMethod: in_array(self::COLUMN_PAYMENT_METHOD, $selectedColumns, true),
            includePaidAmount: in_array(self::COLUMN_PAID_AMOUNT, $selectedColumns, true),
            includeTotalAmount: in_array(self::COLUMN_TOTAL_AMOUNT, $selectedColumns, true),
            includeItemCount: in_array(self::COLUMN_ITEM_COUNT, $selectedColumns, true),
            includeCreatedAt: in_array(self::COLUMN_CREATED_AT, $selectedColumns, true),
        );
    }

    /**
     * Returns the default export selection used by the admin order page.
     * Uses no mapper dependencies.
     */
    public static function default(): self
    {
        return new self();
    }

    /**
     * Returns the supported export column labels in display order.
     * Uses no mapper dependencies.
     *
     * @return array<string, string>
     */
    public static function columns(): array
    {
        return [
            self::COLUMN_ORDER_ID => 'Order ID',
            self::COLUMN_USER_NAME => 'Customer',
            self::COLUMN_USER_EMAIL => 'Email',
            self::COLUMN_STATUS => 'Status',
            self::COLUMN_PAYMENT_METHOD => 'Payment Method',
            self::COLUMN_PAID_AMOUNT => 'Paid Amount',
            self::COLUMN_TOTAL_AMOUNT => 'Total Amount',
            self::COLUMN_ITEM_COUNT => 'Items',
            self::COLUMN_CREATED_AT => 'Created At',
        ];
    }

    /**
     * Returns the selected export columns in display order.
     * Uses no mapper dependencies.
     *
     * @return string[]
     */
    public function selectedColumns(): array
    {
        $columns = [];

        if ($this->includeOrderId) {
            $columns[] = self::COLUMN_ORDER_ID;
        }

        if ($this->includeUserName) {
            $columns[] = self::COLUMN_USER_NAME;
        }

        if ($this->includeUserEmail) {
            $columns[] = self::COLUMN_USER_EMAIL;
        }

        if ($this->includeStatus) {
            $columns[] = self::COLUMN_STATUS;
        }

        if ($this->includePaymentMethod) {
            $columns[] = self::COLUMN_PAYMENT_METHOD;
        }

        if ($this->includePaidAmount) {
            $columns[] = self::COLUMN_PAID_AMOUNT;
        }

        if ($this->includeTotalAmount) {
            $columns[] = self::COLUMN_TOTAL_AMOUNT;
        }

        if ($this->includeItemCount) {
            $columns[] = self::COLUMN_ITEM_COUNT;
        }

        if ($this->includeCreatedAt) {
            $columns[] = self::COLUMN_CREATED_AT;
        }

        return $columns;
    }

    /**
     * Tells the export service whether at least one column was selected.
     * Uses no mapper dependencies.
     */
    public function hasSelectedColumns(): bool
    {
        return $this->selectedColumns() !== [];
    }

    /**
     * Normalizes the requested export format to one of the supported values.
     * Uses no mapper dependencies.
     */
    private static function normalizeFormat(string $value): string
    {
        return $value === self::FORMAT_EXCEL ? self::FORMAT_EXCEL : self::FORMAT_CSV;
    }
}
