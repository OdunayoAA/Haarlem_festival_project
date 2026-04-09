<?php

namespace App\Models\Admin\Order;

final class AdminOrderExportSelection
{
    public const FORMAT_CSV = 'csv';
    public const FORMAT_EXCEL = 'excel';

    public const COLUMN_ORDER_ID = 'order_id';
    public const COLUMN_INVOICE_NUMBER = 'invoice_number';
    public const COLUMN_INVOICE_DATE = 'invoice_date';
    public const COLUMN_ORDER_DATE = 'order_date';
    public const COLUMN_USER_NAME = 'user_name';
    public const COLUMN_USER_EMAIL = 'user_email';
    public const COLUMN_USER_PHONE = 'user_phone';
    public const COLUMN_USER_ADDRESS = 'user_address';
    public const COLUMN_STATUS = 'status';
    public const COLUMN_PAYMENT_METHOD = 'payment_method';
    public const COLUMN_PAYMENT_STATUS = 'payment_status';
    public const COLUMN_PAYMENT_DATE = 'payment_date';
    public const COLUMN_PAID_AMOUNT = 'paid_amount';
    public const COLUMN_ITEM_TITLE = 'item_title';
    public const COLUMN_ITEM_DETAILS = 'item_details';
    public const COLUMN_QUANTITY = 'quantity';
    public const COLUMN_SUBTOTAL_EX_VAT = 'subtotal_ex_vat';
    public const COLUMN_VAT_RATE = 'vat_rate';
    public const COLUMN_VAT_AMOUNT = 'vat_amount';
    public const COLUMN_LINE_TOTAL = 'line_total';
    public const COLUMN_TOTAL_AMOUNT = 'total_amount';
    public const COLUMN_ITEM_COUNT = 'item_count';
    public const COLUMN_CREATED_AT = 'created_at';

