<?php
namespace App\Framework;

use App\Services\Order\OrderService;

abstract class Controller
{
    // error/success message and other data passed to views
    protected array $viewBag = [];
    private ?OrderService $orderService = null;

    protected function view(string $path, array $data = []): void {
        View::render($path, $this->withSharedViewData($data), $this->viewBag);
    }

    protected function error(string $msg): void { $this->viewBag['error'] = $msg; }

    protected function ok(string $to, string $msg): void {
        TempData::set('success', $msg);
        header("Location: $to"); exit;
    }

    protected function fail(string $to, string $msg): void {
        TempData::set('error', $msg);
        header("Location: $to"); exit;
    }

    //role based access control helpers

    protected function requireLogin(): void
    {
        if (empty($_SESSION['user'])) {
            $this->ok('/login', 'Please log in');
            exit;
        }
    }

    //Reads current user role from session and checks if it matches any of the allowed roles passed as arguments. If not logged in or role is not allowed, it sends a 403 response and renders an error view.
    protected function requireRole(string ...$roles): void
    {
        $this->requireLogin();
        $role = $_SESSION['user']['role'] ?? null;

        if (!$role || !in_array($role, $roles, true)) {
            http_response_code(403);
            $ViewBag = ['error' => 'Forbidden'];
            require __DIR__ . '/../Views/shared/error.php';
            exit;
        }
    }

    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function csrfToken(): string
    {
        return Csrf::token();
    }

    protected function requireCsrfToken(?string $token = null): void
    {
        $providedToken = $token;

        if ($providedToken === null) {
            $postedToken = $_POST['csrf'] ?? null;
            $providedToken = is_string($postedToken) ? $postedToken : null;
        }

        if (!Csrf::verify($providedToken)) {
            throw new \RuntimeException('Invalid CSRF token. Please refresh and try again.');
        }
    }

    protected function badRequest(string $message = 'Bad request'): void
    {
        $this->json(['error' => $message], 400);
    }

    protected function notFound(string $message = 'Not found'): void
    {
        $this->json(['error' => $message], 404);
    }

    // Adds shared view data such as the live cart count for the navbar.
    private function withSharedViewData(array $data): array
    {
        $data['cartCount'] = $data['cartCount'] ?? $this->currentCartCount();
        return $data;
    }

    // Loads the current logged-in user's cart count from the shared order service.
    private function currentCartCount(): int
    {
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if ($userId <= 0) {
            return 0;
        }

        try {
            return $this->orderService()->countCartItems($userId);
        } catch (\Throwable) {
            return 0;
        }
    }

    // Lazily resolves the shared order service used by controller-wide helpers.
    private function orderService(): OrderService
    {
        if ($this->orderService === null) {
            $this->orderService = OrderService::createDefault();
        }

        return $this->orderService;
    }

}
