<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Yummy\YummyService;
use App\Services\Yummy\IYummyService;

final class YummyController extends Controller
{
    public static function createDefault(): self
    {
        return new self(YummyService::createDefault());
    }

    public function __construct(private ?IYummyService $service = null)
    {
        $this->service = $service ?? YummyService::createDefault();
    }

    public function HomePage(array $vars = []): void
    {
        $restaurants = $this->service->getRestaurants();
        $this->view('Yummy/landing', [
            'restaurants' => $restaurants,
            'user'        => $_SESSION['user'] ?? null,
        ]);
    }
}
