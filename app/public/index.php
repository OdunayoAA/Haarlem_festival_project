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
        $r->addRoute('POST', '/checkout/pay-now', ['App\Controllers\PaymentController', 'pay']);
        $r->addRoute('GET', '/orders/{id:\d+}', ['App\Controllers\CheckoutController', 'detail']);
        $r->addRoute('POST', '/orders/{id:\d+}/pay-now', ['App\Controllers\PaymentController', 'pay']);
        $r->addRoute('POST', '/payments/stripe/start', ['App\Controllers\PaymentController', 'pay']);
        $r->addRoute('POST', '/payments/stripe/start/{id:\d+}', ['App\Controllers\PaymentController', 'pay']);
        $r->addRoute('POST', '/payments/stripe/retry/{id:\d+}', ['App\Controllers\PaymentController', 'pay']);
        $r->addRoute('GET', '/tickets/{code:[A-Za-z0-9\-]+}', ['App\Controllers\TicketController', 'detail']);
        $r->addRoute('GET', '/payments/success', ['App\Controllers\PaymentController', 'success']);
        $r->addRoute('GET', '/payments/cancel', ['App\Controllers\PaymentController', 'cancel']);
        $r->addRoute('POST', '/payments/webhook', ['App\Controllers\PaymentController', 'webhook']);
        $r->addRoute('POST', '/payments/webhook/stripe', ['App\Controllers\PaymentController', 'webhook']);

        // Reservation
        $r->addRoute('POST', '/reservation', ['App\Controllers\ReservationController', 'store']);
        $r->addRoute('POST', '/reservation/{id:\d+}/update', ['App\Controllers\ReservationController', 'update']);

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
        $r->addRoute('GET', '/story', ['App\Controllers\PageController', 'overview']);
        $r->addRoute('GET', '/stories/schedule', ['App\Controllers\PageController', 'schedule']);
        $r->addRoute('GET', '/story/schedule', ['App\Controllers\PageController', 'schedule']);
        $r->addRoute('GET', '/stories/{slug}', ['App\Controllers\EventController', 'show']);
        $r->addRoute('GET', '/story/{slug}', ['App\Controllers\EventController', 'show']);

        $r->addRoute(
            'GET',
            '/{slug:yummy|jazz|dance|history}',
            ['App\Controllers\PageController', 'overview']
        );

        $r->addRoute('GET', '/yummy/{slug}', ['App\Controllers\EventController', 'show']);
        $r->addRoute('GET', '/jazz/{slug}', ['App\Controllers\EventController', 'show']);
        $r->addRoute('GET', '/dance/artist/{slug}', ['App\Controllers\Artist\ArtistController', 'detail']);
        $r->addRoute('GET', '/history/{slug}', ['App\Controllers\EventController', 'show']);

        // -----------------------------------------------------------------
        // Admin: Supporting entities CMS
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/locations', ['App\Controllers\Admin\LocationsAdminController', 'showLocations']);
        $r->addRoute('GET', '/admin/locations/create', ['App\Controllers\Admin\LocationsAdminController', 'showCreateLocationForm']);
        $r->addRoute('POST', '/admin/locations/store', ['App\Controllers\Admin\LocationsAdminController', 'storeLocation']);
        $r->addRoute('GET', '/admin/locations/{id:\d+}/edit', ['App\Controllers\Admin\LocationsAdminController', 'editLocation']);
        $r->addRoute('POST', '/admin/locations/{id:\d+}/update', ['App\Controllers\Admin\LocationsAdminController', 'updateLocation']);
        $r->addRoute('POST', '/admin/locations/{id:\d+}/delete', ['App\Controllers\Admin\LocationsAdminController', 'deleteLocation']);

        $r->addRoute('GET', '/admin/halls', ['App\Controllers\Admin\HallsAdminController', 'showHalls']);
        $r->addRoute('GET', '/admin/halls/create', ['App\Controllers\Admin\HallsAdminController', 'showCreateHallForm']);
        $r->addRoute('POST', '/admin/halls/store', ['App\Controllers\Admin\HallsAdminController', 'storeHall']);
        $r->addRoute('GET', '/admin/halls/{id:\d+}/edit', ['App\Controllers\Admin\HallsAdminController', 'editHall']);
        $r->addRoute('POST', '/admin/halls/{id:\d+}/update', ['App\Controllers\Admin\HallsAdminController', 'updateHall']);
        $r->addRoute('POST', '/admin/halls/{id:\d+}/delete', ['App\Controllers\Admin\HallsAdminController', 'deleteHall']);

        $r->addRoute('GET', '/admin/cuisines', ['App\Controllers\Admin\CuisinesAdminController', 'showCuisines']);
        $r->addRoute('GET', '/admin/cuisines/create', ['App\Controllers\Admin\CuisinesAdminController', 'showCreateCuisineForm']);
        $r->addRoute('POST', '/admin/cuisines/store', ['App\Controllers\Admin\CuisinesAdminController', 'storeCuisine']);
        $r->addRoute('GET', '/admin/cuisines/{id:\d+}/edit', ['App\Controllers\Admin\CuisinesAdminController', 'editCuisine']);
        $r->addRoute('POST', '/admin/cuisines/{id:\d+}/update', ['App\Controllers\Admin\CuisinesAdminController', 'updateCuisine']);
        $r->addRoute('POST', '/admin/cuisines/{id:\d+}/delete', ['App\Controllers\Admin\CuisinesAdminController', 'deleteCuisine']);

        // -----------------------------------------------------------------
        // Admin: Orders
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/orders', ['App\Controllers\Admin\OrdersAdminController', 'showOrders']);
        $r->addRoute('GET', '/admin/orders/export', ['App\\Controllers\\Admin\\OrdersAdminController', 'exportOrders']);
        $r->addRoute('GET', '/admin/orders/{id:\d+}', ['App\Controllers\Admin\OrdersAdminController', 'showOrderDetails']);
        $r->addRoute('POST', '/admin/orders/{id:\d+}/mark-paid', ['App\Controllers\Admin\OrdersAdminController', 'markOrderAsPaid']);
        $r->addRoute('POST', '/admin/orders/{id:\d+}/cancel', ['App\Controllers\Admin\OrdersAdminController', 'cancelOrder']);
        $r->addRoute('GET', '/admin/tickets/scanner', ['App\Controllers\Admin\TicketScannerAdminController', 'showTicketScanner']);
        $r->addRoute('POST', '/admin/tickets/scanner', ['App\Controllers\Admin\TicketScannerAdminController', 'scanTicket']);

        // -----------------------------------------------------------------
        // Admin: Pages CMS
        // -----------------------------------------------------------------
        $r->addRoute('GET', '/admin/cms', ['App\Controllers\Admin\CmsDashboardController', 'showDashboard']);
        $r->addRoute('GET', '/admin/homepage', ['App\Controllers\Admin\HomepageAdminController', 'edit']);
        $r->addRoute('POST', '/admin/homepage', ['App\Controllers\Admin\HomepageAdminController', 'update']);
        $r->addRoute('GET', '/admin/jazz', ['App\Controllers\Admin\JazzAdminController', 'edit']);
        $r->addRoute('POST', '/admin/jazz', ['App\Controllers\Admin\JazzAdminController', 'update']);
        $r->addRoute('GET', '/admin/jazz/events', ['App\Controllers\Admin\JazzAdminController', 'showEvents']);
        $r->addRoute('GET', '/admin/jazz/events/create', ['App\Controllers\Admin\JazzAdminController', 'showCreateEventForm']);
        $r->addRoute('POST', '/admin/jazz/events/store', ['App\Controllers\Admin\JazzAdminController', 'storeEvent']);
        $r->addRoute('GET', '/admin/jazz/events/{id:\d+}/edit', ['App\Controllers\Admin\JazzAdminController', 'editEvent']);
        $r->addRoute('POST', '/admin/jazz/events/{id:\d+}/update', ['App\Controllers\Admin\JazzAdminController', 'updateEvent']);
        $r->addRoute('POST', '/admin/jazz/events/{id:\d+}/delete', ['App\Controllers\Admin\JazzAdminController', 'deleteEvent']);
        $r->addRoute('GET', '/admin/jazz/events/{id:\d+}/page', ['App\Controllers\Admin\JazzAdminController', 'editEventPage']);
        $r->addRoute('POST', '/admin/jazz/events/{id:\d+}/page', ['App\Controllers\Admin\JazzAdminController', 'updateEventPage']);
        $r->addRoute('GET', '/admin/story', ['App\Controllers\Admin\StoryAdminController', 'edit']);
        $r->addRoute('POST', '/admin/story', ['App\Controllers\Admin\StoryAdminController', 'update']);
        $r->addRoute('GET', '/admin/story/events', ['App\Controllers\Admin\StoryAdminController', 'showEvents']);
        $r->addRoute('GET', '/admin/story/events/create', ['App\Controllers\Admin\StoryAdminController', 'showCreateEventForm']);
        $r->addRoute('POST', '/admin/story/events/store', ['App\Controllers\Admin\StoryAdminController', 'storeEvent']);
        $r->addRoute('GET', '/admin/story/events/{id:\d+}/edit', ['App\Controllers\Admin\StoryAdminController', 'editEvent']);
        $r->addRoute('POST', '/admin/story/events/{id:\d+}/update', ['App\Controllers\Admin\StoryAdminController', 'updateEvent']);
        $r->addRoute('POST', '/admin/story/events/{id:\d+}/delete', ['App\Controllers\Admin\StoryAdminController', 'deleteEvent']);
        $r->addRoute('GET', '/admin/story/events/{id:\d+}/page', ['App\Controllers\Admin\StoryAdminController', 'editEventPage']);
        $r->addRoute('POST', '/admin/story/events/{id:\d+}/page', ['App\Controllers\Admin\StoryAdminController', 'updateEventPage']);
        $r->addRoute('GET', '/admin/yummy', ['App\Controllers\Admin\YummyAdminController', 'edit']);
        $r->addRoute('POST', '/admin/yummy', ['App\Controllers\Admin\YummyAdminController', 'update']);
        $r->addRoute('GET', '/admin/yummy/events', ['App\Controllers\Admin\YummyAdminController', 'showEvents']);
        $r->addRoute('GET', '/admin/yummy/events/create', ['App\Controllers\Admin\YummyAdminController', 'showCreateEventForm']);
        $r->addRoute('POST', '/admin/yummy/events/store', ['App\Controllers\Admin\YummyAdminController', 'storeEvent']);
        $r->addRoute('GET', '/admin/yummy/events/{id:\d+}/edit', ['App\Controllers\Admin\YummyAdminController', 'editEvent']);
        $r->addRoute('POST', '/admin/yummy/events/{id:\d+}/update', ['App\Controllers\Admin\YummyAdminController', 'updateEvent']);
        $r->addRoute('POST', '/admin/yummy/events/{id:\d+}/delete', ['App\Controllers\Admin\YummyAdminController', 'deleteEvent']);
        $r->addRoute('GET', '/admin/yummy/events/{id:\d+}/page', ['App\Controllers\Admin\YummyAdminController', 'editEventPage']);
        $r->addRoute('POST', '/admin/yummy/events/{id:\d+}/page', ['App\Controllers\Admin\YummyAdminController', 'updateEventPage']);
        $r->addRoute('GET', '/admin/history', ['App\Controllers\Admin\HistoryAdminController', 'edit']);
        $r->addRoute('POST', '/admin/history', ['App\Controllers\Admin\HistoryAdminController', 'update']);
        $r->addRoute('GET', '/admin/history/events', ['App\Controllers\Admin\HistoryAdminController', 'showEvents']);
        $r->addRoute('GET', '/admin/history/events/create', ['App\Controllers\Admin\HistoryAdminController', 'showCreateEventForm']);
        $r->addRoute('POST', '/admin/history/events/store', ['App\Controllers\Admin\HistoryAdminController', 'storeEvent']);
        $r->addRoute('GET', '/admin/history/events/{id:\d+}/edit', ['App\Controllers\Admin\HistoryAdminController', 'editEvent']);
        $r->addRoute('POST', '/admin/history/events/{id:\d+}/update', ['App\Controllers\Admin\HistoryAdminController', 'updateEvent']);
        $r->addRoute('POST', '/admin/history/events/{id:\d+}/delete', ['App\Controllers\Admin\HistoryAdminController', 'deleteEvent']);
        $r->addRoute('GET', '/admin/history/events/{id:\d+}/page', ['App\Controllers\Admin\HistoryAdminController', 'editEventPage']);
        $r->addRoute('POST', '/admin/history/events/{id:\d+}/page', ['App\Controllers\Admin\HistoryAdminController', 'updateEventPage']);
        $r->addRoute('GET', '/admin/dance', ['App\Controllers\Admin\DanceAdminController', 'edit']);
        $r->addRoute('POST', '/admin/dance', ['App\Controllers\Admin\DanceAdminController', 'update']);
        $r->addRoute('GET', '/admin/dance/events', ['App\Controllers\Admin\DanceAdminController', 'showEvents']);
        $r->addRoute('GET', '/admin/dance/events/create', ['App\Controllers\Admin\DanceAdminController', 'showCreateEventForm']);
        $r->addRoute('POST', '/admin/dance/events/store', ['App\Controllers\Admin\DanceAdminController', 'storeEvent']);
        $r->addRoute('GET', '/admin/dance/events/{id:\d+}/edit', ['App\Controllers\Admin\DanceAdminController', 'editEvent']);
        $r->addRoute('POST', '/admin/dance/events/{id:\d+}/update', ['App\Controllers\Admin\DanceAdminController', 'updateEvent']);
        $r->addRoute('POST', '/admin/dance/events/{id:\d+}/delete', ['App\Controllers\Admin\DanceAdminController', 'deleteEvent']);
        $r->addRoute('GET', '/admin/dance/artists', ['App\Controllers\Admin\DanceAdminController', 'showArtists']);
        $r->addRoute('GET', '/admin/dance/artists/create', ['App\Controllers\Admin\DanceAdminController', 'showCreateArtistForm']);
        $r->addRoute('POST', '/admin/dance/artists/store', ['App\Controllers\Admin\DanceAdminController', 'storeArtist']);
        $r->addRoute('GET', '/admin/dance/artists/{id:\d+}/edit', ['App\Controllers\Admin\DanceAdminController', 'editArtist']);
        $r->addRoute('POST', '/admin/dance/artists/{id:\d+}/update', ['App\Controllers\Admin\DanceAdminController', 'updateArtist']);
        $r->addRoute('POST', '/admin/dance/artists/{id:\d+}/delete', ['App\Controllers\Admin\DanceAdminController', 'deleteArtist']);
        $r->addRoute('GET', '/admin/dance/artists/{id:\d+}/page', ['App\Controllers\Admin\DanceAdminController', 'editArtistPage']);
        $r->addRoute('POST', '/admin/dance/artists/{id:\d+}/page', ['App\Controllers\Admin\DanceAdminController', 'updateArtistPage']);

        // -----------------------------------------------------------------
        // Admin: Page Sections CMS
        // -----------------------------------------------------------------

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

            if ($uri === '/stories' || $uri === '/story') {
                $vars['slug'] = 'stories';
            }

            $controller = method_exists($class, 'createDefault')
                ? $class::createDefault()
                : new $class();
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








