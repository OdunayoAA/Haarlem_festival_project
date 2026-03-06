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
        $r->addRoute('GET', '/', ['App\Controllers\HomeController', 'index']);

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
        $r->addRoute('GET',  '/admin/homepage', ['App\Controllers\AdminController', 'editHomepage']);
        $r->addRoute('POST', '/admin/homepage', ['App\Controllers\AdminController', 'updateHomepage']);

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

        //--------------------------
        // Jazz
        // -------------------------

        //updated routes::::::
        $r->addRoute('GET', '/jazz', ['App\Controllers\Jazz\JazzController', 'index']);
        //$r->addRoute('GET', '/jazz/{slug:[a-z0-9-]+}', ['App\Controllers\Jazz\JazzController', 'detail']);
        $r->addRoute('GET', '/jazz/event', ['App\Controllers\Jazz\JazzController', 'detail']);
        $r->addRoute('GET', '/jazz/session/{id:\d+}/tickets', ['App\Controllers\Jazz\JazzController', 'ticketModal']);


        // -------------------------
        // Admin: Jazz Events CRUD (dashboard)
        // -------------------------
        $r->addRoute('GET',  '/admin/jazz',                      ['App\Controllers\Admin\JazzEventsAdminController', 'index']);
        $r->addRoute('GET',  '/admin/jazz/create',               ['App\Controllers\Admin\JazzEventsAdminController', 'create']);
        $r->addRoute('POST', '/admin/jazz/create',               ['App\Controllers\Admin\JazzEventsAdminController', 'store']);

        $r->addRoute('GET',  '/admin/jazz/{id:\d+}/edit',        ['App\Controllers\Admin\JazzEventsAdminController', 'edit']);
        $r->addRoute('POST', '/admin/jazz/{id:\d+}/edit',        ['App\Controllers\Admin\JazzEventsAdminController', 'update']);

        $r->addRoute('POST', '/admin/jazz/{id:\d+}/delete',      ['App\Controllers\Admin\JazzEventsAdminController', 'delete']);

        //old routes:::::::

        //$r->addRoute('GET', '/jazz', ['App\Controllers\Jazz\JazzController', 'index']);
        //$r->addRoute('GET', '/jazz/{slug:[a-z0-9-]+}', ['App\Controllers\Jazz\JazzController', 'detail']);
        //$r->addRoute('GET', '/jazz/session/{id:\d+}/tickets', ['App\Controllers\Jazz\JazzController', 'ticketModal']);

        // Admin: Jazz CMS
        //$r->addRoute('GET',  '/admin/jazz', ['App\Controllers\Admin\JazzCmsController', 'editMain']);
        //$r->addRoute('POST', '/admin/jazz', ['App\Controllers\Admin\JazzCmsController', 'saveMain']);

        //$r->addRoute('GET',  '/admin/jazz/{id:\d+}', ['App\Controllers\Admin\JazzCmsController', 'editEvent']);
        //$r->addRoute('POST', '/admin/jazz/{id:\d+}', ['App\Controllers\Admin\JazzCmsController', 'saveEvent']);

        //$r->addRoute('POST', '/admin/jazz/sections/add',    ['App\Controllers\Admin\JazzCmsController', 'addSection']);
        //$r->addRoute('POST', '/admin/jazz/sections/delete', ['App\Controllers\Admin\JazzCmsController', 'deleteSection']);
        $r->addRoute('GET', '/yummy/{slug}', ['App\Controllers\EventController', 'show']);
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
