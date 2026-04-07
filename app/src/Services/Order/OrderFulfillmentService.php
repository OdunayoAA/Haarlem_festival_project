<?php

namespace App\Services\Order;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Framework\Database;
use App\Models\Order;
use App\Models\Order\OrderLine;
use App\Models\Order\PaymentCompletionResult;
use App\Models\Order\TicketScanResult;
use App\Models\Order\UserTicketDetail;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\TicketPrice;
use App\Models\User\User;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Repositories\TicketRecord\ITicketRecordRepository;
use App\Repositories\TicketRecord\TicketRecordRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use App\Services\Document\IOrderPdfAttachmentBuilder;
use App\Services\Document\OrderPdfAttachmentBuilder;
use App\Services\Mail\IMailService;
use App\Services\Mail\MailService;

final class OrderFulfillmentService implements IOrderFulfillmentService
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new PaymentRepository(),
            new TicketRepository(),
            new TicketRecordRepository(),
            new UserRepository(),
            new SessionRepository(),
            MailService::createDefault(),
            new OrderPdfAttachmentBuilder(),
            OrderLineReader::createDefault(),
            OrderDeadlineManager::createDefault(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IPaymentRepository $paymentRepository,
        private ITicketRepository $ticketRepository,
        private ITicketRecordRepository $ticketRecordRepository,
        private IUserRepository $userRepository,
        private ISessionRepository $sessionRepository,
        private IMailService $mailService,
        private IOrderPdfAttachmentBuilder $orderPdfAttachmentBuilder,
        private IOrderLineReader $orderLineReader,
        private IOrderDeadlineManager $orderDeadlineManager,
    ) {}

    /**
     * Marks one pending order as paid, creates missing ticket records once, and sends the paid-order email.
     * Uses no mapper dependencies.
     */
    public function completeOrderPayment(int $orderId, string $paymentMethod = 'manual'): PaymentCompletionResult
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->requireOrder($orderId);

        if ($order->status === 'cancelled') {
            throw new ConflictException('Cancelled orders cannot be marked as paid.');
        }

        if ($order->status === 'paid') {
            // Order already paid (likely via webhook). Assume email was handled then so the UI shows success.
            return new PaymentCompletionResult($orderId, $this->ticketCount($orderId), true);
        }

        $ticketCount = 0;

        $this->transaction(function () use ($orderId, $paymentMethod, &$ticketCount): void {
            $order = $this->requireOrder($orderId);
            $this->markLatestPaymentSuccessful($order, $paymentMethod);
            $ticketCount = $this->ensureTicketRecords($order);
            $this->markOrderPaid($order);
            $this->reconcileOrderSessionSeats($orderId);
        });

        $paidOrder = $this->requireOrder($orderId);
        $user = $this->requireUser($paidOrder->userId);

        return new PaymentCompletionResult(
            orderId: $orderId,
            ticketCount: $ticketCount,
            emailSent: $this->sendPaidOrderEmail($user, $paidOrder),
        );
    }

    /**
     * Loads one paid ticket that belongs to the logged-in user.
     * Uses OrderLineReader.
     */
    public function getUserTicket(int $userId, string $ticketCode): UserTicketDetail
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $ticket = $this->requireTicket($ticketCode);

        if ($ticket->userId !== $userId) {
            throw new NotFoundException('Ticket not found.');
        }

        $orderItem = $this->requireOrderItem($ticket->orderItemId);
        $order = $this->requireOrder($orderItem->orderId);
        $line = $this->requireLine($orderItem);

        return new UserTicketDetail(
            ticketCode: $ticket->ticketCode,
            status: $ticket->status,
            eventTitle: $line->eventTitle,
            eventHref: $this->eventHref($line),
            lineTitle: $line->lineTitle,
            lineSubtitle: $line->lineSubtitle,
            orderId: $order->id ?? 0,
            scannedAt: $ticket->scannedAt,
        );
    }

    /**
     * Validates one ticket code for the employee/admin scanner and marks it as used when valid.
     * Uses OrderLineReader.
     */
    public function scanTicket(string $ticketCode, int $employeeUserId): TicketScanResult
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $ticket = $this->requireTicket($ticketCode);
        $orderItem = $this->requireOrderItem($ticket->orderItemId);
        $order = $this->requireOrder($orderItem->orderId);
        $line = $this->requireLine($orderItem);
        $owner = $this->requireUser($ticket->userId);

        if ($order->status !== 'paid') {
            return $this->scanResult(false, 'Order is not paid.', $ticket, $line, $owner);
        }

        if ($ticket->status === 'used') {
            return $this->scanResult(false, 'Ticket has already been used.', $ticket, $line, $owner);
        }

        if ($ticket->status !== 'valid') {
            return $this->scanResult(false, 'Ticket is not valid.', $ticket, $line, $owner);
        }

        $this->ticketRecordRepository->markUsed($ticket->id ?? 0, $employeeUserId);
        $updatedTicket = $this->requireTicket($ticketCode);

        return $this->scanResult(true, 'Ticket accepted.', $updatedTicket, $line, $owner);
    }

    /**
     * Creates the missing ticket rows for the paid order and returns the stored ticket count.
     * Uses no mapper dependencies.
     */
    private function ensureTicketRecords(Order $order): int
    {
        $orderItems = $this->orderItemRepository->findByOrderId($order->id ?? 0);
        $groupedTickets = $this->ticketRecordRepository->findByOrderItemIdsGrouped($this->orderItemIds($orderItems));
        $ticketPricesById = $this->ticketRepository->findByIds($this->ticketPriceIds($orderItems));

        foreach ($orderItems as $orderItem) {
            $storedCount = count($groupedTickets[$orderItem->id ?? 0] ?? []);
            $sessionId = $this->sessionIdForItem($orderItem, $ticketPricesById);

            while ($storedCount < $orderItem->quantity) {
                $this->ticketRecordRepository->create(new Ticket(
                    orderItemId: $orderItem->id ?? 0,
                    userId: $order->userId,
                    sessionId: $sessionId,
                    festivalPassId: $orderItem->festivalPassId,
                    ticketCode: $this->newTicketCode($order->id ?? 0),
                    qrTokenHash: hash('sha256', bin2hex(random_bytes(32))),
                    status: 'valid',
                ));
                $storedCount++;
            }
        }

        return $this->ticketCount($order->id ?? 0);
    }

    /**
     * Marks the current payment attempt as successful or creates one when no attempt exists yet.
     * Uses no mapper dependencies.
     */
    private function markLatestPaymentSuccessful(Order $order, string $paymentMethod): void
    {
        $latestPayment = $this->paymentRepository->findLatestByOrderId($order->id ?? 0);

        if ($latestPayment === null) {
            $this->paymentRepository->create(new Payment(
                orderId: $order->id ?? 0,
                paymentMethod: $paymentMethod,
                amount: $order->totalAmount,
                status: 'successful',
            ));
            return;
        }

        if ($latestPayment->status === 'successful') {
            return;
        }

        $this->paymentRepository->update(new Payment(
            id: $latestPayment->id,
            orderId: $latestPayment->orderId,
            paymentMethod: $paymentMethod !== '' ? $paymentMethod : $latestPayment->paymentMethod,
            amount: $latestPayment->amount,
            status: 'successful',
            createdAt: $latestPayment->createdAt,
        ));
    }

    /**
     * Marks the stored order row as paid.
     * Uses no mapper dependencies.
     */
    private function markOrderPaid(Order $order): void
    {
        $this->orderRepository->update(new Order(
            id: $order->id,
            userId: $order->userId,
            totalAmount: $order->totalAmount,
            status: 'paid',
            createdAt: $order->createdAt,
        ));
    }

    /**
     * Cancels one order and restores its session seats.
     * Safe to call on cart, pending, and paid orders.
     */
    public function cancelOrder(int $orderId): void
    {
        $order = $this->requireOrder($orderId);

        if ($order->status === 'cancelled') {
            return;
        }

        $this->transaction(function () use ($order): void {
            $this->orderRepository->update(new Order(
                id: $order->id,
                userId: $order->userId,
                totalAmount: $order->totalAmount,
                status: 'cancelled',
                createdAt: $order->createdAt,
            ));

            // Reconcile AFTER status update so the SQL no longer counts this
            // order as paid, which causes the seats to be returned correctly.
            $this->reconcileOrderSessionSeats($order->id ?? 0);
        });
    }

    /**
     * Recalculates available_seats for every session touched by this order.
     * Uses sessions and order_items tables as the source of truth.
     */
    private function reconcileOrderSessionSeats(int $orderId): void
    {
        $orderItems = $this->orderItemRepository->findByOrderId($orderId);
        $sessionIds = array_values(array_unique(array_filter(
            array_map(static fn(OrderItem $item): ?int => $item->sessionId, $orderItems)
        )));

        foreach ($sessionIds as $sessionId) {
            $this->sessionRepository->reconcileAvailableSeats($sessionId);
        }
    }

    /**
     * Sends the paid-order email without rolling back the stored payment and tickets when SMTP fails.
     * Uses OrderLineReader and OrderPdfAttachmentBuilder.
     */
    private function sendPaidOrderEmail(User $user, Order $order): bool
    {
        try {
            $orderItems = $this->orderItemRepository->findByOrderId($order->id ?? 0);
            $attachments = $this->orderPdfAttachmentBuilder->buildPaidOrderAttachments(
                user: $user,
                order: $order,
                payment: $this->paymentRepository->findLatestByOrderId($order->id ?? 0),
                lines: $this->orderLineReader->map($orderItems),
                ticketsByOrderItem: $this->ticketRecordRepository->findByOrderItemIdsGrouped($this->orderItemIds($orderItems)),
            );

            $this->mailService->sendPaidOrderConfirmation(
                toEmail: $user->email,
                name: $user->name,
                orderId: (string) ($order->id ?? 0),
                totalAmount: 'EUR ' . number_format($order->totalAmount, 2),
                manageLink: '/orders/' . ($order->id ?? 0),
                attachments: $attachments,
            );

            return true;
        } catch (\Throwable $exception) {
            // Log the root cause so paid orders aren't silently missing emails.
            error_log('[paid_email_failed] order=' . ($order->id ?? 0) . ' user=' . $user->email . ' msg=' . $exception->getMessage());
            return false;
        }
    }

    /**
     * Builds one typed ticket-scan result row from the stored ticket and mapped order line.
     * Uses no mapper dependencies.
     */
    private function scanResult(bool $success, string $message, Ticket $ticket, OrderLine $line, User $owner): TicketScanResult
    {
        return new TicketScanResult(
            success: $success,
            message: $message,
            ticketCode: $ticket->ticketCode,
            status: strtoupper($ticket->status),
            eventTitle: $line->eventTitle,
            lineTitle: $line->lineTitle,
            lineSubtitle: $line->lineSubtitle,
            ticketOwner: $owner->name,
            scannedAt: $ticket->scannedAt,
        );
    }

    /**
     * Loads one stored order line for the selected order item.
     * Uses OrderLineReader.
     */
    private function requireLine(OrderItem $orderItem): OrderLine
    {
        $lines = $this->orderLineReader->map([$orderItem]);

        if ($lines === []) {
            throw new NotFoundException('Order line not found.');
        }

        return $lines[0];
    }

    /**
     * Loads one order item by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireOrderItem(int $orderItemId): OrderItem
    {
        $orderItem = $this->orderItemRepository->findById($orderItemId);

        if ($orderItem === null) {
            throw new NotFoundException('Order item not found.');
        }

        return $orderItem;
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

    /**
     * Loads one ticket code or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireTicket(string $ticketCode): Ticket
    {
        $ticket = $this->ticketRecordRepository->findByTicketCode(trim($ticketCode));

        if ($ticket === null) {
            throw new NotFoundException('Ticket not found.');
        }

        return $ticket;
    }

    /**
     * Loads one user by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireUser(int $userId): User
    {
        $user = $this->userRepository->find($userId);

        if ($user === null) {
            throw new NotFoundException('User not found.');
        }

        return $user;
    }

    /**
     * Counts the stored tickets for one order.
     * Uses no mapper dependencies.
     */
    private function ticketCount(int $orderId): int
    {
        $groupedTickets = $this->ticketRecordRepository->findByOrderItemIdsGrouped(
            $this->orderItemIds($this->orderItemRepository->findByOrderId($orderId))
        );

        return array_sum(array_map(static fn(array $tickets): int => count($tickets), $groupedTickets));
    }

    /**
     * Builds the public event detail link for one mapped order line.
     * Uses no mapper dependencies.
     */
    private function eventHref(OrderLine $line): string
    {
        return $line->type->value === 'festival_pass'
            ? '/' . strtolower($line->eventType)
            : '/' . strtolower($line->eventType) . '/' . $line->eventSlug;
    }

    /**
     * Resolves the related session id for one stored order item.
     * Uses no mapper dependencies.
     *
     * @param array<int, TicketPrice> $ticketPricesById
     */
    private function sessionIdForItem(OrderItem $orderItem, array $ticketPricesById): ?int
    {
        if ($orderItem->ticketPriceId === null) {
            return null;
        }

        return $ticketPricesById[$orderItem->ticketPriceId]?->sessionId ?? null;
    }

    /**
     * Collects the current order-item ids.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @return int[]
     */
    private function orderItemIds(array $orderItems): array
    {
        return array_values(array_filter(array_map(
            static fn(OrderItem $orderItem): ?int => $orderItem->id,
            $orderItems
        )));
    }

    /**
     * Collects the unique ticket-price ids from one order-item set.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @return int[]
     */
    private function ticketPriceIds(array $orderItems): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn(OrderItem $orderItem): ?int => $orderItem->ticketPriceId,
            $orderItems
        ))));
    }

    /**
     * Creates one readable public ticket code.
     * Uses no mapper dependencies.
     */
    private function newTicketCode(int $orderId): string
    {
        return 'HF-' . $orderId . '-' . strtoupper(bin2hex(random_bytes(4)));
    }

    /**
     * Runs one fulfillment write operation inside a DB transaction.
     * Uses no mapper dependencies.
     */
    private function transaction(callable $callback): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $callback();
            $pdo->commit();
        } catch (\Throwable $throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $throwable;
        }
    }
}


