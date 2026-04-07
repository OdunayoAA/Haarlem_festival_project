<?php

namespace App\Services\Order;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Order;
use App\Models\Order\AdminOrderDetail;
use App\Models\Order\AdminOrderExportFile;
use App\Models\Order\AdminOrderExportSelection;
use App\Models\Order\AdminOrderSummary;
use App\Models\OrderItem;
use App\Models\Payment;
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
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IUserRepository $userRepository,
        private IPaymentRepository $paymentRepository,
        private IOrderLineReader $orderLineReader,
        private IOrderDeadlineManager $orderDeadlineManager,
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
     * Uses no mapper dependencies.
     */
    public function exportOrders(AdminOrderExportSelection $selection): AdminOrderExportFile
    {
        if (!$selection->hasSelectedColumns()) {
            throw new ValidationException('Select at least one export column.');
        }

        $orders = $this->getOrders();
        $latestPayments = $this->paymentRepository->findLatestByOrderIds(array_map(
            static fn(AdminOrderSummary $summary): int => $summary->orderId,
            $orders
        ));

        return $selection->format === AdminOrderExportSelection::FORMAT_EXCEL
            ? $this->excelExport($selection, $orders, $latestPayments)
            : $this->csvExport($selection, $orders, $latestPayments);
    }

    /**
     * Builds the selected admin order export as CSV text.
     * Uses no mapper dependencies.
     *
     * @param AdminOrderSummary[] $orders
     * @param array<int, Payment> $latestPayments
     */
    private function csvExport(AdminOrderExportSelection $selection, array $orders, array $latestPayments): AdminOrderExportFile
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $this->headers($selection));

        foreach ($orders as $order) {
            fputcsv($handle, $this->row($selection, $order, $latestPayments[$order->orderId] ?? null));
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
     * @param AdminOrderSummary[] $orders
     * @param array<int, Payment> $latestPayments
     */
    private function excelExport(AdminOrderExportSelection $selection, array $orders, array $latestPayments): AdminOrderExportFile
    {
        $headerCells = array_map(
            static fn(string $header): string => '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>',
            $this->headers($selection)
        );
        $rows = [];

        foreach ($orders as $order) {
            $cells = array_map(
                static fn(string $value): string => '<td>' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</td>',
                $this->row($selection, $order, $latestPayments[$order->orderId] ?? null)
            );
            $rows[] = '<tr>' . implode('', $cells) . '</tr>';
        }

        return new AdminOrderExportFile(
            fileName: 'orders-export.xls',
            contentType: 'application/vnd.ms-excel; charset=utf-8',
            content: '<table><thead><tr>' . implode('', $headerCells) . '</tr></thead><tbody>' . implode('', $rows) . '</tbody></table>',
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
     * Builds one export data row from the order summary and its latest payment.
     * Uses no mapper dependencies.
     *
     * @return string[]
     */
    private function row(AdminOrderExportSelection $selection, AdminOrderSummary $order, ?Payment $latestPayment): array
    {
        $row = [];

        foreach ($selection->selectedColumns() as $column) {
            $row[] = $this->columnValue($column, $order, $latestPayment);
        }

        return $row;
    }

    /**
     * Resolves one export cell value from the typed order summary data.
     * Uses no mapper dependencies.
     */
    private function columnValue(string $column, AdminOrderSummary $order, ?Payment $latestPayment): string
    {
        return match ($column) {
            AdminOrderExportSelection::COLUMN_ORDER_ID => (string) $order->orderId,
            AdminOrderExportSelection::COLUMN_USER_NAME => $order->userName,
            AdminOrderExportSelection::COLUMN_USER_EMAIL => $order->userEmail,
            AdminOrderExportSelection::COLUMN_STATUS => strtoupper($order->status),
            AdminOrderExportSelection::COLUMN_PAYMENT_METHOD => (string) ($latestPayment?->paymentMethod ?? ''),
            AdminOrderExportSelection::COLUMN_PAID_AMOUNT => number_format($latestPayment?->status === 'successful' ? $latestPayment->amount : 0.0, 2, '.', ''),
            AdminOrderExportSelection::COLUMN_TOTAL_AMOUNT => number_format($order->totalAmount, 2, '.', ''),
            AdminOrderExportSelection::COLUMN_ITEM_COUNT => (string) $order->itemCount,
            AdminOrderExportSelection::COLUMN_CREATED_AT => $order->createdAt,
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





