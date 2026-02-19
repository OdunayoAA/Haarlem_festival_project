<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\HomepageService;
use App\ViewModels\HomeViewModel;

final class HomeController extends Controller
{
    public function index(array $vars = []): void
    {
        $user = $_SESSION['user'] ?? null;
        $home = HomepageService::createDefault()->get();
        $this->view('Home/Index', ['model' => new HomeViewModel($user, $home)]);
    }
}