<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';

use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

try {
    $dispatcher = simpleDispatcher(function (RouteCollector $r) {

        // -------------------------
        // Home
        // -------------------------
        $r->addRoute('GET', '/', ['App\Controllers\HomepageController', 'index']);

        // -------------------------
        // Auth
        // -------------------------
        $r->addRoute('GET',  '/login',  ['App\Controllers\AuthController', 'showLogin']);
        $r->addRoute('POST', '/login',  ['App\Controllers\AuthController', 'login']);
        $r->addRoute('POST', '/logout', ['App\Controllers\AuthController', 'logout']);

        $r->addRoute('GET',  '/register', ['App\Controllers\AuthController', 'registerForm']);
        $r->addRoute('POST', '/register', ['App\Controllers\AuthController', 'register']);

        $r->addRoute('GET',  '/verifyEmail', ['App\Controllers\AuthController', 'verifyEmail']);

        $r->addRoute('GET',  '/forgetPassword', ['App\Controllers\AuthController', 'forgetPasswordForm']);
        $r->addRoute('POST', '/forgetPassword', ['App\Controllers\AuthController', 'forgetPassword']);
        $r->addRoute('GET',  '/resetPassword',  ['App\Controllers\AuthController', 'resetPasswordForm']);
        $r->addRoute('POST', '/resetPassword',  ['App\Controllers\AuthController', 'resetPassword']);

        $r->addRoute('GET',  '/changeEmail', ['App\Controllers\AuthController', 'changeEmailForm']);
        $r->addRoute('POST', '/changeEmail', ['App\Controllers\AuthController', 'changeEmail']);

        // -------------------------
        // Profile (logged in)
        // -------------------------
        $r->addRoute('GET', '/profile',   ['App\Controllers\UsersController', 'dashboard']);
        $r->addRoute('GET', '/dashboard', ['App\Controllers\UsersController', 'dashboard']); // backward compatible

        // -------------------------
        // Admin: Homepage CMS
        // -------------------------
        $r->addRoute('GET',  '/admin/homepage', ['App\Controllers\HomepageController', 'editHomepage']);
        $r->addRoute('POST', '/admin/homepage', ['App\Controllers\HomepageController', 'updateHomepage']);

        // -------------------------
        // Admin: Users CRUD
        // -------------------------
        $r->addRoute('GET',  '/users',                 ['App\Controllers\UsersController', 'index']);
        $r->addRoute('GET',  '/users/create',          ['App\Controllers\UsersController', 'createForm']);
        $r->addRoute('POST', '/users/create',          ['App\Controllers\UsersController', 'create']);
        $r->addRoute('GET',  '/users/{id:\d+}/edit',   ['App\Controllers\UsersController', 'editForm']);
        $r->addRoute('POST', '/users/{id:\d+}/edit',   ['App\Controllers\UsersController', 'update']);
        $r->addRoute('POST', '/users/{id:\d+}/delete', ['App\Controllers\UsersController', 'delete']);

        //--------------------------
        // Yummy Festival
        // -------------------------
        $r->addRoute('GET', '/yummy', ['App\Controllers\YummyController', 'HomePage']);
        $r->addRoute('GET', '/yummy/{slug}', ['App\Controllers\EventController', 'show']);

        // -------------------------
        // Story Event + Story CMS
        // -------------------------
        // Public aliases used by navbar/footer links
        $r->addRoute('GET',  '/stories', ['App\\Controllers\\StoryController', 'index']);
        $r->addRoute('GET',  '/stories/detail', ['App\\Controllers\\StoryController', 'detail']);
        $r->addRoute('GET',  '/stories/{slug:[a-zA-Z0-9\-]+}', ['App\\Controllers\\StoryController', 'detail']);

        $r->addRoute('GET',  '/events/stories', ['App\\Controllers\\StoryController', 'index']);
        $r->addRoute('GET',  '/events/stories/detail', ['App\\Controllers\\StoryController', 'detail']);
        $r->addRoute('GET',  '/events/stories/{slug:[a-zA-Z0-9\-]+}', ['App\\Controllers\\StoryController', 'detail']);
        // Backward-compatible aliases for legacy singular URLs
        $r->addRoute('GET',  '/events/story', ['App\\Controllers\\StoryController', 'index']);
        $r->addRoute('GET',  '/events/story/homepage', ['App\\Controllers\\StoryController', 'index']);
        $r->addRoute('GET',  '/events/story/detail', ['App\\Controllers\\StoryController', 'detail']);
        $r->addRoute('GET',  '/events/story/detailpage', ['App\\Controllers\\StoryController', 'detail']);
        $r->addRoute('GET',  '/admin/story',    ['App\\Controllers\\StoryController', 'editStory']);
        $r->addRoute('GET',  '/admin/story/homepage', ['App\\Controllers\\StoryController', 'editStoryHomepage']);
        $r->addRoute('GET',  '/admin/story/detailpage', ['App\\Controllers\\StoryController', 'editStoryDetailpage']);
        $r->addRoute('GET',  '/admin/story/detailpage/{eventId:\\d+}', ['App\\Controllers\\StoryController', 'editStoryDetailpage']);
        $r->addRoute('POST', '/admin/story',    ['App\\Controllers\\StoryController', 'updateStory']);

        //--------------------------
        // Jazz
        // -------------------------
        $r->addRoute('GET', '/jazz', ['App\Controllers\Jazz\JazzController', 'index']);
        $r->addRoute('GET', '/jazz/event', ['App\Controllers\Jazz\JazzController', 'detail']);
        $r->addRoute('GET', '/jazz/session/{id:\d+}/tickets', ['App\Controllers\Jazz\JazzController', 'ticketModal']);

        // -------------------------
        // Admin: Jazz Events CRUD (dashboard)
        // -------------------------
        $r->addRoute('GET',  '/admin/jazz',                 ['App\Controllers\Admin\JazzEventsAdminController', 'index']);
        $r->addRoute('GET',  '/admin/jazz/create',          ['App\Controllers\Admin\JazzEventsAdminController', 'create']);
        $r->addRoute('POST', '/admin/jazz/create',          ['App\Controllers\Admin\JazzEventsAdminController', 'store']);
        $r->addRoute('GET',  '/admin/jazz/{id:\d+}/edit',  ['App\Controllers\Admin\JazzEventsAdminController', 'edit']);
        $r->addRoute('POST', '/admin/jazz/{id:\d+}/edit',  ['App\Controllers\Admin\JazzEventsAdminController', 'update']);
        $r->addRoute('POST', '/admin/jazz/{id:\d+}/delete', ['App\Controllers\Admin\JazzEventsAdminController', 'delete']);

        //--------------------------
        // Dance
        // -------------------------
        $r->addRoute('GET', '/dance', ['App\Controllers\Dance\DanceController', 'index']);
        $r->addRoute('GET', '/dance/{slug}', ['App\Controllers\Dance\DanceController', 'detail']);
        $r->addRoute('GET', '/dance/artist/{slug}', ['App\Controllers\Dance\DanceController', 'artist']);
    });

    $httpMethod = $_SERVER['REQUEST_METHOD'];
    $uri        = strtok($_SERVER['REQUEST_URI'], '?') ?: '/';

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
            (new $class())->$method($vars);
            exit;
    }
} catch (Throwable $e) {
    http_response_code(500);
    $ViewBag = ['error' => $e->getMessage()];
    require __DIR__ . '/../src/Views/Shared/error.php';
    exit;
}
