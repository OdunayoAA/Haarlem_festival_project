<?php
namespace App\Framework;

use App\Enum\UserRole;
use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Services\Commerce\Order\OrderService;

abstract class Controller
{
    // error/success message and other data passed to views
    protected array $viewBag = [];
    private ?OrderService $orderService = null;

    // Renders one view with the shared controller view data. //
    protected function view(string $path, array $data = []): void {
        View::render($path, $this->withSharedViewData($data), $this->viewBag);
    }

    // Stores one error message for the next render. //
    protected function error(string $msg): void { $this->viewBag['error'] = $msg; }

    // Redirects with one success flash message. //
    protected function ok(string $to, string $msg): void {
        TempData::set('success', $msg);
        header("Location: $to"); exit;
    }

    // Redirects with one error flash message. //
    protected function fail(string $to, string $msg): void {
        TempData::set('error', $msg);
        header("Location: $to"); exit;
    }

    // Guards one controller action so a logged-in session user is required. //
    protected function requireLogin(): void
    {
        if (!$this->hasSessionUser()) {
            $this->ok('/login', 'Please log in');
            exit;
        }

        // Employees can only access the scanner and their own profile.
        if ($this->sessionUserRole() === UserRole::Employee) {
            $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
            $allowed = ['/admin/tickets/scanner', '/profile', '/profile/edit', '/logout'];
            foreach ($allowed as $prefix) {
                if (str_starts_with($path, $prefix)) {
                    return;
                }
            }
            $this->fail('/admin/tickets/scanner', 'Employees can only access the ticket scanner.');
        }
    }

    // Guards one controller action so the session role matches one allowed CMS role. //
    protected function requireRole(UserRole ...$roles): void
    {
        $this->requireLogin();

        if ($this->hasAnyRole($roles)) {
            return;
        }

        $this->forbidden();
    }

    // Guards one controller action so only administrators can continue into the CMS flow. //
    protected function requireAdmin(): void
    {
        $this->requireRole(UserRole::Admin);
    }

    // Guards one controller action so only administrators and employees can continue into staff tools. //
    protected function requireAdminOrEmployee(): void
    {
        $this->requireRole(UserRole::Admin, UserRole::Employee);
    }

    // Returns one JSON response and stops the current request. //
    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Returns the shared CSRF token for forms. //
    protected function csrfToken(): string
    {
        return Csrf::token();
    }

    // Guards one POST action so it only continues with a valid CSRF token. //
    protected function requireCsrfToken(?string $token = null): void
    {
        $providedToken = $token;

        if ($providedToken === null) {
            $postedToken = $_POST['csrf'] ?? null;
            $providedToken = is_string($postedToken) ? $postedToken : null;
        }

        if (!Csrf::verify($providedToken)) {
            throw new ForbiddenException('Invalid CSRF token. Please refresh and try again.');
        }
    }

    /**
     * Runs one JSON webhook action and maps service exceptions to HTTP error codes.
     * ForbiddenException becomes 403; validation/conflict/not-found become 400.
     *
     * @param callable $action The webhook handler to execute.
     */
    protected function jsonWebhook(callable $action): void
    {
        try {
            $action();
            $this->json(['received' => true]);
        } catch (ForbiddenException) {
            $this->json(['error' => 'forbidden'], 403);
        } catch (ValidationException | ConflictException | NotFoundException) {
            $this->json(['error' => 'invalid_request'], 400);
        }
    }

    // Returns one JSON bad-request response. //
    protected function badRequest(string $message = 'Bad request'): void
    {
        $this->json(['error' => $message], 400);
    }

    // Returns one JSON not-found response. //
    protected function notFound(string $message = 'Not found'): void
    {
        $this->json(['error' => $message], 404);
    }

    // Reads the logged-in user id from the current session for shared controller flows. //
    protected function sessionUserId(): int
    {
        return (int) ($this->sessionUser()['id'] ?? 0);
    }

    // Resolves the current session role into the shared enum used across controllers. //
    protected function sessionUserRole(): ?UserRole
    {
        return UserRole::tryFrom((string) ($this->sessionUser()['role'] ?? ''));
    }

    // Stores the logged-in user payload in the current PHP session. //
    protected function storeSessionUser(array $user): void
    {
        $_SESSION['user'] = $user;
    }

    // Clears the logged-in user payload from the current PHP session. //
    protected function clearSessionUser(): void
    {
        unset($_SESSION['user']);
    }

    // Reads the logged-in user payload from the current session. //
    protected function sessionUser(): array
    {
        $user = $_SESSION['user'] ?? [];

        return is_array($user) ? $user : [];
    }

    // Adds shared view data such as the live cart count for the navbar. //
    private function withSharedViewData(array $data): array
    {
        $data['cartCount'] = $data['cartCount'] ?? $this->currentCartCount();
        return $data;
    }

    // Checks whether the current request has a logged-in user in the session. //
    private function hasSessionUser(): bool
    {
        return $this->sessionUser() !== [];
    }

    // Checks whether the current session role matches any of the allowed enum roles. //
    private function hasAnyRole(array $roles): bool
    {
        $currentRole = $this->sessionUserRole();

        if ($currentRole === null) {
            return false;
        }

        return in_array($currentRole, $roles, true);
    }

    // Renders the shared forbidden page for blocked controller actions. //
    private function forbidden(): void
    {
        http_response_code(403);
        $ViewBag = ['error' => 'Forbidden'];
        require __DIR__ . '/../Views/Shared/error.php';
        exit;
    }

    // Loads the current logged-in user's cart count from the shared order service. //
    private function currentCartCount(): int
    {
        $userId = $this->sessionUserId();

        if ($userId <= 0) {
            return 0;
        }

        try {
            return $this->orderService()->countCartItems($userId);
        } catch (\Throwable) {
            return 0;
        }
    }

    // Resolves the shared order service used by controller-wide helpers. //
    private function orderService(): OrderService
    {
        if ($this->orderService === null) {
            $this->orderService = OrderService::createWithDefaultDependencies();
        }

        return $this->orderService;
    }

}
