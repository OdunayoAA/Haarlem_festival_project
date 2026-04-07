<?php

namespace App\Services\Order;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Mappers\Order\AdminOrderExportRowMapper;
use App\Models\Order;
use App\Models\Order\AdminOrderDetail;
use App\Models\Order\AdminOrderExportFile;
use App\Models\Order\AdminOrderExportRow;
use App\Models\Order\AdminOrderExportSelection;
use App\Models\Order\AdminOrderExportSource;
use App\Models\Order\AdminOrderSummary;
use App\Models\OrderItem;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;

final class AdminOrderService implements IAdminOrderService
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new UserRepository(),
            new PaymentRepository(),
            OrderLineReader::createDefault(),
            OrderDeadlineManager::createDefault(),
            new AdminOrderExportRowMapper(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IUserRepository $userRepository,
        private IPaymentRepository $paymentRepository,
        private IOrderLineReader $orderLineReader,
        private IOrderDeadlineManager $orderDeadlineManager,
        private AdminOrderExportRowMapper $adminOrderExportRowMapper,
    ) {}

    /**
     * Loads the admin order library summary from the shared order pipeline.
     * Uses no mapper dependencies.
     *
     * @return AdminOrderSummary[]
     */
    public function getOrders(): array
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $orders = $this->orderRepository->findAll();

        if ($orders === []) {
            return [];
        }

        $usersById = $this->userRepository->findByIds(array_map(static fn(Order $order): int => $order->userId, $orders));
        $itemsByOrderId = $this->orderItemRepository->findByOrderIdsGrouped(array_map(static fn(Order $order): int => $order->id ?? 0, $orders));
        $summaries = [];

        foreach ($orders as $order) {
            $user = $usersById[$order->userId] ?? null;
            $itemCount = array_sum(array_map(static fn(OrderItem $orderItem): int => $orderItem->quantity, $itemsByOrderId[$order->id ?? 0] ?? []));
            $summaries[] = new AdminOrderSummary(
                orderId: $order->id ?? 0,
                userId: $order->userId,
                userName: (string) ($user?->name ?? 'Unknown user'),
                userEmail: (string) ($user?->email ?? ''),
                status: $order->status,
                createdAt: (string) ($order->createdAt ?? ''),
                totalAmount: $order->totalAmount,
                itemCount: $itemCount,
            );
        }

        return $summaries;
    }

    /**
     * Loads the full admin order detail with readable lines and payment attempts.
     * Uses OrderLineReader.
     */
    public function getOrderDetail(int $orderId): AdminOrderDetail
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->requireOrder($orderId);
        $user = $this->userRepository->find($order->userId);
        $orderItems = $this->orderItemRepository->findByOrderId($orderId);
        $summary = new AdminOrderSummary(
            orderId: $order->id ?? 0,
            userId: $order->userId,
            userName: (string) ($user?->name ?? 'Unknown user'),
            userEmail: (string) ($user?->email ?? ''),
            status: $order->status,
            createdAt: (string) ($order->createdAt ?? ''),
            totalAmount: $order->totalAmount,
            itemCount: array_sum(array_map(static fn(OrderItem $orderItem): int => $orderItem->quantity, $orderItems)),
        );

        return new AdminOrderDetail(
            summary: $summary,
            lines: $this->orderLineReader->map($orderItems),
            payments: $this->paymentRepository->findByOrderId($orderId),
        );
    }

    /**
     * Exports the current admin order library into the selected file format and columns.
     * Uses AdminOrderExportRowMapper.
     */
    public function exportOrders(AdminOrderExportSelection $selection): AdminOrderExportFile
    {
        if (!$selection->hasSelectedColumns()) {
            throw new ValidationException('Select at least one export column.');
        }

        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $rows = $this->exportRows();

        return $selection->format === AdminOrderExportSelection::FORMAT_EXCEL
            ? $this->excelExport($selection, $rows)
            : $this->csvExport($selection, $rows);
    }

    /**
     * Loads the export sources and maps them into typed export rows.
     * Uses AdminOrderExportRowMapper.
     *
     * @return AdminOrderExportRow[]
     */
    private function exportRows(): array
    {
        $orders = $this->orderRepository->findAll();
        $orderIds = array_values(array_filter(array_map(
            static fn(Order $order): ?int => $order->id,
            $orders
        )));
        $usersById = $this->userRepository->findByIds(array_map(static fn(Order $order): int => $order->userId, $orders));
        $latestPayments = $this->paymentRepository->findLatestByOrderIds($orderIds);
        $orderItemsByOrderId = $this->orderItemRepository->findByOrderIdsGrouped($orderIds);
        $sources = [];

        foreach ($orders as $order) {
            $orderId = $order->id ?? 0;
            $sources[] = new AdminOrderExportSource(
                order: $order,
                user: $usersById[$order->userId] ?? null,
                payment: $latestPayments[$orderId] ?? null,
                lines: $this->orderLineReader->map($orderItemsByOrderId[$orderId] ?? []),
            );
        }

        return $this->adminOrderExportRowMapper->map($sources);
    }

    /**
     * Builds the selected admin order export as CSV text.
     * Uses no mapper dependencies.
     *
     * @param AdminOrderExportRow[] $rows
     */
    private function csvExport(AdminOrderExportSelection $selection, array $rows): AdminOrderExportFile
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $this->headers($selection), ',', '"', '\\');

        foreach ($rows as $row) {
            fputcsv($handle, $this->row($selection, $row), ',', '"', '\\');
        }

        rewind($handle);
        $content = stream_get_contents($handle) ?: '';
        fclose($handle);

        return new AdminOrderExportFile(
            fileName: 'orders-export.csv',
            contentType: 'text/csv; charset=utf-8',
            content: "\xEF\xBB\xBF" . $content,
        );
    }

    /**
     * Builds the selected admin order export as an Excel-readable HTML table.
     * Uses no mapper dependencies.
     *
     * @param AdminOrderExportRow[] $rows
     */
    private function excelExport(AdminOrderExportSelection $selection, array $rows): AdminOrderExportFile
    {
        $headerCells = array_map(
            static fn(string $header): string => '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>',
            $this->headers($selection)
        );
        $tableRows = [];

        foreach ($rows as $row) {
            $cells = array_map(
                static fn(string $value): string => '<td>' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</td>',
                $this->row($selection, $row)
            );
            $tableRows[] = '<tr>' . implode('', $cells) . '</tr>';
        }

        return new AdminOrderExportFile(
            fileName: 'orders-export.xls',
            contentType: 'application/vnd.ms-excel; charset=utf-8',
            content: '<table><thead><tr>' . implode('', $headerCells) . '</tr></thead><tbody>' . implode('', $tableRows) . '</tbody></table>',
        );
    }

    /**
     * Builds the export header row from the selected column list.
     * Uses no mapper dependencies.
     *
     * @return string[]
     */
    private function headers(AdminOrderExportSelection $selection): array
    {
        $headers = [];

        foreach ($selection->selectedColumns() as $column) {
            $headers[] = AdminOrderExportSelection::columns()[$column] ?? $column;
        }

        return $headers;
    }

    /**
     * Builds one export data row from the selected typed export row.
     * Uses no mapper dependencies.
     *
     * @return string[]
     */
    private function row(AdminOrderExportSelection $selection, AdminOrderExportRow $row): array
    {
        $values = [];

        foreach ($selection->selectedColumns() as $column) {
            $values[] = $this->columnValue($column, $row);
        }

        return $values;
    }

    /**
     * Resolves one export cell value from the typed export row.
     * Uses no mapper dependencies.
     */
    private function columnValue(string $column, AdminOrderExportRow $row): string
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

    /**
     * Loads one order by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireOrder(int $orderId): Order
    {
        $order = $this->orderRepository->findById($orderId);

        if ($order === null) {
            throw new NotFoundException('Order not found.');
        }

        return $order;
    }
}
