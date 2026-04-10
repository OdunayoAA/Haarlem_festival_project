<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../vendor/autoload.php';

use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

try {
    $dispatcher = simpleDispatcher(function (RouteCollector $r): void {
        // ----------------------------------------------------------------- //
        // Auth //
        // ----------------------------------------------------------------- //
        $r->addRoute('GET', '/login', ['App\Controllers\Auth\AuthController', 'showLogin']);
        $r->addRoute('POST', '/login', ['App\Controllers\Auth\AuthController', 'login']);
        $r->addRoute('POST', '/logout', ['App\Controllers\Auth\AuthController', 'logout']);

        $r->addRoute('GET', '/register', ['App\Controllers\Auth\AuthController', 'registerForm']);
        $r->addRoute('POST', '/register', ['App\Controllers\Auth\AuthController', 'register']);

        $r->addRoute('GET', '/verifyEmail', ['App\Controllers\Auth\AuthController', 'verifyEmail']);
        $r->addRoute('GET', '/changePassword', ['App\Controllers\Auth\AuthController', 'changePasswordForm']);
        $r->addRoute('POST', '/changePassword', ['App\Controllers\Auth\AuthController', 'changePassword']);


        $r->addRoute('GET', '/forgetPassword', ['App\Controllers\Auth\AuthController', 'forgetPasswordForm']);
        $r->addRoute('POST', '/forgetPassword', ['App\Controllers\Auth\AuthController', 'forgetPassword']);
        $r->addRoute('GET', '/resetPassword', ['App\Controllers\Auth\AuthController', 'resetPasswordForm']);
        $r->addRoute('POST', '/resetPassword', ['App\Controllers\Auth\AuthController', 'resetPassword']);
        $r->addRoute('GET', '/verifyPasswordChange', ['App\Controllers\Auth\AuthController', 'verifyPasswordChange']);

        $r->addRoute('GET', '/changeEmail', ['App\Controllers\Auth\AuthController', 'changeEmailForm']);
        $r->addRoute('POST', '/changeEmail', ['App\Controllers\Auth\AuthController', 'changeEmail']);

        // ----------------------------------------------------------------- //
        // Profile //
        // ----------------------------------------------------------------- //
        $r->addRoute('GET', '/profile', ['App\Controllers\Users\UsersController', 'dashboard']);
        $r->addRoute('GET', '/dashboard', ['App\Controllers\Users\UsersController', 'dashboard']);
        $r->addRoute('GET', '/profile/edit', ['App\Controllers\Users\UsersController', 'editProfileForm']);
        $r->addRoute('POST', '/profile/edit', ['App\Controllers\Users\UsersController', 'updateProfile']);
        $r->addRoute('POST', '/profile/image', ['App\Controllers\Users\UsersController', 'updateProfileImage']);
        $r->addRoute('GET', '/program', ['App\Controllers\Orders\CartController', 'program']);
        $r->addRoute('GET', '/program/add/{id:\d+}', ['App\Controllers\Orders\CartController', 'startEvent']);

        // ----------------------------------------------------------------- //
        // Cart / Program //
        // ----------------------------------------------------------------- //
        $r->addRoute('GET', '/cart', ['App\Controllers\Orders\CartController', 'index']);
        $r->addRoute('POST', '/cart/tickets/add', ['App\Controllers\Orders\CartController', 'addTicket']);
        $r->addRoute('POST', '/cart/passes/add', ['App\Controllers\Orders\CartController', 'addPass']);
        $r->addRoute('POST', '/cart/items/{id:\d+}/update', ['App\Controllers\Orders\CartController', 'updateItem']);
        $r->addRoute('POST', '/cart/items/{id:\d+}/remove', ['App\Controllers\Orders\CartController', 'removeItem']);
        $r->addRoute('GET', '/checkout', ['App\Controllers\Orders\CheckoutController', 'index']);
        $r->addRoute('POST', '/checkout/pay-now', ['App\Controllers\Payments\PaymentController', 'pay']);
        $r->addRoute('GET', '/orders/{id:\d+}', ['App\Controllers\Orders\CheckoutController', 'detail']);
        $r->addRoute('POST', '/orders/{id:\d+}/pay-now', ['App\Controllers\Payments\PaymentController', 'pay']);
        $r->addRoute('POST', '/payments/stripe/start', ['App\Controllers\Payments\PaymentController', 'pay']);
        $r->addRoute('POST', '/payments/stripe/start/{id:\d+}', ['App\Controllers\Payments\PaymentController', 'pay']);
        $r->addRoute('POST', '/payments/stripe/retry/{id:\d+}', ['App\Controllers\Payments\PaymentController', 'pay']);
        $r->addRoute('GET', '/tickets/{code:[A-Za-z0-9\-]+}', ['App\Controllers\Payments\TicketController', 'detail']);
        $r->addRoute('GET', '/payments/success', ['App\Controllers\Payments\PaymentController', 'success']);
        $r->addRoute('GET', '/payments/cancel', ['App\Controllers\Payments\PaymentController', 'cancel']);
        $r->addRoute('POST', '/payments/webhook', ['App\Controllers\Payments\PaymentController', 'webhook']);
        $r->addRoute('POST', '/payments/webhook/stripe', ['App\Controllers\Payments\PaymentController', 'webhook']);

        // Reservation //
        $r->addRoute('POST', '/reservation', ['App\Controllers\Orders\ReservationController', 'store']);
        $r->addRoute('POST', '/reservation/{id:\d+}/update', ['App\Controllers\Orders\ReservationController', 'update']);

        // ----------------------------------------------------------------- //
        // Admin: Users CRUD //
        // ----------------------------------------------------------------- //
        $r->addRoute('GET', '/users', ['App\Controllers\Users\UsersController', 'index']);
        $r->addRoute('GET', '/users/create', ['App\Controllers\Users\UsersController', 'createForm']);
        $r->addRoute('POST', '/users/create', ['App\Controllers\Users\UsersController', 'create']);
        $r->addRoute('GET', '/users/{id:\d+}/edit', ['App\Controllers\Users\UsersController', 'editForm']);
        $r->addRoute('POST', '/users/{id:\d+}/edit', ['App\Controllers\Users\UsersController', 'update']);
        $r->addRoute('POST', '/users/{id:\d+}/delete', ['App\Controllers\Users\UsersController', 'delete']);

        // ----------------------------------------------------------------- //
        // Frontend: homepage + public pages //
        // ----------------------------------------------------------------- //
        $r->addRoute('GET', '/', ['App\Controllers\Page\PageController', 'home']);
        $r->addRoute('GET', '/home', ['App\Controllers\Page\PageController', 'home']);
        $r->addRoute('GET', '/stories', ['App\Controllers\Page\PageController', 'overview']);
        $r->addRoute('GET', '/story', ['App\Controllers\Page\PageController', 'overview']);
        $r->addRoute('GET', '/stories/schedule', ['App\Controllers\Page\PageController', 'schedule']);
        $r->addRoute('GET', '/story/schedule', ['App\Controllers\Page\PageController', 'schedule']);
        $r->addRoute('GET', '/stories/{slug}', ['App\Controllers\Event\EventController', 'show']);
        $r->addRoute('GET', '/story/{slug}', ['App\Controllers\Event\EventController', 'show']);

        $r->addRoute(
            'GET',
            '/{slug:yummy|jazz|dance|history}',
            ['App\Controllers\Page\PageController', 'overview']
        );

        $r->addRoute('GET', '/yummy/{slug}', ['App\Controllers\Event\EventController', 'show']);
        $r->addRoute('GET', '/jazz/{slug}', ['App\Controllers\Event\EventController', 'show']);
        $r->addRoute('GET', '/dance/artist/{slug}', ['App\Controllers\Artist\ArtistController', 'detail']);
        $r->addRoute('GET', '/history/{slug}', ['App\Controllers\Event\EventController', 'show']);

        // ----------------------------------------------------------------- //
        // Admin: Supporting entities CMS //
        // ----------------------------------------------------------------- //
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

        // ----------------------------------------------------------------- //
        // Admin: Orders //
        // ----------------------------------------------------------------- //
        $r->addRoute('GET', '/admin/orders', ['App\Controllers\Admin\OrdersAdminController', 'showOrderList']);
        $r->addRoute('GET', '/admin/orders/export', ['App\\Controllers\\Admin\\OrdersAdminController', 'downloadOrderExport']);
        $r->addRoute('GET', '/admin/orders/{id:\d+}', ['App\Controllers\Admin\OrdersAdminController', 'showOrderDetail']);
        $r->addRoute('POST', '/admin/orders/{id:\d+}/mark-paid', ['App\Controllers\Admin\OrdersAdminController', 'markPaidOrder']);
        $r->addRoute('POST', '/admin/orders/{id:\d+}/cancel', ['App\Controllers\Admin\OrdersAdminController', 'cancelOrder']);
        $r->addRoute('GET', '/admin/tickets/scanner', ['App\Controllers\Admin\TicketScannerAdminController', 'showTicketScanner']);
        $r->addRoute('POST', '/admin/tickets/scanner', ['App\Controllers\Admin\TicketScannerAdminController', 'scanTicket']);

        // ----------------------------------------------------------------- //
        // Admin: Pages CMS //
        // ----------------------------------------------------------------- //
        $r->addRoute('GET', '/admin/cms', ['App\Controllers\Admin\CmsDashboardController', 'showDashboard']);
        $r->addRoute('GET', '/admin/homepage', ['App\Controllers\Admin\HomepageAdminController', 'showLandingPageEditor']);
        $r->addRoute('POST', '/admin/homepage', ['App\Controllers\Admin\HomepageAdminController', 'saveLandingPageChanges']);
        $r->addRoute('GET', '/admin/jazz', ['App\Controllers\Admin\JazzAdminController', 'showLandingPageEditor']);
        $r->addRoute('POST', '/admin/jazz', ['App\Controllers\Admin\JazzAdminController', 'saveLandingPageChanges']);
        $r->addRoute('GET', '/admin/jazz/events', ['App\Controllers\Admin\JazzAdminController', 'showEventList']);
        $r->addRoute('GET', '/admin/jazz/events/create', ['App\Controllers\Admin\JazzAdminController', 'showCreateEventEditor']);
        $r->addRoute('POST', '/admin/jazz/events/store', ['App\Controllers\Admin\JazzAdminController', 'createEventFromForm']);
        $r->addRoute('GET', '/admin/jazz/events/{id:\d+}/edit', ['App\Controllers\Admin\JazzAdminController', 'showEditEventEditor']);
        $r->addRoute('POST', '/admin/jazz/events/{id:\d+}/update', ['App\Controllers\Admin\JazzAdminController', 'saveEventChanges']);
        $r->addRoute('POST', '/admin/jazz/events/{id:\d+}/delete', ['App\Controllers\Admin\JazzAdminController', 'removeEvent']);
        $r->addRoute('GET', '/admin/jazz/events/{id:\d+}/page', ['App\Controllers\Admin\JazzAdminController', 'showEventDetailPageEditor']);
        $r->addRoute('POST', '/admin/jazz/events/{id:\d+}/page', ['App\Controllers\Admin\JazzAdminController', 'saveEventDetailPageChanges']);
        $r->addRoute('GET', '/admin/story', ['App\Controllers\Admin\StoryAdminController', 'showLandingPageEditor']);
        $r->addRoute('POST', '/admin/story', ['App\Controllers\Admin\StoryAdminController', 'saveLandingPageChanges']);
        $r->addRoute('GET', '/admin/story/events', ['App\Controllers\Admin\StoryAdminController', 'showEventList']);
        $r->addRoute('GET', '/admin/story/events/create', ['App\Controllers\Admin\StoryAdminController', 'showCreateEventEditor']);
        $r->addRoute('POST', '/admin/story/events/store', ['App\Controllers\Admin\StoryAdminController', 'createEventFromForm']);
        $r->addRoute('GET', '/admin/story/events/{id:\d+}/edit', ['App\Controllers\Admin\StoryAdminController', 'showEditEventEditor']);
        $r->addRoute('POST', '/admin/story/events/{id:\d+}/update', ['App\Controllers\Admin\StoryAdminController', 'saveEventChanges']);
        $r->addRoute('POST', '/admin/story/events/{id:\d+}/delete', ['App\Controllers\Admin\StoryAdminController', 'removeEvent']);
        $r->addRoute('GET', '/admin/story/events/{id:\d+}/page', ['App\Controllers\Admin\StoryAdminController', 'showEventDetailPageEditor']);
        $r->addRoute('POST', '/admin/story/events/{id:\d+}/page', ['App\Controllers\Admin\StoryAdminController', 'saveEventDetailPageChanges']);
        $r->addRoute('GET', '/admin/yummy', ['App\Controllers\Admin\YummyAdminController', 'showLandingPageEditor']);
        $r->addRoute('POST', '/admin/yummy', ['App\Controllers\Admin\YummyAdminController', 'saveLandingPageChanges']);
        $r->addRoute('GET', '/admin/yummy/events', ['App\Controllers\Admin\YummyAdminController', 'showEventList']);
        $r->addRoute('GET', '/admin/yummy/events/create', ['App\Controllers\Admin\YummyAdminController', 'showCreateEventEditor']);
        $r->addRoute('POST', '/admin/yummy/events/store', ['App\Controllers\Admin\YummyAdminController', 'createEventFromForm']);
        $r->addRoute('GET', '/admin/yummy/events/{id:\d+}/edit', ['App\Controllers\Admin\YummyAdminController', 'showEditEventEditor']);
        $r->addRoute('POST', '/admin/yummy/events/{id:\d+}/update', ['App\Controllers\Admin\YummyAdminController', 'saveEventChanges']);
        $r->addRoute('POST', '/admin/yummy/events/{id:\d+}/delete', ['App\Controllers\Admin\YummyAdminController', 'removeEvent']);
        $r->addRoute('GET', '/admin/yummy/events/{id:\d+}/page', ['App\Controllers\Admin\YummyAdminController', 'showEventDetailPageEditor']);
        $r->addRoute('POST', '/admin/yummy/events/{id:\d+}/page', ['App\Controllers\Admin\YummyAdminController', 'saveEventDetailPageChanges']);
        $r->addRoute('GET', '/admin/history', ['App\Controllers\Admin\HistoryAdminController', 'showLandingPageEditor']);
        $r->addRoute('POST', '/admin/history', ['App\Controllers\Admin\HistoryAdminController', 'saveLandingPageChanges']);
        $r->addRoute('GET', '/admin/history/events', ['App\Controllers\Admin\HistoryAdminController', 'showEventList']);
        $r->addRoute('GET', '/admin/history/events/create', ['App\Controllers\Admin\HistoryAdminController', 'showCreateEventEditor']);
        $r->addRoute('POST', '/admin/history/events/store', ['App\Controllers\Admin\HistoryAdminController', 'createEventFromForm']);
        $r->addRoute('GET', '/admin/history/events/{id:\d+}/edit', ['App\Controllers\Admin\HistoryAdminController', 'showEditEventEditor']);
        $r->addRoute('POST', '/admin/history/events/{id:\d+}/update', ['App\Controllers\Admin\HistoryAdminController', 'saveEventChanges']);
        $r->addRoute('POST', '/admin/history/events/{id:\d+}/delete', ['App\Controllers\Admin\HistoryAdminController', 'removeEvent']);
        $r->addRoute('GET', '/admin/history/events/{id:\d+}/page', ['App\Controllers\Admin\HistoryAdminController', 'showEventDetailPageEditor']);
        $r->addRoute('POST', '/admin/history/events/{id:\d+}/page', ['App\Controllers\Admin\HistoryAdminController', 'saveEventDetailPageChanges']);
        $r->addRoute('GET', '/admin/dance', ['App\Controllers\Admin\DanceAdminController', 'showLandingPageEditor']);
        $r->addRoute('POST', '/admin/dance', ['App\Controllers\Admin\DanceAdminController', 'saveLandingPageChanges']);
        $r->addRoute('GET', '/admin/dance/events', ['App\Controllers\Admin\DanceAdminController', 'showEventList']);
        $r->addRoute('GET', '/admin/dance/events/create', ['App\Controllers\Admin\DanceAdminController', 'showCreateEventEditor']);
        $r->addRoute('POST', '/admin/dance/events/store', ['App\Controllers\Admin\DanceAdminController', 'createEventFromForm']);
        $r->addRoute('GET', '/admin/dance/events/{id:\d+}/edit', ['App\Controllers\Admin\DanceAdminController', 'showEditEventEditor']);
        $r->addRoute('POST', '/admin/dance/events/{id:\d+}/update', ['App\Controllers\Admin\DanceAdminController', 'saveEventChanges']);
        $r->addRoute('POST', '/admin/dance/events/{id:\d+}/delete', ['App\Controllers\Admin\DanceAdminController', 'removeEvent']);
        $r->addRoute('GET', '/admin/dance/artists', ['App\Controllers\Admin\DanceAdminController', 'showArtists']);
        $r->addRoute('GET', '/admin/dance/artists/create', ['App\Controllers\Admin\DanceAdminController', 'showCreateArtistEditor']);
        $r->addRoute('POST', '/admin/dance/artists/store', ['App\Controllers\Admin\DanceAdminController', 'createArtistFromForm']);
        $r->addRoute('GET', '/admin/dance/artists/{id:\d+}/edit', ['App\Controllers\Admin\DanceAdminController', 'showEditArtistEditor']);
        $r->addRoute('POST', '/admin/dance/artists/{id:\d+}/update', ['App\Controllers\Admin\DanceAdminController', 'saveArtistChanges']);
        $r->addRoute('POST', '/admin/dance/artists/{id:\d+}/delete', ['App\Controllers\Admin\DanceAdminController', 'removeArtist']);
        $r->addRoute('GET', '/admin/dance/artists/{id:\d+}/page', ['App\Controllers\Admin\DanceAdminController', 'editArtistPage']);
        $r->addRoute('POST', '/admin/dance/artists/{id:\d+}/page', ['App\Controllers\Admin\DanceAdminController', 'updateArtistPage']);

        // ----------------------------------------------------------------- //
        // Admin: Page Sections CMS //
        // ----------------------------------------------------------------- //

        $r->addRoute('GET', '/under-construction', ['App\Controllers\Page\PageController', 'underConstruction']);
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

            $controller = method_exists($class, 'createWithDefaultDependencies')
                ? $class::createWithDefaultDependencies()
                : (method_exists($class, 'createDefault') ? $class::createDefault() : new $class());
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