    public function __construct(
        public readonly string $format = self::FORMAT_CSV,
        public readonly bool $includeOrderId = true,
        public readonly bool $includeInvoiceNumber = false,
        public readonly bool $includeInvoiceDate = false,
        public readonly bool $includeOrderDate = false,
        public readonly bool $includeUserName = true,
        public readonly bool $includeUserEmail = true,
        public readonly bool $includeUserPhone = false,
        public readonly bool $includeUserAddress = false,
        public readonly bool $includeStatus = true,
        public readonly bool $includePaymentMethod = true,
        public readonly bool $includePaymentStatus = false,
        public readonly bool $includePaymentDate = false,
        public readonly bool $includePaidAmount = true,
        public readonly bool $includeItemTitle = false,
        public readonly bool $includeItemDetails = false,
        public readonly bool $includeQuantity = false,
        public readonly bool $includeSubtotalExVat = false,
        public readonly bool $includeVatRate = false,
        public readonly bool $includeVatAmount = false,
        public readonly bool $includeLineTotal = false,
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
            includeInvoiceNumber: in_array(self::COLUMN_INVOICE_NUMBER, $selectedColumns, true),
            includeInvoiceDate: in_array(self::COLUMN_INVOICE_DATE, $selectedColumns, true),
            includeOrderDate: in_array(self::COLUMN_ORDER_DATE, $selectedColumns, true),
            includeUserName: in_array(self::COLUMN_USER_NAME, $selectedColumns, true),
            includeUserEmail: in_array(self::COLUMN_USER_EMAIL, $selectedColumns, true),
            includeUserPhone: in_array(self::COLUMN_USER_PHONE, $selectedColumns, true),
            includeUserAddress: in_array(self::COLUMN_USER_ADDRESS, $selectedColumns, true),
            includeStatus: in_array(self::COLUMN_STATUS, $selectedColumns, true),
            includePaymentMethod: in_array(self::COLUMN_PAYMENT_METHOD, $selectedColumns, true),
            includePaymentStatus: in_array(self::COLUMN_PAYMENT_STATUS, $selectedColumns, true),
            includePaymentDate: in_array(self::COLUMN_PAYMENT_DATE, $selectedColumns, true),
            includePaidAmount: in_array(self::COLUMN_PAID_AMOUNT, $selectedColumns, true),
            includeItemTitle: in_array(self::COLUMN_ITEM_TITLE, $selectedColumns, true),
            includeItemDetails: in_array(self::COLUMN_ITEM_DETAILS, $selectedColumns, true),
            includeQuantity: in_array(self::COLUMN_QUANTITY, $selectedColumns, true),
            includeSubtotalExVat: in_array(self::COLUMN_SUBTOTAL_EX_VAT, $selectedColumns, true),
            includeVatRate: in_array(self::COLUMN_VAT_RATE, $selectedColumns, true),
            includeVatAmount: in_array(self::COLUMN_VAT_AMOUNT, $selectedColumns, true),
            includeLineTotal: in_array(self::COLUMN_LINE_TOTAL, $selectedColumns, true),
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
            self::COLUMN_INVOICE_NUMBER => 'Invoice Number',
            self::COLUMN_INVOICE_DATE => 'Invoice Date',
            self::COLUMN_ORDER_DATE => 'Order Date',
            self::COLUMN_USER_NAME => 'Customer',
            self::COLUMN_USER_EMAIL => 'Email',
            self::COLUMN_USER_PHONE => 'Phone',
            self::COLUMN_USER_ADDRESS => 'Address',
            self::COLUMN_STATUS => 'Status',
            self::COLUMN_PAYMENT_METHOD => 'Payment Method',
            self::COLUMN_PAYMENT_STATUS => 'Payment Status',
            self::COLUMN_PAYMENT_DATE => 'Payment Date',
            self::COLUMN_PAID_AMOUNT => 'Paid Amount',
            self::COLUMN_ITEM_TITLE => 'Item',
            self::COLUMN_ITEM_DETAILS => 'Item Details',
            self::COLUMN_QUANTITY => 'Quantity',
            self::COLUMN_SUBTOTAL_EX_VAT => 'Subtotal Ex. VAT',
            self::COLUMN_VAT_RATE => 'VAT Rate',
            self::COLUMN_VAT_AMOUNT => 'VAT Amount',
            self::COLUMN_LINE_TOTAL => 'Line Total',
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

        if ($this->includeInvoiceNumber) {
            $columns[] = self::COLUMN_INVOICE_NUMBER;
        }

        if ($this->includeInvoiceDate) {
            $columns[] = self::COLUMN_INVOICE_DATE;
        }

        if ($this->includeOrderDate) {
            $columns[] = self::COLUMN_ORDER_DATE;
        }

        if ($this->includeUserName) {
            $columns[] = self::COLUMN_USER_NAME;
        }

        if ($this->includeUserEmail) {
            $columns[] = self::COLUMN_USER_EMAIL;
        }

        if ($this->includeUserPhone) {
            $columns[] = self::COLUMN_USER_PHONE;
        }

        if ($this->includeUserAddress) {
            $columns[] = self::COLUMN_USER_ADDRESS;
        }

        if ($this->includeStatus) {
            $columns[] = self::COLUMN_STATUS;
        }

        if ($this->includePaymentMethod) {
            $columns[] = self::COLUMN_PAYMENT_METHOD;
        }

        if ($this->includePaymentStatus) {
            $columns[] = self::COLUMN_PAYMENT_STATUS;
        }

        if ($this->includePaymentDate) {
            $columns[] = self::COLUMN_PAYMENT_DATE;
        }

        if ($this->includePaidAmount) {
            $columns[] = self::COLUMN_PAID_AMOUNT;
        }

        if ($this->includeItemTitle) {
            $columns[] = self::COLUMN_ITEM_TITLE;
        }

        if ($this->includeItemDetails) {
            $columns[] = self::COLUMN_ITEM_DETAILS;
        }

        if ($this->includeQuantity) {
            $columns[] = self::COLUMN_QUANTITY;
        }

        if ($this->includeSubtotalExVat) {
            $columns[] = self::COLUMN_SUBTOTAL_EX_VAT;
        }

        if ($this->includeVatRate) {
            $columns[] = self::COLUMN_VAT_RATE;
        }

        if ($this->includeVatAmount) {
            $columns[] = self::COLUMN_VAT_AMOUNT;
        }

        if ($this->includeLineTotal) {
            $columns[] = self::COLUMN_LINE_TOTAL;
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
