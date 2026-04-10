<?php

namespace App\Services\Admin\Order;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Mappers\Order\AdminOrderExportRowMapper;
use App\Models\Database\Commerce\Order;
use App\Models\Admin\Order\AdminOrderDetail;
use App\Models\Admin\Order\AdminOrderExportFile;
use App\Models\Admin\Order\AdminOrderExportRow;
use App\Models\Admin\Order\AdminOrderExportSelection;
use App\Models\Admin\Order\AdminOrderExportSource;
use App\Models\Admin\Order\AdminOrderSummary;
use App\Models\Database\Commerce\OrderItem;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use App\Services\Commerce\Order\PurchasedItemReader;

final class AdminOrderService implements IAdminOrderService
{
    // Builds the default admin-order service dependencies. //
    public static function createWithDefaultDependencies(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new UserRepository(),
            new PaymentRepository(),
            PurchasedItemReader::createWithDefaultDependencies(),
            new AdminOrderExportRowMapper(),
        );
    }

    // Stores the shared admin-order dependencies. //
    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IUserRepository $userRepository,
        private IPaymentRepository $paymentRepository,
        private PurchasedItemReader $purchasedItemReader,
        private AdminOrderExportRowMapper $adminOrderExportRowMapper,
    ) {}

    // Loads the admin order library summary from the shared order pipeline. //
    public function getOrderSummaries(): array
    {
        $orders = $this->orderRepository->findAllOrders();

        if ($orders === []) {
            return [];
        }

        $usersById = $this->userRepository->findUsersByIds(array_map(static fn(Order $order): int => $order->userId, $orders));
        $itemsByOrderId = $this->orderItemRepository->findOrderItemsGroupedByOrderId(array_map(static fn(Order $order): int => $order->id ?? 0, $orders));
        return array_map(fn(Order $order): AdminOrderSummary => $this->mapOrderToSummary($order, $usersById, $itemsByOrderId), $orders);
    }

    // Loads the full admin order detail with readable lines and payments. //
    public function getOrderDetail(int $orderId): AdminOrderDetail
    {
        $order = $this->requireOrder($orderId);
        $user = $this->userRepository->findUserById($order->userId);
        $orderItems = $this->orderItemRepository->findOrderItemsByOrderId($orderId);
        $summary = new AdminOrderSummary($order->id ?? 0, $order->userId, (string) ($user?->name ?? 'Unknown user'), (string) ($user?->email ?? ''), $order->status, (string) ($order->createdAt ?? ''), $order->totalAmount, $this->countOrderItems($orderItems));
        return new AdminOrderDetail($summary, $this->purchasedItemReader->mapOrderItemsToPurchasedItems($orderItems), $this->paymentRepository->findPaymentsByOrderId($orderId));
    }

    // Exports the current admin order library into the selected file format. //
    public function exportOrdersAsFile(AdminOrderExportSelection $selection): AdminOrderExportFile
    {
        if (!$selection->hasSelectedColumns()) {
            throw new ValidationException('Select at least one export column.');
        }

        $rows = $this->loadAndMapExportRows();
        return $selection->format === AdminOrderExportSelection::FORMAT_EXCEL ? $this->buildExcelFileFromRows($selection, $rows) : $this->buildCsvFileFromRows($selection, $rows);
    }

    // Maps one admin summary row from the stored order data. //
    private function mapOrderToSummary(Order $order, array $usersById, array $itemsByOrderId): AdminOrderSummary
    {
        $user = $usersById[$order->userId] ?? null;
        $itemCount = $this->countOrderItems($itemsByOrderId[$order->id ?? 0] ?? []);
        return new AdminOrderSummary($order->id ?? 0, $order->userId, (string) ($user?->name ?? 'Unknown user'), (string) ($user?->email ?? ''), $order->status, (string) ($order->createdAt ?? ''), $order->totalAmount, $itemCount);
    }

    // Loads the export sources and maps them into typed export rows. //
    private function loadAndMapExportRows(): array
    {
        $orders = $this->orderRepository->findAllOrders();
        $orderIds = array_values(array_filter(array_map(static fn(Order $order): ?int => $order->id, $orders)));
        $usersById = $this->userRepository->findUsersByIds(array_map(static fn(Order $order): int => $order->userId, $orders));
        $latestPayments = $this->paymentRepository->findLatestByOrderIds($orderIds);
        $orderItemsByOrderId = $this->orderItemRepository->findOrderItemsGroupedByOrderId($orderIds);
        $sources = [];

        foreach ($orders as $order) {
            $orderId = $order->id ?? 0;
            $sources[] = new AdminOrderExportSource($order, $usersById[$order->userId] ?? null, $latestPayments[$orderId] ?? null, $this->purchasedItemReader->mapOrderItemsToPurchasedItems($orderItemsByOrderId[$orderId] ?? []));
        }

        return $this->adminOrderExportRowMapper->mapSourcesToExportRows($sources);
    }

    // Builds the selected admin order export as CSV text. //
    private function buildCsvFileFromRows(AdminOrderExportSelection $selection, array $rows): AdminOrderExportFile
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $this->buildSelectedColumnHeaders($selection), ',', '"', '\\');

        foreach ($rows as $row) {
            fputcsv($handle, $this->buildSelectedColumnRowValues($selection, $row), ',', '"', '\\');
        }

        rewind($handle);
        $content = stream_get_contents($handle) ?: '';
        fclose($handle);
        return new AdminOrderExportFile('orders-export.csv', 'text/csv; charset=utf-8', "\xEF\xBB\xBF" . $content);
    }

    // Builds the selected admin order export as an Excel-readable HTML table. //
    private function buildExcelFileFromRows(AdminOrderExportSelection $selection, array $rows): AdminOrderExportFile
    {
        $columns = $selection->selectedColumns();
        $headerCells = array_map(fn(string $column): string => '<th style="' . $this->buildExcelCellStyle($column, true) . '">' . htmlspecialchars(AdminOrderExportSelection::columns()[$column] ?? $column, ENT_QUOTES, 'UTF-8') . '</th>', $columns);
        $tableRows = [];

        foreach ($rows as $row) {
            $cells = [];

            foreach ($columns as $column) {
                $cells[] = '<td style="' . $this->buildExcelCellStyle($column, false) . '">' . htmlspecialchars($this->resolveExportColumnValue($column, $row), ENT_QUOTES, 'UTF-8') . '</td>';
            }

            $tableRows[] = '<tr>' . implode('', $cells) . '</tr>';
        }

        return new AdminOrderExportFile('orders-export.xls', 'application/vnd.ms-excel; charset=utf-8', '<table><thead><tr>' . implode('', $headerCells) . '</tr></thead><tbody>' . implode('', $tableRows) . '</tbody></table>');
    }

    // Builds the export header row from the selected column list. //
    private function buildSelectedColumnHeaders(AdminOrderExportSelection $selection): array
    {
        $headers = [];

        foreach ($selection->selectedColumns() as $column) {
            $headers[] = AdminOrderExportSelection::columns()[$column] ?? $column;
        }

        return $headers;
    }

    // Builds one export data row from the selected typed export row. //
    private function buildSelectedColumnRowValues(AdminOrderExportSelection $selection, AdminOrderExportRow $row): array
    {
        $values = [];

        foreach ($selection->selectedColumns() as $column) {
            $values[] = $this->resolveExportColumnValue($column, $row);
        }

        return $values;
    }

    // Resolves one export cell value from the typed export row. //
    private function resolveExportColumnValue(string $column, AdminOrderExportRow $row): string
    {
        return match ($column) {
            AdminOrderExportSelection::COLUMN_ORDER_ID => $row->orderId,
            AdminOrderExportSelection::COLUMN_INVOICE_NUMBER => $row->invoiceNumber,
            AdminOrderExportSelection::COLUMN_INVOICE_DATE => $row->invoiceDate,
            AdminOrderExportSelection::COLUMN_ORDER_DATE,
            AdminOrderExportSelection::COLUMN_CREATED_AT => $row->orderDate,
            AdminOrderExportSelection::COLUMN_USER_NAME => $row->customerName,
            AdminOrderExportSelection::COLUMN_USER_EMAIL => $row->customerEmail,
            AdminOrderExportSelection::COLUMN_USER_PHONE => $row->customerPhone,
            AdminOrderExportSelection::COLUMN_USER_ADDRESS => $row->customerAddress,
            AdminOrderExportSelection::COLUMN_STATUS => $row->status,
            AdminOrderExportSelection::COLUMN_PAYMENT_METHOD => $row->paymentMethod,
            AdminOrderExportSelection::COLUMN_PAYMENT_STATUS => $row->paymentStatus,
            AdminOrderExportSelection::COLUMN_PAYMENT_DATE => $row->paymentDate,
            AdminOrderExportSelection::COLUMN_PAID_AMOUNT => $row->paidAmount,
            AdminOrderExportSelection::COLUMN_ITEM_TITLE => $row->itemTitle,
            AdminOrderExportSelection::COLUMN_ITEM_DETAILS => $row->itemDetails,
            AdminOrderExportSelection::COLUMN_QUANTITY => $row->quantity,
            AdminOrderExportSelection::COLUMN_SUBTOTAL_EX_VAT => $row->subtotalExVat,
            AdminOrderExportSelection::COLUMN_VAT_RATE => $row->vatRate,
            AdminOrderExportSelection::COLUMN_VAT_AMOUNT => $row->vatAmount,
            AdminOrderExportSelection::COLUMN_LINE_TOTAL => $row->lineTotal,
            AdminOrderExportSelection::COLUMN_TOTAL_AMOUNT => $row->orderTotal,
            AdminOrderExportSelection::COLUMN_ITEM_COUNT => $row->quantity,
            default => '',
        };
    }

    // Applies simple Excel-friendly styling so exported dates stay readable. //
    private function buildExcelCellStyle(string $column, bool $header): string
    {
        $style = 'padding:6px;border:1px solid #d9d9d9;';
        $style .= $header ? 'font-weight:bold;background:#f3f4f6;' : '';
        return $this->isExcelTextColumn($column) ? $style . "mso-number-format:'\\@';min-width:140px;white-space:nowrap;" : $style;
    }

    // Keeps ids and dates as plain text so Excel does not collapse them into ####. //
    private function isExcelTextColumn(string $column): bool
    {
        return in_array($column, [
            AdminOrderExportSelection::COLUMN_ORDER_ID,
            AdminOrderExportSelection::COLUMN_INVOICE_DATE,
            AdminOrderExportSelection::COLUMN_ORDER_DATE,
            AdminOrderExportSelection::COLUMN_PAYMENT_DATE,
            AdminOrderExportSelection::COLUMN_CREATED_AT,
        ], true);
    }

    // Counts the total visible quantity for one order summary. //
    private function countOrderItems(array $orderItems): int
    {
        return array_sum(array_map(static fn(OrderItem $orderItem): int => $orderItem->quantity, $orderItems));
    }

    // Loads one order by id or throws a business error. //
    private function requireOrder(int $orderId): Order
    {
        $order = $this->orderRepository->findOrderById($orderId);

        if ($order === null) {
            throw new NotFoundException('Order not found.');
        }

        return $order;
    }
}

