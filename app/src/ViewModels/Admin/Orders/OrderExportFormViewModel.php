<?php

namespace App\ViewModels\Admin\Orders;

use App\Models\Admin\Order\AdminOrderExportSelection;

final class OrderExportFormViewModel
{
    /**
     * @param OrderExportFormatViewModel[] $formats
     * @param OrderExportColumnViewModel[] $columns
     */
    public function __construct(
        public readonly string $action,
        public readonly array $formats,
        public readonly array $columns,
    ) {}

    /**
     * Builds the default export form viewmodel for the admin order page.
     * Uses no mapper dependencies.
     */
    public static function createDefaultExportForm(): self
    {
        $selection = AdminOrderExportSelection::default();
        $selectedColumns = $selection->selectedColumns();
        $columns = [];

        foreach (AdminOrderExportSelection::columns() as $key => $label) {
            $columns[] = new OrderExportColumnViewModel(
                key: $key,
                label: $label,
                checked: in_array($key, $selectedColumns, true),
            );
        }

        return new self(
            action: '/admin/orders/export',
            formats: [
                new OrderExportFormatViewModel(AdminOrderExportSelection::FORMAT_CSV, 'CSV', true),
                new OrderExportFormatViewModel(AdminOrderExportSelection::FORMAT_EXCEL, 'Excel', false),
            ],
            columns: $columns,
        );
    }
}
