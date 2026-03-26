<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../vendor/autoload.php';

use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

try {
    $dispatcher = simpleDispatcher(function (RouteCollector $r): void {
        // -----------------------------------------------------------------
        // Auth
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/login', ['App\Controllers\AuthController', 'showLogin']);
        $r->addRoute('POST', '/login', ['App\Controllers\AuthController', 'login']);
        $r->addRoute('POST', '/logout', ['App\Controllers\AuthController', 'logout']);

        $r->addRoute('GET', '/register', ['App\Controllers\AuthController', 'registerForm']);
        $r->addRoute('POST', '/register', ['App\Controllers\AuthController', 'register']);

        $r->addRoute('GET', '/verifyEmail', ['App\Controllers\AuthController', 'verifyEmail']);
        $r->addRoute('GET', '/changePassword', ['App\Controllers\AuthController', 'changePasswordForm']);
        $r->addRoute('POST', '/changePassword', ['App\Controllers\AuthController', 'changePassword']);


        $r->addRoute('GET', '/forgetPassword', ['App\Controllers\AuthController', 'forgetPasswordForm']);
        $r->addRoute('POST', '/forgetPassword', ['App\Controllers\AuthController', 'forgetPassword']);
        $r->addRoute('GET', '/resetPassword', ['App\Controllers\AuthController', 'resetPasswordForm']);
        $r->addRoute('POST', '/resetPassword', ['App\Controllers\AuthController', 'resetPassword']);
        $r->addRoute('GET', '/verifyPasswordChange', ['App\Controllers\AuthController', 'verifyPasswordChange']);

        $r->addRoute('GET', '/changeEmail', ['App\Controllers\AuthController', 'changeEmailForm']);
        $r->addRoute('POST', '/changeEmail', ['App\Controllers\AuthController', 'changeEmail']);

        // -----------------------------------------------------------------
        // Profile
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/profile', ['App\Controllers\UsersController', 'dashboard']);
        $r->addRoute('GET', '/dashboard', ['App\Controllers\UsersController', 'dashboard']);
        $r->addRoute('GET', '/profile/edit', ['App\Controllers\UsersController', 'editProfileForm']);
        $r->addRoute('POST', '/profile/edit', ['App\Controllers\UsersController', 'updateProfile']);
        $r->addRoute('POST', '/profile/image', ['App\Controllers\UsersController', 'updateProfileImage']);
        $r->addRoute('GET', '/program', ['App\Controllers\CartController', 'program']);
        $r->addRoute('GET', '/program/add/{id:\d+}', ['App\Controllers\CartController', 'startEvent']);

        // -----------------------------------------------------------------
        // Cart / Program
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/cart', ['App\Controllers\CartController', 'index']);
        $r->addRoute('POST', '/cart/tickets/add', ['App\Controllers\CartController', 'addTicket']);
        $r->addRoute('POST', '/cart/passes/add', ['App\Controllers\CartController', 'addPass']);
        $r->addRoute('POST', '/cart/items/{id:\d+}/update', ['App\Controllers\CartController', 'updateItem']);
        $r->addRoute('POST', '/cart/items/{id:\d+}/remove', ['App\Controllers\CartController', 'removeItem']);
        $r->addRoute('GET', '/checkout', ['App\Controllers\CheckoutController', 'index']);
        $r->addRoute('POST', '/checkout/pay-later', ['App\Controllers\CheckoutController', 'payLater']);
        $r->addRoute('POST', '/checkout/pay-now', ['App\Controllers\PaymentController', 'payFromCart']);
        $r->addRoute('GET', '/orders/{id:\d+}', ['App\Controllers\CheckoutController', 'detail']);
        $r->addRoute('POST', '/orders/{id:\d+}/pay-now', ['App\Controllers\PaymentController', 'payForOrder']);
        // Stripe payment flow (new URLs)
        $r->addRoute('POST', '/payments/stripe/start', ['App\Controllers\PaymentController', 'start']);
        $r->addRoute('POST', '/payments/stripe/retry/{id:\d+}', ['App\Controllers\PaymentController', 'retry']);
        $r->addRoute('GET', '/tickets/{code:[A-Za-z0-9\-]+}', ['App\Controllers\TicketController', 'detail']);
        $r->addRoute('GET', '/payments/success', ['App\Controllers\PaymentController', 'success']);
        $r->addRoute('GET', '/payments/cancel', ['App\Controllers\PaymentController', 'cancel']);
        $r->addRoute('POST', '/payments/webhook', ['App\Controllers\PaymentController', 'webhook']);
        $r->addRoute('POST', '/payments/webhook/stripe', ['App\Controllers\PaymentController', 'webhook']);

        // Reservation
        $r->addRoute('POST', '/reservation', ['App\Controllers\ReservationController', 'store']);

        // -----------------------------------------------------------------
        // Admin: Users CRUD
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/users', ['App\Controllers\UsersController', 'index']);
        $r->addRoute('GET', '/users/create', ['App\Controllers\UsersController', 'createForm']);
        $r->addRoute('POST', '/users/create', ['App\Controllers\UsersController', 'create']);
        $r->addRoute('GET', '/users/{id:\d+}/edit', ['App\Controllers\UsersController', 'editForm']);
        $r->addRoute('POST', '/users/{id:\d+}/edit', ['App\Controllers\UsersController', 'update']);
        $r->addRoute('POST', '/users/{id:\d+}/delete', ['App\Controllers\UsersController', 'delete']);

        // -----------------------------------------------------------------
        // Frontend: homepage + public pages
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/', ['App\Controllers\PageController', 'home']);
        $r->addRoute('GET', '/home', ['App\Controllers\PageController', 'home']);
        $r->addRoute('GET', '/stories', ['App\Controllers\PageController', 'overview']);
        $r->addRoute('GET', '/stories/schedule', ['App\Controllers\PageController', 'schedule']);
        $r->addRoute('GET', '/stories/{slug}', ['App\Controllers\EventController', 'show']);

        $r->addRoute(
            'GET',
            '/{slug:yummy|jazz|dance|history}',
            ['App\Controllers\PageController', 'overview']
        );

        $r->addRoute('GET', '/yummy/{slug}', ['App\Controllers\EventController', 'show']);
        $r->addRoute('GET', '/jazz/{slug}', ['App\Controllers\EventController', 'show']);
        $r->addRoute('GET', '/dance/artist/{slug}', ['App\Controllers\Artist\ArtistController', 'detail']);
        $r->addRoute('GET', '/dance/{slug}', ['App\Controllers\EventController', 'show']);
        $r->addRoute('GET', '/history/{slug}', ['App\Controllers\EventController', 'show']);

        // -----------------------------------------------------------------
        // Admin: Events CMS
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/events', ['App\Controllers\Admin\EventsAdminController', 'index']);
        $r->addRoute('GET', '/admin/events/create', ['App\Controllers\Admin\EventsAdminController', 'create']);
        $r->addRoute('POST', '/admin/events/store', ['App\Controllers\Admin\EventsAdminController', 'store']);
        $r->addRoute('GET', '/admin/events/{id:\d+}/edit', ['App\Controllers\Admin\EventsAdminController', 'edit']);
        $r->addRoute('POST', '/admin/events/{id:\d+}/update', ['App\Controllers\Admin\EventsAdminController', 'update']);
        $r->addRoute('POST', '/admin/events/{id:\d+}/delete', ['App\Controllers\Admin\EventsAdminController', 'delete']);

        // -----------------------------------------------------------------
        // Admin: Artists CMS
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/artists', ['App\Controllers\Admin\ArtistsAdminController', 'index']);
        $r->addRoute('GET', '/admin/artists/create', ['App\Controllers\Admin\ArtistsAdminController', 'create']);
        $r->addRoute('POST', '/admin/artists/store', ['App\Controllers\Admin\ArtistsAdminController', 'store']);
        $r->addRoute('GET', '/admin/artists/{id:\d+}/edit', ['App\Controllers\Admin\ArtistsAdminController', 'edit']);
        $r->addRoute('POST', '/admin/artists/{id:\d+}/update', ['App\Controllers\Admin\ArtistsAdminController', 'update']);
        $r->addRoute('POST', '/admin/artists/{id:\d+}/delete', ['App\Controllers\Admin\ArtistsAdminController', 'delete']);

        // -----------------------------------------------------------------
        // Admin: Supporting entities CMS
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/locations', ['App\Controllers\Admin\LocationsAdminController', 'index']);
        $r->addRoute('GET', '/admin/locations/create', ['App\Controllers\Admin\LocationsAdminController', 'create']);
        $r->addRoute('POST', '/admin/locations/store', ['App\Controllers\Admin\LocationsAdminController', 'store']);
        $r->addRoute('GET', '/admin/locations/{id:\d+}/edit', ['App\Controllers\Admin\LocationsAdminController', 'edit']);
        $r->addRoute('POST', '/admin/locations/{id:\d+}/update', ['App\Controllers\Admin\LocationsAdminController', 'update']);
        $r->addRoute('POST', '/admin/locations/{id:\d+}/delete', ['App\Controllers\Admin\LocationsAdminController', 'delete']);

        $r->addRoute('GET', '/admin/halls', ['App\Controllers\Admin\HallsAdminController', 'index']);
        $r->addRoute('GET', '/admin/halls/create', ['App\Controllers\Admin\HallsAdminController', 'create']);
        $r->addRoute('POST', '/admin/halls/store', ['App\Controllers\Admin\HallsAdminController', 'store']);
        $r->addRoute('GET', '/admin/halls/{id:\d+}/edit', ['App\Controllers\Admin\HallsAdminController', 'edit']);
        $r->addRoute('POST', '/admin/halls/{id:\d+}/update', ['App\Controllers\Admin\HallsAdminController', 'update']);
        $r->addRoute('POST', '/admin/halls/{id:\d+}/delete', ['App\Controllers\Admin\HallsAdminController', 'delete']);

        $r->addRoute('GET', '/admin/cuisines', ['App\Controllers\Admin\CuisinesAdminController', 'index']);
        $r->addRoute('GET', '/admin/cuisines/create', ['App\Controllers\Admin\CuisinesAdminController', 'create']);
        $r->addRoute('POST', '/admin/cuisines/store', ['App\Controllers\Admin\CuisinesAdminController', 'store']);
        $r->addRoute('GET', '/admin/cuisines/{id:\d+}/edit', ['App\Controllers\Admin\CuisinesAdminController', 'edit']);
        $r->addRoute('POST', '/admin/cuisines/{id:\d+}/update', ['App\Controllers\Admin\CuisinesAdminController', 'update']);
        $r->addRoute('POST', '/admin/cuisines/{id:\d+}/delete', ['App\Controllers\Admin\CuisinesAdminController', 'delete']);

        // -----------------------------------------------------------------
        // Admin: Orders
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/orders', ['App\Controllers\Admin\OrdersAdminController', 'index']);
        $r->addRoute('GET', '/admin/orders/export', ['App\\Controllers\\Admin\\OrdersAdminController', 'export']);
        $r->addRoute('GET', '/admin/orders/{id:\d+}', ['App\Controllers\Admin\OrdersAdminController', 'detail']);
        $r->addRoute('POST', '/admin/orders/{id:\d+}/mark-paid', ['App\Controllers\Admin\OrdersAdminController', 'markPaid']);
        $r->addRoute('GET', '/admin/tickets/scanner', ['App\Controllers\Admin\TicketScannerAdminController', 'index']);
        $r->addRoute('POST', '/admin/tickets/scanner', ['App\Controllers\Admin\TicketScannerAdminController', 'scan']);

        // -----------------------------------------------------------------
        // Admin: Pages CMS
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/cms', ['App\Controllers\Admin\CmsDashboardController', 'index']);
        $r->addRoute('GET', '/admin/pages', ['App\Controllers\Admin\PagesAdminController', 'index']);
        $r->addRoute('POST', '/admin/pages/{id:\d+}/delete', ['App\Controllers\Admin\PagesAdminController', 'delete']);

        // -----------------------------------------------------------------
        // Admin: Page Sections CMS
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/pages/{pageId:\d+}/sections', ['App\Controllers\Admin\PageSectionsAdminController', 'index']);
        $r->addRoute('GET', '/admin/pages/{pageId:\d+}/sections/create', ['App\Controllers\Admin\PageSectionsAdminController', 'create']);
        $r->addRoute('POST', '/admin/pages/{pageId:\d+}/sections/store', ['App\Controllers\Admin\PageSectionsAdminController', 'store']);
        $r->addRoute('GET', '/admin/sections/{id:\d+}/edit', ['App\Controllers\Admin\PageSectionsAdminController', 'edit']);
        $r->addRoute('POST', '/admin/sections/{id:\d+}/update', ['App\Controllers\Admin\PageSectionsAdminController', 'update']);
        $r->addRoute('POST', '/admin/sections/{id:\d+}/delete', ['App\Controllers\Admin\PageSectionsAdminController', 'delete']);

        $r->addRoute('GET', '/under-construction', ['App\Controllers\PageController', 'underConstruction']);
    });

    $httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';

    $routeInfo = $dispatcher->dispatch($httpMethod, $uri);

    switch ($routeInfo[0]) {
        case Dispatcher::NOT_FOUND:
            http_response_code(404);
            $ViewBag = ['error' => 'Page not found'];
            require __DIR__ . '/../src/Views/Shared/error.php';
            exit;

        case Dispatcher::METHOD_NOT_ALLOWED:
            http_response_code(405);
            $ViewBag = ['error' => 'Method not allowed'];
            require __DIR__ . '/../src/Views/Shared/error.php';
            exit;

        case Dispatcher::FOUND:
            [$class, $method] = $routeInfo[1];
            $vars = $routeInfo[2] ?? [];

            if ($uri === '/stories') {
                $vars['slug'] = 'stories';
            }

            $controller = new $class();
            $controller->$method($vars);
            exit;
    }
} catch (Throwable $e) {
    if (!headers_sent()) {
        http_response_code(500);
    }

    $ViewBag = ['error' => $e->getMessage()];
    require __DIR__ . '/../src/Views/Shared/error.php';
    exit;
}



