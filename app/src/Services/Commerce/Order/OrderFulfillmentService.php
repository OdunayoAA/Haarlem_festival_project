<?php

namespace App\Services\Commerce\Order;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Framework\Database;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\PurchasedItem;
use App\Models\Commerce\Order\PaymentCompletionResult;
use App\Models\Commerce\Order\TicketScanResult;
use App\Models\Commerce\Order\UserTicketDetail;
use App\Models\Database\Commerce\OrderItem;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\Commerce\Ticket;
use App\Models\Database\Commerce\TicketPrice;
use App\Models\Database\User\User;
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
    // Builds the default fulfillment service dependencies. //
    public static function createWithDefaultDependencies(): self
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
            PurchasedItemReader::createWithDefaultDependencies(),
        );
    }

    // Stores the shared fulfillment dependencies. //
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
        private PurchasedItemReader $purchasedItemReader,
    ) {}

    // Marks one pending order as paid, creates tickets, and sends the paid email. //
    public function completeOrderPayment(int $orderId, string $paymentMethod = 'manual'): PaymentCompletionResult
    {
        $order = $this->requireOrder($orderId);
        $this->assertOrderCanBePaid($order);

        if ($order->status === 'paid') {
            return new PaymentCompletionResult($orderId, $this->ticketCount($orderId), true);
        }

        $ticketCount = $this->runInTransaction(function () use ($orderId, $paymentMethod): int {
            $order = $this->requireOrder($orderId);
            $this->assertAvailabilityForOrder($orderId);
            $this->markLatestPaymentSuccessful($order, $paymentMethod);
            $this->markOrderPaid($order);
            $ticketCount = $this->ensureTicketRecords($order);
            $this->reconcileOrderSessionSeats($orderId);
            return $ticketCount;
        });

        $paidOrder = $this->requireOrder($orderId);
        $user = $this->requireUser($paidOrder->userId);
        return new PaymentCompletionResult($orderId, $ticketCount, $this->sendPaidOrderEmail($user, $paidOrder));
    }

    // Loads one paid ticket that belongs to the logged-in user. //
    public function getUserTicket(int $userId, string $ticketCode): UserTicketDetail
    {
        $ticket = $this->requireTicket($ticketCode);

        if ($ticket->userId !== $userId) {
            throw new NotFoundException('Ticket not found.');
        }

        $orderItem = $this->requireOrderItem($ticket->orderItemId);
        $order = $this->requireOrder($orderItem->orderId);
        $item = $this->requirePurchasedItem($orderItem);

        return new UserTicketDetail($ticket->ticketCode, $ticket->status, $item->eventTitle, $this->eventHref($item), $item->lineTitle, $item->lineSubtitle, $order->id ?? 0, $ticket->scannedAt);
    }

    // Validates one ticket code for the scanner and marks it as used when valid. //
    public function scanTicket(string $ticketCode, int $employeeUserId): TicketScanResult
    {
        $ticket = $this->requireTicket($ticketCode);
        $orderItem = $this->requireOrderItem($ticket->orderItemId);
        $order = $this->requireOrder($orderItem->orderId);
        $item = $this->requirePurchasedItem($orderItem);
        $owner = $this->requireUser($ticket->userId);

        if ($order->status !== 'paid') {
            return $this->scanResult(false, 'Order is not paid.', $ticket, $item, $owner);
        }

        if ($ticket->status === 'used') {
            return $this->scanResult(false, 'Ticket has already been used.', $ticket, $item, $owner);
        }

        if ($ticket->status !== 'valid') {
            return $this->scanResult(false, 'Ticket is not valid.', $ticket, $item, $owner);
        }

        $this->ticketRecordRepository->markUsed($ticket->id ?? 0, $employeeUserId);
        return $this->scanResult(true, 'Ticket accepted.', $this->requireTicket($ticketCode), $item, $owner);
    }

    // Cancels one order and recalculates any touched session seat counts. //
    public function cancelOrder(int $orderId): void
    {
        $order = $this->requireOrder($orderId);

        if ($order->status === 'cancelled') {
            return;
        }

        $this->runInTransaction(function () use ($order): void {
            $this->orderRepository->updateOrder(new Order($order->id, $order->userId, $order->totalAmount, 'cancelled', $order->createdAt));
            $this->reconcileOrderSessionSeats($order->id ?? 0);
        });
    }

    // Creates the missing ticket rows for the selected paid order. //
    private function ensureTicketRecords(Order $order): int
    {
        $orderItems = $this->orderItemRepository->findOrderItemsByOrderId($order->id ?? 0);
        $groupedTickets = $this->ticketRecordRepository->findByOrderItemIdsGrouped($this->orderItemIds($orderItems));
        $ticketPricesById = $this->ticketRepository->findTicketPricesByIds($this->ticketPriceIds($orderItems));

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

    // Marks the latest payment attempt as successful or creates one when needed. //
    private function markLatestPaymentSuccessful(Order $order, string $paymentMethod): void
    {
        $latestPayment = $this->paymentRepository->findLatestByOrderId($order->id ?? 0);

        if ($latestPayment === null) {
            $this->paymentRepository->createPayment(new Payment(orderId: $order->id ?? 0, paymentMethod: $paymentMethod, amount: $order->totalAmount, status: 'successful'));
            return;
        }

        if ($latestPayment->status === 'successful') {
            return;
        }

        $this->paymentRepository->updatePayment(new Payment($latestPayment->id, $latestPayment->orderId, $paymentMethod !== '' ? $paymentMethod : $latestPayment->paymentMethod, $latestPayment->amount, 'successful', $latestPayment->createdAt));
    }

    // Marks the stored order row as paid. //
    private function markOrderPaid(Order $order): void
    {
        $this->orderRepository->updateOrder(new Order($order->id, $order->userId, $order->totalAmount, 'paid', $order->createdAt));
    }

    // Verifies that the order is in a payable state. //
    private function assertOrderCanBePaid(Order $order): void
    {
        if ($order->status === 'cancelled') {
            throw new ConflictException('Cancelled orders cannot be marked as paid.');
        }

        if ($order->status === 'cart') {
            throw new ConflictException('This order has not entered payment yet.');
        }
    }

    // Verifies that every session line still fits the live paid-only availability. //
    private function assertAvailabilityForOrder(int $orderId): void
    {
        foreach ($this->orderSessionQuantities($orderId) as $sessionId => $quantity) {
            $session = $this->sessionRepository->findById($sessionId);

            if ($session === null || $quantity > $session->availableSeats) {
                throw new ConflictException('Not enough seats available to complete payment.');
            }
        }
    }

    // Groups the order quantity by session for the final payment check. //
    private function orderSessionQuantities(int $orderId): array
    {
        $quantities = [];

        foreach ($this->orderItemRepository->findOrderItemsByOrderId($orderId) as $orderItem) {
            if ($orderItem->sessionId === null) {
                continue;
            }

            $quantities[$orderItem->sessionId] = ($quantities[$orderItem->sessionId] ?? 0) + $orderItem->quantity;
        }

        return $quantities;
    }

    // Recalculates available seats for every session touched by one order. //
    private function reconcileOrderSessionSeats(int $orderId): void
    {
        $sessionIds = array_keys($this->orderSessionQuantities($orderId));

        foreach ($sessionIds as $sessionId) {
            $this->sessionRepository->reconcileAvailableSeats($sessionId);
        }
    }

    // Sends the paid-order email without rolling back stored payment and tickets. //
    private function sendPaidOrderEmail(User $user, Order $order): bool
    {
        try {
            $orderItems = $this->orderItemRepository->findOrderItemsByOrderId($order->id ?? 0);
            $attachments = $this->orderPdfAttachmentBuilder->buildPaidOrderAttachments(
                user: $user,
                order: $order,
                payment: $this->paymentRepository->findLatestByOrderId($order->id ?? 0),
                purchasedItems: $this->purchasedItemReader->mapOrderItemsToPurchasedItems($orderItems),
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
            error_log('[paid_email_failed] order=' . ($order->id ?? 0) . ' user=' . $user->email . ' msg=' . $exception->getMessage());
            return false;
        }
    }

    // Builds one typed ticket-scan result row from the stored ticket and purchased item. //
    private function scanResult(bool $success, string $message, Ticket $ticket, PurchasedItem $item, User $owner): TicketScanResult
    {
        return new TicketScanResult($success, $message, $ticket->ticketCode, strtoupper($ticket->status), $item->eventTitle, $item->lineTitle, $item->lineSubtitle, $owner->name, $ticket->scannedAt);
    }

    // Loads one mapped purchased item for the selected order item. //
    private function requirePurchasedItem(OrderItem $orderItem): PurchasedItem
    {
        $purchasedItems = $this->purchasedItemReader->mapOrderItemsToPurchasedItems([$orderItem]);

        if ($purchasedItems === []) {
            throw new NotFoundException('Purchased item not found.');
        }

        return $purchasedItems[0];
    }

    // Loads one order item by id or throws a business error. //
    private function requireOrderItem(int $orderItemId): OrderItem
    {
        $orderItem = $this->orderItemRepository->findOrderItemById($orderItemId);

        if ($orderItem === null) {
            throw new NotFoundException('Order item not found.');
        }

        return $orderItem;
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

    // Loads one ticket code or throws a business error. //
    private function requireTicket(string $ticketCode): Ticket
    {
        $ticket = $this->ticketRecordRepository->findByTicketCode(trim($ticketCode));

        if ($ticket === null) {
            throw new NotFoundException('Ticket not found.');
        }

        return $ticket;
    }

    // Loads one user by id or throws a business error. //
    private function requireUser(int $userId): User
    {
        $user = $this->userRepository->findUserById($userId);

        if ($user === null) {
            throw new NotFoundException('User not found.');
        }

        return $user;
    }

    // Counts the stored tickets for one order. //
    private function ticketCount(int $orderId): int
    {
        $groupedTickets = $this->ticketRecordRepository->findByOrderItemIdsGrouped($this->orderItemIds($this->orderItemRepository->findOrderItemsByOrderId($orderId)));
        return array_sum(array_map(static fn(array $tickets): int => count($tickets), $groupedTickets));
    }

    // Builds the public event detail link for one mapped purchased item. //
    private function eventHref(PurchasedItem $item): string
    {
        return $item->type->value === 'festival_pass' ? '/' . strtolower($item->eventType) : '/' . strtolower($item->eventType) . '/' . $item->eventSlug;
    }

    // Resolves the related session id for one stored order item. //
    private function sessionIdForItem(OrderItem $orderItem, array $ticketPricesById): ?int
    {
        if ($orderItem->ticketPriceId === null) {
            return null;
        }

        return $ticketPricesById[$orderItem->ticketPriceId]?->sessionId ?? null;
    }

    // Collects the current order-item ids. //
    private function orderItemIds(array $orderItems): array
    {
        return array_values(array_filter(array_map(static fn(OrderItem $orderItem): ?int => $orderItem->id, $orderItems)));
    }

    // Collects the unique ticket-price ids from one order-item set. //
    private function ticketPriceIds(array $orderItems): array
    {
        return array_values(array_unique(array_filter(array_map(static fn(OrderItem $orderItem): ?int => $orderItem->ticketPriceId, $orderItems))));
    }

    // Creates one readable public ticket code. //
    private function newTicketCode(int $orderId): string
    {
        return 'HF-' . $orderId . '-' . strtoupper(bin2hex(random_bytes(4)));
    }

    // Runs one fulfillment write operation inside a DB transaction. //
    private function runInTransaction(callable $callback): mixed
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $result = $callback();
            $pdo->commit();
            return $result;
        } catch (\Throwable $throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $throwable;
        }
    }
}

