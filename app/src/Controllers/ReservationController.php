<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Order\IOrderService;
use App\Services\Order\OrderService;
use App\Repositories\Ticket\TicketRepository;
use App\Repositories\Session\SessionRepository;
use RuntimeException;

final class ReservationController extends Controller
{
    public function __construct(
        private ?IOrderService $orderService = null,
        private ?TicketRepository $ticketRepository = null,
    ) {
        $this->orderService = $this->orderService ?? OrderService::createDefault();
        $this->ticketRepository = $this->ticketRepository ?? new TicketRepository();
    }

    public function store(): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $sessionId = (int) ($_POST['session_id'] ?? 0);
        $adults = (int) ($_POST['adults'] ?? 0);
        $children = (int) ($_POST['children'] ?? 0);
        $dietary = trim((string) ($_POST['dietary'] ?? ''));

        if ($sessionId <= 0) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', 'Please choose a session.');
            return;
        }

        // Prevent zero-guest submissions
        if (($adults + $children) <= 0) {
            $adults = max(1, $adults);
        }

        // Find the reservation-fee ticket price for this session
        $sessionRepo = new SessionRepository();
        $session = $sessionRepo->findById($sessionId);

        if ($session === null) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', 'Session not found.');
            return;
        }

        $ticketPrice = $this->ticketRepository->findReservationFeeBySessionId($sessionId);
        if ($ticketPrice === null) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', 'Reservation fee not configured for this session.');
            return;
        }

        try {
            $this->orderService->addReservationToCart(
                $userId,
                $sessionId,
                $ticketPrice->id,
                $adults,
                $children,
                $dietary,
                $session->sessionDate
            );
            $this->ok('/cart', 'Reservation added to cart.');
        } catch (RuntimeException $exception) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', $exception->getMessage());
        } catch (\Throwable $exception) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', 'Reservation failed: ' . $exception->getMessage());
        }
    }
}
