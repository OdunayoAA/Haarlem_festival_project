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
        // $r->addRoute('GET', '/', ['App\Controllers\HomepageController', 'index']);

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
        // Page-driven frontend (Home + all event types)
        // -------------------------
        $r->addRoute('GET', '/', ['App\Controllers\PageController', 'home']);
        $r->addRoute('GET', '/home', ['App\Controllers\PageController', 'home']);

        // Overview pages
       $r->addRoute('GET', '/{slug:yummy|jazz|stories|dance|history}', ['App\Controllers\PageController', 'overview']);

        // Detail pages
        $r->addRoute('GET', '/yummy/{slug}',   ['App\Controllers\PageController', 'detail']);
        $r->addRoute('GET', '/jazz/{slug}',    ['App\Controllers\PageController', 'detail']);
        $r->addRoute('GET', '/stories/{slug}', ['App\Controllers\PageController', 'detail']);
        $r->addRoute('GET', '/dance/{slug}',   ['App\Controllers\PageController', 'detail']);
        $r->addRoute('GET', '/history/{slug}', ['App\Controllers\PageController', 'detail']);

        // -------------------------
        // Story Event + Story CMS
        // -------------------------
        // $r->addRoute('GET',  '/stories', ['App\\Controllers\\StoryController', 'index']);
        // $r->addRoute('GET',  '/stories/{slug:[a-zA-Z0-9\-]+}', ['App\\Controllers\\StoryController', 'detail']);
        $r->addRoute('GET',  '/admin/story/homepage', ['App\\Controllers\\StoryController', 'editStoryHomepage']);
        $r->addRoute('GET',  '/admin/story/detailpage', ['App\\Controllers\\StoryController', 'editStoryDetailpage']);
        $r->addRoute('GET',  '/admin/story/detailpage/{eventId:\\d+}', ['App\\Controllers\\StoryController', 'editStoryDetailpage']);
        $r->addRoute('POST', '/admin/story',    ['App\\Controllers\\StoryController', 'updateStory']);

        //--------------------------
        // Jazz
        // -------------------------
        // $r->addRoute('GET', '/jazz', ['App\Controllers\JazzController', 'homePage']);
        // $r->get('/jazz/{slug}', ['App\Controllers\JazzController', 'detailPage']);

        //--------------------------
        // Jazz CMS AND PAGES WORKING BUT FOR NOW (USELESS)
        // -------------------------

        $r->addRoute('GET', '/admin/pages', ['App\Controllers\Admin\PagesAdminController', 'index']);
        $r->addRoute('GET', '/admin/pages/create', ['App\Controllers\Admin\PagesAdminController', 'create']);
        $r->addRoute('POST', '/admin/pages/store', ['App\Controllers\Admin\PagesAdminController', 'store']);
        $r->addRoute('GET', '/admin/pages/{id}/edit', ['App\Controllers\Admin\PagesAdminController', 'edit']);
        $r->addRoute('POST', '/admin/pages/{id}/update', ['App\Controllers\Admin\PagesAdminController', 'update']);
        $r->addRoute('POST', '/admin/pages/{id}/delete', ['App\Controllers\Admin\PagesAdminController', 'delete']);

        // -------------------------
        // Jazz Page Sections CMS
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
        // $r->addRoute('GET', '/dance', ['App\Controllers\Dance\DanceController', 'index']);
        //  $r->addRoute('GET', '/dance/{slug}', ['App\Controllers\Dance\DanceController', 'detail']);
        // $r->addRoute('GET', '/dance/artist/{slug}', ['App\Controllers\Dance\DanceController', 'artist']);
     
        // $r->addRoute('GET', '/admin/pages/{pageId}/sections', ['App\Controllers\Admin\PageSectionsAdminController', 'index']);
        // $r->addRoute('GET', '/admin/sections/{id}/edit', ['App\Controllers\Admin\PageSectionsAdminController', 'edit']);
        // $r->addRoute('POST', '/admin/sections/{id}/update', ['App\Controllers\Admin\PageSectionsAdminController', 'update']);
        // $r->addRoute('POST', '/admin/sections/{id}/delete', ['App\Controllers\Admin\PageSectionsAdminController', 'delete']);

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
